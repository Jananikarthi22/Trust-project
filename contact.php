<?php 
    include 'header.php';
    include 'navbar.php';
    include 'sidemenu.php';
    include 'db.php';

    // Handle contact form submission (save to DB)
    $success = false;
    $error = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $course = trim($_POST['Course'] ?? '');
        $number = trim($_POST['number'] ?? '');
        $message = trim($_POST['message'] ?? '');

        // Validate all fields
        if ($name && $email && $course && $number && $message) {
            // Insert into DB
            $stmt = $conn->prepare("INSERT INTO contacts (name, email, course, number, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $name, $email, $course, $number, $message);
            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "Something went wrong. Please try again.";
            }
            $stmt->close();
        } else {
            $error = "Fill all required fields.";
        }
    }
?>

<div class="breadcumb-wrapper " data-bg-src="assets/img/bg/contact.jpg" data-overlay="title" data-opacity="1">
    <div class="breadcumb-shape" data-bg-src="assets/img/bg/cantact img.jpg"></div>
    <div class="shape-mockup breadcumb-shape2 jump d-lg-block d-none" data-right="30px" data-bottom="30px">
        <img src="assets/img/bg/breadcumb_shape_1_2.png" alt="shape">
    </div>
    <div class="shape-mockup breadcumb-shape3 jump-reverse d-lg-block d-none" data-left="50px" data-bottom="80px">
        <img src="assets/img/bg/breadcumb_shape_1_3.png" alt="shape">
    </div>
    <div class="container">
        <div class="breadcumb-content text-center">
            <h1 class="breadcumb-title">Contact Us</h1>
            <ul class="breadcumb-menu">
                <li><a href="index.php">Home</a></li>
                <li>Contact Us</li>
            </ul>
        </div>
    </div>
</div>
<div class="space" id="contact-sec">
    <div class="container">
        <div class="map-sec">
            <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3900.6475768785594!2d78.1626777!3d12.136248399999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bac17be0bd040e9%3A0x3bd0382785fb7e96!2sLakshana%20shree%20educational%20trust!5e0!3m2!1sen!2sin!4v1754113949806!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-5 mb-30 mb-xl-0">
                <div class="me-xxl-5 mt-60">
                    <div class="title-area mb-25">
                        <h2 class="border-title h3">Have Any Questions?</h2>
                    </div>
                    <p class="mt-n2 mb-25">Have a inquiry or some feedback for us? Fill out the form <br> below to contact our team.</p>
                    <div class="contact-feature">
                        <div class="contact-feature-icon">
                            <i class="fal fa-location-dot"></i>
                        </div>
                        <div class="media-body">
                            <p class="contact-feature_label">Our Address</p>
                            <a href="https://www.google.com/maps" class="contact-feature_link">
                                Realme Mobile Showroom Upstair 2nd & 3rd Floor,Near Bank of Baroda four Roads, <br> Thirupathur Main Road,Dharmapuri-636701
                            </a>
                        </div>
                    </div>
                    <div class="contact-feature">
                        <div class="contact-feature-icon">
                            <i class="fal fa-phone"></i>
                        </div>
                        <div class="media-body">
                            <p class="contact-feature_label">Phone Number</p>
                            <a href="tel:+011456586986" class="contact-feature_link">Mobile:<span>(+91) - 95665 - 36133</span></a>
                            <a href="tel:+011456586986" class="contact-feature_link">Phone: <span>(+91) - 74188 - 32133</span></a>
                        </div>
                    </div>
                    <div class="contact-feature">
                        <div class="contact-feature-icon">
                            <i class="fal fa-clock"></i>
                        </div>
                        <div class="media-body">
                            <p class="contact-feature_label">Hours of Operation</p>
                            <span class="contact-feature_link">Monday - Friday: 09:00 - 20:00</span>
                            <span class="contact-feature_link">Sunday & Saturday: 10:30 - 22:00</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-7">
                <div class="contact-form-wrap" data-bg-src="assets/img/bg/contact_bg_1.png">
                    <span class="sub-title">Contact With Us!</span>
                    <h2 class="border-title">Get in Touch</h2>
                    <p class="mt-n1 mb-30 sec-text"></p>
                    <?php if ($success): ?>
                        <div class="alert alert-success">Thank you for contacting us! We have received your message.</div>
                    <?php elseif ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form action="" method="POST" class="contact-form" autocomplete="off">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control style-white" name="name" id="name" placeholder="Your Name*" required>
                                    <i class="fal fa-user"></i>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" class="form-control style-white" name="email" id="email" placeholder="Email Address*" required>
                                    <i class="fal fa-envelope"></i>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="Course" id="Course" class="single-select nice-select form-select style-white" required>
                                        <option value="" disabled selected hidden>Select Course*</option>
                                        <option value="B.E/B.Tech">B.E/B.Tech</option>
                                        <option value="Medical">Medical</option>
                                        <option value="Arts And Science">Arts And Science</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="tel" class="form-control style-white" name="number" id="number" placeholder="Phone Number*" required>
                                    <i class="fal fa-phone"></i>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group ">
                                    <textarea name="message" id="message" cols="30" rows="3" class="form-control style-white" placeholder="Write Your Message*" required></textarea>
                                    <i class="fal fa-pen"></i>
                                </div>
                            </div>
                            <div class="form-btn col-12 mt-10">
                                <button class="th-btn" type="submit" name="contact_submit">Send Message<i class="fas fa-long-arrow-right ms-2"></i></button>
                            </div>
                        </div>
                        <p class="form-messages mb-0 mt-3"></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
    include 'footer.php';
?>