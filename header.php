<div class="header" style="background: url('<?php echo get_site_config()['banner'];?>') no-repeat center / 100% 100%;">
    <div class="top">
        <div class="logo">
            <a href="<?php echo home_url();?>"><img src="<?php echo get_site_config()['smallLogo'];?>" alt="<?php echo esc_html(get_bloginfo('name')); ?>"></a>
        </div>
        <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container' => 'div',
                'container_class' => 'nav',
                'menu_class' => '',
                'menu_id' => '',
                'items_wrap' => '<ul>%3$s</ul>',
                'depth' => 2,
                'fallback_cb' => function() { 
                    echo '<ul><li><a href="'.home_url().'">首页</a></li></ul>';
                },
                'walker' => new class extends Walker_Nav_Menu {
                    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
                        $output .= '<li>';
                        $output .= '<a href="'.esc_url($item->url).'">'.$item->title;
                        if($args->walker->has_children){
                            $output .= '<span class="iconfont icon-arrow-down-filling"></span>';
                        }
                        $output .= '</a>';
                    }
                }
            ));
        ?>
    </div>
    <div class="site-info">
        <a href="<?php echo home_url();?>" class="image-logo"><img src="<?php echo get_site_config()['largeLogo'];?>" alt="<?php echo esc_html(get_bloginfo('name')); ?>"></a>
        <div class="site-name"><h2><a href="<?php echo home_url();?>"><?php echo esc_html(get_bloginfo('name')); ?></a></h2></div>
        <div class="site-description"><?php echo get_site_config()['siteDescription'];?></div>
    </div>
</div>