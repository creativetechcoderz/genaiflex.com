<?php
/**
 * Tool card for lists/grids
 */
$price_type       = get_post_meta( get_the_ID(), 'price_type', true );
$official_url     = get_post_meta( get_the_ID(), 'official_url', true );
$tool_host = $official_url ? wp_parse_url( $official_url, PHP_URL_HOST ) : '';
$tool_favicon = $tool_host ? 'https://www.google.com/s2/favicons?domain=' . rawurlencode( $tool_host ) . '&sz=128' : '';
?>

<article <?php post_class( 'tool-card' ); ?>>
  <a class="tool-card-inner" href="<?php the_permalink(); ?>">
    <div class="tool-card-header">
      <?php if ( $tool_favicon ) : ?>
        <img class="tool-card-logo" src="<?php echo esc_url( $tool_favicon ); ?>" alt="<?php echo esc_attr( get_the_title() . ' logo' ); ?>" width="48" height="48" decoding="async" />
      <?php endif; ?>
      <div class="tool-card-title-wrap">
        <h2><?php the_title(); ?></h2>
        <?php if ( $price_type ) : ?>
          <span class="badge badge-price"><?php echo esc_html( $price_type === 'freemium' ? 'Freemium' : ( $price_type === 'free' ? 'Free' : 'Paid' ) ); ?></span>
        <?php endif; ?>
      </div>
    </div>

    <p class="tool-card-excerpt">
      <?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?>
    </p>

    <div class="tool-card-meta">
      <span class="tool-card-category">
        <?php
        $cats = get_the_terms( get_the_ID(), 'tool_category' );
        if ( $cats && ! is_wp_error( $cats ) ) {
            echo esc_html( $cats[0]->name );
        }
        ?>
      </span>

    </div>
  </a>

  <?php if ( $official_url ) : ?>
    <a class="btn btn-secondary tool-card-cta" href="<?php echo esc_url( $official_url ); ?>" target="_blank" rel="nofollow noopener">
      Visit Website
    </a>
  <?php endif; ?>
</article>

