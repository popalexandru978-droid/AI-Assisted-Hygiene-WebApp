<?php
include('../config/baseConnecting.php');
session_start();


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$user_id = $_SESSION['user_id'];
if (!isset($user_id)) {
    die('Eroare: user_id lipsă din sesiune.');
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $image_size = $_FILES['image']['size'];
        $image_ext = strtolower(pathinfo($image_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');

        if (in_array($image_ext, $allowed_ext)) {
            if ($image_size <= 5000000) {
                $new_image_name = uniqid('', true) . '.' . $image_ext;
                $image_path = 'uploads/' . $new_image_name;

                if (move_uploaded_file($image_tmp, $image_path)) {
                    $query = "INSERT INTO products (title, category, price, image, quantity, user_id) 
                              VALUES ('$title', '$category', '$price', '$image_path', '$quantity', $user_id)";
                    if (mysqli_query($conn, $query)) {
                        echo "<div class='alert alert-success'>Product added successfully!</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>Failed to upload image.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Image size is too large. Maximum size is 5MB.</div>";
            }
        } else {
            echo "<div class='alert alert-danger'>Invalid image format. Only JPG, JPEG, PNG, and GIF are allowed.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>No image uploaded or there was an error with the upload.</div>";
    }
}

include('../includes/header.php');
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Add New Product</h1>
    <form method="POST" action="add_produs.php" enctype="multipart/form-data" class="mx-auto" style="max-width: 500px;">
        <div class="mb-3">
            <label for="title" class="form-label">Product Title:</label>
            <input type="text" id="title" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="category" class="form-label">Category:</label>
            <select id="category" name="category" class="form-select" required>
                <option value="">Select category</option>
                <option value="Igiena pielii">Igiena pielii</option>
                <option value="Igiena dentara">Igiena dentara</option>
                <option value="Igiena parului">Igiena parului</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price:</label>
            <input type="text" id="price" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity (ex: 75ml, 2 buc):</label>
            <input type="text" id="quantity" name="quantity" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image:</label>
            <div id="drop-area" class="border p-3 text-center">
                <p>Drag & drop an image here or click to upload</p>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                <img id="image-preview" src="#" alt="Preview" style="max-width: 100%; display: none;">
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100">Add Product</button>
    </form>
</div>

<script>
    const dropArea = document.getElementById('drop-area');
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');

    dropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropArea.classList.add('dragover');
    });

    dropArea.addEventListener('dragleave', () => {
        dropArea.classList.remove('dragover');
    });

    dropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dropArea.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file) {
            imageInput.files = e.dataTransfer.files;
            const reader = new FileReader();
            reader.onload = () => {
                imagePreview.src = reader.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    imageInput.addEventListener('change', () => {
        const file = imageInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = () => {
                imagePreview.src = reader.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    document.querySelector('form').addEventListener('submit', function (e) {
        const title = document.getElementById('title').value;
        const price = document.getElementById('price').value;
        const quantity = document.getElementById('quantity').value;

        if (!title || !price || !quantity) {
            e.preventDefault();
            alert('Toate câmpurile sunt obligatorii!');
        } else if (isNaN(price) || price <= 0) {
            e.preventDefault();
            alert('Prețul trebuie să fie un număr pozitiv!');
        }
    });
</script>

<?php include('../includes/footer.php'); ?>
