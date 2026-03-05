<?php
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

$conn = getDBConnection();
$message = '';
$error = '';

// Change user roles
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $u_id = (int)$_POST['user_id'];
    $new_role = $_POST['role'];
    
    // Don't let them change their own role
    if ($u_id == $_SESSION['user_id']) {
        $error = "You cannot change your own role.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->bind_param("si", $new_role, $u_id);
        if ($stmt->execute()) {
            $message = "User role updated successfully!";
        } else {
            $error = "Failed to update role: " . $conn->error;
        }
    }
}

// Delete a user
if (isset($_GET['delete'])) {
    $u_id = (int)$_GET['delete'];
    if ($u_id == $_SESSION['user_id']) {
        $error = "You cannot delete yourself.";
    } else {
        // Check if they have any orders first
        $check = $conn->query("SELECT id FROM orders WHERE user_id = $u_id");
        if ($check->num_rows > 0) {
            $error = "Cannot delete user with existing orders. Consider changing their status or role instead.";
        } else {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $u_id);
            if ($stmt->execute()) {
                $message = "User deleted successfully.";
            } else {
                $error = "Failed to delete user.";
            }
        }
    }
}

// Add a new user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password_hash, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $first_name, $last_name, $email, $password_hash, $role);
        
        if ($stmt->execute()) {
            $message = "New user created successfully!";
        } else {
            if ($conn->errno == 1062) {
                $error = "Error: Email already exists.";
            } else {
                $error = "Error creating user: " . $conn->error;
            }
        }
        $stmt->close();
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1>User Management</h1>
    <div>
        <button onclick="document.getElementById('addUserModal').style.display='flex'" class="btn btn-primary">Add New User</button>
        <a href="index.php" class="btn btn-outline">Back to Dashboard</a>
    </div>
</div>

<!-- Add User Modal -->
<div id="addUserModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center; backdrop-filter: blur(5px);">
    <div class="card" style="width: 90%; max-width: 500px; padding: 2rem;">
        <h2>Add New User</h2>
        <form method="POST">
            <input type="hidden" name="add_user" value="1">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" required class="form-control" style="width: 100%;">
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" required class="form-control" style="width: 100%;">
                </div>
            </div>
            <div class="form-group" style="margin-top: 1rem;">
                <label>Email Address</label>
                <input type="email" name="email" required class="form-control" style="width: 100%;">
            </div>
            <div class="form-group" style="margin-top: 1rem;">
                <label>Password</label>
                <input type="password" name="password" required class="form-control" style="width: 100%;">
            </div>
            <div class="form-group" style="margin-top: 1rem;">
                <label>Role</label>
                <select name="role" required class="form-control" style="width: 100%;">
                    <option value="customer">Customer</option>
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-top: 2rem;">
                <button type="button" onclick="document.getElementById('addUserModal').style.display='none'" class="btn btn-outline">Cancel</button>
                <button type="submit" class="btn btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>

<script>
// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target == document.getElementById('addUserModal')) {
        document.getElementById('addUserModal').style.display = 'none';
    }
}
</script>

<?php if ($message): ?>
    <div class="alert alert-success mt-2 mb-2"><?= $message ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error mt-2 mb-2"><?= $error ?></div>
<?php endif; ?>

<div class="card">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--text-muted);">
                <th style="padding: 1rem;">User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Joined</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 1rem;">#<?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                            <input type="hidden" name="update_role" value="1">
                            <select name="role" class="form-control" style="font-size: 0.8rem; padding: 0.2rem; width: auto; display: inline-block;" onchange="this.form.submit()">
                                <option value="customer" <?= $u['role'] == 'customer' ? 'selected' : '' ?>>Customer</option>
                                <option value="staff" <?= $u['role'] == 'staff' ? 'selected' : '' ?>>Staff</option>
                                <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <a href="users.php?delete=<?= $u['id'] ?>" style="color: var(--danger); font-size: 0.8rem;" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php 
closeDBConnection($conn);
include '../includes/footer.php'; 
?>
