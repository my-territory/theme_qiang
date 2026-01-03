<?php if ( wp_is_mobile() ) : ?>
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <title><?php echo esc_html(get_bloginfo('name')); ?></title>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style_m.css">
    </head>
    <body>
        <?php get_template_part('header_m');?>
        <div class="list">
            <ul>
                <?php
                    $sticky = get_option('sticky_posts');
                    $args = array(
                        'post__not_in' => $sticky,
                        'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
                    );

                    $loop = new WP_Query($args);
                    while($loop->have_posts()) : $loop->the_post();
                        get_template_part('item_m');
                    endwhile;
                ?>
                <?php
                    the_posts_pagination(array(
                        'min_pages' => 2,
                        'prev_text' => '上一页',
                        'next_text' => '下一页',
                    ));
                ?>
                <?php wp_reset_postdata(); ?>
            </ul>
        </div>
        <?php get_footer();?>
    </body>
    </html>
<?php else : ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <?php if (empty(get_site_config()['title'])): ?>
            <title><?php echo esc_html(get_bloginfo('name')); ?> - <?php echo esc_html(get_bloginfo('description')); ?></title>
            <meta name="description" content="<?php echo esc_html(get_bloginfo('description')); ?>" />
        <?php else: ?>
            <title><?php echo get_site_config()['title']; ?></title>
            <meta name="keywords" content="<?php echo get_site_config()['keywords']; ?>" />
            <meta name="description" content="<?php echo get_site_config()['description']; ?>" />
        <?php endif; ?>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
    </head>
    <body>
        <?php get_header();?>
        <div class="box">
            <div class="main">
                <div class="list">
                    <ul>
                        <?php
                            $sticky = get_option('sticky_posts');
                            $args = array(
                                'post__not_in' => $sticky,
                                'paged' => get_query_var('paged') ? get_query_var('paged') : 1,
                            );

                            $loop = new WP_Query($args);
                            while($loop->have_posts()) : $loop->the_post();
                                get_template_part('item');
                            endwhile;
                        ?>

                        <?php
                            the_posts_pagination(array(
                                'min_pages' => 2,
                                'prev_text' => '上一页',
                                'next_text' => '下一页',
                            ));
                        ?>

                        <?php wp_reset_postdata(); ?>
                    </ul>
                </div>
            </div>
            <?php get_sidebar();?>
        </div>
        <?php get_footer();?>
    </body>
    </html>
<?php endif; ?>

