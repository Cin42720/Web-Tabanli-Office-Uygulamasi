<?php
$active = 'about';
$title  = 'Hakkında';
include __DIR__ . '/partials/header.php';
?>

<section class="about-hero">
  <p class="eyebrow">Mantle</p>
  <h2>Tarayıcıda çalışan sade bir ofis prototipi.</h2>
  <p>Bu sürüm, ZIZIYI Office şablon akışına benzer bir deneyimi hafif PHP, CSS ve JavaScript ile taklit eder. Amaç tam ofis paketi değil; hızlı şablon seçimi, basit düzenleme ve kayıt akışını göstermek.</p>
</section>

<div class="about-feature-grid">
  <article class="info-card">
    <span class="doc-glyph doc-glyph-word">W</span>
    <h3>Word, Excel, PowerPoint</h3>
    <p>Üç dosya türü için basit taslak düzenleyiciler bulunur.</p>
  </article>
  <article class="info-card">
    <span class="doc-glyph doc-glyph-excel">L</span>
    <h3>Yerel Öncelikli</h3>
    <p>Taslaklar hızlı erişim için localStorage içinde tutulur.</p>
  </article>
  <article class="info-card">
    <span class="doc-glyph doc-glyph-ppt">M</span>
    <h3>MySQL Kaydı</h3>
    <p>Kaydet düğmesi uygulama durumunu JSON olarak veritabanına gönderir.</p>
  </article>
</div>

<section class="tech-note">
  <h2 class="section-title">Teknoloji</h2>
  <ul>
    <li><b>Frontend:</b> HTML, CSS ve JavaScript</li>
    <li><b>Backend:</b> PHP 8 ve PDO</li>
    <li><b>Veritabanı:</b> <code>office_app.office_records</code></li>
  </ul>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
