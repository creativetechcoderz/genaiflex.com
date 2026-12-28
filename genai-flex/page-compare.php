<?php
/**
 * Template Name: Compare AI Tools
 * Description: Landing-style comparison page with featured matchups and quick verdicts.
 */

get_header();
?>

<section class="section section-compare">
  <div class="container">
    <header class="section-header">
      <h1>Compare <span class="highlight">AI Tools</span></h1>
      <p>Explore common AI tool matchups and review each product's features, use cases and current plan details.</p>
      <p class="comparison-note">These are starting points, not hands-on benchmark scores. Verify current features, pricing and terms on official provider websites.</p>
    </header>

    <?php $gaf_comparisons = function_exists( 'genai_flex_comparison_links' ) ? genai_flex_comparison_links() : []; ?>
    <?php if ( $gaf_comparisons ) : ?>
      <h2 class="gaf-compare-heading">Head-to-head comparisons</h2>
      <div class="tools-grid gaf-compare-grid">
        <?php foreach ( $gaf_comparisons as $gaf_c ) : ?>
          <article class="tool-card">
            <div class="card-top">
              <div class="tool-icon" aria-hidden="true">🆚</div>
              <div class="card-meta">
                <div class="tool-name"><a href="<?php echo esc_url( $gaf_c['url'] ); ?>"><?php echo esc_html( $gaf_c['title'] ); ?></a></div>
                <div class="tool-company"><?php echo esc_html( $gaf_c['label'] ); ?>: plans, prices and which one to choose.</div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <h2 class="gaf-compare-heading">More matchups to explore</h2>
    <?php endif; ?>

    <div class="tools-grid">
      <article class="tool-card">
        <div class="card-top">
          <div class="tool-icon">🆚</div>
          <div class="card-meta">
            <div class="tool-name">ChatGPT vs Claude</div>
            <div class="tool-company">Compare their core features, workflow fit, available plans and limitations.</div>
          </div>
        </div>
        <div class="card-badges">
          <span class="badge badge-hot">General assistants</span>
          <span class="badge badge-cat">Chatbots</span>
        </div>
        <p class="tool-desc">Compare conversation quality, long-context reasoning, tools &amp; web access, pricing, and best use cases.</p>
        <div class="card-footer">
          <div class="rating"><a href="<?php echo esc_url( home_url( '/ai-tools/chatgpt/' ) ); ?>">ChatGPT listing</a> · <a href="<?php echo esc_url( home_url( '/ai-tools/claude/' ) ); ?>">Claude listing</a></div>
        </div>
      </article>

      <article class="tool-card">
        <div class="card-top">
          <div class="tool-icon">🆚</div>
          <div class="card-meta">
            <div class="tool-name">Midjourney vs Adobe Firefly</div>
            <div class="tool-company">Compare image generation workflows and creative controls.</div>
          </div>
        </div>
        <div class="card-badges">
          <span class="badge badge-cat">Image Gen</span>
          <span class="badge badge-new">Image generation</span>
        </div>
        <p class="tool-desc">Review image quality, editing features, usage rights and plan details using current provider information.</p>
        <div class="card-footer">
          <div class="rating"><a href="<?php echo esc_url( home_url( '/ai-tools/midjourney/' ) ); ?>">Midjourney listing</a> · <a href="<?php echo esc_url( home_url( '/ai-tools/adobe-firefly/' ) ); ?>">Adobe Firefly listing</a></div>
        </div>
      </article>

      <article class="tool-card">
        <div class="card-top">
          <div class="tool-icon">🆚</div>
          <div class="card-meta">
            <div class="tool-name">Jasper AI vs ChatGPT</div>
            <div class="tool-company">AI copywriting for marketing teams.</div>
          </div>
        </div>
        <div class="card-badges">
          <span class="badge badge-cat">Writing</span>
        </div>
        <p class="tool-desc">Compare marketing-focused workflows with a general-purpose assistant, including brand controls, editing needs and current plan limits.</p>
        <div class="card-footer">
          <div class="rating"><a href="<?php echo esc_url( home_url( '/ai-tools/jasper-ai/' ) ); ?>">Jasper AI listing</a> · <a href="<?php echo esc_url( home_url( '/ai-tools/chatgpt/' ) ); ?>">ChatGPT listing</a></div>
        </div>
      </article>

      <article class="tool-card">
        <div class="card-top">
          <div class="tool-icon">🆚</div>
          <div class="card-meta">
            <div class="tool-name">GitHub Copilot vs ChatGPT</div>
            <div class="tool-company">Coding assistance across different workflows.</div>
          </div>
        </div>
        <div class="card-badges">
          <span class="badge badge-cat">Coding</span>
        </div>
        <p class="tool-desc">Compare coding assistance, editor integration, code review workflows and current plan details.</p>
        <div class="card-footer">
          <div class="rating"><a href="<?php echo esc_url( home_url( '/ai-tools/github-copilot/' ) ); ?>">GitHub Copilot listing</a> · <a href="<?php echo esc_url( home_url( '/ai-tools/chatgpt/' ) ); ?>">ChatGPT listing</a></div>
        </div>
      </article>
    </div>

    <div class="verdict-box">
      <h2>What to Compare Before Choosing an AI Tool</h2>
      <div class="verdict-items">
        <div class="verdict-item">
          <span class="tool-tag">Features:</span>
          Check whether the features you need are included in the plan you intend to use.
        </div>
        <div class="verdict-item">
          <span class="tool-tag">Privacy and cost:</span>
          Review data-use terms, usage limits, integrations and total cost before choosing.
        </div>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();

