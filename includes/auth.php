<?php
// Start de sessie, met een veilige sessie-cookie.
// Op PHP 8.6 staan HttpOnly en SameSite=Lax al standaard aan, op 8.5 of ouder niet.
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
]);

// De guard: bovenaan elke pagina die achter de login zit.
function requireLogin(): void
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Voor login.php en register.php: wie al ingelogd is, gaat naar het dashboard.
function redirectIfLoggedIn(): void
{
    if (isset($_SESSION['user_id'])) {
        header('Location: dashboard.php');
        exit;
    }
}

// Een flash message lezen en meteen weggooien. Zie Les 8.
function pullFlash(): ?string
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}
