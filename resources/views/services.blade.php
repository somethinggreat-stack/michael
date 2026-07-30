<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Restoration Programs - Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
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
            overflow-x: hidden;
            position: relative;
        }

        /* Animated page background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 10% 20%, rgba(255, 235, 59, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 90% 80%, rgba(229, 57, 53, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(255, 235, 59, 0.02) 0%, transparent 60%);
            animation: pageBackgroundPulse 15s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        footer {
            background: #000;
            color: #fff;
            padding: 70px 40px 30px;
            font-family: 'Inter', sans-serif;
            border-top: 2px solid rgba(255,255,255,.1);
        }

        @media (max-width:768px) { 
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

        @media (max-width:768px) { 
            .footer-content { 
                gap: 30px; 
            } 
        }

        .footer-section { 
            flex: 1; 
            min-width: 250px; 
        }

        @media (max-width:480px) { 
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

        @media (max-width:480px) { 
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

        @media (max-width:480px) { 
            .footer-section h3 { 
                font-size: 16px; 
            } 
        }

        .footer-section p {
            color: #ccc;
            line-height: 1.7;
            font-size: 15px;
        }

        @media (max-width:480px) { 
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
            transition: color .3s;
        }

        .footer-section ul li a:hover { 
            color: #FFD600; 
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.1);
            margin-top: 50px;
            padding-top: 20px;
            text-align: center;
            font-size: 14px;
            color: #888;
        }

        @media (max-width:768px) { 
            .footer-bottom { 
                margin-top: 30px; 
                font-size: 12px; 
            } 
        }

        @keyframes pageBackgroundPulse {
            0%, 100% { 
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
            33% { 
                opacity: 0.8;
                transform: scale(1.1) rotate(5deg);
            }
            66% { 
                opacity: 0.9;
                transform: scale(1.05) rotate(-5deg);
            }
        }

        /* Diagonal wave lines moving across page */
        body::after {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                repeating-linear-gradient(
                    45deg,
                    transparent,
                    transparent 100px,
                    rgba(255, 235, 59, 0.02) 100px,
                    rgba(255, 235, 59, 0.02) 101px,
                    transparent 101px,
                    transparent 200px
                ),
                repeating-linear-gradient(
                    -45deg,
                    transparent,
                    transparent 100px,
                    rgba(229, 57, 53, 0.02) 100px,
                    rgba(229, 57, 53, 0.02) 101px,
                    transparent 101px,
                    transparent 200px
                );
            animation: pageDiagonalWaves 40s linear infinite;
            pointer-events: none;
            z-index: 0;
            opacity: 0.6;
        }

        @keyframes pageDiagonalWaves {
            0% { 
                transform: translate(0, 0) rotate(0deg);
            }
            100% { 
                transform: translate(200px, 200px) rotate(5deg);
            }
        }

        /* ========== ENHANCED SERVICES SECTION ========== */
        .services-wrapper {
            background: var(--primary-black);
            position: relative;
            overflow: hidden;
            padding: 120px 0;
        }

        /* Animated hexagon grid background */
        .services-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(30deg, rgba(255, 235, 59, 0.02) 12%, transparent 12.5%, transparent 87%, rgba(255, 235, 59, 0.02) 87.5%, rgba(255, 235, 59, 0.02)),
                linear-gradient(150deg, rgba(255, 235, 59, 0.02) 12%, transparent 12.5%, transparent 87%, rgba(255, 235, 59, 0.02) 87.5%, rgba(255, 235, 59, 0.02)),
                linear-gradient(30deg, rgba(255, 235, 59, 0.02) 12%, transparent 12.5%, transparent 87%, rgba(255, 235, 59, 0.02) 87.5%, rgba(255, 235, 59, 0.02)),
                linear-gradient(150deg, rgba(255, 235, 59, 0.02) 12%, transparent 12.5%, transparent 87%, rgba(255, 235, 59, 0.02) 87.5%, rgba(255, 235, 59, 0.02));
            background-size: 80px 140px;
            background-position: 0 0, 0 0, 40px 70px, 40px 70px;
            animation: servicesGridFlow 40s linear infinite;
            opacity: 0.5;
        }

        @keyframes servicesGridFlow {
            0% { 
                transform: translateY(0) translateX(0);
                opacity: 0.4;
            }
            50% { 
                opacity: 0.6;
            }
            100% { 
                transform: translateY(140px) translateX(80px);
                opacity: 0.4;
            }
        }

        /* Large animated orb - top right */
        .services-wrapper::after {
            content: '';
            position: absolute;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(255, 235, 59, 0.08) 0%, rgba(255, 235, 59, 0.04) 30%, transparent 70%);
            top: -200px;
            right: -200px;
            border-radius: 50%;
            animation: servicesOrbFloat 20s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes servicesOrbFloat {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
                opacity: 0.6;
            }
            50% { 
                transform: translate(-100px, 100px) scale(1.1);
                opacity: 0.8;
            }
        }

        @keyframes servicesOrbFloat2 {
            0%, 100% { 
                transform: translate(0, 0) scale(1);
                opacity: 0.5;
            }
            50% { 
                transform: translate(100px, -80px) scale(1.15);
                opacity: 0.7;
            }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
            position: relative;
            z-index: 1;
        }

        /* ========== SECTION HEADERS ========== */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: 48px;
            font-weight: 900;
            margin-bottom: 16px;
            color: var(--text-white);
            letter-spacing: -1px;
        }

        .section-header h2 span {
            color: var(--accent-yellow);
        }

        .section-header p {
            font-size: 18px;
            color: var(--text-gray);
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* ========== ONBOARDING SECTION ========== */
        .onboarding-section {
            background: linear-gradient(145deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 2px solid var(--border-gray);
            border-radius: 24px;
            padding: 50px;
            margin-bottom: 80px;
            position: relative;
            overflow: hidden;
        }

        .onboarding-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 70% 30%, rgba(255, 235, 59, 0.05) 0%, transparent 60%);
            pointer-events: none;
        }

        .onboarding-section h2 {
            font-size: 36px;
            font-weight: 900;
            color: var(--accent-yellow);
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }

        .onboarding-content {
            position: relative;
            z-index: 1;
        }

        .onboarding-price {
            font-size: 32px;
            font-weight: 900;
            color: var(--text-white);
            margin-bottom: 20px;
        }

        .onboarding-features {
            list-style: none;
            margin-bottom: 30px;
        }

        .onboarding-features li {
            padding: 10px 0 10px 36px;
            position: relative;
            font-size: 16px;
            color: var(--text-gray);
        }

        .onboarding-features li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--accent-yellow);
            font-weight: 900;
            font-size: 20px;
        }

        .highlight-box {
            background: rgba(255, 235, 59, 0.1);
            border: 2px solid var(--accent-yellow);
            border-radius: 16px;
            padding: 24px;
            margin-top: 24px;
            margin-bottom: 32px;
        }

        .highlight-box h4 {
            font-size: 20px;
            font-weight: 800;
            color: var(--accent-yellow);
            margin-bottom: 16px;
        }

        .highlight-box ul {
            list-style: none;
        }

        .highlight-box ul li {
            padding: 8px 0 8px 28px;
            position: relative;
            font-size: 15px;
            color: var(--text-gray);
        }

        .highlight-box ul li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: var(--accent-yellow);
            font-size: 24px;
            line-height: 1;
        }

        /* Button for onboarding section */
        .onboarding-button {
            display: inline-block;
            padding: 18px 48px;
            background: linear-gradient(135deg, var(--accent-red) 0%, #c62828 100%);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 8px 24px rgba(229, 57, 53, 0.3);
            transition: all 0.4s ease;
        }

        .onboarding-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(229, 57, 53, 0.5);
        }

        /* ========== ENHANCED SERVICE CARDS - NOW VERTICAL ========== */
        .services-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 36px;
            margin-bottom: 80px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .services-grid-2col {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 36px;
            margin-bottom: 80px;
        }

        .tester-container {
            max-width: 900px;
            margin: 0 auto 80px;
        }

        .service-card {
            background: linear-gradient(145deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 2px solid var(--border-gray);
            border-radius: 24px;
            padding: 44px;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 620px;
            transition: all 0.4s ease;
        }

        .service-card:hover {
            transform: translateY(-8px);
            border-color: var(--accent-yellow);
            box-shadow: 0 20px 60px rgba(255, 235, 59, 0.2);
        }

        .service-icon {
            font-size: 64px;
            margin-bottom: 24px;
            display: block;
            filter: drop-shadow(0 4px 12px rgba(255, 235, 59, 0.3));
        }

        .service-card h3 {
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 16px;
            color: var(--accent-yellow);
            letter-spacing: -0.5px;
        }

        .service-price {
            font-size: 32px;
            font-weight: 900;
            color: var(--text-white);
            margin-bottom: 20px;
            background: linear-gradient(135deg, #ffffff, #e0e0e0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .service-subtitle {
            font-size: 14px;
            color: var(--accent-yellow);
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
        }

        .service-who-for {
            font-size: 15px;
            color: var(--text-gray);
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .service-why-works {
            font-size: 15px;
            color: var(--text-gray);
            line-height: 1.8;
            margin-bottom: 24px;
            flex-grow: 1;
        }

        .service-features {
            list-style: none;
            margin-bottom: 32px;
        }

        .service-features li {
            padding: 10px 0;
            padding-left: 36px;
            position: relative;
            font-size: 14px;
            color: var(--text-gray);
            transition: all 0.3s ease;
        }

        .service-features li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: var(--accent-yellow);
            font-weight: 900;
            font-size: 20px;
        }

        .service-button {
            display: block;
            padding: 16px 32px;
            background: linear-gradient(135deg, var(--accent-red) 0%, #c62828 100%);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: auto;
            box-shadow: 0 8px 24px rgba(229, 57, 53, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
        }

        .service-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(229, 57, 53, 0.5);
        }

        .popular-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--accent-red) 0%, #c62828 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            box-shadow: 0 8px 24px rgba(229, 57, 53, 0.4);
            z-index: 10;
        }

        .upgrade-note {
            font-style: italic;
            font-size: 14px;
            color: var(--text-gray);
            margin-top: 12px;
        }

        /* ========== TRANSITION SECTION ========== */
        .transition-section {
            background: rgba(255, 235, 59, 0.05);
            border: 2px solid var(--accent-yellow);
            border-radius: 24px;
            padding: 50px;
            margin-bottom: 80px;
            text-align: center;
        }

        .transition-section h3 {
            font-size: 32px;
            font-weight: 900;
            color: var(--accent-yellow);
            margin-bottom: 20px;
        }

        .transition-section p {
            font-size: 17px;
            color: var(--text-gray);
            line-height: 1.8;
            max-width: 900px;
            margin: 0 auto;
        }

        /* ========== ADD-ONS SECTION ========== */
        .addons-section {
            background: linear-gradient(145deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 2px solid var(--border-gray);
            border-radius: 24px;
            padding: 50px;
            margin-bottom: 80px;
        }

        .addons-section h2 {
            font-size: 36px;
            font-weight: 900;
            color: var(--accent-yellow);
            margin-bottom: 40px;
            text-align: center;
        }

        .addons-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .addon-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-gray);
            border-radius: 16px;
            padding: 28px;
            transition: all 0.3s ease;
            /* Column so the buy button can be pushed to the bottom and the
               three cards line up despite different description lengths. */
            display: flex;
            flex-direction: column;
        }

        .addon-item:hover {
            border-color: var(--accent-yellow);
            background: rgba(255, 235, 59, 0.05);
        }

        .addon-item h4 {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-white);
            margin-bottom: 12px;
        }

        .addon-price {
            font-size: 24px;
            font-weight: 900;
            color: var(--accent-yellow);
            margin-bottom: 12px;
        }

        .addon-description {
            font-size: 14px;
            color: var(--text-gray);
            line-height: 1.7;
        }

        .addon-button {
            display: block;
            margin-top: auto;
            padding: 13px 20px;
            background: transparent;
            border: 2px solid var(--accent-yellow);
            border-radius: 8px;
            color: var(--accent-yellow);
            font-size: 14px;
            font-weight: 800;
            text-align: center;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            transition: all 0.25s ease;
        }

        .addon-button:hover {
            background: var(--accent-yellow);
            color: var(--primary-black);
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(255, 235, 59, 0.3);
        }

        .standalone-offer {
            background: rgba(229, 57, 53, 0.1);
            border: 2px solid var(--accent-red);
            border-radius: 16px;
            padding: 32px;
            margin-top: 30px;
        }

        .standalone-offer h4 {
            font-size: 24px;
            font-weight: 900;
            color: var(--accent-red);
            margin-bottom: 12px;
        }

        .standalone-offer .addon-price {
            color: var(--accent-red);
        }

        /* ========== ADDITIONAL SERVICES ========== */
        .additional-services {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 32px;
            margin-bottom: 80px;
        }

        .additional-service-card {
            background: linear-gradient(145deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 2px solid var(--border-gray);
            border-radius: 24px;
            padding: 40px;
            transition: all 0.4s ease;
        }

        .additional-service-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-yellow);
            box-shadow: 0 15px 45px rgba(255, 235, 59, 0.15);
        }

        .additional-service-card h3 {
            font-size: 28px;
            font-weight: 900;
            color: var(--accent-yellow);
            margin-bottom: 16px;
        }

        .additional-service-card .service-price {
            margin-bottom: 20px;
        }

        .additional-service-card p {
            font-size: 15px;
            color: var(--text-gray);
            line-height: 1.8;
        }

        /* ========== TIMELINES SECTION ========== */
        .timelines-section {
            background: linear-gradient(145deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 2px solid var(--border-gray);
            border-radius: 24px;
            padding: 50px;
            margin-bottom: 80px;
        }

        .timelines-section h2 {
            font-size: 36px;
            font-weight: 900;
            color: var(--accent-yellow);
            margin-bottom: 40px;
            text-align: center;
        }

        .timelines-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .timeline-item {
            text-align: center;
            padding: 28px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 16px;
            border: 1px solid var(--border-gray);
        }

        .timeline-icon {
            font-size: 48px;
            margin-bottom: 16px;
            display: block;
        }

        .timeline-item h4 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 12px;
        }

        .timeline-item p {
            font-size: 15px;
            color: var(--text-gray);
            line-height: 1.6;
        }

        /* ========== ENHANCED CTA SECTION ========== */
        .cta-section {
            background: linear-gradient(135deg, var(--accent-red) 0%, #c62828 100%);
            padding: 100px 60px;
            text-align: center;
            border-radius: 32px;
            box-shadow: 
                0 30px 90px rgba(229, 57, 53, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            margin-bottom: 120px;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
            animation: ctaRotate 20s linear infinite;
        }

        @keyframes ctaRotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .cta-section::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 235, 59, 0.2) 0%, transparent 70%);
            animation: float 8s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-30px); }
        }

        .cta-section-content {
            position: relative;
            z-index: 1;
        }

        .cta-section h2 {
            font-size: 52px;
            font-weight: 900;
            margin-bottom: 24px;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            letter-spacing: -1px;
        }

        .cta-section p {
            font-size: 20px;
            margin-bottom: 48px;
            max-width: 650px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.95;
            line-height: 1.8;
        }

        .button-group {
            display: flex;
            gap: 24px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-button {
            padding: 20px 52px;
            background: var(--text-white);
            color: var(--accent-red);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .cta-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(229, 57, 53, 0.1);
            transform: translate(-50%, -50%);
            transition: width 0.6s ease, height 0.6s ease;
        }

        .cta-button:hover::before {
            width: 300px;
            height: 300px;
        }

        .cta-button:hover {
            transform: translateY(-6px) scale(1.05);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .cta-button-secondary {
            background: transparent;
            border: 3px solid var(--accent-yellow);
            color: var(--accent-yellow);
            padding: 18px 48px;
        }

        .cta-button-secondary:hover {
            background: var(--accent-yellow);
            color: var(--primary-black);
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

        .promo-text {
            color: var(--accent-yellow);
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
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

        .logo {
            font-size: 24px;
            font-weight: 900;
            color: #d32f2f;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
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

        .login-button:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(229, 57, 53, 0.4);
        }

        .discount-badge {
            display: inline-block;
            background: var(--primary-black);
            border: 3px solid var(--accent-yellow);
            color: white;
            padding: 16px 40px;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 20px;
            box-shadow: 
                0 0 30px rgba(255, 235, 59, 0.3),
                inset 0 0 20px rgba(255, 235, 59, 0.1);
            animation: discountGlow 2s ease-in-out infinite;
            position: relative;
            overflow: hidden;
        }

        .discount-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 235, 59, 0.2),
                transparent
            );
            animation: discountSlide 3s linear infinite;
        }

        .discount-badge::after {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--accent-yellow), var(--accent-red), var(--accent-yellow));
            border-radius: 16px;
            z-index: -1;
            opacity: 0;
            animation: discountBorderGlow 2s ease-in-out infinite;
        }

        .discount-badge .percentage {
            color: var(--accent-yellow);
            font-size: 22px;
            font-weight: 900;
            text-shadow: 0 0 10px rgba(255, 235, 59, 0.5);
        }

        .discount-badge .text {
            color: var(--text-white);
            font-weight: 600;
        }

        @keyframes discountGlow {
            0%, 100% {
                box-shadow: 
                    0 0 30px rgba(255, 235, 59, 0.3),
                    inset 0 0 20px rgba(255, 235, 59, 0.1);
                border-color: var(--accent-yellow);
            }
            50% {
                box-shadow: 
                    0 0 50px rgba(255, 235, 59, 0.5),
                    inset 0 0 30px rgba(255, 235, 59, 0.2);
                border-color: #fff176;
            }
        }

        @keyframes discountSlide {
            0% {
                left: -100%;
            }
            100% {
                left: 200%;
            }
        }

        @keyframes discountBorderGlow {
            0%, 100% {
                opacity: 0;
            }
            50% {
                opacity: 0.6;
            }
        }

        /* ========== HERO SECTION ========== */
        .hero--video {
            position: relative;
            padding: 120px 40px 90px;
            background: #000;
            overflow: hidden;
            min-height: 600px;
            display: flex;
            align-items: center;
        }

        .hero--video::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 235, 59, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 50%, rgba(229, 57, 53, 0.08) 0%, transparent 50%);
            animation: heroBackgroundPulse 8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes heroBackgroundPulse {
            0%, 100% { 
                opacity: 0.6;
            }
            50% { 
                opacity: 1;
            }
        }

        .hero-inner {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            position: relative;
            z-index: 2;
            width: 100%;
        }

        .hero-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 0;
        }

        .hero-content h1 {
            font-size: clamp(42px, 5vw, 64px);
            font-weight: 900;
            margin-bottom: 8px;
            line-height: 1.1;
            color: var(--text-white);
        }

        .hero-content h1 span {
            color: var(--accent-yellow);
        }

        .hero-subtitle {
            margin-top: 24px;
            max-width: 550px;
            color: #d1d1d1;
            line-height: 1.8;
            font-size: 17px;
        }

        .hero-fire {
            font-size: 36px;
            margin-bottom: 16px;
            display: inline-block;
            animation: fireFlicker 2s ease-in-out infinite;
        }

        @keyframes fireFlicker {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .hero-tagline {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 24px;
            line-height: 1.3;
            color: var(--text-white);
        }

        .hero-bullets {
            list-style: none;
            margin: 28px 0;
        }

        .hero-bullets li {
            padding: 10px 0;
            font-size: 17px;
            font-weight: 600;
            padding-left: 32px;
            position: relative;
            color: var(--text-white);
        }

        .hero-bullets li::before {
            content: '●';
            position: absolute;
            left: 0;
            color: var(--accent-yellow);
            font-size: 22px;
        }

        .hero-emphasis {
            font-size: 20px;
            font-weight: 800;
            color: var(--accent-yellow);
            margin-top: 28px;
            padding: 16px 24px;
            background: rgba(255, 235, 59, 0.1);
            border-left: 4px solid var(--accent-yellow);
            border-radius: 8px;
            display: inline-block;
            /* It is an <a> now — it always looked like a button but was a div. */
            text-decoration: none;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .hero-emphasis:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 26px rgba(255, 204, 0, .3);
        }

        .hero-video {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .video-thumb-wrapper {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            height: 0;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 
                0 20px 60px rgba(0,0,0,0.6),
                0 0 0 2px rgba(255, 235, 59, 0.2),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: all 0.4s ease;
            background: #1a1a1a;
        }

        .video-thumb-wrapper:hover {
            transform: translateY(-8px);
            box-shadow: 
                0 30px 80px rgba(0,0,0,0.7),
                0 0 0 3px rgba(255, 235, 59, 0.4),
                inset 0 0 0 1px rgba(255, 255, 255, 0.2);
        }

        .video-thumb-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 16px;
        }

        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: rgba(255, 235, 59, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 10px 40px rgba(255, 235, 59, 0.4),
                0 0 0 8px rgba(255, 235, 59, 0.1);
            transition: all 0.4s ease;
        }

        .video-thumb-wrapper:hover .play-button {
            transform: translate(-50%, -50%) scale(1.15);
            box-shadow: 
                0 15px 50px rgba(255, 235, 59, 0.6),
                0 0 0 12px rgba(255, 235, 59, 0.2);
            background: rgba(255, 235, 59, 1);
        }

        .play-icon {
            width: 0;
            height: 0;
            border-left: 28px solid #000;
            border-top: 18px solid transparent;
            border-bottom: 18px solid transparent;
            margin-left: 8px;
        }

        .service-hero h1 {
            font-size: 48px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .hero-tagline {
            font-size: 18px;
            opacity: 0.9;
        }

        .hero-bullets li {
            font-size: 16px;
        }

        .hero-emphasis {
            background: linear-gradient(90deg, #ffcc00, #ff9900);
            color: #000;
            padding: 12px 18px;
            border-radius: 10px;
            display: inline-block;
            font-weight: 700;
            margin-top: 16px;
        }

        .btn-primary {
            background: #ffcc00;
            color: #000;
            padding: 14px 26px;
            border-radius: 10px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        /* ========== MOBILE RESPONSIVE STYLES ========== */
        
        /* Desktop nav fix */
        @media (min-width: 1025px) {
            .header-container {
                padding: 16px 28px;
                gap: 40px;
            }

            .logo {
                white-space: nowrap;
                flex: 0 0 auto;
                margin-right: 24px;
            }

            nav {
                flex: 1 1 auto;
                display: flex;
                justify-content: flex-end;
                margin-left: auto;
            }

            .nav-links {
                flex-wrap: nowrap;
                gap: 22px;
                min-width: 0;
            }

            .nav-links li {
                flex: 0 0 auto;
            }

            .nav-links a {
                white-space: nowrap;
                font-size: 13px;
                letter-spacing: 0.35px;
            }

            .nav-links li:nth-child(3) a {
                font-size: 12px;
                letter-spacing: 0.15px;
            }

            .login-button {
                white-space: nowrap;
                padding: 9px 18px;
            }
        }

        /* Responsive Menu Behavior */
        @media (max-width: 1024px) {
            .menu-toggle { 
                display: flex; 
            }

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

            .header-container {
                padding: 15px 20px;
            }

            .logo {
                font-size: 18px;
            }

            .promo-bar {
                padding: 10px 15px;
            }

            .promo-text {
                font-size: 12px;
                display: block;
                margin-bottom: 10px;
            }

            .promo-button {
                margin-left: 0;
                font-size: 12px;
                padding: 6px 16px;
            }
        }

        /* Tablet and below - 968px */
        @media (max-width: 968px) {
            .container {
                padding: 0 20px;
            }

            .services-wrapper {
                padding: 60px 0;
            }

            .section-header h2 {
                font-size: 32px;
            }

            .section-header p {
                font-size: 16px;
            }

            /* Hero Section Mobile */
            .hero--video {
                padding: 80px 20px 60px;
                min-height: auto;
            }
            
            .hero-inner {
                grid-template-columns: 1fr;
                gap: 40px;
                text-align: center;
                margin-top: 0;
            }

            .hero-content {
                align-items: center;
                padding: 20px 0;
            }

            .hero-subtitle {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-content h1 {
                font-size: 32px;
            }

            .hero-tagline {
                font-size: 20px;
            }

            .hero-bullets {
                text-align: left;
                max-width: 100%;
            }

            .hero-bullets li {
                font-size: 15px;
            }

            .hero-emphasis {
                font-size: 16px;
                padding: 12px 20px;
                display: block;
                text-align: center;
            }

            /* Video Section - CRITICAL FIX */
            .hero-video {
                width: 100%;
                display: block;
            }

            .video-thumb-wrapper {
                width: 100%;
                max-width: 100%;
            }

            .play-button {
                width: 70px;
                height: 70px;
            }

            .play-icon {
                border-left: 22px solid #000;
                border-top: 14px solid transparent;
                border-bottom: 14px solid transparent;
            }

            /* Service Cards */
            .services-grid,
            .services-grid-2col,
            .additional-services {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .tester-container {
                max-width: 100%;
            }

            .service-card {
                min-height: auto;
                padding: 32px 24px;
            }

            .service-card h3 {
                font-size: 24px;
            }

            .service-price {
                font-size: 28px;
            }

            .service-icon {
                font-size: 48px;
            }

            /* Add-ons Grid */
            .addons-grid,
            .timelines-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            /* Sections */
            .onboarding-section,
            .addons-section,
            .timelines-section,
            .transition-section {
                padding: 40px 24px;
                border-radius: 16px;
            }

            .onboarding-section h2,
            .addons-section h2,
            .timelines-section h2 {
                font-size: 28px;
            }

            .onboarding-price {
                font-size: 24px;
            }

            .transition-section h3 {
                font-size: 26px;
            }

            .transition-section p {
                font-size: 15px;
            }

            /* CTA Section */
            .cta-section {
                padding: 60px 30px;
                border-radius: 24px;
                margin-bottom: 80px;
            }

            .cta-section h2 {
                font-size: 32px;
            }

            .cta-section p {
                font-size: 16px;
            }

            .button-group {
                flex-direction: column;
                gap: 16px;
            }

            .cta-button {
                width: 100%;
                padding: 18px 32px;
                font-size: 14px;
            }

            .discount-badge {
                font-size: 14px;
                padding: 12px 28px;
            }
            
            .discount-badge .percentage {
                font-size: 18px;
            }

            /* Additional Service Cards */
            .additional-service-card {
                padding: 32px 24px;
            }

            .additional-service-card h3 {
                font-size: 24px;
            }
        }

        /* Mobile - 480px and below */
        @media (max-width: 480px) {
            .logo {
                font-size: 16px;
            }

            .login-button {
                padding: 8px 20px;
                font-size: 13px;
            }

            .hero--video {
                padding: 60px 16px 40px;
            }

            .hero-content h1 {
                font-size: 28px;
            }

            .hero-tagline {
                font-size: 18px;
            }

            .hero-bullets li {
                font-size: 14px;
                padding-left: 28px;
            }

            .hero-bullets li::before {
                font-size: 18px;
            }

            .hero-subtitle {
                font-size: 15px;
            }

            .hero-emphasis {
                font-size: 14px;
                padding: 10px 16px;
            }

            .play-button {
                width: 60px;
                height: 60px;
            }

            .play-icon {
                border-left: 20px solid #000;
                border-top: 12px solid transparent;
                border-bottom: 12px solid transparent;
            }

            .service-card {
                padding: 28px 20px;
            }

            .service-card h3 {
                font-size: 22px;
            }

            .service-price {
                font-size: 24px;
            }

            .service-icon {
                font-size: 42px;
            }

            .service-button {
                padding: 14px 24px;
                font-size: 12px;
            }

            .onboarding-section,
            .addons-section,
            .timelines-section,
            .transition-section {
                padding: 32px 20px;
            }

            .onboarding-section h2,
            .addons-section h2,
            .timelines-section h2 {
                font-size: 24px;
            }

            .onboarding-price {
                font-size: 22px;
            }

            .onboarding-button {
                width: 100%;
                padding: 16px 32px;
                font-size: 13px;
            }

            .section-header h2 {
                font-size: 28px;
            }

            .section-header p {
                font-size: 15px;
            }

            .discount-badge {
                padding: 10px 18px;
                font-size: 12px;
            }

            .cta-section {
                padding: 50px 24px;
            }

            .cta-section h2 {
                font-size: 28px;
            }

            .cta-section p {
                font-size: 15px;
            }

            .cta-button {
                padding: 16px 28px;
                font-size: 13px;
            }

            .addon-item,
            .timeline-item {
                padding: 24px 20px;
            }

            .addon-item h4 {
                font-size: 18px;
            }

            .addon-price {
                font-size: 20px;
            }

            .timeline-icon {
                font-size: 40px;
            }

            .timeline-item h4 {
                font-size: 16px;
            }

            .additional-service-card {
                padding: 28px 20px;
            }

            .popular-badge {
                top: 12px;
                right: 12px;
                padding: 6px 16px;
                font-size: 10px;
            }
        }

        /* Extra small devices - 360px and below */
        @media (max-width: 360px) {
            .hero-content h1 {
                font-size: 24px;
            }

            .section-header h2 {
                font-size: 24px;
            }

            .cta-section h2 {
                font-size: 24px;
            }

            .service-card h3,
            .additional-service-card h3 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="promo-bar">
            <span class="promo-text">ENJOY 10% OFF WHEN YOU SELF-SIGN-UP ONLINE TODAY!</span>
            <a href="#services-wrapper" class="promo-button">Our Services</a>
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
                    <li><a href="{{ route('Business') }}">PRE-APPROVALS/Business Loans</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                    <li><a href="{{ route('team') }}">TEAM</a></li>
                    <li><a href="{{ route('vlog') }}">Vlog Library</a></li>
                    <li><a href="{{ route('FreeD') }}">Free Downloads</a></li>
                    <li><a href="{{ route('contact') }}" class="login-button">Contact Us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero Section with Video -->
    <section class="hero--video service-hero">
        <div class="hero-inner">
            <!-- LEFT: Content -->
            <div class="hero-content">
                <h1>Professional Credit Repair Services</h1>

                <div class="hero-tagline">
                    Real Credit Repair Built on Proof, Not Promises
                </div>

                <ul class="hero-bullets">
                    <li>✔ Start With Verified Results</li>
                    <li>✔ No Long-Term Contracts</li>
                    <li>✔ Guided Step-By-Step Process</li>
                </ul>

                <p class="hero-subtitle">
                    Credit repair should never feel like <strong>guessing or gambling</strong>.<br>
                    At <strong>Genius Credit Boutique</strong>, we prove results first,  
                    <span style="color: var(--accent-yellow); font-weight:600;">then</span> scale your success.
                </p>

                <a href="{{ route('checkout.show', 'tester') }}" class="hero-emphasis">
                    START WITH OUR $229 PROOF-BASED TESTER PROGRAM
                </a>
            </div>

            <!-- RIGHT: Video -->
            <div class="hero-video">
                <div class="video-thumb-wrapper"
                    onclick="this.innerHTML='<iframe src=\'https://www.youtube.com/embed/0f-DSIXe_Js?autoplay=1&rel=0&modestbranding=1\' frameborder=\'0\' allow=\'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture\' allowfullscreen style=\'position:absolute; top:0; left:0; width:100%; height:100%; border-radius:16px; border:0;\'></iframe>'">

                    <img src="{{ asset('images/thumb.jpg') }}" alt="GCB Credit Repair Overview">

                    <div class="play-button">
                        <div class="play-icon"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <div class="services-wrapper" id="services-wrapper">
        <!-- Additional animated orb - bottom left -->
        <div style="position: absolute; width: 700px; height: 700px; background: radial-gradient(circle, rgba(229, 57, 53, 0.06) 0%, rgba(229, 57, 53, 0.03) 30%, transparent 70%); bottom: -250px; left: -250px; border-radius: 50%; animation: servicesOrbFloat2 25s ease-in-out infinite; pointer-events: none;"></div>
        
        <div class="container">
            <!-- STEP 1: THE TESTER -->
            <div class="section-header">
                <h2>STEP 1: <span>THE ONLY WAY TO START</span></h2>
                <p>Experience the process. See real results. Then decide your path forward.</p>
            </div>

            <div class="tester-container">
                <!-- ONE-ROUND TESTER -->
                <div class="service-card" style="max-width: 100%;">
                    <span class="service-icon">🎯</span>
                    <h3>THE TESTER</h3>
                    <div class="service-subtitle">Proof-of-Process</div>
                    <div class="service-price">$229 One-Time</div>
                    
                    <p class="service-who-for">
                        <strong>Who this is for:</strong> Cautious, Skeptical, or First-Time-Clients who want to see the process work before committing to the Long Term.
                    </p>
                    
                    <p class="service-why-works">
                        <strong>What is it?:</strong> Trust is earned. This option allows clients to experience the process without pressure.
                    </p>
                    
                    <ul class="service-features">
                        <li>One-Round of Aggressive Dispute</li>
                        <li>One-Backup-Round (if escalation is required)</li>
                        <li>Real Deletions, Fast Bureau Responses</li>
                        <li>No Long-Term Obligation</li>
                        <li>Upgrade Credit applied forward</li>
                    </ul>
                    
                    <div style="margin-top: auto; padding-top: 20px; border-top: 1px solid var(--border-gray);">
                        <p style="font-size: 14px; color: var(--accent-yellow); font-weight: 700; margin-bottom: 8px;">The Value:</p>
                        <p style="font-size: 14px; color: var(--text-gray);">Trust is earned.</p>
                    </div>
                    
                    <a href="{{ route('checkout.show', 'tester') }}" class="service-button" style="margin-top: 20px;">START WITH THE TESTER-PROGRAM TODAY</a>
                </div>
            </div>

            <!-- WHAT HAPPENS AFTER THE TESTER -->
            <div class="transition-section">
                <h3>WHAT HAPPENS AFTER THE TESTER</h3>
                <p>
                    Once your Tester round is complete, We review your file and Recommend the correct path forward.
                    <strong style="color: var(--accent-yellow);">No guess work. No self-diagnosis. We guide you.</strong>
                </p>
            </div>

            <!-- CORE CREDIT RESTORATION PROGRAMS - NOW VERTICAL -->
            <div class="section-header">
                <h2>Your Path <span>Forward</span></h2>
                <p>Choose the program designed for your specific credit repair goals and timeline.</p>
            </div>

            <div class="services-grid">
                <!-- THE CHOPPER -->
                <div class="service-card">
                    <span class="popular-badge">✅ Most Popular</span>
                    <span class="service-icon">✂️</span>
                    <h3>THE CHOPPER</h3>
                    <div class="service-subtitle">✔ Steady Rebuild Plan</div>
                    <div class="service-price">$375 Setup + $115 / Month</div>
                    
                    <ul class="service-features">
                        <li>Ongoing Dispute rounds continue until credit is clean</li>
                        <li>Structured pressure — not chaos</li>
                        <li>Predictable monthly investment</li>
                        <li>Designed for long-term success</li>
                    </ul>
                    
                    <a href="{{ route('checkout.show', 'chopper') }}" class="service-button">START THE CHOPPER NOW</a>
                </div>

                <!-- ALL-OUT-BLITZ -->
                <div class="service-card">
                    <span class="service-icon">⚡</span>
                    <h3>ALL-OUT-BLITZ</h3>
                    <div class="service-subtitle">A 90-Day Accelerated Program</div>
                    <div class="service-price">$895 Flat Rate</div>
                    <p style="font-size: 13px; color: var(--text-gray); margin-bottom: 20px;">($1195-Value)</p>
                    
                    <p class="service-who-for">
                        <strong>⚠️ BUILT FOR URGENCY</strong><br>
                        For Clients facing Hard Deadlines — Mortgage Approvals, Auto Purchases, Quick-Funding Fixes.
                    </p>
                    
                    <p class="service-why-works">
                        <strong>Why this works:</strong>
                    </p>
                    
                    <ul class="service-features">
                        <li>6-8 Compressed Rounds of back to back Disputes</li>
                        <li>Front-Of-The-Line Processing</li>
                        <li>Multi-layer Escalation</li>
                        <li>Maximum effort, Minimum time</li>
                    </ul>
                    
                    <p style="font-size: 13px; color: var(--text-gray); font-style: italic; margin-top: 16px;">
                        This program is not for everyone —
                    </p>
                    
                    <a href="{{ route('report-review.show', 'blitz') }}" class="service-button">UPLOAD YOUR CREDIT REPORT FOR BLITZ REVIEW NOW!!!</a>
                </div>

                <!-- TSUNAMI -->
                <div class="service-card">
                    <span class="service-icon">🌊</span>
                    <h3>THE TSUNAMI</h3>
                    <div class="service-subtitle">Custom File Program</div>
                    <div class="service-price">Custom Pricing</div>
                    <p style="font-size: 13px; color: var(--text-gray); margin-bottom: 20px;">After Review</p>
                    
                    <p class="service-who-for">
                        <strong>FOR ADVANCED / COMPLEX FILES</strong>
                    </p>
                    
                    <p class="service-why-works">
                        Highly-complex, Non-standard Credit profiles requiring advanced Processing.
                    </p>
                    
                    <a href="{{ route('report-review.show', 'tsunami') }}" class="service-button" style="margin-top: auto;">UPLOAD YOUR CREDIT REPORT FOR TSUNAMI REVIEW</a>
                </div>
            </div>

            <!-- SEPARATE SECTION: Bankruptcy Rebuilder & Debt Negotiation -->
            <div class="section-header" style="margin-top: 60px;">
                <h2>Specialized <span>Services</span></h2>
                <p>Advanced support for specific financial challenges.</p>
            </div>

            <div class="additional-services">
                <div class="additional-service-card">
                    <h3>🧱 Bankruptcy Rebuilder</h3>
                    <div class="service-price">$475 Setup + $135 / Month</div>
                    <p>
                        Designed for Post-Bankruptcy-Recovery with structured rebuilding.
                    </p>
                    <a href="{{ route('checkout.show', 'bankruptcy-rebuilder') }}" class="service-button" style="margin-top: 20px;">Start My Credit Repair</a>
                </div>

                <div class="additional-service-card">
                    <h3>Debt Negotiation & Settlement</h3>
                    <div class="service-price">10% of savings created</div>
                    <p>
                        Clients only pay based on the amount successfully reduced. All settlements require client approval.
                    </p>
                    <a href="{{ route('report-review.show', 'debt-negotiation') }}" class="service-button" style="margin-top: 20px;">UPLOAD YOUR CREDIT REPORT FOR REVIEW</a>
                </div>
            </div>

            <!-- SPECIALTY DISPUTES & ADD-ONS SECTION -->
            <div class="addons-section">
                <h2>Specialty Disputes & Add-Ons</h2>
                
                <div class="addons-grid">
                    <div class="addon-item">
                        <h4>Bankruptcy Add-On Dispute</h4>
                        <div class="addon-price">$115 / round</div>
                        <p class="addon-description">Targeted disputes for bankruptcy-related items requiring specialized handling.</p>
                        <a href="{{ route('checkout.show', 'addon-bankruptcy') }}" class="addon-button">Add This — $115</a>
                    </div>

                    <div class="addon-item">
                        <h4>Repossession Add-On Dispute</h4>
                        <div class="addon-price">$85 / round</div>
                        <p class="addon-description">Focused disputes for repossession entries on your credit report.</p>
                        <a href="{{ route('checkout.show', 'addon-repossession') }}" class="addon-button">Add This — $85</a>
                    </div>

                    <div class="addon-item">
                        <h4>1-Day RUSH Processing</h4>
                        <div class="addon-price">$79 (one-time)</div>
                        <p class="addon-description">Moves file to the front of the processing queue for immediate action.</p>
                        <a href="{{ route('checkout.show', 'addon-rush') }}" class="addon-button">Add This — $79</a>
                    </div>
                </div>
            </div>

            <!-- Business Credit Section -->
            <div class="additional-services">
                <div class="additional-service-card">
                    <h3>Business Credit Compliance Setup</h3>
                    <div class="service-price">$249 One-Time</div>
                    <p>
                        Business fundability strategy coaching and compliance foundations for entrepreneurs.
                    </p>
                    <a href="{{ route('checkout.show', 'business-credit') }}" class="service-button" style="margin-top: 20px;">Get Started</a>
                </div>
            </div>

            <!-- EXPECTED TIMELINES SECTION -->
            <div class="timelines-section">
                <h2>Expected Timelines</h2>
                
                <div class="timelines-grid">
                    <div class="timeline-item">
                        <span class="timeline-icon">📅</span>
                        <h4>Standard Programs</h4>
                        <p>6–8 months (severity dependent)</p>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-icon">⚡</span>
                        <h4>Accelerated Programs</h4>
                        <p>45–120 days</p>
                    </div>

                    <div class="timeline-item">
                        <span class="timeline-icon">🎯</span>
                        <h4>One-Round Services</h4>
                        <p>Initial activity typically within 7–21 days</p>
                    </div>
                </div>
            </div>

            <!-- ONBOARDING & FOUNDATION SECTION - MOVED TO BOTTOM -->
            <div class="onboarding-section">
                <h2>Onboarding & Foundation Phase (Required)</h2>
                <div class="onboarding-content">
                    <div class="onboarding-price">GCB File Setup & Onboarding — $375 (One-Time)</div>
                    <ul class="onboarding-features">
                        <li>Credit file intake & segmentation</li>
                        <li>Private Portal setup</li>
                        <li>Secure document upload access</li>
                        <li>File preparation: dispute sequencing & bureau alignment</li>
                    </ul>

                    <div class="highlight-box">
                        <h4>Includes Expedited Mailing Campaign (Mandatory — $50 Value)</h4>
                        <ul>
                            <li>Certified / accelerated dispute delivery</li>
                            <li>CFPB & FTC notifications (when applicable)</li>
                            <li>Bureau freezes & suppression protocols</li>
                        </ul>
                    </div>

                    <a href="{{ route('checkout.show', 'file-setup') }}" class="onboarding-button">Start My Credit Repair</a>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="cta-section">
                <div class="cta-section-content">
                    <h2>Ready to Transform Your Credit?</h2>
                    <p>
                        Join thousands of satisfied clients who've improved their credit scores and achieved their financial goals with Genius Credit Boutique.
                    </p>
                    <div class="button-group">
                        <a href="#services-wrapper" class="cta-button">
                            Start My Credit Repair
                            <span>→</span>
                        </a>
                        <a href="{{ route('contact') }}" class="cta-button cta-button-secondary">
                            Upload My Credit Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h2>GENIUS CREDIT BOUTIQUE</h2>
                <p>
                    Fast, Effective, and Personalized Credit Repair.<br>
                    Empowering clients with proven results and 25+ years of credit repair excellence.
                </p>
            </div>

            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('team') }}">About Us</a></li>
                    <li><a href="{{ route('services') }}">Services</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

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
            &copy; 2025 Genius Credit Boutique. All Rights Reserved. |
            <span style="color:#FFD600;">25+ Years of Credit Repair Excellence</span>
        </div>
    </footer>

    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const navbar = document.getElementById('navbar');

        function toggleMenu() {
            menuToggle.classList.toggle('active');
            navbar.classList.toggle('open');
        }

        menuToggle.addEventListener('click', toggleMenu);

        // Allow keyboard toggle
        menuToggle.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleMenu();
            }
        });
    </script>
@include('partials.popup')
</body>
</html>