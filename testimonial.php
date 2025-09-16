<?php
// Include the header
include 'header.php';
// Include the navigation bar
include 'navbar.php';
include 'sidemenu.php';
include 'db.php';

// Fetch testimonials from database
function getYoutubeIdFromUrl($url) {
    if (preg_match('/youtu\.be\/([^\?&]+)/', $url, $matches)) return $matches[1];
    if (preg_match('/youtube\.com.*(?:\/|v=|\/embed\/|watch\?v=)([^\?&]+)/', $url, $matches)) return $matches[1];
    return '';
}
$testimonials_result = $conn->query("SELECT * FROM testimonials ORDER BY id DESC");
$testimonials = [];
while($row = $testimonials_result->fetch_assoc()) $testimonials[] = $row;
?>

<div class="breadcumb-wrapper " data-bg-src="assets/img/bg/testimonial.jpg" data-overlay="title" data-opacity="4">
    <div class="breadcumb-shape" data-bg-src="/img/ed2.jpg"></div>
    <div class="shape-mockup breadcumb-shape2 jump d-lg-block d-none" data-right="30px" data-bottom="30px">
        <img src="assets/img/bg/breadcumb_shape_1_2.png" alt="shape">
    </div>
    <div class="shape-mockup breadcumb-shape3 jump-reverse d-lg-block d-none" data-left="50px" data-bottom="80px">
        <img src="assets/img/bg/breadcumb_shape_1_3.png" alt="shape">
    </div>
    <div class="container">
        <div class="breadcumb-content text-center">
            <h1 class="breadcumb-title">Student Testimonials</h1>
            <ul class="breadcumb-menu">
                <li><a href="index.php">Home</a></li>
                <li>Testimonials</li>
            </ul>
        </div>
    </div>
</div>

<section class="space-top overflow-hidden space-bottom" data-bg-src="assets/img/bg/testi_bg_1.png">
    <div class="shape-mockup testi-bg-shape1 jump" data-right="0" data-top="50%">
        <img src="assets/img/testimonial/testi-bg-shape_1_1.png" alt="img">
    </div>
    <div class="shape-mockup testi-bg-shape2 spin" data-left="0" data-top="15%">
        <img src="assets/img/testimonial/testi-bg-shape_1_2.png" alt="img">
    </div>
    <div class="container">
        <div class="title-area text-center mb-50">
            <span class="sub-title"><i class="fal fa-book me-2"></i> Our Students Testimonials</span>
            <h2 class="sec-title">Students Say’s About Our University</h2>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="th-carousel testi-slider1 dot-style2 row" id="testimonial-slider1" data-slide-show="2" data-ml-slide-show="2" data-lg-slide-show="1" data-md-slide-show="1" data-dots="true" data-arrows="false">
                    <?php foreach($testimonials as $i => $testi): ?>
                    <div class="col-lg-6">
                        <div class="testi-box">
                            <div class="testi-box-bg-shape">
                                <svg width="150" height="137" viewBox="0 0 150 137" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0 9.99951C0 4.47666 4.47715 -0.000488281 10 -0.000488281H140C145.523 -0.000488281 150 4.47666 150 9.99951V10.5803C150 13.3951 148.814 16.0796 146.732 17.9747L18.8619 134.394C17.0205 136.07 14.6199 137 12.1297 137H10C4.47715 137 0 132.522 0 127V9.99951Z" fill="#0D5EF4" />
                                </svg>
                            </div>
                            <div class="testi-box_content">
                                <?php
                                $hasVideo = $testi['youtube_url'];
                                $vid_id = getYoutubeIdFromUrl($testi['youtube_url']);
                                $thumb = $vid_id ? "https://img.youtube.com/vi/$vid_id/hqdefault.jpg" : $testi['thumbnail'];
                                ?>
                                <?php if($hasVideo): ?>
                                <div class="th-video" style="width:100%; position:relative;">
                                    <img src="<?= $thumb ?>" alt="Career Video" style="width:100%; max-width:320px; border-radius:8px;">
                                    <button class="play-btn" style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,0,0,0.6);border:none;border-radius:50%;width:52px;height:52px;display:flex;align-items:center;justify-content:center;cursor:pointer;"
                                        onclick="openMainVideo('<?= $vid_id ?>')">
                                        <i class="fas fa-play" style="color:#fff;font-size:22px;"></i>
                                    </button>
                                </div>
                                <?php endif; ?>
                                <p class="testi-box_text"><?= htmlspecialchars($testi['testimonial_text']) ?></p>
                            </div>
                            <div class="testi-box_bottom">
                                <div>
                                    <h3 class="testi-box_name"><?= htmlspecialchars($testi['student_name']) ?></h3>
                                    <span class="testi-box_desig"><?= htmlspecialchars($testi['student_course']) ?></span>
                                </div>
                                <div class="testi-box_review">
                                    <?php
                                    $stars = round($testi['star_rate']);
                                    for($j=1;$j<=5;$j++) {
                                        echo '<i class="fa-solid fa-star-sharp'.($j<=$stars?'':' gray').'"></i>';
                                    }
                                    ?>
                                    (<?= number_format($testi['star_rate'],1) ?>)
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Video Modal for playing YouTube video -->
    <div id="main-video-modal" class="main-video-modal" style="display:none; position:fixed; top:0; left:0; z-index:99999; width:100vw; height:100vh; background:rgba(0,0,0,0.95); align-items:center; justify-content:center;">
        <div style="position:relative; width:90vw; max-width:720px; margin:auto;">
            <button onclick="closeMainVideo()" style="position:absolute;top:-60px;right:0;background:none;border:none;color:#fff;font-size:40px;z-index:999;"><i class="fas fa-times"></i></button>
            <div style="width:100%;height:0;padding-bottom:56.25%;position:relative;">
                <iframe id="mainVideoIframe" src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen style="position:absolute;width:100%;height:100%;left:0;top:0;border-radius:12px;"></iframe>
            </div>
        </div>
    </div>
</section>
<script>
function openMainVideo(videoId) {
    var modal = document.getElementById('main-video-modal');
    var iframe = document.getElementById('mainVideoIframe');
    iframe.src = "https://www.youtube.com/embed/" + videoId + "?autoplay=1";
    modal.style.display = "flex";
    document.body.style.overflow = "hidden";
}
function closeMainVideo() {
    var modal = document.getElementById('main-video-modal');
    var iframe = document.getElementById('mainVideoIframe');
    modal.style.display = "none";
    document.body.style.overflow = "";
    iframe.src = "";
}
</script>
<style>
.main-video-modal {
    display:none;
    align-items:center;
    justify-content:center;
    position:fixed;
    top:0; left:0; width:100vw; height:100vh;
    background:rgba(0,0,0,0.95);
    z-index:99999;
}
.main-video-modal[style*="display: flex"] {
    display:flex!important;
}
@media (max-width: 800px) {
    .main-video-modal > div { max-width:97vw; }
}
</style>
<?php
// Include the footer
include 'footer.php';
?>