/* Swap the demo adapter for PHP endpoints without rewriting page event handlers. */
(() => {
  "use strict";
  const config = window.PECHPUNT_CONFIG;
  const projectRoot = new URL(
    document.body.dataset.base || "./",
    document.baseURI,
  );
  const endpoints = {
    login: "auth/login.php",
    logout: "auth/logout.php",
    register: "customers/register.php",
    pending: "customers/pending.php",
    me: "auth/me.php",
    saveProfile: "customers/update.php",
    customers: "admin/customers.php",
    addCustomer: "admin/create-customer.php",
    activateCustomer: "admin/activate-customer.php",
    requests: "requests/list.php",
    request: "requests/show.php",
    createRequest: "requests/create.php",
    drivers: "admin/drivers.php",
    dispatch: "admin/dispatch.php",
    advance: "admin/advance-status.php",
    cancel: "requests/cancel.php",
    forgot: "auth/forgot-password.php",
    resetPassword: "auth/reset-password.php",
  };
  const argsToBody = (method, args) =>
    ({
      login: { role: args[0], ...args[1] },
      logout: { role: args[0] },
      register: args[0],
      me: { role: args[0] || "customer" },
      saveProfile: args[0],
      addCustomer: args[0],
      activateCustomer: { customer_id: args[0] },
      requests: { role: args[0] || "customer" },
      request: { request_id: args[0], role: args[1] || "customer" },
      createRequest: args[0],
      dispatch: { request_id: args[0], driver_id: args[1] },
      advance: { request_id: args[0] },
      cancel: { request_id: args[0] },
      forgot: args[0],
      resetPassword: args[0],
    })[method] || {};
  async function call(method, ...args) {
    if (config.dataMode === "demo") return window.PechpuntData[method](...args);
    const csrf =
      document.querySelector('meta[name="csrf-token"]')?.content || "";
    const response = await fetch(
      new URL(config.apiBase + endpoints[method], projectRoot),
      {
        method: "POST",
        credentials: "same-origin",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          ...(csrf ? { "X-CSRF-Token": csrf } : {}),
        },
        body: JSON.stringify(argsToBody(method, args)),
      },
    );
    let json;
    try {
      json = await response.json();
    } catch {
      throw new Error(
        "De server gaf geen geldig antwoord. Probeer het opnieuw.",
      );
    }
    if (!response.ok || !json.ok) {
      const e = new Error(json.error?.message || "Het verzoek is mislukt.");
      e.code = json.error?.code;
      throw e;
    }
    return json.data;
  }
  const api = {};
  for (const method of Object.keys(endpoints))
    api[method] = (...args) => call(method, ...args);
  window.PechpuntApi = Object.freeze(api);
})();
