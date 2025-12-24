<?php
$currentPath = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$siteName = 'CodeCapital';
$baseUrl = 'https://codecapital.tech';
$defaultImage = $baseUrl . '/images/logo-white.png';

$pageMeta = [
    'index.php' => [
        'title' => "$siteName - Digital Solutions Provider | Web Development, Design & Marketing",
        'description' => 'CodeCapital provides comprehensive digital solutions including web development, UI/UX design, brand identity, and digital marketing services since 2019. From startups to enterprises.'
    ],
    'about.php' => [
        'title' => "About Us | $siteName",
        'description' => 'Learn about CodeCapital: our mission, vision, and expert team delivering powerful digital solutions and experiences since 2019.'
    ],
    'services.php' => [
        'title' => "Services | Web Development, WordPress, Shopify, UI/UX, Marketing | $siteName",
        'description' => 'Explore CodeCapital services: custom websites, WordPress, Shopify, UI/UX design, API integrations, SEO, and digital marketing.'
    ],
    'projects.php' => [
        'title' => "Projects | Our Work & Case Studies | $siteName",
        'description' => 'Explore CodeCapital projects showcasing brand identity, website redesigns, and marketing transformations that drive growth.'
    ],
    'team.php' => [
        'title' => "Our Team | $siteName",
        'description' => 'Meet the CodeCapital team: leadership, UX/UI designers, frontend and backend developers, and CMS experts.'
    ],
    'blog.php' => [
        'title' => "Blog | Insights on Web, Design & Marketing | $siteName",
        'description' => 'Read CodeCapital insights on web development, UX design, branding, and digital marketing trends.'
    ],
    'blog-single.php' => [
        'title' => "Article | $siteName Blog",
        'description' => 'In-depth article from CodeCapital on design, development, and digital growth.'
    ],
    'contact.php' => [
        'title' => "Contact Us | $siteName",
        'description' => 'Contact CodeCapital for web development, design, and digital marketing services. Let’s build powerful digital experiences.'
    ],
];

$title = $pageMeta[$currentPath]['title'] ?? "$siteName";
$description = $pageMeta[$currentPath]['description'] ?? 'CodeCapital provides comprehensive digital solutions including web development, UI/UX design, brand identity, and digital marketing services since 2019.';
$canonical = $baseUrl . '/' . str_replace(['index.php'], [''], $currentPath);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars($description, ENT_QUOTES); ?>">
    <meta name="keywords" content="web development, UI/UX design, brand identity, digital marketing, CodeCapital, website development, CMS development, SEO services">
    <meta name="author" content="CodeCapital">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES); ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($title, ENT_QUOTES); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($description, ENT_QUOTES); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical, ENT_QUOTES); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($defaultImage, ENT_QUOTES); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($title, ENT_QUOTES); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($description, ENT_QUOTES); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($defaultImage, ENT_QUOTES); ?>">
    <!-- Page Title -->
    <title><?php echo htmlspecialchars($title, ENT_QUOTES); ?></title>
    <!-- Favicon Icon -->
    <link rel="icon" type="image/png" href="images/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="images/favicon/favicon.svg" />
    <link rel="shortcut icon" href="images/favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="images/favicon/apple-touch-icon.png" />
    <link rel="manifest" href="images/favicon/site.webmanifest" />

    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Boldonse&amp;family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&amp;display=swap" rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="css/slicknav.min.css" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <!-- Font Awesome Icon Css-->
    <link href="css/all.min.css" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="css/animate.css" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="css/magnific-popup.css">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="css/mousecursor.css">
    <!-- Main Custom Css -->
    <!-- Main Custom Css -->
    <link href="css/custom.css" rel="stylesheet" media="screen">
    <!-- CodeCapital Css -->
    <link href="css/styles.css" rel="stylesheet" media="screen">
</head>
<body>

<!-- Preloader Start -->
<div class="preloader">
    <div class="loading-container">
        <div class="loading"></div>
        <div id="loading-icon"><img src="images/loader.png" alt=""></div>
    </div>
</div>
<!-- Preloader End -->