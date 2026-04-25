<?php
$active = 'open';
$title  = 'Aç';
include __DIR__ . '/partials/header.php';
?>

<section class="open-hero">
  <div>
    <p class="eyebrow">Hızlı başlangıç</p>
    <h2>Yeni bir dosya oluştur veya son taslaklarına dön.</h2>
  </div>
  <a class="btn btn-primary" href="template.php">Şablonlara göz at</a>
</section>

<div class="create-grid">
  <a class="create-card" href="editor.php?type=word">
    <span class="doc-glyph doc-glyph-word">W</span>
    <span>
      <strong>Word Belgesi</strong>
      <small>Basit zengin metin editörü</small>
    </span>
  </a>
  <a class="create-card" href="editor.php?type=excel">
    <span class="doc-glyph doc-glyph-excel">X</span>
    <span>
      <strong>Excel Tablosu</strong>
      <small>Satır ve sütunlu çalışma alanı</small>
    </span>
  </a>
  <a class="create-card" href="editor.php?type=powerpoint">
    <span class="doc-glyph doc-glyph-ppt">P</span>
    <span>
      <strong>PowerPoint Sunusu</strong>
      <small>Slayt taslağı ve küçük önizlemeler</small>
    </span>
  </a>
</div>

<div class="section-row">
  <h2 class="section-title">Son Belgeler</h2>
  <button type="button" class="btn btn-ghost" id="clearRecentsBtn">Listeyi temizle</button>
</div>

<ul class="recent-list" id="recentList">
  <li class="empty">Henüz taslak yok. Yukarıdan yeni bir belge oluşturun veya şablon seçin.</li>
</ul>

<script>
(function () {
  const list = document.getElementById("recentList");
  const clearBtn = document.getElementById("clearRecentsBtn");

  function typeLabel(type) {
    return type === "excel" ? "XLSX" : type === "powerpoint" ? "PPTX" : "DOCX";
  }

  function typeGlyph(type) {
    return type === "excel" ? "X" : type === "powerpoint" ? "P" : "W";
  }

  function render() {
    const recents = window.MantleOffice.Store.loadRecents();
    if (!recents.length) {
      list.innerHTML = '<li class="empty">Henüz taslak yok. Yukarıdan yeni bir belge oluşturun veya şablon seçin.</li>';
      return;
    }

    list.innerHTML = "";
    for (const item of recents) {
      const li = document.createElement("li");
      li.className = "recent-item";
      const when = new Date(item.updatedAt).toLocaleString("tr-TR");
      li.innerHTML = `
        <a href="editor.php?type=${encodeURIComponent(item.type)}&id=${encodeURIComponent(item.id)}">
          <span class="doc-glyph doc-glyph-${item.type === "powerpoint" ? "ppt" : item.type}">${typeGlyph(item.type)}</span>
          <span>
            <strong>${window.MantleOffice.escape(item.title || "Başlıksız belge")}</strong>
            <small>${typeLabel(item.type)} · ${when}</small>
          </span>
        </a>
      `;
      list.appendChild(li);
    }
  }

  clearBtn.addEventListener("click", () => {
    window.MantleOffice.Store.clearRecents();
    render();
  });

  render();
})();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
