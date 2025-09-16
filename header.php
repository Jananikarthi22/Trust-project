<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Lakshana Sri Educational Trust - Courses Page</title>
    <link rel="icon" href="https://www.angamtech.com/assets/img/angam logo.PNG">
    <meta name="author" content="themeholy">
    <meta name="description" content="Edura - Online Courses & Education HTML Template">
    <meta name="keywords" content="Edura - Online Courses & Education HTML Template">
    <meta name="robots" content="INDEX,FOLLOW">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

     <link rel="icon" type="image/png" sizes="192x192" href="assets/img/favicons/icon.jpg">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicons/icon.jpg">
    <link rel="icon" type="image/png" sizes="96x96" href="assets/img/favicons/icon.jpg">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicons/icon.jpg">
   <link rel="icon" type="image" href="icon.jpg">
    <link rel="manifest" href="assets/img/favicons/icon.jpg">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="assets/img/favicons/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&family=Jost:wght@300;400;500;600;700;800;900&family=Roboto:wght@100;300;400;500;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.min.css">
    <link rel="stylesheet" href="assets/css/slick.min.css">
    <link rel="stylesheet" href="assets/css/nice-select.min.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .college-details {
            display: none;
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px auto;
            max-width: 900px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        
        .college-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        
        .college-card:hover {
            transform: translateY(-5px);
        }
        
        .college-name {
            color: #002f99;
            font-size: 1.5em;
            margin-bottom: 10px;
        }
        
        .college-location, .college-fees, .college-rating {
            margin-bottom: 8px;
            color: #555;
        }
        
        .college-rating {
            color: #ffc107;
            font-weight: bold;
        }
        
        .back-button {
            background-color: #002f99;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            font-weight: bold;
        }
        
        .back-button:hover {
            background-color: #001f66;
        }
        
        .course-title {
            text-align: center;
            color: #002f99;
            margin-bottom: 20px;
            font-size: 1.8em;
        }
        
        .course-card {
            background-color:#ffffff;
            color:#002f99;
            padding:10px 20px;
            border-radius:12px;
            box-shadow:0 2px 6px rgba(0,0,0,0.1);
            font-size:1em;
            transition:all 0.3s ease;
            cursor: pointer;
            margin: 5px;
        }
        
        .course-card:hover {
            background-color: #002f99;
            color: white;
            transform: scale(1.05);
        }
        
        .course-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }
    </style>
</head>

<body>
    <div class="preloader ">
        <button class="th-btn style3 preloaderCls">Cancel Preloader </button>
        <div class="preloader-inner">
            <span class="loader"></span>
        </div>
    </div>
    
    <div class="th-menu-wrapper">
        <div class="th-menu-area text-center">
            <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
            <div class="mobile-logo">
                <a href="index.php"><img src="lak.jpg" alt="Lakshana"></a>
            </div>
            <div class="th-mobile-menu">
                <ul>
                    <li class="menu-item-has-children">
                        <a href="index.php">Home</a>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="course.php">Courses</a>
                    </li>
                    <li class="menu-item-has-children">
                        <a href="gallery.php">Gallery</a>
                        <ul class="sub-menu">
                            <li><a href="gallery.php#images">Images</a></li>
                            <li><a href="gallery.php#videos">Videos</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="about.php">About</a>
                    </li>
                    <li>
                        <a href="contact.php">Contact</a>
                    </li>
                    <li>
                        <a href="testimonial.php">Testimonials</a>
                    </li>
                    <li>
                        <a href="faq.php">FAQ</a>
                    </li>
                    <li>
                        <a href="service.php">Service</a>
                    </li>
                    <li>
                        <a href="scholership.php">Scholarship</a>
                    </li>
                    <li>
                        <a href="career.php">career</a>
                    </li>
                    <li>
                        <a href="admission.php">Admission</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="popup-search-box d-none d-lg-block">
        <button class="searchClose"><i class="fal fa-times"></i></button>
        <form action="#">
            <input type="text" placeholder="What are you looking for?">
            <button type="submit"><i class="fal fa-search"></i></button>
        </form>
    </div>
    
    <div class="sidemenu-wrapper d-none d-lg-block ">
        <div class="sidemenu-content">
            <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
            <div class="widget  ">
                <div class="th-widget-about">
                    <div class="about-logo">
                        <a href="index.php"><img src="lak.jpg" alt="Lakshana" style="width: 100px;"></a>
                    </div>
                    <p class="about-text">Intrinsicly target low-risk high-yield sources with proactive niche markets. Holisticly strategize intermandated.</p>
                    <div class="th-social style2">
                        <h6 class="title">FOLLOW US ON:</h6>
                        <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.twitter.com/"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.linkedin.com/"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.youtube.com/"><i class="fab fa-youtube"></i></a>
                        <a href="https://www.skype.com/"><i class="fab fa-skype"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="widget widget_contact  ">
                <h3 class="widget_title">Get in touch!</h3>
                <div class="th-widget-contact">
                    <div class="info-box-wrap">
                        <div class="info-box_icon">
                            <i class="fas fa-location-dot"></i>
                        </div>
                        <p class="info-box_text">
                            Realme mobile showroom upstair 2nd & 3rd floor,Thirupathur Main Road,Dharmapuri
                        </p>
                    </div>
                    <div class="info-box-wrap">
                        <div class="info-box_icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <a href="mailto:info@Lakshana.com" class="info-box_link">info@Lakshana.com</a>
                    </div>
                    <div class="info-box-wrap">
                        <div class="info-box_icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <a href="tel:+91 95665 36133" class="info-box_link">+91 95665 36133 <br>  +91 74188 32133</a>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>