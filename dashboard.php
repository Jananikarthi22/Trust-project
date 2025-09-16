<?php
// dashboard.php
$activeMenu = 'dashboard';
include 'admin-header.php';
include 'admin-sidebar.php';
include 'db.php';

// Fetch statistics for summary cards
$admission_count = $conn->query("SELECT COUNT(*) AS c FROM admissions")->fetch_assoc()['c'];
$course_count = $conn->query("SELECT COUNT(*) AS c FROM departments")->fetch_assoc()['c'];
$college_count = $conn->query("SELECT COUNT(*) AS c FROM colleges")->fetch_assoc()['c'];
$testimonial_count = $conn->query("SELECT COUNT(*) AS c FROM testimonials")->fetch_assoc()['c'];
$gallery_count = $conn->query("SELECT COUNT(*) AS c FROM images")->fetch_assoc()['c'] + $conn->query("SELECT COUNT(*) AS c FROM videos")->fetch_assoc()['c'];
$scholarship_count = $conn->query("SELECT COUNT(*) AS c FROM scholarships")->fetch_assoc()['c'];
$scholar_app_count = $conn->query("SELECT COUNT(*) AS c FROM scholarship_applications")->fetch_assoc()['c'];
$contact_count = $conn->query("SELECT COUNT(*) AS c FROM contacts")->fetch_assoc()['c'];

// Recent Admissions
$recent_admissions = $conn->query("SELECT * FROM admissions ORDER BY submitted_at DESC LIMIT 5");

// Recent Testimonials
$recent_testimonials = $conn->query("SELECT * FROM testimonials ORDER BY id DESC LIMIT 3");

// Recent Scholarship Applications
$recent_scholar_apps = $conn->query("SELECT a.*, s.title AS scholarship_title FROM scholarship_applications a LEFT JOIN scholarships s ON a.scholarship_id = s.id ORDER BY a.submitted_at DESC LIMIT 3");
?>

<main id="mainContent" class="main-content" style="margin-left:250px; padding-top:70px; min-height:100vh;">
    <div class="container-fluid py-5">
        <div class="row g-4 mb-4">
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card text-center">
                    <div class="stat-icon bg-primary"><i class="fas fa-user-graduate"></i></div>
                    <div class="stat-value"><?= $admission_count ?></div>
                    <div class="stat-label">Admissions</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card text-center">
                    <div class="stat-icon bg-info"><i class="fas fa-book"></i></div>
                    <div class="stat-value"><?= $course_count ?></div>
                    <div class="stat-label">Departments</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card text-center">
                    <div class="stat-icon bg-secondary"><i class="fas fa-school"></i></div>
                    <div class="stat-value"><?= $college_count ?></div>
                    <div class="stat-label">Colleges</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card text-center">
                    <div class="stat-icon bg-warning"><i class="fas fa-star"></i></div>
                    <div class="stat-value"><?= $testimonial_count ?></div>
                    <div class="stat-label">Testimonials</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card text-center">
                    <div class="stat-icon bg-success"><i class="fas fa-image"></i></div>
                    <div class="stat-value"><?= $gallery_count ?></div>
                    <div class="stat-label">Gallery Items</div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4 col-6">
                <div class="card stat-card text-center">
                    <div class="stat-icon bg-pink"><i class="fas fa-award"></i></div>
                    <div class="stat-value"><?= $scholarship_count ?></div>
                    <div class="stat-label">Scholarships</div>
                </div>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-xl-4">
                <div class="card recent-card h-100">
                    <div class="recent-header"><i class="fas fa-user-graduate me-2"></i> Recent Admissions</div>
                    <div class="recent-body">
                        <?php while($adm = $recent_admissions->fetch_assoc()): ?>
                        <div class="recent-item">
                            <strong><?= htmlspecialchars($adm['full_name']) ?></strong>
                            <span class="badge bg-primary"><?= htmlspecialchars($adm['course']) ?></span>
                            <span class="text-muted small"><?= date('d M Y', strtotime($adm['submitted_at'])) ?></span>
                        </div>
                        <?php endwhile; ?>
                        <?php if ($admission_count == 0): ?>
                        <div class="text-muted">No admissions yet.</div>
                        <?php endif; ?>
                    </div>
                    <div class="recent-footer">
                        <a href="admission-management.php" class="btn btn-outline-primary btn-sm w-100">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card recent-card h-100">
                    <div class="recent-header"><i class="fas fa-star me-2"></i> Recent Testimonials</div>
                    <div class="recent-body">
                        <?php while($testi = $recent_testimonials->fetch_assoc()): ?>
                        <div class="recent-item">
                            <strong><?= htmlspecialchars($testi['student_name']) ?></strong>
                            <span class="badge bg-warning"><?= htmlspecialchars($testi['student_course']) ?></span>
                            <span class="text-muted small"><?= number_format($testi['star_rate'],1) ?> <i class="fa fa-star text-warning"></i></span>
                        </div>
                        <?php endwhile; ?>
                        <?php if ($testimonial_count == 0): ?>
                        <div class="text-muted">No testimonials yet.</div>
                        <?php endif; ?>
                    </div>
                    <div class="recent-footer">
                        <a href="admin-testimonial.php" class="btn btn-outline-warning btn-sm w-100">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-12 col-xl-4">
                <div class="card recent-card h-100">
                    <div class="recent-header"><i class="fas fa-award me-2"></i> Recent Scholarship Applications</div>
                    <div class="recent-body">
                        <?php while($app = $recent_scholar_apps->fetch_assoc()): ?>
                        <div class="recent-item">
                            <strong><?= htmlspecialchars($app['name']) ?></strong>
                            <span class="badge bg-pink"><?= htmlspecialchars($app['scholarship_title']) ?></span>
                            <span class="text-muted small"><?= htmlspecialchars($app['status']) ?></span>
                        </div>
                        <?php endwhile; ?>
                        <?php if ($scholar_app_count == 0): ?>
                        <div class="text-muted">No applications yet.</div>
                        <?php endif; ?>
                    </div>
                    <div class="recent-footer">
                        <a href="scholarship-management.php" class="btn btn-outline-pink btn-sm w-100">View All</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-xl-6">
                <div class="card stat-card h-100 text-center">
                    <div class="stat-icon bg-cyan"><i class="fas fa-envelope"></i></div>
                    <div class="stat-value"><?= $contact_count ?></div>
                    <div class="stat-label">Contact Queries</div>
                    <div class="recent-footer mt-3">
                        <a href="admin-contact.php" class="btn btn-outline-info btn-sm w-50">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card stat-card h-100 text-center">
                    <div class="stat-icon bg-secondary"><i class="fas fa-image"></i></div>
                    <div class="stat-value"><?= $gallery_count ?></div>
                    <div class="stat-label">Gallery Items</div>
                    <div class="recent-footer mt-3">
                        <a href="gallery-management.php" class="btn btn-outline-success btn-sm w-50">View Gallery</a>
                    </div>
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
    .stat-icon { width:54px; height:54px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:2em; margin:0 auto 12px; color:#fff;}
    .stat-value { font-size:2.5em; font-weight:700; color:var(--primary);}
    .stat-label { font-size:1.1em; color:var(--secondary);}
    .bg-pink { background: var(--pink)!important;}
    .bg-cyan { background: var(--cyan)!important;}
    .recent-card { border-radius: 16px; box-shadow: 0 6px 32px rgba(37,99,235,.07); background: var(--card-bg);}
    .recent-header { font-weight:700; color:var(--primary); font-size:1.1em; padding:20px 16px 6px;}
    .recent-body { padding:0 16px 12px;}
    .recent-item { display:flex; align-items:center; justify-content:space-between; padding:11px 0; border-bottom:1px solid #eaeaea; font-size:1em;}
    .recent-item:last-child { border-bottom:none;}
    .recent-footer { padding:8px 16px 16px;}
    .btn-outline-pink { border-color: var(--pink); color: var(--pink); }
    .btn-outline-pink:hover { background: var(--pink); color: #fff;}
    @media (max-width:900px) {
        .main-content { margin-left:0 !important; padding-top:85px;}
        .container-fluid { padding:10px 8px;}
    }
    @media (max-width:600px) {
        .stat-card, .recent-card { padding:18px 5px;}
        .stat-value { font-size:1.5em;}
        .recent-header { font-size:1em;}
    }
</style>