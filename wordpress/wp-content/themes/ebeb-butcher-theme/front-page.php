<?php
get_header();
$front_page_id     = (int) get_option( 'page_on_front' );
$testimonials_list = ebeb_homepage_testimonials();
$faq_list          = ebeb_homepage_faq();
$instructors_list  = ebeb_homepage_instructors();
$trust_stats       = ebeb_homepage_trust_stats();
$career_stats      = ebeb_homepage_career_stats();
$features_list     = ebeb_homepage_features();
?>

<section class="hero">
  <div class="container hero-grid">
    <div class="reveal">
      <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_hero_eyebrow', 'PRACTICAL • PROFESSIONAL • JOB-READY' ) ); ?></span>
      <h1><?php echo esc_html( ebeb_acf( 'ebeb_hero_title', 'Become a Certified Professional Butcher' ) ); ?></h1>
      <p><?php echo esc_html( ebeb_acf( 'ebeb_hero_subtitle', 'Hands-on butcher training designed for retail, hospitality, and meat processing careers. Build precision, confidence, and employable expertise in modern training environments.' ) ); ?></p>
      <div class="hero-actions">
        <a class="btn" href="<?php echo ebeb_acf_href( 'ebeb_hero_btn_primary_url', '/admissions' ); ?>"><?php echo esc_html( ebeb_acf( 'ebeb_hero_btn_primary_text', 'Apply for Admission' ) ); ?></a>
        <a class="btn btn-outline" href="<?php echo ebeb_acf_href( 'ebeb_hero_btn_secondary_url', '/gallery' ); ?>"><?php echo esc_html( ebeb_acf( 'ebeb_hero_btn_secondary_text', 'Watch Training Tour' ) ); ?></a>
      </div>
      <div class="hero-trust">
        <span>✓ <?php echo esc_html( ebeb_acf( 'ebeb_hero_trust_1', 'Industry-standard training' ) ); ?></span>
        <span>✓ <?php echo esc_html( ebeb_acf( 'ebeb_hero_trust_2', 'Practical hands-on learning' ) ); ?></span>
        <span>✓ <?php echo esc_html( ebeb_acf( 'ebeb_hero_trust_3', 'Certification included' ) ); ?></span>
      </div>
    </div>

    <div class="hero-media reveal">
      <img src="<?php echo ebeb_acf_image( 'ebeb_hero_image', 'hero', 'assets/images/hero-butcher.svg' ); ?>" alt="Professional butcher trainees in practical workshop">
      <div class="floating-stat s1"><strong><?php echo esc_html( ebeb_acf( 'ebeb_hero_fstat_1_value', '95%' ) ); ?></strong><?php echo esc_html( ebeb_acf( 'ebeb_hero_fstat_1_label', 'Practical Learning' ) ); ?></div>
      <div class="floating-stat s2"><strong><?php echo esc_html( ebeb_acf( 'ebeb_hero_fstat_2_value', '8+' ) ); ?></strong><?php echo esc_html( ebeb_acf( 'ebeb_hero_fstat_2_label', 'Industry Trainers' ) ); ?></div>
      <div class="floating-stat s3"><strong><?php echo esc_html( ebeb_acf( 'ebeb_hero_fstat_3_value', '100%' ) ); ?></strong><?php echo esc_html( ebeb_acf( 'ebeb_hero_fstat_3_label', 'Certification Path' ) ); ?></div>
      <div class="floating-stat s4"><strong><?php echo esc_html( ebeb_acf( 'ebeb_hero_fstat_4_value', 'Job' ) ); ?></strong><?php echo esc_html( ebeb_acf( 'ebeb_hero_fstat_4_label', 'Ready Skills' ) ); ?></div>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_trust_eyebrow', 'TRUST & CERTIFICATION' ) ); ?></span>
    <h2 class="reveal"><?php echo esc_html( ebeb_acf( 'ebeb_trust_title', 'Industry Compliance and Certified Training Standards' ) ); ?></h2>
    <p class="section-intro reveal"><?php echo esc_html( ebeb_acf( 'ebeb_trust_intro', 'Our training structure aligns with practical workplace expectations, hygiene standards, and safety-first operating systems trusted by employers.' ) ); ?></p>
    <div class="stats-strip reveal">
      <?php foreach ( $trust_stats as $stat ) :
        $counter = (int) preg_replace( '/[^0-9]/', '', $stat['value'] );
      ?>
        <div class="stat"><strong data-counter="<?php echo esc_attr( $counter ); ?>"><?php echo esc_html( $stat['value'] ); ?></strong><span class="small"><?php echo esc_html( $stat['label'] ); ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_features_eyebrow', 'WHY CHOOSE EBEB' ) ); ?></span>
    <h2 class="reveal"><?php echo esc_html( ebeb_acf( 'ebeb_features_title', 'Built for Professional Excellence' ) ); ?></h2>
    <div class="grid-4">
      <?php foreach ( $features_list as $feature ) : ?>
        <article class="card reveal">
          <div class="icon-dot"><?php echo esc_html( $feature['number'] ); ?></div>
          <h3><?php echo esc_html( $feature['title'] ); ?></h3>
          <p class="small"><?php echo esc_html( $feature['description'] ); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_programs_eyebrow', 'POPULAR PROGRAMS' ) ); ?></span>
    <h2 class="reveal"><?php echo esc_html( ebeb_acf( 'ebeb_programs_title', 'Premium Programs Designed for Career Outcomes' ) ); ?></h2>
    <div class="grid-3">
      <?php
      $programs_query = new WP_Query( array(
          'post_type'      => 'ebeb_program',
          'posts_per_page' => 6,
          'post_status'    => 'publish',
          'orderby'        => 'menu_order',
          'order'          => 'ASC',
      ) );
      if ( $programs_query->have_posts() ) :
          while ( $programs_query->have_posts() ) : $programs_query->the_post();
              $prog_index = $programs_query->current_post;
              $prog_img   = get_the_post_thumbnail_url( get_the_ID(), 'large' );
              if ( ! $prog_img ) {
                  $prog_img = ebeb_image_url( 'gallery_' . ( ( $prog_index % 3 ) + 1 ), 'assets/images/gallery-' . ( ( $prog_index % 3 ) + 1 ) . '.svg' );
              }
              $level    = get_post_meta( get_the_ID(), '_program_level',    true );
              $duration = get_post_meta( get_the_ID(), '_program_duration', true );
              $hours    = get_post_meta( get_the_ID(), '_program_hours',    true );
              $cert     = get_post_meta( get_the_ID(), '_program_cert',     true );
      ?>
          <article class="card program-card reveal">
              <div class="thumb">
                  <img src="<?php echo esc_url( $prog_img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
              </div>
              <span class="badge"><?php echo esc_html( $level ); ?></span>
              <h3><?php echo esc_html( get_the_title() ); ?></h3>
              <p class="small"><?php echo esc_html( get_the_excerpt() ); ?></p>
              <p class="small"><strong>Duration:</strong> <?php echo esc_html( $duration ); ?></p>
              <p class="small"><strong>Practical:</strong> <?php echo esc_html( $hours ); ?></p>
              <p class="small"><strong>Certification:</strong> <?php echo esc_html( $cert ); ?></p>
              <a class="btn btn-outline" href="<?php echo esc_url( get_permalink() ); ?>">View Program</a>
          </article>
      <?php
          endwhile;
          wp_reset_postdata();
      else :
      ?>
          <p style="grid-column:1/-1;padding:1.5rem;background:#fff3cd;border:1px solid #ffc107;border-radius:4px;">
              <strong>No programs found.</strong> Go to WordPress Admin → Programs → Add New to add your first program.
          </p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_gallery_eyebrow', 'TRAINING GALLERY' ) ); ?></span>
    <h2 class="reveal"><?php echo esc_html( ebeb_acf( 'ebeb_gallery_title', 'Cinematic Practical Training Moments' ) ); ?></h2>
    <div class="grid-3">
      <?php
      $gallery_items = array(
        array( 'img_field' => 'ebeb_gallery_item_1_image', 'cap_field' => 'ebeb_gallery_item_1_caption', 'fallback_key' => 'gallery_1', 'fallback_svg' => 'assets/images/gallery-1.svg', 'fallback_cap' => 'Workshop Training',  'alt' => 'Workshop training' ),
        array( 'img_field' => 'ebeb_gallery_item_2_image', 'cap_field' => 'ebeb_gallery_item_2_caption', 'fallback_key' => 'gallery_2', 'fallback_svg' => 'assets/images/gallery-2.svg', 'fallback_cap' => 'Knife Handling',      'alt' => 'Knife handling practice' ),
        array( 'img_field' => 'ebeb_gallery_item_3_image', 'cap_field' => 'ebeb_gallery_item_3_caption', 'fallback_key' => 'gallery_3', 'fallback_svg' => 'assets/images/gallery-3.svg', 'fallback_cap' => 'Meat Cutting',        'alt' => 'Meat cutting operations' ),
      );
      foreach ( $gallery_items as $gi ) :
        $gi_src = ebeb_acf_image( $gi['img_field'], $gi['fallback_key'], $gi['fallback_svg'] );
        $gi_cap = ebeb_acf( $gi['cap_field'], $gi['fallback_cap'] );
      ?>
        <article class="card gallery-card reveal">
          <div class="thumb"><img src="<?php echo esc_url( $gi_src ); ?>" alt="<?php echo esc_attr( $gi['alt'] ); ?>"></div>
          <p class="small"><?php echo esc_html( $gi_cap ); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <?php
    $yt_url = ebeb_acf( 'ebeb_gallery_youtube_url', '' );
    if ( $yt_url ) :
        preg_match( '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $yt_url, $yt_m );
        $yt_id = $yt_m[1] ?? '';
        if ( $yt_id ) :
    ?>
    <div class="gallery-video reveal">
      <iframe
        src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr( $yt_id ); ?>?rel=0&modestbranding=1"
        title="<?php echo esc_attr( ebeb_acf( 'ebeb_gallery_title', 'Training Video' ) ); ?>"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
      </iframe>
    </div>
    <?php endif; endif; ?>
    <div class="hero-actions" style="margin-top:1rem;">
      <a class="btn btn-outline" href="<?php echo esc_url( home_url( '/gallery' ) ); ?>"><?php echo esc_html( ebeb_acf( 'ebeb_gallery_btn_text', 'Explore Full Gallery' ) ); ?></a>
      <?php if ( ! empty( $yt_url ) ) : ?>
      <a class="btn btn-outline" href="<?php echo esc_url( $yt_url ); ?>" target="_blank" rel="noopener">&#9654; Watch on YouTube</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_career_eyebrow', 'CAREER OPPORTUNITIES' ) ); ?></span>
    <h2 class="reveal"><?php echo esc_html( ebeb_acf( 'ebeb_career_title', 'Build a Career in the Meat Industry' ) ); ?></h2>
    <p class="section-intro reveal"><?php echo esc_html( ebeb_acf( 'ebeb_career_intro', 'Our graduates secure opportunities in supermarkets, hotels, restaurants, meat processors, and food production companies.' ) ); ?></p>
    <div class="stats-strip reveal">
      <?php foreach ( $career_stats as $stat ) :
        $counter = (int) preg_replace( '/[^0-9]/', '', $stat['value'] );
      ?>
        <div class="stat"><strong data-counter="<?php echo esc_attr( $counter ); ?>"><?php echo esc_html( $stat['value'] ); ?></strong><span class="small"><?php echo esc_html( $stat['label'] ); ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_testimonials_eyebrow', 'TESTIMONIALS' ) ); ?></span>
    <h2 class="reveal"><?php echo esc_html( ebeb_acf( 'ebeb_testimonials_title', 'Success Stories from Our Graduates' ) ); ?></h2>
    <div class="testimonial-slider">
      <?php foreach ( $testimonials_list as $item ) : ?>
        <article class="card reveal">
          <p class="quote">"<?php echo esc_html( $item['quote'] ); ?>"</p>
          <p class="small"><strong><?php echo esc_html( $item['name'] ); ?></strong> — <?php echo esc_html( $item['role'] ); ?></p>
          <p class="small"><?php echo esc_html( $item['company'] ); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_instructors_eyebrow', 'INSTRUCTOR HIGHLIGHTS' ) ); ?></span>
    <h2 class="reveal"><?php echo esc_html( ebeb_acf( 'ebeb_instructors_title', 'Learn from Recognized Industry Experts' ) ); ?></h2>
    <div class="grid-3">
      <?php foreach ( $instructors_list as $instructor ) : ?>
        <article class="card instructor-card reveal">
          <div class="thumb"><img src="<?php echo esc_url( $instructor['image_url'] ); ?>" alt="<?php echo esc_attr( $instructor['alt'] ); ?>"></div>
          <h3><?php echo esc_html( $instructor['name'] ); ?></h3>
          <p class="small">Specialization: <?php echo esc_html( $instructor['specialization'] ); ?>.</p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_faq_eyebrow', 'FAQ PREVIEW' ) ); ?></span>
    <h2 class="reveal"><?php echo esc_html( ebeb_acf( 'ebeb_faq_title', 'Admissions & Training Questions' ) ); ?></h2>
    <div class="faq-list">
      <?php foreach ( $faq_list as $faq ) : ?>
        <article class="faq-item reveal">
          <button class="faq-q" type="button"><?php echo esc_html( $faq['q'] ); ?></button>
          <div class="faq-a">
            <p><?php echo esc_html( $faq['a'] ); ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="container">
    <div class="final-cta reveal">
      <span class="eyebrow"><?php echo esc_html( ebeb_acf( 'ebeb_cta_eyebrow', 'LIMITED SEATS AVAILABLE' ) ); ?></span>
      <h2><?php echo esc_html( ebeb_acf( 'ebeb_cta_title', 'Start Your Professional Butchery Career Today' ) ); ?></h2>
      <p class="section-intro"><?php echo esc_html( ebeb_acf( 'ebeb_cta_subtitle', 'Secure your place in the next training intake and gain practical, industry-standard expertise that employers trust.' ) ); ?></p>
      <div class="hero-actions">
        <a class="btn" href="<?php echo ebeb_acf_href( 'ebeb_cta_btn_primary_url', '/admissions' ); ?>"><?php echo esc_html( ebeb_acf( 'ebeb_cta_btn_primary_text', 'Apply Now' ) ); ?></a>
        <a class="btn btn-outline" href="<?php echo ebeb_acf_href( 'ebeb_cta_btn_secondary_url', '/contact' ); ?>"><?php echo esc_html( ebeb_acf( 'ebeb_cta_btn_secondary_text', 'Contact Admissions' ) ); ?></a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
