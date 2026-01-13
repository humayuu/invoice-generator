<?php
require './config.php';

$serialNumber = 1;
$table = 'invoice_tbl';
$rows = "*";
$join = null;
$where = "user_id = " . $_SESSION['userId'];
$order = 'invoice_id DESC';
$limit = null;

$invoices = $database->all($table, $rows, $join, $where, $order, $limit);
require './header.php';
?>

<main class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="breadcrumb-title pe-3">Invoice<span class="text-primary">Generator</span></div>
    </div>
    <div class="card">
        <div class="card-header py-3">
            <h6 class="mb-0">All Invoice</h6>
            <?php if ($database->getErrors()) {
                foreach ($database->getErrors() as $error) {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
                        . htmlspecialchars($error) .
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>';
                }
            }
            ?>

            <div class="card-body">
                <div class="row">
                    <div class="col-12 col-lg-12 d-flex">
                        <div class="card border shadow-none w-100">
                            <div class="card-body">
                                <?php if ($invoices): ?>
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Invoice Number</th>
                                                <th scope="col">Invoice Date</th>
                                                <th scope="col">Invoice Due Date</th>
                                                <th scope="col">Total Amount</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($invoices as $invoice): ?>
                                                <tr>
                                                    <th scope="row"><?= $serialNumber++ ?></th>
                                                    <td><?= htmlspecialchars($invoice['invoice_number']) ?></td>
                                                    <td><?= htmlspecialchars($invoice['invoice_date']) ?></td>
                                                    <td><?= htmlspecialchars($invoice['due_date']) ?></td>
                                                    <td>$<?= htmlspecialchars($invoice['total_amount']) ?></td>
                                                    <td class="fs-4">
                                                        <?php if (htmlspecialchars($invoice['status']) == 'active'): ?>
                                                            <span class="badge text-bg-primary">Active</span>
                                                        <?php else: ?>
                                                            <span class="badge text-bg-danger">Inactive</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-3 fs-5">
                                                            <!-- invoice pdf Button -->
                                                            <a href="./invoice_pdf.php?id=<?= htmlspecialchars($invoice['invoice_id']) ?>"
                                                                class="text-dark" data-bs-toggle="tooltip"
                                                                data-bs-placement="bottom" title="Invoice pdf">
                                                                <i class="bi bi-receipt"></i>
                                                            </a>
                                                            <!-- Edit Button -->
                                                            <a href="./edit.php?id=<?= htmlspecialchars($invoice['invoice_id']) ?>"
                                                                class="text-primary" data-bs-toggle="tooltip"
                                                                data-bs-placement="bottom" title="Edit info">
                                                                <i class="bi bi-pencil-fill"></i>

                                                                <?php
                                                                $icon = ($invoice['status'] == 'active') ? 'hand-thumbs-up' : 'hand-thumbs-down';
                                                                $class = ($invoice['status'] == 'active') ? 'primary' : 'dark';
                                                                ?>
                                                            </a> <!-- status Button -->
                                                            <a href="./status.php?id=<?= htmlspecialchars($invoice['invoice_id']) ?>"
                                                                class="text-<?= $class ?>" data-bs-toggle="tooltip"
                                                                data-bs-placement="bottom" title="status update">
                                                                <i class="bi bi-<?= $icon ?>-fill"></i>
                                                            </a>

                                                            <!-- Delete Button -->
                                                            <a href="./delete.php?id=<?= htmlspecialchars($invoice['invoice_id']) ?>"
                                                                onclick="return confirm('Are your sure?')" class="text-danger"
                                                                data-bs-toggle="tooltip" data-bs-placement="bottom"
                                                                title="Delete">
                                                                <i class="bi bi-trash-fill"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <div class="alert alert-danger">
                                        No Invoice Found!
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
    </div>
    </div>
</main>

<?php
require './footer.php';
?>