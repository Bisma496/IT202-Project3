<?php
$users = [];
$error = '';
try {
    require __DIR__ . '/db.php';
    $users = $pdo->query('SELECT username FROM chat_users ORDER BY username')->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $error = 'Unable to load users. Check the database configuration.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Simple Chat Application</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>
<main>
<h1>Simple Chat Application</h1>
<section><h2>Available users</h2>
<p><?= htmlspecialchars($error ?: implode(', ', $users), ENT_QUOTES, 'UTF-8') ?></p></section>
<section><h2>Send a message</h2>
<form id="sendForm">
<label for="username">Username</label><input id="username" required>
<label for="password">Password</label><input id="password" type="password" required>
<label for="message">Chat message (sent as you type)</label><textarea id="message" rows="5"></textarea>
<button type="submit">Send</button><p id="sendStatus" role="status"></p>
</form></section>
<section><h2>Listen to a user</h2>
<form id="listenForm"><label for="listenName">Username to listen to</label><input id="listenName" required>
<button type="submit">Listen</button></form>
<label for="received">Received message</label><textarea id="received" rows="5" readonly></textarea>
<p id="listenStatus" role="status"></p></section>
</main></body></html>
