<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin')) {
    header("Location: ../auth/login.php");
    exit();
}

$conn = getDBConnection();
$error = '';
$success = '';

// Handle Category Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $name = trim($_POST['name']);
        
        // Image Upload Helper
        $image_url = $_POST['current_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $target_dir = "../uploads/categories/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
            $file_name = uniqid() . "." . $file_extension;
            $target_file = $target_dir . $file_name;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = "uploads/categories/" . $file_name;
            }
        }

        if ($action === 'add') {
            if (empty($name)) {
                $error = "Category name is required.";
            } else {
                $stmt = $conn->prepare("INSERT INTO categories (name, image_url) VALUES (?, ?)");
                $stmt->bind_param("ss", $name, $image_url);
                if ($stmt->execute()) {
                    $success = "Category added successfully!";
                } else {
                    $error = "Error adding category: " . $conn->error;
                }
            }
        } elseif ($action === 'update') {
            if (empty($name)) {
                $error = "Category name is required.";
            } else {
                $stmt = $conn->prepare("UPDATE categories SET name = ?, image_url = ? WHERE id = ?");
                $stmt->bind_param("ssi", $name, $image_url, $_POST['id']);
                if ($stmt->execute()) {
                    $success = "Category updated successfully!";
                } else {
                    $error = "Error updating category: " . $conn->error;
                }
            }
        }
    }
}

// Handle Category Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $success = "Category deleted.";
    } else {
        $error = "Cannot delete category (it may contain products).";
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Category Management</h1>
    <a href="index.php" class="btn btn-outline">Back to Dashboard</a>
</div>

<?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
<?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 2rem;">
    <!-- Add form -->
    <div>
        <div class="card">
            <h3>Add New Category</h3>
            <form method="POST" enctype="multipart/form-data" style="margin-top: 1rem;">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Vintage Amps" required>
                </div>
                <div class="form-group">
                    <label>Category Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" class="btn" style="width: 100%;">Add Category</button>
            </form>
        </div>
    </div>

    <!-- Listing -->
    <div class="card">
        <h3>Existing Categories</h3>
        <table style="width: 100%; border-collapse: collapse; margin-top: 1rem;">
            <thead>
                <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted);">
                    <th style="padding: 1rem;">Image</th>
                    <th>ID</th>
                    <th>Name</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 1rem;">
                            <img src="../<?= $cat['image_url'] ?: 'assets/no-image.png' ?>" alt="<?= htmlspecialchars($cat['name']) ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td><?= $cat['id'] ?></td>
                        <td><?= htmlspecialchars($cat['name']) ?></td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                <button onclick='editCategory(<?= json_encode($cat) ?>)' class="btn btn-sm btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">Edit</button>
                                <a href="categories.php?delete=<?= $cat['id'] ?>" style="color: var(--danger); font-size: 0.9rem; padding: 0.3rem 0.6rem; border: 2px solid var(--danger); border-radius: 4px;" onclick="return confirm('Are you sure?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center; backdrop-filter: blur(5px);">
    <div class="card" style="width: 90%; max-width: 400px; padding: 2rem;">
        <h2>Edit Category</h2>
        <form id="editForm" method="POST" enctype="multipart/form-data" style="margin-top: 1rem;">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_id">
            <input type="hidden" name="current_image" id="edit_current_image">
            
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="name" id="edit_name" required class="form-control">
            </div>
            
            <div class="form-group">
                <label>Category Image</label>
                <input type="file" name="image" class="form-control">
                <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem;">Leave blank to keep current image</p>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="button" onclick="closeModal()" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Category</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCategory(cat) {
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('edit_id').value = cat.id;
    document.getElementById('edit_name').value = cat.name;
    document.getElementById('edit_current_image').value = cat.image_url || '';
}

function closeModal() {
    document.getElementById('editModal').style.display = 'none';
}

window.onclick = function(event) {
    if (event.target == document.getElementById('editModal')) {
        closeModal();
    }
}
</script>

<?php 
closeDBConnection($conn);
include '../includes/footer.php'; 
?>
