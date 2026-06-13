jQuery(document).ready(function($) {
	var upload_button;

	function eti_is_valid_image_url(url) {
		url = $.trim(url);

		if (url === '') {
			return true;
		}

		var match = url.match(/^([a-z][a-z0-9+.-]*):/i);
		if (!match) {
			return false;
		}

		var scheme = match[1].toLowerCase();
		return scheme === 'http' || scheme === 'https';
	}

	function eti_get_placeholder_for_field($field) {
		var fieldId = $field.attr('id') || '';
		var fieldName = $field.attr('name') || '';

		if (fieldId === 'taxonomy_cover_image' || fieldId === 'default_cover_image' ||
			fieldName.indexOf('taxonomy_cover_image') !== -1 || fieldName.indexOf('default_cover_image') !== -1) {
			return eti.cover_placeholder;
		}

		return eti.featured_placeholder;
	}

	$('.eti_image_url').on('blur change', function() {
		var $input = $(this);
		var value = $input.val();

		if (!eti_is_valid_image_url(value)) {
			$input.val('');
			$input.closest('.eti-image-wrap').find('.eti_image').attr('src', eti_get_placeholder_for_field($input));
		}
	});
	
	/** upload & assign featured image **/
	$(".eti_upload_image").click(function(event) {
		upload_button 	= $(this);
		txt_box_id		= $(this).closest('.eti-image-wrap').find('.eti_image_url').attr('id');
		var frame;
		if (eti.wp_version >= "3.5") {
			event.preventDefault();
			if (frame) {
				frame.open();
				return;
			}
			frame = wp.media();
			frame.on( "select", function() {
				var attachment = frame.state().get("selection").first();
				frame.close();
				var attachmentUrl = attachment.attributes.url;

				if (!eti_is_valid_image_url(attachmentUrl)) {
					return;
				}

				if (upload_button.parent().prev().children().hasClass("tax_list")) {
					upload_button.parent().prev().children().val(attachmentUrl);
					upload_button.parent().prev().prev().children().attr("src", attachmentUrl);
					
				}
				else {
					if(upload_button.closest('.eti-image-wrap').find('.eti_image').length ){
						upload_button.closest('.eti-image-wrap').find('.eti_image').attr('src',attachment.attributes.sizes.thumbnail.url);
					}
					$("#"+txt_box_id).val(attachmentUrl);
				}
			});
			frame.open();
		}
		else {
			tb_show("", "media-upload.php?type=image&amp;TB_iframe=true");
			return false;
		}
	});
	
	/** remove featured & cover Image **/
	$(".eti_remove_image_button").click(function() {
		var $wrap = $(this).closest('.eti-image-wrap');
		txt_box_id		= $wrap.find('.eti_image_url').attr('id');
		img_field		= $wrap.find('.eti_image');
		var $urlField	= $wrap.find('.eti_image_url');
		var placeholder = eti_get_placeholder_for_field($urlField);

		img_field.attr("src", placeholder);
		$("#"+txt_box_id).val("");
		$(this).parent().siblings(".title").children("img").attr("src","");
		$(".inline-edit-col :input[name=\'taxonomy_featured_image\']").val("");
		$(".inline-edit-col :input[name=\'taxonomy_cover_image\']").val("");
		return false;
	});
	
	/** quick edit featured & cover Image **/
	$(".editinline").click(function() {	
	    var tax_id = $(this).parents("tr").attr("id").substr(4);
	    var thumb = $("#tag-"+tax_id+" .thumb img").attr("src");
	    var cover_thumb = $("#tag-"+tax_id+" .cover_thumb img").attr("src");
		
		if($(".inline-edit-col :input[name=\'taxonomy_featured_image\']").length) {
			if (thumb != eti.featured_placeholder) {
				$(".inline-edit-col :input[name=\'taxonomy_featured_image\']").val(thumb);
			} else  {
				$(".inline-edit-col :input[name=\'taxonomy_featured_image\']").val("");
			}
			$(".inline-edit-col .title img").attr("src",thumb)
		}
		
		if($(".inline-edit-col :input[name=\'taxonomy_cover_image\']").length) {
			if (cover_thumb != eti.cover_placeholder) {
				$(".inline-edit-col :input[name=\'taxonomy_cover_image\']").val(cover_thumb);
			} else  {
				$(".inline-edit-col :input[name=\'taxonomy_cover_image\']").val("");
			}
		}
		
		;
	});
});
