<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Vlog – Genius Credit Boutique</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">

  <style>
    /* =========================
       Design Tokens (High Contrast)
    ========================= */
    :root{
      --bg:#0b0b0b;
      --bg-2:#121212;
      --panel:#161616;
      --text:#f5f5f5;
      --muted:#bfbfbf;
      --line:#242424;

      /* Brand */
      --accent:#FFD600;         /* Gold */
      --accent-2:#E6C200;       /* Hover/Darker Gold */
      --danger:#ff4747;
      --radius:14px;
      --chip-radius:999px;
      --shadow:0 8px 28px rgba(0,0,0,.45);

      /* Mapped vars used by header block below to avoid undefined CSS vars */
      --accent-yellow: var(--accent);
      --primary-black:#000;     /* header bg */
      --secondary-black:#0f0f0f;
      --border-gray:#242424;
      --text-white:#ffffff;
      --text-gray:#bfbfbf;
      --accent-red:#e53935;
    }

    *{box-sizing:border-box;margin:0;padding:0}
    html,body{height:100%}
    body{
      font-family:Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
      background:var(--bg); color:var(--text); line-height:1.6;
      -webkit-font-smoothing:antialiased; -moz-osx-font-smoothing:grayscale;
    }
    a{color:inherit;text-decoration:none}

    .wrap{max-width:1200px;margin:0 auto;padding:28px 22px}

    /* =========================
       Hero
    ========================= */
    .hero{
      position:relative;display:grid;place-items:center;text-align:center;
      padding:84px 22px;border-bottom:2px solid var(--accent);
      background:
        linear-gradient(180deg,rgba(0,0,0,.72),rgba(0,0,0,.86)),
        radial-gradient(80% 60% at 50% 0%, rgba(255,214,0,.08), transparent 60%),
        #000;
    }
    .kicker{
      display:inline-block;border:1px solid var(--accent);color:var(--accent);
      padding:6px 10px;border-radius:6px;font-weight:900;font-size:12px;
      letter-spacing:.8px;text-transform:uppercase;margin-bottom:14px
    }
    .hero h1{font-size:clamp(32px,4.6vw,54px);font-weight:900}
    .hero p{max-width:820px;color:#eaeaea;margin:10px auto 18px}
    .hero .buttons{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}

    /* =========================
       Buttons (new + mapping for old classes)
    ========================= */
    .btn{
      padding:12px 18px;border-radius:12px;font-weight:800;border:1px solid transparent;
      display:inline-flex;align-items:center;gap:10px;transition:.18s ease;
    }
    /* Primary */
    .btn--primary, .btn-yellow{
      background:var(--accent); color:#000; border-color:var(--accent);
    }
    .btn--primary:hover, .btn-yellow:hover{
      background:var(--accent-2); border-color:var(--accent-2)
    }
    /* Outline / Ghost */
    .btn--outline, .btn-ghost, .small{
      background:rgba(255,214,0,.08); color:var(--accent); border-color:var(--accent);
    }
    .btn--outline:hover, .btn-ghost:hover, .small:hover{
      background:var(--accent); color:#000; box-shadow:0 0 14px rgba(255,214,0,.55);
    }
    .btn--sm{padding:8px 14px;border-radius:10px;font-size:12.5px}

    /* =========================
       Controls
    ========================= */
    .controls{display:grid;grid-template-columns:1fr;gap:14px;margin:28px 0 10px}
    .filters{display:flex;flex-wrap:wrap;gap:12px}
    .chip{
      padding:8px 14px;border-radius:var(--chip-radius);font-weight:800;font-size:13px;
      background:rgba(255,214,0,.12); color:var(--accent); border:1px solid var(--accent);
      cursor:pointer; user-select:none; transition:.18s ease;
    }
    .chip:hover{ background:rgba(255,214,0,.22) }
    .chip.active{
      background:var(--accent); color:#000; box-shadow:0 0 12px rgba(255,214,0,.55);
    }

    .search{display:flex;gap:10px;align-items:center}
    .search input{
      flex:1; padding:12px 14px; border-radius:12px; outline:none;
      background:#0f0f0f; border:1px solid var(--line); color:var(--text);
      transition:.18s ease;
    }
    .search input::placeholder{ color:#8a8a8a }
    .search input:focus{ border-color:var(--accent); box-shadow:0 0 8px rgba(255,214,0,.35) }

    .viewbtn{
      padding:12px 14px; border-radius:10px; font-weight:800;
      border:1px solid var(--accent);
      background:rgba(255,214,0,.08); color:var(--accent);
      transition:.18s ease;
    }
    .viewbtn:hover{ background:var(--accent); color:#000 }

    /* =========================
       Grid & Cards
    ========================= */
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:16px}
    @media (max-width:1024px){.grid{grid-template-columns:repeat(2,1fr)}}
    @media (max-width:640px){.grid{grid-template-columns:1fr}}

    .card{
      background:linear-gradient(180deg, var(--panel), #0e0e0e);
      border:1px solid var(--line); border-radius:var(--radius);
      overflow:hidden; display:flex; flex-direction:column; box-shadow:var(--shadow);
      transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .card:hover{
      transform:translateY(-2px);
      border-color:rgba(255,214,0,.35);
      box-shadow:0 10px 26px rgba(0,0,0,.5), 0 0 18px rgba(255,214,0,.12);
    }

    .thumb{position:relative;aspect-ratio:16/9;background:#000;overflow:hidden}
    .thumb img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .25s ease}
    .duration{
      position:absolute;right:8px;bottom:8px;background:rgba(0,0,0,.65);
      padding:4px 7px;border-radius:8px;font-size:12px;font-weight:800;color:#fff;border:1px solid rgba(255,255,255,.2)
    }
    /* Shorts pill */
    .duration.short{
      background:rgba(0,0,0,.78);
      border:1px solid rgba(255,214,0,.35);
      font-weight:900; letter-spacing:.3px
    }
    .play{position:absolute;inset:0;display:grid;place-items:center;background:radial-gradient(transparent, rgba(0,0,0,.35));opacity:0;transition:opacity .2s}
    .play svg{filter:drop-shadow(0 4px 18px rgba(0,0,0,.7))}
    .thumb:hover .play{opacity:1} .thumb:hover img{transform:scale(1.03)}

    .body{padding:16px}
    .tag{
      display:inline-block;background:rgba(255,214,0,.12);border:1px solid var(--accent);color:var(--accent);
      padding:4px 8px;border-radius:6px;font-size:11px;font-weight:900;text-transform:uppercase;margin-bottom:10px
    }
    .title{font-weight:900;font-size:18px;line-height:1.35;margin-bottom:6px}
    .meta{font-size:13px;color:var(--muted)}
    .actions{display:flex;gap:10px;padding:14px 16px 18px}
    .small{padding:8px 12px;border-radius:8px;font-weight:800;font-size:12px;border:1px solid var(--accent);}

    /* =========================
       Modal
    ========================= */
    .modal{position:fixed;inset:0;background:rgba(0,0,0,.92);display:none;align-items:center;justify-content:center;padding:20px;z-index:60}
    .modal.open{display:flex}
    .player{width:min(1100px,96vw);aspect-ratio:16/9;background:#000;border-radius:12px;overflow:hidden;border:1px solid var(--line)}
    .close{position:absolute;top:18px;right:18px;background:#111;border:1px solid var(--line);padding:8px 12px;border-radius:8px;font-weight:800;color:#eee}
    .close:hover{border-color:var(--accent);color:var(--accent)}

    /* Accessibility */
    :focus-visible{outline:2px solid var(--accent); outline-offset:2px; border-radius:6px}

    /* === Pagination (carousel-like pages) === */
    .pager{
      display:flex;flex-wrap:wrap;gap:10px;justify-content:center;
      margin:26px 0 6px
    }
    .page-btn{
      min-width:40px;height:40px;padding:0 12px;border-radius:10px;
      border:1px solid var(--accent);background:rgba(255,214,0,.08);
      color:var(--accent);font-weight:900;letter-spacing:.3px;cursor:pointer;
      transition:.18s ease
    }
    .page-btn:hover{ background:var(--accent); color:#000 }
    .page-btn[disabled]{opacity:.45;cursor:not-allowed;background:transparent}
    .page-btn.active{ background:var(--accent); color:#000; box-shadow:0 0 12px rgba(255,214,0,.45) }

    /* slide animation between pages */
    .grid.slide-in-left{ animation: slideInLeft .28s ease both }
    .grid.slide-in-right{ animation: slideInRight .28s ease both }
    @keyframes slideInLeft{
      from{opacity:.0;transform:translateX(-18px)} to{opacity:1;transform:translateX(0)}
    }
    @keyframes slideInRight{
      from{opacity:.0;transform:translateX(18px)} to{opacity:1;transform:translateX(0)}
    }
  </style>
</head>
<body>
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

    .menu-toggle span {
      display: block;
      height: 3px;
      width: 100%;
      background: var(--accent-yellow);
      border-radius: 2px;
      transition: all 0.3s ease;
    }

    /* Hamburger Active Animation */
    .menu-toggle.active span:nth-child(1) { transform: translateY(9px) rotate(45deg); }
    .menu-toggle.active span:nth-child(2) { opacity: 0; }
    .menu-toggle.active span:nth-child(3) { transform: translateY(-9px) rotate(-45deg); }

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

      nav.open { max-height: 450px; }

      .nav-links {
        flex-direction: column;
        gap: 16px;
        text-align: center;
        padding: 20px 0;
      }

      .nav-links a { font-size: 15px; letter-spacing: 0.5px; }

      .login-button { margin-top: 10px; }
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
      to   { transform: translateY(0);      opacity: 1; }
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

    .logo:hover { color: var(--accent-yellow); }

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
      to   { transform: rotate(360deg); }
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
      to   { opacity: 1; transform: translateY(0); }
    }

    .hero-subtitle {
      font-size: 20px;
      color: var(--text-gray);
      max-width: 800px;
      margin: 0 auto;
      line-height: 1.8;
      animation: fadeInUp 0.8s ease-out 0.2s both;
    }

    @media (max-width: 768px) {
      .promo-bar { padding: 10px 15px; }
      .promo-text { font-size: 12px; display: block; margin-bottom: 10px; }
      .promo-button { margin-left: 0; font-size: 12px; padding: 6px 16px; }
      .header-container { padding: 15px 20px; }
      .logo { font-size: 18px; }
      .login-button { padding: 8px 20px; }
    }

    @media (max-width: 480px) {
      .logo { font-size: 16px; }
    }

    .logo {
      color: #d32f2f;
    }

    .logo:hover {
      color: red;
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
                <li><a href="{{ route('Business') }}#pre-approvals">PRE-APPROVALS/Business Loans</a></li>
             
             
                <li><a href="{{ route('faq') }}">FAQ</a></li>
                   <li><a href="{{ route('team') }}">TEAM</a></li>
           <li><a href="{{ route('vlog') }}">Vlog Library</a></li>
<li><a href="{{ route('FreeD') }}">Free Downloads</a></li>                <li><a href="{{ route('contact') }}" class="login-button">Contact Us</a></li>
            </ul>
        </nav>
    </div>
</header>

  <!-- Hero -->
  <section class="hero">
    <div>
      <span class="kicker">Education • Motivation • Real Credit Wins</span>
      <h1>GCB Vlog</h1>
      <p>Short, punchy episodes on fixing credit, mortgage readiness, dispute tactics, and mindset — hosted by Uncle Mike.</p>
      <div class="buttons">
        <a class="btn btn--primary btn-yellow" href="#videos">Watch Latest</a>
        <a class="btn btn--outline btn-ghost" href="{{ route('contact') }}">Free Consultation</a>
      </div>
    </div>
  </section>

  <main class="wrap" id="videos">
    <!-- Controls -->
    <div class="controls">
      <div class="filters" id="filters"></div>
      <div class="search">
        <input id="q" type="search" placeholder="Search episodes… (e.g., mortgage, inquiries, utilization)" />
        <button class="viewbtn" id="toggleView" aria-label="Toggle view">Toggle Grid/List</button>
      </div>
    </div>

    <!-- Grid -->
    <div class="grid" id="grid" aria-live="polite"></div>
    <!-- Pager -->
    <div class="pager" id="pager" aria-label="Video pages"></div>
  </main>

  <!-- Modal Player -->
  <div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Video player">
    <button class="close" id="closeModal">Close ✕</button>
    <div class="player" id="player"></div>
  </div>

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
          <li><a href="{{ route('vlog') }}" style="color:#ccc; text-decoration:none;">VIDEO TIPS</a></li>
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
    // ---------- BASE DATA (your existing long-form videos) ----------
    const VIDEOS = [
      { id:"QlDut3qRN8M", title:"What Is a Good Credit Score? (Ranges + Targets)", duration:"06:21", tag:"Education", date:"2025-10-25", thumb:"https://i.ytimg.com/vi/QlDut3qRN8M/hqdefault.jpg", topics:["ranges","basics","fico","vantage"] },
      { id:"U4kfsVE2f98", title:"The Psychology of Bad Credit (Break the Shame Loop)", duration:"04:07", tag:"Mindset", date:"2025-10-23", thumb:"https://i.ytimg.com/vi/U4kfsVE2f98/hqdefault.jpg", topics:["mindset","habits","behavior"] },
      { id:"bbMhwwLKCQQ", title:"From Bad Credit to New Beginnings — Real Stories", duration:"03:12", tag:"Stories", date:"2025-10-21", thumb:"https://i.ytimg.com/vi/bbMhwwLKCQQ/hqdefault.jpg", topics:["case study","results"] },
      { id:"YvJqPBcQtw4", title:"Legal Traps in the Fine Print (Stop Resetting the Clock)", duration:"05:02", tag:"Legal", date:"2025-10-19", thumb:"https://i.ytimg.com/vi/YvJqPBcQtw4/hqdefault.jpg", topics:["fdcpa","sol","collections"] },
      { id:"gcJ7S9ogplY", title:"Our 3-Step Dispute System (Exact Workflow)", duration:"02:58", tag:"Process", date:"2025-10-17", thumb:"https://i.ytimg.com/vi/gcJ7S9ogplY/hqdefault.jpg", topics:["workflow","disputes"] },
      { id:"gFN19Sk8JLg", title:"10 Important Facts About Credit You Must Know", duration:"04:41", tag:"Education", date:"2025-10-15", thumb:"https://i.ytimg.com/vi/gFN19Sk8JLg/hqdefault.jpg", topics:["facts","fundamentals"] },
      { id:"6VFB0LaVVwk", title:"Cash-Only Mindset Will Keep You Poor (Do This Instead)", duration:"03:54", tag:"Mindset", date:"2025-10-13", thumb:"https://i.ytimg.com/vi/6VFB0LaVVwk/hqdefault.jpg", topics:["credit vs cash","wealth"] },
      { id:"ppt4GiKlD94", title:"AI Will Be Cruel to Bad Credit — Why You Must Act Now", duration:"05:29", tag:"Trends", date:"2025-10-12", thumb:"https://i.ytimg.com/vi/ppt4GiKlD94/hqdefault.jpg", topics:["ai","lending","risk"] },
      { id:"UZ55mQCe328", title:"Check Your Reports Often (Free + Safe Methods)", duration:"03:20", tag:"Pro Tip", date:"2025-10-10", thumb:"https://i.ytimg.com/vi/UZ55mQCe328/hqdefault.jpg", topics:["monitoring","identity theft"] },
      { id:"9vuTQpnsWrg", title:"10 Credit Hacks for 2024–2025 (Legit Tactics)", duration:"07:01", tag:"Hacks", date:"2025-10-08", thumb:"https://i.ytimg.com/vi/9vuTQpnsWrg/hqdefault.jpg", topics:["authorized user","rescore","balance transfers"] }
    ];

    // ---------- YOUR SHORTS URLS ----------
   // ---------- YOUR SHORTS (YOU CONTROL TITLES) ----------
const SHORTS = [
  { url: "https://youtube.com/shorts/4XUGgwkVM1g?feature=share", title: "WE USE POWERFUL LEGAL DISPUTES TO FIGHT THE CREDIT BUREAUS" },
  { url: "https://youtube.com/shorts/Cuij5mj7C-U?feature=share", title: "CHALLENGE THE CREDIT BUREAUS ON YOUR OWN" },
  { url: "https://youtube.com/shorts/yWYuLnWsUjk?feature=share", title: "CREDIT REPAIR SCAMS, WHAT TO LOOK FOR" },
  { url: "https://youtube.com/shorts/JXhFhb4i9c0?feature=share", title: "BREAKING THE CREDIT CODE WITH MIKE" },
  { url: "https://youtube.com/shorts/9S5ySmU6CHY?feature=share", title: "CHANGE YOUR FAMILY LEGACY IN 100 DAYS" },
  { url: "https://youtube.com/shorts/OiEGklBu04c?feature=share", title: "WHAT TO DO IF A DEBT COLLECTOR TAKES YOU TO COURT" },
  { url: "https://youtube.com/shorts/iD-OervKKck?feature=share", title: "HOW TO USE CASH ADVANCES ON YOUR CREDIT CARDS" },
  { url: "https://youtube.com/shorts/K9tSzX7qcrk?feature=share", title: "MONEY MOVES: WHY ARE CREDIT UNIONS BETTER" },
  { url: "https://youtube.com/shorts/ogjH3Gth_do?feature=share", title: "GET A BUSINESS LOAN PRE-APPROVAL BEFORE YOU APPLY" },

  // ----

  { url: "https://youtube.com/shorts/T__d5FczFdo?feature=share", title: "FREEZE YOUR CREDIT INFO. STOP NEGATIVE INFO" },
  { url: "https://youtube.com/shorts/Rr20nZUuLa4?feature=share", title: "NO MORE CREDIT TRAUMA. CALL UNCLE MIKE" },
  { url: "https://youtube.com/shorts/Wqp8e5NhvII?feature=share", title: "WHAT IS GCB? CRAFTING 700 SCORES. COME SEE" },
  { url: "https://youtube.com/shorts/bPl2jxLefrI?feature=share", title: "IS CREDIT PROFILE THE SAME AS CREDIT SCORE?" },
  { url: "https://youtube.com/shorts/sglrVZVCorc?feature=share", title: "FIX YOUR CREDIT OVERNIGHT TRUE OR FALSE?" },
  { url: "https://youtube.com/shorts/Cu2dtwpAJEU?feature=share", title: "LET’S TALK MORTGAGES: DO YOU KNOW AHT PMI IS" },
  { url: "https://youtube.com/shorts/gIJMNH1C_CA?feature=share", title: "30 DAY LATE CAN DROP YOUR SCORE 100 POINTS: AUTOPAY" },
  { url: "https://youtube.com/shorts/phmVWFAMfBQ?feature=share", title: "HOW BAD LIFE HABITS KILL YOUR CREDIT SCORE" },
  { url: "https://youtube.com/shorts/cAswwW3kFJo?feature=share", title: "GOOD CREDIT BEATS CASH ALL DAY" },

  // ----

  { url: "https://youtube.com/shorts/dtgTVxd1aDE?feature=share", title: "AI IS TELLING ALL YOUR BUSINESS" },
  { url: "https://youtube.com/shorts/P6bBlQVnDX8?feature=share", title: "OOPS I FORGOT. SET AUTOPAY FOR ALL PAYMENTS" },
  { url: "https://youtube.com/shorts/gepA1c7nnxI?feature=share", title: "CREDIT IS NOT A COST ITS AN INVESTMENT. TRY THE TESTER" },

  { url: "https://youtube.com/shorts/wMS4JEKOtPA?feature=share", title: "CREDIT COUNSELING CAN HELP / NEED HELP?" },

  { url: "https://youtube.com/shorts/PDY2H2tBeAo?feature=share", title: "STOP MISSING OUT ON YOUR BETTER LIFE" },
 

  // ----

  { url: "https://youtube.com/shorts/Tlgel_hARCM?feature=share", title: "SELF HELP – FIGHTING BACK" },

  { url: "https://youtube.com/shorts/dUUlM9Y6xis?feature=share", title: "GREAT CREDIT IS AN EMOTIONAL CHOICE" },
  
 


  // ----

  { url: "https://youtube.com/shorts/zUnY8qUN8aE?feature=share", title: "CREDIT IS A RELATIONSHIP TREAT IT LIKE LOVER" },

  { url: "https://youtube.com/shorts/rJmC7JM2RCQ?feature=share", title: "LETS DISPEL SOME CREDIT UN-TRUTHS" },

  { url: "https://youtube.com/shorts/fjs6aRK4OP4?feature=share", title: "NEGOTIATE YOUR CREDIT CARD INTEREST RATE" },
  { url: "https://youtube.com/shorts/StWqfwiAz6w?feature=share", title: "CREATE YOUR OWN TRADELINES" },
  { url: "https://youtube.com/shorts/VoEi7cvRUag?feature=share", title: "CREDIT KARMA IS NOT FREE DON’T BE FOOLED" },


  // ----

 
  { url: "https://youtube.com/shorts/KIQdTWWoCb4?feature=share", title: "MARRIAGE AND DIVORCE CAN KILL CREDIT SCORES" },
  { url: "https://youtube.com/shorts/2S-oVW9tygQ?feature=share", title: "WHEN TO FREEZE YOUR CREDIT REPORT" },
  { url: "https://youtube.com/shorts/RINI2HV-TBc?feature=share", title: "BUILD 700 CREDIT FROM SCRATCH" },

  { url: "https://youtube.com/shorts/CQxOhfEgVmk?feature=share", title: "TACKLE THE MONSTER CREDIT BUREAUS. NO FEAR" },
  { url: "https://youtube.com/shorts/iRAfOpr9wT4?feature=share", title: "STOP THINKING YOU CAN LIVE WITHOUT CREDIT LETS GO" }
];



    // ---------- TAGS (added Shorts) ----------
    const TAGS = ["All","Education","Mindset","Stories","Legal","Process","Pro Tip","Hacks","Trends","Shorts"];

    // ---------- DOM ----------
    const grid = document.getElementById("grid");
    const modal = document.getElementById("modal");
    const player = document.getElementById("player");
    const closeModal = document.getElementById("closeModal");
    const q = document.getElementById("q");
    const filters = document.getElementById("filters");
    const toggleViewBtn = document.getElementById("toggleView");
    const pager = document.getElementById("pager");

    // Pagination config
    const PER_PAGE = 9;
    let state = { tag:"All", query:"", list:false, page:1 };
    let lastPage = 1;

    // ---------- HELPERS ----------
    const getIdFromUrl = (url) => {
      try{
        const u = new URL(url);
        if (u.pathname.startsWith("/shorts/")) return u.pathname.split("/")[2];
        return u.searchParams.get("v") || "";
      }catch{ return ""; }
    };

    async function fetchMeta(url){
      const endpoint = "https://noembed.com/embed?url=" + encodeURIComponent(url);
      try{
        const res = await fetch(endpoint, {cache:"no-store"});
        if(!res.ok) throw new Error("noembed failed");
        const j = await res.json();
        return { title: j.title || "", thumb: j.thumbnail_url || "" };
      }catch(e){
        const id = getIdFromUrl(url);
        return { title: "YouTube Short", thumb: id ? `https://i.ytimg.com/vi/${id}/hqdefault.jpg` : "" };
      }
    }

    // Remove duplicates by extracting unique video IDs from URLs
    function getUniqueUrls(urls) {
      const seenIds = new Set();
      const uniqueUrls = [];
      
      for (const url of urls) {
        const id = getIdFromUrl(url);
        if (id && !seenIds.has(id)) {
          seenIds.add(id);
          uniqueUrls.push(url);
        }
      }
      
      return uniqueUrls;
    }

  async function loadShorts(){
  const today = new Date().toISOString().slice(0,10);

  // Existing video IDs (avoid collisions with your long videos)
  const existingIds = new Set(VIDEOS.map(v => v.id));

  // Deduplicate Shorts by extracted ID
  const seen = new Set();
  const uniqueShorts = [];
  for (const s of SHORTS) {
    const id = getIdFromUrl(s.url);
    if (!id) continue;
    if (seen.has(id)) continue;
    seen.add(id);
    uniqueShorts.push({ ...s, id });
  }

  const items = await Promise.all(uniqueShorts.map(async (s) => {
    // Skip if already exists in VIDEOS
    if (existingIds.has(s.id)) return null;

    // If you provided a title, use it. Otherwise try fetching from noembed.
    let meta = { title: "", thumb: "" };
    if (!s.title || !s.title.trim()) {
      meta = await fetchMeta(s.url);
    }

    const finalTitle =
      (s.title && s.title.trim())
        ? s.title.trim()
        : (meta.title || "YouTube Short");

    return {
      id: s.id,
      title: finalTitle,
      duration: "",
      tag: "Shorts",
      date: today,
      thumb: meta.thumb || `https://i.ytimg.com/vi/${s.id}/hqdefault.jpg`,
      topics: ["short"]
    };
  }));

  const validShorts = items.filter(Boolean);
  VIDEOS.push(...validShorts);

  // Final dedupe by ID across all videos
  const videoMap = new Map();
  VIDEOS.forEach(v => {
    if (!v.id) return;
    if (!videoMap.has(v.id)) videoMap.set(v.id, v);
  });

  VIDEOS.length = 0;
  VIDEOS.push(...videoMap.values());
}


    function renderFilters(){
      filters.innerHTML = TAGS.map(t => `<button class="chip ${state.tag===t?'active':''}" data-tag="${t}">${t}</button>`).join("");
      filters.querySelectorAll(".chip").forEach(ch => ch.onclick = () => {
        state.tag = ch.dataset.tag;
        state.page = 1;
        render();
      });
    }

    function card(v){
      const dateTxt = v.date ? new Date(v.date).toLocaleDateString() : "";
      const durationHtml = v.duration
        ? `<div class="duration">${v.duration}</div>`
        : `<div class="duration short">SHORT</div>`;
      const thumb = v.thumb || `https://i.ytimg.com/vi/${v.id}/hqdefault.jpg`;
      const safeTitle = (v.title || "").replace(/</g,"&lt;").replace(/>/g,"&gt;");
      return `
      <article class="card" data-id="${v.id}">
        <div class="thumb" role="button" aria-label="Play ${safeTitle}" data-play="${v.id}">
          <img loading="lazy" src="${thumb}" alt="${safeTitle}">
          ${durationHtml}
          <div class="play">
            <svg width="70" height="70" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="32" cy="32" r="30" stroke="white" stroke-opacity=".65" stroke-width="3"/>
              <path d="M26 22v20l18-10-18-10z" fill="white"/>
            </svg>
          </div>
        </div>
        <div class="body">
          <span class="tag">${v.tag}</span>
          <h3 class="title">${safeTitle}</h3>
          <div class="meta">${dateTxt} • YouTube</div>
        </div>
        <div class="actions">
          <a class="btn btn--outline small" href="https://youtube.com/watch?v=${v.id}" target="_blank" rel="noopener">Open on YouTube</a>
          <button class="btn btn--outline small" data-play="${v.id}">Play Here</button>
        </div>
      </article>`;
    }

    function buildPager(totalPages){
      if(!pager) return;
      const p = state.page;

      const windowSize = 7;
      let start = Math.max(1, p - Math.floor(windowSize/2));
      let end   = Math.min(totalPages, start + windowSize - 1);
      start = Math.max(1, end - windowSize + 1);

      const parts = [];
      parts.push(`<button class="page-btn" ${p===1?'disabled':''} data-nav="prev">‹ Prev</button>`);

      if(start > 1){
        parts.push(`<button class="page-btn" data-page="1">1</button>`);
        if(start > 2) parts.push(`<span style="align-self:center;color:#888;">…</span>`);
      }

      for(let i=start;i<=end;i++){
        parts.push(`<button class="page-btn ${i===p?'active':''}" data-page="${i}">${i}</button>`);
      }

      if(end < totalPages){
        if(end < totalPages-1) parts.push(`<span style="align-self:center;color:#888;">…</span>`);
        parts.push(`<button class="page-btn" data-page="${totalPages}">${totalPages}</button>`);
      }

      parts.push(`<button class="page-btn" ${p===totalPages?'disabled':''} data-nav="next">Next ›</button>`);
      pager.innerHTML = parts.join("");

      pager.querySelectorAll(".page-btn[data-page]").forEach(btn=>{
        btn.onclick = () => {
          lastPage = state.page;
          state.page = parseInt(btn.getAttribute("data-page"),10);
          render();
        };
      });

      const prevBtn = pager.querySelector('.page-btn[data-nav="prev"]');
      const nextBtn = pager.querySelector('.page-btn[data-nav="next"]');
      if(prevBtn) prevBtn.onclick = () => { if(state.page>1){ lastPage=state.page; state.page--; render(); } };
      if(nextBtn) nextBtn.onclick = () => { if(state.page<totalPages){ lastPage=state.page; state.page++; render(); } };
    }

    function render(){
      const qwords = state.query.trim().toLowerCase().split(/\s+/).filter(Boolean);
      let items = VIDEOS.filter(v => state.tag==="All" ? true : v.tag===state.tag);
      if(qwords.length){
        items = items.filter(v => {
          const hay = (v.title+" "+v.tag+" "+(v.topics||[]).join(" ")).toLowerCase();
          return qwords.every(w => hay.includes(w));
        });
      }
      items.sort((a,b)=> (b.date||"").localeCompare(a.date||""));

      const total = items.length;
      const totalPages = Math.max(1, Math.ceil(total / PER_PAGE));
      if(state.page > totalPages) state.page = totalPages;
      const startIdx = (state.page - 1) * PER_PAGE;
      const endIdx = startIdx + PER_PAGE;
      const pageItems = items.slice(startIdx, endIdx);

      grid.style.gridTemplateColumns = state.list ? "1fr" : "";

      const dirClass = (state.page > lastPage) ? "slide-in-right" :
                       (state.page < lastPage) ? "slide-in-left" : "";
      grid.classList.remove("slide-in-left","slide-in-right");

      grid.innerHTML = pageItems.map(card).join("") || `<p style="color:#bbb">No videos match your search.</p>`;
      if(dirClass) grid.classList.add(dirClass);

      grid.querySelectorAll("[data-play]").forEach(el => el.onclick = () => openModal(el.dataset.play));

      buildPager(totalPages);
    }

    function openModal(id){
      modal.classList.add("open");
      player.innerHTML = `<iframe width="100%" height="100%" src="https://www.youtube.com/embed/${id}?autoplay=1&rel=0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`;
    }
    function closePlayer(){
      modal.classList.remove("open");
      player.innerHTML="";
    }

    q.addEventListener("input", (e)=>{ state.query = e.target.value; state.page = 1; render(); });
    closeModal.addEventListener("click", closePlayer);
    modal.addEventListener("click", (e)=>{ if(e.target===modal) closePlayer(); });
    document.addEventListener("keydown", (e)=>{ if(e.key==="Escape") closePlayer(); });

    document.addEventListener("keydown",(e)=>{
      const totalPages = Math.max(1, Math.ceil(VIDEOS.length / PER_PAGE));
      if(e.key==="ArrowRight"){ if(state.page < totalPages){ lastPage=state.page; state.page++; render(); } }
      if(e.key==="ArrowLeft"){  if(state.page > 1){ lastPage=state.page; state.page--; render(); } }
    });

    toggleViewBtn.onclick = ()=>{ state.list = !state.list; render(); };

    // Init
    (async () => {
      renderFilters();
      await loadShorts();
      render();

      const ld = {
        "@context":"https://schema.org",
        "@type":"ItemList",
        "itemListElement": VIDEOS.map((v,i)=>({
          "@type":"ListItem","position":i+1,
          "url":"https://www.youtube.com/watch?v="+v.id,
          "item":{"@type":"VideoObject","name":v.title,"thumbnailUrl":v.thumb || `https://i.ytimg.com/vi/${v.id}/hqdefault.jpg`,"uploadDate":v.date}
        }))
      };
      const s=document.createElement("script"); s.type="application/ld+json"; s.textContent=JSON.stringify(ld); document.head.appendChild(s);
    })();

    const menuToggle = document.getElementById('menu-toggle');
    const navbar = document.getElementById('navbar');
    if(menuToggle && navbar){
      menuToggle.addEventListener('click', () => {
        menuToggle.classList.toggle('active');
        navbar.classList.toggle('open');
      });
    }
  </script>
@include('partials.popup')
</body>
</html>