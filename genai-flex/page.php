<?php
/**
 * Page template (About, Contact, Legal, etc.)
 */
get_header();
?>

<section class="section page-default">
  <div class="container">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <article <?php post_class(); ?>>
        <h1><?php the_title(); ?></h1>
        <div class="page-content">
          <?php the_content(); ?>
        </div>
      </article>
    <?php endwhile; endif; ?>
  </div>
</section>

<?php
get_footer();

