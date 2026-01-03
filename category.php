<?php if ( wp_is_mobile() ) : ?>
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <title><?php single_cat_title(); ?> - <?php echo esc_html(get_bloginfo('name')); ?></title>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style_m.css">
    </head>
    <body>
        <?php get_template_part('header_m');?>
        <?php custom_breadcrumb(); ?>
        <div class="list">
            <ul>
                <?php
                    while(have_posts()){
                        the_post();
                        get_template_part('item_m');
                    }
                    the_posts_pagination(array(
                        'min_pages' => 2,
                        'prev_text' => '上一页',
                        'next_text' => '下一页',
                    ));
                ?>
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
        <title><?php single_cat_title(); ?> - <?php echo esc_html(get_bloginfo('name')); ?></title>
        <meta name="description" content="<?php echo esc_attr(wp_strip_all_tags(category_description())); ?>" />
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
    </head>
    <body>
        
        <?php get_header();?>
        <div class="box">
            <div class="main">
                <?php custom_breadcrumb(); ?>
                <div class="list">
                    <ul>
                        <?php
                            while(have_posts()){
                                the_post();
                                get_template_part('item');
                            }
                            the_posts_pagination(array(
                                'min_pages' => 2,
                                'prev_text' => '上一页',
                                'next_text' => '下一页',
                            ));
                        ?>
                    </ul>
                </div>
            </div>
            <?php get_sidebar();?>
        </div>
        <?php get_footer();?>
    </body>
    </html>
<?php endif; ?>