<?php

/**
 * Register settings, sections, fields using Settings API
 */
 function mcr_register_settings()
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

     function mcr_main_section_cb()
    {
        echo '<p>' . esc_html__('Configure basic plugin options below.', 'mcr-plugin') . '</p>';
    }

    function mcr_field_api_key_cb($args)
    {
        $options = get_option('mcr_options', []);
        $val = isset($options['api_key']) ? $options['api_key'] : '';
        printf(
            '<input type="text" id="%1$s" name="mcr_options[api_key]" value="%2$s" class="regular-text" />',
            esc_attr($args['label_for']),
            esc_attr($val)
        );
    }

 function mcr_field_welcome_text_cb($args)
    {
        $options = get_option('mcr_options', []);
        $val = isset($options['welcome_text']) ? $options['welcome_text'] : '';
        printf(
            '<textarea id="%1$s" name="mcr_options[welcome_text]" rows="5" cols="50">%2$s</textarea>',
            esc_attr($args['label_for']),
            esc_textarea($val)
        );
    }

     function mcr_field_checkbox_text_cb($args)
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
     function mcr_options_sanitize($input)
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

     function mcr_render_settings_page()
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

     function mcr_render_tools_page()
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
     function mcr_handle_tools_action()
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


