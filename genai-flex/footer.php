<?php
/**
 * Gen AI Flex redesigned shared footer.
 */
?>
</main>

<footer class="site-footer gaf-footer">
    <div class="container footer-inner gaf-footer-inner">
        <div class="footer-col footer-about gaf-footer-brand">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="footer-logo-link" aria-label="Gen AI Flex home">
                <img
                    src="https://genaiflex.com/wp-content/uploads/2025/12/logo_250x250.png"
                    alt="Gen AI Flex"
                    class="footer-logo"
                    width="76"
                    height="76"
                    loading="lazy"
                    decoding="async"
                >
            </a>
            <p class="gaf-footer-tagline">Practical AI tools for real work.</p>
            <p>Discover and compare AI tools for writing, marketing, design, video, coding, research, productivity and business workflows.</p>
            <a class="gaf-footer-explore-link" href="<?php echo esc_url( genai_flex_tools_url() ); ?>">Explore the directory <span aria-hidden="true">→</span></a>
        </div>

        <nav class="footer-col gaf-footer-nav" aria-label="Explore Gen AI Flex">
            <h3>Explore</h3>
            <ul class="footer-links">
                <li><a href="<?php echo esc_url( genai_flex_tools_url() ); ?>">Browse AI Tools</a></li>
                <li><a href="<?php echo esc_url( home_url( '/compare/' ) ); ?>">Compare AI Tools</a></li>
                <li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">AI News</a></li>
                <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Latest Guides</a></li>
                <li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Gen AI Flex</a></li>
                <li><a href="<?php echo esc_url( home_url( '/editorial-policy/' ) ); ?>">Editorial Policy</a></li>
            </ul>
        </nav>

        <nav class="footer-col gaf-footer-nav" aria-label="AI tools and submissions">
            <h3>For AI Creators</h3>
            <ul class="footer-links">
                <li><a href="<?php echo esc_url( home_url( '/compare/tools/submit-tool/' ) ); ?>">Submit a Tool</a></li>
                <li><a href="<?php echo esc_url( genai_flex_tools_url() ); ?>">Browse Categories</a></li>
                <li><a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>">FAQs</a></li>
                <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Us</a></li>
            </ul>
        </nav>

        <div class="footer-col gaf-footer-note">
            <h3>Choose with Confidence</h3>
            <p>Explore tool features, use cases and available pricing to find options that fit your workflow and budget.</p>
            <p class="footer-disclaimer">Product names and trademarks belong to their respective owners. Features, pricing and availability may change.</p>
        </div>
    </div>

    <div class="footer-bottom gaf-footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Gen AI Flex. Practical AI tools, workflows and guides.</p>
            <nav class="footer-legal" aria-label="Legal links">
                <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
                <a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>">Terms</a>
                <a href="<?php echo esc_url( home_url( '/disclaimer/' ) ); ?>">Disclaimer</a>
            </nav>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>

</body>
</html>
