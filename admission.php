<?php
// Include the database connection file
include 'db.php';
include 'header.php';
include 'navbar.php';
include 'sidemenu.php';

// Helper to keep entered values after failed submit
function old($name) {
    return isset($_POST[$name]) ? htmlspecialchars($_POST[$name]) : '';
}

// Handle form submit
$successMsg = '';
$errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Basic validation (add more as needed)
    $fields = [
        'full_name', 'email', 'phone', 'dob', 'gender', 'address', 'course', 'last_school'
    ];
    $missing = [];
    foreach ($fields as $field) {
        if (empty($_POST[$field])) $missing[] = $field;
    }
    if ($missing) {
        $errorMsg = "Please fill all required fields.";
    } else {
        // Handle file uploads
        function handleUpload($input, $required = false) {
            if (isset($_FILES[$input]) && $_FILES[$input]['error'] == UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES[$input]['name'], PATHINFO_EXTENSION);
                $target = 'uploads/' . uniqid($input . '_') . '.' . $ext;
                if (move_uploaded_file($_FILES[$input]['tmp_name'], $target)) {
                    return basename($target);
                }
            }
            return $required ? '' : null;
        }
        $marksheet_10th = handleUpload('marksheet_10th', true);
        $marksheet_12th = handleUpload('marksheet_12th');
        $id_proof = handleUpload('id_proof', true);
        // For passport_photo, only save first file name (for simplicity)
        $passport_photo = '';
        if (isset($_FILES['passport_photo']) && $_FILES['passport_photo']['error'] == UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['passport_photo']['name'], PATHINFO_EXTENSION);
            $target = 'uploads/' . uniqid('passport_') . '.' . $ext;
            if (move_uploaded_file($_FILES['passport_photo']['tmp_name'], $target)) {
                $passport_photo = basename($target);
            }
        }

        // Insert admission
        $stmt = $conn->prepare("INSERT INTO admissions 
            (full_name, email, phone, dob, gender, address, course, department, last_school, marksheet_10th, marksheet_12th, id_proof, passport_photo, message)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $department = $_POST['department'] ?? '';
        $stmt->bind_param(
            "ssssssssssssss",
            $_POST['full_name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['dob'],
            $_POST['gender'],
            $_POST['address'],
            $_POST['course'],
            $department,
            $_POST['last_school'],
            $marksheet_10th,
            $marksheet_12th,
            $id_proof,
            $passport_photo,
            $_POST['message']
        );
        if ($stmt->execute()) {
            $successMsg = "Your admission application has been submitted successfully!";
            $_POST = []; // Clear form
        } else {
            $errorMsg = "Error submitting your application. Please try again.";
        }
        $stmt->close();
    }
}
?>

<div class="breadcumb-wrapper" data-bg-src="img/admission.jpg" data-overlay="title" data-opacity="1">
    <div class="breadcumb-shape" data-bg-src="assets/img/bg/breadcumb_shape_1_1.png"></div>
    <div class="shape-mockup breadcumb-shape2 jump d-lg-block d-none" data-right="30px" data-bottom="30px">
        <img src="assets/img/bg/breadcumb_shape_1_2.png" alt="shape">
    </div>
    <div class="shape-mockup breadcumb-shape3 jump-reverse d-lg-block d-none" data-left="50px" data-bottom="80px">
        <img src="assets/img/bg/breadcumb_shape_1_3.png" alt="shape">
    </div>
    <div class="container">
        <div class="breadcumb-content text-center">
            <h1 class="breadcumb-title">Admission Process</h1>
            <ul class="breadcumb-menu">
                <li><a href="index.php">Home</a></li>
                <li>Admission</li>
            </ul>
        </div>
    </div>
</div>

<div class="space">
    <div class="container">
        <div class="row justify-content-center mb-50">
            <div class="col-xl-8 text-center">
                <span class="sub-title">Join Our Learning Community</span>
                <h2 class="sec-title">How to Apply for Admission</h2>
                <p class="sec-text">Fill out the admission form below with your details, chosen course, and department.</p>
            </div>
        </div>

        <div class="row justify-content-center mb-50">
            <div class="col-lg-10">
                <h2 class="sec-title text-center mb-4">Admission Application Form</h2>
                <?php if($successMsg): ?>
                    <div class="alert alert-success"><?= $successMsg ?></div>
                <?php elseif($errorMsg): ?>
                    <div class="alert alert-danger"><?= $errorMsg ?></div>
                <?php endif; ?>
                <form action="admission.php" method="POST" class="contact-form" enctype="multipart/form-data">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <input type="text" class="form-control" name="full_name" placeholder="Full Name" required value="<?= old('full_name') ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <input type="email" class="form-control" name="email" placeholder="Email Address" required value="<?= old('email') ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <input type="tel" class="form-control" name="phone" placeholder="Phone Number" required value="<?= old('phone') ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="dob">Date of Birth:</label>
                            <input type="date" class="form-control" name="dob" required value="<?= old('dob') ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <select name="gender" class="form-control nice-select" required>
                                <option value="" disabled <?= !old('gender')?'selected':'' ?>>Select Gender</option>
                                <option value="male" <?= old('gender')=='male'?'selected':'' ?>>Male</option>
                                <option value="female" <?= old('gender')=='female'?'selected':'' ?>>Female</option>
                                <option value="other" <?= old('gender')=='other'?'selected':'' ?>>Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <input type="text" class="form-control" name="address" placeholder="Current Address" required value="<?= old('address') ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <input type="text" class="form-control" name="course" placeholder="Course (e.g., B.E, B.Tech, Medical, Arts & Science)" required value="<?= old('course') ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <input type="text" class="form-control" name="department" placeholder="Department (e.g., Computer Science, Physics, Cardiology)" required value="<?= old('department') ?>">
                        </div>
                        <div class="form-group col-md-6">
                            <input type="text" class="form-control" name="last_school" placeholder="Last School/College Attended" required value="<?= old('last_school') ?>">
                        </div>
                        <div class="form-group col-md-12">
                            <label class="form-label">Upload 10th Mark Sheet:</label>
                            <input type="file" class="form-control" name="marksheet_10th" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="form-label">Upload 12th Mark Sheet:</label>
                            <input type="file" class="form-control" name="marksheet_12th" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        <div class="form-group col-md-12">
                            <label class="form-label">Upload ID Proof (Aadhar Card/Passport/Voter ID):</label>
                            <input type="file" class="form-control" name="id_proof" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                        <div class="form-group col-md-12">
                            <label class="form-label">Upload Passport-Sized Photograph (4 copies):</label>
                            <input type="file" class="form-control" name="passport_photo" accept=".jpg,.jpeg,.png" multiple required>
                        </div>
                        <div class="form-group col-12">
                            <textarea name="message" cols="30" rows="5" class="form-control" placeholder="Any additional information or questions?"><?= old('message') ?></textarea>
                        </div>
                        <div class="form-btn col-12 text-center">
                            <button class="th-btn">Submit Application<i class="fas fa-arrow-right ms-2"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="row align-items-center mb-50">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="img-box">
                    <img src="img/Empowering education _ Free Vector_files/empowering-education_3446-308(1).jpg" alt="Required Documents" class="w-100">
                </div>
            </div>
            <div class="col-lg-6">
                <span class="sub-title">What You Need</span>
                <h2 class="sec-title">Required Documents</h2>
                <ul class="checklist mb-30">
                    <li><i class="fas fa-check-circle"></i> 10th & 12th Mark Sheets</li>
                    <li><i class="fas fa-check-circle"></i> Graduation Certificate (if applicable)</li>
                    <li><i class="fas fa-check-circle"></i> Aadhar Card / Passport / Voter ID</li>
                    <li><i class="fas fa-check-circle"></i> Passport-Sized Photographs (4)</li>
                    <li><i class="fas fa-check-circle"></i> Course-Specific Prerequisites</li>
                </ul>
                <a href="contact.php" class="th-btn">Download Checklist <i class="fas fa-download ms-2"></i></a>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="action-cta text-center p-50" style="background: #f8f9fa; border-radius: 12px;">
                    <h2>Ready to Start?</h2>
                    <p class="mb-4">Take the first step toward a brighter future. Our team is here to guide you through every step.</p>
                    <a href="contact.php" class="th-btn style3">Apply Now <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="cta-area" data-bg-src="assets/img/bg/cta-bg-1.jpg">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="cta-content">
                    <h2 class="cta-title text-white">Have Questions?</h2>
                    <p class="cta-text text-white">Contact our admissions team for guidance on courses, eligibility, and scholarships.</p>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="contact.php" class="th-btn style-white">Get in Touch <i class="fas fa-arrow-right ms-2"></i></a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>