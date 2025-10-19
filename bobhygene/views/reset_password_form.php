<?php
include('../includes/header.php');
$token = isset($_GET['token']) ? $_GET['token'] : '';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Reset Password</h2>
    <form action="/bobhygene/controllers/update_password.php" method="POST">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
        <div class="mb-3">
            <label for="new_password" class="form-label">New Password</label>
            <input type="password" class="form-control" id="new_password" name="new_password" required>
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Reset Password</button>
    </form>
</div>

<script>
    document.getElementById('new_password').addEventListener('input', function () {
        const password = this.value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        if (password !== confirmPassword) {
            document.getElementById('confirm_password').setCustomValidity('Passwords do not match');
        } else {
            document.getElementById('confirm_password').setCustomValidity('');
        }
    });

    document.getElementById('confirm_password').addEventListener('input', function () {
        const password = document.getElementById('new_password').value;
        const confirmPassword = this.value;
        
        if (password !== confirmPassword) {
            this.setCustomValidity('Passwords do not match');
        } else {
            this.setCustomValidity('');
        }
    });
</script>

<?php
include('../includes/footer.php');
?>
