<?php
require 'vendor/autoload.php';
require './config.php';

use Dompdf\Dompdf;

$id = htmlspecialchars($_GET['id']);

$table = 'invoice_tbl';
$rows = '*';
$join = null;
$where = "invoice_id = $id";
$order = null;
$limit = null;

$invoice = $database->find($table, $rows, $join, $where, $order, $limit);

if (!$invoice) {
    die("Invoice not found");
}

// Build HTML with Bootstrap
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { padding: 20px; }
        .invoice-header { margin-bottom: 30px; }
        .table th { background-color: #343a40; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="invoice-header">
            <div class="row">
                <div class="col-6">
                    <h2>Your Company Name</h2>
                    <p>123 Business Street<br>City, Country<br>Phone: +1234567890<br>Email: info@company.com</p>
                </div>
                <div class="col-6 text-right">
                    <h1 class="text-primary">INVOICE</h1>
                    <p><strong>Invoice #:</strong> ' . htmlspecialchars($invoice['invoice_number']) . '<br>
                    <strong>Date:</strong> ' . htmlspecialchars($invoice['invoice_date']) . '<br>
                    <strong>Due Date:</strong> ' . htmlspecialchars($invoice['due_date']) . '<br>
                    <strong>Status:</strong> <span class="badge badge-' . ($invoice['status'] == 'paid' ? 'success' : 'warning') . '">' . htmlspecialchars(strtoupper($invoice['status'])) . '</span></p>
                </div>
            </div>
        </div>

        <!-- Invoice Description -->
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                <strong>Invoice Description</strong>
            </div>
            <div class="card-body">
                <p>' . nl2br(htmlspecialchars($invoice['invoice_description'])) . '</p>
            </div>
        </div>

        <!-- Amount Summary -->
        <div class="row">
            <div class="col-6 offset-6">
                <table class="table table-bordered">
                    <tr>
                        <td><strong>Subtotal:</strong></td>
                        <td class="text-right">$' . number_format($invoice['subtotal_amount'], 2) . '</td>
                    </tr>
                    <tr>
                        <td><strong>Tax:</strong></td>
                        <td class="text-right">$' . number_format($invoice['tax_amount'], 2) . '</td>
                    </tr>
                    <tr class="table-dark">
                        <td><strong>Total Amount:</strong></td>
                        <td class="text-right"><strong>$' . number_format($invoice['total_amount'], 2) . '</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-5">
            <p class="text-muted">Thank you for your business!</p>
            <small>Please make payment by ' . htmlspecialchars($invoice['due_date']) . '</small>
        </div>
    </div>
</body>
</html>';

// Generate PDF
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("invoice_" . $invoice['invoice_number'] . ".pdf");
