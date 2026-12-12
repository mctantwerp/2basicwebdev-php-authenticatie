<?php
require __DIR__ . '/includes/auth.php';

// Alleen via POST: met een GET kan elke andere site je uitloggen.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
}

header('Location: login.php');
exit;
