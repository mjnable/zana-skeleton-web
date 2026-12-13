<!doctype html>
<html lang="<?= $locale ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?= $meta ?>
  <script src="<?= $this->asset('assets/theme.js') ?>"></script>
  <link rel="stylesheet" href="<?= $this->asset('assets/tokens.css') ?>">
  <link rel="stylesheet" href="<?= $this->asset('assets/site.css') ?>">
  <script src="<?= $this->asset('assets/theme-switch.js') ?>" defer></script>
</head>
<body>
<?php
// The language switcher remembers the choice, then shows this page in the other language.
$other = $locale === 'en' ? 'fr' : 'en';
$to = isset($page) ? $this->url($this->raw('page'), ['_locale' => $other]) : '/' . $other;
?>
  <nav>
    <a href="<?= $this->url('home') ?>"><?= $this->t('nav.home') ?></a>
    <a href="<?= $this->url('about') ?>"><?= $this->t('nav.about') ?></a>
    <a class="language" lang="<?= $other ?>" href="<?= $this->url('locale.switch', ['locale' => $other], ['to' => $to]) ?>"><?= $this->t('nav.other_language') ?></a>
    <div class="theme-switch" data-choice="system" hidden>
      <button class="theme-switch__button" type="button" aria-haspopup="menu" aria-expanded="false" aria-controls="theme-menu">
        <svg class="theme-switch__icon" data-for="system" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>
        <svg class="theme-switch__icon" data-for="light" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="theme-switch__icon" data-for="dark" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg>
        <span class="theme-switch__label"><?= $this->t('theme.label') ?></span>
      </button>
      <ul class="theme-switch__menu" id="theme-menu" role="menu" aria-label="<?= $this->t('theme.label') ?>" hidden>
<?php foreach (['system', 'light', 'dark'] as $choice): ?>
        <li role="none"><button type="button" role="menuitemradio" aria-checked="<?= $choice === 'system' ? 'true' : 'false' ?>" data-theme-value="<?= $choice ?>" tabindex="-1"><?= $this->t('theme.' . $choice) ?></button></li>
<?php endforeach ?>
      </ul>
    </div>
  </nav>
  <main><?= $this->section('content') ?></main>
</body>
</html>
