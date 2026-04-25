<?php
$active = 'open';
$title  = 'Düzenleyici';
$bodyClass = 'office-editor-page';
include __DIR__ . '/partials/header.php';

$type = $_GET['type'] ?? 'word';
$type = in_array($type, ['word', 'excel', 'powerpoint'], true) ? $type : 'word';
$id = $_GET['id'] ?? '';
$typeBadge = ['word' => 'DOCX', 'excel' => 'XLSX', 'powerpoint' => 'PPTX'];
$typeName = ['word' => 'Word', 'excel' => 'Excel', 'powerpoint' => 'PowerPoint'];
?>

<div class="editor-header">
  <a class="office-editor-brand" href="index.php" aria-label="Mantle Office">
    <span class="brand-mark">M</span>
    <strong>MANTLE OFFICE</strong>
  </a>
  <div class="office-document-title">
    <p class="eyebrow"><?= htmlspecialchars($typeName[$type], ENT_QUOTES, 'UTF-8') ?></p>
    <input id="docTitle" class="title-input" placeholder="Başlıksız belge">
  </div>
  <div class="title-actions">
    <span class="type-pill type-pill-<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"><?= $typeBadge[$type] ?></span>
    <button type="button" class="btn" id="draftSaveBtn">Taslak</button>
    <button type="button" class="btn btn-primary" id="serverSaveBtn">Kaydet</button>
  </div>
</div>

<div class="editor-shell <?= $type === 'word' ? 'word-shell' : '' ?>" data-editor-type="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>">
<?php if ($type === 'word'): ?>
  <div class="word-ribbon" role="toolbar" aria-label="Word araç çubuğu">
    <div class="word-tabs" role="tablist">
      <button type="button" class="ribbon-tab" data-ribbon-tab="file">Dosya</button>
      <button type="button" class="ribbon-tab is-active" data-ribbon-tab="home">Ana Sayfa</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="insert">Ekle</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="draw">Çizim</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="design">Tasarım</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="layout">Düzen</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="references">Kaynakça</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="review">Gözden Geçir</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="collab">Ortak Çalışma</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="protect">Koruma</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="view">Görüntüle</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="plugins">Eklentiler</button>
      <button type="button" class="ribbon-tab" data-ribbon-tab="ai">AI</button>
      <span class="ribbon-spacer"></span>
      <span class="ribbon-note" id="ribbonNote">Mantle Word hazır</span>
    </div>

    <div class="ribbon-panel is-active" data-ribbon-panel="home">
      <div class="ribbon-group">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" data-word-command="undo" title="Geri al">↶</button>
          <button type="button" class="tool-btn" data-word-command="redo" title="Yinele">↷</button>
          <button type="button" class="tool-btn" data-word-command="cut" title="Kes">Kes</button>
          <button type="button" class="tool-btn" data-word-command="copy" title="Kopyala">Kopyala</button>
          <button type="button" class="tool-btn" id="pasteTextBtn" title="Yapıştır">Yapıştır</button>
        </div>
        <span class="ribbon-label">Pano</span>
      </div>

      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <select class="ribbon-select" data-word-command="fontName" aria-label="Yazı tipi">
            <option>Calibri</option>
            <option>Arial</option>
            <option>Georgia</option>
            <option>Times New Roman</option>
            <option>Verdana</option>
          </select>
          <select class="ribbon-select ribbon-select-small" data-word-command="fontSize" aria-label="Yazı boyutu">
            <option value="1">8</option>
            <option value="2">10</option>
            <option value="3" selected>12</option>
            <option value="4">14</option>
            <option value="5">18</option>
            <option value="6">24</option>
            <option value="7">36</option>
          </select>
        </div>
        <div class="ribbon-row">
          <button type="button" class="tool-btn" data-state-command="bold" data-word-command="bold" title="Kalın"><b>B</b></button>
          <button type="button" class="tool-btn" data-state-command="italic" data-word-command="italic" title="İtalik"><i>I</i></button>
          <button type="button" class="tool-btn" data-state-command="underline" data-word-command="underline" title="Altı çizili"><u>U</u></button>
          <button type="button" class="tool-btn" data-state-command="strikeThrough" data-word-command="strikeThrough" title="Üstü çizili"><s>S</s></button>
          <button type="button" class="tool-btn" data-word-command="subscript" title="Alt simge">x₂</button>
          <button type="button" class="tool-btn" data-word-command="superscript" title="Üst simge">x²</button>
          <label class="color-tool" title="Metin rengi">
            <span>A</span>
            <input type="color" value="#111111" data-word-command="foreColor">
          </label>
          <label class="color-tool" title="Vurgu rengi">
            <span>Vurgu</span>
            <input type="color" value="#ffe08a" data-word-command="hiliteColor">
          </label>
          <button type="button" class="tool-btn" data-word-command="removeFormat" title="Biçimi temizle">Temizle</button>
        </div>
        <span class="ribbon-label">Yazı Tipi</span>
      </div>

      <div class="ribbon-group">
        <div class="ribbon-row">
          <select class="ribbon-select" id="blockSelect" aria-label="Stil">
            <option value="P">Normal</option>
            <option value="H1">Başlık 1</option>
            <option value="H2">Başlık 2</option>
            <option value="H3">Başlık 3</option>
            <option value="BLOCKQUOTE">Alıntı</option>
          </select>
        </div>
        <div class="ribbon-row">
          <button type="button" class="tool-btn" data-word-command="insertUnorderedList" title="Madde işaretleri">• Liste</button>
          <button type="button" class="tool-btn" data-word-command="insertOrderedList" title="Numaralı liste">1. Liste</button>
          <button type="button" class="tool-btn" data-word-command="outdent" title="Girintiyi azalt">←</button>
          <button type="button" class="tool-btn" data-word-command="indent" title="Girintiyi artır">→</button>
        </div>
        <div class="ribbon-row">
          <button type="button" class="tool-btn" data-state-command="justifyLeft" data-word-command="justifyLeft" title="Sola hizala">Sol</button>
          <button type="button" class="tool-btn" data-state-command="justifyCenter" data-word-command="justifyCenter" title="Ortala">Orta</button>
          <button type="button" class="tool-btn" data-state-command="justifyRight" data-word-command="justifyRight" title="Sağa hizala">Sağ</button>
          <button type="button" class="tool-btn" data-state-command="justifyFull" data-word-command="justifyFull" title="İki yana yasla">Yasla</button>
        </div>
        <span class="ribbon-label">Paragraf</span>
      </div>

      <div class="ribbon-group ribbon-group-wide">
        <div class="style-gallery">
          <button type="button" class="style-tile" data-style-template="title">Başlık</button>
          <button type="button" class="style-tile" data-style-template="subtitle">Alt Başlık</button>
          <button type="button" class="style-tile" data-style-template="heading1">Başlık 1</button>
          <button type="button" class="style-tile" data-style-template="heading2">Başlık 2</button>
          <button type="button" class="style-tile" data-style-template="quote">Alıntı</button>
          <button type="button" class="style-tile" data-style-template="callout">Vurgu Kutusu</button>
        </div>
        <span class="ribbon-label">Stiller</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="file">
      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="newBlankDocBtn">Boş Belge</button>
          <select class="ribbon-select" id="docPresetSelect">
            <option value="">Belge şablonu seç</option>
            <option value="report">Rapor</option>
            <option value="letter">Resmi Yazı</option>
            <option value="cv">Özgeçmiş</option>
            <option value="contract">Sözleşme</option>
            <option value="agenda">Toplantı Gündemi</option>
          </select>
          <button type="button" class="tool-btn" id="applyDocPresetBtn">Uygula</button>
        </div>
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="saveSnapshotBtn">Sürüm Kaydet</button>
          <button type="button" class="tool-btn" id="restoreSnapshotBtn">Son Sürümü Geri Yükle</button>
          <button type="button" class="tool-btn" id="clearDocumentBtn">Belgeyi Temizle</button>
        </div>
        <span class="ribbon-label">Dosya</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="insert">
      <div class="ribbon-group">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="insertCoverBtn">Kapak</button>
          <button type="button" class="tool-btn" id="insertTableBtn">Tablo</button>
          <button type="button" class="tool-btn" id="insertLinkBtn">Bağlantı</button>
          <button type="button" class="tool-btn" id="insertImageBtn">Resim URL</button>
          <button type="button" class="tool-btn" id="insertDateBtn">Tarih</button>
        </div>
        <div class="ribbon-row">
          <button type="button" class="tool-btn" data-word-command="insertHorizontalRule">Ayraç</button>
          <button type="button" class="tool-btn" id="insertPageBreakBtn">Sayfa Sonu</button>
          <button type="button" class="tool-btn" id="insertCheckboxBtn">Kontrol Kutusu</button>
          <button type="button" class="tool-btn" id="insertSymbolBtn">Sembol</button>
        </div>
        <span class="ribbon-label">Ekle</span>
      </div>

      <div class="ribbon-group">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="insertHeaderBtn">Üst Bilgi</button>
          <button type="button" class="tool-btn" id="insertFooterBtn">Alt Bilgi</button>
          <button type="button" class="tool-btn" id="insertPageNumberBtn">Sayfa No</button>
        </div>
        <span class="ribbon-label">Üst ve Alt Bilgi</span>
      </div>

      <div class="ribbon-group">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="tableAddRowBtn">Tablo Satırı</button>
          <button type="button" class="tool-btn" id="tableAddColBtn">Tablo Sütunu</button>
          <button type="button" class="tool-btn" id="tableStyleBtn">Tablo Stili</button>
        </div>
        <span class="ribbon-label">Tablo Araçları</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="draw">
      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="insertWordShapeBtn">Şekil</button>
          <button type="button" class="tool-btn" id="insertSignatureBtn">İmza Satırı</button>
          <button type="button" class="tool-btn" id="insertTextBoxDocBtn">Metin Kutusu</button>
          <button type="button" class="tool-btn" id="insertHighlightBoxBtn">Vurgu Kutusu</button>
        </div>
        <span class="ribbon-label">Çizim Nesneleri</span>
      </div>
      <div class="ribbon-group">
        <div class="ribbon-row">
          <label class="color-tool"><span>Çizgi</span><input type="color" value="#ef4d25" id="drawAccentColor"></label>
          <button type="button" class="tool-btn" id="insertDividerShapeBtn">Ayraç</button>
        </div>
        <span class="ribbon-label">Renk</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="design">
      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <button type="button" class="theme-tile theme-tile-mantle" data-doc-theme="mantle">Mantle</button>
          <button type="button" class="theme-tile theme-tile-classic" data-doc-theme="classic">Klasik</button>
          <button type="button" class="theme-tile theme-tile-formal" data-doc-theme="formal">Resmi</button>
          <button type="button" class="theme-tile theme-tile-modern" data-doc-theme="modern">Modern</button>
        </div>
        <span class="ribbon-label">Temalar</span>
      </div>
      <div class="ribbon-group">
        <div class="ribbon-row">
          <label class="color-tool"><span>Sayfa</span><input type="color" id="pageColorInput" value="#fffefa"></label>
          <button type="button" class="tool-btn" id="watermarkBtn">Filigran</button>
          <button type="button" class="tool-btn" id="borderToggleBtn">Sayfa Kenarlığı</button>
        </div>
        <span class="ribbon-label">Sayfa Arka Planı</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="layout">
      <div class="ribbon-group">
        <div class="ribbon-row">
          <label class="field-label">Kenar</label>
          <select class="ribbon-select" id="marginSelect">
            <option value="normal">Normal</option>
            <option value="narrow">Dar</option>
            <option value="wide">Geniş</option>
          </select>
          <label class="field-label">Sayfa</label>
          <select class="ribbon-select" id="pageSizeSelect">
            <option value="a4">A4</option>
            <option value="letter">Letter</option>
          </select>
        </div>
        <div class="ribbon-row">
          <label class="field-label">Satır</label>
          <select class="ribbon-select" id="lineHeightSelect">
            <option value="1.35">1.0</option>
            <option value="1.55" selected>1.15</option>
            <option value="1.8">1.5</option>
            <option value="2">2.0</option>
          </select>
          <label class="field-label">Sütun</label>
          <select class="ribbon-select" id="columnSelect">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
          </select>
        </div>
        <span class="ribbon-label">Sayfa Yapısı</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="references">
      <div class="ribbon-group">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="insertTocBtn">İçindekiler</button>
          <button type="button" class="tool-btn" id="insertFootnoteBtn">Dipnot</button>
          <button type="button" class="tool-btn" id="insertCitationBtn">Kaynak</button>
        </div>
        <span class="ribbon-label">Referanslar</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="review">
      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <input class="ribbon-input" id="findInput" placeholder="Bul">
          <input class="ribbon-input" id="replaceInput" placeholder="Değiştir">
          <button type="button" class="tool-btn" id="findNextBtn">Sonrakini Bul</button>
          <button type="button" class="tool-btn" id="replaceBtn">Değiştir</button>
          <button type="button" class="tool-btn" id="replaceAllBtn">Tümünü Değiştir</button>
        </div>
        <span class="ribbon-label">Bul ve Değiştir</span>
      </div>
      <div class="ribbon-group">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="addCommentBtn">Yorum Ekle</button>
          <button type="button" class="tool-btn" id="toggleCommentsBtn">Yorum Paneli</button>
          <button type="button" class="tool-btn" id="clearHighlightsBtn">Vurguları Temizle</button>
        </div>
        <span class="ribbon-label">Yorumlar</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="collab">
      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="collabCommentBtn">Yorum Ekle</button>
          <button type="button" class="tool-btn" id="copyShareSummaryBtn">Paylaşım Özeti</button>
          <button type="button" class="tool-btn" id="trackChangesBtn">Değişiklik İzle</button>
        </div>
        <span class="ribbon-label">Ortak Çalışma</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="protect">
      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="toggleReadOnlyBtn">Salt Okunur</button>
          <button type="button" class="tool-btn" id="markFinalBtn">Son Olarak İşaretle</button>
          <button type="button" class="tool-btn" id="clearProtectionBtn">Korumayı Temizle</button>
        </div>
        <span class="ribbon-label">Koruma</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="view">
      <div class="ribbon-group">
        <div class="ribbon-row">
          <label class="field-label">Yakınlaştır</label>
          <select class="ribbon-select" id="zoomSelect">
            <option value="75">75%</option>
            <option value="90">90%</option>
            <option value="100" selected>100%</option>
            <option value="125">125%</option>
            <option value="150">150%</option>
          </select>
          <label class="check-tool"><input type="checkbox" id="rulerToggle" checked> Cetvel</label>
          <label class="check-tool"><input type="checkbox" id="gridToggle"> Izgara</label>
        </div>
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="selectAllBtn">Tümünü Seç</button>
          <button type="button" class="tool-btn" id="printBtn">Yazdır</button>
          <button type="button" class="tool-btn" id="downloadDocBtn">DOC İndir</button>
          <button type="button" class="tool-btn" id="downloadHtmlBtn">HTML İndir</button>
        </div>
        <span class="ribbon-label">Görünüm</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="plugins">
      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="pluginChecklistBtn">Kontrol Listesi</button>
          <button type="button" class="tool-btn" id="pluginQrBtn">QR Yer Tutucu</button>
          <button type="button" class="tool-btn" id="pluginTranslateBtn">Çeviri Notu</button>
        </div>
        <span class="ribbon-label">Eklentiler</span>
      </div>
    </div>

    <div class="ribbon-panel" data-ribbon-panel="ai">
      <div class="ribbon-group ribbon-group-wide">
        <div class="ribbon-row">
          <button type="button" class="tool-btn" id="aiOutlineBtn">Taslak Oluştur</button>
          <button type="button" class="tool-btn" id="aiSummaryBtn">Özet Alanı</button>
          <button type="button" class="tool-btn" id="aiRewriteBtn">Seçileni İyileştir</button>
        </div>
        <span class="ribbon-label">AI Yardımcıları</span>
      </div>
    </div>
  </div>
<?php else: ?>
  <?php if ($type === 'excel'): ?>
    <div class="excel-ribbon">
      <div class="word-tabs" role="tablist">
        <button type="button" class="ribbon-tab" data-ribbon-tab="sheet-file">Dosya</button>
        <button type="button" class="ribbon-tab is-active" data-ribbon-tab="sheet-home">Ana Sayfa</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="sheet-insert">Ekle</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="sheet-layout">Sayfa Düzeni</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="sheet-formulas">Formüller</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="sheet-data">Veri</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="sheet-view">Görünüm</button>
        <span class="ribbon-spacer"></span>
        <span class="ribbon-note" id="ribbonNote">Mantle Sheet hazır</span>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="sheet-file">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-sheet-action="blank-workbook">Boş Kitap</button>
            <button type="button" class="tool-btn" data-sheet-action="new-sheet">Yeni Sayfa</button>
            <button type="button" class="tool-btn" data-sheet-action="duplicate-sheet">Sayfayı Çoğalt</button>
            <button type="button" class="tool-btn" data-sheet-action="rename-sheet">Adlandır</button>
          </div>
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-sheet-action="download-csv">CSV İndir</button>
            <button type="button" class="tool-btn" data-sheet-action="download-json">JSON İndir</button>
          </div>
          <span class="ribbon-label">Dosya</span>
        </div>
      </div>

      <div class="ribbon-panel is-active" data-ribbon-panel="sheet-home">
        <div class="ribbon-group">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-cell-style="bold"><b>B</b></button>
            <button type="button" class="tool-btn" data-cell-style="italic"><i>I</i></button>
            <button type="button" class="tool-btn" data-cell-style="underline"><u>U</u></button>
            <label class="color-tool"><span>A</span><input type="color" value="#111111" data-cell-color="color"></label>
            <label class="color-tool"><span>Dolgu</span><input type="color" value="#fff0b8" data-cell-color="backgroundColor"></label>
          </div>
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-cell-align="left">Sol</button>
            <button type="button" class="tool-btn" data-cell-align="center">Orta</button>
            <button type="button" class="tool-btn" data-cell-align="right">Sağ</button>
            <select class="ribbon-select" id="numberFormatSelect">
              <option value="general">Genel</option>
              <option value="number">Sayı</option>
              <option value="currency">Para</option>
              <option value="percent">Yüzde</option>
            </select>
          </div>
          <span class="ribbon-label">Hücre</span>
        </div>
        <div class="ribbon-group">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-sheet-action="row-add">+ Satır</button>
            <button type="button" class="tool-btn" data-sheet-action="row-delete">Satır Sil</button>
            <button type="button" class="tool-btn" data-sheet-action="col-add">+ Sütun</button>
            <button type="button" class="tool-btn" data-sheet-action="col-delete">Sütun Sil</button>
          </div>
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-sheet-action="clear-cell">Hücreyi Temizle</button>
            <button type="button" class="tool-btn" data-sheet-action="clear-sheet">Sayfayı Temizle</button>
          </div>
          <span class="ribbon-label">Satır ve Sütun</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="sheet-insert">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <select class="ribbon-select" id="tablePresetSelect">
              <option value="">Hazır tablo seç</option>
              <option value="budget">Aylık bütçe</option>
              <option value="inventory">Stok listesi</option>
              <option value="project">Proje takip</option>
              <option value="calendar">Haftalık plan</option>
              <option value="invoice">Fatura kalemleri</option>
            </select>
            <button type="button" class="tool-btn" data-sheet-action="apply-preset">Uygula</button>
          </div>
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-sheet-action="new-sheet">Yeni Sayfa</button>
            <button type="button" class="tool-btn" data-sheet-action="duplicate-sheet">Sayfayı Çoğalt</button>
            <button type="button" class="tool-btn" data-sheet-action="rename-sheet">Adlandır</button>
          </div>
          <span class="ribbon-label">Tablolar ve Sayfalar</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="sheet-layout">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-sheet-action="format-table">Tablo Stili</button>
            <button type="button" class="tool-btn" data-sheet-action="freeze-top-row">Üst Satırı Sabitle</button>
            <button type="button" class="tool-btn" data-sheet-action="auto-fit">Sığdır</button>
            <button type="button" class="tool-btn" data-sheet-action="chart-summary">Özet Sayfası</button>
          </div>
          <span class="ribbon-label">Sayfa Düzeni</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="sheet-formulas">
        <div class="ribbon-group">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-formula-action="SUM">TOPLA</button>
            <button type="button" class="tool-btn" data-formula-action="AVG">ORTALAMA</button>
            <button type="button" class="tool-btn" data-formula-action="MIN">MIN</button>
            <button type="button" class="tool-btn" data-formula-action="MAX">MAX</button>
            <button type="button" class="tool-btn" data-formula-action="COUNT">SAY</button>
          </div>
          <span class="ribbon-label">Hızlı Formül</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="sheet-data">
        <div class="ribbon-group">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-sheet-action="sort-asc">A-Z Sırala</button>
            <button type="button" class="tool-btn" data-sheet-action="sort-desc">Z-A Sırala</button>
            <button type="button" class="tool-btn" data-sheet-action="filter-filled">Boşları Gizle</button>
            <button type="button" class="tool-btn" data-sheet-action="show-all">Tümünü Göster</button>
          </div>
          <span class="ribbon-label">Veri</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="sheet-view">
        <div class="ribbon-group">
          <div class="ribbon-row">
            <label class="field-label">Yakınlaştır</label>
            <select class="ribbon-select" id="sheetZoomSelect">
              <option value="85">85%</option>
              <option value="100" selected>100%</option>
              <option value="125">125%</option>
              <option value="150">150%</option>
            </select>
            <button type="button" class="tool-btn" data-sheet-action="download-csv">CSV İndir</button>
          </div>
          <span class="ribbon-label">Görünüm</span>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div class="deck-ribbon">
      <div class="word-tabs" role="tablist">
        <button type="button" class="ribbon-tab" data-ribbon-tab="deck-file">Dosya</button>
        <button type="button" class="ribbon-tab is-active" data-ribbon-tab="deck-home">Ana Sayfa</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="deck-insert">Ekle</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="deck-draw">Çizim</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="deck-design">Tasarım</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="deck-transitions">Geçişler</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="deck-show">Slayt Gösterisi</button>
        <button type="button" class="ribbon-tab" data-ribbon-tab="deck-view">Görünüm</button>
        <span class="ribbon-spacer"></span>
        <span class="ribbon-note" id="ribbonNote">Mantle Slides hazır</span>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="deck-file">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-action="blank-deck">Boş Sunum</button>
            <button type="button" class="tool-btn" data-slide-action="summary">Özet Slaydı</button>
            <button type="button" class="tool-btn" data-slide-action="speaker-notes">Not Şablonu</button>
          </div>
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-action="download-ppt">PPT İndir</button>
            <button type="button" class="tool-btn" data-slide-action="download-html">HTML İndir</button>
            <button type="button" class="tool-btn" data-slide-action="export-outline">Metin Taslağı</button>
          </div>
          <span class="ribbon-label">Dosya</span>
        </div>
      </div>

      <div class="ribbon-panel is-active" data-ribbon-panel="deck-home">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-action="new">+ Slayt</button>
            <button type="button" class="tool-btn" data-slide-action="duplicate">Çoğalt</button>
            <button type="button" class="tool-btn" data-slide-action="delete">Sil</button>
            <button type="button" class="tool-btn" data-slide-action="move-up">Yukarı</button>
            <button type="button" class="tool-btn" data-slide-action="move-down">Aşağı</button>
          </div>
          <span class="ribbon-label">Slaytlar</span>
        </div>
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <label class="field-label">Düzen</label>
            <select class="ribbon-select" id="slideLayoutSelect">
              <option value="title-body">Başlık ve İçerik</option>
              <option value="title-slide">Başlık Slaydı</option>
              <option value="title-only">Sadece Başlık</option>
              <option value="two-column">İki Sütun</option>
              <option value="comparison">Karşılaştırma</option>
              <option value="section-header">Bölüm Başlığı</option>
              <option value="big-number">Büyük Sayı</option>
              <option value="process">Süreç</option>
              <option value="timeline">Zaman Çizgisi</option>
              <option value="chart">Grafik</option>
              <option value="quote">Alıntı</option>
              <option value="image-left">Görsel Sol</option>
            </select>
            <button type="button" class="tool-btn" data-slide-action="bullets">Maddeye Çevir</button>
            <button type="button" class="tool-btn" data-slide-action="reset-layout">Düzeni Sıfırla</button>
          </div>
          <span class="ribbon-label">Düzen</span>
        </div>
        <div class="ribbon-group">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-action="section">Bölüm</button>
            <button type="button" class="tool-btn" data-slide-action="summary">Özet Slaydı</button>
          </div>
          <span class="ribbon-label">Sunum Akışı</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="deck-insert">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-insert="text-box">Metin Kutusu</button>
            <button type="button" class="tool-btn" data-slide-insert="shape-card">Kart</button>
            <button type="button" class="tool-btn" data-slide-insert="shape-circle">Daire</button>
            <button type="button" class="tool-btn" data-slide-insert="shape-arrow">Ok</button>
            <button type="button" class="tool-btn" data-slide-insert="accent-line">Çizgi</button>
            <button type="button" class="tool-btn" data-slide-insert="image">Resim URL</button>
          </div>
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-insert="chart-bars">Sütun Grafik</button>
            <button type="button" class="tool-btn" data-slide-insert="chart-donut">Halka Grafik</button>
            <button type="button" class="tool-btn" data-slide-insert="smartart-process">SmartArt</button>
            <button type="button" class="tool-btn" data-slide-insert="timeline">Zaman Çizgisi</button>
            <button type="button" class="tool-btn" data-slide-insert="slide-table">Tablo</button>
          </div>
          <span class="ribbon-label">Öğeler ve Medya</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="deck-draw">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-insert="shape-card">Dikdörtgen</button>
            <button type="button" class="tool-btn" data-slide-insert="shape-circle">Elips</button>
            <button type="button" class="tool-btn" data-slide-insert="shape-arrow">Ok</button>
            <button type="button" class="tool-btn" data-slide-insert="accent-line">Çizgi</button>
          </div>
          <div class="ribbon-row">
            <label class="color-tool"><span>Dolgu</span><input type="color" value="#ef4d25" id="slideShapeFillColor"></label>
            <label class="color-tool"><span>Çizgi</span><input type="color" value="#ffd16f" id="slideShapeLineColor"></label>
          </div>
          <span class="ribbon-label">Çizim</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="deck-design">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <label class="field-label">Şablon</label>
            <select class="ribbon-select" id="slidePresetSelect">
              <option value="">Sunum şablonu seç</option>
              <option value="pitch">Startup Pitch Deck</option>
              <option value="research">Araştırma Raporu</option>
              <option value="portfolio">Portfolyo Sunumu</option>
              <option value="sales">Satış Süreci</option>
              <option value="daily">Günlük Akış İnfografiği</option>
            </select>
            <button type="button" class="tool-btn" id="applySlidePresetBtn">Uygula</button>
          </div>
          <span class="ribbon-label">Şablona Uygun Ayarlar</span>
        </div>
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <label class="field-label">Tema</label>
            <select class="ribbon-select" id="slideThemeSelect">
              <option value="mantle">Mantle</option>
              <option value="paper">Kağıt</option>
              <option value="midnight">Gece</option>
              <option value="ocean">Okyanus</option>
              <option value="forest">Orman</option>
              <option value="studio">Stüdyo</option>
              <option value="citrus">Canlı</option>
              <option value="mono">Kurumsal</option>
            </select>
            <label class="field-label">Varyant</label>
            <select class="ribbon-select" id="slideVariantSelect">
              <option value="default">Varsayılan</option>
              <option value="clean">Temiz</option>
              <option value="bold">Güçlü</option>
              <option value="editorial">Editoryal</option>
            </select>
            <label class="color-tool"><span>Arka plan</span><input type="color" value="#ef4d25" id="slideBgColor"></label>
            <label class="color-tool"><span>Vurgu</span><input type="color" value="#ffd16f" id="slideAccentColor"></label>
          </div>
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-action="apply-theme-all">Tümüne Uygula</button>
            <button type="button" class="tool-btn" data-slide-action="design-idea">Tasarım Fikri</button>
          </div>
          <span class="ribbon-label">Tema</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="deck-transitions">
        <div class="ribbon-group">
          <div class="ribbon-row">
            <label class="field-label">Geçiş</label>
            <select class="ribbon-select" id="slideTransitionSelect">
              <option value="none">Yok</option>
              <option value="fade">Soldurma</option>
              <option value="push">İtme</option>
              <option value="wipe">Silme</option>
              <option value="zoom">Yakınlaşma</option>
            </select>
            <label class="field-label">Süre</label>
            <input class="ribbon-input ribbon-input-small" id="slideDurationInput" type="number" min="0.2" max="5" step="0.1" value="0.8">
            <button type="button" class="tool-btn" data-slide-action="apply-transition-all">Tümüne Uygula</button>
          </div>
          <span class="ribbon-label">Geçiş</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="deck-show">
        <div class="ribbon-group">
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-action="present">Baştan Sun</button>
            <button type="button" class="tool-btn" data-slide-action="present-current">Geçerli Slayttan</button>
            <button type="button" class="tool-btn" data-slide-action="presenter-notes">Konuşmacı Notu</button>
          </div>
          <span class="ribbon-label">Sunum</span>
        </div>
      </div>

      <div class="ribbon-panel" data-ribbon-panel="deck-view">
        <div class="ribbon-group ribbon-group-wide">
          <div class="ribbon-row">
            <label class="field-label">Oran</label>
            <select class="ribbon-select" id="slideRatioSelect">
              <option value="16-9">Geniş Ekran 16:9</option>
              <option value="4-3">Standart 4:3</option>
            </select>
            <label class="check-tool"><input type="checkbox" id="notesToggle" checked> Notlar</label>
            <label class="check-tool"><input type="checkbox" id="ideasToggle" checked> Tasarım Fikirleri</label>
          </div>
          <div class="ribbon-row">
            <button type="button" class="tool-btn" data-slide-action="download-ppt">PPT İndir</button>
            <button type="button" class="tool-btn" data-slide-action="download-html">HTML İndir</button>
            <button type="button" class="tool-btn" data-slide-action="clear-notes">Notları Temizle</button>
          </div>
          <span class="ribbon-label">Çıktı</span>
        </div>
      </div>
    </div>
  <?php endif; ?>
<?php endif; ?>

  <div id="editorMount" class="editor-mount"></div>

  <div class="status-bar">
    <span id="statusLeft">Yerel taslak</span>
    <span class="spacer"></span>
    <span id="statusMiddle"></span>
    <span id="statusRight"><?= $typeBadge[$type] ?></span>
  </div>
</div>

<script>
(function () {
  const type = <?= json_encode($type, JSON_UNESCAPED_UNICODE) ?>;
  const givenId = <?= json_encode($id, JSON_UNESCAPED_UNICODE) ?>;
  const Office = window.MantleOffice;
  const Store = Office.Store;
  const appSettings = Store.loadSettings();
  const editorSettings = appSettings.editor || {};
  const mount = document.getElementById("editorMount");
  const titleInput = document.getElementById("docTitle");
  const note = document.getElementById("ribbonNote");
  const statusLeft = document.getElementById("statusLeft");
  const statusMiddle = document.getElementById("statusMiddle");
  const statusRight = document.getElementById("statusRight");

  const typeBadge = { word: "DOCX", excel: "XLSX", powerpoint: "PPTX" };

  function emptySheet(rows = 10, cols = 6) {
    return Array.from({ length: rows }, () => Array.from({ length: cols }, () => ""));
  }

  function defaultContent(kind) {
    if (kind === "excel") return emptySheet();
    if (kind === "powerpoint") return [{ title: "Yeni sunum", body: "İlk slayt içeriği..." }];
    return "<h1>Yeni Belge</h1><p>Buraya yazmaya başlayın...</p>";
  }

  let doc = (givenId && Store.loadDoc(givenId)) || {
    id: givenId || Office.newId(),
    type,
    title: "",
    content: defaultContent(type),
    meta: {},
    createdAt: Date.now(),
    updatedAt: Date.now(),
  };

  doc.type = type;
  titleInput.value = doc.title || "";

  function setNote(message) {
    note.textContent = message;
  }

  function escape(value) {
    return Office.escape(value == null ? "" : value);
  }

  function downloadText(filename, mime, text) {
    const blob = new Blob([text], { type: mime });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
  }

  function normalizeSheet(content) {
    const sheet = Array.isArray(content) && Array.isArray(content[0])
      ? content.map((row) => row.map((cell) => cell == null ? "" : String(cell)))
      : emptySheet();
    const cols = Math.max(6, ...sheet.map((row) => row.length));
    while (sheet.length < 10) sheet.push([]);
    sheet.forEach((row) => {
      while (row.length < cols) row.push("");
    });
    return sheet;
  }

  function normalizeSlides(content) {
    if (!Array.isArray(content) || !content.length) return defaultContent("powerpoint");
    return content.map((slide, index) => {
      if (Array.isArray(slide)) {
        return {
          title: slide[0] || "",
          body: slide[1] || "",
          notes: "",
          layout: index === 0 ? "title-slide" : "title-body",
          theme: "mantle",
          variant: "default",
          bg: "",
          accent: "#ffd16f",
          transition: index === 0 ? "fade" : "push",
          duration: "0.8",
          elements: [],
        };
      }
      return {
        title: slide.title || "",
        body: slide.body || "",
        notes: slide.notes || "",
        layout: slide.layout || "title-body",
        theme: slide.theme === "magma" ? "mantle" : (slide.theme || "mantle"),
        variant: slide.variant || "default",
        bg: slide.bg || "",
        accent: slide.accent || "#ffd16f",
        transition: slide.transition || "none",
        duration: slide.duration || "0.8",
        elements: slide.elements || [],
      };
    });
  }

  let syncEditor = function () {};
  const pluginMode = appSettings.plugins || "featured";

  function wireRibbonTabs() {
    document.querySelectorAll(".ribbon-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        const panel = document.querySelector(`[data-ribbon-panel="${tab.dataset.ribbonTab}"]`);
        if (!panel) return;
        document.querySelectorAll(".ribbon-tab").forEach((item) => item.classList.remove("is-active"));
        document.querySelectorAll(".ribbon-panel").forEach((item) => item.classList.remove("is-active"));
        tab.classList.add("is-active");
        panel.classList.add("is-active");
      });
    });
  }
  wireRibbonTabs();

  function setNodeVisibility(node, visible) {
    if (!node) return;
    node.classList.toggle("is-hidden", !visible);
  }

  function setRibbonVisibility(tabName, visible) {
    document.querySelectorAll(`.ribbon-tab[data-ribbon-tab="${tabName}"]`).forEach((node) => setNodeVisibility(node, visible));
    document.querySelectorAll(`.ribbon-panel[data-ribbon-panel="${tabName}"]`).forEach((node) => setNodeVisibility(node, visible));
  }

  function ensureVisibleRibbonSelection() {
    const activeTab = document.querySelector(".ribbon-tab.is-active");
    const activePanel = activeTab ? document.querySelector(`[data-ribbon-panel="${activeTab.dataset.ribbonTab}"]`) : null;
    if (activeTab && !activeTab.classList.contains("is-hidden") && activePanel && !activePanel.classList.contains("is-hidden")) return;
    document.querySelectorAll(".ribbon-tab").forEach((node) => node.classList.remove("is-active"));
    document.querySelectorAll(".ribbon-panel").forEach((node) => node.classList.remove("is-active"));
    const nextTab = Array.from(document.querySelectorAll(".ribbon-tab")).find((node) => !node.classList.contains("is-hidden"));
    if (!nextTab) return;
    nextTab.classList.add("is-active");
    const nextPanel = document.querySelector(`[data-ribbon-panel="${nextTab.dataset.ribbonTab}"]`);
    if (nextPanel && !nextPanel.classList.contains("is-hidden")) nextPanel.classList.add("is-active");
  }

  if (type === "word") {
    const html = typeof doc.content === "string" ? doc.content : defaultContent("word");
    const meta = doc.meta || {};
    const wordSettings = editorSettings.word || {};
    const allowedDocThemes = ["mantle", "classic", "formal", "modern"];
    const initialTheme = allowedDocThemes.includes(meta.theme) ? meta.theme : (wordSettings.defaultTheme || "mantle");
    const initialPageSize = meta.pageSize || wordSettings.pageSize || "a4";
    const initialMargin = meta.margin || wordSettings.margin || "normal";
    const initialLineHeight = meta.lineHeight || "1.55";
    const initialColumns = meta.columns || "1";
    const initialZoom = meta.zoom || "100";
    const rulersInitiallyOpen = meta.showRuler != null ? Boolean(meta.showRuler) : wordSettings.showRuler !== false;
    const gridInitiallyOpen = meta.showGrid != null ? Boolean(meta.showGrid) : Boolean(wordSettings.showGrid);
    const commentsInitiallyOpen = meta.commentsOpen != null ? Boolean(meta.commentsOpen) : Boolean(wordSettings.showComments);
    mount.innerHTML = `
      <div class="word-workspace${rulersInitiallyOpen ? " show-rulers" : ""}${commentsInitiallyOpen ? " comments-open" : ""}" id="wordWorkspace">
        <div class="word-ruler-x" aria-hidden="true"></div>
        <div class="word-ruler-y" aria-hidden="true"></div>
        <div class="paper-wrap">
          <article class="word-page page-${escape(initialPageSize)} margin-${escape(initialMargin)} doc-theme-${initialTheme}${meta.bordered ? " page-bordered" : ""}${gridInitiallyOpen ? " show-grid" : ""}" id="wordPage" contenteditable="true" spellcheck="true">${html}</article>
        </div>
        <aside class="comments-panel${commentsInitiallyOpen ? "" : " is-hidden"}" id="commentsPanel" aria-label="Yorumlar">
          <div class="comments-head">
            <strong>Yorumlar</strong>
            <span id="commentsCount">0</span>
          </div>
          <div class="comments-list" id="commentsList"></div>
        </aside>
      </div>
    `;
    const workspace = document.getElementById("wordWorkspace");
    const page = document.getElementById("wordPage");
    const commentsPanel = document.getElementById("commentsPanel");
    const commentsList = document.getElementById("commentsList");
    const commentsCount = document.getElementById("commentsCount");
    const snapshotKey = "mantle.snapshot." + doc.id;
    let activeTheme = initialTheme;
    page.style.lineHeight = initialLineHeight;
    page.style.columnCount = initialColumns;
    page.style.setProperty("--page-color", meta.pageColor || "#fffefa");

    function applyWordPluginMode() {
      setRibbonVisibility("plugins", pluginMode !== "none");
      setRibbonVisibility("ai", pluginMode === "all");
      ensureVisibleRibbonSelection();
    }
    applyWordPluginMode();

    function runCommand(command, value = null) {
      page.focus();
      document.execCommand("styleWithCSS", false, true);
      document.execCommand(command, false, value);
      updateStats();
      updateCommandStates();
      renderComments();
      setNote("Komut uygulandı: " + command);
    }

    function insertHtml(htmlToInsert, message) {
      page.focus();
      document.execCommand("insertHTML", false, htmlToInsert);
      updateStats();
      renderComments();
      setNote(message);
    }

    function updateStats() {
      const text = page.innerText || "";
      const trimmed = text.trim();
      const words = trimmed ? trimmed.split(/\s+/).length : 0;
      statusMiddle.textContent = typeBadge[type] + " · Mantle";
      statusRight.textContent = `${words} sözcük · ${text.length} karakter`;
    }

    function updateCommandStates() {
      document.querySelectorAll("[data-state-command]").forEach((button) => {
        let active = false;
        try { active = document.queryCommandState(button.dataset.stateCommand); } catch {}
        button.classList.toggle("is-active", active);
      });
    }

    function selectionNode() {
      const selection = window.getSelection();
      if (!selection || !selection.rangeCount) return null;
      let node = selection.anchorNode;
      if (node && node.nodeType === Node.TEXT_NODE) node = node.parentElement;
      return node && page.contains(node) ? node : null;
    }

    function setPageTheme(theme, announce = true) {
      activeTheme = allowedDocThemes.includes(theme) ? theme : "mantle";
      allowedDocThemes.forEach((name) => page.classList.remove("doc-theme-" + name));
      page.classList.add("doc-theme-" + activeTheme);
      document.querySelectorAll("[data-doc-theme]").forEach((button) => {
        button.classList.toggle("is-active", button.dataset.docTheme === activeTheme);
      });
      if (announce) setNote("Tema uygulandı: " + activeTheme);
    }

    function selectedTextOr(fallback) {
      const selection = String(window.getSelection() || "").trim();
      return selection || fallback;
    }

    function applyStyleTemplate(kind) {
      const text = selectedTextOr("Seçili metin");
      const templates = {
        title: `<h1 class="doc-title-style">${escape(text)}</h1>`,
        subtitle: `<p class="doc-subtitle">${escape(text)}</p>`,
        heading1: `<h1>${escape(text)}</h1>`,
        heading2: `<h2>${escape(text)}</h2>`,
        quote: `<blockquote>${escape(text)}</blockquote>`,
        callout: `<aside class="doc-callout"><strong>Not</strong><p>${escape(text === "Seçili metin" ? "Önemli noktayı buraya yazın." : text)}</p></aside><p></p>`,
      };
      insertHtml(templates[kind] || `<p>${escape(text)}</p>`, "Stil uygulandı");
    }

    function docPresetHtml(kind) {
      const title = escape(titleInput.value.trim() || "Mantle Belgesi");
      const today = escape(new Date().toLocaleDateString("tr-TR"));
      const presets = {
        report: `
          <section class="word-cover"><p class="cover-kicker">Mantle Office</p><h1>${title}</h1><p>Hazırlayan, tarih ve kurum bilgisi için kapak alanı.</p><small>${today}</small></section>
          <h1>Yönetici Özeti</h1><p>Bu bölüm karar vericinin ilk bakışta anlayacağı kısa özettir.</p>
          <h2>Bulgular</h2><table class="in-doc table-striped"><tbody><tr><td><strong>Konu</strong></td><td><strong>Durum</strong></td><td><strong>Aksiyon</strong></td></tr><tr><td>Öncelik</td><td>Devam ediyor</td><td>Sahip ata</td></tr></tbody></table>
          <h2>Sonuç</h2><p>Karar, risk ve sonraki adımları burada toparlayın.</p>`,
        letter: `
          <div class="doc-header"><strong>${title}</strong><span>${today}</span></div>
          <p>Sayın Yetkili,</p><p>Bu resmi yazı Mantle içinde hazırlanmıştır. Konu, talep ve gerekçe paragraflarını burada düzenleyebilirsiniz.</p>
          <p>Gereğini bilgilerinize arz ederim.</p><p><strong>Ad Soyad</strong><br>Unvan</p>
          <div class="doc-footer">Adres | Telefon | E-posta</div>`,
        cv: `
          <h1 class="doc-title-style">Ad Soyad</h1><p class="doc-subtitle">Pozisyon | Şehir | e-posta@example.com</p>
          <div class="doc-two-col"><section><h2>Profil</h2><p>Kısa profesyonel özet.</p><h2>Deneyim</h2><p><strong>Şirket</strong> - Rol<br>Başarı ve sorumluluklar.</p></section><section><h2>Yetenekler</h2><ul><li>Planlama</li><li>Analiz</li><li>Sunum</li></ul><h2>Eğitim</h2><p>Okul ve bölüm.</p></section></div>`,
        contract: `
          <h1>Sözleşme Taslağı</h1><p>Taraflar, kapsam ve yürürlük bilgileri.</p>
          <h2>1. Amaç</h2><p>Bu sözleşmenin amacı burada tanımlanır.</p>
          <h2>2. Yükümlülükler</h2><p>Tarafların yükümlülüklerini maddeler halinde yazın.</p>
          <h2>3. İmza</h2><table class="in-doc"><tbody><tr><td>Taraf 1</td><td>Taraf 2</td></tr><tr><td><br><br>İmza</td><td><br><br>İmza</td></tr></tbody></table>`,
        agenda: `
          <h1>Toplantı Gündemi</h1><p><strong>Tarih:</strong> ${today} &nbsp; <strong>Yer:</strong> Online</p>
          <table class="in-doc table-striped"><tbody><tr><td><strong>Saat</strong></td><td><strong>Konu</strong></td><td><strong>Sorumlu</strong></td></tr><tr><td>10:00</td><td>Açılış</td><td>Takım</td></tr><tr><td>10:20</td><td>Kararlar</td><td>Proje sahibi</td></tr><tr><td>10:45</td><td>Aksiyonlar</td><td>Herkes</td></tr></tbody></table>
          <h2>Notlar</h2><p>Toplantı sırasında alınan notlar.</p>`,
      };
      return presets[kind] || defaultContent("word");
    }

    function replaceDocumentContent(htmlToInsert, message) {
      page.innerHTML = htmlToInsert;
      updateStats();
      renderComments();
      setNote(message);
    }

    function upsertDocumentBlock(selector, htmlToInsert, position, message) {
      const current = page.querySelector(selector);
      if (current) current.outerHTML = htmlToInsert;
      else page.insertAdjacentHTML(position === "start" ? "afterbegin" : "beforeend", htmlToInsert);
      updateStats();
      renderComments();
      setNote(message);
    }

    function activeTable() {
      const node = selectionNode();
      return (node && node.closest("table.in-doc")) || page.querySelector("table.in-doc");
    }

    function activeCell(table) {
      const node = selectionNode();
      return (node && node.closest("td,th")) || (table && table.querySelector("td,th"));
    }

    function addTableRow() {
      const table = activeTable();
      const cell = activeCell(table);
      if (!table || !cell) {
        setNote("Önce belgeye bir tablo ekleyin");
        return;
      }
      const row = cell.parentElement;
      const next = row.cloneNode(true);
      next.querySelectorAll("td,th").forEach((item) => { item.innerHTML = "&nbsp;"; });
      row.insertAdjacentElement("afterend", next);
      updateStats();
      setNote("Tablo satırı eklendi");
    }

    function addTableColumn() {
      const table = activeTable();
      const cell = activeCell(table);
      if (!table || !cell) {
        setNote("Önce belgeye bir tablo ekleyin");
        return;
      }
      const index = Array.from(cell.parentElement.children).indexOf(cell);
      Array.from(table.rows).forEach((row) => {
        const reference = row.children[index] || row.lastElementChild;
        const next = document.createElement(reference && reference.tagName === "TH" ? "th" : "td");
        next.innerHTML = "&nbsp;";
        if (reference) reference.insertAdjacentElement("afterend", next);
        else row.appendChild(next);
      });
      updateStats();
      setNote("Tablo sütunu eklendi");
    }

    function toggleTableStyle() {
      const table = activeTable();
      if (!table) {
        setNote("Biçimlenecek tablo bulunamadı");
        return;
      }
      table.classList.toggle("table-striped");
      table.classList.toggle("table-accent", table.classList.contains("table-striped"));
      setNote("Tablo stili değiştirildi");
    }

    function insertTableOfContents() {
      const headings = Array.from(page.querySelectorAll("h1,h2,h3")).filter((heading) => !heading.closest(".doc-toc") && !heading.closest(".word-cover"));
      if (!headings.length) {
        setNote("İçindekiler için başlık bulunamadı");
        return;
      }
      headings.forEach((heading, index) => {
        if (!heading.id) heading.id = "mantle-heading-" + Date.now() + "-" + index;
      });
      const items = headings.map((heading) => `<li class="toc-${heading.tagName.toLowerCase()}"><a href="#${heading.id}">${escape(heading.textContent.trim() || "Başlık")}</a></li>`).join("");
      const htmlToInsert = `<nav class="doc-toc" contenteditable="false"><strong>İçindekiler</strong><ol>${items}</ol></nav>`;
      const existing = page.querySelector(".doc-toc");
      if (existing) existing.outerHTML = htmlToInsert;
      else headings[0].insertAdjacentHTML("afterend", htmlToInsert);
      updateStats();
      setNote("İçindekiler güncellendi");
    }

    function insertFootnote() {
      const text = prompt("Dipnot metni:", "Kaynak veya açıklama");
      if (!text) return;
      let section = page.querySelector(".doc-footnotes");
      if (!section) {
        page.insertAdjacentHTML("beforeend", '<section class="doc-footnotes"><h2>Dipnotlar</h2><ol></ol></section>');
        section = page.querySelector(".doc-footnotes");
      }
      const count = section.querySelectorAll("li").length + 1;
      insertHtml(`<sup class="footnote-ref" contenteditable="false">[${count}]</sup>`, "Dipnot işareti eklendi");
      section.querySelector("ol").insertAdjacentHTML("beforeend", `<li>${escape(text)}</li>`);
      updateStats();
      setNote("Dipnot eklendi");
    }

    function insertCitation() {
      const source = prompt("Kaynak:", "Yazar, yıl");
      if (!source) return;
      insertHtml(`<span class="doc-citation">(${escape(source)})</span>`, "Kaynak eklendi");
    }

    function addComment() {
      const selection = window.getSelection();
      const selected = String(selection || "").trim();
      if (!selection || !selection.rangeCount || !selected || !page.contains(selection.anchorNode)) {
        setNote("Yorum eklemek için önce metin seçin");
        return;
      }
      const range = selection.getRangeAt(0).cloneRange();
      const text = prompt("Yorum:", "Bunu gözden geçir");
      if (!text) return;
      const id = "c" + Date.now();
      page.focus();
      selection.removeAllRanges();
      selection.addRange(range);
      document.execCommand("insertHTML", false, `<mark class="doc-comment-mark" data-comment-id="${id}" data-comment="${escape(text)}" title="${escape(text)}">${escape(selected)}</mark>`);
      commentsPanel.classList.remove("is-hidden");
      workspace.classList.add("comments-open");
      renderComments(id);
      updateStats();
      setNote("Yorum eklendi");
    }

    function renderComments(activeId = "") {
      const marks = Array.from(page.querySelectorAll(".doc-comment-mark[data-comment-id]"));
      commentsCount.textContent = String(marks.length);
      commentsList.innerHTML = "";
      if (!marks.length) {
        commentsList.innerHTML = '<p class="empty-comments">Yorum yok.</p>';
        return;
      }
      marks.forEach((mark, index) => {
        const card = document.createElement("div");
        card.className = "comment-card" + (mark.dataset.commentId === activeId ? " is-active" : "");
        const title = document.createElement("strong");
        title.textContent = "Yorum " + (index + 1);
        const excerpt = document.createElement("p");
        excerpt.textContent = mark.textContent.trim().slice(0, 90);
        const body = document.createElement("small");
        body.textContent = mark.dataset.comment || "";
        const resolve = document.createElement("button");
        resolve.type = "button";
        resolve.textContent = "Çözüldü";
        resolve.addEventListener("click", (event) => {
          event.stopPropagation();
          mark.replaceWith(document.createTextNode(mark.textContent));
          renderComments();
          updateStats();
          setNote("Yorum kaldırıldı");
        });
        card.append(title, excerpt, body, resolve);
        card.addEventListener("click", () => {
          mark.scrollIntoView({ behavior: "smooth", block: "center" });
          page.querySelectorAll(".doc-comment-mark").forEach((item) => item.classList.remove("is-active"));
          mark.classList.add("is-active");
          renderComments(mark.dataset.commentId);
        });
        commentsList.appendChild(card);
      });
    }

    function clearHighlights() {
      page.querySelectorAll("[style]").forEach((element) => {
        if (element.style.backgroundColor) element.style.backgroundColor = "";
      });
      page.querySelectorAll("mark:not(.doc-comment-mark)").forEach((mark) => {
        mark.replaceWith(document.createTextNode(mark.textContent));
      });
      updateStats();
      setNote("Vurgular temizlendi");
    }

    function collectWordMeta() {
      return {
        sourceTemplate: meta.sourceTemplate || "",
        margin: document.getElementById("marginSelect").value,
        pageSize: document.getElementById("pageSizeSelect").value,
        lineHeight: document.getElementById("lineHeightSelect").value,
        columns: document.getElementById("columnSelect").value,
        zoom: document.getElementById("zoomSelect").value,
        theme: activeTheme,
        pageColor: document.getElementById("pageColorInput").value,
        bordered: page.classList.contains("page-bordered"),
        showRuler: document.getElementById("rulerToggle").checked,
        showGrid: document.getElementById("gridToggle").checked,
        commentsOpen: !commentsPanel.classList.contains("is-hidden"),
      };
    }

    document.querySelectorAll(".ribbon-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        document.querySelectorAll(".ribbon-tab").forEach((item) => item.classList.remove("is-active"));
        document.querySelectorAll(".ribbon-panel").forEach((panel) => panel.classList.remove("is-active"));
        tab.classList.add("is-active");
        document.querySelector(`[data-ribbon-panel="${tab.dataset.ribbonTab}"]`).classList.add("is-active");
      });
    });

    document.querySelectorAll("[data-word-command]").forEach((control) => {
      const command = control.dataset.wordCommand;
      if (control.tagName === "SELECT") {
        control.addEventListener("change", () => runCommand(command, control.value));
      } else if (control.type === "color") {
        control.addEventListener("input", () => runCommand(command, control.value));
      } else {
        control.addEventListener("mousedown", (event) => event.preventDefault());
        control.addEventListener("click", () => runCommand(command));
      }
    });

    document.getElementById("blockSelect").addEventListener("change", (event) => {
      runCommand("formatBlock", event.target.value);
    });

    document.getElementById("pasteTextBtn").addEventListener("click", async () => {
      try {
        const text = await navigator.clipboard.readText();
        runCommand("insertText", text);
      } catch {
        const text = prompt("Yapıştırılacak metin:");
        if (text) runCommand("insertText", text);
      }
    });

    document.getElementById("insertTableBtn").addEventListener("click", () => {
      const rows = Math.max(1, Math.min(12, Number(prompt("Satır sayısı", "3")) || 3));
      const cols = Math.max(1, Math.min(8, Number(prompt("Sütun sayısı", "3")) || 3));
      let table = '<table class="in-doc"><tbody>';
      for (let r = 0; r < rows; r++) {
        table += "<tr>";
        for (let c = 0; c < cols; c++) table += "<td>&nbsp;</td>";
        table += "</tr>";
      }
      table += "</tbody></table><p></p>";
      insertHtml(table, "Tablo eklendi");
    });

    document.getElementById("insertLinkBtn").addEventListener("click", () => {
      const url = prompt("Bağlantı adresi:", "https://");
      if (!url) return;
      const selection = String(window.getSelection());
      if (selection) runCommand("createLink", url);
      else insertHtml(`<a href="${escape(url)}">${escape(url)}</a>`, "Bağlantı eklendi");
    });

    document.getElementById("insertImageBtn").addEventListener("click", () => {
      const url = prompt("Resim URL adresi:", "https://");
      if (!url) return;
      insertHtml(`<img src="${escape(url)}" alt="">`, "Resim eklendi");
    });

    document.getElementById("insertDateBtn").addEventListener("click", () => {
      runCommand("insertText", new Date().toLocaleDateString("tr-TR"));
    });

    document.getElementById("insertPageBreakBtn").addEventListener("click", () => {
      insertHtml('<hr class="page-break"><p></p>', "Sayfa sonu eklendi");
    });

    document.getElementById("insertCheckboxBtn").addEventListener("click", () => {
      runCommand("insertText", "\u2610 ");
    });

    document.querySelectorAll("[data-style-template]").forEach((button) => {
      button.addEventListener("click", () => applyStyleTemplate(button.dataset.styleTemplate));
    });

    document.getElementById("newBlankDocBtn").addEventListener("click", () => {
      if (!confirm("Belge içeriği temizlenip boş belge açılsın mı?")) return;
      replaceDocumentContent(defaultContent("word"), "Boş belge açıldı");
    });

    document.getElementById("applyDocPresetBtn").addEventListener("click", () => {
      const kind = document.getElementById("docPresetSelect").value;
      if (!kind) {
        setNote("Önce bir belge şablonu seçin");
        return;
      }
      if (!confirm("Seçilen şablon mevcut belge içeriğinin yerine geçsin mi?")) return;
      replaceDocumentContent(docPresetHtml(kind), "Belge şablonu uygulandı");
    });

    document.getElementById("saveSnapshotBtn").addEventListener("click", () => {
      localStorage.setItem(snapshotKey, JSON.stringify({
        title: titleInput.value,
        content: page.innerHTML,
        meta: collectWordMeta(),
        savedAt: Date.now(),
      }));
      setNote("Yerel sürüm kaydedildi");
    });

    document.getElementById("restoreSnapshotBtn").addEventListener("click", () => {
      const raw = localStorage.getItem(snapshotKey);
      if (!raw) {
        setNote("Geri yüklenecek sürüm bulunamadı");
        return;
      }
      try {
        const snapshot = JSON.parse(raw);
        page.innerHTML = snapshot.content || defaultContent("word");
        if (snapshot.title != null) titleInput.value = snapshot.title;
        const saved = snapshot.meta || {};
        document.getElementById("marginSelect").value = saved.margin || "normal";
        document.getElementById("pageSizeSelect").value = saved.pageSize || "a4";
        document.getElementById("lineHeightSelect").value = saved.lineHeight || "1.55";
        document.getElementById("columnSelect").value = saved.columns || "1";
        document.getElementById("zoomSelect").value = saved.zoom || "100";
        page.classList.remove("margin-normal", "margin-narrow", "margin-wide", "page-a4", "page-letter");
        page.classList.add("margin-" + document.getElementById("marginSelect").value, "page-" + document.getElementById("pageSizeSelect").value);
        page.style.lineHeight = document.getElementById("lineHeightSelect").value;
        page.style.columnCount = document.getElementById("columnSelect").value;
        page.style.zoom = String(Number(document.getElementById("zoomSelect").value) / 100);
        page.classList.toggle("page-bordered", Boolean(saved.bordered));
        document.getElementById("pageColorInput").value = /^#[0-9a-f]{6}$/i.test(saved.pageColor || "") ? saved.pageColor : "#fffefa";
        page.style.setProperty("--page-color", document.getElementById("pageColorInput").value);
        setPageTheme(saved.theme || "mantle", false);
        commentsPanel.classList.toggle("is-hidden", !saved.commentsOpen);
        workspace.classList.toggle("comments-open", Boolean(saved.commentsOpen));
        updateStats();
        renderComments();
        setNote("Son yerel sürüm geri yüklendi");
      } catch {
        setNote("Sürüm okunamadı");
      }
    });

    document.getElementById("clearDocumentBtn").addEventListener("click", () => {
      if (!confirm("Belge tamamen temizlensin mi?")) return;
      replaceDocumentContent("<p></p>", "Belge temizlendi");
    });

    document.getElementById("insertCoverBtn").addEventListener("click", () => {
      const heading = escape(titleInput.value.trim() || "Mantle Belgesi");
      insertHtml(`<section class="word-cover"><p class="cover-kicker">Mantle Office</p><h1>${heading}</h1><p>Belge özeti, hazırlayan ve tarih bilgisi.</p><small>${escape(new Date().toLocaleDateString("tr-TR"))}</small></section><p></p>`, "Kapak eklendi");
    });

    document.getElementById("insertSymbolBtn").addEventListener("click", () => {
      const symbol = prompt("Sembol girin:", "✓");
      if (symbol) runCommand("insertText", symbol.slice(0, 4));
    });

    document.getElementById("insertWordShapeBtn").addEventListener("click", () => {
      const color = document.getElementById("drawAccentColor").value || "#ef4d25";
      insertHtml(`<span class="doc-shape-pill" style="--shape-color:${escape(color)}">Şekil</span>`, "Şekil eklendi");
    });

    document.getElementById("insertSignatureBtn").addEventListener("click", () => {
      insertHtml('<div class="doc-signature"><span>İmza</span><strong>Ad Soyad</strong></div><p></p>', "İmza satırı eklendi");
    });

    document.getElementById("insertTextBoxDocBtn").addEventListener("click", () => {
      insertHtml('<aside class="doc-text-box"><strong>Metin Kutusu</strong><p>Bu alanı düzenleyebilirsiniz.</p></aside><p></p>', "Metin kutusu eklendi");
    });

    document.getElementById("insertHighlightBoxBtn").addEventListener("click", () => {
      insertHtml('<aside class="doc-callout"><strong>Vurgu</strong><p>Önemli notu buraya yazın.</p></aside><p></p>', "Vurgu kutusu eklendi");
    });

    document.getElementById("insertDividerShapeBtn").addEventListener("click", () => {
      const color = document.getElementById("drawAccentColor").value || "#ef4d25";
      insertHtml(`<hr class="doc-accent-divider" style="border-color:${escape(color)}"><p></p>`, "Çizim ayıracı eklendi");
    });

    document.getElementById("collabCommentBtn").addEventListener("click", addComment);
    document.getElementById("copyShareSummaryBtn").addEventListener("click", async () => {
      const summary = `${titleInput.value.trim() || "Başlıksız belge"} · ${statusRight.textContent}`;
      try { await navigator.clipboard.writeText(summary); setNote("Paylaşım özeti kopyalandı"); }
      catch { setNote(summary); }
    });

    document.getElementById("trackChangesBtn").addEventListener("click", () => {
      page.classList.toggle("track-changes");
      setNote(page.classList.contains("track-changes") ? "Değişiklik izleme görünümü açıldı" : "Değişiklik izleme kapandı");
    });

    document.getElementById("toggleReadOnlyBtn").addEventListener("click", () => {
      const locked = page.getAttribute("contenteditable") !== "false";
      page.setAttribute("contenteditable", locked ? "false" : "true");
      page.classList.toggle("is-readonly", locked);
      setNote(locked ? "Belge salt okunur oldu" : "Belge düzenlenebilir oldu");
    });

    document.getElementById("markFinalBtn").addEventListener("click", () => {
      page.classList.add("is-final");
      if (!page.querySelector(".doc-final-stamp")) {
        page.insertAdjacentHTML("afterbegin", '<div class="doc-final-stamp" contenteditable="false">SON</div>');
      }
      setNote("Belge son olarak işaretlendi");
    });

    document.getElementById("clearProtectionBtn").addEventListener("click", () => {
      page.setAttribute("contenteditable", "true");
      page.classList.remove("is-readonly", "is-final", "track-changes");
      page.querySelector(".doc-final-stamp")?.remove();
      setNote("Koruma işaretleri temizlendi");
    });

    document.getElementById("pluginChecklistBtn").addEventListener("click", () => {
      insertHtml('<ul class="doc-checklist"><li>☐ Kontrol maddesi</li><li>☐ Onay</li><li>☐ Teslim</li></ul>', "Kontrol listesi eklendi");
    });

    document.getElementById("pluginQrBtn").addEventListener("click", () => {
      insertHtml('<div class="doc-qr-placeholder" contenteditable="false">QR</div><p></p>', "QR yer tutucu eklendi");
    });

    document.getElementById("pluginTranslateBtn").addEventListener("click", () => {
      insertHtml('<aside class="doc-callout"><strong>Çeviri Notu</strong><p>Bu bölüm çeviri için ayrıldı.</p></aside><p></p>', "Çeviri notu eklendi");
    });

    document.getElementById("aiOutlineBtn").addEventListener("click", () => {
      insertHtml('<h1>Taslak</h1><h2>Giriş</h2><p>Ana fikri yazın.</p><h2>Gelişme</h2><p>Kanıt ve örnekleri ekleyin.</p><h2>Sonuç</h2><p>Kararı netleştirin.</p>', "AI taslak alanı eklendi");
    });

    document.getElementById("aiSummaryBtn").addEventListener("click", () => {
      const text = (page.innerText || "").trim().split(/\s+/).slice(0, 28).join(" ");
      insertHtml(`<aside class="doc-callout"><strong>Özet</strong><p>${escape(text || "Özet metni buraya gelecek.")}</p></aside><p></p>`, "Özet alanı eklendi");
    });

    document.getElementById("aiRewriteBtn").addEventListener("click", () => {
      const selected = String(window.getSelection() || "").trim();
      if (!selected) { setNote("İyileştirmek için önce metin seçin"); return; }
      runCommand("insertText", selected.replace(/\s+/g, " ").trim());
      setNote("Seçili metin temizlendi");
    });

    document.getElementById("insertHeaderBtn").addEventListener("click", () => {
      const text = prompt("Üst bilgi metni:", titleInput.value.trim() || "Mantle Belgesi");
      if (!text) return;
      upsertDocumentBlock(".doc-header", `<div class="doc-header"><strong>${escape(text)}</strong><span>${escape(new Date().toLocaleDateString("tr-TR"))}</span></div>`, "start", "Üst bilgi eklendi");
    });

    document.getElementById("insertFooterBtn").addEventListener("click", () => {
      const text = prompt("Alt bilgi metni:", "Mantle Office");
      if (!text) return;
      upsertDocumentBlock(".doc-footer", `<div class="doc-footer">${escape(text)}</div>`, "end", "Alt bilgi eklendi");
    });

    document.getElementById("insertPageNumberBtn").addEventListener("click", () => {
      upsertDocumentBlock(".doc-footer", '<div class="doc-footer">Sayfa <span class="doc-page-number">1</span></div>', "end", "Sayfa numarası eklendi");
    });

    document.getElementById("tableAddRowBtn").addEventListener("click", addTableRow);
    document.getElementById("tableAddColBtn").addEventListener("click", addTableColumn);
    document.getElementById("tableStyleBtn").addEventListener("click", toggleTableStyle);

    document.querySelectorAll("[data-doc-theme]").forEach((button) => {
      button.addEventListener("click", () => setPageTheme(button.dataset.docTheme));
    });

    document.getElementById("pageColorInput").value = /^#[0-9a-f]{6}$/i.test(meta.pageColor || "") ? meta.pageColor : "#fffefa";
    document.getElementById("pageColorInput").addEventListener("input", (event) => {
      page.style.setProperty("--page-color", event.target.value);
      setNote("Sayfa rengi değiştirildi");
    });

    document.getElementById("watermarkBtn").addEventListener("click", () => {
      const existing = page.querySelector(".doc-watermark");
      const text = prompt("Filigran metni:", existing ? existing.textContent : "Mantle");
      if (existing) existing.remove();
      if (!text) {
        setNote("Filigran kaldırıldı");
        return;
      }
      page.insertAdjacentHTML("afterbegin", `<div class="doc-watermark" contenteditable="false">${escape(text)}</div>`);
      setNote("Filigran eklendi");
    });

    document.getElementById("borderToggleBtn").addEventListener("click", () => {
      page.classList.toggle("page-bordered");
      setNote(page.classList.contains("page-bordered") ? "Sayfa kenarlığı açıldı" : "Sayfa kenarlığı kapatıldı");
    });

    document.getElementById("insertTocBtn").addEventListener("click", insertTableOfContents);
    document.getElementById("insertFootnoteBtn").addEventListener("click", insertFootnote);
    document.getElementById("insertCitationBtn").addEventListener("click", insertCitation);
    document.getElementById("addCommentBtn").addEventListener("click", addComment);
    document.getElementById("toggleCommentsBtn").addEventListener("click", () => {
      const open = commentsPanel.classList.contains("is-hidden");
      commentsPanel.classList.toggle("is-hidden", !open);
      workspace.classList.toggle("comments-open", open);
      renderComments();
      setNote(open ? "Yorum paneli açıldı" : "Yorum paneli kapandı");
    });
    document.getElementById("clearHighlightsBtn").addEventListener("click", clearHighlights);

    page.addEventListener("click", (event) => {
      const mark = event.target.closest(".doc-comment-mark");
      if (!mark) return;
      commentsPanel.classList.remove("is-hidden");
      workspace.classList.add("comments-open");
      page.querySelectorAll(".doc-comment-mark").forEach((item) => item.classList.remove("is-active"));
      mark.classList.add("is-active");
      renderComments(mark.dataset.commentId);
    });

    document.getElementById("marginSelect").value = initialMargin;
    document.getElementById("pageSizeSelect").value = initialPageSize;
    document.getElementById("lineHeightSelect").value = initialLineHeight;
    document.getElementById("columnSelect").value = initialColumns;
    document.getElementById("zoomSelect").value = initialZoom;
    document.getElementById("rulerToggle").checked = rulersInitiallyOpen;
    document.getElementById("gridToggle").checked = gridInitiallyOpen;
    page.style.zoom = String(Number(initialZoom) / 100);

    document.getElementById("marginSelect").addEventListener("change", (event) => {
      page.classList.remove("margin-normal", "margin-narrow", "margin-wide");
      page.classList.add("margin-" + event.target.value);
      setNote("Kenar boşluğu ayarlandı");
    });

    document.getElementById("pageSizeSelect").addEventListener("change", (event) => {
      page.classList.remove("page-a4", "page-letter");
      page.classList.add("page-" + event.target.value);
      setNote("Sayfa boyutu ayarlandı");
    });

    document.getElementById("lineHeightSelect").addEventListener("change", (event) => {
      page.style.lineHeight = event.target.value;
      setNote("Satır aralığı ayarlandı");
    });

    document.getElementById("columnSelect").addEventListener("change", (event) => {
      page.style.columnCount = event.target.value;
      setNote("Sütun düzeni ayarlandı");
    });

    document.getElementById("findNextBtn").addEventListener("click", () => {
      const query = document.getElementById("findInput").value;
      if (!query) return;
      const found = window.find(query, false, false, true, false, false, false);
      setNote(found ? "Sonuç bulundu" : "Sonuç bulunamadı");
    });

    document.getElementById("replaceBtn").addEventListener("click", () => {
      const query = document.getElementById("findInput").value;
      const replacement = document.getElementById("replaceInput").value;
      if (!query) return;
      const selection = window.getSelection();
      if (selection && String(selection) === query) {
        runCommand("insertText", replacement);
        setNote("Seçili metin değiştirildi");
      } else if (window.find(query, false, false, true, false, false, false)) {
        runCommand("insertText", replacement);
        setNote("Bulunan metin değiştirildi");
      } else {
        setNote("Değiştirilecek metin bulunamadı");
      }
    });

    document.getElementById("replaceAllBtn").addEventListener("click", () => {
      const query = document.getElementById("findInput").value;
      const replacement = document.getElementById("replaceInput").value;
      if (!query) return;
      let count = 0;
      const walker = document.createTreeWalker(page, NodeFilter.SHOW_TEXT);
      const nodes = [];
      while (walker.nextNode()) nodes.push(walker.currentNode);
      nodes.forEach((node) => {
        const next = node.nodeValue.split(query).join(replacement);
        if (next !== node.nodeValue) {
          count += node.nodeValue.split(query).length - 1;
          node.nodeValue = next;
        }
      });
      updateStats();
      setNote(count + " eşleşme değiştirildi");
    });

    document.getElementById("zoomSelect").addEventListener("change", (event) => {
      page.style.zoom = String(Number(event.target.value) / 100);
      setNote("Yakınlaştırma: %" + event.target.value);
    });

    document.getElementById("rulerToggle").addEventListener("change", (event) => {
      workspace.classList.toggle("show-rulers", event.target.checked);
    });

    document.getElementById("gridToggle").addEventListener("change", (event) => {
      page.classList.toggle("show-grid", event.target.checked);
    });

    document.getElementById("selectAllBtn").addEventListener("click", () => {
      const range = document.createRange();
      range.selectNodeContents(page);
      const selection = window.getSelection();
      selection.removeAllRanges();
      selection.addRange(range);
      setNote("Belge seçildi");
    });

    document.getElementById("printBtn").addEventListener("click", () => window.print());

    document.getElementById("downloadDocBtn").addEventListener("click", () => {
      const filename = (titleInput.value.trim() || "mantle-belge").replace(/[\\/:*?"<>|]+/g, "-") + ".doc";
      const htmlDoc = `<!doctype html><html><head><meta charset="utf-8"><title>${escape(titleInput.value || "Mantle")}</title></head><body>${page.innerHTML}</body></html>`;
      downloadText(filename, "application/msword;charset=utf-8", htmlDoc);
      setNote("DOC dosyası indirildi");
    });

    document.getElementById("downloadHtmlBtn").addEventListener("click", () => {
      const filename = (titleInput.value.trim() || "mantle-belge").replace(/[\\/:*?"<>|]+/g, "-") + ".html";
      downloadText(filename, "text/html;charset=utf-8", page.innerHTML);
      setNote("HTML dosyası indirildi");
    });

    document.addEventListener("selectionchange", () => {
      if (document.activeElement === page || page.contains(window.getSelection()?.anchorNode)) updateCommandStates();
    });

    page.addEventListener("input", updateStats);
    page.addEventListener("input", () => renderComments());
    page.addEventListener("keyup", updateStats);
    page.addEventListener("mouseup", updateCommandStates);

    syncEditor = function () {
      doc.content = page.innerHTML;
      doc.meta = collectWordMeta();
    };

    setPageTheme(initialTheme, false);
    renderComments();
    updateStats();
    updateCommandStates();
  }

  if (type === "excel") {
    function normalizeWorkbook(content, meta = {}) {
      if (meta.workbook && Array.isArray(meta.workbook.sheets)) {
        return { sheets: meta.workbook.sheets.map((sheet, index) => ({
          name: sheet.name || "Sayfa " + (index + 1),
          data: normalizeSheet(sheet.data || []),
          styles: sheet.styles || {},
          hiddenRows: sheet.hiddenRows || [],
        })) };
      }
      return { sheets: [{ name: "Sayfa 1", data: normalizeSheet(content), styles: meta.cellStyles || {}, hiddenRows: [] }] };
    }

    const excelSettings = editorSettings.excel || {};
    const excelMeta = doc.meta || {};
    const excelViewMeta = excelMeta.excelView || {};
    const initialSheetZoom = String(excelViewMeta.zoom || excelSettings.zoom || "100");
    const initialHeaderStyle = excelViewMeta.headerStyle != null ? Boolean(excelViewMeta.headerStyle) : excelSettings.headerStyle !== false;
    const initialFreezeTop = excelViewMeta.freezeTop != null ? Boolean(excelViewMeta.freezeTop) : Boolean(excelSettings.freezeTop);
    const initialCompactCells = excelViewMeta.compactCells != null ? Boolean(excelViewMeta.compactCells) : Boolean(excelSettings.compactCells);
    const workbook = normalizeWorkbook(doc.content, excelMeta);
    let activeSheet = 0;
    let selected = { r: 0, c: 0 };
    mount.innerHTML = `
      <div class="excel-editor">
        <div class="formula-bar">
          <input class="addr" id="cellAddress" value="A1" readonly>
          <span class="fx-label">fx</span>
          <input class="fx-input" id="formulaInput" placeholder="Değer veya =SUM(A1:A5)">
        </div>
        <div class="sheet-shell excel-sheet-shell"><table class="sheet-grid" id="sheetGrid"></table></div>
        <div class="sheet-tabs" id="sheetTabs"></div>
      </div>`;

    const table = document.getElementById("sheetGrid");
    const sheetShell = document.querySelector(".excel-sheet-shell");
    const formulaInput = document.getElementById("formulaInput");
    const cellAddress = document.getElementById("cellAddress");
    const sheetTabs = document.getElementById("sheetTabs");
    const zoomSelect = document.getElementById("sheetZoomSelect");
    const currentSheet = () => workbook.sheets[activeSheet];
    const keyOf = (r, c) => r + "," + c;
    const sheetView = {
      zoom: initialSheetZoom,
      headerStyle: initialHeaderStyle,
      freezeTop: initialFreezeTop,
      compactCells: initialCompactCells,
    };

    function colName(index) {
      let name = "";
      for (let n = index; n >= 0; n = Math.floor(n / 26) - 1) name = String.fromCharCode(65 + (n % 26)) + name;
      return name;
    }
    function cellAddressOf(r, c) { return colName(c) + (r + 1); }
    function addressToCell(address) {
      const match = String(address).trim().toUpperCase().match(/^([A-Z]+)(\d+)$/);
      if (!match) return null;
      let col = 0;
      for (const ch of match[1]) col = col * 26 + ch.charCodeAt(0) - 64;
      return { r: Number(match[2]) - 1, c: col - 1 };
    }
    function getCellValue(sheet, r, c) { return sheet.data[r] && sheet.data[r][c] != null ? String(sheet.data[r][c]) : ""; }
    function applyHeaderStyle(sheet, onlyIfMissing = false) {
      if (!sheet || !Array.isArray(sheet.data[0])) return;
      sheet.data[0].forEach((_, c) => {
        const key = keyOf(0, c);
        const current = sheet.styles[key] || {};
        if (onlyIfMissing && (current.bold || current.color || current.backgroundColor || current.align)) return;
        sheet.styles[key] = {
          ...current,
          bold: true,
          color: "#ffffff",
          backgroundColor: "#15803d",
          align: "center",
        };
      });
    }
    function numericValue(value) {
      const number = Number(String(value).replace(",", "."));
      return Number.isNaN(number) ? 0 : number;
    }
    function rangeValues(sheet, range) {
      const parts = range.split(":").map(addressToCell);
      if (!parts[0]) return [];
      const start = parts[0], end = parts[1] || parts[0], values = [];
      for (let r = Math.min(start.r, end.r); r <= Math.max(start.r, end.r); r++)
        for (let c = Math.min(start.c, end.c); c <= Math.max(start.c, end.c); c++)
          values.push(numericValue(getCellValue(sheet, r, c)));
      return values;
    }
    function evaluateFormula(sheet, formula) {
      const body = String(formula).slice(1).trim().toUpperCase();
      const fn = body.match(/^(SUM|AVG|MIN|MAX|COUNT)\(([A-Z]+\d+(?::[A-Z]+\d+)?)\)$/);
      if (fn) {
        const values = rangeValues(sheet, fn[2]);
        if (fn[1] === "SUM") return values.reduce((a, b) => a + b, 0);
        if (fn[1] === "AVG") return values.length ? values.reduce((a, b) => a + b, 0) / values.length : 0;
        if (fn[1] === "MIN") return values.length ? Math.min(...values) : 0;
        if (fn[1] === "MAX") return values.length ? Math.max(...values) : 0;
        if (fn[1] === "COUNT") return values.filter((value) => value !== 0).length;
      }
      const replaced = body.replace(/[A-Z]+\d+/g, (ref) => {
        const cell = addressToCell(ref);
        return cell ? numericValue(getCellValue(sheet, cell.r, cell.c)) : 0;
      });
      if (/^[0-9+\-*/().\s]+$/.test(replaced)) {
        try { return Function('"use strict";return (' + replaced + ')')(); } catch {}
      }
      return "#FORMÜL";
    }
    function displayValue(sheet, r, c) {
      const raw = getCellValue(sheet, r, c);
      if (raw.startsWith("=")) return String(evaluateFormula(sheet, raw));
      const style = sheet.styles[keyOf(r, c)] || {};
      const number = Number(raw.replace(",", "."));
      if (!Number.isNaN(number)) {
        if (style.format === "currency") return number.toLocaleString("tr-TR", { style: "currency", currency: "TRY" });
        if (style.format === "percent") return (number * 100).toLocaleString("tr-TR", { maximumFractionDigits: 1 }) + "%";
        if (style.format === "number") return number.toLocaleString("tr-TR", { maximumFractionDigits: 2 });
      }
      return raw;
    }
    function applyCellStyle(input, style = {}) {
      input.style.fontWeight = style.bold ? "800" : "";
      input.style.fontStyle = style.italic ? "italic" : "";
      input.style.textDecoration = style.underline ? "underline" : "";
      input.style.color = style.color || "";
      input.style.backgroundColor = style.backgroundColor || "";
      input.style.textAlign = style.align || "";
    }
    function selectCell(r, c, focus = true) {
      const sheet = currentSheet();
      selected = { r, c };
      table.querySelectorAll("td").forEach((td) => td.classList.remove("is-selected"));
      const td = table.querySelector(`td[data-r="${r}"][data-c="${c}"]`);
      const input = td && td.querySelector("input");
      if (td) td.classList.add("is-selected");
      cellAddress.value = cellAddressOf(r, c);
      formulaInput.value = getCellValue(sheet, r, c);
      statusLeft.textContent = sheet.name + " · " + cellAddressOf(r, c);
      if (focus && input) input.focus();
    }
    function updateSheetStatus() {
      const sheet = currentSheet();
      let sum = 0;
      for (const row of sheet.data) for (const cell of row) {
        const number = Number(String(cell).replace(",", "."));
        if (!Number.isNaN(number)) sum += number;
      }
      statusMiddle.textContent = sheet.name + " · " + sheet.data.length + " satır";
      statusRight.textContent = "Toplam: " + sum.toLocaleString("tr-TR", { maximumFractionDigits: 2 });
    }
    if (sheetView.headerStyle) workbook.sheets.forEach((sheet) => applyHeaderStyle(sheet, true));
    sheetShell.classList.toggle("freeze-top", sheetView.freezeTop);
    table.classList.toggle("compact-cells", sheetView.compactCells);
    zoomSelect.value = sheetView.zoom;
    table.style.zoom = String(Number(sheetView.zoom) / 100);
    if (pluginMode === "none") {
      document.querySelectorAll('[data-sheet-action="download-json"], [data-sheet-action="chart-summary"]').forEach((node) => setNodeVisibility(node, false));
    }

    function renderSheetTabs() {
      sheetTabs.innerHTML = "";
      workbook.sheets.forEach((sheet, index) => {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "sheet-tab" + (index === activeSheet ? " is-active" : "");
        button.textContent = sheet.name;
        button.addEventListener("click", () => { activeSheet = index; selected = { r: 0, c: 0 }; renderSheet(); });
        sheetTabs.appendChild(button);
      });
    }
    function renderSheet() {
      const sheet = currentSheet();
      const cols = Math.max(1, ...sheet.data.map((row) => row.length));
      table.innerHTML = "";
      const header = document.createElement("tr");
      header.appendChild(document.createElement("th"));
      for (let c = 0; c < cols; c++) {
        const th = document.createElement("th");
        th.textContent = colName(c);
        header.appendChild(th);
      }
      table.appendChild(header);
      sheet.data.forEach((row, r) => {
        if (sheet.hiddenRows.includes(r)) return;
        while (row.length < cols) row.push("");
        const tr = document.createElement("tr");
        const rowHead = document.createElement("th");
        rowHead.textContent = String(r + 1);
        tr.appendChild(rowHead);
        row.forEach((cell, c) => {
          const td = document.createElement("td");
          td.dataset.r = r; td.dataset.c = c;
          const input = document.createElement("input");
          input.value = displayValue(sheet, r, c);
          applyCellStyle(input, sheet.styles[keyOf(r, c)]);
          input.addEventListener("focus", () => { input.value = getCellValue(sheet, r, c); selectCell(r, c, false); });
          input.addEventListener("input", () => { sheet.data[r][c] = input.value; formulaInput.value = input.value; updateSheetStatus(); });
          input.addEventListener("blur", () => { input.value = displayValue(sheet, r, c); });
          td.appendChild(input);
          tr.appendChild(td);
        });
        table.appendChild(tr);
      });
      renderSheetTabs();
      updateSheetStatus();
      selectCell(Math.min(selected.r, sheet.data.length - 1), Math.min(selected.c, cols - 1), false);
    }
    function setSelectedStyle(prop, value) {
      const sheet = currentSheet();
      const style = sheet.styles[keyOf(selected.r, selected.c)] || (sheet.styles[keyOf(selected.r, selected.c)] = {});
      if (typeof value === "boolean") style[prop] = !style[prop];
      else style[prop] = value;
      renderSheet();
      setNote("Hücre biçimi uygulandı");
    }
    function presetRows(kind) {
      const presets = {
        budget: [["Kategori","Ocak","Şubat","Mart","Nisan","Toplam"],["Gelir","35000","35000","36000","36000","=SUM(B2:E2)"],["Kira","12000","12000","12000","12000","=SUM(B3:E3)"],["Market","6000","6200","5800","6400","=SUM(B4:E4)"],["Ulaşım","1800","1700","1900","1600","=SUM(B5:E5)"],["Net","=B2-B3-B4-B5","=C2-C3-C4-C5","=D2-D3-D4-D5","=E2-E3-E4-E5",""]],
        inventory: [["SKU","Ürün","Kategori","Stok","Birim Fiyat","Değer"],["MGM-001","Defter","Kırtasiye","42","85","=D2*E2"],["MGM-014","Kalem Seti","Kırtasiye","120","32","=D3*E3"],["MGM-032","Sunum Kumandası","Elektronik","8","650","=D4*E4"]],
        project: [["Görev","Sorumlu","Durum","Öncelik","Başlangıç","Bitiş"],["Araştırma","Ayşe","Bitti","Yüksek","01.05","03.05"],["Tasarım","Mehmet","Devam","Yüksek","04.05","08.05"],["Test","Zeynep","Planlandı","Orta","09.05","11.05"]],
        calendar: [["Saat","Pazartesi","Salı","Çarşamba","Perşembe","Cuma"],["09:00","Planlama","","Rapor","","Demo"],["11:00","","Ders","","Toplantı",""],["14:00","Odak","Odak","Odak","Odak","Kapanış"]],
        invoice: [["Açıklama","Adet","Birim Fiyat","KDV","Toplam"],["Hizmet 1","1","2500","0.20","=B2*C2*(1+D2)"],["Hizmet 2","3","750","0.20","=B3*C3*(1+D3)"],["Genel Toplam","","","","=SUM(E2:E3)"]],
      };
      return presets[kind] || emptySheet();
    }

    document.querySelectorAll("[data-sheet-action]").forEach((button) => button.addEventListener("click", () => {
      const sheet = currentSheet();
      const action = button.dataset.sheetAction;
      const cols = Math.max(1, ...sheet.data.map((row) => row.length));
      if (action === "row-add") sheet.data.splice(selected.r + 1, 0, Array.from({ length: cols }, () => ""));
      if (action === "row-delete" && sheet.data.length > 1) sheet.data.splice(selected.r, 1);
      if (action === "col-add") sheet.data.forEach((row) => row.splice(selected.c + 1, 0, ""));
      if (action === "col-delete" && cols > 1) sheet.data.forEach((row) => row.splice(selected.c, 1));
      if (action === "clear-cell") sheet.data[selected.r][selected.c] = "";
      if (action === "clear-sheet") sheet.data.forEach((row) => row.fill(""));
      if (action === "blank-workbook") {
        if (!confirm("Çalışma kitabı boş bir dosya olarak sıfırlansın mı?")) return;
        const nextSheet = { name: "Sayfa 1", data: emptySheet(), styles: {}, hiddenRows: [] };
        if (sheetView.headerStyle) applyHeaderStyle(nextSheet, true);
        workbook.sheets.splice(0, workbook.sheets.length, nextSheet);
        activeSheet = 0;
        selected = { r: 0, c: 0 };
      }
      if (action === "apply-preset") {
        const kind = document.getElementById("tablePresetSelect").value;
        if (kind) {
          sheet.data = normalizeSheet(presetRows(kind));
          sheet.styles = {};
          sheet.hiddenRows = [];
          if (sheetView.headerStyle) applyHeaderStyle(sheet);
          selected = { r: 0, c: 0 };
        }
      }
      if (action === "new-sheet") {
        const nextSheet = { name: "Sayfa " + (workbook.sheets.length + 1), data: emptySheet(), styles: {}, hiddenRows: [] };
        if (sheetView.headerStyle) applyHeaderStyle(nextSheet, true);
        workbook.sheets.push(nextSheet);
        activeSheet = workbook.sheets.length - 1;
      }
      if (action === "duplicate-sheet") { workbook.sheets.splice(activeSheet + 1, 0, JSON.parse(JSON.stringify({ ...sheet, name: sheet.name + " Kopya" }))); activeSheet += 1; }
      if (action === "rename-sheet") { const next = prompt("Sayfa adı:", sheet.name); if (next) sheet.name = next; }
      if (action === "sort-asc" || action === "sort-desc") {
        const header = sheet.data[0];
        const rows = sheet.data.slice(1).sort((a, b) => String(a[selected.c] || "").localeCompare(String(b[selected.c] || ""), "tr"));
        if (action === "sort-desc") rows.reverse();
        sheet.data = [header, ...rows];
      }
      if (action === "filter-filled") sheet.hiddenRows = sheet.data.map((row, index) => (index > 0 && !row[selected.c] ? index : -1)).filter((index) => index >= 0);
      if (action === "show-all") sheet.hiddenRows = [];
      if (action === "download-csv") {
        const csv = sheet.data.map((row) => row.map((cell) => `"${String(cell).replaceAll('"', '""')}"`).join(",")).join("\n");
        downloadText((sheet.name || "mantle-sheet") + ".csv", "text/csv;charset=utf-8", csv);
      }
      if (action === "download-json") {
        downloadText((sheet.name || "mantle-sheet") + ".json", "application/json;charset=utf-8", JSON.stringify(sheet.data, null, 2));
      }
      if (action === "format-table") {
        sheetView.headerStyle = true;
        applyHeaderStyle(sheet);
      }
      if (action === "freeze-top-row") {
        sheetShell.classList.toggle("freeze-top");
        sheetView.freezeTop = sheetShell.classList.contains("freeze-top");
      }
      if (action === "auto-fit") {
        table.classList.toggle("compact-cells");
        sheetView.compactCells = table.classList.contains("compact-cells");
      }
      if (action === "chart-summary") {
        let total = 0;
        let count = 0;
        for (const row of sheet.data) for (const cell of row) {
          const number = Number(String(cell).replace(",", "."));
          if (!Number.isNaN(number)) { total += number; count++; }
        }
        const summarySheet = {
          name: "Özet",
          data: normalizeSheet([["Metrik", "Değer"], ["Sayfa", sheet.name], ["Sayısal hücre", String(count)], ["Toplam", String(total)], ["Ortalama", count ? String(total / count) : "0"]]),
          styles: {},
          hiddenRows: [],
        };
        if (sheetView.headerStyle) applyHeaderStyle(summarySheet, true);
        workbook.sheets.push(summarySheet);
        activeSheet = workbook.sheets.length - 1;
        selected = { r: 0, c: 0 };
      }
      renderSheet();
      setNote("Tablo güncellendi");
    }));

    document.querySelectorAll("[data-cell-style]").forEach((button) => button.addEventListener("click", () => setSelectedStyle(button.dataset.cellStyle, true)));
    document.querySelectorAll("[data-cell-color]").forEach((input) => input.addEventListener("input", () => setSelectedStyle(input.dataset.cellColor, input.value)));
    document.querySelectorAll("[data-cell-align]").forEach((button) => button.addEventListener("click", () => setSelectedStyle("align", button.dataset.cellAlign)));
    document.getElementById("numberFormatSelect").addEventListener("change", (event) => setSelectedStyle("format", event.target.value));
    formulaInput.addEventListener("input", () => {
      const sheet = currentSheet();
      sheet.data[selected.r][selected.c] = formulaInput.value;
      const td = table.querySelector(`td[data-r="${selected.r}"][data-c="${selected.c}"]`);
      const input = td && td.querySelector("input");
      if (input) input.value = formulaInput.value;
      updateSheetStatus();
    });
    formulaInput.addEventListener("change", renderSheet);
    document.querySelectorAll("[data-formula-action]").forEach((button) => button.addEventListener("click", () => {
      const sheet = currentSheet();
      const fn = button.dataset.formulaAction;
      const start = cellAddressOf(1, selected.c);
      const end = cellAddressOf(Math.max(1, selected.r - 1), selected.c);
      sheet.data[selected.r][selected.c] = `=${fn}(${start}:${end})`;
      renderSheet();
      setNote(fn + " formülü eklendi");
    }));
    document.getElementById("sheetZoomSelect").addEventListener("change", (event) => {
      sheetView.zoom = event.target.value;
      table.style.zoom = String(Number(event.target.value) / 100);
      setNote("Yakınlaştırma: %" + event.target.value);
    });

    syncEditor = function () {
      doc.content = workbook.sheets[0] ? workbook.sheets[0].data : currentSheet().data;
      doc.meta = {
        sourceTemplate: excelMeta.sourceTemplate || "",
        workbook,
        excelView: {
          zoom: sheetView.zoom,
          headerStyle: sheetView.headerStyle,
          freezeTop: sheetShell.classList.contains("freeze-top"),
          compactCells: table.classList.contains("compact-cells"),
        },
      };
    };
    renderSheet();
  }

  if (false && type === "excel") {
    const sheet = normalizeSheet(doc.content);
    mount.innerHTML = `<div class="sheet-shell"><table class="sheet-grid" id="sheetGrid"></table></div>`;
    const table = document.getElementById("sheetGrid");

    function colName(index) {
      let name = "";
      for (let n = index; n >= 0; n = Math.floor(n / 26) - 1) {
        name = String.fromCharCode(65 + (n % 26)) + name;
      }
      return name;
    }

    function updateSum() {
      let sum = 0;
      for (const row of sheet) {
        for (const cell of row) {
          const number = Number(String(cell).replace(",", "."));
          if (!Number.isNaN(number)) sum += number;
        }
      }
      statusRight.textContent = "Toplam: " + sum.toLocaleString("tr-TR", { maximumFractionDigits: 2 });
    }

    function renderSheet() {
      const cols = Math.max(1, ...sheet.map((row) => row.length));
      table.innerHTML = "";
      const header = document.createElement("tr");
      header.appendChild(document.createElement("th"));
      for (let c = 0; c < cols; c++) {
        const th = document.createElement("th");
        th.textContent = colName(c);
        header.appendChild(th);
      }
      table.appendChild(header);

      sheet.forEach((row, r) => {
        while (row.length < cols) row.push("");
        const tr = document.createElement("tr");
        const rowHead = document.createElement("th");
        rowHead.textContent = String(r + 1);
        tr.appendChild(rowHead);
        row.forEach((cell, c) => {
          const td = document.createElement("td");
          const input = document.createElement("input");
          input.value = cell;
          input.addEventListener("focus", () => {
            statusLeft.textContent = colName(c) + (r + 1);
          });
          input.addEventListener("input", () => {
            sheet[r][c] = input.value;
            updateSum();
          });
          td.appendChild(input);
          tr.appendChild(td);
        });
        table.appendChild(tr);
      });
      updateSum();
    }

    document.querySelectorAll("[data-sheet-action]").forEach((button) => {
      button.addEventListener("click", () => {
        const action = button.dataset.sheetAction;
        if (action === "row") sheet.push(Array.from({ length: sheet[0].length }, () => ""));
        if (action === "col") sheet.forEach((row) => row.push(""));
        if (action === "clear") sheet.forEach((row) => row.fill(""));
        renderSheet();
        setNote("Tablo güncellendi");
      });
    });

    syncEditor = function () {
      doc.content = sheet;
    };
    renderSheet();
  }

  if (type === "powerpoint") {
    const pptSettings = editorSettings.powerpoint || {};
    const pptMeta = doc.meta || {};
    const startedFromPlainTemplate = Array.isArray(doc.content) && doc.content.some((slide) => Array.isArray(slide));
    const allowedThemes = ["mantle", "paper", "midnight", "ocean", "forest", "studio", "citrus", "mono"];
    const allowedLayouts = ["title-body", "title-slide", "title-only", "two-column", "comparison", "section-header", "big-number", "process", "timeline", "chart", "quote", "image-left"];
    const initialPreset = pptMeta.preset || "";
    const initialDeckTheme = allowedThemes.includes(pptMeta.theme) ? pptMeta.theme : (pptSettings.defaultTheme || "mantle");
    const initialDeckVariant = pptMeta.variant || pptSettings.defaultVariant || "default";
    const initialNotesOpen = pptMeta.showNotes != null ? Boolean(pptMeta.showNotes) : pptSettings.showNotes !== false;
    const initialIdeasOpen = pptMeta.showIdeas != null ? Boolean(pptMeta.showIdeas) : pptSettings.showIdeas !== false;
    const slides = normalizeSlides(doc.content).map((slide) => ({
      title: slide.title || "",
      body: slide.body || "",
      notes: slide.notes || "",
      layout: allowedLayouts.includes(slide.layout) ? slide.layout : "title-body",
      theme: allowedThemes.includes(slide.theme) ? slide.theme : initialDeckTheme,
      variant: slide.variant || initialDeckVariant,
      bg: slide.bg || pptMeta.bg || "",
      accent: slide.accent || pptMeta.accent || "#ffd16f",
      transition: slide.transition || pptMeta.transition || "none",
      duration: slide.duration || "0.8",
      elements: Array.isArray(slide.elements) ? slide.elements : [],
    }));
    let active = 0;
    let deckRatio = pptMeta.ratio || pptSettings.ratio || "16-9";
    mount.innerHTML = `
      <div class="slide-editor deck-editor" id="deckEditor">
        <aside class="slide-list" id="slideList"></aside>
        <section class="deck-workspace">
          <div class="slide-stage deck-stage">
            <div class="slide-canvas" id="slideCanvas">
              <input id="slideTitle" class="slide-title-input" placeholder="Slayt başlığı">
              <textarea id="slideBody" class="slide-body-input" placeholder="Slayt içeriği"></textarea>
              <div class="slide-elements" id="slideElements"></div>
              <div class="slide-footer" id="slideFooter"></div>
            </div>
          </div>
          <textarea id="speakerNotes" class="speaker-notes" placeholder="Konuşmacı notları"></textarea>
          <div class="slide-meta-strip" id="slideMetaStrip"></div>
          <div class="element-toolbar is-disabled" id="elementToolbar">
            <span id="elementToolbarLabel">Öğe seçilmedi</span>
            <button type="button" class="tool-btn" id="elementEditBtn">Düzenle</button>
            <button type="button" class="tool-btn" id="elementDuplicateBtn">Çoğalt</button>
            <button type="button" class="tool-btn" id="elementForwardBtn">Öne Al</button>
            <button type="button" class="tool-btn" id="elementBackwardBtn">Arkaya Al</button>
            <button type="button" class="tool-btn" id="elementDeleteBtn">Sil</button>
          </div>
        </section>
        <aside class="design-ideas" id="designIdeas" aria-label="Tasarım fikirleri"></aside>
      </div>`;

    const deckEditor = document.getElementById("deckEditor");
    const list = document.getElementById("slideList");
    const slideTitle = document.getElementById("slideTitle");
    const slideBody = document.getElementById("slideBody");
    const slideCanvas = document.getElementById("slideCanvas");
    const slideElements = document.getElementById("slideElements");
    const slideFooter = document.getElementById("slideFooter");
    const slideMetaStrip = document.getElementById("slideMetaStrip");
    const elementToolbar = document.getElementById("elementToolbar");
    const elementToolbarLabel = document.getElementById("elementToolbarLabel");
    const designIdeas = document.getElementById("designIdeas");
    const speakerNotes = document.getElementById("speakerNotes");
    const layoutSelect = document.getElementById("slideLayoutSelect");
    const themeSelect = document.getElementById("slideThemeSelect");
    const variantSelect = document.getElementById("slideVariantSelect");
    const bgColor = document.getElementById("slideBgColor");
    const accentColor = document.getElementById("slideAccentColor");
    const presetSelect = document.getElementById("slidePresetSelect");
    const transitionSelect = document.getElementById("slideTransitionSelect");
    const durationInput = document.getElementById("slideDurationInput");
    const ratioSelect = document.getElementById("slideRatioSelect");
    const notesToggle = document.getElementById("notesToggle");
    const ideasToggle = document.getElementById("ideasToggle");
    const notesLabel = notesToggle.closest("label");
    const ideasLabel = ideasToggle.closest("label");
    let selectedElementId = "";

    notesToggle.checked = initialNotesOpen;
    ideasToggle.checked = initialIdeasOpen;
    presetSelect.value = initialPreset;

    function applyDeckPluginMode() {
      const showDeckTools = pluginMode !== "none";
      setNodeVisibility(document.querySelector('[data-slide-action="speaker-notes"]'), showDeckTools);
      setNodeVisibility(document.querySelector('[data-slide-action="design-idea"]'), showDeckTools);
      setNodeVisibility(notesLabel, showDeckTools);
      setNodeVisibility(ideasLabel, showDeckTools);
      if (!showDeckTools) {
        notesToggle.checked = false;
        ideasToggle.checked = false;
      }
    }
    applyDeckPluginMode();

    const presetLooks = {
      pitch: { theme: "mantle", variant: "bold", bg: "#ef4d25", accent: "#ffd16f", layouts: ["title-slide", "section-header", "two-column", "chart", "comparison", "big-number"], transition: "push" },
      research: { theme: "paper", variant: "clean", bg: "#f7efe5", accent: "#2f6f8f", layouts: ["title-slide", "title-body", "process", "chart", "quote"], transition: "fade" },
      portfolio: { theme: "studio", variant: "editorial", bg: "#2a1d31", accent: "#f0b45d", layouts: ["title-slide", "image-left", "comparison", "quote", "title-only"], transition: "zoom" },
      sales: { theme: "citrus", variant: "bold", bg: "#ff7a30", accent: "#143d2f", layouts: ["title-slide", "process", "two-column", "chart", "big-number"], transition: "wipe" },
      daily: { theme: "ocean", variant: "clean", bg: "#176c8d", accent: "#ffe16a", layouts: ["title-slide", "timeline", "big-number", "process", "quote"], transition: "push" },
    };

    function buildSlide(title, body, options = {}) {
      return {
        title,
        body,
        notes: options.notes || "",
        layout: options.layout || "title-body",
        theme: options.theme || "mantle",
        variant: options.variant || "default",
        bg: options.bg || "",
        accent: options.accent || "#ffd16f",
        transition: options.transition || "fade",
        duration: options.duration || "0.8",
        elements: options.elements || [],
      };
    }

    function inferPreset(title) {
      const value = String(title || "").toLocaleLowerCase("tr-TR");
      if (value.includes("pitch") || value.includes("startup")) return "pitch";
      if (value.includes("araştırma") || value.includes("proje")) return "research";
      if (value.includes("portfolyo")) return "portfolio";
      if (value.includes("satış")) return "sales";
      if (value.includes("akış") || value.includes("günlük")) return "daily";
      return "";
    }

    const fallbackPreset = initialPreset || inferPreset(pptMeta.sourceTemplate || doc.title);
    if (fallbackPreset && !presetSelect.value) presetSelect.value = fallbackPreset;

    function presetDeck(kind) {
      const look = presetLooks[kind] || presetLooks.pitch;
      const data = {
        pitch: [
          ["Mantle Pitch", "Tek cümlelik güçlü değer önerisi.", "Yatırımcıya ilk 15 saniyede neyi çözdüğünü söyle."],
          ["Problem", "Kimin hangi can yakıcı ihtiyacını çözüyoruz?\nMevcut çözümler neden yetersiz?"],
          ["Çözüm", "Ürünün ana faydası\nNasıl çalışır?\nNeden şimdi?"],
          ["Pazar", "Hedef segment\nPazar büyüklüğü\nBüyüme fırsatı"],
          ["Model", "Gelir modeli\nFiyatlama\nBüyüme kanalları"],
          ["İstek", "Yatırım, ortaklık veya sonraki adım."],
        ],
        research: [
          ["Araştırma Başlığı", "Hazırlayan · Tarih", "Kapsamı ve araştırma sorusunu netleştir."],
          ["Amaç", "Araştırma sorusu\nHipotez\nKapsam"],
          ["Yöntem", "Veri kaynakları\nÖrneklem\nAnaliz yaklaşımı"],
          ["Bulgular", "Öne çıkan üç gözlem\nKanıt ve kısa yorum"],
          ["Sonuç", "Yorum\nSınırlılıklar\nÖneriler"],
        ],
        portfolio: [
          ["Portfolyo", "Ad Soyad · Uzmanlık alanı", "Kişisel açılış ve ton."],
          ["Hakkımda", "Kısa biyografi\nÇalışma yaklaşımı\nGüçlü yönler"],
          ["Seçili İş 1", "Problem\nSüreç\nSonuç"],
          ["Seçili İş 2", "Görsel hikaye\nKazanım\nRolünüz"],
          ["İletişim", "E-posta · Web · Sosyal bağlantılar"],
        ],
        sales: [
          ["Satış Süreci", "Keşiften kapanışa kadar müşteri yolculuğu."],
          ["1. Keşif", "Potansiyel müşteriler\nKanallar\nÖnceliklendirme"],
          ["2. İlk Temas", "İlk mesaj\nTakip\nRandevu alma"],
          ["3. Sunum", "Değer önerisi\nKanıtlar\nFarklılaşma"],
          ["4. Kapanış", "Teklif\nPazarlık\nİmza"],
        ],
        daily: [
          ["Günlük Akışım", "Ad Soyad · Tarih"],
          ["06:30", "Uyanış, su ve kısa planlama."],
          ["09:00", "Derin çalışma bloğu."],
          ["14:00", "Toplantılar ve takip işleri."],
          ["22:00", "Günü kapat ve yarını hazırla."],
        ],
      }[kind] || [];
      return data.map((row, index) => buildSlide(row[0], row[1], {
        notes: row[2] || "",
        layout: look.layouts[index % look.layouts.length],
        theme: look.theme,
        variant: look.variant,
        bg: look.bg,
        accent: look.accent,
        transition: look.transition,
        elements: suggestedElements(look.layouts[index % look.layouts.length], kind, index),
      }));
    }

    function decorateSlidesForPreset(kind) {
      const look = presetLooks[kind];
      if (!look) return;
      slides.forEach((slide, index) => {
        slide.theme = look.theme;
        slide.variant = look.variant;
        slide.bg = slide.bg || look.bg;
        slide.accent = slide.accent || look.accent;
        slide.transition = slide.transition === "none" ? look.transition : slide.transition;
        slide.layout = look.layouts[index % look.layouts.length] || slide.layout;
        if (!slide.elements.length) slide.elements = suggestedElements(slide.layout, kind, index);
      });
    }

    function currentSlide() { return slides[active]; }

    function suggestedElements(layout, kind = fallbackPreset || inferPreset(doc.title), index = active) {
      const common = {
        "title-slide": [{ type: "shape", kind: "accent-line" }, { type: "shape", kind: "shape-circle" }],
        "title-body": [{ type: "shape", kind: "shape-card" }],
        "two-column": [{ type: "shape", kind: "shape-card" }],
        comparison: [{ type: "shape", kind: "shape-pill" }, { type: "shape", kind: "shape-pill-alt" }],
        "section-header": [{ type: "shape", kind: "accent-line" }],
        "big-number": [{ type: "text", kind: "big-stat", text: String(index + 1).padStart(2, "0") }],
        process: [{ type: "smartart", kind: "smartart-process" }],
        chart: [{ type: "chart", kind: "chart-bars" }],
        quote: [{ type: "shape", kind: "quote-mark" }],
        "image-left": [{ type: "shape", kind: "image-placeholder" }],
        timeline: [{ type: "smartart", kind: "timeline" }],
      };
      const result = common[layout] ? JSON.parse(JSON.stringify(common[layout])) : [];
      if (kind === "portfolio" && layout === "image-left") result.push({ type: "shape", kind: "photo-frame" });
      if (kind === "research" && layout === "chart") result.push({ type: "chart", kind: "chart-donut" });
      return result;
    }

    const hasDeckLookFromMeta = Boolean(pptMeta.theme || pptMeta.variant || pptMeta.preset || pptMeta.bg || pptMeta.accent);
    if (!fallbackPreset && !hasDeckLookFromMeta) {
      slides.forEach((slide, index) => {
        slide.theme = initialDeckTheme;
        slide.variant = initialDeckVariant;
        if (!slide.elements.length) slide.elements = suggestedElements(slide.layout, "", index);
      });
    }

    function elementDefaults(kind) {
      const defaults = {
        "shape-card": { x: 66, y: 62, w: 24, h: 20 },
        "shape-circle": { x: 77, y: 15, w: 13, h: 20 },
        "accent-line": { x: 8, y: 80, w: 34, h: 2 },
        "shape-pill": { x: 9, y: 66, w: 30, h: 18 },
        "shape-pill-alt": { x: 61, y: 66, w: 30, h: 18 },
        "shape-arrow": { x: 68, y: 58, w: 24, h: 12 },
        "quote-mark": { x: 77, y: 5, w: 16, h: 26 },
        "big-stat": { x: 7, y: 18, w: 28, h: 28 },
        "image-placeholder": { x: 7, y: 12, w: 34, h: 72 },
        "photo-frame": { x: 7, y: 12, w: 34, h: 72 },
        "chart-bars": { x: 60, y: 58, w: 32, h: 34 },
        "chart-donut": { x: 70, y: 56, w: 20, h: 30 },
        "smartart-process": { x: 8, y: 74, w: 84, h: 14 },
        "timeline": { x: 8, y: 72, w: 84, h: 16 },
        "slide-table": { x: 57, y: 58, w: 36, h: 28 },
        "text-box": { x: 64, y: 18, w: 28, h: 18 },
        "slide-image": { x: 61, y: 55, w: 30, h: 30 },
      };
      return defaults[kind] || { x: 66, y: 62, w: 24, h: 20 };
    }

    function hydrateElement(element, index = 0) {
      if (!element.id) element.id = "el_" + Date.now().toString(36) + "_" + Math.random().toString(36).slice(2, 6);
      const defaults = elementDefaults(element.kind);
      ["x", "y", "w", "h"].forEach((key) => {
        if (!Number.isFinite(Number(element[key]))) element[key] = defaults[key];
        element[key] = Number(element[key]);
      });
      if (!Number.isFinite(Number(element.z))) element.z = index + 2;
      element.z = Number(element.z);
      return element;
    }

    function applyElementPosition(node, element) {
      node.style.left = element.x + "%";
      node.style.top = element.y + "%";
      node.style.width = element.w + "%";
      node.style.height = element.h + "%";
      node.style.right = "auto";
      node.style.bottom = "auto";
      node.style.zIndex = String(element.z || 2);
    }

    function selectedElement() {
      return currentSlide().elements.find((element) => element.id === selectedElementId) || null;
    }

    function markSelectedElement() {
      slideElements.querySelectorAll(".slide-element").forEach((node) => {
        node.classList.toggle("is-selected", node.dataset.elementId === selectedElementId);
      });
      updateElementToolbar();
    }

    function selectElement(id) {
      selectedElementId = id || "";
      markSelectedElement();
    }

    function updateElementToolbar() {
      const element = selectedElement();
      elementToolbar.classList.toggle("is-disabled", !element);
      elementToolbar.querySelectorAll("button").forEach((button) => { button.disabled = !element; });
      elementToolbarLabel.textContent = element ? "Seçili: " + elementLabel(element) : "Öğe seçilmedi";
    }

    function elementLabel(element) {
      const labels = {
        "shape-card": "Kart",
        "shape-circle": "Daire",
        "shape-arrow": "Ok",
        "accent-line": "Çizgi",
        "chart-bars": "Sütun Grafik",
        "chart-donut": "Halka Grafik",
        "smartart-process": "SmartArt",
        timeline: "Zaman Çizgisi",
        "slide-table": "Tablo",
        "text-box": "Metin Kutusu",
        "slide-image": "Resim",
      };
      return labels[element.kind] || "Şekil";
    }

    function elementStyle(element) {
      hydrateElement(element);
      const fill = element.fill ? `;--shape-fill:${element.fill}` : "";
      const line = element.line ? `;--shape-line:${element.line}` : "";
      return `left:${element.x}%;top:${element.y}%;width:${element.w}%;height:${element.h}%;right:auto;bottom:auto;z-index:${element.z || 2}${fill}${line}`;
    }

    function cloneElement(element) {
      const next = JSON.parse(JSON.stringify(element));
      next.id = "";
      next.x = Math.min(96 - next.w, next.x + 4);
      next.y = Math.min(96 - next.h, next.y + 4);
      next.z = Math.max(...currentSlide().elements.map((item) => Number(item.z) || 2), 2) + 1;
      return hydrateElement(next, currentSlide().elements.length);
    }

    function commit() {
      const slide = currentSlide();
      slide.title = slideTitle.value;
      slide.body = slideBody.value;
      slide.notes = speakerNotes.value;
      slide.layout = layoutSelect.value;
      slide.theme = themeSelect.value;
      slide.variant = variantSelect.value;
      slide.bg = bgColor.value;
      slide.accent = accentColor.value;
      slide.transition = transitionSelect.value;
      slide.duration = durationInput.value || "0.8";
    }

    function renderElementContent(node, element) {
      if (element.type === "text") {
        node.textContent = element.text || "Metin";
        return;
      }
      if (element.kind === "chart-bars") {
        node.innerHTML = "<span style=\"height:58%\"></span><span style=\"height:82%\"></span><span style=\"height:44%\"></span><span style=\"height:70%\"></span>";
      } else if (element.kind === "chart-donut") {
        node.innerHTML = `<strong>${escape(element.text || "68%")}</strong>`;
      } else if (element.kind === "smartart-process") {
        node.innerHTML = "<span>Keşfet</span><span>Tasarla</span><span>Sun</span>";
      } else if (element.kind === "timeline") {
        node.innerHTML = "<span>Başlangıç</span><span>Gelişim</span><span>Sonuç</span>";
      } else if (element.kind === "slide-table") {
        node.innerHTML = "<table><tr><th>Konu</th><th>Durum</th></tr><tr><td>Hazırlık</td><td>Tamam</td></tr><tr><td>Sunum</td><td>Devam</td></tr></table>";
      } else if (element.kind === "text-box") {
        node.textContent = element.text || "Ek metin kutusu";
      } else if (element.text) {
        node.innerHTML = `<span class="shape-label">${escape(element.text)}</span>`;
      }
    }

    function wireElementDrag(node, element) {
      let drag = null;
      node.addEventListener("pointerdown", (event) => {
        event.preventDefault();
        event.stopPropagation();
        selectElement(element.id);
        const rect = slideCanvas.getBoundingClientRect();
        const mode = event.target.closest(".element-resize-handle") ? "resize" : "move";
        drag = {
          mode,
          rect,
          startX: event.clientX,
          startY: event.clientY,
          x: element.x,
          y: element.y,
          w: element.w,
          h: element.h,
        };
        node.setPointerCapture(event.pointerId);
      });
      node.addEventListener("pointermove", (event) => {
        if (!drag) return;
        const dx = ((event.clientX - drag.startX) / drag.rect.width) * 100;
        const dy = ((event.clientY - drag.startY) / drag.rect.height) * 100;
        if (drag.mode === "resize") {
          element.w = Math.max(4, Math.min(92 - element.x, drag.w + dx));
          element.h = Math.max(3, Math.min(92 - element.y, drag.h + dy));
        } else {
          element.x = Math.max(0, Math.min(100 - element.w, drag.x + dx));
          element.y = Math.max(0, Math.min(100 - element.h, drag.y + dy));
        }
        applyElementPosition(node, element);
        setNote("Öğe taşındı");
      });
      const endDrag = (event) => {
        if (!drag) return;
        drag = null;
        try { node.releasePointerCapture(event.pointerId); } catch {}
        renderList();
      };
      node.addEventListener("pointerup", endDrag);
      node.addEventListener("pointercancel", endDrag);
      node.addEventListener("dblclick", (event) => {
        event.stopPropagation();
        editSelectedElement();
      });
    }

    function renderElements() {
      const slide = currentSlide();
      slideElements.innerHTML = "";
      slide.elements.forEach((element, index) => {
        hydrateElement(element, index);
        const node = document.createElement(element.type === "image" ? "img" : "div");
        node.className = "slide-element " + (element.kind || "");
        node.dataset.elementId = element.id;
        node.dataset.elementIndex = String(index);
        node.title = elementLabel(element) + " - sürükle, çift tıkla düzenle";
        applyElementPosition(node, element);
        if (element.type === "image") {
          node.src = element.src;
          node.alt = "";
        } else {
          renderElementContent(node, element);
          node.insertAdjacentHTML("beforeend", '<span class="element-resize-handle" aria-hidden="true"></span>');
        }
        wireElementDrag(node, element);
        slideElements.appendChild(node);
      });
      if (selectedElementId && !selectedElement()) selectedElementId = "";
      markSelectedElement();
    }

    function pushSlideElement(element) {
      const slide = currentSlide();
      hydrateElement(element, slide.elements.length);
      element.z = Math.max(...slide.elements.map((item) => Number(item.z) || 2), 2) + 1;
      slide.elements.push(element);
      selectedElementId = element.id;
      load(active);
    }

    function editSelectedElement() {
      const element = selectedElement();
      if (!element) return;
      if (element.type === "image") {
        const src = prompt("Resim URL adresi:", element.src || "https://");
        if (src !== null) element.src = src;
      } else {
        const current = element.text || (element.kind === "chart-donut" ? "68%" : "");
        const text = prompt("Öğe metni:", current);
        if (text !== null) element.text = text.trim();
      }
      renderElements();
      renderList();
      setNote("Öğe düzenlendi");
    }

    function deleteSelectedElement() {
      const slide = currentSlide();
      const index = slide.elements.findIndex((element) => element.id === selectedElementId);
      if (index < 0) return;
      slide.elements.splice(index, 1);
      selectedElementId = "";
      renderElements();
      renderList();
      setNote("Öğe silindi");
    }

    function duplicateSelectedElement() {
      const element = selectedElement();
      if (!element) return;
      const next = cloneElement(element);
      currentSlide().elements.push(next);
      selectedElementId = next.id;
      renderElements();
      renderList();
      setNote("Öğe çoğaltıldı");
    }

    function moveSelectedElementLayer(direction) {
      const element = selectedElement();
      if (!element) return;
      if (direction > 0) element.z = Math.max(...currentSlide().elements.map((item) => Number(item.z) || 2), 2) + 1;
      else element.z = Math.max(1, Math.min(...currentSlide().elements.map((item) => Number(item.z) || 2)) - 1);
      renderElements();
      setNote(direction > 0 ? "Öğe öne alındı" : "Öğe arkaya alındı");
    }

    function applySlideLook() {
      const slide = currentSlide();
      slideCanvas.className = "slide-canvas deck-theme-" + slide.theme + " deck-variant-" + (slide.variant || "default") + " deck-layout-" + slide.layout + " transition-" + (slide.transition || "none");
      slideCanvas.style.setProperty("--slide-bg", slide.bg || "#ef4d25");
      slideCanvas.style.setProperty("--slide-accent", slide.accent || "#ffd16f");
      deckEditor.classList.toggle("ratio-4-3", deckRatio === "4-3");
      deckEditor.classList.toggle("hide-notes", !notesToggle.checked);
      deckEditor.classList.toggle("hide-ideas", !ideasToggle.checked);
      slideFooter.textContent = `${active + 1} / ${slides.length} · ${slide.transition || "geçiş yok"}`;
      renderElements();
      renderIdeas();
    }

    function load(index) {
      active = Math.max(0, Math.min(index, slides.length - 1));
      const slide = currentSlide();
      slideTitle.value = slide.title || "";
      slideBody.value = slide.body || "";
      speakerNotes.value = slide.notes || "";
      layoutSelect.value = slide.layout || "title-body";
      themeSelect.value = slide.theme || "mantle";
      variantSelect.value = slide.variant || "default";
      bgColor.value = slide.bg || "#ef4d25";
      accentColor.value = slide.accent || "#ffd16f";
      transitionSelect.value = slide.transition || "none";
      durationInput.value = slide.duration || "0.8";
      ratioSelect.value = deckRatio;
      applySlideLook();
      renderList();
      statusMiddle.textContent = "Tema: " + themeSelect.options[themeSelect.selectedIndex].text;
      statusRight.textContent = `Slayt ${active + 1} / ${slides.length}`;
      slideMetaStrip.textContent = `Düzen: ${layoutSelect.options[layoutSelect.selectedIndex].text} · Geçiş: ${transitionSelect.options[transitionSelect.selectedIndex].text} · Süre: ${durationInput.value}s`;
    }

    function renderList() {
      list.innerHTML = "";
      slides.forEach((slide, index) => {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "slide-thumb deck-thumb deck-theme-" + (slide.theme || "mantle") + " deck-variant-" + (slide.variant || "default") + (index === active ? " is-active" : "");
        button.style.setProperty("--slide-bg", slide.bg || "#ef4d25");
        button.style.setProperty("--slide-accent", slide.accent || "#ffd16f");
        button.innerHTML = `<span>${index + 1}</span><strong>${escape(slide.title || "Başlıksız")}</strong><small>${escape(slide.body || "")}</small>`;
        button.addEventListener("click", () => { commit(); load(index); });
        list.appendChild(button);
      });
    }

    function addSlide(after = active, preset = null) {
      const base = currentSlide();
      const next = preset || buildSlide("Yeni slayt", "", {
        layout: "title-body",
        theme: base.theme,
        variant: base.variant,
        bg: base.bg,
        accent: base.accent,
        transition: base.transition,
      });
      slides.splice(after + 1, 0, next);
      load(after + 1);
    }

    function renderIdeas() {
      const slide = currentSlide();
      const preset = fallbackPreset || inferPreset(doc.title) || "pitch";
      const ideas = [
        { title: "Başlık + Vurgu", layout: "title-slide", elements: suggestedElements("title-slide", preset, active) },
        { title: "Veri Odaklı", layout: "chart", elements: suggestedElements("chart", preset, active) },
        { title: "Süreç Anlatımı", layout: "process", elements: suggestedElements("process", preset, active) },
        { title: "Karşılaştırma", layout: "comparison", elements: suggestedElements("comparison", preset, active) },
      ];
      designIdeas.innerHTML = '<div class="ideas-head"><strong>Tasarım Fikirleri</strong><small>Şablona uygun düzenler</small></div>';
      ideas.forEach((idea) => {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "idea-card deck-theme-" + slide.theme + " deck-layout-" + idea.layout;
        button.style.setProperty("--slide-bg", slide.bg || "#ef4d25");
        button.style.setProperty("--slide-accent", slide.accent || "#ffd16f");
        button.innerHTML = `<span></span><strong>${escape(idea.title)}</strong>`;
        button.addEventListener("click", () => {
          commit();
          const target = currentSlide();
          target.layout = idea.layout;
          target.elements = JSON.parse(JSON.stringify(idea.elements));
          load(active);
          setNote("Tasarım fikri uygulandı");
        });
        designIdeas.appendChild(button);
      });
    }

    function elementHtml(element) {
      const style = elementStyle(element);
      if (element.type === "image") return `<img class="slide-element ${escape(element.kind || "slide-image")}" style="${style}" src="${escape(element.src || "")}" alt="">`;
      if (element.type === "text") return `<div class="slide-element ${escape(element.kind || "text-box")}" style="${style}">${escape(element.text || "")}</div>`;
      if (element.kind === "chart-bars") return `<div class="slide-element chart-bars" style="${style}"><span style="height:58%"></span><span style="height:82%"></span><span style="height:44%"></span><span style="height:70%"></span></div>`;
      if (element.kind === "chart-donut") return `<div class="slide-element chart-donut" style="${style}"><strong>${escape(element.text || "68%")}</strong></div>`;
      if (element.kind === "smartart-process") return `<div class="slide-element smartart-process" style="${style}"><span>Keşfet</span><span>Tasarla</span><span>Sun</span></div>`;
      if (element.kind === "timeline") return `<div class="slide-element timeline" style="${style}"><span>Başlangıç</span><span>Gelişim</span><span>Sonuç</span></div>`;
      if (element.kind === "slide-table") return `<div class="slide-element slide-table" style="${style}"><table><tr><th>Konu</th><th>Durum</th></tr><tr><td>Hazırlık</td><td>Tamam</td></tr><tr><td>Sunum</td><td>Devam</td></tr></table></div>`;
      return `<div class="slide-element ${escape(element.kind || "shape-card")}" style="${style}">${element.text ? `<span class="shape-label">${escape(element.text)}</span>` : ""}</div>`;
    }

    function htmlForSlide(slide, index) {
      const body = escape(slide.body).replace(/\n/g, "<br>");
      const elements = (slide.elements || []).map(elementHtml).join("");
      return `<section class="export-slide deck-theme-${slide.theme || "mantle"} deck-variant-${slide.variant || "default"} deck-layout-${slide.layout || "title-body"} transition-${slide.transition || "none"}" style="--slide-bg:${slide.bg || "#ef4d25"};--slide-accent:${slide.accent || "#ffd16f"}"><h1>${escape(slide.title)}</h1><p>${body}</p><div class="slide-elements">${elements}</div><footer>${index + 1} / ${slides.length}</footer></section>`;
    }

    function presentationHtml(startIndex = 0) {
      return `<!doctype html><html><head><meta charset="utf-8"><title>${escape(titleInput.value || "Mantle Slides")}</title><style>
        body{margin:0;background:#111;display:grid;place-items:center;min-height:100vh;font-family:Arial,sans-serif;color:white}
        .deck{width:min(96vw,1200px)}.export-slide{position:relative;display:none;aspect-ratio:${deckRatio === "4-3" ? "4/3" : "16/9"};padding:6vw;box-sizing:border-box;border-radius:18px;overflow:hidden;background:linear-gradient(135deg,var(--slide-bg),#40140e);color:white}.export-slide.is-active{display:grid;align-content:center;gap:2vw}.export-slide h1{position:relative;z-index:2;font-size:5vw;line-height:1.05;margin:0}.export-slide p{position:relative;z-index:2;font-size:2vw;line-height:1.35;white-space:pre-wrap}.export-slide footer{position:absolute;right:28px;bottom:22px;opacity:.72}.slide-elements{position:absolute;inset:0;pointer-events:none}.slide-element{position:absolute}.shape-card{right:7%;bottom:9%;width:18vw;height:10vw;border-radius:16px;background:rgba(255,255,255,.18);border:1px solid rgba(255,255,255,.35)}.shape-circle{right:11%;top:15%;width:10vw;height:10vw;border-radius:50%;background:var(--slide-accent)}.accent-line{left:8%;bottom:14%;width:26vw;height:8px;border-radius:99px;background:rgba(255,255,255,.7)}.chart-bars{right:8%;bottom:12%;width:24vw;height:15vw;display:flex;align-items:end;gap:1vw}.chart-bars span{flex:1;border-radius:9px 9px 0 0;background:var(--slide-accent)}.chart-donut{right:10%;bottom:12%;width:13vw;height:13vw;border-radius:50%;display:grid;place-items:center;background:conic-gradient(var(--slide-accent) 0 68%,rgba(255,255,255,.25) 68%)}.smartart-process,.timeline{left:8%;right:8%;bottom:12%;display:flex;gap:1vw}.smartart-process span,.timeline span{flex:1;padding:1vw;border-radius:999px;background:rgba(255,255,255,.18);text-align:center}
      </style></head><body><main class="deck">${slides.map(htmlForSlide).join("")}</main><script>
        let i=${startIndex};const slides=[...document.querySelectorAll('.export-slide')];function show(n){slides[i]?.classList.remove('is-active');i=(n+slides.length)%slides.length;slides[i]?.classList.add('is-active')}document.addEventListener('keydown',e=>{if(['ArrowRight','PageDown',' '].includes(e.key))show(i+1);if(['ArrowLeft','PageUp'].includes(e.key))show(i-1)});show(i);
      <\/script></body></html>`;
    }

    document.querySelectorAll("[data-slide-action]").forEach((button) => button.addEventListener("click", () => {
      commit();
      const action = button.dataset.slideAction;
      if (action === "blank-deck") {
        if (!confirm("Sunum boş bir dosya olarak sıfırlansın mı?")) return;
        slides.splice(0, slides.length, buildSlide("Yeni Sunum", "İlk slayt içeriği...", {
          layout: "title-slide",
          theme: initialDeckTheme,
          variant: initialDeckVariant,
          bg: currentSlide().bg || pptMeta.bg || "#ef4d25",
          accent: currentSlide().accent || pptMeta.accent || "#ffd16f",
          transition: currentSlide().transition || pptMeta.transition || "fade",
          elements: suggestedElements("title-slide", fallbackPreset || "", 0),
        }));
        load(0);
      }
      if (action === "new") addSlide();
      if (action === "duplicate") { slides.splice(active + 1, 0, JSON.parse(JSON.stringify(currentSlide()))); load(active + 1); }
      if (action === "delete" && slides.length > 1) { slides.splice(active, 1); load(Math.min(active, slides.length - 1)); }
      if (action === "move-up" && active > 0) { [slides[active - 1], slides[active]] = [slides[active], slides[active - 1]]; load(active - 1); }
      if (action === "move-down" && active < slides.length - 1) { [slides[active + 1], slides[active]] = [slides[active], slides[active + 1]]; load(active + 1); }
      if (action === "bullets") { slideBody.value = slideBody.value.split(/\n+/).map((line) => line.trim() ? "• " + line.replace(/^•\s*/, "") : "").join("\n"); commit(); load(active); }
      if (action === "reset-layout") { const slide = currentSlide(); slide.elements = suggestedElements(slide.layout); load(active); }
      if (action === "section") addSlide(active, buildSlide("Yeni Bölüm", "Bu bölümün ana fikri", { layout: "section-header", theme: currentSlide().theme, variant: currentSlide().variant, bg: currentSlide().bg, accent: currentSlide().accent, transition: currentSlide().transition, elements: suggestedElements("section-header") }));
      if (action === "summary") addSlide(active, buildSlide("Sunum Özeti", slides.map((slide, index) => `${index + 1}. ${slide.title || "Başlıksız"}`).join("\n"), { layout: "title-body", theme: currentSlide().theme, variant: currentSlide().variant, bg: currentSlide().bg, accent: currentSlide().accent, transition: "fade", elements: [{ type: "shape", kind: "shape-card" }] }));
      if (action === "apply-theme-all") {
        slides.forEach((slide) => { slide.theme = themeSelect.value; slide.variant = variantSelect.value; slide.bg = bgColor.value; slide.accent = accentColor.value; });
        load(active);
      }
      if (action === "design-idea") {
        const layouts = ["title-slide", "two-column", "process", "chart", "comparison", "quote"];
        const slide = currentSlide();
        const next = layouts[(layouts.indexOf(slide.layout) + 1) % layouts.length];
        slide.layout = next;
        slide.elements = suggestedElements(next);
        load(active);
      }
      if (action === "apply-transition-all") {
        slides.forEach((slide) => { slide.transition = transitionSelect.value; slide.duration = durationInput.value || "0.8"; });
        load(active);
      }
      if (action === "clear-notes") { currentSlide().notes = ""; load(active); }
      if (action === "speaker-notes") {
        currentSlide().notes = currentSlide().notes || "Açılış cümlesi:\nAna vurgu:\nKapanış:";
        load(active);
      }
      if (action === "export-outline") {
        const outline = slides.map((slide, index) => `${index + 1}. ${slide.title || "Başlıksız"}\n${slide.body || ""}\nNot: ${slide.notes || ""}`).join("\n\n");
        downloadText((titleInput.value.trim() || "mantle-sunum") + "-taslak.txt", "text/plain;charset=utf-8", outline);
      }
      if (action === "download-html") {
        const html = presentationHtml(0).replace("display:none;", "display:grid;");
        downloadText((titleInput.value.trim() || "mantle-sunum") + ".html", "text/html;charset=utf-8", html);
      }
      if (action === "download-ppt") {
        const html = presentationHtml(0).replace("display:none;", "display:grid;");
        downloadText((titleInput.value.trim() || "mantle-sunum") + ".ppt", "application/vnd.ms-powerpoint;charset=utf-8", html);
      }
      if (action === "present" || action === "present-current") {
        const win = window.open("", "_blank");
        if (win) {
          win.document.write(presentationHtml(action === "present-current" ? active : 0));
          win.document.close();
        }
      }
      if (action === "presenter-notes") alert(currentSlide().notes || "Bu slayt için konuşmacı notu yok.");
      setNote("Sunum güncellendi");
    }));

    document.querySelectorAll("[data-slide-insert]").forEach((button) => button.addEventListener("click", () => {
      const slide = currentSlide();
      const kind = button.dataset.slideInsert;
      if (kind === "image") {
        const src = prompt("Resim URL adresi:", "https://");
        if (src) pushSlideElement({ type: "image", kind: "slide-image", src });
      } else if (kind === "text-box") {
        const text = prompt("Metin kutusu:", "Kısa vurgu metni");
        if (text) pushSlideElement({ type: "text", kind: "text-box", text });
      } else if (kind === "chart-bars" || kind === "chart-donut") {
        slide.layout = "chart";
        pushSlideElement({ type: "chart", kind });
      } else if (kind === "smartart-process" || kind === "timeline") {
        slide.layout = kind === "timeline" ? "timeline" : "process";
        pushSlideElement({ type: "smartart", kind });
      } else if (kind === "slide-table") {
        pushSlideElement({ type: "table", kind });
      } else {
        const fillInput = document.getElementById("slideShapeFillColor");
        const lineInput = document.getElementById("slideShapeLineColor");
        pushSlideElement({ type: "shape", kind, fill: fillInput ? fillInput.value : "", line: lineInput ? lineInput.value : "" });
      }
      setNote("Öğe eklendi");
    }));

    slideCanvas.addEventListener("pointerdown", (event) => {
      if (event.target.closest(".slide-element") || event.target.closest("input, textarea, button, select")) return;
      selectElement("");
    });
    document.getElementById("elementEditBtn").addEventListener("click", editSelectedElement);
    document.getElementById("elementDeleteBtn").addEventListener("click", deleteSelectedElement);
    document.getElementById("elementDuplicateBtn").addEventListener("click", duplicateSelectedElement);
    document.getElementById("elementForwardBtn").addEventListener("click", () => moveSelectedElementLayer(1));
    document.getElementById("elementBackwardBtn").addEventListener("click", () => moveSelectedElementLayer(-1));

    [slideTitle, slideBody, speakerNotes].forEach((input) => input.addEventListener("input", () => { commit(); renderList(); }));
    [layoutSelect, themeSelect, variantSelect, bgColor, accentColor, transitionSelect, durationInput].forEach((input) => {
      const updateLook = () => { commit(); applySlideLook(); renderList(); };
      input.addEventListener("input", updateLook);
      input.addEventListener("change", updateLook);
    });
    ratioSelect.addEventListener("change", (event) => { deckRatio = event.target.value; applySlideLook(); setNote("Slayt oranı ayarlandı"); });
    notesToggle.addEventListener("change", applySlideLook);
    ideasToggle.addEventListener("change", applySlideLook);
    document.getElementById("applySlidePresetBtn").addEventListener("click", () => {
      const kind = presetSelect.value;
      if (!kind) { setNote("Önce bir sunum şablonu seçin"); return; }
      if (!confirm("Seçilen sunum şablonu mevcut slaytların yerine geçsin mi?")) return;
      slides.splice(0, slides.length, ...presetDeck(kind));
      titleInput.value = presetSelect.options[presetSelect.selectedIndex].text;
      load(0);
      setNote("Şablona uygun sunum ayarları uygulandı");
    });

    syncEditor = function () {
      commit();
      doc.content = slides;
      doc.meta = {
        sourceTemplate: pptMeta.sourceTemplate || doc.title,
        slideCount: slides.length,
        ratio: deckRatio,
        preset: presetSelect.value || fallbackPreset || "",
        theme: themeSelect.value,
        variant: variantSelect.value,
        bg: bgColor.value,
        accent: accentColor.value,
        transition: transitionSelect.value,
        showNotes: notesToggle.checked,
        showIdeas: ideasToggle.checked,
      };
    };

    if (fallbackPreset) decorateSlidesForPreset(fallbackPreset);
    load(0);
  }

  if (false && type === "powerpoint") {
    const slides = normalizeSlides(doc.content);
    let active = 0;
    mount.innerHTML = `
      <div class="slide-editor">
        <aside class="slide-list" id="slideList"></aside>
        <section class="slide-stage">
          <input id="slideTitle" class="slide-title-input" placeholder="Slayt başlığı">
          <textarea id="slideBody" class="slide-body-input" placeholder="Slayt içeriği"></textarea>
        </section>
      </div>
    `;
    const list = document.getElementById("slideList");
    const slideTitle = document.getElementById("slideTitle");
    const slideBody = document.getElementById("slideBody");

    function commit() {
      slides[active] = { title: slideTitle.value, body: slideBody.value };
    }

    function load(index) {
      active = Math.max(0, Math.min(index, slides.length - 1));
      slideTitle.value = slides[active].title || "";
      slideBody.value = slides[active].body || "";
      renderList();
      statusRight.textContent = `Slayt ${active + 1} / ${slides.length}`;
    }

    function renderList() {
      list.innerHTML = "";
      slides.forEach((slide, index) => {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "slide-thumb" + (index === active ? " is-active" : "");
        button.innerHTML = `<span>${index + 1}</span><strong>${escape(slide.title || "Başlıksız")}</strong><small>${escape(slide.body || "")}</small>`;
        button.addEventListener("click", () => {
          commit();
          load(index);
        });
        list.appendChild(button);
      });
    }

    document.querySelectorAll("[data-slide-action]").forEach((button) => {
      button.addEventListener("click", () => {
        commit();
        const action = button.dataset.slideAction;
        if (action === "new") {
          slides.splice(active + 1, 0, { title: "Yeni slayt", body: "" });
          load(active + 1);
        }
        if (action === "duplicate") {
          slides.splice(active + 1, 0, { ...slides[active] });
          load(active + 1);
        }
        if (action === "delete" && slides.length > 1) {
          slides.splice(active, 1);
          load(Math.min(active, slides.length - 1));
        }
        setNote("Sunum güncellendi");
      });
    });

    slideTitle.addEventListener("input", () => { slides[active].title = slideTitle.value; renderList(); });
    slideBody.addEventListener("input", () => { slides[active].body = slideBody.value; renderList(); });

    syncEditor = function () {
      commit();
      doc.content = slides;
    };
    load(0);
  }

  function syncDoc() {
    doc.title = titleInput.value.trim();
    syncEditor();
    doc.updatedAt = Date.now();
    return doc;
  }

  function saveDraft() {
    Store.saveDoc(syncDoc());
    statusLeft.textContent = "Tarayıcı taslağı kaydedildi";
    Office.showToast("success", "Taslak kaydedildi");
  }

  document.getElementById("draftSaveBtn").addEventListener("click", saveDraft);

  document.getElementById("serverSaveBtn").addEventListener("click", async () => {
    Store.saveDoc(syncDoc());
    statusLeft.textContent = "MySQL'e gönderiliyor...";
    try {
      const body = await Office.save();
      statusLeft.textContent = "MySQL kaydı: " + body.id;
    } catch (error) {
      statusLeft.textContent = "Hata: " + error.message;
      Office.showToast("error", error.message);
    }
  });

  document.addEventListener("keydown", (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === "s") {
      event.preventDefault();
      saveDraft();
    }
  });

  Office.beforeSave = () => Store.saveDoc(syncDoc());
  setNote(typeBadge[type] + " taslağı açık");
})();
</script>

<?php include __DIR__ . '/partials/footer.php'; ?>
