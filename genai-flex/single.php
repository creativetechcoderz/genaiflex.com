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
            <span><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time></span>
          </div>
        </header>

        <div class="single-post-body">
          <?php if ( has_post_thumbnail() ) : ?>
            <div class="single-post-thumb">
              <?php the_post_thumbnail( 'large' ); ?>
            </div>
          <?php endif; ?>
          <?php the_content(); ?>
          <?php genai_flex_category_backlinks(); ?>

          <?php $gaf_guide_tools = genai_flex_tools_in_text( get_post_field( 'post_content', get_the_ID() ), 12 ); ?>
          <?php if ( $gaf_guide_tools ) : ?>
            <section class="gaf-guide-tools" aria-labelledby="gaf-guide-tools-title">
              <h2 id="gaf-guide-tools-title">AI Tools in This Guide</h2>
              <p>Plans, USD prices and who each tool suits, in the Gen AI Flex directory:</p>
              <ul>
                <?php foreach ( $gaf_guide_tools as $gaf_tool ) : ?>
                  <li><a href="<?php echo esc_url( get_permalink( $gaf_tool ) ); ?>"><?php echo esc_html( genai_flex_plain_text( get_the_title( $gaf_tool ) ) ); ?></a></li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>
        </div>

        <footer class="single-post-footer">
          <div class="post-tags">
            <?php the_tags( '<span>Tags: </span>', ', ' ); ?>
          </div>
        </footer>
      </article>

      <?php $author_bio = trim( (string) get_the_author_meta( 'description' ) ); ?>
      <?php if ( $author_bio ) : ?>
        <aside class="single-post-sidebar">
          <div class="author-box gaf-author-box">
            <?php echo get_avatar( get_the_author_meta( 'ID' ), 64, '', get_the_author(), [ 'loading' => 'lazy' ] ); ?>
            <div>
              <h2>About <?php the_author_posts_link(); ?></h2>
              <?php $gaf_job = genai_flex_author_job_title( get_the_author_meta( 'ID' ) ); ?>
              <?php if ( $gaf_job ) : ?><p class="gaf-author-job"><?php echo esc_html( $gaf_job ); ?></p><?php endif; ?>
              <p><?php echo esc_html( $author_bio ); ?></p>
            </div>
          </div>
        </aside>
      <?php endif; ?>

      <?php comments_template(); ?>
    <?php endwhile; endif; ?>
  </div>
</section>

<?php
get_footer();

