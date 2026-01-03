<?php
function get_site_config() {
    return array(
        // 首页标题，如果为空则首页是：站点标题 - 副标题
        'title' => '小强博客 - 也仅仅是网络上的一片净土而已',
        // 首页关键词
        'keywords' => '技术,生活,记录',
        // 首页描述
        'description' => '分享、记录我的生活与成长。',
        // 网站描述
        'siteDescription' => '
            <p>你看那，一生如梦终成幻，你看这，世间风雨几度寒，</p>
            <p>你看那，孤舟自渡自搁浅，你看他，一人走过几十年。</p>
        ',
        // 全局Banner
        'banner' => '/wp-content/themes/qiang/images/banner.png',
        // PC端小LOGO
        'smallLogo' => '/wp-content/themes/qiang/images/allSmallLogo.png',
        // PC端大LOGO | 移动端LOGO
        'largeLogo' => '/wp-content/themes/qiang/images/allLargeLogo.png',
        // 尾部版权 | 可放全局代码
        'footerCopyright' => '
            <p>©CopyRight 2024- 2025<a href="/">小强博客</a>Inc All Rights Reserved.</p>
            <p><span>Powered by<a href="https://cn.wordpress.org/" target="_blank" rel="nofollow">WordPress.</a></span><span><a href="https://bbs.my-territory.site/" target="_blank" rel="nofollow">本站模板</a></span></p>
        ',
    );
}

// 控制摘要字数（中文字符）
add_filter('excerpt_length', function($length) {
    return 188; // 这里设置为30个中文字符（实际为单词数，中文按字算需调整）
}, 999);

// 添加面包屑导航函数
function custom_breadcrumb() {
    $output = '<div class="crumbs">';
    // 首页链接
    $output .= '<span class="iconfont icon-home"></span><a href="' . esc_url(home_url('/')) . '">首页</a>';

    if (is_category()) {
        // 分类页逻辑（复用之前的分类处理）
        $current_cat = get_queried_object();
        $parent_cats = get_ancestors($current_cat->term_id, 'category');
        $parent_cats = array_reverse($parent_cats);
        foreach ($parent_cats as $parent_cat_id) {
            $parent_cat = get_term($parent_cat_id, 'category');
            $output .= '<span class="iconfont icon-arrow-right-bold"></span><a href="' . esc_url(get_category_link($parent_cat_id)) . '">' . esc_html($parent_cat->name) . '</a>';
        }
        $output .= '<span class="iconfont icon-arrow-right-bold"></span><span>' . esc_html($current_cat->name) . '</span>';
    } elseif (is_single()) {
        // 内容详情页逻辑
        $post_cats = get_the_category();
        if (!empty($post_cats)) {
            // 取第一个分类（可根据需求调整为所有分类）
            $primary_cat = $post_cats[0];
            $parent_cats = get_ancestors($primary_cat->term_id, 'category');
            $parent_cats = array_reverse($parent_cats);
            // 输出分类路径
            foreach ($parent_cats as $parent_cat_id) {
                $parent_cat = get_term($parent_cat_id, 'category');
                $output .= '<span class="iconfont icon-arrow-right-bold"></span><a href="' . esc_url(get_category_link($parent_cat_id)) . '">' . esc_html($parent_cat->name) . '</a>';
            }
            // 输出当前分类链接
            $output .= '<span class="iconfont icon-arrow-right-bold"></span><a href="' . esc_url(get_category_link($primary_cat->term_id)) . '">' . esc_html($primary_cat->name) . '</a>';
        }
        // 输出文章标题（无链接）
        $output .= '<span class="iconfont icon-arrow-right-bold"></span><span>' . esc_html(get_the_title()) . '</span>';
    }

    $output .= '</div>';
    echo $output;
}
register_nav_menus(array(
    'primary' => '主导航菜单', // 可以在后台外观->菜单中看到这个位置
));

// 实现代码压缩功能
function wp_compress_html($buffer) {
    // 只在前端启用压缩
    if (is_admin() || defined('DOING_AJAX') && DOING_AJAX) {
        return $buffer;
    }

    $initial = strlen($buffer);
    $buffer = preg_replace('/<!--[^\[><!]*-->/si', '', $buffer);
    $buffer = preg_replace('/\s+/', ' ', $buffer);
    $buffer = preg_replace('/\s*(<[^>]+>)\s*/', '$1', $buffer);
    $final = strlen($buffer);
    return $buffer;
}
ob_start('wp_compress_html');
// 注册自定义字段到 REST API
function register_map_meta_fields() {
    register_meta('post', 'map_name', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
    ));
    
    register_meta('post', 'map_longitude', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
    ));
    
    register_meta('post', 'map_latitude', array(
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
    ));
}
add_action('init', 'register_map_meta_fields');

if ( ! function_exists( 'get_cravatar_url' ) ) {
    /**
    *  把Gravatar头像服务替换为Cravatar
    * @param string $url
    * @return string
    */
    function get_cravatar_url( $url ) {
        $sources = array(
            'www.gravatar.com',
            '0.gravatar.com',
            '1.gravatar.com',
            '2.gravatar.com',
            'secure.gravatar.com',
            'cn.gravatar.com'
        );
        return str_replace( $sources, 'cravatar.cn', $url );
    }
    add_filter( 'um_user_avatar_url_filter', 'get_cravatar_url', 1 );
    add_filter( 'bp_gravatar_url', 'get_cravatar_url', 1 );
    add_filter( 'get_avatar_url', 'get_cravatar_url', 1 );
}