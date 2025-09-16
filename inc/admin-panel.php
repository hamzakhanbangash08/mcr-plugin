<?php

  // Add admin menu page
  function mcr_add_admin_menu() {
      add_menu_page(
          __('mcr plugin system', 'text-domain'),  //page title
          __('mcr', 'text-domain'), //menu title
          'manage_options', //capability
          'mcr-settings', //menu slug
          'mcr_options_page', //callback function
          'dashicons-admin-generic',
          80
      );
  }
  add_action('admin_menu', 'mcr_add_admin_menu');
  
  // Register settings
  function mcr_settings_init() {
      add_settings_section(
          'mcr_options_section',
          __('create shortcode', 'text-domain'),
          function() {
              
          },
          'mcr-settings'
      );
  
      
      add_settings_field(
          'mcr_default_shortcoe_txt',
          __('default shortcode text', 'text-domain'),
          function() {
              $value = get_option('mcr_default_shortcoe_txt');
              ?>
              <input
              type="text"
              name="mcr_default_shortcoe_txt"
              id="mcr_default_shortcoe_txt"
              value="<?php echo esc_attr($value); ?>"
              class="regular-text"
              placeholder="this is a text shortcode"
          />
              
              <?php
          },
          'mcr-settings',
          'mcr_options_section'
      );
  
      register_setting('mcr_options', 'mcr_default_shortcoe_txt');

      add_settings_field(
          'mcr_enable_shortcode_tx',
          __('enable short code ', 'text-domain'),
          function() {
              $value = get_option('mcr_enable_shortcode_tx');
              ?>
              <select
              name="mcr_enable_shortcode_tx"
              id="mcr_enable_shortcode_tx"
              class="regular-text"
          >
              <option value=""><?php _e('Select an option', 'text-domain'); ?></option>
              <?php
              // Example options - replace with actual options
              $options = array(
                  'yes' => __('yes', 'text-domain'),
                  'no' => __('no', 'text-domain'),
                  'maybe' => __('maybe', 'text-domain'),
              );
              
              foreach ($options as $option_value => $option_label) {
                  printf(
                      '<option value="%s" %s>%s</option>',
                      esc_attr($option_value),
                      selected($value, $option_value, false),
                      esc_html($option_label)
                  );
              }
              ?>
          </select>
              
              <?php
          },
          'mcr-settings',
          'mcr_options_section'
      );
  
      register_setting('mcr_options', 'mcr_enable_shortcode_tx');
  }
  add_action('admin_init', 'mcr_settings_init');
  
  // Create the options page
  function mcr_options_page() {
      ?>
      <div class="wrap">
          <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
          <form action="options.php" method="post">
              <?php
              settings_fields('mcr_options');
              do_settings_sections('mcr-settings');
              submit_button();
              ?>
          </form>
      </div>
      <?php
  }