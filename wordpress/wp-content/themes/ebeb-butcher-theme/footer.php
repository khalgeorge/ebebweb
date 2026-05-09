<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <h3 class="footer-title">EBEB Butcher Training Centre</h3>
      <p class="small">Elite practical butcher training for retail, hospitality, and industrial meat processing careers.</p>
      <p class="small">Industry-standard practical workshops, certification pathways, and job-readiness development.</p>
      <a class="btn btn-outline" href="<?php echo esc_url(home_url('/admissions')); ?>">Start Application</a>
    </div>

    <div>
      <h4 class="footer-title">Quick Links</h4>
      <ul class="footer-links">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
        <li><a href="<?php echo esc_url(home_url('/about')); ?>">About</a></li>
        <li><a href="<?php echo esc_url(home_url('/programs')); ?>">Programs</a></li>
        <li><a href="<?php echo esc_url(home_url('/admissions')); ?>">Admissions</a></li>
        <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
      </ul>
    </div>

    <div>
      <h4 class="footer-title">Programs</h4>
      <ul class="footer-links">
        <li><a href="<?php echo esc_url(home_url('/program-details')); ?>">Foundation Butchery Skills</a></li>
        <li><a href="<?php echo esc_url(home_url('/program-details')); ?>">Retail & Display Butchery</a></li>
        <li><a href="<?php echo esc_url(home_url('/program-details')); ?>">Whole Carcass Breakdown</a></li>
        <li><a href="<?php echo esc_url(home_url('/program-details')); ?>">Industrial Meat Processing</a></li>
      </ul>
    </div>

    <div>
      <h4 class="footer-title">Contact & Newsletter</h4>
      <p class="small">Email: <?php echo esc_html( ebeb_option( 'ebeb_footer_email', 'admissions@ebebbutchertraining.com' ) ); ?></p>
      <p class="small">Phone: <?php echo esc_html( ebeb_option( 'ebeb_footer_phone', '+234 800 000 0000' ) ); ?></p>
      <p class="small">Office Hours: <?php echo esc_html( ebeb_option( 'ebeb_footer_hours', 'Mon - Fri, 8:00 AM - 5:00 PM' ) ); ?></p>
      <a class="btn btn-ghost" href="<?php echo esc_url( home_url( ebeb_option( 'ebeb_footer_whatsapp_url', '/contact' ) ) ); ?>"><?php echo esc_html( ebeb_option( 'ebeb_footer_whatsapp_text', 'WhatsApp Quick Inquiry' ) ); ?></a>
    </div>
  </div>

  <div class="container footer-bottom">
    <span>© <?php echo esc_html(date('Y')); ?> EBEB Butcher Training Centre. All rights reserved.</span>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
