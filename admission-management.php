<?php
// admission-management.php
// Admin - Admission Manage Page
include 'db.php';
$activeMenu = 'admission';
include 'admin-header.php';
include 'admin-sidebar.php';

// Fetch all admissions
$admissions = $conn->query("SELECT * FROM admissions ORDER BY submitted_at DESC");
?>

<main id="mainContent" class="main-content" style="margin-left:250px; padding-top:70px; min-height:100vh;">
    <div class="container-xl py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="section-title">Admission Management</div>
        </div>
        <div class="card p-4 mb-4">
            <h5 class="mb-3" style="color:#2563eb;font-weight:700;">Admission Applications</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle" id="admissionsTable">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>DOB</th>
                            <th>Gender</th>
                            <th>Address</th>
                            <th>Course</th>
                            <th>Department</th>
                            <th>Last School</th>
                            <th>10th Marksheet</th>
                            <th>12th Marksheet</th>
                            <th>ID Proof</th>
                            <th>Photo</th>
                            <th>Message</th>
                            <th>Submitted At</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $i=1; while($adm = $admissions->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($adm['full_name']) ?></td>
                            <td><?= htmlspecialchars($adm['email']) ?></td>
                            <td><?= htmlspecialchars($adm['phone']) ?></td>
                            <td><?= htmlspecialchars($adm['dob']) ?></td>
                            <td><?= htmlspecialchars(ucfirst($adm['gender'])) ?></td>
                            <td><?= htmlspecialchars($adm['address']) ?></td>
                            <td><?= htmlspecialchars($adm['course']) ?></td>
                            <td><?= htmlspecialchars($adm['department']) ?></td>
                            <td><?= htmlspecialchars($adm['last_school']) ?></td>
                            <td>
                                <?php if($adm['marksheet_10th']): ?>
                                    <a href="uploads/<?= htmlspecialchars($adm['marksheet_10th']) ?>" target="_blank" class="btn btn-sm btn-info">View</a>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <?php if($adm['marksheet_12th']): ?>
                                    <a href="uploads/<?= htmlspecialchars($adm['marksheet_12th']) ?>" target="_blank" class="btn btn-sm btn-info">View</a>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <?php if($adm['id_proof']): ?>
                                    <a href="uploads/<?= htmlspecialchars($adm['id_proof']) ?>" target="_blank" class="btn btn-sm btn-info">View</a>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td>
                                <?php if($adm['passport_photo']): ?>
                                    <a href="uploads/<?= htmlspecialchars($adm['passport_photo']) ?>" target="_blank" class="btn btn-sm btn-info">View</a>
                                <?php else: ?>—<?php endif; ?>
                            </td>
                            <td><?= nl2br(htmlspecialchars($adm['message'])) ?></td>
                            <td><?= date('d M Y H:i', strtotime($adm['submitted_at'])) ?></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Optional: Bootstrap JS for table responsiveness -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>