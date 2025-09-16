<?php 

function mcr_test_shortcode()
{
    $db_value = get_option( 'mcr_default_shortcoe_txt' );
    if(!empty($db_value)){
      return $db_value;
    } else {
        return "this is a test shortcode. we are checked database value";
    }
  
}

add_shortcode( 'mcr', 'mcr_test_shortcode' );

function content_shortcode()
{
   return "<h1>hi my name is hamza khan bangash</h1>";
}

add_shortcode( 'testcode', 'content_shortcode' );


// enclosing shortcode
function enclosing_shortcode($atts, $content = null)
{
    // return "<div class='enclosing-shortcode'>" . do_shortcode($content) . "</div>";

    return $content;
}

add_shortcode( 'enclosing', 'enclosing_shortcode' );



// shortcode with href attribute
function enclosing_with_hreft_shortcode($atts, $content = null)
{
   $html = '<a href="https://laravel.com/docs/12.x" target="_blank">';
   $html .= $content;
   $html .= '</a>';

   return $html;
}

add_shortcode( 'enclosingwithhref', 'enclosing_with_hreft_shortcode' );



// Dynamic Anchor shortcode with multiple parameters
function dynamic_anchor_shortcode($atts, $content = null)
{
    // Default values
    $atts = shortcode_atts(
        array(
            'url'    => 'https://example.com', // agar user URL na de to default
            'target' => '_blank',              // default open new tab
            'class'  => 'custom-link'          // CSS class agar styling karni ho
        ),
        $atts,
        'dynamicanchor'
    );

    // Anchor tag build karna
    $html = '<a href="' . esc_url($atts['url']) . '" target="' . esc_attr($atts['target']) . '" class="' . esc_attr($atts['class']) . '">';
    // $html .= do_shortcode($content);
    $html .= $content;
    $html .= '</a>';

    return $html;
}

add_shortcode('dynamicanchor', 'dynamic_anchor_shortcode');



// multiple aparameter pass karty hai
// Upgraded Dynamic Anchor Shortcode
function upgraded_dynamic_anchor_shortcode($atts, $content = null)
{
    // Default attributes
    $atts = shortcode_atts(
        array(
            'url'      => 'https://example.com', // default URL
            'target'   => '_blank',              // default open new tab
            'newtab'   => 'true',                // true/false
            'class'    => 'custom-link',         // custom CSS class
            'style'    => '',                    // inline styles
            'rel'      => '',                    // rel attribute (nofollow, noopener, etc.)
            'download' => '',                    // file download
            'icon'     => ''                     // optional icon class
        ),
        $atts,
        'dynamicanchor'
    );

    // Target handle based on newtab option
    $target = ($atts['newtab'] === 'true') ? '_blank' : '_self';

    // Optional icon HTML
    $icon_html = !empty($atts['icon']) ? '<i class="' . esc_attr($atts['icon']) . '"></i> ' : '';

    // Optional download attribute
    $download_attr = !empty($atts['download']) ? ' download="' . esc_attr($atts['download']) . '"' : '';

    // Build anchor tag
    $html = '<a href="' . esc_url($atts['url']) . '"';
    $html .= ' target="' . esc_attr($target) . '"';
    $html .= ' class="' . esc_attr($atts['class']) . '"';
    $html .= !empty($atts['style']) ? ' style="' . esc_attr($atts['style']) . '"' : 'style="background-color: yellow; padding: 5px; text-decoration: none; border-radius: 5px;"';
    $html .= !empty($atts['rel']) ? ' rel="' . esc_attr($atts['rel']) . '"' : '';
    $html .= $download_attr . '>';
    $html .= $icon_html . do_shortcode($content);
    $html .= '</a>';

    return $html;
}

add_shortcode('dynamicanchortag', 'upgraded_dynamic_anchor_shortcode');



// shortcode about two button
// Shortcode function
// Shortcode with Like/Dislike buttons
function mcr_post_voting_button($atts) {
    // Default attributes
    $atts = shortcode_atts(
        array(
            'like'    => '👍 Like',
            'dislike' => '👎 Dislike',
        ),
        $atts,
        'mcr_voting'
    );

    // Current Post & User IDs
    $post_id = get_the_ID();          // post ka ID
    $user_id = get_current_user_id(); // logged-in user ka ID

    // Like button
    $like_btn = sprintf(
        '<button class="mcr-like" data-post-id="%s" data-user-id="%s" data-vote="like">%s</button>',
        $post_id,
        $user_id,
        esc_html($atts['like'])
    );

    // Dislike button
    $dislike_btn = sprintf(
        '<button class="mcr-dislike" data-post-id="%s" data-user-id="%s" data-vote="dislike">%s</button>',
        $post_id,
        $user_id,
        esc_html($atts['dislike'])
    );

    // Wrap buttons in container
    $output = sprintf(
        '<div class="mcr-vote-buttons">%s %s</div>',
        $like_btn,
        $dislike_btn
    );

    return $output;
}

// Register shortcode
add_shortcode('mcr_voting', 'mcr_post_voting_button');




// like and dislike also content inside shortcode
// shortcode about two button




// API WORKING

function mcr_github_card_shortcode($atts) {
    $user = isset($atts['user']) ? sanitize_text_field($atts['user']) : 'wpacademy';

    $url = 'https://api.github.com/users/' . urlencode($user);

    $response = wp_remote_get($url, [
        'timeout' => 30,
        'headers' => [
            'User-Agent' => 'WordPress'
        ]
    ]);

    if (is_wp_error($response)) {
        return '<div class="alert alert-danger">Error fetching data: ' . $response->get_error_message() . '</div>';
    }

    $status_code = wp_remote_retrieve_response_code($response);

    if ($status_code != 200) {
        return '<div class="alert alert-warning">API returned status code: ' . $status_code . '</div>';
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);

    if (empty($data)) {
        return '<div class="alert alert-info">No data returned from API.</div>';
    }

    // Output HTML
    ob_start(); ?>
    
    <div class="card github-card text-center">
        <img src="<?php echo esc_url($data['avatar_url']); ?>" class="card-img-top github-avatar" alt="<?php echo esc_attr($data['login']); ?>">
        <div class="card-body">
            <h5 class="card-title"><?php echo esc_html($data['login']); ?></h5>
            <p class="card-text">
                <strong>Public Repos:</strong> <?php echo esc_html($data['public_repos']); ?><br>
                <strong>Followers:</strong> <?php echo esc_html($data['followers']); ?><br>
                <strong>Following:</strong> <?php echo esc_html($data['following']); ?>
            </p>
            <a href="<?php echo esc_url($data['html_url']); ?>" class="btn btn-gradient-primary" target="_blank">View Profile</a>
        </div>
    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('MCR_GITHUB_CARD', 'mcr_github_card_shortcode');



