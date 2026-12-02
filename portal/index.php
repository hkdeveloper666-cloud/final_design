<?php
       
       include('base/header.php');
       ?>

      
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

       <?php
       
       include('base/footer.php');
       ?>