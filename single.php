<?php if ( wp_is_mobile() ) : ?>
    <!DOCTYPE html>
    <html lang="zh-CN">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <title><?php echo esc_html(get_the_title()); ?> - <?php
            $post_categories = get_the_category();
            if (!empty($post_categories)) {
                echo esc_html($post_categories[0]->name);
            }
        ?> - <?php echo esc_html(get_bloginfo('name')); ?></title>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style_m.css">
    </head>
    <body>
        <?php get_template_part('header_m');?>
        <?php custom_breadcrumb(); ?>
        <div class="post-content">
            <?php if ( get_the_title() ) : ?>
            <h1><?php echo esc_html( get_the_title() ); ?></h1>
            <div class="post-content-info">
                <?php
                    // 分类
                    $categories = get_the_category();
                    if (!empty($categories)) {
                        $first_category = $categories[0];
                        echo '<span><i class="iconfont icon-modular"></i><a href="' . esc_url(get_category_link($first_category->term_id)) . '">' . esc_html($first_category->name) . '</a></span>';
                    }
                ?>
                <span><i class="iconfont icon-time"></i><?php echo esc_html(get_the_date('Y-m-d H:i')); ?></span>
                <span><i class="iconfont icon-comment"></i><?php echo get_comments_number();?></span>
            </div>
            <?php endif; ?>

            <div class="post-content-body" <?php if ( ! get_the_title() ) echo 'style="padding-top:1rem;"'; ?>><?php the_content(); ?></div>
            <?php $map_name = get_post_meta(get_the_ID(), 'map_name', true); ?>
            <?php if ($map_name) : ?>
                <div class="post-map">
                    <i class="iconfont icon-weizhi"></i><span><?php echo esc_html($map_name); ?></span>
                </div>
            <?php endif; ?>
            <?php $images = get_attached_media('image');if (!empty($images)) {?>
                <div class="post-body-files">
                    <?php
                        $count = 0;
                        foreach ($images as $image) {
                            if ($count >= 9) break;
                            echo '<a href="' . esc_url(wp_get_attachment_url($image->ID)) . '" target="_blank"><img src="' . esc_url(wp_get_attachment_thumb_url($image->ID)) . '" alt="' . esc_attr(get_post_meta($image->ID, '_wp_attachment_image_alt', true)) . '"></a>';
                            $count++;
                        }
                    ?>
                </div>
            <?php }?>

            <?php if ( !get_the_title() ) : ?>
                <div class="post-additional-info">
                    <span>
                        <i class="iconfont icon-modular"></i>
                        <?php the_category(', '); ?>
                    </span>

                    <span>
                        <i class="iconfont icon-time"></i>
                        <?php the_time('Y-m-d H:i'); ?>
                    </span>

                    <span>
                        <i class="iconfont icon-comment"></i>
                        <?php comments_popup_link('0 条评论', '1 条评论', '% 条评论', '', '评论已关闭'); ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
        <?php comments_template( '/comments_m.php' ); ?>
        <?php get_footer();?>
    </body>
    </html>
<?php else : ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo esc_html(get_the_title()); ?> - <?php
            $post_categories = get_the_category();
            if (!empty($post_categories)) {
                echo esc_html($post_categories[0]->name);
            }
        ?> - <?php echo esc_html(get_bloginfo('name')); ?></title>
        <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/style.css">
    </head>
    <body>
        <?php get_header();?>
        <div class="box">
            <div class="main">
                <?php custom_breadcrumb(); ?>
                <div class="main-post">
                    <?php if ( get_the_title() ) : ?>
                        <h1><?php echo esc_html( get_the_title() ); ?></h1>
                        <div class="main-post-content-info">
                            <?php
                                // 分类
                                $categories = get_the_category();
                                if (!empty($categories)) {
                                    $first_category = $categories[0];
                                    echo '<span><i class="iconfont icon-modular"></i><a href="' . esc_url(get_category_link($first_category->term_id)) . '">' . esc_html($first_category->name) . '</a></span>';
                                }
                            ?>
                            <?php
                                // 标签
                                $post_tags = get_the_tags();
                                if ($post_tags) {
                                    echo '<span><i class="iconfont icon-discount"></i>';
                                    foreach ($post_tags as $tag) {
                                        echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '">' . esc_html($tag->name) . '</a>, ';
                                    }
                                    echo '</span>';
                                }
                            ?>
                            <span><i class="iconfont icon-time"></i><?php echo esc_html(get_the_date('Y-m-d H:i')); ?></span>
                            <span><i class="iconfont icon-comment"></i><?php echo get_comments_number();?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="main-post-content" <?php if ( ! get_the_title() ) echo 'style="padding-top:20px;"'; ?>><?php the_content(); ?></div>
                    <?php $map_name = get_post_meta(get_the_ID(), 'map_name', true); ?>
                    <?php if ($map_name) : ?>
                        <div class="post-map">
                            <i class="iconfont icon-weizhi"></i><span><?php echo esc_html($map_name); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php $images = get_attached_media('image');if (!empty($images)) {?>
                        <div class="main-post-content-files">
                            <?php
                                $count = 0;
                                foreach ($images as $image) {
                                    if ($count >= 9) break;
                                    echo '<a href="' . esc_url(wp_get_attachment_url($image->ID)) . '" target="_blank"><img src="' . esc_url(wp_get_attachment_thumb_url($image->ID)) . '" alt="' . esc_attr(get_post_meta($image->ID, '_wp_attachment_image_alt', true)) . '"></a>';
                                    $count++;
                                }
                            ?>
                        </div>
                    <?php }?>

                    <?php if ( !get_the_title() ) : ?>
                    <div class="post-additional-info">
                        <span>
                            <i class="iconfont icon-modular"></i>
                            <?php the_category(', '); ?>
                        </span>

                        <span>
                            <i class="iconfont icon-time"></i>
                            <?php the_time('Y-m-d H:i'); ?>
                        </span>

                        <span>
                            <i class="iconfont icon-comment"></i>
                            <?php comments_popup_link('0 条评论', '1 条评论', '% 条评论', '', '评论已关闭'); ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    
                </div>
                <div class="upper-lower-parts">
                    <?php
                        $prev_post = get_previous_post();
                        $next_post = get_next_post();
                    ?>
                    <!-- 显示上一篇 -->
                    <?php if ( ! empty( $prev_post ) ) : ?>
                        <p>上一篇：
                            <a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>">
                                <?php
                                    $title = get_the_title( $prev_post->ID );
                                    echo ! empty( $title ) ? esc_html( $title ) : '空标题';
                                ?>
                            </a>
                        </p>
                    <?php endif; ?>

                    <!-- 显示下一篇 -->
                    <?php if ( ! empty( $next_post ) ) : ?>
                        <p>下一篇：
                            <a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>">
                                <?php
                                    $title = get_the_title( $next_post->ID );
                                    echo ! empty( $title ) ? esc_html( $title ) : '空标题';
                                ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
                <?php comments_template();?>
            </div>
            <?php get_sidebar();?>
        </div>
        <?php get_footer();?>
    </body>
    </html>
<?php endif; ?>