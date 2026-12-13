import { Component, inject, signal } from '@angular/core';
import { AdmissionsComponent } from './admissions.component';
import { MembersComponent } from './members.component';
import { PortalApi } from './portal-api';

@Component({
  selector: 'app-membership',
  standalone: true,
  imports: [AdmissionsComponent, MembersComponent],
  template: `
    <nav aria-label="Pregledi članstva" class="membership-nav">
      <button type="button" (click)="view.set('book')" [attr.aria-pressed]="view() === 'book'">Knjiga članova</button>
      @if (canReadAdmissions()) {
        <button type="button" (click)="view.set('admissions')" [attr.aria-pressed]="view() === 'admissions'">Prijem kandidata</button>
      }
    </nav>
    @if (view() === 'book') { <app-members /> }
    @else { <app-admissions /> }
  `,
  styles: `
    .membership-nav { display: flex; gap: 12px; flex-wrap: wrap; margin: 0 0 28px; padding: 6px; border: 1px solid #E2E8F0; border-radius: 12px; background: white; width: fit-content; }
    button { padding: 12px 18px; border: 1px solid transparent; border-radius: 8px; background: white; color: #5A5A5A; font-size: 13px; min-height: 44px; }
    button[aria-pressed=true] { background: #C8EBFA; color: #144173; border-color: #C8EBFA; font-weight: bold; }
  `
})
export class MembershipComponent {
  readonly api = inject(PortalApi);
  readonly view = signal<'book' | 'admissions'>('book');
  canReadAdmissions(): boolean {
    return this.api.hasRole('HR') || this.api.hasRole('IO') || this.api.hasRole('SECRETARY');
  }
}

