import { Component, inject, OnInit, signal } from '@angular/core';
import { bootstrapApplication } from '@angular/platform-browser';
import { MembershipComponent } from './app/membership.component';
import { PortalApi } from './app/portal-api';
import { PollsComponent } from './app/polls.component';
import { AssemblyComponent } from './app/assembly.component';
import { LucideDynamicIcon, LucideHouse, LucideUsers, LucideCalendar, LucideSquareCheck, LucideBadgeCheck, LucideFolder, LucideChevronRight, LucideArrowRight, LucideArrowUpRight, LucideLock, LucideSparkles, LucideCircle } from '@lucide/angular';

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [MembershipComponent, PollsComponent, AssemblyComponent, LucideDynamicIcon],
  template: `
    <a class="skip" href="#main">Pređi na sadržaj</a>
    <aside>
      <a class="brand" href="/" aria-label="BEST Niš — početna"><b>BEST<span class="brand-dot">.</span></b><span>NIŠ · PORTAL ČLANSTVA</span></a>
      <p class="nav-caption">TVOJ PROSTOR</p>
      <nav aria-label="Glavna navigacija">
        @for (item of sections; track item; let i = $index) {
          <button [class.active]="section() === item" (click)="section.set(item)"
            [attr.aria-current]="section() === item ? 'page' : null"><svg class="portal-icon" [lucideIcon]="icons[i]" aria-hidden="true"></svg>{{ item }}<svg class="portal-icon nav-arrow" [lucideIcon]="art.chevron" aria-hidden="true"></svg></button>
        }
      </nav>
      <div class="aside-note"><span class="community-mark" aria-hidden="true"><svg class="portal-icon" [lucideIcon]="art.users" aria-hidden="true"></svg></span><strong>Ljudi. Ideje. Zajedno.</strong><p>Zajednički prostor BEST Niš članstva.</p><span class="brand-stripes" aria-hidden="true"></span></div>
    </aside>
    <main id="main">
      <header><span class="breadcrumb">BEST Niš <svg class="portal-icon" [lucideIcon]="art.chevron" aria-hidden="true"></svg> <strong>{{ section() }}</strong></span>
        @if (api.session(); as session) {
          <div class="account"><span class="avatar" aria-hidden="true">{{ session.username.slice(0, 1).toUpperCase() }}</span><span>{{ session.username }}</span>
            <button class="back" (click)="logout()">Odjavi se</button></div>
        } @else { <span class="status"><span class="status-dot" aria-hidden="true"></span>{{ api.loginMode() === 'oidc' ? 'Bezbedna prijava' : api.loginMode() === 'development' ? 'Lokalni razvoj' : 'Učitavanje prijave' }}</span> }
      </header>
      @if (sessionError()) { <p role="alert">{{ sessionError() }}</p> }
      <section class="heading"><div><p class="eyebrow">BOARD OF EUROPEAN STUDENTS OF TECHNOLOGY</p><h1>{{ section() === 'Moj BEST' ? 'Tvoj BEST, na jednom mestu.' : section() }}</h1>
        <p>{{ section() === 'Moj BEST' ? 'Poveži se sa zajednicom. Pronađi informacije. Pokreni ideje.' : 'Članovi, aktivnosti i odluke na jednom mestu.' }}</p></div><span class="workspace-badge"><svg class="portal-icon" [lucideIcon]="art.circle" aria-hidden="true"></svg> Interni portal</span></section>
      @if (section() === 'Moj BEST') {
        <section class="welcome rounded-xl"><div><span class="welcome-label">ZAJEDNO GRADIMO BEST</span><h2>Sve počinje od ljudi.</h2><p>Članstvo, timovi i zajedničke odluke — tvoj prostor za sledeći korak.</p><button class="cta" (click)="section.set('Članstvo')">Otvori članstvo <svg class="portal-icon" [lucideIcon]="art.arrow" aria-hidden="true"></svg></button></div><div class="welcome-art" aria-hidden="true"><span></span><span></span><span></span><svg class="portal-icon" [lucideIcon]="art.users" aria-hidden="true"></svg></div></section>
        <div class="section-title"><h2>Istraži portal</h2><span>Brzi pristup</span></div>
        <div class="dashboard-grid grid grid-cols-1 gap-5 md:grid-cols-2">
          @for (card of cards; track card.title) {
            <button class="card" (click)="section.set(card.target)">
              <div class="card-top"><span class="module-icon" [class]="'module-icon ' + card.tone"><svg class="portal-icon" [lucideIcon]="card.icon" aria-hidden="true"></svg></span><span class="module-state" [class.available]="card.target === 'Članstvo' || card.target === 'Skupština'">{{ card.target === 'Članstvo' || card.target === 'Skupština' ? 'Dostupno' : 'U pripremi' }}</span></div><h2>{{ card.title }}</h2><p>{{ card.description }}</p><span class="card-link">Otvori prostor <svg class="portal-icon" [lucideIcon]="art.arrowUp" aria-hidden="true"></svg></span>
            </button>
          }
        </div>
      } @else if (section() === 'Članstvo') {
        @if (api.session(); as session) {
          @if (api.loginMode() === 'oidc' && !api.hasRole('MEMBER')) {
            <form class="empty login" (submit)="claimInvitation($event)">
              <span class="login-icon" aria-hidden="true"><svg class="portal-icon" [lucideIcon]="art.lock" aria-hidden="true"></svg></span>
              <h2>Poveži BEST nalog sa članstvom</h2>
              <p>Unesi jednokratni kod koji si dobio/la od ovlašćenog člana BEST-a.</p>
              <label>Pozivni kod<input name="invitation" required minlength="40" maxlength="100" autocomplete="one-time-code"></label>
              <button class="cta" type="submit" [disabled]="claiming()">{{ claiming() ? 'Povezivanje…' : 'Aktiviraj članstvo' }}</button>
              @if (sessionError()) { <p role="alert">{{ sessionError() }}</p> }
            </form>
          } @else { <app-membership /> }
        }
        @else {
          @if (api.loginMode() === null) {
          <section class="empty login" role="status"><h2>Priprema prijave…</h2><p>Proveravamo način prijavljivanja.</p></section>
          } @else if (api.loginMode() === 'oidc') {
          <section class="empty login">
            <span class="login-icon" aria-hidden="true"><svg class="portal-icon" [lucideIcon]="art.lock" aria-hidden="true"></svg></span><h2>Dobro došli u BEST portal</h2>
            <p>Prijava se bezbedno obavlja preko BEST naloga.</p>
            <button class="cta" type="button" (click)="api.startLogin()">Prijavi se preko BEST naloga <svg class="portal-icon" [lucideIcon]="art.arrow" aria-hidden="true"></svg></button>
          </section>
          } @else {
          <form class="empty login" (submit)="login($event)">
            <span class="login-icon" aria-hidden="true"><svg class="portal-icon" [lucideIcon]="art.lock" aria-hidden="true"></svg></span><h2>Dobro došli u BEST portal</h2>
            <p>Koristite razvojni nalog koji je pripremio održavalac.</p>
            <label>Korisničko ime<input name="username" required autocomplete="username" placeholder="Unesite korisničko ime"></label>
            <label>Lozinka<input name="password" type="password" required autocomplete="current-password" placeholder="Unesite lozinku"></label>
            <button class="cta" type="submit" [disabled]="loggingIn()">{{ loggingIn() ? 'Prijavljivanje…' : 'Prijavi se' }} <svg class="portal-icon" [lucideIcon]="art.arrow" aria-hidden="true"></svg></button>
          </form>
          }
        }
      } @else if (section() === 'Glasanja') {
        @if (api.session(); as session) {
          @if (api.hasRole('MEMBER')) { <app-polls /> }
          @else { <section class="empty login"><h2>Glasanja su dostupna povezanim članovima</h2><p>Povežite BEST nalog sa evidencijom članstva ili se prijavite povezanim nalogom.</p></section> }
        } @else { <section class="empty login"><h2>Prijavite se za pristup glasanju</h2><p>Glasanja su namenjena članovima sa povezanim nalogom.</p></section> }
      } @else if (section() === 'Skupština') {
        @if (api.session(); as session) {
          @if (api.hasRole('MEMBER') || api.hasRole('IO') || api.hasRole('SECRETARY') || api.hasRole('HR') || api.hasRole('NO')) { <app-assembly /> }
          @else { <section class="empty login"><h2>Skupštinski prostor je namenjen povezanim nalozima</h2><p>Povežite BEST nalog sa članstvom radi pristupa objavljenim sednicama.</p></section> }
        } @else { <section class="empty login"><h2>Prijavite se za pristup sednicama</h2><p>Objavljene sednice i dnevni red dostupni su povezanim nalozima.</p></section> }
      } @else {
        <section class="empty placeholder-panel"><span class="login-icon" aria-hidden="true"><svg class="portal-icon" [lucideIcon]="art.sparkles" aria-hidden="true"></svg></span><h2>{{ section() }}</h2>
          <p>Ovaj prostor još nema podatke. Povezivanje poslovnih tokova je u izradi.</p>
          <button class="back" (click)="section.set('Moj BEST')">Nazad na Moj BEST</button>
        </section>
      }
    </main>
  `
})
class PortalComponent implements OnInit {
  readonly api = inject(PortalApi);
  readonly sessionError = signal('');
  readonly loggingIn = signal(false);
  readonly claiming = signal(false);
  ngOnInit(): void { void this.api.restoreSession(); }

  async login(event: Event): Promise<void> {
    event.preventDefault();
    if (this.loggingIn()) return;
    const form = event.target as HTMLFormElement;
    const data = new FormData(form);
    this.loggingIn.set(true);
    this.sessionError.set('');
    try {
      await this.api.login(String(data.get('username')), String(data.get('password')));
    } catch (error) {
      this.sessionError.set(error instanceof Error ? error.message : 'Prijava nije dostupna.');
    } finally {
      (form.elements.namedItem('password') as HTMLInputElement).value = '';
      this.loggingIn.set(false);
    }
  }

  async claimInvitation(event: Event): Promise<void> {
    event.preventDefault();
    if (this.claiming()) return;
    const form = event.target as HTMLFormElement;
    this.claiming.set(true); this.sessionError.set('');
    try {
      const token = String(new FormData(form).get('invitation') ?? '').trim();
      await this.api.claimMemberAccountInvitation(token);
      await this.api.restoreSession();
      if (!this.api.hasRole('MEMBER')) throw new Error('Veza je sačuvana, ali osvežavanje prava nije uspelo. Osvežite stranicu.');
      this.sessionError.set('Nalog je uspešno povezan sa članstvom.');
      form.reset();
    } catch (error) {
      this.sessionError.set(error instanceof Error ? error.message : 'Pozivnicu nije moguće iskoristiti.');
    } finally { this.claiming.set(false); }
  }

  async logout(): Promise<void> {
    try { await this.api.logout(); }
    catch { this.sessionError.set('Odjava nije uspela. Pokušajte ponovo.'); }
  }
  readonly sections = ['Moj BEST', 'Članstvo', 'Događaji', 'Glasanja', 'Skupština', 'Odluke', 'Dokumenti'];
  readonly icons = [LucideHouse, LucideUsers, LucideCalendar, LucideSquareCheck, LucideCalendar, LucideBadgeCheck, LucideFolder];
  readonly art = { users: LucideUsers, chevron: LucideChevronRight, circle: LucideCircle, arrow: LucideArrowRight, arrowUp: LucideArrowUpRight, lock: LucideLock, sparkles: LucideSparkles };
  readonly section = signal('Moj BEST');
  readonly cards = [
    { title: 'Članstvo', description: 'Naša zajednica: prijem, kategorije, mandati i departmani.', target: 'Članstvo', icon: LucideUsers, tone: 'blue' },
    { title: 'Događaji i timovi', description: 'Prostor za organizatore, timove i zajedničke projekte.', target: 'Događaji', icon: LucideCalendar, tone: 'orange' },
    { title: 'Centar za glasanja', description: 'Budući prostor za ankete i formalno odlučivanje.', target: 'Glasanja', icon: LucideSquareCheck, tone: 'green' },
    { title: 'Skupština', description: 'Sednice, dnevni red i kasnije potvrđene odluke.', target: 'Skupština', icon: LucideCalendar, tone: 'blue' },
    { title: 'Registar odluka', description: 'Budući pregled odluka, odgovornih osoba i rokova.', target: 'Odluke', icon: LucideBadgeCheck, tone: 'blue' }
  ];
}
bootstrapApplication(PortalComponent).catch(error => console.error(error));


