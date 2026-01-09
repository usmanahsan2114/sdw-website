<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="description" content="FSDC Aerosolutions  - Website Under Maintenance" />
  <title>Under Maintenance | FSDC Aerosolutions </title>
  <link rel="shortcut icon" href="assets/img/favicon.svg" />
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    :root {
      --primary: #18bed2;
      --secondary: #081a2b;
      --light-bg: #ffffff;
      --dark-text: #081a2b;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background: linear-gradient(135deg, var(--secondary) 0%, #0a1e35 100%);
      color: var(--light-bg);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      overflow-x: hidden;
      position: relative;
    }

    /* Animated background particles */
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image:
        radial-gradient(circle at 20% 50%, rgba(24, 190, 210, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(24, 190, 210, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 20%, rgba(24, 190, 210, 0.05) 0%, transparent 50%);
      animation: float 20s ease-in-out infinite;
      z-index: 0;
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0px) rotate(0deg);
      }

      50% {
        transform: translateY(-20px) rotate(5deg);
      }
    }

    .maintenance-container {
      text-align: center;
      max-width: 700px;
      width: 100%;
      position: relative;
      z-index: 1;
      animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .logo {
      margin-bottom: 40px;
      animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {

      0%,
      100% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.05);
      }
    }

    .logo img {
      max-width: 200px;
      height: auto;
      filter: drop-shadow(0 4px 20px rgba(24, 190, 210, 0.3));
    }

    .maintenance-icon {
      width: 120px;
      height: 120px;
      margin: 0 auto 30px;
      position: relative;
      animation: rotate 3s linear infinite;
    }

    @keyframes rotate {
      from {
        transform: rotate(0deg);
      }

      to {
        transform: rotate(360deg);
      }
    }

    .maintenance-icon::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 100px;
      height: 100px;
      border: 4px solid var(--primary);
      border-top-color: transparent;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      to {
        transform: translate(-50%, -50%) rotate(360deg);
      }
    }

    .maintenance-icon::after {
      content: '⚙';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 50px;
      color: var(--primary);
      animation: counterRotate 3s linear infinite;
    }

    @keyframes counterRotate {
      from {
        transform: translate(-50%, -50%) rotate(0deg);
      }

      to {
        transform: translate(-50%, -50%) rotate(-360deg);
      }
    }

    h1 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 20px;
      color: var(--light-bg);
      text-shadow: 0 2px 20px rgba(24, 190, 210, 0.3);
      line-height: 1.2;
    }

    .subtitle {
      font-size: 1.5rem;
      color: var(--primary);
      margin-bottom: 30px;
      font-weight: 600;
      letter-spacing: 1px;
    }

    .message {
      font-size: 1.1rem;
      line-height: 1.8;
      margin-bottom: 40px;
      color: rgba(255, 255, 255, 0.9);
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    .info-box {
      background: rgba(24, 190, 210, 0.1);
      border: 2px solid var(--primary);
      border-radius: 15px;
      padding: 30px;
      margin: 40px 0;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }

    .info-box h3 {
      font-size: 1.3rem;
      margin-bottom: 15px;
      color: var(--primary);
    }

    .info-box p {
      font-size: 1rem;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.8);
    }

    .contact-info {
      margin-top: 30px;
      padding-top: 30px;
      border-top: 1px solid rgba(24, 190, 210, 0.3);
    }

    .contact-info h4 {
      font-size: 1.1rem;
      margin-bottom: 15px;
      color: var(--primary);
    }

    .contact-info ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 10px;
      align-items: center;
    }

    .contact-info li {
      font-size: 1rem;
      color: rgba(255, 255, 255, 0.9);
    }

    .contact-info a {
      color: var(--primary);
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .contact-info a:hover {
      color: var(--light-bg);
      text-shadow: 0 0 10px rgba(24, 190, 210, 0.5);
    }

    .status-indicator {
      display: inline-block;
      width: 12px;
      height: 12px;
      background: var(--primary);
      border-radius: 50%;
      margin-right: 8px;
      animation: blink 2s ease-in-out infinite;
      box-shadow: 0 0 10px rgba(24, 190, 210, 0.8);
    }

    @keyframes blink {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.5;
      }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      h1 {
        font-size: 2rem;
      }

      .subtitle {
        font-size: 1.2rem;
      }

      .message {
        font-size: 1rem;
      }

      .maintenance-icon {
        width: 100px;
        height: 100px;
      }

      .maintenance-icon::before {
        width: 80px;
        height: 80px;
      }

      .maintenance-icon::after {
        font-size: 40px;
      }

      .info-box {
        padding: 20px;
      }
    }

    @media (max-width: 480px) {
      h1 {
        font-size: 1.5rem;
      }

      .subtitle {
        font-size: 1rem;
      }

      .logo img {
        max-width: 150px;
      }
    }
  </style>
</head>

<body>
  <div class="maintenance-container">
    <div class="logo">
      <img src="assets/img/logo/white-logo.svg" alt="FSDC Aerosolutions  Logo"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
      <h2 style="display:none; color: var(--primary); font-size: 2rem;">FSDC Aerosolutions</h2>
    </div>

    <div class="maintenance-icon"></div>

    <h1>We'll Be Back Soon!</h1>
    <p class="subtitle">Website Under Maintenance</p>

    <p class="message">
      We're currently performing scheduled maintenance to improve your experience.
      Our team is working hard to bring you an enhanced website with better features and performance.
    </p>

    <div class="info-box">
      <h3><span class="status-indicator"></span>Maintenance in Progress</h3>
      <p>
        We apologize for any inconvenience. The website will be back online shortly.
        Thank you for your patience and understanding.
      </p>
    </div>

    <div class="contact-info">
      <h4>Need Immediate Assistance?</h4>
      <ul>
        <li>
          <strong>Email:</strong>
          <a href="mailto:info@fsdcpak.com">info@fsdcpak.com</a> |
          <a href="mailto:simulators@aerosolutionz.com">simulators@aerosolutionz.com</a>
        </li>
        <li>
          <strong>Phone:</strong>
          <a href="tel:+92515177639">+92515177639</a>
        </li>
        <li>
          <strong>Location:</strong> Rawalpindi, Pakistan
        </li>
      </ul>
    </div>
  </div>

  <script>
    // Auto-refresh check every 30 seconds (optional)
    // Uncomment if you want the page to automatically check if site is back online
    /*
    setInterval(function() {
      fetch(window.location.origin + '/index.html', { method: 'HEAD' })
        .then(function(response) {
          if (response.ok) {
            window.location.reload();
          }
        })
        .catch(function() {
          // Site still down, do nothing
        });
    }, 30000);
    */
  </script>
</body>

</html>