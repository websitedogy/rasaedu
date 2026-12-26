<?php
/**
 * RASA Announcements Page
 * Display all announcements with pagination
 */

// Include database configuration
require_once 'config/db.php';

// Pagination logic
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 6; // Show 6 announcements per page
$offset = ($page - 1) * $perPage;

// Fetch announcements with pagination
$announcements = [];
$totalPages = 0;
try {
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
    
    // Get total count for pagination
    $countStmt = $pdo->prepare("SELECT COUNT(*) as total FROM announcements");
    $countStmt->execute();
    $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
    $totalPages = ceil($total / $perPage);
    
    // Fetch announcements for current page
    $stmt = $pdo->prepare("SELECT * FROM announcements ORDER BY created_at DESC LIMIT ? OFFSET ?");
    $stmt->execute([$perPage, $offset]);
    $announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    // Silently handle database errors
    $announcements = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - RASA Academic Support</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --navy: #0d1f3c;
            --dark: #0a1628;       /* ✅ FIX: footer uses background: var(--dark) — was missing */
            --gold: #c8982a;
            --white: #ffffff;
            --cream: #f5f5dc;      /* ✅ FIX: mobile-menu background — was missing */
            --off: #f8f9fa;
            --mid: #6c757d;
            --trans: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "DM Sans", sans-serif;
            line-height: 1.6;
            color: var(--navy);
            background: var(--white);
        }

/* NAV */
    nav { position:fixed; top:0; left:0; right:0; z-index:1000; padding:0 40px; display:flex; align-items:center; justify-content:space-between; height:72px; background: #F5F5DC; backdrop-filter:blur(16px); border-bottom:1px solid rgba(200,152,42,.3); transition:var(--trans); }
    nav.scrolled { height:60px; background: #F5F5DC; }
    .nav-logo { display:flex; align-items:center; gap:12px; text-decoration:none; }
    .nav-logo-emblem { width:42px; height:42px; background:var(--gold); border-radius:2px; display:flex; align-items:center; justify-content:center; font-family:"Cormorant Garamond",serif; font-size:20px; font-weight:700; color:var(--dark); }
    .nav-logo-text { display:flex; flex-direction:column; }
    .nav-logo-text span:first-child { font-family:"Cormorant Garamond",serif; font-size:18px; font-weight:700; color:var(--navy); line-height:1; }
    .nav-logo-text span:last-child { font-size:9px; font-weight:400; letter-spacing:2px; color:var(--gold); text-transform:uppercase; }
    .nav-links { display:flex; align-items:center; gap:32px; }
    .nav-links a { text-decoration:none; font-size:13px; font-weight:500; color:var(--navy); letter-spacing:.5px; transition:var(--trans); position:relative; }
    .nav-links a::after { content:""; position:absolute; bottom:-4px; left:0; right:0; height:1px; background:var(--gold); transform:scaleX(0); transition:var(--trans); transform-origin:left; }
    .nav-links a:hover { color:var(--gold); }
    .nav-links a:hover::after { transform:scaleX(1); }
    .nav-links a.active { color:var(--gold); }
    .nav-links a.active::after { transform:scaleX(1); }
    .nav-cta { margin-left:8px; padding:10px 22px; font-size:13px; }
    .hamburger { display:none; flex-direction:column; justify-content:center; gap:5px; cursor:pointer; background:none; border:none; padding:6px; z-index:1200; position:relative; }
    .hamburger span { display:block; width:24px; height:2px; background:var(--navy); border-radius:2px; transition:transform .35s ease,opacity .35s ease; transform-origin:center; }
    .hamburger.is-open span:nth-child(1) { transform:translateY(7px) rotate(45deg); }
    .hamburger.is-open span:nth-child(2) { opacity:0; transform:scaleX(0); }
    .hamburger.is-open span:nth-child(3) { transform:translateY(-7px) rotate(-45deg); }
    .mobile-menu { display:flex; position:fixed; inset:0; z-index:1100; background: #F5F5DC; flex-direction:column; align-items:center; justify-content:center; gap:32px; visibility:hidden; opacity:0; transform:translateX(100%); transition:visibility 0s linear .35s,opacity .35s ease,transform .35s cubic-bezier(.4,0,.2,1); pointer-events:none; }
    .mobile-menu.is-open { visibility:visible; opacity:1; transform:translateX(0); transition:visibility 0s linear 0s,opacity .35s ease,transform .35s cubic-bezier(.4,0,.2,1); pointer-events:all; }
    .mobile-menu a,.mobile-menu .mobile-close { opacity:0; transform:translateY(14px); transition:opacity .3s ease,transform .3s ease,color .2s ease; }
    .mobile-menu.is-open .mobile-close  { opacity:1;transform:translateY(0);transition-delay:.06s; }
    .mobile-menu.is-open a:nth-child(2) { opacity:1;transform:translateY(0);transition-delay:.11s; }
    .mobile-menu.is-open a:nth-child(3) { opacity:1;transform:translateY(0);transition-delay:.16s; }
    .mobile-menu.is-open a:nth-child(4) { opacity:1;transform:translateY(0);transition-delay:.21s; }
    .mobile-menu.is-open a:nth-child(5) { opacity:1;transform:translateY(0);transition-delay:.26s; }
    .mobile-menu.is-open a:nth-child(6) { opacity:1;transform:translateY(0);transition-delay:.31s; }
    .mobile-menu.is-open a:nth-child(7) { opacity:1;transform:translateY(0);transition-delay:.36s; }
    .mobile-menu.is-open a:nth-child(8) { opacity:1;transform:translateY(0);transition-delay:.41s; }
    .mobile-menu a { font-family:"Cormorant Garamond",serif; font-size:32px; font-weight:400; color:var(--navy); text-decoration:none; }
    .mobile-menu a:hover { color:var(--gold); }
    .mobile-close { position:absolute; top:20px; right:24px; background:none; border:none; font-size:28px; line-height:1; color:var(--navy); cursor:pointer; width:44px; height:44px; display:flex; align-items:center; justify-content:center; border-radius:50%; transition:background .2s ease,color .2s ease,opacity .3s ease,transform .3s ease !important; }
    .mobile-close:hover { background:rgba(200,152,42,.15); color:var(--gold); }

    /* Buttons */
    .btn { padding:12px 24px; border:none; border-radius:50px; font-weight:600; text-decoration:none; display:inline-block; transition:var(--trans); cursor:pointer; font-size:13px; }
    .btn-primary { background:var(--gold); color:var(--white); }
    .btn-primary:hover { background:#b08020; transform:translateY(-2px); box-shadow:0 8px 25px rgba(200,152,42,.3); }

    /* Hamburger — show on mobile */
    @media (max-width: 768px) {
        .nav-links { display: none; }
        .hamburger { display: flex; }
    }

    .nav-logo-img {
        height: 48px;
        width: auto;
        object-fit: contain;
        border-radius: 2px;
        filter: drop-shadow(0 1px 4px rgba(0,0,0,.35));
        transition: opacity 0.3s ease, transform 0.3s ease;
    }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--navy) 0%, #1a3a5c 100%);
            color: var(--white);
            padding: 120px 0 80px;
            margin-top: 80px;
        }

        .page-header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }

        .page-title {
            font-family: "Cormorant Garamond", serif;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .page-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Announcements Section */
        .announcements-section {
            padding: 80px 0;
            background: var(--off);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-label {
            color: var(--gold);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .section-heading {
            font-family: "Cormorant Garamond", serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 1rem;
        }

        .section-description {
            color: var(--mid);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Announcements Grid */
        .announcements-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        @media (max-width: 1024px) {
            .announcements-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 600px) {
            .announcements-grid { grid-template-columns: 1fr; }
            .page-title { font-size: 2rem; }
        }

        .announcement-card {
            background: var(--white);
            border-radius: 8px;
            padding: 1.5rem;
            border-left: 4px solid var(--gold);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: var(--trans);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .announcement-card::before {
            content: "";
            position: absolute;
            top: -20px;
            right: -20px;
            width: 80px;
            height: 80px;
            background: var(--gold);
            opacity: 0.05;
            border-radius: 50%;
        }

        .announcement-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 40px rgba(13, 31, 60, 0.15);
        }

        .announcement-card:hover .announcement-title {
            color: var(--gold);
        }

        .announcement-title {
            font-family: "Cormorant Garamond", serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--navy);
            margin-bottom: 0.5rem;
            line-height: 1.3;
            transition: var(--trans);
        }

        .announcement-meta {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--mid);
            font-size: 0.8rem;
        }

        .announcement-date {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .announcement-date i {
            color: var(--gold);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--mid);
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--gold);
            opacity: 0.3;
            margin-bottom: 2rem;
        }

        .empty-state h3 {
            font-family: "Cormorant Garamond", serif;
            font-size: 2rem;
            color: var(--navy);
            margin-bottom: 1rem;
        }

        .empty-state p {
            max-width: 400px;
            margin: 0 auto;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-top: 3rem;
        }

        .pagination-btn {
            padding: 0.75rem 1rem;
            border: 1px solid #ddd;
            background: var(--white);
            color: var(--navy);
            text-decoration: none;
            border-radius: 8px;
            transition: var(--trans);
            font-weight: 500;
        }

        .pagination-btn:hover {
            background: var(--navy);
            color: var(--white);
            border-color: var(--navy);
        }

        .pagination-btn.active {
            background: var(--gold);
            color: var(--white);
            border-color: var(--gold);
        }

        .pagination-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

    </style>
</head>
<body>
    <!-- NAV -->
    <nav id="navbar">
      <a href="index.php" class="nav-logo">
         <img src="images/logo.png" alt="RASA Logo" class="nav-logo-img" style="border-radius:8px;" /> 
        <div class="nav-logo-text"><span>RASA Edu</span><span>Academic Support</span></div>
      </a>
      <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="why_rasa.php">Why RASA</a>
        <a href="services.php">Services</a>
        <a href="announcements.php" class="active">Announcement</a>
        <a href="get_consultation.php" class="btn btn-primary nav-cta">Get Consultation</a>
      </div>
      <button class="hamburger" id="hamburger"
              aria-label="Toggle navigation menu"
              aria-expanded="false"
              aria-controls="mobileMenu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </nav>

    <!-- MOBILE MENU -->
    <div class="mobile-menu" id="mobileMenu" role="dialog" aria-modal="true" aria-label="Navigation">
      <button class="mobile-close" id="mobileClose" aria-label="Close menu">&#215;</button>
      <a href="index.php"           class="mobile-link">Home</a>
      <a href="about.php"           class="mobile-link">About Us</a>
      <a href="why_rasa.php"        class="mobile-link">Why RASA</a>
      <a href="services.php"        class="mobile-link">Services</a>
      <a href="announcements.php"   class="mobile-link">Announcements</a>
      <a href="services.php"        class="mobile-link">Blogs</a>
      <a href="get_consultation.php" class="btn btn-primary mobile-link">Get Consultation</a>
    </div>

    <!-- Page Header -->
    <section class="page-header">
        <div class="page-header-content">
            <h1 class="page-title">Announcements & Research Alerts</h1>
            <p class="page-subtitle">Stay informed with our latest announcements, research updates, and important notices from the RASA team.</p>
        </div>
    </section>

    <!-- Announcements Section -->
    <section class="announcements-section">
        <div class="container">
            <?php if (!empty($announcements)): ?>
                <div class="announcements-grid">
                    <?php foreach ($announcements as $announcement): ?>
                        <div class="announcement-card" onclick="window.open('uploads/announcements/<?php echo htmlspecialchars($announcement['pdf_path']); ?>', '_blank')">
                            <h3 class="announcement-title"><?php echo htmlspecialchars($announcement['title']); ?></h3>
                            <div class="announcement-meta">
                                <div class="announcement-date">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('F j, Y', strtotime($announcement['created_at'])); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?>" class="pagination-btn">
                                <i class="fas fa-chevron-left"></i> Previous
                            </a>
                        <?php else: ?>
                            <span class="pagination-btn disabled">
                                <i class="fas fa-chevron-left"></i> Previous
                            </span>
                        <?php endif; ?>

                        <?php
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        
                        for ($i = $startPage; $i <= $endPage; $i++):
                        ?>
                            <?php if ($i == $page): ?>
                                <span class="pagination-btn active"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?>" class="pagination-btn"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?php echo $page + 1; ?>" class="pagination-btn">
                                Next <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php else: ?>
                            <span class="pagination-btn disabled">
                                Next <i class="fas fa-chevron-right"></i>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-bullhorn"></i>
                    <h3>No Announcements Yet</h3>
                    <p>Check back soon for the latest announcements and updates from RASA Academic Support.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
    
    <!-- FOOTER -->
    <?php require_once 'footer.php'; ?>

    <script>
        // Mobile Menu Toggle
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileClose = document.getElementById('mobileClose');
        const navbar = document.getElementById('navbar');

        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('is-open');
            mobileMenu.classList.toggle('is-open');
            hamburger.setAttribute('aria-expanded', hamburger.classList.contains('is-open'));
        });

        mobileClose.addEventListener('click', () => {
            hamburger.classList.remove('is-open');
            mobileMenu.classList.remove('is-open');
            hamburger.setAttribute('aria-expanded', 'false');
        });

        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !hamburger.contains(e.target)) {
                hamburger.classList.remove('is-open');
                mobileMenu.classList.remove('is-open');
                hamburger.setAttribute('aria-expanded', 'false');
            }
        });

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
                hamburger.classList.remove('is-open');
                mobileMenu.classList.remove('is-open');
                hamburger.setAttribute('aria-expanded', 'false');
            }
        });
    </script>
</body>
</html>