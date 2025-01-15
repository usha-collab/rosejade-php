
<?php $page = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1); ?>


<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Rose Jade Inc.</title>
        <!-- Favicon img -->
        <link rel="shortcut icon" href="assets/images/icon.jpg">
        <!-- Bootstarp min css -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
        <!-- Mean menu css -->
        <link rel="stylesheet" href="assets/css/meanmenu.css">
        <!-- All min css -->
        <link rel="stylesheet" href="assets/css/all.min.css">
        <!-- Swiper bundle min css -->
        <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
        <!-- Magnigic popup css -->
        <link rel="stylesheet" href="assets/css/magnific-popup.css">
        <!-- Animate css -->
        <link rel="stylesheet" href="assets/css/animate.css">
        <!-- Nice select css -->
        <link rel="stylesheet" href="assets/css/nice-select.css">
        <!-- Style css -->
        <link rel="stylesheet" href="assets/css/style.css">

        <style>
        .main-menu .active {
            color:#d44467!important;
        }
    </style>
    </head>

    <body>

        <!-- Preloader area start -->
        <!-- <div class="loading">
            <span class="text-capitalize">L</span>
            <span>o</span>
            <span>a</span>
            <span>d</span>
            <span>i</span>
            <span>n</span>
            <span>g</span>
        </div>
        <div id="preloader">
        </div> -->
        <!-- Preloader area end -->

        <!-- Mouse cursor area start here -->
        <div class="mouse-cursor cursor-outer"></div>
        <div class="mouse-cursor cursor-inner"></div>
        <!-- Mouse cursor area end here -->

        <!-- Header area start here -->
        <header class="header-area header-three-area">
            <div class="container header__container">
                <div class="header__main ">
                    <a href="index.php" class="logo">
                        <img src="assets/images/logo/logo.png" alt="logo">
                    </a>
                    <div class="main-menu">
                        <nav>
                            <ul>
                                <li class="has-megamenu active">
                                    <a href="./" class="<?= $page == 'index.php' ? 'active':''; ?>">Home</a>
                                </li>
                                <a href="./about-us" class="<?= $page == 'about.php' ? 'active' : ''; ?>">About Us</a>
                                <li>
                                    <a href="#0"   class="<?= in_array($page, ['line-of-credit.php', 'merchant-cash-advances.php', 'equipment-financing.php']) ? 'active' : ''; ?>">Services <span class="dropdown-icon">▼</span></a>
                                    <ul class="sub-menu">
                                        <li>
                                            <a href="./line-of-credit" class="<?= $page == 'line-of-credit.php' ? 'active' : ''; ?>">Line of Credit</a>
                                        </li>
                                        <li>
                                            <a href="./merchant-cash-advances" class="<?= $page == 'merchant-cash-advances.php' ? 'active' : ''; ?>">Merchant Cash Advances</a>
                                        </li>
                                        <li>
                                            <a
                                                href="./equipment-financing" class="<?= $page == 'equipment-financing.php' ? 'active' : ''; ?>">Equipment Financing</a>
                                        </li>
                                    </ul>
                                </li>
                                <li><a href="./contact-us" class="<?= $page == 'contact.php' ? 'active':''; ?>">Contact Us</a></li>
                            </ul>
                        </nav>
                    </div>
                    <!-- <div class="d-none d-lg-inline-block">
                    <a href="contact.php" class="btn-one">Get A Quote <i
                            class="fa-regular fa-arrow-right-long"></i></a>
                </div> -->
                    <div class="bars d-block d-lg-none">
                        <i id="openButton" class="fa-solid fa-bars"></i>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header area end here -->

        <!-- Sidebar area start here -->
        <div id="targetElement" class="sidebar-area sidebar__hide">
            <div class="sidebar__overlay"></div>
            <a href="index.php" class="logo ">
                <img src="assets/images/logo/mobile.png" alt="logo" style="width:100px; margin-top:-30px;">
            </a>
            <!-- <div class="sidebar__search mb-30">
            <input type="text" placeholder="Search...">
            <i class="fa-regular fa-magnifying-glass"></i>
        </div> -->
            <div class="mobile-menu overflow-hidden"></div>
            <!-- <ul class="info pt-40">
            <li><i class="fa-solid primary-color fa-location-dot"></i> <a href="#0">example@example.com</a>
            </li>
            <li class="py-2"><i class="fa-solid primary-color fa-phone-volume"></i> <a
                    href="tel:+208-6666-0112">+208-6666-0112</a>
            </li>
            <li><i class="fa-solid primary-color fa-paper-plane"></i> <a href="#0">info@example.com</a></li>
        </ul>
        <div class="social-icon mt-20">
            <a href="#0"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#0"><i class="fa-brands fa-twitter"></i></a>
            <a href="#0"><i class="fa-brands fa-linkedin-in"></i></a>
            <a href="#0"><i class="fa-brands fa-youtube"></i></a>
        </div> -->
            <button id="closeButton" class="text-white"><i
                    class="fa-solid fa-xmark"></i></button>
        </div>