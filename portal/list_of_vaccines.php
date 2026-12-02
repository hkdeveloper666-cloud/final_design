<?php
include('base/header.php');

?>

   <aside class="vax-right-panel">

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



<?php
include('base/footer.php');
?>