<?php
/**
 * Template Name: About Page
 */
get_header();
$f = function( $name, $default ) {
    return function_exists( 'get_field' ) ? ( get_field( $name ) ?: $default ) : $default;
};
$fimg = function( $name, $fallback_svg ) {
    if ( function_exists( 'get_field' ) ) {
        $img = get_field( $name );
        if ( ! empty( $img['url'] ) ) return esc_url( $img['url'] );
    }
    return esc_url( get_template_directory_uri() . '/assets/images/' . $fallback_svg );
};
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( $f( 'ebeb_about_eyebrow', 'ABOUT EBEB' ) ); ?></span>
    <h1><?php echo esc_html( $f( 'ebeb_about_title', 'Building the Future of Professional Butchery Training' ) ); ?></h1>
    <p class="section-intro"><?php echo esc_html( $f( 'ebeb_about_intro', 'EBEB Butcher Training Centre develops practical, disciplined, and job-ready professionals through elite hands-on education.' ) ); ?></p>
  </div>
</section>

<section class="page-content">
  <div class="container two-col">
    <article class="card reveal">
      <h2><?php echo esc_html( $f( 'ebeb_about_story_title', 'Our Story' ) ); ?></h2>
      <?php echo wpautop( esc_html( $f( 'ebeb_about_story_text', "EBEB was founded to solve one critical industry gap: practical butcher training that meets real employer expectations. From retail counters to industrial processing floors, our model prioritizes precision, safety, and operational discipline.\n\nWe have evolved into a premium vocational institution trusted by students, employers, and food-industry operators for producing graduates who are truly workplace ready." ) ) ); ?>
    </article>
    <article class="card reveal">
      <h2><?php echo esc_html( $f( 'ebeb_about_mv_title', 'Mission & Vision' ) ); ?></h2>
      <p><strong>Mission:</strong> <?php echo esc_html( $f( 'ebeb_about_mission', 'To produce highly skilled butchers equipped with modern practical competence, food safety excellence, and professional ethics.' ) ); ?></p>
      <p><strong>Vision:</strong> <?php echo esc_html( $f( 'ebeb_about_vision', 'To become the #1 butcher training institution in the region, recognized for elite practical outcomes and graduate employability.' ) ); ?></p>
    </article>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <h2 class="reveal">Core Values</h2>
    <div class="grid-4">
      <?php
      $cv_defaults = array(
          array( '01', 'Safety First',           'Food hygiene and workplace safety are embedded into every module and practical session.' ),
          array( '02', 'Practical Mastery',       'High repetition training builds confidence, speed, and professional precision.' ),
          array( '03', 'Professional Discipline', 'We train students to perform with consistency, ethics, and production reliability.' ),
          array( '04', 'Industry Relevance',      'Curriculum aligns with current workforce and compliance standards.' ),
      );
      for ( $i = 1; $i <= 4; $i++ ) :
          $d = $cv_defaults[ $i - 1 ];
      ?>
        <article class="card reveal">
          <div class="icon-dot"><?php echo esc_html( $f( 'ebeb_about_cv' . $i . '_num', $d[0] ) ); ?></div>
          <h3><?php echo esc_html( $f( 'ebeb_about_cv' . $i . '_title', $d[1] ) ); ?></h3>
          <p class="small"><?php echo esc_html( $f( 'ebeb_about_cv' . $i . '_desc', $d[2] ) ); ?></p>
        </article>
      <?php endfor; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container two-col">
    <article class="card reveal">
      <h2><?php echo esc_html( $f( 'ebeb_about_phil_title', 'Training Philosophy' ) ); ?></h2>
      <?php echo wpautop( esc_html( $f( 'ebeb_about_phil_text', "Our philosophy is simple: technical confidence is built through guided repetition in realistic environments. We combine instructor-led demonstrations, supervised practice, and measurable assessment to build genuine competence.\n\nStudents graduate with practical confidence in carcass handling, cutting systems, hygiene protocols, and commercial workflow readiness." ) ) ); ?>
    </article>
    <article class="card reveal">
      <h2><?php echo esc_html( $f( 'ebeb_about_fac_title', 'Facility Showcase' ) ); ?></h2>
      <div class="grid-2">
        <div class="glass-card">
          <img src="<?php echo $fimg( 'ebeb_about_fac1_img', 'facility-lab.svg' ); ?>" alt="<?php echo esc_attr( $f( 'ebeb_about_fac1_cap', 'Practical Skills Lab' ) ); ?>">
          <p class="small"><?php echo esc_html( $f( 'ebeb_about_fac1_cap', 'Practical Skills Lab' ) ); ?></p>
        </div>
        <div class="glass-card">
          <img src="<?php echo $fimg( 'ebeb_about_fac2_img', 'facility-coldroom.svg' ); ?>" alt="<?php echo esc_attr( $f( 'ebeb_about_fac2_cap', 'Cold Room Operations' ) ); ?>">
          <p class="small"><?php echo esc_html( $f( 'ebeb_about_fac2_cap', 'Cold Room Operations' ) ); ?></p>
        </div>
      </div>
    </article>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="section-header reveal" style="margin-bottom:2rem;">
      <span class="eyebrow"><?php echo esc_html( $f( 'ebeb_about_team_eyebrow', 'OUR TEAM' ) ); ?></span>
      <h2><?php echo esc_html( $f( 'ebeb_about_lead_section_title', 'Meet the Instructors' ) ); ?></h2>
      <p class="section-intro"><?php echo esc_html( $f( 'ebeb_about_team_intro', 'Industry veterans with real-world experience in retail butchery, carcass processing, and food safety compliance.' ) ); ?></p>
    </div>

    <div class="grid-3">
      <?php
      $iq = new WP_Query( array(
          'post_type'      => 'ebeb_instructor',
          'posts_per_page' => -1,
          'post_status'    => 'publish',
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
      ) );

      if ( $iq->have_posts() ) :
          while ( $iq->have_posts() ) : $iq->the_post();
              $iid   = get_the_ID();
              $spec  = get_post_meta( $iid, '_instructor_specialization', true );
              $role  = get_post_meta( $iid, '_instructor_role', true );
              $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( $iid, 'medium' ) : '';
      ?>
          <article class="card team-card reveal" style="text-align:center;">
            <?php if ( $thumb ) : ?>
            <div class="team-photo" style="width:100px;height:100px;border-radius:50%;overflow:hidden;margin:0 auto 1rem;border:3px solid rgba(255,90,31,0.4);">
              <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <?php else : ?>
            <div class="team-photo" style="width:100px;height:100px;border-radius:50%;background:var(--gradient-accent);display:grid;place-items:center;margin:0 auto 1rem;font-size:2rem;font-weight:800;color:#fff;">
              <?php echo esc_html( mb_substr( get_the_title(), 0, 1 ) ); ?>
            </div>
            <?php endif; ?>
            <h3 style="margin:0 0 0.25rem;"><?php the_title(); ?></h3>
            <?php if ( $role ) : ?>
            <p class="small" style="color:var(--accent-orange);font-weight:600;margin:0 0 0.4rem;"><?php echo esc_html( $role ); ?></p>
            <?php endif; ?>
            <?php if ( $spec ) : ?>
            <p class="small" style="margin:0;"><?php echo esc_html( $spec ); ?></p>
            <?php endif; ?>
          </article>
      <?php
          endwhile;
          wp_reset_postdata();
      else :
          $team_defaults = array(
              array( 'Academic Lead',         'Curriculum & Standards',    'Oversees curriculum quality, practical standards, and graduate outcomes.' ),
              array( 'Operations Director',   'Training Operations',       'Ensures training workflows mirror real production and retail environments.' ),
              array( 'Compliance Supervisor', 'Safety & Quality',          'Drives safety, sanitation, and quality assurance across all modules.' ),
          );
          foreach ( $team_defaults as $m ) :
      ?>
          <article class="card team-card reveal" style="text-align:center;">
            <div class="team-photo" style="width:100px;height:100px;border-radius:50%;background:var(--gradient-accent);display:grid;place-items:center;margin:0 auto 1rem;font-size:2rem;font-weight:800;color:#fff;">
              <?php echo esc_html( mb_substr( $m[0], 0, 1 ) ); ?>
            </div>
            <h3 style="margin:0 0 0.25rem;"><?php echo esc_html( $m[0] ); ?></h3>
            <p class="small" style="color:var(--accent-orange);font-weight:600;margin:0 0 0.4rem;"><?php echo esc_html( $m[1] ); ?></p>
            <p class="small" style="margin:0;"><?php echo esc_html( $m[2] ); ?></p>
          </article>
      <?php endforeach; endif; ?>
    </div>

    <p class="reveal" style="text-align:center;margin-top:2rem;">
      <a class="btn btn-outline" href="<?php echo esc_url( home_url( '/admissions' ) ); ?>">Train Under Our Instructors</a>
    </p>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="reveal"><?php echo esc_html( $f( 'ebeb_about_journey_title', 'Our Journey' ) ); ?></h2>
    <div class="grid-4">
      <?php
      $ms_defaults = array(
          array( '2018', 'EBEB founded with practical-first training model.' ),
          array( '2020', 'Expanded curriculum with industry-certified modules.' ),
          array( '2022', 'Launched advanced processing and cold-chain tracks.' ),
          array( '2025', "Recognized as one of the region's fastest-growing vocational brands." ),
      );
      for ( $i = 1; $i <= 4; $i++ ) :
          $d = $ms_defaults[ $i - 1 ];
      ?>
        <article class="card reveal">
          <h3><?php echo esc_html( $f( 'ebeb_about_ms' . $i . '_year', $d[0] ) ); ?></h3>
          <p class="small"><?php echo esc_html( $f( 'ebeb_about_ms' . $i . '_text', $d[1] ) ); ?></p>
        </article>
      <?php endfor; ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>
