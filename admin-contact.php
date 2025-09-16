<?php
// Handle AJAX delete first to ensure a clean JSON response
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    include 'db.php';
    $id = intval($_POST['id']);
    // Use a prepared statement to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        // Echo an error message for debugging
        echo json_encode(["success" => false, "error" => $conn->error]);
    }
    $stmt->close();
    $conn->close();
    exit; // Stop further script execution
}

// Now include the files and proceed with the rest of the page
include 'db.php';
include 'admin-header.php';
$activeMenu = 'contact'; // Set active menu for Contact Manage
include 'admin-sidebar.php';

// Fetch all contacts for the table
$contacts = [];
$result = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}
?>

<style>
    :root {
        --sidebar-width: 280px;
        --sidebar-collapsed-width: 70px;
        --header-height: 70px;
        --body-bg: #f7f8fa;
        --card-bg: #fff;
        --card-border: #e3e7ee;
        --body-color: #222;
        --search-bg: #f4f7fb;
        --primary: #377dff;
        --danger: #ee4444;
        --transition: all 0.3s;
    }
    [data-theme="dark"] {
        --body-bg: #171f2f;
        --card-bg: #24344d;
        --search-bg: #182236;
        --body-color: #e9ecef;
        --card-border: #344b6b;
    }
    body {
        background: var(--body-bg);
        color: var(--body-color);
        font-family: 'Poppins', sans-serif;
        transition: background 0.3s, color 0.3s;
        min-height: 100vh;
        overflow-x: hidden;
    }
    .main-content {
        margin-left: var(--sidebar-width);
        margin-top: var(--header-height);
        padding: 32px 24px 0 24px;
        transition: var(--transition);
        min-height: calc(100vh - var(--header-height));
        background: var(--body-bg);
    }
    .main-content.collapsed {
        margin-left: var(--sidebar-collapsed-width);
    }
    .page-title {
        margin-bottom: 24px;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--body-color);
        letter-spacing: .5px;
    }
    .card {
        border-radius: 24px;
        box-shadow: 0 2px 16px rgba(20,40,80,0.08);
        border: none;
        background: var(--card-bg);
        color: var(--body-color);
        transition: background 0.3s, color 0.3s;
    }
    .section-title {
        font-weight: 700;
        font-size: 1.4rem;
        margin-bottom: 0;
    }
    .table-responsive {
        background: none;
        border-radius: 18px;
        padding: 0;
        border: none;
    }
    .table {
        border-collapse: separate;
        border-spacing: 0;
        background: inherit;
    }
    .table thead th {
        background-color: var(--search-bg);
        border-bottom: 1px solid var(--card-border);
        font-weight: 600;
        color: var(--body-color);
        padding: 16px 12px;
        font-size: 1.05rem;
    }
    .table tbody td {
        background: inherit !important;
        color: inherit !important;
        padding: 14px 10px;
        font-size: 1rem;
    }
    .table tbody tr:hover {
        background-color: var(--search-bg);
    }
    .btn-view {
        background: var(--primary);
        color: #fff;
        border-radius: 8px;
        border: none;
    }
    .btn-delete {
        background: var(--danger);
        color: #fff;
        border-radius: 8px;
        border: none;
    }
    .btn-view:hover,
    .btn-delete:hover {
        opacity: .87;
    }
    .modal .form-label {
        font-weight: 500;
    }
    .modal-content {
        background: var(--card-bg);
        color: var(--body-color);
        border-radius: 18px;
    }
    .modal-header, .modal-footer {
        border-color: var(--card-border);
    }
    .footer {
        margin-left: var(--sidebar-width);
        background: none;
        text-align: center;
        padding: 16px 0 8px 0;
        color: var(--body-color);
        transition: var(--transition);
    }
    .footer.collapsed {
        margin-left: var(--sidebar-collapsed-width);
    }
    #adminSidebar {
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        width: var(--sidebar-width);
        z-index: 1001;
        background: #182236;
        color: #fff;
        transition: width 0.3s;
        overflow-y: auto;
        overflow-x: hidden;
    }
    #adminSidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }
    /* Active sidebar menu item */
    #adminSidebar .sidebar-menu .sidebar-item.active,
    #adminSidebar .sidebar-menu .sidebar-item.active a,
    #adminSidebar .sidebar-menu .sidebar-item.active .sidebar-link {
        background-color: #0d1a3a !important;
        color: #fff !important;
        font-weight: 700;
        border-radius: 10px;
    }
    /* Responsive */
    @media (max-width: 1200px) {
        .main-content, .footer {
            margin-left: var(--sidebar-collapsed-width);
        }
        #adminSidebar {
            width: var(--sidebar-collapsed-width);
        }
    }
    @media (max-width: 991px) {
        .main-content, .footer {
            margin-left: 0;
        }
        #adminSidebar {
            left: -280px;
        }
        #adminSidebar.open {
            left: 0;
            width: var(--sidebar-width);
        }
    }
    @media (max-width: 576px) {
        .main-content {
            padding: 16px 2px 0 2px;
        }
        .card {
            padding: 10px;
        }
    }
</style>

<body>
    <div class="main-content" id="mainContent">
        <div class="page-title">
            Contact Management
        </div>
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-xl-12">
                    <div class="card p-4">
                        <h5 class="section-title mb-3">User Contact Requests</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Course</th>
                                        <th>Phone</th>
                                        <th>Message</th>
                                        <th>Date</th>
                                        <th style="width:135px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($contacts as $idx => $c): ?>
                                    <tr id="contact-row-<?=$c['id']?>">
                                        <td><?=($idx+1)?></td>
                                        <td><?=htmlspecialchars($c['name'])?></td>
                                        <td><?=htmlspecialchars($c['email'])?></td>
                                        <td><?=htmlspecialchars($c['course'])?></td>
                                        <td><?=htmlspecialchars($c['number'])?></td>
                                        <td>
                                            <button class="btn btn-sm btn-view" onclick="viewContact(<?= $c['id'] ?>)"><i class="fa fa-eye"></i> View</button>
                                        </td>
                                        <td><?=date('d M Y, h:i A', strtotime($c['created_at']))?></td>
                                        <td>
                                            <button class="btn btn-sm btn-delete" onclick="deleteContact(<?= $c['id'] ?>)"><i class="fa fa-trash"></i> Delete</button>
                                        </td>
                                    </tr>
                                    <?php endforeach;?>
                                </tbody>
                            </table>
                        </div>
                        <?php if(empty($contacts)): ?>
                            <div class="text-center text-muted p-4">No contact requests found.</div>
                        <?php endif;?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <?php foreach($contacts as $c): ?>
    <div class="modal fade" id="modalContact<?= $c['id'] ?>" tabindex="-1" aria-labelledby="modalContactLabel<?= $c['id'] ?>" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalContactLabel<?= $c['id'] ?>">Contact Message</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <strong>Name:</strong> <?=htmlspecialchars($c['name'])?><br>
                    <strong>Email:</strong> <?=htmlspecialchars($c['email'])?><br>
                    <strong>Course:</strong> <?=htmlspecialchars($c['course'])?><br>
                    <strong>Phone:</strong> <?=htmlspecialchars($c['number'])?><br>
                    <strong>Message:</strong>
                    <div class="mt-2 border rounded p-3"><?=htmlspecialchars($c['message'])?></div>
                    <strong>Date:</strong> <?=date('d M Y, h:i A', strtotime($c['created_at']))?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach;?>

    <!-- Footer -->
    <div class="footer" id="footer">
        <p>&copy; <?= date('Y') ?> Lakshana Sri Educational Academy. All rights reserved.</p>
        <p>Version 1.0.0</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewContact(id) {
            var modal = new bootstrap.Modal(document.getElementById('modalContact' + id));
            modal.show();
        }
        function deleteContact(id) {
            if (confirm("Are you sure you want to delete this contact request?")) {
                var formData = new FormData();
                formData.append('id', id);
                formData.append('action', 'delete');
                var req = new XMLHttpRequest();
                req.open('POST', '');
                req.onload = function() {
                    try {
                        var res = JSON.parse(req.responseText);
                        if (res.success) {
                            window.location.reload(); // Refresh the page after successful deletion
                        } else {
                            alert("Delete failed! " + (res.error ? "Error: " + res.error : ""));
                        }
                    } catch (e) {
                        alert("There was an error processing the response from the server.");
                        console.error("Failed to parse JSON response:", req.responseText);
                    }
                };
                req.send(formData);
            }
        }
        // Sidebar collapse/expand sync & mobile sidebar open
        document.addEventListener('DOMContentLoaded', function() {
            var sidebar = document.getElementById('adminSidebar');
            var mainContent = document.getElementById('mainContent');
            var footer = document.getElementById('footer');
            function updateLayout() {
                if(sidebar && sidebar.classList.contains('collapsed')) {
                    mainContent.classList.add('collapsed');
                    footer.classList.add('collapsed');
                } else {
                    mainContent.classList.remove('collapsed');
                    footer.classList.remove('collapsed');
                }
            }
            updateLayout();

            // If your sidebar uses a toggle button, handle mobile sidebar open/close
            var sidebarToggle = document.getElementById('sidebarToggle');
            if(sidebarToggle) {
                sidebarToggle.onclick = function() {
                    if(window.innerWidth < 992) {
                        sidebar.classList.toggle('open');
                    } else {
                        sidebar.classList.toggle('collapsed');
                        updateLayout();
                    }
                };
            }
            // Listen for transition to update layout
            if(sidebar) {
                sidebar.addEventListener('transitionend', updateLayout);
            }
        });
    </script>
</body>
</html>