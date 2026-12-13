<?php



include('config/vaxora_db.php');

$user_id =  $_SESSION['user_id'];
$role = $_SESSION['role'];

$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn , $query);
$row = mysqli_fetch_array($result);

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VAXORA — Admin &amp; Healthcare Portal</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.min.css" />
    <link rel="stylesheet" href="assets/css/vaxora-glass.css" />

    <link rel="shortcut icon" href="assets/images/logos/vaxora-favicon.svg" type="image/x-icon">
</head>

<body>
    <!-- Subtle SVG Ambient Glass Backdrop -->
    <svg class="vax-ambient-backdrop" viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <radialGradient id="vaxOrb1" cx="15%" cy="15%" r="45%">
                <stop offset="0%" stop-color="#A78BFA" stop-opacity="0.22" />
                <stop offset="100%" stop-color="#A78BFA" stop-opacity="0" />
            </radialGradient>
            <radialGradient id="vaxOrb2" cx="88%" cy="20%" r="42%">
                <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.2" />
                <stop offset="100%" stop-color="#38BDF8" stop-opacity="0" />
            </radialGradient>
        </defs>
        <rect width="1440" height="900" fill="url(#vaxOrb1)" />
        <rect width="1440" height="900" fill="url(#vaxOrb2)" />
    </svg>

    <!-- Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">
        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.php" class="text-nowrap logo-img">
                        <img src="assets/images/logos/vaxora-logo-compact.svg" width="164" alt="VAXORA Logo" />
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </div>
                </div>

                <!-- Sidebar navigation -->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">

                  <?php
                      if($role == "admin"){
                  ?>
                    <!-- Admin Start -->
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <span class="hide-menu">ADMIN PORTAL</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link active" href="index.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="9" rx="2" />
                                    <rect x="14" y="3" width="7" height="5" rx="2" />
                                    <rect x="14" y="12" width="7" height="9" rx="2" />
                                    <rect x="3" y="16" width="7" height="5" rx="2" />
                                </svg>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="child_detailes.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                <span class="hide-menu">Child Details</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="vaccination_dates.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="3" />
                                    <path d="M16 2v4" />
                                    <path d="M8 2v4" />
                                    <path d="M3 10h18" />
                                </svg>
                                <span class="hide-menu">Vaccination Dates</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="vaccination_reports.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 3v18h18" />
                                    <path d="m19 9-5 5-4-4-3 3" />
                                </svg>
                                <span class="hide-menu">Vaccination Reports</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="vaccination_records.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 3v18h18" />
                                    <path d="m19 9-5 5-4-4-3 3" />
                                </svg>
                                <span class="hide-menu">Vaccines</span>
                            </a>
                        </li>


                        <li class="sidebar-item">
                            <a class="sidebar-link" href="list_of_vaccines.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m18 2 4 4" />
                                    <path d="m17 7 3-3" />
                                    <path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-.6-.6c-1-1-1-2.5 0-3.4L15 5" />
                                    <path d="m9 11 4 4" />
                                    <path d="m5 19-3 3" />
                                </svg>
                                <span class="hide-menu">List of Vaccines</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="parents_requests.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M9 11l3 3L22 4" />
                                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                                </svg>
                                <span class="hide-menu">Parent Requests</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="hospitals.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 21h18" />
                                    <path d="M5 21V7l8-4v18" />
                                    <path d="M19 21V11l-6-4" />
                                    <path d="M9 9v.01" />
                                    <path d="M9 12v.01" />
                                    <path d="M9 15v.01" />
                                </svg>
                                <span class="hide-menu">Manage Hospitals</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="hospitals.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 21h18" />
                                    <path d="M5 21V7l8-4v18" />
                                    <path d="M19 21V11l-6-4" />
                                    <path d="M9 9v.01" />
                                    <path d="M9 12v.01" />
                                    <path d="M9 15v.01" />
                                </svg>
                                <span class="hide-menu">Booking Details</span>
                            </a>
                        </li>

                    </ul>
                    <!-- Admin End -->
                     <?php
                        }
                        else if($role == "parent"){
                     ?>

                    <!-- Parent Start -->
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <span class="hide-menu">Parent</span>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="child_detailes.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                <span class="hide-menu">Child Details</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="vaccination_dates.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="3" />
                                    <path d="M16 2v4" />
                                    <path d="M8 2v4" />
                                    <path d="M3 10h18" />
                                </svg>
                                <span class="hide-menu">Vaccination Dates</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="book_hospital.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 3v18h18" />
                                    <path d="m19 9-5 5-4-4-3 3" />
                                </svg>
                                <span class="hide-menu">Book Hospital</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="vaccination_reports.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 3v18h18" />
                                    <path d="m19 9-5 5-4-4-3 3" />
                                </svg>
                                <span class="hide-menu">Vaccination Reports</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="my_profile.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 3v18h18" />
                                    <path d="m19 9-5 5-4-4-3 3" />
                                </svg>
                                <span class="hide-menu">My Profile</span>
                            </a>
                        </li>






                    </ul>
                    <!-- Parent End -->
                     <?php
                     } else {
                     ?>

                    <!-- Hospital Start -->
                    <ul id="sidebarnav">
                        <li class="nav-small-cap">
                            <span class="hide-menu">Parent</span>
                        </li>

                         <li class="sidebar-item">
                            <a class="sidebar-link active" href="index.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="9" rx="2" />
                                    <rect x="14" y="3" width="7" height="5" rx="2" />
                                    <rect x="14" y="12" width="7" height="9" rx="2" />
                                    <rect x="3" y="16" width="7" height="5" rx="2" />
                                </svg>
                                <span class="hide-menu">Dashboard</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="manage_hospital_vaccines.php" aria-expanded="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                </svg>
                                <span class="hide-menu">Update Vaccine Status</span>
                            </a>
                        </li>


                    </ul>
                    <!-- Hospital End -->

                    <?php
                    }
                    ?>

                </nav>
                <!-- End Sidebar navigation -->
            </div>
        </aside>
        <!-- Sidebar End -->

        <!-- Main wrapper -->
        <div class="body-wrapper">
            <!-- Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav align-items-center gap-2">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse"
                                href="javascript:void(0)">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round">
                                    <line x1="3" y1="6" x2="21" y2="6" />
                                    <line x1="3" y1="12" x2="21" y2="12" />
                                    <line x1="3" y1="18" x2="21" y2="18" />
                                </svg>
                            </a>
                        </li>
                        <li class="nav-item d-none d-sm-block">

                            <?php if($role == 'admin'){  ?>

                            <div>
                                <h1 class="vax-header-title">Welcome <?php echo $row['full_name']; ?></h1>
                                <p class="vax-header-subtitle">Admin Portal Child Immunization, Hospital Network &amp;
                                    Booking Oversight</p>
                            </div>
                            <?php } ?>

                            <?php if($role == 'parent'){  ?>

                            <div>
                                <h1 class="vax-header-title">Welcome, <?php echo $row['full_name']; ?></h1>
                                <p class="vax-header-subtitle">Manage Your Child Vaccination, Hospital Network &amp;
                                    Booking Oversight</p>
                            </div>
                            <?php } ?>

                            <?php if($role == 'hospital'){  ?>

                            <div>
                                <h1 class="vax-header-title">Welcome <?php echo $row['full_name']; ?></h1>
                                <p class="vax-header-subtitle">Manage Your Vaccination System In Smart Way &amp; Booking
                                    Oversight</p>
                            </div>
                            <?php } ?>


                        </li>
                    </ul>

                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end gap-2">
                            <li class="nav-item">
                                <a class="nav-link nav-icon-hover" href="#vaccination-dates"
                                    title="Upcoming Vaccinations">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9" />
                                        <path d="M10.3 21a1.94 1.94 0 0 0 3.4 0" />
                                    </svg>
                                    <div class="notification bg-primary rounded-circle"></div>
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="assets/images/profile/user-1.jpg" alt="Admin Profile" width="35"
                                        height="35" class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="#dashboard-overview"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <p class="mb-0 fs-3">Admin Overview</p>
                                        </a>


                                        <a href="logout.php"
                                            class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!-- Header End -->

            <div class="container-fluid" id="dashboard-overview">
                <!-- macOS Three-Column Workspace Grid (Sidebar + Main Column + Right Info Panel) -->