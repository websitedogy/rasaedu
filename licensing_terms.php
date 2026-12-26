<?php $active_policy = 'licensing'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Licensing & Terms | RASA Edu</title>
  <meta name="description" content="Licensing and Open Access terms for Refined-Research & Analytical Support Associates Private Limited." />
  <link rel="icon" type="image/png" href="images/logo.png" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="css/policy-pages.css" />
</head>
<body>
  <nav class="policy-site-nav">
    <a href="index.php" class="nav-logo">
      <img src="images/logo.png" alt="RASA Edu Logo" />
      <div class="nav-logo-text">
        <span>RASA EDU</span>
        <span>Academic Support</span>
      </div>
    </a>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="about.php">About</a>
      <a href="services.php">Services</a>
      <a href="get_consultation.php">Consultation</a>
    </div>
  </nav>

  <header class="policy-doc-header">
    <div class="container">
      <div class="policy-breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <span>Legal &amp; Policies</span>
        <span>/</span>
        <span>Licensing &amp; Terms</span>
      </div>
      <div class="policy-doc-badge">
        <i class="fas fa-shield-alt" aria-hidden="true"></i>
        Official Legal Document
      </div>
      <h1>Licensing &amp; Terms</h1>
      <p class="subtitle">
        Open Access licensing principles and Creative Commons terms governing
        the publication and redistribution of RASA scholarly works.
      </p>
    </div>
  </header>

  <?php require_once 'includes/policy_nav.php'; ?>

  <main class="policy-wrap">
    <div class="container">
      <article class="policy-document">
        <header class="policy-document-header">
          <h2>Open Access Licensing and Principles</h2>
          <p class="doc-org">
            Refined-Research &amp; Analytical Support Associates Private Limited<br />
            www.rasaedu.org &nbsp;|&nbsp; www.bjiks.org
          </p>
          <div class="policy-meta">
            <div class="policy-meta-item">
              <label>Document Type</label>
              <span>Licensing &amp; Terms</span>
            </div>
            <div class="policy-meta-item">
              <label>License Framework</label>
              <span>CC BY 4.0 International</span>
            </div>
            <div class="policy-meta-item">
              <label>Effective Date</label>
              <span><?php echo date('F j, Y'); ?></span>
            </div>
          </div>
        </header>

        <div class="policy-body">
          <section class="policy-section">
            <h3><span class="policy-section-num">1</span> Open Access Statement</h3>
            <p>
              Refined-Research &amp; Analytical Support Associates Private Limited is committed to the immediate,
              free, and unrestricted global dissemination of scholarly knowledge.
            </p>
            <ul>
              <li>
                All articles published by Refined-Research &amp; Analytical Support Associates Private including
                Bharat Journal of Integrated Knowledge Systems and associated open-access edited volumes are
                accessible online immediately upon publication.
              </li>
              <li>
                There are no registration walls, paywalls, or embargo periods for readers or institutional subscribers.
              </li>
            </ul>
          </section>

          <section class="policy-section">
            <h3><span class="policy-section-num">2</span> Creative Commons Attribution 4.0 International License (CC BY 4.0)</h3>
            <p>
              To facilitate maximum reuse, adaptation, and citation while safeguarding the credit due to original
              authors, all our open-access literature is published under the Creative Commons Attribution 4.0
              International License (CC BY 4.0).
            </p>
            <p>Under the provisions of the CC BY 4.0 License, anyone is permitted to:</p>
            <ul>
              <li>
                <strong>Share:</strong> Copy, distribute, and redistribute the material in any medium, format,
                or channel.
              </li>
              <li>
                <strong>Adapt:</strong> Remix, transform, translate, and build upon the material for any purpose,
                including commercial applications.
              </li>
            </ul>
          </section>

          <section class="policy-section">
            <h3><span class="policy-section-num">3</span> Terms of Implementation</h3>
            <p>
              The public, educational institutions, and commercial entities utilizing or redistributing our
              open-access works must strictly adhere to the following conditions:
            </p>
            <ul>
              <li>
                <strong>Attribution:</strong> You must provide appropriate credit, include a clear link to the
                original publication URL, cite the original author(s), and indicate explicitly if any changes
                or adaptations were made to the text or data.
              </li>
              <li>
                <strong>No Additional Restrictions:</strong> You may not apply legal terms or technological
                parameters (such as Digital Rights Management or proprietary paywalls) that legally or digitally
                restrict others from doing anything this license permits.
              </li>
            </ul>
          </section>
        </div>

        <footer class="policy-doc-footer">
          <span class="legal-name">Refined-Research &amp; Analytical Support Associates Pvt. Ltd.</span>
          <span>&copy; <?php echo date('Y'); ?> All rights reserved.</span>
        </footer>
      </article>
    </div>
  </main>

  <?php require_once 'footer.php'; ?>
</body>
</html>
