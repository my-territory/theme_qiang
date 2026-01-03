<li<?php echo get_the_title() ? '' : ' class="record-item"'; ?>>
    <?php if ( get_the_title() ) : ?>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
    <?php endif; ?>
    
    <?php echo get_the_title() ? the_excerpt() : the_content(); ?>

    <?php if ( $map_name = get_post_meta( get_the_ID(), 'map_name', true ) ) : ?>
    <div class="post-map">
        <i class="iconfont icon-weizhi"></i><span><?php echo esc_html( $map_name ); ?></span>
    </div>
    <?php endif; ?>

    <?php $images = get_attached_media('image'); if (!empty($images)) : ?>
    <div class="post-files">
        <?php
            $images = get_attached_media('image');
            $count = 0;
            foreach ($images as $image) {
                if ($count >= 9) break;
                echo '<a href="' . esc_url(wp_get_attachment_url($image->ID)) . '" target="_blank"><img src="' . esc_url(wp_get_attachment_thumb_url($image->ID)) . '" alt="' . esc_attr(get_post_meta($image->ID, '_wp_attachment_image_alt', true)) . '"></a>';
                $count++;
            }
        ?>
    </div>
    <?php endif; ?>

    
    <?php $videos = get_attached_media('video'); if (!empty($videos)) : ?>
    <div class="post-files-video">
        <?php
        $videos = get_attached_media('video');
        $count = 0;
        foreach ($videos as $video) {
            if ($count >= 9) break;
            $video_url = esc_url(wp_get_attachment_url($video->ID));
            ?>
            <video controls preload="metadata">
                <source src="<?php echo $video_url; ?>" type="video/mp4">
            </video>
            <?php
            $count++;
        }
        ?>
    </div>
    <?php endif; ?>

    <div class="post-additional-info">
        <span><i class="iconfont icon-modular"></i><?php the_category(', '); ?></span>
        <?php if (has_tag()) : ?>
        <span><i class="iconfont icon-discount"></i><?php the_tags('', ', ', ''); ?></span>
        <?php endif; ?>
        <span><i class="iconfont icon-time"></i><?php the_time('Y-m-d H:i'); ?></span>
        <span><i class="iconfont icon-comment"></i><?php echo get_comments_number(); ?></span>
        <div class="post-additional-info-detail-button"><a href="<?php the_permalink(); ?>">查看详情</a><i class="iconfont icon-arrow-right-bold"></i></div>
    </div>
</li>