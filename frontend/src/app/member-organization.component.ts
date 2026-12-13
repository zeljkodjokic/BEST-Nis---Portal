import { Component, inject, Input, OnChanges, signal } from '@angular/core';
import { DatePipe } from '@angular/common';
import { MemberHrVoting } from './member-hr-voting';
import { DepartmentHead, DepartmentMembership, MemberCategory, OrganizationMandate,
  OrganizationProfile, OrganizationPosition, PortalApi } from './portal-api';

@Component({
  selector: 'app-member-organization',
  standalone: true,
  imports: [DatePipe, MemberHrVoting],
  templateUrl: './member-organization.component.html',
  styleUrls: ['./admissions.component.css', './member-organization.component.css']
})
export class MemberOrganizationComponent implements OnChanges {
  @Input({ required: true }) memberId!: string;
  @Input({ required: true }) memberCategory!: MemberCategory;
  readonly api = inject(PortalApi);
  readonly profile = signal<OrganizationProfile | null>(null);
  readonly positions = signal<OrganizationPosition[]>([]);
  readonly heads = signal<DepartmentHead[]>([]);
  readonly headsLoading = signal(false);
  readonly loading = signal(false);
  readonly busy = signal(false);
  readonly error = signal('');
  readonly notice = signal('');
  readonly departments: Record<string, string> = {
    CR: 'Odnosi sa kompanijama', PR: 'Odnosi sa javnošću', HR: 'Ljudski resursi', IT: 'Informacione tehnologije'
  };
  readonly departmentCodes = Object.keys(this.departments);
  readonly today = new Intl.DateTimeFormat('en-CA', {
    timeZone: 'Europe/Belgrade', year: 'numeric', month: '2-digit', day: '2-digit'
  }).format(new Date());
  readonly nextYear = this.anniversary();
  readonly headLookupComplete = signal(false);
  private request = 0;
  private headRequest = 0;

  ngOnChanges(): void { void this.load(); }

  async load(): Promise<void> {
    const request = ++this.request;
    this.loading.set(true);
    this.error.set('');
    this.heads.set([]);
    this.headsLoading.set(false);
    this.headLookupComplete.set(false);
    ++this.headRequest;
    try {
      const [profile, positions] = await Promise.all([
        this.api.organization(this.memberId), this.api.organizationPositions()
      ]);
      if (request !== this.request) return;
      this.profile.set(profile);
      this.positions.set(positions);
    } catch (error) {
      if (request === this.request) this.error.set(this.message(error));
    } finally {
      if (request === this.request) this.loading.set(false);
    }
  }

  async loadHeads(form: HTMLFormElement): Promise<void> {
    const request = ++this.headRequest;
    const values = new FormData(form);
    this.error.set('');
    this.heads.set([]);
    this.headLookupComplete.set(false);
    this.headsLoading.set(false);
    if (!values.get('department') || !values.get('startsOn')) return;
    this.headsLoading.set(true);
    try {
      const heads = await this.api.departmentHeads(String(values.get('department')), String(values.get('startsOn')));
      if (request === this.headRequest) this.heads.set(heads);
    } catch (error) {
      if (request === this.headRequest) this.error.set(this.message(error));
    } finally {
      if (request === this.headRequest) {
        this.headsLoading.set(false);
        this.headLookupComplete.set(true);
      }
    }
  }

  async assign(event: Event, mandate: boolean): Promise<void> {
    event.preventDefault();
    const form = event.target as HTMLFormElement;
    const values = Object.fromEntries(new FormData(form));
    const body = { ...values, endsOn: values['endsOn'] || null };
    await this.save(() => this.api.assignOrganization(this.memberId, mandate, body), form);
  }

  async change(event: Event, mandate: boolean, record: OrganizationMandate | DepartmentMembership,
               voided = false): Promise<void> {
    event.preventDefault();
    const form = event.target as HTMLFormElement;
    const values = Object.fromEntries(new FormData(form));
    await this.save(() => this.api.changeOrganization(mandate, record.id, voided,
      { ...values, version: record.version }), form);
  }

  status(record: { startsOn: string; endsOn: string | null; voided: boolean }): string {
    if (record.voided) return 'Poništen upis';
    if (record.startsOn > this.today) return 'Predstojeće';
    if (record.endsOn && record.endsOn <= this.today) return 'Završeno';
    return 'Važeće';
  }

  canEnd(record: { startsOn: string; endsOn: string | null; voided: boolean }): boolean {
    return !record.voided && (!record.endsOn || this.endDate(record) < record.endsOn);
  }

  endDate(record: { startsOn: string }): string {
    const next = new Date(record.startsOn + 'T00:00:00Z');
    next.setUTCDate(next.getUTCDate() + 1);
    return record.startsOn < this.today ? this.today : next.toISOString().slice(0, 10);
  }

  assignmentLabel(code: string): string {
    return this.positions().find(position => position.code === code)?.label ?? this.departments[code] ?? code;
  }

  actionLabel(action: string): string {
    const labels: Record<string, string> = {
      ASSIGNED: 'Evidentirana dodela',
      ENDED: 'Evidentiran prestanak',
      VOIDED: 'Poništen pogrešan upis'
    };
    return labels[action] ?? action;
  }

  private async save(operation: () => Promise<OrganizationProfile>, form: HTMLFormElement): Promise<void> {
    if (this.busy()) return;
    this.busy.set(true);
    this.error.set('');
    this.notice.set('');
    try {
      this.profile.set(await operation());
      this.heads.set([]);
      const reference = form.elements.namedItem('reference') as HTMLInputElement;
      reference.value = '';
      this.notice.set('Dodela je sačuvana sa referencom odluke.');
    } catch (error) {
      this.error.set(this.message(error));
    } finally {
      this.busy.set(false);
    }
  }

  private message(error: unknown): string {
    return error instanceof Error ? error.message : 'Dodele trenutno nisu dostupne.';
  }

  private anniversary(): string {
    const year = Number(this.today.slice(0, 4)) + 1;
    const month = Number(this.today.slice(5, 7));
    const lastDay = new Date(Date.UTC(year, month, 0)).getUTCDate();
    const day = Math.min(Number(this.today.slice(8, 10)), lastDay);
    return year + '-' + String(month).padStart(2, '0') + '-' + String(day).padStart(2, '0');
  }
}

