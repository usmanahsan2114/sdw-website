<?php
$basePath = '../';
$pageTitle = 'Events | FSDC Aerosolutions - Aviation Exhibitions & Showcases';
include '../includes/header.php';
?>

<style>
    :root {
        --primary: #18bed2;
        --secondary: #081a2b;
        --light-bg: #f8fafc;
    }

    /* Header */
    .header-main .main-menu ul li a {
        color: #fff;
    }

    .header-main .main-menu ul li a:hover {
        color: var(--primary);
    }

    #header-sticky.sticky .main-menu ul li a {
        color: var(--secondary);
    }

    #header-sticky.sticky .main-menu ul li a:hover {
        color: var(--primary);
    }

    .header-logo-2 {
        display: none;
    }

    #header-sticky.sticky .header-logo {
        display: none;
    }

    #header-sticky.sticky .header-logo-2 {
        display: block;
    }

    /* Hero */
    .events-hero {
        min-height: 45vh;
        background: linear-gradient(135deg, var(--secondary) 0%, #0d2840 100%);
        display: flex;
        align-items: center;
        position: relative;
        padding: 160px 0 70px;
    }

    .events-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 80px;
        background: linear-gradient(to top, var(--light-bg), transparent);
    }

    .hero-content {
        position: relative;
        z-index: 10;
        text-align: center;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(24, 190, 210, 0.15);
        border: 1px solid rgba(24, 190, 210, 0.3);
        padding: 8px 18px;
        border-radius: 50px;
        margin-bottom: 18px;
    }

    .hero-badge span {
        color: var(--primary);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .hero-title {
        font-size: clamp(28px, 5vw, 48px);
        font-weight: 800;
        color: #fff;
        margin-bottom: 12px;
    }

    .hero-title .accent {
        color: var(--primary);
    }

    .hero-desc {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.75);
        max-width: 500px;
        margin: 0 auto;
    }

    /* Events */
    .events-section {
        padding: 70px 0 90px;
        background: var(--light-bg);
    }

    .section-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-title {
        font-size: clamp(24px, 4vw, 36px);
        font-weight: 800;
        color: var(--secondary);
        margin-bottom: 10px;
    }

    .section-subtitle {
        font-size: 15px;
        color: #64748b;
        max-width: 450px;
        margin: 0 auto;
    }

    .events-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 22px;
    }

    .event-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        transition: all 0.4s;
    }

    .event-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(24, 190, 210, 0.12);
    }

    .card-header {
        height: 140px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card-header.featured {
        background: linear-gradient(135deg, #0891b2, #06b6d4);
    }

    .card-header.defense {
        background: linear-gradient(135deg, #334155, #475569);
    }

    .card-header.intl {
        background: linear-gradient(135deg, #7c3aed, #a855f7);
    }

    .card-icon {
        width: 65px;
        height: 65px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card-icon i {
        font-size: 30px;
        color: #fff;
    }

    .card-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .card-badge.featured {
        background: #f59e0b;
        color: #fff;
    }

    .card-badge.upcoming {
        background: var(--primary);
        color: #fff;
    }

    .card-badge.completed {
        background: rgba(255, 255, 255, 0.9);
        color: var(--secondary);
    }

    .card-date {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #fff;
        border-radius: 8px;
        padding: 6px 10px;
        text-align: center;
    }

    .card-date .month {
        display: block;
        font-size: 9px;
        font-weight: 700;
        color: var(--primary);
        text-transform: uppercase;
    }

    .card-date .day {
        display: block;
        font-size: 18px;
        font-weight: 800;
        color: var(--secondary);
        line-height: 1;
    }

    .card-date .year {
        display: block;
        font-size: 9px;
        color: #64748b;
    }

    .card-body {
        padding: 20px;
    }

    .card-category {
        display: flex;
        align-items: center;
        gap: 5px;
        color: var(--primary);
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }

    .card-title {
        font-size: 19px;
        font-weight: 700;
        color: var(--secondary);
        margin-bottom: 10px;
        line-height: 1.3;
    }

    .card-desc {
        color: #64748b;
        font-size: 13px;
        line-height: 1.6;
        margin-bottom: 14px;
    }

    .card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 16px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        color: #64748b;
    }

    .meta-item i {
        color: var(--primary);
        font-size: 12px;
    }

    .card-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        background: var(--primary);
        color: #fff;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
    }

    .card-btn:hover {
        background: var(--secondary);
    }

    .card-btn i {
        transition: transform 0.3s;
    }

    .card-btn:hover i {
        transform: translateX(3px);
    }

    /* Journey Link */
    .journey-link {
        text-align: center;
        padding: 50px 0;
        background: var(--secondary);
    }

    .journey-link-title {
        font-size: 24px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 12px;
    }

    .journey-link-text {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 22px;
    }

    .journey-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 30px;
        background: var(--primary);
        color: #fff;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s;
    }

    .journey-btn:hover {
        background: #fff;
        color: var(--secondary);
    }

    .journey-btn i {
        transition: transform 0.3s;
    }

    .journey-btn:hover i {
        transform: translateX(4px);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .events-hero {
            min-height: auto;
            padding: 110px 0 50px;
        }

        .events-grid {
            grid-template-columns: 1fr;
        }

        .card-header {
            height: 120px;
        }

        .card-icon {
            width: 55px;
            height: 55px;
        }

        .card-icon i {
            font-size: 26px;
        }
    }

    @media (max-width: 576px) {
        .hero-title {
            font-size: 26px;
        }

        .card-body {
            padding: 16px;
        }

        .card-title {
            font-size: 17px;
        }
    }
</style>

<!-- Hero -->
<section class="events-hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge"><i class="fas fa-calendar-alt"></i><span>FSDC Events</span></div>
            <h1 class="hero-title">Aviation <span class="accent">Exhibitions</span></h1>
            <p class="hero-desc">Our participation in world-class aviation and defense exhibitions worldwide.</p>
        </div>
    </div>
</section>

<!-- Events -->
<section class="events-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Our Exhibitions</h2>
            <p class="section-subtitle">Defense expos and international airshows where we've showcased our simulators
            </p>
        </div>

        <div class="events-grid">
            <!-- Dubai Airshow 2025 -->
            <div class="event-card">
                <div class="card-header featured">
                    <span class="card-badge featured"><i class="fas fa-star"></i> Featured</span>
                    <div class="card-date">
                        <span class="month">Nov</span>
                        <span class="day">17-21</span>
                        <span class="year">2025</span>
                    </div>
                    <div class="card-icon"><i class="fas fa-plane"></i></div>
                </div>
                <div class="card-body">
                    <div class="card-category"><i class="fas fa-globe"></i> International Airshow</div>
                    <h3 class="card-title">Dubai Airshow 2025</h3>
                    <p class="card-desc">Showcased Super Mushshak MR SML at Dubai Airshow - our flagship international
                        exhibition.</p>
                    <div class="card-meta">
                        <div class="meta-item"><i class="fas fa-map-marker-alt"></i> Dubai, UAE</div>
                        <div class="meta-item"><i class="fas fa-th-large"></i> Al Maktoum Int'l</div>
                    </div>
                    <a href="<?php echo $basePath; ?>events/dubai-air-show-2025/" class="card-btn">View Details <i
                            class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- IDEF Türkiye 2025 -->
            <div class="event-card">
                <div class="card-header intl">
                    <span class="card-badge completed">Completed</span>
                    <div class="card-date">
                        <span class="month">Jul</span>
                        <span class="day">2025</span>
                        <span class="year"></span>
                    </div>
                    <div class="card-icon"><i class="fas fa-globe-europe"></i></div>
                </div>
                <div class="card-body">
                    <div class="card-category"><i class="fas fa-shield-alt"></i> Defense Exhibition</div>
                    <h3 class="card-title">IDEF Türkiye 2025</h3>
                    <p class="card-desc">International Defence Industry Fair participation in Istanbul, Turkey.</p>
                    <div class="card-meta">
                        <div class="meta-item"><i class="fas fa-map-marker-alt"></i> Istanbul, Turkey</div>
                        <div class="meta-item"><i class="fas fa-flag"></i> International</div>
                    </div>
                </div>
            </div>

            <!-- IDEAS 2024 -->
            <div class="event-card">
                <div class="card-header defense">
                    <span class="card-badge completed">Completed</span>
                    <div class="card-date">
                        <span class="month">Nov</span>
                        <span class="day">2024</span>
                        <span class="year"></span>
                    </div>
                    <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
                </div>
                <div class="card-body">
                    <div class="card-category"><i class="fas fa-shield-alt"></i> Defense Exhibition</div>
                    <h3 class="card-title">IDEAS 2024</h3>
                    <p class="card-desc">Showcased Hybrid VR Simulator and Enstrom MR SML at International Defence
                        Exhibition.</p>
                    <div class="card-meta">
                        <div class="meta-item"><i class="fas fa-map-marker-alt"></i> Karachi, Pakistan</div>
                        <div class="meta-item"><i class="fas fa-users"></i> Defense Expo</div>
                    </div>
                </div>
            </div>

            <!-- IDEAS 2022 -->
            <div class="event-card">
                <div class="card-header defense">
                    <span class="card-badge completed">Completed</span>
                    <div class="card-date">
                        <span class="month">Nov</span>
                        <span class="day">2022</span>
                        <span class="year"></span>
                    </div>
                    <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
                </div>
                <div class="card-body">
                    <div class="card-category"><i class="fas fa-rocket"></i> First Exhibition</div>
                    <h3 class="card-title">IDEAS 2022</h3>
                    <p class="card-desc">Showcased ECRL VR SML at IDEAS 2022 - our first major defense exhibition debut.
                    </p>
                    <div class="card-meta">
                        <div class="meta-item"><i class="fas fa-map-marker-alt"></i> Karachi, Pakistan</div>
                        <div class="meta-item"><i class="fas fa-flag-checkered"></i> FSDC Debut</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Journey Link -->
<section class="journey-link">
    <div class="container">
        <h2 class="journey-link-title">Explore Our Complete Journey</h2>
        <p class="journey-link-text">See all milestones including 6+ simulator deliveries and 3,000+ SML hours</p>
        <a href="<?php echo $basePath; ?>our-journey/" class="journey-btn">View Our Journey <i
                class="fas fa-arrow-right"></i></a>
    </div>
</section>

<?php include '../includes/footer.php'; ?>