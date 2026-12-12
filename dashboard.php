<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';

requireLogin();

// In de sessie staat alleen de id. De rest komt uit de database.
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// De user bestaat niet meer: sessie weg, terug naar de login.
if (!$user) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard</title>
</head>
<body>
<h1>My Dashboard</h1>
<p>Hallo <?= htmlspecialchars($user['email']) ?></p>

<form method="post" action="logout.php">
    <button>Uitloggen</button>
</form>
</body>
</html>
