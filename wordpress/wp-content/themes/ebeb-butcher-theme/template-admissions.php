<?php
/**
 * Template Name: Admissions Page
 */
get_header();
$f = function( $name, $default ) {
    return function_exists( 'get_field' ) ? ( get_field( $name ) ?: $default ) : $default;
};
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( $f( 'ebeb_adm_eyebrow', 'ADMISSIONS' ) ); ?></span>
    <h1><?php echo esc_html( $f( 'ebeb_adm_title', 'Join the Next Professional Butchery Intake' ) ); ?></h1>
    <p class="section-intro"><?php echo esc_html( $f( 'ebeb_adm_intro', 'Limited seats available. Complete your application and secure a practical training slot.' ) ); ?></p>
  </div>
</section>

<section class="page-content">
  <div class="container two-col">
    <article class="card reveal">
      <h2><?php echo esc_html( $f( 'ebeb_adm_process_title', 'Admissions Process' ) ); ?></h2>
      <ol class="small">
        <?php
        $steps_raw = $f( 'ebeb_adm_steps', "Submit online application form.\nAdmissions consultation call.\nProgram suitability check.\nFee guidance and payment confirmation.\nEnrollment and intake onboarding." );
        foreach ( array_filter( array_map( 'trim', explode( "\n", $steps_raw ) ) ) as $step ) :
        ?>
          <li><?php echo esc_html( $step ); ?></li>
        <?php endforeach; ?>
      </ol>
      <h3>Requirements</h3>
      <ul class="small">
        <?php
        $reqs_raw = $f( 'ebeb_adm_requirements', "Valid identification\nCompleted applicant details\nProgram selection preference" );
        foreach ( array_filter( array_map( 'trim', explode( "\n", $reqs_raw ) ) ) as $req ) :
        ?>
          <li><?php echo esc_html( $req ); ?></li>
        <?php endforeach; ?>
      </ul>
    </article>

    <article class="card reveal">
      <h2><?php echo esc_html( $f( 'ebeb_adm_tuition_title', 'Tuition & Schedule' ) ); ?></h2>
      <table class="table">
        <thead>
          <tr><th>Track</th><th>Duration</th><th>Schedule</th></tr>
        </thead>
        <tbody>
          <?php
          $track_defaults = array(
              array( 'Foundation',      '6 Weeks',  'Weekday' ),
              array( 'Retail & Display','8 Weeks',  'Weekend' ),
              array( 'Industrial',      '12 Weeks', 'Intensive' ),
          );
          for ( $i = 1; $i <= 3; $i++ ) :
              $d = $track_defaults[ $i - 1 ];
          ?>
          <tr>
            <td><?php echo esc_html( $f( 'ebeb_adm_track' . $i . '_name',     $d[0] ) ); ?></td>
            <td><?php echo esc_html( $f( 'ebeb_adm_track' . $i . '_duration', $d[1] ) ); ?></td>
            <td><?php echo esc_html( $f( 'ebeb_adm_track' . $i . '_schedule', $d[2] ) ); ?></td>
          </tr>
          <?php endfor; ?>
        </tbody>
      </table>
      <p class="small"><?php echo esc_html( $f( 'ebeb_adm_payment_info', 'Payment methods: bank transfer, installment plan, sponsored employer payment.' ) ); ?></p>
    </article>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="card reveal">
      <h2>Online Application Form</h2>

      <form id="ebeb-app-form" method="post" novalidate autocomplete="off">
        <?php wp_nonce_field( 'ebeb_application_nonce', 'nonce' ); ?>

        <?php /* Honeypot — hidden from real users, bots fill it in */ ?>
        <p style="position:absolute;left:-9999px;top:-9999px;overflow:hidden;height:1px;width:1px;" aria-hidden="true">
          <label>Website <input type="text" name="website" tabindex="-1" autocomplete="new-password"></label>
        </p>

        <div class="grid-2">
          <p><label>Full Name *<br>
            <input type="text" name="full_name" required maxlength="120"
                   style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;">
          </label></p>
          <p><label>Phone Number<br>
            <input type="tel" name="phone" maxlength="30"
                   style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;">
          </label></p>
        </div>
        <div class="grid-2">
          <p><label>Email *<br>
            <input type="email" name="email" required maxlength="200"
                   style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;">
          </label></p>
          <p><label>Program Interest<br>
            <input type="text" name="program" maxlength="100"
                   style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;">
          </label></p>
        </div>
        <p><label>Experience Level<br>
          <input type="text" name="experience" maxlength="120"
                 style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;">
        </label></p>
        <p><label>Message<br>
          <textarea name="message" rows="5" maxlength="2000"
                    style="width:100%;padding:0.75rem;border-radius:10px;border:1px solid rgba(255,255,255,0.14);background:#0e1527;color:#fff;resize:vertical;"></textarea>
        </label></p>

        <button class="btn" type="submit" id="ebeb-app-submit">Submit Application</button>
        <div id="ebeb-app-response" role="alert" style="margin-top:1rem;padding:0.75rem 1rem;border-radius:10px;display:none;font-size:0.95rem;"></div>
      </form>
    </div>
  </div>
</section>

<script>
(function () {
  var form   = document.getElementById('ebeb-app-form');
  var btn    = document.getElementById('ebeb-app-submit');
  var notice = document.getElementById('ebeb-app-response');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    btn.disabled = true;
    btn.textContent = 'Submitting…';
    notice.style.display = 'none';

    var data = new FormData(form);
    data.append('action', 'ebeb_application');

    fetch('<?php echo esc_url( admin_url( "admin-ajax.php" ) ); ?>', {
      method: 'POST',
      credentials: 'same-origin',
      body: data
    })
    .then(function (r) { return r.json(); })
    .then(function (res) {
      if (res.success) {
        notice.style.background = 'rgba(16,185,129,0.15)';
        notice.style.border     = '1px solid rgba(16,185,129,0.4)';
        notice.style.color      = '#6ee7b7';
        notice.textContent      = res.data;
        form.reset();
      } else {
        notice.style.background = 'rgba(239,68,68,0.15)';
        notice.style.border     = '1px solid rgba(239,68,68,0.4)';
        notice.style.color      = '#fca5a5';
        notice.textContent      = res.data || 'Submission failed. Please try again.';
        btn.disabled = false;
        btn.textContent = 'Submit Application';
      }
      notice.style.display = 'block';
    })
    .catch(function () {
      notice.style.background = 'rgba(239,68,68,0.15)';
      notice.style.border     = '1px solid rgba(239,68,68,0.4)';
      notice.style.color      = '#fca5a5';
      notice.textContent      = 'Network error. Please check your connection and try again.';
      notice.style.display    = 'block';
      btn.disabled = false;
      btn.textContent = 'Submit Application';
    });
  });
}());
</script>

<?php get_footer(); ?>
