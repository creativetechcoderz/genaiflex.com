<?php
/**
 * Fallback index template.
 * Used for blog listing when no dedicated template matches.
 */
get_header();
global $wp_query;
?>

<section class="section section-blog-archive">
  <div class="container">
    <header class="section-header">
      <p class="section-eyebrow">GEN AI FLEX JOURNAL</p>
      <h1>Latest AI Guides and Insights</h1>
      <p>Practical explainers, comparisons and ideas to help you choose and use AI tools with confidence.</p>
    </header>

    <?php if ( have_posts() ) : ?>
      <div class="post-grid">
        <?php while ( have_posts() ) : the_post(); ?>
          <article <?php post_class( 'blog-card' ); ?>>
            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr( 'Read ' . get_the_title() ); ?>">
              <?php if ( has_post_thumbnail() ) : ?>
                <div class="blog-card-thumb">
                  <?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy' ] ); ?>
                </div>
              <?php endif; ?>
              <h2><?php the_title(); ?></h2>
              <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
            </a>
          </article>
        <?php endwhile; ?>
      </div>

      <?php if ( $wp_query->max_num_pages > 1 ) : ?>
        <nav class="pagination" aria-label="Blog pages">
          <?php
          echo wp_kses_post( paginate_links( [
            'total'     => (int) $wp_query->max_num_pages,
            'current'   => max( 1, (int) get_query_var( 'paged' ) ),
            'prev_text' => '← Previous',
            'next_text' => 'Next →',
          ] ) );
          ?>
        </nav>
      <?php endif; ?>
    <?php else : ?>
      <div class="search-no-results">
        <h2>No articles published yet</h2>
        <p>Explore the AI tools directory while new guides are prepared.</p>
        <p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/compare/tools/' ) ); ?>">Browse AI Tools</a></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
