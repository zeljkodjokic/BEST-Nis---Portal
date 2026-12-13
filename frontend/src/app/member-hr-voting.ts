import { Component, computed, inject, input, OnChanges, OnDestroy, signal } from '@angular/core';
import { DatePipe } from '@angular/common';
import { disabled, form, FormField, maxLength, required } from '@angular/forms/signals';
import { DepartmentMembership, HrVotingEntitlement, HrVotingProfile, MemberCategory, PortalApi } from './portal-api';

@Component({
  imports: [DatePipe, FormField],
  selector: 'app-member-hr-voting',
  styleUrls: ['./admissions.component.css', './member-organization.component.css', './member-hr-voting.css'],
  templateUrl: './member-hr-voting.html',
})
export class MemberHrVoting implements OnChanges, OnDestroy {
  readonly memberId = input.required<string>();
  readonly memberCategory = input.required<MemberCategory>();
  readonly departments = input.required<DepartmentMembership[]>();
  readonly api = inject(PortalApi);
  readonly profile = signal<HrVotingProfile | null>(null);
  readonly loading = signal(false);
  readonly busy = signal(false);
  readonly error = signal('');
  readonly notice = signal('');
  readonly change = signal<{ record: HrVotingEntitlement; voided: boolean } | null>(null);
  readonly today = computed(() => this.profile()?.asOf ?? new Intl.DateTimeFormat('en-CA', {
    timeZone: 'Europe/Belgrade', year: 'numeric', month: '2-digit', day: '2-digit'
  }).format(new Date()));
  readonly eligibleMemberships = computed(() => this.departments().filter(d => d.department === 'HR'
    && !d.voided && (!d.endsOn || d.endsOn > this.today())));
  readonly canGrant = computed(() => this.api.hasRole('SECRETARY')
    && (this.memberCategory() === 'YOUNG' || this.memberCategory() === 'REGULAR')
    && this.eligibleMemberships().length > 0);
  readonly grantModel = signal({ departmentMembershipId: '', startsOn: '', endsOn: '', reference: '' });
  readonly grantForm = form(this.grantModel, path => {
    required(path.departmentMembershipId);
    required(path.startsOn);
    required(path.reference);
    maxLength(path.reference, 300);
    disabled(path, () => this.busy() || this.loading());
  });
  readonly changeModel = signal({ endsOn: '', reference: '' });
  readonly changeForm = form(this.changeModel, path => {
    required(path.endsOn, { when: () => this.change()?.voided === false });
    required(path.reference);
    maxLength(path.reference, 300);
    disabled(path, () => this.busy() || this.loading());
  });
  private request = 0;

  ngOnChanges(): void { void this.load(); }
  ngOnDestroy(): void { ++this.request; }

  async load(): Promise<void> {
    const request = ++this.request;
    this.profile.set(null);
    this.change.set(null);
    this.error.set('');
    this.notice.set('');
    this.loading.set(true);
    this.busy.set(false);
    this.grantModel.set({ departmentMembershipId: '', startsOn: '', endsOn: '', reference: '' });
    try {
      const profile = await this.api.hrVoting(this.memberId());
      if (request === this.request) this.profile.set(profile);
    } catch (error) {
      if (request === this.request) this.error.set(this.message(error));
    } finally {
      if (request === this.request) this.loading.set(false);
    }
  }

  selectMembership(): void {
    const selected = this.eligibleMemberships().find(d => d.id === this.grantModel().departmentMembershipId);
    this.grantModel.update(model => ({ ...model,
      startsOn: selected ? (selected.startsOn > this.today() ? selected.startsOn : this.today()) : '',
      endsOn: selected?.endsOn ?? ''
    }));
  }

  async grant(event: Event): Promise<void> {
    event.preventDefault();
    if (this.grantForm().invalid() || !this.canGrant()) return;
    const model = this.grantModel();
    await this.save(() => this.api.grantHrVoting(this.memberId(), { ...model, endsOn: model.endsOn || null }));
  }

  edit(record: HrVotingEntitlement, voided: boolean): void {
    this.change.set({ record, voided });
    const next = new Date(record.startsOn + 'T00:00:00Z');
    next.setUTCDate(next.getUTCDate() + 1);
    this.changeModel.set({ reference: '', endsOn: record.startsOn < this.today()
      ? this.today() : next.toISOString().slice(0, 10) });
  }

  canEnd(record: HrVotingEntitlement): boolean {
    if (record.status !== 'ACTIVE' && record.status !== 'SCHEDULED') return false;
    const next = new Date(record.startsOn + 'T00:00:00Z');
    next.setUTCDate(next.getUTCDate() + 1);
    return !record.effectiveEndsOn || next.toISOString().slice(0, 10) < record.effectiveEndsOn;
  }

  async saveChange(event: Event): Promise<void> {
    event.preventDefault();
    const change = this.change();
    if (!change || this.changeForm().invalid()) return;
    const model = this.changeModel();
    await this.save(() => this.api.changeHrVoting(change.record.id, change.voided,
      { version: change.record.version, reference: model.reference, ...(change.voided ? {} : { endsOn: model.endsOn }) }));
  }

  statusLabel(status: HrVotingEntitlement['status']): string {
    return ({ ACTIVE: 'Važeće', SCHEDULED: 'Predstojeće', ENDED: 'Završeno', VOIDED: 'Poništen upis',
      MEMBERSHIP_VOIDED: 'HR dodela je poništena', OUTSIDE_MEMBERSHIP: 'HR dodela završena pre početka prava',
      INELIGIBLE_CATEGORY: 'Kategorija ne daje pravo glasa' })[status];
  }

  actionLabel(action: string): string {
    return ({ GRANTED: 'Evidentirano pravo', ENDED: 'Evidentiran prestanak prava',
      VOIDED: 'Poništen pogrešan upis prava' } as Record<string, string>)[action] ?? action;
  }

  private async save(operation: () => Promise<HrVotingProfile>): Promise<void> {
    if (this.busy() || this.loading()) return;
    const request = this.request;
    this.busy.set(true);
    this.error.set('');
    this.notice.set('');
    try {
      const result = await operation();
      if (request !== this.request) return;
      this.profile.set(result);
      this.change.set(null);
      this.grantModel.update(model => ({ ...model, reference: '' }));
      this.notice.set('HR pravo glasa je sačuvano sa referencom odluke.');
    } catch (error) {
      if (request === this.request) this.error.set(this.message(error));
    } finally {
      if (request === this.request) this.busy.set(false);
    }
  }

  private message(error: unknown): string {
    return error instanceof Error ? error.message : 'HR prava glasa trenutno nisu dostupna.';
  }
}
