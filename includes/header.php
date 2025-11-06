<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php echo isset($page_title) ? $page_title : 'College'; ?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="/College/assets/img/favicon.png" rel="icon">
  <link href="/College/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="/College/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/College/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/College/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="/College/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="/College/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="/College/assets/css/main.css" rel="stylesheet">
</head>

<body class="<?php echo isset($body_class) ? $body_class : ''; ?>">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-end">

      <a href="/College/index.php" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="/College/assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">College</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="/College/index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">Home</a></li>
          <li class="dropdown"><a href="/College/about.php"><span>About</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="/College/about.php">About Us</a></li>
              <li><a href="/College/admissions.php">Admissions</a></li>
              <li><a href="/College/academics.php">Academics</a></li>
              <li><a href="/College/faculty-staff.php">Faculty &amp; Staff</a></li>
              <li><a href="/College/campus-facilities.php">Campus &amp; Facilities</a></li>
            </ul>
          </li>

          <li><a href="/College/students-life.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'students-life.php') ? 'active' : ''; ?>">Students Life</a></li>
          <li><a href="/College/news.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'news.php') ? 'active' : ''; ?>">News</a></li>
          <li><a href="/College/events.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'events.php') ? 'active' : ''; ?>">Events</a></li>
          <li><a href="/College/alumni.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'alumni.php') ? 'active' : ''; ?>">Alumni</a></li>
          <li class="dropdown"><a href="#"><span>More Pages</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="/College/news-details.php">News Details</a></li>
              <li><a href="/College/event-details.php">Event Details</a></li>
              <li><a href="/College/privacy.php">Privacy</a></li>
              <li><a href="/College/terms-of-service.php">Terms of Service</a></li>
              <li><a href="/College/404.php">Error 404</a></li>
              <li><a href="/College/starter-page.php">Starter Page</a></li>
            </ul>
          </li>

          <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Dropdown 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li>
          <li><a href="/College/contact.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">