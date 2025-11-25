<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to Hotel Booking System</title>
    <link rel="shortcut icon" href="data:image/x-icon;," type="image/x-icon">
    <style>
        /* BASE STYLES */
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", sans-serif;
            color: #334155;
            /* Fallback color while hero shows */
            background: #081a2b;
        }

        html { 
            scroll-behavior: smooth; 
            scroll-padding-top: 96px; 
            /* scroll-snap removed for smoother scrolling */
        }

        /* HERO BACKGROUND */
        .hero {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* Hotlinked image from Kayak */
            background-image: url('https://www.kayak.com.ph/rimg/himg/e1/5b/f8/expediav2-42996-f561b3-210999.jpg?width=2000&height=1200&crop=true');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            z-index: -1;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            /* Darkened gradient for better text contrast */
            background: linear-gradient(180deg, rgba(3,37,65,0.45), rgba(3,37,65,0.85));
        }

        /* TOPBAR (FIXED NAVIGATION) */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(3,37,65,0.06);
            padding: 0.5rem 1rem;
            z-index: 1200;
            backdrop-filter: blur(6px);
        }
        .shortcuts {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        .shortcut-link {
            color: #fff;
            text-decoration: none;
            padding: 0.45rem 0.65rem;
            border-radius: 6px;
            font-weight: 600;
            background: rgba(255,255,255,0.06);
            transition: background 0.2s;
        }
        .shortcut-link:hover { background: rgba(255,255,255,0.12); }
        .login-btn {
            background: #fff;
            color: #3B82F6;
            border: none;
            border-radius: 4px;
            padding: 0.5rem 1.2rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .login-btn:hover { background: #e0e7ef; }

        /* CONTAINER AND HERO CONTENT */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            background: transparent;
            padding: 0 1rem; 
            padding-top: 5rem; /* Space below topbar (approximate height of topbar) */
        }

        .hero-content {
            position: relative;
            text-align: center;
            z-index: 2;
            color: #fff;
            padding-top: 3rem; 
            padding-bottom: 8rem; /* Creates vertical space above info cards */
        }
        .hero h1 {
            font-size: 3rem;
            margin: 0 0 0.5rem 0;
            line-height: 1.05;
        }
        .hero p.lead {
            font-size: 1.2rem;
            margin-bottom: 1.2rem;
            opacity: 0.95;
        }
        .cta-group {
            display: flex;
            gap: 0.75rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 1.75rem;
        }
        .btn-primary {
            background: #ff7c38;
            color: #fff;
            padding: 0.75rem 1.2rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(255,124,56,0.25);
            transition: opacity 0.2s;
        }
        .btn-primary:hover { opacity: 0.9; }

        /* INFO CARDS (FIXED GRID LAYOUT) */
        .info-grid {
            /* Now uses a responsive grid layout */
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem; /* Reduced gap */
            margin-top: 3rem;
            padding-bottom: 4rem;
        }
        .info-card {
            /* Less transparent background for better readability */
            background: rgba(255, 255, 255, 0.95);
            color: #0f172a;
            padding: 2.25rem;
            min-height: 220px; /* Adjusted min-height */
            border-radius: 14px;
            box-shadow: 0 18px 46px rgba(2, 6, 23, 0.16);
            transform: translateY(28px) scale(0.98);
            opacity: 0;
            animation: popUp 750ms cubic-bezier(.2,.9,.2,1) forwards;
            scroll-margin-top: 96px; 
        }
        .info-card h3 { margin-top: 0; color: #1e40af; }
        .info-card ul { list-style: square; padding-left: 1.25rem; }
        .info-card p { margin-bottom: 0; }

        /* ANIMATION */
        @keyframes popUp {
            from { transform: translateY(20px) scale(0.98); opacity: 0; }
            to   { transform: translateY(0) scale(1); opacity: 1; }
        }
        /* Staggered delays */
        .info-card:nth-child(1) { animation-delay: 200ms; }
        .info-card:nth-child(2) { animation-delay: 450ms; }
        .info-card:nth-child(3) { animation-delay: 700ms; }
        .info-card:nth-child(4) { animation-delay: 950ms; }

        /* FOOTER */
        .footer {
            font-size: 0.9rem; text-align: center; padding: 1rem; background: transparent;
            border-top: none; margin-top: 2rem; color: rgba(255,255,255,0.85);
        }

        /* MEDIA QUERIES */
        @media (max-width: 900px) {
            .info-grid { gap: 1.5rem; }
            .info-card { padding: 1.5rem; }
        }
        @media (max-width: 640px) {
            .hero h1 { font-size: 2rem; }
            .hero-content { padding-top: 2rem; padding-bottom: 4rem; }
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="shortcuts">
            <a class="shortcut-link" href="#welcome-card">Welcome</a>
            <a class="shortcut-link" href="#about-card">About</a>
            <a class="shortcut-link" href="#contact-card">Contact</a>
            <a class="shortcut-link" href="#why-card">Why</a>
        </div>
    <a href="<?php echo site_url('auth/login'); ?>"><button class="login-btn">Login</button></a>
    </div>

    <div class="hero" role="region" aria-label="Hotel hero image">
        <div class="hero-overlay"></div>
    </div>

    <div class="container">
        <div class="hero-content">
            <div class="hero-head">
                <h1>Blue Lagoon Hotel</h1>
                <p class="lead">Relax by the sea. Luxurious rooms • Free breakfast • Prime location</p>
            </div>

            <div class="cta-group">
                <a class="btn-primary" href="<?php echo site_url('rooms/list_only'); ?>">Book Your Stay Now</a>
            </div>
        </div>

        <div class="info-grid">
            <div id="welcome-card" class="info-card">
                <h3>Welcome 👋</h3>
                <p>Welcome to Blue Lagoon Hotel — a beachfront retreat offering exceptional comfort and service. We're dedicated to making your stay as relaxing and memorable as possible.</p>
            </div>
            <div id="about-card" class="info-card">
                <h3>About Us 🏨</h3>
                <p>We provide modern, meticulously cleaned rooms, complimentary daily breakfast, and easy access to all local attractions and transport links. Our mission is to combine luxury with outstanding value.</p>
            </div>
            <div id="contact-card" class="info-card">
                <h3>Contact 📞</h3>
                <p>
                    **Address:** 123 Ocean Avenue, Metro City<br>
                    **Phone:** (123) 456-7890<br>
                    **Email:** info@bluelagoonhotel.com<br>
                    **24/7 Support:** Our front desk is always available to assist you.
                </p>
            </div>
            <div id="why-card" class="info-card">
                <h3>Why Choose Us? ✨</h3>
                <ul>
                    <li>Spacious and **clean rooms** with ocean views</li>
                    <li>**Free Wi-Fi** and complimentary **hot breakfast**</li>
                    <li>24/7 front desk, room service, and security</li>
                    <li>On-site amenities: **Swimming pool, gym, and spa**</li>
                    <li>**Prime location**, walking distance to attractions</li>
                </ul>
            </div>
        </div>

        <div class="footer">
            Page rendered in <strong><?php echo lava_instance()->performance->elapsed_time('lavalust'); ?></strong> seconds.
            Memory usage: <?php echo lava_instance()->performance->memory_usage(); ?>.
        </div>
    </div>
</body>
</html>