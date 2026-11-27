import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const SO = window.SO || {};

// ─── Simulation constants (mirror data/stages.ts) ───────────────────────────
const TARIFF = 0.92;
const SUN_HOURS = 4.6;
const KWH_PER_KWP_MONTH = SUN_HOURS * 30 * 0.78; // ≈ 107.6
const COST_PER_KWP = 4200;
const MIN_BILL_KWH = 50;
const CO2_PER_KWH = 0.0817;

const LEAD_STAGES = [
  { id: 'novo', color: '#465fff' },
  { id: 'contatado', color: '#0ba5ec' },
  { id: 'proposta', color: '#f79009' },
  { id: 'fechado', color: '#12b76a' },
  { id: 'perdido', color: '#f04438' },
];
const getLeadStage = (id) => LEAD_STAGES.find((s) => s.id === id) || LEAD_STAGES[0];
const PROPOSAL_STATUSES = ['rascunho', 'enviada', 'aceita', 'recusada'];
const PROJECT_STATUSES = ['homologacao', 'instalacao', 'concluido'];
const PROJECT_TIMELINE = PROJECT_STATUSES;

// ─── Formatting — ported from solar/react src/lib/format.ts ─────────────────
// All monetary amounts are BRL; only the locale separators change with the UI lang.
const LOCALE_MAP = { 'pt-BR': 'pt-BR', en: 'en-US', es: 'es-ES' };
const localeOf = (lang) => LOCALE_MAP[lang] || 'pt-BR';

function formatCurrency(value, lang = 'pt-BR') {
  return new Intl.NumberFormat(localeOf(lang), {
    style: 'currency',
    currency: 'BRL',
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  }).format(value);
}
function formatCompactCurrency(value, lang = 'pt-BR') {
  return new Intl.NumberFormat(localeOf(lang), {
    style: 'currency',
    currency: 'BRL',
    notation: 'compact',
    maximumFractionDigits: 1,
  }).format(value);
}
function formatKwh(value, lang = 'pt-BR', digits = 0) {
  const n = new Intl.NumberFormat(localeOf(lang), {
    minimumFractionDigits: digits,
    maximumFractionDigits: digits,
  }).format(value);
  return `${n} kWh`;
}
function formatKwp(value, lang = 'pt-BR') {
  const n = new Intl.NumberFormat(localeOf(lang), {
    minimumFractionDigits: 1,
    maximumFractionDigits: 2,
  }).format(value);
  return `${n} kWp`;
}
function formatPercent(value, lang = 'pt-BR', digits = 1) {
  const n = new Intl.NumberFormat(localeOf(lang), {
    minimumFractionDigits: digits,
    maximumFractionDigits: digits,
  }).format(value);
  return `${n}%`;
}
function formatCo2(kg, lang = 'pt-BR') {
  const locale = localeOf(lang);
  if (kg >= 1000) {
    const t = new Intl.NumberFormat(locale, { maximumFractionDigits: 1 }).format(kg / 1000);
    return `${t} t`;
  }
  const n = new Intl.NumberFormat(locale, { maximumFractionDigits: 0 }).format(kg);
  return `${n} kg`;
}
function formatPayback(months, lang = 'pt-BR') {
  const years = Math.floor(months / 12);
  const rest = Math.round(months % 12);
  const yLabel = lang === 'en' ? 'y' : 'a';
  const mLabel = lang === 'en' ? 'mo' : 'm';
  if (years <= 0) return `${rest}${mLabel}`;
  if (rest === 0) return `${years}${yLabel}`;
  return `${years}${yLabel} ${rest}${mLabel}`;
}
function formatDate(iso, lang = 'pt-BR') {
  return new Intl.DateTimeFormat(localeOf(lang), { dateStyle: 'medium' }).format(new Date(iso));
}
function formatMonth(iso, lang = 'pt-BR') {
  return new Intl.DateTimeFormat(localeOf(lang), { month: 'short', year: '2-digit' }).format(new Date(iso));
}
function formatDay(iso, lang = 'pt-BR') {
  return new Intl.DateTimeFormat(localeOf(lang), { day: '2-digit', month: 'short' }).format(new Date(iso));
}
function deltaColor(value) {
  if (value > 0) return 'text-success-600 dark:text-success-500';
  if (value < 0) return 'text-error-600 dark:text-error-500';
  return 'text-muted';
}

// ─── Simulator — ported from query.ts simulate() ────────────────────────────
function simulate(bill, panelWp = 550) {
  const safeBill = Math.max(bill, 0);
  const consumptionKwh = Math.max(safeBill / TARIFF, 0);
  const targetGen = Math.max(consumptionKwh - MIN_BILL_KWH, consumptionKwh * 0.95);
  const kwpRaw = targetGen / KWH_PER_KWP_MONTH;
  const panels = Math.max(1, Math.round((kwpRaw * 1000) / panelWp));
  const kwp = Math.round(((panels * panelWp) / 1000) * 100) / 100;
  const generation = Math.round(kwp * KWH_PER_KWP_MONTH);
  const investment = Math.round(kwp * COST_PER_KWP);
  const offsetKwh = Math.min(generation, Math.max(consumptionKwh - MIN_BILL_KWH, 0));
  const monthlySaving = Math.round(offsetKwh * TARIFF);
  const annualSaving = monthlySaving * 12;
  const paybackMonths = monthlySaving > 0 ? Math.round(investment / monthlySaving) : 0;
  const saving25y = Math.round(annualSaving * 25 - investment);
  const co2PerYear = Math.round(generation * 12 * CO2_PER_KWH);
  return {
    consumptionKwh: Math.round(consumptionKwh),
    kwp,
    panels,
    generation,
    investment,
    monthlySaving,
    annualSaving,
    paybackMonths,
    saving25y,
    co2PerYear,
  };
}

function paybackSeries(result, years = 6) {
  const out = [];
  for (let y = 0; y <= years; y++) {
    out.push({ date: String(y), value: result.annualSaving * y - result.investment });
  }
  return out;
}

// ─── Lead filtering / pipeline ───────────────────────────────────────────────
const EMPTY_LEAD_FILTERS = { query: '', status: '', origin: '' };
const EMPTY_PROPOSAL_FILTERS = { query: '', status: '' };

function filterLeads(list, f) {
  const q = (f.query || '').trim().toLowerCase();
  return list.filter((l) => {
    if (q && !(l.name.toLowerCase().includes(q) || l.city.toLowerCase().includes(q) || l.email.toLowerCase().includes(q)))
      return false;
    if (f.status && l.status !== f.status) return false;
    if (f.origin && l.origin !== f.origin) return false;
    return true;
  });
}

function leadsByStage(list) {
  const out = {};
  LEAD_STAGES.forEach((s) => (out[s.id] = []));
  for (const l of list) (out[l.status] ||= []).push(l);
  return out;
}

function funnel(list) {
  const order = ['novo', 'contatado', 'proposta', 'fechado'];
  const byStage = leadsByStage(list);
  const reached = {
    novo: list.filter((l) => l.status !== 'perdido').length,
    contatado: byStage.contatado.length + byStage.proposta.length + byStage.fechado.length,
    proposta: byStage.proposta.length + byStage.fechado.length,
    fechado: byStage.fechado.length,
    perdido: byStage.perdido.length,
  };
  return order.map((status) => ({ status, count: reached[status] }));
}

function filterProposals(list, f) {
  const q = (f.query || '').trim().toLowerCase();
  return list.filter((p) => {
    if (q && !(p.client.toLowerCase().includes(q) || p.city.toLowerCase().includes(q))) return false;
    if (f.status && p.status !== f.status) return false;
    return true;
  });
}

function proposalsByStatus(list) {
  return PROPOSAL_STATUSES.map((status) => ({ status, count: list.filter((p) => p.status === status).length }));
}

// ─── Dashboard metrics ────────────────────────────────────────────────────────
function isSameMonth(iso) {
  const d = new Date(iso);
  const now = new Date();
  return d.getFullYear() === now.getFullYear() && d.getMonth() === now.getMonth();
}

function computeMetrics(leads, proposals, systems) {
  const sent = proposals.filter((p) => p.status === 'enviada' || p.status === 'aceita' || p.status === 'recusada');
  const accepted = proposals.filter((p) => p.status === 'aceita');
  const conversion = sent.length > 0 ? (accepted.length / sent.length) * 100 : 0;
  return {
    leads: leads.length,
    newLeads: leads.filter((l) => isSameMonth(l.createdAt)).length,
    proposalsSent: proposals.filter((p) => p.status === 'enviada').length,
    conversion,
    kwpSold: Math.round(accepted.reduce((s, p) => s + p.kwp, 0) * 10) / 10,
    totalGeneration: systems.reduce((s, m) => s + m.monthlyKwh, 0),
    totalSavings: systems.reduce((s, m) => s + m.savings, 0),
    co2Avoided: systems.reduce((s, m) => s + m.co2Avoided, 0),
  };
}

// ─── Generation series ─────────────────────────────────────────────────────────
function monthKey(d) {
  return new Date(Date.UTC(d.getFullYear(), d.getMonth(), 1)).toISOString();
}

function generationSeries(systems, back = 11) {
  const now = new Date();
  const seasonal = [1.12, 1.08, 1.04, 0.96, 0.88, 0.82, 0.85, 0.92, 1.0, 1.06, 1.1, 1.14];
  const base = systems.reduce((s, m) => s + m.monthlyKwh, 0);
  const out = [];
  for (let offset = -back; offset <= 0; offset++) {
    const d = new Date(now.getFullYear(), now.getMonth() + offset, 1);
    out.push({ date: monthKey(d), value: Math.round(base * seasonal[d.getMonth()]) });
  }
  return out;
}

function dailySeries(system, days = 30) {
  const out = [];
  const avg = system.monthlyKwh / 30;
  let seed = system.id.length * 97 + 13;
  const rnd = () => {
    seed = (seed * 1103515245 + 12345) & 0x7fffffff;
    return seed / 0x7fffffff;
  };
  const now = new Date();
  for (let i = days - 1; i >= 0; i--) {
    const d = new Date(now.getFullYear(), now.getMonth(), now.getDate() - i);
    const wobble = 0.7 + rnd() * 0.6;
    out.push({ date: d.toISOString(), value: Math.round(avg * wobble) });
  }
  return out;
}

function paginate(list, page, pageSize) {
  const total = list.length;
  const pageCount = Math.max(1, Math.ceil(total / pageSize));
  const safePage = Math.min(Math.max(1, page), pageCount);
  const start = (safePage - 1) * pageSize;
  return { rows: list.slice(start, start + pageSize), total, page: safePage, pageCount };
}

// ─── Status pill config (mirror solar/StatusPill.tsx) ────────────────────────
const LEAD_PILL = {
  novo: { color: 'brand', icon: 'plus-circle' },
  contatado: { color: 'gray', icon: 'phone' },
  proposta: { color: 'warning', icon: 'file-text' },
  fechado: { color: 'success', icon: 'check-circle' },
  perdido: { color: 'error', icon: 'x' },
};
const PROPOSAL_PILL = {
  rascunho: { color: 'gray', icon: 'edit' },
  enviada: { color: 'brand', icon: 'send' },
  aceita: { color: 'success', icon: 'check-circle' },
  recusada: { color: 'error', icon: 'x' },
};
const PROJECT_PILL = {
  homologacao: { color: 'warning', icon: 'file-text' },
  instalacao: { color: 'brand', icon: 'solar-panel' },
  concluido: { color: 'success', icon: 'check-circle' },
};
function statusPill(kind, status) {
  const map = kind === 'lead' ? LEAD_PILL : kind === 'proposal' ? PROPOSAL_PILL : PROJECT_PILL;
  return map[status] || { color: 'gray', icon: 'info' };
}

// Soft-badge Tailwind classes for a pill color (mirror ui/Badge.tsx SOFT map).
const PILL_SOFT = {
  brand: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
  success: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
  warning: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
  error: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
  gray: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
};
function pillClass(kind, status) {
  return PILL_SOFT[statusPill(kind, status).color] || PILL_SOFT.gray;
}
window.soPillClass = pillClass;

// ─── i18n magics ──────────────────────────────────────────────────────────────
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};
Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('tArray', () => (key) => {
  touchLang();
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compactCurrency', () => (value) => {
  touchLang();
  return formatCompactCurrency(value, i18n.lang);
});
Alpine.magic('kwh', () => (value, digits) => {
  touchLang();
  return formatKwh(value, i18n.lang, digits);
});
Alpine.magic('kwp', () => (value) => {
  touchLang();
  return formatKwp(value, i18n.lang);
});
Alpine.magic('percent', () => (value, digits) => {
  touchLang();
  return formatPercent(value, i18n.lang, digits);
});
Alpine.magic('co2', () => (kg) => {
  touchLang();
  return formatCo2(kg, i18n.lang);
});
Alpine.magic('payback', () => (months) => {
  touchLang();
  return formatPayback(months, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('month', () => (iso) => {
  touchLang();
  return formatMonth(iso, i18n.lang);
});

// ─── UI store — key: so-ui (theme, lang, sidebar, toasts, cookies) ───────────
let toastId = 0;
const savedUi = load('so-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('so-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: so-auth (demo consultor@solar.com / demo123) ──────────
Alpine.store('auth', {
  user: load('so-auth', { user: null }).user ?? null,

  init() {
    if (SO.user && !this.user) {
      this.user = SO.user;
    }
    Alpine.effect(() => {
      this.user;
      save('so-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Solar store — key: so-solar ─────────────────────────────────────────────
// Mirrors solar/react stores/solar.ts: leads/proposals/projects/systems/clients/
// equipment + addLead/setLeadStatus/createProposal/setProposalStatus/
// advanceProjectStatus + filters.
let seq = 0;
const uid = (prefix) => `${prefix}-new-${Date.now()}-${++seq}`;

const savedSolar = load('so-solar', {});
Alpine.store('solar', {
  leads: savedSolar.leads ?? (SO.leads || []),
  proposals: savedSolar.proposals ?? (SO.proposals || []),
  projects: savedSolar.projects ?? (SO.projects || []),
  systems: savedSolar.systems ?? (SO.systems || []),
  clients: savedSolar.clients ?? (SO.clients || []),
  equipment: SO.equipment || [],
  leadFilters: savedSolar.leadFilters ?? { ...EMPTY_LEAD_FILTERS },
  proposalFilters: savedSolar.proposalFilters ?? { ...EMPTY_PROPOSAL_FILTERS },

  init() {
    Alpine.effect(() => {
      this.leads.length;
      this.proposals.length;
      this.projects.length;
      JSON.stringify(this.leadFilters);
      JSON.stringify(this.proposalFilters);
      save('so-solar', {
        leads: this.leads,
        proposals: this.proposals,
        projects: this.projects,
        systems: this.systems,
        clients: this.clients,
        leadFilters: this.leadFilters,
        proposalFilters: this.proposalFilters,
      });
    });
  },

  // ---- Leads ----
  addLead(draft) {
    const lead = {
      id: uid('lead'),
      name: draft.name,
      email: draft.email,
      phone: draft.phone,
      city: draft.city,
      state: draft.state,
      bill: Math.abs(Number(draft.bill)),
      roof: draft.roof,
      status: 'novo',
      origin: draft.origin,
      createdAt: new Date().toISOString(),
      note: draft.note || undefined,
    };
    this.leads.unshift(lead);
    return lead;
  },
  setLeadStatus(id, status) {
    const i = this.leads.findIndex((l) => l.id === id);
    if (i !== -1) this.leads.splice(i, 1, { ...this.leads[i], status });
  },
  updateLead(id, patch) {
    const i = this.leads.findIndex((l) => l.id === id);
    if (i !== -1) this.leads.splice(i, 1, { ...this.leads[i], ...patch });
  },
  removeLead(id) {
    this.leads = this.leads.filter((l) => l.id !== id);
  },

  // ---- Proposals ----
  createProposal(draft) {
    const proposal = { id: uid('prop'), ...draft, createdAt: new Date().toISOString() };
    this.proposals.unshift(proposal);
    const lead = this.leads.find((l) => l.id === draft.leadId);
    if (lead && (lead.status === 'novo' || lead.status === 'contatado')) {
      this.setLeadStatus(lead.id, 'proposta');
    }
    return proposal;
  },
  updateProposal(id, patch) {
    const i = this.proposals.findIndex((p) => p.id === id);
    if (i !== -1) this.proposals.splice(i, 1, { ...this.proposals[i], ...patch });
  },
  setProposalStatus(id, status) {
    this.updateProposal(id, { status });
    if (status === 'aceita') {
      const prop = this.proposals.find((p) => p.id === id);
      if (prop) this.setLeadStatus(prop.leadId, 'fechado');
    }
  },
  removeProposal(id) {
    this.proposals = this.proposals.filter((p) => p.id !== id);
  },

  // ---- Projects ----
  advanceProjectStatus(id) {
    const i = this.projects.findIndex((p) => p.id === id);
    if (i === -1) return;
    const p = this.projects[i];
    const idx = PROJECT_STATUSES.indexOf(p.status);
    const next = PROJECT_STATUSES[Math.min(idx + 1, PROJECT_STATUSES.length - 1)];
    const progress = next === 'concluido' ? 100 : next === 'instalacao' ? Math.max(p.progress, 60) : p.progress;
    this.projects.splice(i, 1, { ...p, status: next, progress });
  },

  // ---- Filters ----
  setLeadFilters(patch) {
    this.leadFilters = { ...this.leadFilters, ...patch };
  },
  resetLeadFilters() {
    this.leadFilters = { ...EMPTY_LEAD_FILTERS };
  },
  setProposalFilters(patch) {
    this.proposalFilters = { ...this.proposalFilters, ...patch };
  },
  resetProposalFilters() {
    this.proposalFilters = { ...EMPTY_PROPOSAL_FILTERS };
  },

  // ---- Helpers ----
  panels() {
    return this.equipment.filter((e) => e.kind === 'painel');
  },
  inverters() {
    return this.equipment.filter((e) => e.kind === 'inversor');
  },
});

// ─── Simulator store — key: so-sim ────────────────────────────────────────────
const DEFAULT_SIM_INPUTS = { bill: 450, city: '', roof: 'ceramico' };
const savedSim = load('so-sim', {});
Alpine.store('sim', {
  inputs: savedSim.inputs ?? { ...DEFAULT_SIM_INPUTS },
  result: simulate((savedSim.inputs ?? DEFAULT_SIM_INPUTS).bill),

  init() {
    Alpine.effect(() => {
      JSON.stringify(this.inputs);
      save('so-sim', { inputs: this.inputs });
    });
  },
  setBill(bill) {
    this.inputs = { ...this.inputs, bill: Number(bill) };
    this.result = simulate(Number(bill));
  },
  setCity(city) {
    this.inputs = { ...this.inputs, city };
  },
  setRoof(roof) {
    this.inputs = { ...this.inputs, roof };
  },
  setInputs(patch) {
    this.inputs = { ...this.inputs, ...patch };
    this.result = simulate(this.inputs.bill);
  },
  recompute() {
    this.result = simulate(this.inputs.bill);
  },
  reset() {
    this.inputs = { ...DEFAULT_SIM_INPUTS };
    this.result = simulate(DEFAULT_SIM_INPUTS.bill);
  },
});

// ─── Shared helpers exposed to x-data components ─────────────────────────────
window.soHelpers = {
  // constants
  KWH_PER_KWP_MONTH,
  COST_PER_KWP,
  LEAD_STAGES,
  PROPOSAL_STATUSES,
  PROJECT_STATUSES,
  PROJECT_TIMELINE,
  EMPTY_LEAD_FILTERS,
  EMPTY_PROPOSAL_FILTERS,
  getLeadStage,
  // query
  simulate,
  paybackSeries,
  filterLeads,
  leadsByStage,
  funnel,
  filterProposals,
  proposalsByStatus,
  computeMetrics,
  generationSeries,
  dailySeries,
  paginate,
  // pills
  statusPill,
  // formatters (bound to active lang)
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompactCurrency: (v) => formatCompactCurrency(v, i18n.lang),
  formatKwh: (v, d) => formatKwh(v, i18n.lang, d),
  formatKwp: (v) => formatKwp(v, i18n.lang),
  formatPercent: (v, d) => formatPercent(v, i18n.lang, d),
  formatCo2: (v) => formatCo2(v, i18n.lang),
  formatPayback: (v) => formatPayback(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatMonth: (iso) => formatMonth(iso, i18n.lang),
  formatDay: (iso) => formatDay(iso, i18n.lang),
  deltaColor,
};

// ─── Proposal create/edit form state (mirrors ProposalFormModal.tsx) ─────────
// Returns a reusable controller for the proposal modal. Pass the Alpine `store`
// reference and toast `ui` at call time via window.Alpine.store inside methods.
window.soProposalForm = function () {
  const blank = (proposal, lead) => {
    const seed = lead ? simulate(lead.bill) : null;
    const panels = (window.SO.equipment || []).filter((e) => e.kind === 'painel');
    const inverters = (window.SO.equipment || []).filter((e) => e.kind === 'inversor');
    return {
      client: proposal?.client ?? lead?.name ?? '',
      city: proposal?.city ?? lead?.city ?? '',
      kwp: proposal?.kwp ?? seed?.kwp ?? 5,
      panels: proposal?.panels ?? seed?.panels ?? 9,
      panelModel: proposal?.panelModel ?? (panels[0] ? `${panels[0].brand} ${panels[0].model}` : ''),
      inverter: proposal?.inverter ?? (inverters[0] ? `${inverters[0].brand} ${inverters[0].model}` : ''),
      investment: proposal?.investment ?? seed?.investment ?? 21000,
      monthlySaving: proposal?.monthlySaving ?? seed?.monthlySaving ?? 400,
      annualSaving: proposal?.annualSaving ?? seed?.annualSaving ?? 4800,
      paybackMonths: proposal?.paybackMonths ?? seed?.paybackMonths ?? 52,
      generation: proposal?.generation ?? seed?.generation ?? 540,
      status: proposal?.status ?? 'rascunho',
    };
  };
  return {
    open: false,
    editing: false,
    proposal: null,
    lead: null,
    form: blank(null, null),
    create(lead = null) {
      this.editing = false;
      this.proposal = null;
      this.lead = lead;
      this.form = blank(null, lead);
      this.open = true;
    },
    edit(proposal) {
      this.editing = true;
      this.proposal = proposal;
      this.lead = null;
      this.form = blank(proposal, null);
      this.open = true;
    },
    close() {
      this.open = false;
    },
    recalc() {
      const kwp = Number(this.form.kwp) || 0;
      this.form.generation = Math.round(kwp * KWH_PER_KWP_MONTH);
      this.form.investment = Math.round(kwp * COST_PER_KWP);
      this.form.monthlySaving = Math.round(this.form.generation * 0.92);
      this.form.annualSaving = this.form.monthlySaving * 12;
      this.form.paybackMonths = this.form.monthlySaving > 0 ? Math.round(this.form.investment / this.form.monthlySaving) : 0;
      this.form.panels = Math.max(1, Math.round((kwp * 1000) / 550));
    },
    submit() {
      const store = window.Alpine.store('solar');
      const ui = window.Alpine.store('ui');
      const payload = {
        ...this.form,
        kwp: Number(this.form.kwp),
        panels: Number(this.form.panels),
        investment: Number(this.form.investment),
        monthlySaving: Number(this.form.monthlySaving),
        annualSaving: Number(this.form.annualSaving),
        paybackMonths: Number(this.form.paybackMonths),
        generation: Number(this.form.generation),
      };
      if (this.editing && this.proposal) {
        store.updateProposal(this.proposal.id, payload);
        ui.notifySuccess(window.I18n.t('proposalForm.updated'));
      } else {
        store.createProposal({ leadId: this.lead?.id ?? '', ...payload });
        ui.notifySuccess(window.I18n.t('proposalForm.created'));
      }
      this.open = false;
    },
  };
};

// ─── ApexCharts theme-aware factory (mirrors ui/ApexChart.tsx) ───────────────
// ApexCharts is loaded via CDN per chart page (@push('head')).
window.soChart = {
  base() {
    const dark = !!(Alpine.store('ui') && Alpine.store('ui').darkMode);
    const fg = dark ? '#98a2b3' : '#667085';
    const grid = dark ? '#1f2937' : '#e4e7ec';
    return {
      chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
      colors: ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec'],
      grid: { borderColor: grid, strokeDashArray: 4 },
      tooltip: { theme: dark ? 'dark' : 'light' },
      legend: { labels: { colors: fg } },
      dataLabels: { enabled: false },
      stroke: { curve: 'smooth', width: 2 },
    };
  },
};

document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
