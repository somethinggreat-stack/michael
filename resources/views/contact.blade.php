<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Genius Credit Boutique</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --primary-black: #000000;
            --secondary-black: #1a1a1a;
            --accent-yellow: #FFEB3B;
            --accent-red: #E53935;
            --text-white: #ffffff;
            --text-gray: #b0b0b0;
            --border-gray: #333333;
            --whatsapp-green: #25D366;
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

        /* ========================================
           EXTREME BACKGROUND ANIMATIONS
        ======================================== */
        .bg-animation-container {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .gradient-mesh {
            position: absolute;
            width: 200%;
            height: 200%;
            top: -50%;
            left: -50%;
            background:
                radial-gradient(circle at 20% 30%, rgba(255, 235, 59, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(229, 57, 53, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(37, 211, 102, 0.06) 0%, transparent 50%),
                radial-gradient(circle at 70% 20%, rgba(255, 235, 59, 0.05) 0%, transparent 50%);
            animation: meshMove 20s ease-in-out infinite alternate;
        }
        @keyframes meshMove {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            33% { transform: translate(-5%, 5%) rotate(5deg) scale(1.1); }
            66% { transform: translate(5%, -5%) rotate(-5deg) scale(0.95); }
            100% { transform: translate(-3%, 3%) rotate(3deg) scale(1.05); }
        }

        .gradient-lines {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 235, 59, 0.03) 50%, transparent 70%);
            background-size: 200% 200%;
            animation: flowingLines 15s linear infinite;
        }
        @keyframes flowingLines {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 200%; }
        }

        .particles { position: absolute; width: 100%; height: 100%; }
        .particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            animation: floatParticle linear infinite;
        }
        @keyframes floatParticle {
            0% { transform: translateY(100vh) translateX(0) scale(0); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100px) translateX(var(--drift)) scale(1); opacity: 0; }
        }

        .geometric-shapes { position: absolute; width: 100%; height: 100%; }
        .shape { position: absolute; opacity: 0.03; animation: rotateShape 30s linear infinite; }
        .shape.triangle {
            width: 0; height: 0;
            border-left: 100px solid transparent;
            border-right: 100px solid transparent;
            border-bottom: 173px solid var(--accent-yellow);
            top: 10%; left: 10%;
            animation: rotateShape 25s linear infinite, float 8s ease-in-out infinite;
        }
        .shape.circle {
            width: 150px; height: 150px;
            border-radius: 50%;
            border: 3px solid var(--accent-red);
            top: 60%; right: 15%;
            animation: rotateShape 30s linear infinite reverse, float 10s ease-in-out infinite;
        }
        .shape.square {
            width: 120px; height: 120px;
            background: linear-gradient(135deg, var(--whatsapp-green) 0%, transparent 100%);
            bottom: 20%; left: 20%;
            animation: rotateShape 20s linear infinite, float 12s ease-in-out infinite;
        }
        @keyframes rotateShape { from { transform: rotate(0deg);} to { transform: rotate(360deg);} }
        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            50% { transform: translateY(-30px) translateX(20px); }
        }

        .glowing-orbs { position: absolute; width: 100%; height: 100%; }
        .orb { position: absolute; border-radius: 50%; filter: blur(60px); animation: orbMove 25s ease-in-out infinite; }
        .orb-1 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(255, 235, 59, 0.15), transparent 70%);
            top: 10%; left: 5%;
            animation-duration: 20s;
        }
        .orb-2 {
            width: 350px; height: 350px;
            background: radial-gradient(circle, rgba(229, 57, 53, 0.12), transparent 70%);
            bottom: 15%; right: 10%;
            animation-duration: 25s;
            animation-delay: -5s;
        }
        .orb-3 {
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(37, 211, 102, 0.1), transparent 70%);
            top: 50%; left: 50%;
            animation-duration: 30s;
            animation-delay: -10s;
        }
        @keyframes orbMove {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(50px, -80px) scale(1.2); }
            66% { transform: translate(-70px, 60px) scale(0.9); }
        }

        .scan-lines {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent 50%, rgba(255, 235, 59, 0.02) 50%);
            background-size: 100% 4px;
            animation: scanMove 8s linear infinite;
        }
        @keyframes scanMove { 0% { transform: translateY(0);} 100% { transform: translateY(4px);} }

        .spotlight {
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(ellipse at var(--x, 50%) var(--y, 50%), rgba(255, 235, 59, 0.08) 0%, transparent 50%);
            animation: spotlightMove 15s ease-in-out infinite;
        }
        @keyframes spotlightMove {
            0% { --x: 20%; --y: 30%; }
            25% { --x: 80%; --y: 40%; }
            50% { --x: 60%; --y: 70%; }
            75% { --x: 30%; --y: 60%; }
            100% { --x: 20%; --y: 30%; }
        }

        .grid-pattern {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(255, 235, 59, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 235, 59, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: gridFlow 20s linear infinite;
        }
        @keyframes gridFlow { 0% { transform: translate(0, 0);} 100% { transform: translate(50px, 50px);} }

        .wave-effect { position: absolute; width: 100%; height: 100%; overflow: hidden; }
        .wave {
            position: absolute;
            width: 200%;
            height: 200%;
            background: linear-gradient(180deg, transparent 0%, rgba(255, 235, 59, 0.02) 50%, transparent 100%);
            animation: waveMove 12s ease-in-out infinite;
        }
        @keyframes waveMove {
            0%, 100% { transform: translateY(0) translateX(0) rotate(0deg); }
            50% { transform: translateY(-10%) translateX(-5%) rotate(5deg); }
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
        .menu-toggle.active span:nth-child(1) { transform: translateY(9px) rotate(45deg); }
        .menu-toggle.active span:nth-child(2) { opacity: 0; }
        .menu-toggle.active span:nth-child(3) { transform: translateY(-9px) rotate(-45deg); }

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
            from { transform: translateY(-100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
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
        .promo-button:hover { transform: scale(1.05); box-shadow: 0 4px 12px rgba(255, 235, 59, 0.4); }

        .header-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
        }

        .logo {
            font-size: 24px;
            font-weight: 900;
            color: #d32f2f;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            white-space: nowrap;
            flex: 0 0 auto;
        }
        .logo:hover { color: red; }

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
            white-space: nowrap;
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
        .nav-links a:hover { color: var(--accent-yellow); }
        .nav-links a:hover::after { width: 100%; }

        .login-button {
            padding: 10px 28px;
            background: var(--accent-red);
            color: white;
            border-radius: 6px;
            font-weight: 700;
            transition: all 0.3s;
            white-space: nowrap;
        }
        .login-button:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(229, 57, 53, 0.4);
        }

        /* Desktop nav one-line fix */
        @media (min-width: 1025px) {
            .header-container { padding: 16px 28px; gap: 40px; }
            nav { flex: 1 1 auto; display: flex; justify-content: flex-end; margin-left: auto; }
            .nav-links { flex-wrap: nowrap; gap: 22px; min-width: 0; }
            .nav-links li:nth-child(3) a { font-size: 12px; letter-spacing: 0.15px; }
            .login-button { padding: 9px 18px; }
        }

        /* Hero */
        .hero {
            background: var(--secondary-black);
            padding: 100px 40px;
            text-align: center;
            border-bottom: 2px solid var(--accent-yellow);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background:
                radial-gradient(circle at 30% 40%, rgba(255, 235, 59, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 70% 60%, rgba(229, 57, 53, 0.06) 0%, transparent 50%);
            animation: heroRotate 25s linear infinite;
        }
        @keyframes heroRotate { from { transform: rotate(0deg) scale(1.2); } to { transform: rotate(360deg) scale(1.2); } }

        .hero::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(45deg, transparent 30%, rgba(255, 235, 59, 0.05) 50%, transparent 70%);
            animation: heroShine 3s ease-in-out infinite;
        }
        @keyframes heroShine { 0%, 100% { opacity: 0; } 50% { opacity: 1; } }

        .hero-content { position: relative; z-index: 1; }
        .hero h1 {
            font-size: 56px;
            font-weight: 900;
            margin-bottom: 20px;
            letter-spacing: -1px;
            animation: fadeInUp 0.8s ease-out, textGlow 2s ease-in-out infinite;
        }
        .hero h1 span { color: var(--accent-yellow); position: relative; display: inline-block; }
        .hero h1 span::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--accent-yellow);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes textGlow {
            0%, 100% { text-shadow: 0 0 10px rgba(255, 235, 59, 0.3); }
            50% { text-shadow: 0 0 20px rgba(255, 235, 59, 0.6); }
        }
        @keyframes pulse {
            0%, 100% { transform: scaleX(1); opacity: 1; }
            50% { transform: scaleX(0.95); opacity: 0.7; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hero-subtitle {
            font-size: 20px;
            color: var(--text-gray);
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 40px;
            position: relative;
            z-index: 1;
        }

        /* Contact Methods */
        .contact-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-bottom: 100px;
        }

        .contact-card {
            background: rgba(26, 26, 26, 0.6);
            backdrop-filter: blur(10px);
            border: 2px solid var(--border-gray);
            border-radius: 16px;
            padding: 50px 40px;
            text-align: center;
            transition: all 0.4s ease;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out both;
            position: relative;
            overflow: hidden;
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 235, 59, 0.1), transparent);
            transition: left 0.6s;
        }
        .contact-card:hover::before { left: 100%; }

        .contact-card:nth-child(1) { animation-delay: 0.2s; }
        .contact-card:nth-child(2) { animation-delay: 0.4s; }
        .contact-card:nth-child(3) { animation-delay: 0.6s; }

        .contact-card:hover {
            transform: translateY(-8px);
            border-color: var(--accent-yellow);
            box-shadow: 0 20px 60px rgba(255, 235, 59, 0.2), inset 0 0 30px rgba(255, 235, 59, 0.05);
            background: rgba(26, 26, 26, 0.8);
        }

        .contact-card.whatsapp {
            border-color: var(--whatsapp-green);
            position: relative;
            overflow: hidden;
        }
        .contact-card.whatsapp::before {
            background: linear-gradient(90deg, transparent, rgba(37, 211, 102, 0.1), transparent);
        }
        .contact-card.whatsapp::after {
            content: 'RECOMMENDED';
            position: absolute;
            top: 20px;
            right: -35px;
            background: var(--whatsapp-green);
            color: white;
            padding: 6px 50px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            transform: rotate(45deg);
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.5);
        }
        .contact-card.whatsapp:hover {
            border-color: var(--whatsapp-green);
            box-shadow: 0 20px 60px rgba(37, 211, 102, 0.3), inset 0 0 30px rgba(37, 211, 102, 0.05);
        }

        .contact-icon {
            font-size: 70px;
            margin-bottom: 24px;
            display: block;
            animation: iconFloat 3s ease-in-out infinite;
        }
        @keyframes iconFloat {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-10px) scale(1.05); }
        }

        .contact-card h3 {
            font-size: 28px;
            font-weight: 900;
            margin-bottom: 16px;
            color: var(--accent-yellow);
            text-shadow: 0 0 10px rgba(255, 235, 59, 0.3);
        }
        .contact-card.whatsapp h3 {
            color: var(--whatsapp-green);
            text-shadow: 0 0 10px rgba(37, 211, 102, 0.3);
        }

        .contact-card p {
            font-size: 15px;
            color: var(--text-gray);
            line-height: 1.8;
            margin-bottom: 32px;
        }

        .contact-value {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-white);
            margin-bottom: 24px;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            padding: 0 10px;
        }
        .contact-value.email { font-size: 15px; }

        .contact-button {
            display: inline-block;
            padding: 16px 40px;
            background: var(--accent-red);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .contact-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .contact-button:hover::before { width: 400px; height: 400px; }
        .contact-button:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(229, 57, 53, 0.4);
        }
        .contact-button.whatsapp { background: var(--whatsapp-green); }
        .contact-button.whatsapp:hover {
            background: #20ba5a;
            box-shadow: 0 6px 24px rgba(37, 211, 102, 0.4);
        }

        /* Contact Form */
        .contact-form-section {
            background: rgba(26, 26, 26, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 80px 60px;
            border: 2px solid var(--border-gray);
            margin-bottom: 100px;
            position: relative;
            overflow: hidden;
        }
        .contact-form-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255, 235, 59, 0.05) 0%, transparent 70%);
            animation: formGlow 15s ease-in-out infinite;
        }
        @keyframes formGlow {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.5; }
            50% { transform: translate(-20%, 20%) scale(1.2); opacity: 1; }
        }

        .form-header { text-align: center; margin-bottom: 60px; position: relative; z-index: 1; }
        .form-header h2 { font-size: 42px; font-weight: 900; margin-bottom: 16px; }
        .form-header h2 span { color: var(--accent-yellow); text-shadow: 0 0 20px rgba(255, 235, 59, 0.4); }
        .form-header p { font-size: 18px; color: var(--text-gray); }

        /* DisputeSuite CRM embed — the form renders on a white background,
           so frame it to sit deliberately against the dark page. */
        .crm-form-embed {
            position: relative;
            z-index: 1;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 235, 59, 0.25);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.45);
        }
        .crm-form-embed iframe {
            display: block;
            width: 100%;
            border: 0;
            min-height: 850px;
        }

        .contact-form { max-width: 700px; margin: 0 auto; position: relative; z-index: 1; }

        /* Consultation form feedback */
        .form-success, .form-error {
            max-width: 700px; margin: 0 auto 26px; padding: 16px 20px;
            border-radius: 10px; font-size: 14.5px; line-height: 1.6;
            position: relative; z-index: 1; border: 1px solid;
        }
        .form-success { background: rgba(37,211,102,.1); border-color: rgba(37,211,102,.45); color: #8ff0b6; }
        .form-error   { background: rgba(229,57,53,.1); border-color: rgba(229,57,53,.45); color: #ff8a85; }
        .field-err { display: block; margin-top: 6px; font-size: 12.5px; font-weight: 600; color: #ff8a85; }
        .form-note {
            max-width: 700px; margin: -6px auto 22px; font-size: 12.5px;
            color: var(--text-gray); position: relative; z-index: 1;
        }
        .consent-row {
            display: flex; gap: 12px; align-items: flex-start; margin-top: 22px;
            font-size: 13.5px; color: var(--text-gray); line-height: 1.6; cursor: pointer;
        }
        .consent-row input {
            width: 18px; height: 18px; margin-top: 2px;
            accent-color: var(--accent-yellow); flex-shrink: 0; cursor: pointer;
        }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--accent-yellow);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 16px 20px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid var(--border-gray);
            border-radius: 8px;
            color: var(--text-white);
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--accent-yellow);
            box-shadow: 0 0 0 3px rgba(255, 235, 59, 0.1), inset 0 0 20px rgba(255, 235, 59, 0.05);
            background: rgba(0, 0, 0, 0.7);
        }

        .form-group textarea { min-height: 150px; resize: vertical; }

        .form-submit { text-align: center; margin-top: 40px; }

        .submit-button {
            padding: 18px 60px;
            background: var(--accent-red);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .submit-button::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .submit-button:hover::before { width: 500px; height: 500px; }
        .submit-button:hover {
            background: #d32f2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(229, 57, 53, 0.4);
        }
        .submit-button:active { transform: translateY(0); }
        .submit-button:disabled { opacity: 0.75; cursor: not-allowed; transform: none; box-shadow: none; }

        /* Map Section */
        .map-section {
            background: rgba(26, 26, 26, 0.6);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 60px;
            border: 2px solid var(--border-gray);
            position: relative;
            overflow: hidden;
        }
        .map-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(37, 211, 102, 0.05) 0%, transparent 70%);
            animation: mapGlow 20s ease-in-out infinite alternate;
        }
        @keyframes mapGlow { 0% { transform: translate(0, 0); } 100% { transform: translate(30%, 30%); } }

        .map-header { text-align: center; margin-bottom: 40px; position: relative; z-index: 1; }
        .map-header h2 { font-size: 36px; font-weight: 900; margin-bottom: 16px; }
        .map-header h2 span { color: var(--accent-yellow); text-shadow: 0 0 20px rgba(255, 235, 59, 0.4); }

        .map-embed {
            width: 100%;
            height: 400px;
            background: var(--primary-black);
            border-radius: 12px;
            border: 2px solid var(--border-gray);
            overflow: hidden;
            position: relative;
            z-index: 1;
        }
        .map-embed iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            /* Google's tiles are bright white; invert them so the map sits in
               the dark page instead of glaring out of it. Delete this line to
               show the standard light map. */
            filter: invert(90%) hue-rotate(180deg) contrast(0.9) saturate(0.85);
        }

        .address-info { text-align: center; margin-top: 40px; position: relative; z-index: 1; }
        .address-info h3 { font-size: 24px; font-weight: 800; color: var(--accent-yellow); margin-bottom: 12px; }
        .address-info p { font-size: 18px; color: var(--text-gray); line-height: 1.8; }

        /* Floating WhatsApp Button */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            background: var(--whatsapp-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            box-shadow: 0 8px 32px rgba(37, 211, 102, 0.5);
            cursor: pointer;
            transition: all 0.3s;
            z-index: 999;
            text-decoration: none;
            animation: whatsappPulse 2s ease-in-out infinite;
            position: fixed;
        }
        @keyframes whatsappPulse {
            0%, 100% { box-shadow: 0 8px 32px rgba(37, 211, 102, 0.5); transform: scale(1); }
            50% { box-shadow: 0 8px 40px rgba(37, 211, 102, 0.8); transform: scale(1.05); }
        }
        .whatsapp-float::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: var(--whatsapp-green);
            animation: whatsappRipple 2s ease-out infinite;
            opacity: 0;
        }
        @keyframes whatsappRipple {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(1.5); opacity: 0; }
        }
        .whatsapp-float:hover { transform: scale(1.15) translateY(-4px); box-shadow: 0 12px 40px rgba(37, 211, 102, 0.7); }

        /* Responsive */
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
            nav.open { max-height: 450px; }
            .nav-links {
                flex-direction: column;
                gap: 16px;
                text-align: center;
                padding: 20px 0;
            }
            .nav-links a { font-size: 15px; letter-spacing: 0.5px; }
            .login-button { margin-top: 10px; }
            .header-container { padding: 15px 20px; }
        }

        @media (max-width: 968px) {
            .hero h1 { font-size: 36px; }
            .contact-methods { grid-template-columns: 1fr; gap: 30px; }
            .form-row { grid-template-columns: 1fr; }
            .hero { padding: 80px 20px; }
            .container { padding: 60px 20px; }
            .contact-form-section { padding: 60px 30px; }
            .map-section { padding: 40px 30px; }
            .orb { display: none; }
            .contact-value { font-size: 16px; padding: 0 5px; }
            .promo-text { font-size: 12px; display: block; margin-bottom: 10px; }
            .promo-button { margin-left: 0; font-size: 12px; padding: 6px 16px; }
        }

    </style>
</head>

<body>
    <!-- EXTREME BACKGROUND ANIMATIONS CONTAINER -->
    <div class="bg-animation-container">
        <div class="gradient-mesh"></div>
        <div class="gradient-lines"></div>
        <div class="particles" id="particles"></div>

        <div class="geometric-shapes">
            <div class="shape triangle"></div>
            <div class="shape circle"></div>
            <div class="shape square"></div>
        </div>

        <div class="glowing-orbs">
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            <div class="orb orb-3"></div>
        </div>

        <div class="scan-lines"></div>
        <div class="spotlight"></div>
        <div class="grid-pattern"></div>

        <div class="wave-effect">
            <div class="wave"></div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <div class="promo-bar">
            <span class="promo-text">ENJOY 10% OFF WHEN YOU SELF-SIGN-UP ONLINE TODAY!</span>
            <a href="{{ route('services') }}" class="promo-button">Our Services</a>
        </div>

        <div class="header-container">
            <div class="logo">Genius Credit Boutique</div>

            <div class="menu-toggle" id="menu-toggle" aria-label="Toggle menu" role="button" tabindex="0">
                <span></span><span></span><span></span>
            </div>

            <nav id="navbar">
                <ul class="nav-links">
                    <li><a href="{{ route('home') }}">HOME</a></li>
                    <li><a href="{{ route('services') }}">SERVICES</a></li>
                    <li><a href="{{ route('Business') }}">Pre-Approval/Business Loans</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                    <li><a href="{{ route('team') }}">TEAM</a></li>
                    <li><a href="{{ route('vlog') }}">Vlog Library</a></li>
                    <li><a href="{{ route('FreeD') }}">Free Downloads</a></li>
                    <li><a href="{{ route('contact') }}" class="login-button">Contact Us</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Get In <span>Touch</span></h1>
            <p class="hero-subtitle">
                Ready to start your credit repair journey? We're here to help! Contact us today for a free consultation and take the first step toward financial freedom.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- Contact Methods -->
        <div class="contact-methods">
            <!-- WhatsApp -->
            <div class="contact-card whatsapp">
                <span class="contact-icon">💬</span>
                <h3>WhatsApp</h3>
                <p>Chat with us instantly! Get immediate responses to your questions via WhatsApp.</p>
                <span class="contact-value">+1 718-926-7806</span>
                <a id="waQuickBtn" href="https://wa.me/17189267806" class="contact-button whatsapp" target="_blank" rel="noopener">Message on WhatsApp</a>
            </div>

            <!-- Phone -->
            <div class="contact-card">
                <span class="contact-icon">📞</span>
                <h3>Phone</h3>
                <p>Speak directly with our credit repair experts. Available Monday-Friday, 9AM-6PM EST.</p>
                <span class="contact-value">+1 718-926-7806</span>
                <a href="tel:+17189267806" class="contact-button">Call Now</a>
            </div>

            <!-- Email -->
            <div class="contact-card">
                <span class="contact-icon">✉️</span>
                <h3>Email</h3>
                <p>Send us a detailed message and we'll respond within 24 hours on business days.</p>
                <span class="contact-value email" title="geniuscreditboutique@gmail.com">geniuscreditboutique@gmail.com</span>
                <a href="mailto:geniuscreditboutique@gmail.com" class="contact-button">Send Email</a>
            </div>
        </div>

        <!-- Free Consultation Form -->
        <div class="contact-form-section" id="consultation">
            <div class="form-header">
                <h2>Free Credit <span>Consultation</span></h2>
                <p>Enter your details below to speak with one of our pros.</p>
            </div>

            @if(session('lead_success'))
                <div class="form-success">
                    <strong>Thank you!</strong> Your consultation request is in. One of our credit
                    specialists will reach out shortly.
                </div>
            @endif

            @if($errors->any())
                <div class="form-error">
                    Please correct the highlighted field{{ $errors->count() === 1 ? '' : 's' }} below.
                </div>
            @endif

            <form class="contact-form" method="POST" action="{{ route('lead.consultation') }}" id="consultationForm">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                        @error('first_name')<span class="field-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                        @error('last_name')<span class="field-err">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<span class="field-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="phone">Cell Phone — For Texting Only</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" placeholder="(___) ___-____">
                        @error('phone')<span class="field-err">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="monitoring_agency">Choose Your Monitoring Agency *</label>
                        <select id="monitoring_agency" name="monitoring_agency" required>
                            <option value="">Select from the list…</option>
                            @foreach(\App\Models\Lead::MONITORING_AGENCIES as $id => $name)
                                <option value="{{ $id }}" @selected(old('monitoring_agency') === $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('monitoring_agency')<span class="field-err">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="monitoring_password">Monitoring Password *</label>
                        <input type="password" id="monitoring_password" name="monitoring_password" autocomplete="off" required>
                        @error('monitoring_password')<span class="field-err">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="ssn_last4">Last 4 of Social Security Number *</label>
                    <input type="text" id="ssn_last4" name="ssn_last4" value="{{ old('ssn_last4') }}"
                           inputmode="numeric" maxlength="4" placeholder="0000" required
                           style="max-width: 180px;">
                    @error('ssn_last4')<span class="field-err">{{ $message }}</span>@enderror
                </div>

                <div class="form-note">
                    🔒 Used once to pull your live 3-bureau report and build your plan. Stored encrypted.
                </div>

                <div class="form-group">
                    <label for="message">Tell Us About Your Credit Situation</label>
                    <textarea id="message" name="message" placeholder="Write here…">{{ old('message') }}</textarea>
                </div>

                <label class="consent-row" for="sms_consent">
                    <input type="checkbox" id="sms_consent" name="sms_consent" value="1" required @checked(old('sms_consent'))>
                    <span>I agree to receive email and/or SMS text message communication from Genius Credit
                    Boutique. I reserve the right to opt out at any time by replying &ldquo;STOP&rdquo;.</span>
                </label>
                @error('sms_consent')<span class="field-err" style="display:block; text-align:center;">{{ $message }}</span>@enderror

                @include('partials.spam-fields')

                <div class="form-submit">
                    <button type="submit" class="submit-button" id="consultBtn">Yes! Please Help Me</button>
                </div>
            </form>
        </div>

        <!-- Map Section -->
        <div class="map-section">
            <div class="map-header">
                <h2>Visit Our <span>Office</span></h2>
            </div>

            <div class="map-embed">
                <iframe src="https://www.google.com/maps?q=475%20West%20Merrick%20Road%2C%20Valley%20Stream%2C%20NY%2011580&output=embed" title="Genius Credit Boutique office location" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>

            <div class="address-info">
                <h3>Genius Credit Boutique</h3>
                <p>475 West Merrick Road, STE 202<br>Valley Stream, New York, 11580</p>
                <p style="margin-top: 20px; color: var(--accent-yellow);">
                    <strong>Hours:</strong> Monday - Friday, 9:00 AM - 6:00 PM EST
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background:#000; color:#fff; padding:70px 40px 30px; font-family:'Inter',sans-serif; border-top:2px solid rgba(255,255,255,0.1); position:relative; z-index:1;">
        <div style="max-width:1200px; margin:0 auto; display:flex; flex-wrap:wrap; justify-content:space-between; gap:40px;">
            <div style="flex:1; min-width:250px;">
                <h2 style="font-size:26px; font-weight:900; color:#FFD600; margin-bottom:15px;">GENIUS CREDIT BOUTIQUE</h2>
                <p style="color:#ccc; line-height:1.7; font-size:15px;">
                    Fast, Effective, and Personalized Credit Repair.<br>
                    Empowering clients with proven results and 25+ years of credit repair excellence.
                </p>
            </div>

            <div style="flex:1; min-width:200px;">
                <h3 style="font-size:18px; font-weight:700; color:#FFD600; margin-bottom:15px;">Quick Links</h3>
                <ul style="list-style:none; padding:0; line-height:2;">
                    <li><a href="/" style="color:#ccc; text-decoration:none;">Home</a></li>
                    <li><a href="{{ route('team') }}" style="color:#ccc; text-decoration:none;">About Us</a></li>
                    <li><a href="{{ route('services') }}" style="color:#ccc; text-decoration:none;">Services</a></li>
                    <li><a href="{{ route('contact') }}" style="color:#ccc; text-decoration:none;">Contact</a></li>
                </ul>
            </div>

            <div style="flex:1; min-width:250px;">
                <h3 style="font-size:18px; font-weight:700; color:#FFD600; margin-bottom:15px;">Contact Info</h3>
                <p style="color:#ccc; line-height:1.8; font-size:15px;">
                    W. Merrick Road<br>
                    Valley Stream, New York, 11580<br>
                    <strong>Phone:</strong> (718) 926-7806<br>
                    <strong>Email:</strong> geniuscreditboutique@gmail.com
                </p>
            </div>
        </div>

        <div style="border-top:1px solid rgba(255,255,255,0.1); margin-top:50px; padding-top:20px; text-align:center; font-size:14px; color:#888;">
            &copy; 2025 Genius Credit Boutique. All Rights Reserved. | <span style="color:#FFD600;">25+ Years of Credit Repair Excellence</span>
        </div>
    </footer>

    <!-- Floating WhatsApp Button (prefilled) -->
    <a id="waFloat" href="https://wa.me/17189267806" class="whatsapp-float" target="_blank" rel="noopener" title="Chat on WhatsApp">
        💬
    </a>

    <div class="toast" id="toast">WhatsApp opened. Press Send to submit.</div>

    <script>
        /* =========================
           CONFIG (single source of truth)
        ========================= */
        const WHATSAPP_NUMBER = '17189267806'; // +1 718-926-7806
        const BUSINESS_NAME = 'Genius Credit Boutique';

        /* =========================
           Toast helper
        ========================= */
        function showToast(text) {
            const t = document.getElementById('toast');
            if (!t) return;
            t.textContent = text || 'Done';
            t.classList.add('show');
            setTimeout(() => t.classList.remove('show'), 2600);
        }

        /* =========================
           WhatsApp link builder
        ========================= */
        function buildWaUrl(message) {
            return `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
        }

        /* =========================
           Prefill quick WhatsApp buttons
        ========================= */
        (function initQuickWhatsApp() {
            const quickBtn = document.getElementById('waQuickBtn');
            const floatBtn = document.getElementById('waFloat');

            const baseMsg =
`Hi ${BUSINESS_NAME}! I want a free consultation. Please guide me on the next step.`;

            const url = buildWaUrl(baseMsg);

            if (quickBtn) quickBtn.href = url;
            if (floatBtn) floatBtn.href = url;
        })();

        /* =========================
           EXTREME PARTICLE SYSTEM
        ========================= */
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            if (!particlesContainer) return;

            const colors = ['#FFEB3B', '#E53935', '#25D366', '#ffffff'];
            const particleCount = 50;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');

                const size = Math.random() * 4 + 2;
                const startX = Math.random() * 100;
                const drift = (Math.random() - 0.5) * 200;
                const duration = Math.random() * 15 + 10;
                const delay = Math.random() * 5;
                const color = colors[Math.floor(Math.random() * colors.length)];

                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                particle.style.left = startX + '%';
                particle.style.background = color;
                particle.style.boxShadow = `0 0 ${size * 2}px ${color}`;
                particle.style.setProperty('--drift', drift + 'px');
                particle.style.animationDuration = duration + 's';
                particle.style.animationDelay = delay + 's';

                particlesContainer.appendChild(particle);
            }
        }

        /* Cursor spotlight */
        document.addEventListener('mousemove', (e) => {
            const spotlight = document.querySelector('.spotlight');
            if (!spotlight) return;
            const x = (e.clientX / window.innerWidth) * 100;
            const y = (e.clientY / window.innerHeight) * 100;
            spotlight.style.background = `radial-gradient(ellipse at ${x}% ${y}%, rgba(255, 235, 59, 0.12) 0%, transparent 50%)`;
        });

        window.addEventListener('load', createParticles);

        /* Hover micro-interactions */
        const contactCards = document.querySelectorAll('.contact-card');
        contactCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        const inputs = document.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() { this.style.transform = 'scale(1.02)'; });
            input.addEventListener('blur', function() { this.style.transform = 'scale(1)'; });
        });

        /* Menu toggle */
        (function () {
            const menuToggle = document.getElementById('menu-toggle');
            const navbar = document.getElementById('navbar');
            if (!menuToggle || !navbar) return;

            const toggleMenu = () => {
                menuToggle.classList.toggle('active');
                navbar.classList.toggle('open');
            };

            menuToggle.addEventListener('click', toggleMenu);
            menuToggle.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    toggleMenu();
                }
            });
        })();
    </script>
@include('partials.popup')
</body>
</html>
