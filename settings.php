<?php
$active = 'settings';
$title  = 'Ayarlar';
include __DIR__ . '/partials/header.php';
?>

<section class="settings-panel settings-wide">
  <div class="settings-intro">
    <h2>Mantle ayarları</h2>
    <p>Buradaki seçenekler doğrudan Word, Excel ve PowerPoint düzenleyicilerindeki sekme ve araçlara uygulanır.</p>
  </div>

  <div class="settings-grid">
    <section class="settings-subpanel">
      <h3>Genel</h3>
      <div class="form-group">
        <label class="form-label" for="langSelect">Dil</label>
        <select id="langSelect" class="form-control">
          <option value="tr-TR">Türkçe</option>
          <option value="en-US">English</option>
          <option value="de-DE">Deutsch</option>
        </select>
      </div>

      <div class="form-group">
        <span class="form-label">Tema</span>
        <div class="radio-group" id="themeGroup">
          <label class="radio-item"><input type="radio" name="theme" value="mantle"> Mantle</label>
          <label class="radio-item"><input type="radio" name="theme" value="light"> Klasik açık</label>
          <label class="radio-item"><input type="radio" name="theme" value="dark"> Koyu</label>
          <label class="radio-item"><input type="radio" name="theme" value="magma"> Magma</label>
        </div>
      </div>

      <div class="form-group">
        <span class="form-label">Eklenti sekmeleri</span>
        <div class="radio-group" id="pluginsGroup">
          <label class="radio-item"><input type="radio" name="plugins" value="featured"> Dosya türüne uygun</label>
          <label class="radio-item"><input type="radio" name="plugins" value="all"> Eklentiler + AI</label>
          <label class="radio-item"><input type="radio" name="plugins" value="none"> Kapalı</label>
        </div>
        <p class="setting-hint">Word: kontrol listesi ve QR; Excel: özet/JSON; PPT: tasarım fikri ve not araçları.</p>
      </div>

      <div class="form-group">
        <label class="form-label" for="userName">Kullanıcı adı</label>
        <input type="text" id="userName" class="form-control" placeholder="örn. Hüseyin">
      </div>
    </section>

    <section class="settings-subpanel">
      <h3>Word</h3>
      <div class="settings-row">
        <label class="form-label" for="wordPageSize">Sayfa</label>
        <select id="wordPageSize" class="form-control">
          <option value="a4">A4</option>
          <option value="letter">Letter</option>
        </select>
      </div>
      <div class="settings-row">
        <label class="form-label" for="wordMargin">Kenar boşluğu</label>
        <select id="wordMargin" class="form-control">
          <option value="normal">Normal</option>
          <option value="narrow">Dar</option>
          <option value="wide">Geniş</option>
        </select>
      </div>
      <div class="settings-row">
        <label class="form-label" for="wordTheme">Belge teması</label>
        <select id="wordTheme" class="form-control">
          <option value="mantle">Mantle</option>
          <option value="classic">Klasik</option>
          <option value="formal">Resmi</option>
          <option value="modern">Modern</option>
        </select>
      </div>
      <div class="check-grid">
        <label class="check-tool"><input type="checkbox" id="wordShowRuler"> Cetvel açık başlasın</label>
        <label class="check-tool"><input type="checkbox" id="wordShowGrid"> Izgara açık başlasın</label>
        <label class="check-tool"><input type="checkbox" id="wordShowComments"> Yorum paneli açık başlasın</label>
      </div>
    </section>

    <section class="settings-subpanel">
      <h3>Excel</h3>
      <div class="settings-row">
        <label class="form-label" for="excelZoom">Yakınlaştırma</label>
        <select id="excelZoom" class="form-control">
          <option value="85">85%</option>
          <option value="100">100%</option>
          <option value="125">125%</option>
          <option value="150">150%</option>
        </select>
      </div>
      <div class="check-grid">
        <label class="check-tool"><input type="checkbox" id="excelHeaderStyle"> İlk satırı tablo başlığı yap</label>
        <label class="check-tool"><input type="checkbox" id="excelFreezeTop"> Üst satırı sabitle</label>
        <label class="check-tool"><input type="checkbox" id="excelCompactCells"> Hücreleri sıkı göster</label>
      </div>
    </section>

    <section class="settings-subpanel">
      <h3>PowerPoint</h3>
      <div class="settings-row">
        <label class="form-label" for="pptRatio">Slayt oranı</label>
        <select id="pptRatio" class="form-control">
          <option value="16-9">Geniş Ekran 16:9</option>
          <option value="4-3">Standart 4:3</option>
        </select>
      </div>
      <div class="settings-row">
        <label class="form-label" for="pptTheme">Sunum teması</label>
        <select id="pptTheme" class="form-control">
          <option value="mantle">Mantle</option>
          <option value="paper">Kağıt</option>
          <option value="midnight">Gece</option>
          <option value="ocean">Okyanus</option>
          <option value="forest">Orman</option>
          <option value="studio">Stüdyo</option>
          <option value="citrus">Canlı</option>
          <option value="mono">Kurumsal</option>
        </select>
      </div>
      <div class="settings-row">
        <label class="form-label" for="pptVariant">Varyant</label>
        <select id="pptVariant" class="form-control">
          <option value="default">Varsayılan</option>
          <option value="clean">Temiz</option>
          <option value="bold">Güçlü</option>
          <option value="editorial">Editoryal</option>
        </select>
      </div>
      <div class="check-grid">
        <label class="check-tool"><input type="checkbox" id="pptShowNotes"> Not paneli açık başlasın</label>
        <label class="check-tool"><input type="checkbox" id="pptShowIdeas"> Tasarım fikirleri açık başlasın</label>
      </div>
    </section>
  </div>

  <div class="form-actions">
    <button type="button" class="btn btn-primary" id="settingsSaveBtn">Ayarları Kaydet</button>
    <span id="settingsMsg" class="save-status" aria-live="polite"></span>
  </div>
</section>

<script>
(function () {
  const settings = window.MantleOffice.Store.loadSettings();
  const editor = settings.editor || {};
  document.getElementById("langSelect").value = settings.language || "tr-TR";
  document.getElementById("userName").value = settings.userName || "";
  document.getElementById("wordPageSize").value = editor.word?.pageSize || "a4";
  document.getElementById("wordMargin").value = editor.word?.margin || "normal";
  document.getElementById("wordTheme").value = editor.word?.defaultTheme || "mantle";
  document.getElementById("wordShowRuler").checked = editor.word?.showRuler !== false;
  document.getElementById("wordShowGrid").checked = Boolean(editor.word?.showGrid);
  document.getElementById("wordShowComments").checked = Boolean(editor.word?.showComments);
  document.getElementById("excelZoom").value = editor.excel?.zoom || "100";
  document.getElementById("excelHeaderStyle").checked = editor.excel?.headerStyle !== false;
  document.getElementById("excelFreezeTop").checked = Boolean(editor.excel?.freezeTop);
  document.getElementById("excelCompactCells").checked = Boolean(editor.excel?.compactCells);
  document.getElementById("pptRatio").value = editor.powerpoint?.ratio || "16-9";
  document.getElementById("pptTheme").value = editor.powerpoint?.defaultTheme || "mantle";
  document.getElementById("pptVariant").value = editor.powerpoint?.defaultVariant || "default";
  document.getElementById("pptShowNotes").checked = editor.powerpoint?.showNotes !== false;
  document.getElementById("pptShowIdeas").checked = editor.powerpoint?.showIdeas !== false;

  function selectRadio(name, value) {
    document.querySelectorAll(`input[name="${name}"]`).forEach((radio) => {
      radio.checked = radio.value === value;
      radio.closest(".radio-item").classList.toggle("is-selected", radio.checked);
    });
  }

  selectRadio("theme", settings.theme || "mantle");
  selectRadio("plugins", settings.plugins || "featured");

  document.querySelectorAll(".radio-item input").forEach((radio) => {
    radio.addEventListener("change", () => selectRadio(radio.name, radio.value));
  });

  document.getElementById("settingsSaveBtn").addEventListener("click", async () => {
    const button = document.getElementById("settingsSaveBtn");
    const next = {
      language: document.getElementById("langSelect").value,
      theme: document.querySelector('input[name="theme"]:checked')?.value || "mantle",
      plugins: document.querySelector('input[name="plugins"]:checked')?.value || "featured",
      userName: document.getElementById("userName").value.trim(),
      editor: {
        word: {
          pageSize: document.getElementById("wordPageSize").value,
          margin: document.getElementById("wordMargin").value,
          defaultTheme: document.getElementById("wordTheme").value,
          showRuler: document.getElementById("wordShowRuler").checked,
          showGrid: document.getElementById("wordShowGrid").checked,
          showComments: document.getElementById("wordShowComments").checked,
        },
        excel: {
          zoom: document.getElementById("excelZoom").value,
          headerStyle: document.getElementById("excelHeaderStyle").checked,
          freezeTop: document.getElementById("excelFreezeTop").checked,
          compactCells: document.getElementById("excelCompactCells").checked,
        },
        powerpoint: {
          ratio: document.getElementById("pptRatio").value,
          defaultTheme: document.getElementById("pptTheme").value,
          defaultVariant: document.getElementById("pptVariant").value,
          showNotes: document.getElementById("pptShowNotes").checked,
          showIdeas: document.getElementById("pptShowIdeas").checked,
        },
      },
    };

    window.MantleOffice.Store.saveSettings(next);
    const msg = document.getElementById("settingsMsg");
    msg.textContent = "Tema uygulandı, SQL'e yazılıyor...";
    msg.classList.remove("is-success", "is-error");
    button.disabled = true;

    try {
      const body = await window.MantleOffice.save();
      msg.textContent = "Ayarlar uygulandı ve SQL'e yazıldı. ID: " + body.id;
      msg.classList.add("is-success");
    } catch (error) {
      msg.textContent = "Tema uygulandı ama SQL hatası: " + error.message;
      msg.classList.add("is-error");
    } finally {
      button.disabled = false;
    }
  });
})();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
