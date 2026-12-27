<?php
/**
 * One-time content repairs that run on the server after a theme deploy, so the owner does
 * not have to upload a bundle. Each repair runs once (guarded by an option) and backs up
 * what it changes, using the importer's own functions.
 *
 * 2026-12-28 repair:
 * - Midjourney and Notion AI were emptied (title "text fix") when a sentence-fix entry was read
 *   by an older importer. Restore the copy saved just before that, re-apply their USD prices,
 *   then apply the two intended sentence fixes.
 * - "Best AI Marketing Tools…" post: two extra H1 headings in the text become H2.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function genai_flex_repair_20261228() {
    // add_option() fails if the option exists, so only one request runs the repair.
    if ( ! add_option( 'genai_flex_repair_20261228', 'running', '', false ) ) {
        return;
    }
    $log = [];

    $fixes = [
        'midjourney' => [
            'pricing' => [
                'pricing_source' => 'https://docs.midjourney.com/hc/en-us/articles/27870484040333-Comparing-Midjourney-Plans',
                'pricing_plans'  => "Basic | \$10/month; \$8/month billed yearly | 3.3 Fast GPU hours a month; no Relax mode\nStandard | \$30/month; \$24/month billed yearly | 15 Fast hours a month, unlimited Relax image generation\nPro | \$60/month; \$48/month billed yearly | 30 Fast hours a month, unlimited Relax image generation\nMega | \$120/month; \$96/month billed yearly | 60 Fast hours a month, unlimited Relax image generation",
                'pricing_detail' => 'Midjourney has no free plan. Yearly billing saves 20%.',
            ],
            'replace' => [ 'This listing is marked as paid. Check the official website for current subscription plans, limits and terms.', 'Midjourney has no free plan; the pricing table below lists current plans and prices.' ],
        ],
        'notion-ai'  => [
            'pricing' => [
                'pricing_source' => 'https://www.notion.com/pricing',
                'pricing_plans'  => "Free | Free | Basic workspace; Notion AI as a limited trial only\nPlus | From \$10/seat/month | More storage and page history; Notion AI as a limited trial only\nBusiness | From \$20/seat/month | Notion AI included: 1,500 Standard and 500 Select AI credits per seat a month, Notion Agent, SAML SSO\nEnterprise | Contact sales | Notion AI plus Enterprise Search, SCIM, zero data retention with AI providers",
                'pricing_detail' => 'Notion AI is not sold on its own: it comes with the Business and Enterprise plans. Paying yearly saves up to 20%.',
            ],
            'replace' => [ 'AI availability and plan inclusion can change. Check the official Notion website for current pricing, usage limits, and data controls.', "Notion AI is included with the Business and Enterprise plans; the pricing table below lists current prices. Check Notion's site for usage limits and data controls." ],
        ],
    ];

    foreach ( $fixes as $slug => $fix ) {
        $post = get_page_by_path( $slug, OBJECT, 'ai_tool' );
        if ( ! $post ) {
            $log[] = "$slug: not found";
            continue;
        }
        if ( 'text fix' === strtolower( trim( $post->post_title ) ) || '' === trim( wp_strip_all_tags( $post->post_content ) ) ) {
            $log[] = wp_strip_all_tags( genai_flex_import_restore_backup( [ 'slug' => $slug ], false ) );
        } else {
            $log[] = "$slug: not emptied, restore skipped";
        }
        $log[] = wp_strip_all_tags( genai_flex_import_pricing( array_merge( [ 'slug' => $slug, 'pricing_checked' => '2026-12-28' ], $fix['pricing'] ), false ) );
        $log[] = wp_strip_all_tags( genai_flex_import_replace_text( [ 'slug' => $slug, 'replace_text' => [ $fix['replace'] ] ], false ) );
    }

    // Extra H1 headings inside a blog post's text: the page title is already the H1.
    $post = get_page_by_path( 'best-ai-marketing-tools-to-boost-digital-growth-in-2025', OBJECT, 'post' );
    if ( $post && false !== stripos( $post->post_content, '<h1' ) ) {
        $content = preg_replace( '/<!--\s*wp:heading\s*\{\s*"level"\s*:\s*1\s*\}\s*-->/', '<!-- wp:heading -->', $post->post_content );
        $content = preg_replace( '/"level"\s*:\s*1\s*,/', '', $content );
        $content = preg_replace( '/<h1(\s|>)/i', '<h2$1', $content );
        $content = str_ireplace( '</h1>', '</h2>', $content );
        add_post_meta( $post->ID, '_gaf_content_backup', wp_slash( wp_json_encode( [ 'saved' => current_time( 'mysql' ), 'content' => $post->post_content ] ) ) );
        $done  = wp_update_post( wp_slash( [ 'ID' => $post->ID, 'post_content' => $content ] ), true );
        $log[] = is_wp_error( $done ) ? 'marketing post: failed' : 'marketing post: extra H1s now H2';
    }

    update_option( 'genai_flex_repair_20261228', [ 'done' => current_time( 'mysql' ), 'log' => $log ], false );
    do_action( 'litespeed_purge_all' );
}
add_action( 'init', 'genai_flex_repair_20261228', 120 );
