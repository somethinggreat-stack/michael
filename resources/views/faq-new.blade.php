<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Genius Credit Boutique</title>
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
        }

        /* Header */
       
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
            background: radial-gradient(circle, rgba(255, 235, 59, 0.03) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 56px;
            font-weight: 900;
            margin-bottom: 20px;
            letter-spacing: -1px;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero h1 span {
            color: var(--accent-yellow);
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

        .hero-subtitle {
            font-size: 20px;
            color: var(--text-gray);
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        /* Container */
        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 100px 40px;
        }

        /* FAQ Section */
        .faq-section {
            margin-bottom: 80px;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }

        .faq-section-title {
            font-size: 32px;
            font-weight: 900;
            margin-bottom: 32px;
            color: var(--accent-yellow);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .faq-section-title::before {
            content: '';
            width: 6px;
            height: 40px;
            background: var(--accent-yellow);
            border-radius: 3px;
        }

        .faq-item {
            background: var(--secondary-black);
            border: 2px solid var(--border-gray);
            border-radius: 12px;
            margin-bottom: 16px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .faq-item:hover {
            border-color: var(--accent-yellow);
        }

        .faq-item.active {
            border-color: var(--accent-yellow);
        }

        .faq-question {
            padding: 24px 30px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            transition: all 0.3s;
        }

        .faq-question:hover {
            background: rgba(255, 235, 59, 0.05);
        }

        .faq-question h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-white);
            flex: 1;
        }

        .faq-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--accent-yellow);
            color: var(--primary-black);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 900;
            transition: all 0.3s;
            flex-shrink: 0;
        }

        .faq-item.active .faq-icon {
            transform: rotate(45deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
        }

        .faq-answer-content {
            padding: 0 30px 30px;
            color: var(--text-gray);
            font-size: 16px;
            line-height: 1.8;
        }

        .faq-answer-content ul {
            list-style: none;
            margin-top: 16px;
        }

        .faq-answer-content li {
            padding: 8px 0;
            padding-left: 28px;
            position: relative;
        }

        .faq-answer-content li::before {
            content: '→';
            position: absolute;
            left: 0;
            color: var(--accent-yellow);
            font-weight: 900;
        }

        /* Contact CTA */
        .contact-cta {
            background: linear-gradient(135deg, var(--accent-red) 0%, #c62828 100%);
            padding: 60px 50px;
            text-align: center;
            border-radius: 20px;
            box-shadow: 0 30px 80px rgba(229, 57, 53, 0.3);
            position: relative;
            overflow: hidden;
            margin-top: 80px;
            opacity: 0;
            animation: fadeInUp 0.8s ease-out 0.8s both;
        }

        .contact-cta::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 15s linear infinite;
        }

        .contact-cta-content {
            position: relative;
            z-index: 1;
        }

        .contact-cta h2 {
            font-size: 36px;
            font-weight: 900;
            margin-bottom: 16px;
        }

        .contact-cta p {
            font-size: 18px;
            margin-bottom: 32px;
            opacity: 0.95;
        }

        .button-group {
            display: flex;
            gap: 16px;
            justify-content: center;
        }

        .cta-button {
            padding: 16px 40px;
            background: var(--text-white);
            color: var(--accent-red);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 24px rgba(255, 255, 255, 0.3);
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
  text-decoration: none;     /* removes underline */
  transition: all 0.3s ease;
}

.cta-button-secondary:hover {
  background: var(--accent-yellow);
  color: var(--primary-black);
  transform: translateY(-2px);
}

        /* Footer */
       
        /* Responsive */
        @media (max-width: 968px) {
            .hero h1 {
                font-size: 36px;
            }

            .nav-links {
                display: none;
            }

            .container {
                padding: 60px 20px;
            }

            .button-group {
                flex-direction: column;
            }

            .cta-button {
                width: 100%;
            }

            .faq-question h3 {
                font-size: 16px;
            }

            .hero {
                padding: 80px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
  <style>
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

    nav.open { max-height: 320px; }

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
            color: var(--text-white);
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }

        .logo:hover {
            color: var(--accent-yellow);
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

        /* Hero */
        .hero {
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
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 56px;
            font-weight: 900;
            margin-bottom: 20px;
            letter-spacing: -1px;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero h1 span {
            color: var(--accent-yellow);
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

        .hero-subtitle {
            font-size: 20px;
            color: var(--text-gray);
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.8;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
</style>





<style>
    /* Add this to your existing @media (max-width: 1024px) section */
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

    /* Updated max-height to accommodate more menu items */
    nav.open { 
        max-height: 450px; /* Increased from 320px */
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
</style>
<!-- Replace your existing header navigation with this updated version -->
<style>
  /* Header */
        .header {
            background: var(--primary-black);
            border-bottom: 1px solid var(--border-gray);
            position: sticky;
            top: 0;
            z-index: 1000;
            animation: slideDown 0.6s ease-out;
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

</style>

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
    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Frequently Asked <span>Questions</span></h1>
            <p class="hero-subtitle">
                Find answers to the most common questions about credit repair, our services, and how we can help you achieve financial freedom.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container">
        <!-- About Services -->
        <div class="faq-section">
            <h2 class="faq-section-title">About Our Services</h2>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>What services does Genius Credit Boutique offer?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>We offer comprehensive credit repair services including:</p>
                        <ul>
                            <li>Credit report analysis and dispute filing</li>
                            <li>Credit bureau negotiations</li>
                            <li>Credit monitoring and tracking</li>
                            <li>Financial education and credit counseling</li>
                            <li>Personalized credit improvement strategies</li>
                        </ul>
                        <p>All packages include direct disputes to all 3 major credit bureaus (Experian, Equifax, TransUnion) and sub-agencies.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>How is Genius Credit Boutique different from other companies?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>We stand out through our personalized approach and proven track record:</p>
                        <ul>
                            <li>Over 25 years of credit repair experience</li>
                            <li>Personalized strategies for each client's unique situation</li>
                            <li>Direct communication with leadership (Uncle Mike)</li>
                            <li>Comprehensive education throughout your journey</li>
                            <li>95% client success rate</li>
                            <li>Focus on long-term financial health, not just quick fixes</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>What's included in your service packages?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>We offer three main packages:</p>
                        <ul>
                            <li><strong>One Round Tester:</strong> Perfect for testing our process with one comprehensive dispute round</li>
                            <li><strong>Start Up Package:</strong> Most popular - multiple rounds of disputes, monitoring, and personalized guidance</li>
                            <li><strong>Premium Package:</strong> Complete credit overhaul with unlimited disputes and priority support</li>
                        </ul>
                        <p>All packages include secure online portal access, free credit report pull, and ongoing support.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- The Process -->
        <div class="faq-section">
            <h2 class="faq-section-title">The Credit Repair Process</h2>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>How does the credit repair process work?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Our proven 3-step process:</p>
                        <ul>
                            <li><strong>Step 1 - Setting Up:</strong> You securely share your information through our portal, and we pull your credit reports for free</li>
                            <li><strong>Step 2 - Review:</strong> Our experts analyze your reports and create custom disputes to all 3 bureaus and sub-agencies</li>
                            <li><strong>Step 3 - Covering All Aspects:</strong> We handle the disputes while teaching you credit maintenance strategies</li>
                        </ul>
                        <p>You can monitor your progress 24/7 through your secure online portal.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>How long does credit repair take?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>The timeline varies based on your unique situation, but most clients see results within 30-90 days. Factors affecting timeline include:</p>
                        <ul>
                            <li>The number and type of negative items on your report</li>
                            <li>How quickly credit bureaus respond (they have 30 days by law)</li>
                            <li>The complexity of your credit situation</li>
                            <li>Your compliance with our recommendations</li>
                        </ul>
                        <p>Complete credit repair typically takes 3-6 months for optimal results.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>What can you remove from my credit report?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>We can challenge any negative item on your credit report, including:</p>
                        <ul>
                            <li>Late payments and charge-offs</li>
                            <li>Collections accounts</li>
                            <li>Bankruptcies and foreclosures</li>
                            <li>Judgments and liens</li>
                            <li>Repossessions</li>
                            <li>Inquiries</li>
                            <li>Identity theft items</li>
                        </ul>
                        <p>We challenge inaccurate, unverifiable, or unfair items based on consumer protection laws like the Fair Credit Reporting Act (FCRA).</p>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>Is credit repair legal?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Yes, credit repair is 100% legal. It's your legal right under federal law (FCRA) to dispute any item on your credit report that is inaccurate, incomplete, unverifiable, or unfair.</p>
                        <p>We operate in full compliance with:</p>
                        <ul>
                            <li>Fair Credit Reporting Act (FCRA)</li>
                            <li>Credit Repair Organizations Act (CROA)</li>
                            <li>Fair Debt Collection Practices Act (FDCPA)</li>
                        </ul>
                        <p>Our methods are ethical, legal, and proven effective over 25 years.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Understanding Credit -->
        <div class="faq-section">
            <h2 class="faq-section-title">Understanding Credit</h2>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>What is a good credit score?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Credit scores range from 300-850. Here's the breakdown:</p>
                        <ul>
                            <li><strong>300-579:</strong> Poor Credit</li>
                            <li><strong>580-669:</strong> Fair Credit</li>
                            <li><strong>670-739:</strong> Good Credit</li>
                            <li><strong>740-799:</strong> Very Good Credit</li>
                            <li><strong>800-850:</strong> Excellent Credit</li>
                        </ul>
                        <p>For most mortgages, you'll need at least 580 (FHA) or 620 (conventional). For the best interest rates, aim for 740+.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>What factors affect my credit score?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Your credit score is calculated based on five main factors:</p>
                        <ul>
                            <li><strong>Payment History (35%):</strong> On-time vs. late payments</li>
                            <li><strong>Credit Utilization (30%):</strong> How much credit you're using vs. your limits</li>
                            <li><strong>Length of Credit History (15%):</strong> Age of your accounts</li>
                            <li><strong>Credit Mix (10%):</strong> Variety of credit types (cards, loans, etc.)</li>
                            <li><strong>New Credit (10%):</strong> Recent credit inquiries and new accounts</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>Will checking my credit hurt my score?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>No! Checking your own credit is a "soft pull" and does NOT affect your score. You should check your credit reports regularly.</p>
                        <p>However, when lenders check your credit for loan applications, that's a "hard inquiry" which may temporarily lower your score by a few points.</p>
                        <p>We provide free credit report pulls and continuous monitoring as part of our service.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>How long do negative items stay on my credit report?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Different items have different reporting periods:</p>
                        <ul>
                            <li><strong>Late Payments:</strong> 7 years from the delinquency date</li>
                            <li><strong>Collections:</strong> 7 years from original delinquency</li>
                            <li><strong>Charge-offs:</strong> 7 years</li>
                            <li><strong>Chapter 7 Bankruptcy:</strong> 10 years</li>
                            <li><strong>Chapter 13 Bankruptcy:</strong> 7 years</li>
                            <li><strong>Foreclosure:</strong> 7 years</li>
                            <li><strong>Hard Inquiries:</strong> 2 years</li>
                        </ul>
                        <p>However, we can challenge these items and potentially get them removed earlier if they're inaccurate or unverifiable.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Getting Started -->
        <div class="faq-section">
            <h2 class="faq-section-title">Getting Started</h2>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>How do I get started with Genius Credit Boutique?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Getting started is easy:</p>
                        <ul>
                            <li><strong>Step 1:</strong> Call us at (718) 926-7806 or sign up online</li>
                            <li><strong>Step 2:</strong> Choose your service package</li>
                            <li><strong>Step 3:</strong> Create your secure portal account</li>
                            <li><strong>Step 4:</strong> We pull your credit reports (free)</li>
                            <li><strong>Step 5:</strong> We begin working on your credit immediately</li>
                        </ul>
                        <p>The entire process takes less than 30 minutes to set up, and we start working on your credit right away!</p>
                    </div>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question" onclick="toggleFAQ(this)">
                    <h3>Can you help me if I have bad credit?</h3>
                    <div class="faq-icon">+</div>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Absolutely! Bad credit is exactly what we specialize in. No matter how low your score is or how many negative items you have, we can help.</p>
                        <p>We've successfully helped clients with:</p>
                        <ul>
                            <li>Credit scores as low as 400</li>
                            <li>Multiple bankruptcies</li>
                            <li>Foreclosures and repossessions</li>
                            <li>Extensive collections</li>
                            <li>Identity theft damage</li>
                        </ul>
                        <p>With over 25 years of experience, there's no credit situation we haven't seen and helped resolve.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact CTA -->
        <div class="contact-cta">
            <div class="contact-cta-content">
                <h2>Still Have Questions?</h2>
                <p>Our team is here to help. Contact us today and let's discuss how we can help you achieve your credit goals.</p>
                <div class="button-group">
                    <a href="tel:718-926-7806" class="cta-button">Call (718) 926-7806</a>
                    <a href="{{ route('vlog') }}" class="cta-button-secondary">Watch Our Videos</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
     <!-- Footer -->
<footer style="background:#000; color:#fff; padding:70px 40px 30px; font-family:'Inter',sans-serif; border-top:2px solid rgba(255,255,255,0.1);">
  <div style="max-width:1200px; margin:0 auto; display:flex; flex-wrap:wrap; justify-content:space-between; gap:40px;">

    <!-- Brand -->
    <div style="flex:1; min-width:250px;">
      <h2 style="font-size:26px; font-weight:900; color:#FFD600; margin-bottom:15px;">GENIUS CREDIT BOUTIQUE</h2>
      <p style="color:#ccc; line-height:1.7; font-size:15px;">
        Fast, Effective, and Personalized Credit Repair.<br>
        Empowering clients with proven results and 25+ years of credit repair excellence.
      </p>
    </div>

    <!-- Quick Links -->
    <div style="flex:1; min-width:200px;">
      <h3 style="font-size:18px; font-weight:700; color:#FFD600; margin-bottom:15px;">Quick Links</h3>
      <ul style="list-style:none; padding:0; line-height:2;">
        <li><a href="/" style="color:#ccc; text-decoration:none;">Home</a></li>
        <li><a href="{{ route('team') }}" style="color:#ccc; text-decoration:none;">About Us</a></li>
        <li><a href="{{ route('services') }}" style="color:#ccc; text-decoration:none;">Services</a></li>
        <li><a href="{{ route('contact') }}" style="color:#ccc; text-decoration:none;">Contact</a></li>
      </ul>
    </div>

    <!-- Contact -->
    <div style="flex:1; min-width:250px;">
      <h3 style="font-size:18px; font-weight:700; color:#FFD600; margin-bottom:15px;">Contact Info</h3>
      <p style="color:#ccc; line-height:1.8; font-size:15px;">
        W. Merrick Road<br>
        Valley Stream, New York, 11580<br>
        <strong>Phone:</strong> (718) 926-7806<br>
        <strong>Email:</strong> info@geniuscreditboutique.com
      </p>
      
    </div>

  </div>

  <div style="border-top:1px solid rgba(255,255,255,0.1); margin-top:50px; padding-top:20px; text-align:center; font-size:14px; color:#888;">
    &copy; 2025 Genius Credit Boutique. All Rights Reserved. | <span style="color:#FFD600;">25+ Years of Credit Repair Excellence</span>
  </div>
</footer>

    <script>
        function toggleFAQ(element) {
            const faqItem = element.parentElement;
            const answer = faqItem.querySelector('.faq-answer');
            const isActive = faqItem.classList.contains('active');

            // Close all FAQs
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
                item.querySelector('.faq-answer').style.maxHeight = '0';
            });

            // Open clicked FAQ if it wasn't active
            if (!isActive) {
                faqItem.classList.add('active');
                answer.style.maxHeight = answer.scrollHeight + 'px';
            }
        }
    </script>
        <script>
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
