<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';

redirectIfLoggedIn();

$email = '';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];

        header('Location: dashboard.php');
        exit;
    }

    // Eén melding voor een onbekend adres en een fout wachtwoord.
    $error = 'Deze gegevens kloppen niet.';
}

$flash = pullFlash();
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inloggen</title>
</head>
<body>
<h1>Inloggen</h1>

<?php if ($flash): ?>
    <p><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<?php if ($error): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <label for="email">E-mail</label><br>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required><br>

    <label for="password">Wachtwoord</label><br>
    <input type="password" name="password" id="password" required><br>

    <button>Inloggen</button>
</form>

<p>Nog geen account? <a href="register.php">Registreer</a></p>
</body>
</html>
