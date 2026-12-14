<?php
require_once __DIR__ . '/../app/auth.php';
start_app_session();
header('Cache-Control: no-store');
if (!isset($_SESSION['user_id'])) {
    header('Location: index.html');
    exit;
}

$page_title = 'Dashboard - Library';
$base_path = '';
$css_path = 'assets/css/app.css';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>
<main class="container py-5 px-3">
    <h1 class="title">Dashboard</h1>
    <p>Καλώς ήρθες,
        <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>.
    </p>

    <div class="columns is-multiline mt-4">
        <?php if ($_SESSION['role'] === 'member'): ?>
            <div class="column is-one-third">
                <a class="box" href="books.php">Κατάλογος βιβλίων</a>
            </div>
            <div class="column is-one-third">
                <a class="box" href="reservations.php">Οι κρατήσεις μου</a>
            </div>
            <div class="column is-one-third">
                <a class="box" href="loans.php">Οι δανεισμοί μου</a>
            </div>
        <?php elseif ($_SESSION['role'] === 'librarian'): ?>
            <div class="column is-one-third">
                <a class="box" href="admin/users.php">Διαχείριση βιβλίων, κρατήσεων και δανεισμών</a>
            </div>
        <?php else: ?>
            <div class="notification is-danger">Forbidden Action</div>
        <?php endif; ?>
    </div>

</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>