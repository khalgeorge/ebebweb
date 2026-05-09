<?php
/**
 * Template Name: Programs Page
 */
get_header();
$f = function( $name, $default ) {
    return function_exists( 'get_field' ) ? ( get_field( $name ) ?: $default ) : $default;
};
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( $f( 'ebeb_courses_eyebrow', 'PROGRAMS' ) ); ?></span>
    <h1><?php echo esc_html( $f( 'ebeb_courses_title', 'Premium Butcher Training Programs' ) ); ?></h1>
    <p class="section-intro"><?php echo esc_html( $f( 'ebeb_courses_intro', 'Career-focused practical programs designed for beginners, upskillers, and industry professionals.' ) ); ?></p>
  </div>
</section>

<section class="page-content">
  <div class="container">
    <div class="grid-3">
      <?php
      $pq = new WP_Query( array(
          'post_type'      => 'ebeb_program',
          'posts_per_page' => -1,
          'post_status'    => 'publish',
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
      ) );

      $svg_map = array( 'course-basic.svg', 'course-business.svg', 'course-advanced.svg' );

      if ( $pq->have_posts() ) :
          $pi = 0;
          while ( $pq->have_posts() ) : $pq->the_post();
              $pid      = get_the_ID();
              $level    = get_post_meta( $pid, '_program_level',    true ) ?: 'All Levels';
              $duration = get_post_meta( $pid, '_program_duration', true ) ?: '';
              $hours    = get_post_meta( $pid, '_program_hours',    true ) ?: '';
              $cert     = get_post_meta( $pid, '_program_cert',     true ) ?: '';
              $thumb    = has_post_thumbnail() ? get_the_post_thumbnail_url( $pid, 'large' ) : get_template_directory_uri() . '/assets/images/' . $svg_map[ $pi % 3 ];
              $pi++;
      ?>
          <article class="card program-card reveal">
            <div class="thumb"><img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>"></div>
            <span class="badge"><?php echo esc_html( $level ); ?></span>
            <h3><?php the_title(); ?></h3>
            <p class="small"><?php echo esc_html( get_the_excerpt() ); ?></p>
            <?php if ( $duration ) : ?><p class="small"><strong>Duration:</strong> <?php echo esc_html( $duration ); ?></p><?php endif; ?>
            <?php if ( $hours )    : ?><p class="small"><strong>Practical Hours:</strong> <?php echo esc_html( $hours ); ?></p><?php endif; ?>
            <?php if ( $cert )     : ?><p class="small"><strong>Certification:</strong> <?php echo esc_html( $cert ); ?></p><?php endif; ?>
            <a class="btn btn-outline" href="<?php echo esc_url( home_url( '/program-details' ) ); ?>">View Details</a>
          </article>
      <?php
          endwhile;
          wp_reset_postdata();
      else :
          foreach ( ebeb_programs_data() as $i => $program ) :
      ?>
          <article class="card program-card reveal">
            <div class="thumb"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $svg_map[ $i % 3 ] ); ?>" alt="<?php echo esc_attr( $program['title'] ); ?>"></div>
            <span class="badge"><?php echo esc_html( $program['level'] ); ?></span>
            <h3><?php echo esc_html( $program['title'] ); ?></h3>
            <p class="small"><?php echo esc_html( $program['overview'] ); ?></p>
            <p class="small"><strong>Duration:</strong> <?php echo esc_html( $program['duration'] ); ?></p>
            <p class="small"><strong>Practical Hours:</strong> <?php echo esc_html( $program['hours'] ); ?></p>
            <p class="small"><strong>Certification:</strong> <?php echo esc_html( $program['cert'] ); ?></p>
            <a class="btn btn-outline" href="<?php echo esc_url( home_url( '/program-details' ) ); ?>">View Details</a>
          </article>
      <?php endforeach; endif; ?>
    </div>

    <div class="card reveal" style="margin-top:1rem;">
      <h3>Need Admissions Support?</h3>
      <p class="small">Talk to admissions to choose the right learning path based on your current experience and career target.</p>
      <a class="btn" href="<?php echo esc_url( home_url( '/admissions' ) ); ?>">Apply Now</a>
    </div>
  </div>
</section>

<?php get_footer(); ?>
