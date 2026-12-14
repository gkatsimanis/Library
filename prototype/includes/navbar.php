<?php // $base_path είναι '' ή '../', ανάλογα με τη σελίδα. ?>
<nav class="navbar is-dark" aria-label="Κύρια πλοήγηση" data-base="<?= $base_path ?>" data-csrf="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
 <div class="navbar-brand"><a class="navbar-item" href="<?= $base_path ?>index.html">Library</a>
 <button type="button" class="navbar-burger" aria-label="Μενού" aria-expanded="false" aria-controls="main-menu"><span></span><span></span><span></span><span></span></button></div>
 <div id="main-menu" class="navbar-menu"><div class="navbar-start">
 <a class="navbar-item" href="<?= $base_path ?>dashboard.php">Dashboard</a>
 <?php if ($_SESSION['role'] === 'librarian'): ?><a class="navbar-item" href="<?= $base_path ?>admin/users.php">Διαχείριση Βιβλιοθήκης</a><?php endif; ?>
 </div><div class="navbar-end"><div class="navbar-item"><button id="logout" class="button is-light">Logout</button></div></div></div>
</nav>
<script src="<?= $base_path ?>assets/js/navbar.js" defer></script>
