<?php get_header(); ?>

<section class="page-hero">
  <div class="container">
    <h1><?php bloginfo('name'); ?></h1>
  </div>
</section>

<section class="page-content">
  <div class="container">
    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); ?>
        <article class="card" style="margin-bottom:1rem;">
          <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <div><?php the_excerpt(); ?></div>
        </article>
      <?php endwhile; ?>
    <?php else : ?>
      <p>No content found.</p>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
