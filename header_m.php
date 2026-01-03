<div class="header" style="background: url('<?php echo get_site_config()['banner'];?>') no-repeat center / 100% 100%;">
    <a href="<?php echo home_url();?>" class="image-logo"><img src="<?php echo get_site_config()['largeLogo'];?>" alt="<?php echo esc_html(get_bloginfo('name')); ?>"></a>
    <h2 class="site-name"><a href="<?php echo home_url();?>"><?php echo esc_html(get_bloginfo('name')); ?></a></h2>
    <div class="site-description"><?php echo get_site_config()['siteDescription'];?></div>
</div>

<?php
    wp_nav_menu(array(
        'theme_location' => 'primary',
        'container' => 'div',
        'container_class' => 'header-nav',
        'menu_class' => '',
        'menu_id' => '',
        'items_wrap' => '<ul>%3$s</ul>',
        // 将深度设置为1，以避免输出子菜单
        'depth' => 1,
        'fallback_cb' => function() { 
            echo '<ul><li><a href="'.home_url().'">首页</a></li></ul>';
        },
        'walker' => new class extends Walker_Nav_Menu {
            function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0) {
                $output .= '<li>';
                $output .= '<a href="'.esc_url($item->url).'">'.$item->title.'</a>';
                $output .= '</li>';
            }
        }
    ));
?>