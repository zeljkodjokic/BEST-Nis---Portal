import { Component, inject, OnInit, signal } from '@angular/core';
import { DatePipe } from '@angular/common';
import { AssemblyMeeting, AssemblyMeetingSummary, PortalApi } from './portal-api';

@Component({
  selector: 'app-assembly',
  standalone: true,
  imports: [DatePipe],
  templateUrl: './assembly.component.html',
  styleUrl: './assembly.component.css'
})
export class AssemblyComponent implements OnInit {
  readonly api = inject(PortalApi);
  readonly meetings = signal<AssemblyMeetingSummary[]>([]);
  readonly selected = signal<AssemblyMeeting | null>(null);
  readonly loading = signal(false);
  readonly busy = signal(false);
  readonly error = signal('');
  readonly notice = signal('');
  readonly showCreate = signal(false);
  readonly showAgenda = signal(false);
  readonly showMeetingEdit = signal(false);
  readonly editingAgendaId = signal<string | null>(null);
  readonly draft = signal({ title: '', type: 'ORDINARY', scheduledAt: '', location: '' });
  readonly agendaDraft = signal({ title: '', description: '' });
  readonly meetingEdit = signal({ title: '', type: 'ORDINARY', scheduledAt: '', location: '', version: 0 });
  readonly agendaEdit = signal({ title: '', description: '' });
  readonly reference = signal('');

  ngOnInit(): void { void this.refresh(); }

  canManage(): boolean { return this.api.hasRole('IO') || this.api.hasRole('SECRETARY'); }

  async refresh(): Promise<void> {
    this.loading.set(true); this.error.set('');
    try { this.meetings.set(await this.api.assemblyMeetings()); }
    catch (error) { this.fail(error); }
    finally { this.loading.set(false); }
  }

  async select(item: AssemblyMeetingSummary): Promise<void> {
    try {
      const detail = await this.api.assemblyMeeting(item.id);
      this.selected.set(detail); this.reference.set(''); this.showAgenda.set(false); this.showMeetingEdit.set(false); this.editingAgendaId.set(null);
      this.meetingEdit.set({ title: detail.title, type: detail.type, scheduledAt: this.localDateTime(detail.scheduledAt), location: detail.location, version: detail.version });
    } catch (error) { this.fail(error); }
  }

  async create(event: Event): Promise<void> {
    event.preventDefault();
    const value = this.draft();
    const saved = await this.perform(() => this.api.createAssemblyMeeting({ ...value, scheduledAt: new Date(value.scheduledAt).toISOString() }));
    if (!saved) return;
    this.showCreate.set(false); this.draft.set({ title: '', type: 'ORDINARY', scheduledAt: '', location: '' });
    this.notice.set('Sednica je sačuvana kao nacrt. Dodajte dnevni red pre objave poziva.');
  }

  async addAgenda(event: Event): Promise<void> {
    event.preventDefault();
    const meeting = this.selected();
    if (!meeting) return;
    const saved = await this.perform(() => this.api.addAssemblyAgendaItem(meeting.id, this.agendaDraft()));
    if (!saved) return;
    this.agendaDraft.set({ title: '', description: '' });
    this.notice.set('Tačka dnevnog reda je dodata.');
  }

  async updateMeeting(event: Event): Promise<void> {
    event.preventDefault();
    const meeting = this.selected();
    if (!meeting) return;
    const value = this.meetingEdit();
    const saved = await this.perform(() => this.api.updateAssemblyMeeting(meeting.id, {
      ...value, scheduledAt: new Date(value.scheduledAt).toISOString(), version: meeting.version
    }));
    if (!saved) return;
    this.showMeetingEdit.set(false);
    this.notice.set('Podaci sednice su izmenjeni.');
  }

  beginEditAgenda(item: { id: string; title: string; description: string }): void {
    this.editingAgendaId.set(item.id);
    this.agendaEdit.set({ title: item.title, description: item.description });
  }

  async updateAgenda(event: Event, itemId: string): Promise<void> {
    event.preventDefault();
    const meeting = this.selected();
    if (!meeting) return;
    const saved = await this.perform(() => this.api.updateAssemblyAgendaItem(meeting.id, itemId, this.agendaEdit()));
    if (!saved) return;
    this.editingAgendaId.set(null);
    this.notice.set('Tačka dnevnog reda je izmenjena.');
  }

  async deleteAgenda(itemId: string): Promise<void> {
    const meeting = this.selected();
    if (!meeting) return;
    if (!window.confirm('Obrisati ovu tačku dnevnog reda?')) return;
    const saved = await this.perform(() => this.api.deleteAssemblyAgendaItem(meeting.id, itemId));
    if (!saved) return;
    this.editingAgendaId.set(null);
    this.notice.set('Tačka dnevnog reda je uklonjena.');
  }

  async action(action: 'announce' | 'cancel'): Promise<void> {
    const meeting = this.selected();
    if (!meeting) return;
    const reference = this.reference().trim();
    const saved = await this.perform(() => this.api.assemblyMeetingAction(meeting.id, action, { [action === 'announce' ? 'noticeReference' : 'reference']: reference }));
    if (!saved) return;
    this.reference.set('');
    this.notice.set(action === 'announce' ? 'Poziv za sednicu je objavljen.' : 'Sednica je otkazana.');
  }

  status(value: string): string {
    return ({ DRAFT: 'Nacrt', ANNOUNCED: 'Objavljena', CANCELLED: 'Otkazana', COMPLETED: 'Održana' } as Record<string, string>)[value] ?? value;
  }

  type(value: string): string {
    return ({ ORDINARY: 'Redovna', EXTRAORDINARY: 'Vanredna', VIRTUAL: 'Virtuelna' } as Record<string, string>)[value] ?? value;
  }

  private localDateTime(value: string): string {
    const date = new Date(value);
    return new Date(date.getTime() - date.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
  }

  private async perform(action: () => Promise<AssemblyMeeting>): Promise<boolean> {
    if (this.busy()) return false;
    this.busy.set(true); this.error.set(''); this.notice.set('');
    try {
      this.selected.set(await action());
      await this.refresh();
      return true;
    } catch (error) { this.fail(error); return false; }
    finally { this.busy.set(false); }
  }

  private fail(error: unknown): void {
    this.error.set(error instanceof Error ? error.message : 'Radnja nije uspela. Pokušajte ponovo.');
  }
}
