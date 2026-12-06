/**
 * Frontend JavaScript for Diviflow Mega Menu Builder.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

(function () {
	'use strict';

	var config = window.diviflowMMConfig || {
		breakpoint: 980,
		hoverDelay: 200,
		containerWidth: 1080
	};

	function isMobile() {
		return window.innerWidth <= parseInt(config.breakpoint || 980, 10);
	}

	function closeAllMegaMenus() {
		var activeItems = document.querySelectorAll('.df-mega-menu-item.df-is-active, .df-mega-trigger.df-is-active');
		for (var i = 0; i < activeItems.length; i++) {
			activeItems[i].classList.remove('df-is-active');
			var sec = activeItems[i].closest('.et_pb_section');
			if (sec) {
				sec.classList.remove('df-section-active-menu');
				var restingZ = sec.dataset.dfRestingZ || (sec.closest('.et-l--header') ? '99999' : '');
				if (restingZ) {
					sec.style.setProperty('z-index', restingZ, 'important');
				} else {
					sec.style.removeProperty('z-index');
				}
			}
			var wrapper = activeItems[i].querySelector('.df-mega-menu-wrapper');
			if (wrapper) {
				wrapper.classList.remove('df-is-active');
				wrapper.setAttribute('aria-expanded', 'false');
			}
			var triggerLink = activeItems[i].querySelector('a');
			if (triggerLink) {
				triggerLink.setAttribute('aria-expanded', 'false');
			}
		}
	}

	function openMegaMenu(item, wrapper) {
		closeAllMegaMenus();
		item.classList.add('df-is-active');
		var sec = item.closest('.et_pb_section');
		var row = item.closest('.et_pb_row');
		var col = item.closest('.et_pb_column');
		if (sec) {
			sec.classList.add('df-section-has-mega-menu', 'df-section-active-menu');
			sec.style.setProperty('z-index', '999999', 'important');
			sec.style.setProperty('overflow', 'visible', 'important');
		}
		if (row) {
			row.classList.add('df-row-has-mega-menu');
			row.style.setProperty('overflow', 'visible', 'important');
		}
		if (col) {
			col.classList.add('df-column-has-mega-menu');
			col.style.setProperty('overflow', 'visible', 'important');
		}
		if (wrapper) {
			wrapper.classList.add('df-is-active');
			wrapper.setAttribute('aria-expanded', 'true');
			adjustDropdownPosition(item, wrapper);
		}
		var triggerLink = item.querySelector('a');
		if (triggerLink) {
			triggerLink.setAttribute('aria-expanded', 'true');
		}
	}

	function getHeaderContainer(item) {
		// 1. Closest Divi row
		var row = item.closest('.et_pb_row');
		if (row && row.getBoundingClientRect().width > 100) {
			return row;
		}

		// 2. Diviflow module container
		var dfContainer = item.closest('.df-menu-inner-container');
		if (dfContainer && dfContainer.getBoundingClientRect().width > 100) {
			return dfContainer;
		}

		// 3. Main header container or theme builder header container
		var headerContainer = document.querySelector('.et-l--header .et_pb_row') ||
		                      document.querySelector('#main-header .container') ||
		                      document.querySelector('header .et_pb_row') ||
		                      document.querySelector('header .container') ||
		                      document.querySelector('.et_header_container');
		if (headerContainer && headerContainer.getBoundingClientRect().width > 100) {
			return headerContainer;
		}

		// 4. Closest section or module
		var sec = item.closest('.et_pb_section');
		if (sec && sec.getBoundingClientRect().width > 100) {
			return sec;
		}

		return null;
	}

	function adjustDropdownPosition(item, wrapper) {
		if (isMobile()) {
			return;
		}

		var widthType = wrapper.getAttribute('data-df-width') || 'container';
		var alignType = wrapper.getAttribute('data-df-align') || 'center';
		var itemRect = item.getBoundingClientRect();
		var viewportWidth = window.innerWidth;

		// 1. Full-width Mega Menu
		if (widthType === 'fullwidth') {
			wrapper.style.width = viewportWidth + 'px';
			wrapper.style.maxWidth = '100vw';
			wrapper.style.left = (-itemRect.left) + 'px';
			wrapper.style.right = 'auto';
			wrapper.style.transform = 'none';
			wrapper.classList.add('df-js-positioned');
			return;
		}

		// 2. Find header container element
		var containerEl = getHeaderContainer(item);
		var containerRect = containerEl ? containerEl.getBoundingClientRect() : null;

		var containerLeft = 15;
		var containerWidth = viewportWidth - 30;
		if (containerRect && containerRect.width > 100) {
			containerLeft = containerRect.left;
			containerWidth = containerRect.width;
		}
		var containerRight = containerLeft + containerWidth;
		var containerCenter = containerLeft + (containerWidth / 2);

		var targetWidth = 0;

		if (widthType === 'custom') {
			var customWidthVal = wrapper.getAttribute('data-df-custom-width') || '';
			if (!customWidthVal) {
				var inlineStyle = wrapper.getAttribute('style') || '';
				var match = inlineStyle.match(/--df-mega-custom-width:\s*([^;]+)/);
				if (match && match[1]) {
					customWidthVal = match[1].trim();
				}
			}
			if (!customWidthVal) {
				var compStyle = window.getComputedStyle(wrapper);
				customWidthVal = compStyle.getPropertyValue('--df-mega-custom-width').trim();
			}

			var parsedCustomWidth = 0;
			if (customWidthVal) {
				if (customWidthVal.indexOf('vw') !== -1) {
					parsedCustomWidth = (parseFloat(customWidthVal) / 100) * viewportWidth;
				} else if (customWidthVal.indexOf('%') !== -1) {
					parsedCustomWidth = (parseFloat(customWidthVal) / 100) * containerWidth;
				} else {
					parsedCustomWidth = parseFloat(customWidthVal);
				}
			}

			if (!parsedCustomWidth || isNaN(parsedCustomWidth) || parsedCustomWidth <= 0) {
				parsedCustomWidth = 1400;
			}

			targetWidth = Math.min(parsedCustomWidth, viewportWidth - 30);
		} else {
			// 'container' width
			var diviRowMaxWidth = 0;
			if (containerEl) {
				var computedMax = window.getComputedStyle(containerEl).maxWidth;
				if (computedMax && computedMax !== 'none' && computedMax.indexOf('px') !== -1) {
					diviRowMaxWidth = parseFloat(computedMax);
				} else if (containerEl.clientWidth > 0) {
					diviRowMaxWidth = containerEl.clientWidth;
				}
			}
			var maxWidthVal = diviRowMaxWidth > 0 ? diviRowMaxWidth : (containerWidth > 0 ? containerWidth : parseInt(config.containerWidth || 1080, 10));
			targetWidth = Math.min(maxWidthVal, viewportWidth - 30);
		}

		// 3. Compute Screen Left based on Alignment
		var screenLeft = 0;
		if (alignType === 'left' || alignType === 'container-left') {
			screenLeft = containerLeft;
		} else if (alignType === 'right' || alignType === 'container-right') {
			screenLeft = containerRight - targetWidth;
		} else if (alignType === 'item-left') {
			screenLeft = itemRect.left;
		} else if (alignType === 'item-center') {
			screenLeft = itemRect.left + (itemRect.width / 2) - (targetWidth / 2);
		} else {
			// 'center' -> Center cleanly relative to the header container
			screenLeft = containerCenter - (targetWidth / 2);
		}

		// 4. Safety Clamping (keep dropdown visible within screen edges)
		var minScreenLeft = 15;
		var maxScreenLeft = viewportWidth - 15 - targetWidth;
		if (maxScreenLeft < minScreenLeft) {
			maxScreenLeft = minScreenLeft;
		}

		if (screenLeft < minScreenLeft) {
			screenLeft = minScreenLeft;
		} else if (screenLeft > maxScreenLeft) {
			screenLeft = maxScreenLeft;
		}

		// 5. Convert screen coordinate to relative offset inside item
		var relativeLeft = screenLeft - itemRect.left;

		wrapper.style.setProperty('width', targetWidth + 'px', 'important');
		wrapper.style.setProperty('max-width', (viewportWidth - 30) + 'px', 'important');
		wrapper.style.setProperty('left', relativeLeft + 'px', 'important');
		wrapper.style.setProperty('right', 'auto', 'important');
		wrapper.style.setProperty('transform', 'none', 'important');
		wrapper.classList.add('df-js-positioned');
	}

	function initNavMegaMenus() {
		var menuItems = document.querySelectorAll(
			'.df-mega-menu-item, .df-nav-menu > li.menu-item-has-children, .et_pb_menu .et-menu > li.menu-item-has-children'
		);

		for (var i = 0; i < menuItems.length; i++) {
			(function (item) {
				if (item.closest('.df-mobile-drawer') || item.closest('.et_mobile_menu')) {
					return;
				}

				var wrapper = item.querySelector('.df-mega-menu-wrapper');
				var subMenu = item.querySelector('ul.sub-menu');
				var triggerLink = item.querySelector(':scope > a');
				var triggerType = wrapper ? wrapper.getAttribute('data-df-trigger') : 'hover';
				var closeTimeout = null;
				var hoverGraceDelay = Math.max(parseInt(config.hoverDelay || 300, 10), 300);

				if (triggerLink) {
					triggerLink.setAttribute('aria-haspopup', 'true');
					triggerLink.setAttribute('aria-expanded', 'false');
				}

				function scheduleClose() {
					clearTimeout(closeTimeout);
					closeTimeout = setTimeout(function () {
						item.classList.remove('df-is-active');
						if (wrapper) {
							wrapper.classList.remove('df-is-active');
							wrapper.setAttribute('aria-expanded', 'false');
						}
						if (subMenu) {
							subMenu.classList.remove('df-is-active');
						}
						if (triggerLink) {
							triggerLink.setAttribute('aria-expanded', 'false');
						}
						var sec = item.closest('.et_pb_section');
						if (sec && !sec.querySelector('.df-is-active')) {
							sec.classList.remove('df-section-active-menu');
							var restingZ = sec.dataset.dfRestingZ || (sec.closest('.et-l--header') ? '99999' : '');
							if (restingZ) {
								sec.style.setProperty('z-index', restingZ, 'important');
							} else {
								sec.style.removeProperty('z-index');
							}
						}
					}, hoverGraceDelay);
				}

				function clearClose() {
					clearTimeout(closeTimeout);
				}

				// Hover triggers (Desktop only)
				item.addEventListener('mouseenter', function () {
					if (!isMobile() && triggerType === 'hover') {
						clearClose();
						if (wrapper) {
							openMegaMenu(item, wrapper);
						} else if (subMenu) {
							closeAllMegaMenus();
							item.classList.add('df-is-active');
							subMenu.classList.add('df-is-active');
							if (triggerLink) {
								triggerLink.setAttribute('aria-expanded', 'true');
							}
							var sec = item.closest('.et_pb_section');
							if (sec) {
								sec.classList.add('df-section-active-menu');
								sec.style.setProperty('z-index', '999999', 'important');
								sec.style.setProperty('overflow', 'visible', 'important');
							}
						}
					}
				});

				item.addEventListener('mouseleave', function () {
					if (!isMobile() && triggerType === 'hover') {
						scheduleClose();
					}
				});

				if (subMenu) {
					subMenu.addEventListener('mouseenter', function () {
						clearClose();
					});
					subMenu.addEventListener('mouseleave', function () {
						scheduleClose();
					});
				}

				// Click triggers (or mobile accordion)
				if (triggerLink) {
					triggerLink.addEventListener('click', function (e) {
						if (isMobile() || triggerType === 'click') {
							var isOpen = item.classList.contains('df-is-active');
							if (!isOpen) {
								e.preventDefault();
								if (wrapper) {
									openMegaMenu(item, wrapper);
								} else if (subMenu) {
									item.classList.add('df-is-active');
									subMenu.classList.add('df-is-active');
									triggerLink.setAttribute('aria-expanded', 'true');
								}
							} else if (isMobile()) {
								e.preventDefault();
								closeAllMegaMenus();
								item.classList.remove('df-is-active');
							}
						}
					});
				}
			})(menuItems[i]);
		}
	}

	function initDirectTriggers() {
		var triggers = document.querySelectorAll('.df-mega-trigger');

		for (var i = 0; i < triggers.length; i++) {
			(function (trigger) {
				var megaId = trigger.getAttribute('data-df-mega-id');
				if (!megaId) {
					return;
				}

				var targetMenu = document.querySelector('.df-mega-menu-standalone[data-df-mega-id="' + megaId + '"]');
				if (!targetMenu) {
					return;
				}

				var closeTimeout = null;

				function openDirect() {
					clearTimeout(closeTimeout);
					trigger.classList.add('df-is-active');
					targetMenu.classList.add('df-is-active');

					// Position below trigger
					var triggerRect = trigger.getBoundingClientRect();
					targetMenu.style.position = 'fixed';
					targetMenu.style.top = (triggerRect.bottom + 8) + 'px';
					targetMenu.style.left = triggerRect.left + 'px';
					targetMenu.style.display = 'block';
				}

				function closeDirect() {
					closeTimeout = setTimeout(function () {
						trigger.classList.remove('df-is-active');
						targetMenu.classList.remove('df-is-active');
						targetMenu.style.display = 'none';
					}, parseInt(config.hoverDelay, 10));
				}

				trigger.addEventListener('mouseenter', openDirect);
				trigger.addEventListener('mouseleave', closeDirect);

				targetMenu.addEventListener('mouseenter', function () {
					clearTimeout(closeTimeout);
				});

				targetMenu.addEventListener('mouseleave', closeDirect);
			})(triggers[i]);
		}
	}

	function initHeaderElements() {
		// Search popups
		var searchToggles = document.querySelectorAll('.df-search-toggle');
		for (var i = 0; i < searchToggles.length; i++) {
			(function (toggle) {
				var wrap = toggle.closest('.df-search-wrap');
				var popup = wrap ? wrap.querySelector('.df-search-popup') : null;
				if (!popup) {
					return;
				}

				toggle.addEventListener('click', function (e) {
					e.stopPropagation();
					var isOpen = popup.classList.contains('df-is-open');
					popup.classList.toggle('df-is-open', !isOpen);
					popup.setAttribute('aria-hidden', isOpen ? 'true' : 'false');
					if (!isOpen) {
						var input = popup.querySelector('.df-search-input');
						if (input) {
							setTimeout(function () {
								input.focus();
							}, 100);
						}
					}
				});
			})(searchToggles[i]);
		}

		// Mobile hamburger toggles
		var mobileToggles = document.querySelectorAll('.df-mobile-toggle');
		for (var j = 0; j < mobileToggles.length; j++) {
			(function (btn) {
				var navModule = btn.closest('.df-mega-nav-module');
				if (!navModule) {
					return;
				}

				btn.addEventListener('click', function (e) {
					e.stopPropagation();
					var style = navModule.getAttribute('data-style') || 'drawer';
					if (style === 'drawer') {
						var isOpen = navModule.classList.contains('df-drawer-open');
						navModule.classList.toggle('df-drawer-open', !isOpen);
						btn.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
						var drawer = navModule.querySelector('.df-mobile-drawer');
						if (drawer) {
							drawer.setAttribute('aria-hidden', isOpen ? 'true' : 'false');
						}
					} else {
						var isExpanded = btn.getAttribute('aria-expanded') === 'true';
						btn.setAttribute('aria-expanded', !isExpanded ? 'true' : 'false');
						navModule.classList.toggle('df-mobile-open', !isExpanded);
					}
				});
			})(mobileToggles[j]);
		}

		// Drawer close buttons and overlays
		var closeButtons = document.querySelectorAll('.df-drawer-close');
		for (var c = 0; c < closeButtons.length; c++) {
			closeButtons[c].addEventListener('click', function (e) {
				e.stopPropagation();
				var navModule = this.closest('.df-mega-nav-module');
				if (navModule) {
					navModule.classList.remove('df-drawer-open');
					var toggle = navModule.querySelector('.df-mobile-toggle');
					if (toggle) {
						toggle.setAttribute('aria-expanded', 'false');
					}
					var drawer = navModule.querySelector('.df-mobile-drawer');
					if (drawer) {
						drawer.setAttribute('aria-hidden', 'true');
					}
				}
			});
		}

		var overlays = document.querySelectorAll('.df-drawer-overlay');
		for (var o = 0; o < overlays.length; o++) {
			overlays[o].addEventListener('click', function (e) {
				e.stopPropagation();
				var navModule = this.closest('.df-mega-nav-module');
				if (navModule) {
					navModule.classList.remove('df-drawer-open');
					var toggle = navModule.querySelector('.df-mobile-toggle');
					if (toggle) {
						toggle.setAttribute('aria-expanded', 'false');
					}
					var drawer = navModule.querySelector('.df-mobile-drawer');
					if (drawer) {
						drawer.setAttribute('aria-hidden', 'true');
					}
				}
			});
		}
	}

	function checkModuleBreakpoints() {
		var modules = document.querySelectorAll('.df-mega-nav-module');
		var currentWidth = window.innerWidth;
		for (var i = 0; i < modules.length; i++) {
			var bp = parseInt(modules[i].getAttribute('data-breakpoint') || 980, 10);
			if (currentWidth <= bp) {
				modules[i].classList.add('df-breakpoint-active');
			} else {
				modules[i].classList.remove('df-breakpoint-active');
				modules[i].classList.remove('df-drawer-open');
				modules[i].classList.remove('df-mobile-open');
			}
		}
	}

	function initMobileMenuAccordion() {
		if (window.jQuery) {
			window.jQuery('.et_mobile_menu .menu-item-has-children > a').off('click');
			window.jQuery('.et_mobile_menu .df-mega-menu-wrapper a').off('click');
		}

		var mobileMenuItems = document.querySelectorAll(
			'.et_mobile_menu .menu-item-has-children, ' +
			'.et_mobile_menu .df-mega-menu-item, ' +
			'.df-mobile-drawer .menu-item-has-children, ' +
			'.df-mobile-drawer .df-mega-menu-item, ' +
			'.df-mega-nav-module.df-breakpoint-active .df-nav-menu > li.menu-item-has-children, ' +
			'.df-mega-nav-module.df-breakpoint-active .df-nav-menu > li.df-mega-menu-item'
		);

		for (var m = 0; m < mobileMenuItems.length; m++) {
			(function (item) {
				var link = item.querySelector(':scope > a');
				if (!link) {
					return;
				}

				if (item.closest('.et_mobile_menu') && !link.querySelector('.df-mobile-sub-toggle')) {
					var toggle = document.createElement('span');
					toggle.className = 'df-mobile-sub-toggle';
					toggle.innerHTML = '&#9662;';
					toggle.setAttribute('aria-hidden', 'true');
					link.appendChild(toggle);
				}

				if (link.getAttribute('data-df-accordion-bound') === 'true') {
					return;
				}
				link.setAttribute('data-df-accordion-bound', 'true');

				link.addEventListener('click', function (e) {
					var subMenu = item.querySelector('ul.sub-menu');
					var megaWrap = item.querySelector('.df-mega-menu-wrapper');

					if (subMenu || megaWrap) {
						var isOpen = item.classList.contains('df-sub-open');
						e.preventDefault();
						e.stopPropagation();
						if (e.stopImmediatePropagation) {
							e.stopImmediatePropagation();
						}
						item.classList.toggle('df-sub-open', !isOpen);
					}
				}, true);
			})(mobileMenuItems[m]);
		}
	}

	function ensureMegaMenuStackingContext() {
		// 1. Ensure header and theme builder headers have highest resting z-index
		var headers = document.querySelectorAll('.et-l--header, .df-main-header, #main-header, #top-header, .et_pb_section_0_tb_header');
		for (var h = 0; h < headers.length; h++) {
			headers[h].style.setProperty('z-index', '99999', 'important');
			headers[h].style.setProperty('overflow', 'visible', 'important');
		}

		// 2. Establish natural descending resting z-index for sections so upper sections overlay lower ones
		var sections = document.querySelectorAll('.et_pb_section');
		for (var s = 0; s < sections.length; s++) {
			var sec = sections[s];
			var isHeaderSec = sec.closest('.et-l--header') || sec.classList.contains('et_pb_section_0_tb_header');
			var restingZ = isHeaderSec ? 99999 : Math.max(1, 1000 - (s * 10));
			sec.dataset.dfRestingZ = restingZ.toString();
			if (!sec.classList.contains('df-section-active-menu')) {
				sec.style.setProperty('z-index', restingZ.toString(), 'important');
			}
		}

		// 3. Ensure sections containing navigation or mega menu have overflow: visible
		var navs = document.querySelectorAll('.df-mega-nav-module, .df-mega-menu-wrapper, .df-mega-menu-item, .et_pb_menu');
		for (var i = 0; i < navs.length; i++) {
			var targetSec = navs[i].closest('.et_pb_section');
			var row = navs[i].closest('.et_pb_row');
			var col = navs[i].closest('.et_pb_column');
			if (targetSec) {
				targetSec.classList.add('df-section-has-mega-menu');
				targetSec.style.setProperty('overflow', 'visible', 'important');
			}
			if (row) {
				row.classList.add('df-row-has-mega-menu');
				row.style.setProperty('overflow', 'visible', 'important');
			}
			if (col) {
				col.classList.add('df-column-has-mega-menu');
				col.style.setProperty('overflow', 'visible', 'important');
			}
		}
	}

	function initAll() {
		ensureMegaMenuStackingContext();
		checkModuleBreakpoints();
		initNavMegaMenus();
		initDirectTriggers();
		initHeaderElements();
		initMobileMenuAccordion();

		// Dynamically elevate section z-index to maximum on hover so it always floats above any section below
		document.addEventListener('mouseover', function (e) {
			var nav = e.target.closest('.df-mega-nav-module, .df-mega-menu-wrapper, .df-mega-menu-item, .et_pb_menu');
			if (nav) {
				var sec = nav.closest('.et_pb_section');
				if (sec) {
					sec.classList.add('df-section-active-menu');
					sec.style.setProperty('z-index', '999999', 'important');
					sec.style.setProperty('overflow', 'visible', 'important');
				}
			}
		}, { passive: true });

		document.addEventListener('mouseout', function (e) {
			var nav = e.target.closest('.df-mega-nav-module, .df-mega-menu-wrapper, .df-mega-menu-item, .et_pb_menu');
			if (nav && !nav.contains(e.relatedTarget)) {
				var sec = nav.closest('.et_pb_section');
				if (sec && !sec.querySelector('.df-is-active') && !sec.querySelector(':hover')) {
					sec.classList.remove('df-section-active-menu');
					var restingZ = sec.dataset.dfRestingZ || (sec.closest('.et-l--header') ? '99999' : 'auto');
					sec.style.setProperty('z-index', restingZ, 'important');
				}
			}
		}, { passive: true });

		// Dismiss on outside click
		document.addEventListener('click', function (e) {
			if (!e.target.closest('.df-mega-menu-item') && !e.target.closest('.df-mega-trigger') && !e.target.closest('.df-mega-menu-standalone')) {
				closeAllMegaMenus();
			}
			if (!e.target.closest('.df-search-wrap')) {
				var openSearch = document.querySelectorAll('.df-search-popup.df-is-open');
				for (var s = 0; s < openSearch.length; s++) {
					openSearch[s].classList.remove('df-is-open');
					openSearch[s].setAttribute('aria-hidden', 'true');
				}
			}
		});

		// Capture phase click on mobile menu bar before Divi stopPropagation
		document.addEventListener('click', function (e) {
			if (e.target.closest('.mobile_menu_bar') || e.target.closest('.mobile_nav')) {
				setTimeout(initMobileMenuAccordion, 100);
			}
		}, true);

		// Watch for Divi dynamically injecting or toggling mobile menu
		if (window.MutationObserver) {
			var menuContainers = document.querySelectorAll('.et_pb_menu, .df-main-header, .df-mega-nav-module');
			for (var k = 0; k < menuContainers.length; k++) {
				var observer = new MutationObserver(function () {
					ensureMegaMenuStackingContext();
					initMobileMenuAccordion();
				});
				observer.observe(menuContainers[k], { childList: true, subtree: true, attributes: true, attributeFilter: ['class'] });
			}
		}

		window.addEventListener('load', function () {
			ensureMegaMenuStackingContext();
			checkModuleBreakpoints();
			initMobileMenuAccordion();
		});

		window.addEventListener('resize', function () {
			checkModuleBreakpoints();
			if (isMobile()) {
				initMobileMenuAccordion();
			} else {
				var activeWrapper = document.querySelector('.df-mega-menu-wrapper.df-is-active');
				if (activeWrapper) {
					var parentItem = activeWrapper.closest('.df-mega-menu-item');
					if (parentItem) {
						adjustDropdownPosition(parentItem, activeWrapper);
					}
				}
			}
		});

		// Dismiss on Escape key
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' || e.keyCode === 27) {
				closeAllMegaMenus();
				var openDrawers = document.querySelectorAll('.df-mega-nav-module.df-drawer-open');
				for (var d = 0; d < openDrawers.length; d++) {
					openDrawers[d].classList.remove('df-drawer-open');
					var toggle = openDrawers[d].querySelector('.df-mobile-toggle');
					if (toggle) {
						toggle.setAttribute('aria-expanded', 'false');
					}
				}
				var openSearch = document.querySelectorAll('.df-search-popup.df-is-open');
				for (var s = 0; s < openSearch.length; s++) {
					openSearch[s].classList.remove('df-is-open');
					openSearch[s].setAttribute('aria-hidden', 'true');
				}
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
