<?php
/**
 * Search results template for Gen AI Flex.
 */
get_header();
global $wp_query;
?>
<section class="section section-search-results">
    <div class="container">
      <header class="section-header">
        <p class="section-eyebrow">SEARCH THE DIRECTORY</p>
        <h1>
          <?php
          printf(
              esc_html__( 'Search results for: %s', 'genai-flex' ),
              '<span>' . esc_html( get_search_query() ) . '</span>'
          );
          ?>
        </h1>
        <p>Browse matching AI tools and articles. Check each provider's website for current features and plan details.</p>
        <?php get_search_form(); ?>
      </header>

      <?php if ( have_posts() ) : ?>
        <div class="search-results-grid">
          <?php while ( have_posts() ) : the_post(); ?>
            <?php if ( 'ai_tool' === get_post_type() ) : ?>
              <?php get_template_part( 'template-parts/content', 'tool-card' ); ?>
            <?php else : ?>
              <article <?php post_class( 'search-result-card' ); ?>>
                <p class="search-result-type"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? 'Content' ); ?></p>
                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
                <a href="<?php the_permalink(); ?>">Read More →</a>
              </article>
            <?php endif; ?>
          <?php endwhile; ?>
        </div>

        <?php if ( $wp_query->max_num_pages > 1 ) : ?>
          <nav class="pagination" aria-label="Search result pages">
            <?php
            echo wp_kses_post( paginate_links( [
                'total'   => (int) $wp_query->max_num_pages,
                'current' => max( 1, (int) get_query_var( 'paged' ) ),
                'prev_text' => '← Previous',
                'next_text' => 'Next →',
            ] ) );
            ?>
          </nav>
        <?php endif; ?>
      <?php else : ?>
        <div class="search-no-results">
          <h2>No matching results found</h2>
          <p>Try a shorter search or choose a category from the AI tools directory.</p>
          <?php get_search_form(); ?>
          <p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/compare/tools/' ) ); ?>">Browse All AI Tools</a></p>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php get_footer(); ?>
