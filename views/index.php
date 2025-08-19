<?php session_start();
require_once('../core/functions.php');

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit();
} else {
?>
<!-- index.php -->
<?php require_once('../core/validation.php'); ?>

<?php require_once('../inc/header.php'); ?>
<?php
    include_once __DIR__ . "/../core/functions.php";
    showMessage();
?>
<!-- Header -->
<header class="position-relative text-white text-center py-5 w-100" style="overflow:hidden;">
    <video autoplay muted loop playsinline class="position-absolute top-0 start-0 w-100 h-100"
        style="z-index:-1; filter: brightness(60%); object-fit: cover;">
        <source src="../assets/video.mp4" type="video/mp4">
    </video>
    <div class="container px-4 px-lg-5 my-5">
        <h1 class="display-4 fw-bolder">Elevate Your Shopping</h1>
        <p class="lead fw-normal text-white-50 mb-4">Experience fashion like never before</p>
        <a href="index.php" class="btn btn-primary btn-lg">Explore Now</a>
    </div>
</header>

<?php if ($_SESSION['user']['role'] == 'admin'): ?>
<!-- Create Product -->
<div class="container mt-4">
    <div class="d-flex justify-content-end">
        <a href="create_product.php" class="btn btn-success">
            + Create Product
        </a>
    </div>
</div>
<?php endif ?>

<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">

            <?php foreach (getProduct() as $product): ?>
            <div class="col mb-5">
                <div class="card h-100" style="width: 100%; max-width: 300px;">
                    <div
                        style="width:100%; height:250px; display:flex; align-items:center; justify-content:center; background:#f8f9fa;">
                        <img class="card-img-top" src="../<?= $product['image'] ?>" alt="..."
                            style="max-width:100%; max-height:100%; object-fit:contain;" />
                    </div>

                    <div class="card-body p-4">
                        <div class="text-center">
                            <h5 class="fw-bolder"><?= $product['name'] ?></h5>
                            $<?= $product['price'] ?>
                        </div>
                    </div>

                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <a class="btn btn-outline-dark" href="#">Add to Cart</a>
                            <?php if ($_SESSION['user']['role'] == 'admin'): ?>
                            <a class="btn btn-warning" href="edit_product.php?id=<?= $product['id'] ?>">Edit</a>
                            <form action="../handlers/product/delete_product.php" method="POST" class="m-0 p-0">
                                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this product?');">Delete</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>

            <?php endforeach ?>

        </div>
    </div>
</section>

<?php require_once('../inc/footer.php');
} ?>