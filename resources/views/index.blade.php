<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Repair Education Center - Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Wistia Scripts -->
    <script src="https://fast.wistia.com/embed/medias/i9ekt4fre9.jsonp" async></script>
    <script src="https://fast.wistia.com/assets/external/E-v1.js" async></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-black: #000000;
            --secondary-black: #1a1a1a;
            --accent-yellow: #FFEB3B;
            --accent-red: #E53935;
            --text-white: #ffffff;
            --text-gray: #b0b0b0;
            --border-gray: #333333;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--primary-black);
            color: var(--text-white);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Hero Section */
        .hero {
            position: relative;
            display: grid;
            place-items: center;
            padding: 100px 24px;
            min-height: 85vh;
            text-align: center;
            border-bottom: 2px solid var(--accent-yellow);
            background:
                linear-gradient(
                    to bottom,
                    rgba(0, 0, 0, 0.65),
                    rgba(0, 0, 0, 0.75)
                ),
                url('{{ asset('images/back.jpg') }}') center/cover no-repeat;
            color: #fff;
        }

        .hero__inner {
            position: relative;
            z-index: 1;
            max-width: 960px;
            margin: 0 auto;
        }

        /* Tagline */
        .hero .kicker {
            display: inline-block;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid var(--accent-yellow);
            color: var(--accent-yellow);
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 6px 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        /* Main Heading */
        .hero h1 {
            font-size: clamp(32px, 5vw, 56px);
            line-height: 1.1;
            font-weight: 900;
            margin: 12px 0 18px;
            color: #ffffff;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.6);
        }

        /* Subtitle */
        .hero .hero-subtitle {
            font-size: clamp(16px, 2vw, 22px);
            color: #f0f0f0;
            font-weight: 500;
            opacity: 0.95;
            margin-bottom: 16px;
        }

        /* Paragraph */
        .hero .hero-text {
            font-size: clamp(14px, 1.6vw, 18px);
            color: #dddddd;
            line-height: 1.6;
            margin-bottom: 28px;
        }

        /* Buttons */
        .hero .cta {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 14px;
        }

        .hero .btn {
            text-decoration: none;
            display: inline-block;
            font-weight: 700;
            padding: 12px 22px;
            border-radius: 8px;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .hero .btn-primary {
            background: var(--accent-yellow);
            color: #111;
        }

        .uncle-mike .video-wrapper-um {
            position: relative;
            width: 100%;
            max-width: 700px;
            height: 420px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .uncle-mike .video-wrapper-um:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.75);
        }

        .uncle-mike .video-placeholder-um {
            width: 100%;
            height: 100%;
        }

        .uncle-mike .video-placeholder-um img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .uncle-mike .video-wrapper-um:hover .video-placeholder-um img {
            transform: scale(1.05);
            opacity: 0.95;
        }

        .hero .btn-primary:hover {
            background: #ffdb3b;
        }

        .hero .btn-ghost {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .hero .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: var(--accent-yellow);
        }

        /* Mobile: stronger overlay for clarity */
        @media (max-width: 640px) {
            .hero {
                padding: 80px 20px;
                min-height: 70vh;
                background: linear-gradient(
                        rgba(0, 0, 0, 0.75),
                        rgba(0, 0, 0, 0.85)
                    ),
                    url('{{ asset('images/back.jpg') }}') center/cover no-repeat;
            }
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 40px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 40px 20px;
            }
        }

        /* Video Section Layouts */
        .video-section {
            margin-bottom: 100px;
        }

        @media (max-width: 768px) {
            .video-section {
                margin-bottom: 60px;
            }
        }

        /* Layout 1: Side by Side */
        .video-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        @media (max-width: 968px) {
            .video-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        .video-content.reverse {
            direction: rtl;
        }

        .video-content.reverse > * {
            direction: ltr;
        }

        @media (max-width: 968px) {
            .video-content.reverse {
                direction: ltr;
            }
        }

        /* Layout 2: Full Width Video */
        .video-full {
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
        }

        .video-full .content-wrapper {
            margin-bottom: 40px;
        }

        /* Layout 3: Video Grid (2 videos) */
        .video-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .video-grid-2 {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }

        .video-grid-item {
            background: var(--secondary-black);
            border-radius: 12px;
            padding: 24px;
            border: 2px solid var(--border-gray);
        }

        @media (max-width: 480px) {
            .video-grid-item {
                padding: 16px;
            }
        }

        .video-grid-item h3 {
            font-size: 20px;
            margin-bottom: 16px;
            color: var(--accent-yellow);
        }

        @media (max-width: 480px) {
            .video-grid-item h3 {
                font-size: 18px;
            }
        }

        .video-grid-item p {
            font-size: 14px;
            color: var(--text-gray);
            margin-bottom: 20px;
        }

        /* Video Wrapper */
        .video-wrapper {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            background: var(--secondary-black);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(255, 235, 59, 0.1);
            border: 2px solid var(--border-gray);
            cursor: pointer;
        }

        .video-wrapper iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .video-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--secondary-black) 0%, #2a2a2a 100%);
            font-size: 72px;
            color: rgba(255, 235, 59, 0.2);
            transition: all 0.3s;
        }

        @media (max-width: 480px) {
            .video-placeholder {
                font-size: 48px;
            }
        }

        .video-wrapper:hover .video-placeholder {
            color: rgba(255, 235, 59, 0.4);
            transform: scale(1.1);
        }

        /* Content */
        .content-wrapper {
            padding: 20px;
        }

        @media (max-width: 480px) {
            .content-wrapper {
                padding: 10px;
            }
        }

        .category-tag {
            display: inline-block;
            padding: 8px 16px;
            background: var(--accent-yellow);
            color: var(--primary-black);
            border-radius: 4px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        @media (max-width: 480px) {
            .category-tag {
                font-size: 11px;
                padding: 6px 12px;
            }
        }

        .category-tag.red {
            background: var(--accent-red);
            color: white;
        }

        .category-tag.outline {
            background: transparent;
            border: 2px solid var(--accent-yellow);
            color: var(--accent-yellow);
        }

        .video-section h2 {
            font-size: 36px;
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        @media (max-width: 768px) {
            .video-section h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .video-section h2 {
                font-size: 24px;
            }
        }

        .video-section h2 span {
            color: var(--accent-yellow);
        }

        .video-description {
            font-size: 16px;
            line-height: 1.8;
            color: var(--text-gray);
            margin-bottom: 24px;
        }

        @media (max-width: 480px) {
            .video-description {
                font-size: 14px;
            }
        }

        .feature-list {
            list-style: none;
            margin-bottom: 30px;
        }

        .feature-list li {
            padding: 12px 0;
            padding-left: 32px;
            position: relative;
            font-size: 15px;
            line-height: 1.6;
            color: var(--text-gray);
        }

        @media (max-width: 480px) {
            .feature-list li {
                font-size: 14px;
                padding-left: 28px;
            }
        }

        .feature-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--accent-yellow);
            font-weight: 900;
            font-size: 18px;
        }

        /* Quote Box */
        .quote-box {
            background: var(--secondary-black);
            border-left: 4px solid var(--accent-yellow);
            padding: 30px;
            margin: 30px 0;
            border-radius: 8px;
        }

        @media (max-width: 480px) {
            .quote-box {
                padding: 20px;
                margin: 20px 0;
            }
        }

        .quote-box p {
            font-size: 18px;
            font-style: italic;
            color: var(--text-white);
            margin-bottom: 16px;
        }

        @media (max-width: 480px) {
            .quote-box p {
                font-size: 16px;
            }
        }

        .quote-author {
            font-size: 14px;
            color: var(--accent-yellow);
            font-weight: 700;
        }

        /* Buttons */
        .cta-button {
            display: inline-block;
            padding: 14px 32px;
            background: black;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(229, 57, 53, 0.3);
        }

        @media (max-width: 480px) {
            .cta-button {
                padding: 12px 24px;
                font-size: 13px;
                width: 100%;
                text-align: center;
            }
        }

        .cta-button-secondary {
            background: transparent;
            border: 2px solid var(--accent-yellow);
            color: var(--accent-yellow);
            box-shadow: none;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            display: inline-block;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        @media (max-width: 480px) {
            .cta-button-secondary {
                padding: 12px 24px;
                font-size: 13px;
                width: 100%;
                text-align: center;
            }
        }

        .cta-button-secondary:hover {
            background: var(--accent-yellow);
            color: var(--primary-black);
            transform: translateY(-2px);
        }

        /* Divider */
        .section-divider {
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, var(--accent-yellow) 50%, transparent 100%);
            margin: 100px 0;
        }

        @media (max-width: 768px) {
            .section-divider {
                margin: 60px 0;
            }
        }

        /* Stats */
        .stats-section {
            background: var(--secondary-black);
            padding: 60px 40px;
            border-radius: 12px;
            margin: 80px 0;
            border: 2px solid var(--border-gray);
        }

        @media (max-width: 768px) {
            .stats-section {
                padding: 40px 20px;
                margin: 40px 0;
            }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            text-align: center;
        }

        @media (max-width: 968px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .stat-number {
            font-size: 48px;
            font-weight: 900;
            color: var(--accent-yellow);
            margin-bottom: 8px;
        }

        @media (max-width: 480px) {
            .stat-number {
                font-size: 36px;
            }
        }

        .stat-label {
            font-size: 14px;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }

        @media (max-width: 480px) {
            .stat-label {
                font-size: 12px;
            }
        }

        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, var(--secondary-black) 0%, #2a2a2a 100%);
            border: 2px solid var(--accent-yellow);
            border-radius: 12px;
            padding: 40px;
            margin: 40px 0;
        }

        @media (max-width: 768px) {
            .info-box {
                padding: 30px 20px;
                margin: 30px 0;
            }
        }

        .info-box h3 {
            font-size: 24px;
            color: var(--accent-yellow);
            margin-bottom: 16px;
        }

        @media (max-width: 480px) {
            .info-box h3 {
                font-size: 20px;
            }
        }

        .info-box ul {
            list-style: none;
        }

        .info-box ul li {
            padding: 10px 0;
            padding-left: 28px;
            position: relative;
            color: var(--text-gray);
        }

        @media (max-width: 480px) {
            .info-box ul li {
                font-size: 14px;
                padding-left: 24px;
            }
        }

        .info-box ul li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: var(--accent-red);
            font-weight: 900;
        }

        /* CTA Banner */
        .cta-banner {
            background: linear-gradient(135deg, var(--accent-red) 0%, #c62828 100%);
            padding: 80px 60px;
            text-align: center;
            border-radius: 12px;
            margin-top: 100px;
            box-shadow: 0 20px 60px rgba(229, 57, 53, 0.3);
        }

        @media (max-width: 768px) {
            .cta-banner {
                padding: 60px 30px;
                margin-top: 60px;
            }
        }

        @media (max-width: 480px) {
            .cta-banner {
                padding: 40px 20px;
                border-radius: 8px;
            }
        }

        .cta-banner h2 {
            font-size: 42px;
            font-weight: 900;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .cta-banner h2 {
                font-size: 32px;
            }
        }

        @media (max-width: 480px) {
            .cta-banner h2 {
                font-size: 24px;
            }
        }

        .button-group {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        @media (max-width: 480px) {
            .button-group {
                flex-direction: column;
                gap: 12px;
            }
        }

        /* Hamburger Icon */
        .menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 6px;
            width: 28px;
            height: 22px;
            cursor: pointer;
            z-index: 1100;
        }

        .menu-toggle span {
            display: block;
            height: 3px;
            width: 100%;
            background: var(--accent-yellow);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        /* Hamburger Active Animation */
        .menu-toggle.active span:nth-child(1) {
            transform: translateY(9px) rotate(45deg);
        }
        .menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }
        .menu-toggle.active span:nth-child(3) {
            transform: translateY(-9px) rotate(-45deg);
        }

        /* Responsive Menu Behavior */
        @media (max-width: 1024px) {
            .menu-toggle { display: flex; }

            nav {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: var(--primary-black);
                overflow: hidden;
                max-height: 0;
                transition: max-height 0.4s ease;
                border-top: 1px solid var(--border-gray);
            }

            nav.open { 
                max-height: 450px;
            }

            .nav-links {
                flex-direction: column;
                gap: 16px;
                text-align: center;
                padding: 20px 0;
            }

            .nav-links a {
                font-size: 15px;
                letter-spacing: 0.5px;
            }

            .login-button {
                margin-top: 10px;
            }
        }

        /* Header */
        .header {
            background: var(--primary-black);
            border-bottom: 1px solid var(--border-gray);
            position: sticky;
            top: 0;
            z-index: 1000;
            animation: slideDown 0.6s ease-out;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .promo-bar {
            background: var(--secondary-black);
            padding: 12px 20px;
            text-align: center;
            border-bottom: 1px solid var(--border-gray);
        }

        @media (max-width: 768px) {
            .promo-bar {
                padding: 10px 15px;
            }
        }

        .promo-text {
            color: var(--accent-yellow);
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        @media (max-width: 768px) {
            .promo-text {
                font-size: 12px;
                display: block;
                margin-bottom: 10px;
            }
        }

        .promo-button {
            display: inline-block;
            padding: 6px 20px;
            background: var(--accent-yellow);
            color: var(--primary-black);
            text-decoration: none;
            border-radius: 4px;
            font-weight: 700;
            font-size: 13px;
            margin-left: 16px;
            transition: all 0.3s;
        }

        @media (max-width: 768px) {
            .promo-button {
                margin-left: 0;
                font-size: 12px;
                padding: 6px 16px;
            }
        }

        .promo-button:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(255, 235, 59, 0.4);
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        @media (max-width: 1024px) {
            .header-container {
                padding: 15px 20px;
            }
        }

        .logo {
            font-size: 24px;
            font-weight: 900;
            color: #d32f2f;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        @media (max-width: 768px) {
            .logo {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .logo {
                font-size: 16px;
            }
        }

        .logo:hover {
            color: red;
        }

        .nav-links {
            display: flex;
            gap: 32px;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-white);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-yellow);
            transition: width 0.3s;
        }

        .nav-links a:hover {
            color: var(--accent-yellow);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .login-button {
            padding: 10px 28px;
            background: var(--accent-red);
            color: white;
            border-radius: 6px;
            font-weight: 700;
            transition: all 0.3s;
        }

        @media (max-width: 480px) {
            .login-button {
                padding: 8px 20px;
            }
        }

        .login-button:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(229, 57, 53, 0.4);
        }

        /* Introduction Videos Section */
        .intro-videos-section {
            background: #000;
            padding: 80px 40px;
            border-bottom: 2px solid var(--accent-yellow);
        }

        @media (max-width: 768px) {
            .intro-videos-section {
                padding: 60px 20px;
            }
        }

        .intro-videos-section__container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .intro-videos-section__header {
            text-align: center;
            margin-bottom: 50px;
        }

        @media (max-width: 768px) {
            .intro-videos-section__header {
                margin-bottom: 30px;
            }
        }

        .intro-videos-section__title {
            font-size: clamp(32px, 5vw, 42px);
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.2;
            color: #fff;
        }

        .intro-videos-section__title span {
            color: var(--accent-yellow);
        }

        .intro-videos-section__description {
            font-size: 18px;
            color: #b0b0b0;
            max-width: 700px;
            margin: 0 auto;
        }

        @media (max-width: 480px) {
            .intro-videos-section__description {
                font-size: 16px;
            }
        }

        .intro-videos-section__grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        @media (max-width: 768px) {
            .intro-videos-section__grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .intro-video-card {
            background: #1a1a1a;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #333;
            transition: all 0.3s ease;
        }

        .intro-video-card:hover {
            border-color: var(--accent-yellow);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(255, 235, 59, 0.2);
        }

        .intro-video-card__video {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            background: #000;
        }

        .intro-video-card__video iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .intro-video-card__content {
            padding: 20px;
        }

        @media (max-width: 480px) {
            .intro-video-card__content {
                padding: 15px;
            }
        }

        .intro-video-card__title {
            font-size: 18px;
            font-weight: 700;
            color: var(--accent-yellow);
            margin-bottom: 10px;
        }

        @media (max-width: 480px) {
            .intro-video-card__title {
                font-size: 16px;
            }
        }

        .intro-video-card__description {
            font-size: 14px;
            color: #b0b0b0;
            line-height: 1.6;
        }

        /* Credit Education Section */
        .credit-education-section {
            padding: 70px 0;
        }

        @media (max-width: 768px) {
            .credit-education-section {
                padding: 40px 0;
            }
        }

        .credit-education-section__wrapper {
            max-width: 1200px;
            margin: 0 auto;
        }

        .credit-education-section__tag {
            display: inline-block;
            background: #FFEB3B;
            color: #000;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 16px;
            border-radius: 4px;
            margin-bottom: 30px;
        }

        .credit-education-section__grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: start;
        }

        @media (max-width: 968px) {
            .credit-education-section__grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        .credit-education-section__content {
            display: flex;
            flex-direction: column;
        }

        .credit-education-section__title {
            font-size: clamp(28px, 4vw, 36px);
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .credit-education-section__title span {
            color: #FFEB3B;
        }

        .credit-education-section__description {
            font-size: 16px;
            line-height: 1.8;
            color: #b0b0b0;
            margin-bottom: 30px;
        }

        @media (max-width: 480px) {
            .credit-education-section__description {
                font-size: 14px;
            }
        }

        .credit-education-section__card {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            border: 2px solid #FFEB3B;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        @media (max-width: 768px) {
            .credit-education-section__card {
                padding: 20px;
            }
        }

        .credit-education-section__card-title {
            font-size: 22px;
            font-weight: 800;
            color: #FFEB3B;
            margin-bottom: 20px;
        }

        @media (max-width: 480px) {
            .credit-education-section__card-title {
                font-size: 18px;
            }
        }

        .credit-education-section__list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .credit-education-section__list li {
            padding: 12px 0 12px 35px;
            position: relative;
            font-size: 15px;
            line-height: 1.6;
            color: #d0d0d0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        @media (max-width: 480px) {
            .credit-education-section__list li {
                font-size: 14px;
                padding-left: 28px;
            }
        }

        .credit-education-section__list li:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .credit-education-section__list li::before {
            content: '➜';
            position: absolute;
            left: 0;
            color: #FFEB3B;
            font-weight: 900;
            font-size: 18px;
        }

        .credit-education-section__video {
            position: relative;
            background: #151515;
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid #333;
            box-shadow: 0 10px 40px rgba(255, 235, 59, 0.15);
            width: 100%;
            padding-bottom: 56.25%;
        }

        .credit-education-section__video iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .credit-education-section__cta-wrapper {
            margin-top: 30px;
        }

        .credit-education-section__cta {
            display: inline-block;
            padding: 14px 32px;
            background: #E53935;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(229, 57, 53, 0.3);
        }

        @media (max-width: 480px) {
            .credit-education-section__cta {
                padding: 12px 24px;
                width: 100%;
                text-align: center;
            }
        }

        .credit-education-section__cta:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 30px rgba(229, 57, 53, 0.4);
        }

        /* Psychology Section */
        .psychology-section {
            padding: 70px 0;
            max-width: 900px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .psychology-section {
                padding: 40px 0;
            }
        }

        .psychology-section__header {
            text-align: center;
            margin-bottom: 50px;
        }

        @media (max-width: 768px) {
            .psychology-section__header {
                margin-bottom: 30px;
            }
        }

        .psychology-section__tag {
            display: inline-block;
            background: #E53935;
            color: white;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .psychology-section__title {
            font-size: clamp(32px, 5vw, 42px);
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .psychology-section__title span {
            color: #FFEB3B;
        }

        .psychology-section__description {
            font-size: 17px;
            line-height: 1.8;
            color: #b0b0b0;
            max-width: 750px;
            margin: 0 auto;
        }

        @media (max-width: 480px) {
            .psychology-section__description {
                font-size: 15px;
            }
        }

        .psychology-section__video {
            position: relative;
            width: 100%;
            background: #151515;
            border-radius: 16px;
            overflow: hidden;
            border: 2px solid #333;
            box-shadow: 0 15px 50px rgba(229, 57, 53, 0.2);
            margin-bottom: 50px;
            padding-bottom: 56.25%;
        }

        @media (max-width: 768px) {
            .psychology-section__video {
                margin-bottom: 30px;
            }
        }

        .psychology-section__video iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .psychology-section__quote {
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            border-left: 4px solid #FFEB3B;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        @media (max-width: 768px) {
            .psychology-section__quote {
                padding: 30px 20px;
            }
        }

        .psychology-section__quote p {
            font-size: 20px;
            font-style: italic;
            color: #ffffff;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        @media (max-width: 480px) {
            .psychology-section__quote p {
                font-size: 16px;
            }
        }

        .psychology-section__quote-author {
            font-size: 15px;
            color: #FFEB3B;
            font-weight: 700;
            text-align: right;
        }

        /* Transformation Section */
        .transformation-section {
            padding: 70px 0;
        }

        @media (max-width: 768px) {
            .transformation-section {
                padding: 40px 0;
            }
        }

        .transformation-section__grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: stretch;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (max-width: 968px) {
            .transformation-section__grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        .transformation-section__video {
            position: relative;
            background: #151515;
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid #333;
            box-shadow: 0 10px 40px rgba(255, 235, 59, 0.15);
            padding-bottom: 56.25%;
        }

        .transformation-section__video iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .transformation-section__content {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .transformation-section__tag {
            display: inline-block;
            background: #FFEB3B;
            color: #000;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            width: fit-content;
        }

        .transformation-section__title {
            font-size: clamp(28px, 4vw, 36px);
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .transformation-section__title span {
            color: #FFEB3B;
        }

        .transformation-section__description {
            font-size: 16px;
            line-height: 1.8;
            color: #b0b0b0;
            margin-bottom: 30px;
        }

        @media (max-width: 480px) {
            .transformation-section__description {
                font-size: 14px;
            }
        }

        .transformation-section__list {
            list-style: none;
            padding: 0;
            margin: 0 0 30px;
        }

        .transformation-section__list li {
            padding: 14px 0 14px 35px;
            position: relative;
            font-size: 15px;
            line-height: 1.6;
            color: #b0b0b0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        @media (max-width: 480px) {
            .transformation-section__list li {
                font-size: 14px;
                padding-left: 28px;
            }
        }

        .transformation-section__list li:last-child {
            border-bottom: none;
        }

        .transformation-section__list li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: #FFEB3B;
            font-weight: 900;
            font-size: 20px;
        }

        .transformation-section__cta {
            display: inline-block;
            padding: 14px 32px;
            background: #E53935;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(229, 57, 53, 0.3);
            width: fit-content;
        }

        @media (max-width: 480px) {
            .transformation-section__cta {
                padding: 12px 24px;
                width: 100%;
                text-align: center;
            }
        }

        .transformation-section__cta:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 30px rgba(229, 57, 53, 0.4);
        }

        /* Mistakes Section */
        .mistakes-section {
            padding: 70px 0;
        }

        @media (max-width: 768px) {
            .mistakes-section {
                padding: 40px 0;
            }
        }

        .mistakes-section__grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: stretch;
            max-width: 1200px;
            margin: 0 auto;
        }

        @media (max-width: 968px) {
            .mistakes-section__grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        .mistakes-section__content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            order: 1;
        }

        .mistakes-section__video {
            position: relative;
            background: #151515;
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid #FFEB3B;
            box-shadow: 0 10px 40px rgba(255, 235, 59, 0.2);
            padding-bottom: 56.25%;
            order: 2;
        }

        @media (max-width: 968px) {
            .mistakes-section__content {
                order: 1;
            }

            .mistakes-section__video {
                order: 2;
            }
        }

        .mistakes-section__video iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .mistakes-section__tag {
            display: inline-block;
            background: transparent;
            border: 2px solid #FFEB3B;
            color: #FFEB3B;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            width: fit-content;
        }

        .mistakes-section__title {
            font-size: clamp(28px, 4vw, 36px);
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .mistakes-section__title span {
            color: #FFEB3B;
        }

        .mistakes-section__description {
            font-size: 16px;
            line-height: 1.8;
            color: #b0b0b0;
            margin-bottom: 30px;
        }

        @media (max-width: 480px) {
            .mistakes-section__description {
                font-size: 14px;
            }
        }

        .mistakes-section__list {
            list-style: none;
            padding: 0;
            margin: 0 0 30px;
        }

        .mistakes-section__list li {
            padding: 14px 0 14px 35px;
            position: relative;
            font-size: 15px;
            line-height: 1.6;
            color: #b0b0b0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        @media (max-width: 480px) {
            .mistakes-section__list li {
                font-size: 14px;
                padding-left: 28px;
            }
        }

        .mistakes-section__list li:last-child {
            border-bottom: none;
        }

        .mistakes-section__list li::before {
            content: '⚠';
            position: absolute;
            left: 0;
            color: #E53935;
            font-weight: 900;
            font-size: 20px;
        }

        .mistakes-section__cta {
            background: transparent;
            border: 2px solid #FFEB3B;
            color: #FFEB3B;
            box-shadow: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            display: inline-block;
            text-decoration: none;
            transition: all 0.3s ease;
            width: fit-content;
            font-size: 14px;
        }

        @media (max-width: 480px) {
            .mistakes-section__cta {
                padding: 12px 24px;
                width: 100%;
                text-align: center;
            }
        }

        .mistakes-section__cta:hover {
            background: #FFEB3B;
            color: #000;
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background: #000;
            color: #fff;
            padding: 70px 40px 30px;
            font-family: 'Inter', sans-serif;
            border-top: 2px solid rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 768px) {
            footer {
                padding: 50px 20px 20px;
            }
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 40px;
        }

        @media (max-width: 768px) {
            .footer-content {
                gap: 30px;
            }
        }

        .footer-section {
            flex: 1;
            min-width: 250px;
        }

        @media (max-width: 480px) {
            .footer-section {
                min-width: 100%;
            }
        }

        .footer-section h2 {
            font-size: 26px;
            font-weight: 900;
            color: #FFD600;
            margin-bottom: 15px;
        }

        @media (max-width: 480px) {
            .footer-section h2 {
                font-size: 22px;
            }
        }

        .footer-section h3 {
            font-size: 18px;
            font-weight: 700;
            color: #FFD600;
            margin-bottom: 15px;
        }

        @media (max-width: 480px) {
            .footer-section h3 {
                font-size: 16px;
            }
        }

        .footer-section p {
            color: #ccc;
            line-height: 1.7;
            font-size: 15px;
        }

        @media (max-width: 480px) {
            .footer-section p {
                font-size: 14px;
            }
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            line-height: 2;
        }

        .footer-section ul li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul li a:hover {
            color: #FFD600;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 50px;
            padding-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #888;
        }

        @media (max-width: 768px) {
            .footer-bottom {
                margin-top: 30px;
                font-size: 12px;
            }
        }

        /* Hero Wistia Video Styles - Vertical Format */
        .hero-video-vertical {
            flex: 0 0 280px;
            width: 280px;
            height: 500px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6), 0 0 0 3px rgba(255, 215, 0, 0.3);
            position: relative;
            background: #000;
        }

        @media (max-width: 968px) {
            .hero-video-vertical {
                flex: 0 0 260px;
                width: 260px;
                height: 460px;
                margin: 0 auto;
            }
        }

        @media (max-width: 640px) {
            .hero-video-vertical {
                flex: 0 0 240px;
                width: 240px;
                height: 420px;
            }
        }

        .wistia_responsive_padding {
            padding: 56.25% 0 0 0;
            position: relative;
        }

        .wistia_responsive_wrapper {
            height: 100%;
            left: 0;
            position: absolute;
            top: 0;
            width: 100%;
        }

        .wistia_embed {
            height: 100%;
            position: relative;
            width: 100%;
        }

        .wistia_swatch {
            height: 100%;
            left: 0;
            opacity: 0;
            overflow: hidden;
            position: absolute;
            top: 0;
            transition: opacity 200ms;
            width: 100%;
        }

        .wistia_swatch img {
            filter: blur(5px);
            height: 100%;
            object-fit: contain;
            width: 100%;
        }
        /* ===== DESKTOP NAV FIX: keep everything in ONE clean line ===== */
@media (min-width: 1025px) {
  .header-container{
    padding: 16px 28px;              /* tighter so nav has more usable room */
    gap: 18px;
  }

  .logo{
    white-space: nowrap;             /* never break the logo */
    flex: 0 0 auto;
  }

  nav{
    flex: 1 1 auto;                  /* let nav take remaining space */
    display: flex;
    justify-content: flex-end;        /* push links to the right */
  }

  .nav-links{
    flex-wrap: nowrap;               /* prevent wrapping */
    gap: 22px;                       /* reduce spacing */
    min-width: 0;
  }

  .nav-links li{
    flex: 0 0 auto;
  }

  .nav-links a{
    white-space: nowrap;             /* keep each item on a single line */
    font-size: 13px;                 /* slightly smaller */
    letter-spacing: 0.35px;          /* less “spread out” */
  }

  /* The long item: make it slightly tighter than others */
  .nav-links li:nth-child(3) a{
    font-size: 12px;
    letter-spacing: 0.15px;
  }

  .login-button{
    white-space: nowrap;
    padding: 9px 18px;               /* slightly tighter */
  }
}
/* ===== FIX LOGO CROWDING INTO NAV ===== */
@media (min-width: 1025px) {
  .header-container {
    gap: 40px; /* creates breathing room between logo & nav */
  }

  .logo {
    margin-right: 24px; /* push nav slightly right */
    white-space: nowrap;
  }

  nav {
    margin-left: auto; /* ensures nav stays right-aligned */
  }
}
    </style>
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="promo-bar">
        <span class="promo-text">ENJOY 10% OFF WHEN YOU SELF-SIGN-UP ONLINE TODAY!</span>
        <a href="{{ route('services') }}" class="promo-button">Our Services</a>
    </div>
    <div class="header-container">
        <div class="logo">Genius Credit Boutique</div>
        <div class="menu-toggle" id="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>

        <nav id="navbar">
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">HOME</a></li>
                <li><a href="{{ route('services') }}">SERVICES</a></li>
                 <li><a href="{{ route('Business') }}">PRE-APPROVALS/Busines Loans</a></li>
              
              
                <li><a href="{{ route('faq') }}">FAQ</a></li>
                  <li><a href="{{ route('team') }}">TEAM</a></li>
           <li><a href="{{ route('vlog') }}">Vlog Library</a></li>
                       <li><a href="{{ route('FreeD') }}">Free Downloads</a></li>

                <li><a href="{{ route('contact') }}" class="login-button">Contact Us</a></li>
            </ul>
        </nav>
    </div>
</header>
<style>
/* =========================
   HERO: CLEAN SPLIT + TRUE "COVER" WISTIA (NO BLACK BARS)
========================= */

/* section */
.hero.hero--split{
  min-height: 85vh;
  /* Side padding scales with the viewport so the copy never runs up against
     the edge on a wide screen. */
  padding: 110px clamp(24px, 6vw, 96px);
  text-align: left;
  border-bottom: 2px solid var(--accent-yellow);
  background:
    linear-gradient(to bottom, rgba(0,0,0,.70), rgba(0,0,0,.88)),
    url('{{ asset('images/back.jpg') }}') center/cover no-repeat;
}

/* grid */
.hero__layout{
  max-width: 1240px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: minmax(0,1fr) 360px; /* stable video column */
  gap: clamp(48px, 6vw, 96px);
  align-items: center;
}

.hero__copy{ max-width: 740px; }

/* tighten typography without fluff */
.hero__copy .kicker{
  display:inline-flex;
  align-items:center;
  gap:10px;
  font-weight: 700;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: rgba(255,255,255,.86);
  margin-bottom: 26px;
}
.hero__copy h1{
  margin: 0 0 22px;
  line-height: 1.06;
  font-size: clamp(34px, 4vw, 56px);
  letter-spacing: -1.2px;
}
.hero-subtitle{
  margin: 0 0 18px;
  font-size: 19px;
  line-height: 1.55;
  color: rgba(255,255,255,.9);
}
.hero-text{
  margin: 0 0 38px;
  max-width: 54ch;
  line-height: 1.7;
  color: rgba(255,255,255,.75);
}

/* buttons row */
.hero .cta{
  display:flex;
  gap: 16px;
  align-items:center;
  flex-wrap: wrap;
}

/* media column */
.hero__media{
  display:flex;
  justify-content:center;
  align-items:center;
}

/* vertical premium card */
.hero-video-vertical{
  width: 320px;
  height: 560px;
  border-radius: 18px;
  overflow: hidden;
  position: relative;
  background: #000;
  border: 2px solid rgba(255,235,59,.30);
  box-shadow:
    0 28px 70px rgba(0,0,0,.60),
    0 0 0 8px rgba(255,235,59,.06);
}

/* IMPORTANT: neutralize Wistia responsive padding wrappers inside this card */
.hero-video-vertical .wistia_responsive_padding,
.hero-video-vertical .wistia_responsive_wrapper{
  padding: 0 !important;
  position: absolute !important;
  inset: 0 !important;
  width: 100% !important;
  height: 100% !important;
}

/* make embed fill */
.hero-video-vertical .wistia_embed{
  position: absolute !important;
  inset: 0 !important;
  width: 100% !important;
  height: 100% !important;
}

/* REAL FIX: scale the iframe itself so it "covers" (kills top/bottom black bars) */
.hero-video-vertical .wistia_embed iframe{
  position: absolute !important;
  inset: 0 !important;
  width: 100% !important;
  height: 100% !important;
  transform: scale(1.14);
  transform-origin: center;
}

/* keep swatch as cover while loading */
.hero-video-vertical .wistia_swatch{
  position:absolute;
  inset:0;
  opacity:0;
  overflow:hidden;
  transition: opacity 200ms ease;
}
.hero-video-vertical .wistia_swatch img{
  width:100%;
  height:100%;
  object-fit: cover;
  filter: blur(6px);
  transform: scale(1.08);
}
/* CTA buttons: make them look premium + aligned */
.hero .cta{
  display: flex;
  gap: 14px;
  align-items: center;
  flex-wrap: wrap;
  margin-top: 22px;
}

/* force equal sizing + clean shape */
.hero .cta .btn{
  height: 52px;
  padding: 0 22px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  border-radius: 14px;
  font-weight: 800;
  letter-spacing: .01em;
  line-height: 1;
  min-width: 170px;          /* keeps both looking balanced */
  transition: transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease;
}

/* Primary: looks like a real CTA */
.hero .cta .btn-primary{
  background: var(--accent-yellow);
  color: #0b0b0b;
  box-shadow:
    0 14px 28px rgba(0,0,0,.35),
    0 0 0 6px rgba(255,235,59,.12);
  border: 1px solid rgba(255,235,59,.25);
}

/* Ghost: stronger, not cheap */
.hero .cta .btn-ghost{
  background: rgba(255,255,255,.04);
  color: rgba(255,255,255,.92);
  border: 1px solid rgba(255,255,255,.22);
  box-shadow: 0 10px 22px rgba(0,0,0,.25);
}

/* Hover / active states */
.hero .cta .btn:hover{
  transform: translateY(-1px);
}
/* Tighten copy-to-CTA alignment */
.hero .hero-text{
  margin-bottom: 14px !important; /* was too big */
}

/* Pull buttons up to align with text block */
.hero .cta{
  margin-top: 10px !important;   /* was 22px (too low) */
  justify-content: flex-start;
}

/* On centered layout keep centered */
@media (max-width: 1024px){
  .hero .cta{ justify-content: center; }
}

.hero .cta .btn-primary:hover{
  box-shadow:
    0 18px 34px rgba(0,0,0,.45),
    0 0 0 8px rgba(255,235,59,.16);
}

.hero .cta .btn-ghost:hover{
  background: rgba(255,255,255,.07);
  border-color: rgba(255,255,255,.35);
}

/* Focus for accessibility (looks premium) */
.hero .cta .btn:focus-visible{
  outline: none;
  box-shadow: 0 0 0 4px rgba(255,235,59,.30);
}

/* Mobile: full width buttons stacked cleanly */
@media (max-width: 640px){
  .hero .cta{
    flex-direction: column;
    gap: 12px;
    width: 100%;
  }
  .hero .cta .btn{
    width: 100%;
    min-width: 0;
  }
}

/* caption overlay (optional) */
.hero__media-caption{
  position: absolute;
  left: 12px;
  right: 12px;
  bottom: 12px;
  padding: 10px 12px;
  border-radius: 12px;
  font-weight: 600;
  font-size: 13px;
  color: rgba(255,255,255,.92);
  background: rgba(0,0,0,.55);
  border: 1px solid rgba(255,235,59,.22);
  backdrop-filter: blur(10px);
  pointer-events: none;
}

/* responsive stack */
@media (max-width: 1024px){
  .hero__layout{
    grid-template-columns: 1fr;
    text-align: center;
    gap: 34px;
  }
  .hero__copy{ margin: 0 auto; }
  .hero .cta{ justify-content: center; }
  .hero-video-vertical{ width: 300px; height: 530px; }
}

@media (max-width: 640px){
  .hero.hero--split{ padding: 78px 18px; min-height: auto; }
  .hero-video-vertical{ width: 260px; height: 470px; }
}
</style>

<!-- Hero Section with Wistia Video -->
<section class="hero hero--split">
  <div class="hero__layout">
    <!-- Left: Hero Text -->
    <div class="hero__copy">
      <span class="kicker">Over 25 Years of Results</span>

      <h1>Your Credit Repair Journey<br>Starts Here</h1>

      <p class="hero-subtitle">
        Fast, compliant, and transparent support to rebuild your score.
      </p>

      <p class="hero-text">
        Learn what impacts your credit, how disputes work, and the exact steps to get approved faster for cars,
        homes, and funding.
      </p>

      <div class="cta">
        <a href="{{ route('services') }}" class="btn btn-primary">Our Services</a>
        <a href="{{ route('contact') }}" class="btn btn-ghost">Free Consultation</a>
      </div>
    </div>

    <!-- Right: Wistia Video (Vertical Format) -->
    <aside class="hero__media">
      <div class="hero-video-vertical">
        <!-- keep videoFoam OFF here (it fights our fixed vertical crop) -->
        <div class="wistia_embed wistia_async_i9ekt4fre9 seo=true videoFoam=false" style="height:100%;width:100%">
          <div class="wistia_swatch">
            <img
              src="https://fast.wistia.com/embed/medias/i9ekt4fre9/swatch"
              alt=""
              aria-hidden="true"
              onload="this.parentNode.style.opacity=1;"
            />
          </div>
        </div>

        <!-- Optional caption -->
        <div class="hero__media-caption">Welcome to GCB (Click-Play)</div>
      </div>
    </aside>
  </div>
</section>


<!-- Introduction Videos Section -->
<section class="intro-videos-section">
    <div class="intro-videos-section__container">
        <div class="intro-videos-section__header">
            <h2 class="intro-videos-section__title">
                Welcome to <span>Genius Credit Boutique</span>
            </h2>
            <p class="intro-videos-section__description">
                Get to know our services, policies, and how we can help transform your credit journey
            </p>
        </div>

        <div class="intro-videos-section__grid">
            <!-- Video 1: Michael Eric Markland Introduction -->
            <div class="intro-video-card">
                <div class="intro-video-card__video">
                    <iframe 
                        src="https://www.youtube.com/embed/U1rVmcTg7jE?si=AoOx-gl0zNP7z6Lm" 
                        title="Meet Michael Eric Markland" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="intro-video-card__content">
                    <h3 class="intro-video-card__title">Meet Uncle Mike</h3>
                    <p class="intro-video-card__description">
                        Michael Eric Markland introduces Genius Credit Boutique and shares his commitment to helping you achieve financial freedom.
                    </p>
                </div>
            </div>

            <!-- Video 2: Our 3-Step Process -->
            <div class="intro-video-card">
                <div class="intro-video-card__video">
                    <iframe 
                        src="https://www.youtube.com/embed/gcJ7S9ogplY?si=p19KSGfoULKYc4Kg" 
                        title="How GCB Works" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="intro-video-card__content">
                    <h3 class="intro-video-card__title">Our 3-Step System</h3>
                    <p class="intro-video-card__description">
                        Our proven process explained: Setting up, reviewing, and covering all aspects of your credit repair.
                    </p>
                </div>
            </div>

            <!-- Video 3: 10 Important Facts -->
            <div class="intro-video-card">
                <div class="intro-video-card__video">
                    <iframe 
                        src="https://www.youtube.com/embed/gFN19Sk8JLg?si=mpvSelM7Lws7BzIM" 
                        title="10 Important Facts" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="intro-video-card__content">
                    <h3 class="intro-video-card__title">10 Important Facts About Credit</h3>
                    <p class="intro-video-card__description">
                        Master these principles and you'll understand credit better than 95% of people.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<div class="container">
    <!-- Section 1: Welcome -->
    <div class="video-section uncle-mike">
        <div class="video-content">
            <div class="video-wrapper-um" id="video1">
                <div class="video-placeholder-um">
                    <img src="{{ asset('images/kalu.jpg') }}" alt="Uncle Mike">
                </div>
            </div>
            <div class="content-wrapper">
                <span class="category-tag">Welcome Message</span>
                <h2>Meet <span>Uncle Mike</span></h2>
                <p class="video-description">
                    Hi, I'm Michael Eric Markland, aka Uncle Mike. For over 25 years, I've dedicated my career to helping people break free from bad credit and take control of their financial destiny. Welcome to Genius Credit Boutique.
                </p>
                <ul class="feature-list">
                    <li>25+ years of credit repair expertise</li>
                    <li>Personalized approach for every client</li>
                    <li>Proven track record of success</li>
                    <li>Your partner in financial freedom</li>
                </ul>
                <a href="{{ route('team') }}" class="cta-button">Meet Our Team</a>
            </div>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- Section 2: Understanding Credit Scores -->
    <section class="video-section credit-education-section">
  <div class="credit-education-section__wrapper">
    <span class="credit-education-section__tag">Credit Education</span>

    <div class="credit-education-section__grid">
      <!-- Left Content -->
      <div class="credit-education-section__content">
        <h2 class="credit-education-section__title">
          For the Ones Who've Tried Everything <span>and Are Tired</span>
        </h2>

        <p class="credit-education-section__description">
          If you're here, you're not starting from zero. You have already tried to fix your credit. You researched,
          disputed, followed advice, and maybe even trusted the wrong people. And yet, you are still stuck.
        </p>

        <p class="credit-education-section__description">
          Let's get something straight. There is nothing wrong with you. What you're feeling is not failure.
          It is frustration created by a broken system colliding with hardworking people.
        </p>

        <p class="credit-education-section__description">
          Credit recovery is not about tricks or luck. It is about education, structure, and disciplined execution.
          That is why Genius Credit Boutique exists, to guide you calmly, correctly, and with empathy.
        </p>

        <div class="credit-education-section__card">
          <h3 class="credit-education-section__card-title">What We Do Differently</h3>
          <ul class="credit-education-section__list">
            <li>Education first so you understand what is holding you back</li>
            <li>Structure with a clear plan instead of random tips</li>
            <li>Disciplined execution with consistent action</li>
            <li>Guidance with empathy, calm, correct, and no hype</li>
          </ul>
        </div>
      </div>

      <!-- Right Video -->
      <div class="credit-education-section__video">
        <iframe
          src="https://www.youtube.com/embed/QlDut3qRN8M?si=xzi2tfFpieD0Gnw-"
          title="Credit Education Video"
          frameborder="0"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen>
        </iframe>
      </div>
    </div>

    <div class="credit-education-section__cta-wrapper">
      <a href="{{ route('faq') }}" class="credit-education-section__cta">Learn More</a>
    </div>
  </div>
</section>


    <div class="section-divider"></div>

    <!-- Section 3: Psychology of Bad Credit -->
    <div class="video-section psychology-section">
        <div class="psychology-section__header">
            <span class="psychology-section__tag">Mindset Shift</span>
            <h2 class="psychology-section__title">The <span>Psychology</span> of Having Bad Credit</h2>
            <p class="psychology-section__description">
                Bad credit doesn't just affect your wallet — it affects your mental health, confidence, and opportunities. Understanding the emotional impact of credit problems is crucial to overcoming them.
            </p>
        </div>

        <div class="psychology-section__video">
            <iframe 
                width="560" 
                height="315" 
                src="https://www.youtube.com/embed/U4kfsVE2f98?si=W_8VAStK2QCJTiby" 
                title="YouTube video player" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
        </div>

        <div class="psychology-section__quote">
            <p>"Bad credit creates a cycle of shame and avoidance. Breaking that cycle starts with understanding that credit problems don't define your worth as a person."</p>
            <div class="psychology-section__quote-author">— Uncle Mike, Genius Credit Boutique</div>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- Section 4: From Bad to Good -->
    <div class="video-section transformation-section">
        <div class="transformation-section__grid">
            <!-- Video -->
            <div class="transformation-section__video">
                <iframe 
                    width="560" 
                    height="315" 
                    src="https://www.youtube.com/embed/bbMhwwLKCQQ?si=hm4ZMJssvXUt1Jx0" 
                    title="YouTube Shorts video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    allowfullscreen>
                </iframe>
            </div>

            <!-- Content -->
            <div class="transformation-section__content">
                <span class="transformation-section__tag">Transformation</span>
                <h2 class="transformation-section__title">
                    From <span>Bad Credit</span> to New Beginnings
                </h2>
                <p class="transformation-section__description">
                    Real transformation stories from real people. See how our clients went from denial letters to approval letters, from bad credit to financial freedom.
                </p>
                <ul class="transformation-section__list">
                    <li>Break free from the shame of bad credit</li>
                    <li>Rebuild your financial foundation</li>
                    <li>Open doors to new opportunities</li>
                    <li>Achieve the life you deserve</li>
                </ul>
                <a href="{{ route('contact') }}" class="transformation-section__cta">Start Your Journey</a>
            </div>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- Section 5: Credit Mistakes -->
    <div class="video-section mistakes-section">
        <div class="mistakes-section__grid">
            <!-- Content -->
            <div class="mistakes-section__content">
                <span class="mistakes-section__tag">Common Mistakes</span>
                <h2 class="mistakes-section__title">
                    The <span>Legal Trap</span> Hidden in Fine Print
                </h2>
                <p class="mistakes-section__description">
                    Many people unknowingly damage their credit by making simple mistakes. Learn the legal traps that creditors use and how to avoid them.
                </p>
                <ul class="mistakes-section__list">
                    <li>Logging into old debt accounts resets the statute of limitations</li>
                    <li>Responding to collection calls can restart the clock</li>
                    <li>Making small payments acknowledges the debt</li>
                    <li>Know your rights under the FDCPA</li>
                </ul>
                <a href="{{ route('contact') }}" class="mistakes-section__cta">Get Educated</a>
            </div>

            <!-- Video -->
            <div class="mistakes-section__video">
                <iframe 
                    width="560" 
                    height="315" 
                    src="https://www.youtube.com/embed/YvJqPBcQtw4?si=BeMdTngtQhCawVdN" 
                    title="YouTube Shorts video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- Section 6: Credit Repair Process -->
    <div class="video-section">
        <div class="video-full">
            <div class="content-wrapper">
                <span class="category-tag">Our Process</span>
                <h2>How Our <span>3-Step System</span> Works</h2>
                <p class="video-description">We've refined our credit repair process over 25 years to deliver fast, effective results. Here's exactly how we help you.</p>
            </div>
            <div class="video-wrapper" id="video8">
                <iframe 
                    width="560" 
                    height="315" 
                    src="https://www.youtube.com/embed/gcJ7S9ogplY?si=p19KSGfoULKYc4Kg" 
                    title="YouTube Shorts video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    allowfullscreen>
                </iframe>
            </div>

            <div class="info-box" style="margin-top: 40px;">
                <h3>Our Proven 3-Step Process</h3>
                <ul>
                    <li><strong>Step 1: Setting Up</strong> - Secure online portal for your information, free credit report pull</li>
                    <li><strong>Step 2: Review</strong> - Expert analysis, custom disputes to all 3 bureaus and sub-agencies</li>
                    <li><strong>Step 3: Covering All Aspects</strong> - We handle disputes while teaching you credit maintenance</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="section-divider"></div>

    <!-- Section 7: Service Packages -->
    <div class="video-grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-top:50px;">
        <!-- One Round Tester -->
        <div class="video-grid-item" style="background:#1a1a1a;padding:25px;border-radius:14px;box-shadow:0 4px 20px rgba(0,0,0,0.5);">
            <h3 style="color:#FFD600;margin-bottom:10px;">One Round Tester</h3>
            <p style="color:#ccc;margin-bottom:20px;">Perfect for testing the waters. See how our proven dispute process works with one round of comprehensive credit bureau challenges.</p>
            
            <div id="video4" 
                 onclick="loadVideo('video4', 'YOUR_VIDEO_ID_4')" 
                 style="position:relative;width:100%;border-radius:12px;overflow:hidden;cursor:pointer;height:230px;background:#000;">
                <img 
                    src="{{ asset('images/one.jpg') }}" 
                    alt="Video Thumbnail" 
                    style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;object-position:center;display:block;"
                >
            </div>
        </div>

        <!-- Start Up Package -->
        <div class="video-grid-item" style="background:#1a1a1a;padding:25px;border-radius:14px;box-shadow:0 4px 20px rgba(0,0,0,0.5);">
            <h3 style="color:#FFD600;margin-bottom:10px;">Start Up Package</h3>
            <p style="color:#ccc;margin-bottom:20px;">Our most popular option. Multiple rounds of disputes, credit monitoring, and personalized guidance to rebuild your credit effectively.</p>

            <div style="position:relative;width:100%;border-radius:12px;overflow:hidden;cursor:pointer;height:230px;background:#000;">
                <img 
                    src="{{ asset('images/start.jpg') }}" 
                    alt="Video Thumbnail" 
                    style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:contain;object-position:center;display:block;opacity:0.9;"
                >
            </div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 40px;">
        <a href="{{ route('services') }}" class="cta-button">View All Services</a>
    </div>

    <div class="section-divider"></div>

    <!-- CTA Banner -->
    <div class="cta-banner">
        <h2>Ready to Fix Your Credit?</h2>
        <p>Don't let bad credit hold you back another day. Join the thousands who've transformed their lives with Genius Credit Boutique.</p>
        <div class="button-group">
            <a href="{{ route('contact') }}" class="cta-button">Fix My Score Now</a>
            <a href="tel:718-926-7806" class="cta-button-secondary">Call (718) 926-7806</a>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="footer-content">
        <!-- Brand -->
        <div class="footer-section">
            <h2>GENIUS CREDIT BOUTIQUE</h2>
            <p>
                Fast, Effective, and Personalized Credit Repair.<br>
                Empowering clients with proven results and 25+ years of credit repair excellence.
            </p>
        </div>

        <!-- Quick Links -->
        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('team') }}">About Us</a></li>
                <li><a href="{{ route('services') }}">Services</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>

        <!-- Contact -->
        <div class="footer-section">
            <h3>Contact Info</h3>
            <p>
                W. Merrick Road<br>
                Valley Stream, New York, 11580<br>
                <strong>Phone:</strong> (718) 926-7806<br>
                <strong>Email:</strong> info@geniuscreditboutique.com
            </p>
        </div>
    </div>

    <div class="footer-bottom">
        &copy; 2025 Genius Credit Boutique. All Rights Reserved. | <span style="color:#FFD600;">25+ Years of Credit Repair Excellence</span>
    </div>
</footer>

<script>
    function loadVideo(elementId, videoId) {
        if (videoId && !videoId.startsWith('YOUR_VIDEO')) {
            const wrapper = document.getElementById(elementId);
            const iframe = document.createElement('iframe');
            iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
            iframe.width = '100%';
            iframe.height = '100%';
            iframe.frameBorder = '0';
            iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
            iframe.allowFullscreen = true;
            
            wrapper.innerHTML = '';
            wrapper.appendChild(iframe);
            wrapper.style.cursor = 'default';
        } else {
            alert('Video ID not configured.\n\nReplace "YOUR_VIDEO_ID_X" with your YouTube video ID.\nExample: dQw4w9WgXcQ from youtube.com/watch?v=dQw4w9WgXcQ');
        }
    }

    const menuToggle = document.getElementById('menu-toggle');
    const navbar = document.getElementById('navbar');

    menuToggle.addEventListener('click', () => {
        menuToggle.classList.toggle('active');
        navbar.classList.toggle('open');
    });
</script>

@include('partials.popup')
</body>
</html>