<?php
/**
 * footer.php — RASA Edu
 * Reusable footer component for all pages.
 *
 * USAGE: Add this line at the bottom of any page (before </body>):
 *   <?php require_once 'footer.php'; ?>
 *
 * DEPENDENCIES:
 *   - Font Awesome 6.4.0 must be loaded in the <head>
 *   - CSS variables (--gold, --navy, --dark, --off, --mid, --white, --cream, --trans)
 *     must be declared in :root on the page that includes this file.
 */
?>

<!-- ─────────────────────────────────────────────
     FOOTER STYLES
     Scoped to footer & .whatsapp-float so they
     won't conflict with page-level styles.
───────────────────────────────────────────────── -->
<style>
  /* ── FOOTER ── */
  footer {
    background: var(--dark);
    color: rgba(255, 255, 255, 0.5);
    padding: 60px 0 32px;
  }

  .footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr 1fr 1fr; /* Added Policies + Google badge columns */
    gap: 48px;
    margin-bottom: 48px;
  }

  .footer-brand p {
    font-size: 13px;
    line-height: 1.75;
    margin-top: 16px;
    max-width: 260px;
  }

  .footer-col h4 {
    font-family: "DM Sans", sans-serif;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 20px;
  }

  .footer-col ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .footer-col li {
    margin-bottom: 10px;
  }

  .footer-col a {
    text-decoration: none;
    font-size: 13px;
    color: rgba(255, 255, 255, 0.45);
    transition: var(--trans);
  }

  .footer-col a:hover {
    color: var(--gold);
  }

  .footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.07);
    padding-top: 28px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 12px;
  }

  /* ── Social Icons ── */
  .social-icons {
    display: flex;
    gap: 12px;
    margin-top: 16px;
  }

  .social-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(200, 152, 42, 0.15);
    border: 1px solid rgba(200, 152, 42, 0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: var(--trans);
    font-size: 16px;
    color: var(--white);
  }

  .social-icon:hover {
    background: var(--gold);
    transform: translateY(-2px);
  }

  /* ── Footer Logo ── */
  .footer-nav-logo-img {
    height: 10vh;
    width: auto;
    object-fit: contain;
    margin-left: 35px;
    border-radius: 2px;
    filter: drop-shadow(0 1px 4px rgba(0, 0, 0, 0.35));
    transition: opacity 0.3s ease, transform 0.3s ease;
    display: block;
  }

  .footer-nav-logo-img:hover {
    opacity: 0.88;
    transform: scale(1.04);
  }

  /* ── Google Badge Column ── */
  .footer-google-badge {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: flex-start;
  }

  .footer-google-badge h4 {
    font-family: "DM Sans", sans-serif;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 20px;
  }

  .google-badge-link {
    display: inline-block;
    transition: transform 0.3s ease, opacity 0.3s ease;
  }

  .google-badge-link:hover {
    transform: scale(1.05);
    opacity: 0.9;
  }

  .google-badge-img {
    width: 150px;
    height: auto;
    border-radius: 8px;
    display: block;
  }

  /* ── RESPONSIVE ── */
  @media (max-width: 1200px) {
    .footer-grid {
      grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
    }

    .footer-google-badge {
      grid-column: 1 / -1;
      flex-direction: row;
      align-items: center;
      gap: 20px;
    }

    .footer-google-badge h4 {
      margin-bottom: 0;
    }
  }

  @media (max-width: 1024px) {
    .footer-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 768px) {
    .footer-grid {
      grid-template-columns: 1fr;
    }

    .footer-bottom {
      flex-direction: column;
      gap: 8px;
      text-align: center;
    }

    .footer-nav-logo-img {
      margin-left: 0;
    }

    .footer-google-badge {
      flex-direction: column;
      align-items: flex-start;
    }

    .footer-google-badge h4 {
      margin-bottom: 20px;
    }
  }

  /* ── WhatsApp Floating Button ── */
  .whatsapp-float {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    background: #25D366;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    text-decoration: none;
    box-shadow: 0 4px 20px rgba(37, 211, 102, 0.3);
    transition: all 0.3s ease;
    z-index: 1000;
  }

  .whatsapp-float:hover {
    background: #128C7E;
    transform: scale(1.1);
    box-shadow: 0 6px 25px rgba(37, 211, 102, 0.4);
  }

  .whatsapp-float i {
    margin: 0;
  }

  @media (max-width: 768px) {
    .whatsapp-float {
      bottom: 16px;
      right: 16px;
      width: 50px;
      height: 50px;
      font-size: 20px;
    }
  }
</style>

<!-- ─────────────────────────────────────────────
     FOOTER HTML
───────────────────────────────────────────────── -->
<footer>
  <div class="container">
    <div class="footer-grid">

      <!-- Brand Column -->
      <div class="footer-brand">
        <a href="index.php" class="nav-logo">
          <img
            src="images/logo.png"
            alt="RASA Edu Logo"
            class="footer-nav-logo-img"
          />
        </a>
        <p>
          Research &amp; Analytical Support Associates —
          empowering scholars, faculty, and institutions through
          specialized, high-quality academic consultancy in the
          Social Sciences.
        </p>
      </div>

      <!-- Services Column -->
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="services.html#preliminary">Preliminary Research</a></li>
          <li><a href="services.html#data-analysis">Data Analysis (SPSS)</a></li>
          <li><a href="services.html#thesis">Thesis Support</a></li>
          <li><a href="services.html#publication">Publication Services</a></li>
          <li><a href="services.html#reports">Institutional Reports</a></li>
        </ul>
      </div>

      <!-- Company Column -->
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="about.html">About RASA</a></li>
          <li><a href="why_rasa.html">Why Choose Us</a></li>
          <li><a href="index.php#serve">Who We Serve</a></li>
          <li><a href="index.php#testimonials">Testimonials</a></li>
          <li><a href="index.php#faq">FAQ</a></li>
        </ul>
      </div>

      <!-- Contact Column -->
      <div class="footer-col">
        <h4>Contact</h4>
        <ul>
          <li><a href="tel:+918121184095">+91 8121184095</a></li>
          <li><a href="index.php#contact">Get a Quote</a></li>
          <li><a href="get_consultation.html">Free Consultation</a></li>
          <li>
            <a href="https://www.linkedin.com/company/rasaedu" target="_blank" rel="noopener noreferrer">
              LinkedIn
            </a>
          </li>
          <li>
            <a href="https://wa.me/918121184095" target="_blank" rel="noopener noreferrer">
              WhatsApp Us
            </a>
          </li>
        </ul>

        <!-- Social Icons -->
        <div class="social-icons">
          <a href="https://twitter.com/rasaacademic"
             target="_blank" rel="noopener noreferrer"
             class="social-icon" title="Twitter">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="https://www.linkedin.com/company/rasaedu"
             target="_blank" rel="noopener noreferrer"
             class="social-icon" title="LinkedIn">
            <i class="fab fa-linkedin-in"></i>
          </a>
          <a href="https://www.instagram.com/rasaacademic"
             target="_blank" rel="noopener noreferrer"
             class="social-icon" title="Instagram">
            <i class="fab fa-instagram"></i>
          </a>
          <a href="https://wa.me/918121184095"
             target="_blank" rel="noopener noreferrer"
             class="social-icon" title="WhatsApp">
            <i class="fab fa-whatsapp"></i>
          </a>
        </div>
      </div>

      <!-- Policies Column -->
      <div class="footer-col">
        <h4>Policies</h4>
        <ul>
          <li><a href="terms_and_conditions.php">Terms and Conditions</a></li>
          <li><a href="licensing_terms.php">Licensing &amp; Terms</a></li>
          <li><a href="copyright_policy.php">Copyright Policy</a></li>
        </ul>
      </div>

      <!-- ★ NEW: Google Badge Column (same row, after Contact) ── -->
      <div class="footer-google-badge">
        <h4>Reviews</h4>
        <a
          href="https://g.page/r/CbTS-UZDfVs5EAI/review"
          target="_blank"
          rel="noopener noreferrer"
          class="google-badge-link"
          title="See our Google Reviews"
        >
          <img
            src="images/google.jpeg"
            alt="Google Reviews — RASA Edu"
            class="google-badge-img"
          />
        </a>
      </div>
      <!-- ── End Google Badge Column ── -->

    </div><!-- /.footer-grid -->

    <div class="footer-bottom">
      <span>
        &copy; <?php echo date('Y'); ?>
        REFINED-RESEARCH &amp; ANALYTICAL SUPPORT ASSOCIATES. Pvt. Ltd.
        All rights reserved.
      </span>
      <span>Led by Dr. Srinivas Katherasala, CEO</span>
    </div>

  </div><!-- /.container -->
</footer>

<!-- Fixed WhatsApp Button -->
<a href="https://wa.me/918121184095"
   target="_blank" rel="noopener noreferrer"
   class="whatsapp-float"
   title="Chat with us on WhatsApp">
  <i class="fab fa-whatsapp"></i>
</a>