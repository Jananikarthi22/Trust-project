<?php
$activeMenu = 'gallery';
include 'admin-header.php';
include 'admin-sidebar.php';
include 'db.php';

// Helper to get YouTube video ID
function getYoutubeIdFromUrl($url) {
    if (preg_match('/youtu\.be\/([^\?&]+)/', $url, $matches)) return $matches[1];
    if (preg_match('/youtube\.com.*(?:\/|v=|\/embed\/|watch\?v=)([^\?&]+)/', $url, $matches)) return $matches[1];
    return '';
}

// Handle non-AJAX requests for create/edit/delete/search (converted from AJAX logic)
$action_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // IMAGE CREATE/EDIT
    if (isset($_POST['create_image'])) {
        $title = $_POST['title'] ?? '';
        $file = $_FILES['file'];
        $target_dir = "assets/img/gallery/";
        $target_file = $target_dir . basename($file["name"]);
        if(move_uploaded_file($file["tmp_name"], $target_file)) {
            $stmt = $conn->prepare("INSERT INTO images (title, file_path) VALUES (?, ?)");
            $stmt->bind_param("ss", $title, $target_file);
            $success = $stmt->execute();
            $stmt->close();
            $action_message = $success ? 'Image added.' : 'Failed to add image.';
        } else {
            $action_message = 'Upload failed.';
        }
    }
    if (isset($_POST['edit_image'])) {
        $id = intval($_POST['id']);
        $title = $_POST['title'] ?? '';
        if(isset($_FILES['file']) && !empty($_FILES['file']['name'])) {
            // Update image file as well
            $file = $_FILES['file'];
            $target_dir = "assets/img/gallery/";
            $target_file = $target_dir . basename($file["name"]);
            if(move_uploaded_file($file["tmp_name"], $target_file)) {
                // Delete old file
                $res = $conn->query("SELECT file_path FROM images WHERE id=$id");
                $row = $res->fetch_assoc();
                if($row) @unlink($row['file_path']);
                $stmt = $conn->prepare("UPDATE images SET title=?, file_path=? WHERE id=?");
                $stmt->bind_param("ssi", $title, $target_file, $id);
                $success = $stmt->execute();
                $stmt->close();
                $action_message = $success ? 'Image updated.' : 'Failed to update image.';
            } else {
                $action_message = 'Upload failed.';
            }
        } else {
            // Only update title
            $stmt = $conn->prepare("UPDATE images SET title=? WHERE id=?");
            $stmt->bind_param("si", $title, $id);
            $success = $stmt->execute();
            $stmt->close();
            $action_message = $success ? 'Image updated.' : 'Failed to update image.';
        }
    }
    if (isset($_POST['delete_image'])) {
        $id = intval($_POST['id']);
        $result = $conn->query("SELECT file_path FROM images WHERE id=$id");
        $row = $result->fetch_assoc();
        if($row) @unlink($row['file_path']);
        $conn->query("DELETE FROM images WHERE id=$id");
        $action_message = 'Image deleted.';
    }
    // VIDEO CREATE/EDIT
    if (isset($_POST['create_video'])) {
        $title = $_POST['title'] ?? '';
        $youtube_url = $_POST['youtube_url'] ?? '';
        $video_id = getYoutubeIdFromUrl($youtube_url);
        $thumbnail = $video_id ? "https://img.youtube.com/vi/$video_id/hqdefault.jpg" : '';
        $stmt = $conn->prepare("INSERT INTO videos (title, youtube_url, thumbnail) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $youtube_url, $thumbnail);
        $success = $stmt->execute();
        $stmt->close();
        $action_message = $success ? 'Video added.' : 'Failed to add video.';
    }
    if (isset($_POST['edit_video'])) {
        $id = intval($_POST['id']);
        $title = $_POST['title'] ?? '';
        $youtube_url = $_POST['youtube_url'] ?? '';
        $video_id = getYoutubeIdFromUrl($youtube_url);
        $thumbnail = $video_id ? "https://img.youtube.com/vi/$video_id/hqdefault.jpg" : '';
        $stmt = $conn->prepare("UPDATE videos SET title=?, youtube_url=?, thumbnail=? WHERE id=?");
        $stmt->bind_param("sssi", $title, $youtube_url, $thumbnail, $id);
        $success = $stmt->execute();
        $stmt->close();
        $action_message = $success ? 'Video updated.' : 'Failed to update video.';
    }
    if (isset($_POST['delete_video'])) {
        $id = intval($_POST['id']);
        $conn->query("DELETE FROM videos WHERE id=$id");
        $action_message = 'Video deleted.';
    }
}

// Search images/videos
$image_search_val = isset($_POST['search_image_val']) ? $_POST['search_image_val'] : '';
$video_search_val = isset($_POST['search_video_val']) ? $_POST['search_video_val'] : '';

if ($image_search_val) {
    $search = $conn->real_escape_string($image_search_val);
    $images_result = $conn->query("SELECT * FROM images WHERE title LIKE '%$search%' ORDER BY id DESC");
} else {
    $images_result = $conn->query("SELECT * FROM images ORDER BY id DESC");
}
$images = [];
while($row = $images_result->fetch_assoc()) $images[] = $row;

if ($video_search_val) {
    $search = $conn->real_escape_string($video_search_val);
    $videos_result = $conn->query("SELECT * FROM videos WHERE title LIKE '%$search%' ORDER BY id DESC");
} else {
    $videos_result = $conn->query("SELECT * FROM videos ORDER BY id DESC");
}
$videos = [];
while($row = $videos_result->fetch_assoc()) $videos[] = $row;

// For modal edit form population
$edit_image = false;
$edit_image_data = ['id'=>'','title'=>'','file_path'=>''];
if(isset($_POST['edit_image_open'])) {
    $id = intval($_POST['edit_image_id']);
    $res = $conn->query("SELECT * FROM images WHERE id=$id");
    if($row = $res->fetch_assoc()) {
        $edit_image = true;
        $edit_image_data = $row;
    }
}
$edit_video = false;
$edit_video_data = ['id'=>'','title'=>'','youtube_url'=>''];
if(isset($_POST['edit_video_open'])) {
    $id = intval($_POST['edit_video_id']);
    $res = $conn->query("SELECT * FROM videos WHERE id=$id");
    if($row = $res->fetch_assoc()) {
        $edit_video = true;
        $edit_video_data = $row;
    }
}
?>

<main id="mainContent" class="main-content pt-5" style="margin-left:250px;">
    <div class="container-fluid pt-5">
        <?php if ($action_message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($action_message) ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-xl-6">
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 section-title">Images</h5>
                        <button class="btn btn-primary" onclick="document.getElementById('imageModal').style.display='block'"><i class="fa fa-plus"></i> Add Image</button>
                    </div>
                    <form method="post" class="mb-3 d-flex" enctype="multipart/form-data">
                        <input type="text" class="form-control search-bar" name="search_image_val" value="<?= htmlspecialchars($image_search_val) ?>" placeholder="Search Images...">
                        <button type="submit" class="btn btn-outline-primary ms-2" name="search_image"><i class="fa fa-search"></i></button>
                        <?php if ($image_search_val): ?>
                            <a href="gallery-management.php" class="btn btn-outline-secondary ms-2">Clear</a>
                        <?php endif; ?>
                    </form>
                    <div class="table-responsive">
                        <table class="table gallery-table">
                            <thead>
                                <tr>
                                    <th>Thumbnail</th>
                                    <th>Title</th>
                                    <th style="width:140px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="imagesTableBody">
                                <?php foreach($images as $img): ?>
                                <tr data-id="<?= $img['id'] ?>">
                                    <td><img src="<?= htmlspecialchars($img['file_path']) ?>" class="gallery-img-thumb"></td>
                                    <td><?= htmlspecialchars($img['title']) ?></td>
                                    <td>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="edit_image_id" value="<?= $img['id'] ?>">
                                            <button type="submit" name="edit_image_open" class="btn btn-sm btn-warning me-1"><i class="fa fa-edit"></i></button>
                                        </form>
                                        <form method="post" style="display:inline;" onsubmit="return confirm('Delete this image?');">
                                            <input type="hidden" name="id" value="<?= $img['id'] ?>">
                                            <button type="submit" name="delete_image" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0 section-title">Videos</h5>
                        <button class="btn btn-success" onclick="document.getElementById('videoModal').style.display='block'"><i class="fa fa-plus"></i> Add Video</button>
                    </div>
                    <form method="post" class="mb-3 d-flex">
                        <input type="text" class="form-control search-bar" name="search_video_val" value="<?= htmlspecialchars($video_search_val) ?>" placeholder="Search Videos...">
                        <button type="submit" class="btn btn-outline-success ms-2" name="search_video"><i class="fa fa-search"></i></button>
                        <?php if ($video_search_val): ?>
                            <a href="gallery-management.php" class="btn btn-outline-secondary ms-2">Clear</a>
                        <?php endif; ?>
                    </form>
                    <div class="table-responsive">
                        <table class="table gallery-table">
                            <thead>
                                <tr>
                                    <th>Thumbnail</th>
                                    <th>Title</th>
                                    <th style="width:140px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="videosTableBody">
                                <?php foreach($videos as $vid): 
                                    $vid_id = getYoutubeIdFromUrl($vid['youtube_url']);
                                    $thumb = $vid_id ? "https://img.youtube.com/vi/$vid_id/hqdefault.jpg" : $vid['thumbnail'];
                                ?>
                                <tr data-id="<?= $vid['id'] ?>">
                                    <td><img src="<?= htmlspecialchars($thumb) ?>" class="gallery-video-thumb"></td>
                                    <td><?= htmlspecialchars($vid['title']) ?></td>
                                    <td>
                                        <form method="post" style="display:inline;">
                                            <input type="hidden" name="edit_video_id" value="<?= $vid['id'] ?>">
                                            <button type="submit" name="edit_video_open" class="btn btn-sm btn-warning me-1"><i class="fa fa-edit"></i></button>
                                        </form>
                                        <form method="post" style="display:inline;" onsubmit="return confirm('Delete this video?');">
                                            <input type="hidden" name="id" value="<?= $vid['id'] ?>">
                                            <button type="submit" name="delete_video" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach;?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<footer id="footer"></footer>

<!-- IMAGE Modal -->
<div class="modal" tabindex="-1" id="imageModal" style="display:<?= ($edit_image ? 'block' : 'none') ?>;background:rgba(0,0,0,.3);">
  <div class="modal-dialog">
    <form method="post" enctype="multipart/form-data" autocomplete="off" style="background:#fff;border-radius:14px;">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><?= $edit_image ? 'Edit Image' : 'Add Image' ?></h5>
            <button type="button" class="btn-close" onclick="document.getElementById('imageModal').style.display='none'"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id" value="<?= htmlspecialchars($edit_image_data['id']) ?>">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($edit_image_data['title']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Image File</label>
                <input type="file" name="file" class="form-control" accept="image/*">
            </div>
            <?php if($edit_image && $edit_image_data['file_path']): ?>
            <div class="mb-3">
                <label class="form-label">Current Image</label>
                <div><img src="<?= htmlspecialchars($edit_image_data['file_path']) ?>" style="max-width:100%;height:auto;border-radius:8px;"></div>
            </div>
            <?php endif; ?>
          </div>
          <div class="modal-footer">
            <button type="submit" name="<?= $edit_image ? 'edit_image' : 'create_image' ?>" class="btn btn-primary"><?= $edit_image ? 'Update' : 'Save' ?></button>
          </div>
        </div>
    </form>
  </div>
</div>
<!-- VIDEO Modal -->
<div class="modal" tabindex="-1" id="videoModal" style="display:<?= ($edit_video ? 'block' : 'none') ?>;background:rgba(0,0,0,.3);">
  <div class="modal-dialog">
    <form method="post" autocomplete="off" style="background:#fff;border-radius:14px;">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><?= $edit_video ? 'Edit Video' : 'Add Video' ?></h5>
            <button type="button" class="btn-close" onclick="document.getElementById('videoModal').style.display='none'"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" name="id" value="<?= htmlspecialchars($edit_video_data['id']) ?>">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($edit_video_data['title']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">YouTube URL</label>
                <input type="url" name="youtube_url" class="form-control" required value="<?= htmlspecialchars($edit_video_data['youtube_url']) ?>">
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" name="<?= $edit_video ? 'edit_video' : 'create_video' ?>" class="btn btn-success"><?= $edit_video ? 'Update' : 'Save' ?></button>
          </div>
        </div>
    </form>
  </div>
</div>

<style>
    /* Inherit theme variables from admin-header.php */
    body {
        font-family: 'Poppins',sans-serif;
        background-color: var(--body-bg);
        color: var(--body-color);
        transition: background-color 0.3s, color 0.3s;
    }
    .main-content { transition:margin-left 0.2s; }
    .section-title { font-weight: 600; font-size: 2rem; margin-bottom: 28px; }
    .card { border-radius: 14px; box-shadow: 0 1px 6px rgba(0,0,0,0.04); background: var(--card-bg); color: var(--body-color);}
    .gallery-table th, .gallery-table td { vertical-align: middle; }
    .gallery-img-thumb, .gallery-video-thumb { width: 120px; height: 80px; object-fit:cover; border-radius:8px; }
    .form-control, .btn { border-radius:8px; }
    .search-bar { max-width: 280px; }
    .modal .form-label { font-weight: 500; }
    .modal { position:fixed;left:0;top:0;width:100vw;height:100vh;z-index:1050;display:none;align-items:center;justify-content:center;}
    .modal.show { display:flex !important; }
    .modal-content { background: var(--card-bg); color: var(--body-color);}
    .btn-primary, .btn-success { border-radius:8px; }

    /* Theme override for table */
        /* Theme override for table */
    .table { color: var(--body-color); background: var(--card-bg);}
    .table th { background: var(--header-bg); color: var(--body-color);}
    .alert { background: var(--info); color: #fff; border:0; }
    @media (max-width: 900px) {
        .main-content { margin-left: 0 !important; }
        .container { padding: 16px 6px; }
        .section-card-body { padding: 16px; }
        .section-card-header { padding: 18px 15px; font-size: 1.1em;}
        .department-card { padding: 16px 8px;}
        .college-card { min-width: 180px; padding: 12px 8px;}
    }
    @media (max-width: 600px) {
        .course-mgmt-header { font-size: 1.5em; }
        .section-card-header { font-size: 1em; padding: 12px 8px;}
        .section-card-body { padding: 8px;}
        .container { padding: 4px 2px; }
        .college-card { min-width: 120px; font-size: 0.85em;}
        .department-title { font-size: 1em;}
    }
</style>
<script>
    // Toggle Edit Department Form
    function toggleEditDept(id) {
        const form = document.getElementById(`editDeptForm_${id}`);
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    // Toggle Edit College Form
    function toggleEditCollege(id) {
        const form = document.getElementById(`editCollegeForm_${id}`);
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    // Real-time Search
    function filterDepartments() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const departments = document.querySelectorAll('.department-card');
        let visibleCount = 0;

        departments.forEach(dept => {
            const deptName = dept.getAttribute('data-dept-name');
            const collegeCards = dept.querySelectorAll('.college-card');
            let collegeMatch = false;

            collegeCards.forEach(card => {
                const collegeName = card.getAttribute('data-college-name');
                if (collegeName.includes(input)) {
                    card.style.display = 'block';
                    collegeMatch = true;
                } else {
                    card.style.display = 'none';
                }
            });

            if (deptName.includes(input) || collegeMatch) {
                dept.style.display = 'block';
                visibleCount++;
            } else {
                dept.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            document.getElementById('departmentsContainer').innerHTML = '<div class="text-muted">No matching departments or colleges found.</div>';
        }
    }

    // Theme system: applies theme variables to all major sections
    document.addEventListener('DOMContentLoaded', function() {
        const themeBtn = document.getElementById('themeBtn');
        function applyTheme() {
            const theme = document.body.getAttribute('data-theme');
            // For each section, add/remove theme attribute (optional, can expand for shadow DOM)
            document.querySelectorAll('.main-content, .card, .section-card, .department-card, .college-card, .search-box, .container, .table, .alert').forEach(function(el){
                if (theme === 'dark') {
                    el.setAttribute('data-theme', 'dark');
                } else {
                    el.removeAttribute('data-theme');
                }
            });
        }
        applyTheme();
        if (themeBtn) {
            themeBtn.addEventListener('click', function() {
                let theme = document.body.getAttribute('data-theme');
                if (theme === 'dark') {
                    document.body.removeAttribute('data-theme');
                    localStorage.setItem('theme', 'light');
                    themeBtn.innerHTML = '<i class="fas fa-moon"></i>';
                } else {
                    document.body.setAttribute('data-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    themeBtn.innerHTML = '<i class="fas fa-sun"></i>';
                }
                applyTheme();
            });
        }
        // On page load: restore theme from localStorage
        const currentTheme = localStorage.getItem('theme');
        if (currentTheme === 'dark') {
            document.body.setAttribute('data-theme', 'dark');
            if (themeBtn) themeBtn.innerHTML = '<i class="fas fa-sun"></i>';
            applyTheme();
        }
    });
</script>
<footer id="footer"></footer>
</body>
</html>