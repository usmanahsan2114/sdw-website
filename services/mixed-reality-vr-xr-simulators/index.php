<?php
$basePath = '../../';
$pageTitle = 'VR/XR Flight Simulators | Mixed-Reality Training';

$extraHead = <<<'EOT'
<style>
  /* Container centering and optional full-screen overlay */
  #preloader {
    display: flex;
    align-items: center;
    justify-content: center;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: #081a2b;
    z-index: 9999;
  }

  /* Helicopter SVG Container */
  .svg-helicopterLoader {
    width: 200px;
    height: 200px;
    filter: drop-shadow(0 4px 8px rgba(24, 190, 210, 0.3));
  }

  /* Helicopter Body - Static */
  .helicopter-body {
    animation: helicopter-hover 3s ease-in-out infinite;
  }

  /* Main Rotor Animation - Fast Spin */
  .main-rotor {
    animation: rotor-spin 0.1s linear infinite;
    transform-origin: 100px 100px;
  }

  /* Tail Rotor Animation - Fast Spin */
  .tail-rotor {
    animation: rotor-spin 0.08s linear infinite;
    transform-origin: 180px 117px;
  }

  /* Rotor Hub Pulse */
  .rotor-hub {
    animation: hub-pulse 2s ease-in-out infinite;
  }

  .tail-rotor-hub {
    animation: hub-pulse 1.5s ease-in-out infinite;
  }

  /* Loading Dots Animation */
  .loading-dots circle {
    animation: dot-bounce 1.5s ease-in-out infinite;
  }

  /* Keyframes for rotor blade spinning */
  @keyframes rotor-spin {
    from {
      transform: rotate(0deg);
    }

    to {
      transform: rotate(360deg);
    }
  }

  /* Keyframes for helicopter hovering effect */
  @keyframes helicopter-hover {

    0%,
    100% {
      transform: translateY(0px);
    }

    50% {
      transform: translateY(-3px);
    }
  }

  /* Keyframes for rotor hub pulsing */
  @keyframes hub-pulse {

    0%,
    100% {
      opacity: 1;
      transform: scale(1);
    }

    50% {
      opacity: 0.8;
      transform: scale(1.1);
    }
  }

  /* Keyframes for loading dots bouncing */
  @keyframes dot-bounce {

    0%,
    100% {
      transform: translateY(0px);
      opacity: 0.4;
    }

    50% {
      transform: translateY(-2px);
      opacity: 1;
    }
  }

  /* Responsive design for smaller screens */
  @media (max-width: 768px) {
    .svg-helicopterLoader {
      width: 150px;
      height: 150px;
    }
  }

  @media (max-width: 480px) {
    .svg-helicopterLoader {
      width: 120px;
      height: 120px;
    }
  }
</style>
EOT;

include '../../includes/header.php';
?>

    <!-- GT Service-details Section Start -->
    <section class="gt-service-details-section section-padding">
      <div class="container">
        <div class="gt-service-details-wrapper">
          <div class="row g-4">
            <div class="col-lg-8 col-12">
              <div class="gt-service-details-item">
                <div class="gt-service-details-image">
                  <img src="../../assets/img/services/MR/1.jpg" alt="img" />
                </div>
                <div class="gt-service-details-content">
                  <h3>MIXED‑REALITY (VR/XR) SIMULATORS</h3>
                  <p>
                    Transform your training experience with our advanced VR/XR flight simulators. Immerse yourself in a
                    world where virtual reality (VR) and augmented reality (AR) converge, creating unparalleled learning
                    environments. Our technology integrates real and virtual elements, enhancing pilot performance
                    through high-fidelity simulations and realistic scenarios.
                  <ul>
                    <li> <i class="icon-icon-3"></i> AeroMix - Multi Crew</li>
                    <li> <i class="icon-icon-3"></i> AeroFision - Hybrid Infinity</li>
                    <li> <i class="icon-icon-3"></i> AeroFlex - Dual VR</li>
                    </p>
                    <div class="gt-list-item-area">
                      <div class="row align-items-center">
                        <div class="col-xl-6 col-lg-12">
                          <div class="gt-list-item">
                            <h3>Immersive Visual System</h3>
                            <ul class="gt-details-list">
                              <li><i class="icon-icon-3"></i>Experience stunning photorealism with our state-of-the-art
                                Mixed Reality headset, offering an wide field of view and seamless blending of
                                realities.

                              </li>
                            </ul>
                          </div>
                          <div class="gt-list-item">
                            <h3>6 DOF Motion System</h3>
                            <ul class="gt-details-list">
                              <li><i class="icon-icon-3"></i>Fully electric motion simulation that replicates flight
                                dynamics in a compact design.

                              </li>
                            </ul>
                          </div>
                        </div>
                        <div class="col-xl-6 col-lg-12">
                          <div class="gt-list-item">
                            <div class="thumb">
                              <img src="../../assets/img/services/MR/2.jpg" alt="img" />
                            </div>
                          </div>
                        </div>
                        <div class="col-xl-6 col-lg-12">
                          <div class="gt-list-item">
                            <h3>Dynamic Control Loading</h3>
                            <ul class="gt-details-list">
                              <li><i class="icon-icon-3"></i>Advanced system mimicking real-world forces with a peak
                                load of 2000 N for authentic feedback.

                              </li>
                            </ul>
                          </div>
                          <div class="gt-list-item">
                            <h3>Custom Flight Model</h3>
                            <ul class="gt-details-list">
                              <li><i class="icon-icon-3"></i>High-fidelity flight model fine-tuned by expert instructors
                                for realistic training scenarios.

                              </li>
                            </ul>
                          </div>
                        </div>
                      </div>
                    </div>
                    <section class="gt-pricing-section-4 fix section-bg">
                      <div class="horse-shape">
                        <img src="../../assets/img/home-4/shape/right-shape.png" alt="img" />
                      </div>
                      <div class="container">
                        <div class="gt-section-title-area">
                          <div class="gt-section-title text-center">
                            <h2 class="wow splt-txt" data-splitting>
                              BROCHURE & DOWNLOADS
                            </h2>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                            <div class="gt-pricing-box-items bg-white mt-30">
                              <div class="gt-pricing-header">
                                <h3></h3>
                                <h2>
                                  FSDC Overview
                                </h2>
                              </div>
                              <a href="../../assets/pdf/FSDC-Brochure.pdf" target="_blank" class="gt-theme-btn">
                                <span class="gt-text-btn">
                                  <span class="gt-text-2"><i class="icon-icon-1"></i> DOWNLOAD NOW</span>
                                </span>
                              </a>
                            </div>
                          </div>
                          <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                            <div class="gt-pricing-box-items bg-white mt-30">
                              <span class="gt-price-tag">MOST POPULAR</span>
                              <div class="gt-pricing-header">
                                <h2>
                                  AeroMix Multi Crew Series
                                </h2>
                              </div>
                              <ul class="gt-pricing-list-items">
                                <li>
                                  <i class="icon-icon-3"></i>
                                  Super Mushshak
                                  <a href="../../assets/pdf/Brochure-SMK.pdf" target="_blank" class="gt-theme-btn">
                                    <span class="gt-text-btn">
                                      <span class="gt-text-2"><i class="icon-icon-1"></i>DOWNLOAD NOW</span>
                                    </span>
                                  </a>
                                </li>
                                <li>
                                  <i class="icon-icon-3"></i>
                                  Enstrom 280-FX
                                  <a href="../../assets/pdf/Enstrom-Brochure.pdf" target="_blank" class="gt-theme-btn">
                                    <span class="gt-text-btn">
                                      <span class="gt-text-2"><i class="icon-icon-1"></i>DOWNLOAD NOW</span>
                                    </span>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                          <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                            <div class="gt-pricing-box-items bg-white mt-30">
                              <div class="gt-pricing-header">
                                <h2>
                                  AeroSim Pro Series
                                </h2>
                              </div>
                              <ul class="gt-pricing-list-items">
                                <li>
                                  <i class="icon-icon-3"></i>
                                  Mushshak MFI‑17
                                  <a href="../../assets/pdf/Mushshak-Brochure.pdf" target="_blank" class="gt-theme-btn">
                                    <span class="gt-text-btn">
                                      <span class="gt-text-2"><i class="icon-icon-1"></i> DOWNLOAD NOW</span>
                                    </span>
                                  </a>
                                </li>
                                <li>
                                  <i class="icon-icon-3"></i>
                                  Mi‑17
                                  <a href="../../assets/pdf/Mi-17-Brochure.pdf" target="_blank" class="gt-theme-btn">
                                    <span class="gt-text-btn">
                                      <span class="gt-text-2"><i class="icon-icon-1"></i> DOWNLOAD NOW</span>
                                    </span>
                                  </a>
                                </li>
                                <li>
                                  <i class="icon-icon-3"></i>
                                  AS‑350 / H125
                                  <a href="../../assets/pdf/AS-350-Brochure.pdf" target="_blank" class="gt-theme-btn">
                                    <span class="gt-text-btn">
                                      <span class="gt-text-2"><i class="icon-icon-1"></i> DOWNLOAD NOW</span>
                                    </span>
                                  </a>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </section>
                    <h3 class="text">Enhance Crew Readiness!</h3>
                    <p>
                      Train effectively in mixed‑reality environments. <span><a href="../../contact/">Request a VR/XR
                          demo today</a></span>
                    </p>
                    <div class="faq-content">
                      <h3>FAQs</h3>
                      <div class="faq-accordion">
                        <div class="accordion" id="accordion">
                          <div class="accordion-item mb-4">
                            <h5 class="accordion-header">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq1">
                                How immersive is the visual experience?
                              </button>
                            </h5>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#accordion">
                              <div class="accordion-body">
                                Photoreal quality, mixed‑reality industry leading equipment with wide FOV.
                              </div>
                            </div>
                          </div>
                          <div class="accordion-item mb-4">
                            <h5 class="accordion-header">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq2">
                                Does it feature real cockpit force feedback?
                              </button>
                            </h5>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordion">
                              <div class="accordion-body">
                                Yes, full control‑loading up to 2000 N for realistic feedback.
                              </div>
                            </div>
                          </div>
                          <div class="accordion-item mb-4">
                            <h5 class="accordion-header">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq3">
                                Can multiple pilots train together?
                              </button>
                            </h5>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordion">
                              <div class="accordion-body">
                                Yes, supports multi‑crew modules like AeroMix and AeroFlex.
                              </div>
                            </div>
                          </div>
                          <div class="accordion-item">
                            <h5 class="accordion-header">
                              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#faq4">
                                Is instructor control integrated?
                              </button>
                            </h5>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordion">
                              <div class="accordion-body">
                                Fully integrated IOS allows in‑session control and debriefing.
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>


              </div>
            </div>
            <div class="col-lg-4 col-12">
              <div class="gt-main-sideber sticky-style">
                <div class="gt-single-sideber-widget">
                  <div class="gt-widget-title">
                    <h3>Services</h3>
                  </div>
                  <ul>
                    <ul class="service-list">
                      <li>
                        <a href="../../services/full-motion-simulators/">Full Motion Simulators</a>
                        <span><i class="icon-icon-3"></i></span>
                      </li>
                      <li>
                        <a href="../../services/mixed-reality-vr-xr-simulators/">Mixed Reality Simulators</a>
                        <span><i class="icon-icon-3"></i></span>
                      </li>
                      <li>
                        <a href="../../services/custom-solutions/">Custom Solutions</a>
                        <span><i class="icon-icon-3"></i></span>
                      </li>

                    </ul>
                  </ul>
                </div>
                <div class="gt-contact-bg bg-cover" style="
                      background-image: url(assets/img/inner-page/service-details/bg.jpg);
                    ">
                  <div class="gt-contact-content">
                    <h3 style="color: #18bed2;">Need Any Help</h3>
                    <p style="color: #1d1f20;">Nees Any Help, Call Us 24/7 Full Support</p>
                    <div class="gt-contact-item">
                      <div class="gt-icon">
                        <i class="fa-solid fa-phone"></i>
                      </div>
                      <ul class="gt-list">
                        <li><span style="color: #1d1f20;">Call Us:</span></li>
                        <li><a href="tel:++92515177639 " style="color: #1d1f20;">+92515177639</a></li>
                      </ul>
                    </div>
                    <div class="gt-contact-item">
                      <div class="gt-icon">
                        <i class="fa-regular fa-envelope"></i>
                      </div>
                      <ul class="gt-list">
                        <li><span style="color: #1d1f20;">Mail Us</span></li>
                        <li><a href="mailto:info@fsdcpak.com" style="color: #1d1f20;">
                            info@fsdcpak.com
                          </a></li>
                      </ul>
                    </div>
                    <div class="gt-contact-item mb-0">
                      <div class="gt-icon">
                        <i class="fa-solid fa-location-dot"></i>
                      </div>
                      <ul class="gt-list">
                        <li><span style="color: #1d1f20;">Location:</span></li>
                        <li style="color: #1d1f20;">Rawalpindi, Pakistan</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

<?php include '../../includes/footer.php'; ?>
