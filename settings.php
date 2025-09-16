<?php
// admin-settings.php
session_start();
include 'db.php';

// Get admin session info
$admin_id = $_SESSION['admin_id'] ?? null;

// If not logged in, redirect to login
if (!$admin_id) {
    header("Location: login.php");
    exit;
}

// Handle form submission
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get POST values
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Basic validation
    if (!$name || !$email || !$mobile || !$username || !$password) {
        $error = "All fields are required.";
    } else {
        // Hash password with MD5 (for compatibility), SHA256
        $password_md5 = md5($password);
        $password_sha256 = hash('sha256', $password);

        // Update admin table: change username, password, name, email, mobile (add columns if not exist)
        // Check if email/mobile columns exist; if not, try to add them
        $columns = [];
        $colRes = $conn->query("SHOW COLUMNS FROM admin");
        while ($row = $colRes->fetch_assoc()) {
            $columns[] = $row['Field'];
        }
        if (!in_array('email', $columns)) {
            $conn->query("ALTER TABLE admin ADD COLUMN email VARCHAR(128) DEFAULT NULL");
        }
        if (!in_array('mobile', $columns)) {
            $conn->query("ALTER TABLE admin ADD COLUMN mobile VARCHAR(32) DEFAULT NULL");
        }

        // Update the admin info (always update password, username, name, email, mobile)
        $stmt = $conn->prepare("UPDATE admin SET name=?, email=?, mobile=?, username=?, password=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $email, $mobile, $username, $password_md5, $admin_id); // save as MD5
        if ($stmt->execute()) {
            // Optionally, also store SHA256 if needed (for a different column, but you only have one password column)
            // If you want to use SHA256, change the binding to $password_sha256

            $_SESSION['admin_name'] = $name;
            $_SESSION['admin_username'] = $username;
            $success = "Settings updated successfully!";
        } else {
            $error = "Failed to update settings. Try again.";
        }
        $stmt->close();
    }
}

// Fetch latest admin data
$stmt = $conn->prepare("SELECT name, email, mobile, username FROM admin WHERE id=? LIMIT 1");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($name, $email, $mobile, $username);
$stmt->fetch();
$stmt->close();

// UI active menu
$activeMenu = 'settings';

include 'admin-header.php';
include 'admin-sidebar.php';
?>

<main id="mainContent" class="main-content" style="margin-left:250px; padding-top:70px; min-height:100vh;">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-10">
                <div class="card shadow stat-card p-4">
                    <h3 class="mb-3 text-primary"><i class="fas fa-cog me-2"></i> Admin Settings</h3>
                    <?php if($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                    <?php endif; ?>
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="post" autocomplete="off">
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="name"><i class="fa fa-user"></i> Name</label>
                            <input type="text" name="name" id="name" class="form-control" required value="<?= htmlspecialchars($name ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="email"><i class="fa fa-envelope"></i> Email</label>
                            <input type="email" name="email" id="email" class="form-control" required value="<?= htmlspecialchars($email ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="mobile"><i class="fa fa-phone"></i> Mobile</label>
                            <input type="text" name="mobile" id="mobile" class="form-control" required value="<?= htmlspecialchars($mobile ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="username"><i class="fa fa-user-lock"></i> Username</label>
                            <input type="text" name="username" id="username" class="form-control" required value="<?= htmlspecialchars($username ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold" for="password"><i class="fa fa-lock"></i> New Password</label>
                            <input type="password" name="password" id="password" class="form-control" required autocomplete="new-password">
                            <small class="text-muted">Enter your new password. Old password not required.</small>
                        </div>
                        <div class="mt-4 text-center">
                            <button type="submit" class="btn btn-primary px-5"><i class="fa fa-save me-2"></i> Update Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<footer id="footer"></footer>

<style>
    body { background: var(--body-bg); color: var(--body-color); }
    .main-content { transition:margin-left 0.2s; }
    .card { border-radius: 16px; box-shadow: 0 6px 32px rgba(37,99,235,.08); background: var(--card-bg);}
    .stat-card { padding:32px 0; margin-bottom:12px;}
    .form-label { color: var(--primary);}
    .btn-primary { background: var(--primary); border: none;}
</style>
<?php // End of page ?>