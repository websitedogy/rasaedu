<?php
/**
 * RASA Navigation Bar Component
 */
?>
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
    <a href="announcements.php">Announcements</a>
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
  <a href="announcements.php"    class="mobile-link">Announcements</a>
  <a href="blogs.php"            class="mobile-link">Blogs</a>
  <a href="our_journals.php"  class=" btn btn-primary mobile-link">Ebooks and Journals</a>
  <a href="get_consultation.php" class="btn btn-primary mobile-link">Get Consultation</a>
</div>

<style>
/* NAVBAR STYLES */
nav { 
  position: fixed; 
  top: 0; 
  left: 0; 
  right: 0; 
  z-index: 1000; 
  padding: 0 40px; 
  display: flex; 
  align-items: center; 
  justify-content: space-between; 
  height: 72px; 
  background: #F5F5DC; 
  backdrop-filter: blur(16px); 
  border-bottom: 1px solid rgba(200,152,42,.3); 
  transition: var(--trans); 
}
nav.scrolled { 
  height: 60px; 
  background: #F5F5DC; 
}
.nav-logo { 
  display: flex; 
  align-items: center; 
  gap: 12px; 
  text-decoration: none; 
}
.nav-logo-img {
  height: 48px;
  width: auto;
  object-fit: contain;
  border-radius: 2px;
  filter: drop-shadow(0 1px 4px rgba(0,0,0,.35));
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.nav-logo-text { 
  display: flex; 
  flex-direction: column; 
}
.nav-logo-text span:first-child { 
  font-family: "Cormorant Garamond", serif; 
  font-size: 30px; 
  font-weight: 700; 
  color: var(--navy); 
  line-height: 1; 
}
.nav-logo-text span:last-child { 
  font-size: 16px; 
  font-weight: 400; 
  letter-spacing: 2px; 
  color: var(--gold); 
  text-transform: uppercase; 
}
.nav-links { 
  display: flex; 
  align-items: center; 
  gap: 32px; 
}
.nav-links a { 
  text-decoration: none; 
  font-size: 13px; 
  font-weight: 500; 
  color: var(--navy); 
  letter-spacing: .5px; 
  transition: var(--trans); 
  position: relative; 
}
.nav-links a::after { 
  content: ""; 
  position: absolute; 
  bottom: -4px; 
  left: 0; 
  right: 0; 
  height: 1px; 
  background: var(--gold); 
  transform: scaleX(0); 
  transition: var(--trans); 
  transform-origin: left; 
}
.nav-links a:hover { 
  color: var(--gold); 
}
.nav-links a:hover::after { 
  transform: scaleX(1); 
}
.nav-cta { 
  margin-left: 8px; 
  padding: 10px 22px; 
  font-size: 13px; 
}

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
.hamburger.is-open span:nth-child(1) { 
  transform: translateY(7px) rotate(45deg); 
}
.hamburger.is-open span:nth-child(2) { 
  opacity: 0; 
  transform: scaleX(0); 
}
.hamburger.is-open span:nth-child(3) { 
  transform: translateY(-7px) rotate(-45deg); 
}

/* Mobile Menu */
.mobile-menu {
  display: none;
  position: fixed;
  top: 0;
  right: -100%;
  width: 320px;
  height: 100vh;
  background: var(--navy);
  z-index: 1100;
  padding: 40px 24px;
  transition: right 0.3s ease;
  overflow-y: auto;
}
.mobile-menu.open {
  right: 0;
}
.mobile-close {
  position: absolute;
  top: 20px;
  right: 20px;
  background: none;
  border: none;
  color: var(--white);
  font-size: 32px;
  cursor: pointer;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: var(--trans);
}
.mobile-close:hover {
  background: rgba(255,255,255,0.1);
}
.mobile-link {
  display: block;
  padding: 16px 0;
  color: var(--white);
  text-decoration: none;
  font-size: 16px;
  font-weight: 500;
  border-bottom: 1px solid rgba(255,255,255,0.1);
  transition: var(--trans);
}
.mobile-link:hover {
  color: var(--gold);
  padding-left: 8px;
}
.mobile-link.btn {
  margin-top: 20px;
  text-align: center;
}

/* Responsive */
@media (max-width: 768px) {
  nav {
    padding: 0 20px;
  }
  .nav-links {
    display: none;
  }
  .hamburger {
    display: flex;
  }
  .mobile-menu {
    display: block;
  }
  .nav-logo-text span:first-child {
    font-size: 24px;
  }
  .nav-logo-text span:last-child {
    font-size: 14px;
  }
}
</style>

<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
  const navbar = document.getElementById('navbar');
  if (window.scrollY > 50) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});

// Mobile menu toggle
const hamburger = document.getElementById('hamburger');
const mobileMenu = document.getElementById('mobileMenu');
const mobileClose = document.getElementById('mobileClose');

hamburger.addEventListener('click', function() {
  mobileMenu.classList.add('open');
  hamburger.classList.add('is-open');
  hamburger.setAttribute('aria-expanded', 'true');
});

mobileClose.addEventListener('click', function() {
  mobileMenu.classList.remove('open');
  hamburger.classList.remove('is-open');
  hamburger.setAttribute('aria-expanded', 'false');
});

// Close mobile menu when clicking outside
document.addEventListener('click', function(e) {
  if (!mobileMenu.contains(e.target) && !hamburger.contains(e.target)) {
    mobileMenu.classList.remove('open');
    hamburger.classList.remove('is-open');
    hamburger.setAttribute('aria-expanded', 'false');
  }
});

// Close mobile menu when clicking on a link
const mobileLinks = document.querySelectorAll('.mobile-link');
mobileLinks.forEach(link => {
  link.addEventListener('click', function() {
    mobileMenu.classList.remove('open');
    hamburger.classList.remove('is-open');
    hamburger.setAttribute('aria-expanded', 'false');
  });
});
</script>
