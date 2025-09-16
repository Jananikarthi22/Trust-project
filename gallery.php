<?php
// Include the database connection file
include 'db.php';

// Include the header
include 'header.php';
// Include the navigation bar
include 'navbar.php';
?>

<style>
/* Force all images and video thumbnails to 600x400, crop if needed */
.gallery-img img,
.gallery-img .video-thumb {
    width: 600px !important;
    height: 400px !important;
    object-fit: cover !important;
    display: block;
    margin: 0 auto;
    border-radius: 8px;
}
/* Modal backdrop and content for video */
#customVideoModal .modal-dialog {
    max-width: 900px;
    margin: 2rem auto;
}
#customVideoModal .modal-content {
    background: transparent;
    border: none;
    box-shadow: none;
    padding: 0;
}
#customVideoModal .modal-body {
    padding: 0;
    position: relative;
}
#customVideoModal .close-video-modal {
    position: absolute;
    top: -40px;
    right: -10px;
    font-size: 2rem;
    color: #fff;
    background: #333;
    border-radius: 50%;
    border: none;
    width: 40px;
    height: 40px;
    z-index: 10;
    cursor: pointer;
}
@media (max-width: 640px) {
    .gallery-img img,
    .gallery-img .video-thumb {
        width: 100% !important;
        height: 200px !important;
    }
    #customVideoModal .modal-dialog {
        max-width: 100vw;
        margin: 0;
    }
}
</style>

<div class="breadcumb-wrapper " data-bg-src="assets/img/bg/gallery.jpg" data-overlay="title" data-opacity="2">
    <div class="breadcumb-shape" data-bg-src="assets/img/bg/breadcumb_shape_1_1.png"></div>
    <div class="shape-mockup breadcumb-shape2 jump d-lg-block d-none" data-right="30px" data-bottom="30px">
        <img src="assets/img/bg/breadcumb_shape_1_2.png" alt="shape">
    </div>
    <div class="shape-mockup breadcumb-shape3 jump-reverse d-lg-block d-none" data-left="50px" data-bottom="80px">
        <img src="assets/img/bg/breadcumb_shape_1_3.png" alt="shape">
    </div>
    <div class="container">
        <div class="breadcumb-content text-center">
            <h1 class="breadcumb-title">Our Gallery</h1>
            <ul class="breadcumb-menu">
                <li><a href="index.php">Home</a></li>
                <li>Gallery</li>
            </ul>
        </div>
    </div>
</div>

<div class="space">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <ul class="nav nav-pills justify-content-center mb-3" id="gallery-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="images-tab" data-bs-toggle="pill" href="#images" role="tab" aria-controls="images" aria-selected="true">Images</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="videos-tab" data-bs-toggle="pill" href="#videos" role="tab" aria-controls="videos" aria-selected="false">Videos</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="tab-content" id="gallery-tabContent">
            <div class="tab-pane fade show active" id="images" role="tabpanel" aria-labelledby="images-tab">
                <div class="row gy-4 masonary-active">
                    <?php
                    // Fetch images from the database
                    $result = $conn->query("SELECT * FROM images ORDER BY id DESC");
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo '
                            <div class="col-md-6 col-xxl-auto filter-item">
                                <div class="gallery-card">
                                    <div class="gallery-img">
                                        <img src="'.htmlspecialchars($row['file_path']).'" alt="gallery image">
                                        <a href="'.htmlspecialchars($row['file_path']).'" class="gallery-btn popup-image"><i class="fas fa-eye"></i></a>
                                    </div>
                                    <div class="gallery-content">
                                        <span class="gallery-tag">Image</span>
                                        <h2 class="gallery-title">'.htmlspecialchars($row['title']).'</h2>
                                    </div>
                                </div>
                            </div>';
                        }
                    } else {
                        echo "<div class='col-12 text-center'><p>No images found.</p></div>";
                    }
                    ?>
                </div>
            </div>

            <div class="tab-pane fade" id="videos" role="tabpanel" aria-labelledby="videos-tab">
                <div class="row gy-4">
                    <?php
                    // Helper to get YouTube video ID
                    function getYoutubeIdFromUrl($url) {
                        if (preg_match('/youtu\.be\/([^\?&]+)/', $url, $matches)) return $matches[1];
                        if (preg_match('/youtube\.com.*(?:\/|v=|\/embed\/|watch\?v=)([^\?&]+)/', $url, $matches)) return $matches[1];
                        return '';
                    }
                    // Fetch videos from the database
                    $result = $conn->query("SELECT * FROM videos ORDER BY id DESC");
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $video_id = getYoutubeIdFromUrl($row['youtube_url']);
                            $thumb_url = $video_id ? "https://img.youtube.com/vi/$video_id/hqdefault.jpg" : htmlspecialchars($row['thumbnail']);
                            if ($video_id) {
                                echo '
                                <div class="col-md-6 col-xxl-auto filter-item">
                                    <div class="gallery-card">
                                        <div class="gallery-img position-relative">
                                            <img src="'.$thumb_url.'" alt="video thumbnail" class="video-thumb">
                                            <button 
                                                class="gallery-btn popup-video" 
                                                style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:#222;border:none;border-radius:50%;width:56px;height:56px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:2rem;z-index:2;" 
                                                data-video-id="'.$video_id.'" 
                                                data-video-title="'.htmlspecialchars($row['title']).'" 
                                                onclick="openCustomVideoModal(this)">
                                                <i class="fas fa-play"></i>
                                            </button>
                                        </div>
                                        <div class="gallery-content">
                                            <span class="gallery-tag">Video</span>
                                            <h2 class="gallery-title">'.htmlspecialchars($row['title']).'</h2>
                                        </div>
                                    </div>
                                </div>';
                            } else {
                                echo '
                                <div class="col-md-6 col-xxl-auto filter-item">
                                    <div class="gallery-card">
                                        <div class="gallery-img">
                                            <img src="'.$thumb_url.'" alt="video thumbnail" class="video-thumb">
                                        </div>
                                        <div class="gallery-content">
                                            <span class="gallery-tag">Video</span>
                                            <h2 class="gallery-title">'.htmlspecialchars($row['title']).'</h2>
                                            <small class="text-danger">Invalid YouTube URL</small>
                                        </div>
                                    </div>
                                </div>';
                            }
                        }
                    } else {
                        echo "<div class='col-12 text-center'><p>No videos found.</p></div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Custom Video Modal -->
<div class="modal fade" id="customVideoModal" tabindex="-1" aria-labelledby="customVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <button type="button" class="close-video-modal" onclick="closeCustomVideoModal()" aria-label="Close">&times;</button>
            <div class="modal-body">
                <div class="ratio ratio-16x9" style="background:#000;">
                    <iframe id="customVideoIframe" src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen style="width:100%;height:100%;"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Open video modal and play video
function openCustomVideoModal(btn) {
    var videoId = btn.getAttribute('data-video-id');
    var videoTitle = btn.getAttribute('data-video-title');
    var modal = new bootstrap.Modal(document.getElementById('customVideoModal'));
    var iframe = document.getElementById('customVideoIframe');
    iframe.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1';
    document.getElementById('customVideoModal').setAttribute('aria-label', videoTitle);
    modal.show();
}

// Close video modal and stop video
function closeCustomVideoModal() {
    var modalEl = document.getElementById('customVideoModal');
    var modal = bootstrap.Modal.getInstance(modalEl);
    var iframe = document.getElementById('customVideoIframe');
    iframe.src = '';
    if(modal) modal.hide();
}

// Also stop video when user closes modal with escape key or backdrop click
document.getElementById('customVideoModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('customVideoIframe').src = '';
});
</script>
<?php
// Include the footer
include 'footer.php';
?>