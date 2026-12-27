<?php
/**
 * Single AI Tool template
 */
get_header();

if ( have_posts() ) :
  while ( have_posts() ) :
    the_post();

    $price_type       = get_post_meta( get_the_ID(), 'price_type', true );
    $pricing_detail   = get_post_meta( get_the_ID(), 'pricing_detail', true );
    $official_url     = get_post_meta( get_the_ID(), 'official_url', true );
    $key_features     = get_post_meta( get_the_ID(), 'key_features', true );
    $use_cases_text   = get_post_meta( get_the_ID(), 'use_cases_text', true );
    $pros             = get_post_meta( get_the_ID(), 'pros', true );
    $cons             = get_post_meta( get_the_ID(), 'cons', true );
    $tool_host = $official_url ? wp_parse_url( $official_url, PHP_URL_HOST ) : '';
    $tool_favicon = $tool_host ? 'https://www.google.com/s2/favicons?domain=' . rawurlencode( $tool_host ) . '&sz=128' : '';
    ?>
    <article <?php post_class( 'single-tool' ); ?>>
      <header class="single-tool-header">
        <div class="container">
          <?php if ( $tool_favicon ) : ?>
            <img class="single-tool-logo" src="<?php echo esc_url( $tool_favicon ); ?>" alt="<?php echo esc_attr( get_the_title() . ' logo' ); ?>" width="80" height="80" loading="eager" decoding="async" />
          <?php endif; ?>
          <h1><?php the_title(); ?></h1>

          <p class="single-tool-summary">
            <?php echo esc_html( get_the_excerpt() ?: wp_trim_words( strip_shortcodes( get_the_content() ), 40 ) ); ?>
          </p>

          <div class="single-tool-meta">
            <?php if ( $price_type ) : ?>
              <span class="badge badge-price"><?php echo esc_html( ( $price_type === 'freemium' ? 'Freemium' : ( $price_type === 'free' ? 'Free' : 'Paid' ) ) ); ?></span>
            <?php endif; ?>

            <span class="badge badge-category">
              <?php
              $cats = get_the_terms( get_the_ID(), 'tool_category' );
              if ( $cats && ! is_wp_error( $cats ) ) {
                  echo esc_html( implode( ', ', wp_list_pluck( $cats, 'name' ) ) );
              }
              ?>
            </span>
          </div>

          <?php if ( $official_url ) : ?>
            <div class="single-tool-cta">
              <a class="btn btn-primary" href="<?php echo esc_url( $official_url ); ?>" target="_blank" rel="nofollow noopener">
                Visit Official Website
              </a>
            </div>
          <?php endif; ?>

          <p class="single-tool-disclaimer">
            Gen AI Flex does not own or operate this tool. All trademarks and rights belong to their respective owners.
          </p>
        </div>
      </header>

      <div class="container single-tool-body">
        <div class="single-tool-main">
          <section>
            <h2>Overview</h2>
            <?php the_content(); ?>
          </section>

          <?php if ( $key_features ) : ?>
            <section>
              <h2>Key Features</h2>
              <ul>
                <?php foreach ( preg_split( '/\r\n|\r|\n|~/', $key_features ) as $line ) :
                  if ( ! trim( $line ) ) continue; ?>
                  <li><?php echo esc_html( $line ); ?></li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>

          <?php if ( $use_cases_text ) : ?>
            <section>
              <h2>Use Cases</h2>
              <ul>
                <?php foreach ( preg_split( '/\r\n|\r|\n|~/', $use_cases_text ) as $line ) :
                  if ( ! trim( $line ) ) continue; ?>
                  <li><?php echo esc_html( $line ); ?></li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>

          <?php if ( $pros || $cons ) : ?>
            <section class="pros-cons">
              <div>
                <h2>Potential Strengths</h2>
                <ul>
                  <?php foreach ( preg_split( '/\r\n|\r|\n|~/', $pros ) as $line ) :
                    if ( ! trim( $line ) ) continue; ?>
                    <li><?php echo esc_html( $line ); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
              <div>
                <h2>Considerations</h2>
                <ul>
                  <?php foreach ( preg_split( '/\r\n|\r|\n|~/', $cons ) as $line ) :
                    if ( ! trim( $line ) ) continue; ?>
                    <li><?php echo esc_html( $line ); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </section>
          <?php endif; ?>

          <?php if ( $pricing_detail ) : ?>
            <section>
              <h2>Pricing</h2>
              <p><?php echo nl2br( esc_html( $pricing_detail ) ); ?></p>
            </section>
          <?php endif; ?>

          <section class="tool-faq">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-item">
              <h3>Who is <?php the_title(); ?> best for?</h3>
              <p><?php echo esc_html( get_the_excerpt() ?: 'Review the overview, listed features, use cases, and official website to decide whether this tool matches your needs.' ); ?></p>
            </div>
            <div class="faq-item">
              <h3>Is <?php the_title(); ?> free?</h3>
              <p>
                <?php
                if ( $price_type === 'free' ) {
                    echo 'Yes, it is free to use.';
                } else {
                    echo $price_type === 'freemium' ? 'A free tier and paid upgrades may be available. Check the official website for current limits and terms.' : ( $price_type === 'paid' ? 'This listing is marked as paid. Check the official website for current plans and billing terms.' : 'Check the official website for current access options and usage limits.' );
                }
                ?>
              </p>
            </div>
          </section>
        </div>

        <aside class="single-tool-sidebar">
          <section>
            <h2>Similar Tools</h2>
            <ul class="similar-tools">
              <?php
              $related = null;
              if ( ! empty( $cats ) && ! is_wp_error( $cats ) ) {
                  $related = new WP_Query( [
                      'post_type'      => 'ai_tool',
                      'posts_per_page' => 4,
                      'post__not_in'   => [ get_the_ID() ],
                      'tax_query'      => [
                          [
                              'taxonomy' => 'tool_category',
                              'field'    => 'term_id',
                              'terms'    => wp_list_pluck( $cats, 'term_id' ),
                          ],
                      ],
                  ] );
              }

              if ( $related && $related->have_posts() ) :
                  while ( $related->have_posts() ) :
                      $related->the_post(); ?>
                      <li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                  <?php endwhile;
                  wp_reset_postdata();
              else :
                  echo '<li>No similar tools listed yet.</li>';
              endif;
              ?>
            </ul>
          </section>
        </aside>
      </div>

      <?php
      // Schema: SoftwareApplication + FAQ
      $tool_schema = [
        '@context'     => 'https://schema.org',
        '@type'        => 'SoftwareApplication',
        'name'         => get_the_title(),
        'description'  => wp_strip_all_tags( get_the_excerpt() ),
        'applicationCategory' => 'AI Tool',
        'isAccessibleForFree' => in_array( $price_type, [ 'free', 'freemium' ], true ),
        'url'          => $official_url ?: get_permalink(),
      ];

      $faq_schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'FAQPage',
        'mainEntity' => [
          [
            '@type'          => 'Question',
            'name'           => 'Who is ' . get_the_title() . ' best for?',
            'acceptedAnswer' => [
              '@type' => 'Answer',
              'text'  => wp_strip_all_tags( get_the_excerpt() ?: 'Review the overview, listed features, use cases, and official website to decide whether this tool matches your needs.' ),
            ],
          ],
          [
            '@type'          => 'Question',
            'name'           => 'Is ' . get_the_title() . ' free?',
            'acceptedAnswer' => [
              '@type' => 'Answer',
              'text'  => $price_type === 'free'
                ? 'Yes, it is free to use.'
                : 'It offers a ' . esc_html( $price_type ?: 'custom' ) . ' pricing model. Check the official website for the latest details.',
            ],
          ],
        ],
      ];
      ?>
      <script type="application/ld+json">
        <?php echo wp_json_encode( $tool_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>
      </script>
      <script type="application/ld+json">
        <?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>
      </script>
    </article>
    <?php
  endwhile;
endif;

get_footer();

