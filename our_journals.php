<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BJIKS Portal | Bharat Journal of Integrated Knowledge Systems</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    :root {
      --navy: #0d1f3c; --gold: #c8982a; --gold-l: #e8bb5a;
      --cream: #faf7f2; --off: #f0ebe1; --mid: #7a8899;
      --dark: #07121f; --white: #ffffff; --radius: 4px;
      --trans: 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }
    html { scroll-behavior: smooth; }
    body { font-family: "DM Sans", sans-serif; background: var(--cream); color: var(--navy); overflow-x: hidden; }
    h1,h2,h3,h4,h5 { font-family: "Cormorant Garamond", Georgia, serif; }
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--off); }
    ::-webkit-scrollbar-thumb { background: var(--gold); border-radius: 3px; }
    .container { max-width: 1160px; margin: 0 auto; padding: 0 32px; }
    .btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 32px; font-family: "DM Sans", sans-serif; font-size: 14px; font-weight: 500; letter-spacing: 1px; text-transform: uppercase; cursor: pointer; border: none; text-decoration: none; transition: var(--trans); border-radius: var(--radius); }
    .btn-primary { background: var(--gold); color: var(--dark); }
    .btn-primary:hover { background: var(--gold-l); transform: translateY(-2px); box-shadow: 0 12px 40px rgba(200,152,42,.35); }
    .btn-outline { background: transparent; border: 1.5px solid var(--gold); color: var(--gold); }
    .btn-outline:hover { background: var(--gold); color: var(--dark); }

    /* ── NAV ── */
    nav { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; padding: 0 40px; display: flex; align-items: center; justify-content: space-between; height: 72px; background: #F5F5DC; backdrop-filter: blur(16px); border-bottom: 1px solid rgba(200,152,42,.3); transition: var(--trans); }
    nav.scrolled { height: 60px; background: #F5F5DC; }
    .nav-logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
    .nav-logo-img { height: 48px; width: auto; object-fit: contain; border-radius: 2px; filter: drop-shadow(0 1px 4px rgba(0,0,0,.35)); transition: opacity 0.3s ease, transform 0.3s ease; flex-shrink: 0; }
    .nav-logo:hover .nav-logo-img { opacity: 0.88; transform: scale(1.04); }
    nav.scrolled .nav-logo-img { height: 36px; }
    .nav-logo-emblem { width: 42px; height: 42px; background: var(--gold); border-radius: 2px; display: flex; align-items: center; justify-content: center; font-family: "Cormorant Garamond", serif; font-size: 20px; font-weight: 700px; color: var(--dark); }
    .nav-logo-text { display: flex; flex-direction: column; }
    .nav-logo-text span:first-child { font-family: "Cormorant Garamond", serif; font-size: 30px; font-weight: 700; color: var(--navy); line-height: 1; }
    .nav-logo-text span:last-child { font-size: 16px; font-weight: 400; letter-spacing: 2px; color: var(--gold); text-transform: uppercase; }
    .nav-links { display: flex; align-items: center; gap: 32px; }
    .nav-links a { text-decoration: none; font-size: 13px; font-weight: 500; color: var(--navy); letter-spacing: .5px; transition: var(--trans); position: relative; }
    .nav-links a::after { content: ""; position: absolute; bottom: -4px; left: 0; right: 0; height: 1px; background: var(--gold); transform: scaleX(0); transition: var(--trans); transform-origin: left; }
    .nav-links a:hover { color: var(--gold); }
    .nav-links a:hover::after { transform: scaleX(1); }
    .nav-links a.active { color: var(--gold); }
    .nav-links a.active::after { transform: scaleX(1); }
    .nav-cta { margin-left: 8px; padding: 10px 22px; font-size: 13px; }

    .hamburger {
      display: none;
      flex-direction: column;
      justify-content: center;
      gap: 5px;
      cursor: pointer;
      background: none;
      border: none;
      padding: 6px;
      z-index: 1200;
      position: relative;
    }
    .hamburger span {
      display: block;
      width: 24px;
      height: 2px;
      background: #000000;
      border-radius: 2px;
      transition: transform .35s ease, opacity .35s ease;
      transform-origin: center;
    }
    .hamburger.is-open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
    .hamburger.is-open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
    .hamburger.is-open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

    /* ── MAIN CONTENT ── */
    main {
      padding-top: 100px;
      min-height: 100vh;
    }
    
    .tab-content {
      display: none;
      animation: fadeIn 0.5s ease;
    }
    
    .tab-content.active {
      display: block;
    }
    
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .section-title {
      font-family: "Cormorant Garamond", serif;
      font-size: clamp(32px,4vw,52px);
      font-weight: 300;
      line-height: 1.15;
      margin-bottom: 20px;
      color: var(--navy);
    }

    .vision-box {
      background: var(--off);
      padding: 40px;
      border-left: 4px solid var(--gold);
      margin: 30px 0;
      border-radius: var(--radius);
    }

    .vision-box h3 {
      font-family: "Cormorant Garamond", serif;
      font-size: 24px;
      color: var(--navy);
      margin-bottom: 15px;
    }

    .vision-box p {
      line-height: 1.7;
      color: var(--mid);
    }

    .board-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 40px;
    }

    .board-member-card {
      background: var(--white);
      border-radius: var(--radius);
      padding: 30px;
      text-align: center;
      transition: var(--trans);
      border-top: 3px solid var(--navy);
    }

    .board-member-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 40px rgba(13,31,60,.1);
      border-top-color: var(--gold);
    }

    .member-photo {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background: var(--off);
      margin: 0 auto 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      color: var(--gold);
    }

    .member-name {
      font-family: "Cormorant Garamond", serif;
      font-size: 20px;
      font-weight: 600;
      color: var(--navy);
      margin-bottom: 8px;
    }

    .member-designation {
      font-size: 14px;
      color: var(--mid);
      margin-bottom: 5px;
    }

    .member-institution {
      font-size: 13px;
      color: var(--mid);
      font-style: italic;
    }

    .ebooks-section { margin: 100px 0 80px; padding-top: 48px; border-top: 1px solid rgba(13,31,60,.12); }
    .ebooks-section-header { display: flex; justify-content: space-between; align-items: end; gap: 24px; margin-bottom: 32px; }
    .ebooks-section-header .section-title { margin-bottom: 8px; }
    .ebooks-section-header p { color: var(--mid); line-height: 1.6; }
    .ebooks-grid { display: grid; gap: 40px; }
    .ebooks-grid[hidden] { display: none; }
    .ebook-card { display: grid; grid-template-columns: minmax(260px, 1fr) 1.5fr; gap: 60px; align-items: center; }
    .ebook-card > a { display: block; box-shadow: 20px 20px 40px rgba(0,0,0,0.2); transform: perspective(800px) rotateY(-3deg); border-radius: var(--radius); overflow: hidden; }
    .ebook-cover { display: block; width: 100%; max-height: 520px; aspect-ratio: 4 / 3; object-fit: cover; background: var(--off); }
    .ebook-cover-placeholder { display: flex; width: 100%; aspect-ratio: 2 / 3; align-items: center; justify-content: center; padding: 24px; background: var(--navy); color: var(--gold-l); text-align: center; font-family: "Cormorant Garamond", serif; font-size: 24px; }
    .ebook-card-content { min-width: 0; }
    .ebook-card h3 { margin-bottom: 25px; font-family: "Cormorant Garamond", serif; font-size: 1.5rem; color: var(--navy); line-height: 1.2; }
    .ebook-card-subtitle { margin-bottom: 12px; color: var(--mid); font-size: 1.15rem; text-align: justify; line-height: 1.7; }
    .ebook-card-meta { margin-bottom: 18px; color: var(--mid); font-size: 13px; line-height: 1.6; }
    .ebook-card .btn { padding: 10px 16px; font-size: 12px; }
    .ebooks-message { padding: 24px; background: var(--off); border-left: 3px solid var(--gold); color: var(--mid); line-height: 1.6; }
    .ebooks-message a { color: var(--navy); font-weight: 600; }

    /* Responsive Design */
    @media (max-width: 768px) {
      .nav-links { display: none; }
      .hamburger { display: flex; }
      .nav-cta { display: none; }
      
      .nav-logo-img {
        height: 36px;
        margin-left: 0;
      }
      
      .nav-logo-text span:first-child {
        font-size: 20px;
      }
      
      .nav-logo-text span:last-child {
        font-size: 10px;
      }
      
      /* Main Content Responsive */
      main {
        padding-top: 80px;
      }
      
      .tab-content > div[style*="grid"] {
        grid-template-columns: 1fr !important;
        gap: 30px !important;
        margin-top: 40px !important;
      }
      
      .tab-content h2 {
        font-size: 1.3rem !important;
        margin-bottom: 20px !important;
      }
      
      .tab-content p {
        font-size: 1rem !important;
        line-height: 1.6 !important;
      }
      
      .board-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      
      .vision-box {
        padding: 25px;
        margin: 20px 0;
      }
      
      .vision-box h3 {
        font-size: 20px;
        margin-bottom: 12px;
      }
      
      .vision-box p {
        font-size: 14px;
        line-height: 1.6;
      }
      
      .btn {
        padding: 12px 24px;
        font-size: 13px;
      }
      
      /* Journal Nav Responsive */
      .journal-nav {
        top: 60px;
      }
      
      .journal-nav-inner {
        padding: 15px 0;
      }
      
      .journal-nav-center h3 {
        font-size: 1rem;
        line-height: 1.4;
      }
      
      .journal-nav-right {
        gap: 8px;
      }
      
      .journal-nav-right .btn {
        padding: 6px 16px;
        font-size: 12px;
      }
      .ebooks-section-header { align-items: flex-start; flex-direction: column; }
      .ebooks-grid { gap: 30px; }
      .ebook-card { grid-template-columns: 1fr; gap: 30px; }
      .ebook-card-content { padding: 16px; }
      .ebook-card h3 { font-size: 1.3rem; margin-bottom: 20px; }
      .ebook-card-subtitle { font-size: 1rem; line-height: 1.6; }
    }
    
    @media (max-width: 480px) {
      
      .quick-link {
        width: 100%;
        max-width: 200px;
        text-align: center;
        padding: 10px 16px;
      }
      
      .vision-box {
        padding: 20px;
      }
      
      .tab-content > div[style*="grid"] {
        margin-top: 30px !important;
      }
      
      .tab-content > div[style*="grid"] div:first-child {
        order: 2;
      }
      
      .tab-content > div[style*="grid"] div:last-child {
        order: 1;
      }
      
            /* Journal Nav Mobile */
      .journal-nav {
        top: 60px;
      }
      
      .journal-nav-inner {
        flex-direction: column;
        gap: 15px;
        padding: 15px 0;
      }
      
      .journal-nav-left,
      .journal-nav-right {
        flex: none;
        width: 100%;
        justify-content: center;
      }
      
      .journal-nav-center {
        flex: none;
        width: 100%;
      }
      
      .journal-nav-center h3 {
        font-size: 0.9rem;
        line-height: 1.3;
      }
      
      .journal-nav-right {
        gap: 6px;
      }
      
      .journal-nav-right .btn {
        padding: 8px 16px;
        font-size: 11px;
      }
    }
    </style>
</head>
<body>

<nav>
  <a href="index.php" class="nav-logo">
    <img src="images/logo.png" alt="RASA Logo" class="nav-logo-img" />
    <div class="nav-logo-text">
      <span>RASA</span>
      <span>BJIKS</span>
    </div>
  </a>
  
  <div class="nav-links">
    <a href="https://ebooks.rasaedu.org" target="_blank" rel="noopener noreferrer" id="link-submit" class="btn btn-primary">View Ebooks</a>
    <a href="https://bjiks.org" target="_blank" rel="noopener noreferrer" id="link-journal" class="btn btn-primary">View Bharat Journal of Integrated Knowledge Systems</a>
  </div>
  
  <button class="hamburger" onclick="toggleMobileMenu()">
    <span></span>
    <span></span>
    <span></span>
  </button>
</nav>

<main class="container">
  
  <div id="home-section" class="tab-content active">
    <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 60px; align-items: center; margin-top: 90px;">
      <div style="box-shadow: 20px 20px 40px rgba(0,0,0,0.2); transform: perspective(800px) rotateY(-3deg);">
        <img src="images/india.png" alt="BJIKS Journal Cover" style="width: 100%; display: block; border-radius: var(--radius);">
      </div>
      <div>
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; color: var(--navy); line-height: 1.2; margin-bottom: 25px;">Bharat Journal of Integrated Knowledge Systems (BJIKS)</h2>
        <p style="font-size: 1.15rem; color: var(--mid); text-align: justify; line-height: 1.7;">The Bharat Journal of Integrated Knowledge Systems (BJIKS) is a peer-reviewed, open-access multidisciplinary journal dedicated to the documentation, validation, and dissemination of indigenous wisdom. As a subsidiary of Research & Academic Support Associates (RASA), BJIKS bridges the gap between traditional heritage and modern scientific inquiry, focusing on sustainable development, social equity, and evidence-based research.</p>
        <div style="margin-top: 30px;">
          <a href="https://bjiks.org" target="_blank" class="btn btn-primary">Visit Journal</a>
        </div>
      </div>
    </div>
  </div>

  <section class="ebooks-section" aria-labelledby="ebooks-title">
    <article class="ebook-card">
      <a href="https://ebooks.rasaedu.org" target="_blank" rel="noopener noreferrer" aria-label="Visit RASA Ebooks">
        <img class="ebook-cover" src="images/rasa-ebooks-card.png" alt="RASA Ebooks publishing banner" loading="lazy">
      </a>
      <div class="ebook-card-content">
        <h3>RASA Ebooks</h3>
        <p class="ebook-card-subtitle">RASA Ebooks is an open-access academic publishing platform by RASA. It publishes monographs, authored books, and edited volumes. The platform supports high-quality research across diverse disciplines. Authors can share original ideas, insights, and evidence-based knowledge. Readers can explore current publications and interdisciplinary perspectives. Every title is designed to encourage learning, inquiry, and academic exchange. Browse the complete RASA Ebooks collection on our publishing platform.</p>
        <a href="https://ebooks.rasaedu.org" target="_blank" rel="noopener noreferrer" class="btn btn-primary">View Books</a>
      </div>
    </article>
  </section>

</main>

<script>
function toggleMobileMenu() {
  const hamburger = document.querySelector('.hamburger');
  hamburger.classList.toggle('is-open');
}

// Add scroll effect to navigation
window.addEventListener('scroll', function() {
  const nav = document.querySelector('nav');
  if (window.scrollY > 50) {
    nav.classList.add('scrolled');
  } else {
    nav.classList.remove('scrolled');
  }
});
</script>

<?php require_once 'footer.php'; ?>

</body>
</html>

