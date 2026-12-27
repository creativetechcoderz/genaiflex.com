<?php
/**
 * Template Name: GenAI Flex Homepage (Landing)
 * Description: Landing-style homepage layout based on provided HTML.
 */

get_header();

$tools_archive_url = get_post_type_archive_link( 'ai_tool' );
if ( ! $tools_archive_url ) {
  $tools_archive_url = home_url( '/' );
}

$total_tools = 0;
$counts      = wp_count_posts( 'ai_tool' );
if ( $counts && isset( $counts->publish ) ) {
  $total_tools = (int) $counts->publish;
}

$category_terms = get_terms( [
  'taxonomy'   => 'tool_category',
  'hide_empty' => true,
] );
$category_count = ( ! is_wp_error( $category_terms ) && is_array( $category_terms ) ) ? count( $category_terms ) : 0;

$free_tools_query = new WP_Query( [
  'post_type'      => 'ai_tool',
  'posts_per_page' => 1,
  'fields'         => 'ids',
  'meta_query'     => [
    [
      'key'     => 'price_type',
      'value'   => 'free',
      'compare' => '=',
    ],
  ],
] );
$free_tools_count = (int) $free_tools_query->found_posts;
wp_reset_postdata();

// Featured tools
$featured_tools = new WP_Query( [
  'post_type'      => 'ai_tool',
  'posts_per_page' => 8,
  'meta_key'       => 'popularity_score',
  'orderby'        => 'meta_value_num',
  'order'          => 'DESC',
] );

// New tools
$new_tools = new WP_Query( [
  'post_type'      => 'ai_tool',
  'posts_per_page' => 8,
  'orderby'        => 'date',
  'order'          => 'DESC',
] );

?>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="container hero-inner">
    <div class="hero-badge">
      <div class="dot"></div>
      UPDATED WEEKLY — <?php echo esc_html( max( 0, $total_tools ) ); ?>+ TOOLS LISTED
    </div>

    <h1>
      Discover the Best AI Tools<br>
      <span class="line2">for Every Workflow</span>
    </h1>

    <p class="hero-sub">
      Curated AI tools across categories like writing, image generation, coding, marketing, and more.
      Honest descriptions, real use cases, and direct links — no noise, no fluff.
    </p>

    <form class="hero-search" method="get" action="<?php echo esc_url( $tools_archive_url ); ?>">
      <input
        type="search"
        name="s"
        id="heroSearch"
        placeholder="Search writing, image, coding, marketing tools..."
      />
      <input type="hidden" name="post_type" value="ai_tool" />
      <button type="submit">Search →</button>
    </form>

    <div class="hero-stats">
      <div class="stat-item">
        <div class="stat-num"><?php echo esc_html( $total_tools ? $total_tools . '+' : '—' ); ?></div>
        <div class="stat-label">AI Tools Listed</div>
      </div>
      <div class="stat-item">
        <div class="stat-num"><?php echo esc_html( $category_count ? $category_count . '+' : '—' ); ?></div>
        <div class="stat-label">Categories</div>
      </div>
      <div class="stat-item">
        <div class="stat-num"><?php echo esc_html( $free_tools_count ? $free_tools_count . '+' : '—' ); ?></div>
        <div class="stat-label">Free Tools</div>
      </div>
      <div class="stat-item">
        <div class="stat-num">Weekly</div>
        <div class="stat-label">Updates</div>
      </div>
    </div>
  </div>
</section>

<div class="divider"></div>

<div class="section section-sm">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Browse by <span>Category</span></h2>
      <a class="see-all" href="<?php echo esc_url( home_url( '/tool-category/' ) ); ?>">All Categories →</a>
    </div>

    <div class="cat-grid">
      <?php
      $home_categories = get_terms( [
        'taxonomy'   => 'tool_category',
        'hide_empty' => true,
        'number'     => 12,
      ] );

      if ( ! empty( $home_categories ) && ! is_wp_error( $home_categories ) ) :
        foreach ( $home_categories as $cat ) :
          $cat_icon = function_exists( 'mb_substr' ) ? mb_substr( $cat->name, 0, 1 ) : substr( $cat->name, 0, 1 );
          ?>
          <a class="cat-card" href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
            <div class="cat-icon"><?php echo esc_html( $cat_icon ); ?></div>
            <div class="cat-name"><?php echo esc_html( $cat->name ); ?></div>
            <div class="cat-count"><?php echo esc_html( (int) $cat->count ); ?> tools</div>
          </a>
        <?php
        endforeach;
      else :
        echo '<p>No categories found yet.</p>';
      endif;
      ?>
    </div>
  </div>
</div>

<div class="divider"></div>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">⭐ Featured <span>AI Tools</span></h2>
      <a class="see-all" href="<?php echo esc_url( $tools_archive_url ); ?>">View All Tools →</a>
    </div>

    <div class="tools-grid">
      <?php
      if ( $featured_tools->have_posts() ) :
        while ( $featured_tools->have_posts() ) :
          $featured_tools->the_post();
          get_template_part( 'template-parts/content', 'tool-card' );
        endwhile;
        wp_reset_postdata();
      else :
        echo '<p>No tools found yet.</p>';
      endif;
      ?>
    </div>
  </div>
</section>

<div class="divider"></div>

<section class="section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">🆕 New <span>AI Tools</span></h2>
      <a class="see-all" href="<?php echo esc_url( $tools_archive_url ); ?>">See All New Tools →</a>
    </div>

    <div class="tools-grid">
      <?php
      if ( $new_tools->have_posts() ) :
        while ( $new_tools->have_posts() ) :
          $new_tools->the_post();
          get_template_part( 'template-parts/content', 'tool-card' );
        endwhile;
        wp_reset_postdata();
      else :
        echo '<p>No new tools found yet.</p>';
      endif;
      ?>
    </div>
  </div>
</section>

<div class="divider"></div>

<section class="section section-trust">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Why Trust <span>GenAI Flex?</span></h2>
    </div>
    <div class="trust-grid">
      <article class="trust-card">
        <div class="trust-icon">🔍</div>
        <h3 class="trust-title">Independent Research</h3>
        <p class="trust-desc">We vet tools before listing them. No paid placements. No fake reviews.</p>
      </article>
      <article class="trust-card">
        <div class="trust-icon">✅</div>
        <h3 class="trust-title">Always Up to Date</h3>
        <p class="trust-desc">We review and refresh listings regularly so you’re not browsing stale info.</p>
      </article>
      <article class="trust-card">
        <div class="trust-icon">🚫</div>
        <h3 class="trust-title">No Fake Reviews</h3>
        <p class="trust-desc">We never inflate scores or accept payment for better placement.</p>
      </article>
      <article class="trust-card">
        <div class="trust-icon">🔗</div>
        <h3 class="trust-title">Direct Links Only</h3>
        <p class="trust-desc">We link directly to official websites. No middlemen, no confusing redirects.</p>
      </article>
    </div>
  </div>
</section>

<div class="divider"></div>

<section class="section section-newsletter-home">
  <div class="container">
    <div class="newsletter-section">
      <h2>Get the Best New AI Tools <span class="highlight">to Your Inbox</span></h2>
      <p>Join our newsletter to discover new tools, comparisons, and actionable AI workflows.</p>
      <form class="newsletter-form" method="post" action="#">
        <input type="email" name="email" placeholder="your@email.com">
        <button type="submit">Subscribe Free →</button>
      </form>
      <p class="newsletter-social-proof">🔒 No spam, ever. Unsubscribe in one click.</p>
    </div>
  </div>
</section>

<div class="divider"></div>

<section class="section section-blog">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">📝 From the <span>Blog</span></h2>
      <?php
      $posts_page_id = (int) get_option( 'page_for_posts' );
      $posts_url     = $posts_page_id ? get_permalink( $posts_page_id ) : home_url( '/blog/' );
      ?>
      <a class="see-all" href="<?php echo esc_url( $posts_url ); ?>">Read All Articles →</a>
    </div>

    <div class="post-grid">
      <?php
      $blog_posts = new WP_Query( [
        'post_type'      => 'post',
        'posts_per_page' => 3,
      ] );

      if ( $blog_posts->have_posts() ) :
        while ( $blog_posts->have_posts() ) :
          $blog_posts->the_post();
          ?>
          <article <?php post_class( 'blog-card' ); ?>>
            <a href="<?php the_permalink(); ?>">
              <?php if ( has_post_thumbnail() ) : ?>
                <div class="blog-card-thumb">
                  <?php the_post_thumbnail( 'medium' ); ?>
                </div>
              <?php endif; ?>
              <h3><?php the_title(); ?></h3>
              <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
            </a>
          </article>
        <?php
        endwhile;
        wp_reset_postdata();
      else :
        echo '<p>No blog posts yet.</p>';
      endif;
      ?>
    </div>
  </div>
</section>

<?php
get_footer();

