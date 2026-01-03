<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php single_cat_title(); ?> - <?php echo esc_html(get_bloginfo('name')); ?></title>
    <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
</head>
<body>
    <?php get_header();?>
    <div class="box">
        <div class="main">
            <div class="crumbs"><span class="iconfont icon-home"></span><a href="<?php echo get_bloginfo('wpurl')?>">首页</a><span class="iconfont icon-arrow-right-bold"></span><span>TAGs：<?php single_cat_title(); ?></span></div>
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
