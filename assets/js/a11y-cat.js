jQuery(function ($) {

    //fixes known Divi issue of wrapping the image of a blurb in a link when only "link title text" was selected.
    $('.et_pb_blurb .et_pb_main_blurb_image a').each(function() {
        var imageWrap = $(this).find('.et_pb_image_wrap');
        if (imageWrap.length) {
            $(this).before(imageWrap);
            $(this).remove();
        }
    });

    // Fix Divi video module keyboard accessibility
    $('.et_pb_video_overlay').each(function() {
        var overlay = $(this);
        var videoModule = overlay.closest('.et_pb_video');
        var iframe = videoModule.find('iframe');
        
        // Make iframe unfocusable while overlay is present
        if (iframe.length) {
            iframe.attr('tabindex', '-1');
        }
        
        // When play button on the overlay is clicked/activated, remove tabindex and focus in the iframe
        overlay.on('click keypress', function(e) {
            if (e.type === 'click' || e.which === 13 || e.which === 32) {
                iframe.removeAttr('tabindex');
                
                // Small delay to let Divi remove the overlay, then focus the iframe
                setTimeout(function() {
                    iframe.focus();
                }, 100);
            }
        });
    });

    // Use Gravity Forms titles for accessibility (even when visually hidden)
    $('.gform_wrapper form').each(function(index) {
        var $form = $(this);
        var $wrapper = $form.closest('.gform_wrapper');
        
        // Look for the form title (exists even if hidden by CSS)
        var $title = $wrapper.find('.gform_heading .gform_title, .gform_title').first();
        
        if ($title.length && $title.text().trim()) {
            // Use the existing title
            var titleId = 'gform-title-' + index;
            $title.attr('id', titleId);
            $form.attr('aria-labelledby', titleId);
        }
    });

});