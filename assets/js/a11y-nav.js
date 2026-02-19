jQuery(function ($) {

    // Make Divi dropdowns accessible via keyboard (additional scss code needed)

	// Add et-hover class for positioning/styling on keyboard focus
	$('#top-menu a').on('focus', function() {
		$('#top-menu .menu-item-has-children').removeClass('et-hover et-show-dropdown');
		$(this).parents('.menu-item-has-children').addClass('et-hover et-show-dropdown');
	});

	// Clean up when focus leaves nav
	$(document).on('focusin', function(e) {
		if (!$(e.target).closest('#top-menu').length) {
			$('#top-menu .menu-item-has-children').removeClass('et-hover et-show-dropdown');
		}
	});


    // Remove # links from tab order - but ONLY in submenus (not top-level parents)
    $('#top-menu .sub-menu a[href="#"]').attr('tabindex', '-1');

    // Prevent # links from navigating but allow hover
    $('#top-menu a[href="#"]').on('click', function(e) {
        e.preventDefault();
        return false;
    });

});