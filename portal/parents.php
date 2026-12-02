<?php
include('base/header.php');
?>

 <div class="col-md-12" id="parent-portal">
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

            
 <!-- Booking Details & Parent Requests Table -->
            <section class="card w-100 mt-9" id="booking-details">
              <div class="card-body p-4 mt-9">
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



<?php
include('base/footer.php');
?>