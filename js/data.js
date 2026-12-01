/* Local, fictional demonstration data. This file is not authentication or database security. */
(() => {
  "use strict";
  const C = window.PECHPUNT_CONFIG;
  const copy = (value) => JSON.parse(JSON.stringify(value));
  const normalized = (value) => String(value || "").trim();
  const fail = (message, code = "VALIDATION") => {
    const error = new Error(message);
    error.code = code;
    throw error;
  };
  const publicUser = (user) => {
    const { password_hash, password_salt, ...safe } = user;
    return copy(safe);
  };
  async function hash(password, salt) {
    const bytes = new TextEncoder().encode(`${salt}:${password}`);
    const digest = await crypto.subtle.digest("SHA-256", bytes);
    return Array.from(new Uint8Array(digest), (x) =>
      x.toString(16).padStart(2, "0"),
    ).join("");
  }
  const save = (db) => {
    localStorage.setItem(C.demoStorageKey, JSON.stringify(db));
    window.dispatchEvent(new Event("pechpunt:data"));
  };
  const read = () => {
    const text = localStorage.getItem(C.demoStorageKey);
    if (!text)
      fail(
        "Open deze website via de lokale server en vernieuw de pagina.",
        "STORAGE",
      );
    try {
      return JSON.parse(text);
    } catch {
      fail(
        "De lokale voorbeeldgegevens kunnen niet worden gelezen.",
        "STORAGE",
      );
    }
  };
  const seed = async () => {
    if (localStorage.getItem(C.demoStorageKey)) return;
    const salt = crypto.randomUUID();
    const passwordHash = await hash("Pechpunt2026!", salt);
    const users = [
      {
        id: 1,
        role: "customer",
        first_name: "Sarah",
        last_name: "Peeters",
        email: C.demoCustomerEmail,
        phone: "+32 470 12 34 56",
        status: "active",
        password_hash: passwordHash,
        password_salt: salt,
        created_at: "2026-09-14T09:00:00+02:00",
        activated_at: "2026-09-14T09:00:00+02:00",
        activated_by: 2,
      },
      {
        id: 2,
        role: "admin",
        first_name: "Tom",
        last_name: "Vermeulen",
        email: C.demoAdminEmail,
        phone: "",
        status: "active",
        password_hash: passwordHash,
        password_salt: salt,
        created_at: "2026-01-01T09:00:00+01:00",
      },
    ];
    const requests = [
      {
        id: 1042,
        reference: "OP-0185",
        customer_id: 1,
        customer_name: "Sarah Peeters",
        phone: "+32 470 12 34 56",
        vehicle_id: 1,
        vehicle_name: "Volkswagen Golf",
        license_plate: "1-ABC-123",
        problem: "Lekke band",
        location: "E40 richting Brussel, km 52",
        city: "Gent",
        road: "E40 · Drongen",
        notes: "Staat op de pechstrook, lichten werken nog.",
        status: "new",
        driver_id: null,
        created_at: "2026-11-27T10:42:00+01:00",
        history: [{ status: "new", at: "2026-11-27T10:42:00+01:00" }],
      },
      {
        id: 1041,
        reference: "OP-0184",
        customer_id: null,
        customer_name: "Jonas De Smet",
        phone: "",
        vehicle_name: "Opel Corsa",
        license_plate: "2-DJK-456",
        city: "Antwerpen",
        road: "R1 · Berchem",
        problem: "Motor start niet",
        location: "R1 · Berchem, Antwerpen",
        notes: "",
        status: "assigned",
        driver_id: 6,
        created_at: "2026-11-27T10:35:00+01:00",
        history: [],
      },
      {
        id: 1040,
        reference: "OP-0183",
        customer_id: null,
        customer_name: "Emma Jacobs",
        phone: "",
        vehicle_name: "Toyota Yaris",
        license_plate: "1-GHT-789",
        city: "Brussel",
        road: "E19 · Vilvoorde",
        problem: "Accu leeg",
        location: "E19 · Vilvoorde",
        notes: "",
        status: "en_route",
        driver_id: 7,
        created_at: "2026-11-27T10:21:00+01:00",
        history: [],
      },
      {
        id: 1039,
        reference: "OP-0182",
        customer_id: null,
        customer_name: "Lucas Martens",
        phone: "",
        vehicle_name: "Peugeot 208",
        license_plate: "2-KLM-321",
        city: "Leuven",
        road: "E314 · Wilsele",
        problem: "Oververhitting",
        location: "E314 · Wilsele",
        notes: "",
        status: "closed",
        driver_id: 2,
        created_at: "2026-11-27T09:58:00+01:00",
        history: [],
      },
      {
        id: 1038,
        reference: "OP-0181",
        customer_id: null,
        customer_name: "Noor Willems",
        phone: "",
        vehicle_name: "Renault Clio",
        license_plate: "1-PQR-654",
        city: "Namen",
        road: "E411 · Wierde",
        problem: "Lekke band",
        location: "E411 · Wierde",
        notes: "",
        status: "closed",
        driver_id: 3,
        created_at: "2026-11-27T09:32:00+01:00",
        history: [],
      },
      {
        id: 1001,
        reference: "OP-0141",
        customer_id: 1,
        customer_name: "Sarah Peeters",
        phone: "+32 470 12 34 56",
        vehicle_id: 1,
        vehicle_name: "Volkswagen Golf",
        license_plate: "1-ABC-123",
        city: "Gent",
        road: "E40",
        problem: "Lekke band",
        location: "E40 · Gent",
        notes: "",
        status: "closed",
        driver_id: 1,
        created_at: "2026-03-12T11:30:00+01:00",
        history: [],
      },
    ];
    const drivers = [
      {
        id: 1,
        name: "Kevin",
        region: "Antwerpen",
        truck: "TRK-482",
        status: "available",
        distance_km: 5,
        eta_minutes: 18,
      },
      {
        id: 2,
        name: "Tom De Smet",
        region: "Gent",
        truck: "TRK-301",
        status: "available",
        distance_km: 6,
        eta_minutes: 12,
      },
      {
        id: 3,
        name: "Lotte Vermeulen",
        region: "Gent",
        truck: "TRK-207",
        status: "available",
        distance_km: 9,
        eta_minutes: 18,
      },
      {
        id: 4,
        name: "Youssef Benali",
        region: "Brussel",
        truck: "TRK-163",
        status: "available",
        distance_km: 14,
        eta_minutes: 22,
      },
      {
        id: 5,
        name: "Marc Dubois",
        region: "Gent",
        truck: "TRK-099",
        status: "busy",
        distance_km: 8,
        eta_minutes: 35,
      },
      {
        id: 6,
        name: "Pieter Janssens",
        region: "Antwerpen",
        truck: "TRK-115",
        status: "busy",
        distance_km: 22,
        eta_minutes: 30,
      },
      {
        id: 7,
        name: "Amira De Wolf",
        region: "Brussel",
        truck: "TRK-288",
        status: "available",
        distance_km: 16,
        eta_minutes: 25,
      },
      {
        id: 8,
        name: "Jan Peeters",
        region: "Leuven",
        truck: "TRK-314",
        status: "offline",
        distance_km: 40,
        eta_minutes: 45,
      },
    ];
    if (!localStorage.getItem(C.demoStorageKey))
      save({
        schema_version: 1,
        users,
        vehicles: [
          {
            id: 1,
            customer_id: 1,
            brand: "Volkswagen",
            model: "Golf",
            license_plate: "1-ABC-123",
          },
        ],
        memberships: [
          {
            id: 1,
            customer_id: 1,
            status: "active",
            ends_at: "2027-09-14",
            included_calls: 3,
          },
        ],
        requests,
        drivers,
        notifications: [],
        reset_tokens: [],
      });
  };
  const ready = C.dataMode === "demo" ? seed() : Promise.resolve();
  const getSession = (role) => {
    try {
      return JSON.parse(
        sessionStorage.getItem(`pechpunt.${role}.session`) || "null",
      );
    } catch {
      return null;
    }
  };
  const userFor = (db, role) => {
    const session = getSession(role);
    const user = db.users.find(
      (u) =>
        u.id === session?.user_id && u.role === role && u.status === "active",
    );
    if (!user) fail("Log opnieuw in om verder te gaan.", "UNAUTHORIZED");
    return user;
  };
  const requireAdmin = (db) => userFor(db, "admin");
  const requestFor = (db, id, role) => {
    const user = userFor(db, role);
    const item = db.requests.find((r) => r.id === Number(id));
    if (!item || (role !== "admin" && item.customer_id !== user.id))
      fail("Deze oproep is niet gevonden.", "NOT_FOUND");
    return item;
  };
  const enrich = (db, item) =>
    copy({
      ...item,
      driver: db.drivers.find((d) => d.id === item.driver_id) || null,
    });
  const validateCustomer = (fields) => {
    for (const key of [
      "first_name",
      "last_name",
      "email",
      "phone",
      "license_plate",
      "brand",
      "model",
    ])
      if (!normalized(fields[key])) fail("Vul alle verplichte gegevens in.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fields.email))
      fail("Vul een geldig e-mailadres in.");
  };
  const createCustomer = async (db, fields, activate, adminId = null) => {
    validateCustomer(fields);
    const email = normalized(fields.email).toLowerCase();
    if (db.users.some((u) => u.email.toLowerCase() === email))
      fail("Er bestaat al een account met dit e-mailadres.");
    if (String(fields.password || "").length < 8)
      fail("Gebruik een wachtwoord van minimaal 8 tekens.");
    const salt = crypto.randomUUID();
    const id = Math.max(0, ...db.users.map((u) => u.id)) + 1;
    const at = new Date().toISOString();
    const user = {
      id,
      role: "customer",
      first_name: normalized(fields.first_name),
      last_name: normalized(fields.last_name),
      email,
      phone: normalized(fields.phone),
      status: activate ? "active" : "pending",
      password_hash: await hash(fields.password, salt),
      password_salt: salt,
      created_at: at,
      activated_at: activate ? at : null,
      activated_by: adminId,
    };
    db.users.push(user);
    db.vehicles.push({
      id: Math.max(0, ...db.vehicles.map((v) => v.id)) + 1,
      customer_id: id,
      brand: normalized(fields.brand),
      model: normalized(fields.model),
      license_plate: normalized(fields.license_plate).toUpperCase(),
    });
    if (activate)
      db.memberships.push({
        id: Math.max(0, ...db.memberships.map((m) => m.id)) + 1,
        customer_id: id,
        status: "active",
        ends_at: `${new Date().getFullYear() + 1}-09-14`,
        included_calls: 3,
      });
    return user;
  };
  const api = {
    ready,
    session: getSession,
    async login(role, fields) {
      await ready;
      const db = read();
      const user = db.users.find(
        (u) =>
          u.role === role &&
          u.email.toLowerCase() === normalized(fields.email).toLowerCase(),
      );
      if (
        !user ||
        (await hash(fields.password || "", user.password_salt)) !==
          user.password_hash
      )
        fail(
          "Controleer je e-mailadres en wachtwoord en probeer opnieuw.",
          "LOGIN",
        );
      if (user.status !== "active") {
        sessionStorage.setItem("pechpunt.pendingEmail", user.email);
        fail(
          "Je aanvraag is nog in behandeling. Wacht op de bevestigingsmail voordat je inlogt.",
          "PENDING",
        );
      }
      sessionStorage.setItem(
        `pechpunt.${role}.session`,
        JSON.stringify({ user_id: user.id, role }),
      );
      return publicUser(user);
    },
    async logout(role) {
      sessionStorage.removeItem(`pechpunt.${role}.session`);
    },
    async register(fields) {
      await ready;
      const db = read();
      const user = await createCustomer(db, fields, false);
      save(db);
      sessionStorage.setItem("pechpunt.pendingEmail", user.email);
      return publicUser(user);
    },
    async pending() {
      await ready;
      const db = read();
      const email = sessionStorage.getItem("pechpunt.pendingEmail");
      const user = db.users.find((u) => u.email === email);
      return user ? { email, status: user.status } : null;
    },
    async me(role = "customer") {
      await ready;
      const db = read();
      const user = userFor(db, role);
      return {
        user: publicUser(user),
        vehicles: db.vehicles.filter((v) => v.customer_id === user.id),
        membership:
          db.memberships.find((m) => m.customer_id === user.id) || null,
        calls_used: db.requests.filter(
          (r) => r.customer_id === user.id && r.status === "closed",
        ).length,
      };
    },
    async saveProfile(fields) {
      await ready;
      validateCustomer(fields);
      const db = read();
      const user = userFor(db, "customer");
      const email = normalized(fields.email).toLowerCase();
      if (
        db.users.some(
          (u) => u.id !== user.id && u.email.toLowerCase() === email,
        )
      )
        fail("Dit e-mailadres is al in gebruik.");
      for (const key of ["first_name", "last_name", "phone"])
        user[key] = normalized(fields[key]);
      user.email = email;
      const vehicle = db.vehicles.find((v) => v.customer_id === user.id);
      if (vehicle)
        Object.assign(vehicle, {
          brand: normalized(fields.brand),
          model: normalized(fields.model),
          license_plate: normalized(fields.license_plate).toUpperCase(),
        });
      save(db);
      return publicUser(user);
    },
    async customers() {
      await ready;
      const db = read();
      requireAdmin(db);
      return db.users
        .filter((u) => u.role === "customer")
        .map((u) => ({
          ...publicUser(u),
          vehicles: db.vehicles.filter((v) => v.customer_id === u.id),
        }));
    },
    async addCustomer(fields) {
      await ready;
      const db = read();
      const admin = requireAdmin(db);
      const user = await createCustomer(
        db,
        fields,
        fields.activate === "on",
        admin.id,
      );
      save(db);
      return publicUser(user);
    },
    async activateCustomer(id) {
      await ready;
      const db = read();
      const admin = requireAdmin(db);
      const user = db.users.find(
        (u) => u.id === Number(id) && u.role === "customer",
      );
      if (!user) fail("Klant niet gevonden.", "NOT_FOUND");
      if (user.status === "active") return publicUser(user);
      user.status = "active";
      user.activated_at = new Date().toISOString();
      user.activated_by = admin.id;
      if (!db.memberships.some((m) => m.customer_id === user.id))
        db.memberships.push({
          id: Math.max(0, ...db.memberships.map((m) => m.id)) + 1,
          customer_id: user.id,
          status: "active",
          ends_at: `${new Date().getFullYear() + 1}-09-14`,
          included_calls: 3,
        });
      db.notifications.push({
        id: crypto.randomUUID(),
        user_id: user.id,
        type: "account_activated",
        created_at: user.activated_at,
        delivery_status: "demo_only",
      });
      save(db);
      return publicUser(user);
    },
    async requests(role = "customer") {
      await ready;
      const db = read();
      const user = userFor(db, role);
      return db.requests
        .filter((r) => role === "admin" || r.customer_id === user.id)
        .sort((a, b) => b.id - a.id)
        .map((r) => enrich(db, r));
    },
    async request(id, role = "customer") {
      await ready;
      const db = read();
      return enrich(db, requestFor(db, id, role));
    },
    async createRequest(fields) {
      await ready;
      const db = read();
      const user = userFor(db, "customer");
      const vehicle = db.vehicles.find(
        (v) => v.id === Number(fields.vehicle_id) && v.customer_id === user.id,
      );
      if (!vehicle) fail("Selecteer je voertuig.");
      if (
        ![
          "Start niet",
          "Lekke band",
          "Batterij leeg",
          "Ongeval",
          "Sleutels kwijt",
          "Andere",
        ].includes(fields.problem)
      )
        fail("Kies wat er aan de hand is.");
      if (!normalized(fields.location)) fail("Vul je locatie in.");
      const existing = db.requests.find(
        (r) =>
          r.customer_id === user.id &&
          !["closed", "cancelled"].includes(r.status) &&
          r.id > 1042,
      );
      if (existing)
        fail("Je hebt al een lopende oproep. Open die via Mijn oproepen.");
      const id = Math.max(...db.requests.map((r) => r.id)) + 1;
      const now = new Date().toISOString();
      const item = {
        id,
        reference: `OP-${String(id - 857).padStart(4, "0")}`,
        customer_id: user.id,
        customer_name: `${user.first_name} ${user.last_name}`,
        phone: user.phone,
        vehicle_id: vehicle.id,
        vehicle_name: `${vehicle.brand} ${vehicle.model}`,
        license_plate: vehicle.license_plate,
        problem: fields.problem,
        location: normalized(fields.location),
        city: "Jouw locatie",
        road: normalized(fields.location),
        notes: normalized(fields.notes).slice(0, 2000),
        status: "new",
        driver_id: null,
        created_at: now,
        history: [{ status: "new", at: now }],
      };
      db.requests.push(item);
      save(db);
      sessionStorage.setItem("pechpunt.currentRequest", String(id));
      return enrich(db, item);
    },
    async drivers() {
      await ready;
      const db = read();
      requireAdmin(db);
      return copy(db.drivers);
    },
    async dispatch(id, driverId) {
      await ready;
      const db = read();
      const item = requestFor(db, id, "admin");
      const driver = db.drivers.find((d) => d.id === Number(driverId));
      if (!["new", "assigned"].includes(item.status))
        fail("Deze oproep is al toegewezen of afgesloten.");
      if (!driver || driver.status !== "available")
        fail("Kies een beschikbare dépanneur.");
      const now = new Date().toISOString();
      item.driver_id = driver.id;
      item.status = "en_route";
      item.history.push(
        { status: "assigned", at: now },
        { status: "en_route", at: now },
      );
      driver.status = "busy";
      save(db);
      return enrich(db, item);
    },
    async advance(id) {
      await ready;
      const db = read();
      const item = requestFor(db, id, "admin");
      const next = {
        assigned: "en_route",
        en_route: "on_site",
        on_site: "closed",
      }[item.status];
      if (!next) fail("Deze status kan nu niet worden gewijzigd.");
      item.status = next;
      item.history.push({ status: next, at: new Date().toISOString() });
      if (next === "closed") {
        item.closed_at = new Date().toISOString();
        const d = db.drivers.find((d) => d.id === item.driver_id);
        if (d) d.status = "available";
      }
      save(db);
      return enrich(db, item);
    },
    async cancel(id) {
      await ready;
      const db = read();
      const item = requestFor(db, id, "customer");
      if (!["new", "assigned", "en_route"].includes(item.status))
        fail("Je kunt deze oproep niet meer annuleren.");
      item.status = "cancelled";
      item.history.push({ status: "cancelled", at: new Date().toISOString() });
      const d = db.drivers.find((d) => d.id === item.driver_id);
      if (d) d.status = "available";
      save(db);
      return enrich(db, item);
    },
    async forgot(fields) {
      await ready;
      const db = read();
      const user = db.users.find(
        (u) => u.email.toLowerCase() === normalized(fields.email).toLowerCase(),
      );
      if (user) {
        const token = crypto.randomUUID();
        db.reset_tokens.push({
          token,
          user_id: user.id,
          expires_at: Date.now() + 30 * 60 * 1000,
          used: false,
        });
        save(db);
        return { demo_token: token };
      }
      return {};
    },
    async resetPassword(fields) {
      await ready;
      const db = read();
      if (String(fields.password || "").length < 8)
        fail("Gebruik minimaal 8 tekens.");
      if (fields.password !== fields.password_confirmation)
        fail("De wachtwoorden komen niet overeen.");
      let user;
      let reset;
      if (fields.token) {
        reset = db.reset_tokens.find(
          (t) =>
            t.token === fields.token && !t.used && t.expires_at > Date.now(),
        );
        if (reset) user = db.users.find((u) => u.id === reset.user_id);
      } else {
        try {
          user = userFor(db, "customer");
        } catch {}
      }
      if (!user)
        fail(
          "Deze herstellink is ongeldig of verlopen. Vraag een nieuwe link aan.",
          "EXPIRED",
        );
      const salt = crypto.randomUUID();
      user.password_salt = salt;
      user.password_hash = await hash(fields.password, salt);
      if (reset) reset.used = true;
      save(db);
      return { ok: true };
    },
  };
  window.PechpuntData = Object.freeze(api);
})();
