<?php
/**
 * Accessible filters for the AI Tools archive.
 */
$price_type = isset( $_GET['price_type'] ) ? sanitize_text_field( wp_unslash( $_GET['price_type'] ) ) : '';
$sort       = isset( $_GET['sort'] ) ? sanitize_text_field( wp_unslash( $_GET['sort'] ) ) : 'newest';

$categories = get_terms( [ 'taxonomy' => 'tool_category', 'hide_empty' => false ] );
$use_cases  = get_terms( [ 'taxonomy' => 'use_case', 'hide_empty' => false ] );

$current_cat = isset( $_GET['tool_category'] ) ? (int) $_GET['tool_category'] : 0;
$current_uc  = isset( $_GET['use_case'] ) ? (int) $_GET['use_case'] : 0;
?>

<form class="tools-filters" method="get" role="search" aria-label="Filter AI tools">
  <div class="filters-row">
    <div class="filter-group">
      <label for="genai-tool-search">Search</label>
      <input id="genai-tool-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search tools..." />
    </div>

    <div class="filter-group">
      <label for="genai-tool-pricing">Pricing</label>
      <select id="genai-tool-pricing" name="price_type">
        <option value="">Any pricing</option>
        <option value="free" <?php selected( $price_type, 'free' ); ?>>Free plan available</option>
        <option value="freemium" <?php selected( $price_type, 'freemium' ); ?>>Freemium</option>
        <option value="paid" <?php selected( $price_type, 'paid' ); ?>>Paid</option>
      </select>
    </div>

    <div class="filter-group">
      <label for="genai-tool-category">Category</label>
      <select id="genai-tool-category" name="tool_category">
        <option value="">Any category</option>
        <?php if ( ! is_wp_error( $categories ) && is_array( $categories ) ) : ?>
          <?php foreach ( $categories as $cat ) : ?>
            <option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $current_cat, $cat->term_id ); ?>>
              <?php echo esc_html( $cat->name ); ?>
            </option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
    </div>

    <div class="filter-group">
      <label for="genai-tool-use-case">Use case</label>
      <select id="genai-tool-use-case" name="use_case">
        <option value="">Any use case</option>
        <?php if ( ! is_wp_error( $use_cases ) && is_array( $use_cases ) ) : ?>
          <?php foreach ( $use_cases as $uc ) : ?>
            <option value="<?php echo esc_attr( $uc->term_id ); ?>" <?php selected( $current_uc, $uc->term_id ); ?>>
              <?php echo esc_html( $uc->name ); ?>
            </option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
    </div>

    <div class="filter-group">
      <label for="genai-tool-sort">Sort by</label>
      <select id="genai-tool-sort" name="sort">
        <option value="newest" <?php selected( $sort, 'newest' ); ?>>Newest</option>
        <option value="name" <?php selected( $sort, 'name' ); ?>>Name A–Z</option>
      </select>
    </div>

    <div class="filter-group filter-actions">
      <button type="submit">Apply Filters</button>
      <a class="btn-reset" href="<?php echo esc_url( home_url( '/compare/tools/' ) ); ?>">Reset filters</a>
    </div>
  </div>
</form>
