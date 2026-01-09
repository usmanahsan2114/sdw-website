<?php
$basePath = '../../';
$pageTitle = 'Full-Motion Aircraft Simulators | FSDC Aerosolutions ';

$extraHead = <<<'EOT'
<style>
  :root {
    --accent: #18bed2;
    --accent-new: rgba(0, 229, 255, 0.8);
    --accent-light: rgba(24, 190, 210, 0.3);
    --glow: rgba(24, 190, 210, 0.15);
  }

  /* wrapper perspective for 3D */
  .neww-wrapper {
    position: relative;
    width: 900px;
    height: 900px;
    margin: 0 auto;
    perspective: 1000px;
    overflow: hidden;
  }

  /* center image parallax */
  .neww-center-image {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 400px;
    transform: translate(-50%, -50%);
    transition: transform 0.2s ease-out;
    will-change: transform;
  }

  .neww-center-image img {
    display: block;
    width: 100%;
    height: auto;
    pointer-events: none;
  }

  /* base text container – cloud style */
  .neww-text-container {
    position: absolute;
    padding: 12px 16px;
    background: var(--accent-light);
    border: 4px solid var(--accent);
    border-radius: 30px;
    box-sizing: border-box;
    overflow: hidden;
    cursor: pointer;
    z-index: 1;
    transform-style: preserve-3d;
    transition: box-shadow 0.3s ease, border-color 0.3s ease,
      background 0.3s ease;

    /* cloud “puffs” with extra shadows */
    box-shadow: 20px -20px 0 -5px var(--accent-light),
      -25px -15px 0 -5px var(--accent-light),
      30px -10px 0 -5px var(--accent-light),
      0 2px 8px rgba(0, 0, 0, 0.1);
  }

  .neww-text-container h2 {
    margin: 0;
    font-size: 1.2rem;
    color: #081a2b;
    white-space: nowrap;
  }

  .neww-text-container ul,
  .neww-text-container p {
    display: none;
  }

  /* expanded state – solid accent background on hover */
  .neww-text-container.expanded {
    width: 300px;
    height: 200px;
    border-radius: 40px;
    background: var(--accent-new);
  }

  .neww-text-container.expanded ul,
  .neww-text-container.expanded p {
    display: block;
    margin-top: 8px;
  }

  .neww-text-container ul {
    list-style: none;
    margin: 0;
    padding-left: 1em;
  }

  .neww-text-container ul li {
    position: relative;
    margin-bottom: 0.4em;
    padding-left: 0.6em;
    font-size: 0.95rem;
    color: #000;
  }

  .neww-text-container ul li::before {
    content: "•";
    position: absolute;
    left: 0;
    color: var(--accent);
  }

  .neww-text-container p {
    margin: 0;
    font-size: 0.95rem;
    line-height: 1.4;
    color: #000;
  }

  /* positions */
  .neww-left-1 {
    top: 30%;
    left: 12%;
    transform: translateY(-50%);
  }

  .neww-left-2 {
    top: 50%;
    left: 2%;
    transform: translateY(-50%);
  }

  .neww-left-3 {
    top: 70%;
    left: 12%;
    transform: translateY(-50%);
  }

  .neww-right-1 {
    top: 30%;
    right: 12%;
    transform: translateY(-50%);
  }

  .neww-right-2 {
    top: 50%;
    right: 8%;
    transform: translateY(-50%);
  }

  .neww-right-3 {
    top: 70%;
    right: 12%;
    transform: translateY(-50%);
  }

  .neww-bottom {
    bottom: 18%;
    left: 50%;
    transform: translateX(-50%);
  }

  /* click‐highlight */
  .neww-highlight {
    background: var(--glow);
    box-shadow: 0 0 0 4px var(--glow) !important;
    z-index: 999 !important;
  }

  .neww-margin {
    margin-top: -170px;
    margin-bottom: -100px;
  }

  /* Mobile & small screens: image on top, text boxes stacked */
  @media only screen and (max-width: 768px) {
    .neww-margin {
      margin-top: 0px;
      margin-bottom: 0px;
    }

    .neww-wrapper {
      position: static;
      width: 100%;
      height: auto;
      perspective: none;
      overflow: visible;
      padding: 16px;
    }

    .neww-center-image {
      position: relative;
      top: auto;
      left: auto;
      transform: none;
      width: 100%;
      margin-bottom: 24px;
    }

    .neww-text-container {
      position: relative;
      margin: 0 auto 16px;
      left: auto !important;
      right: auto !important;
      top: auto !important;
      bottom: auto !important;
      transform: none !important;
      width: calc(100% - 32px);
    }

    /* disable float/parallax animations on mobile for performance */
    .neww-center-image,
    .neww-text-container {
      will-change: auto;
      transition: none;
      animation: none !important;
    }
  }
</style>
EOT;

$extraScripts = <<<'EOT'
<script>
  document.addEventListener(
    "DOMContentLoaded",
    function () {
      var wrapper = document.querySelector(".neww-wrapper");
      var centerImg =
        document.querySelector(".neww-center-image");
      var boxes = document.querySelectorAll(
        ".neww-text-container"
      );

      Array.prototype.forEach.call(
        boxes,
        function (el, idx) {
          var cs = getComputedStyle(el);
          var baseTransform =
            cs.transform === "none" ? "" : cs.transform;

          // fade-in + slide-up
          el.animate(
            [
              {
                opacity: 0,
                transform:
                  baseTransform + " translateY(20px)",
              },
              { opacity: 1, transform: baseTransform },
            ],
            {
              delay: idx * 200 + 200,
              duration: 800,
              easing: "ease-out",
              fill: "forwards",
            }
          );

          // subtle floating
          var floatAnim = el.animate(
            [
              { transform: baseTransform },
              {
                transform:
                  baseTransform + " translateY(-10px)",
              },
              { transform: baseTransform },
            ],
            {
              delay: idx * 150,
              duration: 4000 + idx * 200,
              iterations: Infinity,
              easing: "ease-in-out",
            }
          );

          // hover to expand + tilt
          el.addEventListener("mouseenter", function () {
            floatAnim.pause();
            el.animate(
              [
                {
                  transform: getComputedStyle(el).transform,
                },
                {
                  transform:
                    baseTransform +
                    " translateY(0) rotateY(8deg) rotateX(5deg) scale(1.05)",
                },
              ],
              {
                duration: 300,
                fill: "forwards",
                easing: "ease-out",
              }
            );
            el.classList.add("expanded");
            el.style.boxShadow =
              "0 8px 20px var(--accent-light)";
            el.style.borderColor = "var(--accent)";
            el.style.zIndex = "999";
          });
          el.addEventListener("mouseleave", function () {
            el.animate(
              [
                {
                  transform: getComputedStyle(el).transform,
                },
                { transform: baseTransform },
              ],
              {
                duration: 300,
                fill: "forwards",
                easing: "ease-in",
              }
            );
            el.classList.remove("expanded");
            el.style.boxShadow = "";
            el.style.borderColor = "";
            el.style.zIndex = "1";
            floatAnim.play();
          });

          // click to toggle glow
          el.addEventListener("click", function () {
            el.classList.toggle("neww-highlight");
          });
        }
      );

      // parallax tilt on center image (desktop only)
      wrapper.addEventListener("mousemove", function (e) {
        if (window.innerWidth <= 768) return;
        var rect = wrapper.getBoundingClientRect();
        var x =
          ((e.clientX - rect.left - rect.width / 2) /
            rect.width) *
          2;
        var y =
          ((e.clientY - rect.top - rect.height / 2) /
            rect.height) *
          2;
        var maxTilt = 8;
        centerImg.style.transform =
          "translate(-50%, -50%) rotateY(" +
          x * maxTilt +
          "deg) rotateX(" +
          -y * maxTilt +
          "deg)";
      });
      wrapper.addEventListener("mouseleave", function () {
        centerImg.style.transform = "translate(-50%, -50%)";
      });
    }
  );
</script>
EOT;

include '../../includes/header.php';
?>

<style>
  .header-main .main-menu ul li a {
    color: #1d1f20;
  }
</style>
<!-- GT Service-details Section Start -->
<section class="gt-service-details-section section-padding">
  <div class="container">
    <div class="gt-service-details-wrapper">
      <div class="row g-4">
        <div class="col-lg-9 col-12">
          <div class="gt-service-details-item">
            <div class="gt-service-details-image">
              <img src="../../assets/img/services/FMS/fms1.jpg" alt="img" />
            </div>
            <div class="gt-service-details-content">
              <h3>FULL‑MOTION FLIGHT SIMULATORS</h3>
              <p>
                Experience unparalleled flight training with our AeroSim
                Pro Series, designed to elevate pilot training through
                cutting-edge technology and realistic simulations. Explore
                the key features that set our simulators apart.
              </p>
              <section class="neww-wrapper neww-margin">
                <!-- Center image -->
                <div class="neww-center-image">
                  <img src="../../assets/img/home/1.webp" alt="Flight Simulator Cabin" />
                </div>

                <!-- Top-left -->
                <div class="neww-text-container neww-left-1">
                  <h2>Temperature Controlled Cabin</h2>
                  <ul>
                    <li>On-board heating and cooling system</li>
                    <li>Overhead ventilation system for projectors</li>
                  </ul>
                </div>

                <!-- Middle-left -->
                <div class="neww-text-container neww-left-2">
                  <h2>Full-Scale Cockpit Replica</h2>
                  <ul>
                    <li>1:1 full-scale cockpit replica</li>
                    <li>All systems operational</li>
                  </ul>
                </div>

                <!-- Bottom-left -->
                <div class="neww-text-container neww-left-3">
                  <h2>High Fidelity Flight Model</h2>
                  <ul>
                    <li>True-to-life performance</li>
                    <li>Custom-designed flight model</li>
                    <li>Fine-tuned by experienced instructor pilots</li>
                  </ul>
                </div>

                <!-- Top-right -->
                <div class="neww-text-container neww-right-1">
                  <h2>Ultra-realistic Visual Experience</h2>
                  <ul>
                    <li>Multi-projector visual system</li>
                    <li>
                      200° horiz. &amp; 70° vert. Field of View (FOV)
                    </li>
                  </ul>
                </div>

                <!-- Middle-right -->
                <div class="neww-text-container neww-right-2">
                  <h2>Real Control Feel</h2>
                  <ul>
                    <li>
                      Advanced control loading simulates real pilot forces
                    </li>
                    <li>Level D system generating forces up to 2000 N</li>
                  </ul>
                </div>

                <!-- Bottom-right -->
                <div class="neww-text-container neww-right-3">
                  <h2>Instructor Operating Station</h2>
                  <ul>
                    <li>
                      Instructors manage session via multi-touch screen
                    </li>
                    <li>
                      Trigger emergencies, monitor performance, adjust
                      scenarios
                    </li>
                  </ul>
                </div>

                <!-- Bottom center -->
                <div class="neww-text-container neww-bottom">
                  <h2>High-Fidelity Motion Experience</h2>
                  <p>
                    6-DOF motion for lifelike movement • Continuous 360°
                    yaw rotation • Fine-tuned for every bump &amp; shift •
                    Fully electric for efficiency &amp; reliability •
                    Captures true flight dynamics
                  </p>
                </div>
              </section>

              <div class="gt-list-item-area">
                <div class="row align-items-center">
                  <div class="col-xl-6 col-lg-12">
                    <div class="gt-list-item">
                      <h3>Visual System</h3>
                      <ul class="gt-details-list">
                        <li>
                          <i class="icon-icon-3"></i>Our multi-projector
                          visual system provides a stunning 200°
                          horizontal and 70° vertical Field of View (FOV).
                          This complete cross-shoulder vision makes every
                          flight feel real, whether you’re on a routine
                          mission or navigating an emergency. Using
                          Commercial-Off-The-Shelf (COTS) projectors, our
                          visual system delivers crystal-clear views of
                          the world outside the cockpit.
                        </li>
                      </ul>
                    </div>
                    <div class="gt-list-item">
                      <h3>Motion System</h3>
                      <ul class="gt-details-list">
                        <li>
                          <i class="icon-icon-3"></i>Experience an
                          incredibly lifelike sense of movement with our 6
                          Degrees of Freedom (DOF) motion system. Feel
                          every detail of flight from the smooth roll of a
                          turn to the jolt of turbulence or the steady
                          pitch of a climb. Our fully electric system
                          supports continuous 360° yaw rotation, capturing
                          every nuance and ensuring pilots experience the
                          exact flight dynamics of a real aircraft.
                        </li>
                      </ul>
                    </div>
                    <div class="gt-list-item">
                      <h3>Control Loading System</h3>
                      <ul class="gt-details-list">
                        <li>
                          <i class="icon-icon-3"></i>Our advanced control
                          loading system provides real control feel,
                          simulating forces up to 2000 N of peak force on
                          the aircraft’s controls. This ensures that every
                          control input feels just like it would in an
                          actual cockpit, making your training both
                          realistic and effective.
                        </li>
                      </ul>
                    </div>
                    <div class="gt-list-item">
                      <h3>High-Fidelity Flight Model</h3>
                      <ul class="gt-details-list">
                        <li>
                          <i class="icon-icon-3"></i>Our custom-designed
                          flight models are developed and fine-tuned by
                          experienced instructors, ensuring the simulation
                          reacts exactly like a real aircraft. Whether
                          practicing normal procedures or handling
                          emergencies, our flight model reflects
                          true-to-life performance.
                        </li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-xl-6 col-lg-12">
                    <div class="gt-list-item">
                      <div class="thumb">
                        <img src="../../assets/img/services/FMS/1.jpg" alt="img" />
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-6 col-lg-12">
                    <div class="gt-list-item">
                      <div class="thumb">
                        <img src="../../assets/img/services/FMS/2.jpg" alt="img" />
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-6 col-lg-12">
                    <div class="gt-list-item">
                      <h3>Full-Scale Cockpit Replica</h3>
                      <ul class="gt-details-list">
                        <li>
                          <i class="icon-icon-3"></i>Train in a 1:1
                          cockpit replica with fully operational systems,
                          from instruments to switches and levers. Every
                          control is functional, allowing pilots to
                          interact just as they would in a real aircraft.
                          Designed with authentic flight instruments, our
                          cockpit creates a seamless transition from
                          simulation to real-world flight.
                        </li>
                      </ul>
                    </div>
                    <div class="gt-list-item">
                      <h3>Instructor Operating Station (IOS)</h3>
                      <ul class="gt-details-list">
                        <li>
                          <i class="icon-icon-3"></i>Instructors have full
                          control over the training session with our
                          onboard Instructor Operating Station (IOS). The
                          IOS allows for the triggering of realistic
                          emergency situations, monitoring of trainee
                          performance, and real-time scenario adjustments,
                          ensuring comprehensive training.
                        </li>
                      </ul>
                    </div>
                    <div class="gt-list-item">
                      <h3>Onboard Cooling System for Cabin</h3>
                      <ul class="gt-details-list">
                        <li>
                          <i class="icon-icon-3"></i>Our simulators are
                          equipped with an efficient onboard cooling
                          system to maintain cabin comfort during extended
                          training sessions, ensuring optimal temperature
                          control even in high-performance scenarios.
                        </li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
              <!-- GT Pricing Section Start -->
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
                            FSDC Aerosolutions Overview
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
              <p>
                Preserve simulator readiness and pilot performance.
                <span><a href="../../contact/">Book your full-motion demo today</a></span>
              </p>
              <div class="faq-content">
                <h3>FAQs</h3>
                <div class="faq-accordion">
                  <div class="accordion" id="accordion">
                    <div class="accordion-item mb-4">
                      <h5 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq1">
                          What aircraft types are supported?
                        </button>
                      </h5>
                      <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#accordion">
                        <div class="accordion-body">
                          Simulators available for MFI‑17 Mushshak, Mi‑17,
                          AS‑350 H125 and any custom aircraft.
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item mb-4">
                      <h5 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq2">
                          Is the motion electrically powered?
                        </button>
                      </h5>
                      <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordion">
                        <div class="accordion-body">
                          Yes, our simulators feature 6‑axis electric motion systems with continuous yaw capability.
                          This technology is quiet, efficient, and provides smooth, realistic motion feedback.
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item mb-4">
                      <h5 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq3">
                          What visuals does it include?
                        </button>
                      </h5>
                      <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordion">
                        <div class="accordion-body">
                          200°×70° field-of-view via multi-projector COTS
                          visual systems.
                        </div>
                      </div>
                    </div>
                    <div class="accordion-item">
                      <h5 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                          data-bs-target="#faq4">
                          Can instructors simulate emergencies?
                        </button>
                      </h5>
                      <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordion">
                        <div class="accordion-body">
                          Absolutely the IOS enables live scenario
                          control, trainee monitoring, and emergency
                          simulation.
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-12">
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
            <div class="gt-contact-bg bg-cover">
              <div class="gt-contact-content">
                <h3 style="color: #18bed2">Need Any Help</h3>
                <p style="color: #1d1f20">
                  Nees Any Help, Call Us 24/7 Full Support
                </p>
                <div class="gt-contact-item">
                  <div class="gt-icon">
                    <i class="fa-solid fa-phone"></i>
                  </div>
                  <ul class="gt-list">
                    <li><span style="color: #1d1f20">Call Us:</span></li>
                    <li>
                      <a href="tel:++92515177639 " style="color: #1d1f20">+92515177639</a>
                    </li>
                  </ul>
                </div>
                <div class="gt-contact-item">
                  <div class="gt-icon">
                    <i class="fa-regular fa-envelope"></i>
                  </div>
                  <ul class="gt-list">
                    <li><span style="color: #1d1f20">Mail Us</span></li>
                    <li>
                      <a href="mailto:info@fsdcpak.com" style="color: #1d1f20">
                        info@fsdcpak.com
                      </a>
                    </li>
                    <li>
                      <a href="mailto:simulators@aerosolutionz.com" style="color: #1d1f20">
                        simulators@aerosolutionz.com
                      </a>
                    </li>
                  </ul>
                </div>
                <div class="gt-contact-item mb-0">
                  <div class="gt-icon">
                    <i class="fa-solid fa-location-dot"></i>
                  </div>
                  <ul class="gt-list">
                    <li><span style="color: #1d1f20">Location:</span></li>
                    <li style="color: #1d1f20">Rawalpindi, Pakistan</li>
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