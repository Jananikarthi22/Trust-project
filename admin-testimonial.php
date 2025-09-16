<?php
$activeMenu = 'testimonial';
include 'admin-header.php';
include 'admin-sidebar.php';
include 'db.php'; // DB connection

// Helper to get YouTube video ID (needed for initial page load display)
function getYoutubeIdFromUrl($url) {
    if (preg_match('/youtu\.be\/([^\?&]+)/', $url, $matches)) return $matches[1];
    if (preg_match('/youtube\.com.*(?:\/|v=|\/embed\/|watch\?v=)([^\?&]+)/', $url, $matches)) return $matches[1];
    return '';
}

// Process form submissions (non-AJAX)
$action_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add/Edit/Delete action
    if (isset($_POST['save_testimonial'])) {
        // Create or Edit
        $id = isset($_POST['id']) && $_POST['id'] !== '' ? intval($_POST['id']) : null;
        $student_name = $_POST['student_name'];
        $student_course = $_POST['student_course'];
        $star_rate = floatval($_POST['star_rate']);
        $youtube_url = $_POST['youtube_url'];
        $testimonial_text = $_POST['testimonial_text'];
        $video_id = getYoutubeIdFromUrl($youtube_url);
        $thumbnail = $video_id ? "https://img.youtube.com/vi/$video_id/hqdefault.jpg" : '';

        if ($id) {
            // Edit
            $stmt = $conn->prepare("UPDATE testimonials SET student_name=?, student_course=?, star_rate=?, youtube_url=?, thumbnail=?, testimonial_text=? WHERE id=?");
            $stmt->bind_param("ssdsssi", $student_name, $student_course, $star_rate, $youtube_url, $thumbnail, $testimonial_text, $id);
            $success = $stmt->execute();
            $stmt->close();
            $action_message = $success ? 'Testimonial updated successfully!' : 'Failed to update testimonial.';
        } else {
            // Create
            $stmt = $conn->prepare("INSERT INTO testimonials (student_name, student_course, star_rate, youtube_url, thumbnail, testimonial_text) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsss", $student_name, $student_course, $star_rate, $youtube_url, $thumbnail, $testimonial_text);
            $success = $stmt->execute();
            $stmt->close();
            $action_message = $success ? 'Testimonial added successfully!' : 'Failed to add testimonial.';
        }
    }
    if (isset($_POST['delete_testimonial'])) {
        $id = intval($_POST['delete_id']);
        $stmt = $conn->prepare("DELETE FROM testimonials WHERE id=?");
        $stmt->bind_param("i", $id);
        $success = $stmt->execute();
        $stmt->close();
        $action_message = $success ? 'Testimonial deleted successfully!' : 'Failed to delete testimonial.';
    }
}

// Search functionality (non-AJAX)
$search_val = isset($_POST['search_testimonial']) ? $_POST['search_val'] : '';
$testimonials = [];
if ($search_val) {
    $search = $conn->real_escape_string($search_val);
    $result = $conn->query("SELECT * FROM testimonials WHERE student_name LIKE '%$search%' OR student_course LIKE '%$search%' OR testimonial_text LIKE '%$search%' ORDER BY id DESC");
    while($row = $result->fetch_assoc()) $testimonials[] = $row;
} else {
    $result = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");
    while($row = $result->fetch_assoc()) $testimonials[] = $row;
}

// For editing, populate modal form via PHP
$edit_mode = false;
$edit_data = [
    'id' => '',
    'student_name' => '',
    'student_course' => '',
    'star_rate' => '',
    'youtube_url' => '',
    'testimonial_text' => ''
];
if (isset($_POST['edit_testimonial'])) {
    $edit_id = intval($_POST['edit_id']);
    $stmt = $conn->prepare("SELECT * FROM testimonials WHERE id=?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $edit_mode = true;
        $edit_data = [
            'id' => $row['id'],
            'student_name' => $row['student_name'],
            'student_course' => $row['student_course'],
            'star_rate' => number_format($row['star_rate'], 1),
            'youtube_url' => $row['youtube_url'],
            'testimonial_text' => $row['testimonial_text']
        ];
    }
    $stmt->close();
}
?>

<main id="mainContent" class="main-content pt-5" style="margin-left:250px;">
    <div class="container-fluid pt-5">
        <div class="row g-4">
            <div class="col-xl-9 mx-auto">
                <div class="card p-4">
                    <?php if ($action_message): ?>
                        <div class="alert alert-info"><?= htmlspecialchars($action_message) ?></div>
                    <?php endif; ?>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 section-title" style="font-weight:600;font-size:2rem;">Testimonials</h5>
                        <button class="btn btn-primary" onclick="document.getElementById('testimonialModal').style.display='block'"><i class="fa fa-plus"></i> Add Testimonial</button>
                    </div>
                    <form method="post" class="mb-3 d-flex" style="max-width:300px;">
                        <input type="text" class="form-control search-bar" name="search_val" value="<?= htmlspecialchars($search_val) ?>" placeholder="Search Testimonials...">
                        <button type="submit" name="search_testimonial" class="btn btn-outline-primary ms-2">Search</button>
                        <?php if ($search_val): ?>
                            <a href="admin-testimonial.php" class="btn btn-outline-secondary ms-2">Clear</a>
                        <?php endif; ?>
                    </form>
                    <div id="testimonialsList">
                        <?php foreach($testimonials as $testi): ?>
                            <div class="testi-box" data-id="<?= $testi['id'] ?>">
                                <div class="row g-3">
                                    <div class="col-md-4 text-center">
                                        <?php if($testi['youtube_url']): 
                                            $vid_id = getYoutubeIdFromUrl($testi['youtube_url']);
                                            $thumb = $vid_id ? "https://img.youtube.com/vi/$vid_id/hqdefault.jpg" : $testi['thumbnail'];
                                        ?>
                                            <a href="<?= htmlspecialchars($testi['youtube_url']) ?>" target="_blank">
                                                <img src="<?= $thumb ?>" class="testi-video-thumb mb-2">
                                                <span class="btn btn-outline-primary btn-sm"><i class="fas fa-play"></i> Watch Video</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="mb-2">
                                            <span class="testi-box_name"><?= htmlspecialchars($testi['student_name']) ?></span>
                                            <span class="testi-box_desig ms-2"><?= htmlspecialchars($testi['student_course']) ?></span>
                                        </div>
                                        <div class="testi-box_review mb-2">
                                            <?php
                                            $stars = round($testi['star_rate']);
                                            for($i=1;$i<=5;$i++) {
                                                echo '<i class="fa fa-star'.($i<=$stars?'':' gray').' star"></i>';
                                            }
                                            ?>
                                            <span class="ms-2">(<?= number_format($testi['star_rate'],1) ?>)</span>
                                        </div>
                                        <div class="mb-2">
                                            <em><?= htmlspecialchars($testi['testimonial_text']) ?></em>
                                        </div>
                                        <form method="post" class="d-inline">
                                            <input type="hidden" name="edit_id" value="<?= $testi['id'] ?>">
                                            <button type="submit" name="edit_testimonial" class="btn btn-sm btn-warning me-2"><i class="fa fa-edit"></i> Edit</button>
                                        </form>
                                        <form method="post" class="d-inline" onsubmit="return confirm('Delete this testimonial?');">
                                            <input type="hidden" name="delete_id" value="<?= $testi['id'] ?>">
                                            <button type="submit" name="delete_testimonial" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php if (empty($testimonials)): ?>
                            <div class="alert alert-warning">No testimonials found.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<footer id="footer"></footer>

<!-- Modal as popup form, toggled by JS for add/edit -->
<div class="modal" tabindex="-1" id="testimonialModal" style="display:<?= ($edit_mode ? 'block' : 'none') ?>;background:rgba(0,0,0,.3);">
  <div class="modal-dialog">
    <form id="testimonialForm" method="post" autocomplete="off" style="background:#fff;border-radius:14px;" onsubmit="document.getElementById('testimonialModal').style.display='none'">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><?= $edit_mode ? 'Edit Testimonial' : 'Add Testimonial' ?></h5>
            <button type="button" class="btn-close" onclick="document.getElementById('testimonialModal').style.display='none'"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="testiId" name="id" value="<?= htmlspecialchars($edit_data['id']) ?>">
            <div class="mb-3">
                <label class="form-label">Student Name</label>
                <input type="text" id="testiName" name="student_name" class="form-control" required value="<?= htmlspecialchars($edit_data['student_name']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Student Course</label>
                <input type="text" id="testiCourse" name="student_course" class="form-control" required value="<?= htmlspecialchars($edit_data['student_course']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Star Rate <span class="text-muted">(out of 5)</span></label>
                <input type="number" step="0.1" min="1" max="5" id="testiRate" name="star_rate" class="form-control" required value="<?= htmlspecialchars($edit_data['star_rate']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">YouTube Video URL</label>
                <input type="url" id="testiYoutube" name="youtube_url" class="form-control" value="<?= htmlspecialchars($edit_data['youtube_url']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Testimonial Text</label>
                <textarea id="testiText" name="testimonial_text" class="form-control" rows="3" required><?= htmlspecialchars($edit_data['testimonial_text']) ?></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success" name="save_testimonial"><?= $edit_mode ? 'Update' : 'Save' ?></button>
          </div>
        </div>
    </form>
  </div>
</div>

<style>
    .main-content { transition:margin-left 0.2s; }
    .dashboard-header { display:none !important; }
    .section-title { font-weight: 600; font-size: 2rem; margin-bottom: 28px; }
    .card { border-radius: 14px; box-shadow: 0 1px 6px rgba(0,0,0,0.04); }
    .testi-table th, .testi-table td { vertical-align: middle; }
    .testi-video-thumb { width: 120px; height: 80px; object-fit:cover; border-radius:8px; }
    .form-control, .btn { border-radius:8px; }
    .search-bar { max-width: 180px; }
    .modal .form-label { font-weight: 500; }
    .star { color: #0D5EF4; font-size:18px; }
    .star.gray { color: #d1d5db; }
    .testi-box { background: #fff; border-radius:14px; box-shadow:0 4px 16px rgba(37,99,235,.09); margin-bottom:18px; padding:24px; }
    .testi-box .testi-box_name { font-weight:600; color:#0D5EF4; font-size:1.1em;}
    .testi-box .testi-box_desig { font-size:0.97em; color:#444;}
    .testi-box_review { margin-top:6px; font-size:1em;}
    .modal { position:fixed;left:0;top:0;width:100vw;height:100vh;z-index:1050;display:none;align-items:center;justify-content:center;}
    .modal.show { display:flex !important; }
</style>

<script>
    // Open modal for add
    function openTestimonialModal(type, id='', name='', course='', rate='', youtube='', text='') {
        document.getElementById('testimonialForm').reset();
        document.getElementById('testimonialModal').style.display='block';
        document.getElementById('testiId').value = id;
        document.getElementById('testiName').value = name;
        document.getElementById('testiCourse').value = course;
        document.getElementById('testiRate').value = rate;
        document.getElementById('testiYoutube').value = youtube;
        document.getElementById('testiText').value = text;
    }
    // Close modal on click outside
    window.onclick = function(event) {
        var modal = document.getElementById('testimonialModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>