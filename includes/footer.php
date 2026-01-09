<!-- GT Footer Section Start -->
<footer class="gt-footer-section footer-bg fix" style="
          background-image: url('<?php echo $basePath; ?>assets/img/home/footer-bg.webp');
          background-repeat: no-repeat;
          background-position: center center;
          background-size: cover;
        ">
  <div class="container">
    <div class="gt-footer-widget-wrapper gt-widget-wrapper-3">
      <div class="row">
        <!-- Column 1: About & Logo -->
        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".2s">
          <div class="gt-footer-widget-items">
            <div class="gt-widget-head">
              <a href="<?php echo $basePath; ?>">
                <img src="<?php echo $basePath; ?>assets/img/logo/white-logo.svg" alt="FSDC Aerosolutions Logo"
                  style="max-width: 180px; margin-bottom: 20px;">
              </a>
            </div>
            <div class="gt-footer-content">
              <p class="text-white">
                FSDC Aerosolutions revolutionizes flight training with precision and realism. Trusted by aviation
                professionals for unmatched simulator accuracy.
              </p>
              <div class="gt-social-icon d-flex align-items-center mt-4">
                <a href="https://www.linkedin.com/company/simulator-division-aerosolutions/" target="_blank"><i
                    class="fab fa-linkedin"></i></a>
                <a href="https://www.youtube.com/@FSDCPak" target="_blank"><i class="fab fa-youtube"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Column 2: Quick Links -->
        <div class="col-xl-2 col-lg-2 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".4s">
          <div class="gt-footer-widget-items">
            <div class="gt-widget-head">
              <h3 class="text-white">Quick Links</h3>
            </div>
            <div class="gt-footer-content">
              <ul class="gt-list">
                <li><a href="<?php echo $basePath; ?>">Home</a></li>
                <li><a href="<?php echo $basePath; ?>about/">About Us</a></li>
                <li><a href="<?php echo $basePath; ?>blogs/">Blogs</a></li>
                <li><a href="<?php echo $basePath; ?>our-journey/">Our Journey</a></li>
                <li><a href="<?php echo $basePath; ?>events/">Events</a></li>
                <li><a href="<?php echo $basePath; ?>contact/">Contact Us</a></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Column 3: Services/Events -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".6s">
          <div class="gt-footer-widget-items">
            <div class="gt-widget-head">
              <h3 class="text-white">Our Services</h3>
            </div>
            <div class="gt-footer-content">
              <ul class="gt-list">
                <li><a href="<?php echo $basePath; ?>services/rotary-wing/">Full Motion Simulators</a></li>
                <li><a href="<?php echo $basePath; ?>services/fixed-wing/">Mixed Reality VR XR Simulators</a></li>
                <li><a href="<?php echo $basePath; ?>services/custom-solutions/">Custom Solutions</a></li>
                <li><a href="<?php echo $basePath; ?>services/fixed-wing/">Fixed Wing Simulators</a></li>
                <li><a href="<?php echo $basePath; ?>services/rotary-wing/">Rotary Wing Simulators</a></li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Column 4: Contact Info -->
        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay=".8s">
          <div class="gt-footer-widget-items">
            <div class="gt-widget-head">
              <h3 class="text-white">Contact Us</h3>
            </div>
            <div class="gt-footer-content">
              <ul class="gt-list">
                <li class="d-flex align-items-start gap-2 mb-3">
                  <i class="fas fa-map-marker-alt mt-1 text-theme"></i>
                  <span class="text-white">Rawalpindi, Pakistan</span>
                </li>
                <li class="d-flex align-items-center gap-2 mb-2">
                  <i class="fas fa-envelope text-theme"></i>
                  <a href="mailto:info@fsdcpak.com">info@fsdcpak.com</a>
                </li>
                <li class="d-flex align-items-center gap-2 mb-3">
                  <i class="fas fa-envelope text-theme"></i>
                  <a href="mailto:simulators@aerosolutionz.com">simulators@aerosolutionz.com</a>
                </li>
                <li class="d-flex align-items-center gap-2">
                  <i class="fas fa-phone-alt text-theme"></i>
                  <a href="tel:+92515177639">+92 51 5177639</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer Bottom -->
  <div class="footer-bottom footer-bottom-3 wow fadeInUp" data-wow-delay=".3s"
    style="border-top: 1px solid rgba(255,255,255,0.1);">
    <div class="container">
      <div class="gt-footer-wrapper-3 d-flex flex-wrap justify-content-between align-items-center">
        <p class="mb-0">© <?php echo date('Y'); ?> <b>FSDC Aerosolutions </b>. All Rights Reserved.</p>
        <ul class="gt-bottom-list d-flex gap-4 mb-0">
          <li><a href="<?php echo $basePath; ?>contact/">Terms & Conditions</a></li>
          <li><a href="<?php echo $basePath; ?>contact/">Privacy Policy</a></li>
        </ul>
      </div>
    </div>
  </div>
</footer>

<!-- ==== color switcher start ==== -->
<div class="color-palate">
  <button class="color-trigger">
    <i class="fa-solid fa-gear"></i>
  </button>
  <button class="close-color-trigger">
    <i class="fa-solid fa-xmark"></i>
  </button>
  <div class="color-palate-inner">
    <a href="<?php echo $basePath; ?>" class="palate-logo">
      <img src="<?php echo $basePath; ?>assets/img/logo/black-logo.svg" alt="FSDC Black Logo" loading="lazy" />
    </a>
    <div class="various-color clearfix">
      <h6>Multiple Colors</h6>
      <div class="color-picker-panel">
        <label><input type="color" data-var="--gt-theme" value="#E63946" /></label>
        <label><input type="color" data-var="--gt-theme" value="#246af4" /></label>
        <label><input type="color" data-var="--gt-theme" value="#122f2a" /></label>
        <label><input type="color" data-var="--gt-theme" value="#e092fd" /></label>
      </div>
    </div>
    <h6>RTL Version</h6>
    <ul class="rtl-version option-box">
      <li class="rtl">RTL Version</li>
      <li>LTR Version</li>
    </ul>
    <h6>Boxed Version</h6>
    <ul class="box-version option-box">
      <li class="box">Boxed</li>
      <li>Full width</li>
    </ul>
  </div>
</div>
</div>

<!--<< All JS Plugins >>-->
<!-- Critical: jQuery must load first, others can defer -->
<script src="<?php echo $basePath; ?>assets/js/jquery-3.7.1.min.js"></script>
<!-- Defer non-critical scripts to improve page load -->
<script src="<?php echo $basePath; ?>assets/js/viewport.jquery.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/bootstrap.bundle.min.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/jquery.nice-select.min.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/jquery.waypoints.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/jquery.counterup.min.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/swiper-bundle.min.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/jquery.meanmenu.min.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/jquery.magnific-popup.min.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/splitting.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/splitting-animation.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/template-settings.js" defer></script>
<script src="<?php echo $basePath; ?>assets/js/main.js" defer></script>

<?php
if (isset($extraScripts)) {
  echo $extraScripts;
}
?>
</body>

</html>