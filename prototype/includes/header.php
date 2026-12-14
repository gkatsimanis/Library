<!doctype html>
<html lang="el" data-theme="light">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  // Διαβάζει το $page_title, μετατρέπει τους HTML χαρακτήρες σε entities
  // και εκτυπώνει το ασφαλές αποτέλεσμα στη σελίδα.
  ?>
  <title><?= htmlspecialchars($page_title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
 
    <?php if (!empty($use_leaflet)): ?>
        <link rel="stylesheet" href="<?= $base_path ?>vendor/leaflet/leaflet.css">
        <script src="<?= $base_path ?>vendor/leaflet/leaflet.js" defer></script>
    <?php endif; ?>

  <?php
  if (!empty($css_path)) {
    echo '<link rel="stylesheet" href="' . htmlspecialchars($css_path, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') .  '">';
  }

  if (!empty($js_path)) {
    echo '<script src="' . htmlspecialchars($js_path, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" defer></script>';
  }
  ?>
</head>

<body class="library-app">