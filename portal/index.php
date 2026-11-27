<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VAXORA — Admin &amp; Healthcare Portal</title>
  <link rel="shortcut icon" type="image/svg+xml" href="../assets/img/vaxora-favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.min.css" />
  <link rel="stylesheet" href="assets/css/vaxora-glass.css" />
</head>

<body>
  <!-- Subtle SVG Ambient Glass Backdrop -->
  <svg class="vax-ambient-backdrop" viewBox="0 0 1440 900" preserveAspectRatio="none" aria-hidden="true">
    <defs>
      <radialGradient id="vaxOrb1" cx="15%" cy="15%" r="45%">
        <stop offset="0%" stop-color="#A78BFA" stop-opacity="0.22"/>
        <stop offset="100%" stop-color="#A78BFA" stop-opacity="0"/>
      </radialGradient>
      <radialGradient id="vaxOrb2" cx="88%" cy="20%" r="42%">
        <stop offset="0%" stop-color="#38BDF8" stop-opacity="0.2"/>
        <stop offset="100%" stop-color="#38BDF8" stop-opacity="0"/>
      </radialGradient>
    </defs>
    <rect width="1440" height="900" fill="url(#vaxOrb1)"/>
    <rect width="1440" height="900" fill="url(#vaxOrb2)"/>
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
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
          </div>
        </div>

        <!-- Sidebar navigation -->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <span class="hide-menu">ADMIN PORTAL</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link active" href="#dashboard-overview" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/></svg>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="#booking-details" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span class="hide-menu">Child Details</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="#vaccination-dates" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="3"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
                <span class="hide-menu">Vaccination Dates</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="#charts-section" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                <span class="hide-menu">Vaccination Reports</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="#vaccine-inventory" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m18 2 4 4"/><path d="m17 7 3-3"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-.6-.6c-1-1-1-2.5 0-3.4L15 5"/><path d="m9 11 4 4"/><path d="m5 19-3 3"/></svg>
                <span class="hide-menu">List of Vaccines</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="#booking-details" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span class="hide-menu">Parent Requests</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="#hospital-portal" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/></svg>
                <span class="hide-menu">Hospitals</span>
              </a>
            </li>

            <li class="nav-small-cap">
              <span class="hide-menu">PORTAL VIEWS</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="#parent-portal" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <span class="hide-menu">Parent Portal</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="#hospital-portal" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                <span class="hide-menu">Hospital Portal</span>
              </a>
            </li>

            <li class="nav-small-cap">
              <span class="hide-menu">ACCOUNT</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./login.php" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                <span class="hide-menu">Login</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./register.php" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                <span class="hide-menu">Register</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="../index.html" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span class="hide-menu">Public Website</span>
              </a>
            </li>
          </ul>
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
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
              </a>
            </li>
            <li class="nav-item d-none d-sm-block">
              <div>
                <h1 class="vax-header-title">VAXORA Admin Command Center</h1>
                <p class="vax-header-subtitle">Child Immunization, Hospital Network &amp; Booking Oversight</p>
              </div>
            </li>
          </ul>

          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end gap-2">
              <li class="nav-item d-none d-md-block">
                <span class="vax-pill-badge">
                  <span style="width:7px;height:7px;border-radius:50%;background:#10b981;display:inline-block;"></span>
                  All Portals Active
                </span>
              </li>
              <li class="nav-item">
                <a class="nav-link nav-icon-hover" href="#vaccination-dates" title="Upcoming Vaccinations">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                  <div class="notification bg-primary rounded-circle"></div>
                </a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                  <img src="assets/images/profile/user-1.jpg" alt="Admin Profile" width="35" height="35" class="rounded-circle">
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="#dashboard-overview" class="d-flex align-items-center gap-2 dropdown-item">
                      <p class="mb-0 fs-3">Admin Overview</p>
                    </a>
                    <a href="#parent-portal" class="d-flex align-items-center gap-2 dropdown-item">
                      <p class="mb-0 fs-3">Parent Portal</p>
                    </a>
                    <a href="#hospital-portal" class="d-flex align-items-center gap-2 dropdown-item">
                      <p class="mb-0 fs-3">Hospital Portal</p>
                    </a>
                    <a href="./login.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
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
        <div class="vax-workspace-grid">

          <!-- CENTER MAIN COLUMN -->
          <div class="vax-main-column">

            <!-- Welcome Hero Card -->
            <section class="vax-welcome-banner" aria-label="Welcome Banner">
              <svg class="vax-welcome-banner-svg" viewBox="0 0 240 180" fill="none" aria-hidden="true">
                <defs>
                  <linearGradient id="bannerShieldGrad" x1="20" y1="10" x2="220" y2="170" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#6B63FF" stop-opacity="0.22"/>
                    <stop offset="100%" stop-color="#38BDF8" stop-opacity="0.18"/>
                  </linearGradient>
                </defs>
                <circle cx="165" cy="82" r="74" fill="url(#bannerShieldGrad)"/>
                <path d="M165 36L205 51V85C205 113 187 134 165 143C143 134 125 113 125 85V51L165 36Z" fill="#FFFFFF" fill-opacity="0.55" stroke="#FFFFFF" stroke-width="1.5"/>
                <path d="M161 68H169V82H183V90H169V104H161V90H147V82H161V68Z" fill="#5B6CF9" fill-opacity="0.78"/>
              </svg>

              <div class="vax-welcome-kicker">Welcome Back, Administrator</div>
              <h2 class="vax-welcome-title">Child Immunization &amp; Hospital Operations</h2>
              <p class="vax-welcome-desc">Review parent appointment requests, monitor upcoming vaccination dates, and oversee hospital &amp; vaccine stock across the VAXORA network.</p>
              <div class="vax-welcome-bar">
                <span><strong>18</strong> Active Hospitals</span>
                <span>•</span>
                <span><strong>42</strong> Upcoming Vaccinations</span>
                <span>•</span>
                <span><strong>7</strong> Pending Parent Requests</span>
              </div>
            </section>

            <!-- Key VAXORA KPI Cards -->
            <section class="vax-kpi-grid" aria-label="Key Statistics">
              <div class="vax-kpi-card">
                <div class="vax-kpi-label">Total Children</div>
                <div class="vax-kpi-value">1,248</div>
                <div class="vax-kpi-meta">912 Registered Parents</div>
              </div>
              <div class="vax-kpi-card">
                <div class="vax-kpi-label">Registered Hospitals</div>
                <div class="vax-kpi-value">22</div>
                <div class="vax-kpi-meta">18 Active • 4 Inactive</div>
              </div>
              <div class="vax-kpi-card">
                <div class="vax-kpi-label">Available Vaccines</div>
                <div class="vax-kpi-value">14</div>
                <div class="vax-kpi-meta">2 Low / Unavailable</div>
              </div>
              <div class="vax-kpi-card">
                <div class="vax-kpi-label">Completed Doses</div>
                <div class="vax-kpi-value">3,840</div>
                <div class="vax-kpi-meta">98.4% On-Time Rate</div>
              </div>
            </section>

            <!-- Charts Section (Preserving #chart, #breakup, #earning for dashboard.js) -->
            <section class="row g-3" id="charts-section">
              <div class="col-lg-8 d-flex align-items-stretch">
                <div class="card w-100">
                  <div class="card-body">
                    <div class="d-sm-flex d-block align-items-center justify-content-between mb-3">
                      <div>
                        <h5 class="card-title fw-semibold mb-1">Vaccination Activity Overview</h5>
                        <p class="text-muted fs-2 mb-0">Completed vs. scheduled immunizations across partner hospitals</p>
                      </div>
                      <div class="mt-2 mt-sm-0">
                        <select class="form-select form-select-sm" aria-label="Select Month">
                          <option value="1">Current Quarter</option>
                          <option value="2">Last 30 Days</option>
                          <option value="3">Annual View</option>
                        </select>
                      </div>
                    </div>
                    <div id="chart"></div>
                  </div>
                </div>
              </div>

              <div class="col-lg-4 d-flex flex-column gap-3">
                <div class="card overflow-hidden">
                  <div class="card-body p-4">
                    <h5 class="card-title mb-3 fw-semibold">Dose Completion</h5>
                    <div class="row align-items-center">
                      <div class="col-7">
                        <h4 class="fw-semibold mb-2">3,840</h4>
                        <p class="fs-2 text-muted mb-2">+9% vs last period</p>
                        <div class="d-flex flex-column gap-1">
                          <div><span class="round-8 bg-primary rounded-circle me-2 d-inline-block"></span><span class="fs-2">Completed</span></div>
                          <div><span class="round-8 bg-light-primary rounded-circle me-2 d-inline-block"></span><span class="fs-2">Upcoming</span></div>
                        </div>
                      </div>
                      <div class="col-5">
                        <div class="d-flex justify-content-center">
                          <div id="breakup"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="card">
                  <div class="card-body pb-2">
                    <h5 class="card-title mb-1 fw-semibold">Monthly Coverage Trend</h5>
                    <h4 class="fw-semibold mb-1">98.4%</h4>
                    <p class="fs-2 text-muted mb-0">Verified hospital updates</p>
                  </div>
                  <div id="earning"></div>
                </div>
              </div>
            </section>

            <!-- Booking Details & Parent Requests Table -->
            <section class="card w-100" id="booking-details">
              <div class="card-body p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                  <div>
                    <h5 class="card-title fw-semibold mb-1">Parent Requests &amp; Booking Details</h5>
                    <p class="text-muted fs-2 mb-0">Approve or review upcoming child vaccination appointments</p>
                  </div>
                  <span class="vax-pill-badge">Date-Wise Schedule</span>
                </div>
                <div class="table-responsive">
                  <table class="table text-nowrap mb-0 align-middle">
                    <thead>
                      <tr>
                        <th>Child</th>
                        <th>Parent</th>
                        <th>Hospital</th>
                        <th>Vaccine &amp; Date</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          <h6 class="fw-semibold mb-0">Aarav Sharma</h6>
                          <span class="fs-2 text-muted">Age: 14 mos</span>
                        </td>
                        <td>Priya Sharma</td>
                        <td>City Care Children’s Hospital</td>
                        <td>
                          <div class="fw-semibold">MMR Booster</div>
                          <span class="fs-2 text-muted">Nov 28, 2026 • 10:00 AM</span>
                        </td>
                        <td><span class="vax-status-pill vax-status-approved">Approved</span></td>
                      </tr>
                      <tr>
                        <td>
                          <h6 class="fw-semibold mb-0">Maya Lin</h6>
                          <span class="fs-2 text-muted">Age: 6 mos</span>
                        </td>
                        <td>Daniel Lin</td>
                        <td>Metro Pediatric Center</td>
                        <td>
                          <div class="fw-semibold">Polio (OPV-3)</div>
                          <span class="fs-2 text-muted">Nov 29, 2026 • 11:30 AM</span>
                        </td>
                        <td><span class="vax-status-pill vax-status-pending">Pending Approval</span></td>
                      </tr>
                      <tr>
                        <td>
                          <h6 class="fw-semibold mb-0">Noah Patel</h6>
                          <span class="fs-2 text-muted">Age: 2 yrs</span>
                        </td>
                        <td>Meera Patel</td>
                        <td>Sunrise Community Clinic</td>
                        <td>
                          <div class="fw-semibold">DTaP Dose 4</div>
                          <span class="fs-2 text-muted">Nov 25, 2026 • Completed</span>
                        </td>
                        <td><span class="vax-status-pill vax-status-available">Vaccinated</span></td>
                      </tr>
                      <tr>
                        <td>
                          <h6 class="fw-semibold mb-0">Sofia Khan</h6>
                          <span class="fs-2 text-muted">Age: 9 mos</span>
                        </td>
                        <td>Tariq Khan</td>
                        <td>St. Jude General Hospital</td>
                        <td>
                          <div class="fw-semibold">Hepatitis B</div>
                          <span class="fs-2 text-muted">Dec 02, 2026 • 09:15 AM</span>
                        </td>
                        <td><span class="vax-status-pill vax-status-approved">Approved</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>

            <!-- Cohesive Parent & Hospital Portal Overview Cards -->
            <section class="row g-3">
              <div class="col-md-6" id="parent-portal">
                <div class="card h-100">
                  <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                      <h5 class="card-title fw-semibold mb-0">Parent Portal Summary</h5>
                      <span class="vax-status-pill vax-status-approved">912 Parents</span>
                    </div>
                    <p class="fs-3 text-muted mb-3">Parents maintain child profiles, track upcoming vaccination alerts, search hospitals, and download infant vaccination reports.</p>
                    <div class="d-flex flex-column gap-2">
                      <div class="vax-stock-item">
                        <span class="fs-3 fw-semibold">Child Profile &amp; History</span>
                        <span class="vax-status-pill vax-status-available">Synced</span>
                      </div>
                      <div class="vax-stock-item">
                        <span class="fs-3 fw-semibold">Hospital Booking Requests</span>
                        <span class="vax-status-pill vax-status-pending">7 Pending</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-6" id="hospital-portal">
                <div class="card h-100">
                  <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                      <h5 class="card-title fw-semibold mb-0">Hospital Portal Summary</h5>
                      <span class="vax-status-pill vax-status-available">18 Active</span>
                    </div>
                    <p class="fs-3 text-muted mb-3">Registered hospitals receive admin-approved appointments and update each child’s status to Vaccinated or Not Vaccinated.</p>
                    <div class="d-flex flex-column gap-2">
                      <div class="vax-stock-item">
                        <span class="fs-3 fw-semibold">City Care Children’s Hospital</span>
                        <span class="vax-status-pill vax-status-available">Active</span>
                      </div>
                      <div class="vax-stock-item">
                        <span class="fs-3 fw-semibold">Metro Pediatric Center</span>
                        <span class="vax-status-pill vax-status-available">Active</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>

          </div>
          <!-- END CENTER MAIN COLUMN -->

          <!-- RIGHT INFORMATION PANEL (Reference-Inspired) -->
          <aside class="vax-right-panel">

            <!-- Quick Admin Module Tiles -->
            <div class="card">
              <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-3">Admin Modules</h5>
                <div class="vax-module-tiles">
                  <a href="#booking-details" class="vax-module-tile">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    <span>Child Details</span>
                  </a>
                  <a href="#vaccination-dates" class="vax-module-tile">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="3"/><path d="M3 10h18"/></svg>
                    <span>Next Dates</span>
                  </a>
                  <a href="#charts-section" class="vax-module-tile">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                    <span>Reports</span>
                  </a>
                  <a href="#vaccine-inventory" class="vax-module-tile">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m18 2 4 4"/><path d="M19 9 8.7 19.3c-1 1-2.5 1-3.4 0l-.6-.6c-1-1-1-2.5 0-3.4L15 5"/></svg>
                    <span>Vaccines</span>
                  </a>
                  <a href="#booking-details" class="vax-module-tile">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    <span>Requests</span>
                  </a>
                  <a href="#hospital-portal" class="vax-module-tile">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/></svg>
                    <span>Hospitals</span>
                  </a>
                </div>
              </div>
            </div>

            <!-- Vaccine Availability Card -->
            <div class="card" id="vaccine-inventory">
              <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-3">Vaccine Availability</h5>
                <div class="d-flex flex-column gap-2">
                  <div class="vax-stock-item">
                    <div>
                      <div class="fs-3 fw-semibold text-dark">MMR Vaccine</div>
                      <span class="fs-2 text-muted">420 doses ready</span>
                    </div>
                    <span class="vax-status-pill vax-status-available">Available</span>
                  </div>
                  <div class="vax-stock-item">
                    <div>
                      <div class="fs-3 fw-semibold text-dark">Polio (OPV)</div>
                      <span class="fs-2 text-muted">310 doses ready</span>
                    </div>
                    <span class="vax-status-pill vax-status-available">Available</span>
                  </div>
                  <div class="vax-stock-item">
                    <div>
                      <div class="fs-3 fw-semibold text-dark">Hepatitis B</div>
                      <span class="fs-2 text-muted">195 doses ready</span>
                    </div>
                    <span class="vax-status-pill vax-status-available">Available</span>
                  </div>
                  <div class="vax-stock-item">
                    <div>
                      <div class="fs-3 fw-semibold text-dark">Rotavirus</div>
                      <span class="fs-2 text-muted">Restock scheduled</span>
                    </div>
                    <span class="vax-status-pill vax-status-unavailable">Unavailable</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Upcoming Vaccination Queue & Activity -->
            <div class="card" id="vaccination-dates">
              <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-3">Upcoming Vaccination Queue</h5>
                <ul class="timeline-widget mb-0 position-relative">
                  <li class="timeline-item d-flex position-relative overflow-hidden">
                    <div class="timeline-time text-dark flex-shrink-0 text-end">10:00 AM</div>
                    <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                      <span class="timeline-badge border-2 border border-primary flex-shrink-0 my-8"></span>
                      <span class="timeline-badge-border d-block flex-shrink-0"></span>
                    </div>
                    <div class="timeline-desc fs-3 text-dark mt-n1">Aarav Sharma — MMR Booster</div>
                  </li>
                  <li class="timeline-item d-flex position-relative overflow-hidden">
                    <div class="timeline-time text-dark flex-shrink-0 text-end">11:30 AM</div>
                    <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                      <span class="timeline-badge border-2 border border-info flex-shrink-0 my-8"></span>
                      <span class="timeline-badge-border d-block flex-shrink-0"></span>
                    </div>
                    <div class="timeline-desc fs-3 text-dark mt-n1">Maya Lin — Polio OPV-3</div>
                  </li>
                  <li class="timeline-item d-flex position-relative overflow-hidden">
                    <div class="timeline-time text-dark flex-shrink-0 text-end">02:15 PM</div>
                    <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                      <span class="timeline-badge border-2 border border-success flex-shrink-0 my-8"></span>
                      <span class="timeline-badge-border d-block flex-shrink-0"></span>
                    </div>
                    <div class="timeline-desc fs-3 text-dark mt-n1">Noah Patel — Marked Vaccinated</div>
                  </li>
                  <li class="timeline-item d-flex position-relative overflow-hidden">
                    <div class="timeline-time text-dark flex-shrink-0 text-end">04:00 PM</div>
                    <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                      <span class="timeline-badge border-2 border border-warning flex-shrink-0 my-8"></span>
                    </div>
                    <div class="timeline-desc fs-3 text-dark mt-n1">Sofia Khan — Request Pending</div>
                  </li>
                </ul>
              </div>
            </div>

          </aside>
          <!-- END RIGHT INFORMATION PANEL -->

        </div>

        <div class="py-4 text-center">
          <p class="mb-0 fs-3 text-muted">© VAXORA — Child Vaccination &amp; Healthcare Management System</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Existing JavaScript Preserved Untouched -->
  <script src="assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/sidebarmenu.js"></script>
  <script src="assets/js/app.min.js"></script>
  <script src="assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="assets/js/dashboard.js"></script>
</body>

</html>
