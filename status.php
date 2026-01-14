<?php
require './config.php';

$database->checkUser('./login.php');

// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_GET['id'])) {
    die("Invoice ID missing");
}

$invoiceId = (int)$_GET['id'];
$redirect = './invoice.php';

// Call the updated function
$database->statusUpdate('invoice_tbl', $invoiceId, $redirect);