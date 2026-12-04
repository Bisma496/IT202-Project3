<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function reply($ok, $message) {
    echo json_encode(['ok' => $ok, 'message' => $message]);
    exit;
}
try {
    require __DIR__ . '/db.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $message = $_POST['message'] ?? '';
        $stmt = $pdo->prepare('SELECT user_password FROM chat_users WHERE username = ?');
        $stmt->execute([$name]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$user || !password_verify($password, $user['user_password'])) {
            reply(false, 'Invalid username or password. Message was not updated.');
        }
        if (strlen($message) > 10000) reply(false, 'Message is too long.');
        $stmt = $pdo->prepare('UPDATE chat_users SET chat_message = ? WHERE username = ?');
        $stmt->execute([$message, $name]);
        reply(true, $stmt->rowCount() ? 'Message updated.' : 'Message unchanged.');
    }
    $name = trim($_GET['username'] ?? '');
    $stmt = $pdo->prepare('SELECT chat_message FROM chat_users WHERE username = ?');
    $stmt->execute([$name]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$user) reply(false, 'Username not found.');
    reply(true, $user['chat_message']);
} catch (PDOException $e) {
    http_response_code(500);
    reply(false, 'Database connection or query failed.');
}
