<?php
/**
 * Single AI News story.
 */
get_header();

if ( have_posts() ) :
  while ( have_posts() ) :
    the_post();
    $id       = get_the_ID();
    $topics   = get_the_terms( $id, 'news_topic' );
    $topic    = ( $topics && ! is_wp_error( $topics ) ) ? $topics[0] : null;
    $sources  = genai_flex_news_sources( $id );
    $tools    = genai_flex_news_related_tools( $id );
    $dateline = (string) get_post_meta( $id, 'news_dateline', true );
    $author   = get_userdata( (int) get_post_field( 'post_author', $id ) );
    $bio      = $author ? trim( (string) get_the_author_meta( 'description', $author->ID ) ) : '';
    ?>
    <section class="section single-post gaf-news-single">
      <div class="container">
        <article <?php post_class( 'gaf-news-article' ); ?>>
          <header class="single-post-header">
            <?php if ( $topic ) : ?>
              <a class="gaf-news-topic" href="<?php echo esc_url( get_term_link( $topic ) ); ?>"><?php echo esc_html( $topic->name ); ?></a>
            <?php endif; ?>
            <h1><?php the_title(); ?></h1>
            <?php if ( has_excerpt() ) : ?>
              <p class="gaf-news-deck"><?php echo esc_html( get_the_excerpt() ); ?></p>
            <?php endif; ?>
            <div class="single-post-meta gaf-news-meta">
              <?php if ( $author ) : ?>
                <span>By <a href="<?php echo esc_url( get_author_posts_url( $author->ID ) ); ?>" rel="author"><?php echo esc_html( $author->display_name ); ?></a></span>
                <span aria-hidden="true">•</span>
              <?php endif; ?>
              <?php if ( $dateline ) : ?>
                <span class="gaf-news-dateline"><?php echo esc_html( $dateline ); ?></span>
                <span aria-hidden="true">•</span>
              <?php endif; ?>
              <span>Published <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time></span>
              <?php if ( genai_flex_news_was_updated() ) : ?>
                <span aria-hidden="true">•</span>
                <span>Updated <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'F j, Y' ) ); ?></time></span>
              <?php endif; ?>
            </div>
          </header>

          <div class="single-post-body">
            <?php if ( has_post_thumbnail() ) : ?>
              <figure class="single-post-thumb">
                <?php the_post_thumbnail( 'large', [ 'loading' => 'eager', 'fetchpriority' => 'high' ] ); ?>
                <?php $caption = get_the_post_thumbnail_caption(); ?>
                <?php if ( $caption ) : ?>
                  <figcaption><?php echo esc_html( $caption ); ?></figcaption>
                <?php endif; ?>
              </figure>
            <?php endif; ?>

            <?php the_content(); ?>

            <?php if ( $sources ) : ?>
              <section class="gaf-news-sources" aria-labelledby="gaf-sources-title">
                <h2 id="gaf-sources-title">Sources</h2>
                <ol>
                  <?php foreach ( $sources as $source ) : ?>
                    <li><a href="<?php echo esc_url( $source['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $source['name'] ); ?></a></li>
                  <?php endforeach; ?>
                </ol>
              </section>
            <?php endif; ?>

            <?php if ( $tools ) : ?>
              <section class="gaf-news-tools" aria-labelledby="gaf-tools-title">
                <h2 id="gaf-tools-title">Tools in This Story</h2>
                <ul>
                  <?php foreach ( $tools as $tool ) : ?>
                    <li>
                      <a href="<?php echo esc_url( get_permalink( $tool ) ); ?>"><?php echo esc_html( get_the_title( $tool ) ); ?></a>
                      <span><?php echo esc_html( wp_trim_words( get_the_excerpt( $tool ), 14 ) ); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </section>
            <?php endif; ?>
          </div>

          <?php if ( $author && $bio ) : ?>
            <aside class="author-box gaf-author-box">
              <?php echo get_avatar( $author->ID, 64, '', '', [ 'loading' => 'lazy' ] ); ?>
              <div>
                <h2>About <a href="<?php echo esc_url( get_author_posts_url( $author->ID ) ); ?>"><?php echo esc_html( $author->display_name ); ?></a></h2>
                <p><?php echo esc_html( $bio ); ?></p>
              </div>
            </aside>
          <?php endif; ?>
        </article>

        <?php
        $gaf_more_news = new WP_Query( [
            'post_type'      => 'ai_news',
            'post_status'    => 'publish',
            'posts_per_page' => 3,
            'post__not_in'   => [ $id ],
            'no_found_rows'  => true,
        ] );
        if ( $gaf_more_news->have_posts() ) : ?>
          <section class="gaf-news-more" aria-labelledby="gaf-more-title">
            <h2 id="gaf-more-title">More AI News</h2>
            <div class="post-grid">
              <?php while ( $gaf_more_news->have_posts() ) : $gaf_more_news->the_post(); ?>
                <?php get_template_part( 'template-parts/content', 'news-card' ); ?>
              <?php endwhile; ?>
            </div>
            <p><a class="btn btn-primary" href="<?php echo esc_url( get_post_type_archive_link( 'ai_news' ) ); ?>">All AI news</a></p>
          </section>
        <?php endif;
        wp_reset_postdata(); ?>
      </div>
    </section>
    <?php
  endwhile;
endif;

get_footer();
