<?php
include 'header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('categories.php');
}

$id = $_GET['id'];

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_category'])) {
    $name = trim($_POST['name']);
    $image = $_POST['existing_image'];

    // Check for new URL or File (if we supported images fully, for now keeping simple logic)
    // If logic similar to product is desired:
    if (isset($_POST['image_url']) && !empty($_POST['image_url'])) {
        $image = $_POST['image_url'];
    }

    $stmt = $conn->prepare("UPDATE categories SET name=?, image=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $image, $id);

    if ($stmt->execute()) {
        set_flash_message('success', 'Category updated successfully.');
        redirect('categories.php');
    } else {
        $error = "Error updating category.";
    }
}

// Fetch Category
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();

if (!$category) {
    redirect('categories.php');
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Category</h2>
    <a href="categories.php" class="btn btn-secondary">Back to Categories</a>
</div>

<div class="card shadow rounded-4">
    <div class="card-body p-4">
        <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        
        <form action="edit_category.php?id=<?php echo $id; ?>" method="POST">
            <input type="hidden" name="existing_image" value="<?php echo escape($category['image']); ?>">
            
            <div class="mb-3">
                <label class="form-label">Category Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo escape($category['name']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Category Image URL (Optional)</label>
                <input type="url" name="image_url" class="form-control" value="<?php echo escape($category['image']); ?>">
                <?php if ($category['image']): ?>
                    <div class="mt-2">
                        <img src="<?php echo escape($category['image']); ?>" height="100" class="rounded">
                    </div>
                <?php endif; ?>
            </div>

            <button type="submit" name="update_category" class="btn btn-primary">Update Category</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>
