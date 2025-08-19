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
?>


<div class="container mt-5">
    <h2 class="mb-4">Create Product</h2>
    <form action="../handlers/product/create_handler.php" method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <small class="text-muted">Allowed formats: JPG, PNG, GIF</small>
        </div>

        <button type="submit" class="btn btn-primary">Create</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once('../inc/footer.php');?>