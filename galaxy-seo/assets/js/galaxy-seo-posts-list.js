jQuery(document).ready(function($) {
    var currentPostId = null;
    
    $('.galaxy-seo-edit-link').on('click', function(e) {
        e.preventDefault();
        currentPostId = $(this).data('post-id');
        openSeoModal(currentPostId);
    });
    
    $('.galaxy-seo-modal-close, .galaxy-seo-cancel-btn').on('click', function() {
        closeSeoModal();
    });
    
    $('.galaxy-seo-modal-overlay').on('click', function() {
        closeSeoModal();
    });
    
    $('.galaxy-seo-tab-btn').on('click', function() {
        var tab = $(this).data('tab');
        
        $('.galaxy-seo-tab-btn').removeClass('active');
        $(this).addClass('active');
        
        $('.galaxy-seo-tab-content').removeClass('active');
        $('.galaxy-seo-tab-content[data-tab="' + tab + '"]').addClass('active');
    });
    
    $('.galaxy-seo-save-btn').on('click', function() {
        saveSeoData();
    });
    
    $('#modal_title').on('input', updateTitleCount);
    $('#modal_description').on('input', updateDescriptionCount);
    
    function openSeoModal(postId) {
        $.ajax({
            url: galaxySeoPostsList.ajaxUrl,
            type: 'POST',
            data: {
                action: 'galaxy_seo_get_post_data',
                nonce: galaxySeoPostsList.nonce,
                post_id: postId
            },
            success: function(response) {
                if (response.success) {
                    populateModalFields(response.data);
                    $('#galaxy-seo-modal').fadeIn(200);
                    $('body').css('overflow', 'hidden');
                }
            }
        });
    }
    
    function closeSeoModal() {
        $('#galaxy-seo-modal').fadeOut(200);
        $('body').css('overflow', 'auto');
        currentPostId = null;
    }
    
    function populateModalFields(data) {
        $('#modal_focus_keyword').val(data.focus_keyword || '');
        $('#modal_title').val(data.title || data.post_title || '');
        $('#modal_description').val(data.description || '');
        $('#modal_canonical_url').val(data.canonical_url || '');
        $('#modal_robots_index').prop('checked', data.robots_index === '1');
        $('#modal_robots_follow').prop('checked', data.robots_follow === '1');
        $('#modal_og_title').val(data.og_title || '');
        $('#modal_og_description').val(data.og_description || '');
        $('#modal_og_image').val(data.og_image || '');
        $('#modal_twitter_title').val(data.twitter_title || '');
        $('#modal_twitter_description').val(data.twitter_description || '');
        $('#modal_schema_type').val(data.schema_type || '');
        $('#modal_schema_data').val(data.schema_data || '');
        
        updateTitleCount();
        updateDescriptionCount();
    }
    
    function saveSeoData() {
        var data = {
            action: 'galaxy_seo_save_post_data',
            nonce: galaxySeoPostsList.nonce,
            post_id: currentPostId,
            focus_keyword: $('#modal_focus_keyword').val(),
            title: $('#modal_title').val(),
            description: $('#modal_description').val(),
            canonical_url: $('#modal_canonical_url').val(),
            robots_index: $('#modal_robots_index').is(':checked') ? '1' : '0',
            robots_follow: $('#modal_robots_follow').is(':checked') ? '1' : '0',
            og_title: $('#modal_og_title').val(),
            og_description: $('#modal_og_description').val(),
            og_image: $('#modal_og_image').val(),
            twitter_title: $('#modal_twitter_title').val(),
            twitter_description: $('#modal_twitter_description').val(),
            schema_type: $('#modal_schema_type').val(),
            schema_data: $('#modal_schema_data').val()
        };
        
        $('.galaxy-seo-save-btn').text('Saving...').prop('disabled', true);
        
        $.ajax({
            url: galaxySeoPostsList.ajaxUrl,
            type: 'POST',
            data: data,
            success: function(response) {
                if (response.success) {
                    $('.galaxy-seo-save-btn').text('Saved!');
                    setTimeout(function() {
                        closeSeoModal();
                        location.reload();
                    }, 500);
                } else {
                    alert('Error saving SEO data');
                    $('.galaxy-seo-save-btn').text('Save SEO Settings').prop('disabled', false);
                }
            },
            error: function() {
                alert('Error saving SEO data');
                $('.galaxy-seo-save-btn').text('Save SEO Settings').prop('disabled', false);
            }
        });
    }
    
    function updateTitleCount() {
        var count = $('#modal_title').val().length;
        var $counter = $('#modal_title_count');
        $counter.text(count + '/60');
        
        if (count >= 50 && count <= 60) {
            $counter.css('color', '#4CAF50');
        } else if (count > 60) {
            $counter.css('color', '#f44336');
        } else {
            $counter.css('color', '#FF9800');
        }
    }
    
    function updateDescriptionCount() {
        var count = $('#modal_description').val().length;
        var $counter = $('#modal_description_count');
        $counter.text(count + '/160');
        
        if (count >= 150 && count <= 160) {
            $counter.css('color', '#4CAF50');
        } else if (count > 160) {
            $counter.css('color', '#f44336');
        } else {
            $counter.css('color', '#FF9800');
        }
    }
});
