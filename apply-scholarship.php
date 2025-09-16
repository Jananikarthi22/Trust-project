<?php
// apply-scholarship.php

include 'header.php';
include 'navbar.php';
include 'db.php';

// Get scholarship id
$sch_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$res = $conn->query("SELECT * FROM scholarships WHERE id=$sch_id");
$sch = $res->fetch_assoc();
if (!$sch) { echo "<div class='container py-5'><div class='alert alert-danger'>Scholarship not found.</div></div>"; include 'footer.php'; exit; }

$docsArr = [];
if ($sch['documents']) {
    $arr = json_decode($sch['documents'],true);
    if (is_array($arr)) foreach($arr as $doc) $docsArr[] = $doc['name'];
}

// Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $academic_level = trim($_POST['academic_level']);
    $message = trim($_POST['message']);
    $uploads = [];
    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) mkdir($upload_dir,0777,true);

    foreach($docsArr as $doc) {
        $filekey = 'doc_' . md5($doc);
        if (isset($_FILES[$filekey]) && $_FILES[$filekey]['error'] == UPLOAD_ERR_OK) {
            $fname = uniqid() . '_' . basename($_FILES[$filekey]['name']);
            move_uploaded_file($_FILES[$filekey]['tmp_name'], $upload_dir . $fname);
            $uploads[$doc] = $fname;
        }
    }

    $doc_json = json_encode($uploads);

    $stmt = $conn->prepare("INSERT INTO scholarship_applications (scholarship_id, name, email, mobile, academic_level, message, document_uploads) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssss", $sch_id, $name, $email, $mobile, $academic_level, $message, $doc_json);
    $stmt->execute();
    $stmt->close();
    echo "<div class='container py-5'><div class='alert alert-success'>Application submitted successfully!</div></div>";
    include 'footer.php';
    exit;
}
?>

<div class="breadcumb-wrapper" data-bg-src="assets/img/bg/scholarship.webp" data-overlay="title" data-opacity="1">
    <div class="container">
        <div class="breadcumb-content text-center">
            <h1 class="breadcumb-title">Apply for Scholarship</h1>
            <ul class="breadcumb-menu">
                <li><a href="scholarship.php">Scholarship</a></li>
                <li>Apply</li>
            </ul>
        </div>
    </div>
</div>

<div class="container py-5" style="max-width: 700px;">
    <div class="card p-4 mb-4" style="background: rgb(241,238,238); border-radius: 10px; box-shadow: 0 10px 32px rgba(68,195,68,0.15);">
        <h3 style="color:#0b3d91;">Apply for: <?=$sch['title']?></h3>
        <form method="post" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Your Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Mobile Number</label>
                    <input type="text" name="mobile" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Academic Level</label>
                    <input type="text" name="academic_level" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Message (optional)</label>
                    <textarea name="message" class="form-control"></textarea>
                </div>
                <?php if ($docsArr): ?>
                    <div class="col-12">
                        <label class="form-label">Upload Required Documents</label>
                        <?php foreach($docsArr as $doc): ?>
                            <div class="mb-2">
                                <label><?=htmlspecialchars($doc)?>:</label>
                                <input type="file" name="doc_<?=md5($doc)?>" class="form-control" required>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-success">Submit Application</button>
            </div>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>