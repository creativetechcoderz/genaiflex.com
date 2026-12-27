<?php
/**
 * News story card, used in the news archive, topic pages and "More AI News".
 */
$topics = get_the_terms( get_the_ID(), 'news_topic' );
$topic  = ( $topics && ! is_wp_error( $topics ) ) ? $topics[0] : null;
$lead   = ! empty( $args['lead'] );
?>
<article <?php post_class( 'blog-card gaf-news-card' . ( $lead ? ' gaf-news-lead' : '' ) ); ?>>
  <?php if ( has_post_thumbnail() ) : ?>
    <a class="blog-card-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
      <?php the_post_thumbnail( 'medium_large', [ 'loading' => 'lazy' ] ); ?>
    </a>
  <?php endif; ?>
  <div class="gaf-news-card-meta">
    <?php if ( $topic ) : ?><span class="gaf-news-topic"><?php echo esc_html( $topic->name ); ?></span><?php endif; ?>
    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></time>
  </div>
  <h2 class="gaf-news-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
  <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), $lead ? 45 : 26 ) ); ?></p>
  <?php if ( $lead ) : ?>
    <a class="gaf-news-read" href="<?php the_permalink(); ?>">Read the story &rarr;</a>
  <?php endif; ?>
</article>
