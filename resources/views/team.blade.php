<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Our Team - Genius Credit Boutique</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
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

    :root{
      --primary-black:#000000;
      --secondary-black:#1a1a1a;
      --accent-yellow:#FFEB3B;
      --accent-red:#E53935;
      --text-white:#ffffff;
      --text-gray:#b0b0b0;
      --border-gray:#333333;

      /* subtle UI */
      --panel:#0f0f0f;
      --panel-2:#141414;
      --shadow: 0 24px 80px rgba(0,0,0,.55);
      --shadow-soft: 0 16px 50px rgba(0,0,0,.45);
    }

    body{
      font-family:'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: var(--primary-black);
      color: var(--text-white);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
      overflow-x:hidden;
    }

    /* =========================
       Header / Nav (unchanged core)
    ========================= */
    .menu-toggle{
      display:none;
      flex-direction:column;
      justify-content:center;
      gap:6px;
      width:28px;
      height:22px;
      cursor:pointer;
      z-index:1100;
    }
    .menu-toggle span{
      display:block;
      height:3px;
      width:100%;
      background: var(--accent-yellow);
      border-radius:2px;
      transition: all .3s ease;
    }
    .menu-toggle.active span:nth-child(1){ transform: translateY(9px) rotate(45deg); }
    .menu-toggle.active span:nth-child(2){ opacity:0; }
    .menu-toggle.active span:nth-child(3){ transform: translateY(-9px) rotate(-45deg); }

    .header{
      background: var(--primary-black);
      border-bottom:1px solid var(--border-gray);
      position:sticky;
      top:0;
      z-index:1000;
      animation: slideDown .6s ease-out;
    }
    @keyframes slideDown{
      from{ transform: translateY(-100%); opacity:0; }
      to{ transform: translateY(0); opacity:1; }
    }

    .promo-bar{
      background: var(--secondary-black);
      padding:12px 20px;
      text-align:center;
      border-bottom:1px solid var(--border-gray);
    }
    @media (max-width:768px){ .promo-bar{ padding:10px 15px; } }

    .promo-text{
      color: var(--accent-yellow);
      font-weight:700;
      font-size:14px;
      letter-spacing:.5px;
    }
    @media (max-width:768px){
      .promo-text{ font-size:12px; display:block; margin-bottom:10px; }
    }

    .promo-button{
      display:inline-block;
      padding:6px 20px;
      background: var(--accent-yellow);
      color: var(--primary-black);
      text-decoration:none;
      border-radius:4px;
      font-weight:700;
      font-size:13px;
      margin-left:16px;
      transition: all .3s;
    }
    @media (max-width:768px){
      .promo-button{ margin-left:0; font-size:12px; padding:6px 16px; }
    }
    .promo-button:hover{
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(255,235,59,.4);
    }

    .header-container{
      max-width: 1400px;
      margin:0 auto;
      padding:20px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      gap:18px;
    }
    @media (max-width:1024px){ .header-container{ padding:15px 20px; } }

    .logo{
      font-size:24px;
      font-weight:900;
      color:#d32f2f;
      text-transform:uppercase;
      letter-spacing:1px;
      transition: all .3s;
      white-space:nowrap;
    }
    @media (max-width:768px){ .logo{ font-size:18px; } }
    @media (max-width:480px){ .logo{ font-size:16px; } }
    .logo:hover{ color:red; }

    .nav-links{
      display:flex;
      gap:32px;
      list-style:none;
      align-items:center;
    }
    .nav-links a{
      color: var(--text-white);
      text-decoration:none;
      font-weight:600;
      font-size:14px;
      text-transform:uppercase;
      letter-spacing:.5px;
      transition: all .3s;
      position:relative;
    }
    .nav-links a::after{
      content:'';
      position:absolute;
      bottom:-5px;
      left:0;
      width:0;
      height:2px;
      background: var(--accent-yellow);
      transition: width .3s;
    }
    .nav-links a:hover{ color: var(--accent-yellow); }
    .nav-links a:hover::after{ width:100%; }

    .login-button{
      padding:10px 28px;
      background: var(--accent-red);
      color:white;
      border-radius:6px;
      font-weight:700;
      transition: all .3s;
      display:inline-block;
    }
    @media (max-width:480px){ .login-button{ padding:8px 20px; } }
    .login-button:hover{
      background:#d32f2f;
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(229,57,53,.4);
    }

    @media (max-width:1024px){
      .menu-toggle{ display:flex; }
      nav{
        position:absolute;
        top:100%;
        left:0;
        width:100%;
        background: var(--primary-black);
        overflow:hidden;
        max-height:0;
        transition:max-height .4s ease;
        border-top:1px solid var(--border-gray);
      }
      nav.open{ max-height: 520px; }
      .nav-links{
        flex-direction:column;
        gap:16px;
        text-align:center;
        padding:20px 0;
      }
      .nav-links a{ font-size:15px; letter-spacing:.5px; }
      .login-button{ margin-top:10px; }
    }

    /* =========================
       Hero (refined, same palette)
    ========================= */
    .hero{
      padding: 96px 40px 86px;
      text-align:center;
      border-bottom:2px solid var(--accent-yellow);
      position:relative;
      overflow:hidden;
      background:
        radial-gradient(900px 450px at 15% 15%, rgba(255,235,59,.12), transparent 60%),
        radial-gradient(900px 450px at 85% 30%, rgba(229,57,53,.10), transparent 60%),
        linear-gradient(to bottom, rgba(0,0,0,.0), rgba(0,0,0,.35));
    }
    @media (max-width:768px){ .hero{ padding:80px 20px 70px; } }
    @media (max-width:480px){ .hero{ padding:60px 20px 58px; } }

    .hero::before{
      content:'';
      position:absolute;
      inset:-60%;
      background: conic-gradient(from 180deg, rgba(255,235,59,.06), rgba(229,57,53,.05), rgba(255,235,59,.06));
      filter: blur(10px);
      animation: rotate 18s linear infinite;
      opacity:.55;
    }
    @keyframes rotate{
      from{ transform: rotate(0deg); }
      to{ transform: rotate(360deg); }
    }
    .hero-content{ position:relative; z-index:1; }

    .hero h1{
      font-size:56px;
      font-weight:900;
      margin-bottom:16px;
      letter-spacing:-1px;
      animation: fadeInUp .8s ease-out;
    }
    @media (max-width:968px){ .hero h1{ font-size:36px; } }
    @media (max-width:480px){ .hero h1{ font-size:28px; } }
    .hero h1 span{ color: var(--accent-yellow); }

    @keyframes fadeInUp{
      from{ opacity:0; transform: translateY(30px); }
      to{ opacity:1; transform: translateY(0); }
    }

    .hero-subtitle{
      font-size:20px;
      color: var(--text-gray);
      max-width: 880px;
      margin:0 auto;
      line-height:1.9;
      animation: fadeInUp .8s ease-out .2s both;
    }
    @media (max-width:768px){ .hero-subtitle{ font-size:18px; } }
    @media (max-width:480px){ .hero-subtitle{ font-size:16px; } }

    /* =========================
       Container
    ========================= */
    .container{
      max-width: 1200px;
      margin:0 auto;
      padding: 86px 40px 100px;
    }
    @media (max-width:968px){ .container{ padding:60px 20px 70px; } }
    @media (max-width:480px){ .container{ padding:40px 15px 55px; } }

    /* =========================
       Team Intro (tightened)
    ========================= */
    .team-intro{
      text-align:center;
      margin-bottom: 52px;
      opacity:0;
      animation: fadeInUp .8s ease-out .35s both;
    }
    .team-intro h2{
      font-size:42px;
      font-weight:900;
      margin-bottom:14px;
      color: var(--text-white);
    }
    @media (max-width:768px){ .team-intro h2{ font-size:32px; } }
    @media (max-width:480px){ .team-intro h2{ font-size:26px; } }

    .team-intro h2 span{ color: var(--accent-yellow); }

    .team-intro p{
      font-size:18px;
      color: var(--text-gray);
      max-width: 760px;
      margin:0 auto;
      line-height:1.9;
    }
    @media (max-width:768px){ .team-intro p{ font-size:16px; } }
    @media (max-width:480px){ .team-intro p{ font-size:15px; } }

    /* =========================
       NEW: Team Grid (3 in a row on PC)
       - same colors
       - Umair section uses same yellow palette (no teal)
    ========================= */
    .team-grid{
      display:grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 28px;
      margin-bottom: 64px;
      align-items: stretch;
    }
    @media (max-width:1024px){
      .team-grid{ grid-template-columns: 1fr; gap: 26px; }
    }

    .team-member{
      opacity:0;
      animation: fadeInUp .8s ease-out both;
      background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
      border: 1px solid rgba(255,255,255,.08);
      border-radius: 18px;
      padding: 18px;
      box-shadow: var(--shadow-soft);
      position: relative;
      overflow:hidden;
    }

    .team-member::before{
      content:'';
      position:absolute;
      inset:0;
      background:
        radial-gradient(600px 220px at 50% 0%, rgba(255,235,59,.08), transparent 60%),
        radial-gradient(600px 220px at 0% 100%, rgba(229,57,53,.05), transparent 65%);
      opacity:.75;
      pointer-events:none;
    }

    .team-member > *{ position:relative; z-index:1; }

    .team-member:nth-child(1){ animation-delay: .55s; }
    .team-member:nth-child(2){ animation-delay: .70s; }
    .team-member:nth-child(3){ animation-delay: .85s; }

    .member-image{
      width:100%;
      height: 300px;
      background: var(--secondary-black);
      border-radius: 14px;
      margin-bottom: 18px;
      border: 2px solid rgba(255,255,255,.10);
      overflow:hidden;
      position:relative;
      transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
    }
    @media (max-width:1024px){ .member-image{ height: 320px; } }
    @media (max-width:480px){ .member-image{ height: 280px; } }

    .member-image img{
      width:100%;
      height:100%;
      object-fit: cover;
      transform: scale(1.02);
      transition: transform .45s ease;
    }

    .member-image:hover{
      transform: translateY(-6px);
      box-shadow: 0 20px 60px rgba(255,235,59,.18);
      border-color: rgba(255,235,59,.55);
    }
    .member-image:hover img{ transform: scale(1.06); }

    .member-role{
      display:inline-block;
      padding: 8px 14px;
      background: var(--accent-yellow);
      color: var(--primary-black);
      border-radius: 8px;
      font-size: 12px;
      font-weight: 900;
      text-transform: uppercase;
      letter-spacing: 1.2px;
      margin-bottom: 10px;
    }

    /* REMOVE teal theme; keep same palette for Umair too */
    .member-role.tech{
      background: linear-gradient(135deg, var(--accent-yellow) 0%, #FFD600 100%);
      color: var(--primary-black);
    }

    .member-name{
      font-size: 26px;
      font-weight: 900;
      margin-bottom: 6px;
      color: var(--text-white);
      line-height: 1.2;
    }
    @media (max-width:480px){ .member-name{ font-size: 23px; } }

    .member-title{
      font-size: 16px;
      color: rgba(255,235,59,.95);
      font-weight: 800;
      margin-bottom: 14px;
    }
    .member-title.tech{
      color: rgba(255,235,59,.95);
    }

    .member-bio{
      font-size: 15px;
      color: var(--text-gray);
      line-height: 1.85;
      margin-bottom: 16px;
    }

    .member-highlights{
      background: rgba(0,0,0,.35);
      border-radius: 14px;
      padding: 18px;
      border: 1px solid rgba(255,255,255,.10);
      transition: transform .25s ease, border-color .25s ease;
    }
    .member-highlights.tech{
      border-color: rgba(255,235,59,.22);
    }

    .member-highlights h4{
      font-size: 16px;
      color: var(--accent-yellow);
      margin-bottom: 10px;
      font-weight: 900;
      letter-spacing: .2px;
    }
    .member-highlights ul{ list-style:none; }

    .member-highlights li{
      padding: 10px 0;
      padding-left: 30px;
      position:relative;
      font-size: 14px;
      color: var(--text-gray);
      transition: transform .2s ease, color .2s ease;
      border-top: 1px solid rgba(255,255,255,.06);
    }
    .member-highlights li:first-child{ border-top:none; }

    .member-highlights li::before{
      content:'✓';
      position:absolute;
      left:0;
      color: var(--accent-yellow);
      font-weight: 900;
      font-size: 18px;
      top: 8px;
    }
    .member-highlights.tech li::before{ color: var(--accent-yellow); }

    .member-highlights li:hover{
      color: var(--text-white);
      transform: translateX(4px);
    }

    /* =========================
       Values (kept, slightly tightened)
    ========================= */
    .values-section{
      background: var(--secondary-black);
      border-radius: 20px;
      padding: 70px 56px;
      margin: 70px 0;
      border: 2px solid var(--border-gray);
      opacity:0;
      animation: fadeInUp .8s ease-out 1.0s both;
      box-shadow: var(--shadow);
    }
    @media (max-width:968px){
      .values-section{ padding: 56px 28px; margin: 55px 0; }
    }
    @media (max-width:480px){
      .values-section{ padding: 40px 18px; margin: 40px 0; border-radius: 12px; }
    }

    .values-header{ text-align:center; margin-bottom: 50px; }
    @media (max-width:768px){ .values-header{ margin-bottom: 36px; } }

    .values-header h2{
      font-size:42px;
      font-weight:900;
      margin-bottom: 14px;
    }
    @media (max-width:768px){ .values-header h2{ font-size:32px; } }
    @media (max-width:480px){ .values-header h2{ font-size:26px; } }
    .values-header h2 span{ color: var(--accent-yellow); }

    .values-header p{
      font-size:18px;
      color: var(--text-gray);
      max-width: 720px;
      margin:0 auto;
    }
    @media (max-width:768px){ .values-header p{ font-size:16px; } }
    @media (max-width:480px){ .values-header p{ font-size:15px; } }

    .values-grid{
      display:grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 26px;
    }
    @media (max-width:968px){ .values-grid{ grid-template-columns: 1fr; gap: 20px; } }

    .value-item{
      text-align:center;
      padding: 26px 18px;
      border-radius: 16px;
      background: rgba(0,0,0,.25);
      border: 1px solid rgba(255,255,255,.08);
      transition: transform .25s ease, border-color .25s ease;
    }
    .value-item:hover{
      transform: translateY(-6px);
      border-color: rgba(255,235,59,.25);
    }

    .value-icon{
      font-size: 54px;
      margin-bottom: 14px;
      display:block;
      filter: drop-shadow(0 10px 24px rgba(0,0,0,.35));
    }
    @media (max-width:480px){ .value-icon{ font-size: 48px; } }

    .value-item h3{
      font-size: 20px;
      font-weight: 900;
      margin-bottom: 10px;
      color: var(--accent-yellow);
    }
    @media (max-width:480px){ .value-item h3{ font-size: 18px; } }

    .value-item p{
      font-size: 14px;
      color: var(--text-gray);
      line-height: 1.75;
    }

    /* =========================
       CTA (kept)
    ========================= */
    .cta-section{
      background: linear-gradient(135deg, var(--accent-red) 0%, #c62828 100%);
      padding: 74px 56px;
      text-align:center;
      border-radius: 20px;
      box-shadow: 0 30px 80px rgba(229,57,53,.3);
      position:relative;
      overflow:hidden;
      opacity:0;
      animation: fadeInUp .8s ease-out 1.15s both;
    }
    @media (max-width:968px){ .cta-section{ padding: 58px 28px; } }
    @media (max-width:480px){ .cta-section{ padding: 40px 18px; border-radius: 12px; } }

    .cta-section::before{
      content:'';
      position:absolute;
      top:-50%;
      right:-50%;
      width:200%;
      height:200%;
      background: radial-gradient(circle, rgba(255,255,255,.10) 0%, transparent 70%);
      animation: rotate 15s linear infinite;
    }

    .cta-section h2{
      font-size: 42px;
      font-weight: 900;
      margin-bottom: 16px;
      position:relative;
      z-index:1;
    }
    @media (max-width:768px){ .cta-section h2{ font-size:32px; } }
    @media (max-width:480px){ .cta-section h2{ font-size:24px; } }

    .cta-section p{
      font-size: 18px;
      margin-bottom: 34px;
      max-width: 650px;
      margin-left:auto;
      margin-right:auto;
      opacity:.95;
      position:relative;
      z-index:1;
      line-height:1.85;
    }
    @media (max-width:768px){ .cta-section p{ font-size:16px; margin-bottom: 28px; } }
    @media (max-width:480px){ .cta-section p{ font-size:15px; } }

    .button-group{
      display:flex;
      gap:16px;
      justify-content:center;
      position:relative;
      z-index:1;
      flex-wrap:wrap;
    }
    @media (max-width:968px){ .button-group{ flex-direction:column; gap:12px; } }

    .cta-button{
      padding: 18px 48px;
      background: var(--text-white);
      color: var(--accent-red);
      text-decoration:none;
      border-radius: 10px;
      font-weight: 800;
      font-size: 15px;
      text-transform: uppercase;
      letter-spacing: .6px;
      transition: all .25s ease;
    }
    @media (max-width:968px){ .cta-button{ width:100%; padding: 16px 40px; } }
    @media (max-width:480px){ .cta-button{ padding: 14px 32px; font-size: 14px; } }
    .cta-button:hover{
      transform: translateY(-4px);
      box-shadow: 0 10px 30px rgba(255,255,255,.30);
    }

    .cta-button-secondary{
      background: transparent;
      border: 2px solid var(--text-white);
      color: var(--text-white);
      box-shadow:none;
      padding: 16px 40px;
      border-radius: 10px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: .6px;
      cursor:pointer;
      display:inline-block;
      text-decoration:none;
      transition: all .25s ease;
      font-size: 15px;
    }
    @media (max-width:968px){ .cta-button-secondary{ width:100%; } }
    @media (max-width:480px){ .cta-button-secondary{ padding: 14px 32px; font-size: 14px; } }
    .cta-button-secondary:hover{
      background: var(--text-white);
      color: var(--accent-red);
      transform: translateY(-2px);
    }

    /* =========================
       Footer (kept)
    ========================= */
    footer{
      background:#000;
      color:#fff;
      padding: 70px 40px 30px;
      font-family:'Inter', sans-serif;
      border-top: 2px solid rgba(255,255,255,.1);
    }
    @media (max-width:768px){ footer{ padding:50px 20px 20px; } }

    .footer-content{
      max-width:1200px;
      margin:0 auto;
      display:flex;
      flex-wrap:wrap;
      justify-content:space-between;
      gap:40px;
    }
    @media (max-width:768px){ .footer-content{ gap:30px; } }

    .footer-section{ flex:1; min-width:250px; }
    @media (max-width:480px){ .footer-section{ min-width:100%; } }

    .footer-section h2{
      font-size:26px;
      font-weight:900;
      color:#FFD600;
      margin-bottom:15px;
    }
    @media (max-width:480px){ .footer-section h2{ font-size:22px; } }

    .footer-section h3{
      font-size:18px;
      font-weight:700;
      color:#FFD600;
      margin-bottom:15px;
    }
    @media (max-width:480px){ .footer-section h3{ font-size:16px; } }

    .footer-section p{
      color:#ccc;
      line-height:1.7;
      font-size:15px;
    }
    @media (max-width:480px){ .footer-section p{ font-size:14px; } }

    .footer-section ul{ list-style:none; padding:0; line-height:2; }
    .footer-section ul li a{
      color:#ccc;
      text-decoration:none;
      transition: color .3s;
    }
    .footer-section ul li a:hover{ color:#FFD600; }

    .footer-bottom{
      border-top:1px solid rgba(255,255,255,.1);
      margin-top:50px;
      padding-top:20px;
      text-align:center;
      font-size:14px;
      color:#888;
    }
    @media (max-width:768px){ .footer-bottom{ margin-top:30px; font-size:12px; } }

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

      <div class="menu-toggle" id="menu-toggle" aria-label="Toggle Menu" role="button" tabindex="0">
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
      <h1>Meet Our <span>Expert Team</span></h1>
      <p class="hero-subtitle">
        With over 25 years of combined experience, our dedicated team is committed to helping you achieve financial freedom through personalized credit repair solutions.
      </p>
    </div>
  </section>

  <!-- Main Content -->
  <div class="container">
    <!-- Team Intro -->
    <div class="team-intro">
      <h2>Leadership That <span>Transforms Lives</span></h2>
      <p>
        Our leadership team brings decades of expertise in credit repair, financial services, and client success. We're not just credit experts — we're your partners in building a better financial future.
      </p>
    </div>

    <!-- Team Grid: 3 in a row on PC -->
    <div class="team-grid">
      <!-- Member 1 -->
      <div class="team-member">
        <div class="member-image">
          <img src="{{ asset('images/kalu.jpg') }}" alt="Michael Eric Markland" class="member-photo">
        </div>
        <span class="member-role">Chief Information Officer</span>
        <h3 class="member-name">Michael Eric Markland</h3>
        <p class="member-title">aka "Uncle Mike"</p>
        <p class="member-bio">
          With over 25 years in the credit repair industry, Michael Eric Markland has helped thousands of clients transform their credit and their lives. His passion for financial education and personalized service has made Genius Credit Boutique a trusted name in credit repair.
        </p>
        <div class="member-highlights">
          <h4>Expertise & Achievements</h4>
          <ul>
            <li>25+ years of credit repair experience</li>
            <li>Helped over 1,000 clients achieve financial freedom</li>
            <li>Expert in credit law and consumer rights</li>
            <li>Certified credit consultant</li>
            <li>Passionate educator and advocate</li>
          </ul>
        </div>
      </div>

      <!-- Member 2 -->
      <div class="team-member">
        <div class="member-image">
          <img src="{{ asset('images/kaluwife.jpg') }}" alt="Kaerissa Markland" class="member-photo">
        </div>
        <span class="member-role">Chief Operating Officer</span>
        <h3 class="member-name">Kaerissa Markland</h3>
        <p class="member-title">Operations Director</p>
        <p class="member-bio">
          Kaerissa Markland brings exceptional organizational skills and a client-first mindset to Genius Credit Boutique. Her dedication to operational excellence ensures every client receives the highest quality service and personalized attention throughout their credit repair journey.
        </p>
        <div class="member-highlights">
          <h4>Expertise & Achievements</h4>
          <ul>
            <li>Operations management expert</li>
            <li>Client success specialist</li>
            <li>Process optimization professional</li>
            <li>Committed to exceptional service delivery</li>
            <li>Passionate about client satisfaction</li>
          </ul>
        </div>
      </div>

      <!-- Member 3 (Umair) -->
    <div class="team-member">
  <div class="member-image">
    <img src="{{ asset('images/U.jpg') }}" alt="Muhammad Umair" class="member-photo">
  </div>

  <span class="member-role tech">Full Stack Web Engineer</span>
  <h3 class="member-name">Muhammad Umair Arshad</h3>
 

  <p class="member-bio">
    Muhammad Umair drives the technology strategy at Genius Credit Boutique, leading the design, development, and maintenance of our web platforms. His strong background in full-stack development and system architecture ensures our digital systems are secure, scalable, and deliver a seamless client experience.
  </p>

  <div class="member-highlights tech">
    <h4>Expertise & Achievements</h4>
    <ul>
      <li>Full-stack web application development</li>
      <li>Web system architecture & scalability</li>
      <li>Cybersecurity & data protection</li>
      <li>Process automation & digital innovation</li>
    </ul>
  </div>
</div>

    </div>

    <!-- Values -->
    <div class="values-section">
      <div class="values-header">
        <h2>Our <span>Core Values</span></h2>
        <p>These principles guide everything we do at Genius Credit Boutique</p>
      </div>

      <div class="values-grid">
        <div class="value-item">
          <span class="value-icon">🎯</span>
          <h3>Integrity</h3>
          <p>We operate with complete transparency and honesty, always putting our clients' best interests first.</p>
        </div>
        <div class="value-item">
          <span class="value-icon">💪</span>
          <h3>Excellence</h3>
          <p>We strive for the highest standards in everything we do, from client service to results delivery.</p>
        </div>
        <div class="value-item">
          <span class="value-icon">❤️</span>
          <h3>Compassion</h3>
          <p>We understand the emotional toll of credit problems and treat every client with empathy and respect.</p>
        </div>
        <div class="value-item">
          <span class="value-icon">📚</span>
          <h3>Education</h3>
          <p>We empower our clients with knowledge, teaching them how to maintain good credit for life.</p>
        </div>
        <div class="value-item">
          <span class="value-icon">🚀</span>
          <h3>Results</h3>
          <p>We're committed to delivering real, measurable improvements to our clients' credit scores.</p>
        </div>
        <div class="value-item">
          <span class="value-icon">🤝</span>
          <h3>Partnership</h3>
          <p>We view our clients as partners, working together to achieve long-term financial success.</p>
        </div>
      </div>
    </div>

    <!-- CTA -->
    <div class="cta-section">
      <h2>Ready to Work With Our Team?</h2>
      <p>Experience the Genius Credit Boutique difference. Let our expert team guide you to financial freedom.</p>
      <div class="button-group">
        <a href="{{ route('vlog') }}" class="cta-button">Watch Our Videos</a>
        <a href="tel:718-926-7806" class="cta-button-secondary">Call (718) 926-7806</a>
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

    // allow keyboard toggle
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
