<?php

function generateCSRFtoken()
{
    if (session_status() === PHP_SESSION_NONE) session_start();

    // Generate CSRF Token
    if (empty($_SESSION['__csrf'])) {
        $_SESSION['__csrf'] = bin2hex(random_bytes(32));
    }
}


function verifyCSRFtoken($token)
{
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['__csrf']) && !hash_equals($_SESSION['__csrf'], $token)) {
        return true;
    }
    return false;
}