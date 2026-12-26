<?php
/**
 * Plugin Name: Guru Latest Posts Block (Sample)
 * Description: A dynamic Gutenberg block that renders the latest posts on the server.
 * Version: 1.0.0
 * Author: Gururaj Bilagi
 * Requires at least: 6.3
 * Requires PHP: 7.4
 */

if (! defined('ABSPATH')) {
    exit;
}

/**
 * Register the block and its server-side render callback.
 *
 * The editor UI lives in src/edit.js. Rendering happens in PHP so the
 * front end always shows fresh posts without storing post markup in
 * the database.
 */
function guru_register_latest_posts_block(): void
{
    register_block_type(__DIR__, [
        'render_callback' => 'guru_render_latest_posts_block',
    ]);
}
add_action('init', 'guru_register_latest_posts_block');

/**
 * Render the latest posts.
 *
 * @param array $attributes Block attributes set in the editor.
 * @return string Block HTML.
 */
function guru_render_latest_posts_block(array $attributes): string
{
    $posts_to_show = isset($attributes['postsToShow'])
        ? max(1, min(12, absint($attributes['postsToShow'])))
        : 3;

    $show_excerpt = ! empty($attributes['showExcerpt']);
    $category_id  = isset($attributes['categoryId'])
        ? absint($attributes['categoryId'])
        : 0;

    // Cache the query result briefly: this block often sits on busy
    // homepages, and a five-minute-old list is an acceptable trade-off.
    $cache_key = 'guru_latest_posts_' . md5(
        wp_json_encode([$posts_to_show, $show_excerpt, $category_id])
    );

    $posts = get_transient($cache_key);

    if (false === $posts) {
        $query_args = [
            'post_type'              => 'post',
            'post_status'            => 'publish',
            'posts_per_page'         => $posts_to_show,
            'orderby'                => 'date',
            'order'                  => 'DESC',
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ];

        if ($category_id > 0) {
            $query_args['cat'] = $category_id;
        }

        $posts = get_posts($query_args);

        set_transient($cache_key, $posts, 5 * MINUTE_IN_SECONDS);
    }

    if (empty($posts)) {
        return '';
    }

    $wrapper_attributes = get_block_wrapper_attributes([
        'class' => 'guru-latest-posts',
    ]);

    ob_start();
    ?>
    <div <?php echo $wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
        <ul class="guru-latest-posts__list">
            <?php foreach ($posts as $post) : ?>
                <li class="guru-latest-posts__item">
                    <a class="guru-latest-posts__title" href="<?php echo esc_url(get_permalink($post)); ?>">
                        <?php echo esc_html(get_the_title($post)); ?>
                    </a>

                    <time
                        class="guru-latest-posts__date"
                        datetime="<?php echo esc_attr(get_the_date('c', $post)); ?>"
                    >
                        <?php echo esc_html(get_the_date('', $post)); ?>
                    </time>

                    <?php if ($show_excerpt) : ?>
                        <p class="guru-latest-posts__excerpt">
                            <?php echo esc_html(wp_trim_words(get_the_excerpt($post), 20)); ?>
                        </p>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php

    return (string) ob_get_clean();
}
