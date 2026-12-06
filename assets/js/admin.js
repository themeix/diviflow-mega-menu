/**
 * Admin JavaScript for Diviflow Mega Menu Builder.
 * ElementsKit-style Menu item settings, modal control panel, and popup Divi Builder.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

(function ($) {
	'use strict';

	$(document).ready(function () {
		var config = window.diviflowMMAdmin || {};
		var ajaxUrl = config.ajaxUrl || window.ajaxurl;
		var nonce = config.nonce || '';
		var i18n = config.i18n || {
			saving: 'Saving...',
			saved: 'Saved successfully!',
			error: 'Failed to save settings.',
			loadingBuilder: 'Opening Divi Visual Builder...',
			megaMenuBtn: 'Mega Menu'
		};

		// 1. Inject Menu-Level Settings (ElementsKit style)
		function initMenuLevelSettings() {
			var $tmpl = $('#tmpl-diviflow-options-megamenu');
			if ($tmpl.length && !$('#diviflow-options-megamenu').length) {
				var $header = $('.nav-menu-header').first();
				if ($header.length) {
					$header.after($tmpl.html());
				} else if ($('#menu-to-edit').length) {
					$('#menu-to-edit').before($tmpl.html());
				}
			}
		}
		initMenuLevelSettings();

		// Handle Menu-Level Toggle AJAX Save
		$(document).on('change', '#diviflow-menu-metabox-input-is-enabled', function () {
			var $checkbox = $(this);
			var menuId = $checkbox.data('menu-id') || $('#menu').val();
			var isChecked = $checkbox.is(':checked') ? 1 : 0;

			$.ajax({
				url: ajaxUrl,
				type: 'POST',
				data: {
					action: 'diviflow_mm_save_menu_enabled',
					nonce: nonce,
					menu_id: menuId,
					enabled: isChecked
				}
			});
		});

		// Handle Inline Checkbox Toggle Sync
		$(document).on('change', '.df-mm-toggle-field', function () {
			var itemId = $(this).attr('id') ? $(this).attr('id').replace(/[^\d]/g, '') : '';
			if (!itemId) {
				return;
			}
			var isChecked = $(this).is(':checked');
			$('#edit-menu-item-df-active-' + itemId).val(isChecked ? '1' : '0');
			if (isChecked) {
				$(this).closest('.diviflow-mm-item-settings').find('.df-mm-options-group').slideDown(150);
			} else {
				$(this).closest('.diviflow-mm-item-settings').find('.df-mm-options-group').slideUp(150);
			}
		});

		// 2. Inject "Mega Menu" Trigger Buttons ONLY on Top-Level (Depth 0) Menu Items
		function injectMenuItemTriggers() {
			$('#menu-to-edit li.menu-item').each(function () {
				var $item = $(this);
				var itemId = $item.attr('id') ? parseInt($item.attr('id').replace(/[^\d]/g, ''), 10) : 0;
				var isTopLevel = $item.hasClass('menu-item-depth-0') || !$item.is('[class*="menu-item-depth-"]:not(.menu-item-depth-0)');

				// If it is a sub-menu item, remove any trigger button
				if (!isTopLevel) {
					$item.find('.diviflow-menu-trigger').remove();
					return;
				}

				if (itemId > 0 && !$item.find('.diviflow-menu-trigger').length) {
					var $titleBar = $item.find('.item-title').first();
					var isEnabled = $item.find('.df-mm-toggle-field').is(':checked') ||
						$item.find('input[id^="edit-menu-item-df-active-"]').val() === '1';
					var activeClass = isEnabled ? ' df-is-active' : '';

					var buttonHtml = '<button type="button" class="diviflow-menu-trigger button button-small' + activeClass + '" data-item-id="' + itemId + '">' +
						'<span class="dashicons dashicons-admin-generic"></span> ' +
						i18n.megaMenuBtn +
						'</button>';
					$titleBar.append(buttonHtml);
				}
			});
		}
		injectMenuItemTriggers();

		// Watch for dynamic menu item additions & depth changes (drag & drop reorder)
		$('#menu-to-edit').on('sortstop sortupdate', function () {
			setTimeout(injectMenuItemTriggers, 150);
		});

		var menuList = document.getElementById('menu-to-edit');
		if (menuList && window.MutationObserver) {
			var observer = new MutationObserver(function () {
				injectMenuItemTriggers();
			});
			observer.observe(menuList, { childList: true, subtree: true });
		}

		// 3. Tab Switching inside Control Modal
		$(document).on('click', '.df-modal-nav .df-tab-btn', function (e) {
			e.preventDefault();
			var targetTab = $(this).data('tab');

			$('.df-modal-nav .df-tab-btn').removeClass('active');
			$(this).addClass('active');

			$('.df-modal-body .df-tab-panel').removeClass('active');
			$('#df-tab-' + targetTab).addClass('active');
		});

		// Toggle custom width field
		$(document).on('change', 'input[name="df_width_opt"]', function () {
			if ($(this).val() === 'custom') {
				$('#df-custom-width-wrap').slideDown(150);
			} else {
				$('#df-custom-width-wrap').slideUp(150);
			}
		});

		// Initialize color pickers safely
		function initColorPickers() {
			if ($.fn.wpColorPicker) {
				$('.df-color-picker').each(function () {
					if (!$(this).closest('.wp-picker-container').length) {
						$(this).wpColorPicker();
					}
				});
			}
		}

		// 4. Open Control Modal on Click
		$(document).on('click', '.diviflow-menu-trigger, .diviflow-inline-open-modal', function (e) {
			e.preventDefault();
			var $btn = $(this);
			var itemId = parseInt($btn.data('item-id'), 10);
			var $item = $btn.closest('li.menu-item');
			var itemTitle = $item.find('.menu-item-title').first().text() || 'Menu Item #' + itemId;

			$('#df-active-item-id').val(itemId);
			$('#df-active-item-title').val(itemTitle);
			$('#df-current-item-name').text(itemTitle);
			$('#df-save-status-msg').text('').removeClass('df-status-success df-status-error');

			// Reset tabs to first tab
			$('.df-modal-nav .df-tab-btn').first().trigger('click');

			// Open modal
			$('#diviflow-menu-control-modal').fadeIn(150);

			// Fetch Item Settings via AJAX
			$.ajax({
				url: ajaxUrl,
				type: 'GET',
				data: {
					action: 'diviflow_mm_get_menu_item_settings',
					nonce: nonce,
					item_id: itemId
				},
				dataType: 'json'
			}).done(function (res) {
				if (res && res.success && res.data) {
					var d = res.data;

					// Enabled switch
					$('#df-item-enabled-input').prop('checked', !!d.enabled);

					// Layouts dropdown
					var $select = $('#df-item-layout-select');
					$select.empty().append('<option value="0">— Auto-created for this item —</option>');

					if (d.layouts) {
						if (d.layouts.df_mega_menu && Object.keys(d.layouts.df_mega_menu).length) {
							var $grp1 = $('<optgroup label="Diviflow Mega Menus"></optgroup>');
							$.each(d.layouts.df_mega_menu, function (id, title) {
								$grp1.append($('<option></option>').val(id).text(title));
							});
							$select.append($grp1);
						}
						if (d.layouts.et_pb_layout && Object.keys(d.layouts.et_pb_layout).length) {
							var $grp2 = $('<optgroup label="Divi Library Layouts"></optgroup>');
							$.each(d.layouts.et_pb_layout, function (id, title) {
								$grp2.append($('<option></option>').val(id).text(title));
							});
							$select.append($grp2);
						}
					}
					if (d.layout_id) {
						$select.val(d.layout_id);
					}

					// Width
					var widthVal = d.width || 'container';
					$('input[name="df_width_opt"][value="' + widthVal + '"]').prop('checked', true).trigger('change');
					$('#df-custom-width-input').val(d.custom_width || '');

					// Align, Trigger, Animation
					$('#df-align-select').val(d.align || 'center');
					$('#df-trigger-select').val(d.trigger || 'hover');
					$('#df-anim-select').val(d.animation || 'fade');

					// Badge
					$('#df-badge-text-input').val(d.badge_text || '');
					if ($.fn.wpColorPicker) {
						$('#df-badge-color-input').wpColorPicker('color', d.badge_color || '#ffffff');
						$('#df-badge-bg-input').wpColorPicker('color', d.badge_bg || '#7e3af2');
						$('#df-icon-color-input').wpColorPicker('color', d.icon_color || '');
					} else {
						$('#df-badge-color-input').val(d.badge_color || '#ffffff');
						$('#df-badge-bg-input').val(d.badge_bg || '#7e3af2');
						$('#df-icon-color-input').val(d.icon_color || '');
					}

					// Icon
					$('#df-icon-input').val(d.icon || '');
				}
				initColorPickers();
			});
		});

		// Close Control Modal
		$(document).on('click', '.df-modal-close', function () {
			$('#diviflow-menu-control-modal').fadeOut(150);
		});

		// 5. Save Item Settings via AJAX
		$('#df-save-item-settings').on('click', function () {
			var $btn = $(this);
			var itemId = parseInt($('#df-active-item-id').val(), 10);
			if (!itemId) {
				return;
			}

			$btn.prop('disabled', true);
			$('#df-save-spinner').addClass('is-active');
			$('#df-save-status-msg').text(i18n.saving).removeClass('df-status-success df-status-error');

			var data = {
				action: 'diviflow_mm_save_menu_item_settings',
				nonce: nonce,
				item_id: itemId,
				enabled: $('#df-item-enabled-input').is(':checked') ? 1 : 0,
				layout_id: $('#df-item-layout-select').val(),
				width: $('input[name="df_width_opt"]:checked').val(),
				custom_width: $('#df-custom-width-input').val(),
				align: $('#df-align-select').val(),
				trigger: $('#df-trigger-select').val(),
				animation: $('#df-anim-select').val(),
				badge_text: $('#df-badge-text-input').val(),
				badge_color: $('#df-badge-color-input').val(),
				badge_bg: $('#df-badge-bg-input').val(),
				icon: $('#df-icon-input').val(),
				icon_color: $('#df-icon-color-input').val()
			};

			$.ajax({
				url: ajaxUrl,
				type: 'POST',
				data: data,
				dataType: 'json'
			}).done(function (res) {
				$btn.prop('disabled', false);
				$('#df-save-spinner').removeClass('is-active');

				if (res && res.success) {
					$('#df-save-status-msg').text(i18n.saved).addClass('df-status-success');

					// Sync form fields inside the DOM so WordPress regular Save Menu preserves them!
					var isChecked = $('#df-item-enabled-input').is(':checked');
					var layoutId = $('#df-item-layout-select').val();
					$('#edit-menu-item-df-enabled-' + itemId).prop('checked', isChecked);
					$('#edit-menu-item-df-active-' + itemId).val(isChecked ? '1' : '0');
					$('#edit-menu-item-df-layout-' + itemId).val(layoutId);

					setTimeout(function () {
						$('#diviflow-menu-control-modal').fadeOut(150);
					}, 700);
				} else {
					$('#df-save-status-msg').text(i18n.error).addClass('df-status-error');
				}
			}).fail(function () {
				$btn.prop('disabled', false);
				$('#df-save-spinner').removeClass('is-active');
				$('#df-save-status-msg').text(i18n.error).addClass('df-status-error');
			});
		});

		// 6. Launch Divi Visual Builder in Popup Modal
		$('#df-trigger-divi-builder').on('click', function () {
			var $btn = $(this);
			var itemId = parseInt($('#df-active-item-id').val(), 10);
			var itemTitle = $('#df-active-item-title').val() || 'Menu Item';

			$btn.prop('disabled', true);
			$btn.find('.df-divi-btn-label').text(i18n.loadingBuilder);

			$.ajax({
				url: ajaxUrl,
				type: 'POST',
				data: {
					action: 'diviflow_mm_get_or_create_layout',
					nonce: nonce,
					item_id: itemId,
					item_title: itemTitle
				},
				dataType: 'json'
			}).done(function (res) {
				$btn.prop('disabled', false);
				$btn.find('.df-divi-btn-label').text('Edit Mega-Menu Content with Divi Builder');

				if (res && res.success && res.data && res.data.builder_url) {
					var builderUrl = res.data.builder_url;

					// Update layout dropdown and enable switch in parent modal
					if (res.data.layout_id) {
						var $sel = $('#df-item-layout-select');
						var layoutId = parseInt(res.data.layout_id, 10);
						if (!$sel.find('option[value="' + layoutId + '"]').length) {
							$sel.append($('<option></option>').val(layoutId).text(res.data.layout_title || ('#' + layoutId)));
						}
						$sel.val(res.data.layout_id);
					}

					$('#df-item-enabled-input').prop('checked', true);
					$('#edit-menu-item-df-enabled-' + itemId).prop('checked', true);
					$('#edit-menu-item-df-active-' + itemId).val('1');
					if (res.data.layout_id) {
						$('#edit-menu-item-df-layout-' + itemId).val(res.data.layout_id);
					}
					$('#df-builder-item-name').text(itemTitle);
					$('#df-open-in-new-tab').attr('href', builderUrl);
					$('#df-builder-iframe-loader').show();
					$('#diviflow-builder-iframe').attr('src', builderUrl);
					$('#diviflow-builder-modal').fadeIn(200);

					$('#diviflow-builder-iframe').off('load').on('load', function () {
						$('#df-builder-iframe-loader').fadeOut(200);
					});
				} else {
					alert(i18n.error);
				}
			}).fail(function () {
				$btn.prop('disabled', false);
				$btn.find('.df-divi-btn-label').text('Edit Mega-Menu Content with Divi Builder');
				alert(i18n.error);
			});
		});

		// Close Builder Modal
		$('#df-close-builder-modal').on('click', function () {
			$('#diviflow-builder-modal').fadeOut(200, function () {
				$('#diviflow-builder-iframe').attr('src', 'about:blank');
			});
		});

		// Close modal on Escape key
		$(document).on('keydown', function (e) {
			if (e.key === 'Escape' || e.keyCode === 27) {
				if ($('#diviflow-builder-modal').is(':visible')) {
					$('#df-close-builder-modal').trigger('click');
				} else if ($('#diviflow-menu-control-modal').is(':visible')) {
					$('.df-modal-close').trigger('click');
				}
			}
		});
	});
})(jQuery);
