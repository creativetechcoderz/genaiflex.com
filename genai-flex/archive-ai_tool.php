<?php
/**
 * Archive for AI Tools with filters.
 */
get_header();

$price_type  = isset( $_GET['price_type'] ) ? sanitize_text_field( wp_unslash( $_GET['price_type'] ) ) : '';
$category    = isset( $_GET['tool_category'] ) ? (int) $_GET['tool_category'] : 0;
$use_case_id = isset( $_GET['use_case'] ) ? (int) $_GET['use_case'] : 0;
$sort        = isset( $_GET['sort'] ) ? sanitize_text_field( wp_unslash( $_GET['sort'] ) ) : 'newest';

$meta_query = [];
if ( $price_type === 'free' ) {
    $meta_query[] = [
        'relation' => 'OR',
        [ 'key' => 'price_type', 'value' => 'free', 'compare' => '=' ],
        [ 'key' => 'price_type', 'value' => 'freemium', 'compare' => '=' ],
    ];
} elseif ( $price_type ) {
    $meta_query[] = [
        'key'   => 'price_type',
        'value' => $price_type,
    ];
}

$tax_query = [ 'relation' => 'AND' ];
if ( $category ) {
    $tax_query[] = [
        'taxonomy' => 'tool_category',
        'field'    => 'term_id',
        'terms'    => $category,
    ];
}
if ( $use_case_id ) {
    $tax_query[] = [
        'taxonomy' => 'use_case',
        'field'    => 'term_id',
        'terms'    => $use_case_id,
    ];
}

$order_args = [];
if ( $sort === 'newest' ) {
    $order_args = [ 'orderby' => 'date', 'order' => 'DESC' ];
} elseif ( $sort === 'name' ) {
    $order_args = [ 'orderby' => 'title', 'order' => 'ASC' ];
} else {
    $order_args = [

        'orderby'  => 'date',
        'order'    => 'DESC',
    ];
}

$paged = get_query_var( 'paged' ) ? (int) get_query_var( 'paged' ) : 1;

$query = new WP_Query( array_merge( [
    'post_type'      => 'ai_tool',
    'posts_per_page' => 20,
    'paged'          => $paged,
    's'              => get_search_query(),
    'meta_query'     => $meta_query ?: [],
    'tax_query'      => count( $tax_query ) > 1 ? $tax_query : [],
], $order_args ) );
?>

<section class="section section-tools-archive">
  <div class="container">
    <header class="section-header">
      <h1>AI Tools Directory<?php echo $paged > 1 ? ' &ndash; Page ' . (int) $paged : ''; ?></h1>
      <p>Filter by category, pricing, and use case to find the right AI tool.</p>
    </header>

    <?php if ( 1 === $paged ) { genai_flex_category_nav(); } ?>

    <?php get_template_part( 'template-parts/filters', 'tools' ); ?>

    <div class="tool-grid">
      <?php
      if ( $query->have_posts() ) :
        while ( $query->have_posts() ) :
          $query->the_post();
          get_template_part( 'template-parts/content', 'tool-card' );
        endwhile;
      else :
        echo '<p>No tools match your filters yet.</p>';
      endif;
      ?>
    </div>

    <div class="pagination">
      <?php
      echo paginate_links( [
        'total'   => $query->max_num_pages,
        'current' => $paged,
      ] );
      ?>
    </div>
  </div>
</section>

<?php
wp_reset_postdata();
get_footer();

