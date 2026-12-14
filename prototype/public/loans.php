<?php
require_once __DIR__ . '/../app/auth.php';
start_app_session();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.html');
    exit;
}
if (($_SESSION['role'] ?? '') !== 'member') {
    http_response_code(403);
    exit('Forbidden Action');
}

$page_title = 'Οι δανεισμοί μου';
$base_path = '';
$css_path = 'assets/css/app.css';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>
<main class="container py-5 px-3">
    <h1 class="title">Οι δανεισμοί μου</h1>
    <p>Η λειτουργία θα προστεθεί στο Β΄ μέρος.</p>
    <a class="button mt-4" href="dashboard.php">Επιστροφή στο dashboard</a>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>