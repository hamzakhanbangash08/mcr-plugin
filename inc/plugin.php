<?php
if (!defined('ABSPATH')) exit;
if (!defined('MCR_PLUGIN_DIR_PATH')) {
    define('MCR_PLUGIN_DIR_PATH', plugin_dir_path(__FILE__));
}
if (!defined('MCR_PLUGIN_DIR_URL')) {
    define('MCR_PLUGIN_DIR_URL', plugin_dir_url(__FILE__));
}
if (!defined('MCR_PLUGIN_VERSION')) {
    define('MCR_PLUGIN_VERSION', '1.0.0');
}

class MCR_Plugin
{
    public function __construct()
    {
        $this->load_dependencies();
        // Admin Menu
        add_action('admin_menu', [$this, 'mcr_register_admin_menu']);

        // Settings & fields
        add_action('admin_init', [$this, 'mcr_register_settings']);

        // Handle Tools form (admin_post hook)
        add_action('admin_post_mcr_do_tool', [$this, 'mcr_handle_tools_action']);

        // Register Custom Post Type
        add_action('init', [$this, 'register_projects_post_type'], 0);


        // Scripts
        add_action('admin_enqueue_scripts', [$this, 'mcr_plugin_admin_script']);
        add_action('wp_enqueue_scripts', [$this, 'mcr_plugin_public_script']);

    }




    // Load other dependencies
    function load_dependencies()
    {
        //taxonomy file
        require_once MCR_PLUGIN_DIR_PATH . 'inc/taxonomy.php';
        //metboxes file
        require_once MCR_PLUGIN_DIR_PATH . 'inc/metaboxes.php';
        // shortcode file
        require_once MCR_PLUGIN_DIR_PATH . 'inc/shortcode.php';

        // votes.php store votes in database
  require_once MCR_PLUGIN_DIR_PATH . 'inc/voting.php';




    }

    // Admin scripts
    function mcr_plugin_admin_script()
{
    wp_enqueue_style('mcr-plugin-admin-style', MCR_PLUGIN_DIR_URL . 'assets/css/admin.css', "", MCR_PLUGIN_VERSION, 'all');
    wp_enqueue_script('mcr-plugin-admin-script', MCR_PLUGIN_DIR_URL . 'assets/js/admin.js', '', MCR_PLUGIN_VERSION, true);
}

    // Public scripts
    public function mcr_plugin_public_script()
{
    wp_enqueue_style('mcr-plugin-public-style', MCR_PLUGIN_DIR_URL . 'assets/css/public.css', '', MCR_PLUGIN_VERSION, 'all');
    wp_enqueue_script('mcr-plugin-public-script', MCR_PLUGIN_DIR_URL . 'assets/js/public.js', '', MCR_PLUGIN_VERSION, true);

    // 
    wp_enqueue_script( 'mcr-plugin-ajax-js', MCR_PLUGIN_DIR_URL . 'assets/js/ajax.js', ['jquery'],  MCR_PLUGIN_VERSION, true);

     wp_localize_script(
        'mcr-plugin-ajax-js',
        'mcr_ajax', // ✅ this is the JS object
        ['ajax_url' => admin_url('admin-ajax.php')] // ✅ correct file
    );
}


    /**
     * Register Admin Menu & Submenus
     */
    public function mcr_register_admin_menu()
    {
        $main_hook = add_menu_page(
            __('MCR Settings', 'mcr-plugin'), // Page title
            'MCR',                            // Menu title
            'manage_options',                 // Capability
            'mcr-plugin',                     // Slug
            [$this, 'mcr_render_settings_page'], // Callback
            'dashicons-admin-generic',        // Icon
            60                                // Position
        );

        add_submenu_page(
            'mcr-plugin',
            __('Tools', 'mcr-plugin'),
            'Tools',
            'manage_options',
            'mcr-plugin-tools',
            [$this, 'mcr_render_tools_page']
        );

        // Enqueue admin scripts only on our plugin pages
        add_action('admin_enqueue_scripts', function ($hook_suffix) use ($main_hook) {
            if ($hook_suffix !== $main_hook && strpos($hook_suffix, 'mcr-plugin') === false) {
                return;
            }
            wp_enqueue_style(
                'mcr-admin-css',
                MCR_PLUGIN_DIR_URL . 'admin/css/admin.css',
                [],
                MCR_PLUGIN_VERSION
            );
            wp_enqueue_script(
                'mcr-admin-js',
                MCR_PLUGIN_DIR_URL . 'admin/js/admin.js',
                ['jquery'],
                MCR_PLUGIN_VERSION,
                true
            );
        });
    }

    /**
     * Register Settings, Sections & Fields
     */
    public function mcr_register_settings()
    {
        register_setting('mcr_options_group', 'mcr_options', [$this, 'mcr_options_sanitize']);

        add_settings_section(
            'mcr_main_section',
            __('General Settings', 'mcr-plugin'),
            [$this, 'mcr_main_section_cb'],
            'mcr-plugin'
        );

        add_settings_field(
            'mcr_api_key',
            __('API Key', 'mcr-plugin'),
            [$this, 'mcr_field_api_key_cb'],
            'mcr-plugin',
            'mcr_main_section',
            ['label_for' => 'mcr_api_key']
        );

        add_settings_field(
            'mcr_welcome_text',
            __('Welcome Text', 'mcr-plugin'),
            [$this, 'mcr_field_welcome_text_cb'],
            'mcr-plugin',
            'mcr_main_section',
            ['label_for' => 'mcr_welcome_text']
        );

        add_settings_field(
            'mcr_checkbox_text',
            __('Enable Option', 'mcr-plugin'),
            [$this, 'mcr_field_checkbox_text_cb'],
            'mcr-plugin',
            'mcr_main_section',
            ['label_for' => 'mcr_checkbox_text']
        );
    }

    /* ---------- Section & Fields ---------- */

    public function mcr_main_section_cb()
    {
        echo '<p>' . esc_html__('Configure basic plugin options below.', 'mcr-plugin') . '</p>';
    }

    public function mcr_field_api_key_cb($args)
    {
        $options = get_option('mcr_options', []);
        $val = isset($options['api_key']) ? $options['api_key'] : '';
        printf(
            '<input type="text" id="%1$s" name="mcr_options[api_key]" value="%2$s" class="regular-text" />',
            esc_attr($args['label_for']),
            esc_attr($val)
        );
    }

    public function mcr_field_welcome_text_cb($args)
    {
        $options = get_option('mcr_options', []);
        $val = isset($options['welcome_text']) ? $options['welcome_text'] : '';
        printf(
            '<textarea id="%1$s" name="mcr_options[welcome_text]" rows="5" cols="50">%2$s</textarea>',
            esc_attr($args['label_for']),
            esc_textarea($val)
        );
    }

    public function mcr_field_checkbox_text_cb($args)
    {
        $options = get_option('mcr_options', []);
        $val = isset($options['checkbox_text']) ? $options['checkbox_text'] : 0;
        printf(
            '<input type="checkbox" id="%1$s" name="mcr_options[checkbox_text]" value="1" %2$s />',
            esc_attr($args['label_for']),
            checked(1, $val, false)
        );
    }

    /**
     * Sanitize Inputs
     */
    public function mcr_options_sanitize($input)
    {
        $output = [];

        if (isset($input['api_key'])) {
            $output['api_key'] = sanitize_text_field($input['api_key']);
        }

        if (isset($input['welcome_text'])) {
            $output['welcome_text'] = wp_kses_post($input['welcome_text']);
        }

        $output['checkbox_text'] = isset($input['checkbox_text']) ? 1 : 0;

        return $output;
    }

    /* ---------- Render Pages ---------- */

    public function mcr_render_settings_page()
    {
        if (!current_user_can('manage_options')) return;

        ?>
        <div class="wrap">
            <h1><?php esc_html_e('MCR Plugin Settings', 'mcr-plugin'); ?></h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('mcr_options_group');
                do_settings_sections('mcr-plugin');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function mcr_render_tools_page()
    {
        if (!current_user_can('manage_options')) return;

        ?>
        <div class="wrap">
            <h1><?php esc_html_e('MCR Tools', 'mcr-plugin'); ?></h1>
            <p><?php esc_html_e('Utility actions for MCR plugin can be added here.', 'mcr-plugin'); ?></p>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('mcr_tools_action', 'mcr_tools_nonce'); ?>
                <input type="hidden" name="action" value="mcr_do_tool" />
                <?php submit_button('Run Tool'); ?>
            </form>
        </div>
        <?php
    }

    /**
     * Handle Tools Form Submission
     */
    public function mcr_handle_tools_action()
    {
        if (!current_user_can('manage_options')) {
            wp_die('No permission');
        }
        if (!isset($_POST['mcr_tools_nonce']) || !wp_verify_nonce($_POST['mcr_tools_nonce'], 'mcr_tools_action')) {
            wp_die('Security check failed');
        }

        // Example task: clear transients or regenerate cache
        // delete_transient('mcr_some_cache');

        wp_safe_redirect(add_query_arg('mcr_tool_status', 'done', wp_get_referer()));
        exit;
    }



    // cpt functions can go here too if needed
    function register_projects_post_type() {
    $labels = array(
        'name'                  => _x('projects', 'Post Type General Name', 'text-domain'),
        'singular_name'         => _x('project', 'Post Type Singular Name', 'text-domain'),
        'menu_name'            => __('projects', 'text-domain'),
        'all_items'            => __('All projects', 'text-domain'),
        'add_new_item'         => __('Add New project', 'text-domain'),
        'add_new'              => __('Add New', 'text-domain'),
        'edit_item'            => __('Edit project', 'text-domain'),
        'update_item'          => __('Update project', 'text-domain'),
        'search_items'         => __('Search project', 'text-domain'),
    );

    $args = array(
        'label'                 => __('project', 'text-domain'),
        'labels'                => $labels,
        'supports'              => ["title","editor","thumbnail","author","revisions","comments"],
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_icon'             => 'dashicons-open-folder',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'show_in_rest'          => false,
    );

    register_post_type('projects', $args);
}

}
