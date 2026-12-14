<?php
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/database.php';

start_app_session();

if (!isset($_SESSION['user_id'])) {
    header('Location: index.html');
    exit;
}

if (($_SESSION['role'] ?? '') !== 'member') {
    http_response_code(403);
    exit('Forbidden Action');
}

$page_title = 'Κατάλογος βιβλίων';
$base_path = '';
$css_path = 'assets/css/app.css';
$error = '';
$books = [];

try {
    $pdo = get_db_connection();
    $stmt = $pdo->query(
        'SELECT title, author, isbn, inventory_code
         FROM books
         ORDER BY title'
    );
    $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = 'Δεν ήταν δυνατή η φόρτωση των βιβλίων.';
}

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/navbar.php';
?>

<main class="container section">
    <div class="box">
        <h1 class="title">Κατάλογος βιβλίων</h1>

        <?php if (empty($books)): ?>
            <div class="notification is-info is-light">
                Δεν υπάρχουν βιβλία.
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="table is-fullwidth is-striped is-hoverable">
                    <thead>
                        <tr>
                            <th>Τίτλος</th>
                            <th>Συγγραφέας</th>
                            <th>ISBN</th>
                            <th>Κωδικός αντιτύπου</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($books as $book): ?>
                            <tr>
                                <td><?= htmlspecialchars($book['title']) ?></td>
                                <td><?= htmlspecialchars($book['author']) ?></td>
                                <td><?= htmlspecialchars($book['isbn'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($book['inventory_code']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <a class="button is-link is-light mt-3" href="dashboard.php">
            Επιστροφή στο dashboard
        </a>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>