<?php
/**
 * Template Name: Gallery Page
 */
get_header();
$f = function( $name, $default ) {
    return function_exists( 'get_field' ) ? ( get_field( $name ) ?: $default ) : $default;
};
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( $f( 'ebeb_gal_eyebrow', 'GALLERY' ) ); ?></span>
    <h1><?php echo esc_html( $f( 'ebeb_gal_title', 'Cinematic Training Gallery' ) ); ?></h1>
    <p class="section-intro"><?php echo esc_html( $f( 'ebeb_gal_intro', 'Explore workshops, knife skills practice, practical sessions, cold room operations, and graduation highlights.' ) ); ?></p>
  </div>
</section>

<section class="page-content">
  <div class="container">
    <div class="grid-3">
      <?php
      $fallback_svgs = array( 'gallery-1.svg', 'gallery-2.svg', 'gallery-3.svg', 'facility-coldroom.svg', 'facility-lab.svg', 'gallery-1.svg' );
      $gq = new WP_Query( array(
          'post_type'      => 'ebeb_gallery_item',
          'posts_per_page' => -1,
          'post_status'    => 'publish',
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
      ) );
      if ( $gq->have_posts() ) :
          $gi = 0;
          while ( $gq->have_posts() ) : $gq->the_post();
              $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : get_template_directory_uri() . '/assets/images/' . ( $fallback_svgs[ $gi % count( $fallback_svgs ) ] );
              $gi++;
      ?>
          <article class="card gallery-card reveal">
            <div class="thumb"><img src="<?php echo esc_url( $thumb ); ?>" alt="<?php the_title_attribute(); ?>"></div>
            <h3><?php the_title(); ?></h3>
          </article>
      <?php
          endwhile;
          wp_reset_postdata();
      else :
          $fallback_items = array(
              array( 'Workshops', 'gallery-1.svg', 'Workshop training' ),
              array( 'Knife Skills', 'gallery-2.svg', 'Knife skills' ),
              array( 'Practical Training', 'gallery-3.svg', 'Practical training' ),
              array( 'Cold Room', 'facility-coldroom.svg', 'Cold room operations' ),
              array( 'Facilities', 'facility-lab.svg', 'Training facilities' ),
              array( 'Graduation', 'gallery-1.svg', 'Graduation ceremony' ),
          );
          foreach ( $fallback_items as $item ) :
      ?>
          <article class="card gallery-card reveal">
            <div class="thumb"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $item[1] ); ?>" alt="<?php echo esc_attr( $item[2] ); ?>"></div>
            <h3><?php echo esc_html( $item[0] ); ?></h3>
          </article>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<?php get_footer(); ?>
