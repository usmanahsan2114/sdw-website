<?php
$basePath = '../';
$pageTitle = 'Our Journey | FSDC Aerosolutions - Flight Simulator Excellence Since 2019';
$extraHead = <<<EOT
    <meta name="description" content="Discover FSDC Aerosolutions journey from 2019 to today. Explore our milestones in flight simulator development and aviation training excellence." />
    <style>
        :root {
            --primary: #18bed2;
            --secondary: #081a2b;
            --accent: #e63946;
            --gold: #f4a261;
            --light-bg: #f8fafc;
        }

        /* ===== HERO SECTION ===== */
        .journey-hero {
            min-height: 70vh;
            background: linear-gradient(135deg, var(--secondary) 0%, #0a2540 50%, #0d3055 100%);
            padding: 140px 0 100px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
        }

        .journey-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(24,190,210,0.1) 0%, transparent 40%),
                radial-gradient(circle at 80% 20%, rgba(230,57,70,0.08) 0%, transparent 40%);
            animation: heroGlow 8s ease-in-out infinite alternate;
        }

        @keyframes heroGlow {
            0% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .hero-year-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, rgba(24,190,210,0.2), rgba(24,190,210,0.05));
            border: 1px solid rgba(24,190,210,0.3);
            padding: 12px 28px;
            border-radius: 50px;
            margin-bottom: 28px;
            animation: badgePulse 3s ease-in-out infinite;
        }

        @keyframes badgePulse {
            0%, 100% { box-shadow: 0 0 20px rgba(24,190,210,0.2); }
            50% { box-shadow: 0 0 40px rgba(24,190,210,0.4); }
        }

        .hero-year-badge span {
            color: var(--primary);
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 2px;
        }

        .hero-title {
            color: #fff;
            font-size: clamp(36px, 6vw, 72px);
            font-weight: 800;
            margin-bottom: 24px;
            line-height: 1.1;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, var(--primary), #20e4f8, var(--primary));
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 4s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .hero-subtitle {
            color: rgba(255,255,255,0.85);
            font-size: 18px;
            max-width: 650px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* ===== PROGRESS BAR ===== */
        .progress-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(255,255,255,0.1);
            z-index: 1000;
        }

        .progress-bar {
            height: 100%;
            background: var(--primary);
            width: 0%;
            box-shadow: 0 0 10px var(--primary);
        }

        /* ===== STICKY NAV ===== */
        .sticky-year-nav {
            position: fixed;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 15px;
            background: rgba(255, 255, 255, 0.9);
            padding: 15px 10px;
            border-radius: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
        }

        .nav-year-dot {
            width: 10px;
            height: 10px;
            background: #cbd5e1;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .nav-year-dot::before {
            content: attr(data-year);
            position: absolute;
            right: 25px;
            top: 50%;
            transform: translateY(-50%) translateX(10px);
            font-size: 12px;
            font-weight: 700;
            color: var(--secondary);
            opacity: 0;
            transition: all 0.3s ease;
            pointer-events: none;
            background: #fff;
            padding: 4px 8px;
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            white-space: nowrap;
        }

        .nav-year-dot:hover::before,
        .nav-year-dot.active::before {
            opacity: 1;
            transform: translateY(-50%) translateX(0);
        }

        .nav-year-dot:hover {
            background: var(--primary);
            transform: scale(1.2);
        }

        .nav-year-dot.active {
            background: var(--primary);
            height: 30px;
            border-radius: 10px;
        }

        /* ===== TIMELINE SECTION ===== */
        .timeline-section {
            padding: 100px 0 120px;
            background: linear-gradient(180deg, var(--light-bg) 0%, #fff 100%);
            position: relative;
        }

        .timeline-wrapper {
            position: relative;
            max-width: 1100px;
            margin: 0 auto;
        }

        .timeline-track {
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, 
                var(--primary) 0%, 
                var(--accent) 30%, 
                var(--gold) 60%, 
                var(--primary) 100%);
            transform: translateX(-50%);
            border-radius: 4px;
            opacity: 0.3;
        }

        /* ===== YEAR BLOCK ===== */
        .year-block {
            position: relative;
            margin-bottom: 100px;
            scroll-margin-top: 150px; /* Offset for sticky header */
        }

        .year-header {
            display: flex;
            justify-content: center;
            margin-bottom: 60px;
            position: sticky;
            top: 100px;
            z-index: 50;
        }

        .year-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, var(--secondary), #0a2540);
            color: #fff;
            padding: 16px 40px;
            border-radius: 60px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
            box-shadow: 0 15px 40px rgba(8,26,43,0.3);
            transition: all 0.4s ease;
        }

        .year-badge.sticky {
            transform: scale(0.8);
            opacity: 0.9;
            box-shadow: 0 5px 15px rgba(8,26,43,0.2);
        }

        /* ===== MILESTONE CARDS ===== */
        .milestones-container {
            display: flex;
            flex-direction: column;
            gap: 60px;
        }

        .milestone-row {
            display: flex;
            align-items: flex-start;
            position: relative;
        }

        .milestone-row:nth-child(odd) {
            justify-content: flex-start;
        }

        .milestone-row:nth-child(even) {
            justify-content: flex-end;
        }

        .milestone-card {
            width: 45%;
            background: #fff;
            border-radius: 24px;
            padding: 36px;
            position: relative;
            box-shadow: 0 10px 40px rgba(0,0,0,0.06);
            border: 1px solid rgba(0,0,0,0.04);
            transform: translateY(30px);
            opacity: 0;
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }

        .milestone-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255,255,255,0.6), transparent);
            transform: skewX(-25deg);
            transition: 0s;
        }

        .milestone-card:hover::after {
            left: 200%;
            transition: 0.8s;
        }

        .milestone-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .milestone-row.left {
            justify-content: flex-start;
        }

        .milestone-row.right {
            justify-content: flex-end;
        }

        .milestone-row.left .milestone-card {
            margin-right: auto;
            text-align: right;
            border-right: 4px solid var(--primary);
        }

        .milestone-row.right .milestone-card {
            margin-left: auto;
            text-align: left;
            border-left: 4px solid var(--primary);
        }

        .milestone-card:hover {
            transform: translateY(-12px) scale(1.02) !important;
            box-shadow: 0 30px 70px rgba(24,190,210,0.2), 0 0 0 1px rgba(24,190,210,0.1);
            border-color: rgba(24,190,210,0.2);
        }

        .milestone-card:hover .card-title {
            color: var(--primary);
            transition: color 0.3s ease;
        }

        /* Connector Line & Dot */
        .timeline-connector {
            position: absolute;
            top: 40px;
            width: 50%; /* Reaches from card to center */
            height: 2px;
            background: rgba(24, 190, 210, 0.2);
            z-index: 1;
        }

        .milestone-row.left .timeline-connector {
            right: 50%;
            background: linear-gradient(to left, var(--primary), transparent);
        }

        .milestone-row.right .timeline-connector {
            left: 50%;
            background: linear-gradient(to right, var(--primary), transparent);
        }

        .timeline-dot {
            position: absolute;
            left: 50%;
            top: 32px;
            width: 18px;
            height: 18px;
            background: #fff;
            border: 4px solid var(--primary);
            border-radius: 50%;
            transform: translateX(-50%);
            z-index: 5;
            transition: all 0.3s ease;
            box-shadow: 0 0 0 4px rgba(24, 190, 210, 0.2);
        }

        .milestone-row:hover .timeline-dot {
            background: var(--primary);
            transform: translateX(-50%) scale(1.4);
            box-shadow: 0 0 20px var(--primary);
        }

        /* Card Contents */
        .month-tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--primary), #16a8b8);
            color: #fff;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(24, 190, 210, 0.3);
        }

        .card-title {
            color: var(--secondary);
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            line-height: 1.3;
        }

        .card-description {
            color: #64748b;
            font-size: 1.05rem;
            line-height: 1.7;
            margin: 0;
        }

        .card-icon {
            position: absolute;
            bottom: 20px;
            font-size: 80px;
            color: var(--primary);
            opacity: 0.05;
            transition: all 0.5s ease;
            z-index: 0;
        }

        .milestone-row.left .card-icon { left: 20px; }
        .milestone-row.right .card-icon { right: 20px; }

        .milestone-card:hover .card-icon {
            transform: scale(1.3) rotate(15deg);
            opacity: 0.15;
            color: var(--primary);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .sticky-year-nav { display: none; }
            .timeline-track { left: 30px; }
            .milestone-row.left, .milestone-row.right { justify-content: flex-end !important; }
            
            .milestone-card {
                width: calc(100% - 70px);
                margin-left: auto !important;
                margin-right: 0 !important;
                text-align: left !important;
                border-left: 4px solid var(--primary) !important;
                border-right: none !important;
            }

            .timeline-dot { left: 30px; }
            .timeline-connector { display: none; } /* Hide connector on mobile */

            .year-header { 
                justify-content: flex-start; 
                padding-left: 70px; 
                top: 80px;
            }
            .year-badge { font-size: 20px; padding: 12px 28px; }
        }

        @media (max-width: 576px) {
            .timeline-track { left: 20px; }
            .timeline-dot { left: 20px; }
            .year-header { padding-left: 50px; }
            .milestone-card { width: calc(100% - 40px); padding: 25px; }
            .hero-title { font-size: 32px; }
        }

        /* ===== CTA ===== */
        .journey-cta {
            background: linear-gradient(135deg, var(--secondary), #0a2540);
            padding: 100px 0;
            text-align: center;
        }
    </style>
EOT;
include '../includes/header.php';
?>

<!-- Scroll Progress Bar -->
<div class="progress-container">
    <div class="progress-bar" id="progressBar"></div>
</div>

<!-- Sticky Side Nav -->
<div class="sticky-year-nav d-none d-lg-flex">
    <div class="nav-year-dot" data-year="2019" onclick="scrollToYear('2019')"></div>
    <div class="nav-year-dot" data-year="2020" onclick="scrollToYear('2020')"></div>
    <div class="nav-year-dot" data-year="2021" onclick="scrollToYear('2021')"></div>
    <div class="nav-year-dot" data-year="2022" onclick="scrollToYear('2022')"></div>
    <div class="nav-year-dot" data-year="2023" onclick="scrollToYear('2023')"></div>
    <div class="nav-year-dot" data-year="2024" onclick="scrollToYear('2024')"></div>
    <div class="nav-year-dot" data-year="2025" onclick="scrollToYear('2025')"></div>
    <div class="nav-year-dot" data-year="Beyond" onclick="scrollToYear('Beyond')"></div>
</div>

<!-- Hero Section -->
<section class="journey-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-year-badge wow fadeInUp">
                <i class="fas fa-rocket"></i>
                <span>2019 — PRESENT</span>
            </div>
            <h1 class="hero-title wow fadeInUp" data-wow-delay=".2s">
                Our <span class="gradient-text">Journey</span>
            </h1>
            <p class="hero-subtitle wow fadeInUp" data-wow-delay=".4s">
                From our inception in 2019 to becoming premier flight simulator company.
                Witness the evolution of excellence in aviation training.
            </p>
        </div>
    </div>
</section>

<!-- Timeline Section -->
<!-- Timeline Section -->
<section class="timeline-section">
    <div class="container">
        <div class="timeline-wrapper">
            <!-- Central Line -->
            <div class="timeline-track"></div>

            <!-- 2019 -->
            <div class="year-block" id="year-2019" data-year="2019">
                <div class="year-header">
                    <div class="year-badge">
                        <i class="fas fa-check-circle"></i> 2019
                    </div>
                </div>
                <div class="milestones-container">
                    <div class="milestone-row left">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> 2019</span>
                            <h3 class="card-title">Establishment of FSDC</h3>
                            <p class="card-description">
                                Establishment of <strong>FSDC Aerosolutions</strong> with a state-of-the-art facility,
                                laying the foundation for Pakistan's premier flight simulation excellence center.
                            </p>
                            <i class="fas fa-building card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2020 -->
            <div class="year-block" id="year-2020" data-year="2020">
                <div class="year-header">
                    <div class="year-badge">
                        <i class="fas fa-flag"></i> 2020
                    </div>
                </div>
                <div class="milestones-container">
                    <div class="milestone-row right">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> March</span>
                            <h3 class="card-title">Initial Contract Awarded</h3>
                            <p class="card-description">
                                Awarded initial contract for <strong>five full-motion flight simulators</strong>,
                                marking the official launch of FSDC's commercial operations.
                            </p>
                            <i class="fas fa-pen-nib card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2021 -->
            <div class="year-block" id="year-2021" data-year="2021">
                <div class="year-header">
                    <div class="year-badge">
                        <i class="fas fa-vr-cardboard"></i> 2021
                    </div>
                </div>
                <div class="milestones-container">
                    <div class="milestone-row left">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> June</span>
                            <h3 class="card-title">Dual-Seat 360° VR Simulator</h3>
                            <p class="card-description">
                                Development of the first <strong>dual-seat 360-degree VR simulator</strong>,
                                pioneering immersive virtual reality training solutions.
                            </p>
                            <i class="fas fa-glasses card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2022 -->
            <div class="year-block" id="year-2022" data-year="2022">
                <div class="year-header">
                    <div class="year-badge">
                        <i class="fas fa-trophy"></i> 2022
                    </div>
                </div>
                <div class="milestones-container">
                    <div class="milestone-row right">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> November</span>
                            <h3 class="card-title">Technological Showcase</h3>
                            <p class="card-description">
                                Unveiling of advanced simulation technologies at <strong>IDEAS 2022</strong>,
                                garnering significant attention from defence dignitaries.
                            </p>
                            <i class="fas fa-award card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2023 -->
            <div class="year-block" id="year-2023" data-year="2023">
                <div class="year-header">
                    <div class="year-badge">
                        <i class="fas fa-plane"></i> 2023
                    </div>
                </div>
                <div class="milestones-container">
                    <div class="milestone-row left">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> January</span>
                            <h3 class="card-title">First Simulator Commissioned</h3>
                            <p class="card-description">
                                First <strong>full-motion flight simulator</strong> delivered and commissioned,
                                achieving operational readiness status.
                            </p>
                            <i class="fas fa-check-double card-icon"></i>
                        </div>
                    </div>
                    <div class="milestone-row right">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> August</span>
                            <h3 class="card-title">Mi-17 Simulator Delivery</h3>
                            <p class="card-description">
                                Delivery of the high-fidelity <strong>Mi-17 full-motion simulator</strong>,
                                reinforcing our rotary-wing training capabilities.
                            </p>
                            <i class="fas fa-helicopter card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2024 -->
            <div class="year-block" id="year-2024" data-year="2024">
                <div class="year-header">
                    <div class="year-badge">
                        <i class="fas fa-chart-line"></i> 2024
                    </div>
                </div>
                <div class="milestones-container">
                    <div class="milestone-row left">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> February</span>
                            <h3 class="card-title">H125 / AS350 Simulator</h3>
                            <p class="card-description">
                                Launch of the <strong>Airbus H125 / AS350 full-motion simulator</strong>
                                for commercial and civil aviation training.
                            </p>
                            <i class="fas fa-helicopter card-icon"></i>
                        </div>
                    </div>
                    <div class="milestone-row right">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> March</span>
                            <h3 class="card-title">1,500 Hours Milestone</h3>
                            <p class="card-description">
                                Surpassed <strong>1,500 cumulative simulation hours</strong>,
                                a testament to the reliability and utilization of our devices.
                            </p>
                            <i class="fas fa-clock card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2025 -->
            <div class="year-block" id="year-2025" data-year="2025">
                <div class="year-header">
                    <div class="year-badge">
                        <i class="fas fa-star"></i> 2025
                    </div>
                </div>
                <div class="milestones-container">
                    <div class="milestone-row left">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> February</span>
                            <h3 class="card-title">World First: AeroMix MR</h3>
                            <p class="card-description">
                                Delivered the <strong>world's first mixed-reality dual-seat AeroMix simulator</strong>,
                                setting a new global standard for multi-crew training.
                            </p>
                            <i class="fas fa-globe card-icon"></i>
                        </div>
                    </div>
                    <div class="milestone-row right">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> June</span>
                            <h3 class="card-title">Instructor Station (IOS) 1.0</h3>
                            <p class="card-description">
                                Release of the advanced <strong>FSDC Instructor Operating Station (IOS)</strong>,
                                featuring enhanced scenario generation and analysis tools.
                            </p>
                            <i class="fas fa-desktop card-icon"></i>
                        </div>
                    </div>
                    <div class="milestone-row left">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> July</span>
                            <h3 class="card-title">International Debut: IDEF Türkiye</h3>
                            <p class="card-description">
                                Showcasing <strong>AeroFusion Hybrid Infinity</strong> at IDEF Türkiye 2025,
                                marking our entry into the European defence market.
                            </p>
                            <i class="fas fa-plane-departure card-icon"></i>
                        </div>
                    </div>
                    <div class="milestone-row right">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> September</span>
                            <h3 class="card-title">Fixed-Wing Expansion</h3>
                            <p class="card-description">
                                Achieved critical development milestone for the <strong>AeroMulti fixed-wing
                                    simulator</strong>,
                                broadening our training capabilities.
                            </p>
                            <i class="fas fa-paper-plane card-icon"></i>
                        </div>
                    </div>
                    <div class="milestone-row left">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> October</span>
                            <h3 class="card-title">3,000 Hours Achieved</h3>
                            <p class="card-description">
                                Reached <strong>3,000 cumulative simulation hours</strong>,
                                doubling our training throughput in record time.
                            </p>
                            <i class="fas fa-hourglass-half card-icon"></i>
                        </div>
                    </div>
                    <div class="milestone-row right">
                        <div class="timeline-dot"></div>
                        <div class="timeline-connector"></div>
                        <div class="milestone-card">
                            <span class="month-tag"><i class="fas fa-calendar"></i> November</span>
                            <h3 class="card-title">Dubai Airshow 2025</h3>
                            <p class="card-description">
                                Major presence at <strong>Dubai Airshow 2025</strong>,
                                demonstrating our latest MR technology to global aviation leaders.
                            </p>
                            <i class="fas fa-flag-checkered card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Beyond -->
            <div class="year-block" id="year-Beyond" data-year="Beyond">
                <div class="year-header">
                    <div class="year-badge" style="background: linear-gradient(135deg, var(--primary), #16a8b8);">
                        <i class="fas fa-infinity"></i> BEYOND
                    </div>
                </div>
                <div class="milestones-container">
                    <div class="milestone-row left">
                        <div class="timeline-dot" style="border-color: var(--accent);"></div>
                        <div class="timeline-connector"
                            style="background: linear-gradient(to right, var(--accent), transparent);"></div>
                        <div class="milestone-card">
                            <span class="month-tag"
                                style="background: linear-gradient(135deg, var(--accent), #c82d3a);">
                                Future
                            </span>
                            <h3 class="card-title">The Next Horizon</h3>
                            <p class="card-description">
                                FSDC is poised to revolutionize <strong>XR/VR training</strong>
                                and expand its footprint in global defence and commercial aviation markets.
                            </p>
                            <i class="fas fa-rocket card-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="journey-cta">
    <div class="container">
        <h2 class="cta-title wow fadeInUp" style="color: white; font-weight: 700;">Join Us in Shaping the Future</h2>
        <p class="cta-text wow fadeInUp" data-wow-delay=".2s"
            style="color: rgba(255,255,255,0.8); margin-bottom: 30px;">
            Partner with FSDC Aerosolutions for world-class flight simulation training.
        </p>
        <a href="<?php echo $basePath; ?>contact/" class="cta-btn wow fadeInUp" data-wow-delay=".4s">
            Contact Us <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

<?php
$extraScripts = <<<EOT
<script>
    function scrollToYear(year) {
        const element = document.getElementById('year-' + year);
        if(element) {
            const top = element.getBoundingClientRect().top + window.pageYOffset - 100;
            window.scrollTo({
                top: top,
                behavior: 'smooth'
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Progress Bar
        window.addEventListener('scroll', () => {
            const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
            const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrolled = (winScroll / height) * 100;
            document.getElementById("progressBar").style.width = scrolled + "%";

            // Active Year Highlight
            const yearBlocks = document.querySelectorAll('.year-block');
            const navDots = document.querySelectorAll('.nav-year-dot');
            
            let current = '';
            yearBlocks.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= sectionTop - 300) {
                    current = section.getAttribute('data-year');
                }
            });

            navDots.forEach(dot => {
                dot.classList.remove('active');
                if (dot.getAttribute('data-year') === current) {
                    dot.classList.add('active');
                }
            });
        });

        // Milestones Animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.2 });

        document.querySelectorAll('.milestone-card').forEach(card => observer.observe(card));
    });
</script>
EOT;
include '../includes/footer.php';
?>