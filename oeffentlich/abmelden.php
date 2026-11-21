<?php
require_once __DIR__ . '/../einbindungen/authentifizierung.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
}

session_unset();
session_destroy();

// Session-Cookie explizit löschen
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

header('Location: login.php');
exit;
