<?php
/**
 * Template Name: Tool Comparison
 */
get_header();
?>

<section class="section tool-comparison">
  <div class="container">
    <h1><?php the_title(); ?></h1>
    <p>Use this page to create comparison content between multiple AI tools. You can manually add comparison tables or use a plugin for structured comparisons.</p>

    <div class="page-content">
      <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
    </div>
  </div>
</section>

<?php
get_footer();

