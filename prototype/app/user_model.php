<?php
// Model: πρόσβαση στα δεδομένα χρηστών.
require_once __DIR__ . '/database.php';

/**
 * Επιστρέφει όλους τους χρήστες μαζί με το όνομα του ρόλου τους.
 *
 * @return array<int, array<string, mixed>>
 */
function list_users(): array
{
    $pdo = get_db_connection();

    $sql = 'SELECT u.id, u.full_name, u.email, u.role_id,
                   r.name AS role, u.created_at
            FROM users u
            JOIN roles r ON r.id = u.role_id
            ORDER BY u.id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Αναζητά χρήστη με βάση το email.
 *
 * @param string $email
 * @return array<string, mixed>|false
 */
function find_user_by_email(string $email)
{
    $pdo = get_db_connection();

    $sql = 'SELECT u.id, u.full_name, u.email, u.password_hash,
                   u.role_id, r.name AS role
            FROM users u
            JOIN roles r ON r.id = u.role_id
            WHERE u.email = :email
            LIMIT 1';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $email]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

/**
 * Καταχωρίζει νέο χρήστη.
 *
 * @param string $full_name
 * @param string $email
 * @param string $password_hash
 * @param int $role_id
 * @return int
 */
function insert_user(
    string $full_name,
    string $email,
    string $password_hash,
    int $role_id = 1
): int {
    $pdo = get_db_connection();

    $sql = 'INSERT INTO users (full_name, email, password_hash, role_id)
            VALUES (:full_name, :email, :password_hash, :role_id)';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'full_name' => $full_name,
        'email' => $email,
        'password_hash' => $password_hash,
        'role_id' => $role_id,
    ]);

    return (int) $pdo->lastInsertId();
}