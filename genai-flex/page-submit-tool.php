<?php
/**
 * Template Name: Submit AI Tool
 * Description: Public AI tool submission form with moderation before publication.
 */

get_header();

$submit_success = false;
$submit_errors  = [];

if ( 'POST' === $_SERVER['REQUEST_METHOD'] && isset( $_POST['genai_submit_tool_nonce'] ) ) {
    $nonce = sanitize_text_field( wp_unslash( $_POST['genai_submit_tool_nonce'] ) );

    if ( ! wp_verify_nonce( $nonce, 'genai_submit_tool' ) ) {
        $submit_errors[] = 'Your session could not be verified. Please refresh the page and try again.';
    } elseif ( ! empty( $_POST['company_website'] ) ) {
        // Honeypot field: real visitors should leave this empty.
        $submit_errors[] = 'We could not accept this submission. Please try again.';
    } else {
        $tool_name   = isset( $_POST['tool_name'] ) ? sanitize_text_field( wp_unslash( $_POST['tool_name'] ) ) : '';
        $tool_url    = isset( $_POST['tool_url'] ) ? esc_url_raw( trim( wp_unslash( $_POST['tool_url'] ) ) ) : '';
        $category_id = isset( $_POST['tool_category'] ) ? absint( $_POST['tool_category'] ) : 0;
        $price_type  = isset( $_POST['price_type'] ) ? sanitize_key( wp_unslash( $_POST['price_type'] ) ) : '';
        $description = isset( $_POST['description'] ) ? sanitize_textarea_field( wp_unslash( $_POST['description'] ) ) : '';
        $your_name   = isset( $_POST['your_name'] ) ? sanitize_text_field( wp_unslash( $_POST['your_name'] ) ) : '';
        $your_email  = isset( $_POST['your_email'] ) ? sanitize_email( wp_unslash( $_POST['your_email'] ) ) : '';

        if ( '' === $tool_name ) {
            $submit_errors[] = 'Please enter the AI tool name.';
        } elseif ( strlen( $tool_name ) > 120 ) {
            $submit_errors[] = 'Please keep the tool name under 120 characters.';
        }

        $url_parts = wp_parse_url( $tool_url );
        if ( ! $tool_url || ! is_array( $url_parts ) || empty( $url_parts['host'] ) || empty( $url_parts['scheme'] ) || ! in_array( strtolower( $url_parts['scheme'] ), [ 'http', 'https' ], true ) ) {
            $submit_errors[] = 'Please enter a valid official website URL beginning with https:// or http://.';
        }

        $category = $category_id ? get_term( $category_id, 'tool_category' ) : false;
        if ( ! $category || is_wp_error( $category ) ) {
            $submit_errors[] = 'Please select a category from the list.';
        }

        if ( ! in_array( $price_type, [ 'free', 'freemium', 'paid' ], true ) ) {
            $submit_errors[] = 'Please select the tool pricing type.';
        }

        if ( strlen( $description ) < 30 ) {
            $submit_errors[] = 'Please add a short description of at least 30 characters.';
        }

        if ( ! $your_name ) {
            $submit_errors[] = 'Please enter your name.';
        }

        if ( ! $your_email || ! is_email( $your_email ) ) {
            $submit_errors[] = 'Please enter a valid email address.';
        }

        if ( empty( $_POST['submission_consent'] ) || '1' !== sanitize_text_field( wp_unslash( $_POST['submission_consent'] ) ) ) {
            $submit_errors[] = 'Please confirm the submission declaration before sending your tool for review.';
        }

        if ( ! $submit_errors ) {
            $duplicate = get_posts( [
                'post_type'      => 'ai_tool',
                'post_status'    => [ 'publish', 'pending', 'draft', 'private' ],
                'posts_per_page' => 1,
                'fields'         => 'ids',
                'meta_query'     => [
                    [
                        'key'     => 'official_url',
                        'value'   => $tool_url,
                        'compare' => '=',
                    ],
                ],
            ] );

            if ( $duplicate ) {
                $submit_errors[] = 'This website URL is already listed or awaiting review. Please check the directory before submitting it again.';
            } else {
                $post_id = wp_insert_post( [
                    'post_type'      => 'ai_tool',
                    'post_status'    => 'pending',
                    'post_title'     => $tool_name,
                    'post_content'   => $description,
                    'post_excerpt'   => $description,
                    'comment_status' => 'closed',
                    'ping_status'    => 'closed',
                ], true );

                if ( is_wp_error( $post_id ) ) {
                    $submit_errors[] = 'We could not save your submission just now. Please try again later.';
                } else {
                    update_post_meta( $post_id, 'official_url', $tool_url );
                    update_post_meta( $post_id, 'price_type', $price_type );
                    update_post_meta( $post_id, '_genai_submitter_name', $your_name );
                    update_post_meta( $post_id, '_genai_submitter_email', $your_email );
                    update_post_meta( $post_id, '_genai_submission_received', current_time( 'mysql' ) );
                    wp_set_object_terms( $post_id, [ $category_id ], 'tool_category', false );

                    $admin_email = sanitize_email( get_option( 'admin_email' ) );
                    if ( $admin_email && is_email( $admin_email ) ) {
                        $subject = sprintf( '[Gen AI Flex] Tool awaiting review: %s', $tool_name );
                        $body  = "A new AI tool submission is waiting for review. It has NOT been published.\n\n";
                        $body .= "Tool: {$tool_name}\n";
                        $body .= "Official website: {$tool_url}\n";
                        $body .= "Category: " . $category->name . "\n";
                        $body .= "Pricing: {$price_type}\n";
                        $body .= "Submitted by: {$your_name} ({$your_email})\n\n";
                        $body .= "Review in WordPress: " . admin_url( 'post.php?post=' . $post_id . '&action=edit' ) . "\n";
                        wp_mail( $admin_email, $subject, $body, [ 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $your_email ] );
                    }

                    $submit_success = true;
                }
            }
        }
    }
}

$tool_categories = get_terms( [
    'taxonomy'   => 'tool_category',
    'hide_empty' => false,
    'orderby'    => 'name',
    'order'      => 'ASC',
] );
?>

<section class="section section-submit-tool">
  <div class="container">
    <header class="section-header">
      <p class="section-eyebrow">FOR AI TOOL CREATORS</p>
      <h1>Submit an <span class="highlight">AI Tool</span></h1>
      <p>Help people discover your product. Send us the details and our team will review the listing before it appears in the directory.</p>
    </header>

    <div class="submit-tool-intro">
      <div class="submit-tool-intro-item">
        <strong>1. Share your details</strong>
        <span>Provide the official website, category, pricing and a clear description.</span>
      </div>
      <div class="submit-tool-intro-item">
        <strong>2. Editorial review</strong>
        <span>We check relevance, quality and whether the listing is a duplicate.</span>
      </div>
      <div class="submit-tool-intro-item">
        <strong>3. Listing decision</strong>
        <span>Approved tools are published by our team. Submissions are never published automatically.</span>
      </div>
    </div>

    <?php if ( $submit_success ) : ?>
      <div class="submit-success" role="status" aria-live="polite">
        <h2>Submission received</h2>
        <p>Thank you for submitting your AI tool. It has been saved for editorial review and is not yet public. If it meets our directory criteria, our team may publish or edit the listing for clarity.</p>
        <p><a href="<?php echo esc_url( home_url( '/compare/tools/' ) ); ?>">Browse the AI tools directory</a></p>
      </div>
    <?php else : ?>
      <?php if ( $submit_errors ) : ?>
        <div class="submit-errors" role="alert">
          <p><strong>Please review the following:</strong></p>
          <ul>
            <?php foreach ( $submit_errors as $error ) : ?>
              <li><?php echo esc_html( $error ); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form class="submit-tool-form" method="post" action="">
        <?php wp_nonce_field( 'genai_submit_tool', 'genai_submit_tool_nonce' ); ?>

        <div class="form-field submit-honeypot" aria-hidden="true">
          <label for="company_website">Leave this field empty</label>
          <input type="text" id="company_website" name="company_website" value="" tabindex="-1" autocomplete="off">
        </div>

        <div class="submit-form-heading">
          <h2>Tool information</h2>
          <p>Fields marked with * are required.</p>
        </div>

        <div class="form-grid">
          <div class="form-field">
            <label for="tool_name">AI Tool Name *</label>
            <input type="text" id="tool_name" name="tool_name" maxlength="120" required>
          </div>

          <div class="form-field">
            <label for="tool_url">Official Website URL *</label>
            <input type="url" id="tool_url" name="tool_url" placeholder="https://example.com" required>
            <small>Please use the product's official website, not an affiliate or tracking link.</small>
          </div>

          <div class="form-field">
            <label for="tool_category">Primary Category *</label>
            <select id="tool_category" name="tool_category" required>
              <option value="">Choose a category</option>
              <?php if ( ! is_wp_error( $tool_categories ) && $tool_categories ) : ?>
                <?php foreach ( $tool_categories as $tool_category ) : ?>
                  <option value="<?php echo esc_attr( $tool_category->term_id ); ?>"><?php echo esc_html( $tool_category->name ); ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="form-field">
            <label for="price_type">Pricing Model *</label>
            <select id="price_type" name="price_type" required>
              <option value="">Choose pricing</option>
              <option value="free">Free</option>
              <option value="freemium">Freemium (free tier with paid upgrades)</option>
              <option value="paid">Paid</option>
            </select>
          </div>
        </div>

        <div class="form-field">
          <label for="description">What does your tool do? *</label>
          <textarea id="description" name="description" rows="5" minlength="30" maxlength="3000" placeholder="Describe the main purpose, key features and who benefits from this tool. Please use your own words." required></textarea>
          <small>Write at least 30 characters. Clear, original descriptions help our editors assess your listing.</small>
        </div>

        <div class="submit-form-heading">
          <h2>Your contact details</h2>
          <p>These details are used for submission follow-up and are not displayed publicly.</p>
        </div>

        <div class="form-grid">
          <div class="form-field">
            <label for="your_name">Your Name *</label>
            <input type="text" id="your_name" name="your_name" maxlength="100" autocomplete="name" required>
          </div>

          <div class="form-field">
            <label for="your_email">Your Email *</label>
            <input type="email" id="your_email" name="your_email" maxlength="190" autocomplete="email" required>
          </div>
        </div>

        <div class="submit-consent">
          <label><input type="checkbox" name="submission_consent" value="1" required> I confirm that these details are accurate and that I am allowed to submit this tool for consideration. I understand that submission does not guarantee publication.</label>
        </div>

        <button type="submit" class="btn btn-primary">Send for Review <span aria-hidden="true">→</span></button>
        <p class="submit-disclaimer">Gen AI Flex may verify, edit or decline submissions. Please do not submit confidential information. Your contact details are for editorial follow-up only.</p>
      </form>
    <?php endif; ?>
  </div>
</section>



<?php get_footer(); ?>
