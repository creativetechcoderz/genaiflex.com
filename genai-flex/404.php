<?php
/**
 * 404 template for Gen AI Flex.
 */
get_header();
?>
<section class="section section-404">
    <div class="container">
      <p class="section-eyebrow">404 · PAGE NOT FOUND</p>
      <h1>We couldn't find that page.</h1>
      <p>The link may be outdated, or the page may have moved. Try searching the directory or browse the latest AI tools.</p>
      <div class="section-404-actions">
        <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/compare/tools/' ) ); ?>">Browse AI Tools</a>
        <a class="btn btn-secondary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to Home</a>
      </div>
      <div class="section-404-search">
        <?php get_search_form(); ?>
      </div>
    </div>
  </section>
<?php get_footer(); ?>
