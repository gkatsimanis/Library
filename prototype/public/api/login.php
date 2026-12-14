<?php

require_once __DIR__ . '/../../app/user_model.php';
require_once __DIR__ . '/../../app/response.php';
require_once __DIR__ . '/../../app/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['ok' => false, 'message' => 'Χρειάζεται POST.']);
}
/* Η συνάρτηση file_get_contents() χρησιμοποιείται για να διαβάσει ολόκληρο το περιεχόμενο ενός αρχείου 
ή μιας υποστηριζόμενης πηγής δεδομένων.
Εδώ διαβάζει το σώμα του HTTP request.*/
$data = json_decode(file_get_contents('php://input'), true);
$email = '';
$password = '';
if (is_array($data)) {
    // Έλεγχος του email
    if (isset($data['email']) && is_string($data['email'])) {
        $email = strtolower(trim($data['email']));
    }
    // Έλεγχος του password
    if (isset($data['password']) && is_string($data['password'])) {
        $password = $data['password'];
    }
}
/* Ελέγχουμε ότι το email είναι έγκυρο και ότι το password δεν είναι κενό. 
Αν δεν είναι, επιστρέφουμε σφάλμα 422 (Unprocessable Entity) και ένα μήνυμα σφάλματος σε μορφή JSON. 
Στη συνέχεια, τερματίζουμε την εκτέλεση του script με exit. */
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Συμπληρώστε έγκυρο email και password.'], JSON_UNESCAPED_UNICODE);
    /* Η συνάρτηση exit() τερματίζει την εκτέλεση του script. */
    exit;
}
try {
    $user = find_user_by_email($email);
    /* Η συνάρτηση password_verify() χρησιμοποιείται για να ελέγξει αν το παρεχόμενο password ταιριάζει με το αποθηκευμένο hash του password.
    Αν δεν υπάρχει χρήστης με το συγκεκριμένο email ή αν το password δεν ταιριάζει με το hash, 
    επιστρέφουμε σφάλμα 401 (Unauthorized) και ένα μήνυμα σφάλματος σε μορφή JSON. Στη συνέχεια, τερματίζουμε την εκτέλεση του script με exit. */
    if (!$user || !password_verify($password, $user['password_hash'])) {
        send_json(401, ['ok' => false, 'message' => 'Λανθασμένο email ή password.']);
    }
    start_app_session();
    /* Η συνάρτηση session_regenerate_id() δημιουργεί ένα νέο session ID για το τρέχον session, 
    αποτρέποντας επιθέσεις τύπου session fixation.
    Η παράμετρος true σημαίνει ότι το παλιό session ID θα διαγραφεί, αποτρέποντας την επαναχρησιμοποίησή του.
    Στη συνέχεια, αποθηκεύουμε τα στοιχεία του χρήστη στο session, όπως το user_id, το full_name και το role.
    Τέλος, επιστρέφουμε ένα μήνυμα επιτυχίας σε μορφή JSON, μαζί με τα στοιχεία του χρήστη και τον προορισμό
    (redirect) που θα πρέπει να μεταβεί ο χρήστης ανάλογα με τον ρόλο του (admin ή user). */
    session_regenerate_id(true);

    $_SESSION = [];
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['username'] = $user['full_name'];
    $_SESSION['role_id'] = (int) $user['role_id'];
    $_SESSION['role'] = $user['role'];
    /* Η συνάρτηση json_encode() μετατρέπει ένα PHP array σε μορφή JSON.
    Η παράμετρος JSON_UNESCAPED_UNICODE χρησιμοποιείται για να μην διαφύγουν οι χαρακτήρες Unicode σε μορφή \uXXXX, αλλά να εμφανίζονται κανονικά. */
    
    // 1. Καθορίζουμε τη σελίδα ανακατεύθυνσης
    $redirect = 'dashboard.php';
    // 2. Δημιουργούμε τον πίνακα με τα δεδομένα του χρήστη
    $userData = [
        'full_name' => $user['full_name'],
        'role' => $user['role'],
        'redirect' => $redirect
    ];
    // 3. Δημιουργούμε τον πίνακα της απάντησης
    $response = [
        'ok' => true,
        'message' => 'Επιτυχής σύνδεση.',
        'data' => $userData
    ];
    // 4. Μετατρέπουμε τον πίνακα σε JSON και τον στέλνουμε. 
    send_json(200, $response);

} catch (PDOException $e) {
    error_log($e->getMessage());
    send_json(500, ['ok' => false, 'message' => 'Πρόβλημα σύνδεσης με τη βάση.']);
}
