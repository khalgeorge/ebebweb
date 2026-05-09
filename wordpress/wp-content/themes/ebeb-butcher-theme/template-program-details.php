<?php
/**
 * Template Name: Program Details Page
 */
get_header();
$f = function( $name, $default ) {
    return function_exists( 'get_field' ) ? ( get_field( $name ) ?: $default ) : $default;
};
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( $f( 'ebeb_pd_eyebrow', 'PROGRAM DETAILS' ) ); ?></span>
    <h1><?php echo esc_html( $f( 'ebeb_pd_title', 'Foundation Butchery Skills' ) ); ?></h1>
    <p class="section-intro"><?php echo esc_html( $f( 'ebeb_pd_intro', 'Comprehensive practical pathway for mastering foundational butcher competencies and workplace readiness.' ) ); ?></p>
  </div>
</section>

<section class="page-content">
  <div class="container two-col">
    <article class="card reveal">
      <h2>Curriculum Overview</h2>
      <p class="small"><?php echo esc_html( $f( 'ebeb_pd_curriculum_desc', 'This program blends practical workshops, live demonstrations, and supervised workstation tasks.' ) ); ?></p>
      <h3>Training Modules</h3>
      <div class="faq-list">
        <?php
        $module_defaults = array(
            array( 'Module 1: Knife Fundamentals & Safety',    'Grip, control, sharpening basics, safe movement, and cutting discipline.' ),
            array( 'Module 2: Cuts Identification & Trimming', 'Meat anatomy basics, precision trimming, and wastage minimization techniques.' ),
            array( 'Module 3: Hygiene & Food Safety',          'Sanitation systems, contamination prevention, and practical compliance standards.' ),
            array( 'Module 4: Retail Prep & Presentation',     'Portioning consistency, product presentation, and customer-facing readiness.' ),
        );
        for ( $m = 1; $m <= 4; $m++ ) :
            $d = $module_defaults[ $m - 1 ];
        ?>
        <article class="faq-item <?php echo $m === 1 ? 'open' : ''; ?>">
          <button class="faq-q" type="button"><?php echo esc_html( $f( 'ebeb_pd_mod' . $m . '_title', $d[0] ) ); ?></button>
          <div class="faq-a"><p><?php echo esc_html( $f( 'ebeb_pd_mod' . $m . '_desc', $d[1] ) ); ?></p></div>
        </article>
        <?php endfor; ?>
      </div>
    </article>

    <aside class="card reveal">
      <h2>Program Facts</h2>
      <p class="small"><strong>Duration:</strong> <?php echo esc_html( $f( 'ebeb_pd_duration', '6 Weeks' ) ); ?></p>
      <p class="small"><strong>Skill Level:</strong> <?php echo esc_html( $f( 'ebeb_pd_level', 'Beginner' ) ); ?></p>
      <p class="small"><strong>Practical Hours:</strong> <?php echo esc_html( $f( 'ebeb_pd_hours', '95 Hours' ) ); ?></p>
      <p class="small"><strong>Certification:</strong> <?php echo esc_html( $f( 'ebeb_pd_cert', 'Included' ) ); ?></p>
      <p class="small"><strong>Schedule:</strong> <?php echo esc_html( $f( 'ebeb_pd_schedule', 'Weekday & Weekend Batches' ) ); ?></p>
      <a class="btn" href="<?php echo esc_url( home_url( '/admissions' ) ); ?>">Enroll Now</a>
    </aside>
  </div>
</section>

<section class="section alt">
  <div class="container two-col">
    <article class="card reveal">
      <h2>Instructor</h2>
      <p class="small"><strong>Lead Instructor:</strong> <?php echo esc_html( $f( 'ebeb_pd_instructor_name', 'Senior Butchery Specialist (15+ years)' ) ); ?></p>
      <p class="small"><?php echo esc_html( $f( 'ebeb_pd_instructor_desc', 'Expert in practical foundational systems, safety compliance, and retail readiness.' ) ); ?></p>
    </article>

    <article class="card reveal">
      <h2>Equipment Used</h2>
      <ul class="small">
        <?php
        $equipment_raw = $f( 'ebeb_pd_equipment', "Professional boning and breaking knives\nSharpening systems and maintenance tools\nCold room handling stations\nRetail prep counters and display equipment" );
        foreach ( array_filter( array_map( 'trim', explode( "\n", $equipment_raw ) ) ) as $item ) :
        ?>
          <li><?php echo esc_html( $item ); ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="final-cta reveal">
      <h2><?php echo esc_html( $f( 'ebeb_pd_cta_title', 'Ready to Build Job-Ready Butchery Skills?' ) ); ?></h2>
      <p class="section-intro"><?php echo esc_html( $f( 'ebeb_pd_cta_subtitle', 'Reserve your seat now and begin practical training with certification outcomes.' ) ); ?></p>
      <div class="hero-actions">
        <a class="btn" href="<?php echo esc_url( home_url( '/admissions' ) ); ?>">Apply Now</a>
        <a class="btn btn-outline" href="<?php echo esc_url( home_url( '/contact' ) ); ?>">Talk to Admissions</a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
