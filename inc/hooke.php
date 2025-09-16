<?php


// action
function mcr_plugin_footer_script()
{
    echo '<span class="mcr-plugin-copyright">copyright &copy; ' . date('Y') . ' Hamza Khan bangash</span>';
}

add_action('wp_footer', 'mcr_plugin_footer_script', 100);

// filter

function mcr_plugin_title_script($title)  {

    $emoji = '😊';
    
    return $title . ' ' . $emoji;   

}

add_filter( 'the_title', 'mcr_plugin_title_script', 10, 2 );

//  

function excerpt_length($excerpt)  {

    return 20;   

}
add_filter( 'excerpt_length', 'excerpt_length', 999 );  


