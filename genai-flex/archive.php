<?php
/**
 * Generic archive (blog listing, categories, tags)
 */
get_header();
global $wp_query;
$archive_description = get_the_archive_description();
?>

<section class="section archive-default">
  <div class="container">
    <header class="section-header">
      <p class="section-eyebrow"><?php echo is_author() ? 'AUTHOR' : 'EXPLORE THE LATEST'; ?></p>
      <h1><?php the_archive_title(); ?></h1>
      <?php if ( is_author() ) : ?>
        <?php genai_flex_author_bio_box(); ?>
      <?php elseif ( $archive_description ) : ?>
        <div class="archive-description"><?php echo wp_kses_post( $archive_description ); ?></div>
      <?php endif; ?>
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
        <nav class="pagination" aria-label="Archive pages">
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
        <h2>No posts found</h2>
        <p>Try the search or browse the latest AI tools and guides.</p>
        <?php get_search_form(); ?>
        <p><a class="btn btn-primary" href="<?php echo esc_url( genai_flex_tools_url() ); ?>">Browse AI Tools</a></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
