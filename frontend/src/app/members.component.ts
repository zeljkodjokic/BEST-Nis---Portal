import { Component, inject, OnInit, signal } from '@angular/core';
import { DatePipe } from '@angular/common';
import { Member, MemberAccountLink, MemberCategory, MemberEvent, MemberSummary, PortalApi } from './portal-api';
import { MemberOrganizationComponent } from './member-organization.component';

@Component({
  selector: 'app-members',
  standalone: true,
  imports: [DatePipe, MemberOrganizationComponent],
  templateUrl: './members.component.html',
  styleUrl: './admissions.component.css'
})
export class MembersComponent implements OnInit {
  readonly api = inject(PortalApi);
  readonly records = signal<MemberSummary[]>([]);
  readonly selected = signal<Member | null>(null);
  readonly events = signal<MemberEvent[]>([]);
  readonly accountLink = signal<MemberAccountLink | null>(null);
  readonly accountInvitation = signal<{ token: string; expiresAt: string } | null>(null);
  readonly loading = signal(false);
  readonly detailLoading = signal(false);
  readonly busy = signal(false);
  readonly error = signal('');
  readonly notice = signal('');
  readonly page = signal(0);
  readonly search = signal('');
  readonly category = signal('');
  readonly categories: Record<MemberCategory, string> = {
    YOUNG: 'Mladi član', REGULAR: 'Redovni član', ALUMNI: 'Alumni', HONORARY: 'Počasni član'
  };
  readonly categoryValues = Object.keys(this.categories) as MemberCategory[];
  private listRequest = 0;
  private detailRequest = 0;

  ngOnInit(): void { void this.load(); }

  async filter(event: Event): Promise<void> {
    event.preventDefault();
    const fields = new FormData(event.target as HTMLFormElement);
    this.search.set(String(fields.get('search') ?? ''));
    this.category.set(String(fields.get('category') ?? ''));
    await this.load(0);
  }

  async load(page = this.page()): Promise<void> {
    const request = ++this.listRequest;
    ++this.detailRequest;
    this.selected.set(null);
    this.events.set([]);
    this.accountLink.set(null);
    this.accountInvitation.set(null);
    this.detailLoading.set(false);
    this.error.set('');
    this.loading.set(true);
    try {
      const records = await this.api.members(this.search(), this.category(), page);
      if (request !== this.listRequest) return;
      this.records.set(records);
      this.page.set(page);
    } catch (error) {
      if (request === this.listRequest) this.error.set(this.message(error));
    } finally {
      if (request === this.listRequest) this.loading.set(false);
    }
  }

  async select(id: string): Promise<void> {
    const request = ++this.detailRequest;
    this.selected.set(null);
    this.events.set([]);
    this.detailLoading.set(true);
    this.error.set('');
    try {
      const [member, history, accountLink] = await Promise.all([
        this.api.member(id), this.api.memberHistory(id),
        this.api.hasRole('SECRETARY') ? this.api.memberAccountLink(id) : Promise.resolve(null)
      ]);
      if (request !== this.detailRequest) return;
      this.selected.set(member);
      this.events.set(history);
      this.accountLink.set(accountLink);
    } catch (error) {
      if (request === this.detailRequest) this.error.set(this.message(error));
    } finally {
      if (request === this.detailRequest) this.detailLoading.set(false);
    }
  }

  async updateAccountLink(event: Event, member: Member, unlink: boolean): Promise<void> {
    event.preventDefault();
    if (this.busy()) return;
    const fields = new FormData(event.target as HTMLFormElement);
    this.busy.set(true);
    this.error.set(''); this.notice.set('');
    try {
      if (unlink) {
        this.accountLink.set(await this.api.unlinkMemberAccount(member.id, String(fields.get('reference') ?? '')));
        this.accountInvitation.set(null);
        this.notice.set('Veza naloga je ukinuta i promena je evidentirana.');
      } else {
        this.accountInvitation.set(await this.api.createMemberAccountInvitation(member.id,
          String(fields.get('reference') ?? '')));
        this.notice.set('Jednokratna pozivnica je kreirana. Dostavite je članu bezbednim putem.');
      }
    } catch (error) {
      this.error.set(this.message(error));
    } finally {
      this.busy.set(false);
    }
  }

  allowedCategories(member: Member): MemberCategory[] {
    if (member.category === 'YOUNG') return ['REGULAR', 'ALUMNI'];
    if (member.category === 'REGULAR') return ['YOUNG', 'ALUMNI', 'HONORARY'];
    return [];
  }

  async save(event: Event, member: Member, categoryChange: boolean): Promise<void> {
    event.preventDefault();
    if (this.busy()) return;
    const fields = Object.fromEntries(new FormData(event.target as HTMLFormElement));
    this.busy.set(true);
    this.error.set('');
    this.notice.set('');
    try {
      const updated = categoryChange
        ? await this.api.changeMemberCategory(member, String(fields['category']), String(fields['reference']))
        : await this.api.updateMember(member, fields);
      this.records.update(records => records
        .map(record => record.id === updated.id ? updated : record)
        .filter(record => !this.category() || record.category === this.category()));
      await this.select(updated.id);
      this.notice.set('Podaci člana su sačuvani i promena je evidentirana u istoriji.');
    } catch (error) {
      this.error.set(this.message(error));
    } finally {
      this.busy.set(false);
    }
  }

  eventLabel(action: string): string {
    return ({ REGISTERED: 'Upis u knjigu članova', PROFILE_UPDATED: 'Izmena podataka',
      CATEGORY_CHANGED: 'Promena kategorije' } as Record<string, string>)[action] ?? action;
  }

  private message(error: unknown): string {
    return error instanceof Error ? error.message : 'Podaci nisu dostupni. Pokušajte ponovo.';
  }
}

