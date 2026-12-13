import { Component, inject, OnInit, signal } from '@angular/core';
import { DatePipe } from '@angular/common';
import { Admission, AdmissionEvent, PortalApi, Stage } from './portal-api';

interface DecisionAction {
  label: string;
  endpoint: string;
  fields: object;
}

@Component({
  selector: 'app-admissions',
  standalone: true,
  imports: [DatePipe],
  templateUrl: './admissions.component.html',
  styleUrl: './admissions.component.css'
})
export class AdmissionsComponent implements OnInit {
  readonly api = inject(PortalApi);
  readonly records = signal<Admission[]>([]);
  readonly selected = signal<Admission | null>(null);
  readonly history = signal<AdmissionEvent[]>([]);
  readonly loading = signal(false);
  readonly busy = signal(false);
  readonly error = signal('');
  readonly notice = signal('');
  readonly page = signal(0);
  readonly showForm = signal(false);
  readonly referenceText = signal('');
  readonly stages: Record<Stage, string> = {
    APPLICANT: 'Prijava',
    OBSERVER: 'Obzerver',
    IO_PENDING: 'Čeka potvrdu IO',
    READY_FOR_REGISTER: 'Čeka upis sekretara',
    MEMBER: 'Upisan mladi član',
    REJECTED: 'Prijava odbijena'
  };
  private listRequest = 0;
  private detailRequest = 0;

  ngOnInit(): void {
    void this.load();
  }

  async load(page = this.page()): Promise<void> {
    const request = ++this.listRequest;
    this.loading.set(true);
    this.error.set('');
    this.selected.set(null);
    ++this.detailRequest;
    try {
      const records = await this.api.list(page);
      if (request !== this.listRequest) return;
      this.records.set(records);
      this.page.set(page);
    } catch (error) {
      if (request === this.listRequest) this.error.set(this.message(error));
    } finally {
      if (request === this.listRequest) this.loading.set(false);
    }
  }

  async select(record: Admission): Promise<void> {
    const request = ++this.detailRequest;
    this.selected.set(record);
    this.referenceText.set('');
    this.history.set([]);
    this.error.set('');
    try {
      const events = await this.api.history(record.id);
      if (request === this.detailRequest) this.history.set(events);
    } catch (error) {
      if (request === this.detailRequest) this.error.set(this.message(error));
    }
  }

  async create(event: Event): Promise<void> {
    event.preventDefault();
    if (this.busy()) return;
    const form = event.target as HTMLFormElement;
    const fields = new FormData(form);
    this.busy.set(true);
    this.error.set('');
    try {
      await this.api.create(String(fields.get('firstName')), String(fields.get('lastName')),
        String(fields.get('description')));
      form.reset();
      this.showForm.set(false);
      this.notice.set('Kandidat je evidentiran. Prijem u probni period čeka odluku HR-a.');
      await this.load(0);
    } catch (error) {
      this.error.set(this.message(error));
    } finally {
      this.busy.set(false);
    }
  }

  actions(record: Admission): DecisionAction[] {
    if (this.api.hasRole('HR') && record.stage === 'APPLICANT') return [
      { label: 'Evidentiraj prijem obzervera', endpoint: 'hr-decision', fields: { action: 'ACCEPT_OBSERVER' } },
      { label: 'Evidentiraj odbijanje prijave', endpoint: 'hr-decision', fields: { action: 'REJECT_OBSERVER' } }
    ];
    if (this.api.hasRole('HR') && record.stage === 'OBSERVER') return [
      { label: 'Evidentiraj predlog za mlado članstvo', endpoint: 'hr-decision', fields: { action: 'PROPOSE_MEMBER' } },
      { label: 'Evidentiraj odlaganje prijema', endpoint: 'hr-decision', fields: { action: 'DECLINE_MEMBER' } }
    ];
    if (this.api.hasRole('IO') && record.stage === 'IO_PENDING') return [
      { label: 'Evidentiraj potvrdu IO', endpoint: 'io-decision', fields: { approved: true } },
      { label: 'Evidentiraj odbijanje IO', endpoint: 'io-decision', fields: { approved: false } }
    ];
    if (this.api.hasRole('SECRETARY') && record.stage === 'READY_FOR_REGISTER') return [
      { label: 'Upiši mladog člana', endpoint: 'registration', fields: {} }
    ];
    return [];
  }

  async decide(record: Admission, action: DecisionAction, reference: string): Promise<void> {
    if (this.busy() || !reference.trim()) return;
    this.busy.set(true);
    this.error.set('');
    this.notice.set('');
    try {
      const updated = await this.api.decide(record, action.endpoint, { ...action.fields, reference });
      this.records.update(records => records.map(item => item.id === updated.id ? updated : item));
      await this.select(updated);
      this.notice.set('Promena je sačuvana sa referencom odluke.');
    } catch (error) {
      this.error.set(this.message(error));
    } finally {
      this.busy.set(false);
    }
  }

  eventLabel(action: string): string {
    return ({
      CREATED: 'Kandidat evidentiran', HR_ACCEPT_OBSERVER: 'Primljen obzerver',
      HR_REJECT_OBSERVER: 'Odbijena prijava', HR_PROPOSE_MEMBER: 'Predlog HR-a za mlado članstvo',
      HR_DECLINE_MEMBER: 'Prijem odložen', IO_CONFIRM_MEMBER: 'IO potvrdio prijem',
      IO_DECLINE_MEMBER: 'IO odbio prijem', REGISTER: 'Upis u knjigu članova'
    } as Record<string, string>)[action] ?? action;
  }

  private message(error: unknown): string {
    return error instanceof Error ? error.message : 'Veza nije dostupna. Pokušajte ponovo.';
  }
}

