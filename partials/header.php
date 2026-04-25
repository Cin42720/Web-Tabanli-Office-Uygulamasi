<?php
$active = $active ?? '';
$title  = $title  ?? 'Mantle';
$bodyClass = $bodyClass ?? '';
?><!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | Mantle</title>
<link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
<link rel="stylesheet" href="assets/style.css">
<script src="assets/app.js"></script>
</head>
<body class="<?= htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') ?>">
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="index.php" aria-label="Mantle">
      <span class="brand-mark">M</span>
      <span class="brand-copy">
        <span class="brand-name">Mantle</span>
        <span class="brand-sub">Docs Sheets Slides</span>
      </span>
    </a>

    <a class="new-button" href="index.php">+ Yeni</a>

    <nav class="nav" aria-label="Ana menü">
      <a href="index.php" class="nav-item <?= $active === 'open' ? 'is-active' : '' ?>">
        <span class="nav-icon">O</span>Aç
      </a>
      <a href="template.php" class="nav-item <?= $active === 'template' ? 'is-active' : '' ?>">
        <span class="nav-icon">T</span>Şablon
      </a>
      <a href="settings.php" class="nav-item <?= $active === 'settings' ? 'is-active' : '' ?>">
        <span class="nav-icon">S</span>Ayarlar
      </a>
      <a href="about.php" class="nav-item <?= $active === 'about' ? 'is-active' : '' ?>">
        <span class="nav-icon">i</span>Hakkında
      </a>
    </nav>

    <div class="sidebar-foot">
      <button type="button" class="btn btn-primary btn-block" id="globalSaveBtn">Kaydet</button>
      <p class="hint">Taslaklar tarayıcıda tutulur; Kaydet düğmesi tüm durumu MySQL'e yazar.</p>
      <div id="saveStatus" class="save-status" aria-live="polite"></div>
    </div>
  </aside>

  <main class="main">
    <header class="topbar">
      <div>
        <p class="eyebrow">Mantle</p>
        <h1 class="topbar-title"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
      </div>
      <div class="topbar-actions">
        <a href="editor.php?type=word" class="btn">DOCX</a>
        <a href="editor.php?type=excel" class="btn">XLSX</a>
        <a href="editor.php?type=powerpoint" class="btn">PPTX</a>
        <a href="api/records.php" class="link" target="_blank" rel="noopener">Kayıtlar</a>
      </div>
    </header>
    <section class="content">
