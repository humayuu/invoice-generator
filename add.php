<?php
require './config.php';
require './helper.php';
$database->checkUser('./login.php');


// Generate CSRF Token
if (empty($_SESSION['__csrf'])) {
    generateCSRFtoken();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['issSubmitted'])) {
    // Verify CSRF Token
    verifyCSRFtoken($_POST['__csrf']);

    $table = 'invoice_tbl';
    $invoiceNumber = trim($_POST['invoice_no']);
    $invoiceDescription = trim($_POST['description']);
    $invoiceDate = htmlspecialchars($_POST['invoice_date']);
    $invoiceDueDate = htmlspecialchars($_POST['invoice_due_date']);
    $subTotal = htmlspecialchars($_POST['subtotal']);
    $taxAmount = htmlspecialchars($_POST['tax_amount']);
    $totalAmount = (float)$subTotal + (float)$taxAmount;
    $status = 'active';
    $redirect = './invoice.php';
    $userId = $_SESSION['userId'];

    // Validation
    $isValidate = $database->validate([
        'invoice_no' => $invoiceNumber,
        'invoice_date' => $invoiceDate,
        'invoice_due_date' => $invoiceDueDate,
        'description' => $invoiceDescription,
        'subtotal' => $subTotal,
        'tax_amount' => $taxAmount,
    ]);


    $params = [
        'invoice_number' => $invoiceNumber,
        'invoice_date' => $invoiceDate,
        'due_date' => $invoiceDueDate,
        'invoice_description' => $invoiceDescription,
        'subtotal_amount' => $subTotal,
        'tax_amount' => $taxAmount,
        'total_amount' => $totalAmount,
        'status' => $status,
        'user_id' => $userId,
    ];

    if ($isValidate) {
        $database->create($table, $params, $redirect);
    }
}
require './header.php';
?>

<main class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Invoice<span class="text-primary">Generator</span></div>
    </div>
    <div class="card">
        <div class="card-header py-3">
            <h6 class="mb-0">Add Invoice</h6>

            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-lg-8 mx-auto">
                        <div class="card border shadow-none w-100">
                            <div class="card-body">
                                <?php if ($database->getErrors()) {
                                    foreach ($database->getErrors() as $error) {
                                        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
                                            . htmlspecialchars($error) .
                                            '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>';
                                    }
                                }
                                ?>
                                <form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>"
                                    class="row g-3">
                                    <input type="hidden" name="__csrf"
                                        value="<?= htmlspecialchars($_SESSION['__csrf']) ?>">
                                    <div class="col-12">
                                        <label class="form-label">invoice NO#</label>
                                        <input type="text" class="form-control" name="invoice_no"
                                            placeholder="Invoice No">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">invoice Date</label>
                                        <input type="date" class="form-control" name="invoice_date">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Due Date</label>
                                        <input type="date" class="form-control" name="invoice_due_date">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Invoice Description</label>
                                        <textarea class="form-control" name="description"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Sub Total</label>
                                        <input type="number" class="form-control" name="subtotal"
                                            placeholder="Sub Total">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Tax Amount</label>
                                        <input type="number" class="form-control" name="tax_amount"
                                            placeholder="Tax Amount">
                                    </div>
                                    <div class="col-12">
                                        <div>
                                            <button name="issSubmitted" class="btn btn-primary">Add Invoice</button>
                                            <a class="btn btn-outline-dark m-3" href="./invoice.php">Cancel</a>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    </div>
</main>

<?php require './footer.php'; ?>