<?php
/**
 * RASA Academic Support - 404 Error Page
 */
http_response_code(404);
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>404 - Page Not Found | RASA Academic Support</title>
    <meta name="robots" content="noindex, nofollow" />
    <link rel="icon" type="image/png" href="/images/logo.png">
    <meta name="theme-color" content="#0d1f3c" />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
      :root {
        --navy:  #0d1f3c;
        --gold:  #c8982a;
        --gold-l:#e8bb5a;
        --cream: #faf7f2;
        --off:   #f0ebe1;
        --mid:   #7a8899;
        --dark:  #07121f;
        --white: #ffffff;
        --radius:4px;
        --trans: 0.35s cubic-bezier(0.4,0,0.2,1);
      }
      html { scroll-behavior: smooth; }
      body {
        font-family: "DM Sans", sans-serif;
        background: var(--cream);
        color: var(--navy);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        overflow-x: hidden;
      }
      body::before {
        content: "";
        position: fixed;
        inset: 0;
        background-image:
          radial-gradient(ellipse 80% 60% at 50% -10%, rgba(200,152,42,.08) 0%, transparent 70%),
          url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        background-size: cover, 200px 200px;
        pointer-events: none;
        z-index: 0;
      }
      h1,h2,h3,h4,h5 { font-family: "Cormorant Garamond", Georgia, serif; }
      ::-webkit-scrollbar { width: 6px; }
      ::-webkit-scrollbar-track { background: var(--off); }
      ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }
      .container { max-width: 1160px; margin: 0 auto; padding: 0 32px; }
      .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 14px 32px;
        font-family: "DM Sans", sans-serif;
        font-size: 13px;
        font-weight: 500;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        cursor: pointer;
        border: none;
        text-decoration: none;
        transition: var(--trans);
        border-radius: var(--radius);
        position: relative;
        z-index: 1;
      }
      .btn-primary { background: var(--gold); color: var(--dark); }
      .btn-primary:hover { background: var(--gold-l); transform: translateY(-2px); box-shadow: 0 12px 40px rgba(200,152,42,.35); }
      .btn-outline { background: transparent; border: 1.5px solid var(--navy); color: var(--navy); }
      .btn-outline:hover { background: var(--navy); color: var(--white); transform: translateY(-2px); }
      .simple-nav {
        position: relative;
        z-index: 100;
        padding: 24px 0;
        border-bottom: 1px solid rgba(13,31,60,.08);
        background: rgba(250,247,242,.85);
        backdrop-filter: blur(10px);
      }
      .simple-nav .container { display: flex; justify-content: space-between; align-items: center; }
      .logo-link {
        display: flex; align-items: center; gap: 12px;
        text-decoration: none; color: var(--navy);
        font-weight: 600; font-size: 18px; letter-spacing: .5px;
      }
      .logo-img { width: 38px; height: 38px; border-radius: 50%; object-fit: cover; border: 2px solid var(--gold); }
      .error-wrap {
        flex: 1; display: flex; align-items: center; justify-content: center;
        padding: 80px 20px 100px; position: relative; z-index: 1;
      }
      .error-card {
        background: var(--white);
        border: 1px solid var(--off);
        border-radius: 12px;
        padding: 72px 64px 64px;
        text-align: center;
        max-width: 640px;
        width: 100%;
        box-shadow: 0 2px 4px rgba(0,0,0,.04), 0 8px 32px rgba(13,31,60,.06), 0 0 0 1px rgba(200,152,42,.07);
        animation: cardIn .7s cubic-bezier(.22,1,.36,1) both;
        position: relative;
        overflow: hidden;
      }
      @keyframes cardIn {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
      }
      .error-card::before {
        content: "";
        position: absolute;
        top: 0; left: 50%;
        transform: translateX(-50%);
        width: 80px; height: 3px;
        background: linear-gradient(90deg, var(--gold), var(--gold-l));
        border-radius: 0 0 4px 4px;
      }
      .error-code {
        font-family: "Cormorant Garamond", serif;
        font-size: 160px; font-weight: 700; line-height: 1;
        background: linear-gradient(135deg, var(--gold) 30%, var(--gold-l) 100%);
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 8px; letter-spacing: -4px;
      }
      .error-divider { width: 48px; height: 2px; background: var(--gold); margin: 0 auto 24px; border-radius: 2px; }
      .error-title { font-size: 36px; font-weight: 600; color: var(--navy); margin-bottom: 16px; line-height: 1.15; font-style: italic; }
      .error-message { font-size: 16px; color: var(--mid); margin-bottom: 40px; line-height: 1.7; max-width: 460px; margin-left: auto; margin-right: auto; }
      .error-actions { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; margin-bottom: 40px; }
      .search-wrap { position: relative; margin-bottom: 48px; }
      .search-wrap input {
        width: 100%; border: 1.5px solid var(--off); border-radius: var(--radius);
        padding: 14px 48px 14px 18px; font-size: 15px; font-family: "DM Sans", sans-serif;
        color: var(--navy); background: var(--cream); outline: none; transition: var(--trans);
      }
      .search-wrap input:focus { border-color: var(--gold); background: var(--white); box-shadow: 0 0 0 3px rgba(200,152,42,.12); }
      .search-wrap input::placeholder { color: var(--mid); }
      .search-wrap .search-icon { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); color: var(--mid); font-size: 15px; pointer-events: none; }
      .links-label { font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--mid); margin-bottom: 18px; }
      .links-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
      .link-item {
        display: flex; align-items: center; gap: 9px; padding: 11px 14px;
        background: var(--cream); border: 1px solid var(--off); border-radius: var(--radius);
        text-decoration: none; color: var(--navy); font-size: 13px; font-weight: 500; transition: var(--trans);
      }
      .link-item i { font-size: 12px; color: var(--gold); flex-shrink: 0; transition: var(--trans); }
      .link-item:hover { background: var(--navy); color: var(--white); border-color: var(--navy); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(13,31,60,.15); }
      .link-item:hover i { color: var(--gold-l); }
      .simple-footer { text-align: center; padding: 24px; font-size: 13px; color: var(--mid); border-top: 1px solid rgba(13,31,60,.06); position: relative; z-index: 1; }
      .simple-footer a { color: var(--gold); text-decoration: none; }
      .simple-footer a:hover { text-decoration: underline; }
      @media (max-width: 640px) {
        .error-card { padding: 48px 28px 40px; }
        .error-code { font-size: 110px; }
        .error-title { font-size: 28px; }
        .error-actions { flex-direction: column; align-items: stretch; }
        .btn { justify-content: center; }
        .links-grid { grid-template-columns: 1fr 1fr; }
        .container { padding: 0 18px; }
      }
      @media (max-width: 400px) {
        .error-code { font-size: 86px; }
        .links-grid { grid-template-columns: 1fr; }
      }
    </style>
  </head>
  <body>

    <nav class="simple-nav">
      <div class="container">
        <a href="/" class="logo-link">
          <img src="/images/logo.jpeg" alt="RASA Logo" class="logo-img" onerror="this.style.display='none'">
          <span>RASA Academic Support</span>
        </a>
        <a href="/" class="btn btn-outline">
          <i class="fas fa-arrow-left"></i>
          Back to Home
        </a>
      </div>
    </nav>

    <div class="error-wrap">
      <div class="error-card">
        <div class="error-code">404</div>
        <div class="error-divider"></div>
        <h1 class="error-title">Page Not Found</h1>
        <p class="error-message">
          The page you're looking for doesn't exist or has been moved.
          Even the best academic journeys take unexpected turns — let us help you find the right path.
        </p>
        <div class="error-actions">
          <a href="/" class="btn btn-primary">
            <i class="fas fa-home"></i>
            Go Home
          </a>
          <a href="/get_consultation" class="btn btn-outline">
            <i class="fas fa-calendar-check"></i>
            Get Consultation
          </a>
        </div>
        <div class="search-wrap">
          <input type="text" id="searchInput" placeholder="Search for what you need…" autocomplete="off">
          <i class="fas fa-search search-icon"></i>
        </div>
        <p class="links-label">Quick Links</p>
        <div class="links-grid">
          <a href="/about" class="link-item"><i class="fas fa-info-circle"></i><span>About Us</span></a>
          <a href="/services" class="link-item"><i class="fas fa-cogs"></i><span>Services</span></a>
          <a href="/blogs" class="link-item"><i class="fas fa-blog"></i><span>Blog</span></a>
          <a href="/announcements" class="link-item"><i class="fas fa-bullhorn"></i><span>Announcements</span></a>
          <a href="/get_consultation" class="link-item"><i class="fas fa-handshake"></i><span>Consultation</span></a>
          <a href="/#contact" class="link-item"><i class="fas fa-envelope"></i><span>Contact</span></a>
        </div>
      </div>
    </div>

    <footer class="simple-footer">
      &copy; <?php echo date('Y'); ?> RASA Academic Support &mdash;
      <a href="/#contact">Need help? Contact us</a>
    </footer>

    <script>
      document.getElementById('searchInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
          const q = this.value.trim();
          if (q) window.location.href = '/?search=' + encodeURIComponent(q);
        }
      });
    </script>
  </body>
</html>