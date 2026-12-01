/* Progressive enhancement of the ordinary HTML pages. */
(() => {
  "use strict";
  const api = window.PechpuntApi,
    body = document.body,
    page = body.dataset.page,
    area = body.dataset.area;
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [
    ...root.querySelectorAll(selector),
  ];
  const esc = (value) =>
    String(value ?? "").replace(
      /[&<>"']/g,
      (c) =>
        ({
          "&": "&amp;",
          "<": "&lt;",
          ">": "&gt;",
          '"': "&quot;",
          "'": "&#39;",
        })[c],
    );
  const text = (selector, value) =>
    $$(selector).forEach((n) => (n.textContent = value));
  const fmtDate = (value) =>
    new Intl.DateTimeFormat("nl-BE", {
      day: "2-digit",
      month: "2-digit",
      year: "numeric",
    }).format(new Date(value));
  const fmtTime = (value) =>
    new Intl.DateTimeFormat("nl-BE", {
      hour: "2-digit",
      minute: "2-digit",
    }).format(new Date(value));
  const names = {
    new: "Nieuw",
    assigned: "Toegewezen",
    en_route: "Onderweg",
    on_site: "Ter plaatse",
    closed: "Afgesloten",
    cancelled: "Geannuleerd",
  };
  const stageIndex = {
    new: 0,
    assigned: 1,
    en_route: 2,
    on_site: 3,
    closed: 4,
    cancelled: 0,
  };
  const badge = (status) =>
    `<span class="badge status-${Object.hasOwn(names, status) ? status : "new"}">${esc(names[status] || status)}</span>`;
  const icon = (name) =>
    `<img class="icon" src="${body.dataset.base || ""}assets/icons/${name}.svg" alt="" aria-hidden="true">`;
  const callPage = (status) =>
    status === "closed"
      ? "afgesloten.html"
      : status === "on_site"
        ? "ter-plaatse.html"
        : "hulp-onderweg.html";
  const go = (url) => {
    window.location.href = url;
  };
  function toast(message) {
    const n = $(".toast");
    if (!n) return;
    n.textContent = message;
    n.hidden = false;
    clearTimeout(toast.timer);
    toast.timer = setTimeout(() => (n.hidden = true), 5000);
  }
  function formError(form, error) {
    const node = $(".form-error", form);
    if (!node) {
      toast(error.message);
      return;
    }
    node.textContent = error.message;
    node.hidden = false;
    if (error.code === "PENDING") {
      const link = document.createElement("a");
      link.href =
        area === "admin" ? "../in-behandeling.html" : "in-behandeling.html";
      link.textContent = " Bekijk je aanvraag.";
      node.append(link);
    }
    node.focus();
  }
  function currentId() {
    return (
      new URLSearchParams(location.search).get("id") ||
      sessionStorage.getItem("pechpunt.currentRequest")
    );
  }
  let me = null,
    currentRequest = null,
    loading = false;
  async function loadMe() {
    if (!body.hasAttribute("data-auth")) return;
    try {
      me = await api.me(area);
    } catch (e) {
      if (e.code === "UNAUTHORIZED") {
        go(area === "admin" ? "login.html" : "index.html");
        return;
      }
      throw e;
    }
    if (!me) return;
    text(
      "[data-user-name]",
      area === "admin"
        ? `Medewerker: ${me.user.first_name}`
        : me.user.first_name,
    );
    text("[data-first-name]", me.user.first_name);
    if (area === "customer") {
      const vehicle = me.vehicles[0];
      if (vehicle) {
        text(
          "[data-vehicle-name]",
          ["home", "report"].includes(page) && vehicle.brand === "Volkswagen"
            ? `VW ${vehicle.model}`
            : `${vehicle.brand} ${vehicle.model}`,
        );
        text("[data-license-plate]", vehicle.license_plate);
      }
      const left = Math.max(
        0,
        (me.membership?.included_calls || 0) - me.calls_used,
      );
      if (me.membership?.status === "active")
        text(
          "[data-member-title]",
          `Lidmaatschap actief tot ${fmtDate(me.membership.ends_at)}`,
        );
      text(
        "[data-member-usage]",
        `Oproepen dit jaar: ${me.calls_used} van ${me.membership?.included_calls || 3} gratis`,
      );
      text(
        "[data-member-remaining]",
        `Nog ${left} gratis oproepen beschikbaar`,
      );
      const meter = $(".usage-meter");
      if (meter) {
        meter.setAttribute("aria-valuenow", String(me.calls_used));
        meter.setAttribute(
          "aria-valuemax",
          String(me.membership?.included_calls || 3),
        );
        $("span", meter).style.width =
          `${Math.min(100, (me.calls_used / (me.membership?.included_calls || 3)) * 100)}%`;
      }
      const select = $("[data-vehicle-select]");
      if (select)
        select.innerHTML = me.vehicles
          .map(
            (v) =>
              `<option value="${Number(v.id)}">${esc(v.brand === "Volkswagen" ? "VW" : v.brand)} ${esc(v.model)} · ${esc(v.license_plate)}</option>`,
          )
          .join("");
      text(
        "[data-call-quota]",
        `Dit is je ${me.calls_used + 1}e oproep van ${me.membership?.included_calls || 3} gratis oproepen dit jaar.`,
      );
      if (page === "profile") {
        text(
          "[data-profile-contact]",
          `${me.user.first_name} ${me.user.last_name}\n${me.user.email}\n${me.user.phone}`,
        );
        text(
          "[data-profile-vehicle]",
          vehicle
            ? `${vehicle.brand} ${vehicle.model}\nNummerplaat: ${vehicle.license_plate}`
            : "Nog geen voertuig",
        );
      }
      if (page === "profile-edit")
        for (const [key, value] of Object.entries({ ...me.user, ...vehicle })) {
          const input = $(`form[data-form="profile"] [name="${key}"]`);
          if (input) input.value = value ?? "";
        }
    }
  }
  async function renderHome() {
    const items = (await api.requests()).filter((r) => r.status === "closed");
    text(
      "[data-history-count]",
      `${items.length} ${items.length === 1 ? "oproep" : "oproepen"}`,
    );
    const list = $("[data-home-history]");
    if (list)
      list.innerHTML = items.length
        ? items
            .slice(0, 2)
            .map(
              (r) =>
                `<a href="afgesloten.html?id=${Number(r.id)}" class="card history-row"><span class="square-icon">${icon("wheel")}</span><div><strong>${esc(r.problem)}</strong><p class="small muted">${fmtDate(r.created_at)}</p></div>${badge(r.status)}${icon("chevron")}</a>`,
            )
            .join("")
        : '<div class="card empty-state">Nog geen oproepen. Je oproepen komen hier.</div>';
  }
  async function renderCalls() {
    const items = await api.requests();
    const node = $("[data-customer-calls]");
    if (!node) return;
    node.innerHTML = items.length
      ? items
          .map(
            (r) =>
              `<section class="card"><div class="section-heading"><h2>${esc(r.status === "closed" ? r.problem : names[r.status])}</h2>${badge(r.status)}</div><p>Dossier #${Number(r.id)} · ${esc(r.location)}</p><p class="small muted">${fmtDate(r.created_at)} · ${esc(r.vehicle_name)} · ${esc(r.license_plate)}</p>${r.status === "cancelled" ? '<p class="muted">Deze oproep is geannuleerd.</p>' : `<a class="button ${r.status === "closed" ? "secondary" : ""}" href="${callPage(r.status)}?id=${Number(r.id)}">${r.status === "closed" ? "Details bekijken" : "Oproep volgen"}</a>`}</section>`,
          )
          .join("")
      : '<section class="card empty-state"><h2>Nog geen oproepen</h2><p>Je pechmeldingen komen hier.</p></section>';
  }
  function setTimeline(status) {
    const index = stageIndex[status] ?? 0;
    const labels = [
      "Oproep ontvangen",
      "Dépanneur toegewezen",
      "Onderweg",
      "Ter plaatse",
      "Afgesloten",
    ];
    $$("[data-timeline]").forEach((ol) => {
      const horizontal = ol.classList.contains("timeline-horizontal");
      ol.innerHTML = labels
        .map((s, i) => {
          const done = i < index || status === "closed",
            current = i === index;
          return `<li class="${done ? "done" : current ? "current" : ""}" ${current ? 'aria-current="step"' : ""}><span class="step-dot">${done ? "✓" : horizontal ? i + 1 : ""}</span><span>${s}</span></li>`;
        })
        .join("");
    });
  }
  async function getCustomerRequest() {
    const id = currentId();
    if (id) return api.request(id);
    const items = await api.requests();
    return page === "closed"
      ? items.find((r) => r.status === "closed") || items[0]
      : items.find((r) => !["closed", "cancelled"].includes(r.status)) ||
          items[0];
  }
  async function renderTracking() {
    const request = await getCustomerRequest();
    if (!request) {
      go("oproepen.html");
      return;
    }
    currentRequest = request;
    if (request.status === "cancelled") {
      go("oproepen.html");
      return;
    }
    const wanted = callPage(request.status),
      here = location.pathname.split("/").pop();
    if (here !== wanted) {
      location.replace(`${wanted}?id=${Number(request.id)}`);
      return;
    }
    setTimeline(request.status);
    const d = request.driver;
    if (request.status !== "closed") {
      const asset = request.status === "on_site" ? "on-site-map" : ["new", "assigned"].includes(request.status) ? "report-map" : "tracking-map";
      const image = $(".tracking-map .map-image");
      if (image) {
        const prefix = body.dataset.base || "";
        image.src = prefix + "assets/" + asset + ".svg";
        image.closest("picture")?.querySelectorAll("source").forEach(source => {
          source.srcset = prefix + "assets/" + asset + "-" + source.dataset.size + ".svg";
        });
      }
    }
    text("[data-dossier-label]", `Dossier #${request.id}`);
    text("[data-dossier-title]", `Dossier #${request.id}`);
    text("[data-request-location]", request.location);
    text("[data-summary-location]", request.location);
    text(
      "[data-summary-vehicle]",
      `${request.vehicle_name}\n${request.license_plate}`,
    );
    text("[data-provider-name]", d?.name || "Nog niet toegewezen");
    text("[data-provider-truck]", d?.truck || "We zoeken een dépanneur");
    const title = $(".page-heading h1"),
      subtitle = $(".page-heading>div>p");
    if (request.status === "new") {
      if (title) title.textContent = "Oproep ontvangen";
      if (subtitle)
        subtitle.textContent = "We zoeken een beschikbare dépanneur voor je.";
      text(
        "[data-status-banner]",
        "Je oproep is ontvangen. We zoeken een beschikbare dépanneur.",
      );
      const image = $(".tracking-map>.map-image");
      if (image) image.src = `${body.dataset.base || ""}assets/report-map.svg`;
      const contact = $("[data-provider-contact]");
      if (contact) contact.hidden = true;
      text(".provider-note", "We houden je op de hoogte.");
    } else if (request.status === "assigned" || request.status === "en_route") {
      text(
        "[data-status-banner]",
        `Dépanneur onderweg – aankomst over ${d?.eta_minutes || 18} min`,
      );
      if (subtitle)
        subtitle.textContent = `${d?.name || "Je dépanneur"} komt je helpen. Volg hier je oproep.`;
    } else if (request.status === "on_site") {
      text(
        "[data-status-banner]",
        `${d?.name || "Je dépanneur"} is ter plaatse. Je wordt nu geholpen.`,
      );
      if (subtitle)
        subtitle.textContent = `${d?.name || "Je dépanneur"} is aangekomen en helpt je verder.`;
    } else if (request.status === "closed")
      text(
        "[data-status-banner]",
        `Oproep #${request.id} is afgesloten. Je dossier is opgeslagen.`,
      );
    document.title = `${title?.textContent || "Oproep"} | Pechpunt`;
  }
  function dashboardRow(r) {
    return `<tr class="${r.status === "new" ? "new-request" : ""}"><td>${fmtTime(r.created_at)}</td><td><strong>${esc(r.customer_name)}</strong><small>#${esc(r.reference)}</small></td><td>${esc(r.license_plate)}</td><td>${esc(r.city || "Locatie")}<small>${esc(r.road || r.location)}</small></td><td>${esc(r.problem)}</td><td>${badge(r.status)}${r.status === "new" ? `<a class="button small-button" href="oproep.html?id=${Number(r.id)}">Dépanneur toewijzen <span aria-hidden="true">→</span></a>` : `<a class="small text-link call-detail-link" href="oproep.html?id=${Number(r.id)}">Bekijken</a>`}</td></tr>`;
  }
  async function renderDashboard() {
    const [all, customers, drivers] = await Promise.all([
      api.requests("admin"),
      api.customers(),
      api.drivers(),
    ]);
    const items = all.filter((r) => r.id !== 1001).slice(0, 5),
      open = all.filter((r) => !["closed", "cancelled"].includes(r.status));
    const rows = $("[data-admin-requests]");
    if (rows) rows.innerHTML = items.map(dashboardRow).join("");
    text('[data-metric="open"]', String(open.length));
    text(
      '[data-metric="customers"]',
      String(247 + customers.filter((c) => c.status === "active").length),
    );
    text(
      '[data-metric="drivers"]',
      `${drivers.filter((d) => d.status === "available").length}/${drivers.length}`,
    );
    text(
      "[data-open-description]",
      `${items.length} oproepen vandaag · ${open.length} open`,
    );
    text("[data-open-total]", `${open.length} open oproepen`);
    text("[data-request-count]", `${items.length} oproepen weergegeven`);
  }
  let allRequests = [],
    allCustomers = [],
    allDrivers = [];
  function renderRequestRows() {
    const query = ($('[name="request_search"]')?.value || "").toLowerCase(),
      status = $("[data-request-filter]")?.value || "";
    const list = allRequests.filter(
      (r) =>
        (!status || r.status === status) &&
        `${r.customer_name} ${r.license_plate} ${r.reference}`
          .toLowerCase()
          .includes(query),
    );
    const target = $("[data-all-requests]");
    if (target)
      target.innerHTML =
        list
          .map(
            (r) =>
              `<tr><td>#${esc(r.reference)}</td><td>${esc(r.customer_name)}</td><td>${esc(r.license_plate)}</td><td>${esc(r.location)}</td><td>${esc(r.problem)}</td><td>${badge(r.status)}</td><td><a class="text-link" href="oproep.html?id=${Number(r.id)}">Bekijken</a></td></tr>`,
          )
          .join("") || '<tr><td colspan="7">Geen oproepen gevonden.</td></tr>';
  }
  async function renderAllRequests() {
    allRequests = await api.requests("admin");
    renderRequestRows();
  }
  function renderCustomerRows() {
    const query = ($('[name="customer_search"]')?.value || "").toLowerCase(),
      status = $("[data-client-status]")?.value || "";
    const list = allCustomers.filter(
      (c) =>
        (!status || c.status === status) &&
        `${c.first_name} ${c.last_name} ${c.email} ${c.vehicles.map((v) => v.license_plate).join(" ")}`
          .toLowerCase()
          .includes(query),
    );
    const target = $("[data-clients]");
    if (target)
      target.innerHTML = list
        .map(
          (c) =>
            `<tr><td>${esc(c.first_name)} ${esc(c.last_name)}</td><td>${esc(c.email)}</td><td>${c.vehicles.map((v) => `${esc(v.brand)} ${esc(v.model)}<small>${esc(v.license_plate)}</small>`).join("")}</td><td><span class="badge ${c.status === "active" ? "success" : "warning"}">${c.status === "active" ? "Actief" : "In behandeling"}</span></td><td>${c.status === "pending" ? `<button class="button" type="button" data-activate="${Number(c.id)}">Account activeren</button>` : "Account actief"}</td></tr>`,
        )
        .join("");
    const empty = $("[data-clients-empty]");
    if (empty) empty.hidden = Boolean(list.length);
  }
  async function renderCustomers() {
    allCustomers = await api.customers();
    renderCustomerRows();
  }
  async function renderAdminCall() {
    const id = new URLSearchParams(location.search).get("id") || 1042;
    const [request, drivers] = await Promise.all([
      api.request(id, "admin"),
      api.drivers(),
    ]);
    currentRequest = request;
    setTimeline(request.status);
    text("[data-admin-reference]", `#${request.id}`);
    text("[data-request-customer]", request.customer_name);
    text("[data-request-phone]", request.phone || "Via de centrale");
    text("[data-license-plate]", request.license_plate);
    text("[data-vehicle-name]", request.vehicle_name);
    text("[data-request-problem]", request.problem);
    text("[data-request-location]", request.location);
    text(
      "[data-request-notes]",
      request.notes ? `Opmerking: ${request.notes}` : "Geen extra opmerking.",
    );
    text(
      "[data-request-date]",
      `${fmtDate(request.created_at)} ${fmtTime(request.created_at)}`,
    );
    const longDate = new Intl.DateTimeFormat("nl-BE", {
      day: "numeric",
      month: "long",
      year: "numeric",
    }).format(new Date(request.created_at));
    text(
      "[data-request-received]",
      `${longDate} om ${fmtTime(request.created_at)}`,
    );
    const b = $("[data-admin-status]");
    if (b) {
      b.textContent = names[request.status];
      b.className = `badge status-${request.status}`;
    }
    const options = $("[data-driver-options]"),
      button = $("[data-dispatch-button]");
    if (["new", "assigned"].includes(request.status)) {
      text("[data-assignment-heading]", "Dépanneur toewijzen");
      text("[data-assignment-description]", "Kies een beschikbare dépanneur.");
      const ordered = [...drivers].sort(
        (a, b) =>
          (a.status !== "available") - (b.status !== "available") ||
          a.distance_km - b.distance_km,
      );
      let first = true;
      options.innerHTML = ordered
        .slice(0, 4)
        .map((d) => {
          const enabled = d.status === "available",
            checked = enabled && first;
          if (checked) first = false;
          return `<label class="driver-option ${enabled ? "" : "unavailable"}"><input type="radio" name="driver_id" value="${Number(d.id)}" ${checked ? "checked" : ""} ${enabled ? "" : "disabled"} required><span><strong>${esc(d.name)}</strong><span class="badge ${enabled ? "success" : "neutral"}">${enabled ? "Beschikbaar" : "Bezet"}</span><small>${Number(d.distance_km)} km · ${Number(d.eta_minutes)} min aankomst</small></span></label>`;
        })
        .join("");
      button.textContent = "Dépanneur uitsturen";
      button.disabled = first;
      button.dataset.mode = "dispatch";
      const selected = ordered.find((d) => d.status === "available");
      text(
        "[data-dispatch-hint]",
        selected
          ? `Aankomst na uitsturen: ongeveer ${selected.eta_minutes} min`
          : "Er is momenteel geen dépanneur beschikbaar.",
      );
    } else {
      const d = request.driver;
      text(
        "[data-assignment-heading]",
        request.status === "closed" ? "Oproep afgesloten" : "Je dépanneur",
      );
      text(
        "[data-assignment-description]",
        d ? `${d.name} · ${d.truck}` : "Geen dépanneur toegewezen.",
      );
      options.innerHTML = `<div class="notice success"><div><strong>${esc(names[request.status])}</strong><p>${request.status === "en_route" ? "De dépanneur is onderweg naar de klant." : request.status === "on_site" ? "De dépanneur is ter plaatse en helpt de klant." : "Dit dossier is afgehandeld en opgeslagen."}</p></div></div>`;
      button.dataset.mode = "advance";
      button.textContent =
        request.status === "en_route"
          ? "Ter plaatse melden"
          : request.status === "on_site"
            ? "Oproep afsluiten"
            : "Dossier afgesloten";
      button.disabled = ["closed", "cancelled"].includes(request.status);
      text(
        "[data-dispatch-hint]",
        "De klant ziet deze status automatisch in de opvolgpagina.",
      );
    }
  }
  async function renderDrivers() {
    allDrivers = await api.drivers();
    renderDriverRows();
    text(
      '[data-metric="drivers"]',
      String(allDrivers.filter((d) => d.status === "available").length),
    );
    text(
      '[data-metric="busy"]',
      String(allDrivers.filter((d) => d.status === "busy").length),
    );
    text(
      '[data-metric="offline"]',
      String(allDrivers.filter((d) => d.status === "offline").length),
    );
  }
  function renderDriverRows() {
    const target = $("[data-drivers]");
    if (!target) return;
    const q = ($('[name="driver_search"]')?.value || "").toLowerCase();
    target.innerHTML = allDrivers
      .filter((d) =>
        `${d.name} ${d.region} ${d.truck}`.toLowerCase().includes(q),
      )
      .map(
        (d) =>
          `<tr><td>${esc(d.name)}</td><td>${esc(d.region)}</td><td><span class="badge ${d.status === "available" ? "success" : d.status === "busy" ? "warning" : "neutral"}">${{ available: "Beschikbaar", busy: "Onderweg", offline: "Niet inzetbaar" }[d.status]}</span></td><td>${esc(d.truck)}</td></tr>`,
      )
      .join("");
  }
  async function refresh() {
    if (loading) return;
    loading = true;
    try {
      if (page === "pending") {
        const result = await api.pending();
        if (result?.status === "active") {
          text("[data-pending-title]", "Je account is actief");
          const n = $("[data-pending-message]");
          if (n) {
            n.innerHTML =
              '<div class="notice success"><div><strong>Je aanvraag is goedgekeurd</strong><p>Je kunt nu inloggen met je eigen e-mailadres en wachtwoord.</p></div></div>';
          }
        }
        return;
      }
      if (page === "home") await renderHome();
      if (page === "calls") await renderCalls();
      if (["tracking", "on-site", "closed"].includes(page))
        await renderTracking();
      if (page === "dashboard") await renderDashboard();
      if (page === "admin-calls") await renderAllRequests();
      if (page === "customers") await renderCustomers();
      if (page === "admin-call") await renderAdminCall();
      if (page === "drivers") await renderDrivers();
    } catch (e) {
      if (e.code === "NOT_FOUND") {
        go(`${body.dataset.base || ""}404.html`);
      } else if (e.code === "UNAUTHORIZED") {
        go(area === "admin" ? "login.html" : "index.html");
      } else toast(e.message);
    } finally {
      loading = false;
    }
  }
  document.addEventListener("submit", async (event) => {
    const form = event.target.closest("form[data-form]");
    if (!form) return;
    event.preventDefault();
    if (!form.reportValidity()) return;
    const fields = Object.fromEntries(new FormData(form).entries()),
      type = form.dataset.form,
      button = $('button[type="submit"]', form);
    const error = $(".form-error", form);
    if (error) error.hidden = true;
    const original = button?.textContent;
    if (button) {
      button.disabled = true;
      button.textContent = "Even geduld…";
    }
    try {
      if (type === "customer-login") {
        await api.login("customer", fields);
        form.reset();
        go("home.html");
      } else if (type === "admin-login") {
        await api.login("admin", fields);
        form.reset();
        go("dashboard.html");
      } else if (type === "register") {
        await api.register(fields);
        form.reset();
        go("in-behandeling.html");
      } else if (type === "admin-customer") {
        await api.addCustomer(fields);
        form.reset();
        sessionStorage.setItem("pechpunt.flash", "Klant opgeslagen.");
        go("klanten.html");
      } else if (type === "profile") {
        await api.saveProfile(fields);
        sessionStorage.setItem(
          "pechpunt.flash",
          "Je gegevens zijn opgeslagen.",
        );
        go("profiel.html");
      } else if (type === "report") {
        const request = await api.createRequest(fields);
        go(`hulp-onderweg.html?id=${request.id}`);
      } else if (type === "dispatch") {
        if (button.dataset.mode === "advance")
          await api.advance(currentRequest.id);
        else await api.dispatch(currentRequest.id, fields.driver_id);
        await renderAdminCall();
        toast("De oproepstatus is bijgewerkt.");
      } else if (type === "forgot") {
        const result = await api.forgot(fields);
        if (result.demo_token)
          sessionStorage.setItem("pechpunt.demoResetToken", result.demo_token);
        else sessionStorage.removeItem("pechpunt.demoResetToken");
        go("wachtwoord-verzonden.html");
      } else if (type === "reset") {
        fields.token =
          new URLSearchParams(location.search).get("token") ||
          sessionStorage.getItem("pechpunt.demoResetToken") ||
          "";
        await api.resetPassword(fields);
        sessionStorage.removeItem("pechpunt.demoResetToken");
        form.reset();
        go("wachtwoord-gewijzigd.html");
      }
    } catch (e) {
      formError(form, e);
    } finally {
      if (button && type !== "dispatch") {
        button.disabled = false;
        button.textContent = original;
      } else if (button) {
        try {
          await renderAdminCall();
        } catch {}
      }
    }
  });
  document.addEventListener("click", async (event) => {
    const passwordButton = event.target.closest(".show-password");
    if (passwordButton) {
      const input = $("input", passwordButton.closest(".input-wrap"));
      const visible = input.type === "password";
      input.type = visible ? "text" : "password";
      passwordButton.setAttribute("aria-pressed", String(visible));
      passwordButton.setAttribute(
        "aria-label",
        visible ? "Wachtwoord verbergen" : "Wachtwoord tonen",
      );
      return;
    }
    const logout = event.target.closest("[data-logout]");
    if (logout) {
      event.preventDefault();
      await api.logout(logout.dataset.logout);
      go(logout.getAttribute("href"));
      return;
    }
    if (event.target.closest("[data-open-location]")) {
      $("#location-dialog")?.showModal();
      return;
    }
    if (event.target.closest("[data-provider-contact]")) {
      $("#contact-dialog")?.showModal();
      return;
    }
    if (event.target.closest("[data-cancel-request]")) {
      $("#cancel-dialog")?.showModal();
      return;
    }
    const close = event.target.closest("[data-close-dialog]");
    if (close) {
      close.closest("dialog")?.close();
      return;
    }
    if (event.target.closest("[data-confirm-cancel]")) {
      try {
        await api.cancel(currentRequest.id);
        $("#cancel-dialog").close();
        go("oproepen.html");
      } catch (e) {
        toast(e.message);
      }
      return;
    }
    const activate = event.target.closest("[data-activate]");
    if (activate) {
      activate.disabled = true;
      try {
        await api.activateCustomer(activate.dataset.activate);
        await renderCustomers();
        toast("Het account is geactiveerd.");
      } catch (e) {
        toast(e.message);
        activate.disabled = false;
      }
    }
  });
  $("#location-dialog")?.addEventListener("close", (event) => {
    const dialog = event.target;
    if (dialog.returnValue === "save") {
      const value = $('[name="location_edit"]', dialog).value.trim();
      if (value) {
        text("[data-location-display]", value);
        $(
          '[name="location"]',
          document.querySelector('[data-form="report"]'),
        ).value = value;
      }
    }
  });
  document.addEventListener("input", (event) => {
    if (event.target.name === "customer_search") renderCustomerRows();
    if (event.target.name === "request_search") renderRequestRows();
    if (event.target.name === "driver_search") renderDriverRows();
  });
  document.addEventListener("change", (event) => {
    if (event.target.matches("[data-client-status]")) renderCustomerRows();
    if (event.target.matches("[data-request-filter]")) renderRequestRows();
  });
  window.addEventListener("storage", (event) => {
    if (event.key === window.PECHPUNT_CONFIG.demoStorageKey) refresh();
  });
  const notes = document.querySelector('[data-form="report"] textarea[name="notes"]');
  if (notes) {
    const mobile = window.matchMedia('(max-width: 767px)');
    const updatePlaceholder = () => { notes.placeholder = mobile.matches ? 'Extra info (optioneel)' : 'Beschrijf kort je situatie…'; };
    updatePlaceholder();
    mobile.addEventListener('change', updatePlaceholder);
  }
  document.querySelector('[data-vehicle-select]')?.addEventListener('change', event => {
    const selected = me?.vehicles.find(vehicle => String(vehicle.id) === event.target.value);
    if (selected) {
      text('[data-vehicle-name]', (selected.brand === 'Volkswagen' ? 'VW' : selected.brand) + ' ' + selected.model);
      text('[data-license-plate]', selected.license_plate);
    }
  });
  async function init() {
    try {
      if (window.PECHPUNT_CONFIG.dataMode === "demo")
        await window.PechpuntData.ready;
      await loadMe();
      await refresh();
      const flash = sessionStorage.getItem("pechpunt.flash");
      if (flash) {
        sessionStorage.removeItem("pechpunt.flash");
        toast(flash);
      }
      if (page === "reset-sent" && window.PECHPUNT_CONFIG.dataMode === "demo") {
        const token = sessionStorage.getItem("pechpunt.demoResetToken");
        if (token) {
          const demo = document.createElement("p");
          demo.className = "small muted demo-recovery";
          demo.innerHTML = `Lokale demonstratie: er wordt geen echte e-mail verstuurd. <a class="text-link" href="wachtwoord-reset.html?token=${encodeURIComponent(token)}">Open de voorbeeld-herstellink</a>.`;
          $(".auth-card").append(demo);
        }
      }
      if (
        [
          "tracking",
          "on-site",
          "closed",
          "dashboard",
          "admin-call",
          "customers",
          "pending",
        ].includes(page)
      )
        setInterval(() => {
          if (!document.hidden) refresh();
        }, 5000);
    } catch (e) {
      toast(e.message);
    }
  }
  init();
})();
