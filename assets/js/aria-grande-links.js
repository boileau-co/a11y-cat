jQuery(function ($) {	
	// Add PDF icon to all PDF links
	$('a[href$=".pdf"]').each(function() {
		var $link = $(this);
		var linkText = $link.text().trim();

		// Skip if link only contains an image
		if ($link.find('img').length && !linkText) {
			return;
		}

		// Add PDF icon if one doesn't already exist
		if (linkText && !$link.find('.pdf-icon').length && !$link.find('i').length) {
			$link.append(' <span class="pdf-icon" aria-hidden="true"><i class="fas fa-file-pdf"></i></span>');
		}

		// Update aria-label to indicate it's a PDF
		var currentAriaLabel = $link.attr('aria-label');
		if (currentAriaLabel) {
			// Don't duplicate "PDF" if already mentioned
			if (!currentAriaLabel.toLowerCase().includes('pdf')) {
				$link.attr('aria-label', currentAriaLabel + ' PDF');
			}
		} else if (linkText) {
			$link.attr('aria-label', linkText + ' PDF');
		}
	});
	

	// Label all links that open in new tab/window
	$('a[target="_blank"]').each(function() {
		var $link = $(this);
		var linkText = $link.text().trim();

		// Skip if link only contains an image (like social icons)
		if ($link.find('img').length && !linkText) {
			return;
		}

		// Add aria-label that includes "opens in new window"
		var currentAriaLabel = $link.attr('aria-label');
		if (currentAriaLabel) {
			// If aria-label exists (like "Visit Creative Dining on Facebook"), append to it
			$link.attr('aria-label', currentAriaLabel + ' (opens in new window)');
		} else if (linkText) {
			// Otherwise use the link text
			$link.attr('aria-label', linkText + ' (opens in new window)');
		}

		// Add visual indicator ONLY if link has text content and doesn't already have an icon
		if (linkText && !$link.find('.external-link-icon').length && !$link.find('i').length) {
			$link.append(' <span class="external-link-icon" aria-hidden="true"><i class="fas fa-external-link-alt"></i></span>');
		}
	});


	// Add aria-label to image links using alt or title
	$('a').has('img').each(function() {
		var $link = $(this);
		var $img = $link.find('img');
		
		// Skip if link already has aria-label or has text content
		if ($link.attr('aria-label') || $link.text().trim()) {
			return;
		}
		
		// Try to get accessible text from image
		var altText = $img.attr('alt');
		var titleText = $img.attr('title');
		
		if (altText) {
			$link.attr('aria-label', altText);
		} else if (titleText) {
			$link.attr('aria-label', titleText);
		} else {
			// Fallback: extract from filename
			var src = $img.attr('src');
			var filename = src.split('/').pop().split('.')[0].replace(/-|_/g, ' ');
			$link.attr('aria-label', filename);
		}
	});

	// Fix Smashballoon Facebook feed lightbox links accessibility (with delay for AJAX loading)
	$(window).on('load', function() {
		setTimeout(function() {
			$('a.cff-lightbox-link').each(function() {
				var $link = $(this);
				
				// Skip if already has aria-label
				if ($link.attr('aria-label')) {
					return;
				}
				
				// Simple, descriptive label
				$link.attr('aria-label', 'View Facebook photo in lightbox');
			});
		}, 1000); // Wait 1 second after page load
	});

});