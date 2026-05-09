<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> Home">
      <?php
      $logo_id = get_theme_mod( 'custom_logo' );
      if ( $logo_id ) :
          $logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
      ?>
        <img src="<?php echo esc_url( $logo_url ); ?>"
             alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
             style="height:80px;width:auto;display:block;object-fit:contain;border-radius:50%;">
        <span class="brand-name"><?php bloginfo('name'); ?></span>
      <?php else : ?>
        <span class="brand-badge">EB</span>
        <span class="brand-name"><?php bloginfo('name'); ?></span>
      <?php endif; ?>
    </a>

    <nav class="main-nav" id="mainNav" aria-label="Primary Navigation">
      <?php
      wp_nav_menu(array(
          'theme_location' => 'primary',
          'container' => false,
          'fallback_cb' => 'ebeb_fallback_menu',
      ));
      ?>
    </nav>

    <div class="nav-cta">
      <a class="btn" href="<?php echo esc_url(home_url('/admissions')); ?>">Apply Now</a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="mainNav">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>
</header>
