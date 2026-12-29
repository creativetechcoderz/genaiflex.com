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
        <div class="gaf-news-layout">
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
            <?php $gaf_card = genai_flex_card_url( $id ); ?>
            <?php if ( $gaf_card ) : ?>
              <figure class="single-post-thumb gaf-news-card-image">
                <img src="<?php echo esc_url( $gaf_card ); ?>" alt="<?php echo esc_attr( genai_flex_plain_text( get_the_title() ) ); ?>" width="1200" height="675" loading="eager" fetchpriority="high" decoding="async" />
              </figure>
            <?php elseif ( has_post_thumbnail() ) : ?>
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

          </div>

          <?php if ( $author && $bio ) : ?>
            <aside class="author-box gaf-author-box">
              <?php echo get_avatar( $author->ID, 64, '', $author->display_name, [ 'loading' => 'lazy' ] ); ?>
              <div>
                <h2>About <a href="<?php echo esc_url( get_author_posts_url( $author->ID ) ); ?>"><?php echo esc_html( $author->display_name ); ?></a></h2>
                <?php $gaf_job = genai_flex_author_job_title( $author->ID ); ?>
                <?php if ( $gaf_job ) : ?><p class="gaf-author-job"><?php echo esc_html( $gaf_job ); ?></p><?php endif; ?>
                <p><?php echo esc_html( $bio ); ?></p>
              </div>
            </aside>
          <?php endif; ?>
        </article>

        <aside class="gaf-news-sidebar" aria-label="More from AI News">
          <?php if ( $tools ) : ?>
            <section class="gaf-side-box gaf-news-tools" aria-labelledby="gaf-tools-title">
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

          <?php
          $gaf_more_news = new WP_Query( [
              'post_type'      => 'ai_news',
              'post_status'    => 'publish',
              'posts_per_page' => 5,
              'post__not_in'   => [ $id ],
              'no_found_rows'  => true,
          ] );
          ?>
          <?php $gaf_related = genai_flex_related_news( $id, 4 ); ?>
          <?php if ( $gaf_related ) : ?>
            <section class="gaf-side-box gaf-news-latest gaf-news-related" aria-labelledby="gaf-related-title">
              <h2 id="gaf-related-title">Related Stories</h2>
              <ul>
                <?php foreach ( $gaf_related as $gaf_story ) : ?>
                  <li>
                    <a href="<?php echo esc_url( get_permalink( $gaf_story ) ); ?>"><?php echo esc_html( get_the_title( $gaf_story ) ); ?></a>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c', $gaf_story ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y', $gaf_story ) ); ?></time>
                  </li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>
          <section class="gaf-side-box gaf-news-latest" aria-labelledby="gaf-latest-title">
            <h2 id="gaf-latest-title">Latest AI News</h2>
            <?php if ( $gaf_more_news->have_posts() ) : ?>
              <ul>
                <?php while ( $gaf_more_news->have_posts() ) : $gaf_more_news->the_post(); ?>
                  <li>
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
                  </li>
                <?php endwhile; ?>
              </ul>
            <?php else : ?>
              <p>New stories are added every day.</p>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
            <a class="gaf-side-link" href="<?php echo esc_url( get_post_type_archive_link( 'ai_news' ) ); ?>">All AI news &rarr;</a>
          </section>

          <?php $gaf_topics = get_terms( [ 'taxonomy' => 'news_topic', 'hide_empty' => true ] ); ?>
          <?php if ( $gaf_topics && ! is_wp_error( $gaf_topics ) ) : ?>
            <section class="gaf-side-box" aria-labelledby="gaf-topics-title">
              <h2 id="gaf-topics-title">Topics</h2>
              <nav class="gaf-topic-chips gaf-side-chips">
                <?php foreach ( $gaf_topics as $gaf_term ) : ?>
                  <a href="<?php echo esc_url( get_term_link( $gaf_term ) ); ?>"<?php echo ( $topic && $topic->term_id === $gaf_term->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $gaf_term->name ); ?></a>
                <?php endforeach; ?>
              </nav>
            </section>
          <?php endif; ?>

          <section class="gaf-side-box gaf-side-cta">
            <h2>Compare AI tools</h2>
            <p>Plans, USD pricing and who each tool is for.</p>
            <a class="btn btn-primary" href="<?php echo esc_url( get_post_type_archive_link( 'ai_tool' ) ?: home_url( '/ai-tools/' ) ); ?>">Browse AI Tools</a>
          </section>
        </aside>
        </div>
      </div>
    </section>
    <?php
  endwhile;
endif;

get_footer();
