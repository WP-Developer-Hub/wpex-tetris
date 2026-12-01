<?php
/**
 * The template for displaying search filter controls with numbered post formats and post counts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Universal Theme
 */
if (!defined('ABSPATH')) { return; }

$post_formats = get_theme_support('post-formats');
global $wp_query;

if ($post_formats && is_array($post_formats[0])) {
    $max_pages = [];
    $format_counts = [];
    $search_query = get_search_query();
    $per_page = max(1, (int) get_option('posts_per_page', 10));
    $all_link_url = remove_query_arg(['post_format', 'paged']);
    $current_page = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));
    
    foreach ($post_formats[0] as $post_format) {
        $post_format_slug = sanitize_key($post_format);
        $post_count_query = new WP_Query(array(
            'nopaging' => true,
            's' => $search_query,
            'post_status' => 'publish',
            'tax_query' => array(
                array(
                    'field' => 'slug',
                    'taxonomy' => 'post_format',
                    'terms' => array('post-format-' . $post_format_slug),
                ),
            ),
            'post_type' => $wp_query->get('post_type') ?: 'any',
            'has_password' => $wp_query->get('has_password', null)
        ));

        $found = (int) $post_count_query->found_posts;
        $format_counts[$post_format_slug] = $found;
        $max_pages[$post_format_slug] = ($found > 0) ? (int) ceil($found / $per_page) : 0;

        wp_reset_postdata();
    }
    $total_post_query = new WP_Query(array(
        'nopaging' => true,
        's' => $search_query,
        'post_status' => 'publish',
        'post_type' => $wp_query->get('post_type') ?: 'any',
        'has_password' => $wp_query->get('has_password', null)
    ));
    $total_found = (int) $total_post_query->found_posts;
    wp_reset_postdata();
    ?>

    <div class="u-margin-top-10 u-grid u-grid-col-s u-flex-gap-10 u-tt-all-uppercase ufc_search">
        <a href="<?php echo esc_url($all_link_url); ?>" class="u-link-button u-block-100 u-flex u-flex-row u-flex-nowrap u-ai-c u-jc-sb<?php echo esc_attr(universal_search_filter_item_class('all')); ?>" role="button" tabindex="0">
            <span><?php echo esc_html__('All', 'tetris'); ?></span>
            &nbsp;<span>(<?php echo esc_html($total_found); ?>)</span>
        </a>

        <?php
        foreach ($post_formats[0] as $post_format) {
            $post_format_slug = sanitize_key($post_format);
            $format_max_page = $max_pages[$post_format_slug] ?? 0;
            $format_count = $format_counts[$post_format_slug] ?? 0;

            $base_url = ($format_max_page < $current_page)
                ? remove_query_arg(['post_format', 'paged'], get_pagenum_link(1, false))
                : remove_query_arg(['post_format', 'paged']);

            $post_format_url = add_query_arg('post_format', $post_format_slug, $base_url);
            ?>
            <a href="<?php echo esc_url($post_format_url); ?>" class="u-link-button u-block-100 u-flex u-flex-row u-flex-nowrap u-ai-c u-jc-sb<?php echo esc_attr(universal_search_filter_item_class($post_format_slug)); ?>" role="button" tabindex="0">
                <span><?php echo esc_html(ucfirst($post_format_slug)); ?></span>
                &nbsp;<span>(<?php echo esc_html($format_count); ?>)</span>
            </a>
            <?php
        }
        ?>
    </div>
    <?php
}
