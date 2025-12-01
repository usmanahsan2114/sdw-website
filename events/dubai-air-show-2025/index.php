```php
<?php
$basePath = '../../';
$pageTitle = 'Dubai Air Show 2025 - Book Test Flight | FSDC Stall 1620';
$extraHead = <<<EOT
    <meta name="description"
        content="Book your test flight at Dubai Air Show 2025 (Nov 17-21). Visit FSDC at Stall 1620 to experience cutting-edge flight simulators. Reserve your spot now!" />
    <!-- New Dubai Expo 2025 Styles -->
    <style>
        :root {
            --primary: #18bed2;
            --secondary: #081a2b;
            --light-bg: #ffffff;
            --dark-text: #081a2b;
        }

        /* Event Title Animations */
        .new-event-subtitle {
            animation: new-subtitle-glow 2s ease-in-out infinite alternate;
        }

        .new-event-title {
            animation: new-title-float 3s ease-in-out infinite;
        }

        .new-event-description {
            animation: new-text-fade-in 1s ease-out;
        }

        /* CTA Button Animations */
        .new-book-flight-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            animation: new-button-pulse 2s ease-in-out infinite;
        }

        .new-book-flight-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(24, 190, 210, 0.3);
        }

        .new-book-flight-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.5s;
        }

        .new-book-flight-btn:hover::before {
            left: 100%;
        }

        /* Simulator Showcase */
        .new-simulator-showcase {
            position: relative;
        }

        .new-floating-image {
            animation: new-image-float 4s ease-in-out infinite;
            transition: transform 0.3s ease;
        }

        .new-floating-image:hover {
            transform: scale(1.05) rotateY(5deg);
        }

        .new-image-overlay {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(24, 190, 210, 0.9);
            padding: 10px 15px;
            border-radius: 25px;
            animation: new-badge-slide-in 1s ease-out 0.5s both;
        }

        .new-tech-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .new-vr-icon {
            animation: new-icon-spin 3s linear infinite;
        }

        /* Experience Banner */
        .new-experience-banner {
            position: relative;
            overflow: hidden;
        }

        .new-banner-image {
            transition: transform 0.3s ease;
        }

        .new-experience-banner:hover .new-banner-image {
            transform: scale(1.02);
        }

        .new-banner-overlay {
            position: absolute;
            bottom: 30px;
            left: 30px;
            background: rgba(8, 26, 43, 0.9);
            padding: 20px;
            border-radius: 15px;
            animation: new-overlay-slide-up 1s ease-out;
        }

        .new-expo-date {
            color: var(--primary);
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            animation: new-date-glow 2s ease-in-out infinite alternate;
        }

        .new-expo-location {
            color: white;
            margin: 5px 0 0 0;
            font-size: 16px;
        }

        /* Booking Section */
        .new-booking-section {
            position: relative;
            overflow: hidden;
        }

        .new-booking-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>');
            animation: new-stars-twinkle 10s linear infinite;
        }

        .new-booking-title {
            animation: new-title-glow 3s ease-in-out infinite alternate;
        }

        .new-form-wrapper {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            animation: new-form-slide-up 1s ease-out;
        }

        .new-form-icon {
            width: 80px;
            height: 80px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: new-icon-bounce 2s ease-in-out infinite;
        }

        .new-plane-icon {
            color: white;
            font-size: 32px;
            animation: new-plane-fly 3s ease-in-out infinite;
        }

        .new-form-title {
            color: var(--secondary);
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 10px;
        }

        .new-form-subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 30px;
        }

        /* Booking Form Styles - Modern & Interactive */
        .new-booking-form {
            margin-top: 30px;
        }

        .new-form-field-wrapper {
            position: relative;
            margin-bottom: 10px;
        }

        .new-form-label {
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

        .new-label-icon {
            color: var(--primary);
            font-size: 16px;
            transition: transform 0.3s ease;
        }

        .new-form-field-wrapper:focus-within .new-label-icon {
            transform: scale(1.2);
        }

        .new-required {
            color: var(--primary);
        }

        .new-form-input,
        .new-form-select,
        .new-form-textarea {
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

        .new-form-input::placeholder,
        .new-form-textarea::placeholder {
            color: #999999;
            opacity: 1;
        }

        .new-form-select option {
            color: #081a2b;
            background: #ffffff;
        }

        .new-form-input:focus,
        .new-form-select:focus,
        .new-form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(24, 190, 210, 0.08);
            transform: translateY(-2px);
            color: #081a2b;
            background: #ffffff;
        }

        .new-input-focus-line {
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: var(--primary);
            transition: all 0.4s ease;
            border-radius: 3px;
        }

        .new-form-field-wrapper:focus-within .new-input-focus-line {
            left: 0;
            width: 100%;
        }

        .new-select-wrapper {
            position: relative;
        }

        .new-form-select {
            cursor: pointer;
            appearance: none;
            padding-right: 50px;
        }

        .new-select-arrow {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary);
            pointer-events: none;
            transition: transform 0.3s ease;
            font-size: 12px;
        }

        .new-select-wrapper:focus-within .new-select-arrow {
            transform: translateY(-50%) rotate(180deg);
        }

        .new-form-textarea {
            resize: vertical;
            min-height: 120px;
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
        .new-form-submit-btn {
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

        .new-form-submit-btn::before {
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

        .new-form-submit-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .new-form-submit-btn:hover {
            background: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(24, 190, 210, 0.4);
        }

        .new-form-submit-btn:active {
            transform: translateY(-1px);
        }

        .new-form-submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .new-form-submit-btn i {
            transition: transform 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .new-form-submit-btn:hover i {
            transform: translateX(5px);
        }

        .new-form-submit-btn span {
            position: relative;
            z-index: 1;
        }

        .new-form-message {
            margin-top: 20px;
            padding: 18px 25px;
            border-radius: 12px;
            display: none;
            align-items: center;
            gap: 12px;
        }

        .new-form-message.show {
            display: flex;
            animation: new-message-slide-in 0.4s ease;
        }

        .new-form-message.success.show {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .new-form-message.error.show {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }

        .new-form-message i {
            font-size: 20px;
            flex-shrink: 0;
        }

        .new-form-message.success i {
            color: #28a745;
        }

        .new-form-message.error i {
            color: #dc3545;
        }

        @keyframes new-message-slide-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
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

        @keyframes new-toast-slide-in {
            from {
                transform: translateX(120%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes new-toast-slide-out {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(120%);
                opacity: 0;
            }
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

            @keyframes new-toast-slide-in {
                from {
                    transform: translateY(-150%);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            @keyframes new-toast-slide-out {
                from {
                    transform: translateY(0);
                    opacity: 1;
                }
                to {
                    transform: translateY(-150%);
                    opacity: 0;
                }
            }
        }

        /* Form Input Animations */
        @keyframes new-input-shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .new-form-input.error,
        .new-form-select.error {
            animation: new-input-shake 0.4s ease;
            border-color: #dc3545;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .new-form-input,
            .new-form-select,
            .new-form-textarea {
                padding: 14px 16px;
                font-size: 15px;
            }

            .new-form-submit-btn {
                width: 100%;
                justify-content: center;
                padding: 16px 30px;
                font-size: 15px;
                min-width: auto;
            }

            .new-form-label {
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

            .new-form-field-wrapper {
                margin-bottom: 8px;
            }
        }

        @media (max-width: 576px) {
            .new-form-input,
            .new-form-select,
            .new-form-textarea {
                padding: 12px 15px;
                font-size: 14px;
            }

            .new-contact-toggle-btn {
                padding: 8px 12px;
                font-size: 12px;
            }

            .new-contact-toggle-btn i {
                font-size: 14px;
            }
        }

        .new-placeholder-features {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .new-feature-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #666;
            font-size: 14px;
        }

        .new-feature-item i {
            color: var(--primary);
        }

        /* Booking Benefits */
        .new-booking-benefits {
            margin-top: 40px;
        }

        .new-benefit-item {
            text-align: center;
            padding: 20px;
            animation: new-benefit-fade-in 1s ease-out;
        }

        .new-benefit-icon {
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            transition: transform 0.3s ease;
        }

        .new-benefit-item:hover .new-benefit-icon {
            transform: scale(1.1) rotateY(180deg);
        }

        .new-benefit-icon i {
            color: white;
            font-size: 24px;
        }

        .new-benefit-item h5 {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .new-benefit-item p {
            color: #666;
            font-size: 14px;
        }

        /* Download Cards */
        .new-expo-card {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            animation: new-card-slide-up 1s ease-out;
        }

        .new-expo-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .new-expo-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(24, 190, 210, 0.1);
            transition: left 0.5s;
        }

        .new-expo-card:hover::before {
            left: 100%;
        }

        .new-card-icon {
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify: center;
            margin: 0 auto 20px;
            animation: new-card-icon-float 3s ease-in-out infinite;
        }

        .new-card-icon i {
            color: white;
            font-size: 24px;
        }

        .new-card-subtitle {
            color: var(--primary);
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .new-card-title {
            color: var(--secondary);
            font-size: 22px;
            font-weight: 700;
            margin: 10px 0;
        }

        .new-card-description {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .new-featured-card {
            border: 2px solid var(--primary);
        }

        .new-featured-badge {
            background: var(--primary);
            animation: new-badge-glow 2s ease-in-out infinite alternate;
        }

        /* Simulator List */
        .new-simulator-list {
            list-style: none;
            padding: 0;
        }

        .new-simulator-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            transition: all 0.3s ease;
        }

        .new-simulator-item:hover {
            background: #f8f9fa;
            padding-left: 10px;
        }

        .new-simulator-info {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .new-simulator-name {
            font-weight: 600;
            color: var(--secondary);
        }

        .new-simulator-type {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .new-mini-download-btn {
            padding: 8px 15px !important;
            font-size: 12px !important;
        }

        /* Download Buttons */
        .new-download-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .new-download-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(24, 190, 210, 0.3);
        }

        /* Keyframe Animations */
        @keyframes new-subtitle-glow {
            0% {
                text-shadow: 0 0 5px rgba(24, 190, 210, 0.5);
            }

            100% {
                text-shadow: 0 0 20px rgba(24, 190, 210, 0.8);
            }
        }

        @keyframes new-title-float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        @keyframes new-text-fade-in {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes new-button-pulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(24, 190, 210, 0.7);
            }

            50% {
                box-shadow: 0 0 0 10px rgba(24, 190, 210, 0);
            }
        }

        @keyframes new-image-float {

            0%,
            100% {
                transform: translateY(0) rotateY(0deg);
            }

            50% {
                transform: translateY(-10px) rotateY(2deg);
            }
        }

        @keyframes new-badge-slide-in {
            0% {
                transform: translateX(100px);
                opacity: 0;
            }

            100% {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes new-icon-spin {
            0% {
                transform: rotateY(0deg);
            }

            100% {
                transform: rotateY(360deg);
            }
        }

        @keyframes new-overlay-slide-up {
            0% {
                transform: translateY(50px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes new-date-glow {
            0% {
                text-shadow: 0 0 5px rgba(24, 190, 210, 0.5);
            }

            100% {
                text-shadow: 0 0 15px rgba(24, 190, 210, 1);
            }
        }

        @keyframes new-stars-twinkle {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-100px);
            }
        }

        @keyframes new-title-glow {
            0% {
                text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
            }

            100% {
                text-shadow: 0 0 30px rgba(255, 255, 255, 0.8);
            }
        }

        @keyframes new-form-slide-up {
            0% {
                transform: translateY(50px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes new-icon-bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes new-plane-fly {

            0%,
            100% {
                transform: translateX(0) rotateZ(0deg);
            }

            50% {
                transform: translateX(5px) rotateZ(5deg);
            }
        }


        @keyframes new-benefit-fade-in {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes new-card-slide-up {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes new-card-icon-float {

            0%,
            100% {
                transform: translateY(0) rotateZ(0deg);
            }

            50% {
                transform: translateY(-5px) rotateZ(5deg);
            }
        }

        @keyframes new-badge-glow {
            0% {
                box-shadow: 0 0 5px rgba(24, 190, 210, 0.5);
            }

            100% {
                box-shadow: 0 0 20px rgba(24, 190, 210, 0.8);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .new-form-wrapper {
                padding: 20px;
            }
            
            .new-placeholder-features {
                flex-direction: column;
                gap: 15px;
            }
            
            .new-simulator-item {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }
            
            .new-banner-overlay {
                left: 15px;
                bottom: 15px;
                padding: 15px;
            }
            
            .new-expo-date {
                font-size: 20px;
            }
            
            .new-image-overlay {
                top: 10px;
                right: 10px;
                padding: 8px 12px;
            }
            
            .new-tech-badge {
                font-size: 12px;
            }
        }

        @media (max-width: 576px) {
            .new-booking-benefits .row {
                flex-direction: column;
            }
            
            .new-benefit-item {
                margin-bottom: 20px;
            }
            
            .new-form-title {
                font-size: 24px;
            }
            
            .new-card-title {
                font-size: 18px;
            }
        }

        /* New Capabilities Section Styles */
        .new-capabilities-section {
            position: relative;
            overflow: hidden;
        }

        .new-section-header {
            position: relative;
        }

        .new-section-subtitle {
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            animation: new-subtitle-pulse 2s ease-in-out infinite;
        }

        .new-section-title {
            font-size: 42px;
            font-weight: 700;
            line-height: 1.2;
            margin: 15px 0;
            animation: new-title-glow-alt 3s ease-in-out infinite alternate;
        }

        .new-section-description {
            font-size: 16px;
            line-height: 1.6;
            max-width: 600px;
            margin: 0 auto;
        }

        .new-capability-card {
            background: white;
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            height: 100%;
            animation: new-card-float 4s ease-in-out infinite;
        }

        .new-capability-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(24, 190, 210, 0.2);
        }

        .new-capability-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(24, 190, 210, 0.1);
            transition: left 0.6s;
        }

        .new-capability-card:hover::before {
            left: 100%;
        }

        .new-capability-icon {
            width: 80px;
            height: 80px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            animation: new-icon-rotate 6s linear infinite;
        }

        .new-capability-icon i {
            color: white;
            font-size: 32px;
        }

        .new-capability-title {
            color: var(--secondary);
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .new-capability-description {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .new-feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .new-feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
            transition: transform 0.2s ease;
        }

        .new-feature-item:hover {
            transform: translateX(5px);
        }

        .new-check-icon {
            color: var(--primary);
            margin-right: 12px;
            font-size: 16px;
        }

        .new-feature-item span {
            color: var(--secondary);
            font-weight: 500;
        }

        .new-simulator-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }

        .new-simulator-type {
            display: flex;
            align-items: center;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .new-simulator-type:hover {
            background: var(--primary);
            transform: scale(1.05);
        }

        .new-simulator-type:hover .new-type-info h5,
        .new-simulator-type:hover .new-type-info p {
            color: white;
        }

        .new-type-icon {
            width: 15px;
            height: 15px;
            min-width:50px;
            min-height: 50px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .new-simulator-type:hover .new-type-icon {
            background: white;
            transform: scale(1.1);
        }

        .new-simulator-type:hover .new-type-icon i {
            color: var(--primary);
        }

        .new-type-icon i {
            color: white;
            font-size: 32px;
            line-height: 1;
            display: block;
        }

        /* Responsive icon sizing */
        @media (max-width: 768px) {
            .new-type-icon {
                width: 60px;
                height: 60px;
                min-width: 60px;
                min-height: 60px;
                margin-right: 12px;
            }

            .new-type-icon i {
                font-size: 26px;
            }
        }

        @media (max-width: 480px) {
            .new-type-icon {
                width: 55px;
                height: 55px;
                min-width: 55px;
                min-height: 55px;
                margin-right: 10px;
            }

            .new-type-icon i {
                font-size: 24px;
            }
        }

        .new-type-info h5 {
            color: var(--secondary);
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 5px 0;
            transition: color 0.3s ease;
        }

        .new-type-info p {
            color: #666;
            font-size: 14px;
            margin: 0;
            transition: color 0.3s ease;
        }

        .new-stats-container {
            background: var(--secondary);
            border-radius: 20px;
            padding: 50px 30px;
            margin-top: 50px;
        }

        .new-stat-item {
            padding: 20px;
            transition: transform 0.3s ease;
        }

        .new-stat-item:hover {
            transform: translateY(-5px);
        }

        .new-stat-number {
            font-size: 48px;
            font-weight: 700;
            color: white;
            margin-bottom: 10px;
            animation: new-number-count 2s ease-out;
        }

        .new-stat-label {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Enhanced Animations */
        @keyframes new-subtitle-pulse {

            0%,
            100% {
                opacity: 0.8;
            }

            50% {
                opacity: 1;
            }
        }

        @keyframes new-title-glow-alt {
            0% {
                text-shadow: 0 0 5px rgba(24, 190, 210, 0.3);
            }

            100% {
                text-shadow: 0 0 20px rgba(24, 190, 210, 0.6);
            }
        }

        @keyframes new-card-float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-5px);
            }
        }

        @keyframes new-icon-rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes new-number-count {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Enhanced Hover Effects */
        .new-floating-image:hover {
            transform: scale(1.05) rotateY(5deg);
            filter: brightness(1.1);
        }

        .new-tech-badge:hover {
            transform: scale(1.1);
            background: var(--primary);
        }

        .new-banner-image:hover {
            transform: scale(1.02);
            filter: brightness(1.05);
        }

        .new-expo-info:hover h3 {
            color: var(--primary);
            transform: scale(1.05);
        }

        /* Additional Responsive Design for New Section */
        @media (max-width: 992px) {
            .new-section-title {
                font-size: 36px;
            }

            .new-capability-card {
                margin-bottom: 30px;
            }
        }

        @media (max-width: 768px) {
            .new-section-title {
                font-size: 32px;
            }

            .new-simulator-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .new-capability-card {
                padding: 30px 20px;
                margin-bottom: 30px;
            }

            .new-stats-container {
                padding: 40px 20px;
            }

            .new-stat-number {
                font-size: 36px;
            }
        }

        @media (max-width: 480px) {
            .new-section-title {
                font-size: 28px;
            }

            .new-capability-title {
                font-size: 20px;
            }

            .new-stat-number {
                font-size: 32px;
            }
        }

        /* Dubai Air Show 2025 Showcase Section */
        .new-dubai-showcase-section {
            color: white;
            position: relative;
            overflow: hidden;
        }

        .new-dubai-showcase-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(24, 190, 210, 0.1), transparent);
            animation: new-showcase-shimmer 8s infinite;
        }

        @keyframes new-showcase-shimmer {
            0% {
                left: -100%;
            }

            50% {
                left: 100%;
            }

            100% {
                left: 100%;
            }
        }

        .new-showcase-subtitle {
            color: var(--primary);
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: new-fade-in-up 1s ease-out;
        }

        .new-showcase-subtitle i {
            animation: new-plane-fly 3s ease-in-out infinite;
        }

        @keyframes new-plane-fly {

            0%,
            100% {
                transform: translateX(0) rotate(0deg);
            }

            25% {
                transform: translateX(5px) rotate(5deg);
            }

            75% {
                transform: translateX(-5px) rotate(-5deg);
            }
        }

        .new-showcase-title {
            font-size: 42px;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 20px;
            animation: new-fade-in-up 1s ease-out 0.2s both;
        }

        .new-showcase-description {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 30px;
            opacity: 0.9;
            animation: new-fade-in-up 1s ease-out 0.4s both;
        }

        @keyframes new-fade-in-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .new-showcase-features {
            display: flex;
            flex-direction: column;
            gap: 15px;
            animation: new-fade-in-up 1s ease-out 0.6s both;
        }

        .new-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
            opacity: 0;
            animation: new-feature-slide-in 0.6s ease-out forwards;
        }

        .new-feature-item:nth-child(1) {
            animation-delay: 0.8s;
        }

        .new-feature-item:nth-child(2) {
            animation-delay: 1.0s;
        }

        .new-feature-item:nth-child(3) {
            animation-delay: 1.2s;
        }

        .new-feature-item:nth-child(4) {
            animation-delay: 1.4s;
        }

        .new-feature-item i {
            color: var(--primary);
            font-size: 18px;
            transition: all 0.3s ease;
        }

        .new-feature-item:hover i {
            transform: scale(1.2) rotate(360deg);
            color: #20d4e8;
        }

        @keyframes new-feature-slide-in {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .new-delivered-products {
            background: rgba(255, 255, 255, 0.1);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            animation: new-fade-in-scale 1s ease-out 0.8s both;
            border: 1px solid rgba(24, 190, 210, 0.2);
            transition: all 0.3s ease;
        }

        .new-delivered-products:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(24, 190, 210, 0.4);
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(24, 190, 210, 0.2);
        }

        .new-products-title {
            color: var(--primary);
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            text-align: center;
            animation: new-title-glow 2s ease-in-out infinite alternate;
        }

        @keyframes new-fade-in-scale {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes new-title-glow {
            from {
                text-shadow: 0 0 5px rgba(24, 190, 210, 0.5);
            }

            to {
                text-shadow: 0 0 20px rgba(24, 190, 210, 0.8), 0 0 30px rgba(24, 190, 210, 0.6);
            }
        }

        .new-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .new-product-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.4s ease;
            border: 1px solid rgba(24, 190, 210, 0.2);
            opacity: 0;
            animation: new-card-slide-up 0.6s ease-out forwards;
            position: relative;
            overflow: hidden;
        }

        .new-product-card:nth-child(1) {
            animation-delay: 1.0s;
        }

        .new-product-card:nth-child(2) {
            animation-delay: 1.1s;
        }

        .new-product-card:nth-child(3) {
            animation-delay: 1.2s;
        }

        .new-product-card:nth-child(4) {
            animation-delay: 1.3s;
        }

        .new-product-card:nth-child(5) {
            animation-delay: 1.4s;
        }

        .new-product-card:nth-child(6) {
            animation-delay: 1.5s;
        }

        .new-product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(24, 190, 210, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .new-product-card:hover {
            background: rgba(24, 190, 210, 0.2);
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 12px 30px rgba(24, 190, 210, 0.4);
            border-color: rgba(24, 190, 210, 0.6);
        }

        .new-product-card:hover::before {
            left: 100%;
        }

        .new-product-icon {
            background: var(--primary);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
            transition: all 0.4s ease;
            position: relative;
            z-index: 2;
        }

        .new-product-card:hover .new-product-icon {
            transform: rotate(360deg) scale(1.1);
            background: #20d4e8;
            box-shadow: 0 0 20px rgba(24, 190, 210, 0.6);
        }

        @keyframes new-card-slide-up {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .new-product-info h5 {
            color: white;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .new-product-info p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            margin: 0;
        }

        @media (max-width: 768px) {
            .new-showcase-title {
                font-size: 32px;
            }

            .new-products-grid {
                grid-template-columns: 1fr;
            }

            .new-delivered-products {
                padding: 20px;
            }

            .new-showcase-features {
                margin-bottom: 30px;
            }

            .new-feature-item {
                font-size: 15px;
            }

            .new-product-card {
                padding: 15px;
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .new-product-icon {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
        }

        @media (max-width: 576px) {
            .new-showcase-title {
                font-size: 28px;
                line-height: 1.3;
            }

            .new-showcase-subtitle {
                font-size: 14px;
            }

            .new-showcase-description {
                font-size: 16px;
            }

            .new-products-title {
                font-size: 20px;
            }

            .new-delivered-products {
                padding: 15px;
                margin-top: 30px;
            }

            .new-product-card {
                padding: 12px;
            }

            .new-product-info h5 {
                font-size: 14px;
            }

            .new-product-info p {
                font-size: 12px;
            }
        }

        /* Enhanced Mobile Navigation and Touch Targets */
        @media (max-width: 768px) {
            .new-book-flight-btn {
                padding: 15px 25px;
                font-size: 16px;
                min-height: 48px;
                /* Minimum touch target size */
            }

            .new-capability-card {
                padding: 25px 15px;
            }

            .new-capability-title {
                font-size: 18px;
            }

            .new-capability-description {
                font-size: 14px;
                line-height: 1.5;
            }

            .new-simulator-type {
                padding: 15px;
            }

            .new-type-info h5 {
                font-size: 16px;
            }

            .new-type-info p {
                font-size: 13px;
            }

            .new-type-info small {
                font-size: 11px;
                line-height: 1.4;
            }
        }

        /* Ultra-small screens (phones in portrait) */
        @media (max-width: 480px) {
            .new-showcase-title {
                font-size: 24px;
            }

            .new-showcase-description {
                font-size: 15px;
            }

            .new-feature-item {
                font-size: 14px;
            }

            .new-products-title {
                font-size: 18px;
            }

            .new-delivered-products {
                padding: 12px;
            }
        }

        /* Success Icon Animation */
        .new-success-icon-container {
            margin: 30px 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .new-success-checkmark {
            position: relative;
            width: 120px;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .new-success-circle {
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #16a8b8);
            animation: newSuccessPulse 2s ease-in-out infinite;
            box-shadow: 0 0 30px rgba(24, 190, 210, 0.5);
        }

        @keyframes newSuccessPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.1);
                opacity: 0.8;
            }
        }

        .new-check-icon {
            position: relative;
            z-index: 2;
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: newCheckBounce 0.8s ease-out;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .new-check-icon i {
            font-size: 40px;
            color: var(--primary);
            animation: newCheckDraw 0.6s ease-out 0.3s both;
        }

        @keyframes newCheckBounce {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes newCheckDraw {
            0% {
                transform: scale(0) rotate(-45deg);
                opacity: 0;
            }
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        /* Thank You Message */
        .new-thank-you-message {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            border: 2px solid rgba(24, 190, 210, 0.3);
            backdrop-filter: blur(10px);
        }

        .new-thank-you-main-text {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.2rem;
            line-height: 1.8;
            margin: 0;
            text-align: center;
        }

        .new-thank-you-main-text strong {
            color: var(--primary);
            font-weight: 700;
        }

        /* Event Highlights */
        .new-event-highlights {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .new-highlight-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 25px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            transition: all 0.4s ease;
            border: 2px solid transparent;
            backdrop-filter: blur(10px);
        }

        .new-highlight-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(24, 190, 210, 0.3);
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.15);
        }

        .new-highlight-icon {
            width: 60px;
            height: 60px;
            min-width: 60px;
            background: linear-gradient(135deg, var(--primary), #16a8b8);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            box-shadow: 0 5px 15px rgba(24, 190, 210, 0.3);
            transition: all 0.3s ease;
        }

        .new-highlight-item:hover .new-highlight-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 20px rgba(24, 190, 210, 0.4);
        }

        .new-highlight-content h4 {
            color: #ffffff;
            font-size: 1.1rem;
            font-weight: 700;
            margin: 0 0 8px 0;
        }

        .new-highlight-content p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            margin: 0;
            line-height: 1.5;
        }

        /* Future Contact Section */
        .new-future-contact-section {
            max-width: 700px;
            margin: 50px auto 30px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            text-align: center;
            border: 2px solid rgba(24, 190, 210, 0.3);
            backdrop-filter: blur(10px);
        }

        .new-future-contact-title {
            color: #ffffff;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .new-future-contact-text {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .new-contact-us-btn {
            display: inline-flex;
            align-items: center;
            gap: 15px;
            background: var(--primary);
            color: white;
            padding: 18px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(24, 190, 210, 0.3);
        }

        .new-contact-us-btn:hover {
            background: #ffffff;
            color: var(--secondary);
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.3);
        }

        .new-contact-us-btn .new-btn-icon-center {
            transition: transform 0.3s ease;
        }

        .new-contact-us-btn:hover .new-btn-icon-center {
            transform: translateX(5px);
        }

        /* Responsive Styles for Thank You Section */
        @media (max-width: 768px) {
            .new-success-checkmark {
                width: 100px;
                height: 100px;
            }

            .new-success-circle {
                width: 100px;
                height: 100px;
            }

            .new-check-icon {
                width: 70px;
                height: 70px;
            }

            .new-check-icon i {
                font-size: 35px;
            }

            .new-thank-you-message {
                padding: 20px;
                margin: 30px 15px;
            }

            .new-thank-you-main-text {
                font-size: 1rem;
            }

            .new-event-highlights {
                grid-template-columns: 1fr;
                gap: 20px;
                margin: 30px 15px;
            }

            .new-highlight-item {
                padding: 20px;
            }

            .new-highlight-icon {
                width: 50px;
                height: 50px;
                min-width: 50px;
                font-size: 20px;
            }

            .new-highlight-content h4 {
                font-size: 1rem;
            }

            .new-highlight-content p {
                font-size: 0.9rem;
            }

            .new-future-contact-section {
                padding: 30px 20px;
                margin: 40px 15px 20px;
            }

            .new-future-contact-title {
                font-size: 1.5rem;
            }

            .new-future-contact-text {
                font-size: 1rem;
            }

            .new-contact-us-btn {
                padding: 15px 30px;
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .new-success-checkmark {
                width: 90px;
                height: 90px;
            }

            .new-success-circle {
                width: 90px;
                height: 90px;
            }

            .new-check-icon {
                width: 60px;
                height: 60px;
            }

            .new-check-icon i {
                font-size: 30px;
            }

            .new-thank-you-message {
                padding: 15px;
                margin: 25px 10px;
            }

            .new-thank-you-main-text {
                font-size: 0.95rem;
            }

            .new-event-highlights {
                gap: 15px;
                margin: 25px 10px;
            }

            .new-highlight-item {
                flex-direction: column;
                text-align: center;
                padding: 20px 15px;
            }

            .new-future-contact-section {
                padding: 25px 15px;
                margin: 30px 10px 15px;
            }

            .new-future-contact-title {
                font-size: 1.3rem;
            }

            .new-future-contact-text {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 480px) {
            .new-success-checkmark {
                width: 80px;
                height: 80px;
            }

            .new-success-circle {
                width: 80px;
                height: 80px;
            }

            .new-check-icon {
                width: 55px;
                height: 55px;
            }

            .new-check-icon i {
                font-size: 28px;
            }

            .new-thank-you-message {
                padding: 15px;
                margin: 20px 5px;
            }

            .new-thank-you-main-text {
                font-size: 0.9rem;
            }

            .new-highlight-icon {
                width: 45px;
                height: 45px;
                min-width: 45px;
                font-size: 18px;
            }

            .new-highlight-content h4 {
                font-size: 0.95rem;
            }

            .new-highlight-content p {
                font-size: 0.85rem;
            }

            .new-future-contact-section {
                padding: 20px 15px;
                margin: 25px 5px 10px;
            }

            .new-future-contact-title {
                font-size: 1.2rem;
            }

            .new-future-contact-text {
                font-size: 0.95rem;
            }

            .new-contact-us-btn {
                padding: 14px 25px;
                font-size: 0.95rem;
            }
        }
    </style>
EOT;
include '../../includes/header.php';
?>

    <!-- GT About Section Start -->
    <section class="gt-about-section-2 section-bg-2 fix">
      <div class="gt-about-shape">
        <img src="../../assets/img/home-2/about/about-shape.png" alt="img" />
      </div>
      <div class="gt-bg-shape">
        <img src="../../assets/img/home-2/about/bg-shape.png" alt="img" />
      </div>
      <section class="gt-xriders-section section-padding fix">
        <div class="gt-line-shape">
          <div class="section-animation-shape1-1 animation-infinite-test gt-line-shape-animation animation-infinite"
            style="background-image: url('assets/img/home-3/event/line.png')"></div>
        </div>
        <div class="container">
          <div class="row">
            <div class="col-xl-6 col-lg-12 wow fadeInUp" data-wow-delay=".3s">
              <div class="gt-about-content">
                <div class="gt-section-title mb-0">
                                    <h6 class="wow fadeInUp new-event-subtitle" style="color: #18bed2;">Dubai Air Show
                                        2025 | Nov 17-21</h6>
                                    <h2 class="wow splt-txt new-event-title" style="color: aliceblue;" data-splitting>
                                        EXPERIENCE REAL FLIGHT TRAINING</h2>
            <br>

                </div>
                                <p class="gt-about-text wow fadeInUp new-event-description" data-wow-delay=".5s"
                                    style="color: aliceblue;">
                                    Visit FSDC at Stall 1620 and experience our Super Mushshak MFI-17 simulator with
                                    Mixed Reality technology. Book your test flight and discover professional flight
                                    training solutions.
                </p>
<br>
                <div class="gt-about-button wow fadeInUp new-cta-button" data-wow-delay=".3s">
                  <a href="#new-booking-section" class="gt-theme-btn style-2 new-book-flight-btn">
                    <span class="gt-icon-btn new-btn-icon"><i class="icon-icon-1"></i></span>
                    <span class="gt-text-btn">
                      <span class="gt-text-2 new-btn-text">
                        Book your Test Flight now</span>
                    </span>
                  </a>
                </div>
              </div>
            </div>
            <div class="col-xl-6 col-lg-12 wow fadeInUp" data-wow-delay=".7s">
              <div class="gt-xriders-item new-simulator-showcase">
                <div class="gt-xriders-image new-showcase-image">
                                    <img src="../../assets/img/events/smk2.webp"
                                        alt="FSDC Flight Simulator at Dubai Expo 2025" class="new-floating-image" />
                  <div class="new-image-overlay">
                    <div class="new-tech-badge">
                      <i class="fas fa-vr-cardboard new-vr-icon"></i>
                      <span>VR/XR Technology</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </section>

        <!-- GT Service-details Section Start -->
        <section class="gt-service-details-section " style="background-color: #f2f2f2;">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="new-booking-header text-center mb-5">
                        <h2 class="new-booking-title wow splt-txt" data-splitting style="color: #000000;">AeroMix -
                            MultiCrew Super Mushshak <br> Designed to Deliver Realism</h2>
                        </div>
                    </div>
                </div>
            <div class="container">
                <div class="gt-service-details-wrapper">
                    <div class="row g-4">
                        <div class="col-lg-12 col-12">
                            <div class="gt-service-details-item">
                                <div class="gt-service-details-image new-experience-banner">
                                    <img src="../../assets/img/events/FEEL TRUE FLIGHT.webp"
                                        alt="Experience True Flight at Dubai Expo 2025" class="new-banner-image" />
                                    <div class="new-banner-overlay no-display-mobile">
                                        <div class="new-expo-info">
                                            <h3 class="new-expo-date">Nov 17-21, 2025</h3>
                                            <p class="new-expo-location">Stall 1620 | Dubai Air Show</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <style>
        .no-display-mobile {
                display: block;
                /* default on desktop */
        }

        @media (max-width: 768px) {
        .no-display-mobile {
            display: none !important;
        }
        }
        </style>
        <!-- New Booking Section Start -->
        <section id="new-booking-section" class="new-booking-section section-padding" style="background: #081a2b;" >
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="new-booking-header text-center mb-5">
                            <h6 class="new-booking-subtitle wow fadeInUp" style="color: #ffffff; opacity: 0.8;">
                                Event Successfully Completed
                            </h6>
                            
                            <!-- Success Icon Animation -->
                            <div class="new-success-icon-container wow fadeInUp" data-wow-delay=".2s">
                                <div class="new-success-checkmark">
                                    <div class="new-check-icon">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="new-success-circle"></div>
                                </div>
                            </div>

                            <h2 class="new-booking-title wow splt-txt" data-splitting style="color: #ffffff;">
                                THANK YOU FOR JOINING US!
                            </h2>
                            <p class="new-booking-description wow fadeInUp" data-wow-delay=".3s"
                                style="color: #ffffff; opacity: 0.9;">
                                We are incredibly grateful to everyone who visited us at <strong>Stall 1620</strong> during the 
                                <strong>Dubai Air Show 2025</strong> (Nov 17-22, 2025). Your enthusiasm and interest in our 
                                cutting-edge flight simulation technology made this event a tremendous success.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Event Highlights -->
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-md-12">
                        <div class="new-event-highlights wow fadeInUp" data-wow-delay=".5s">
                            <div class="new-highlight-item">
                                <div class="new-highlight-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="new-highlight-content">
                                    <h4 style="color: #ffffff;">Hundreds of Visitors</h4>
                                    <p style="color: rgba(255, 255, 255, 0.8);">Thank you for experiencing our simulators</p>
                                </div>
                            </div>
                            <div class="new-highlight-item">
                                <div class="new-highlight-icon">
                                    <i class="fas fa-plane"></i>
                                </div>
                                <div class="new-highlight-content">
                                    <h4 style="color: #ffffff;">Test Flights Completed</h4>
                                    <p style="color: rgba(255, 255, 255, 0.8);">Many successful simulator sessions conducted</p>
                                </div>
                            </div>
                            <div class="new-highlight-item">
                                <div class="new-highlight-icon">
                                    <i class="fas fa-handshake"></i>
                                </div>
                                <div class="new-highlight-content">
                                    <h4 style="color: #ffffff;">New Partnerships</h4>
                                    <p style="color: rgba(255, 255, 255, 0.8);">Exciting opportunities for future collaborations</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Thank You Message -->
                <div class="row justify-content-center">
                    <div class="col-lg-10 col-md-12">
                        <div class="new-thank-you-message wow fadeInUp" data-wow-delay=".4s">
                            <p class="new-thank-you-main-text">
                                Your participation and feedback inspire us to continue pushing the boundaries of flight simulation technology. 
                                We look forward to serving you with the most advanced training solutions in aviation.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Contact for Future Events -->
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-md-10">
                        <div class="new-future-contact-section wow fadeInUp" data-wow-delay=".7s">
                            <h3 class="new-future-contact-title" style="color: #ffffff;">Interested in Our Simulators?</h3>
                            <p class="new-future-contact-text" style="color: rgba(255, 255, 255, 0.9);">
                                Contact us to learn more about our flight simulation solutions and upcoming events.
                            </p>
                            <a href="../../contact/" class="new-contact-us-btn">
                                <span class="new-btn-text-center">Contact Us</span>
                                <span class="new-btn-icon-center">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- New FSDC Capabilities Section Start -->
        <section class="new-capabilities-section section-padding" style="background: #ffffff;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="new-section-header mb-5">
                        <h6 class="new-section-subtitle wow fadeInUp" style="color: #18bed2;">PROFESSIONAL TRAINING
                            SOLUTIONS</h6>
                        <h2 class="new-section-title wow splt-txt" data-splitting style="color: #081a2b;">FLIGHT
                            SIMULATOR AT DUBAI AIR SHOW</h2>
                            <p class="new-section-description wow fadeInUp" data-wow-delay=".3s" style="color: #666;">
                            FSDC delivers professional flight training equipment trusted by aviation experts worldwide.
                            Experience our simulator at Stall 1620.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-lg-6 col-md-12">
                        <div class="new-capability-card wow fadeInLeft" data-wow-delay=".3s">
                            <div class="new-capability-icon">
                                <i class="fas fa-rocket new-innovation-icon"></i>
                            </div>
                            <div class="new-capability-content">
                            <h3 class="new-capability-title">Super Mushshak MFI-17 Simulator</h3>
                                <p class="new-capability-description">
                                <strong>REAL GEAR. REAL TRAINING.</strong> Mixed Reality motion simulator with Varjo
                                XR-4 technology for professional pilot training.
                                </p>
                                <ul class="new-feature-list">
                                    <li class="new-feature-item">
                                        <i class="fas fa-check-circle new-check-icon"></i>
                                        <span>6 DOF Motion System with Force Feedback</span>
                                    </li>
                                    <li class="new-feature-item">
                                        <i class="fas fa-check-circle new-check-icon"></i>
                                        <span>Full-Scale Cockpit with Original Components</span>
                                    </li>
                                    <li class="new-feature-item">
                                        <i class="fas fa-check-circle new-check-icon"></i>
                                        <span>EASA CS-FSTD Standards (FNPT/FTD Qualified)</span>
                                    </li>
                                    <li class="new-feature-item">
                                        <i class="fas fa-check-circle new-check-icon"></i>
                                        <span>Multi-Screen Instructor Operating Station</span>
                                    </li>
                                    <li class="new-feature-item">
                                        <i class="fas fa-check-circle new-check-icon"></i>
                                        <span>Fine-tuned by Aircraft OEM Chief Test Pilot</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 col-md-12">
                        <div class="new-capability-card wow fadeInRight" data-wow-delay=".5s">
                            <div class="new-capability-icon">
                                <i class="fas fa-cogs new-engineering-icon"></i>
                            </div>
                            <div class="new-capability-content">
                            <h3 class="new-capability-title">Professional Training Solutions</h3>
                                <p class="new-capability-description">
                                <strong>COMPREHENSIVE SIMULATOR RANGE.</strong> From cost-effective training systems to
                                full-motion simulators for professional pilots.
                                </p>
                                <div class="new-simulator-grid">
                                    <div class="new-simulator-type">
                                        <div class="new-type-icon">
                                            <i class="fas fa-plane new-fixed-wing-icon"></i>
                                        </div>
                                        <div class="new-type-info">
                                            <h5>AeroSim Pro Series</h5>
                                            <p>Cost-Effective • Compact • Immersive</p>
                                        <small>Realistic control loading for VFR/IFR training.</small>
                                        </div>
                                    </div>
                                    <div class="new-simulator-type">
                                        <div class="new-type-icon">
                                            <i class="fas fa-helicopter new-rotary-icon"></i>
                                        </div>
                                        <div class="new-type-info">
                                            <h5>AeroMix Multi Crew</h5>
                                            <p>Versatile • Immersive • Motion-Enabled</p>
                                        <small>Switch between fixed and rotary-wing modes.</small>
                                        </div>
                                    </div>
                                    <div class="new-simulator-type">
                                        <div class="new-type-icon">
                                            <i class="fas fa-vr-cardboard new-vr-tech-icon"></i>
                                        </div>
                                        <div class="new-type-info">
                                            <h5>AeroXR Technology</h5>
                                            <p>Ultra-realistic • Immersive • XR</p>
                                        <small>Varjo XR headsets with photorealistic visuals.</small>
                                        </div>
                                    </div>
                                    <div class="new-simulator-type">
                                        <div class="new-type-icon">
                                            <i class="fas fa-infinity new-hybrid-icon"></i>
                                        </div>
                                        <div class="new-type-info">
                                            <h5>AeroFusion Hybrid</h5>
                                            <p>Full-Motion • Type-Specific • Enclosed</p>
                                        <small>EASA CS-FSTD qualified full-motion simulator.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="new-stats-container wow fadeInUp" data-wow-delay=".7s">
                            <div class="row text-center">
                                <div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="new-stat-item">
                                        <div class="new-stat-number">300+</div>
                                        <div class="new-stat-label">Hours Trained</div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="new-stat-item">
                                        <div class="new-stat-number">10+</div>
                                        <div class="new-stat-label">Years of Expertise </div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="new-stat-item">
                                        <div class="new-stat-number">20+</div>
                                        <div class="new-stat-label">Expert Consultants</div>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6">
                                    <div class="new-stat-item">
                                        <div class="new-stat-number">3000+</div>
                                        <div class="new-stat-label">CO2 (kg) Emissions Saved</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dubai Air Show 2025 Showcase Section Start -->
        <section class="new-dubai-showcase-section section-padding" style="background: #081a2b;">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="new-showcase-content">
                            <h6 class="new-showcase-subtitle">
                                <i class="fas fa-plane-departure"></i>
                                DUBAI AIR SHOW 2025
                            </h6>
                        <h2 class="new-showcase-title" style="color: #f0f9ff;">
                            VISIT US AT<br>
                            <span class="text-primary">STALL 1620</span>
                            </h2>
                            <p class="new-showcase-description">
                            Experience our flight simulator at Dubai Air Show 2025. Live demonstrations and expert
                            consultations available.
                            </p>
                            <div class="new-showcase-features">
                                <div class="new-feature-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span style="color: #f0f9ff;">Live Simulator Demonstrations</span>
                                </div>
                                <div class="new-feature-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span style="color: #f0f9ff;">Meet Our Expert Engineers</span>
                                </div>
                                <div class="new-feature-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span style="color: #f0f9ff;">Exclusive Product Previews</span>
                                </div>
                                <div class="new-feature-item">
                                    <i class="fas fa-check-circle"></i>
                                    <span style="color: #f0f9ff;">Partnership Opportunities</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="new-delivered-products">
                            <h3 class="new-products-title">DELIVERED PRODUCTS & CAPABILITIES</h3>
                            <div class="new-products-grid">
                                <div class="new-product-card">
                                    <div class="new-product-icon">
                                        <i class="fas fa-plane"></i>
                                    </div>
                                    <div class="new-product-info">
                                        <h5>Mushshak MFI-17</h5>
                                        <p>Basic Training Aircraft Simulator</p>
                                    </div>
                                </div>
                                <div class="new-product-card">
                                    <div class="new-product-icon">
                                        <i class="fas fa-helicopter"></i>
                                    </div>
                                    <div class="new-product-info">
                                        <h5>MI-17 Helicopter</h5>
                                        <p>Multi-Purpose Helicopter Simulator</p>
                                    </div>
                                </div>
                                <div class="new-product-card">
                                    <div class="new-product-icon">
                                        <i class="fas fa-helicopter"></i>
                                    </div>
                                    <div class="new-product-info">
                                        <h5>Enstrom 280FX</h5>
                                        <p>Light Helicopter Training Simulator</p>
                                    </div>
                                </div>
                                <div class="new-product-card">
                                    <div class="new-product-icon">
                                        <i class="fas fa-helicopter"></i>
                                    </div>
                                    <div class="new-product-info">
                                        <h5>AS350/H125</h5>
                                        <p>Advanced Helicopter Simulator</p>
                                    </div>
                                </div>
                                <div class="new-product-card">
                                    <div class="new-product-icon">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                    <div class="new-product-info">
                                        <h5>Control Loading Systems</h5>
                                        <p>Realistic Force Feedback Technology</p>
                                    </div>
                                </div>
                                <div class="new-product-card">
                                    <div class="new-product-icon">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <div class="new-product-info">
                                        <h5>VARJO Visual Systems</h5>
                                        <p>Ultra-High Fidelity XR Technology</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    <!-- GT Pricing Section Start -->
    <section class="gt-pricing-section-4 fix section-padding section-bg">
      <div class="horse-shape">
        <img src="../../assets/img/home-4/shape/right-shape.png" alt="img">
      </div>
      <div class="container">
        <div class="gt-section-title-area">
          <div class="gt-section-title text-center">

            <h2 class="wow splt-txt new-downloads-title" data-splitting>
              Downloads and Brochures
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
                    Mushshak MFI‑17
                                <a href="assets/pdf/Mushshak-Brochure.pdf" target="_blank" class="gt-theme-btn">
                      <span class="gt-text-btn">
                        <span class="gt-text-2"><i class="icon-icon-1"></i> DOWNLOAD NOW</span>
                      </span>
                    </a>
                  </li>
                  <li>
                    <i class="icon-icon-3"></i>
                    Mi‑17
                    <a href="assets/pdf/Mi-17-Brochure.pdf" target="_blank" class="gt-theme-btn">
                      <span class="gt-text-btn">
                        <span class="gt-text-2"><i class="icon-icon-1"></i> DOWNLOAD NOW</span>
                      </span>
                    </a>
                  </li>
                  <li>
                    <i class="icon-icon-3"></i>
                    AS‑350 / H125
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
<?php
$extraScripts = <<<EOT
    <!-- Booking Form JavaScript -->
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

        document.addEventListener('DOMContentLoaded', function() {
            // Contact Toggle Functionality
            const contactToggleBtns = document.querySelectorAll('.new-contact-toggle-btn');
            const emailInput = document.getElementById('new-contact-input');
            const phoneInput = document.getElementById('new-contact-phone');
            
            contactToggleBtns.forEach(btn => {
                btn.addEventListener('click', function() {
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
            
            // Form Submission
            const form = document.getElementById('new-booking-form');
            const resultDiv = document.getElementById('new-form-result');
            
            if (form) {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    
                    // Get button and disable it
                    const submitBtn = form.querySelector('.new-form-submit-btn');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span>Sending...</span> <i class="fas fa-spinner fa-spin"></i>';
                    
                    // Reset result message
                    resultDiv.className = 'new-form-message';
                    resultDiv.style.display = 'none';
                    
                    // Collect form data
                    const formData = new FormData(form);
                    
                    // Add contact info based on active toggle
                    const activeContactType = document.querySelector('.new-contact-toggle-btn.active').dataset.type;
                    if (activeContactType === 'email') {
                        formData.append('contact', emailInput.value);
                    } else {
                        formData.append('contact', phoneInput.value);
                    }
                    
                    try {
                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData
                        });
                        
                        const data = await response.json();
                        
                        if (response.ok && data.success) {
                            resultDiv.className = 'new-form-message success show';
                            resultDiv.innerHTML = '<i class="fas fa-check-circle"></i> Thank you! Your booking request has been submitted successfully. We will contact you shortly.';
                            
                            // Show success toast notification
                            showToast('success', 'Booking Submitted!', 'Your test flight booking request has been sent successfully. We will contact you shortly to confirm your slot.');
                            
                            form.reset();
                            
                            // Reset contact toggle to email
                            contactToggleBtns[0].click();
                            
                            // Scroll to result
                            setTimeout(() => {
                                resultDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                            }, 100);
                        } else {
                            throw new Error(data.message || 'Submission failed');
                        }
                    } catch (error) {
                        resultDiv.className = 'new-form-message error show';
                        resultDiv.innerHTML = '<i class="fas fa-exclamation-circle"></i> Sorry, there was an error submitting your booking. Please try again or contact us directly.';
                        
                        // Show error toast notification
                        showToast('error', 'Submission Failed', 'Sorry, there was an error submitting your booking. Please try again or contact us directly at info@fsdcpak.com');
                    } finally {
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalText.replace('fa-spinner fa-spin', 'icon-icon-1');
                    }
                });
                
                // Add input validation feedback
                const inputs = form.querySelectorAll('.new-form-input, .new-form-select');
                inputs.forEach(input => {
                    input.addEventListener('blur', function() {
                        if (this.hasAttribute('required') && !this.value) {
                            this.classList.add('error');
                        } else {
                            this.classList.remove('error');
                        }
                    });
                    
                    input.addEventListener('input', function() {
                        this.classList.remove('error');
                    });
                });
            }
        });
    </script>
EOT;
include '../../includes/footer.php';
?>
```