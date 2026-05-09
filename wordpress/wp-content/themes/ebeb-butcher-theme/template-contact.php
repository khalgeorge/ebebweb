<?php
/**
 * Template Name: Contact Page
 */
get_header();
$f = function( $name, $default ) {
    return function_exists( 'get_field' ) ? ( get_field( $name ) ?: $default ) : $default;
};
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( $f( 'ebeb_contact_eyebrow', 'CONTACT' ) ); ?></span>
    <h1><?php echo esc_html( $f( 'ebeb_contact_title', 'Contact Admissions & Training Support' ) ); ?></h1>
    <p class="section-intro"><?php echo esc_html( $f( 'ebeb_contact_intro', 'Reach our admissions team for enrollment guidance, program advice, tuition details, and quick support.' ) ); ?></p>
  </div>
</section>

<section class="page-content">
  <div class="container two-col">
    <article class="card reveal">
      <h2>Send an Enquiry</h2>
      <p class="small">Form structure is Fluent Forms-ready. Replace this shell with your Fluent Form shortcode in production.</p>
      <form>
        <p><label>Full Name<br><input type="text" style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;"></label></p>
        <p><label>Phone Number<br><input type="text" style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;"></label></p>
        <p><label>Email<br><input type="email" style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;"></label></p>
        <p><label>Program Interest<br><input type="text" style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;"></label></p>
        <p><label>Experience Level<br><input type="text" style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;"></label></p>
        <p><label>Message<br><textarea rows="5" style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;"></textarea></label></p>
        <button class="btn" type="button">Submit Enquiry</button>
      </form>
    </article>

    <article class="card reveal">
      <h2>Visit the Training Centre</h2>
      <p><strong>Address:</strong> <?php echo esc_html( $f( 'ebeb_contact_address', '12 Skills Avenue, Training District' ) ); ?></p>
      <p><strong>Phone:</strong> <?php echo esc_html( $f( 'ebeb_contact_phone', '+234 800 000 0000' ) ); ?></p>
      <p><strong>Email:</strong> <?php echo esc_html( $f( 'ebeb_contact_email', 'admissions@ebebbutchertraining.com' ) ); ?></p>
      <p><strong>Office Hours:</strong> <?php echo esc_html( $f( 'ebeb_contact_hours', 'Mon - Fri, 8:00 AM - 5:00 PM' ) ); ?></p>

      <div class="glass-card" style="margin-top:1rem;">
        <h3><?php echo esc_html( $f( 'ebeb_contact_quick_title', 'Quick Actions' ) ); ?></h3>
        <p class="small"><?php echo esc_html( $f( 'ebeb_contact_quick_text', 'Need urgent support? Contact admissions directly for same-day response.' ) ); ?></p>
        <div class="hero-actions">
          <a class="btn" href="<?php echo esc_url( home_url( '/admissions' ) ); ?>">Apply Now</a>
          <?php
          $wa = $f( 'ebeb_contact_whatsapp_url', '' );
          if ( $wa ) :
          ?>
          <a class="btn btn-outline" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener">WhatsApp Inquiry</a>
          <?php else : ?>
          <a class="btn btn-outline" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">WhatsApp Inquiry</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="glass-card" style="margin-top:1rem;">
        <h3>Admissions Checklist</h3>
        <ul class="small">
          <?php
          $checklist_raw = $f( 'ebeb_contact_checklist', "Completed application form\nValid identification\nPassport photograph\nProgram consultation with admissions" );
          foreach ( array_filter( array_map( 'trim', explode( "\n", $checklist_raw ) ) ) as $item ) :
          ?>
            <li><?php echo esc_html( $item ); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </article>
  </div>
</section>

<?php get_footer(); ?>
