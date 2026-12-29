<?php
/**
 * Single AI Tool template.
 * Sections only appear when their field has content, so nothing empty or invented is shown.
 * The schema at the end uses exactly the text and prices shown on the page.
 */
get_header();

if ( have_posts() ) :
  while ( have_posts() ) :
    the_post();

    $id              = get_the_ID();
    $title           = get_the_title();
    $price_type      = (string) get_post_meta( $id, 'price_type', true );
    $official_url    = (string) get_post_meta( $id, 'official_url', true );
    $company         = (string) get_post_meta( $id, 'company', true );
    $platforms       = (string) get_post_meta( $id, 'platforms', true );
    $verdict         = (string) get_post_meta( $id, 'verdict', true );
    $best_for        = genai_flex_lines( get_post_meta( $id, 'best_for', true ) );
    $not_for         = genai_flex_lines( get_post_meta( $id, 'not_for', true ) );
    $hands_on        = (string) get_post_meta( $id, 'hands_on', true );
    $key_features    = genai_flex_lines( get_post_meta( $id, 'key_features', true ) );
    $use_cases       = genai_flex_lines( get_post_meta( $id, 'use_cases_text', true ) );
    $pros            = genai_flex_lines( get_post_meta( $id, 'pros', true ) );
    $cons            = genai_flex_lines( get_post_meta( $id, 'cons', true ) );
    $pricing_rows    = genai_flex_pricing_rows( get_post_meta( $id, 'pricing_plans', true ) );
    $pricing_detail  = (string) get_post_meta( $id, 'pricing_detail', true );
    $pricing_source  = (string) get_post_meta( $id, 'pricing_source', true );
    $pricing_checked = (string) get_post_meta( $id, 'pricing_checked', true );
    $faq_pairs       = genai_flex_faq_pairs( get_post_meta( $id, 'tool_faq', true ) );
    $cats            = get_the_terms( $id, 'tool_category' );
    $summary         = get_the_excerpt() ?: wp_trim_words( strip_shortcodes( get_the_content() ), 40 );

    $price_label = [ 'free' => 'Free', 'freemium' => 'Freemium', 'paid' => 'Paid' ][ $price_type ] ?? '';
    $checked_label = $pricing_checked ? date_i18n( 'F j, Y', strtotime( $pricing_checked ) ) : '';

    $tool_host    = $official_url ? wp_parse_url( $official_url, PHP_URL_HOST ) : '';
    $tool_favicon = $tool_host ? 'https://www.google.com/s2/favicons?domain=' . rawurlencode( $tool_host ) . '&sz=128' : '';

    // Starting price from the visible table (lowest paid plan), for the quick facts box and schema.
    $amounts = [];
    foreach ( $pricing_rows as $row ) {
        $amount = genai_flex_price_amount( $row['price'] );
        if ( null !== $amount ) {
            $amounts[] = $amount;
        }
    }
    $paid_amounts   = array_filter( $amounts, function ( $a ) { return $a > 0; } );
    $starting_price = $paid_amounts ? min( $paid_amounts ) : null;

    // FAQs: the editor's own, or two standard questions built from the fields.
    if ( ! $faq_pairs ) {
        // Only from the "Best for" field: repeating the summary as an FAQ answer adds nothing.
        $who = $best_for ? rtrim( implode( '. ', array_map( function ( $l ) { return rtrim( $l, '.' ); }, $best_for ) ) ) . '.' : '';
        if ( 'free' === $price_type ) {
            $is_free = 'Yes. ' . $title . ' is free to use.';
        } elseif ( 'freemium' === $price_type ) {
            $is_free = $starting_price
                ? 'There is a free plan with limits. Paid plans start at $' . genai_flex_format_usd( $starting_price ) . ' a month' . ( $checked_label ? ' (checked ' . $checked_label . ')' : '' ) . '.'
                : 'There is a free plan with limits, and paid plans for more usage and features.';
        } elseif ( 'paid' === $price_type ) {
            $is_free = $starting_price
                ? 'No. Paid plans start at $' . genai_flex_format_usd( $starting_price ) . ' a month' . ( $checked_label ? ' (checked ' . $checked_label . ')' : '' ) . '.'
                : 'No. ' . $title . ' requires a paid plan.';
        } else {
            $is_free = '';
        }
        $faq_pairs = array_values( array_filter( [
            $who ? [ 'q' => 'Who is ' . $title . ' best for?', 'a' => $who ] : null,
            $is_free ? [ 'q' => 'Is ' . $title . ' free?', 'a' => $is_free ] : null,
        ] ) );
    }

    $related_news   = genai_flex_news_for_tool( get_post_field( 'post_name', $id ), 6 );
    $related_guides = genai_flex_guides_for_tool( $id, 3 );
    $author_id      = (int) get_post_field( 'post_author', $id );
    $author_bio     = $author_id ? trim( (string) get_the_author_meta( 'description', $author_id ) ) : '';
    ?>
    <article <?php post_class( 'single-tool' ); ?>>
      <header class="single-tool-header">
        <div class="container">
          <?php if ( $tool_favicon ) : ?>
            <img class="single-tool-logo" src="<?php echo esc_url( $tool_favicon ); ?>" alt="<?php echo esc_attr( $title . ' logo' ); ?>" width="80" height="80" loading="eager" decoding="async" />
          <?php endif; ?>
          <h1><?php echo esc_html( $title ); ?></h1>

          <p class="single-tool-summary"><?php echo esc_html( $summary ); ?></p>

          <div class="single-tool-meta">
            <?php if ( $price_label ) : ?>
              <span class="badge badge-price"><?php echo esc_html( $price_label ); ?></span>
            <?php endif; ?>
            <?php if ( $cats && ! is_wp_error( $cats ) ) : ?>
              <?php foreach ( $cats as $cat ) : ?>
                <a class="badge badge-category" href="<?php echo esc_url( get_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <?php if ( $official_url ) : ?>
            <div class="single-tool-cta">
              <a class="btn btn-primary" href="<?php echo esc_url( $official_url ); ?>" target="_blank" rel="nofollow noopener">
                Visit Official Website
              </a>
            </div>
          <?php endif; ?>

          <p class="single-tool-disclaimer">
            <?php if ( $author_bio ) : ?>
              By <a href="<?php echo esc_url( get_author_posts_url( $author_id ) ); ?>" rel="author"><?php echo esc_html( get_the_author_meta( 'display_name', $author_id ) ); ?></a><?php $gaf_job = genai_flex_author_job_title( $author_id ); echo $gaf_job ? ', ' . esc_html( $gaf_job ) : ''; ?>.
            <?php endif; ?>
            Updated <time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( get_the_modified_date( 'F j, Y' ) ); ?></time>.
            <?php if ( $checked_label ) : ?>
              Pricing checked <time datetime="<?php echo esc_attr( $pricing_checked ); ?>"><?php echo esc_html( $checked_label ); ?></time>.
            <?php endif; ?>
            Gen AI Flex does not own or operate this tool. All trademarks belong to their respective owners.
          </p>
        </div>
      </header>

      <div class="container single-tool-body">
        <div class="single-tool-main">

          <?php if ( $verdict || $best_for || $not_for ) : ?>
            <section class="gaf-verdict" aria-labelledby="gaf-verdict-title">
              <h2 id="gaf-verdict-title">Our Verdict</h2>
              <?php if ( $verdict ) : ?>
                <p class="gaf-verdict-text"><?php echo nl2br( esc_html( $verdict ) ); ?></p>
              <?php endif; ?>
              <?php if ( $best_for || $not_for ) : ?>
                <div class="gaf-fit-grid">
                  <?php if ( $best_for ) : ?>
                    <div class="gaf-fit gaf-fit-yes">
                      <h3>Best for</h3>
                      <ul><?php foreach ( $best_for as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
                    </div>
                  <?php endif; ?>
                  <?php if ( $not_for ) : ?>
                    <div class="gaf-fit gaf-fit-no">
                      <h3>Not ideal for</h3>
                      <ul><?php foreach ( $not_for as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </section>
          <?php endif; ?>

          <section>
            <h2>Overview</h2>
            <?php the_content(); ?>
          </section>

          <?php if ( $hands_on ) : ?>
            <section class="gaf-hands-on">
              <h2>From Our Testing</h2>
              <?php echo wpautop( esc_html( $hands_on ) ); ?>
            </section>
          <?php endif; ?>

          <?php if ( $key_features ) : ?>
            <section>
              <h2>Key Features</h2>
              <ul><?php foreach ( $key_features as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
            </section>
          <?php endif; ?>

          <?php if ( $use_cases ) : ?>
            <section>
              <h2>Use Cases</h2>
              <ul><?php foreach ( $use_cases as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
            </section>
          <?php endif; ?>

          <?php if ( $pros || $cons ) : ?>
            <section class="pros-cons">
              <?php if ( $pros ) : ?>
                <div>
                  <h2>Strengths</h2>
                  <ul><?php foreach ( $pros as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
                </div>
              <?php endif; ?>
              <?php if ( $cons ) : ?>
                <div>
                  <h2>Considerations</h2>
                  <ul><?php foreach ( $cons as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
                </div>
              <?php endif; ?>
            </section>
          <?php endif; ?>

          <?php if ( $pricing_rows || $pricing_detail ) : ?>
            <section class="gaf-pricing">
              <h2><?php echo esc_html( $title ); ?> Pricing</h2>
              <?php if ( $pricing_rows ) : ?>
                <div class="gaf-table-wrap">
                  <table class="gaf-pricing-table">
                    <thead><tr><th scope="col">Plan</th><th scope="col">Price (USD)</th><th scope="col">What you get</th></tr></thead>
                    <tbody>
                      <?php foreach ( $pricing_rows as $row ) : ?>
                        <tr>
                          <th scope="row"><?php echo esc_html( $row['plan'] ); ?></th>
                          <td><?php echo esc_html( $row['price'] ); ?></td>
                          <td><?php echo esc_html( $row['notes'] ); ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php endif; ?>
              <?php if ( $pricing_detail ) : ?>
                <p><?php echo nl2br( esc_html( $pricing_detail ) ); ?></p>
              <?php endif; ?>
              <?php if ( $pricing_source || $checked_label ) : ?>
                <p class="gaf-source-note">
                  <?php if ( $checked_label ) : ?>Prices checked <?php echo esc_html( $checked_label ); ?>.<?php endif; ?>
                  <?php if ( $pricing_source ) : ?>Source: <a href="<?php echo esc_url( $pricing_source ); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html( $title ); ?> official pricing page</a>.<?php endif; ?>
                  Prices can differ by country, taxes and billing period.
                </p>
              <?php endif; ?>
            </section>
          <?php endif; ?>

          <?php if ( $faq_pairs ) : ?>
            <section class="tool-faq">
              <h2>Frequently Asked Questions</h2>
              <?php foreach ( $faq_pairs as $pair ) : ?>
                <div class="faq-item">
                  <h3><?php echo esc_html( $pair['q'] ); ?></h3>
                  <p><?php echo esc_html( $pair['a'] ); ?></p>
                </div>
              <?php endforeach; ?>
            </section>
          <?php endif; ?>
        </div>

        <aside class="single-tool-sidebar">
          <section class="gaf-facts">
            <h2>Quick Facts</h2>
            <dl>
              <?php if ( $company ) : ?><dt>Made by</dt><dd><?php echo esc_html( $company ); ?></dd><?php endif; ?>
              <?php if ( $price_label ) : ?><dt>Pricing model</dt><dd><?php echo esc_html( $price_label ); ?></dd><?php endif; ?>
              <?php if ( null !== $starting_price ) : ?><dt>Paid plans from</dt><dd>$<?php echo esc_html( genai_flex_format_usd( $starting_price ) ); ?>/month</dd><?php endif; ?>
              <?php if ( $platforms ) : ?><dt>Platforms</dt><dd><?php echo esc_html( $platforms ); ?></dd><?php endif; ?>
              <?php if ( $checked_label ) : ?><dt>Last checked</dt><dd><?php echo esc_html( $checked_label ); ?></dd><?php endif; ?>
              <?php if ( $tool_host ) : ?><dt>Website</dt><dd><a href="<?php echo esc_url( $official_url ); ?>" target="_blank" rel="nofollow noopener"><?php echo esc_html( preg_replace( '/^www\./', '', $tool_host ) ); ?></a></dd><?php endif; ?>
            </dl>
          </section>

          <?php $gaf_cmp = function_exists( 'genai_flex_comparison_links' ) ? genai_flex_comparison_links( get_post_field( 'post_name', $id ) ) : []; ?>
          <?php if ( $gaf_cmp ) : ?>
            <section class="gaf-compare-box">
              <h2>Compare</h2>
              <ul class="similar-tools">
                <?php foreach ( $gaf_cmp as $gaf_c ) : ?>
                  <li><a href="<?php echo esc_url( $gaf_c['url'] ); ?>"><?php echo esc_html( $gaf_c['title'] ); ?></a></li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>

          <section>
            <h2>Similar Tools</h2>
            <ul class="similar-tools">
              <?php
              $related = null;
              if ( $cats && ! is_wp_error( $cats ) ) {
                  $related = new WP_Query( [
                      'post_type'      => 'ai_tool',
                      'posts_per_page' => 5,
                      'post__not_in'   => [ $id ],
                      'no_found_rows'  => true,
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
                  echo '<li><a href="' . esc_url( get_post_type_archive_link( 'ai_tool' ) ) . '">Browse all AI tools</a></li>';
              endif;
              ?>
            </ul>
          </section>

          <?php if ( $related_guides ) : ?>
            <section class="gaf-tool-guides">
              <h2>Guides That Mention <?php echo esc_html( $title ); ?></h2>
              <ul class="similar-tools">
                <?php foreach ( $related_guides as $guide ) : ?>
                  <li><a href="<?php echo esc_url( get_permalink( $guide ) ); ?>"><?php echo esc_html( get_the_title( $guide ) ); ?></a></li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>

          <?php if ( $related_news ) : ?>
            <section class="gaf-tool-news">
              <h2><?php echo esc_html( $title ); ?> News</h2>
              <ul class="similar-tools">
                <?php foreach ( $related_news as $story ) : ?>
                  <li>
                    <a href="<?php echo esc_url( get_permalink( $story ) ); ?>"><?php echo esc_html( get_the_title( $story ) ); ?></a>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c', $story ) ); ?>"><?php echo esc_html( get_the_date( 'M j, Y', $story ) ); ?></time>
                  </li>
                <?php endforeach; ?>
              </ul>
            </section>
          <?php endif; ?>
        </aside>
      </div>

      <?php
      $tool_schema = [
          '@context'            => 'https://schema.org',
          '@type'               => 'SoftwareApplication',
          'name'                => genai_flex_plain_text( $title ),
          'description'         => genai_flex_plain_text( $summary ),
          'applicationCategory' => genai_flex_application_category( $cats ),
          'operatingSystem'     => $platforms ?: 'Web',
          'url'                 => $official_url ?: get_permalink(),
      ];
      if ( $company ) {
          $tool_schema['publisher'] = [ '@type' => 'Organization', 'name' => $company ];
      }
      if ( $amounts ) {
          $tool_schema['offers'] = [
              '@type'         => 'AggregateOffer',
              'priceCurrency' => 'USD',
              'lowPrice'      => min( $amounts ),
              'highPrice'     => max( $amounts ),
              'offerCount'    => count( $amounts ),
          ];
      }

      $faq_schema = null;
      if ( $faq_pairs ) {
          $faq_schema = [
              '@context'   => 'https://schema.org',
              '@type'      => 'FAQPage',
              'mainEntity' => array_map( function ( $pair ) {
                  return [
                      '@type'          => 'Question',
                      'name'           => genai_flex_plain_text( $pair['q'] ),
                      'acceptedAnswer' => [ '@type' => 'Answer', 'text' => genai_flex_plain_text( $pair['a'] ) ],
                  ];
              }, $faq_pairs ),
          ];
      }
      ?>
      <script type="application/ld+json"><?php echo wp_json_encode( $tool_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
      <?php if ( $faq_schema ) : ?>
      <script type="application/ld+json"><?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
      <?php endif; ?>
    </article>
    <?php
  endwhile;
endif;

get_footer();
