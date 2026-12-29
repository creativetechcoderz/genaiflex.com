<?php
/**
 * Taxonomy archive for Tool Category
 */
get_header();
?>

<section class="section taxonomy-archive">
  <div class="container">
    <header class="section-header">
      <h1><?php echo esc_html( genai_flex_term_heading() ); ?></h1>
      <?php
      $term_description = term_description();
      if ( $term_description ) :
        echo wp_kses_post( $term_description );
      endif;
      ?>
    </header>

    <div class="tool-grid">
      <?php
      if ( have_posts() ) :
        while ( have_posts() ) :
          the_post();
          get_template_part( 'template-parts/content', 'tool-card' );
        endwhile;
      else :
        echo '<p>No tools found in this category.</p>';
      endif;
      ?>
    </div>

    <?php if ( $GLOBALS['wp_query']->max_num_pages > 1 ) : ?>
      <nav class="pagination" aria-label="Category pages">
        <?php
        echo paginate_links( [
          'total'     => (int) $GLOBALS['wp_query']->max_num_pages,
          'current'   => max( 1, (int) get_query_var( 'paged' ) ),
          'prev_text' => '← Previous',
          'next_text' => 'Next →',
        ] );
        ?>
      </nav>
    <?php endif; ?>

    <?php genai_flex_category_reading_box( get_queried_object() ); ?>
  </div>
</section>

<?php
get_footer();
