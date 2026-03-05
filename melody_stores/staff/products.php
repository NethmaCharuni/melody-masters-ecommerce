<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header("Location: ../auth/login.php");
    exit();
}

$conn = getDBConnection();
$message = '';
$error = '';

// Add, change, or remove products
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        // Uploading the product image
        $image_url = $_POST['current_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $target_dir = "../uploads/products/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
            $file_name = uniqid() . "." . $file_extension;
            $target_file = $target_dir . $file_name;
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = "uploads/products/" . $file_name;
            }
        }

        // Uploading the digital file
        $digital_file_path = null;
        if (isset($_FILES['digital_file']) && $_FILES['digital_file']['error'] === 0) {
            $d_target_dir = "../uploads/digital/";
            if (!is_dir($d_target_dir)) {
                mkdir($d_target_dir, 0777, true);
            }
            $d_file_extension = pathinfo($_FILES["digital_file"]["name"], PATHINFO_EXTENSION);
            $d_file_name = uniqid() . "_digital." . $d_file_extension;
            $d_target_file = $d_target_dir . $d_file_name;
            
            if (move_uploaded_file($_FILES["digital_file"]["tmp_name"], $d_target_file)) {
                $digital_file_path = "uploads/digital/" . $d_file_name;
            }
        }

        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO products (category_id, sku, name, description, price, brand, stock_quantity, image_url, is_digital) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $cat_id = $_POST['category_id'] ?: null;
            $is_digital = isset($_POST['is_digital']) ? 1 : 0;
            $stmt->bind_param("isssdsisi", $cat_id, $_POST['sku'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['brand'], $_POST['stock_quantity'], $image_url, $is_digital);
            
            if ($stmt->execute()) {
                $p_id = $stmt->insert_id;
                if ($is_digital && $digital_file_path) {
                    $d_stmt = $conn->prepare("INSERT INTO digital_products (product_id, file_path) VALUES (?, ?)");
                    $d_stmt->bind_param("is", $p_id, $digital_file_path);
                    $d_stmt->execute();
                }
                $message = "Product added successfully!";
            } else {
                $error = "Error adding product: " . $conn->error;
            }
        } elseif ($action === 'update') {
            $stmt = $conn->prepare("UPDATE products SET category_id = ?, sku = ?, name = ?, description = ?, price = ?, brand = ?, stock_quantity = ?, image_url = ?, is_digital = ? WHERE id = ?");
            $cat_id = $_POST['category_id'] ?: null;
            $is_digital = isset($_POST['is_digital']) ? 1 : 0;
            $stmt->bind_param("isssdsisii", $cat_id, $_POST['sku'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['brand'], $_POST['stock_quantity'], $image_url, $is_digital, $_POST['id']);
            
            if ($stmt->execute()) {
                $p_id = $_POST['id'];
                if ($is_digital && $digital_file_path) {
                    // Update or insert into digital_products
                    $check = $conn->query("SELECT product_id FROM digital_products WHERE product_id = $p_id");
                    if ($check->num_rows > 0) {
                        $d_stmt = $conn->prepare("UPDATE digital_products SET file_path = ? WHERE product_id = ?");
                        $d_stmt->bind_param("si", $digital_file_path, $p_id);
                    } else {
                        $d_stmt = $conn->prepare("INSERT INTO digital_products (product_id, file_path) VALUES (?, ?)");
                        $d_stmt->bind_param("is", $p_id, $digital_file_path);
                    }
                    $d_stmt->execute();
                }
                $message = "Product updated successfully!";
            } else {
                $error = "Error updating product: " . $conn->error;
            }
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt->bind_param("i", $_POST['id']);
            if ($stmt->execute()) {
                $message = "Product deleted successfully!";
            } else {
                $error = "Error deleting product: " . $conn->error;
            }
        }
    }
}

//show in the table
$res = $conn->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.name ASC");
$products = $res->fetch_all(MYSQLI_ASSOC);

$cat_res = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $cat_res->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>Staff: Product Management</h1>
    <div>
        <button onclick="openModal('add')" class="btn btn-primary">Add New Product</button>
        <a href="index.php" class="btn btn-outline">Back to Dashboard</a>
    </div>
</div>

<?php if ($message): ?>
    <div style="background: rgba(40, 167, 69, 0.1); color: #28a745; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid rgba(40, 167, 69, 0.2);">
        <?= $message ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div style="background: rgba(220, 53, 69, 0.1); color: #dc3545; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border: 1px solid rgba(220, 53, 69, 0.2);">
        <?= $error ?>
    </div>
<?php endif; ?>

<div class="card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted);">
                <th style="padding: 1rem;">Image</th>
                <th>SKU</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 1rem;">
                        <img src="../<?= $p['image_url'] ?: 'assets/no-image.png' ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                    </td>
                    <td><?= htmlspecialchars($p['sku']) ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($p['cat_name']) ?></td>
                    <td>£<?= number_format($p['price'], 2) ?></td>
                    <td>
                        <span style="color: <?= $p['stock_quantity'] < 5 ? 'var(--danger)' : 'var(--text-light)' ?>;">
                            <?= $p['stock_quantity'] ?>
                        </span>
                    </td>
                    <td>
                        <span style="font-size: 0.8rem; background: rgba(255,158,11,0.1); padding: 0.2rem 0.5rem; border-radius: 4px;">
                            <?= $p['is_digital'] ? 'DIGITAL' : 'PHYSICAL' ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <button onclick='editProduct(<?= json_encode($p) ?>)' class="btn btn-sm btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">Edit</button>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display: inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; color: var(--danger); border-color: var(--danger);">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Product Modal -->
<div id="productModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center; backdrop-filter: blur(5px);">
    <div class="card" style="width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto; padding: 2rem;">
        <h2 id="modalTitle">Add Product</h2>
        <form id="productForm" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" id="formAction" value="add">
            <input type="hidden" name="id" id="productId">
            <input type="hidden" name="current_image" id="currentImage">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="name" id="p_name" required class="form-control" style="width: 100%;">
                </div>
                <div class="form-group">
                    <label>SKU</label>
                    <input type="text" name="sku" id="p_sku" required class="form-control" style="width: 100%;">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" id="p_category" class="form-control" style="width: 100%;">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Brand</label>
                    <input type="text" name="brand" id="p_brand" class="form-control" style="width: 100%;">
                </div>
                <div class="form-group">
                    <label>Price (£)</label>
                    <input type="number" step="0.01" name="price" id="p_price" required class="form-control" style="width: 100%;">
                </div>
                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" name="stock_quantity" id="p_stock" required class="form-control" style="width: 100%;">
                </div>
            </div>

            <div class="form-group" style="margin-top: 1rem;">
                <label>Description</label>
                <textarea name="description" id="p_description" class="form-control" style="width: 100%; height: 100px;"></textarea>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1rem; align-items: center;">
                <div class="form-group" style="flex: 1;">
                    <label>Product Image</label>
                    <input type="file" name="image" class="form-control" style="width: 100%;">
                </div>
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 0.5rem; margin-top: 1.5rem; cursor: pointer;">
                        <input type="checkbox" name="is_digital" id="p_digital" onchange="toggleDigitalInput()"> Digital Product
                    </label>
                </div>
            </div>

            <div id="digital_file_section" style="display: none; margin-top: 1rem;">
                <div class="form-group">
                    <label>Digital Product File (PDF, Guide, etc.)</label>
                    <input type="file" name="digital_file" class="form-control" style="width: 100%;">
                    <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem;">Upload the actual file customers will download.</p>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="button" onclick="closeModal()" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">Save Product</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(action) {
    document.getElementById('productModal').style.display = 'flex';
    document.getElementById('formAction').value = action;
    document.getElementById('modalTitle').innerText = action === 'add' ? 'Add New Product' : 'Edit Product';
    document.getElementById('submitBtn').innerText = action === 'add' ? 'Add Product' : 'Update Product';
    if (action === 'add') {
        document.getElementById('productForm').reset();
        document.getElementById('productId').value = '';
        document.getElementById('currentImage').value = '';
    }
}

function closeModal() {
    document.getElementById('productModal').style.display = 'none';
}

function toggleDigitalInput() {
    const isDigital = document.getElementById('p_digital').checked;
    document.getElementById('digital_file_section').style.display = isDigital ? 'block' : 'none';
}

function editProduct(product) {
    openModal('update');
    document.getElementById('productId').value = product.id;
    document.getElementById('p_name').value = product.name;
    document.getElementById('p_sku').value = product.sku;
    document.getElementById('p_category').value = product.category_id || '';
    document.getElementById('p_brand').value = product.brand || '';
    document.getElementById('p_price').value = product.price;
    document.getElementById('p_stock').value = product.stock_quantity;
    document.getElementById('p_description').value = product.description || '';
    document.getElementById('p_digital').checked = product.is_digital == 1;
    document.getElementById('currentImage').value = product.image_url || '';
    toggleDigitalInput();
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('productModal')) {
        closeModal();
    }
}
</script>

<?php 
closeDBConnection($conn);
include '../includes/footer.php'; 
?>
