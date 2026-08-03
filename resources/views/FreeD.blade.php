<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Free Credit Repair Resources - Genius Credit Boutique</title>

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

    /* Background Animations */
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
        radial-gradient(circle at 40% 80%, rgba(37, 211, 102, 0.06) 0%, transparent 50%);
      animation: meshMove 20s ease-in-out infinite alternate;
    }

    @keyframes meshMove {
      0% { transform: translate(0, 0) rotate(0deg); }
      100% { transform: translate(-3%, 3%) rotate(3deg); }
    }

    .gradient-lines {
      position: absolute;
      width: 100%; height: 100%;
      background: linear-gradient(45deg, transparent 30%, rgba(255, 235, 59, 0.03) 50%, transparent 70%);
      background-size: 200% 200%;
      animation: flowingLines 15s linear infinite;
    }

    @keyframes flowingLines {
      0% { background-position: 0% 0%; }
      100% { background-position: 200% 200%; }
    }

    .glowing-orbs { position: absolute; width: 100%; height: 100%; }

    .orb {
      position: absolute;
      border-radius: 50%;
      filter: blur(60px);
      animation: orbMove 25s ease-in-out infinite;
    }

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
    }

    @keyframes orbMove {
      0%, 100% { transform: translate(0, 0); }
      50% { transform: translate(50px, -80px); }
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

    .logo:hover { color: red; }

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

    .nav-links a:hover { color: var(--accent-yellow); }
    .nav-links a:hover::after { width: 100%; }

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

    @keyframes heroRotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    .hero-content { position: relative; z-index: 1; }

    .hero h1 {
      font-size: 56px;
      font-weight: 900;
      margin-bottom: 20px;
      letter-spacing: -1px;
      animation: fadeInUp 0.8s ease-out;
    }

    .hero h1 span { color: var(--accent-yellow); }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .hero-subtitle {
      font-size: 20px;
      color: var(--text-gray);
      max-width: 800px;
      margin: 0 auto 40px;
      line-height: 1.8;
      animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    /* Container */
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 100px 40px;
      position: relative;
      z-index: 1;
    }

    /* Resources */
    .resources-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 40px;
      margin-bottom: 80px;
    }

    .resource-card {
      background: rgba(26, 26, 26, 0.6);
      backdrop-filter: blur(10px);
      border: 2px solid var(--border-gray);
      border-radius: 16px;
      padding: 40px;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
    }

    .resource-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 235, 59, 0.1), transparent);
      transition: left 0.6s;
    }

    .resource-card:hover::before { left: 100%; }

    .resource-card:hover {
      transform: translateY(-8px);
      border-color: var(--accent-yellow);
      box-shadow:
        0 20px 60px rgba(255, 235, 59, 0.2),
        inset 0 0 30px rgba(255, 235, 59, 0.05);
    }

    .resource-icon { font-size: 60px; margin-bottom: 20px; display: block; }

    .resource-card h3 {
      font-size: 24px;
      font-weight: 900;
      color: var(--accent-yellow);
      margin-bottom: 16px;
    }

    .resource-card p {
      font-size: 15px;
      color: var(--text-gray);
      line-height: 1.8;
      margin-bottom: 24px;
    }

    .resource-features { list-style: none; margin-bottom: 24px; }

    .resource-features li {
      padding: 8px 0;
      padding-left: 28px;
      position: relative;
      font-size: 14px;
      color: var(--text-gray);
    }

    .resource-features li::before {
      content: '✓';
      position: absolute;
      left: 0;
      color: var(--accent-yellow);
      font-weight: 900;
    }

    /* Opt-in */
    .optin-section {
      background: rgba(26, 26, 26, 0.8);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 80px 60px;
      border: 2px solid var(--accent-yellow);
      margin-bottom: 80px;
      position: relative;
      overflow: hidden;
      box-shadow:
        0 20px 60px rgba(255, 235, 59, 0.2),
        inset 0 0 100px rgba(255, 235, 59, 0.05);
    }

    .optin-section::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -50%;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, rgba(255, 235, 59, 0.08) 0%, transparent 70%);
      animation: formGlow 15s ease-in-out infinite;
    }

    @keyframes formGlow {
      0%, 100% { transform: translate(0, 0); opacity: 0.5; }
      50% { transform: translate(-20%, 20%); opacity: 1; }
    }

    .optin-header {
      text-align: center;
      margin-bottom: 50px;
      position: relative;
      z-index: 1;
    }

    .optin-header h2 {
      font-size: 42px;
      font-weight: 900;
      margin-bottom: 16px;
    }

    .optin-header h2 span {
      color: var(--accent-yellow);
      text-shadow: 0 0 20px rgba(255, 235, 59, 0.4);
    }

    .optin-header p {
      font-size: 18px;
      color: var(--text-gray);
      max-width: 700px;
      margin: 0 auto;
    }

    .optin-form {
      max-width: 600px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .form-group { margin-bottom: 24px; }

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
    .form-group select:focus {
      outline: none;
      border-color: var(--accent-yellow);
      box-shadow:
        0 0 0 3px rgba(255, 235, 59, 0.1),
        inset 0 0 20px rgba(255, 235, 59, 0.05);
      background: rgba(0, 0, 0, 0.7);
    }

    .checkbox-group {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 30px;
    }

    .checkbox-group input[type="checkbox"] {
      width: 20px;
      height: 20px;
      margin-top: 2px;
      cursor: pointer;
    }

    .checkbox-group label {
      font-size: 14px;
      color: var(--text-gray);
      line-height: 1.6;
      cursor: pointer;
      text-transform: none;
    }

    /* PREMIUM BUTTON STYLING - Matching Main Page */
    .submit-button {
      width: 100%;
      height: 52px;
      padding: 0 32px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: var(--accent-yellow);
      color: #0b0b0b;
      border: 1px solid rgba(255, 235, 59, 0.25);
      border-radius: 14px;
      font-weight: 800;
      font-size: 15px;
      text-transform: uppercase;
      letter-spacing: 0.01em;
      line-height: 1;
      cursor: pointer;
      transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
      box-shadow:
        0 14px 28px rgba(0, 0, 0, 0.35),
        0 0 0 6px rgba(255, 235, 59, 0.12);
      position: relative;
      overflow: visible;
    }

    .submit-button:hover {
      transform: translateY(-1px);
      box-shadow:
        0 18px 34px rgba(0, 0, 0, 0.45),
        0 0 0 8px rgba(255, 235, 59, 0.16);
    }

    .submit-button:focus-visible {
      outline: none;
      box-shadow: 0 0 0 4px rgba(255, 235, 59, 0.30);
    }

    .submit-button:disabled {
      opacity: 0.75;
      cursor: not-allowed;
      transform: none;
    }

    @media (max-width: 640px) {
      .submit-button {
        width: 100%;
        min-width: 0;
      }
    }

    /* Benefits */
    .benefits-section {
      background: var(--secondary-black);
      border-radius: 16px;
      padding: 60px 40px;
      border: 2px solid var(--border-gray);
      margin-bottom: 80px;
    }

    .benefits-section h2 {
      font-size: 36px;
      font-weight: 900;
      text-align: center;
      margin-bottom: 50px;
    }

    .benefits-section h2 span { color: var(--accent-yellow); }

    .benefits-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }

    .benefit-item { text-align: center; padding: 30px 20px; }
    .benefit-item .icon { font-size: 48px; margin-bottom: 16px; display: block; }

    .benefit-item h3 {
      font-size: 20px;
      font-weight: 800;
      color: var(--accent-yellow);
      margin-bottom: 12px;
    }

    .benefit-item p {
      font-size: 14px;
      color: var(--text-gray);
      line-height: 1.6;
    }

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
    }

    @media (max-width: 968px) {
      .hero h1 { font-size: 36px; }
      .hero { padding: 80px 20px; }
      .container { padding: 60px 20px; }
      .optin-section { padding: 60px 30px; }
      .resources-grid { grid-template-columns: 1fr; }
      .orb { display: none; }
    }

    @media (min-width: 1025px) {
      .header-container { padding: 16px 28px; gap: 18px; }
      .logo { white-space: nowrap; flex: 0 0 auto; margin-right: 24px; }

      nav {
        flex: 1 1 auto;
        display: flex;
        justify-content: flex-end;
        margin-left: auto;
      }

      .nav-links { flex-wrap: nowrap; gap: 22px; min-width: 0; }
      .nav-links li { flex: 0 0 auto; }
      .nav-links a { white-space: nowrap; font-size: 13px; letter-spacing: 0.35px; }
      .nav-links li:nth-child(3) a { font-size: 12px; letter-spacing: 0.15px; }
      .login-button { white-space: nowrap; padding: 9px 18px; }
    }
  </style>
</head>

<body>
  <!-- Background Animations -->
  <div class="bg-animation-container">
    <div class="gradient-mesh"></div>
    <div class="gradient-lines"></div>
    <div class="glowing-orbs">
      <div class="orb orb-1"></div>
      <div class="orb orb-2"></div>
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

  <!-- Hero -->
  <section class="hero">
    <div class="hero-content">
      <h1>Free <span>Credit Repair</span> Resources</h1>
      <p class="hero-subtitle">
        Download our proven guides, checklists, and templates to start improving your credit score today — absolutely FREE!
      </p>
    </div>
  </section>

  <!-- Main Content -->
  <div class="container">
    <!-- Available Resources -->
    <div class="resources-grid">
      <div class="resource-card">
        <span class="resource-icon">📄</span>
        <h3>Credit Repair Starter Guide</h3>
        <p>A comprehensive 25-page guide covering everything you need to know about credit repair.</p>
        <ul class="resource-features">
          <li>Understanding your credit report</li>
          <li>Identifying errors and inaccuracies</li>
          <li>Step-by-step dispute process</li>
          <li>Credit building strategies</li>
        </ul>
      </div>

      <div class="resource-card">
        <span class="resource-icon">✅</span>
        <h3>Credit Dispute Letter Templates</h3>
        <p>Professional, legally-compliant letter templates you can customize and send immediately.</p>
        <ul class="resource-features">
          <li>5 proven dispute letter templates</li>
          <li>Ready to customize and send</li>
          <li>FCRA & FDCPA compliant</li>
          <li>Increase your success rate</li>
        </ul>
      </div>

      <div class="resource-card">
        <span class="resource-icon">📊</span>
        <h3>Credit Score Improvement Checklist</h3>
        <p>A actionable 30-day plan to boost your credit score fast.</p>
        <ul class="resource-features">
          <li>Daily action items</li>
          <li>Progress tracking system</li>
          <li>Quick wins for fast results</li>
          <li>Long-term strategies</li>
        </ul>
      </div>

      <div class="resource-card">
        <span class="resource-icon">🎓</span>
        <h3>Credit Basics Video Series</h3>
        <p>Access our exclusive 5-part video training on credit fundamentals.</p>
        <ul class="resource-features">
          <li>5 comprehensive video lessons</li>
          <li>Learn at your own pace</li>
          <li>Real-world examples</li>
          <li>Bonus Q&A session</li>
        </ul>
      </div>

      <div class="resource-card">
        <span class="resource-icon">💰</span>
        <h3>Debt Payoff Calculator</h3>
        <p>Excel spreadsheet to plan and track your debt elimination strategy.</p>
        <ul class="resource-features">
          <li>Easy-to-use calculator</li>
          <li>Multiple payoff strategies</li>
          <li>Visual progress charts</li>
          <li>Interest savings tracker</li>
        </ul>
      </div>

      <div class="resource-card">
        <span class="resource-icon">📞</span>
        <h3>Creditor Negotiation Scripts</h3>
        <p>Word-for-word scripts for negotiating with creditors and collectors.</p>
        <ul class="resource-features">
          <li>Proven negotiation tactics</li>
          <li>Debt settlement scripts</li>
          <li>Pay-for-delete strategies</li>
          <li>Know your rights</li>
        </ul>
      </div>
    </div>

    <!-- Opt-in Form -->
    <div class="optin-section">
      <div class="optin-header">
        <h2>Get <span>Instant Access</span> to All Resources</h2>
        <p>Enter your information below and we'll open WhatsApp with your request prefilled so you can send it instantly.</p>
      </div>

      <form class="optin-form" action="{{ route('lead.free-download') }}" method="POST" novalidate>
        @csrf
        <div class="form-group">
          <label for="firstName">First Name *</label>
          <input type="text" id="firstName" name="firstName" required />
        </div>

        <div class="form-group">
          <label for="lastName">Last Name *</label>
          <input type="text" id="lastName" name="lastName" required />
        </div>

        <div class="form-group">
          <label for="email">Email Address *</label>
          <input type="email" id="email" name="email" required />
        </div>

        <div class="form-group">
          <label for="phone">Phone Number *</label>
          <input type="tel" id="phone" name="phone" required />
        </div>

        <div class="form-group">
          <label for="creditGoal">What's Your Main Credit Goal?</label>
          <select id="creditGoal" name="creditGoal">
            <option value="">Select your goal...</option>
            <option value="buy-home">Buy a Home</option>
            <option value="buy-car">Buy a Car</option>
            <option value="get-loan">Get a Business Loan</option>
            <option value="improve-score">Improve Credit Score</option>
            <option value="remove-negatives">Remove Negative Items</option>
            <option value="other">Other</option>
          </select>
        </div>

        <div class="checkbox-group">
          <input type="checkbox" id="agree" name="agree" required />
          <label for="agree">
            I agree to receive emails and text messages with credit tips, resources, and special offers from Genius Credit Boutique. I can unsubscribe at any time.
          </label>
        </div>

        @include('partials.spam-fields')

        <button type="submit" class="submit-button">Get My FREE Resources Now</button>
      </form>
    </div>

    <!-- Benefits Section -->
    <div class="benefits-section">
      <h2>Why Download Our <span>Free Resources?</span></h2>
      <div class="benefits-grid">
        <div class="benefit-item">
          <span class="icon">⚡</span>
          <h3>Proven Results</h3>
          <p>Strategies used by thousands of successful clients over 25+ years</p>
        </div>

        <div class="benefit-item">
          <span class="icon">🎯</span>
          <h3>Expert Knowledge</h3>
          <p>Learn from Uncle Mike's decades of credit repair experience</p>
        </div>

        <div class="benefit-item">
          <span class="icon">💼</span>
          <h3>Professional Tools</h3>
          <p>The same templates and systems we use for our paying clients</p>
        </div>

        <div class="benefit-item">
          <span class="icon">🚀</span>
          <h3>Fast Implementation</h3>
          <p>Start taking action immediately with our step-by-step guides</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer style="background:#000; color:#fff; padding:70px 40px 30px; font-family:'Inter',sans-serif; border-top:2px solid rgba(255,255,255,0.1);">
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
          <li><a href="{{ route('home') }}" style="color:#ccc; text-decoration:none;">Home</a></li>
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
          <strong>Email:</strong> info@geniuscreditboutique.com
        </p>
      </div>
    </div>

    <div style="border-top:1px solid rgba(255,255,255,0.1); margin-top:50px; padding-top:20px; text-align:center; font-size:14px; color:#888;">
      &copy; 2025 Genius Credit Boutique. All Rights Reserved. | <span style="color:#FFD600;">25+ Years of Credit Repair Excellence</span>
    </div>
  </footer>

  <script>
    // Menu toggle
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

    // WhatsApp submit (SENDS TO: 17189267806)
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.querySelector('.optin-form');
      if (!form) return;

      form.addEventListener('submit', function (e) {
        e.preventDefault();

        const btn = form.querySelector('.submit-button');
        const originalText = btn.textContent;

        const firstName = document.getElementById('firstName').value.trim();
        const lastName  = document.getElementById('lastName').value.trim();
        const email     = document.getElementById('email').value.trim();
        const phone     = document.getElementById('phone').value.trim();

        const goalSelect = document.getElementById('creditGoal');
        const goalText = (goalSelect && goalSelect.value)
          ? goalSelect.options[goalSelect.selectedIndex].text
          : 'Not specified';

        const agreed = document.getElementById('agree').checked;
        if (!agreed) {
          alert('Please agree to receive communications to continue.');
          return;
        }

        // Required fields guard (in case browser validation is bypassed)
        if (!firstName || !lastName || !email || !phone) {
          alert('Please fill in all required fields.');
          return;
        }

        btn.textContent = 'Opening WhatsApp...';
        btn.disabled = true;

        const now = new Date();
        const msg =
`🎯 FREE RESOURCE REQUEST

👤 Name: ${firstName} ${lastName}
📧 Email: ${email}
📱 Phone: ${phone}
🎯 Goal: ${goalText}
📅 ${now.toLocaleDateString()} ${now.toLocaleTimeString()}

✅ User agreed to receive communications`;

        // Capture the lead in our dashboard first. WhatsApp still opens either
        // way — a CRM hiccup must never cost the visitor their download.
        // From the form, so the honeypot and signed timestamp are included.
        const payload = new FormData(form);
        payload.append('first_name', firstName);
        payload.append('last_name', lastName);
        payload.append('email', email);
        payload.append('phone', phone);
        payload.append('credit_goal', goalText);

        fetch(@json(route('lead.free-download')), {
          method: 'POST',
          body: payload,
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).catch(function () { /* keep going regardless */ });

        const waNumber = '17189267806';
        const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
        window.open(waUrl, '_blank', 'noopener,noreferrer');

        alert('WhatsApp opened. Please press Send to submit your request.');

        form.reset();
        btn.textContent = originalText;
        btn.disabled = false;
      });
    });
  </script>
@include('partials.popup')
</body>
</html>