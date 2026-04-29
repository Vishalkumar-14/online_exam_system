<?php
session_start();

/* CLEAR ALL SESSION DATA */
$_SESSION = [];

/* DELETE SESSION COOKIE */
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        false,
        true
    );
}

/* DESTROY SESSION */
session_destroy();

/* FORCE NO CACHE AFTER LOGOUT */
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

/* REDIRECT TO LOGIN */
header("Location: login.php");
exit;
?>
