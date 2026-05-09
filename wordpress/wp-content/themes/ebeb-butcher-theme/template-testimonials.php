<?php
/**
 * Template Name: Testimonials Page
 */
get_header();
$f = function( $name, $default ) {
    return function_exists( 'get_field' ) ? ( get_field( $name ) ?: $default ) : $default;
};
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( $f( 'ebeb_tpage_eyebrow', 'TESTIMONIALS' ) ); ?></span>
    <h1><?php echo esc_html( $f( 'ebeb_tpage_title', 'Graduate Success Stories & Employer Trust' ) ); ?></h1>
    <p class="section-intro"><?php echo esc_html( $f( 'ebeb_tpage_intro', 'Real outcomes from students who transitioned into confident professional roles in the meat industry.' ) ); ?></p>
  </div>
</section>

<section class="page-content">
  <div class="container">

    <div class="stats-strip reveal">
      <?php
      $stat_defaults = array(
          array( '91%',   'Employment Rate' ),
          array( '1200+', 'Graduates' ),
          array( '65+',   'Employer Partners' ),
          array( '4.9/5', 'Graduate Satisfaction' ),
      );
      for ( $i = 1; $i <= 4; $i++ ) :
          $d = $stat_defaults[ $i - 1 ];
      ?>
        <div class="stat">
          <strong><?php echo esc_html( $f( 'ebeb_tpage_stat' . $i . '_value', $d[0] ) ); ?></strong>
          <span class="small"><?php echo esc_html( $f( 'ebeb_tpage_stat' . $i . '_label', $d[1] ) ); ?></span>
        </div>
      <?php endfor; ?>
    </div>

    <div class="testimonial-slider" style="margin-top:1rem;">
      <?php
      $tq = new WP_Query( array(
          'post_type'      => 'ebeb_testimonial',
          'posts_per_page' => -1,
          'post_status'    => 'publish',
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
      ) );
      if ( $tq->have_posts() ) :
          while ( $tq->have_posts() ) : $tq->the_post();
              $tid = get_the_ID();
      ?>
        <article class="card reveal">
          <p class="quote">"<?php echo esc_html( get_the_excerpt() ); ?>"</p>
          <p class="small"><strong><?php the_title(); ?></strong></p>
          <p class="small"><?php echo esc_html( get_post_meta( $tid, '_testimonial_role',    true ) ); ?></p>
          <p class="small"><?php echo esc_html( get_post_meta( $tid, '_testimonial_company', true ) ); ?></p>
        </article>
      <?php
          endwhile;
          wp_reset_postdata();
      elseif ( function_exists( 'ebeb_testimonials_data' ) ) :
          foreach ( ebeb_testimonials_data() as $item ) :
      ?>
        <article class="card reveal">
          <p class="quote">"<?php echo esc_html( $item['quote'] ); ?>"</p>
          <p class="small"><strong><?php echo esc_html( $item['name'] ); ?></strong></p>
          <p class="small"><?php echo esc_html( $item['role'] ); ?></p>
          <p class="small"><?php echo esc_html( $item['company'] ); ?></p>
        </article>
      <?php
          endforeach;
      endif;
      ?>
    </div>

    <div class="card reveal" style="margin-top:1rem;">
      <h2><?php echo esc_html( $f( 'ebeb_tpage_emp_title', 'Employer Feedback' ) ); ?></h2>
      <p class="small"><?php echo esc_html( $f( 'ebeb_tpage_emp_quote1', '"EBEB graduates join our teams with strong safety awareness and practical confidence from day one." — Operations Manager, FreshLine Foods' ) ); ?></p>
      <p class="small"><?php echo esc_html( $f( 'ebeb_tpage_emp_quote2', '"Their retail butchery graduates are polished, disciplined, and customer-ready." — Regional Supervisor, PrimeMart' ) ); ?></p>
    </div>

  </div>
</section>

<?php get_footer(); ?>
