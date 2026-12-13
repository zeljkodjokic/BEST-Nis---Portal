import { Injectable, signal } from '@angular/core';

export interface PortalSession {
  username: string;
  authorities: string[];
}
export type LoginMode = 'oidc' | 'development';
export type Stage = 'APPLICANT' | 'OBSERVER' | 'IO_PENDING' | 'READY_FOR_REGISTER' | 'MEMBER' | 'REJECTED';
export interface Admission {
  id: string;
  firstName: string;
  lastName: string;
  description: string;
  stage: Stage;
  version: number;
  createdAt: string;
}
export interface AdmissionEvent {
  version: number;
  action: string;
  actor: string;
  decisionReference: string;
  createdAt: string;
}

export type MemberCategory = 'YOUNG' | 'REGULAR' | 'ALUMNI' | 'HONORARY';
export interface MemberSummary {
  id: string;
  firstName: string;
  lastName: string;
  category: MemberCategory;
  registeredAt: string;
}
export interface Member extends MemberSummary {
  email: string;
  phone: string;
  version: number;
}
export interface MemberEvent {
  version: number;
  action: string;
  category: MemberCategory;
  actor: string;
  reference: string;
  createdAt: string;
}
export interface MemberAccountLink {
  memberId: string;
  identity: { issuer: string; subject: string; linkedAt: string; linkedBy: string; reference: string } | null;
  history: { action: 'LINKED' | 'UNLINKED'; issuer: string; subject: string; actor: string;
    reference: string; createdAt: string }[];
}

export interface OrganizationPosition {
  code: string; board: 'IO' | 'NO'; label: string; department: string | null;
}
export interface OrganizationMandate {
  id: string; positionCode: string; board: 'IO' | 'NO'; label: string;
  startsOn: string; endsOn: string; reference: string; version: number; voided: boolean;
}
export interface DepartmentMembership {
  id: string; department: string; startsOn: string; endsOn: string | null;
  approvingMandateId: string; reference: string; version: number; voided: boolean;
}
export interface DepartmentHead {
  id: string; memberId: string; firstName: string; lastName: string;
  label: string; startsOn: string; endsOn: string;
}
export interface OrganizationEvent {
  entityId: string; entityType: 'MANDATE' | 'DEPARTMENT'; version: number; action: string;
  actor: string; reference: string; assignmentCode: string;
  startsOn: string; endsOn: string | null; createdAt: string;
}
export interface OrganizationProfile {
  mandates: OrganizationMandate[];
  departments: DepartmentMembership[];
  history: OrganizationEvent[];
}

export interface HrVotingEntitlement {
  id: string; departmentMembershipId: string; startsOn: string; endsOn: string | null;
  effectiveEndsOn: string | null; reference: string; version: number; voided: boolean;
  status: 'ACTIVE' | 'SCHEDULED' | 'ENDED' | 'VOIDED' | 'MEMBERSHIP_VOIDED' | 'OUTSIDE_MEMBERSHIP' | 'INELIGIBLE_CATEGORY';
}
export interface HrVotingEvent {
  entityId: string; version: number; action: 'GRANTED' | 'ENDED' | 'VOIDED';
  actor: string; reference: string; startsOn: string; endsOn: string | null; createdAt: string;
}
export interface HrVotingProfile {
  asOf: string; hasVotingRight: boolean; eligibleForAdmission: boolean;
  entitlements: HrVotingEntitlement[]; history: HrVotingEvent[];
}
export type PollAudienceType = 'ALL_MEMBERS' | 'CATEGORY' | 'BOARD' | 'DEPARTMENT' | 'PERSON';
export interface PollQuestion { id: string; prompt: string; minChoices: number; maxChoices: number; options: { id: string; label: string; votes: number | null }[]; }
export interface PollDetail { id: string; title: string; description: string; status: 'DRAFT'|'OPEN'|'CLOSED'|'CANCELLED'; createdBy: string; closesAt: string; eligible: number|null; voted: number|null; majorityThreshold: number|null; hasVoted: boolean; creator: boolean; questions: PollQuestion[]; }
export interface PollSummary { id: string; title: string; description: string; status: PollDetail['status']; closesAt: string; createdBy: string; eligible: number|null; voted: number|null; }
export type AssemblyMeetingType = 'ORDINARY'|'EXTRAORDINARY'|'VIRTUAL';
export type AssemblyMeetingStatus = 'DRAFT'|'ANNOUNCED'|'CANCELLED'|'COMPLETED';
export interface AssemblyMeetingSummary { id:string; title:string; type:AssemblyMeetingType; scheduledAt:string; status:AssemblyMeetingStatus; }
export interface AssemblyAgendaItem { id:string; position:number; title:string; description:string; createdBy:string; createdAt:string; }
export interface AssemblyMeeting { id:string; title:string; type:AssemblyMeetingType; scheduledAt:string; location:string; status:AssemblyMeetingStatus; noticeReference:string|null; cancellationReference:string|null; createdBy:string; version:number; creator:boolean; agenda:AssemblyAgendaItem[]; }

@Injectable({ providedIn: 'root' })
export class PortalApi {
  readonly session = signal<PortalSession | null>(null);
  readonly loginMode = signal<LoginMode | null>(null);
  hasRole(role:string):boolean{return this.session()?.authorities.includes('ROLE_'+role)??false;}
  async restoreSession():Promise<void>{try{const mode=await this.request<{mode:LoginMode}>('/session/login-mode');this.loginMode.set(mode.mode);}catch{}try{this.session.set(await this.request<PortalSession>('/session'));}catch{this.session.set(null);}}
  startLogin():void{window.location.assign('/oauth2/authorization/keycloak');}
  async login(username:string,password:string):Promise<void>{await this.request<void>('/session/login',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams({username,password})});this.session.set(await this.request<PortalSession>('/session'));}
  async logout():Promise<void>{await this.request<void>('/session/logout',{method:'POST'});this.session.set(null);}
  list(page:number):Promise<Admission[]>{return this.request('/admissions?page='+page);}
  create(firstName:string,lastName:string,description:string):Promise<Admission>{return this.post('/admissions',{firstName,lastName,description});}
  history(id:string):Promise<AdmissionEvent[]>{return this.request('/admissions/'+encodeURIComponent(id)+'/history');}
  members(search:string,category:string,page:number):Promise<MemberSummary[]>{const q=new URLSearchParams({search,page:String(page)});if(category)q.set('category',category);return this.request('/members?'+q);}
  member(id:string):Promise<Member>{return this.request('/members/'+encodeURIComponent(id));}
  memberHistory(id:string):Promise<MemberEvent[]>{return this.request('/members/'+encodeURIComponent(id)+'/history');}
  memberAccountLink(id:string):Promise<MemberAccountLink>{return this.request('/members/'+encodeURIComponent(id)+'/account-link');}
  unlinkMemberAccount(id:string,reference:string):Promise<MemberAccountLink>{return this.request('/members/'+encodeURIComponent(id)+'/account-link',{method:'DELETE',headers:{'Content-Type':'application/json'},body:JSON.stringify({reference})});}
  createMemberAccountInvitation(id:string,reference:string):Promise<{token:string;expiresAt:string}>{return this.post('/members/'+encodeURIComponent(id)+'/account-link/invitation',{reference});}
  claimMemberAccountInvitation(invitation:string):Promise<{memberId:string}>{return this.post('/session/member-link/claim',{invitation});}
  updateMember(member:Member,fields:object):Promise<Member>{return this.request('/members/'+encodeURIComponent(member.id),{method:'PUT',headers:{'Content-Type':'application/json'},body:JSON.stringify({...fields,version:member.version})});}
  changeMemberCategory(member:Member,category:string,reference:string):Promise<Member>{return this.post('/members/'+encodeURIComponent(member.id)+'/category',{version:member.version,category,reference});}
  organization(memberId:string):Promise<OrganizationProfile>{return this.request('/members/'+encodeURIComponent(memberId)+'/organization');}
  organizationPositions():Promise<OrganizationPosition[]>{return this.request('/organization/positions');}
  hrVoting(memberId:string):Promise<HrVotingProfile>{return this.request('/members/'+encodeURIComponent(memberId)+'/hr-voting');}
  grantHrVoting(memberId:string,body:object):Promise<HrVotingProfile>{return this.post('/members/'+encodeURIComponent(memberId)+'/hr-voting',body);}
  changeHrVoting(id:string,voided:boolean,body:object):Promise<HrVotingProfile>{return this.post('/organization/hr-voting/'+encodeURIComponent(id)+(voided?'/void':'/end'),body);}
  polls():Promise<PollSummary[]>{return this.request('/polls');}
  poll(id:string):Promise<PollDetail>{return this.request('/polls/'+encodeURIComponent(id));}
  createPoll(body:object):Promise<PollDetail>{return this.post('/polls',body);}
  pollAction(id:string,action:'open'|'close'|'cancel'):Promise<PollDetail>{return this.post('/polls/'+encodeURIComponent(id)+'/'+action,{});}
  votePoll(id:string,answers:{questionId:string;optionIds:string[]}[]):Promise<PollDetail>{return this.post('/polls/'+encodeURIComponent(id)+'/vote',{answers});}
  assemblyMeetings():Promise<AssemblyMeetingSummary[]>{return this.request('/assembly/meetings');}
  assemblyMeeting(id:string):Promise<AssemblyMeeting>{return this.request('/assembly/meetings/'+encodeURIComponent(id));}
  createAssemblyMeeting(body:object):Promise<AssemblyMeeting>{return this.post('/assembly/meetings',body);}
  updateAssemblyMeeting(id:string,body:object):Promise<AssemblyMeeting>{return this.request('/assembly/meetings/'+encodeURIComponent(id),{method:'PUT',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});}
  addAssemblyAgendaItem(id:string,body:object):Promise<AssemblyMeeting>{return this.post('/assembly/meetings/'+encodeURIComponent(id)+'/agenda',body);}
  updateAssemblyAgendaItem(id:string,itemId:string,body:object):Promise<AssemblyMeeting>{return this.request('/assembly/meetings/'+encodeURIComponent(id)+'/agenda/'+encodeURIComponent(itemId),{method:'PUT',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});}
  deleteAssemblyAgendaItem(id:string,itemId:string):Promise<AssemblyMeeting>{return this.request('/assembly/meetings/'+encodeURIComponent(id)+'/agenda/'+encodeURIComponent(itemId),{method:'DELETE'});}
  assemblyMeetingAction(id:string,action:'announce'|'cancel',body:object):Promise<AssemblyMeeting>{return this.post('/assembly/meetings/'+encodeURIComponent(id)+'/'+action,body);}
  departmentHeads(department:string,on:string):Promise<DepartmentHead[]>{return this.request('/organization/heads?'+new URLSearchParams({department,on}));}
  assignOrganization(memberId:string,mandate:boolean,body:object):Promise<OrganizationProfile>{const collection=mandate?'mandates':'departments';return this.post('/members/'+encodeURIComponent(memberId)+'/'+collection,body);}
  changeOrganization(mandate:boolean,id:string,voided:boolean,body:object):Promise<OrganizationProfile>{const collection=mandate?'mandates':'departments';return this.post('/organization/'+collection+'/'+encodeURIComponent(id)+(voided?'/void':'/end'),body);}
  decide(record:Admission,endpoint:string,fields:object):Promise<Admission>{return this.post('/admissions/'+encodeURIComponent(record.id)+'/'+endpoint,{version:record.version,...fields});}
  private post<T>(path:string,body:object):Promise<T>{return this.request(path,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(body)});}
  private async request<T>(path:string,options:RequestInit={}):Promise<T>{const headers=new Headers(options.headers);if(['POST','PUT','DELETE'].includes(options.method??'')){const tokenResponse=await fetch('/api/v1/session/csrf',{credentials:'same-origin'});if(!tokenResponse.ok)throw new Error('Nije moguće pripremiti zahtev. Pokušajte ponovo.');const token=await tokenResponse.json() as {headerName:string;token:string};headers.set(token.headerName,token.token);}const response=await fetch('/api/v1'+path,{...options,headers,credentials:'same-origin'});if(response.status===401){this.session.set(null);throw new Error('Prijavite se da biste nastavili.');}if(response.status===403)throw new Error('Nemate dozvolu za ovu radnju.');if(response.status===409){const problem=await response.json().catch(()=>null);throw new Error(typeof problem?.detail==='string'?problem.detail:'Predmet je izmenjen. Osvežite pregled.');}if(!response.ok)throw new Error('Zahtev nije uspeo. Proverite unos i pokušajte ponovo.');if(response.status===204)return undefined as T;return response.json() as Promise<T>;}
}
