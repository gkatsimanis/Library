<?php
/**
 * Summary of create_account.php
 * Δημιουργεί νέο λογαριασμό χρήστη στη βάση δεδομένων.
 * Λαμβάνει δεδομένα από POST request σε μορφή JSON, τα επεξεργάζεται και τα αποθηκεύει στη βάση.
 * Επιστρέφει JSON απάντηση με status code και μήνυμα επιτυχίας ή σφάλματος.
 */

require_once __DIR__ . '/../../app/user_model.php';
require_once __DIR__ . '/../../app/response.php'; 


// Επιτρέπουμε μόνο POST requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(405, ['ok' => false, 'message' => 'Χρειάζεται POST request.']);
}

// Το demo λειτουργεί μόνο τοπικά μέχρι να προστεθεί application security.
if ($_SERVER['REMOTE_ADDR'] !== '127.0.0.1' && $_SERVER['REMOTE_ADDR'] !== '::1') {
    send_json(403, ['ok' => false, 'message' => 'Local demo only.']);
}

// Το file_get_contents('php://input') διαβάζει το σώμα του HTTP request.
// Η μεταβλητή data περιέχει τα δεδομένα που έστειλε η JavaScript σε μορφή JSON, 
// τα οποία μετατρέπονται σε πίνακα (array) με την json_decode().
$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    send_json(400, ['ok' => false, 'message' => 'Μη έγκυρο JSON.']);
}

// Παίρνουμε και ελέγχουμε τα πεδία της φόρμας.
// Χρησιμοποιούμε trim() για να αφαιρέσουμε κενά από την αρχή και το τέλος των strings.
// Η συνάρτηση isset() ελέγχει αν το κλειδί υπάρχει στον πίνακα, και is_string() ελέγχει αν η τιμή είναι string.
$full_name = '';
if (isset($data['full_name']) && is_string($data['full_name'])) {
    $full_name = trim($data['full_name']);
}
// Η συνάρτηση strtolower() μετατρέπει το email σε πεζά γράμματα για να αποφευχθούν διπλές εγγραφές με διαφορετική κεφαλαιοποίηση.
$email = '';
if (isset($data['email']) && is_string($data['email'])) {
    $email = strtolower(trim($data['email']));
}
$password = '';
if (isset($data['password']) && is_string($data['password'])) {
    $password = $data['password'];
}

$role_id = filter_var($data['role_id'] ?? null, FILTER_VALIDATE_INT);

$registration_code = is_string($data['registration_code'] ?? null)
    ? trim($data['registration_code'])
    : '';
// Ελέγχουμε αν τα δεδομένα είναι έγκυρα: όνομα 2–120 χαρακτήρες, email έγκυρο και μέχρι 190 χαρακτήρες, password 12–72 bytes.

// Η συνάρτηση filter_var() με το φίλτρο FILTER_VALIDATE_EMAIL ελέγχει αν το email είναι έγκυρο.
$role_codes = [
    1 => 'MEMB2026',
    2 => 'LIBR2026',
];


if (
    strlen($full_name) < 2 || strlen($full_name) > 120 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 ||
    strlen($password) < 12 || strlen($password) > 72
) {
    send_json(422, ['ok' => false, 'message' => 'Ελέγξτε όνομα, email και password (12–72 bytes).']);
}

if (
    !isset($role_codes[$role_id]) ||
    !hash_equals($role_codes[$role_id], $registration_code)
) {
    send_json(422, [
        'ok' => false,
        'message' => 'Ο ρόλος ή ο ειδικός κωδικός εγγραφής δεν είναι σωστός.'
    ]);
}
// Αποθηκεύουμε μόνο hash. Δεν αποθηκεύουμε το αρχικό password.
$password_hash = password_hash($password, PASSWORD_DEFAULT);

$role = $role_id === 2 ? 'librarian' : 'member';

try {
    $id = insert_user($full_name, $email, $password_hash, $role_id);
    // Επιτυχία: απαντάμε με HTTP 201 και JSON.    
    /* Η συνάρτηση lastInsertId() επιστρέφει το ID του τελευταίου εγγραφέντος χρήστη στη βάση δεδομένων.
    Στη συνέχεια, δημιουργούμε ένα πίνακα με τα δεδομένα του νέου χρήστη και τον κωδικοποιούμε σε μορφή JSON για να τον επιστρέψουμε ως απάντηση. */
    send_json(201, [
        'ok' => true,
        'message' => 'Ο λογαριασμός δημιουργήθηκε.',
        'data' => ['id' => $id, 'full_name' => $full_name, 'email' => $email, 'role' => $role]
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    if ($e->getCode() === '23000') {
        send_json(409, ['ok' => false, 'message' => 'Το email υπάρχει ήδη.']);
    }
    send_json(500, ['ok' => false, 'message' => 'Πρόβλημα σύνδεσης ή αποθήκευσης.']);
}
