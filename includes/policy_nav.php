<?php
/**
 * Shared policy cross-navigation bar.
 * Set $active_policy before including: 'terms' | 'licensing' | 'copyright'
 */
$active_policy = $active_policy ?? 'terms';
?>
<nav class="policy-nav-bar" aria-label="Policy navigation">
  <div class="container">
    <a href="terms_and_conditions.php" class="<?php echo $active_policy === 'terms' ? 'active' : ''; ?>">
      <i class="fas fa-file-contract" aria-hidden="true"></i>
      <span>Terms and Conditions</span>
    </a>
    <a href="licensing_terms.php" class="<?php echo $active_policy === 'licensing' ? 'active' : ''; ?>">
      <i class="fas fa-balance-scale" aria-hidden="true"></i>
      <span>Licensing &amp; Terms</span>
    </a>
    <a href="copyright_policy.php" class="<?php echo $active_policy === 'copyright' ? 'active' : ''; ?>">
      <i class="fas fa-copyright" aria-hidden="true"></i>
      <span>Copyright Policy</span>
    </a>
  </div>
</nav>
