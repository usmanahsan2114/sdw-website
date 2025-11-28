<?php
$basePath = './';
$pageTitle = 'FSDC | Realistic Flight Simulators';
include 'includes/header.php';
?>
<!-- GT Search Start -->

<!-- GT Join Club Form Start -->

<!-- GT Shop Details Popup Start -->

<!-- GT Search Start -->
<section class="gt-hero-section gt-hero-2 fix bg-cover">
  <div class="hero-video-container">
    <div id="hero-youtube-player"></div>
  </div>
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6 order-2 order-xxl-1 wow fadeInUp" data-wow-delay=".3s">
        <div class="gt-hero-image">
        </div>
      </div>
      <div class="col-lg-6 order-1 order-xxl-2">
        <div class="gt-hero-content">
        </div>
      </div>
    </div>
  </div>
  <div class="section-animation-shape1-1 animation-infinite-test gt-line-shape-animation animation-infinite" style="
         background-image: url('assets/img/home/line-shape-2.webp');
    "></div>
</section>
<style>
  /* Responsive hero video: preserve full video without cropping and scale height with width */
  .gt-hero-section.gt-hero-2 {
    position: relative;
    aspect-ratio: 16 / 9;
  }

  .gt-hero-section.gt-hero-2 .hero-video-container {
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    background: #000;
    overflow: hidden;
  }

  /* YouTube player container */
  #hero-youtube-player {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 100%;
    height: 100%;
    transform: translate(-50%, -50%);
    min-width: 100%;
    min-height: 100%;
  }

  /* YouTube iframe styling - responsive and centered */
  #hero-youtube-player iframe {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    pointer-events: none;
    /* Responsive sizing based on container */
    width: 100%;
    height: 100%;
    /* Maintain 16:9 aspect ratio with minimum sizes to prevent cropping */
    min-width: 100%;
    min-height: 100%;
  }

  /* Ensure iframe covers full container without cropping */
  @supports (aspect-ratio: 16 / 9) {
    #hero-youtube-player iframe {
      width: max(100%, (100vh * 16 / 9));
      height: max(100%, (100vw * 9 / 16));
    }
  }

  /* Ensure decorative line shape appears above the video */
  .gt-hero-section.gt-hero-2 .gt-line-shape {
    position: relative;
    z-index: 1;
  }

  /* Always pin this shape to the bottom of the hero video area */
  .gt-hero-section.gt-hero-2 .section-animation-shape1-1 {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    width: 100%;
    z-index: 1;
    pointer-events: none;
  }

  /* Responsive adjustments */
  @media (max-width: 768px) {
    .gt-hero-section.gt-hero-2 {
      aspect-ratio: 16 / 9;
    }

    #hero-youtube-player iframe {
      width: 100%;
      height: 100%;
    }
  }

  @media (max-width: 576px) {
    .gt-hero-section.gt-hero-2 {
      aspect-ratio: 16 / 9;
    }

    #hero-youtube-player iframe {
      width: 100%;
      height: 100%;
    }
  }

  /* Ensure hero stays flexible on very small screens */
  @media (max-width: 480px) {
    #hero-youtube-player iframe {
      width: 100%;
      height: 100%;
    }
  }

  /* Reduce motion for users who prefer it */
  @media (prefers-reduced-motion: reduce) {
    #hero-youtube-player iframe {
      display: none;
    }
  }
</style>
<script>
  // YouTube IFrame API - Optimized for responsive hero video background
  (function () {
    'use strict';

    // Check if user prefers reduced motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
      return; // Don't load YouTube video for reduced motion preference
    }

    let ytPlayer = null;
    const playerContainer = document.getElementById('hero-youtube-player');

    if (!playerContainer) return;

    // YouTube video ID and start time
    const YOUTUBE_VIDEO_ID = 'u1283PWfWx8';
    const START_TIME = 3; // Start at 3 seconds

    // Load YouTube IFrame API asynchronously (deferred for better performance)
    const tag = document.createElement('script');
    tag.src = 'https://www.youtube.com/iframe_api';
    tag.async = true;
    tag.defer = true;
    const firstScriptTag = document.getElementsByTagName('script')[0];
    if (firstScriptTag && firstScriptTag.parentNode) {
      firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
    } else {
      // Fallback if script tags not found
      document.head.appendChild(tag);
    }

    // Callback when YouTube API is ready
    window.onYouTubeIframeAPIReady = function () {
      if (!playerContainer) return;

      // Get initial container dimensions for player initialization
      const container = playerContainer.parentElement;
      const containerWidth = container.offsetWidth || window.innerWidth;
      const containerHeight = container.offsetHeight || window.innerHeight;

      // Calculate initial player size (will be overridden by CSS for responsiveness)
      const initialWidth = Math.max(containerWidth, (containerHeight * 16) / 9);
      const initialHeight = Math.max(containerHeight, (containerWidth * 9) / 16);

      // Create YouTube player with optimized settings
      ytPlayer = new YT.Player('hero-youtube-player', {
        width: initialWidth,
        height: initialHeight,
        videoId: YOUTUBE_VIDEO_ID,
        playerVars: {
          autoplay: 1,
          mute: 1,
          loop: 1,
          start: START_TIME,
          controls: 0,
          showinfo: 0,
          rel: 0,
          modestbranding: 1,
          playsinline: 1,
          enablejsapi: 1,
          playlist: YOUTUBE_VIDEO_ID, // Required for looping
          iv_load_policy: 3,
          fs: 0,
          cc_load_policy: 0,
          disablekb: 1,
          origin: window.location.origin
        },
        events: {
          onReady: function (event) {
            event.target.playVideo();
            event.target.setPlaybackQuality('highres');
          },
          onStateChange: function (event) {
            // Ensure video loops continuously
            if (event.data === YT.PlayerState.ENDED) {
              event.target.seekTo(START_TIME, true);
              event.target.playVideo();
            }
          },
          onError: function (event) {
            console.warn('YouTube player error:', event.data);
          }
        }
      });

      // Handle orientation change for better mobile experience
      window.addEventListener('orientationchange', function () {
        // Small delay to allow orientation change to complete
        setTimeout(() => {
          if (ytPlayer && ytPlayer.getIframe) {
            // Force a refresh on orientation change
            if (ytPlayer.playVideo) {
              ytPlayer.playVideo();
            }
          }
        }, 500);
      }, { passive: true });

      // Intersection Observer for viewport optimization
      const videoObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            if (ytPlayer && ytPlayer.playVideo) {
              ytPlayer.playVideo();
            }
          } else {
            if (ytPlayer && ytPlayer.pauseVideo) {
              ytPlayer.pauseVideo();
            }
          }
        });
      }, {
        rootMargin: '50px',
        threshold: 0.1
      });

      videoObserver.observe(playerContainer);

      // Pause video when page is hidden (tab switch, minimize, etc.)
      document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
          if (ytPlayer && ytPlayer.pauseVideo) {
            ytPlayer.pauseVideo();
          }
        } else {
          if (ytPlayer && ytPlayer.playVideo) {
            ytPlayer.playVideo();
          }
        }
      });

      // Clean up on page unload
      window.addEventListener('beforeunload', () => {
        if (ytPlayer && ytPlayer.destroy) {
          ytPlayer.destroy();
        }
        if (videoObserver) {
          videoObserver.disconnect();
        }
      });
    };

  })();
</script>

<!-- Preloader Removal Script - Optimized for fast page load -->
<script>
  (function () {
    'use strict';

    // Function to hide preloader
    function hidePreloader() {
      const preloader = document.getElementById('preloader');
      if (preloader) {
        preloader.style.opacity = '0';
        preloader.style.transition = 'opacity 0.3s ease-out';
        setTimeout(function () {
          preloader.style.display = 'none';
        }, 300);
      }
    }

    // Hide preloader when DOM is ready (faster than waiting for all resources)
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function () {
        // Wait a minimum time for smooth transition, but don't wait too long
        setTimeout(hidePreloader, 500);
      });
    } else {
      // DOM already loaded
      setTimeout(hidePreloader, 300);
    }

    // Fallback: Hide preloader after max 3 seconds even if page isn't fully loaded
    setTimeout(function () {
      hidePreloader();
    }, 3000);
  })();
</script>

<!-- GT Event Section Start 
    <section class="gt-event-section-2 section-padding">
        <div class="container">
            <h2 class="gt-sub-title">EVENT AND SCHEDULE</h2>
            <div class="event-ride-time-wrapper">
                <div class="gt-left-shape">
                    <img src="assets/img/home-2/left-shape.png" alt="img">
                </div>
                <h3 class="gt-title wow splt-txt" data-splitting>
                    NEXT RIDE START AT JUNE 06, 2022 - 10:30 AM
                </h3>
                <div class="gt-coming-soon-timer">
                    <div class="gt-timer-content">
                        <h3 id="day">00</h3>
                        <p>Days</p>
                    </div>
                    <span class="timer-dot">:</span>
                    <div class="gt-timer-content">
                        <h3 id="hour">00</h3>
                        <p>hrs</p>
                    </div>
                    <span class="timer-dot">:</span>
                    <div class="gt-timer-content">
                        <h3 id="min">00</h3>
                        <p>mins</p>
                    </div>
                    <span class="timer-dot">:</span>
                    <div class="gt-timer-content">
                        <h3 id="sec">00</h3>
                        <p>secs</p>
                    </div>
                </div>
                <button data-bs-toggle="modal" data-bs-target="#exampleModal1" class="gt-theme-btn">
                    <span class="gt-text-btn">
                        <span class="gt-text-2">Register Now Next Ride <i class="icon-icon-3 ps-2"></i> </span>
                    </span>
                </button>
            </div>
            <div class="gt-event-wrapper-21 section-padding pb-0">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="gt-event-left-content">
                            <div class="gt-section-title mb-0">
                                <h6 class="wow fadeInUp">E V E N T</h6>
                                <h2 class="wow splt-txt" data-splitting>
                                    EVENT AND SCHEDULE
                                </h2>
                            </div> 
                            <p class="gt-event-text wow fadeInUp" data-wow-delay=".5s">
                                Experience the freedom of the ride like never before! Whether you're cruising through scenic highways.
                            </p>
                            <a href="event.html" class="gt-theme-btn style-2 wow fadeInUp" data-wow-delay=".3s">
                                <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                                <span class="gt-text-btn">
                                    <span class="gt-text-2">VIEW MORE EVENT</span>
                                </span>
                            </a>
                        </div>
                        <div class="gt-event-box-items wow fadeInUp mb-0" data-wow-delay=".3s">
                            <div class="gt-event-image">
                                <img src="assets/img/home-2/event/event-01.jpg" alt="img">
                            </div>
                            <div class="gt-event-content">
                                <ul class="gt-date-list">
                                    <li>
                                        <i class="fa-solid fa-calendar-days"></i>
                                        11 March 2025
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-comments"></i>
                                        19 Comments
                                    </li>
                                </ul>
                                <div class="gt-title-item">
                                    <div class="gt-content">
                                        <h3><a href="event-details.html">Annual Bike Club Race</a></h3>
                                        <p>Host by : <span>Racer club</span></p>
                                    </div>
                                    <a href="event.html" class="gt-theme-btn style-2">
                                        <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                                        <span class="gt-text-btn">
                                            <span class="gt-text-2">VIEW MORE EVENT</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="gt-event-box-items wow fadeInUp" data-wow-delay=".3s">
                            <div class="gt-event-image">
                                <img src="assets/img/home-2/event/event-02.jpg" alt="img">
                            </div>
                            <div class="gt-event-content">
                                <ul class="gt-date-list">
                                    <li>
                                        <i class="fa-solid fa-calendar-days"></i>
                                        11 March 2025
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-comments"></i>
                                        19 Comments
                                    </li>
                                </ul>
                                <div class="gt-title-item">
                                    <div class="gt-content">
                                        <h3><a href="event-details.html">Mountain Adventure Ride</a></h3>
                                        <p>Host by : <span>Racer club</span></p>
                                    </div>
                                    <a href="event.html" class="gt-theme-btn style-2">
                                        <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                                        <span class="gt-text-btn">
                                            <span class="gt-text-2">VIEW MORE EVENT</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row g-4">
                            <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                                <div class="gt-counter-box-items">
                                    <h2><span class="gt-count">1</span>k</h2>
                                    <h4>
                                        Company Take This Great Service
                                    </h4>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                                <div class="gt-counter-box-items">
                                    <h2><span class="gt-count">2</span>k+</h2>
                                    <h4>
                                        Company Take This Great Service
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>-->
<!-- GT About Section Start -->
<section class="gt-about-section fix section-padding pt-0 home-about-padding" style="margin-top: 20px;">
  <div class="gt-flag-shape">
    <img src="assets/img/home-1/about/flag.png" alt="Decorative flag shape" loading="lazy" />
  </div>
  <div class="container">
    <div class="gt-about-wrapper">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="gt-about-content">
            <div class="gt-section-title mb-0">
              <h6 class="wow fadeInUp">About Us</h6>
              <h2 class="wow splt-txt" data-splitting>
                GREETINGS FROM FSDC AEROSOLUTIONS
              </h2>
            </div>
            <p class="gt-about-text wow fadeInUp" data-wow-delay=".5s">
              At FSDC AeroSolutions, we revolutionize flight training with precision and realism. Our simulators are
              trusted by aviation professionals for their unmatched realism, comprehensive training scenarios, and
              seamless integration of advanced technology. We don't just simulate flight we redefine what's possible
              in flight training.
            </p>
            <ul class="gt-about-list wow fadeInUp" data-wow-delay=".3s">
              <li>
                <i class="icon-icon-3"></i>
                Real Training
              </li>
              <li>
                <i class="icon-icon-3"></i>
                Total Immersion
              </li>
            </ul>
            <div class="gt-skill-feature-items">
              <div class="gt-skill-feature wow fadeInUp" data-wow-delay=".3s">
                <h3 class="gt-box-title"> Simulator Accuracy</h3>
                <div class="gt-progress">
                  <div class="gt-progress-bar" style="
                            width: 98%;
                            animation: 2.6s ease 0s 1 normal none running
                              animate-positive;
                            opacity: 1;
                          ">
                    <div class="gt-progress-value">
                      <span class="counter-number2">98</span>%
                    </div>
                  </div>
                </div>
              </div>
              <div class="gt-skill-feature wow fadeInUp" data-wow-delay=".4s">
                <h3 class="gt-box-title"> Pilot Satisfaction</h3>
                <div class="gt-progress">
                  <div class="gt-progress-bar" style="
                            width: 94%;
                            animation: 2.6s ease 0s 1 normal none running
                              animate-positive;
                            opacity: 1;
                          ">
                    <div class="gt-progress-value">
                      <span class="counter-number2">94</span>%
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="gt-about-button wow fadeInUp" data-wow-delay=".3s">
              <a href="about/" class="gt-theme-btn style-2">
                <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                <span class="gt-text-btn">
                  <span class="gt-text-2">ABOUT US</span>
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="gt-about-image-items">
            <div class="gt-about-image wow img-custom-anim-right">
              <img src="assets/img/home/about1.webp" alt="FSDC Simulator Cockpit" class="gt-about-img-1"
                loading="lazy" />
              <div class="gt-dot-shape">
                <img src="assets/img/home-1/about/dot-shape.png" alt="Decorative dot shape" loading="lazy" />
              </div>
            </div>
            <!--
                <div class="speed gt-gear-shape" style="margin-top: -110px;">
                  <div class="speed__wheel">
                    <div class="speed__tick">
                      <div class="tick" value="0"></div>
                      <div class="tick" value="10"></div>
                      <div class="tick" value="20"></div>
                      <div class="tick" value="30"></div>
                      <div class="tick" value="40"></div>
                      <div class="tick" value="50"></div>
                      <div class="tick" value="60"></div>
                      <div class="tick" value="70"></div>
                      <div class="tick" value="80"></div>
                      <div class="tick" value="90"></div>
                      <div class="tick" value="100"></div>
                      <div class="tick" value="110"></div>
                      <div class="tick" value="120"></div>
                      <div class="tick" value="130"></div>
                      <div class="tick" value="140"></div>
                      <div class="tick" value="150"></div>
                      <div class="tick" value="160"></div>
                      <div class="tick" value="170"></div>
                      <div class="tick" value="180"></div>
                      <div class="tick" value="190"></div>
                    </div>
                    <div class="pointer"></div>
                    <div class="endpoint"></div>
                  </div>
                </div>-->
            <div class="gt-about-image-2 wow img-custom-anim-left home-about-small-picture-margin
                    data-wow-duration=" 1.5s" data-wow-delay="0.3s">
              <img src="assets/img/home/about2.webp" alt="Pilot training in simulator" loading="lazy" />
            </div>
            <div class="gt-dot-shape-2">
              <img src="assets/img/home-1/about/dot-shape-2.png" alt="Decorative dot shape" loading="lazy" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
  @media (max-width: 768px) {
    .home-about-padding {
      padding-top: 20px !important;
    }

    .home-about-small-picture-margin {
      margin-left: 45px;
    }
  }

  /* 1) ensure the section is the positioning context & hide overflow */
  /* CSS */
  .gt-about-section {
    position: relative;
    overflow: hidden;
  }

  .gt-flag-shape {
    position: absolute;
    /* start at top-right offscreen */
    top: 0;
    left: 100%;
    transition:
      left 8s ease-in-out,
      top 6s ease-in-out;
    will-change: left, top;
  }
</style>
<!-- JS: put this after your markup, or in a DOM-ready script -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const section = document.querySelector('.gt-about-section');
    const wrapper = document.querySelector('.gt-flag-shape');
    const flagImg = wrapper.querySelector('img');
    if (!section || !wrapper || !flagImg) return;

    const sectionW = section.offsetWidth;
    const sectionH = section.offsetHeight;
    const flagW = flagImg.offsetWidth;
    const flagH = flagImg.offsetHeight;

    // place it off right & at top
    wrapper.style.left = sectionW + 'px';
    wrapper.style.top = '0px';

    // next frame, animate to bottom-left
    requestAnimationFrame(() => {
      wrapper.style.left = -flagW + 'px';             // offscreen left
      wrapper.style.top = (sectionH - flagH) + 'px'; // flush to bottom
    });
  });
</script>


<!-- Previous Event: Dubai Air Show 2025 - Enhanced Section Start -->
<section class="previous-event-compact">
  <div class="container">
    <!-- Section Header -->
    <div class="section-header text-center mb-4">
      <h6 class="section-subtitle wow fadeInUp">
        <i class="fas fa-history"></i>
        Recent Events
      </h6>
      <h2 class="section-title wow fadeInUp" data-wow-delay=".2s">Past Event Highlights</h2>
    </div>

    <!-- Event Card -->
    <div class="previous-event-card wow fadeInUp" data-wow-delay=".3s">
      <div class="event-badge">
        <i class="fas fa-check-circle"></i>
        <span>Past Event</span>
      </div>

      <div class="event-content">
        <div class="event-image">
          <img src="assets/img/home/super-mushak.webp" alt="Dubai Air Show 2025" loading="lazy" />
          <div class="event-overlay">
            <div class="completion-badge">
              <i class="fas fa-check-circle"></i>
              <span class="event-status">Successfully Completed</span>
            </div>
          </div>
        </div>

        <div class="event-details">
          <h3 class="event-title">Dubai Air Show 2025</h3>
          
          <div class="event-meta">
            <div class="meta-item">
              <div class="meta-icon">
                <i class="fas fa-calendar-alt"></i>
              </div>
              <div class="meta-content">
                <span class="meta-label">Date</span>
                <span class="meta-value">November 17-22, 2025</span>
              </div>
            </div>
            <div class="meta-item">
              <div class="meta-icon">
                <i class="fas fa-map-marker-alt"></i>
              </div>
              <div class="meta-content">
                <span class="meta-label">Location</span>
                <span class="meta-value">Stall 1620, DWC</span>
              </div>
            </div>
          </div>

          <p class="event-description">
            Thank you to everyone who visited our stall. Your enthusiasm and interest in our cutting-edge flight simulation technology made this event a tremendous success!
          </p>

          <div class="event-actions">
            <a href="events/dubai-air-show-2025/" class="btn-primary-action">
              <span>View Gallery</span>
              <i class="fas fa-arrow-right"></i>
            </a>
            <a href="contact/" class="btn-secondary-action">
              <span>Contact Us</span>
              <i class="fas fa-envelope"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  /* Section Base */
  .previous-event-compact {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    position: relative;
    overflow: hidden;
  }

  /* Section Header */
  .previous-event-compact .section-header {
    max-width: 600px;
    margin: 0 auto 50px;
  }

  .previous-event-compact .section-subtitle {
    color: #18bed2;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }

  .previous-event-compact .section-subtitle i {
    font-size: 1.1rem;
  }

  .previous-event-compact .section-title {
    color: #081a2b;
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 0;
    line-height: 1.2;
  }

  /* Event Card */
  .previous-event-card {
    max-width: 950px;
    margin: 0 auto;
    background: white;
    border-radius: 24px;
    box-shadow: 0 10px 40px rgba(8, 26, 43, 0.08);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    border: 1px solid rgba(24, 190, 210, 0.1);
  }

  .previous-event-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #18bed2, #16a8b8, #18bed2);
    background-size: 200% 100%;
    animation: gradientShift 3s ease infinite;
  }

  @keyframes gradientShift {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
  }

  .previous-event-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(24, 190, 210, 0.15);
    border-color: rgba(24, 190, 210, 0.3);
  }

  /* Event Badge */
  .event-badge {
    position: absolute;
    top: 24px;
    right: 24px;
    background: linear-gradient(135deg, #18bed2, #16a8b8);
    color: white;
    padding: 10px 24px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 10;
    box-shadow: 0 8px 20px rgba(24, 190, 210, 0.35);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
  }

  .event-badge:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 25px rgba(24, 190, 210, 0.45);
  }

  .event-badge i {
    font-size: 1.1rem;
    animation: pulse 2s ease-in-out infinite;
  }

  @keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
  }

  /* Event Content */
  .event-content {
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 0;
    min-height: 340px;
  }

  /* Event Image */
  .event-image {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #e9ecef, #f8f9fa);
  }

  .event-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }

  .previous-event-card:hover .event-image img {
    transform: scale(1.08);
  }

  .event-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(8, 26, 43, 0.95), rgba(8, 26, 43, 0.7) 60%, transparent);
    padding: 20px 24px;
    transition: all 0.3s ease;
  }

  .completion-badge {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .completion-badge i {
    color: #18bed2;
    font-size: 1.3rem;
    filter: drop-shadow(0 0 8px rgba(24, 190, 210, 0.6));
  }

  .event-status {
    color: white;
    font-weight: 600;
    font-size: 1rem;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
  }

  /* Event Details */
  .event-details {
    padding: 40px 45px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background: white;
  }

  .event-title {
    color: #081a2b;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 25px;
    line-height: 1.2;
    position: relative;
    padding-bottom: 15px;
  }

  .event-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #18bed2, #16a8b8);
    border-radius: 2px;
  }

  /* Event Meta */
  .event-meta {
    display: flex;
    flex-direction: column;
    gap: 16px;
    margin-bottom: 24px;
  }

  .meta-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
  }

  .meta-icon {
    width: 42px;
    height: 42px;
    background: linear-gradient(135deg, rgba(24, 190, 210, 0.1), rgba(24, 190, 210, 0.05));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.3s ease;
  }

  .meta-item:hover .meta-icon {
    background: linear-gradient(135deg, rgba(24, 190, 210, 0.15), rgba(24, 190, 210, 0.08));
    transform: scale(1.05);
  }

  .meta-icon i {
    color: #18bed2;
    font-size: 1.1rem;
  }

  .meta-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .meta-label {
    color: #6c757d;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .meta-value {
    color: #081a2b;
    font-size: 0.95rem;
    font-weight: 600;
  }

  /* Event Description */
  .event-description {
    color: #6c757d;
    font-size: 1rem;
    line-height: 1.7;
    margin-bottom: 28px;
  }

  /* Event Actions */
  .event-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .btn-primary-action,
  .btn-secondary-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 28px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
  }

  .btn-primary-action {
    background: linear-gradient(135deg, #18bed2, #16a8b8);
    color: white;
    box-shadow: 0 6px 20px rgba(24, 190, 210, 0.3);
    border: 2px solid transparent;
  }

  .btn-primary-action::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
  }

  .btn-primary-action:hover::before {
    left: 100%;
  }

  .btn-primary-action:hover {
    background: linear-gradient(135deg, #16a8b8, #14919f);
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(24, 190, 210, 0.4);
    color: white;
  }

  .btn-secondary-action {
    background: white;
    color: #081a2b;
    border: 2px solid #e9ecef;
    box-shadow: 0 4px 12px rgba(8, 26, 43, 0.08);
  }

  .btn-secondary-action:hover {
    background: #f8f9fa;
    border-color: #18bed2;
    color: #18bed2;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(24, 190, 210, 0.15);
  }

  .btn-primary-action i,
  .btn-secondary-action i {
    transition: transform 0.3s ease;
    font-size: 0.9rem;
  }

  .btn-primary-action:hover i,
  .btn-secondary-action:hover i {
    transform: translateX(4px);
  }

  /* Responsive Design */
  @media (max-width: 992px) {
    .event-content {
      grid-template-columns: 1fr;
    }

    .event-image {
      min-height: 280px;
    }

    .event-details {
      padding: 35px 40px;
    }

    .event-badge {
      top: 20px;
      right: 20px;
      font-size: 0.8rem;
      padding: 8px 18px;
    }

    .previous-event-compact .section-title {
      font-size: 1.9rem;
    }

    .event-title {
      font-size: 1.7rem;
    }
  }

  @media (max-width: 768px) {
    .previous-event-compact {
      padding: 60px 0;
    }

    .previous-event-compact .section-header {
      margin-bottom: 35px;
    }

    .previous-event-compact .section-title {
      font-size: 1.6rem;
    }

    .previous-event-card {
      margin: 0 15px;
      border-radius: 20px;
    }

    .event-title {
      font-size: 1.5rem;
      margin-bottom: 20px;
    }

    .event-details {
      padding: 28px 30px;
    }

    .event-meta {
      gap: 14px;
      margin-bottom: 20px;
    }

    .event-actions {
      flex-direction: column;
    }

    .btn-primary-action,
    .btn-secondary-action {
      width: 100%;
      justify-content: center;
    }

    .event-badge {
      position: static;
      display: inline-flex;
      margin: 18px 18px 0;
    }
  }

  @media (max-width: 576px) {
    .previous-event-compact {
      padding: 50px 0;
    }

    .previous-event-compact .section-title {
      font-size: 1.4rem;
    }

    .event-title {
      font-size: 1.3rem;
    }

    .event-details {
      padding: 24px 25px;
    }

    .meta-icon {
      width: 38px;
      height: 38px;
    }

    .meta-icon i {
      font-size: 1rem;
    }

    .meta-value {
      font-size: 0.9rem;
    }

    .event-description {
      font-size: 0.95rem;
    }

    .btn-primary-action,
    .btn-secondary-action {
      padding: 12px 24px;
      font-size: 0.9rem;
    }
  }
</style>
<script>
  // YouTube IFrame API - Optimized for responsive hero video background
  (function () {
    'use strict';

    // Check if user prefers reduced motion
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReducedMotion) {
      return; // Don't load YouTube video for reduced motion preference
    }

    let ytPlayer = null;
    const playerContainer = document.getElementById('hero-youtube-player');

    if (!playerContainer) return;

    // YouTube video ID and start time
    const YOUTUBE_VIDEO_ID = 'u1283PWfWx8';
    const START_TIME = 3; // Start at 3 seconds

    // Load YouTube IFrame API asynchronously (deferred for better performance)
    const tag = document.createElement('script');
    tag.src = 'https://www.youtube.com/iframe_api';
    tag.async = true;
    tag.defer = true;
    const firstScriptTag = document.getElementsByTagName('script')[0];
    if (firstScriptTag && firstScriptTag.parentNode) {
      firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);
    } else {
      // Fallback if script tags not found
      document.head.appendChild(tag);
    }

    // Callback when YouTube API is ready
    window.onYouTubeIframeAPIReady = function () {
      if (!playerContainer) return;

      // Get initial container dimensions for player initialization
      const container = playerContainer.parentElement;
      const containerWidth = container.offsetWidth || window.innerWidth;
      const containerHeight = container.offsetHeight || window.innerHeight;

      // Calculate initial player size (will be overridden by CSS for responsiveness)
      const initialWidth = Math.max(containerWidth, (containerHeight * 16) / 9);
      const initialHeight = Math.max(containerHeight, (containerWidth * 9) / 16);

      // Create YouTube player with optimized settings
      ytPlayer = new YT.Player('hero-youtube-player', {
        width: initialWidth,
        height: initialHeight,
        videoId: YOUTUBE_VIDEO_ID,
        playerVars: {
          autoplay: 1,
          mute: 1,
          loop: 1,
          start: START_TIME,
          controls: 0,
          showinfo: 0,
          rel: 0,
          modestbranding: 1,
          playsinline: 1,
          enablejsapi: 1,
          playlist: YOUTUBE_VIDEO_ID, // Required for looping
          iv_load_policy: 3,
          fs: 0,
          cc_load_policy: 0,
          disablekb: 1,
          origin: window.location.origin
        },
        events: {
          onReady: function (event) {
            event.target.playVideo();
            event.target.setPlaybackQuality('highres');
          },
          onStateChange: function (event) {
            // Ensure video loops continuously
            if (event.data === YT.PlayerState.ENDED) {
              event.target.seekTo(START_TIME, true);
              event.target.playVideo();
            }
          },
          onError: function (event) {
            console.warn('YouTube player error:', event.data);
          }
        }
      });

      // Handle orientation change for better mobile experience
      window.addEventListener('orientationchange', function () {
        // Small delay to allow orientation change to complete
        setTimeout(() => {
          if (ytPlayer && ytPlayer.getIframe) {
            // Force a refresh on orientation change
            if (ytPlayer.playVideo) {
              ytPlayer.playVideo();
            }
          }
        }, 500);
      }, { passive: true });

      // Intersection Observer for viewport optimization
      const videoObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            if (ytPlayer && ytPlayer.playVideo) {
              ytPlayer.playVideo();
            }
          } else {
            if (ytPlayer && ytPlayer.pauseVideo) {
              ytPlayer.pauseVideo();
            }
          }
        });
      }, {
        rootMargin: '50px',
        threshold: 0.1
      });

      videoObserver.observe(playerContainer);

      // Pause video when page is hidden (tab switch, minimize, etc.)
      document.addEventListener('visibilitychange', function () {
        if (document.hidden) {
          if (ytPlayer && ytPlayer.pauseVideo) {
            ytPlayer.pauseVideo();
          }
        } else {
          if (ytPlayer && ytPlayer.playVideo) {
            ytPlayer.playVideo();
          }
        }
      });

      // Clean up on page unload
      window.addEventListener('beforeunload', () => {
        if (ytPlayer && ytPlayer.destroy) {
          ytPlayer.destroy();
        }
        if (videoObserver) {
          videoObserver.disconnect();
        }
      });
    };

  })();
</script>

<!-- Preloader Removal Script - Optimized for fast page load -->
<script>
  (function () {
    'use strict';

    // Function to hide preloader
    function hidePreloader() {
      const preloader = document.getElementById('preloader');
      if (preloader) {
        preloader.style.opacity = '0';
        preloader.style.transition = 'opacity 0.3s ease-out';
        setTimeout(function () {
          preloader.style.display = 'none';
        }, 300);
      }
    }

    // Hide preloader when DOM is ready (faster than waiting for all resources)
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', function () {
        // Wait a minimum time for smooth transition, but don't wait too long
        setTimeout(hidePreloader, 500);
      });
    } else {
      // DOM already loaded
      setTimeout(hidePreloader, 300);
    }

    // Fallback: Hide preloader after max 3 seconds even if page isn't fully loaded
    setTimeout(function () {
      hidePreloader();
    }, 3000);
  })();
</script>

<!-- GT Event Section Start 
    <section class="gt-event-section-2 section-padding">
        <div class="container">
            <h2 class="gt-sub-title">EVENT AND SCHEDULE</h2>
            <div class="event-ride-time-wrapper">
                <div class="gt-left-shape">
                    <img src="assets/img/home-2/left-shape.png" alt="img">
                </div>
                <h3 class="gt-title wow splt-txt" data-splitting>
                    NEXT RIDE START AT JUNE 06, 2022 - 10:30 AM
                </h3>
                <div class="gt-coming-soon-timer">
                    <div class="gt-timer-content">
                        <h3 id="day">00</h3>
                        <p>Days</p>
                    </div>
                    <span class="timer-dot">:</span>
                    <div class="gt-timer-content">
                        <h3 id="hour">00</h3>
                        <p>hrs</p>
                    </div>
                    <span class="timer-dot">:</span>
                    <div class="gt-timer-content">
                        <h3 id="min">00</h3>
                        <p>mins</p>
                    </div>
                    <span class="timer-dot">:</span>
                    <div class="gt-timer-content">
                        <h3 id="sec">00</h3>
                        <p>secs</p>
                    </div>
                </div>
                <button data-bs-toggle="modal" data-bs-target="#exampleModal1" class="gt-theme-btn">
                    <span class="gt-text-btn">
                        <span class="gt-text-2">Register Now Next Ride <i class="icon-icon-3 ps-2"></i> </span>
                    </span>
                </button>
            </div>
            <div class="gt-event-wrapper-21 section-padding pb-0">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="gt-event-left-content">
                            <div class="gt-section-title mb-0">
                                <h6 class="wow fadeInUp">E V E N T</h6>
                                <h2 class="wow splt-txt" data-splitting>
                                    EVENT AND SCHEDULE
                                </h2>
                            </div> 
                            <p class="gt-event-text wow fadeInUp" data-wow-delay=".5s">
                                Experience the freedom of the ride like never before! Whether you're cruising through scenic highways.
                            </p>
                            <a href="event.html" class="gt-theme-btn style-2 wow fadeInUp" data-wow-delay=".3s">
                                <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                                <span class="gt-text-btn">
                                    <span class="gt-text-2">VIEW MORE EVENT</span>
                                </span>
                            </a>
                        </div>
                        <div class="gt-event-box-items wow fadeInUp mb-0" data-wow-delay=".3s">
                            <div class="gt-event-image">
                                <img src="assets/img/home-2/event/event-01.jpg" alt="img">
                            </div>
                            <div class="gt-event-content">
                                <ul class="gt-date-list">
                                    <li>
                                        <i class="fa-solid fa-calendar-days"></i>
                                        11 March 2025
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-comments"></i>
                                        19 Comments
                                    </li>
                                </ul>
                                <div class="gt-title-item">
                                    <div class="gt-content">
                                        <h3><a href="event-details.html">Annual Bike Club Race</a></h3>
                                        <p>Host by : <span>Racer club</span></p>
                                    </div>
                                    <a href="event.html" class="gt-theme-btn style-2">
                                        <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                                        <span class="gt-text-btn">
                                            <span class="gt-text-2">VIEW MORE EVENT</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="gt-event-box-items wow fadeInUp" data-wow-delay=".3s">
                            <div class="gt-event-image">
                                <img src="assets/img/home-2/event/event-02.jpg" alt="img">
                            </div>
                            <div class="gt-event-content">
                                <ul class="gt-date-list">
                                    <li>
                                        <i class="fa-solid fa-calendar-days"></i>
                                        11 March 2025
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-comments"></i>
                                        19 Comments
                                    </li>
                                </ul>
                                <div class="gt-title-item">
                                    <div class="gt-content">
                                        <h3><a href="event-details.html">Mountain Adventure Ride</a></h3>
                                        <p>Host by : <span>Racer club</span></p>
                                    </div>
                                    <a href="event.html" class="gt-theme-btn style-2">
                                        <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                                        <span class="gt-text-btn">
                                            <span class="gt-text-2">VIEW MORE EVENT</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row g-4">
                            <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                                <div class="gt-counter-box-items">
                                    <h2><span class="gt-count">1</span>k</h2>
                                    <h4>
                                        Company Take This Great Service
                                    </h4>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                                <div class="gt-counter-box-items">
                                    <h2><span class="gt-count">2</span>k+</h2>
                                    <h4>
                                        Company Take This Great Service
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>-->
<!-- GT About Section Start -->
<section class="gt-about-section fix section-padding pt-0 home-about-padding" style="margin-top: 20px;">
  <div class="gt-flag-shape">
    <img src="assets/img/home-1/about/flag.png" alt="Decorative flag shape" loading="lazy" />
  </div>
  <div class="container">
    <div class="gt-about-wrapper">
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="gt-about-content">
            <div class="gt-section-title mb-0">
              <h6 class="wow fadeInUp">About Us</h6>
              <h2 class="wow splt-txt" data-splitting>
                GREETINGS FROM FSDC AEROSOLUTIONS
              </h2>
            </div>
            <p class="gt-about-text wow fadeInUp" data-wow-delay=".5s">
              At FSDC AeroSolutions, we revolutionize flight training with precision and realism. Our simulators are
              trusted by aviation professionals for their unmatched realism, comprehensive training scenarios, and
              seamless integration of advanced technology. We don't just simulate flight we redefine what's possible
              in flight training.
            </p>
            <ul class="gt-about-list wow fadeInUp" data-wow-delay=".3s">
              <li>
                <i class="icon-icon-3"></i>
                Real Training
              </li>
              <li>
                <i class="icon-icon-3"></i>
                Total Immersion
              </li>
            </ul>
            <div class="gt-skill-feature-items">
              <div class="gt-skill-feature wow fadeInUp" data-wow-delay=".3s">
                <h3 class="gt-box-title"> Simulator Accuracy</h3>
                <div class="gt-progress">
                  <div class="gt-progress-bar" style="
                            width: 98%;
                            animation: 2.6s ease 0s 1 normal none running
                              animate-positive;
                            opacity: 1;
                          ">
                    <div class="gt-progress-value">
                      <span class="counter-number2">98</span>%
                    </div>
                  </div>
                </div>
              </div>
              <div class="gt-skill-feature wow fadeInUp" data-wow-delay=".4s">
                <h3 class="gt-box-title"> Pilot Satisfaction</h3>
                <div class="gt-progress">
                  <div class="gt-progress-bar" style="
                            width: 94%;
                            animation: 2.6s ease 0s 1 normal none running
                              animate-positive;
                            opacity: 1;
                          ">
                    <div class="gt-progress-value">
                      <span class="counter-number2">94</span>%
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="gt-about-button wow fadeInUp" data-wow-delay=".3s">
              <a href="about/" class="gt-theme-btn style-2">
                <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                <span class="gt-text-btn">
                  <span class="gt-text-2">ABOUT US</span>
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="gt-about-image-items">
            <div class="gt-about-image wow img-custom-anim-right">
              <img src="assets/img/home/about1.webp" alt="FSDC Simulator Cockpit" class="gt-about-img-1"
                loading="lazy" />
              <div class="gt-dot-shape">
                <img src="assets/img/home-1/about/dot-shape.png" alt="Decorative dot shape" loading="lazy" />
              </div>
            </div>
            <!--
                <div class="speed gt-gear-shape" style="margin-top: -110px;">
                  <div class="speed__wheel">
                    <div class="speed__tick">
                      <div class="tick" value="0"></div>
                      <div class="tick" value="10"></div>
                      <div class="tick" value="20"></div>
                      <div class="tick" value="30"></div>
                      <div class="tick" value="40"></div>
                      <div class="tick" value="50"></div>
                      <div class="tick" value="60"></div>
                      <div class="tick" value="70"></div>
                      <div class="tick" value="80"></div>
                      <div class="tick" value="90"></div>
                      <div class="tick" value="100"></div>
                      <div class="tick" value="110"></div>
                      <div class="tick" value="120"></div>
                      <div class="tick" value="130"></div>
                      <div class="tick" value="140"></div>
                      <div class="tick" value="150"></div>
                      <div class="tick" value="160"></div>
                      <div class="tick" value="170"></div>
                      <div class="tick" value="180"></div>
                      <div class="tick" value="190"></div>
                    </div>
                    <div class="pointer"></div>
                    <div class="endpoint"></div>
                  </div>
                </div>-->
            <div class="gt-about-image-2 wow img-custom-anim-left home-about-small-picture-margin
                    data-wow-duration=" 1.5s" data-wow-delay="0.3s">
              <img src="assets/img/home/about2.webp" alt="Pilot training in simulator" loading="lazy" />
            </div>
            <div class="gt-dot-shape-2">
              <img src="assets/img/home-1/about/dot-shape-2.png" alt="Decorative dot shape" loading="lazy" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
  @media (max-width: 768px) {
    .home-about-padding {
      padding-top: 20px !important;
    }

    .home-about-small-picture-margin {
      margin-left: 45px;
    }
  }

  /* 1) ensure the section is the positioning context & hide overflow */
  /* CSS */
  .gt-about-section {
    position: relative;
    overflow: hidden;
  }

  .gt-flag-shape {
    position: absolute;
    /* start at top-right offscreen */
    top: 0;
    left: 100%;
    transition:
      left 8s ease-in-out,
      top 6s ease-in-out;
    will-change: left, top;
  }
</style>
<!-- JS: put this after your markup, or in a DOM-ready script -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const section = document.querySelector('.gt-about-section');
    const wrapper = document.querySelector('.gt-flag-shape');
    const flagImg = wrapper.querySelector('img');
    if (!section || !wrapper || !flagImg) return;

    const sectionW = section.offsetWidth;
    const sectionH = section.offsetHeight;
    const flagW = flagImg.offsetWidth;
    const flagH = flagImg.offsetHeight;

    // place it off right & at top
    wrapper.style.left = sectionW + 'px';
    wrapper.style.top = '0px';

    // next frame, animate to bottom-left
    requestAnimationFrame(() => {
      wrapper.style.left = -flagW + 'px';             // offscreen left
      wrapper.style.top = (sectionH - flagH) + 'px'; // flush to bottom
    });
  });
</script>


<!-- Previous Event: Dubai Air Show 2025 - Compact Section Start -->
<section class="previous-event-compact">
  <div class="container">
    <div class="previous-event-card">
      <div class="event-badge">
        <i class="fas fa-check-circle"></i>
        <span>Past Event</span>
      </div>

      <div class="event-content">
        <div class="event-image">
          <img src="assets/img/home/super-mushak.webp" alt="Dubai Air Show 2025" loading="lazy" />
          <div class="event-overlay">
            <span class="event-status">? Successfully Completed</span>
          </div>
        </div>

        <div class="event-details">
          <h3 class="event-title">Dubai Air Show 2025</h3>
          <div class="event-info">
            <div class="info-item">
              <i class="fas fa-calendar-alt"></i>
              <span>November 17-22, 2025</span>
            </div>
            <div class="info-item">
              <i class="fas fa-map-marker-alt"></i>
              <span>Stall 1620, DWC</span>
            </div>
          </div>

          <p class="event-description">
            Thank you to everyone who visited our stall. Your enthusiasm made this event a tremendous success!
          </p>

          <div class="event-actions">
            <a href="events/dubai-air-show-2025/" class="btn-view-details">
              <span>View Gallery</span>
              <i class="fas fa-arrow-right"></i>
            </a>
            <a href="contact/" class="btn-contact">
              <span>Contact Us</span>
              <i class="fas fa-envelope"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<style>
  .previous-event-compact {
    padding: 60px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    position: relative;
    overflow: hidden;
  }

  .previous-event-card {
    max-width: 900px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(8, 26, 43, 0.1);
    overflow: hidden;
    transition: all 0.3s ease;
    position: relative;
  }

  .previous-event-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 50px rgba(24, 190, 210, 0.2);
  }

  .event-badge {
    position: absolute;
    top: 20px;
    right: 20px;
    background: linear-gradient(135deg, #18bed2, #16a8b8);
    color: white;
    padding: 8px 20px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    z-index: 10;
    box-shadow: 0 5px 15px rgba(24, 190, 210, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .event-badge i {
    font-size: 1rem;
  }

  .event-content {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 0;
  }

  .event-image {
    position: relative;
    overflow: hidden;
    min-height: 300px;
  }

  .event-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
  }

  .previous-event-card:hover .event-image img {
    transform: scale(1.05);
  }

  .event-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(8, 26, 43, 0.9), transparent);
    padding: 15px 20px;
  }

  .event-status {
    color: #18bed2;
    font-weight: 600;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 5px;
  }

  .event-details {
    padding: 30px 35px;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .event-title {
    color: #081a2b;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.2;
  }

  .event-info {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
  }

  .info-item {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #6c757d;
    font-size: 0.95rem;
  }

  .info-item i {
    color: #18bed2;
    font-size: 1rem;
  }

  .event-description {
    color: #6c757d;
    font-size: 1rem;
    line-height: 1.6;
    margin-bottom: 25px;
  }

  .event-actions {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
  }

  .btn-view-details,
  .btn-contact {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 25px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
  }

  .btn-view-details {
    background: linear-gradient(135deg, #18bed2, #16a8b8);
    color: white;
    box-shadow: 0 5px 20px rgba(24, 190, 210, 0.3);
  }

  .btn-view-details:hover {
    background: linear-gradient(135deg, #16a8b8, #14919f);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(24, 190, 210, 0.4);
    color: white;
  }

  .btn-contact {
    background: white;
    color: #081a2b;
    border: 2px solid #e9ecef;
  }

  .btn-contact:hover {
    background: #f8f9fa;
    border-color: #18bed2;
    color: #18bed2;
    transform: translateY(-2px);
  }

  .btn-view-details i,
  .btn-contact i {
    transition: transform 0.3s ease;
  }

  .btn-view-details:hover i,
  .btn-contact:hover i {
    transform: translateX(3px);
  }

  /* Responsive Design */
  @media (max-width: 992px) {
    .event-content {
      grid-template-columns: 1fr;
    }

    .event-image {
      min-height: 250px;
    }

    .event-details {
      padding: 25px 30px;
    }

    .event-badge {
      top: 15px;
      right: 15px;
      font-size: 0.8rem;
      padding: 6px 15px;
    }
  }

  @media (max-width: 768px) {
    .previous-event-compact {
      padding: 40px 0;
    }

    .previous-event-card {
      margin: 0 15px;
      border-radius: 15px;
    }

    .event-title {
      font-size: 1.5rem;
    }

    .event-details {
      padding: 20px 25px;
    }

    .event-info {
      flex-direction: column;
      gap: 12px;
    }

    .event-actions {
      flex-direction: column;
    }

    .btn-view-details,
    .btn-contact {
      width: 100%;
      justify-content: center;
    }

    .event-badge {
      position: static;
      display: inline-flex;
      margin: 15px 15px 0;
    }
  }

  @media (max-width: 576px) {
    .event-title {
      font-size: 1.3rem;
    }

    .event-description {
      font-size: 0.95rem;
    }

    .btn-view-details,
    .btn-contact {
      padding: 10px 20px;
      font-size: 0.9rem;
    }
  }
</style>


<!-- GT About Section Start -->
<section class="gt-about-section-2 section-bg-2 fix section-padding">
  <div class="gt-about-shape">
    <img src="assets/img/home-2/about/about-shape.png" alt="Decorative about shape" loading="lazy" />
  </div>
  <div class="gt-bg-shape">
    <img src="assets/img/home-2/about/bg-shape.png" alt="Decorative background shape" loading="lazy" />
  </div>
  <section class="gt-xriders-section section-padding fix">
    <div class="gt-line-shape">
      <div class="section-animation-shape1-1 animation-infinite-test gt-line-shape-animation animation-infinite"
        style="background-image: url('assets/img/home-3/event/line.png')"></div>
    </div>
    <div class="container">
      <div class="gt-section-title text-center">
        <h6 class="wow fadeInUp gt-style-3" style="color: aliceblue;">Services</h6>
        <h2 class="wow splt-txt" style="color: aliceblue;" data-splitting>FSDC CORE OFFERINGS</h2>
      </div>
      <div class="row">
        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
          <div class="gt-xriders-item">
            <div class="gt-xriders-image">
              <img src="assets/img/home/services1.webp" alt="Full-Motion Flight Simulator" loading="lazy" />
              <div class="xriders-content">
                <div class="icon">
                  <i class="icon-icon-17"></i>
                </div>
                <div class="content-item">
                  <div class="content">
                    <div class="text">
                      <h3>
                        <a href="services/full-motion-simulators/"> Full-Motion Flight Simulators </a>
                      </h3>
                    </div>
                  </div>
                </div>
                <div class="xriders-bottom">
                  <p>
                    Full-Motion Flight Simulators with advance type specific training.
                  </p>
                  <div class="xriders-btn">
                    <a href="services/full-motion-simulators/" class="link-btn">READ MORE</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
          <div class="gt-xriders-item">
            <div class="gt-xriders-image">
              <img src="assets/img/home/services2.webp" alt="Mixed-Reality & VR Simulator" loading="lazy" />
              <div class="xriders-content">
                <div class="icon">
                  <i class="icon-icon-18"></i>
                </div>
                <div class="content-item">
                  <div class="content">
                    <div class="text">
                      <h3>
                        <a href="services/mixed-reality-vr-xr-simulators/"> Mixed-Reality & VR Simulators </a>
                      </h3>
                    </div>
                  </div>
                </div>
                <div class="xriders-bottom">
                  <p>
                    Mixed-Reality & VR Simulators with Photoreal Visuals & Motion Dynamics
                  </p>
                  <div class="xriders-btn">
                    <a href="services/mixed-reality-vr-xr-simulators/" class="link-btn">READ MORE</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s">
          <div class="gt-xriders-item">
            <div class="gt-xriders-image">
              <img src="assets/img/home/services3.webp" alt="Custom Simulator Solutions" loading="lazy" />
              <div class="xriders-content">
                <div class="icon">
                  <i class="icon-icon-19"></i>
                </div>
                <div class="content-item">
                  <div class="content">
                    <div class="text">
                      <h3>
                        <a href="services/custom-solutions/"> Custom Simulator Solutions</a>
                      </h3>
                    </div>
                  </div>
                </div>
                <div class="xriders-bottom">
                  <p>
                    Custom-Built Simulator Solutions for Specialized Training Needs
                  </p>
                  <div class="xriders-btn">
                    <a href="services/custom-solutions/" class="link-btn">READ MORE</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</section>

<!-- GT Team Section Start -->
<section class="gt-team-section-4 fix section-padding">
  <div class="horse-shape">
    <img src="assets/img/home-4/team/horse-shape.png" alt="Decorative horse shape" loading="lazy">
  </div>
  <div class="container">
    <div class="gt-section-title text-center">
      <h2 class="wow splt-txt" data-splitting>
        Featured Services
      </h2>
    </div>
    <div class="row justify-content-center">
      <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
        <div class="gt-team-image-4">
          <img src="assets/img/home/featured1.webp" alt="Rotary-Wing Simulator" loading="lazy">
          <div class="gt-team-content">
            <div class="gt-team-title">
              <h3><a href="services/rotary-wing/">Rotary-Wing </a></h3>
            </div>
            <a href="services/rotary-wing/" class="arrow-icon"><i class="icon-icon-1"></i></a>
          </div>
        </div>
      </div>
      <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
        <div class="gt-team-image-4">
          <img src="assets/img/home/featured2.webp" alt="Fixed-Wing Simulator" loading="lazy">
          <div class="gt-team-content">
            <div class="gt-team-title">
              <h3><a href="services/fixed-wing/">Fixed-Wing </a></h3>
            </div>
            <a href="services/fixed-wing/" class="arrow-icon"><i class="icon-icon-1"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- GT Counter Section Start -->
<section class="gt-counter-section section-padding section-bg">
  <div class="gt-counter-shape">
    <img src="assets/img/home-1/counter-shape.png" alt="Decorative counter shape" loading="lazy">
  </div>
  <div class="container">
    <div class="gt-counter-wrapper">
      <div class="row g-4">
        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
          <div class="gt-counter-box">
            <div class="gt-icon">
              <i class="icon-icon-8"></i>
            </div>
            <div class="gt-content">
              <h2><span class="gt-count">300</span>+</h2>
              <p> Hours <br> Trained</p>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
          <div class="gt-counter-box">
            <div class="gt-icon">
              <i class="icon-icon-9"></i>
            </div>
            <div class="gt-content">
              <h2><span class="gt-count">10</span>+</h2>
              <p>Years of <br> Expertise</p>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
          <div class="gt-counter-box">
            <div class="gt-icon">
              <i class="icon-icon-10"></i>
            </div>
            <div class="gt-content">
              <h2><span class="gt-count">20</span>+</h2>
              <p>Expert <br> Consultants</p>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
          <div class="gt-counter-box">
            <div class="gt-icon">
              <i class="icon-icon-7"></i>
            </div>
            <div class="gt-content">
              <h2><span class="gt-count">3000</span>+</h2>
              <p>CO2 (kg) Emissions <br> Saved</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<style>
  /* make the section the positioning context & clip overflow */
  .gt-team-section-4 {
    position: relative;
    overflow: hidden;
  }

  /* prepare the horse-shape for a top-only transition */
  .horse-shape {
    position: absolute;
    /* we�ll set top/left in JS */
    /* horizontally center */
    transition: top 10s ease-in-out;
    will-change: top;
  }
</style>
<!-- Place this just before </body> or in your DOM-ready bundle -->
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const section = document.querySelector('.gt-team-section-4');
    const wrapper = document.querySelector('.horse-shape');
    if (!section || !wrapper) return;
    const img = wrapper.querySelector('img');

    // 1) Temporarily restore its normal (static) placement so we can measure it
    wrapper.style.position = '';
    wrapper.style.left = '';
    wrapper.style.top = '';
    wrapper.style.transform = '';
    const normalRect = wrapper.getBoundingClientRect();
    const sectionRect = section.getBoundingClientRect();
    const finalTop = normalRect.top - sectionRect.top;

    // 2) Now switch to absolute, start above the section
    wrapper.style.position = 'absolute';
    wrapper.style.top = -img.offsetHeight + 'px';

    // 3) Trigger the transition down to the captured finalTop
    requestAnimationFrame(() => {
      wrapper.style.top = finalTop + 'px';
    });
  });
</script>


<!-- GT Purposes Section Start -->
<section class="gt-purposes-section fix">
  <div class="gt-dot-shape">
    <img src="assets/img/home-1/purposes/dot-shape.png" alt="Decorative dot shape" loading="lazy" />
  </div>
  <div class="gt-bike-shape float-bob-x">
    <img src="assets/img/home-1/purposes/bike-shape.png" alt="Decorative bike shape" loading="lazy" />
  </div>
  <div class="gt-dot-shape-2">
    <img src="assets/img/home-1/purposes/dot-shape-2.png" alt="Decorative dot shape" loading="lazy" />
  </div>
  <div class="gt-bike-shape-2">
    <img src="assets/img/home-1/purposes/bike-shape-2.png" alt="Decorative bike shape" loading="lazy" />
  </div>
  <div class="gt-bg-shape-2">
    <img src="assets/img/home-1/purposes/bg-shape-2.png" alt="Decorative background shape" loading="lazy" />
  </div>
  <div class="container">
    <div class="gt-purposes-wrapper">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <div class="gt-purposes-image">
            <img src="assets/img/home/why.webp" alt="Why Choose FSDC" class="wow img-custom-anim-left" loading="lazy" />
            <div class="gt-circle-box">
              <a href="contact/" class="gt-arrow">
                <i class="fa-solid fa-arrow-right"></i>
              </a>
              <div class="gt-text-circle">
                <img src="assets/img/home-1/text-circle.png" alt="Decorative text circle" loading="lazy" />
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="gt-purposes-content">
            <div class="gt-section-title mb-0">
              <h6 class="text-white wow fadeInUp">OUR PURPOSES</h6>
              <h2 class="text-white wow splt-txt" data-splitting>
                WHY FSDC?
              </h2>
            </div>
            <ul class="gt-icon-items">
              <li class="wow fadeInUp" data-wow-delay=".3s">
                <div class="gt-purposes-icon">
                  <i class="icon-icon-11"></i>
                </div>
                <div class="gt-icon-purposes-content">
                  <h3>Energy-Efficient Design</h3>
                  <p>
                    Digital and electric motion systems cut power usage, reduce OPEX, and deliver high availability.
                  </p>
                </div>
              </li>
              <li class="wow fadeInUp" data-wow-delay=".5s">
                <div class="gt-purposes-icon">
                  <i class="icon-icon-12"></i>
                </div>
                <div class="gt-icon-purposes-content">
                  <h3> Compact, Modular Architecture</h3>
                  <p>
                    Fits varied training facilities; easy maintenance and upgrades.

                  </p>
                </div>
              </li>
              <li class="wow fadeInUp" data-wow-delay=".3s">
                <div class="gt-purposes-icon">
                  <i class="icon-icon-13"></i>
                </div>
                <div class="gt-icon-purposes-content">
                  <h3>Performance-Driven Quality</h3>
                  <p>
                    Trusted by aviation pros, our simulators replicate exact aircraft behavior.
                  </p>
                </div>
              </li>
              <li class="wow fadeInUp" data-wow-delay=".3s">
                <div class="gt-purposes-icon">
                  <i class="icon-icon-13a"></i>
                </div>
                <div class="gt-icon-purposes-content">
                  <h3>Emergency-Ready Training</h3>
                  <p>
                    Covers full spectrum of in-flight scenarios from engine-out to severe weather.
                  </p>
                </div>
              </li>
            </ul>
            <a href="about/" class="gt-theme-btn wow fadeInUp" data-wow-delay=".5s">
              <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
              <span class="gt-text-btn">
                <span class="gt-text-2">LEARN MORE</span>
              </span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- GT Pricing Section Start -->
<section class="gt-pricing-section-4 fix section-padding section-bg">
  <div class="horse-shape">
    <img src="assets/img/home-4/shape/right-shape.png" alt="Decorative right shape" loading="lazy">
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
          <a href="assets/pdf/FSDC-Brochure.pdf" target="_blank" class="gt-theme-btn">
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
              <a href="assets/pdf/Brochure-SMK.pdf" target="_blank" class="gt-theme-btn">
                <span class="gt-text-btn">
                  <span class="gt-text-2"><i class="icon-icon-1"></i>DOWNLOAD NOW</span>
                </span>
              </a>
            </li>
            <li>
              <i class="icon-icon-3"></i>
              Enstrom 280-FX
              <a href="assets/pdf/Enstrom-Brochure.pdf" target="_blank" class="gt-theme-btn">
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
              Mushshak MFI-17
              <a href="assets/pdf/Mushshak-Brochure.pdf" target="_blank" class="gt-theme-btn">
                <span class="gt-text-btn">
                  <span class="gt-text-2"><i class="icon-icon-1"></i> DOWNLOAD NOW</span>
                </span>
              </a>
            </li>
            <li>
              <i class="icon-icon-3"></i>
              Mi-17
              <a href="assets/pdf/Mi-17-Brochure.pdf" target="_blank" class="gt-theme-btn">
                <span class="gt-text-btn">
                  <span class="gt-text-2"><i class="icon-icon-1"></i> DOWNLOAD NOW</span>
                </span>
              </a>
            </li>
            <li>
              <i class="icon-icon-3"></i>
              AS-350?/ H125
              <a href="assets/pdf/AS-350-Brochure.pdf" target="_blank" class="gt-theme-btn">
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





<!-- GT News Section Start -->
<section class="gt-news-section-2 fix section-padding section-bg">
  <div class="container">
    <h2 class="gt-sub-title">READ OUR ARTICLES AND NEWS</h2>
    <div class="gt-section-title-area">
      <div class="gt-section-title">
        <h6 class="wow fadeInUp">O U R BLOGS</h6>
        <h2 class="wow splt-txt" data-splitting>
          READ OUR ARTICLES AND NEWS
        </h2>
      </div>
      <a href="blogs/" class="gt-theme-btn style-2 wow fadeInUp" data-wow-delay=".5s">
        <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
        <span class="gt-text-btn">
          <span class="gt-text-2">VIEW ALL BLOGS</span>
        </span>
      </a>
    </div>
    <div class="row">
      <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
        <div class="gt-news-left-items">
          <div class="gt-news-image">
            <img src="assets/img/home/blog1.webp" alt="VR Flight Simulator Blog" loading="lazy" />
          </div>
          <div class="gt-news-content">
            <ul class="gt-date-list">
              <li>
                <i class="fa-solid fa-calendar-days"></i>
                11 March 2025
              </li>
              <li>
                <i class="fa-solid fa-comments"></i>
                19 Comments
              </li>
            </ul>
            <h3>
              <a href="blogs/how-vr-mixed-reality-flight-simulators-are-revolutionizing-pilot-training-in-pakistan/">How
                VR & Mixed-Reality Flight Simulators Are Revolutionizing Pilot Training in Pakistan</a>
            </h3>
            <a href="blogs/how-vr-mixed-reality-flight-simulators-are-revolutionizing-pilot-training-in-pakistan/"
              class="gt-theme-btn style-2">
              <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
              <span class="gt-text-btn">
                <span class="gt-text-2">READ MORE</span>
              </span>
            </a>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="gt-news-right-items">
          <div class="gt-news-box-items wow fadeInUp" data-wow-delay=".3s">
            <div class="gt-news-image">
              <img src="assets/img/home/blog2.webp" alt="Electric vs Hydraulic Simulators Blog" loading="lazy" />
            </div>
            <div class="gt-news-content">
              <ul class="gt-date-list">
                <li>
                  <i class="fa-solid fa-calendar-days"></i>
                  11 March 2025
                </li>
                <li>
                  <i class="fa-solid fa-comments"></i>
                  19 Comments
                </li>
              </ul>
              <h3>
                <a href="blogs/electric-vs-hydraulic-why-full-motion-simulators-are-going-all-electric/">Electric
                  vs. Hydraulic: Why Full-Motion Simulators Are Going All-Electric</a>
              </h3>
              <a href="blogs/electric-vs-hydraulic-why-full-motion-simulators-are-going-all-electric/"
                class="gt-theme-btn style-2">
                <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                <span class="gt-text-btn">
                  <span class="gt-text-2">READ MORE</span>
                </span>
              </a>
            </div>
          </div>
          <div class="gt-news-box-items wow fadeInUp" data-wow-delay=".5s">
            <div class="gt-news-image">
              <img src="assets/img/home/blog3.webp" alt="Safety Scenarios Training Blog" loading="lazy" />
            </div>
            <div class="gt-news-content">
              <ul class="gt-date-list">
                <li>
                  <i class="fa-solid fa-calendar-days"></i>
                  11 March 2025
                </li>
                <li>
                  <i class="fa-solid fa-comments"></i>
                  19 Comments
                </li>
              </ul>
              <h3>
                <a href="blogs/top-5-safety-scenarios-you-can-train-using-full-flight-simulators/">Top 5 Safety
                  Scenarios You Can Train Using Full-Flight Simulators</a>
              </h3>
              <a href="blogs/top-5-safety-scenarios-you-can-train-using-full-flight-simulators/"
                class="gt-theme-btn style-2">
                <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
                <span class="gt-text-btn">
                  <span class="gt-text-2">READ MORE</span>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="indicators">
  <div id="airspeed"></div>
  <div id="attitude"></div>
  <div id="altimeter"></div>
  <div id="coordinator"></div>
  <div id="heading"></div>
  <div id="vertical"></div>
</div>

<style>
  /* Center all indicators horizontally and vertically */
  .indicators {
    display: flex;
    /* enable flexbox */
    justify-content: center;
    /* center along main (row) axis */
    align-items: center;
    /* center along cross (column) axis */
    flex-wrap: wrap;
    /* wrap to next line if necessary */
    background-color: transparent;
  }

  /* Optional: uniform size & styling for each indicator */
  .indicators>div {
    display: flex;
    justify-content: center;
    /* center any inner content */
    align-items: center;
    /* center any inner content */
  }
</style>
<!-- GT News Newsletter Start -->
<section class="gt-newsletter-section fix section-bg">
  <div class="container">
    <div class="gt-newsletter-wrapper">
      <a href="./" class="gt-footer-logo">
        <img src="assets/img/logo/white-logo.svg" alt="FSDC Logo" loading="lazy">
      </a>
      <div class="gt-cta-content-wrapper">
        <div class="gt-content">
          <h3>Our Newsletter</h3>
          <p>Subscribe for More Update</p>
        </div>
        <div class="search-widget">
          <input type="email" id="email" placeholder="Your Email Address">
          <button type="submit" class="gt-theme-btn">
            <span class="gt-icon-btn"><i class="icon-icon-1"></i></span>
            <span class="gt-text-btn">
              <span class="gt-text-2">SUBSCRIBE NOW</span>
            </span>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- GT Footer Section Start -->
<?php include 'includes/footer.php'; ?>
