<?php
/**
 * Front page: Gen AI Flex Stitch-inspired directory homepage.
 * Uses live WordPress tool, category, and blog data.
 */
get_header();

$total_tools = 0;
$counts = wp_count_posts('ai_tool');
if ($counts && isset($counts->publish)) $total_tools = (int) $counts->publish;

$categories = get_terms(['taxonomy' => 'tool_category', 'hide_empty' => true]);
$category_count = (!is_wp_error($categories) && is_array($categories)) ? count($categories) : 0;

$free_query = new WP_Query([
  'post_type' => 'ai_tool', 'post_status' => 'publish', 'posts_per_page' => 1,
  'fields' => 'ids', 'meta_query' => ['relation' => 'OR',
    ['key' => 'price_type', 'value' => 'free', 'compare' => '='],
    ['key' => 'price_type', 'value' => 'freemium', 'compare' => '='],
  ],
]);
$free_count = (int) $free_query->found_posts;
wp_reset_postdata();

$featured = new WP_Query(['post_type' => 'ai_tool', 'post_status' => 'publish', 'posts_per_page' => 6, 'orderby' => 'date', 'order' => 'DESC']);
$more_tools = new WP_Query(['post_type' => 'ai_tool', 'post_status' => 'publish', 'posts_per_page' => 6, 'offset' => 6, 'orderby' => 'date', 'order' => 'DESC']);
$posts_page_id = (int) get_option('page_for_posts');
$blog_url = $posts_page_id ? get_permalink($posts_page_id) : home_url('/blog/');
$tools_url = get_post_type_archive_link('ai_tool');
if (!$tools_url) $tools_url = genai_flex_tools_url();
$icon_map = ['Writing'=>'✍️','Content'=>'✍️','Image'=>'🖼️','Video'=>'🎬','Coding'=>'💻','Development'=>'💻','Marketing'=>'📈','Productivity'=>'⚡','Audio'=>'🎵','Chatbot'=>'🤖','Assistant'=>'🤖','Design'=>'🎨','Research'=>'🔬','Data'=>'📊','Business'=>'💼'];
?>
<div class="stitch-home">
  <section class="stitch-hero">
    <div class="stitch-wrap">
      <span class="stitch-eyebrow"><span class="stitch-live-dot"></span> A PRACTICAL AI TOOLS DIRECTORY · <?php echo esc_html($total_tools); ?> TOOLS LISTED</span>
      <h1>Discover the Best AI Tools <span>for Every Workflow</span></h1>
      <p class="stitch-lead">Find AI tools for writing, coding, research, image generation, video, marketing and more. Explore by category and use case to find the right fit for your workflow.</p>
      <form class="stitch-search" role="search" method="get" action="<?php echo esc_url($tools_url); ?>">
        <span class="stitch-search-icon" aria-hidden="true">⌕</span>
        <input type="search" name="s" aria-label="Search AI tools" placeholder="What do you want to create or accomplish?">
        <input type="hidden" name="post_type" value="ai_tool">
        <button type="submit">Search Directory <span aria-hidden="true">→</span></button>
      </form>
      <div class="stitch-chips"><span>Popular:</span>
        <a href="<?php echo esc_url(add_query_arg(['s'=>'writing','post_type'=>'ai_tool'],$tools_url)); ?>">AI Writing</a>
        <a href="<?php echo esc_url(add_query_arg(['s'=>'image','post_type'=>'ai_tool'],$tools_url)); ?>">AI Image Tools</a>
        <a href="<?php echo esc_url(add_query_arg(['s'=>'SEO','post_type'=>'ai_tool'],$tools_url)); ?>">AI SEO Tools</a>
        <a href="<?php echo esc_url(add_query_arg(['s'=>'video','post_type'=>'ai_tool'],$tools_url)); ?>">AI Video Tools</a>
        <a href="<?php echo esc_url(add_query_arg(['s'=>'coding','post_type'=>'ai_tool'],$tools_url)); ?>">Coding Assistants</a>
      </div>
      <div class="stitch-hero-actions"><a class="stitch-btn stitch-btn-primary" href="<?php echo esc_url($tools_url); ?>">Browse AI Tools <span>→</span></a><a class="stitch-btn stitch-btn-light" href="<?php echo esc_url(home_url('/compare/')); ?>">Compare AI Tools</a></div>
    </div>
  </section>

  <section class="stitch-stats" aria-label="Directory statistics"><div class="stitch-wrap stitch-stats-grid">
    <div><strong><?php echo esc_html($total_tools); ?></strong><span>AI Tools Listed</span></div>
    <div><strong><?php echo esc_html($category_count); ?></strong><span>Active Categories</span></div>
    <div><strong><?php echo esc_html($free_count); ?></strong><span>Free or Freemium Tools</span></div>
    <div><strong>Explore</strong><span>Tools by Use Case</span></div>
  </div></section>

  <section class="stitch-section"><div class="stitch-wrap stitch-about-grid">
    <article class="stitch-info-card"><span class="stitch-kicker">ABOUT GEN AI FLEX</span><h2>A Practical AI Tools Directory</h2><p>Discover and compare AI software for real tasks. Gen AI Flex helps creators, marketers, businesses, developers and everyday users explore tools by category, use case and pricing information.</p>
      <ul class="stitch-checks"><li>Discover tools by category</li><li>Compare use cases and features</li><li>Explore free and paid options</li><li>Find practical AI workflows</li></ul>
      <a class="stitch-text-link" href="<?php echo esc_url(home_url('/about-us/')); ?>">Learn more about Gen AI Flex →</a>
    </article>
    <article class="stitch-info-card stitch-info-tint"><span class="stitch-kicker">EXPLORE SMARTER</span><h2>Find the Right Tool for the Job</h2><p>Start with the task you want to accomplish. Compare the tools that fit your workflow, budget, and required features before signing up.</p>
      <div class="stitch-mini-grid"><div><b>01 · Task first</b><span>Start with your real work need.</span></div><div><b>02 · Compare clearly</b><span>Check features, pricing and limits.</span></div></div>
      <a class="stitch-btn stitch-btn-primary" href="<?php echo esc_url($tools_url); ?>">Explore the Directory →</a>
    </article>
  </div></section>

  <section class="stitch-section stitch-section-soft" id="categories"><div class="stitch-wrap">
    <div class="stitch-section-head"><span class="stitch-kicker">EXPLORE AI TOOLS</span><h2>Browse AI Tools by Category</h2><p>Explore AI software based on the work you want to create, automate, or improve.</p></div>
    <div class="stitch-category-grid">
    <?php if (!empty($categories) && !is_wp_error($categories)) : foreach ($categories as $cat) :
      $emoji = '✨'; foreach ($icon_map as $needle => $symbol) { if (stripos($cat->name, $needle) !== false) { $emoji = $symbol; break; } }
      ?>
      <a class="stitch-category-card" href="<?php echo esc_url(get_term_link($cat)); ?>"><span class="stitch-category-icon"><?php echo esc_html($emoji); ?></span><b><?php echo esc_html($cat->name); ?></b><span><?php echo esc_html((int)$cat->count); ?> <?php echo (int)$cat->count === 1 ? 'tool' : 'tools'; ?></span><em>Explore category →</em></a>
    <?php endforeach; else : ?><p>AI tool categories will appear here as listings are added.</p><?php endif; ?>
    </div>
    <div class="stitch-center"><a class="stitch-btn stitch-btn-light" href="<?php echo esc_url($tools_url); ?>">Explore All AI Tools →</a></div>
  </div></section>

  <section class="stitch-section" id="featured-tools"><div class="stitch-wrap">
    <div class="stitch-section-head"><span class="stitch-kicker">RECENTLY ADDED</span><h2>AI Tools Worth Exploring</h2><p>Explore published AI tools across creative, research, productivity and engineering workflows.</p></div>
    <div class="stitch-tool-grid">
      <?php if ($featured->have_posts()) : while ($featured->have_posts()) : $featured->the_post(); get_template_part('template-parts/content','tool-card'); endwhile; wp_reset_postdata(); else : ?><p>Tool listings will appear here when published.</p><?php endif; ?>
    </div>
    <div class="stitch-center"><a class="stitch-btn stitch-btn-primary" href="<?php echo esc_url($tools_url); ?>">View All AI Tools →</a></div>
  </div></section>

  <section class="stitch-section stitch-section-soft"><div class="stitch-wrap">
    <div class="stitch-section-head"><span class="stitch-kicker">MORE TO DISCOVER</span><h2>More AI Tools</h2><p>Browse more recently published listings. Confirm current features and pricing on each provider's official website.</p></div>
    <div class="stitch-tool-grid">
      <?php if ($more_tools->have_posts()) : while ($more_tools->have_posts()) : $more_tools->the_post(); get_template_part('template-parts/content','tool-card'); endwhile; wp_reset_postdata(); else : ?><p>More listings will appear here as the directory grows.</p><?php endif; ?>
    </div>
  </div></section>

  <section class="stitch-section"><div class="stitch-wrap"><div class="stitch-section-head"><span class="stitch-kicker">AI TOOL GUIDE</span><h2>How to Choose the Right AI Tool</h2><p>Use a few practical checks to find a tool that suits your work and budget.</p></div>
    <div class="stitch-steps"><article><strong>01</strong><h3>Define Your Task</h3><p>Start with the problem you want AI to solve.</p></article><article><strong>02</strong><h3>Compare Features</h3><p>Check features, integrations and limitations.</p></article><article><strong>03</strong><h3>Review Pricing</h3><p>Look at free plans, trials and usage limits.</p></article><article><strong>04</strong><h3>Test the Workflow</h3><p>Try a real task before committing.</p></article></div>
  </div></section>

  <section class="stitch-section stitch-section-soft"><div class="stitch-wrap stitch-trust-panel"><div><span class="stitch-kicker">MAKE AN INFORMED CHOICE</span><h2>Find tools that fit the way you work.</h2><p>Features and prices change. Review the listing, then confirm important details directly with the provider before choosing a tool.</p></div><a class="stitch-btn stitch-btn-primary" href="<?php echo esc_url($tools_url); ?>">Find Your AI Tool →</a></div></section>

  <?php
  $news_stories = new WP_Query(['post_type'=>'ai_news','post_status'=>'publish','posts_per_page'=>3,'no_found_rows'=>true]);
  if ($news_stories->have_posts()) : ?>
  <section class="stitch-section" id="ai-news"><div class="stitch-wrap">
    <div class="stitch-section-head stitch-section-head-row"><div><span class="stitch-kicker">AI NEWS · UPDATED DAILY</span><h2>Latest AI News</h2><p>What changed in AI around the world, with sources and what it means for users.</p></div><a class="stitch-text-link" href="<?php echo esc_url(get_post_type_archive_link('ai_news')); ?>">All AI news →</a></div>
    <div class="stitch-blog-grid">
      <?php while ($news_stories->have_posts()) : $news_stories->the_post(); ?>
      <article class="stitch-blog-card"><a class="stitch-blog-image" href="<?php the_permalink(); ?>"><?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large',['loading'=>'lazy']); } else { echo '<span class="stitch-blog-placeholder">AI News</span>'; } ?></a><div class="stitch-blog-content"><span class="stitch-blog-date"><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></span><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt(),22)); ?></p><a class="stitch-text-link" href="<?php the_permalink(); ?>">Read story →</a></div></article>
      <?php endwhile; ?>
    </div>
  </div></section>
  <?php endif; wp_reset_postdata(); ?>

  <section class="stitch-section" id="blog"><div class="stitch-wrap">
    <div class="stitch-section-head stitch-section-head-row"><div><span class="stitch-kicker">FROM THE BLOG</span><h2>Guides for Using AI Better</h2><p>Read practical comparisons and advice for choosing AI tools.</p></div><a class="stitch-text-link" href="<?php echo esc_url($blog_url); ?>">Read all articles →</a></div>
    <div class="stitch-blog-grid"><?php
      $blog_posts = new WP_Query(['post_type'=>'post','post_status'=>'publish','posts_per_page'=>3,'ignore_sticky_posts'=>true]);
      if ($blog_posts->have_posts()) : while ($blog_posts->have_posts()) : $blog_posts->the_post(); ?>
      <article class="stitch-blog-card"><a class="stitch-blog-image" href="<?php the_permalink(); ?>"><?php if (has_post_thumbnail()) { the_post_thumbnail('medium_large',['loading'=>'lazy']); } else { echo '<span class="stitch-blog-placeholder">Gen AI Flex</span>'; } ?></a><div class="stitch-blog-content"><span class="stitch-blog-date"><?php echo esc_html(get_the_date()); ?></span><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt(),22)); ?></p><a class="stitch-text-link" href="<?php the_permalink(); ?>">Read article →</a></div></article>
      <?php endwhile; wp_reset_postdata(); else : ?><p>New AI tool guides will appear here.</p><?php endif; ?>
    </div>
  </div></section>

  <section class="stitch-section stitch-section-soft" id="faq">
    <div class="stitch-wrap">
      <div class="stitch-section-head"><span class="stitch-kicker">FREQUENTLY ASKED QUESTIONS</span><h2>Frequently Asked Questions About AI Tools</h2><p>Quick answers to common questions about discovering and evaluating AI tools.</p></div>
      <div class="stitch-faq-list">
        <details class="stitch-faq-item" open><summary>What is Gen AI Flex?</summary><div><p>Gen AI Flex (genaiflex.com) is an independent AI tools directory and AI news site, not an app. It helps users discover, compare and understand AI software across categories such as writing, coding, image generation, research, video and content creation.</p></div></details>
        <details class="stitch-faq-item"><summary>How do I find the right AI tool?</summary><div><p>Start with the task you want to complete, then compare tools by features, workflow fit, integrations, pricing and usage limits. Test the tool on a real task before committing.</p></div></details>
        <details class="stitch-faq-item"><summary>Are all AI tools free?</summary><div><p>No. Some AI tools are free, some offer free plans with usage limits, and others require a paid subscription. Check the provider's official website for current pricing and plan details.</p></div></details>
        <details class="stitch-faq-item"><summary>How does Gen AI Flex evaluate AI tools?</summary><div><p>Use the listings to explore each tool's purpose, features, use cases and available pricing information. Details can change, so confirm important claims directly with the provider before making a decision.</p></div></details>
        <details class="stitch-faq-item"><summary>Can AI tools replace human work?</summary><div><p>AI tools can help automate tasks and speed up parts of a workflow, but human review, judgment, creativity and fact-checking remain important. The best results often combine AI assistance with human expertise.</p></div></details>
      </div>
    </div>
  </section>


  <section class="stitch-submit-cta"><div class="stitch-wrap"><div><span class="stitch-kicker">KNOW A USEFUL AI TOOL?</span><h2>Help others discover it.</h2><p>Suggest an AI product for consideration in the directory.</p></div><a class="stitch-btn stitch-btn-primary" href="<?php echo esc_url(home_url('/compare/tools/submit-tool/')); ?>">Submit an AI Tool →</a></div></section>
</div>
<?php get_footer(); ?>
