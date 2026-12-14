<?php
/**
 * Summary of send_json
 * @param int $status
 * @param array $response
 * @return void
 * Στέλνει μια απάντηση σε μορφή JSON με τον καθορισμένο HTTP status code και περιεχόμενο.
 * Ορίζει τους κατάλληλους HTTP headers για JSON, αποτρέπει την αποθήκευση στην cache 
 * και προσθέτει το header X-Content-Type-Options για να μειώσει τον κίνδυνο MIME type sniffing.
 * Τέλος, τερματίζει την εκτέλεση του script με exit.
 */
function send_json(int $status, array $response): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
}
