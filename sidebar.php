<div class="sidebar">
    <?php
        $sticky = get_option('sticky_posts');
        if (!empty($sticky)) {
            echo '<div class="sidebar-item"><div class="sidebar-item-title"><span class="iconfont icon-caps-unlock-filling"></span><h3>全局置顶</h3></div><ul class="sidebar-item-sticky-post">';
            $args = array(
                'post__in' => $sticky,
                'ignore_sticky_posts' => 1
            );
            $query = new WP_Query($args);
            if ($query->have_posts()) {
                $counter = 1; // 初始化计数器
                while ($query->have_posts()) {
                    $query->the_post();
                    ?>
                    <li><span><?php echo $counter; ?></span><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
                    <?php
                    $counter++; // 计数器递增
                }
                wp_reset_postdata();
            }
            echo '</ul></div>';
        }
    ?>
    <div class="sidebar-item">
        <div class="sidebar-item-title"><span class="iconfont icon-24gf-tags2"></span><h3>标签推荐</h3></div>
        <ul class="sidebar-item-tags">
            <?php
                $tags = get_tags(array(
                    'number' => 20,
                    'orderby' => 'count',
                    'order' => 'DESC',
                    'hide_empty' => true
                ));

                if ($tags) {
                    foreach ($tags as $tag) {
                        echo '<li>';
                        echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '" title="查看包含该标签的文章">';
                        echo esc_html($tag->name) . ' (' . intval($tag->count) . ')';
                        echo '</a></li>';
                    }
                } else {
                    echo '<li>暂无标签</li>';
                }
            ?>
        </ul>
    </div>
</div>