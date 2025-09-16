jQuery(document).ready(function($) {
    $(document).on('click', '.mcr-like, .mcr-dislike', function(e) {
        e.preventDefault();

        var post_id = $(this).data('post-id'); 
        var user_id = $(this).data('user-id'); 
        var vote    = $(this).data('vote');

        if (!user_id) {
            alert('❌ Failed: Please login first!');
        } else {
            $.ajax({
                url : mcr_ajax.ajax_url,   // ✅ now works
                type : 'POST',
                data : {
                    action : 'mcr_post_voting',
                    pid    : post_id,
                    uid    : user_id,
                    vote   : vote
                },
                success:function(response) {
                    if(response.success){
                        alert(response.data.message);
                    } else {
                        alert('❌ Error: ' + response.data.message);
                    }
                }
            });
        }
    });
});
