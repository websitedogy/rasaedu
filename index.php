<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <!-- Title (Important for SEO) -->
    <title>REFINED-RESEARCH & ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</title>
    <!-- Meta Description -->
    <meta name="description" content="RASA Edu provides research, academic support, project guidance, and educational services for students and professionals." />
    <!-- Keywords (not very important now, but ok to include) -->
    <meta name="keywords" content="RASA Edu, RASAEDU, RASSA Edu, research support, academic help, project guidance, education services, thesis help, student support" />
    <!-- Author -->
    <meta name="author" content="RASA Edu"/>
    <!-- Robots -->
    <meta name="robots" content="index, follow"/>
    <!-- Canonical URL -->
    <link rel="canonical" href="https://rasaedu.org/" />
    <!-- Open Graph (Facebook, WhatsApp) -->
    <meta property="og:title" content="RASA Edu | Research & Academic Support Associates" />
    <meta property="og:description" content="Get expert research and academic support services with RASA Edu." />
    <meta property="og:image" content="https://rasaedu.org/og-image.jpg" />
    <meta property="og:url" content="https://rasaedu.org/" />
    <meta property="og:type" content="website" />
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="RASA Edu" />
    <meta name="twitter:description" content="Research & Academic Support Services" />
    <meta name="twitter:image" content="https://rasaedu.org/og-image.jpg" />
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
    <!-- Theme Color (Mobile browsers) -->
    <meta name="theme-color" content="#0f172a" />
    <!-- Google Site Verification (optional) -->
    <meta name="google-site-verification" content="YOUR_VERIFICATION_CODE" />
    <!-- Fonts (Optional) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php
    // Temporarily disable database connection to debug
    $latest_announcements = [];
    
    // Fetch latest announcements
    $latest_announcements = [];
    try {
      require_once 'config/db.php';
      $pdo = getDatabaseConnection();
      
      // Create announcements table if it doesn't exist
      $createTableSQL = "
          CREATE TABLE IF NOT EXISTS announcements (
              id INT AUTO_INCREMENT PRIMARY KEY,
              title VARCHAR(255) NOT NULL,
              pdf_path VARCHAR(255) NOT NULL,
              created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
              updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
          )
      ";
      $pdo->exec($createTableSQL);
      
      // Fetch latest 3 announcements
      $stmt = $pdo->prepare("SELECT * FROM announcements ORDER BY created_at DESC LIMIT 3");
      $stmt->execute();
      $latest_announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
      
    } catch (Exception $e) {
      // Silently handle database errors
      $latest_announcements = [];
    }
    
    ?>
    <style>
    img.logo {
  width: 100px;
  height: 100px;
  border-radius: 50%;
}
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
      .section-label { font-family: "DM Sans", sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); margin-bottom: 14px; display: flex; align-items: center; gap: 10px; }
      .section-label::before { content: ""; display: block; width: 30px; height: 1px; background: var(--gold); }
      .btn { display: inline-flex; align-items: center; gap: 8px; padding: 14px 32px; font-family: "DM Sans", sans-serif; font-size: 14px; font-weight: 500; letter-spacing: 1px; text-transform: uppercase; cursor: pointer; border: none; text-decoration: none; transition: var(--trans); border-radius: var(--radius); }
      .btn-primary { background: var(--gold); color: var(--dark); }
      .btn-primary:hover { background: var(--gold-l); transform: translateY(-2px); box-shadow: 0 12px 40px rgba(200,152,42,.35); }
      .btn-outline { background: transparent; border: 1.5px solid var(--gold); color: var(--gold); }
      .btn-outline:hover { background: var(--gold); color: var(--dark); }

      /* ── NAV ── */
      nav { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; padding: 0 40px; display: flex; align-items: center; justify-content: space-between; height: 72px; background: #F5F5DC; backdrop-filter: blur(16px); border-bottom: 1px solid rgba(200,152,42,.3); transition: var(--trans); }
      nav.scrolled { height: 60px; background: #F5F5DC; }
      .nav-logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
      .nav-logo-emblem { width: 42px; height: 42px; background: var(--gold); border-radius: 2px; display: flex; align-items: center; justify-content: center; font-family: "Cormorant Garamond", serif; font-size: 20px; font-weight: 700px; color: var(--dark); }
      .nav-logo-text { display: flex; flex-direction: column; }
      .nav-logo-text span:first-child { font-family: "Cormorant Garamond", serif; font-size: 30px; font-weight: 700; color: var(--navy); line-height: 1; }
      .nav-logo-text span:last-child { font-size: 16px; font-weight: 400; letter-spacing: 2px; color: var(--gold); text-transform: uppercase; }
      .nav-links { display: flex; align-items: center; gap: 32px; }
      .nav-links a { text-decoration: none; font-size: 13px; font-weight: 500; color: var(--navy); letter-spacing: .5px; transition: var(--trans); position: relative; }
      .nav-links a::after { content: ""; position: absolute; bottom: -4px; left: 0; right: 0; height: 1px; background: var(--gold); transform: scaleX(0); transition: var(--trans); transform-origin: left; }
      .nav-links a:hover { color: var(--gold); }
      .nav-links a:hover::after { transform: scaleX(1); }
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

      /* ── HERO ── */
      .hero { min-height: 100vh; display: flex; align-items: center; position: relative; overflow: hidden; background: var(--dark); }
      .hero-bg { position: absolute; inset: 0; background: radial-gradient(ellipse 80% 60% at 70% 50%, rgba(200,152,42,.12) 0%, transparent 60%), radial-gradient(ellipse 50% 80% at 10% 80%, rgba(13,31,60,.9) 0%, transparent 70%); }
      .hero-grid { position: absolute; inset: 0; opacity: .04; background-image: linear-gradient(rgba(200,152,42,1) 1px,transparent 1px),linear-gradient(90deg,rgba(200,152,42,1) 1px,transparent 1px); background-size: 60px 60px; }
      .hero-content { position: relative; z-index: 2; max-width: 760px; padding: 120px 40px 80px; animation: heroIn 1.2s ease both; }
      @keyframes heroIn { from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:translateY(0)} }
      .hero-title-block { margin-bottom: 36px; }
      .hero-title-main {
        font-family: "Cormorant Garamond", Georgia, serif;
        font-size: clamp(19px, 1.5vw, 32px);
        font-weight: 700;
        letter-spacing: 3px;
        text-transform: capitalize;
        color: var(--gold);
        line-height: 1.2;
        white-space: nowrap;
        display: block;
      }
      .hero-title-tagline {
        font-family: "Cormorant Garamond", Georgia, serif;
        font-size: clamp(13px, 3.2vw, 28px);
        font-weight: 300;
        font-style: italic;
        color: rgba(255,255,255,.78);
        letter-spacing: 0.5px;
        margin-top: 10px;
        margin-left: calc(65% - 100px);
        white-space: nowrap;
        display: block;
      }
      .hero-title-block::after {
        content: '';
        display: block;
        width: 56px;
        height: 2px;
        background: var(--gold);
        margin-top: 20px;
        border-radius: 1px;
      }
      @media (max-width: 600px) {
        .hero-title-main { white-space: normal; letter-spacing: 1.5px; font-size: clamp(12px, 4vw, 22px); }
        .hero-title-block { margin-bottom: 22px; }
        .hero-title-tagline { font-size: clamp(16px, 3.5vw, 16px); margin-left: 0; white-space: normal; max-width: 100%; text-align: center; line-height: 1.35; }
        .hero-content { padding: 110px 18px 56px; }
        .hero p { font-size: 15.5px; line-height: 1.65; margin-bottom: 30px; max-width: 100%; }
        .hero-btns { flex-direction: column; gap: 12px; }
        .hero-btns .btn { width: 100%; justify-content: center; }
        .hero-scroll { bottom: 18px; font-size: 9px; letter-spacing: 1.6px; gap: 6px; }
        .hero-scroll span { height: 40px; }
      }
      .hero h1 { font-size: clamp(32px,4.5vw,62px); font-weight: 300; line-height: 1.1; color: var(--white); margin-bottom: 20px; }
      .hero h1 em { font-style: italic; color: var(--gold); }
      .hero p { font-size: 17px; font-weight: 300; line-height: 1.7; color: rgba(255,255,255,.65); max-width: 520px; margin-bottom: 48px;}
      .hero-btns { display: flex; gap: 16px; flex-wrap: wrap; }
      .hero-stats { position: absolute; bottom: 60px; right: 60px; z-index: 2; display: flex; gap: 48px; animation: heroIn 1.2s .4s ease both; }
      .hero-stat { text-align: center; }
      .hero-stat .num { font-family: "Cormorant Garamond",serif; font-size: 48px; font-weight: 700; color: var(--gold); line-height: 1; }
      .hero-stat .lbl { font-size: 11px; letter-spacing: 1.5px; text-transform: uppercase; color: rgba(255,255,255,.5); margin-top: 4px; }
      .hero-scroll { position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); display: flex; flex-direction: column; align-items: center; gap: 8px; font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: rgba(255,255,255,.35); cursor: pointer; animation: bounce 2s ease infinite; }
      .hero-scroll span { width: 1px; height: 48px; background: linear-gradient(var(--gold),transparent); }
      @keyframes bounce { 0%,100%{transform:translateX(-50%) translateY(0)}50%{transform:translateX(-50%) translateY(8px)} }

      section { padding: 100px 0; }
      .section-heading { font-size: clamp(32px,4vw,52px); font-weight: 300; line-height: 1.15; margin-bottom: 20px; }
      .section-sub { font-size: 16px; font-weight: 300; line-height: 1.7; color: var(--mid); max-width: 560px; }

      /* ABOUT */
      .about { background: var(--cream); }
      .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center; }
      .about-visual { position: relative; }
      .about-card { background: var(--navy); border-radius: 2px; padding: 48px; color: var(--white); position: relative; overflow: hidden; }
      .about-card::before { content:'"'; position:absolute; top:-20px; right:20px; font-family:"Cormorant Garamond",serif; font-size:180px; color:rgba(200,152,42,.12); line-height:1; }
      .about-card p { font-family:"Cormorant Garamond",serif; font-size:20px; font-style:italic; line-height:1.65; color:rgba(255,255,255,.85); position:relative; z-index:1; }
      .about-card-sig { margin-top:28px; display:flex; align-items:center; gap:16px; }
      .about-card-sig .avatar { width:48px; height:48px; border-radius:50%; background:var(--gold); display:flex; align-items:center; justify-content:center; font-family:"Cormorant Garamond",serif; font-size:20px; font-weight:700; color:var(--dark); }
      .about-card-sig .info span { display:block; }
      .about-card-sig .info .name { font-family:"Cormorant Garamond",serif; font-size:16px; font-weight:600; color:var(--white); }
      .about-card-sig .info .role { font-size:12px; color:var(--gold); }
      .about-accent { position:absolute; top:-24px; right:-24px; width:100px; height:100px; border:2px solid var(--gold); border-radius:2px; opacity:.3; }
      .about-content .pillars { margin-top:48px; display:grid; grid-template-columns:1fr 1fr; gap:24px; }
      .pillar { padding:24px; background:var(--off); border-left:3px solid var(--gold); border-radius:2px; }
      .pillar h4 { font-size:16px; font-weight:600; margin-bottom:6px; color:var(--navy); }
      .pillar p { font-size:13px; color:var(--mid); line-height:1.6; }

      /* ANNOUNCEMENTS */
      .announcements { background:var(--off); padding:80px 0; }
      .announcements-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:24px; margin-top:48px; }
      .announcement-card { background:var(--white); border-radius:2px; padding:24px; border-left:4px solid var(--gold); transition:var(--trans); position:relative; overflow:hidden; cursor:pointer; }
      .announcement-card::before { content:""; position:absolute; top:-20px; right:-20px; width:80px; height:80px; background:var(--gold); opacity:.05; border-radius:50%; }
      .announcement-card:hover { transform:translateY(-4px); box-shadow:0 12px 40px rgba(13,31,60,.1); }
      .announcement-card:hover .announcement-title { color:var(--gold); }
      .announcement-title { font-family:"Cormorant Garamond",serif; font-size:18px; font-weight:600; color:var(--navy); margin-bottom:8px; line-height:1.3; transition:var(--trans); }
      .announcement-date { font-size:12px; color:var(--mid); margin-bottom:0; letter-spacing:0.5px; }
      .no-announcements { text-align:center; padding:60px 20px; color:var(--mid); }
      .no-announcements i { font-size:48px; color:var(--gold); opacity:.3; margin-bottom:20px; }
      .no-announcements h3 { font-family:"Cormorant Garamond",serif; font-size:24px; color:var(--navy); margin-bottom:12px; }
      .no-announcements p { max-width:400px; margin:0 auto; }
      @media (max-width:768px) { .announcements-grid { grid-template-columns:1fr; } }

      /* WHY */
      .why { background: var(--navy); }
      .why .section-heading { color: var(--white); }
      .why .section-sub { color: rgba(255,255,255,.5); }
      .why-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:2px; margin-top:60px; background:rgba(255,255,255,.06); border:1px solid rgba(200,152,42,.15); }
      .why-item { padding:40px 36px; background:var(--navy); transition:var(--trans); }
      .why-item:hover { background:rgba(200,152,42,.06); }
      .why-item:hover .why-num { color:var(--gold); }
      .why-num { font-family:"Cormorant Garamond",serif; font-size:56px; font-weight:700; line-height:1; color:rgba(200,152,42,.2); transition:var(--trans); margin-bottom:16px; }
      .why-item h3 { font-size:20px; font-weight:600; color:var(--white); margin-bottom:12px; }
      .why-item p { font-size:14px; color:rgba(255,255,255,.5); line-height:1.7; }

      /* SERVICES */
      .services { background:var(--cream); }
      .tabs { margin-top:60px; }
      .tab-nav { display:flex; overflow-x:auto; border-bottom:2px solid var(--off); scrollbar-width:none; }
      .tab-nav::-webkit-scrollbar { display:none; }
      .tab-btn { flex-shrink:0; padding:16px 28px; background:none; border:none; cursor:pointer; font-family:"DM Sans",sans-serif; font-size:13px; font-weight:500; color:var(--mid); border-bottom:2px solid transparent; margin-bottom:-2px; transition:var(--trans); white-space:nowrap; }
      .tab-btn.active,.tab-btn:hover { color:var(--navy); }
      .tab-btn.active { border-bottom-color:var(--gold); color:var(--gold); font-weight:600; }
      .tab-panel { display:none; }
      .tab-panel.active { display:grid; grid-template-columns:380px 1fr; animation:fadeUp .4s ease both; }
      @keyframes fadeUp { from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)} }
      .tab-left { padding:52px 40px; background:var(--navy); color:var(--white); }
      .tab-focus { font-size:11px; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:var(--gold); margin-bottom:12px; }
      .tab-left h3 { font-size:30px; font-weight:400; line-height:1.2; margin-bottom:16px; }
      .tab-left > p { font-size:14px; color:rgba(255,255,255,.55); line-height:1.75; }
      .tab-right { padding:52px 48px; background:var(--white); }
      .service-list { display:flex; flex-direction:column; gap:28px; }
      .service-item { display:flex; gap:20px; align-items:flex-start; padding-bottom:28px; border-bottom:1px solid var(--off); }
      .service-item:last-child { border-bottom:none; padding-bottom:0; }
      .service-icon { width:44px; height:44px; flex-shrink:0; background:var(--off); border-radius:2px; display:flex; align-items:center; justify-content:center; font-size:20px; }
      .service-info h4 { font-size:17px; font-weight:600; margin-bottom:6px; color:var(--navy); }
      .service-info p { font-size:14px; color:var(--mid); line-height:1.65; }

      /* SERVE */
      .serve { background:var(--off); }
      .serve-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; margin-top:60px; }
      .serve-card { background:var(--white); padding:40px 32px; border-radius:2px; border-top:3px solid transparent; transition:var(--trans); position:relative; overflow:hidden; }
      .serve-card::before { content:""; position:absolute; inset:0; background:var(--navy); transform:scaleY(0); transform-origin:bottom; transition:var(--trans); z-index:0; }
      .serve-card:hover::before { transform:scaleY(1); }
      .serve-card:hover { border-top-color:var(--gold); }
      .serve-card:hover h3,.serve-card:hover p { color:var(--white); }
      .serve-card:hover .serve-icon { background:rgba(200,152,42,.2); }
      .serve-icon { width:56px; height:56px; background:var(--off); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:24px; margin-bottom:24px; transition:var(--trans); position:relative; z-index:1; }
      .serve-card h3 { font-size:22px; font-weight:600; margin-bottom:12px; transition:var(--trans); position:relative; z-index:1; }
      .serve-card p { font-size:14px; color:var(--mid); line-height:1.65; transition:var(--trans); position:relative; z-index:1; }
      .serve-tags { margin-top:16px; display:flex; flex-wrap:wrap; gap:8px; position:relative; z-index:1; }
      .tag { padding:4px 12px; background:var(--off); border-radius:20px; font-size:11px; font-weight:500; color:var(--mid); transition:var(--trans); }
      .serve-card:hover .tag { background:rgba(200,152,42,.2); color:var(--gold); }

      /* CEO */
      .ceo { background:var(--dark); color:var(--white); overflow:hidden; position:relative; }
      .ceo::before { content:""; position:absolute; top:-100px; right:-100px; width:500px; height:500px; border-radius:50%; background:radial-gradient(circle,rgba(200,152,42,.08),transparent 70%); }
      .ceo-inner { display:grid; grid-template-columns:1fr 2fr; gap:80px; align-items:center; }
      .ceo-card { background:var(--navy); padding:48px; border:1px solid rgba(200,152,42,.25); border-radius:2px; text-align:center; }
      .ceo-avatar { width:96px; height:96px; border-radius:50%; background:var(--gold); display:flex; align-items:center; justify-content:center; font-family:"Cormorant Garamond",serif; font-size:36px; font-weight:700; color:var(--dark); margin:0 auto 20px; border:3px solid rgba(200,152,42,.4); }
      .ceo-card h3 { font-size:22px; color:var(--white); margin-bottom:4px; }
      .ceo-card span { font-size:13px; color:var(--gold); letter-spacing:1px; }
      .ceo-ribbon { margin-top:28px; padding:12px; background:rgba(200,152,42,.1); border:1px solid rgba(200,152,42,.2); border-radius:2px; font-size:12px; color:rgba(255,255,255,.5); }
      .ceo-message { position:relative; }
      .ceo-message .quote-mark { font-family:"Cormorant Garamond",serif; font-size:140px; color:var(--gold); opacity:.15; line-height:.8; margin-bottom:-20px; }
      .ceo-message p { font-family:"Cormorant Garamond",serif; font-size:20px; font-style:italic; line-height:1.75; color:rgba(255,255,255,.8); margin-bottom:24px; }
      .ceo-message ul { font-family:"Cormorant Garamond",serif; font-size:20px; font-style:italic; line-height:1.75; color:rgba(255,255,255,.8); margin-bottom:24px; padding-left: 20px; }
      .ceo-message ul li { margin-bottom: 12px; }
      .ceo-sig { font-family:"Cormorant Garamond",serif; font-size:24px; font-style:italic; color:var(--gold); }

      /* TESTIMONIALS */
      .testimonials { background:var(--cream); }
      .testi-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; margin-top:60px; }
      .testi-card { background:var(--white); padding:36px; border-radius:2px; border-bottom:3px solid var(--off); transition:var(--trans); }
      .testi-card:hover { border-bottom-color:var(--gold); box-shadow:0 20px 60px rgba(13,31,60,.08); transform:translateY(-4px); }
      .testi-stars { color:var(--gold); font-size:14px; letter-spacing:2px; margin-bottom:20px; }
      .testi-card blockquote { font-family:"Cormorant Garamond",serif; font-size:17px; font-style:italic; line-height:1.7; color:var(--navy); margin-bottom:24px; }
      .testi-author { display:flex; align-items:center; gap:12px; }
      .testi-avatar { width:48px; height:48px; border-radius:50%; background:var(--navy); display:flex; align-items:center; justify-content:center; font-family:"DM Sans",sans-serif; font-size:14px; font-weight:600; color:var(--gold); border:2px solid var(--gold); box-shadow:0 2px 8px rgba(200,152,42,.2); }
      .testi-author span { font-size:13px; color:var(--mid); }

      /* FAQ */
      .faq { background:var(--off); }
      .faq-grid { display:grid; grid-template-columns:1fr 1fr; gap:0; margin-top:60px; border:1px solid rgba(13,31,60,.1); }
      .faq-item { padding:32px 36px; border-bottom:1px solid rgba(13,31,60,.08); cursor:pointer; transition:var(--trans); }
      .faq-item:nth-child(odd) { border-right:1px solid rgba(13,31,60,.08); }
      .faq-item:hover,.faq-item.open { background:var(--white); }
      .faq-item.open .faq-icon { background:var(--navy); color:var(--gold); }
      .faq-q { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; }
      .faq-q span { font-family:"Cormorant Garamond",serif; font-size:18px; font-weight:600; color:var(--navy); line-height:1.4; }
      .faq-icon { flex-shrink:0; width:28px; height:28px; border-radius:50%; background:var(--off); display:flex; align-items:center; justify-content:center; font-size:16px; color:var(--navy); transition:var(--trans); }
      .faq-a { display:none; margin-top:16px; font-size:14px; color:var(--mid); line-height:1.75; }
      .faq-item.open .faq-a { display:block; }

      /* CONTACT */
      .contact { background:var(--navy); }
      .contact .section-heading { color:var(--white); }
      .contact .section-sub { color:rgba(255,255,255,.5); }
      .contact-grid { display:grid; grid-template-columns:1fr 1.5fr; gap:60px; margin-top:60px; }
      .contact-info { color:var(--white); }
      .contact-info h3 { font-size:28px; font-weight:400; margin-bottom:24px; }
      .contact-detail { display:flex; gap:16px; align-items:flex-start; margin-bottom:24px; }
      .contact-detail-icon { width:44px; height:44px; flex-shrink:0; background:rgba(200,152,42,.15); border:1px solid rgba(200,152,42,.3); border-radius:2px; display:flex; align-items:center; justify-content:center; font-size:20px; }
      .contact-detail-text span { display:block; }
      .contact-detail-text .lbl { font-size:11px; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:4px; }
      .contact-detail-text .val { font-size:15px; color:rgba(255,255,255,.8); }
      .contact-hours { margin-top:40px; padding:24px; background:rgba(255,255,255,.05); border:1px solid rgba(200,152,42,.15); border-radius:2px; }
      .contact-hours h4 { font-size:16px; color:var(--gold); margin-bottom:12px; }
      .contact-hours p { font-size:14px; color:rgba(255,255,255,.5); line-height:1.6; }
      .form-card { background:rgba(255,255,255,.05); border:1px solid rgba(200,152,42,.18); border-radius:2px; padding:48px; }
      .form-header { margin-bottom:36px; }
      .form-header h3 { font-size:26px; font-weight:400; color:var(--white); margin-bottom:8px; }
      .form-header p { font-size:14px; color:rgba(255,255,255,.4); }
      .form-row { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
      .form-group { margin-bottom:20px; }
      .form-group label { display:block; font-size:11px; font-weight:600; letter-spacing:1.5px; text-transform:uppercase; color:var(--gold); margin-bottom:8px; }
      .form-group input:not([type="checkbox"]),
      .form-group select,
      .form-group textarea {
        width:100%; padding:14px 16px; background:rgba(255,255,255,.06); border:1px solid rgba(200,152,42,.2);
        border-radius:var(--radius); font-family:"DM Sans",sans-serif; font-size:14px; color:var(--white);
        transition:var(--trans); outline:none; appearance:none;
      }
      .form-group input::placeholder,.form-group textarea::placeholder { color:rgba(255,255,255,.25); }
      .form-group input:focus,.form-group select:focus,.form-group textarea:focus { border-color:var(--gold); background:rgba(200,152,42,.06); }
      .form-group select option { background:var(--navy); color:var(--white); }
      .form-group textarea { resize:vertical; min-height:100px; }
      .checkboxes { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
      .cb-item { display:flex; align-items:center; gap:10px; margin:12px 0; color:#f5b400; font-weight:600; }
      .cb-item input[type="checkbox"] { width:16px; height:16px; flex-shrink:0; cursor:pointer; accent-color:var(--gold); }
      .sub-box { margin-left:35px; display:none; }
      .sub-box label { display:block; margin:6px 0; color:#fff; font-weight:normal; }
      .main-head .head-text { font-size:16px; font-weight:500; color:var(--gold); letter-spacing:1px; }
      .file-drop { border:2px dashed rgba(200,152,42,.3); border-radius:var(--radius); padding:24px; text-align:center; cursor:pointer; transition:var(--trans); background:rgba(255,255,255,.03); }
      .file-drop:hover { border-color:var(--gold); background:rgba(200,152,42,.05); }
      .file-drop p { font-size:13px; color:rgba(255,255,255,.35); }
      .file-drop .file-name { font-size:12px; color:var(--gold); margin-top:6px; display:none; }
      .form-submit { margin-top:8px; width:100%; justify-content:center; font-size:14px; padding:16px; }

      /* MODAL */
      .modal-overlay { display:none; position:fixed; inset:0; z-index:9999; background:rgba(7,18,31,.85); backdrop-filter:blur(8px); align-items:center; justify-content:center; }
      .modal-overlay.show { display:flex; animation:fadeIn .3s ease; }
      @keyframes fadeIn { from{opacity:0}to{opacity:1} }
      .modal { background:var(--white); border-radius:4px; padding:60px 52px; max-width:560px; width:90%; text-align:center; animation:modalIn .4s cubic-bezier(.34,1.56,.64,1) both; }
      @keyframes modalIn { from{transform:scale(.85);opacity:0}to{transform:scale(1);opacity:1} }
      .modal-icon { font-size:56px; margin-bottom:20px; }
      .modal h2 { font-size:32px; color:var(--navy); margin-bottom:12px; }
      .modal p { font-size:15px; color:var(--mid); line-height:1.7; margin-bottom:8px; }
      .modal-steps { text-align:left; margin:28px 0; }
      .modal-step { display:flex; gap:14px; align-items:flex-start; padding:12px 0; border-bottom:1px solid var(--off); }
      .modal-step:last-child { border-bottom:none; }
      .modal-step-num { width:28px; height:28px; border-radius:50%; flex-shrink:0; background:var(--navy); color:var(--gold); display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:600; }
      .modal-step-text { font-size:14px; color:var(--mid); line-height:1.5; }
      .modal-step-text strong { color:var(--navy); display:block; margin-bottom:2px; }
      .modal-close { margin-top:20px; padding:14px 40px; background:var(--navy); color:var(--white); border:none; border-radius:var(--radius); cursor:pointer; font-size:14px; font-family:"DM Sans",sans-serif; font-weight:500; transition:var(--trans); }
      .modal-close:hover { background:var(--gold); color:var(--dark); }
      .modal-urgent { margin-top:20px; font-size:13px; color:var(--mid); }
      .modal-urgent a { color:var(--gold); text-decoration:none; }

      /* NEWSLETTER */
      .newsletter { background:var(--gold); }
      .newsletter-inner { display:flex; align-items:center; justify-content:space-between; gap:40px; flex-wrap:wrap; }
      .newsletter h2 { font-size:36px; font-weight:400; color:var(--dark); max-width:500px; }
      .newsletter p { font-size:15px; color:rgba(7,18,31,.65); margin-top:8px; }
      .newsletter-form { display:flex; gap:12px; }
      .newsletter-form input { padding:14px 20px; background:rgba(7,18,31,.1); border:1.5px solid rgba(7,18,31,.2); border-radius:var(--radius); font-size:14px; color:var(--dark); font-family:"DM Sans",sans-serif; width:280px; outline:none; }
      .newsletter-form input::placeholder { color:rgba(7,18,31,.45); }
      .newsletter-form input:focus { border-color:var(--dark); }
      .btn-dark { background:var(--dark); color:var(--white); }
      .btn-dark:hover { background:var(--navy); transform:translateY(-2px); }

      /* NAV LOGO IMG */
      .nav-logo-img { height:48px; width:auto; object-fit:contain; border-radius:2px; filter:drop-shadow(0 1px 4px rgba(0,0,0,.35)); transition:opacity 0.3s ease, transform 0.3s ease; }
      .nav-logo:hover .nav-logo-img { opacity:0.88; transform:scale(1.04); }
      nav.scrolled .nav-logo-img { height:36px; }

      /* REVEAL */
      .reveal { opacity:0; transform:translateY(30px); transition:opacity .7s ease,transform .7s ease; }
      .reveal.visible { opacity:1; transform:translateY(0); }

      /* MOBILE MENU */
      .mobile-menu {
        display: flex; position: fixed; inset: 0; z-index: 1100;
        background: #F5F5DC; flex-direction: column; align-items: center; justify-content: center; gap: 32px;
        visibility: hidden; opacity: 0; transform: translateX(100%);
        transition: visibility 0s linear 0.35s, opacity 0.35s ease, transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
      }
      .mobile-menu.is-open {
        visibility: visible; opacity: 1; transform: translateX(0);
        transition: visibility 0s linear 0s, opacity 0.35s ease, transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: all;
      }
      .mobile-menu a, .mobile-menu .mobile-close { opacity:0; transform:translateY(14px); transition:opacity 0.3s ease, transform 0.3s ease, color 0.2s ease; }
      .mobile-menu.is-open .mobile-close  { opacity:1; transform:translateY(0); transition-delay:0.06s; }
      .mobile-menu.is-open a:nth-child(2) { opacity:1; transform:translateY(0); transition-delay:0.11s; }
      .mobile-menu.is-open a:nth-child(3) { opacity:1; transform:translateY(0); transition-delay:0.16s; }
      .mobile-menu.is-open a:nth-child(4) { opacity:1; transform:translateY(0); transition-delay:0.21s; }
      .mobile-menu.is-open a:nth-child(5) { opacity:1; transform:translateY(0); transition-delay:0.26s; }
      .mobile-menu.is-open a:nth-child(6) { opacity:1; transform:translateY(0); transition-delay:0.31s; }
      .mobile-menu.is-open a:nth-child(7) { opacity:1; transform:translateY(0); transition-delay:0.36s; }
      .mobile-menu.is-open a:nth-child(8) { opacity:1; transform:translateY(0); transition-delay:0.41s; }
      .mobile-menu a { font-family:"Cormorant Garamond",serif; font-size:32px; font-weight:400; color:var(--navy); text-decoration:none; }
      .mobile-menu a:hover { color:var(--gold); }
      .mobile-close { position:absolute; top:20px; right:24px; background:none; border:none; font-size:28px; line-height:1; color:var(--navy); cursor:pointer; width:44px; height:44px; display:flex; align-items:center; justify-content:center; border-radius:50%; transition:background .2s ease, color .2s ease, opacity .3s ease, transform .3s ease !important; }
      .mobile-close:hover { background:rgba(200,152,42,.15); color:var(--gold); }

      /* RESPONSIVE */
      @media (max-width:1024px) {
        .why-grid { grid-template-columns:1fr 1fr; }
        .tab-panel.active { grid-template-columns:1fr; }
        .tab-left { padding:36px; }
        .hero-stats { display:none; }
      }
      @media (max-width:768px) {
        .nav-links { display:none; }
        .hamburger { display:flex; }
        .about-grid,.ceo-inner,.testi-grid,.serve-grid,.contact-grid { grid-template-columns:1fr; }
        .faq-grid { grid-template-columns:1fr; }
        .faq-item:nth-child(odd) { border-right:none; }
        .form-row { grid-template-columns:1fr; }
        .checkboxes { grid-template-columns:1fr; }
        .newsletter-inner { flex-direction:column; }
        .newsletter-form { flex-direction:column; }
        .newsletter-form input { width:100%; }
        .why-grid { grid-template-columns:1fr; }
        .hero-content { padding:120px 24px 60px; }
        .container { padding:0 20px; }
        section { padding:70px 0; }
        .about-content .pillars { grid-template-columns:1fr; }
        .form-card { padding:28px 20px; }
      }
    </style>
  </head>
  <body>

    <!-- NAV -->
    <nav id="navbar">
      <a href="index.php" class="nav-logo">
        <img src="images/logo.png" alt="RASA Logo" class="nav-logo-img" style="border-radius:8px; width:50px; height:50px;" />
        <div class="nav-logo-text"><span>RASA Edu</span><span>Academic Support</span></div>
      </a>
      <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="why_rasa.php">Why RASA</a>
        <a href="services.php">Services</a>
        <a href="announcements.php">Announcement</a>
        <a href="journals.php">RASA In News</a>
        <a href="blogs.php">Blogs</a>
        <a href="our_journals.php" class="btn btn-primary nav-cta">Ebooks and Journals</a>
        <a href="get_consultation.php" class="btn btn-primary nav-cta">Get Consultation</a>
      </div>
      <button class="hamburger" id="hamburger" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobileMenu">
        <span></span><span></span><span></span>
      </button>
    </nav>

    <!-- MOBILE MENU -->
    <div class="mobile-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Navigation">
      <button class="mobile-close" id="mobileClose" aria-label="Close menu">&#215;</button>
      <a href="index.php"             class="mobile-link">Home</a>
      <a href="about.php"            class="mobile-link">About Us</a>
      <a href="why_rasa.php"         class="mobile-link">Why RASA</a>
      <a href="services.php"         class="mobile-link">Services</a>
      <a href="announcements.php"     class="mobile-link">Announcement</a>
      <a href="journals.php"     class="mobile-link">RASA In News</a>
      <a href="blogs.php"             class="mobile-link">Blogs</a>
      <a href="our_journals.php" class="btn btn-primary mobile-link">Ebooks and Journals</a>
      <a href="get_consultation.php" class="btn btn-primary mobile-link">Get Consultation</a>
    </div>

    <?php 
// Temporarily disable subscription check to debug
// require_once 'includes/subscription_check_fixed.php'; 
?>

    <!-- HERO -->
    <section class="hero" id="home">
      <div class="hero-bg"></div>
      <div class="hero-grid"></div>
      <div class="hero-content container">
        <div class="hero-title-block">
          <span class="hero-title-main"> REFINED-RESEARCH & ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</span>
          <span class="hero-title-tagline">Empowering Scholarly Excellence in the Social Sciences.</span>
        </div>
        <p>Professional consultancy providing high-quality, specialized support for scholars, faculty, and institutions — from initial idea to published work.</p>
        <div class="hero-btns">
          <a href="get_consultation.php" class="btn btn-primary">Get a Free Consultation</a>
          <a href="services.php" class="btn btn-outline">Explore Services</a>
        </div>
      </div>
      <div class="hero-scroll" onclick="document.getElementById('about').scrollIntoView({behavior:'smooth'})">
        <span></span>Scroll
      </div>
    </section>

    <!-- CEO (Welcome) -->
    <section class="ceo">
      <div class="container">
        <div class="ceo-inner reveal">
          <div class="ceo-card">
            <div class="ceo-avatar"><img src="images/logo.png" alt="RASA Logo" style="width:100%;height:100%;border-radius:50%;object-fit:cover;"></div>
            <h3>Welcome to RASA</h3>
            <span>Your Trusted Research Partner</span>
            <div class="ceo-ribbon">Empowering Scholarly Excellence in the Social Sciences</div>
          </div>
          <div class="ceo-message">
            <div class="quote-mark">"</div>
            <p>Welcome to REFINED-RESEARCH & ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED. In today's rapidly evolving academic landscape, the journey from a conceptual idea to a high-impact published work requires more than just hard work — it demands precision, technical expertise, and a rigorous commitment to excellence.</p>
            <p>Our mission is to empower scholars, faculty, and institutions within the Social Sciences by providing specialized, high-quality support — ranging from complex SPSS data analysis to navigating the intricacies of Scopus-indexed publications.</p>
            <p>We believe in the power of collaboration to transform research into impactful knowledge. I invite you to explore our services and discover how we can help you achieve your academic and professional goals.</p>
            <div class="ceo-sig">Team-RASA</div>
          </div>
        </div>
      </div>
    </section>

    <!-- ANNOUNCEMENTS -->
    <section class="announcements" id="announcements">
      <div class="container">
        <div class="reveal">
          <div class="section-label">Latest Updates</div>
          <h2 class="section-heading">Announcements & Notices</h2>
          <p class="section-sub">Click on any announcement below to access detailed information and important updates from our team.</p>
        </div>
        <?php if (!empty($latest_announcements)): ?>
          <div class="announcements-grid reveal">
            <?php foreach ($latest_announcements as $announcement): ?>
              <div class="announcement-card" onclick="window.open('uploads/announcements/<?php echo htmlspecialchars($announcement['pdf_path']); ?>', '_blank')">
                <h3 class="announcement-title"><?php echo htmlspecialchars($announcement['title']); ?></h3>
                <div class="announcement-date">
                  <i class="fas fa-calendar"></i>
                  <?php echo date('F j, Y', strtotime($announcement['created_at'])); ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="no-announcements reveal">
            <i class="fas fa-bullhorn"></i>
            <h3>No Announcements Yet</h3>
            <p>We'll be sharing important updates and research announcements here soon. Check back later for the latest news from RASA.</p>
          </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">
      <div class="container">
        <div class="about-grid">
          <div class="about-visual reveal">
            <div class="about-accent"></div>
            <div class="about-card">
              <p>"In today's rapidly evolving academic landscape, the journey from a conceptual idea to a high-impact published work requires more than hard work — it demands precision, technical expertise, and a rigorous commitment to excellence."</p>
              <div class="about-card-sig">
                <div class="avatar"><img src="images/ceo.jpeg" alt="Dr. Srinivas Katherasala" style="width:100%;height:100%;border-radius:50%;object-fit:cover;"></div>
                <div class="info"><span class="name">Dr. Srinivas Katherasala</span><span class="role">Director & CEO, RASA</span></div>
              </div>
            </div>
          </div>
          <div class="about-content reveal">
            <div class="section-label">About RASA</div>
            <h2 class="section-heading">Bridging the Gap Between Idea &amp; Publication</h2>
            <p class="section-sub">In a competitive academic environment, we bridge the gap between an initial idea and a published work using precision, rigor, and technical expertise — maintaining the highest standards of academic integrity.</p>
            <div class="pillars">
              <div class="pillar"><h4>Our Mission</h4><p>Empower scholars, faculty, and institutions through specialized, high-quality research support.</p></div>
              <div class="pillar"><h4>Our Philosophy</h4><p>Navigate the complexities of modern research with integrity, rigor, and precision at every step.</p></div>
              <div class="pillar"><h4>Our Expertise</h4><p>Deep specialization in Social Sciences, SPSS analytics, and Scopus-indexed publication pathways.</p></div>
              <div class="pillar"><h4>Our Reach</h4><p>Global standards in APA, MLA, Chicago formats — with deep roots in Indian research contexts.</p></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- WHY RASA -->
    <section class="why" id="why">
      <div class="container">
        <div class="reveal">
          <div class="section-label" style="color:var(--gold)">Why Choose Us</div>
          <h2 class="section-heading" style="color:var(--white)">The RASA Difference</h2>
          <p class="section-sub" style="color:rgba(255,255,255,.5)">Choosing the right partner can be the difference between a rejected manuscript and a published success.</p>
        </div>
        <div class="why-grid reveal">
          <div class="why-item"><div class="why-num">01</div><h3>Specialized Social Science Expertise</h3><p>Purpose-built for Social Sciences — understanding theoretical frameworks, ethical considerations, and narrative styles for sociology, education, and public policy research.</p></div>
          <div class="why-item"><div class="why-num">02</div><h3>Dual Methodology Mastery</h3><p>We bridge numbers and narratives — dedicated support in both Qualitative and Quantitative Analysis, with expert-level SPSS proficiency for complex hypothesis testing.</p></div>
          <div class="why-item"><div class="why-num">03</div><h3>End-to-End Research Support</h3><p>Partnering at every stage — from drafting abstracts and synopses, managing literature reviews, to professional editing and Scopus-indexed journal submissions.</p></div>
          <div class="why-item"><div class="why-num">04</div><h3>Commitment to Academic Integrity</h3><p>Maintaining the highest standards of professional ethics — empowering researchers to navigate scholarship while ensuring work remains rigorous and original.</p></div>
          <div class="why-item"><div class="why-num">05</div><h3>Proven Leadership &amp; Experience</h3><p>Under Dr. Srinivas Katherasala's leadership, RASA supports everyone from first-year Ph.D. scholars to senior faculty and institutional directors.</p></div>
          <div class="why-item"><div class="why-num">06</div><h3>Global Standards, Local Context</h3><p>International citation standards (APA, MLA, Chicago) deeply connected to regional research needs across India's academic institutions.</p></div>
        </div>
      </div>
    </section>

    <!-- SERVICES -->
    <section class="services" id="services">
      <div class="container">
        <div class="reveal">
          <div class="section-label">What We Do</div>
          <h2 class="section-heading">Comprehensive Research Services</h2>
          <p class="section-sub">Specialized support at every stage of the academic lifecycle.</p>
        </div>
        <div class="tabs reveal">
          <div class="tab-nav">
            <button class="tab-btn active" data-tab="0">Preliminary Research</button>
            <button class="tab-btn" data-tab="1">Data Analysis</button>
            <button class="tab-btn" data-tab="2">Thesis &amp; Dissertation</button>
            <button class="tab-btn" data-tab="3">Publication &amp; Editorial</button>
            <button class="tab-btn" data-tab="4">Institutional Reports</button>
          </div>
          <div class="tab-panels">
            <div class="tab-panel active">
              <div class="tab-left"><div class="tab-focus">Making Your First Impression Count</div><h3>Preliminary Research &amp; Proposals</h3><p>The foundation of any successful academic journey begins with a compelling proposal. We transform your initial ideas into a structured roadmap that captures the attention of doctoral committees and funding agencies.</p></div>
              <div class="tab-right"><div class="service-list">
                <div class="service-item"><div class="service-icon"><i class="fas fa-file-alt"></i></div><div class="service-info"><h4>Abstract Refinement</h4><p>Crafting concise, high-impact summaries that clearly articulate your research problem, methodology, and significance.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-clipboard-list"></i></div><div class="service-info"><h4>Synopsis Development</h4><p>Expertly drafting comprehensive research synopses, ensuring your objectives and hypotheses are theoretically sound.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-search"></i></div><div class="service-info"><h4>Proposal Grooming</h4><p>Technical review of proposals to ensure they align with institutional or grant-specific requirements.</p></div></div>
              </div></div>
            </div>
            <div class="tab-panel">
              <div class="tab-left"><div class="tab-focus">Turning Raw Data into Insights</div><h3>Data Analysis &amp; Statistics</h3><p>Research in the Social Sciences requires a balance of human understanding and technical precision. We provide specialized analytical support to validate your findings.</p></div>
              <div class="tab-right"><div class="service-list">
                <div class="service-item"><div class="service-icon"><i class="fas fa-chart-bar"></i></div><div class="service-info"><h4>Quantitative Analysis (SPSS)</h4><p>Advanced statistical support, including data cleaning, descriptive statistics, and complex hypothesis testing using SPSS software.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-microscope"></i></div><div class="service-info"><h4>Qualitative Interpretation</h4><p>Specialist assistance in thematic analysis and qualitative data interpretation to reveal deep social insights.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-chart-line"></i></div><div class="service-info"><h4>Result Visualization</h4><p>Creating clear, professional tables and charts that represent your data accurately and compellingly.</p></div></div>
              </div></div>
            </div>
            <div class="tab-panel">
              <div class="tab-left"><div class="tab-focus">Navigating the Journey to Your Doctorate</div><h3>Thesis &amp; Dissertation Support</h3><p>Completing a Master's or Ph.D. is a marathon. RASA provides structural and motivational support to move you across the finish line with confidence.</p></div>
              <div class="tab-right"><div class="service-list">
                <div class="service-item"><div class="service-icon"><i class="fas fa-project-diagram"></i></div><div class="service-info"><h4>Structural Organization</h4><p>Helping you organize chapters to ensure a logical flow from introduction to conclusion.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-book"></i></div><div class="service-info"><h4>Comprehensive Literature Reviews</h4><p>Guidance on synthesizing existing research to establish a strong theoretical framework for your study.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-user-graduate"></i></div><div class="service-info"><h4>Ph.D. Viva Voce Preparation</h4><p>Specialized coaching for doctoral scholars to confidently defend their research before examiners.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-check-circle"></i></div><div class="service-info"><h4>Formatting &amp; Compliance</h4><p>Ensuring your document meets strict university guidelines and international academic standards.</p></div></div>
              </div></div>
            </div>
            <div class="tab-panel">
              <div class="tab-left"><div class="tab-focus">Getting You Indexed in High-Impact Journals</div><h3>Publication &amp; Editorial Services</h3><p>The ultimate goal of research is publication. We provide the editorial bridge between your manuscript and Scopus-indexed or high-impact journals.</p></div>
              <div class="tab-right"><div class="service-list">
                <div class="service-item"><div class="service-icon"><i class="fas fa-pen"></i></div><div class="service-info"><h4>Manuscript Drafting</h4><p>Professional drafting and refinement of research articles, review papers, monographs, and book chapters.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-bullseye"></i></div><div class="service-info"><h4>Journal Targeting</h4><p>Identifying and preparing your work for submission to Scopus-indexed and international publications.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-edit"></i></div><div class="service-info"><h4>Editorial Excellence</h4><p>Substantive editing and proofreading to ensure clarity, academic tone, and flow.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-book-open"></i></div><div class="service-info"><h4>Citation Management</h4><p>Expert management of bibliographies in APA, MLA, Chicago, and other international formats.</p></div></div>
              </div></div>
            </div>
            <div class="tab-panel">
              <div class="tab-left"><div class="tab-focus">Professional Reporting for Organizations</div><h3>Institutional &amp; Project Reports</h3><p>Beyond individual academia, we support the rigorous reporting needs of the public and private sectors.</p></div>
              <div class="tab-right"><div class="service-list">
                <div class="service-item"><div class="service-icon"><i class="fas fa-building"></i></div><div class="service-info"><h4>Detailed Project Reports (DPR)</h4><p>Full support in structuring and writing professional reports for academic, government, or NGO-led research initiatives.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-globe"></i></div><div class="service-info"><h4>NGO &amp; Social Audits</h4><p>Crafting impact assessment reports and social research summaries for non-profit organizations.</p></div></div>
                <div class="service-item"><div class="service-icon"><i class="fas fa-scroll"></i></div><div class="service-info"><h4>Policy Research Support</h4><p>Providing data-backed evidence and formal writing required for institutional policy documents.</p></div></div>
              </div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- WHO WE SERVE -->
    <section class="serve" id="serve">
      <div class="container">
        <div class="reveal">
          <div class="section-label">Our Clients</div>
          <h2 class="section-heading">Who We Serve</h2>
          <p class="section-sub">From first-year Ph.D. scholars to institutional research directors — RASA partners with every level of academia.</p>
        </div>
        <div class="serve-grid reveal">
          <div class="serve-card"><div class="serve-icon"><i class="fas fa-graduation-cap"></i></div><h3>Individual Researchers</h3><p>Ph.D. scholars and independent authors navigating dissertations, publications, and viva preparation with expert guidance at every milestone.</p><div class="serve-tags"><span class="tag">Ph.D. Scholars</span><span class="tag">Independent Authors</span><span class="tag">M.Phil Students</span></div></div>
          <div class="serve-card"><div class="serve-icon"><i class="fas fa-chalkboard-teacher"></i></div><h3>Faculty Members</h3><p>Senior professors working on edited books, monographs, or Scopus-indexed journal articles who need specialized editorial and publication support.</p><div class="serve-tags"><span class="tag">Professors</span><span class="tag">Lecturers</span><span class="tag">Researchers</span></div></div>
          <div class="serve-card"><div class="serve-icon"><i class="fas fa-university"></i></div><h3>Institutions</h3><p>Universities, research bodies, NGOs, and government organizations seeking technical consultancy for policy documents and project reports.</p><div class="serve-tags"><span class="tag">Universities</span><span class="tag">NGOs</span><span class="tag">Government Bodies</span></div></div>
        </div>
      </div>
    </section>

    <!-- CEO (Full Profile) -->
    <section class="ceo">
      <div class="container">
        <div class="section-header text-center">
          <div class="section-label">Leadership</div>
          <h2 class="section-heading">Meet Our Director & CEO</h2>
          <p class="section-sub">Learn about the visionary behind RASA Academic Support</p>
        </div>
        <div class="ceo-inner reveal">
          <div class="ceo-card">
            <div class="ceo-avatar"><img src="images/ceo.jpeg" alt="Dr. Srinivas Katherasala" style="width:100%;height:100%;border-radius:50%;object-fit:cover;"></div>
            <h3>Dr. Srinivas Katherasala</h3>
            <span> Director &amp; CEO RASA</span>
            <div class="ceo-ribbon">Research &amp; Academic Support Associates</div>
          </div>
          <div class="ceo-message">
            <div class="quote-mark">"</div>
            <p>Dr. Srinivas Katherasala is the Founder and CEO of Research & Academic Support Associates (RASA), a premier consultancy firm established to empower scholarly excellence. An accomplished academic professional and social scientist, Dr. Katherasala holds a Ph.D. in Social Work from Osmania University, where he currently serves as a Research Associate in the Department of Sociology.</p>
            <h4>Academic Leadership & Global Expertise</h4>
            <p>With a career built on technical precision and ethical inquiry, Dr. Katherasala specializes in both Qualitative and Quantitative Research Methodologies. His scholarly work is recognized across high-impact international platforms:</p>
            <ul>
              <li><strong>Indexed Publications:</strong> He has authored numerous research papers featured in prestigious Scopus and Web of Science-indexed journals.</li>
              <li><strong>Editorial & Review Roles:</strong> He serves as an active Peer Reviewer and member of Editorial Boards for several international academic publications.</li>
              <li><strong>Institutional Memberships:</strong> He is a distinguished member of the Indian Sociological Society and the global e-Agriculture (FAO) community.</li>
            </ul>
            <h4>National Recognition & Social Impact</h4>
            <p>Dr. Katherasala's commitment to social progress and research has earned him significant government and institutional accolades:</p>
            <ul>
              <li><strong>National Researcher Award:</strong> He is a recipient of the prestigious National Researcher Award from the Ministry of Culture, Government of India.</li>
              <li><strong>Prolific Author & Journalist:</strong> Beyond academic journals, his insights are frequently published in international forums such as CounterCurrents, Wikifarmers, and various national news publications like Good Morning Kashmir and Kashmir Times.</li>
              <li><strong>State Leadership:</strong> He currently serves as the Telangana State Director for the Global Forum for Sustainable Rural Development (GFSRD).</li>
            </ul>
            <div class="ceo-sig">Team-RASA</div>
          </div>
        </div>
      </div>
    </section>
    
      <!-- TESTIMONIALS -->
    <section class="testimonials" id="testimonials">
      <div class="container">
        <h2 class="section-heading">What Scholars Say About RASA</h2>
        <div class="testi-grid">
          <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <blockquote>"The technical precision RASA brought to my data analysis was exceptional. Their expertise in SPSS and hypothesis testing transformed my raw findings into a clear, compelling narrative for my thesis."</blockquote>
            <div class="testi-author">PDF (ICSSR Fellow)<br>Dr.Satheesh Kaitha, OU</div>
          </div>
          <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <blockquote>"Navigating requirements for Scopus-indexed journals can be daunting. RASA's editorial team provided substantive editing and citation management needed to meet international standards."</blockquote>
            <div class="testi-author">Assistant Professor<br> Chairperson Board of Studies(BoS)<br>Dr. Ram Shepherd Bheenaveni, OU</div>
          </div>
          <div class="testi-card">
            <div class="testi-stars">★★★★★</div>
            <blockquote>"From the initial abstract to the final project report, RASA functions as a true partner. Their commitment to academic integrity and professional rigor is evident in every document they refine."</blockquote>
            <div class="testi-author">Head, Department of Sociology<br>Prof.P Vishnu Dev, Osmania University.</div>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="faq" id="faq">
      <div class="container">
        <div class="reveal">
          <div class="section-label">FAQs</div>
          <h2 class="section-heading">Frequently Asked Questions</h2>
          <p class="section-sub">Everything you need to know about working with RASA.</p>
        </div>
        <div class="faq-grid reveal">
          <div class="faq-item" onclick="toggleFaq(this)"><div class="faq-q"><span>What specific fields does RASA specialize in?</span><div class="faq-icon">+</div></div><div class="faq-a">While we provide comprehensive support for various academic needs, our core expertise lies in the Social Sciences. We assist with projects ranging from doctoral dissertations to government and NGO-led research initiatives.</div></div>
          <div class="faq-item" onclick="toggleFaq(this)"><div class="faq-q"><span>Can RASA help with statistical data analysis?</span><div class="faq-icon">+</div></div><div class="faq-a">Yes. We offer advanced statistical support using SPSS, including both Qualitative and Quantitative Analysis. Our team assists with hypothesis testing and the interpretation of complex data sets.</div></div>
          <div class="faq-item" onclick="toggleFaq(this)"><div class="faq-q"><span>Does RASA support international journal submissions?</span><div class="faq-icon">+</div></div><div class="faq-a">Absolutely. We specialize in drafting and editing research articles, review papers, and book chapters specifically for submission to Scopus-indexed and high-impact journals. We ensure all work meets APA, MLA, and Chicago citation standards.</div></div>
          <div class="faq-item" onclick="toggleFaq(this)"><div class="faq-q"><span>How does RASA ensure academic integrity?</span><div class="faq-icon">+</div></div><div class="faq-a">Maintaining the highest standards of academic integrity is our top priority. We act as a consultancy and support partner, providing guidance on structural organization, formatting, and substantive editing to help you refine your own original research.</div></div>
          <div class="faq-item" onclick="toggleFaq(this)"><div class="faq-q"><span>Can you assist with Ph.D. Viva preparation?</span><div class="faq-icon">+</div></div><div class="faq-a">Yes. We provide dedicated support for Ph.D. scholars, including the refinement of preliminary documents like synopses and specialized guidance for those preparing for their final viva voce examination.</div></div>
          <div class="faq-item" onclick="toggleFaq(this)"><div class="faq-q"><span>How can I get a quote for my project?</span><div class="faq-icon">+</div></div><div class="faq-a">For a detailed consultation or a personalized quote based on your specific needs, please use the contact form below or call us directly at +91 8121184095. Our team typically responds within 24 to 48 hours.</div></div>
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section class="contact" id="contact">
      <div class="container">
        <div class="reveal">
          <div class="section-label" style="color:var(--gold)">Get in Touch</div>
          <h2 class="section-heading">Start Your Collaboration</h2>
          <p class="section-sub">Ready to elevate your research? Fill out the form and a RASA expert will contact you within 24 hours.</p>
        </div>
        <div class="contact-grid reveal">
          <div class="contact-info">
            <h3>Direct Contact</h3>
            <div class="contact-detail"><div class="contact-detail-icon"><i class="fas fa-phone"></i></div><div class="contact-detail-text"><span class="lbl">Phone / WhatsApp</span><span class="val">+91 8121184095</span></div></div>
            <div class="contact-detail"><div class="contact-detail-icon"><i class="fas fa-envelope"></i></div><div class="contact-detail-text"><span class="lbl">Email</span><span class="val">support@rasaedu.org</span></div></div>
            <div class="contact-detail"><div class="contact-detail-icon"><i class="fas fa-bullseye"></i></div><div class="contact-detail-text"><span class="lbl">Focus</span><span class="val">Empowering Scholarly Excellence in the Social Sciences</span></div></div>
            <div class="contact-hours"><h4>Business Hours</h4><p>Monday – Saturday<br/>9:00 AM – 6:00 PM IST</p></div>
          </div>
          <div class="form-card">
            <div class="form-header"><h3>Service Required</h3><p>Our team will review your project and respond within 24–48 hours.</p></div>
            <form id="consultForm" onsubmit="handleSubmit(event)">
              <div class="form-row">
                <div class="form-group"><label>Full Name *</label><input type="text" name="name" placeholder="e.g., Dr. Srinivas Katherasala" required /></div>
                <div class="form-group"><label>Email Address *</label><input type="email" name="email" placeholder="e.g., scholar@email.com" required /></div>
              </div>
              <div class="form-row">
                <div class="form-group"><label>Phone (WhatsApp Preferred)</label><input type="tel" name="phone" placeholder="+91 8121184095" /></div>
                <div class="form-group"><label>Academic Status *</label>
                  <select name="service_type" required>
                    <option value="" disabled selected>Select your status</option>
                    <option>Ph.D. Scholar</option>
                    <option>Faculty / Professor</option>
                    <option>Institutional Representative (University/NGO/Govt)</option>
                    <option>Independent Researcher</option>
                    <option>Other</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label style="color:#f5b400; font-size:18px; font-weight:bold;"><b>RASA: SERVICE SELECTION MENU</b></label>
                <p style="color:#fff; font-size:12px; font-style:italic;">Please select services required (Multiple selections allowed):</p>

                <label class="cb-item main-head"><input type="checkbox" onchange="toggleSub(this)"><span class="head-text">1. Research Initiation & Design</span></label>
                <div class="sub-box">
                  <label><input type="checkbox" name="services[]" value="Abstract & Synopsis Refinement"> Abstract & Synopsis Refinement: Perfecting the initial research proposal.</label>
                  <label><input type="checkbox" name="services[]" value="Primary Tool Design"> Primary Tool Design: Professional Interview Schedules & Questionnaire Construction.</label>
                  <label><input type="checkbox" name="services[]" value="Methodology Consulting"> Methodology Consulting: Case Study, Focus Group (FGD), and Ethnographic Design.</label>
                </div>

                <label class="cb-item main-head"><input type="checkbox" onchange="toggleSub(this)"><span class="head-text">2. Data Construction & Field Support</span></label>
                <div class="sub-box">
                  <label><input type="checkbox" name="services[]" value="Raw Data Management"> Raw Data Management: Tabulation, Coding, and Master Sheet Creation.</label>
                  <label><input type="checkbox" name="services[]" value="Field Analysis"> Field Analysis: Qualitative Data Interpretation & Analytical Narratives.</label>
                  <label><input type="checkbox" name="services[]" value="Digital Data Entry"> Digital Data Entry: Transitioning physical field notes to digital datasets.</label>
                </div>

                <label class="cb-item main-head"><input type="checkbox" onchange="toggleSub(this)"><span class="head-text">3. Advanced Analytics (SPSS)</span></label>
                <div class="sub-box">
                  <label><input type="checkbox" name="services[]" value="Quantitative Analysis"> Quantitative Analysis (SPSS/STATA): Statistical testing, Cross-tabulation, and Chi-square.</label>
                  <label><input type="checkbox" name="services[]" value="Data Visualization"> Data Visualization: Creating high-impact charts, graphs, and tables.</label>
                  <label><input type="checkbox" name="services[]" value="Hypothesis Testing"> Hypothesis Testing: Proving the scientific validity of the research.</label>
                </div>

                <label class="cb-item main-head"><input type="checkbox" onchange="toggleSub(this)"><span class="head-text">4. Scholarly Writing & Formatting</span></label>
                <div class="sub-box">
                  <label><input type="checkbox" name="services[]" value="Thesis Formatting"> Thesis & Dissertation Formatting: Ensuring 100% University/Institutional compliance.</label>
                  <label><input type="checkbox" name="services[]" value="Research Articles"> Research & Review Articles: Drafting high-quality manuscripts for submission.</label>
                  <label><input type="checkbox" name="services[]" value="Book Projects"> Book Projects: Support for Book Chapters, Edited Volumes, and Monographs.</label>
                </div>

                <label class="cb-item main-head"><input type="checkbox" onchange="toggleSub(this)"><span class="head-text">5. Global Impact & Publication</span></label>
                <div class="sub-box">
                  <label><input type="checkbox" name="services[]" value="Scopus Support"> Scopus & Web of Science Support: Targeted guidance for high-impact journals.</label>
                  <label><input type="checkbox" name="services[]" value="Editorial Management"> Editorial & Citation Management: Expert formatting (APA, MLA, Harvard, etc.).</label>
                  <label><input type="checkbox" name="services[]" value="Presentation Excellence"> Presentation Excellence: Professional PPTs for Seminars and PhD Viva-Voce.</label>
                </div>
              </div>

              <div class="form-group"><label>Project Description</label><textarea name="project_description" placeholder="Briefly describe your research topic or the specific help you need..." required></textarea></div>
              <div class="form-group">
                <label>Upload Draft (Optional — DOCX only)</label>
                <div class="file-drop" id="fileDrop" onclick="document.getElementById('fileInput').click()">
                  <p>📎 Click to upload your abstract or draft (DOCX format only)</p>
                  <div class="file-name" id="fileName"></div>
                  <input type="file" id="fileInput" name="file" accept=".docx" style="display:none" onchange="showFile(this)" />
                </div>
              </div>
              <button type="submit" class="btn btn-primary form-submit">Request Consultation / Get a Quote →</button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- NEWSLETTER -->
    <section class="newsletter">
      <div class="container">
        <div class="newsletter-inner reveal">
          <div>
            <h2>Take the Next Step in Your Academic Journey</h2>
            <p>Subscribe for the latest academic workshops, UGC NET preparation tips, and publication insights.</p>
          </div>
          <div class="newsletter-form">
            <input type="email" placeholder="Enter your email address" id="newsletterEmail" />
            <button class="btn btn-dark" onclick="subscribeNewsletter()">Subscribe</button>
          </div>
        </div>
      </div>
    </section>

    <!-- MODAL -->
    <div class="modal-overlay" id="modalOverlay">
      <div class="modal">
        <div class="modal-icon">🎓</div>
        <h2>Thank You for Reaching Out to RASA!</h2>
        <p>We have successfully received your inquiry regarding our academic support services.</p>
        <div class="modal-steps">
          <div class="modal-step"><div class="modal-step-num">1</div><div class="modal-step-text"><strong>Initial Review</strong>Our team, led by Dr. Srinivas Katherasala, will review your project details and any uploaded drafts.</div></div>
          <div class="modal-step"><div class="modal-step-num">2</div><div class="modal-step-text"><strong>Expert Consultation</strong>A specialist will contact you within 24–48 hours to discuss your specific needs.</div></div>
          <div class="modal-step"><div class="modal-step-num">3</div><div class="modal-step-text"><strong>Tailored Quote</strong>Following our discussion, we will provide a detailed consultation or formal quote for the requested services.</div></div>
        </div>
        <button class="modal-close" onclick="closeModal()">Close</button>
        <div class="modal-urgent">Urgent? Call us directly at <a href="tel:+918121184095">+91 8121184095</a></div>
      </div>
    </div>

    <?php require_once 'footer.php'; ?>

    <script>
      /* ── NAV SCROLL ── */
      const navbar = document.getElementById('navbar');
      window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 50);
      });

      /* ── HAMBURGER MENU ── */
      const hamburger   = document.getElementById('hamburger');
      const mobileMenu  = document.getElementById('mobileMenu');
      const mobileClose = document.getElementById('mobileClose');
      let menuOpen = false;

      function openMenu() {
        menuOpen = true;
        mobileMenu.classList.add('is-open');
        hamburger.classList.add('is-open');
        hamburger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
      }
      function closeMenu() {
        menuOpen = false;
        mobileMenu.classList.remove('is-open');
        hamburger.classList.remove('is-open');
        hamburger.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
      hamburger.addEventListener('click', () => { menuOpen ? closeMenu() : openMenu(); });
      mobileClose.addEventListener('click', closeMenu);
      document.querySelectorAll('.mobile-link').forEach(link => {
        link.addEventListener('click', () => setTimeout(closeMenu, 60));
      });
      mobileMenu.addEventListener('click', e => { if (e.target === mobileMenu) closeMenu(); });
      document.addEventListener('keydown', e => { if (e.key === 'Escape' && menuOpen) closeMenu(); });

      /* ── TABS ── */
      const tabBtns   = document.querySelectorAll('.tab-btn');
      const tabPanels = document.querySelectorAll('.tab-panel');
      tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          tabBtns.forEach(b => b.classList.remove('active'));
          tabPanels.forEach(p => p.classList.remove('active'));
          btn.classList.add('active');
          tabPanels[+btn.dataset.tab].classList.add('active');
        });
      });

      /* ── FAQ ── */
      function toggleFaq(el) {
        const isOpen = el.classList.contains('open');
        document.querySelectorAll('.faq-item').forEach(f => {
          f.classList.remove('open');
          f.querySelector('.faq-icon').textContent = '+';
        });
        if (!isOpen) {
          el.classList.add('open');
          el.querySelector('.faq-icon').textContent = '×';
        }
      }

      /* ── FORM ── */
      async function handleSubmit(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        const checkedServices = [];
        form.querySelectorAll('input[name="services[]"]:checked').forEach(checkbox => {
          checkedServices.push(checkbox.value);
        });
        formData.delete('services[]');
        checkedServices.forEach(service => { formData.append('services[]', service); });
        try {
          const response = await fetch('contact_handler.php', { method: 'POST', body: formData });
          const result = await response.json();
          if (result.success) {
            document.getElementById('modalOverlay').classList.add('show');
            form.reset();
            document.getElementById('fileName').style.display = 'none';
            document.getElementById('fileName').textContent = '';
          } else {
            alert('Error: ' + result.message);
          }
        } catch (error) {
          console.error('Form submission error:', error);
          alert('An error occurred while submitting the form. Please try again.');
        }
      }
      function closeModal() { document.getElementById('modalOverlay').classList.remove('show'); }
      document.getElementById('modalOverlay').addEventListener('click', function(e) { if (e.target === this) closeModal(); });

      /* ── FILE UPLOAD ── */
      function showFile(input) {
        if (input.files.length > 0) {
          const fn = document.getElementById('fileName');
          fn.textContent = '✓ ' + input.files[0].name;
          fn.style.display = 'block';
        }
      }

      /* ── NEWSLETTER ── */
      function subscribeNewsletter() {
        const email = document.getElementById('newsletterEmail');
        if (email.value && email.value.includes('@')) {
          alert('Thank you for subscribing! We will keep you updated with the latest insights from RASA.');
          email.value = '';
        } else { email.focus(); }
      }

      /* ── SCROLL REVEAL ── */
      const reveals = document.querySelectorAll('.reveal');
      const ro = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
          if (entry.isIntersecting) {
            setTimeout(() => entry.target.classList.add('visible'), i * 80);
            ro.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1 });
      reveals.forEach(el => ro.observe(el));

      /* ── SERVICE CHECKBOXES ── */
      function toggleSub(el) {
        let sub = el.parentElement.nextElementSibling;
        if (el.checked) {
          sub.style.display = 'block';
        } else {
          sub.style.display = 'none';
          sub.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
        }
      }
    </script>
  </body>
</html>