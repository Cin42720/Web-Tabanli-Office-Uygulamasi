(function () {
  const LEGACY_SETTINGS_KEY = "magma.settings";
  const LEGACY_RECENTS_KEY = "magma.recent";
  const LEGACY_DOCS_KEY = "magma.docs";
  const SETTINGS_KEY = "mantle.settings";
  const RECENTS_KEY = "mantle.recent";
  const DOCS_KEY = "mantle.docs";
  const APP_NAME = "Mantle";

  function migrateKey(from, to) {
    if (localStorage.getItem(to) == null && localStorage.getItem(from) != null) {
      localStorage.setItem(to, localStorage.getItem(from));
    }
  }

  migrateKey(LEGACY_SETTINGS_KEY, SETTINGS_KEY);
  migrateKey(LEGACY_RECENTS_KEY, RECENTS_KEY);
  migrateKey(LEGACY_DOCS_KEY, DOCS_KEY);

  const ALLOWED_THEMES = ["mantle", "light", "dark", "magma"];
  const THEME_LABELS = { mantle: "Mantle", light: "Klasik açık", dark: "Koyu", magma: "Magma" };
  const DEFAULT_EDITOR_SETTINGS = {
    word: {
      pageSize: "a4",
      margin: "normal",
      defaultTheme: "mantle",
      showRuler: true,
      showGrid: false,
      showComments: false,
    },
    excel: {
      zoom: "100",
      headerStyle: true,
      freezeTop: false,
      compactCells: false,
    },
    powerpoint: {
      ratio: "16-9",
      defaultTheme: "mantle",
      defaultVariant: "default",
      showNotes: true,
      showIdeas: true,
    },
  };

  function oneOf(value, allowed, fallback) {
    return allowed.includes(value) ? value : fallback;
  }

  function bool(value, fallback) {
    return value == null ? fallback : Boolean(value);
  }

  function normalizeEditorSettings(editor = {}) {
    const word = editor.word || {};
    const excel = editor.excel || {};
    const powerpoint = editor.powerpoint || {};
    return {
      word: {
        pageSize: oneOf(word.pageSize, ["a4", "letter"], DEFAULT_EDITOR_SETTINGS.word.pageSize),
        margin: oneOf(word.margin, ["normal", "narrow", "wide"], DEFAULT_EDITOR_SETTINGS.word.margin),
        defaultTheme: oneOf(word.defaultTheme, ["mantle", "classic", "formal", "modern"], DEFAULT_EDITOR_SETTINGS.word.defaultTheme),
        showRuler: bool(word.showRuler, DEFAULT_EDITOR_SETTINGS.word.showRuler),
        showGrid: bool(word.showGrid, DEFAULT_EDITOR_SETTINGS.word.showGrid),
        showComments: bool(word.showComments, DEFAULT_EDITOR_SETTINGS.word.showComments),
      },
      excel: {
        zoom: oneOf(String(excel.zoom || ""), ["85", "100", "125", "150"], DEFAULT_EDITOR_SETTINGS.excel.zoom),
        headerStyle: bool(excel.headerStyle, DEFAULT_EDITOR_SETTINGS.excel.headerStyle),
        freezeTop: bool(excel.freezeTop, DEFAULT_EDITOR_SETTINGS.excel.freezeTop),
        compactCells: bool(excel.compactCells, DEFAULT_EDITOR_SETTINGS.excel.compactCells),
      },
      powerpoint: {
        ratio: oneOf(powerpoint.ratio, ["16-9", "4-3"], DEFAULT_EDITOR_SETTINGS.powerpoint.ratio),
        defaultTheme: oneOf(powerpoint.defaultTheme, ["mantle", "paper", "midnight", "ocean", "forest", "studio", "citrus", "mono"], DEFAULT_EDITOR_SETTINGS.powerpoint.defaultTheme),
        defaultVariant: oneOf(powerpoint.defaultVariant, ["default", "clean", "bold", "editorial"], DEFAULT_EDITOR_SETTINGS.powerpoint.defaultVariant),
        showNotes: bool(powerpoint.showNotes, DEFAULT_EDITOR_SETTINGS.powerpoint.showNotes),
        showIdeas: bool(powerpoint.showIdeas, DEFAULT_EDITOR_SETTINGS.powerpoint.showIdeas),
      },
    };
  }

  function normalizeSettings(settings = {}) {
    const theme = settings.theme || "mantle";
    const plugins = settings.plugins || "featured";
    return {
      language: settings.language || "tr-TR",
      theme: ALLOWED_THEMES.includes(theme) ? theme : "mantle",
      plugins: ["featured", "all", "none"].includes(plugins) ? plugins : "featured",
      userName: String(settings.userName || "").trim(),
      editor: normalizeEditorSettings(settings.editor || {}),
    };
  }

  function syncMagmaLayer(theme) {
    const existing = document.getElementById("magma-layer");
    if (theme !== "magma") {
      if (existing) existing.remove();
      return;
    }
    if (existing) return;
    const host = document.createElement("div");
    host.id = "magma-layer";
    host.setAttribute("aria-hidden", "true");
    host.innerHTML =
      '<div class="magma-veil"></div>' +
      '<div class="magma-haze"></div>' +
      '<div class="embers"></div>';
    document.body.appendChild(host);
    const embers = host.querySelector(".embers");
    const reduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const count = reduced ? 0 : 32;
    for (let i = 0; i < count; i++) {
      const e = document.createElement("div");
      e.className = "ember";
      const size = 1 + Math.random() * 3.5;
      e.style.width = size + "px";
      e.style.height = size + "px";
      e.style.left = (Math.random() * 100).toFixed(2) + "%";
      e.style.setProperty("--drift", (Math.random() * 120 - 60).toFixed(1) + "px");
      const dur = 9 + Math.random() * 14;
      e.style.animationDuration = dur.toFixed(2) + "s";
      e.style.animationDelay = (-Math.random() * dur).toFixed(2) + "s";
      embers.appendChild(e);
    }
  }

  function applySettings(settings = Store.loadSettings()) {
    const next = normalizeSettings(settings);
    document.documentElement.lang = next.language.slice(0, 2);
    document.body.dataset.theme = next.theme;
    document.body.dataset.plugins = next.plugins;
    document.querySelectorAll("[data-user-name]").forEach((element) => {
      element.textContent = next.userName || "Mantle";
    });
    document.querySelectorAll("[data-settings-theme]").forEach((element) => {
      element.textContent = THEME_LABELS[next.theme] || next.theme;
    });
    syncMagmaLayer(next.theme);
    return next;
  }

  const Store = {
    loadSettings() {
      try { return normalizeSettings(JSON.parse(localStorage.getItem(SETTINGS_KEY)) || {}); }
      catch { return normalizeSettings({}); }
    },
    saveSettings(settings) {
      const next = normalizeSettings(settings);
      localStorage.setItem(SETTINGS_KEY, JSON.stringify(next));
      applySettings(next);
      return next;
    },
    loadRecents() {
      try { return JSON.parse(localStorage.getItem(RECENTS_KEY)) || []; }
      catch { return []; }
    },
    clearRecents() {
      localStorage.removeItem(RECENTS_KEY);
    },
    pushRecent(doc) {
      const list = Store.loadRecents().filter((item) => item.id !== doc.id);
      list.unshift({
        id: doc.id,
        title: doc.title,
        type: doc.type,
        updatedAt: doc.updatedAt || Date.now(),
      });
      localStorage.setItem(RECENTS_KEY, JSON.stringify(list.slice(0, 20)));
    },
    loadDocs() {
      try { return JSON.parse(localStorage.getItem(DOCS_KEY)) || {}; }
      catch { return {}; }
    },
    loadDoc(id) {
      return Store.loadDocs()[id] || null;
    },
    saveDoc(doc) {
      const docs = Store.loadDocs();
      doc.updatedAt = Date.now();
      docs[doc.id] = doc;
      localStorage.setItem(DOCS_KEY, JSON.stringify(docs));
      Store.pushRecent(doc);
    },
    deleteDoc(id) {
      const docs = Store.loadDocs();
      delete docs[id];
      localStorage.setItem(DOCS_KEY, JSON.stringify(docs));
      localStorage.setItem(
        RECENTS_KEY,
        JSON.stringify(Store.loadRecents().filter((item) => item.id !== id)),
      );
    },
  };

  function escape(value) {
    return String(value)
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }

  function gatherAllState() {
    return {
      savedAt: new Date().toISOString(),
      app: APP_NAME,
      url: location.pathname + location.search,
      settings: Store.loadSettings(),
      recentFiles: Store.loadRecents(),
      documents: Store.loadDocs(),
    };
  }

  async function postSave(payload) {
    const response = await fetch("api/save.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(payload),
    });
    let body;
    try { body = await response.json(); }
    catch { throw new Error("Sunucu JSON yanıtı döndürmedi."); }
    if (!response.ok || !body.ok) {
      throw new Error(body.error || "Kaydetme isteği başarısız oldu.");
    }
    return body;
  }

  function setStatus(element, kind, message) {
    if (!element) return;
    element.textContent = message;
    element.classList.remove("is-success", "is-error");
    if (kind) element.classList.add("is-" + kind);
  }

  function showToast(kind, message) {
    const toast = document.createElement("div");
    toast.className = "toast is-" + kind;
    toast.textContent = message;
    document.body.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add("is-visible"));
    setTimeout(() => {
      toast.classList.remove("is-visible");
      setTimeout(() => toast.remove(), 220);
    }, 2800);
  }

  async function save() {
    if (typeof window.MantleOffice.beforeSave === "function") {
      window.MantleOffice.beforeSave();
    }
    const body = await postSave(gatherAllState());
    showToast("success", "MySQL kaydı oluşturuldu. ID: " + body.id);
    return body;
  }

  window.MantleOffice = {
    name: APP_NAME,
    Store,
    applySettings,
    escape,
    gatherAllState,
    showToast,
    newId: () => "doc_" + Math.random().toString(36).slice(2, 9) + "_" + Date.now().toString(36),
    save,
  };

  window.MiniOffice = window.MantleOffice;

  function ready() {
    applySettings();
    const button = document.getElementById("globalSaveBtn");
    const status = document.getElementById("saveStatus");
    if (!button) return;

    button.addEventListener("click", async () => {
      button.disabled = true;
      setStatus(status, null, "Kaydediliyor...");
      try {
        const body = await save();
        setStatus(status, "success", "Kaydedildi. ID: " + body.id);
      } catch (error) {
        setStatus(status, "error", "Hata: " + error.message);
        showToast("error", error.message);
      } finally {
        button.disabled = false;
      }
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", ready, { once: true });
  } else {
    ready();
  }
})();
