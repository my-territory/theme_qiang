<?php if ( wp_is_mobile() ) : ?>
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <title><?php echo esc_html(get_the_title()); ?> - <?php echo esc_html(get_bloginfo('name')); ?></title>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style_m.css">
    </head>
    <body>
        <?php get_template_part('header_m');?>
        <?php custom_breadcrumb(); ?>
        <div class="post-content">
            <h1><?php echo esc_html( get_the_title() ); ?></h1>
            <div class="post-content-body"><?php the_content(); ?></div>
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
        <title><?php echo esc_html(get_the_title()); ?> - <?php echo esc_html(get_bloginfo('name')); ?></title>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
    </head>
    <body>
        <?php get_header();?>
        <div class="box">
            <div class="main">
                <div class="crumbs"><span class="iconfont icon-home"></span><a href="<?php echo get_bloginfo('wpurl')?>">首页</a><span class="iconfont icon-arrow-right-bold"></span><span><?php echo esc_html(get_the_title()); ?></span></div>
                <div class="main-post">
                    <h1><?php echo esc_html(get_the_title()); ?></h1>
                    <div class="main-post-content"><?php the_content(); ?></div>
                </div>
            </div>
            <?php get_sidebar();?>
        </div>
        <?php get_footer();?>
    </body>
    </html>
<?php endif; ?>