<?php
/**
 * AI News listing (/news/) and news topic pages (/news-topic/{topic}/).
 */
get_header();
global $wp_query;

$is_topic = is_tax( 'news_topic' );
$current  = $is_topic ? get_queried_object() : null;
$topics   = get_terms( [ 'taxonomy' => 'news_topic', 'hide_empty' => true ] );
$paged    = max( 1, (int) get_query_var( 'paged' ) );
?>

<section class="section archive-default gaf-news-archive">
  <div class="container">
    <header class="section-header">
      <p class="section-eyebrow">AI NEWS · UPDATED DAILY</p>
      <?php if ( $is_topic ) : ?>
        <h1><?php echo esc_html( $current->name ); ?>: Latest AI News</h1>
        <?php if ( $current->description ) : ?>
          <div class="archive-description"><p><?php echo esc_html( $current->description ); ?></p></div>
        <?php endif; ?>
      <?php else : ?>
        <h1>Latest AI News</h1>
        <div class="archive-description">
          <p>One story a day on what changed in AI around the world: model launches, AI tool updates, funding, regulation and research. Every story links to its original sources and explains what it means for people who use these tools.</p>
        </div>
      <?php endif; ?>
    </header>

    <?php if ( ! is_wp_error( $topics ) && $topics ) : ?>
      <nav class="gaf-topic-chips" aria-label="News topics">
        <a href="<?php echo esc_url( get_post_type_archive_link( 'ai_news' ) ); ?>"<?php echo $is_topic ? '' : ' aria-current="page"'; ?>>All</a>
        <?php foreach ( $topics as $term ) : ?>
          <a href="<?php echo esc_url( get_term_link( $term ) ); ?>"<?php echo ( $current && $current->term_id === $term->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $term->name ); ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <?php if ( have_posts() ) : ?>
      <div class="post-grid gaf-news-grid">
        <?php $gaf_first = ( 1 === $paged ); ?>
        <?php while ( have_posts() ) : the_post(); ?>
          <?php get_template_part( 'template-parts/content', 'news-card', [ 'lead' => $gaf_first ] ); ?>
          <?php $gaf_first = false; ?>
        <?php endwhile; ?>
      </div>

      <?php if ( $wp_query->max_num_pages > 1 ) : ?>
        <nav class="pagination" aria-label="News pages">
          <?php
          echo wp_kses_post( paginate_links( [
              'total'     => (int) $wp_query->max_num_pages,
              'current'   => $paged,
              'prev_text' => '← Newer',
              'next_text' => 'Older →',
          ] ) );
          ?>
        </nav>
      <?php endif; ?>
    <?php else : ?>
      <div class="search-no-results">
        <h2>No stories yet</h2>
        <p>The first AI news stories are on their way. Meanwhile, browse the directory.</p>
        <p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/compare/tools/' ) ); ?>">Browse AI Tools</a></p>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php get_footer(); ?>
