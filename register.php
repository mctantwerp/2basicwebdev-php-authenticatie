<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/db.php';

redirectIfLoggedIn();

$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Dat is geen geldig e-mailadres.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Je wachtwoord moet minstens 8 tekens hebben.';
    }

    if ($errors === []) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors[] = 'Er bestaat al een account met dit e-mailadres.';
        }
    }

    if ($errors === []) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
        $stmt->execute([$email, $hash]);

        $_SESSION['flash'] = 'Je account is aangemaakt. Log nu in.';
        header('Location: login.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registreren</title>
</head>
<body>
<h1>Registreren</h1>

<?php if ($errors !== []): ?>
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post">
    <label for="email">E-mail</label><br>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required><br>

    <label for="password">Wachtwoord</label><br>
    <input type="password" name="password" id="password" minlength="8" required><br>

    <button>Account maken</button>
</form>

<p>Al een account? <a href="login.php">Log in</a></p>
</body>
</html>
