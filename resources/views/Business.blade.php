<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Loans & Pre-Approvals - Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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
            --gold-gradient: linear-gradient(135deg, #FFD700 0%, #FFEB3B 50%, #FFC107 100%);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--primary-black);
            color: var(--text-white);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ===== HEADER ===== */
        .header {
            background: var(--primary-black);
            border-bottom: 1px solid var(--border-gray);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .promo-bar {
            background: var(--secondary-black);
            padding: 8px 20px;
            text-align: center;
            border-bottom: 1px solid var(--border-gray);
        }

        .promo-text {
            color: var(--accent-yellow);
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .promo-button {
            display: inline-block;
            padding: 5px 14px;
            background: var(--accent-yellow);
            color: var(--primary-black);
            text-decoration: none;
            border-radius: 4px;
            font-weight: 700;
            font-size: 11px;
            margin-left: 12px;
            transition: all 0.3s;
        }

        .promo-button:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(255, 235, 59, 0.4);
        }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 18px;
            font-weight: 900;
            color: #d32f2f;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .logo:hover { color: red; }

        .nav-links {
            display: flex;
            gap: 24px;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-white);
            text-decoration: none;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-yellow);
            transition: width 0.3s;
        }

        .nav-links a:hover { color: var(--accent-yellow); }
        .nav-links a:hover::after { width: 100%; }

        .login-button {
            padding: 8px 20px;
            background: var(--accent-red);
            color: white;
            border-radius: 5px;
            font-weight: 700;
            transition: all 0.3s;
            font-size: 12px;
        }

        .login-button:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(229, 57, 53, 0.4);
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            width: 24px;
            height: 18px;
            cursor: pointer;
            z-index: 1100;
        }

        .menu-toggle span {
            display: block;
            height: 2px;
            width: 100%;
            background: var(--accent-yellow);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .menu-toggle.active span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        .menu-toggle.active span:nth-child(2) { opacity: 0; }
        .menu-toggle.active span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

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
            nav.open { max-height: 400px; }
            .nav-links {
                flex-direction: column;
                gap: 12px;
                text-align: center;
                padding: 16px 0;
            }
            .header-container { padding: 10px 16px; }
            .logo { font-size: 16px; }
        }

        @media (max-width: 768px) {
            .promo-bar { padding: 8px 12px; }
            .promo-text { font-size: 11px; display: block; margin-bottom: 8px; }
            .promo-button { margin-left: 0; font-size: 10px; padding: 5px 12px; }
        }

        /* ===== HERO SECTION ===== */
        .hero-funding {
            position: relative;
            min-height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
            overflow: hidden;
            background: 
                radial-gradient(ellipse at 20% 80%, rgba(255, 235, 59, 0.06) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(229, 57, 53, 0.04) 0%, transparent 50%),
                linear-gradient(180deg, #000000 0%, #0a0a0a 100%);
        }

        .hero-funding::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                repeating-linear-gradient(
                    0deg,
                    transparent,
                    transparent 2px,
                    rgba(255, 235, 59, 0.015) 2px,
                    rgba(255, 235, 59, 0.015) 4px
                );
            pointer-events: none;
        }

        .hero-particles {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: var(--accent-yellow);
            border-radius: 50%;
            opacity: 0.25;
            animation: float 20s infinite ease-in-out;
        }

        .particle:nth-child(1) { left: 10%; top: 20%; animation-delay: 0s; }
        .particle:nth-child(2) { left: 20%; top: 80%; animation-delay: 2s; }
        .particle:nth-child(3) { left: 60%; top: 10%; animation-delay: 4s; }
        .particle:nth-child(4) { left: 80%; top: 70%; animation-delay: 6s; }
        .particle:nth-child(5) { left: 90%; top: 30%; animation-delay: 8s; }
        .particle:nth-child(6) { left: 40%; top: 60%; animation-delay: 10s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); opacity: 0.25; }
            50% { transform: translateY(-60px) scale(1.3); opacity: 0.5; }
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 700px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(255, 235, 59, 0.08);
            border: 1.5px solid var(--accent-yellow);
            border-radius: 50px;
            margin-bottom: 18px;
            animation: pulse-glow 3s infinite;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 15px rgba(255, 235, 59, 0.15); }
            50% { box-shadow: 0 0 25px rgba(255, 235, 59, 0.3); }
        }

        .hero-badge-icon {
            font-size: 16px;
            animation: rocket 2s infinite;
        }

        @keyframes rocket {
            0%, 100% { transform: translateY(0) rotate(-5deg); }
            50% { transform: translateY(-3px) rotate(5deg); }
        }

        .hero-badge-text {
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--accent-yellow);
        }

        .hero-headline {
            font-size: clamp(26px, 4vw, 42px);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 14px;
            color: #fff;
        }

        .hero-headline span {
            display: block;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subheadline {
            font-size: clamp(14px, 1.8vw, 16px);
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 8px;
        }

        .hero-description {
            font-size: clamp(12px, 1.4vw, 14px);
            color: var(--text-gray);
            max-width: 480px;
            margin: 0 auto 24px;
            line-height: 1.6;
        }

        .hero-cta-group {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }

        .btn-mega {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 22px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .btn-mega-primary {
            background: var(--gold-gradient);
            color: #000;
            box-shadow: 
                0 10px 30px rgba(255, 235, 59, 0.2),
                0 0 0 2px rgba(255, 235, 59, 0.08);
        }

        .btn-mega-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.25) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-mega-primary:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 
                0 14px 40px rgba(255, 235, 59, 0.3),
                0 0 0 3px rgba(255, 235, 59, 0.12);
        }

        .btn-mega-primary:hover::before { opacity: 1; }

        .btn-mega-secondary {
            background: transparent;
            color: var(--text-white);
            border: 1.5px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-mega-secondary:hover {
            background: rgba(255, 255, 255, 0.04);
            border-color: var(--accent-yellow);
            transform: translateY(-2px);
        }

        .hero-arrow {
            font-size: 14px;
            transition: transform 0.3s;
        }

        .btn-mega:hover .hero-arrow {
            transform: translateX(3px);
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 32px;
            flex-wrap: wrap;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat-number {
            font-size: 22px;
            font-weight: 900;
            color: var(--accent-yellow);
            line-height: 1;
            margin-bottom: 4px;
        }

        .hero-stat-label {
            font-size: 10px;
            color: var(--text-gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @media (max-width: 768px) {
            .hero-funding { padding: 40px 16px; min-height: auto; }
            .hero-stats { gap: 20px; }
            .hero-stat-number { font-size: 20px; }
            .btn-mega { padding: 10px 18px; font-size: 11px; width: 100%; justify-content: center; }
        }

        /* ===== TRANSITION SECTION ===== */
        .transition-section {
            position: relative;
            padding: 50px 24px;
            background: linear-gradient(180deg, #0a0a0a 0%, var(--secondary-black) 100%);
            text-align: center;
            overflow: hidden;
        }

        .transition-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 40px;
            background: linear-gradient(180deg, var(--accent-yellow) 0%, transparent 100%);
        }

        .transition-icon {
            font-size: 36px;
            margin-bottom: 14px;
            display: block;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .transition-title {
            font-size: clamp(18px, 2.5vw, 24px);
            font-weight: 900;
            margin-bottom: 10px;
        }

        .transition-title span {
            color: var(--accent-yellow);
        }

        .transition-subtitle {
            font-size: 13px;
            color: var(--text-gray);
            max-width: 450px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .transition-section { padding: 35px 16px; }
            .transition-icon { font-size: 30px; }
        }

        /* ===== PARTNERSHIP SECTION ===== */
        .partnership-section {
            padding: 50px 24px;
            background: var(--secondary-black);
        }

        .partnership-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .partnership-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }

        .partnership-content h2 {
            font-size: clamp(20px, 2.5vw, 26px);
            font-weight: 900;
            margin-bottom: 14px;
            line-height: 1.2;
        }

        .partnership-content h2 span {
            color: var(--accent-yellow);
        }

        .partnership-content p {
            font-size: 13px;
            color: var(--text-gray);
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .partner-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            background: linear-gradient(135deg, rgba(255, 235, 59, 0.08) 0%, rgba(229, 57, 53, 0.08) 100%);
            border: 1.5px solid var(--accent-yellow);
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .partner-badge-icon {
            font-size: 22px;
        }

        .partner-badge-text {
            text-align: left;
        }

        .partner-badge-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--accent-yellow);
            display: block;
            margin-bottom: 2px;
        }

        .partner-badge-name {
            font-size: 15px;
            font-weight: 800;
            color: var(--text-white);
        }

        .partnership-visual {
            position: relative;
        }

        .funding-card {
            background: linear-gradient(145deg, #1e1e1e 0%, #2a2a2a 100%);
            border-radius: 14px;
            padding: 26px;
            border: 1.5px solid var(--border-gray);
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.35),
                0 0 0 1px rgba(255, 235, 59, 0.06);
            position: relative;
            overflow: hidden;
        }

        .funding-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--gold-gradient);
        }

        .funding-card-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .funding-card-icon {
            font-size: 32px;
            margin-bottom: 8px;
            display: block;
        }

        .funding-card-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--accent-yellow);
        }

        .funding-features {
            list-style: none;
        }

        .funding-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 12px;
            color: var(--text-gray);
        }

        .funding-features li:last-child {
            border-bottom: none;
        }

        .funding-features li span {
            font-size: 16px;
        }

        .funding-features li strong {
            color: var(--text-white);
        }

        @media (max-width: 968px) {
            .partnership-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .partnership-section { padding: 35px 16px; }
            .funding-card { padding: 20px; }
        }

        /* ===== PROCESS SECTION ===== */
        .process-section {
            padding: 55px 24px;
            background: var(--primary-black);
            position: relative;
        }

        .process-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent 0%, var(--accent-yellow) 50%, transparent 100%);
        }

        .process-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .process-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .process-tag {
            display: inline-block;
            padding: 5px 14px;
            background: var(--accent-red);
            color: white;
            font-weight: 800;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            border-radius: 50px;
            margin-bottom: 14px;
        }

        .process-title {
            font-size: clamp(20px, 3vw, 28px);
            font-weight: 900;
            margin-bottom: 10px;
        }

        .process-title span {
            color: var(--accent-yellow);
        }

        .process-subtitle {
            font-size: 13px;
            color: var(--text-gray);
            max-width: 450px;
            margin: 0 auto;
        }

        .process-timeline {
            position: relative;
            display: flex;
            justify-content: space-between;
            gap: 16px;
        }

        .process-timeline::before {
            content: '';
            position: absolute;
            top: 32px;
            left: 14%;
            right: 14%;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-yellow) 0%, var(--accent-red) 100%);
            border-radius: 2px;
            z-index: 0;
        }

        .process-step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .process-step-number {
            width: 64px;
            height: 64px;
            background: linear-gradient(145deg, #1e1e1e 0%, #2a2a2a 100%);
            border: 2px solid var(--accent-yellow);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-size: 24px;
            transition: all 0.4s;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .process-step:hover .process-step-number {
            transform: scale(1.06);
            background: var(--accent-yellow);
            box-shadow: 0 10px 30px rgba(255, 235, 59, 0.2);
        }

        .process-step-title {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 6px;
            color: var(--text-white);
        }

        .process-step-desc {
            font-size: 11px;
            color: var(--text-gray);
            line-height: 1.5;
            max-width: 160px;
            margin: 0 auto;
        }

        @media (max-width: 968px) {
            .process-section { padding: 40px 16px; }
            .process-timeline {
                flex-direction: column;
                gap: 24px;
            }
            .process-timeline::before {
                display: none;
            }
            .process-step-number {
                width: 56px;
                height: 56px;
                font-size: 22px;
            }
        }

        /* ===== BENEFITS SECTION ===== */
        .benefits-section {
            padding: 50px 24px;
            background: var(--secondary-black);
        }

        .benefits-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .benefits-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .benefits-title {
            font-size: clamp(20px, 2.5vw, 26px);
            font-weight: 900;
            margin-bottom: 8px;
        }

        .benefits-title span {
            color: var(--accent-yellow);
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .benefit-card {
            background: linear-gradient(145deg, #1a1a1a 0%, #222222 100%);
            border-radius: 12px;
            padding: 22px 18px;
            border: 1.5px solid var(--border-gray);
            text-align: center;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
        }

        .benefit-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 0;
            background: var(--gold-gradient);
            transition: height 0.4s;
        }

        .benefit-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent-yellow);
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.3);
        }

        .benefit-card:hover::before {
            height: 2px;
        }

        .benefit-icon {
            font-size: 28px;
            margin-bottom: 12px;
            display: block;
        }

        .benefit-title {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--accent-yellow);
        }

        .benefit-desc {
            font-size: 11px;
            color: var(--text-gray);
            line-height: 1.5;
        }

        @media (max-width: 968px) {
            .benefits-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }
            .benefits-section { padding: 35px 16px; }
            .benefit-card { padding: 18px 14px; }
        }

        @media (max-width: 600px) {
            .benefits-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ===== CTA BANNER ===== */
        .cta-banner {
            position: relative;
            padding: 55px 24px;
            text-align: center;
            overflow: hidden;
            background: 
                radial-gradient(ellipse at center, rgba(229, 57, 53, 0.1) 0%, transparent 70%),
                linear-gradient(180deg, var(--primary-black) 0%, #0a0808 100%);
        }

        .cta-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23FFEB3B' fill-opacity='0.02'%3E%3Cpath d='m36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }

        .cta-content {
            position: relative;
            z-index: 2;
            max-width: 600px;
            margin: 0 auto;
        }

        .cta-icon {
            font-size: 40px;
            margin-bottom: 16px;
            display: block;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.06); }
        }

        .cta-title {
            font-size: clamp(20px, 3vw, 28px);
            font-weight: 900;
            margin-bottom: 10px;
            line-height: 1.15;
        }

        .cta-title span {
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .cta-subtitle {
            font-size: 13px;
            color: var(--text-gray);
            margin-bottom: 22px;
            max-width: 450px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .cta-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .cta-banner { padding: 40px 16px; }
            .cta-icon { font-size: 32px; }
            .cta-buttons { flex-direction: column; align-items: center; }
            .cta-buttons .btn-mega { width: 100%; }
        }

        /* ===== FOOTER ===== */
        footer {
            background: #000;
            color: #fff;
            padding: 40px 24px 16px;
            border-top: 2px solid rgba(255, 255, 255, 0.1);
        }

        .footer-content {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 24px;
        }

        .footer-section {
            flex: 1;
            min-width: 180px;
        }

        .footer-section h2 {
            font-size: 15px;
            font-weight: 900;
            color: #FFD600;
            margin-bottom: 10px;
        }

        .footer-section h3 {
            font-size: 13px;
            font-weight: 700;
            color: #FFD600;
            margin-bottom: 10px;
        }

        .footer-section p {
            color: #ccc;
            line-height: 1.6;
            font-size: 12px;
        }

        .footer-section ul {
            list-style: none;
            padding: 0;
            line-height: 1.8;
        }

        .footer-section ul li a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
            font-size: 12px;
        }

        .footer-section ul li a:hover {
            color: #FFD600;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 28px;
            padding-top: 14px;
            text-align: center;
            font-size: 11px;
            color: #888;
        }

        @media (max-width: 768px) {
            footer { padding: 30px 16px 14px; }
            .footer-content { gap: 20px; }
            .footer-section { min-width: 100%; }
            .footer-section h2 { font-size: 14px; }
            .footer-section h3 { font-size: 12px; }
            .footer-section p { font-size: 11px; }
            .footer-bottom { margin-top: 20px; font-size: 10px; }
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
        <a href="{{ route('home') }}" class="logo">Genius Credit Boutique</a>
        <div class="menu-toggle" id="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <nav id="navbar">
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">HOME</a></li>
                <li><a href="{{ route('services') }}">SERVICES</a></li>
                <li><a href="{{ route('home') }}#pre-approvals" style="color: var(--accent-yellow);">PRE-APPROVALS/BUSINESS LOANS</a></li>
                <li><a href="{{ route('faq') }}">FAQ</a></li>
                <li><a href="{{ route('team') }}">TEAM</a></li>
           <li><a href="{{ route('vlog') }}">Vlog Library</a></li>
                       <li><a href="{{ route('FreeD') }}">Free Downloads</a></li>

                <li><a href="{{ route('contact') }}" class="login-button">Contact Us</a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- Hero Section -->
<section class="hero-funding">
    <div class="hero-particles">
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
        <div class="particle"></div>
    </div>
    
    <div class="hero-content">
        <div class="hero-badge">
            <span class="hero-badge-icon">🚀</span>
            <span class="hero-badge-text">It's Time to Go!</span>
        </div>
        
        <h1 class="hero-headline">
            From Credit Repair
            <span>→ To Funding!</span>
        </h1>
        
        <p class="hero-subheadline">
            Your credit's clean and shiny — now it's TIME TO GET YOU MONEY.
        </p>
        
        <p class="hero-description">
            We've partnered with <strong style="color: var(--accent-yellow);">Advisor Hub</strong>, our trusted funding partner, to help you secure personal and business capital in <strong style="color: var(--text-white);">days — not weeks</strong>.
        </p>
        
        <div class="hero-cta-group">
            <a href="https://funding.advisorhub.io/?uaff=MICHAELMARKLAND&utm_source=affiliate" target="_blank" class="btn-mega btn-mega-primary">
                Get Funded Now
                <span class="hero-arrow">→</span>
            </a>
            <a href="#process" class="btn-mega btn-mega-secondary">
                Learn How It Works
            </a>
        </div>
        
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-number">$5K-$5M+</div>
                <div class="hero-stat-label">Funding Available</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number">24-72hrs</div>
                <div class="hero-stat-label">Fast Approvals</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number">25+</div>
                <div class="hero-stat-label">Years Experience</div>
            </div>
        </div>
    </div>
</section>

<!-- Transition Section -->
<section class="transition-section">
    <span class="transition-icon">💰</span>
    <h2 class="transition-title">Credit Repaired? <span>Now Let's Build Wealth.</span></h2>
    <p class="transition-subtitle">
        You've done the hard work to fix your credit. Now leverage that score and access the capital you deserve.
    </p>
</section>

<!-- Partnership Section -->
<section class="partnership-section">
    <div class="partnership-container">
        <div class="partnership-grid">
            <div class="partnership-content">
                <div class="partner-badge">
                    <span class="partner-badge-icon">🤝</span>
                    <div class="partner-badge-text">
                        <span class="partner-badge-label">Official Partner</span>
                        <span class="partner-badge-name">Advisor Hub</span>
                    </div>
                </div>
                
                <h2>Your Trusted <span>Funding Partner</span></h2>
                
                <p>
                    We've carefully selected Advisor Hub as our exclusive funding partner because they share our commitment to transparency, speed, and client success.
                </p>
                
                <p>
                    With access to over 100 lenders, they can match you with the perfect financing solution tailored to your unique situation.
                </p>
                
                <a href="https://funding.advisorhub.io/?uaff=MICHAELMARKLAND&utm_source=affiliate" target="_blank" class="btn-mega btn-mega-primary" style="margin-top: 10px;">
                    Apply Now
                    <span class="hero-arrow">→</span>
                </a>
            </div>
            
            <div class="partnership-visual">
                <div class="funding-card">
                    <div class="funding-card-header">
                        <span class="funding-card-icon">💳</span>
                        <div class="funding-card-title">What You Can Get</div>
                    </div>
                    <ul class="funding-features">
                        <li>
                            <span>🏢</span>
                            <strong>Business Loans</strong> — SBA, Term, Lines of Credit
                        </li>
                        <li>
                            <span>👤</span>
                            <strong>Personal Loans</strong> — Debt consolidation
                        </li>
                        <li>
                            <span>🏠</span>
                            <strong>Real Estate Funding</strong> — Fix & flip
                        </li>
                        <li>
                            <span>💼</span>
                            <strong>Working Capital</strong> — Inventory, growth
                        </li>
                        <li>
                            <span>🚗</span>
                            <strong>Equipment Financing</strong> — Vehicles
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="process-section" id="process">
    <div class="process-container">
        <div class="process-header">
            <span class="process-tag">Simple & Fast</span>
            <h2 class="process-title">How to Get <span>Funded</span></h2>
            <p class="process-subtitle">
                From application to cash in your account — streamlined for speed.
            </p>
        </div>
        
        <div class="process-timeline">
            <div class="process-step">
                <div class="process-step-number">📝</div>
                <h3 class="process-step-title">Apply Online</h3>
                <p class="process-step-desc">
                    Simple application. Takes just 5 minutes.
                </p>
            </div>
            
            <div class="process-step">
                <div class="process-step-number">🔍</div>
                <h3 class="process-step-title">Get Matched</h3>
                <p class="process-step-desc">
                    Experts match you with the best lenders.
                </p>
            </div>
            
            <div class="process-step">
                <div class="process-step-number">✅</div>
                <h3 class="process-step-title">Receive Offers</h3>
                <p class="process-step-desc">
                    Review offers and choose what works.
                </p>
            </div>
            
            <div class="process-step">
                <div class="process-step-number">💵</div>
                <h3 class="process-step-title">Get Funded</h3>
                <p class="process-step-desc">
                    Receive funds in as little as 24-72 hours.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section">
    <div class="benefits-container">
        <div class="benefits-header">
            <h2 class="benefits-title">Why Choose <span>Advisor Hub</span></h2>
        </div>
        
        <div class="benefits-grid">
            <div class="benefit-card">
                <span class="benefit-icon">⚡</span>
                <h3 class="benefit-title">Lightning Fast</h3>
                <p class="benefit-desc">
                    Approved in hours. Funded in 24 hours.
                </p>
            </div>
            
            <div class="benefit-card">
                <span class="benefit-icon">🎯</span>
                <h3 class="benefit-title">100+ Lenders</h3>
                <p class="benefit-desc">
                    Better rates. Higher approval odds.
                </p>
            </div>
            
            <div class="benefit-card">
                <span class="benefit-icon">🛡️</span>
                <h3 class="benefit-title">No Hidden Fees</h3>
                <p class="benefit-desc">
                    Transparent terms. No surprises.
                </p>
            </div>
            
            <div class="benefit-card">
                <span class="benefit-icon">📊</span>
                <h3 class="benefit-title">All Credit Types</h3>
                <p class="benefit-desc">
                    Good, fair, or rebuilding credit.
                </p>
            </div>
            
            <div class="benefit-card">
                <span class="benefit-icon">🤝</span>
                <h3 class="benefit-title">Dedicated Support</h3>
                <p class="benefit-desc">
                    Real humans guide you through.
                </p>
            </div>
            
            <div class="benefit-card">
                <span class="benefit-icon">🔒</span>
                <h3 class="benefit-title">Secure & Private</h3>
                <p class="benefit-desc">
                    Bank-level encryption protects you.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Banner -->
<section class="cta-banner">
    <div class="cta-content">
        <span class="cta-icon">🚀</span>
        <h2 class="cta-title">Ready to Get <span>Funded?</span></h2>
        <p class="cta-subtitle">
            Your credit is ready. Your future is waiting. Take the next step and secure the capital you need.
        </p>
        <div class="cta-buttons">
            <a href="https://funding.advisorhub.io/?uaff=MICHAELMARKLAND&utm_source=affiliate" target="_blank" class="btn-mega btn-mega-primary">
                Apply for Funding Now
                <span class="hero-arrow">→</span>
            </a>
            <a href="tel:718-926-7806" class="btn-mega btn-mega-secondary">
                📞 Call (718) 926-7806
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h2>GENIUS CREDIT BOUTIQUE</h2>
            <p>
                Fast, Effective, and Personalized Credit Repair.<br>
                25+ years of credit repair excellence.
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
        &copy; 2025 Genius Credit Boutique. All Rights Reserved. | <span style="color:#FFD600;">25+ Years of Credit Repair Excellence</span>
    </div>
</footer>

<script>
    const menuToggle = document.getElementById('menu-toggle');
    const navbar = document.getElementById('navbar');

    menuToggle.addEventListener('click', () => {
        menuToggle.classList.toggle('active');
        navbar.classList.toggle('open');
    });
    
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>

@include('partials.popup')
</body>
</html>