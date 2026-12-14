<?php
require_once __DIR__ . '/../../app/auth.php';

/* Επιτρέπει πρόσβαση μόνο σε συνδεδεμένο βιβλιοθηκονόμο. */
require_admin(false);

header('Cache-Control: no-store');

$page_title = 'Διαχείριση βιβλιοθήκης';
$base_path = '../';
$css_path = '../assets/css/app.css';

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/navbar.php';
?>

<main class="container py-5 px-3">
    <h1 class="title">Διαχείριση βιβλιοθήκης</h1>

    <div class="notification is-success is-light">
        Πρόσβαση βιβλιοθηκονόμου επιβεβαιώθηκε.
    </div>

    <div class="columns is-multiline">
        <div class="column is-one-third">
            <div class="box">
                <h2 class="title is-5">Βιβλία</h2>
                <p>Η διαχείριση του καταλόγου θα προστεθεί στο Β΄ μέρος.</p>
            </div>
        </div>

        <div class="column is-one-third">
            <div class="box">
                <h2 class="title is-5">Κρατήσεις</h2>
                <p>Η διαχείριση κρατήσεων θα προστεθεί στο Β΄ μέρος.</p>
            </div>
        </div>

        <div class="column is-one-third">
            <div class="box">
                <h2 class="title is-5">Δανεισμοί</h2>
                <p>Η διαχείριση δανεισμών θα προστεθεί στο Β΄ μέρος.</p>
            </div>
        </div>
    </div>
</main>

<?php require __DIR__ . '/../../includes/footer.php'; ?>