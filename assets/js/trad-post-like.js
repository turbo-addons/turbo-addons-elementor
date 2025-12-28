jQuery(function ($) {

    $('.trad-post-like-wrapper button').on('click', function () {

                const wrapper = $(this).closest('.trad-post-like-wrapper');
        const postId = wrapper.data('post-id');
        const vote = $(this).hasClass('trad-like-btn') ? 'like' : 'unlike';

        $.post(tradPostLike.ajaxurl, {
            action: 'trad_post_vote',
            nonce: tradPostLike.nonce,
            post_id: postId,
            vote: vote
        }, function (res) {
   
            if (!res.success) return;
            
   
            wrapper.find('.trad-like-btn .count').text(res.data.like);
            wrapper.find('.trad-unlike-btn .count').text(res.data.unlike);

            wrapper.find('button').removeClass('active');

            if (res.data.active === 'like') {
                wrapper.find('.trad-like-btn').addClass('active');
                   
            }

            if (res.data.active === 'unlike') {
                wrapper.find('.trad-unlike-btn').addClass('active');
                   
            }
        });
    });
});
