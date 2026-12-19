
<?php
session_start();

function requireLogin() {

    if (!isset($_SESSION["user_id"])) {

        header("Location: /prototype/login.php");
        exit();
    }
}

function requireRole($role) {

    requireLogin();

    if ($_SESSION["role_id"] != $role) {

        http_response_code(403);
        exit("Forbidden Action");
    }
}
