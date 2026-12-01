/** Generates ordinary, editable HTML files. No framework or build step is required to run them. */
import fs from "node:fs/promises";
import path from "node:path";
import { fileURLToPath } from "node:url";
const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), "..");
let base = "";
const icon = (name, cls = "") =>
  `<img class="icon ${cls}" src="${base}assets/icons/${name}.svg" alt="" aria-hidden="true">`;
const brand = () =>
  `<a class="brand" href="${base}index.html" aria-label="Pechpunt, naar inloggen"><span class="brand-mark">${icon("logo-car")}</span><span>Pechpunt</span></a>`;
const button = (label, href, cls = "") =>
  `<a class="button ${cls}" href="${href}">${label}</a>`;
const field = (label, name, placeholder, type = "text", extra = "") =>
  `<label class="field"><span>${label}</span><span class="input-wrap"><input name="${name}" type="${type}" placeholder="${placeholder}" ${extra}>${type === "password" ? `<button class="show-password" type="button" aria-label="Wachtwoord tonen" aria-pressed="false">${icon("eye")}</button>` : ""}</span></label>`;
const alert = (title, text, cls = "") =>
  `<div class="notice ${cls}">${icon(cls === "safety" ? "safety" : cls === "danger" ? "accident" : "info")}<div><strong>${title}</strong><p>${text}</p></div></div>`;
const card = (title, content, cls = "") =>
  `<section class="card ${cls}"><h2>${title}</h2>${content}</section>`;
const heading = (title, subtitle = "", extra = "") =>
  `<header class="page-heading"><div><h1>${title}</h1>${subtitle ? `<p>${subtitle}</p>` : ""}</div>${extra}</header>`;
const formError = () =>
  '<div class="form-error" role="alert" tabindex="-1" hidden></div>';
const submit = (label) =>
  `<button type="submit" class="button">${label}</button>`;
const statuses = [
  "Oproep ontvangen",
  "Dépanneur toegewezen",
  "Onderweg",
  "Ter plaatse",
  "Afgesloten",
];
const timeline = (stage = 2, admin = false) =>
  `<ol class="timeline ${admin ? "timeline-horizontal" : ""}" data-timeline>${statuses.map((s, i) => `<li class="${i < stage || stage === 4 ? "done" : i === stage ? "current" : ""}" ${i === stage ? 'aria-current="step"' : ""}><span class="step-dot">${i < stage || stage === 4 ? "✓" : admin ? i + 1 : ""}</span><span>${s}</span></li>`).join("")}</ol>`;
function mapImage(name, alt, cls = "") {
  const img = `<img class="map-image ${cls}" src="${base}assets/${name}.svg" alt="${alt}">`;
  if (!["report-map", "tracking-map", "on-site-map"].includes(name)) return img;
  return `<picture class="map-picture"><source media="(max-width: 767px)" data-size="mobile" srcset="${base}assets/${name}-mobile.svg"><source media="(max-width: 1199px)" data-size="tablet" srcset="${base}assets/${name}-tablet.svg">${img}</picture>`;
}
function auth(body, options = {}) {
  const {
    admin = false,
    register = false,
    title = "",
    login = false,
  } = options;
  return `<main class="auth-layout ${admin ? "auth-admin" : ""} ${register ? "auth-register" : ""}"><section class="auth-brand"><div class="auth-logo">${brand()}</div><div class="auth-story"><span class="brand-accent"></span><h1>Altijd onderweg<br>${admin ? "voor onze klanten" : "voor jou"}</h1>${admin ? "<p>Samen helpen we België weer op weg.</p>" : ""}</div><img class="tow-truck" src="${base}assets/tow-truck.svg" alt="Gele takelwagen van Pechpunt met een personenwagen"><p class="auth-reassurance">${admin ? "Pechpunt · Pechhulp in België" : "Met een gerust gevoel onderweg."}</p></section><section class="auth-main" aria-label="${title}">${admin ? '<span class="portal-label">MEDEWERKERSPORTAAL</span>' : ""}<div class="auth-card ${register ? "registration-card" : ""}">${login && !admin ? `<div class="tablet-auth-intro">${brand()}<img src="${base}assets/tow-truck.svg" alt="Gele takelwagen van Pechpunt met een personenwagen"></div>` : ""}${body}</div></section></main>`;
}
function login(admin = false) {
  return auth(
    `<header class="form-heading"><h2>${admin ? "Login" : "Welkom terug"}</h2><p>${admin ? "Log in met je Pechpunt-account." : "Log in om pechhulp aan te vragen"}</p></header><form data-form="${admin ? "admin-login" : "customer-login"}" action="${admin ? "dashboard.html" : "home.html"}" method="get">${formError()}${field("E-mailadres", "email", admin ? "naam@pechpunt.be" : "naam@voorbeeld.be", "email", 'required autocomplete="username"')}${field("Wachtwoord", "password", "Voer je wachtwoord in", "password", 'required autocomplete="current-password"')}${submit("Inloggen")}<a class="text-link centered" href="${base}wachtwoord-vergeten.html${admin ? "?rol=admin" : ""}">Wachtwoord vergeten?</a></form>${admin ? `<p class="secure-note">${icon("lock")}Alleen voor medewerkers van Pechpunt</p>` : `<div class="auth-divider"></div><p class="auth-bottom">Nog geen account? <a href="aanmelden.html">Account aanmaken</a></p>`}`,
    {
      admin,
      login: true,
      title: admin ? "Medewerker aanmelden" : "Klant aanmelden",
    },
  );
}
function register() {
  return auth(
    `<header class="form-heading"><h2>Welkom bij Pechpunt</h2><p>Maak je profiel klaar voor je eerste rit.</p></header>${alert("Nog geen abonnement actief", "Vul eerst je gegevens in. Kies daarna je abonnement.")}<form data-form="register" action="in-behandeling.html" method="get">${formError()}<fieldset><legend>1. Persoonlijke gegevens</legend><div class="form-grid">${field("Voornaam", "first_name", "Je voornaam", "text", 'required autocomplete="given-name"')}${field("Achternaam", "last_name", "Je achternaam", "text", 'required autocomplete="family-name"')}${field("E-mailadres", "email", "naam@voorbeeld.be", "email", 'required autocomplete="email"')}${field("Telefoonnummer", "phone", "+32 …", "tel", 'required autocomplete="tel"')}</div>${field("Wachtwoord", "password", "Kies een wachtwoord", "password", 'required minlength="8" autocomplete="new-password"')}</fieldset><fieldset><legend>2. Jouw voertuig</legend>${field("Nummerplaat", "license_plate", "Bijv. 1-ABC-123", "text", 'required autocapitalize="characters"')}<div class="form-grid">${field("Merk", "brand", "Bijv. Volkswagen", "text", "required")}${field("Model", "model", "Bijv. Golf", "text", "required")}</div></fieldset><label class="check-label"><input name="terms" type="checkbox" required><span>Ik ga akkoord met de <a href="voorwaarden.html">voorwaarden</a> en het <a href="privacy.html">privacybeleid</a>.</span></label>${submit("Aanvraag versturen")}<a class="text-link centered" href="index.html">Al een account? Inloggen</a><p class="small centered muted">Je ontvangt een bevestigingsmail zodra je account actief is.</p></form>`,
    { register: true, title: "Account aanvragen" },
  );
}
function pending() {
  return auth(
    `<div class="waiting-icon" aria-hidden="true"><span class="clock-face"></span></div><header class="form-heading"><h2 data-pending-title>Je aanvraag is in behandeling</h2><p>Bedankt voor je aanmelding. Pechpunt controleert je gegevens.</p></header><div data-pending-message>${alert("Je account is nog niet actief", "Wacht op de bevestigingsmail. Zodra je account actief is, kun je inloggen.")}</div>${card("Zo gaat het verder", '<ol class="plain-list"><li>We controleren je aanvraag.</li><li>Je ontvangt een bevestigingsmail.</li><li>Daarna kun je inloggen.</li></ol>')}<p class="muted">Houd je inbox in de gaten en controleer ook je spamfolder.</p>${button("Terug naar inloggen", "index.html")}`,
    { title: "Aanvraag in behandeling" },
  );
}
function navigation(admin, active) {
  const links = admin
    ? [
        ["dashboard", "Dashboard", "grid", "dashboard.html"],
        ["oproepen", "Oproepen", "phone", "oproepen.html"],
        ["klanten", "Klanten", "user", "klanten.html"],
        ["depanneurs", "Dépanneurs", "car", "depanneurs.html"],
        ["financieel", "Financieel", "money", "financieel.html"],
      ]
    : [
        ["home", "Home", "home", "home.html"],
        ["oproepen", "Oproepen", "phone", "oproepen.html"],
        ["profiel", "Profiel", "user", "profiel.html"],
      ];
  const items = links
    .map(
      ([key, label, image, url]) =>
        `<a href="${url}" class="nav-link ${active === key ? "active" : ""}" ${active === key ? 'aria-current="page"' : ""} title="${label}"><span class="nav-icon">${icon(image)}</span><span class="nav-label">${label}</span></a>`,
    )
    .join("");
  return `<aside class="sidebar">${brand()}${admin ? '<p class="portal-name">MEDEWERKERSPORTAAL</p>' : ""}<nav aria-label="Hoofdnavigatie">${items}</nav><div class="sidebar-bottom">${admin ? `<a class="nav-link" href="login.html" data-logout="admin">${icon("logout")}<span>Uitloggen</span></a>` : `<a href="hulp.html" class="help-link">${icon("help")}<span>Hulp nodig?</span></a><p>We staan voor je klaar.</p><small>24/7 pechhulp in België</small>`}</div></aside><nav class="bottom-nav ${admin ? "admin-tabs" : ""}" aria-label="Mobiele navigatie">${items}<span class="home-indicator" aria-hidden="true"></span></nav>`;
}
function shell(
  content,
  { admin = false, active = "home", title = "Home", cls = "" } = {},
) {
  return `<div class="app-layout ${admin ? "admin-layout" : "customer-layout"} ${cls}">${navigation(admin, active)}<div class="app-body"><header class="topbar"><div class="system-bar" aria-hidden="true"><span>9:41</span><span class="system-indicators"><i></i><b></b></span></div><div class="topbar-inner"><span class="topbar-title">${title}</span><div class="mobile-brand">${brand()}<span class="brand-accent"></span></div><span class="topbar-user">${icon("user")}<span data-user-name>${admin ? "Medewerker: Tom" : "Sarah"}</span></span><span class="mobile-shield">${icon("shield")}</span></div></header><main class="main-content" id="inhoud">${content}</main>${admin ? "" : `<footer class="app-footer">${icon("shield")}<span>Met een gerust gevoel onderweg.</span></footer>`}</div></div>`;
}
function home() {
  return shell(
    `${heading("Hallo <span data-first-name>Sarah</span>", "Jouw pechhulp, altijd dichtbij.")}<div class="home-grid"><div class="home-cards"><section class="card membership-card"><span class="card-accent"></span><p class="eyebrow">JOUW LIDMAATSCHAP</p><span class="badge success membership-badge" data-member-badge>Actief</span><h2 data-member-title>Lidmaatschap actief tot 14/09/2027</h2><p class="membership-usage" data-member-usage>Oproepen dit jaar: 1 van 3 gratis</p><div class="usage-meter" role="meter" aria-label="Gebruikte gratis oproepen" aria-valuemin="0" aria-valuemax="3" aria-valuenow="1"><span></span></div><p class="small muted" data-member-remaining>Nog 2 gratis oproepen beschikbaar</p></section><section class="card vehicle-card"><p class="eyebrow">JOUW VOERTUIG</p><a href="profiel-wijzigen.html" class="add-vehicle" aria-label="Voertuig wijzigen">+</a><div class="vehicle-row"><span class="square-icon">${icon("car")}</span><div><h2 data-vehicle-name>VW Golf</h2><span class="license-plate" data-license-plate>1-ABC-123</span></div></div><p class="small muted vehicle-description">Je vaste wagen voor elke rit.</p></section></div><section class="card emergency-card"><h2>Pech onderweg?</h2><p class="muted">Vraag hier meteen hulp aan.</p><a href="pech-melden.html" class="emergency-button">${icon("car-large")}<strong>Ik sta in panne</strong><span>Hulp aanvragen</span></a><p class="emergency-reassurance">${icon("shield")}24/7 voor je onderweg</p></section></div><section class="history-preview"><div class="section-heading"><h2>Vorige oproepen</h2><span class="small muted" data-history-count>1 oproep</span></div><div data-home-history><a href="oproepen.html" class="card history-row"><span class="square-icon">${icon("wheel")}</span><div><strong>Lekke band</strong><p class="small muted">12/03/2026</p></div><span class="badge success">Afgesloten</span>${icon("chevron")}</a></div></section>`,
    { cls: "page-home" },
  );
}
function report() {
  const problems = [
    ["Start niet", "car-problem"],
    ["Lekke band", "wheel"],
    ["Batterij leeg", "battery"],
    ["Ongeval", "accident"],
    ["Sleutels kwijt", "key"],
    ["Andere", "other"],
  ];
  return shell(
    `${heading("Pech melden", "Vertel ons wat er aan de hand is. Wij helpen je weer op weg.")}<div class="report-grid"><div class="report-location"><section class="card location-card">${mapImage("report-map", "Schematische kaart van de E40 richting Brussel")}<div class="location-caption"><span class="muted">Jouw locatie:</span><strong data-location-display>E40 richting Brussel, km 52</strong><button class="text-link" type="button" data-open-location>Wijzig</button></div></section>${alert("Eerst jouw veiligheid", "Trek je fluovestje aan en ga achter de vangrail staan.", "safety")}</div><form class="card report-form" data-form="report" action="hulp-onderweg.html" method="get">${formError()}<label class="field"><span class="eyebrow">JOUW VOERTUIG</span><span class="vehicle-select">${icon("car")}<span class="vehicle-label" aria-hidden="true"><strong data-vehicle-name>VW Golf</strong><small data-license-plate>1-ABC-123</small></span><select name="vehicle_id" required data-vehicle-select><option value="1">VW Golf · 1-ABC-123</option></select>${icon("chevron")}</span></label><fieldset><legend>Wat is er aan de hand?</legend><div class="problem-options">${problems.map(([name, image], i) => `<label class="problem-option"><input name="problem" type="radio" value="${name}" ${i === 0 ? "checked" : ""} required><span>${icon(image)}<strong>${name}</strong><span class="choice-check" aria-hidden="true">✓</span></span></label>`).join("")}</div></fieldset><label class="field"><span>Extra info (optioneel)</span><textarea name="notes" placeholder="Beschrijf kort je situatie…" maxlength="2000"></textarea></label><input type="hidden" name="location" value="E40 richting Brussel, km 52"><div class="notice success compact">${icon("info")}<span data-call-quota>Dit is je 2e oproep van 3 gratis oproepen dit jaar.</span></div><button class="button" type="submit">Oproep versturen${icon("arrow")}</button></form></div><dialog id="location-dialog"><form method="dialog" class="dialog-content"><h2>Jouw locatie</h2><p>Controleer waar je voertuig staat.</p>${field("Locatie", "location_edit", "Straat, richting of kilometerpaal", "text", 'required value="E40 richting Brussel, km 52"')}<button class="button" value="save">Locatie opslaan</button><button class="button secondary" value="cancel" formnovalidate>Annuleren</button></form></dialog>`,
    { active: "oproepen", title: "Oproepen", cls: "page-report" },
  );
}
function provider(closed = false) {
  return `<section class="card provider-card"><p class="eyebrow">JOUW DÉPANNEUR</p><div class="provider-row"><span class="avatar">${icon("user")}</span><div><h2 data-provider-name>Kevin</h2><p data-provider-truck>TRK-482</p></div>${closed ? "" : `<button class="round-button" type="button" data-provider-contact aria-label="Contact met de dépanneur">${icon("phone")}</button>`}</div><p class="small muted provider-note">${closed ? "Je oproep is afgehandeld." : "Je kan Kevin rechtstreeks bellen."}</p></section>`;
}
function tracking(stage = "en_route") {
  const closed = stage === "closed",
    arrived = stage === "on_site";
  const title = closed
    ? "Oproep afgesloten"
    : arrived
      ? "Dépanneur ter plaatse"
      : "Hulp is onderweg";
  const subtitle = closed
    ? "Je pechmelding is afgehandeld. Bekijk hier je dossier."
    : arrived
      ? "Kevin is aangekomen en helpt je verder."
      : "Kevin komt je helpen. Volg hier je oproep.";
  const banner = closed
    ? "Oproep #1042 is afgesloten. Je dossier is opgeslagen."
    : arrived
      ? "Kevin is ter plaatse. Je wordt nu geholpen."
      : "Dépanneur onderweg – aankomst over 18 min";
  const map = closed
    ? `<section class="card closed-summary"><h2>Je oproep is afgehandeld</h2><p class="muted summary-intro">Je vindt de gegevens van deze interventie terug bij Mijn oproepen.</p><div class="closed-record"><h3 data-dossier-title>Dossier #1042</h3><p>Status: Afgesloten</p></div><div class="closed-record-grid"><div class="closed-record"><h3>Jouw voertuig</h3><p data-summary-vehicle>Volkswagen Golf<br>1-ABC-123</p></div><div class="closed-record"><h3>Locatie</h3><p data-summary-location>E19 · richting Antwerpen</p></div></div><p class="muted summary-driver">Geholpen door <span data-provider-name>Kevin</span> · <span data-provider-truck>TRK-482</span></p></section>`
    : `<section class="card tracking-map">${mapImage(arrived ? "on-site-map" : "tracking-map", "Schematische kaart van de dépanneur en jouw locatie")}<div class="map-arrived-indicator" ${arrived ? "" : "hidden"}>Ter plaatse</div><div class="tracking-location">${icon("info")}<div><p data-request-location>E19 · richting Antwerpen</p><span class="muted">${arrived ? "Kevin is bij je op locatie." : "Je locatie is gedeeld met Kevin."}</span></div></div></section>`;
  return shell(
    `${heading(title, subtitle, '<span class="dossier-label" data-dossier-label>Dossier #1042</span>')}<div class="arrival-banner ${closed ? "closed" : ""}">${icon(closed ? "tow-green" : "tow-white")}<span data-status-banner>${banner}</span></div><div class="tracking-grid">${map}<div class="tracking-side">${provider(closed)}<section class="card progress-card"><h2>Status van je oproep</h2>${timeline(closed ? 4 : arrived ? 3 : 2)}<p class="small muted progress-caption">${closed ? "Je dossier is opgeslagen." : "We houden je op de hoogte."}</p></section></div></div><div class="dossier-actions"><p class="muted">${closed ? "Je dossier is bewaard bij Mijn oproepen." : arrived ? "De dépanneur werkt de status van je oproep bij." : "Blijf op een veilige plek terwijl je wacht."}</p>${closed || arrived ? button("Mijn oproepen", "oproepen.html") : '<button class="button secondary" type="button" data-cancel-request>Oproep annuleren</button>'}</div><dialog id="contact-dialog"><div class="dialog-content"><h2>Contact met de dépanneur</h2><p data-contact-message>Je kunt de dépanneur bereiken via de centrale van Pechpunt.</p><button class="button" data-close-dialog>Sluiten</button></div></dialog><dialog id="cancel-dialog"><div class="dialog-content"><h2>Oproep annuleren?</h2><p>Bevestig dat je geen hulp meer nodig hebt.</p><button class="button" data-confirm-cancel>Ja, oproep annuleren</button><button class="button secondary" data-close-dialog>Blijven wachten</button></div></dialog>`,
    {
      active: "oproepen",
      title: "Oproepen",
      cls: `page-tracking stage-${stage}`,
    },
  );
}
function customerCalls() {
  return shell(
    `${heading("Mijn oproepen", "Bekijk je lopende oproep en eerdere pechmeldingen.")}<div class="calls-list" data-customer-calls>${card("Hulp is onderweg", '<p>Dossier #1042 · E19 richting Antwerpen</p><p class="muted">Kevin komt je helpen.</p>' + button("Oproep volgen", "hulp-onderweg.html"))}${card("Lekke band", "<p>12/03/2026 · Afgesloten</p>" + button("Details bekijken", "afgesloten.html", "secondary"))}</div>${button("Nieuwe pechmelding", "pech-melden.html")}`,
    { active: "oproepen", title: "Oproepen", cls: "page-calls" },
  );
}
function profile(edit = false) {
  return shell(
    `${heading(edit ? "Gegevens wijzigen" : "Mijn profiel", edit ? "Houd je contactgegevens en voertuig up-to-date." : "Beheer je gegevens en je voertuig.")}${edit ? `<form class="card profile-edit" data-form="profile" action="profiel.html" method="get">${formError()}<div class="form-grid">${field("Voornaam", "first_name", "Sarah", "text", "required")}${field("Achternaam", "last_name", "Peeters", "text", "required")}${field("E-mailadres", "email", "sarah@voorbeeld.be", "email", "required")}${field("Telefoonnummer", "phone", "+32 470 12 34 56", "tel", "required")}</div><fieldset><legend>Jouw voertuig</legend>${field("Nummerplaat", "license_plate", "1-ABC-123", "text", "required")}<div class="form-grid">${field("Merk", "brand", "Volkswagen", "text", "required")}${field("Model", "model", "Golf", "text", "required")}</div></fieldset>${submit("Wijzigingen opslaan")}${button("Annuleren", "profiel.html", "secondary")}</form>` : `<div class="profile-grid">${card("Persoonlijke gegevens", "<p data-profile-contact>Sarah Peeters<br>sarah@voorbeeld.be<br>+32 470 12 34 56</p>")}${card("Voertuig", "<p data-profile-vehicle>Volkswagen Golf<br>Nummerplaat: 1-ABC-123</p>")}${card("Lidmaatschap", '<p>Pechpunt lidmaatschap · Actief</p><p class="muted" data-member-remaining>Nog 2 van 3 gratis oproepen</p>')}</div>${button("Gegevens wijzigen", "profiel-wijzigen.html")}${button("Wachtwoord wijzigen", "wachtwoord-reset.html", "secondary")}<a class="text-link" href="index.html" data-logout="customer">Uitloggen</a>`}`,
    { active: "profiel", title: "Profiel", cls: "page-profile" },
  );
}
function recover(type) {
  const blocks = {
    forgot: `<header class="form-heading"><h2>Wachtwoord vergeten?</h2><p>Vul het e-mailadres van je account in.</p></header><form data-form="forgot" action="wachtwoord-verzonden.html" method="get">${formError()}${field("E-mailadres", "email", "naam@voorbeeld.be", "email", 'required autocomplete="email"')}${submit("Herstellink versturen")}</form>${button("Terug naar inloggen", "index.html", "secondary")}`,
    sent: `<header class="form-heading"><h2>Controleer je inbox</h2><p>Je hebt een herstellink aangevraagd.</p></header>${alert("Kijk in je e-mail", "Als er een account bestaat voor dit e-mailadres, ontvang je een herstellink.", "success")}<p class="muted">Geen e-mail? Controleer ook je spamfolder.</p>${button("Ander e-mailadres", "wachtwoord-vergeten.html", "secondary")}${button("Terug naar inloggen", "index.html")}`,
    reset: `<header class="form-heading"><h2>Nieuw wachtwoord</h2><p>Kies een nieuw wachtwoord voor je account.</p></header><form data-form="reset" action="wachtwoord-gewijzigd.html" method="get">${formError()}${field("Nieuw wachtwoord", "password", "Voer een nieuw wachtwoord in", "password", 'required minlength="8" autocomplete="new-password"')}${field("Bevestig wachtwoord", "password_confirmation", "Herhaal je nieuwe wachtwoord", "password", 'required minlength="8" autocomplete="new-password"')}${submit("Wachtwoord opslaan")}</form>${button("Terug naar inloggen", "index.html", "secondary")}`,
    done: `<header class="form-heading"><h2>Je wachtwoord is gewijzigd</h2><p>Je kunt opnieuw inloggen met je nieuwe wachtwoord.</p></header>${alert("Wachtwoord opgeslagen", "Je account gebruikt vanaf nu je nieuwe wachtwoord.", "success")}${button("Naar inloggen", "index.html")}`,
  };
  return auth(blocks[type], { title: "Wachtwoord herstellen" });
}
function dashboard() {
  const rows = [
    [
      "10:42",
      "Sarah Peeters",
      "#OP-0185",
      "1-ABC-123",
      "Gent",
      "E40 · Drongen",
      "Lekke band",
      "Nieuw",
      "new",
    ],
    [
      "10:35",
      "Jonas De Smet",
      "#OP-0184",
      "2-DJK-456",
      "Antwerpen",
      "R1 · Berchem",
      "Motor start niet",
      "Toegewezen",
      "assigned",
    ],
    [
      "10:21",
      "Emma Jacobs",
      "#OP-0183",
      "1-GHT-789",
      "Brussel",
      "E19 · Vilvoorde",
      "Accu leeg",
      "Onderweg",
      "en_route",
    ],
    [
      "09:58",
      "Lucas Martens",
      "#OP-0182",
      "2-KLM-321",
      "Leuven",
      "E314 · Wilsele",
      "Oververhitting",
      "Afgesloten",
      "closed",
    ],
    [
      "09:32",
      "Noor Willems",
      "#OP-0181",
      "1-PQR-654",
      "Namen",
      "E411 · Wierde",
      "Lekke band",
      "Afgesloten",
      "closed",
    ],
  ];
  return shell(
    `${heading("Dashboard", "Overzicht van je pechhulp, in realtime.", '<span class="badge success operational">● Centrale operationeel</span>')}<div class="metrics-grid">${metric("Open oproepen", "3", "1 nieuw · actie nodig", "phone", "open")}${metric("Actieve klanten", "248", "Aangesloten bij Pechpunt", "user", "customers")}${metric("Dépanneurs beschikbaar", "5/8", "Klaar voor een interventie", "car", "drivers")}${metric("Winst dit jaar", "€38.400", "Boekjaar 2026", "money", "profit")}</div><div class="dashboard-grid"><section class="card calls-table-card"><div class="table-heading"><div><h2>Inkomende oproepen</h2><p class="small muted" data-open-description>5 oproepen vandaag · 3 open</p></div><span class="badge danger">● Live</span></div><div class="responsive-table"><table class="calls-table"><thead><tr><th>Tijd</th><th>Klant</th><th>Nummerplaat</th><th>Locatie</th><th>Probleem</th><th>Status</th></tr></thead><tbody data-admin-requests>${rows.map((r, i) => `<tr class="${i === 0 ? "new-request" : ""}"><td>${r[0]}</td><td><strong>${r[1]}</strong><small>${r[2]}</small></td><td>${r[3]}</td><td>${r[4]}<small>${r[5]}</small></td><td>${r[6]}</td><td><span class="badge status-${r[8]}">${r[7]}</span>${i === 0 ? button("Dépanneur toewijzen", "oproep.html?id=1042", "small-button") : ""}</td></tr>`).join("")}</tbody></table></div><div class="table-footer"><span class="small muted" data-request-count>5 oproepen weergegeven</span><a href="oproepen.html" class="text-link">Alle oproepen bekijken →</a></div></section><section class="card dispatch-overview"><h2>Oproepen op de kaart</h2><p class="small muted">België · 5 locaties</p>${mapImage("belgium-map", "Schematische kaart van België met vijf oproepen")}<div class="map-request-summary"><span>1&nbsp; Gent</span><span class="badge danger">Nieuw</span><p class="small muted">E40 richting Brussel · afrit Drongen</p></div><div class="map-totals"><p data-open-total>3 open oproepen</p><p class="muted">2 afgesloten</p></div></section></div><div class="dashboard-footer"><span>Alle oproepen worden automatisch bijgewerkt.</span><span>Pechpunt · 24/7 pechhulp in België</span></div>`,
    {
      admin: true,
      active: "dashboard",
      title: "Dashboard",
      cls: "page-dashboard",
    },
  );
}
function metric(label, value, detail, image, key) {
  return `<section class="card metric"><span class="card-accent"></span><p>${label}</p><strong data-metric="${key}">${value}</strong><span class="small">${detail}</span>${icon(image)}</section>`;
}
function adminCall() {
  return shell(
    `<a class="text-link back-link" href="oproepen.html">← Oproepen</a>${heading("Oproep <span data-admin-reference>#1042</span>", "Ontvangen op <span data-request-received>27 november 2026 om 14:32</span>", '<span class="badge danger" data-admin-status>Nieuw</span>')}<section class="card status-strip">${timeline(0, true)}</section><div class="admin-call-grid"><div class="admin-call-left">${card("Oproepgegevens", `<span class="badge success">✓ Oproep 2 van 3 dit jaar (gratis)</span><dl class="detail-grid"><div><dt>Klant</dt><dd data-request-customer>Sarah Peeters</dd></div><div><dt>Telefoon</dt><dd data-request-phone>+32 470 12 34 56</dd></div><div><dt>Tijdstip</dt><dd data-request-date>27/11/2026 14:32</dd></div><div><dt>Nummerplaat</dt><dd data-license-plate>1-ABC-123</dd></div><div><dt>Voertuig</dt><dd data-vehicle-name>Volkswagen Golf 2019</dd></div><div><dt>Probleem</dt><dd data-request-problem>Auto start niet</dd></div></dl><p class="request-notes" data-request-notes>Opmerking: Staat op de pechstrook, lichten werken nog</p>`, "request-details")}${card("Locatie klant", `<p class="small muted" data-request-location>E17 · Gentbrugge, nabij Gent</p>${mapImage("dispatch-map", "Schematische locatiekaart van Gentbrugge")}`, "dispatch-location")}</div><form class="card assignment-panel" data-form="dispatch" action="oproep.html" method="get"><h2 data-assignment-heading>Dépanneur toewijzen</h2><p class="muted" data-assignment-description>Kies een beschikbare dépanneur.</p><span class="small muted">Gesorteerd op afstand</span>${formError()}<div class="driver-options" data-driver-options>${[
      ["2", "Tom De Smet", "6 km · 12 min aankomst"],
      ["3", "Lotte Vermeulen", "9 km · 18 min aankomst"],
      ["4", "Youssef Benali", "14 km · 22 min aankomst"],
      ["5", "Marc Dubois", "8 km · ± 35 min aankomst"],
    ]
      .map(
        ([id, name, detail], i) =>
          `<label class="driver-option ${i === 3 ? "unavailable" : ""}"><input type="radio" name="driver_id" value="${id}" ${i === 0 ? "checked" : ""} ${i === 3 ? "disabled" : ""} required><span><strong>${name}</strong><span class="badge ${i === 3 ? "neutral" : "success"}">${i === 3 ? "Bezet" : "Beschikbaar"}</span><small>${detail}</small></span></label>`,
      )
      .join(
        "",
      )}</div><button class="button" type="submit" data-dispatch-button>Dépanneur uitsturen</button><p class="small muted centered" data-dispatch-hint>Aankomst na uitsturen: ongeveer 12 min</p><div class="notice success" data-admin-feedback hidden role="status"></div></form></div><p class="small muted">Alle tijden zijn lokaal · België</p>`,
    {
      admin: true,
      active: "oproepen",
      title: "Oproepen",
      cls: "page-admin-call",
    },
  );
}
function adminCustomers(add = false) {
  return shell(
    `${heading(add ? "Klant toevoegen" : "Klanten", add ? "Voer een klant in en activeer het account." : "Beheer klanten en controleer nieuwe accountaanvragen.", add ? "" : button("Klant toevoegen", "klant-toevoegen.html"))}${add ? `<form class="card customer-edit" data-form="admin-customer" action="klanten.html" method="get">${formError()}<fieldset><legend>Persoonlijke gegevens</legend><div class="form-grid">${field("Voornaam", "first_name", "Voornaam", "text", "required")}${field("Achternaam", "last_name", "Achternaam", "text", "required")}${field("E-mailadres", "email", "naam@voorbeeld.be", "email", "required")}${field("Telefoonnummer", "phone", "+32 …", "tel", "required")}</div>${field("Tijdelijk wachtwoord", "password", "Minimaal 8 tekens", "password", 'required minlength="8" autocomplete="new-password"')}</fieldset><fieldset><legend>Voertuig</legend>${field("Nummerplaat", "license_plate", "1-ABC-123", "text", "required")}<div class="form-grid">${field("Merk", "brand", "Volkswagen", "text", "required")}${field("Model", "model", "Golf", "text", "required")}</div></fieldset><label class="check-label"><input type="checkbox" name="activate" checked><span>Account activeren en lidmaatschap toekennen</span></label>${submit("Klant opslaan")}${button("Annuleren", "klanten.html", "secondary")}</form>` : `<div class="card"><div class="filter-row">${field("Zoeken", "customer_search", "Naam, e-mailadres of nummerplaat", "search")}<label class="field"><span>Accountstatus</span><select name="account_status" data-client-status><option value="">Alle klanten</option><option value="pending">In behandeling</option><option value="active">Actief</option></select></label></div><div class="responsive-table"><table><thead><tr><th>Klant</th><th>E-mailadres</th><th>Voertuig</th><th>Status</th><th>Actie</th></tr></thead><tbody data-clients><tr><td>Sarah Peeters</td><td>sarah@voorbeeld.be</td><td>VW Golf · 1-ABC-123</td><td><span class="badge success">Actief</span></td><td>Account actief</td></tr></tbody></table></div><p class="empty-state" data-clients-empty hidden>Geen klanten gevonden.</p><p class="small muted">Alleen een medewerker kan een account activeren.</p></div>`}`,
    { admin: true, active: "klanten", title: "Klanten", cls: "page-customers" },
  );
}
function adminCalls() {
  return shell(
    `${heading("Oproepen", "Bekijk en behandel de pechmeldingen van je klanten.")}<div class="card"><div class="filter-row">${field("Zoeken", "request_search", "Klant, nummerplaat of dossier", "search")}<label class="field"><span>Status</span><select data-request-filter><option value="">Alle statussen</option><option value="new">Nieuw</option><option value="en_route">Onderweg</option><option value="on_site">Ter plaatse</option><option value="closed">Afgesloten</option></select></label></div><div class="responsive-table"><table><thead><tr><th>Dossier</th><th>Klant</th><th>Nummerplaat</th><th>Locatie</th><th>Probleem</th><th>Status</th><th></th></tr></thead><tbody data-all-requests></tbody></table></div></div>`,
    {
      admin: true,
      active: "oproepen",
      title: "Oproepen",
      cls: "page-admin-requests",
    },
  );
}
function drivers(detail = false) {
  return shell(
    `${heading(detail ? "Kevin" : "Dépanneurs", detail ? "Dépanneur · Regio Antwerpen" : "Beschikbaarheid en inzetbaarheid van je team.")}${detail ? `${alert("Onderweg", "Kevin is momenteel bezig met een interventie.")}${card("Voertuig", '<p>Takelwagen TRK-482</p><p class="muted">Inzetbaar voor personenwagens</p>')}${card("Actieve interventie", '<p>Sarah Peeters · Volkswagen Golf · 1-ABC-123</p><p class="muted">E19 richting Antwerpen</p>')}${button("Terug naar dépanneurs", "depanneurs.html", "secondary")}` : `<div class="metrics-grid three">${metric("Beschikbaar", "5", "Klaar voor een oproep", "car", "drivers")}${metric("Onderweg", "2", "Actieve interventies", "phone", "busy")}${metric("Niet inzetbaar", "1", "8 dépanneurs in totaal", "user", "offline")}</div><section class="card"><div class="filter-row">${field("Zoeken", "driver_search", "Naam, regio of voertuig", "search")}</div><div class="responsive-table"><table><thead><tr><th>Naam</th><th>Regio</th><th>Status</th><th>Voertuig</th></tr></thead><tbody data-drivers></tbody></table></div>${button("Kevin bekijken", "depanneur.html", "secondary")}</section>`}`,
    {
      admin: true,
      active: "depanneurs",
      title: "Dépanneurs",
      cls: "page-drivers",
    },
  );
}
function finances(detail = false) {
  return shell(
    `${heading(detail ? "Factuur 2026-0185" : "Financieel", detail ? "Sarah Peeters · Voorbeeldfactuur" : "Boekjaar 2026 · Voorbeeldcijfers")}${detail ? `${alert("Openstaande factuur", "Deze voorbeeldfactuur is nog niet betaald.")}${card("Klant", '<p>Sarah Peeters<br>sarah@voorbeeld.be</p><p class="muted">Volkswagen Golf · 1-ABC-123</p>')}${card("Factuurgegevens", "<p>Datum: 29/11/2026<br>Vervaldatum: 13/12/2026</p>")}${card("Pechhulp · lekke band", '<div class="total-row"><span>Totaal factuur</span><strong>€180,00</strong></div><p class="small muted">Ontwerpvoorbeeld · geen echte boeking of tariefopgave.</p>')}${button("Terug naar financieel", "financieel.html", "secondary")}` : `<div class="metrics-grid three">${metric("Inkomsten", "€96.000", "Boekjaar 2026", "money", "revenue")}${metric("Kosten", "€57.600", "Boekjaar 2026", "money", "expenses")}${metric("Resultaat", "€38.400", "Inkomsten min kosten", "money", "profit")}</div><section class="card"><h2>Facturen en kosten</h2><div class="responsive-table"><table><thead><tr><th>Document</th><th>Relatie</th><th>Bedrag</th><th>Status</th></tr></thead><tbody><tr><td><a href="factuur.html">2026-0185</a></td><td>Sarah Peeters</td><td>€180,00</td><td><span class="badge warning">Open</span></td></tr><tr><td>2026-0184</td><td>Jonas De Smet</td><td>€240,00</td><td><span class="badge success">Betaald</span></td></tr><tr><td>INK-2026-044</td><td>Takeldienst</td><td>€95,00</td><td>Te betalen</td></tr></tbody></table></div>${button("Factuur 2026-0185 bekijken", "factuur.html")}</section>`}`,
    {
      admin: true,
      active: "financieel",
      title: "Financieel",
      cls: "page-finances",
    },
  );
}
function error404() {
  return auth(
    `<p class="error-code">404</p><span class="brand-accent"></span><header class="form-heading"><h2>Pagina niet gevonden</h2><p>Deze pagina bestaat niet of is verplaatst.</p></header><p class="muted">Controleer het adres of ga terug naar Home.</p>${button("Terug naar Home", "home.html")}${button("Naar inloggen", "index.html", "secondary")}`,
    { title: "Pagina niet gevonden" },
  );
}
const pages = [
  ["index.html", "Inloggen", "login", false, () => login()],
  ["aanmelden.html", "Aanmelden", "register", false, register],
  ["in-behandeling.html", "Aanvraag in behandeling", "pending", false, pending],
  ["home.html", "Home", "home", false, home],
  ["pech-melden.html", "Pech melden", "report", false, report],
  [
    "hulp-onderweg.html",
    "Hulp is onderweg",
    "tracking",
    false,
    () => tracking(),
  ],
  [
    "ter-plaatse.html",
    "Dépanneur ter plaatse",
    "on-site",
    false,
    () => tracking("on_site"),
  ],
  [
    "afgesloten.html",
    "Oproep afgesloten",
    "closed",
    false,
    () => tracking("closed"),
  ],
  ["oproepen.html", "Mijn oproepen", "calls", false, customerCalls],
  ["profiel.html", "Mijn profiel", "profile", false, () => profile()],
  [
    "profiel-wijzigen.html",
    "Gegevens wijzigen",
    "profile-edit",
    false,
    () => profile(true),
  ],
  [
    "wachtwoord-vergeten.html",
    "Wachtwoord vergeten",
    "forgot",
    false,
    () => recover("forgot"),
  ],
  [
    "wachtwoord-verzonden.html",
    "Controleer je inbox",
    "reset-sent",
    false,
    () => recover("sent"),
  ],
  [
    "wachtwoord-reset.html",
    "Nieuw wachtwoord",
    "reset",
    false,
    () => recover("reset"),
  ],
  [
    "wachtwoord-gewijzigd.html",
    "Wachtwoord gewijzigd",
    "reset-done",
    false,
    () => recover("done"),
  ],
  ["404.html", "Pagina niet gevonden", "404", false, error404],
  [
    "admin/login.html",
    "Medewerker inloggen",
    "admin-login",
    true,
    () => login(true),
  ],
  ["admin/dashboard.html", "Dashboard", "dashboard", true, dashboard],
  ["admin/oproep.html", "Oproepdetail", "admin-call", true, adminCall],
  ["admin/oproepen.html", "Oproepen", "admin-calls", true, adminCalls],
  ["admin/klanten.html", "Klanten", "customers", true, () => adminCustomers()],
  [
    "admin/klant-toevoegen.html",
    "Klant toevoegen",
    "customer-add",
    true,
    () => adminCustomers(true),
  ],
  ["admin/depanneurs.html", "Dépanneurs", "drivers", true, () => drivers()],
  [
    "admin/depanneur.html",
    "Dépanneurdetail",
    "driver-detail",
    true,
    () => drivers(true),
  ],
  ["admin/financieel.html", "Financieel", "finances", true, () => finances()],
  [
    "admin/factuur.html",
    "Factuurdetail",
    "invoice",
    true,
    () => finances(true),
  ],
];
for (const [filename, title, page, admin, render] of pages) {
  base = admin ? "../" : "";
  const protectedPage = ![
    "login",
    "register",
    "pending",
    "forgot",
    "reset-sent",
    "reset",
    "reset-done",
    "404",
    "admin-login",
  ].includes(page);
  const html = `<!doctype html>\n<html lang="nl-BE"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#1a1d21"><meta name="description" content="Pechpunt — pechhulp, altijd dichtbij."><title>${title} | Pechpunt</title><link rel="icon" href="${base}assets/icons/logo-car.svg" type="image/svg+xml"><link rel="stylesheet" href="${base}assets/fonts/fonts.css"><link rel="stylesheet" href="${base}css/styles.css"><script src="${base}js/config.js" defer></script><script src="${base}js/data.js" defer></script><script src="${base}js/api.js" defer></script><script src="${base}js/app.js" defer></script></head><body data-page="${page}" data-area="${admin ? "admin" : "customer"}" data-base="${base}" ${protectedPage ? 'data-auth="required"' : ""}><a class="skip-link" href="${protectedPage ? "#inhoud" : "#main"}">Naar de inhoud</a>${render().replace('<main class="auth-layout', '<main id="main" class="auth-layout')}<div class="toast" role="status" aria-live="polite" hidden></div><noscript><p class="noscript">De pagina is zichtbaar zonder JavaScript. Voor de doorklikbare voorbeeldflow moet JavaScript aanstaan.</p></noscript></body></html>\n`;
  await fs.mkdir(path.dirname(path.join(root, filename)), { recursive: true });
  await fs.writeFile(
    path.join(root, filename),
    html.replaceAll('method="get"', 'method="post"'),
  );
}
for (const [file, title, text] of [
  [
    "voorwaarden.html",
    "Voorwaarden",
    "De definitieve lidmaatschapsvoorwaarden worden door Pechpunt verstrekt vóór activatie.",
  ],
  [
    "privacy.html",
    "Privacybeleid",
    "Dit is een lokaal ontwerpvoorbeeld. Vul tijdens een demonstratie uitsluitend voorbeeldgegevens in. Het definitieve privacybeleid wordt bij de PHP-implementatie toegevoegd.",
  ],
  [
    "hulp.html",
    "Hulp nodig?",
    "We staan voor je klaar. Je kunt je aanvraag en eerdere oproepen terugvinden onder Mijn oproepen.",
  ],
]) {
  const html = `<!doctype html><html lang="nl-BE"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>${title} | Pechpunt</title><link rel="stylesheet" href="assets/fonts/fonts.css"><link rel="stylesheet" href="css/styles.css"></head><body><main class="simple-page"><h1>${title}</h1><p>${text}</p><a class="button" href="index.html">Naar inloggen</a><a class="button secondary" href="home.html">Naar Home</a></main></body></html>`;
  await fs.writeFile(path.join(root, file), html);
}
console.log(`${pages.length + 3} HTML-pagina's gegenereerd.`);
