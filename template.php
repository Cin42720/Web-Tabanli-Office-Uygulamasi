<?php
$active = 'template';
$title  = 'Şablon Kütüphanesi';
$bodyClass = 'template-reference-page';
include __DIR__ . '/partials/header.php';

$templates = [
  [
    'type' => 'word',
    'category' => 'İş',
    'title' => 'Toplantı Tutanağı',
    'thumb' => 'assets/thumbs/toplanti-tutanagi.svg',
    'sub' => 'Katılımcılar, kararlar ve aksiyon maddeleri için hazır düzen.',
    'payload' => '<h1>Toplantı Tutanağı</h1><p><b>Tarih:</b> __ / __ / ____<br><b>Saat:</b> __:__<br><b>Yer:</b> ____</p><h2>Katılımcılar</h2><ul><li>Ad Soyad - Rol</li><li>Ad Soyad - Rol</li></ul><h2>Gündem</h2><ol><li>Konu 1</li><li>Konu 2</li></ol><h2>Alınan Kararlar</h2><ul><li>Karar maddesi</li></ul><h2>Aksiyon Maddeleri</h2><table class="in-doc"><tr><td><b>Görev</b></td><td><b>Sorumlu</b></td><td><b>Son Tarih</b></td></tr><tr><td>__</td><td>__</td><td>__</td></tr></table>',
  ],
  [
    'type' => 'word',
    'category' => 'İş',
    'title' => 'Fatura Taslağı',
    'thumb' => 'assets/thumbs/fatura.svg',
    'sub' => 'Firma bilgileri, kalemler ve toplam alanları olan sade fatura.',
    'payload' => '<h1>FATURA</h1><p><b>Firma:</b> ____<br><b>Vergi No:</b> ____<br><b>Fatura No:</b> ____<br><b>Tarih:</b> __/__/____</p><h2>Alıcı</h2><p>____<br>____</p><table class="in-doc"><tr><td><b>Açıklama</b></td><td><b>Adet</b></td><td><b>Birim Fiyat</b></td><td><b>Tutar</b></td></tr><tr><td>Ürün/Hizmet</td><td>1</td><td>0,00 TL</td><td>0,00 TL</td></tr></table><p style="text-align:right"><b>Toplam: 0,00 TL</b></p>',
  ],
  [
    'type' => 'excel',
    'category' => 'İş',
    'title' => 'Çalışan İzin Takibi',
    'thumb' => 'assets/thumbs/calisan-izin-takibi.svg',
    'sub' => 'Yıllık, hastalık ve kalan izinleri izlemek için tablo.',
    'payload' => [
      ['Çalışan', 'Pozisyon', 'Yıllık', 'Kullanılan', 'Kalan', 'Hastalık'],
      ['Ayşe Yılmaz', 'Yazılımcı', '14', '5', '9', '1'],
      ['Mehmet Demir', 'Tasarımcı', '14', '3', '11', '0'],
      ['Zeynep Kaya', 'İK', '14', '10', '4', '2'],
      ['Ali Çelik', 'Satış', '14', '0', '14', '0'],
      ['', '', '', '', '', ''],
    ],
  ],
  [
    'type' => 'excel',
    'category' => 'İş',
    'title' => 'Aylık Bütçe',
    'thumb' => 'assets/thumbs/aylik-butce.svg',
    'sub' => 'Gelir, gider ve net bakiye takibi için hızlı başlangıç.',
    'payload' => [
      ['Kategori', 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs'],
      ['Maaş', '', '', '', '', ''],
      ['Ek Gelir', '', '', '', '', ''],
      ['Kira', '', '', '', '', ''],
      ['Market', '', '', '', '', ''],
      ['Ulaşım', '', '', '', '', ''],
      ['Net', '', '', '', '', ''],
    ],
  ],
  [
    'type' => 'powerpoint',
    'category' => 'İş',
    'title' => 'Satış Süreci',
    'thumb' => 'assets/thumbs/satis-sureci.svg',
    'sub' => 'Keşiften kapanışa kadar 7 adımlı sunum akışı.',
    'payload' => [
      ['Satış Süreci', 'Müşteri yolculuğunu baştan sona haritalandıran kısa sunum.'],
      ['1. Keşif', 'Potansiyel müşteriler, kanallar ve önceliklendirme.'],
      ['2. İlk Temas', 'İlk mesaj, takip ve randevu alma.'],
      ['3. Sunum', 'Değer önerisi, kanıtlar ve farklılaşma.'],
      ['4. Kapanış', 'Teklif, pazarlık ve imza.'],
    ],
  ],
  [
    'type' => 'word',
    'category' => 'Eğitim',
    'title' => 'Haftalık Ders Planı',
    'thumb' => 'assets/thumbs/haftalik-ders-plani.svg',
    'sub' => 'Günlere bölünmüş konu, etkinlik ve değerlendirme alanları.',
    'payload' => '<h1>Haftalık Ders Planı</h1><p><b>Öğretmen:</b> ____<br><b>Sınıf:</b> ____<br><b>Hafta:</b> __ / __ / ____</p><h2>Hedefler</h2><ul><li>Öğrenme hedefi 1</li><li>Öğrenme hedefi 2</li></ul><table class="in-doc"><tr><td><b>Gün</b></td><td><b>Konu</b></td><td><b>Etkinlik</b></td><td><b>Değerlendirme</b></td></tr><tr><td>Pazartesi</td><td></td><td></td><td></td></tr><tr><td>Salı</td><td></td><td></td><td></td></tr><tr><td>Çarşamba</td><td></td><td></td><td></td></tr></table>',
  ],
  [
    'type' => 'word',
    'category' => 'Eğitim',
    'title' => 'Argümantatif Deneme',
    'thumb' => 'assets/thumbs/argumantatif-deneme.svg',
    'sub' => 'Tez, kanıt, karşı görüş ve sonuç bölümleri.',
    'payload' => '<h1>Deneme Başlığı</h1><p><i>Yazar: ____ - Tarih: __/__/____</i></p><h2>Giriş</h2><p>Konuyu tanıtan açılış ve net tez ifadesi.</p><h2>Ana Argüman</h2><p>Ana fikir, kanıt ve örnekler.</p><h2>Karşı Görüş</h2><p>Güçlü itiraz ve yanıtınız.</p><h2>Sonuç</h2><p>Tezi yeni bir perspektiften kapatan paragraf.</p>',
  ],
  [
    'type' => 'excel',
    'category' => 'Eğitim',
    'title' => 'Sınıf Not Çizelgesi',
    'thumb' => 'assets/thumbs/sinif-not-cizelgesi.svg',
    'sub' => 'Vize, ödev, final ve ortalama için sınıf tablosu.',
    'payload' => [
      ['Öğrenci No', 'Ad Soyad', 'Vize 1', 'Vize 2', 'Ödev', 'Final', 'Ortalama'],
      ['1001', 'Ayşe Yılmaz', '80', '90', '95', '85', '87'],
      ['1002', 'Mehmet Demir', '65', '70', '60', '75', '68'],
      ['1003', 'Zeynep Kaya', '90', '85', '100', '95', '92'],
      ['', '', '', '', '', '', ''],
    ],
  ],
  [
    'type' => 'powerpoint',
    'category' => 'Eğitim',
    'title' => 'Öğrenci Proje Sunumu',
    'thumb' => 'assets/thumbs/ogrenci-proje-sunumu.svg',
    'sub' => 'Problem, yaklaşım, bulgular ve tartışma slaytları.',
    'payload' => [
      ['Proje Başlığı', 'Ad Soyad · Bölüm · Tarih'],
      ['Problem', 'Neyi çözüyoruz ve neden önemli?'],
      ['Yaklaşım', 'Yöntem, araçlar ve veri kaynakları.'],
      ['Bulgular', 'Analiz sonucu ve gözlemler.'],
      ['Teşekkürler', 'Sorular?'],
    ],
  ],
  [
    'type' => 'word',
    'category' => 'Kreatif',
    'title' => 'Yaratıcı Yazı Taslağı',
    'thumb' => 'assets/thumbs/yaratici-yazi.svg',
    'sub' => 'Karakter, olay örgüsü ve sahne notları için yapı.',
    'payload' => '<h1>Hikaye Başlığı</h1><h2>Karakterler</h2><ul><li><b>Ana karakter:</b> ...</li><li><b>Yardımcı karakter:</b> ...</li><li><b>Antagonist:</b> ...</li></ul><h2>Konu Özeti</h2><p>Karakter + hedef + engel.</p><h2>Sahne 1</h2><p>...</p><h2>Sahne 2</h2><p>...</p><h2>Sonuç</h2><p>...</p>',
  ],
  [
    'type' => 'excel',
    'category' => 'Kreatif',
    'title' => 'Kişisel Hedefler',
    'thumb' => 'assets/thumbs/kisisel-hedefler.svg',
    'sub' => 'SMART hedef, durum, ilerleme ve not alanları.',
    'payload' => [
      ['Hedef', 'Kategori', 'Son Tarih', 'Durum', 'İlerleme %', 'Not'],
      ['Her gün 30 dk egzersiz', 'Sağlık', '', 'Devam ediyor', '40', ''],
      ['2 kitap / ay okumak', 'Kişisel', '', 'Planlandı', '0', ''],
      ['Online kurs bitirmek', 'Eğitim', '', 'Devam ediyor', '65', ''],
      ['', '', '', '', '', ''],
    ],
  ],
  [
    'type' => 'powerpoint',
    'category' => 'Kreatif',
    'title' => 'Günlük Akış İnfografiği',
    'thumb' => 'assets/thumbs/gunluk-akis.svg',
    'sub' => 'Rutininizi saat saat anlatan görsel sunum taslağı.',
    'payload' => [
      ['Günlük Akışım', 'Ad Soyad · Tarih'],
      ['06:30', 'Uyanış, su ve kısa planlama.'],
      ['09:00', 'Derin çalışma bloğu.'],
      ['14:00', 'Toplantılar ve takip işleri.'],
      ['22:00', 'Günü kapat ve yarını hazırla.'],
    ],
  ],
  [
    'type' => 'excel',
    'category' => 'İş',
    'title' => 'Stok ve Envanter',
    'thumb' => 'assets/thumbs/stok-envanter.svg',
    'sub' => 'SKU, kategori, stok adedi, birim fiyat ve toplam değer tablosu.',
    'payload' => [
      ['SKU', 'Ürün', 'Kategori', 'Stok', 'Birim Fiyat', 'Değer'],
      ['MGM-001', 'Defter', 'Kırtasiye', '42', '85', '=D2*E2'],
      ['MGM-014', 'Kalem Seti', 'Kırtasiye', '120', '32', '=D3*E3'],
      ['MGM-032', 'Sunum Kumandası', 'Elektronik', '8', '650', '=D4*E4'],
    ],
  ],
  [
    'type' => 'excel',
    'category' => 'İş',
    'title' => 'Proje Takip Tablosu',
    'thumb' => 'assets/thumbs/proje-takip.svg',
    'sub' => 'Görev, sorumlu, durum, öncelik ve tarih alanları.',
    'payload' => [
      ['Görev', 'Sorumlu', 'Durum', 'Öncelik', 'Başlangıç', 'Bitiş'],
      ['Araştırma', 'Ayşe', 'Bitti', 'Yüksek', '01.05', '03.05'],
      ['Tasarım', 'Mehmet', 'Devam', 'Yüksek', '04.05', '08.05'],
      ['Test', 'Zeynep', 'Planlandı', 'Orta', '09.05', '11.05'],
    ],
  ],
  [
    'type' => 'excel',
    'category' => 'Eğitim',
    'title' => 'Haftalık Çalışma Planı',
    'thumb' => 'assets/thumbs/haftalik-calisma-plani.svg',
    'sub' => 'Saatlere göre ders, odak ve tekrar blokları.',
    'payload' => [
      ['Saat', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma'],
      ['09:00', 'Matematik', 'Okuma', 'Rapor', 'Laboratuvar', 'Demo'],
      ['11:00', '', 'Ders', '', 'Toplantı', ''],
      ['14:00', 'Odak', 'Odak', 'Odak', 'Odak', 'Kapanış'],
    ],
  ],
  [
    'type' => 'powerpoint',
    'category' => 'İş',
    'title' => 'Startup Pitch Deck',
    'thumb' => 'assets/thumbs/startup-pitch.svg',
    'sub' => 'Problem, çözüm, pazar, model ve yatırım isteği akışı.',
    'payload' => [
      ['Mantle Pitch', 'Tek cümlelik güçlü değer önerisi.'],
      ['Problem', 'Kimin hangi can yakıcı ihtiyacını çözüyoruz?'],
      ['Çözüm', 'Ürünün ana faydası ve farkı.'],
      ['Pazar', 'Hedef segment, büyüklük ve fırsat.'],
      ['Model', 'Gelir modeli, fiyatlama ve büyüme kanalları.'],
      ['İstek', 'Yatırım, ortaklık veya sonraki adım.'],
    ],
  ],
  [
    'type' => 'powerpoint',
    'category' => 'Eğitim',
    'title' => 'Araştırma Raporu Sunumu',
    'thumb' => 'assets/thumbs/arastirma-raporu.svg',
    'sub' => 'Amaç, yöntem, bulgular, sonuç ve kaynakça slaytları.',
    'payload' => [
      ['Araştırma Başlığı', 'Hazırlayan · Tarih'],
      ['Amaç', 'Araştırma sorusu ve kapsam.'],
      ['Yöntem', 'Veri kaynakları ve analiz yaklaşımı.'],
      ['Bulgular', 'Öne çıkan üç gözlem.'],
      ['Sonuç', 'Yorum ve öneriler.'],
    ],
  ],
  [
    'type' => 'powerpoint',
    'category' => 'Kreatif',
    'title' => 'Portfolyo Sunumu',
    'thumb' => 'assets/thumbs/portfolyo.svg',
    'sub' => 'Kişisel tanıtım, seçili işler ve iletişim sayfaları.',
    'payload' => [
      ['Portfolyo', 'Ad Soyad · Uzmanlık alanı'],
      ['Hakkımda', 'Kısa biyografi ve yaklaşım.'],
      ['Seçili İş 1', 'Problem, süreç ve sonuç.'],
      ['Seçili İş 2', 'Görsel hikaye ve kazanım.'],
      ['İletişim', 'E-posta · Web · Sosyal bağlantılar'],
    ],
  ],
];

$templateDefaults = [
  'word' => [
    'meta' => [
      'pageSize' => 'a4',
      'margin' => 'normal',
      'theme' => 'classic',
      'showRuler' => true,
      'showGrid' => false,
      'commentsOpen' => false,
    ],
    'features' => ['Stil galerisi', 'Yorum paneli', 'DOC çıktısı'],
  ],
  'excel' => [
    'meta' => [
      'excelView' => [
        'zoom' => '100',
        'headerStyle' => true,
        'freezeTop' => true,
        'compactCells' => false,
      ],
    ],
    'features' => ['Formüller', 'JSON/CSV', 'Özet sayfası'],
  ],
  'powerpoint' => [
    'meta' => [
      'ratio' => '16-9',
      'showNotes' => true,
      'showIdeas' => true,
    ],
    'features' => ['Tasarım fikri', 'Not paneli', 'PPT çıktısı'],
  ],
];

$templateProfiles = [
  'Toplantı Tutanağı' => [
    'meta' => ['theme' => 'formal', 'commentsOpen' => true],
    'features' => ['Aksiyon tablosu'],
  ],
  'Fatura Taslağı' => [
    'meta' => ['theme' => 'formal', 'margin' => 'narrow'],
    'features' => ['Kalem tablosu'],
  ],
  'Haftalık Ders Planı' => [
    'meta' => ['theme' => 'classic', 'showGrid' => true],
    'features' => ['Tablo düzeni'],
  ],
  'Argümantatif Deneme' => [
    'meta' => ['theme' => 'formal'],
    'features' => ['Kaynakça sekmesi'],
  ],
  'Yaratıcı Yazı Taslağı' => [
    'meta' => ['theme' => 'modern'],
    'features' => ['Yazı akışı'],
  ],
  'Çalışan İzin Takibi' => [
    'meta' => ['excelView' => ['zoom' => '100', 'headerStyle' => true, 'freezeTop' => true]],
    'features' => ['Üst satır sabit'],
  ],
  'Aylık Bütçe' => [
    'meta' => ['excelView' => ['zoom' => '125', 'headerStyle' => true, 'freezeTop' => true, 'compactCells' => true]],
    'features' => ['TOPLA formülü'],
  ],
  'Sınıf Not Çizelgesi' => [
    'meta' => ['excelView' => ['zoom' => '100', 'headerStyle' => true, 'freezeTop' => true]],
    'features' => ['Ortalama takibi'],
  ],
  'Kişisel Hedefler' => [
    'meta' => ['excelView' => ['zoom' => '125', 'headerStyle' => true, 'freezeTop' => false]],
    'features' => ['Durum takibi'],
  ],
  'Stok ve Envanter' => [
    'meta' => ['excelView' => ['zoom' => '125', 'headerStyle' => true, 'freezeTop' => true, 'compactCells' => true]],
    'features' => ['Değer formülü'],
  ],
  'Proje Takip Tablosu' => [
    'meta' => ['excelView' => ['zoom' => '100', 'headerStyle' => true, 'freezeTop' => true, 'compactCells' => true]],
    'features' => ['Durum filtreleri'],
  ],
  'Haftalık Çalışma Planı' => [
    'meta' => ['excelView' => ['zoom' => '100', 'headerStyle' => true, 'freezeTop' => true]],
    'features' => ['Plan görünümü'],
  ],
  'Satış Süreci' => [
    'meta' => ['preset' => 'sales', 'theme' => 'citrus', 'variant' => 'bold', 'ratio' => '16-9', 'showNotes' => true, 'showIdeas' => true],
    'features' => ['Süreç akışı'],
  ],
  'Öğrenci Proje Sunumu' => [
    'meta' => ['preset' => 'research', 'theme' => 'paper', 'variant' => 'clean', 'ratio' => '16-9', 'showNotes' => true, 'showIdeas' => true],
    'features' => ['Araştırma düzeni'],
  ],
  'Günlük Akış İnfografiği' => [
    'meta' => ['preset' => 'daily', 'theme' => 'ocean', 'variant' => 'clean', 'ratio' => '16-9', 'showNotes' => true, 'showIdeas' => true],
    'features' => ['Zaman çizgisi'],
  ],
  'Startup Pitch Deck' => [
    'meta' => ['preset' => 'pitch', 'theme' => 'mantle', 'variant' => 'bold', 'ratio' => '16-9', 'showNotes' => true, 'showIdeas' => true],
    'features' => ['Pitch akışı'],
  ],
  'Araştırma Raporu Sunumu' => [
    'meta' => ['preset' => 'research', 'theme' => 'paper', 'variant' => 'clean', 'ratio' => '16-9', 'showNotes' => true, 'showIdeas' => true],
    'features' => ['Bulgular slaydı'],
  ],
  'Portfolyo Sunumu' => [
    'meta' => ['preset' => 'portfolio', 'theme' => 'studio', 'variant' => 'editorial', 'ratio' => '16-9', 'showNotes' => true, 'showIdeas' => true],
    'features' => ['Portfolyo akışı'],
  ],
];

$templates = array_map(function (array $tpl) use ($templateDefaults, $templateProfiles): array {
  $defaults = $templateDefaults[$tpl['type']] ?? ['meta' => [], 'features' => []];
  $profile = $templateProfiles[$tpl['title']] ?? ['meta' => [], 'features' => []];
  $tpl['meta'] = array_replace_recursive($defaults['meta'], $profile['meta'] ?? []);
  $tpl['meta']['sourceTemplate'] = $tpl['title'];
  $tpl['features'] = array_values(array_unique(array_merge($defaults['features'], $profile['features'] ?? [])));
  return $tpl;
}, $templates);

$typeLabel = ['word' => 'DOCX', 'excel' => 'XLSX', 'powerpoint' => 'PPTX'];
$typeName  = ['word' => 'Word', 'excel' => 'Excel', 'powerpoint' => 'PowerPoint'];
$categories = array_values(array_unique(array_map(fn($t) => $t['category'], $templates)));
$categoryLabels = ['İş' => 'Business', 'Eğitim' => 'Education', 'Kreatif' => 'Creative'];
?>

<section class="template-reference-shell" aria-label="Mantle şablon kütüphanesi">
  <div class="template-reference-top">
    <div class="template-reference-heading">
      <h2>Şablon Kütüphanesi</h2>
      <p>Üretkenlik ihtiyaçlarınıza göre hazırlanmış Word, Excel ve PowerPoint tasarımları.</p>
    </div>
    <div class="template-quick-actions" aria-label="Yeni dosya">
      <a class="quick-file quick-file-word" href="editor.php?type=word" title="Yeni Word belgesi"><span>DOC</span></a>
      <a class="quick-file quick-file-excel" href="editor.php?type=excel" title="Yeni Excel tablosu"><span>XLS</span></a>
      <a class="quick-file quick-file-powerpoint" href="editor.php?type=powerpoint" title="Yeni PowerPoint sunumu"><span>PPT</span></a>
    </div>
  </div>

  <section class="template-toolbar" aria-label="Şablon filtreleri">
    <label class="search-box">
      <span aria-hidden="true">⌕</span>
      <input id="templateSearch" type="search" placeholder="Şablon ara (ör. Rapor, Ders, Pitch)...">
    </label>

    <div class="segmented" id="typeFilter" role="group" aria-label="Dosya türü">
      <button type="button" class="is-active" data-type="all"><span class="filter-icon filter-icon-all"></span>Tümü</button>
      <button type="button" data-type="word"><span class="filter-icon filter-icon-word"></span>Word</button>
      <button type="button" data-type="excel"><span class="filter-icon filter-icon-excel"></span>Excel</button>
      <button type="button" data-type="powerpoint"><span class="filter-icon filter-icon-powerpoint"></span>PowerPoint</button>
    </div>

    <div class="chips" id="categoryFilter" aria-label="Kategori">
      <button type="button" class="is-active" data-category="all">Tümü</button>
      <?php foreach ($categories as $cat): ?>
        <button type="button" data-category="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($categoryLabels[$cat] ?? $cat, ENT_QUOTES, 'UTF-8') ?></button>
      <?php endforeach; ?>
    </div>
  </section>

  <div class="assignment-strip" aria-label="Ödev kayıt koşulu">
    <span>Kaydet</span>
    <p>Tüm uygulama durumu JSON olarak MySQL <b>office_records</b> tablosuna yazılır: <b>id</b>, <b>datetime</b>, <b>data</b>.</p>
  </div>

  <div class="tpl-grid" id="templateGrid">
  <?php foreach ($templates as $i => $tpl): ?>
    <?php $categoryLabel = $categoryLabels[$tpl['category']] ?? $tpl['category']; ?>
    <button
      class="tpl-card tpl-card-<?= htmlspecialchars($tpl['type'], ENT_QUOTES, 'UTF-8') ?>"
      type="button"
      data-template-index="<?= $i ?>"
      data-type="<?= htmlspecialchars($tpl['type'], ENT_QUOTES, 'UTF-8') ?>"
      data-category="<?= htmlspecialchars($tpl['category'], ENT_QUOTES, 'UTF-8') ?>"
      data-title="<?= htmlspecialchars($tpl['title'] . ' ' . $tpl['sub'] . ' ' . $tpl['category'] . ' ' . $categoryLabel . ' ' . implode(' ', $tpl['features'] ?? []), ENT_QUOTES, 'UTF-8') ?>"
    >
      <span class="tpl-preview tpl-preview-<?= htmlspecialchars($tpl['type'], ENT_QUOTES, 'UTF-8') ?> tpl-preview-<?= $i % 8 ?>">
        <span class="tpl-file-badge"><?= strtolower($typeLabel[$tpl['type']]) ?></span>
        <?php if (!empty($tpl['thumb'])): ?>
          <img class="tpl-thumb-img" src="<?= htmlspecialchars($tpl['thumb'], ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy" decoding="async">
        <?php else: ?>
          <span class="tpl-art tpl-art-<?= htmlspecialchars($tpl['type'], ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true">
            <span class="tpl-art-title"></span>
            <span class="tpl-art-line"></span>
            <span class="tpl-art-line short"></span>
            <span class="tpl-art-visual"></span>
          </span>
        <?php endif; ?>
        <span class="tpl-action">Şablonu Kullan</span>
      </span>
      <span class="tpl-copy">
        <strong><?= htmlspecialchars($tpl['title'], ENT_QUOTES, 'UTF-8') ?></strong>
        <span class="tpl-meta">
          <span class="type-pill type-pill-<?= htmlspecialchars($tpl['type'], ENT_QUOTES, 'UTF-8') ?>"><?= strtolower($typeLabel[$tpl['type']]) ?></span>
          <span>•</span>
          <span><?= htmlspecialchars($categoryLabel, ENT_QUOTES, 'UTF-8') ?></span>
        </span>
        <?php if (!empty($tpl['features'])): ?>
          <span class="tpl-features" aria-label="Desteklenen özellikler">
            <?php foreach (array_slice($tpl['features'], 0, 4) as $feature): ?>
              <span><?= htmlspecialchars($feature, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
          </span>
        <?php endif; ?>
      </span>
    </button>
  <?php endforeach; ?>
  </div>

  <div class="empty-state is-hidden" id="templateEmpty">
    <h3>Şablon bulunamadı</h3>
    <p>Aramayı temizleyin veya farklı bir filtre deneyin.</p>
    <button type="button" class="btn" id="clearFilters">Filtreleri temizle</button>
  </div>
</section>

<script id="templatesData" type="application/json"><?= json_encode($templates, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?></script>
<script>
(function () {
  const Office = window.MantleOffice;
  const templates = JSON.parse(document.getElementById("templatesData").textContent);
  const search = document.getElementById("templateSearch");
  const cards = Array.from(document.querySelectorAll("[data-template-index]"));
  const empty = document.getElementById("templateEmpty");
  let activeType = "all";
  let activeCategory = "all";

  function filter() {
    const query = search.value.trim().toLocaleLowerCase("tr-TR");
    let visible = 0;
    for (const card of cards) {
      const matchesType = activeType === "all" || card.dataset.type === activeType;
      const matchesCategory = activeCategory === "all" || card.dataset.category === activeCategory;
      const matchesSearch = !query || card.dataset.title.toLocaleLowerCase("tr-TR").includes(query);
      const show = matchesType && matchesCategory && matchesSearch;
      card.classList.toggle("is-hidden", !show);
      if (show) visible++;
    }
    empty.classList.toggle("is-hidden", visible > 0);
  }

  function activate(group, attr, value) {
    group.querySelectorAll("button").forEach((btn) => {
      btn.classList.toggle("is-active", btn.dataset[attr] === value);
    });
  }

  document.getElementById("typeFilter").addEventListener("click", (event) => {
    const btn = event.target.closest("button[data-type]");
    if (!btn) return;
    activeType = btn.dataset.type;
    activate(event.currentTarget, "type", activeType);
    filter();
  });

  document.getElementById("categoryFilter").addEventListener("click", (event) => {
    const btn = event.target.closest("button[data-category]");
    if (!btn) return;
    activeCategory = btn.dataset.category;
    activate(event.currentTarget, "category", activeCategory);
    filter();
  });

  search.addEventListener("input", filter);

  document.getElementById("clearFilters").addEventListener("click", () => {
    search.value = "";
    activeType = "all";
    activeCategory = "all";
    activate(document.getElementById("typeFilter"), "type", activeType);
    activate(document.getElementById("categoryFilter"), "category", activeCategory);
    filter();
  });

  cards.forEach((card) => {
    card.addEventListener("click", () => {
      const tpl = templates[Number(card.dataset.templateIndex)];
      const id = Office.newId();
      Office.Store.saveDoc({
        id,
        type: tpl.type,
        title: tpl.title,
        content: tpl.payload,
        meta: tpl.meta || {},
        createdAt: Date.now(),
        updatedAt: Date.now(),
      });
      location.href = "editor.php?type=" + encodeURIComponent(tpl.type) + "&id=" + encodeURIComponent(id);
    });
  });
})();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
