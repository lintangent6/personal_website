function add_index_route() {
    // 为 index 添加路由
    add_rewrite_rule(
        '^index/?$',
        'index.php?static_page=index',
        'top'
    );
    
   
    add_rewrite_rule(
        '^management/?$',
        'index.php?static_page=management',
        'top'
    );
     add_rewrite_rule(
        '^zongpeilin/?$',
        'index.php?static_page=zongpeilin',
        'top'
    );
}
add_action('init', 'add_index_route');

function add_index_query_var($vars) {
    $vars[] = 'static_page';
    return $vars;
}
add_filter('query_vars', 'add_index_query_var');

function load_index_template($template) {
    if (get_query_var('static_page') == 'index') {
        return get_template_directory() . '/myindex.html';
    }
    if (get_query_var('static_page') == 'management') {
        return get_template_directory() . '/Cats.html';
    }
    return $template;
}
add_filter('template_include', 'load_index_template');