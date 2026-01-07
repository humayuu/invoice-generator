<?php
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
                    <div class="col-12 col-lg-8 d-flex">
                        <div class="card border shadow-none w-100">
                            <div class="card-body">
                                <form class="row g-3" enctype="multipart/form-data">
                                    <div class="col-12">
                                        <label class="form-label">Product Name</label>
                                        <input type="text" class="form-control" name="name" placeholder="Product name">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Product Code</label>
                                        <input type="text" class="form-control" name="code" placeholder="Product name">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Product Price</label>
                                        <input type="number" class="form-control" name="price"
                                            placeholder="Product name">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" rows="3" cols="3" name="description"
                                            placeholder="Product Description"></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Product Image</label>
                                        <input type="file" name="image" class="form-control">
                                    </div>
                                    <div class="col-12">
                                        <div>
                                            <button name="issSubmitted" class="btn btn-primary">Add Product</button>
                                            <a class="btn btn-outline-dark m-3" href="index.php">Cancel</a>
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
    </div>
</main>

<?php require './footer.php'; ?>