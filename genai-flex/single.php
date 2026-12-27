<?php
/**
 * Single blog post
 */
get_header();
?>

<section class="section single-post">
  <div class="container">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <article <?php post_class(); ?>>
        <header class="single-post-header">
          <h1><?php the_title(); ?></h1>
          <div class="single-post-meta">
            <span>By <?php the_author_posts_link(); ?></span>
            <span>•</span>
            <span><?php echo get_the_date(); ?></span>
          </div>
        </header>

        <div class="single-post-body">
          <?php if ( has_post_thumbnail() ) : ?>
            <div class="single-post-thumb">
              <?php the_post_thumbnail( 'large' ); ?>
            </div>
          <?php endif; ?>
          <?php the_content(); ?>
        </div>

        <footer class="single-post-footer">
          <div class="post-tags">
            <?php the_tags( '<span>Tags: </span>', ', ' ); ?>
          </div>
        </footer>
      </article>

      <aside class="single-post-sidebar">
        <div class="author-box">
          <h2>About the Author</h2>
          <p><?php the_author_meta( 'description' ); ?></p>
        </div>
      </aside>

      <?php comments_template(); ?>
    <?php endwhile; endif; ?>
  </div>
</section>

<?php
get_footer();

