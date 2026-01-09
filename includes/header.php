<?php
// Global Maintenance Check
$maintenanceCheckPath = __DIR__ . '/../maintenance-check.php';
if (file_exists($maintenanceCheckPath)) {
  include $maintenanceCheckPath;
}

// Default base path to current directory if not set
if (!isset($basePath)) {
  $basePath = './';
}
// Default page title if not set
if (!isset($pageTitle)) {
  $pageTitle = 'FSDC Aerosolutions | Realistic Flight Simulators';
}
?>
<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<head>
  <!-- ========== Meta Tags ========== -->
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="author" content="Gramentheme" />
  <meta name="description"
    content="Experience cutting-edge fixed & rotary wing flight simulators with full‑motion, VR/XR and custom solutions at FSDC Aerosolutions." />
  <!-- ======== Page title ============ -->
  <title><?php echo $pageTitle; ?></title>
  <!-- Resource Hints for Performance -->
  <link rel="preconnect" href="https://www.youtube.com" crossorigin>
  <link rel="dns-prefetch" href="https://www.youtube.com">
  <link rel="dns-prefetch" href="https://i.ytimg.com">
  <!--<< Favcion >>-->
  <link rel="shortcut icon" href="<?php echo $basePath; ?>assets/img/favicon.svg" />
  <!--<< Bootstrap min.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/bootstrap.min.css" />
  <!--<< All Min Css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/all.min.css" />
  <!--<< Animate.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/animate.css" />
  <!--<< Magnific Popup.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/magnific-popup.css" />
  <!--<< MeanMenu.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/meanmenu.css" />
  <!--<< Swiper Bundle.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/swiper-bundle.min.css" />
  <!--<< Splitting.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/splitting.css" />
  <!--<< Nice Select.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/nice-select.css" />
  <!-- box layout css -->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/rtl.css" />
  <!-- box layout css -->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/box-layout.css" />
  <!--<< Icomon.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/icomon.css" />
  <!--<< Main.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/main.css" />
  <!--<< Recap.css >>-->
  <link rel="stylesheet" href="<?php echo $basePath; ?>assets/css/recap.css" />
  <link rel="stylesheet" href="<?php echo $basePath; ?>gauge/css/style.css">
  <link rel="stylesheet" href="<?php echo $basePath; ?>gauge/css/flight-indicators.css">
  <?php if (!isset($skipGauges) || !$skipGauges): ?>
    <!-- Defer gauge script to improve initial load -->
    <script type="module" src="<?php echo $basePath; ?>gauge/js/script.js" defer></script>
  <?php endif; ?>

  <?php
  if (isset($extraHead)) {
    echo $extraHead;
  }
  ?>
</head>

<body>
  <div class="page-wrapper">
    <!-- Preloader Start -->

    <div id="preloader">
      <svg class="svg-helicopterLoader" viewBox="0 0 200 200" width="200" height="200"
        xmlns="http://www.w3.org/2000/svg">
        <!-- Helicopter Body -->
        <g class="helicopter-body">
          <!-- Main Fuselage -->
          <ellipse cx="100" cy="120" rx="45" ry="25" fill="#081a2b" stroke="#18bed2" stroke-width="2" />

          <!-- Cockpit -->
          <ellipse cx="85" cy="115" rx="20" ry="15" fill="#18bed2" opacity="0.3" stroke="#18bed2" stroke-width="1" />

          <!-- Tail Boom -->
          <rect x="140" y="115" width="35" height="10" fill="#081a2b" stroke="#18bed2" stroke-width="1" />

          <!-- Vertical Stabilizer -->
          <polygon points="175,110 185,105 185,125 175,120" fill="#081a2b" stroke="#18bed2" stroke-width="1" />

          <!-- Landing Skids -->
          <rect x="70" y="140" width="60" height="4" rx="2" fill="#18bed2" />
          <rect x="75" y="138" width="8" height="8" rx="1" fill="#081a2b" />
          <rect x="117" y="138" width="8" height="8" rx="1" fill="#081a2b" />
        </g>

        <!-- Main Rotor Hub -->
        <circle cx="100" cy="100" r="8" fill="#081a2b" stroke="#18bed2" stroke-width="2" class="rotor-hub" />

        <!-- Main Rotor Blades -->
        <g class="main-rotor" transform-origin="100 100">
          <!-- Blade 1 -->
          <rect x="20" y="98" width="160" height="4" rx="2" fill="#18bed2" opacity="0.9" />
          <rect x="25" y="99" width="150" height="2" rx="1" fill="#ffffff" opacity="0.6" />

          <!-- Blade 2 -->
          <rect x="98" y="20" width="4" height="160" rx="2" fill="#18bed2" opacity="0.9" />
          <rect x="99" y="25" width="2" height="150" rx="1" fill="#ffffff" opacity="0.6" />
        </g>

        <!-- Tail Rotor Hub -->
        <circle cx="180" cy="117" r="4" fill="#081a2b" stroke="#18bed2" stroke-width="1" class="tail-rotor-hub" />

        <!-- Tail Rotor Blades -->
        <g class="tail-rotor" transform-origin="180 117">
          <!-- Tail Blade 1 -->
          <rect x="165" y="116" width="30" height="2" rx="1" fill="#18bed2" opacity="0.8" />

          <!-- Tail Blade 2 -->
          <rect x="179" y="102" width="2" height="30" rx="1" fill="#18bed2" opacity="0.8" />

          <!-- Tail Blade 3 -->
          <rect x="172" y="109" width="16" height="1.5" rx="0.5" fill="#ffffff" opacity="0.5"
            transform="rotate(45 180 117)" />

          <!-- Tail Blade 4 -->
          <rect x="172" y="125" width="16" height="1.5" rx="0.5" fill="#ffffff" opacity="0.5"
            transform="rotate(-45 180 117)" />
        </g>

        <!-- Loading Text -->
        <text x="100" y="170" text-anchor="middle" fill="#18bed2" font-family="Arial, sans-serif" font-size="12"
          font-weight="bold">
          FSDC Aerosolutions
        </text>

        <!-- Progress Dots -->
        <g class="loading-dots">
          <circle cx="85" cy="185" r="2" fill="#18bed2" opacity="0.4">
            <animate attributeName="opacity" values="0.4;1;0.4" dur="1.5s" repeatCount="indefinite" begin="0s" />
          </circle>
          <circle cx="100" cy="185" r="2" fill="#18bed2" opacity="0.4">
            <animate attributeName="opacity" values="0.4;1;0.4" dur="1.5s" repeatCount="indefinite" begin="0.5s" />
          </circle>
          <circle cx="115" cy="185" r="2" fill="#18bed2" opacity="0.4">
            <animate attributeName="opacity" values="0.4;1;0.4" dur="1.5s" repeatCount="indefinite" begin="1s" />
          </circle>
        </g>
      </svg>
    </div>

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
    <!-- GT Back To Top Start -->
    <button id="gt-back-top" class="gt-back-to-top show">
      <img src="<?php echo $basePath; ?>assets/img/icon/up-arrow.svg" alt="" />
    </button>

    <!-- GT MouseCursor Start -->
    <div class="mouseCursor cursor-outer"></div>
    <div class="mouseCursor cursor-inner"></div>

    <!-- Offcanvas Area Start -->
    <div class="fix-area">
      <div class="offcanvas__info">
        <div class="offcanvas__wrapper">
          <div class="offcanvas__content">
            <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
              <div class="offcanvas__logo">
                <a href="<?php echo $basePath; ?>">
                  <img src="<?php echo $basePath; ?>assets/img/logo/black-logo.svg" alt="logo-img" />
                </a>
              </div>
              <div class="offcanvas__close">
                <button>
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
            <p class="text d-none d-xl-block">
            </p>
            <div class="mobile-menu fix mb-3"></div>
            <div class="offcanvas__contact">
              <h4>Contact Info</h4>
              <ul>
                <li class="d-flex align-items-center">
                  <div class="offcanvas__contact-icon">
                    <i class="fal fa-map-marker-alt"></i>
                  </div>
                  <div class="offcanvas__contact-text">
                    <a target="_blank" href="#">Rawalpindi, Pakistan</a>
                  </div>
                </li>
                <li class="d-flex align-items-center">
                  <div class="offcanvas__contact-icon mr-15">
                    <i class="fal fa-envelope"></i>
                  </div>
                  <div class="offcanvas__contact-text">
                    <a href="mailto:info@fsdcpak.com">info@fsdcpak.com</a><br>
                    <a href="mailto:simulators@aerosolutionz.com">simulators@aerosolutionz.com</a>
                  </div>
                </li>
                <li class="d-flex align-items-center">
                  <div class="offcanvas__contact-icon mr-15">
                    <i class="fal fa-clock"></i>
                  </div>
                  <div class="offcanvas__contact-text">
                    <a target="_blank" href="#">Mon-friday, 09am - 04pm</a>
                  </div>
                </li>
                <li class="d-flex align-items-center">
                  <div class="offcanvas__contact-icon mr-15">
                    <i class="far fa-phone"></i>
                  </div>
                  <div class="offcanvas__contact-text">
                    <a href="tel:+92515177639">+92515177639</a>
                  </div>
                </li>
              </ul>
              <div class="header-button mt-4"></div>
              <a href="<?php echo $basePath; ?>contact/" class="gt-theme-btn">
                <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                <span class="gt-text-btn">
                  <span class="gt-text-2">Contact Us</span>
                </span>
              </a>
              <div class="social-icon d-flex align-items-center">
                <a href="https://www.linkedin.com/company/simulator-division-aerosolutions/" target="_blank"><i
                    class="fab fa-linkedin"></i></a>
                <a href="https://www.youtube.com/@FSDCPak" target="_blank"><i class="fab fa-youtube"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="offcanvas__overlay"></div>

    <!-- Header Section Start -->
    <header class="header-section-2">
      <div class="header-top-section-2">
        <div class="container-fluid">
          <div class="header-top-wrapper-2">
            <div class="gt-social-icon d-flex align-items-center">
              <span>Follow Us:</span>
              <a href="https://www.linkedin.com/company/simulator-division-aerosolutions/" target="_blank"><i
                  class="fab fa-linkedin"></i></a>
              <a href="https://www.youtube.com/@FSDCPak" target="_blank"><i class="fab fa-youtube"></i></a>
            </div>
            <div class="header-top-logo d-flex align-items-center">
              <a href="<?php echo $basePath; ?>contact/" class="gt-theme-btn">
                <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                <span class="gt-text-btn">
                  <span class="gt-text-2">Get a Quote</span>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div id="header-sticky" class="header-1 header-2">
        <div class="container-fluid">
          <div class="mega-menu-wrapper">
            <div class="header-main">
              <div class="header-left">
                <div class="logo">
                  <a href="<?php echo $basePath; ?>" class="header-logo">
                    <img src="<?php echo $basePath; ?>assets/img/logo/white-logo.svg" alt="logo-img" />
                  </a>
                  <a href="<?php echo $basePath; ?>" class="header-logo-2">
                    <img src="<?php echo $basePath; ?>assets/img/logo/black-logo.svg" alt="logo-img" />
                  </a>
                </div>
                <div class="mean__menu-wrapper">
                  <div class="main-menu">
                    <nav id="mobile-menu">
                      <ul>
                        <li>
                          <a href="<?php echo $basePath; ?>">Home</a>
                        </li>
                        <li>
                          <a href="<?php echo $basePath; ?>about/">About</a>
                        </li>
                        <li>
                          <a href="<?php echo $basePath; ?>services/"> Services </a>
                          <ul class="submenu">
                            <li><a
                                href="<?php echo $basePath; ?>services/full-motion-simulators/">full-motion-simulators</a>
                            </li>
                            <li><a
                                href="<?php echo $basePath; ?>services/mixed-reality-vr-xr-simulators/">mixed-reality-vr-xr-simulators</a>
                            </li>
                            <li><a href="<?php echo $basePath; ?>services/custom-solutions/">custom-solutions</a></li>
                          </ul>
                        </li>
                        <li>
                          <a href="<?php echo $basePath; ?>blogs/"> Blogs </a>
                        </li>
                        <li>
                          <a href="<?php echo $basePath; ?>our-journey/"> Our Journey </a>
                        </li>
                        <li>
                          <a href="<?php echo $basePath; ?>events/"> Events </a>
                        </li>
                        <li>
                          <a href="<?php echo $basePath; ?>contact/">Contact Us</a>
                        </li>
                      </ul>
                    </nav>
                  </div>
                </div>
              </div>
              <div class="header-right d-flex justify-content-end align-items-center">
                <div class="header-top-logo d-flex align-items-center">
                  <a href="https://aerosolutionz.com/" target="_blank">
                    <img src="<?php echo $basePath; ?>assets/img/logo/aerosolutions-logo.svg" alt="Aerosolutions Logo"
                      style="width: 75px;" />
                  </a>
                  <div class="header__hamburger d-xl-none my-auto">
                    <div class="sidebar__toggle">
                      <div class="header-bar">
                        <span></span>
                        <span></span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
    </header>