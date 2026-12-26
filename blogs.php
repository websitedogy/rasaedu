<?php
/**
 * Frontend Blogs Display Page — RASA UI (matches index.html exactly)
 */
require_once 'config/db.php';

$action     = $_GET['action'] ?? 'list';
$blog_slug  = $_GET['slug']   ?? '';
$page       = max(1, intval($_GET['page'] ?? 1));
$per_page   = 6;

if ($action === 'view' && $blog_slug) {
    try {
        $pdo  = getDatabaseConnection();
        $stmt = $pdo->prepare("UPDATE blogs SET view_count = view_count + 1 WHERE slug = ? AND status = 'published'");
        $stmt->execute([$blog_slug]);
        $stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug = ? AND status = 'published'");
        $stmt->execute([$blog_slug]);
        $blog = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$blog) { header('HTTP/1.0 404 Not Found'); exit; }
    } catch (PDOException $e) { die('DB error: ' . $e->getMessage()); }
} else {
    try {
        $pdo        = getDatabaseConnection();
        $stmt       = $pdo->prepare("SELECT COUNT(*) as total FROM blogs WHERE status = 'published'");
        $stmt->execute();
        $total      = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        $total_pages = ceil($total / $per_page);
        $offset     = ($page - 1) * $per_page;
        $stmt       = $pdo->prepare("SELECT id,title,slug,excerpt,featured_image,created_at,published_at,view_count FROM blogs WHERE status='published' ORDER BY published_at DESC LIMIT ? OFFSET ?");
        $stmt->execute([$per_page, $offset]);
        $blogs      = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) { die('DB error: ' . $e->getMessage()); }
}

function fmtDate($d)  { return date('F j, Y', strtotime($d)); }
function readTime($c) { return ceil(str_word_count(strip_tags($c)) / 200) . ' min read'; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php if ($action === 'view' && !empty($blog)): ?>
    <title><?= htmlspecialchars($blog['meta_title'] ?? $blog['title']) ?> – RASA Edu</title>
    <meta name="description" content="<?= htmlspecialchars($blog['meta_description'] ?? substr(strip_tags($blog['content']),0,160)) ?>">
  <?php else: ?>
    <title>Blogs – RASA Edu | Research & Academic Support Associates</title>
    <meta name="description" content="Read the latest research insights, academic updates and scholarly articles from RASA Edu.">
  <?php endif; ?>
  <link rel="icon" type="image/png" href="/favicon.png" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />

  <style>
    /* ══════════════════════════════════════════════
       RASA DESIGN TOKENS — identical to index.html
    ══════════════════════════════════════════════ */
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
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
      --trans: 0.35s cubic-bezier(.4,0,.2,1);
    }
    html { scroll-behavior:smooth; }
    body { font-family:"DM Sans",sans-serif; background:var(--cream); color:var(--navy); overflow-x:hidden; }
    h1,h2,h3,h4,h5 { font-family:"Cormorant Garamond",Georgia,serif; }
    ::-webkit-scrollbar { width:6px; }
    ::-webkit-scrollbar-track { background:var(--off); }
    ::-webkit-scrollbar-thumb { background:var(--gold); border-radius:3px; }

    /* ── UTILITY ── */
    .container   { max-width:1160px; margin:0 auto; padding:0 32px; }
    .section-label { font-family:"DM Sans",sans-serif; font-size:11px; font-weight:600; letter-spacing:3px; text-transform:uppercase; color:var(--gold); margin-bottom:14px; display:flex; align-items:center; gap:10px; }
    .section-label::before { content:""; display:block; width:30px; height:1px; background:var(--gold); }
    .btn { display:inline-flex; align-items:center; gap:8px; padding:14px 32px; font-family:"DM Sans",sans-serif; font-size:14px; font-weight:500; letter-spacing:1px; text-transform:uppercase; cursor:pointer; border:none; text-decoration:none; transition:var(--trans); border-radius:var(--radius); }
    .btn-primary { background:var(--gold); color:var(--dark); }
    .btn-primary:hover { background:var(--gold-l); transform:translateY(-2px); box-shadow:0 12px 40px rgba(200,152,42,.35); }
    .btn-outline { background:transparent; border:1.5px solid var(--gold); color:var(--gold); }
    .btn-outline:hover { background:var(--gold); color:var(--dark); }

    /* ══════════════════════════════════════════════
       NAV — copy of index.html nav
    ══════════════════════════════════════════════ */
    nav { position:fixed; top:0; left:0; right:0; z-index:1000; padding:0 40px; display:flex; align-items:center; justify-content:space-between; height:72px; background:#F5F5DC; backdrop-filter:blur(16px); border-bottom:1px solid rgba(200,152,42,.3); transition:var(--trans); }
    nav.scrolled { height:60px; background:#F5F5DC; }

    .nav-logo { display:flex; align-items:center; gap:12px; text-decoration:none; }
    .nav-logo-img { height:42px; width:auto; object-fit:contain; border-radius:2px; filter:drop-shadow(0 1px 4px rgba(0,0,0,.35)); transition:opacity .3s ease, transform .3s ease; flex-shrink:0; }
    nav.scrolled .nav-logo-img { height:36px; }
    .nav-logo:hover .nav-logo-img { opacity:.88; transform:scale(1.04); }
    .nav-logo-text { display:flex; flex-direction:column; }
    .nav-logo-text span:first-child { font-family:"Cormorant Garamond",serif; font-size:18px; font-weight:700; color:var(--navy); line-height:1; }
    .nav-logo-text span:last-child  { font-size:9px; font-weight:400; letter-spacing:2px; color:var(--gold); text-transform:uppercase; }

    .nav-links { display:flex; align-items:center; gap:32px; }
    .nav-links a { text-decoration:none; font-size:13px; font-weight:500; color:var(--navy); letter-spacing:.5px; transition:var(--trans); position:relative; }
    .nav-links a::after { content:""; position:absolute; bottom:-4px; left:0; right:0; height:1px; background:var(--gold); transform:scaleX(0); transition:var(--trans); transform-origin:left; }
    .nav-links a:hover, .nav-links a.active { color:var(--gold); }
    .nav-links a:hover::after, .nav-links a.active::after { transform:scaleX(1); }
    .nav-cta { margin-left:8px; padding:10px 22px; font-size:13px; }

    /* hamburger */
    .hamburger { display:none; flex-direction:column; justify-content:center; gap:5px; cursor:pointer; background:none; border:none; padding:6px; z-index:1200; position:relative; }
    .hamburger span { display:block; width:24px; height:2px; background:#000000; border-radius:2px; transition:transform .35s ease, opacity .35s ease; transform-origin:center; }
    .hamburger.is-open span:nth-child(1) { transform:translateY(7px) rotate(45deg); }
    .hamburger.is-open span:nth-child(2) { opacity:0; transform:scaleX(0); }
    .hamburger.is-open span:nth-child(3) { transform:translateY(-7px) rotate(-45deg); }

    /* mobile menu */
    .mobile-menu { display:flex; position:fixed; inset:0; z-index:1100; background:var(--dark); flex-direction:column; align-items:center; justify-content:center; gap:32px; visibility:hidden; opacity:0; transform:translateX(100%); transition:visibility 0s linear .35s, opacity .35s ease, transform .35s cubic-bezier(.4,0,.2,1); pointer-events:none; }
    .mobile-menu.is-open { visibility:visible; opacity:1; transform:translateX(0); transition:visibility 0s linear 0s, opacity .35s ease, transform .35s cubic-bezier(.4,0,.2,1); pointer-events:all; }
    .mobile-menu a, .mobile-menu .mobile-close { opacity:0; transform:translateY(14px); transition:opacity .3s ease, transform .3s ease, color .2s ease; }
    .mobile-menu.is-open .mobile-close   { opacity:1; transform:translateY(0); transition-delay:.06s; }
    .mobile-menu.is-open a:nth-child(2)  { opacity:1; transform:translateY(0); transition-delay:.11s; }
    .mobile-menu.is-open a:nth-child(3)  { opacity:1; transform:translateY(0); transition-delay:.16s; }
    .mobile-menu.is-open a:nth-child(4)  { opacity:1; transform:translateY(0); transition-delay:.21s; }
    .mobile-menu.is-open a:nth-child(5)  { opacity:1; transform:translateY(0); transition-delay:.26s; }
    .mobile-menu.is-open a:nth-child(6)  { opacity:1; transform:translateY(0); transition-delay:.31s; }
    .mobile-menu.is-open a:nth-child(7)  { opacity:1; transform:translateY(0); transition-delay:.36s; }
    .mobile-menu a { font-family:"Cormorant Garamond",serif; font-size:32px; font-weight:400; color:var(--white); text-decoration:none; }
    .mobile-menu a:hover { color:var(--gold); }
    .mobile-close { position:absolute; top:20px; right:24px; background:none; border:none; font-size:28px; line-height:1; color:var(--white); cursor:pointer; width:44px; height:44px; display:flex; align-items:center; justify-content:center; border-radius:50%; transition:background .2s ease, color .2s ease, opacity .3s ease, transform .3s ease !important; }
    .mobile-close:hover { background:rgba(200,152,42,.15); color:var(--gold); }

    /* ══════════════════════════════════════════════
       BLOG HERO BANNER — same dark hero as index
    ══════════════════════════════════════════════ */
    .blog-hero { min-height: 44vh; display:flex; align-items:center; position:relative; overflow:hidden; background:var(--dark); padding-top:72px; }
    .hero-bg   { position:absolute; inset:0; background:radial-gradient(ellipse 80% 60% at 70% 50%,rgba(200,152,42,.12) 0%,transparent 60%),radial-gradient(ellipse 50% 80% at 10% 80%,rgba(13,31,60,.9) 0%,transparent 70%); }
    .hero-grid { position:absolute; inset:0; opacity:.04; background-image:linear-gradient(rgba(200,152,42,1) 1px,transparent 1px),linear-gradient(90deg,rgba(200,152,42,1) 1px,transparent 1px); background-size:60px 60px; }
    .blog-hero-content { position:relative; z-index:2; padding:60px 0; animation:heroIn 1s ease both; }
    @keyframes heroIn { from{opacity:0;transform:translateY(30px)} to{opacity:1;transform:translateY(0)} }

    .blog-hero h1 { font-size:clamp(36px,5vw,64px); font-weight:300; color:var(--white); line-height:1.1; margin-bottom:16px; }
    .blog-hero h1 em { font-style:italic; color:var(--gold); }
    .blog-hero p  { font-size:17px; font-weight:300; color:rgba(255,255,255,.6); max-width:500px; }

    /* breadcrumb */
    .breadcrumb { display:flex; align-items:center; gap:8px; font-size:12px; letter-spacing:1px; text-transform:uppercase; color:rgba(255,255,255,.4); margin-bottom:20px; }
    .breadcrumb a { color:var(--gold); text-decoration:none; }
    .breadcrumb a:hover { color:var(--gold-l); }
    .breadcrumb span { color:rgba(255,255,255,.25); }

    /* ══════════════════════════════════════════════
       BLOG LIST SECTION
    ══════════════════════════════════════════════ */
    .blogs-section { padding:80px 0; background:var(--cream); }
    .blogs-header { display:flex; align-items:flex-end; justify-content:space-between; margin-bottom:52px; flex-wrap:wrap; gap:16px; }
    .blogs-header h2 { font-size:clamp(28px,4vw,44px); font-weight:300; color:var(--navy); line-height:1.15; }
    .blogs-header h2 em { font-style:italic; color:var(--gold); }
    .blogs-count { font-size:13px; color:var(--mid); }

    /* ── BLOG GRID — 3 col like testi-grid ── */
    .blog-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }

    .blog-card { background:var(--white); border-radius:2px; overflow:hidden; border-bottom:3px solid var(--off); transition:var(--trans); cursor:pointer; display:flex; flex-direction:column; }
    .blog-card:hover { border-bottom-color:var(--gold); box-shadow:0 20px 60px rgba(13,31,60,.1); transform:translateY(-5px); }

    /* featured image */
    .blog-card-img { width:100%; height:200px; overflow:hidden; background:var(--navy); flex-shrink:0; position:relative; }
    .blog-card-img img { width:100%; height:100%; object-fit:cover; transition:transform .5s ease; }
    .blog-card:hover .blog-card-img img { transform:scale(1.04); }
    .blog-card-img-placeholder { width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,var(--navy) 0%,#162d50 100%); }
    .blog-card-img-placeholder i { font-size:40px; color:rgba(200,152,42,.35); }

    /* card body */
    .blog-card-body { padding:28px 28px 24px; flex:1; display:flex; flex-direction:column; }
    .blog-tag { display:inline-block; font-size:10px; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:12px; }
    .blog-card-title { font-family:"Cormorant Garamond",serif; font-size:21px; font-weight:600; color:var(--navy); line-height:1.3; margin-bottom:12px; }
    .blog-card-excerpt { font-size:13px; color:var(--mid); line-height:1.65; flex:1; margin-bottom:20px; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }

    /* card footer */
    .blog-card-foot { display:flex; align-items:center; justify-content:space-between; padding-top:16px; border-top:1px solid var(--off); }
    .blog-meta-item { display:flex; align-items:center; gap:6px; font-size:12px; color:var(--mid); }
    .blog-meta-item i { color:var(--gold); font-size:11px; }
    .blog-read-more { font-size:12px; font-weight:600; letter-spacing:1px; text-transform:uppercase; color:var(--gold); display:flex; align-items:center; gap:5px; transition:gap .2s ease; }
    .blog-card:hover .blog-read-more { gap:9px; }

    /* ── NO BLOGS ── */
    .no-blogs { text-align:center; padding:80px 20px; color:var(--mid); }
    .no-blogs i { font-size:56px; color:var(--gold); opacity:.3; margin-bottom:20px; }
    .no-blogs h3 { font-size:28px; font-weight:400; color:var(--navy); margin-bottom:10px; }
    .no-blogs p  { font-size:15px; margin-bottom:28px; }

    /* ── PAGINATION — same style as index ── */
    .pagination { display:flex; justify-content:center; align-items:center; gap:8px; margin-top:56px; }
    .pagination a, .pagination span { padding:10px 18px; border:1.5px solid var(--off); border-radius:var(--radius); text-decoration:none; font-size:13px; font-weight:500; color:var(--mid); transition:var(--trans); }
    .pagination a:hover { border-color:var(--gold); color:var(--gold); }
    .pagination .active { background:var(--navy); border-color:var(--navy); color:var(--gold); }
    .pagination .pg-arrow { padding:10px 14px; }

    /* ══════════════════════════════════════════════
       SINGLE BLOG VIEW
    ══════════════════════════════════════════════ */
    .single-section { padding:80px 0; background:var(--cream); }
    .single-layout  { display:grid; grid-template-columns:1fr 300px; gap:48px; align-items:start; }

    /* article */
    .blog-article { background:var(--white); border-radius:2px; overflow:hidden; border-bottom:3px solid var(--gold); }
    .blog-article-img { width:100%; height:420px; overflow:hidden; position:relative; background:var(--navy); }
    .blog-article-img img { width:100%; height:100%; object-fit:cover; }
    .blog-article-img-placeholder { width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,var(--navy),#162d50); }
    .blog-article-img-placeholder i { font-size:64px; color:rgba(200,152,42,.25); }

    .blog-article-body { padding:48px; }
    .blog-article-title { font-size:clamp(28px,4vw,44px); font-weight:400; color:var(--navy); line-height:1.15; margin-bottom:24px; }

    /* meta bar */
    .blog-article-meta { display:flex; align-items:center; gap:28px; flex-wrap:wrap; padding:16px 0; border-top:1px solid var(--off); border-bottom:1px solid var(--off); margin-bottom:36px; }
    .art-meta-item { display:flex; align-items:center; gap:7px; font-size:13px; color:var(--mid); }
    .art-meta-item i { color:var(--gold); font-size:12px; }

    /* article content */
    .blog-article-content { font-size:17px; line-height:1.85; color:#3a4a5c; }
    .blog-article-content h2 { font-size:28px; font-weight:600; color:var(--navy); margin:36px 0 14px; }
    .blog-article-content h3 { font-size:22px; font-weight:600; color:var(--navy); margin:28px 0 10px; }
    .blog-article-content p  { margin-bottom:20px; }
    .blog-article-content ul, .blog-article-content ol { margin:16px 0 20px 28px; }
    .blog-article-content li { margin-bottom:8px; }
    .blog-article-content blockquote { background:var(--off); border-left:4px solid var(--gold); padding:18px 24px; margin:24px 0; font-style:italic; font-family:"Cormorant Garamond",serif; font-size:19px; color:var(--navy); border-radius:0 2px 2px 0; }
    .blog-article-content img { max-width:100%; border-radius:2px; margin:20px 0; }
    .blog-article-content a { color:var(--gold); }

    /* sidebar */
    .blog-sidebar { position:sticky; top:96px; display:flex; flex-direction:column; gap:24px; }
    .sidebar-card { background:var(--white); border-radius:2px; overflow:hidden; border-bottom:3px solid var(--off); }
    .sidebar-card-head { padding:20px 24px; background:var(--navy); }
    .sidebar-card-head h4 { font-size:16px; font-weight:600; color:var(--white); }
    .sidebar-card-body { padding:20px 24px; }

    .related-item { display:flex; gap:14px; align-items:flex-start; padding:14px 0; border-bottom:1px solid var(--off); cursor:pointer; transition:var(--trans); }
    .related-item:last-child { border-bottom:none; padding-bottom:0; }
    .related-item:hover .related-title { color:var(--gold); }
    .related-thumb { width:56px; height:56px; border-radius:2px; overflow:hidden; background:var(--navy); flex-shrink:0; }
    .related-thumb img { width:100%; height:100%; object-fit:cover; }
    .related-thumb-ph { width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:var(--off); }
    .related-thumb-ph i { font-size:18px; color:var(--gold); opacity:.5; }
    .related-title { font-family:"Cormorant Garamond",serif; font-size:15px; font-weight:600; color:var(--navy); line-height:1.3; margin-bottom:4px; transition:var(--trans); }
    .related-date  { font-size:11px; color:var(--mid); }

    /* back button */
    .back-link { display:inline-flex; align-items:center; gap:8px; font-size:13px; font-weight:500; color:var(--mid); text-decoration:none; letter-spacing:.5px; transition:var(--trans); margin-bottom:32px; text-transform:uppercase; }
    .back-link:hover { color:var(--gold); }
    .back-link i { font-size:11px; }

    /* ══════════════════════════════════════════════
       NEWSLETTER — exact copy from index
    ══════════════════════════════════════════════ */
    .newsletter { background:var(--gold); }
    .newsletter-inner { display:flex; align-items:center; justify-content:space-between; gap:40px; flex-wrap:wrap; padding:72px 0; }
    .newsletter h2 { font-size:36px; font-weight:400; color:var(--dark); max-width:500px; }
    .newsletter p  { font-size:15px; color:rgba(7,18,31,.65); margin-top:8px; }
    .newsletter-form { display:flex; gap:12px; }
    .newsletter-form input { padding:14px 20px; background:rgba(7,18,31,.1); border:1.5px solid rgba(7,18,31,.2); border-radius:var(--radius); font-size:14px; color:var(--dark); font-family:"DM Sans",sans-serif; width:280px; outline:none; }
    .newsletter-form input::placeholder { color:rgba(7,18,31,.45); }
    .newsletter-form input:focus { border-color:var(--dark); }
    .btn-dark { background:var(--dark); color:var(--white); }
    .btn-dark:hover { background:var(--navy); transform:translateY(-2px); }

    /* ══════════════════════════════════════════════
       FOOTER — exact copy from index
    ══════════════════════════════════════════════ */
    footer { background:var(--dark); color:rgba(255,255,255,.5); padding:60px 0 32px; }
    .footer-grid { display:grid; grid-template-columns:2fr 1fr 1fr 1fr; gap:48px; margin-bottom:48px; }
    .footer-brand p { font-size:13px; line-height:1.75; margin-top:16px; max-width:260px; }
    .footer-col h4 { font-family:"DM Sans",sans-serif; font-size:12px; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:var(--gold); margin-bottom:20px; }
    .footer-col ul { list-style:none; }
    .footer-col li { margin-bottom:10px; }
    .footer-col a { text-decoration:none; font-size:13px; color:rgba(255,255,255,.45); transition:var(--trans); }
    .footer-col a:hover { color:var(--gold); }
    .footer-bottom { border-top:1px solid rgba(255,255,255,.07); padding-top:28px; display:flex; justify-content:space-between; align-items:center; font-size:12px; }
    .footer-brand .nav-logo-img { height:38px; filter:drop-shadow(0 1px 3px rgba(0,0,0,.4)); }

    /* REVEAL */
    .reveal { opacity:0; transform:translateY(28px); transition:opacity .7s ease, transform .7s ease; }
    .reveal.visible { opacity:1; transform:translateY(0); }

    /* ══════════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════════ */
    @media (max-width:1024px) {
      .blog-grid   { grid-template-columns:1fr 1fr; }
      .footer-grid { grid-template-columns:1fr 1fr; }
      .single-layout { grid-template-columns:1fr; }
      .blog-sidebar { position:static; }
    }
    @media (max-width:768px) {
      .nav-links { display:none; }
      .hamburger { display:flex; }
      .blog-grid { grid-template-columns:1fr; }
      .footer-grid { grid-template-columns:1fr; }
      .footer-bottom { flex-direction:column; gap:8px; text-align:center; }
      .newsletter-inner { flex-direction:column; }
      .newsletter-form { flex-direction:column; }
      .newsletter-form input { width:100%; }
      .blog-article-body { padding:28px 20px; }
      .blog-article-img { height:260px; }
      nav { padding:0 20px; }
      .container { padding:0 20px; }
      .blog-article-meta { gap:16px; }
      .blogs-header { flex-direction:column; align-items:flex-start; }
    }
  </style>
</head>
<body>

<!-- ══ NAV ════════════════════════════════════════ -->
<nav id="navbar">
  <a href="index.php" class="nav-logo">
    <img src="images/logo.png" alt="RASA Logo" class="nav-logo-img" />
    <div class="nav-logo-text"><span>RASA Edu</span><span>Academic Support</span></div>
  </a>
  <div class="nav-links">
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="why_rasa.php">Why RASA</a>
    <a href="services.php">Services</a>
    <a href="announcements.php">Announcements</a>
    <a href="blogs.php" class="active">Blogs</a>
    <a href="get_consultation.php" class="btn btn-primary nav-cta">Get Consultation</a>
  </div>
  <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- ══ MOBILE MENU ═══════════════════════════════ -->
<div class="mobile-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Navigation">
  <button class="mobile-close" id="mobileClose" aria-label="Close menu">&#215;</button>
  <a href="index.php"   class="mobile-link">Home</a>
  <a href="about.php"   class="mobile-link">About Us</a>
  <a href="why_rasa.php"class="mobile-link">Why RASA</a>
  <a href="services.php"class="mobile-link">Services</a>
  <a href="announcements.php"class="mobile-link">Announcements</a>
  <a href="blogs.php"    class="mobile-link active">Blogs</a>
  <a href="get_consultation.php"class="btn btn-primary mobile-link">Get Consultation</a>
</div>

<!-- ══ HERO BANNER ═══════════════════════════════ -->
<div class="blog-hero">
  <div class="hero-bg"></div>
  <div class="hero-grid"></div>
  <div class="blog-hero-content container">
    <div class="breadcrumb">
      <a href="index.php">Home</a>
      <span>/</span>
      <?php if ($action === 'view' && !empty($blog)): ?>
        <a href="blogs.php">Blogs</a>
        <span>/</span>
        <span><?= htmlspecialchars(mb_strimwidth($blog['title'], 0, 40, '…')) ?></span>
      <?php else: ?>
        <span>Blogs</span>
      <?php endif; ?>
    </div>

    <?php if ($action === 'view' && !empty($blog)): ?>
      <div class="section-label" style="color:var(--gold)">Research Insights</div>
      <h1><?= htmlspecialchars($blog['title']) ?></h1>
    <?php else: ?>
      <div class="section-label" style="color:var(--gold)">Knowledge Hub</div>
      <h1>Research <em>Insights</em> &amp; Updates</h1>
      <p>Scholarly articles, academic news, and expert guidance from the RASA team.</p>
    <?php endif; ?>
  </div>
</div>

<!-- ══ MAIN CONTENT ══════════════════════════════ -->
<main>

<?php if ($action === 'view' && !empty($blog)): ?>
<!-- ─── SINGLE BLOG ─────────────────────────── -->
<section class="single-section">
  <div class="container">

    <a href="blogs.php" class="back-link">
      <i class="fas fa-arrow-left"></i> Back to All Blogs
    </a>

    <div class="single-layout">
      <!-- Article -->
      <article class="blog-article reveal">

        <!-- Featured image -->
        <div class="blog-article-img">
          <?php if (!empty($blog['featured_image'])): ?>
            <img src="uploads/<?= htmlspecialchars($blog['featured_image']) ?>" alt="<?= htmlspecialchars($blog['title']) ?>">
          <?php else: ?>
            <div class="blog-article-img-placeholder"><i class="fas fa-feather-alt"></i></div>
          <?php endif; ?>
        </div>

        <div class="blog-article-body">
          <h1 class="blog-article-title"><?= htmlspecialchars($blog['title']) ?></h1>

          <div class="blog-article-meta">
            <div class="art-meta-item">
              <i class="fas fa-calendar-alt"></i>
              <?= fmtDate($blog['published_at'] ?? $blog['created_at']) ?>
            </div>
            <div class="art-meta-item">
              <i class="fas fa-clock"></i>
              <?= readTime($blog['content']) ?>
            </div>
            <div class="art-meta-item">
              <i class="fas fa-eye"></i>
              <?= number_format($blog['view_count']) ?> views
            </div>
          </div>

          <div class="blog-article-content">
            <?= $blog['content'] ?>
          </div>
        </div>
      </article>

      <!-- Sidebar -->
      <aside class="blog-sidebar reveal" style="animation-delay:.15s">
        <?php
          /* Related / recent posts */
          try {
            $pdo2  = getDatabaseConnection();
            $stmt2 = $pdo2->prepare("SELECT title,slug,featured_image,published_at FROM blogs WHERE status='published' AND slug != ? ORDER BY published_at DESC LIMIT 5");
            $stmt2->execute([$blog_slug]);
            $related = $stmt2->fetchAll(PDO::FETCH_ASSOC);
          } catch(Exception $e){ $related=[]; }
        ?>
        <?php if (!empty($related)): ?>
        <div class="sidebar-card">
          <div class="sidebar-card-head"><h4>Recent Articles</h4></div>
          <div class="sidebar-card-body">
            <?php foreach($related as $r): ?>
            <div class="related-item" onclick="location.href='blogs.php?action=view&slug=<?= urlencode($r['slug']) ?>'">
              <div class="related-thumb">
                <?php if (!empty($r['featured_image'])): ?>
                  <img src="uploads/<?= htmlspecialchars($r['featured_image']) ?>" alt="">
                <?php else: ?>
                  <div class="related-thumb-ph"><i class="fas fa-feather-alt"></i></div>
                <?php endif; ?>
              </div>
              <div>
                <div class="related-title"><?= htmlspecialchars($r['title']) ?></div>
                <div class="related-date"><?= fmtDate($r['published_at'] ?? $r['created_at']) ?></div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- CTA card -->
        <div class="sidebar-card" style="border-bottom-color:var(--gold)">
          <div class="sidebar-card-head" style="background:var(--gold)">
            <h4 style="color:var(--dark)">Need Academic Support?</h4>
          </div>
          <div class="sidebar-card-body" style="text-align:center; padding:28px 24px;">
            <p style="font-size:14px; color:var(--mid); line-height:1.6; margin-bottom:20px;">
              Get expert guidance on your research, thesis, or Scopus-indexed publication.
            </p>
            <a href="get_consultation.php" class="btn btn-primary" style="width:100%; justify-content:center; font-size:13px; padding:13px 20px;">
              Free Consultation
            </a>
            <div style="margin-top:16px; font-size:13px; color:var(--mid);">
              <i class="fas fa-phone" style="color:var(--gold); margin-right:6px;"></i>
              <a href="tel:+918121184095" style="color:var(--mid); text-decoration:none;">+91 8121184095</a>
            </div>
          </div>
        </div>
      </aside>
    </div>

  </div>
</section>

<?php else: ?>
<!-- ─── BLOG LIST ──────────────────────────── -->
<section class="blogs-section">
  <div class="container">

    <div class="blogs-header reveal">
      <div>
        <div class="section-label">Latest Articles</div>
        <h2>Research <em>Insights</em> &amp; Academic Updates</h2>
      </div>
      <?php if (!empty($total)): ?>
        <span class="blogs-count"><?= $total ?> article<?= $total != 1 ? 's' : '' ?> published</span>
      <?php endif; ?>
    </div>

    <?php if (empty($blogs)): ?>
      <div class="no-blogs reveal">
        <i class="fas fa-feather-alt"></i>
        <h3>No Articles Yet</h3>
        <p>Check back soon — we're working on fresh research insights for you.</p>
        <a href="index.html" class="btn btn-outline">Back to Home</a>
      </div>

    <?php else: ?>
      <div class="blog-grid reveal">
        <?php foreach($blogs as $b): ?>
        <article class="blog-card" onclick="location.href='blogs.php?action=view&slug=<?= urlencode($b['slug']) ?>'">

          <!-- Image -->
          <div class="blog-card-img">
            <?php if (!empty($b['featured_image'])): ?>
              <img src="uploads/<?= htmlspecialchars($b['featured_image']) ?>" alt="<?= htmlspecialchars($b['title']) ?>">
            <?php else: ?>
              <div class="blog-card-img-placeholder"><i class="fas fa-feather-alt"></i></div>
            <?php endif; ?>
          </div>

          <!-- Body -->
          <div class="blog-card-body">
            <span class="blog-tag">Research Insights</span>
            <h3 class="blog-card-title"><?= htmlspecialchars($b['title']) ?></h3>
            <?php if (!empty($b['excerpt'])): ?>
              <p class="blog-card-excerpt"><?= htmlspecialchars($b['excerpt']) ?></p>
            <?php endif; ?>

            <!-- Footer -->
            <div class="blog-card-foot">
              <div style="display:flex; gap:16px;">
                <div class="blog-meta-item">
                  <i class="fas fa-calendar-alt"></i>
                  <?= fmtDate($b['published_at'] ?? $b['created_at']) ?>
                </div>
                <div class="blog-meta-item">
                  <i class="fas fa-eye"></i>
                  <?= number_format($b['view_count']) ?>
                </div>
              </div>
              <span class="blog-read-more">
                Read <i class="fas fa-arrow-right"></i>
              </span>
            </div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>

      <!-- PAGINATION -->
      <?php if (!empty($total_pages) && $total_pages > 1): ?>
      <div class="pagination reveal">
        <?php if ($page > 1): ?>
          <a href="?page=<?= $page-1 ?>" class="pg-arrow"><i class="fas fa-chevron-left"></i></a>
        <?php endif; ?>

        <?php for($i=1; $i<=$total_pages; $i++): ?>
          <?php if($i == $page): ?>
            <span class="active"><?= $i ?></span>
          <?php else: ?>
            <a href="?page=<?= $i ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $total_pages): ?>
          <a href="?page=<?= $page+1 ?>" class="pg-arrow"><i class="fas fa-chevron-right"></i></a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

</main>

<!-- ══ NEWSLETTER ════════════════════════════════ -->
<section class="newsletter">
  <div class="container">
    <div class="newsletter-inner">
      <div>
        <h2>Stay Updated With RASA Insights</h2>
        <p>Subscribe for the latest academic workshops, UGC NET tips, and publication insights.</p>
      </div>
      <div class="newsletter-form">
        <input type="email" placeholder="Enter your email address" id="newsletterEmail" />
        <button class="btn btn-dark" onclick="subscribeNewsletter()">Subscribe</button>
      </div>
    </div>
  </div>
</section>

<!-- ══ FOOTER ════════════════════════════════════ -->
<?php require_once 'footer.php'; ?>

<script>
  /* ── NAV SCROLL ── */
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  });

  /* ── HAMBURGER ── */
  const hamburger  = document.getElementById('hamburger');
  const mobileMenu = document.getElementById('mobileMenu');
  const mobileClose= document.getElementById('mobileClose');
  let menuOpen = false;

  function openMenu()  { menuOpen=true;  mobileMenu.classList.add('is-open');    hamburger.classList.add('is-open');    hamburger.setAttribute('aria-expanded','true');  document.body.style.overflow='hidden'; }
  function closeMenu() { menuOpen=false; mobileMenu.classList.remove('is-open'); hamburger.classList.remove('is-open'); hamburger.setAttribute('aria-expanded','false'); document.body.style.overflow=''; }

  hamburger.addEventListener('click', () => menuOpen ? closeMenu() : openMenu());
  mobileClose.addEventListener('click', closeMenu);
  document.querySelectorAll('.mobile-link').forEach(l => l.addEventListener('click', () => setTimeout(closeMenu,60)));
  mobileMenu.addEventListener('click', e => { if(e.target===mobileMenu) closeMenu(); });
  document.addEventListener('keydown', e => { if(e.key==='Escape'&&menuOpen) closeMenu(); });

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
  const ro = new IntersectionObserver(entries => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 80);
        ro.unobserve(e.target);
      }
    });
  }, { threshold: 0.08 });
  reveals.forEach(el => ro.observe(el));
</script>
</body>
</html>