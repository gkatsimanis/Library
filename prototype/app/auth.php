<?php

/**
 * Summary of start_app_session
 * 
 * @return void
 * Δημιουργεί ή ανακτά το υπάρχον session με αυστηρές ρυθμίσεις ασφαλείας.
 */
function start_app_session(): void{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    /* Απορρίπτει τυχαία ή μη έγκυρα Session IDs που έχει στείλει ο χρήστης.
    Δημιουργεί νέο, έγκυρο ID μόνο αν δεν υπάρχει διαπιστευμένο session στον server.
    Μειώνει τον κίνδυνο επιθέσεων session fixation.*/
    ini_set('session.use_strict_mode', '1');
    /*Eπιτρέπει το Session ID να μεταφέρεται μόνο μέσω cookies.*/
    ini_set('session.use_only_cookies', '1');
    /* Ορίζει το όνομα του cookie της συνεδρίας.
   Το cookie περιέχει μόνο το session ID. */
    session_name('LIBRARYSESSID');
    /* Ορίζει τις παραμέτρους του cookie της συνεδρίας.
    lifetime = 0: Το cookie θα διαρκέσει μόνο για τη διάρκεια της συνεδρίας (μέχρι να κλείσει ο browser).
    path = '/': Το cookie θα είναι διαθέσιμο σε όλο το domain.
    secure = true: Το cookie θα σταλεί μόνο μέσω HTTPS, αν η σύνδεση είναι ασφαλής.
    httponly = true: Το cookie δεν θα είναι προσβάσιμο μέσω JavaScript, μειώνοντας τον κίνδυνο XSS επιθέσεων.
    samesite = 'Lax': Το cookie θα σταλεί μόνο σε αιτήματα από το ίδιο site ή σε αιτήματα πλοήγησης 
    (π.χ., όταν ο χρήστης κάνει κλικ σε έναν σύνδεσμο). Αυτό μειώνει τον κίνδυνο CSRF επιθέσεων, 
    αλλά επιτρέπει ορισμένες περιπτώσεις όπου το cookie πρέπει να σταλεί, 
    όπως όταν ο χρήστης πλοηγείται από ένα εξωτερικό site σε ένα link που οδηγεί στο site μας.*/
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    /*Διαβάζει το session ID από το Cookie header ή εκδίδει νέο ID.*/
    session_start();
}
/**
 * Summary of require_admin
 * @param bool $json
 * @return void
 * Ξεκινά ή ανακτά το υπάρχον session
 * Ελέγχει αν ο χρήστης είναι συνδεδεμένος και αν έχει ρόλο admin.
 * Αν δεν είναι συνδεδεμένος, επιστρέφει σφάλμα 401 (Unauthorized).
 * Αν είναι συνδεδεμένος αλλά δεν είναι admin, επιστρέφει σφάλμα 403 (Forbidden).
 * Αν είναι admin, επιτρέπεται η πρόσβαση.
 * Στη συνέχεια, αποτρέπει την αποθήκευση της απάντησης στην cache και επιστρέφει σφάλμα σε 
 * JSON ή HTML ανάλογα με την παράμετρο json. Τέλος, τερματίζει την εκτέλεση του script με exit.
 */
function require_admin(bool $json = true): void{
    start_app_session();
    if (!isset($_SESSION['user_id'])) { // 1. Έλεγχος αν ο χρήστης έχει κάνει login
        http_response_code(401);
        $message = 'Απαιτείται σύνδεση.';
    } else if ($_SESSION['role'] != 'librarian') {    // 2. Έλεγχος αν ο χρήστης είναι librarian
        http_response_code(403);
        $message = 'Forbidden Action';
    } else { // 3. Ο χρήστης είναι librarian, επιτρέπεται η πρόσβαση
        return;
    }
    // Αποτρέπουμε την αποθήκευση της απάντησης στην cache
    header('Cache-Control: no-store');
    // Επιστροφή σφάλματος σε JSON
    if ($json == true) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok' => false,
            'message' => $message
        ], JSON_UNESCAPED_UNICODE);
    }
    // Επιστροφή σφάλματος σε HTML
    else {
    header('Content-Type: text/html; charset=utf-8');
    echo '<h2>' . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . '</h2>';
    echo '<a href="../index.html">Login</a>';
}
    // Σταματά η εκτέλεση του PHP script
    exit;
}


/**
 * Summary of require_user
 * Ξεκινά ή ανακτά το υπάρχον session και ελέγχει αν ο χρήστης είναι συνδεδεμένος.
 * Αν δεν είναι συνδεδεμένος, επιστρέφει σφάλμα 401 (Unauthorized) σε JSON μορφή και τερματίζει την εκτέλεση του script.
 * @return void
 */
function require_user(): void{
    start_app_session();
    if (!isset($_SESSION['user_id'])) {
        send_json(401, ['ok' => false, 'message' => 'Απαιτείται σύνδεση.']);
    }
}
/**
 * Summary of csrf_token
 * Δημιουργεί ένα τυχαίο CSRF token και το αποθηκεύει στο session. 
 * Το token χρησιμοποιείται για την προστασία από επιθέσεις CSRF (Cross-Site Request Forgery).
 * Η random_bytes(32) δημιουργεί 32 κρυπτογραφικά τυχαία bytes, ώστε το token να μην μπορεί πρακτικά να προβλεφθεί.
 *  Η bin2hex() τα μετατρέπει σε κείμενο 64 δεκαεξαδικών χαρακτήρων, ώστε να μπαίνει εύκολα σε ένα κρυφό πεδίο φόρμας.
 * @return mixed|string
 */
function csrf_token(): string{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
/**
 * Summary of require_csrf
 * Αποτρέπει επιθέσεις CSRF (Cross-Site Request Forgery) ελέγχοντας το CSRF token που στέλνει ο client.
 * Διαβάζει το token από την κεφαλίδα X-CSRF-Token του HTTP αιτήματος και το συγκρίνει με το αναμενόμενο token που έχει αποθηκευτεί στο session.
 * Αν τα tokens δεν ταιριάζουν, επιστρέφει σφάλμα 403 (Forbidden) σε JSON μορφή και τερματίζει την εκτέλεση του script.
 * @return void
 */
function require_csrf(): void{
    // Διαβάζει την κεφαλίδα X-CSRF-Token του HTTP αιτήματος 
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    // Συγκρίνει το αναμενόμενο token, που επιστρέφει η csrf_token() 
    if (!hash_equals(csrf_token(), $token)) {
        send_json(403, ['ok' => false, 'message' => 'Μη έγκυρο CSRF token.']);
    }
}
