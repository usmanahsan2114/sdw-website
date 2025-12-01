<?php
$basePath = '../';
$pageTitle = 'Contact FSDC | Flight Simulator Inquiries';
include '../includes/header.php';
?>
    <!-- GT Breadcrunb Section Start -->
    <style>
      .header-main .main-menu ul li a {
        color: #1d1f20;
      }
    </style>
    <!-- GT Contact Section Start -->
    <section class="gt-contact-section section-padding fix pb-0">
      <div class="container">
        <div class="row g-4">
          <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="contact-info-items">
              <div class="icon">
                <i class="fa-solid fa-square-chevron-down"></i>
              </div>
              <div class="content">
                <h4>Email Address</h4>
                <p>
                  <a href="mailto:info@fsdcpak.com">info@fsdcpak.com</a> <br>
                </p>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="contact-info-items">
              <div class="icon">
                <i class="fa-solid fa-location-dot"></i>
              </div>
              <div class="content">
                <h4>Our Address</h4>
                <h6>
                  Rawalpindi, Pakistan
                </h6>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="contact-info-items">
              <div class="icon">
                <i class="fa-solid fa-phone"></i>
              </div>
              <div class="content">
                <h4>Phone Number</h4>
                <h6>
                  <a href="tel:+92515177639">+92 515 177 639</a> <br>
                </h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- GT Contact us Section Start -->
    <section class="gt-contact-us-section section-padding pb-0 fix">
      <div class="container">
        <div class="gt-contact-us-wrapper">
          <h2>Get In Touch</h2>
          <form action="https://api.web3forms.com/submit" id="contact-form" method="POST" class="row new-contact-form">
            <input type="hidden" name="access_key" value="b8a1002d-c219-4423-bcb9-4efea72f142a">
            <input type="hidden" name="email" value="info@fsdcpak.com">
            <input type="checkbox" name="botcheck" style="display: none;">
            <input type="hidden" name="subject" value="FSDC Contact Form - General Inquiry">
            
            <div class="col-lg-6 col-md-6 mb-4">
              <div class="new-contact-form-field-wrapper">
                <label class="new-contact-form-label">
                  <i class="fas fa-user new-contact-label-icon"></i>
                  Your Name <span class="new-contact-required">*</span>
                </label>
                <input type="text" class="new-contact-form-input" name="name" id="name" placeholder="Full Name" required>
                <span class="new-contact-input-focus-line"></span>
                </div>
              </div>
            
            <div class="col-lg-6 col-md-6 mb-4">
              <div class="new-contact-form-field-wrapper">
                <label class="new-contact-form-label">
                  <i class="fas fa-building new-contact-label-icon"></i>
                  Organization <span class="new-contact-required">*</span>
                </label>
                <input type="text" class="new-contact-form-input" name="organization" id="organization" placeholder="Your Organization" required>
                <span class="new-contact-input-focus-line"></span>
                </div>
              </div>
            
            <div class="col-lg-12 mb-4">
              <div class="new-contact-form-field-wrapper">
                <label class="new-contact-form-label">
                  <i class="fas fa-phone-alt new-contact-label-icon"></i>
                  Contact (Email or Phone) <span class="new-contact-required">*</span>
                </label>
                <div class="new-contact-toggle-wrapper">
                  <div class="new-contact-toggle-buttons">
                    <button type="button" class="new-contact-toggle-btn active" data-type="email">
                      <i class="fas fa-envelope"></i> Email
                    </button>
                    <button type="button" class="new-contact-toggle-btn" data-type="phone">
                      <i class="fas fa-phone"></i> Phone
                    </button>
                </div>
                  <input type="email" class="new-contact-form-input new-contact-input" id="new-contact-email-input" name="contact_email" placeholder="your.email@example.com" required>
                  <input type="tel" class="new-contact-form-input new-contact-input" id="new-contact-phone-input" name="contact_phone" placeholder="+92 XXX XXXXXXX" style="display: none;">
              </div>
                <span class="new-contact-input-focus-line"></span>
                </div>
              </div>
            
            <div class="col-lg-12 mb-4">
              <div class="new-contact-form-field-wrapper">
                <label class="new-contact-form-label">
                  <i class="fas fa-comment-alt new-contact-label-icon"></i>
                  Your Message <span class="new-contact-required">*</span>
                </label>
                <textarea class="new-contact-form-input new-contact-form-textarea" name="message" id="message" rows="6" placeholder="Tell us about your inquiry..." required></textarea>
                <span class="new-contact-input-focus-line"></span>
              </div>
            </div>
            
              <div class="col-lg-12">
              <button type="submit" class="new-contact-form-submit-btn">
                <span>SEND MESSAGE</span>
                <i class="icon-icon-1"></i>
                  </button>
              <div id="new-contact-form-result" class="new-contact-form-message"></div>
            </div>
          </form>
        </div>
      </div>
    </section>

    <!-- GT Map Section Start 
    <div class="gt-map-section">
        <div class="gt-map-items">
            <div class="googpemap">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6678.7619084840835!2d144.9618311901502!3d-37.81450084255415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642b4758afc1d%3A0x3119cc820fdfc62e!2sEnvato!5e0!3m2!1sen!2sbd!4v1641984054261!5m2!1sen!2sbd" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>-->

    <!-- GT Pricing Section Start -->
    <section class="gt-pricing-section fix section-padding fix" style="padding-top: 230px;">

    </section>
<?php include '../includes/footer.php'; ?>