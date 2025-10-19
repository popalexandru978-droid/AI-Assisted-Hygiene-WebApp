<?php
include('../includes/header.php');
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Forgot Password</h2>
    <form action="/bobhygene/controllers/reset_password.php" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
    </form>
</div>

<?php
include('../includes/footer.php');
?>