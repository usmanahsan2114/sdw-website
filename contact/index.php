<?php
$basePath = '../';
$pageTitle = 'Contact FSDC Aerosolutions  | Flight Simulator Inquiries';
include '../includes/header.php';
?>

<!-- Contact Form Styles -->
<style>
  :root {
    --primary: #18bed2;
    --secondary: #081a2b;
    --light-bg: #ffffff;
    --dark-text: #081a2b;
  }

  /* Contact Form Styles - Modern & Interactive */
  .new-contact-form {
    margin-top: 30px;
  }

  .new-contact-form-field-wrapper {
    position: relative;
    margin-bottom: 10px;
  }

  .new-contact-form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--secondary);
    font-weight: 600;
    font-size: 14px;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: color 0.3s ease;
  }

  .new-contact-label-icon {
    color: var(--primary);
    font-size: 16px;
    transition: transform 0.3s ease;
  }

  .new-contact-form-field-wrapper:focus-within .new-contact-label-icon {
    transform: scale(1.2);
  }

  .new-contact-required {
    color: var(--primary);
  }

  .new-contact-form-input,
  .new-contact-form-textarea {
    width: 100%;
    padding: 18px 20px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    font-size: 16px;
    color: #081a2b;
    background: #ffffff;
    transition: all 0.3s ease;
    font-family: inherit;
    position: relative;
  }

  .new-contact-form-input::placeholder,
  .new-contact-form-textarea::placeholder {
    color: #999999;
    opacity: 1;
  }

  .new-contact-form-input:focus,
  .new-contact-form-textarea:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 4px rgba(24, 190, 210, 0.08);
    transform: translateY(-2px);
    color: #081a2b;
    background: #ffffff;
  }

  .new-contact-input-focus-line {
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 3px;
    background: var(--primary);
    transition: all 0.4s ease;
    border-radius: 3px;
  }

  .new-contact-form-field-wrapper:focus-within .new-contact-input-focus-line {
    left: 0;
    width: 100%;
  }

  .new-contact-form-textarea {
    resize: vertical;
    min-height: 150px;
  }

  /* Contact Toggle Styles */
  .new-contact-toggle-wrapper {
    position: relative;
  }

  .new-contact-toggle-buttons {
    display: flex;
    gap: 10px;
    margin-bottom: 12px;
    background: #f5f5f5;
    padding: 5px;
    border-radius: 10px;
  }

  .new-contact-toggle-btn {
    flex: 1;
    padding: 12px 20px;
    border: none;
    background: transparent;
    color: var(--secondary);
    font-weight: 600;
    font-size: 14px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  .new-contact-toggle-btn i {
    font-size: 16px;
  }

  .new-contact-toggle-btn:hover {
    background: rgba(24, 190, 210, 0.1);
  }

  .new-contact-toggle-btn.active {
    background: var(--primary);
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(24, 190, 210, 0.3);
  }

  .new-contact-input {
    transition: all 0.3s ease;
    color: #081a2b;
    background: #ffffff;
  }

  .new-contact-input:focus {
    color: #081a2b;
    background: #ffffff;
  }

  .new-contact-input::placeholder {
    color: #999999;
    opacity: 1;
  }

  /* Submit Button Styles */
  .new-contact-form-submit-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    padding: 18px 45px;
    background: var(--primary);
    color: #ffffff;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.4s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    overflow: hidden;
    min-width: 220px;
  }

  .new-contact-form-submit-btn::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.2);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
  }

  .new-contact-form-submit-btn:hover::before {
    width: 300px;
    height: 300px;
  }

  .new-contact-form-submit-btn:hover {
    background: var(--secondary);
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(24, 190, 210, 0.4);
  }

  .new-contact-form-submit-btn:active {
    transform: translateY(-1px);
  }

  .new-contact-form-submit-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
  }

  .new-contact-form-submit-btn i {
    transition: transform 0.3s ease;
    position: relative;
    z-index: 1;
  }

  .new-contact-form-submit-btn:hover i {
    transform: translateX(5px);
  }

  .new-contact-form-submit-btn span {
    position: relative;
    z-index: 1;
  }

  .new-contact-form-message {
    margin-top: 20px;
    padding: 18px 25px;
    border-radius: 12px;
    display: none;
    align-items: center;
    gap: 12px;
  }

  .new-contact-form-message.show {
    display: flex;
    animation: new-contact-message-slide-in 0.4s ease;
  }

  .new-contact-form-message.success.show {
    background: #d4edda;
    color: #155724;
    border: 2px solid #c3e6cb;
  }

  .new-contact-form-message.error.show {
    background: #f8d7da;
    color: #721c24;
    border: 2px solid #f5c6cb;
  }

  .new-contact-form-message i {
    font-size: 20px;
    flex-shrink: 0;
  }

  .new-contact-form-message.success i {
    color: #28a745;
  }

  .new-contact-form-message.error i {
    color: #dc3545;
  }

  @keyframes new-contact-message-slide-in {
    from {
      opacity: 0;
      transform: translateY(-10px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  /* Form Input Animations */
  @keyframes new-contact-input-shake {

    0%,
    100% {
      transform: translateX(0);
    }

    25% {
      transform: translateX(-5px);
    }

    75% {
      transform: translateX(5px);
    }
  }

  .new-contact-form-input.error {
    animation: new-contact-input-shake 0.4s ease;
    border-color: #dc3545;
  }

  /* Responsive Styles */
  @media (max-width: 768px) {

    .new-contact-form-input,
    .new-contact-form-textarea {
      padding: 14px 16px;
      font-size: 15px;
    }

    .new-contact-form-submit-btn {
      width: 100%;
      justify-content: center;
      padding: 16px 30px;
      font-size: 15px;
      min-width: auto;
    }

    .new-contact-form-label {
      font-size: 13px;
    }

    .new-contact-toggle-btn {
      padding: 10px 15px;
      font-size: 13px;
    }

    .new-contact-toggle-buttons {
      gap: 8px;
      padding: 4px;
    }
  }

  @media (max-width: 576px) {

    .new-contact-form-input,
    .new-contact-form-textarea {
      padding: 12px 15px;
      font-size: 14px;
    }

    .new-contact-toggle-btn {
      padding: 8px 12px;
      font-size: 12px;
    }
  }

  /* Toast Notification Styles */
  .new-toast-notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #ffffff;
    border-radius: 12px;
    padding: 20px 25px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    z-index: 9999;
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 350px;
    max-width: 500px;
    transform: translateX(120%);
    opacity: 0;
    transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    border-left: 5px solid var(--primary);
  }

  .new-toast-notification.show {
    transform: translateX(0);
    opacity: 1;
  }

  .new-toast-notification.success {
    border-left-color: #28a745;
  }

  .new-toast-notification.success .new-toast-icon {
    background: #d4edda;
    color: #28a745;
  }

  .new-toast-notification.error {
    border-left-color: #dc3545;
  }

  .new-toast-notification.error .new-toast-icon {
    background: #f8d7da;
    color: #dc3545;
  }

  .new-toast-icon {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
    background: rgba(24, 190, 210, 0.1);
    color: var(--primary);
  }

  .new-toast-content {
    flex: 1;
  }

  .new-toast-title {
    font-weight: 700;
    font-size: 16px;
    color: var(--secondary);
    margin-bottom: 5px;
  }

  .new-toast-message {
    font-size: 14px;
    color: #666666;
    line-height: 1.5;
  }

  .new-toast-close {
    background: none;
    border: none;
    color: #999999;
    font-size: 20px;
    cursor: pointer;
    padding: 0;
    width: 25px;
    height: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.3s ease;
    flex-shrink: 0;
  }

  .new-toast-close:hover {
    color: var(--secondary);
  }

  @media (max-width: 768px) {
    .new-toast-notification {
      top: 10px;
      right: 10px;
      left: 10px;
      min-width: auto;
      max-width: none;
      transform: translateY(-150%);
    }

    .new-toast-notification.show {
      transform: translateY(0);
    }
  }
</style>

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
              <a href="mailto:simulators@aerosolutionz.com">simulators@aerosolutionz.com</a>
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
            <input type="text" class="new-contact-form-input" name="organization" id="organization"
              placeholder="Your Organization" required>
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
              <input type="email" class="new-contact-form-input new-contact-input" id="new-contact-email-input"
                name="contact_email" placeholder="your.email@example.com" required>
              <input type="tel" class="new-contact-form-input new-contact-input" id="new-contact-phone-input"
                name="contact_phone" placeholder="+92 XXX XXXXXXX" style="display: none;">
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
            <textarea class="new-contact-form-input new-contact-form-textarea" name="message" id="message" rows="6"
              placeholder="Tell us about your inquiry..." required></textarea>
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

<!-- GT Pricing Section Start -->
<section class="gt-pricing-section fix section-padding fix" style="padding-top: 230px;">

</section>

<?php include '../includes/footer.php'; ?>

<!-- Contact Form JavaScript -->
<script>
  // Toast Notification Function
  function showToast(type, title, message) {
    // Remove existing toast if any
    const existingToast = document.querySelector('.new-toast-notification');
    if (existingToast) {
      existingToast.remove();
    }

    // Create toast element
    const toast = document.createElement('div');
    toast.className = `new-toast-notification ${type}`;

    const iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    toast.innerHTML = `
      <div class="new-toast-icon">
        <i class="fas ${iconClass}"></i>
      </div>
      <div class="new-toast-content">
        <div class="new-toast-title">${title}</div>
        <div class="new-toast-message">${message}</div>
      </div>
      <button class="new-toast-close" onclick="this.parentElement.remove()">
        <i class="fas fa-times"></i>
      </button>
    `;

    document.body.appendChild(toast);

    // Trigger animation
    setTimeout(() => {
      toast.classList.add('show');
    }, 10);

    // Auto remove after 5 seconds
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => {
        if (toast.parentElement) {
          toast.remove();
        }
      }, 500);
    }, 5000);
  }

  document.addEventListener('DOMContentLoaded', function () {
    // Contact Toggle Functionality
    const contactToggleBtns = document.querySelectorAll('.new-contact-toggle-btn');
    const emailInput = document.getElementById('new-contact-email-input');
    const phoneInput = document.getElementById('new-contact-phone-input');

    if (contactToggleBtns.length > 0) {
      contactToggleBtns.forEach(btn => {
        btn.addEventListener('click', function () {
          const type = this.dataset.type;

          // Update active state
          contactToggleBtns.forEach(b => b.classList.remove('active'));
          this.classList.add('active');

          // Toggle inputs
          if (type === 'email') {
            emailInput.style.display = 'block';
            phoneInput.style.display = 'none';
            emailInput.required = true;
            phoneInput.required = false;
            phoneInput.value = '';
          } else {
            emailInput.style.display = 'none';
            phoneInput.style.display = 'block';
            emailInput.required = false;
            phoneInput.required = true;
            emailInput.value = '';
          }
        });
      });
    }

    // Form Submission
    const form = document.getElementById('contact-form');
    const resultDiv = document.getElementById('new-contact-form-result');

    if (form) {
      form.addEventListener('submit', async function (e) {
        e.preventDefault();

        // Get button and disable it
        const submitBtn = form.querySelector('.new-contact-form-submit-btn');
        const originalText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span>Sending...</span> <i class="fas fa-spinner fa-spin"></i>';

        // Reset result message
        resultDiv.className = 'new-contact-form-message';

        // Collect form data
        const formData = new FormData(form);

        // Add contact info based on active toggle
        if (emailInput && emailInput.style.display !== 'none') {
          formData.append('contact', emailInput.value);
        } else if (phoneInput && phoneInput.style.display !== 'none') {
          formData.append('contact', phoneInput.value);
        }

        try {
          const response = await fetch(form.action, {
            method: 'POST',
            body: formData
          });

          const data = await response.json();

          if (response.ok && data.success) {
            resultDiv.className = 'new-contact-form-message success show';
            resultDiv.innerHTML = '<i class="fas fa-check-circle"></i> Thank you! Your message has been sent successfully. We will get back to you shortly.';

            // Show success toast notification
            showToast('success', 'Message Sent!', 'Your inquiry has been sent successfully. We will get back to you shortly.');

            form.reset();

            // Reset contact toggle to email
            if (contactToggleBtns.length > 0) {
              contactToggleBtns[0].click();
            }

            // Scroll to result
            setTimeout(() => {
              resultDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }, 100);
          } else {
            throw new Error(data.message || 'Submission failed');
          }
        } catch (error) {
          resultDiv.className = 'new-contact-form-message error show';
          resultDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Sorry, there was an error sending your message. Please try again or contact us directly.';

          // Show error toast notification
          showToast('error', 'Message Failed', 'Sorry, there was an error sending your message. Please try again or contact us directly at info@fsdcpak.com or simulators@aerosolutionz.com');
        } finally {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText.replace('fa-spinner fa-spin', 'icon-icon-1');
        }
      });

      // Add input validation feedback
      const inputs = form.querySelectorAll('.new-contact-form-input, .new-contact-form-textarea');
      inputs.forEach(input => {
        input.addEventListener('blur', function () {
          if (this.hasAttribute('required') && !this.value) {
            this.classList.add('error');
          } else {
            this.classList.remove('error');
          }
        });

        input.addEventListener('input', function () {
          this.classList.remove('error');
        });
      });
    }
  });
</script>