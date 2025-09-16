

<?php
function mcr_post_voting_callback() {
    global $wpdb;

    $post_id = intval($_POST['pid']);
    $user_id = intval($_POST['uid']);
    $vote    = sanitize_text_field($_POST['vote']); // like/dislike

    if (!empty($post_id) && !empty($user_id)) {
        $table_votes = $wpdb->prefix . 'votes';

        $query = $wpdb->insert(
            $table_votes,
            array(
                'post_id'   => $post_id,
                'user_id'   => $user_id,
                'vote_type' => $vote,
            ),
            array('%d','%d','%s')
        );

        if ($query) {
            wp_send_json_success(["message" => "✅ Vote successfully created"]);
        } else {
            wp_send_json_error(["message" => $wpdb->last_error]);
        }
    } else {
        wp_send_json_error(["message" => "Invalid post or user"]);
    }
}

add_action('wp_ajax_mcr_post_voting', 'mcr_post_voting_callback');
add_action('wp_ajax_nopriv_mcr_post_voting', 'mcr_post_voting_callback'); // optional for guest users
