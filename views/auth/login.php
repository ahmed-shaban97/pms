<?php include "../../core/functions.php";
      showMessage()
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- ✅ Bootstrap CSS من CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- ✅ Login Form -->
    <div class="container py-5">
        <div class="signup-form bg-white p-4 rounded shadow-sm" style="max-width: 500px; margin: auto;">
            <h2 class="text-center mb-5">Login</h2>
            <form action="../../handlers/login_handler.php" method="POST">
                <div class="mb-4">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" name="email" class="form-control" id="email">
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password">
                </div>

                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <p class="text-center mt-5">
                Don't have an account? <a href="register.php">Register</a>
            </p>
        </div>
    </div>

    <!-- ✅ Bootstrap JS من CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- footer -->
    <?php include "../../inc/footer.php" ?>

</body>

</html>