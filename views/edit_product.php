<!-- edit_product.php -->

<?php
session_start();
include "../core/functions.php";

if(!isset($_SESSION['user'])){
    header("Location: auth/login.php");
    exit();

} if($_SESSION['user']['role'] == 'user'){ 
        header("Location: auth/login.php");
    exit();

} 
require_once('../inc/header.php');

    showMessage();

$id = isset($_GET['id']) ? $_GET['id'] : NULL;

$product = getProductById($id);
?>





<div class="container mt-5">
    <h2 class="mb-4">Edit Product</h2>
    <form action="../handlers/product/edit_handler.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" step="0.01" class="form-control" value="<?= $product['price'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control" accept="image/*" value="<?= $product['image'] ?>">
            <small class="text-muted">Allowed formats: JPG, PNG, GIF</small>
        </div>

        <button type="submit" class="btn btn-primary">Edit</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once('../inc/footer.php');?>