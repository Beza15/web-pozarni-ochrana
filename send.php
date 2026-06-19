<?php
header('Content-Type: application/json');

// Povolení pouze POST požadavků
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

// 1. Ochrana "Honeypot": Pokud by útočník poslal pole "website", které v Reactu neexistuje, zahodíme to
if (!empty($data['website'])) {
    http_response_code(200); // Předstíráme úspěch, aby se bot nedozvěděl, že neuspěl
    exit;
}

if ($data && !empty($data['email']) && !empty($data['message'])) {
    
    // NASTAVENÍ E-MAILU
    $to = "Beza15@seznam.cz";
    $subject = "Nová poptávka z webu: " . htmlspecialchars($data['name']);
    
    // Obsah e-mailu
    $message = "Jméno: " . htmlspecialchars($data['name']) . "\n";
    $message .= "E-mail: " . htmlspecialchars($data['email']) . "\n";
    $message .= "Telefon: " . htmlspecialchars($data['phone']) . "\n\n";
    $message .= "Zpráva:\n" . htmlspecialchars($data['message']);
    
    // Hlavičky (důležité: From musí být e-mail běžící na vaší doméně, jinak to spadne do spamu)
    $headers = "From: web-formular@" . $_SERVER['HTTP_HOST'] . "\r\n" .
               "Reply-To: " . $data['email'] . "\r\n" .
               "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo json_encode(['status' => 'success']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'error']);
    }
} else {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Chybějící data']);
}