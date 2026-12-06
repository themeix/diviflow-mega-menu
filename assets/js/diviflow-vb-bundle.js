/**
 * Diviflow Mega Menu - Native Divi 5 Visual Builder Bundle
 *
 * Registers the native Divi 5 module in the Visual Builder app frame.
 * Provides the interactive Edit component and native settings integration.
 *
 * @package Diviflow_Mega_Menu_Builder
 */

(function () {
  'use strict';

  function initDiviflowMegaMenuVB() {
    var wpHooks = (window.wp && window.wp.hooks) || window.diviVendorWpHooks;
    var modLib = window.divi && window.divi.moduleLibrary;
    var modPkg = window.divi && window.divi.module;
    var React = window.React;

    if (!wpHooks || !modLib || !modPkg || !React) {
      // Retry if VB dependencies are not ready yet
      setTimeout(initDiviflowMegaMenuVB, 50);
      return;
    }

    var registerModule = modLib.registerModule;
    var ModuleContainer = modPkg.ModuleContainer;

    // Define native module metadata matching module.json
    var metadata = {
      name: 'diviflow/mega-menu',
      d4Shortcode: 'et_pb_diviflow_menu',
      title: 'Diviflow Mega Menu',
      titles: 'Diviflow Mega Menus',
      moduleIcon: 'divi/module-menu',
      moduleClassName: 'df-mega-menu-module',
      moduleOrderClassName: 'df-mega-menu-module',
      category: 'module',
      childrenName: [],
      attributes: {
        module: {
          type: 'object',
          selector: '{{selector}}',
          styleProps: {
            spacing: {
              important: {
                desktop: {
                  value: {
                    margin: true,
                    padding: true
                  }
                }
              }
            },
            border: {
              important: true
            }
          },
          settings: {
            meta: {
              adminLabel: {}
            },
            advanced: {
              elements: {},
              html: {},
              link: {},
              text: {}
            },
            decoration: {
              animation: {},
              attributes: {},
              background: {},
              border: {},
              boxShadow: {},
              conditions: {},
              disabledOn: {},
              filters: {},
              interactions: {},
              layout: {},
              order: {},
              overflow: {},
              position: {},
              scroll: {},
              sizing: {},
              spacing: {},
              sticky: {},
              transform: {},
              transition: {},
              zIndex: {}
            }
          }
        },
        logo: {
          type: 'object',
          selector: '{{selector}} .df-nav-logo-wrap',
          settings: {
            advanced: {
              showLogo: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentLogo',
                  priority: 5,
                  render: true,
                  label: 'Show Logo',
                  description: 'Toggle to show or hide the logo in the navigation bar.',
                  features: {
                    responsive: false,
                    hover: false,
                    sticky: false,
                    preset: 'content'
                  },
                  component: {
                    name: 'divi/toggle',
                    type: 'field',
                    props: {
                      default: 'on'
                    }
                  }
                }
              },
              logoType: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentLogo',
                  priority: 10,
                  render: true,
                  label: 'Logo Type',
                  description: 'Choose between an Image Logo or a Text Logo.',
                  features: {
                    responsive: false,
                    hover: false,
                    sticky: false,
                    preset: 'content'
                  },
                  component: {
                    name: 'divi/select',
                    type: 'field',
                    props: {
                      options: {
                        text: {
                          label: 'Text Logo'
                        },
                        image: {
                          label: 'Image Logo'
                        }
                      }
                    }
                  }
                }
              },
              logoImage: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentLogo',
                  priority: 15,
                  render: true,
                  label: 'Logo Image',
                  description: 'Upload a logo image from the Media Library.',
                  features: {
                    responsive: false,
                    hover: false,
                    sticky: false,
                    preset: 'content'
                  },
                  component: {
                    name: 'divi/upload',
                    type: 'field',
                    props: {
                      chooseText: 'Select Logo Image',
                      updateText: 'Set As Logo',
                      type: 'image'
                    }
                  }
                }
              },
              logoText: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentLogo',
                  priority: 20,
                  render: true,
                  label: 'Logo Text',
                  description: 'Enter the brand or website text.',
                  features: {
                    responsive: false,
                    hover: false,
                    sticky: false,
                    preset: 'content'
                  },
                  component: {
                    name: 'divi/text',
                    type: 'field',
                    props: {
                      placeholder: 'Enter logo text...'
                    }
                  }
                }
              },
              logoUrl: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentLogo',
                  priority: 25,
                  render: true,
                  label: 'Logo Link URL',
                  description: 'Destination URL when clicking the logo.',
                  features: {
                    responsive: false,
                    hover: false,
                    sticky: false,
                    preset: 'content'
                  },
                  component: {
                    name: 'divi/text',
                    type: 'field',
                    props: {
                      placeholder: '/'
                    }
                  }
                }
              },
              logoWidth: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designLogo',
                  priority: 5,
                  render: true,
                  label: 'Logo Width / Max Width',
                  description: 'Adjust width of the logo image or text container.',
                  features: {
                    responsive: false,
                    hover: false,
                    sticky: false
                  },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'width',
                      defaultUnit: 'px'
                    }
                  }
                }
              },
              logoBorderRadius: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designLogo',
                  priority: 15,
                  render: true,
                  label: 'Logo Border Radius',
                  description: 'Rounded corners for the logo image.',
                  features: {
                    responsive: false,
                    hover: false,
                    sticky: false
                  },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'border-radius',
                      defaultUnit: 'px'
                    }
                  }
                }
              }
            },
            decoration: {
              font: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designLogo',
                  priority: 20,
                  render: true,
                  component: {
                    name: 'divi/font',
                    type: 'group',
                    props: {
                      grouped: false,
                      fieldLabel: 'Logo Text Font'
                    }
                  }
                }
              }
            }
          }
        },
        menu: {
          type: 'object',
          selector: '{{selector}} .df-nav-menu > li > a, {{selector}} .df-desktop-menu-list > li > a',
          settings: {
            advanced: {
              menuId: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentMenu',
                  priority: 5,
                  render: true,
                  label: 'Select Menu',
                  description: 'Choose which WordPress navigation menu to display as a mega menu.',
                  features: {
                    responsive: false,
                    hover: false,
                    sticky: false,
                    preset: 'content'
                  },
                  component: {
                    name: 'divi/select-menu',
                    type: 'field',
                    props: {
                      options: {}
                    }
                  }
                }
              },
              itemGap: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMenuText',
                  priority: 12,
                  render: true,
                  label: 'Menu Items Gap (Space Between Items)',
                  description: 'Adjust the horizontal gap between menu items.',
                  features: {
                    responsive: true,
                    hover: false,
                    sticky: false
                  },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'gap',
                      allowedUnits: ['px', 'em', 'rem'],
                      defaultUnit: 'px',
                      min: 0,
                      max: 80,
                      step: 1,
                      minLimit: 0,
                      maxLimit: 200
                    }
                  }
                }
              }
            },
            decoration: {
              font: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMenuText',
                  priority: 10,
                  render: true,
                  component: {
                    name: 'divi/font',
                    type: 'group',
                    props: {
                      grouped: false,
                      fieldLabel: 'Menu Links Font'
                    }
                  }
                }
              }
            }
          }
        },
        cta: {
          type: 'object',
          selector: '{{selector}} .df-cta-button, {{selector}} .df-header-cta-btn',
          settings: {
            advanced: {
              showCta: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentCta',
                  priority: 10,
                  render: true,
                  label: 'Display Call to Action Button',
                  description: 'Toggle to display the CTA button at the end of the navigation.',
                  component: {
                    name: 'divi/toggle',
                    type: 'field',
                    props: {
                      options: {
                        off: 'No',
                        on: 'Yes'
                      }
                    }
                  }
                }
              },
              ctaText: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentCta',
                  priority: 20,
                  render: true,
                  label: 'Button Text',
                  description: 'Label shown inside the CTA button (e.g. Get a Quote).',
                  component: {
                    name: 'divi/text',
                    type: 'field'
                  }
                }
              },
              ctaUrl: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentCta',
                  priority: 30,
                  render: true,
                  label: 'Button Link URL',
                  component: {
                    name: 'divi/text',
                    type: 'field'
                  }
                }
              },
              ctaTarget: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentCta',
                  priority: 40,
                  render: true,
                  label: 'Open Link in New Tab',
                  component: {
                    name: 'divi/toggle',
                    type: 'field',
                    props: {
                      options: {
                        off: 'No',
                        on: 'Yes'
                      }
                    }
                  }
                }
              },
              ctaUseIcon: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentCta',
                  priority: 50,
                  render: true,
                  label: 'Use Button Icon',
                  description: 'Display an icon inside the Call to Action button.',
                  component: {
                    name: 'divi/toggle',
                    type: 'field',
                    props: {
                      options: {
                        off: 'No',
                        on: 'Yes'
                      }
                    }
                  }
                }
              },
              ctaIcon: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentCta',
                  priority: 60,
                  render: true,
                  label: 'Button Icon',
                  description: 'Select the icon to display inside the button.',
                  component: {
                    name: 'divi/select',
                    type: 'field',
                    props: {
                      options: {
                        'arrow-right': { label: 'Arrow Right (→)' },
                        'chevron-right': { label: 'Chevron Right (›)' },
                        'long-arrow': { label: 'Long Arrow (➔)' },
                        cart: { label: 'Shopping Cart' },
                        phone: { label: 'Phone' },
                        email: { label: 'Envelope / Email' },
                        check: { label: 'Checkmark (✓)' },
                        star: { label: 'Star (★)' }
                      }
                    }
                  }
                }
              },
              ctaIconPlacement: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentCta',
                  priority: 70,
                  render: true,
                  label: 'Icon Placement',
                  description: 'Display icon on the right or left of the button text.',
                  component: {
                    name: 'divi/select',
                    type: 'field',
                    props: {
                      options: {
                        right: { label: 'Right' },
                        left: { label: 'Left' }
                      }
                    }
                  }
                }
              },
              ctaIconOnHover: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'contentCta',
                  priority: 80,
                  render: true,
                  label: 'Only Show Icon On Hover',
                  description: 'Reveal the button icon smoothly when the user hovers over the button.',
                  component: {
                    name: 'divi/toggle',
                    type: 'field',
                    props: {
                      options: {
                        off: 'No',
                        on: 'Yes'
                      }
                    }
                  }
                }
              }
            },
            decoration: {
              background: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designCta',
                  priority: 10,
                  render: true,
                  component: {
                    name: 'divi/background',
                    type: 'group',
                    props: {
                      fieldLabel: 'CTA Button Background'
                    }
                  }
                }
              },
              font: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designCta',
                  priority: 20,
                  render: true,
                  component: {
                    name: 'divi/font',
                    type: 'group',
                    props: {
                      grouped: false,
                      fieldLabel: 'CTA Button Text'
                    }
                  }
                }
              },
              ctaIconColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designCta',
                  priority: 25,
                  render: true,
                  label: 'Button Icon Color',
                  description: 'Select custom color for the button icon.',
                  component: {
                    name: 'divi/color-picker',
                    type: 'field'
                  }
                }
              },
              border: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designCta',
                  priority: 30,
                  render: true,
                  component: {
                    name: 'divi/border',
                    type: 'group',
                    props: {
                      fieldLabel: 'CTA Button Border & Radius'
                    }
                  }
                }
              },
              spacing: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designCta',
                  priority: 40,
                  render: true,
                  component: {
                    name: 'divi/spacing',
                    type: 'group',
                    props: {
                      fieldLabel: 'CTA Button Spacing'
                    }
                  }
                }
              },
              boxShadow: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designCta',
                  priority: 50,
                  render: true,
                  component: {
                    name: 'divi/box-shadow',
                    type: 'group',
                    props: {
                      fieldLabel: 'CTA Button Box Shadow'
                    }
                  }
                }
              }
            }
          }
        },
        drawer: {
          type: 'object',
          settings: {
            advanced: {
              drawerPosition: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 4,
                  render: true,
                  label: 'Mobile Menu Layout',
                  features: { responsive: true },
                  component: {
                    name: 'divi/select',
                    type: 'field',
                    props: {
                      options: {
                        right: {
                          label: 'Right Drawer (Slide in from Right)'
                        },
                        left: {
                          label: 'Left Drawer (Slide in from Left)'
                        },
                        fullwidth: {
                          label: 'Full Width (Fullwidth Overlay / Dropdown)'
                        }
                      }
                    }
                  }
                }
              },
              drawerWidth: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 5,
                  render: true,
                  label: 'Drawer Width',
                  features: { responsive: true },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'width',
                      allowedUnits: ['px', '%', 'em', 'rem', 'vw'],
                      defaultUnit: 'px',
                      min: 150,
                      max: 1200,
                      step: 10
                    }
                  }
                }
              },
              drawerTitle: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 68,
                  render: true,
                  label: 'Drawer Header Title',
                  component: {
                    name: 'divi/text',
                    type: 'field'
                  }
                }
              }
            }
          }
        },
        dropdown: {
          type: 'object',
          selector: '{{selector}} .df-nav-menu li ul.sub-menu, {{selector}} .df-mega-menu-wrapper',
          settings: {
            advanced: {
              dropdownIndicatorShow: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designIcons',
                  priority: 5,
                  render: true,
                  label: 'Show Dropdown Indicator Icon',
                  description: 'Display an indicator arrow next to menu items that have submenus or mega menus.',
                  component: {
                    name: 'divi/toggle',
                    type: 'field',
                    props: {
                      options: {
                        off: 'No',
                        on: 'Yes'
                      }
                    }
                  }
                }
              },
              dropdownMenuIcon: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designIcons',
                  priority: 10,
                  render: true,
                  label: 'Dropdown Menu Icon',
                  description: 'Select the icon to display for dropdown indicator.',
                  features: {
                    preset: [
                      'style',
                      'html'
                    ]
                  },
                  component: {
                    type: 'field',
                    name: 'divi/icon-picker'
                  }
                }
              },
              dropdownMenuIconColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designIcons',
                  priority: 20,
                  render: true,
                  label: 'Dropdown Menu Icon Color',
                  description: 'Choose custom color for the dropdown menu icon.',
                  component: {
                    name: 'divi/color-picker',
                    type: 'field'
                  }
                }
              },
              dropdownMenuIconHoverColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designIcons',
                  priority: 30,
                  render: true,
                  label: 'Dropdown Menu Icon Hover Color',
                  description: 'Choose color for the dropdown menu icon on hover or active.',
                  component: {
                    name: 'divi/color-picker',
                    type: 'field'
                  }
                }
              },
              dropdownMenuIconSize: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designIcons',
                  priority: 40,
                  render: true,
                  label: 'Dropdown Menu Icon Size',
                  description: 'Adjust the size of the dropdown menu icon.',
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'font-size',
                      defaultUnit: 'px'
                    }
                  }
                }
              },
              topOffset: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 5,
                  render: true,
                  label: 'Dropdown Distance (Top Offset)',
                  description: 'Adjust vertical distance between parent menu and dropdown.',
                  features: { responsive: true, hover: false, sticky: false },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'margin-top',
                      allowedUnits: ['px', '%', 'em', 'rem', 'vh'],
                      defaultUnit: 'px',
                      min: 0,
                      max: 120,
                      step: 1,
                      minLimit: -50,
                      maxLimit: 500
                    }
                  }
                }
              },
              animation: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 10,
                  render: true,
                  label: 'Dropdown Animation',
                  description: 'Choose animation effect when opening dropdown / mega menus.',
                  features: { responsive: false, hover: false, sticky: false },
                  component: {
                    name: 'divi/select',
                    type: 'field',
                    props: {
                      options: {
                        fade: { label: 'Fade' },
                        slide: { label: 'Slide Down' },
                        zoom: { label: 'Zoom In' },
                        flip: { label: 'Flip' },
                        none: { label: 'None' }
                      }
                    }
                  }
                }
              },
              width: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 15,
                  render: true,
                  label: 'Dropdown Width',
                  description: 'Width for standard dropdown sub-menus.',
                  features: { responsive: true, hover: false, sticky: false },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'width',
                      allowedUnits: ['px', '%', 'em', 'rem', 'vw'],
                      defaultUnit: 'px',
                      min: 100,
                      max: 800,
                      step: 5,
                      minLimit: 50,
                      maxLimit: 2000
                    }
                  }
                }
              },
              maxWidth: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 20,
                  render: true,
                  label: 'Dropdown Max Width',
                  description: 'Maximum width for standard dropdown sub-menus.',
                  features: { responsive: true, hover: false, sticky: false },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'max-width',
                      allowedUnits: ['px', '%', 'em', 'rem', 'vw'],
                      defaultUnit: 'px',
                      min: 100,
                      max: 1600,
                      step: 10,
                      minLimit: 50,
                      maxLimit: 2500
                    }
                  }
                }
              },
              maxHeight: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 25,
                  render: true,
                  label: 'Dropdown Max Height',
                  description: 'Maximum height before dropdown starts scrolling.',
                  features: { responsive: true, hover: false, sticky: false },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'max-height',
                      allowedUnits: ['px', '%', 'em', 'rem', 'vh'],
                      defaultUnit: 'px',
                      min: 100,
                      max: 1200,
                      step: 10,
                      minLimit: 50,
                      maxLimit: 3000
                    }
                  }
                }
              },
              textHoverColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 40,
                  render: true,
                  label: 'Dropdown Link Hover Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              bgColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 55,
                  render: true,
                  label: 'Dropdown Background Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              borderRadius: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 60,
                  render: true,
                  label: 'Dropdown Rounded Corners',
                  features: { responsive: true, hover: false, sticky: false },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'border-radius',
                      allowedUnits: ['px', '%', 'em', 'rem'],
                      defaultUnit: 'px',
                      min: 0,
                      max: 50,
                      step: 1,
                      minLimit: 0,
                      maxLimit: 100
                    }
                  }
                }
              },
              borderWidth: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 65,
                  render: true,
                  label: 'Dropdown Border Width',
                  features: { responsive: true, hover: false, sticky: false },
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: {
                      cssProperty: 'border-width',
                      allowedUnits: ['px', 'em', 'rem'],
                      defaultUnit: 'px',
                      min: 0,
                      max: 20,
                      step: 1,
                      minLimit: 0,
                      maxLimit: 50
                    }
                  }
                }
              },
              borderColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 70,
                  render: true,
                  label: 'Dropdown Border Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              boxShadow: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 75,
                  render: true,
                  label: 'Dropdown Box Shadow',
                  component: {
                    name: 'divi/select',
                    type: 'field',
                    props: {
                      options: {
                        subtle: { label: 'Subtle Shadow' },
                        medium: { label: 'Medium Shadow' },
                        strong: { label: 'Strong Elevation' },
                        none: { label: 'None' }
                      }
                    }
                  }
                }
              }
            }
          }
        },
        dropdownText: {
          type: 'object',
          selector: '{{selector}} .df-nav-menu li ul.sub-menu a, {{selector}} .df-mega-col ul li a',
          settings: {
            decoration: {
              font: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenu',
                  priority: 30,
                  render: true,
                  component: {
                    name: 'divi/font',
                    type: 'group',
                    props: {
                      grouped: false,
                      fieldLabel: 'Dropdown Links Font'
                    }
                  }
                }
              }
            }
          }
        },
        dropdownItems: {
          type: 'object',
          selector: '{{selector}} .df-nav-menu li ul.sub-menu li',
          settings: {
            advanced: {
              itemDividerShow: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 5,
                  render: true,
                  label: 'Show Item Divider',
                  description: 'Show a divider line between dropdown menu items.',
                  component: {
                    name: 'divi/toggle',
                    type: 'field',
                    props: { options: { off: 'No', on: 'Yes' } }
                  }
                }
              },
              itemDividerColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 10,
                  render: true,
                  label: 'Divider Line Color',
                  description: 'Choose the color for the line between dropdown items.',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              itemDividerStyle: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 15,
                  render: true,
                  label: 'Divider Line Style',
                  description: 'Select style for the divider line.',
                  component: {
                    name: 'divi/select',
                    type: 'field',
                    props: {
                      options: {
                        solid: { label: 'Solid' },
                        dashed: { label: 'Dashed' },
                        dotted: { label: 'Dotted' }
                      }
                    }
                  }
                }
              },
              itemDividerWidth: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 20,
                  render: true,
                  label: 'Divider Line Thickness',
                  description: 'Thickness of the divider line between items.',
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: { cssProperty: 'border-bottom-width', defaultUnit: 'px' }
                  }
                }
              },
              itemIconShow: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 25,
                  render: true,
                  label: 'Show Dropdown Item Icon',
                  description: 'Display an icon for each dropdown menu item.',
                  component: {
                    name: 'divi/toggle',
                    type: 'field',
                    props: { options: { off: 'No', on: 'Yes' } }
                  }
                }
              },
              itemIcon: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 30,
                  render: true,
                  label: 'Dropdown Item Icon',
                  description: 'Select the icon to display for dropdown menu items.',
                  features: { preset: ['style', 'html'] },
                  component: { type: 'field', name: 'divi/icon-picker' }
                }
              },
              itemIconColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 35,
                  render: true,
                  label: 'Item Icon Color',
                  description: 'Color for the dropdown item icon.',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              itemIconSize: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 45,
                  render: true,
                  label: 'Item Icon Size',
                  description: 'Size of the dropdown item icon.',
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: { cssProperty: 'font-size', defaultUnit: 'px' }
                  }
                }
              },
              itemIconPlacement: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 50,
                  render: true,
                  label: 'Item Icon Placement',
                  description: 'Position of the icon relative to the menu item text.',
                  component: {
                    name: 'divi/select',
                    type: 'field',
                    props: {
                      options: {
                        right: { label: 'Right' },
                        left: { label: 'Left' }
                      }
                    }
                  }
                }
              },
              itemPadding: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designDropdownMenuItems',
                  priority: 55,
                  render: true,
                  label: 'Item Vertical Spacing',
                  description: 'Adjust vertical padding for each dropdown item.',
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: { cssProperty: 'padding-top', defaultUnit: 'px' }
                  }
                }
              }
            }
          }
        },
        mobileMenu: {
          type: 'object',
          selector: '{{selector}} .df-mobile-toggle',
          settings: {
            advanced: {
              mobileIconClosed: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 10,
                  render: true,
                  label: 'Closed State Icon',
                  description: 'Choose the icon to display when the mobile menu is closed.',
                  component: { name: 'divi/icon-picker', type: 'field' }
                }
              },
              mobileIconClosedColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 15,
                  render: true,
                  label: 'Closed State Icon Color',
                  description: 'Color for the mobile hamburger icon in closed state.',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileIconClosedSize: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 20,
                  render: true,
                  label: 'Closed State Icon Size',
                  description: 'Size of the mobile hamburger icon in closed state.',
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: { cssProperty: 'font-size', defaultUnit: 'px' }
                  }
                }
              },
              mobileIconOpen: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 25,
                  render: true,
                  label: 'Open State Icon',
                  description: 'Choose the icon to display when the mobile menu is open.',
                  component: { name: 'divi/icon-picker', type: 'field' }
                }
              },
              mobileIconOpenColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 30,
                  render: true,
                  label: 'Open State Icon Color',
                  description: 'Color for the mobile icon in open state.',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileIconOpenSize: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 35,
                  render: true,
                  label: 'Open State Icon Size',
                  description: 'Size of the mobile icon in open state.',
                  component: {
                    name: 'divi/range',
                    type: 'field',
                    props: { cssProperty: 'font-size', defaultUnit: 'px' }
                  }
                }
              },
              mobileMenuBgColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 40,
                  render: true,
                  label: 'Mobile Menu Background Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileMenuTextColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 45,
                  render: true,
                  label: 'Mobile Menu Link Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileMenuTextActiveColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 50,
                  render: true,
                  label: 'Mobile Menu Link Active / Hover Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileSubmenuBgColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 55,
                  render: true,
                  label: 'Mobile Submenu / Card Background',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileSubmenuTextColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 60,
                  render: true,
                  label: 'Mobile Submenu Link Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileSubmenuTextHoverColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 65,
                  render: true,
                  label: 'Mobile Submenu Link Hover Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileDrawerTitleColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 70,
                  render: true,
                  label: 'Drawer Title Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              },
              mobileDrawerCloseColor: {
                groupType: 'group-item',
                item: {
                  groupSlug: 'designMobileMenu',
                  priority: 75,
                  render: true,
                  label: 'Drawer Close Button Color',
                  component: { name: 'divi/color-picker', type: 'field' }
                }
              }
            }
          }
        }
      },
      settings: {
        content: 'auto',
        design: 'auto',
        advanced: 'auto',
        groups: {
          contentLogo: {
            panel: 'content',
            priority: 5,
            groupName: 'contentLogo',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Logo'
              }
            }
          },
          contentMenu: {
            panel: 'content',
            priority: 10,
            groupName: 'contentMenu',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Menu Settings'
              }
            }
          },
          contentCta: {
            panel: 'content',
            priority: 20,
            groupName: 'contentCta',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Call to Action Button'
              }
            }
          },
          designLogo: {
            panel: 'design',
            priority: 8,
            groupName: 'designLogo',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Logo Design'
              }
            }
          },
          designMenuText: {
            panel: 'design',
            priority: 10,
            groupName: 'designMenuText',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Menu Text & Links'
              }
            }
          },
          designDropdownMenu: {
            panel: 'design',
            priority: 15,
            groupName: 'designDropdownMenu',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Dropdown Menu'
              }
            }
          },
          designDropdownMenuItems: {
            panel: 'design',
            priority: 16,
            groupName: 'designDropdownMenuItems',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Dropdown Menu Items'
              }
            }
          },
          designIcons: {
            panel: 'design',
            priority: 18,
            groupName: 'designIcons',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Icons'
              }
            }
          },
          designCta: {
            panel: 'design',
            priority: 20,
            groupName: 'designCta',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'CTA Button Design'
              }
            }
          },
          designMobileMenu: {
            panel: 'design',
            priority: 22,
            groupName: 'designMobileMenu',
            multiElements: true,
            component: {
              name: 'divi/composite',
              props: {
                groupLabel: 'Mobile Menu'
              }
            }
          }
        }
      },
      customCssFields: {
        menuLink: {
          subName: 'menuLink',
          selectorSuffix: ' .df-nav-menu li a',
          label: 'Menu Link'
        },
        activeMenuLink: {
          subName: 'activeMenuLink',
          selectorSuffix: ' .df-nav-menu li.current-menu-item a',
          label: 'Active Menu Link'
        },
        dropdownContainer: {
          subName: 'dropdownContainer',
          selectorSuffix: ' .sub-menu, {{selector}} .df-mega-menu-wrapper',
          label: 'Dropdown Menu Container'
        },
        dropdownLinks: {
          subName: 'dropdownLinks',
          selectorSuffix: ' .sub-menu a',
          label: 'Dropdown Menu Links'
        },
        mobileToggle: {
          subName: 'mobileToggle',
          selectorSuffix: ' .df-mobile-toggle',
          label: 'Mobile Menu Toggle'
        },
        mobileDrawer: {
          subName: 'mobileDrawer',
          selectorSuffix: ' .df-mobile-drawer',
          label: 'Mobile Drawer'
        },
        ctaButton: {
          subName: 'ctaButton',
          selectorSuffix: ' .df-cta-button',
          label: 'CTA Button'
        }
      }
    };

    var defaultAttrs = {
      css: {},
      logo: {
        advanced: {
          showLogo: { desktop: { value: 'on' } },
          logoType: { desktop: { value: 'text' } },
          logoText: { desktop: { value: 'Your Brand' } },
          logoUrl: { desktop: { value: '/' } }
        }
      },
      cta: {
        advanced: {
          showCta: { desktop: { value: 'on' } },
          ctaText: { desktop: { value: 'Get a Quote' } },
          ctaUrl: { desktop: { value: '#' } },
          ctaTarget: { desktop: { value: 'off' } },
          ctaUseIcon: { desktop: { value: 'off' } },
          ctaIcon: { desktop: { value: 'arrow-right' } },
          ctaIconPlacement: { desktop: { value: 'right' } },
          ctaIconOnHover: { desktop: { value: 'off' } }
        }
      },
      drawer: {
        advanced: {
          drawerTitle: { desktop: { value: 'Menu' } },
          drawerPosition: { desktop: { value: 'right' } },
          drawerWidth: { desktop: { value: '360px' } }
        }
      },
      dropdown: {
        advanced: {
          dropdownIndicatorShow: { desktop: { value: 'on' } },
          dropdownMenuIcon: { desktop: { value: { unicode: '&#x33;', type: 'divi', weight: '400' } } }
        }
      },
      dropdownItems: {
        advanced: {
          itemDividerShow: { desktop: { value: 'off' } },
          itemDividerColor: { desktop: { value: '#f1f5f9' } },
          itemDividerStyle: { desktop: { value: 'solid' } },
          itemDividerWidth: { desktop: { value: '1px' } },
          itemIconShow: { desktop: { value: 'off' } },
          itemIcon: { desktop: { value: { unicode: '&#x35;', type: 'divi', weight: '400' } } },
          itemIconColor: { desktop: { value: '#e11d48' } },
          itemIconPlacement: { desktop: { value: 'right' } }
        }
      },
      mobileMenu: {
        advanced: {
          mobileIconClosed: { desktop: { value: { unicode: '&#x61;', type: 'divi', weight: '400' } } },
          mobileIconClosedColor: { desktop: { value: '#334155' } },
          mobileIconClosedSize: { desktop: { value: '24px' } },
          mobileIconOpen: { desktop: { value: { unicode: '&#x4d;', type: 'divi', weight: '400' } } },
          mobileIconOpenColor: { desktop: { value: '#334155' } },
          mobileIconOpenSize: { desktop: { value: '24px' } }
        }
      }
    };

    /**
     * Styles Renderer generating CSS for background, spacing, borders, etc.
     */
    var DiviflowMegaMenuStyles = function (props) {
      var elements = props.elements;
      var StyleContainer = modPkg && modPkg.StyleContainer;
      var CssStyle = modPkg && modPkg.CssStyle;
      if (!elements || typeof elements.style !== 'function' || !StyleContainer) {
        return null;
      }

      var customCssEl = null;
      if (CssStyle && props.attrs && props.attrs.css) {
        customCssEl = React.createElement(CssStyle, {
          key: 'df-custom-css',
          selector: props.orderClass ? (props.orderClass + '.df-mega-menu-module') : '.df-mega-menu-module',
          attr: props.attrs.css,
          cssFields: metadata.customCssFields,
          orderClass: props.orderClass
        });
      }

      return React.createElement(
        StyleContainer,
        {
          mode: props.mode,
          state: props.state,
          noStyleTag: props.noStyleTag
        },
        elements.style({
          attrName: 'module',
          styleProps: {
            defaultPrintedStyleAttrs:
              props.defaultPrintedStyleAttrs &&
              props.defaultPrintedStyleAttrs.module &&
              props.defaultPrintedStyleAttrs.module.decoration
          }
        }),
        elements.style({ attrName: 'logo' }),
        elements.style({ attrName: 'menu' }),
        elements.style({ attrName: 'dropdown' }),
        elements.style({ attrName: 'dropdownText' }),
        elements.style({ attrName: 'dropdownItems' }),
        elements.style({ attrName: 'cta' }),
        customCssEl
      );
    };

    /**
     * React Edit Component rendered in the Visual Builder canvas.
     */
    var DiviflowMegaMenuEdit = function (props) {
      var attrs = props.attrs || {};

      var logoAdv = (attrs.logo && attrs.logo.advanced) || {};
      var showLogo = true;
      if (
        logoAdv.showLogo &&
        logoAdv.showLogo.desktop &&
        logoAdv.showLogo.desktop.value === 'off'
      ) {
        showLogo = false;
      }

      var logoType =
        (logoAdv.logoType &&
          logoAdv.logoType.desktop &&
          logoAdv.logoType.desktop.value) ||
        'text';

      var logoText =
        (logoAdv.logoText &&
          logoAdv.logoText.desktop &&
          logoAdv.logoText.desktop.value) ||
        'Your Brand';

      var logoImg =
        (logoAdv.logoImage &&
          logoAdv.logoImage.desktop &&
          (logoAdv.logoImage.desktop.value.src ||
            logoAdv.logoImage.desktop.value)) ||
        '';

      var logoUrl =
        (logoAdv.logoUrl &&
          logoAdv.logoUrl.desktop &&
          logoAdv.logoUrl.desktop.value) ||
        '#';

      var logoWidth =
        (logoAdv.logoWidth &&
          logoAdv.logoWidth.desktop &&
          logoAdv.logoWidth.desktop.value) ||
        '';
      if (typeof logoWidth === 'number' || /^\d+$/.test(logoWidth)) {
        logoWidth = logoWidth + 'px';
      }

      var logoRadius =
        (logoAdv.logoBorderRadius &&
          logoAdv.logoBorderRadius.desktop &&
          logoAdv.logoBorderRadius.desktop.value) ||
        '';
      if (typeof logoRadius === 'number' || /^\d+$/.test(logoRadius)) {
        logoRadius = logoRadius + 'px';
      }

      var menuId =
        (attrs.menu &&
          attrs.menu.advanced &&
          attrs.menu.advanced.menuId &&
          attrs.menu.advanced.menuId.desktop &&
          attrs.menu.advanced.menuId.desktop.value) ||
        '4';

      var ctaAdv = (attrs.cta && attrs.cta.advanced) || {};
      var ctaDec = (attrs.cta && attrs.cta.decoration) || {};
      var ctaText =
        (ctaAdv.ctaText &&
          ctaAdv.ctaText.desktop &&
          ctaAdv.ctaText.desktop.value) ||
        'Get a Quote';

      var showCta = true;
      if (
        ctaAdv.showCta &&
        ctaAdv.showCta.desktop &&
        ctaAdv.showCta.desktop.value === 'off'
      ) {
        showCta = false;
      }

      var ctaUseIcon = (ctaAdv.ctaUseIcon && ctaAdv.ctaUseIcon.desktop && ctaAdv.ctaUseIcon.desktop.value) || 'off';
      var ctaIcon = (ctaAdv.ctaIcon && ctaAdv.ctaIcon.desktop && ctaAdv.ctaIcon.desktop.value) || 'arrow-right';
      var ctaIconPlacement = (ctaAdv.ctaIconPlacement && ctaAdv.ctaIconPlacement.desktop && ctaAdv.ctaIconPlacement.desktop.value) || 'right';
      var ctaIconOnHover = (ctaAdv.ctaIconOnHover && ctaAdv.ctaIconOnHover.desktop && ctaAdv.ctaIconOnHover.desktop.value) || 'off';
      var ctaIconColor = (ctaDec.ctaIconColor && ctaDec.ctaIconColor.desktop && ctaDec.ctaIconColor.desktop.value) || '';

      var itemGap =
        (attrs.menu &&
          attrs.menu.advanced &&
          attrs.menu.advanced.itemGap &&
          attrs.menu.advanced.itemGap.desktop &&
          attrs.menu.advanced.itemGap.desktop.value) ||
        '26px';
      if (typeof itemGap === 'number' || /^\d+$/.test(itemGap)) {
        itemGap = itemGap + 'px';
      }

      var dp = (attrs.dropdown && attrs.dropdown.advanced) || {};
      var dpTop = (dp.topOffset && dp.topOffset.desktop && dp.topOffset.desktop.value) || '6px';
      if (typeof dpTop === 'number' || /^-?\d+$/.test(dpTop)) dpTop = dpTop + 'px';

      var dpWidth = (dp.width && dp.width.desktop && dp.width.desktop.value) || '220px';
      if (typeof dpWidth === 'number' || /^\d+$/.test(dpWidth)) dpWidth = dpWidth + 'px';

      var dpMaxWidth = (dp.maxWidth && dp.maxWidth.desktop && dp.maxWidth.desktop.value) || '400px';
      if (typeof dpMaxWidth === 'number' || /^\d+$/.test(dpMaxWidth)) dpMaxWidth = dpMaxWidth + 'px';

      var dpMaxHeight = (dp.maxHeight && dp.maxHeight.desktop && dp.maxHeight.desktop.value) || '600px';
      if (typeof dpMaxHeight === 'number' || /^\d+$/.test(dpMaxHeight)) dpMaxHeight = dpMaxHeight + 'px';

      var dpTextHoverColor = (dp.textHoverColor && dp.textHoverColor.desktop && dp.textHoverColor.desktop.value) || '';
      var dpBgColor = (dp.bgColor && dp.bgColor.desktop && dp.bgColor.desktop.value) || '#ffffff';

      var dpRadius = (dp.borderRadius && dp.borderRadius.desktop && dp.borderRadius.desktop.value) || '8px';
      if (typeof dpRadius === 'number' || /^\d+$/.test(dpRadius)) dpRadius = dpRadius + 'px';

      var dpBorderWidth = (dp.borderWidth && dp.borderWidth.desktop && dp.borderWidth.desktop.value) || '1px';
      if (typeof dpBorderWidth === 'number' || /^\d+$/.test(dpBorderWidth)) dpBorderWidth = dpBorderWidth + 'px';

      var dpBorderColor = (dp.borderColor && dp.borderColor.desktop && dp.borderColor.desktop.value) || '#f1f5f9';

      var dpShadowType = (dp.boxShadow && dp.boxShadow.desktop && dp.boxShadow.desktop.value) || 'medium';
      var shadowMap = {
        none: 'none',
        subtle: '0 4px 12px rgba(0, 0, 0, 0.05)',
        medium: '0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1)',
        strong: '0 20px 35px -5px rgba(0, 0, 0, 0.2), 0 10px 15px -5px rgba(0, 0, 0, 0.1)'
      };
      var dpShadow = shadowMap[dpShadowType] || shadowMap.medium;

      function getIconGlyphAndFont(iconAttr) {
        var unicode = '';
        var type = 'divi';
        if (typeof iconAttr === 'string') {
          try {
            if (iconAttr.trim().indexOf('{') === 0) {
              var parsed = JSON.parse(iconAttr);
              unicode = parsed.unicode || '';
              type = parsed.type || 'divi';
            } else {
              unicode = iconAttr.trim();
            }
          } catch(e) {
            unicode = iconAttr;
          }
        } else if (iconAttr && typeof iconAttr === 'object') {
          if (iconAttr.desktop && iconAttr.desktop.value) {
            return getIconGlyphAndFont(iconAttr.desktop.value);
          }
          unicode = iconAttr.unicode || '';
          type = iconAttr.type || 'divi';
        }

        var fontFamily = (type === 'fa') ? 'FontAwesome' : 'ETmodules';

        var legacyMap = {
          chevron: '&#x33;',
          caret: '&#x23;',
          angle: '&#x3b;',
          arrow: '&#x35;',
          plus: '&#x4c;'
        };
        if (legacyMap[unicode]) {
          unicode = legacyMap[unicode];
          fontFamily = 'ETmodules';
        }

        if (!unicode) {
          unicode = defaultUnicode || '&#x33;';
          fontFamily = 'ETmodules';
        }

        var hexMatch = unicode.match(/&#x([0-9a-fA-F]+);?/);
        if (hexMatch) {
          var charCode = parseInt(hexMatch[1], 16);
          return {
            glyph: '"' + String.fromCharCode(charCode) + '"',
            font: fontFamily
          };
        }

        return { glyph: '"' + unicode + '"', font: fontFamily };
      }

      var dpIndShow = (dp.dropdownIndicatorShow && dp.dropdownIndicatorShow.desktop && dp.dropdownIndicatorShow.desktop.value) || 'on';
      var dpMenuIcon = (dp.dropdownMenuIcon && dp.dropdownMenuIcon.desktop && dp.dropdownMenuIcon.desktop.value) || (dp.dropdownIndicatorIcon && dp.dropdownIndicatorIcon.desktop && dp.dropdownIndicatorIcon.desktop.value) || '';
      var dpIconInfo = getIconGlyphAndFont(dpMenuIcon, '&#x33;');
      var dpIndSize = (dp.dropdownMenuIconSize && dp.dropdownMenuIconSize.desktop && dp.dropdownMenuIconSize.desktop.value) || (dp.dropdownIndicatorSize && dp.dropdownIndicatorSize.desktop && dp.dropdownIndicatorSize.desktop.value) || '';
      if (typeof dpIndSize === 'number' || /^\d+$/.test(dpIndSize)) dpIndSize = dpIndSize + 'px';
      var dpIndColor = (dp.dropdownMenuIconColor && dp.dropdownMenuIconColor.desktop && dp.dropdownMenuIconColor.desktop.value) || (dp.dropdownIndicatorColor && dp.dropdownIndicatorColor.desktop && dp.dropdownIndicatorColor.desktop.value) || '';
      var dpIndHoverColor = (dp.dropdownMenuIconColor && dp.dropdownMenuIconColor.hover && dp.dropdownMenuIconColor.hover.value) || (dp.dropdownMenuIconHoverColor && dp.dropdownMenuIconHoverColor.desktop && dp.dropdownMenuIconHoverColor.desktop.value) || (dp.dropdownIndicatorHoverColor && dp.dropdownIndicatorHoverColor.desktop && dp.dropdownIndicatorHoverColor.desktop.value) || '';

      var dpi = (attrs.dropdownItems && attrs.dropdownItems.advanced) || {};
      var itemDividerShow = (dpi.itemDividerShow && dpi.itemDividerShow.desktop && dpi.itemDividerShow.desktop.value) || 'off';
      var itemDividerColor = (dpi.itemDividerColor && dpi.itemDividerColor.desktop && dpi.itemDividerColor.desktop.value) || '#f1f5f9';
      var itemDividerStyle = (dpi.itemDividerStyle && dpi.itemDividerStyle.desktop && dpi.itemDividerStyle.desktop.value) || 'solid';
      var itemDividerWidth = (dpi.itemDividerWidth && dpi.itemDividerWidth.desktop && dpi.itemDividerWidth.desktop.value) || '1px';
      if (typeof itemDividerWidth === 'number' || /^\d+$/.test(itemDividerWidth)) itemDividerWidth = itemDividerWidth + 'px';

      var itemIconShow = (dpi.itemIconShow && dpi.itemIconShow.desktop && dpi.itemIconShow.desktop.value) || 'off';
      var itemIconAttr = (dpi.itemIcon && dpi.itemIcon.desktop && dpi.itemIcon.desktop.value) || '&#x35;';
      var itemIconInfo = getIconGlyphAndFont(itemIconAttr, '&#x35;');
      var itemIconColor = (dpi.itemIconColor && dpi.itemIconColor.desktop && dpi.itemIconColor.desktop.value) || '';
      var itemIconHoverColor = (dpi.itemIconColor && dpi.itemIconColor.hover && dpi.itemIconColor.hover.value) || (dpi.itemIconHoverColor && dpi.itemIconHoverColor.desktop && dpi.itemIconHoverColor.desktop.value) || '';
      var itemIconSize = (dpi.itemIconSize && dpi.itemIconSize.desktop && dpi.itemIconSize.desktop.value) || '';
      if (typeof itemIconSize === 'number' || /^\d+$/.test(itemIconSize)) itemIconSize = itemIconSize + 'px';
      var itemIconPlacement = (dpi.itemIconPlacement && dpi.itemIconPlacement.desktop && dpi.itemIconPlacement.desktop.value) || 'right';
      var itemPadding = (dpi.itemPadding && dpi.itemPadding.desktop && dpi.itemPadding.desktop.value) || '';
      if (typeof itemPadding === 'number' || /^\d+$/.test(itemPadding)) itemPadding = itemPadding + 'px';

      var mob = (attrs.mobileMenu && attrs.mobileMenu.advanced) || {};
      var mobIconClosedRaw = (mob.mobileIconClosed && mob.mobileIconClosed.desktop && mob.mobileIconClosed.desktop.value) || '&#x61;';
      var mobIconClosedInfo = getIconGlyphAndFont(mobIconClosedRaw, '&#x61;');
      var mobIconClosedColor = (mob.mobileIconClosedColor && mob.mobileIconClosedColor.desktop && mob.mobileIconClosedColor.desktop.value) || '';
      var mobIconClosedHover = (mob.mobileIconClosedColor && mob.mobileIconClosedColor.hover && mob.mobileIconClosedColor.hover.value) || '';
      var mobIconClosedSize = (mob.mobileIconClosedSize && mob.mobileIconClosedSize.desktop && mob.mobileIconClosedSize.desktop.value) || '';
      if (typeof mobIconClosedSize === 'number' || /^\d+$/.test(mobIconClosedSize)) mobIconClosedSize = mobIconClosedSize + 'px';

      var mobIconOpenRaw = (mob.mobileIconOpen && mob.mobileIconOpen.desktop && mob.mobileIconOpen.desktop.value) || '&#x4d;';
      var mobIconOpenInfo = getIconGlyphAndFont(mobIconOpenRaw, '&#x4d;');
      var mobIconOpenColor = (mob.mobileIconOpenColor && mob.mobileIconOpenColor.desktop && mob.mobileIconOpenColor.desktop.value) || '';
      var mobIconOpenHover = (mob.mobileIconOpenColor && mob.mobileIconOpenColor.hover && mob.mobileIconOpenColor.hover.value) || '';
      var mobIconOpenSize = (mob.mobileIconOpenSize && mob.mobileIconOpenSize.desktop && mob.mobileIconOpenSize.desktop.value) || '';
      if (typeof mobIconOpenSize === 'number' || /^\d+$/.test(mobIconOpenSize)) mobIconOpenSize = mobIconOpenSize + 'px';

      var mobBg = (mob.mobileMenuBgColor && mob.mobileMenuBgColor.desktop && mob.mobileMenuBgColor.desktop.value) || '';
      var mobTextColor = (mob.mobileMenuTextColor && mob.mobileMenuTextColor.desktop && mob.mobileMenuTextColor.desktop.value) || '';
      var mobTextActive = (mob.mobileMenuTextActiveColor && mob.mobileMenuTextActiveColor.desktop && mob.mobileMenuTextActiveColor.desktop.value) || '';
      var mobSubBg = (mob.mobileSubmenuBgColor && mob.mobileSubmenuBgColor.desktop && mob.mobileSubmenuBgColor.desktop.value) || '';
      var mobSubColor = (mob.mobileSubmenuTextColor && mob.mobileSubmenuTextColor.desktop && mob.mobileSubmenuTextColor.desktop.value) || '';
      var mobSubHover = (mob.mobileSubmenuTextHoverColor && mob.mobileSubmenuTextHoverColor.desktop && mob.mobileSubmenuTextHoverColor.desktop.value) || '';
      var mobTitleCol = (mob.mobileDrawerTitleColor && mob.mobileDrawerTitleColor.desktop && mob.mobileDrawerTitleColor.desktop.value) || '';
      var mobCloseCol = (mob.mobileDrawerCloseColor && mob.mobileDrawerCloseColor.desktop && mob.mobileDrawerCloseColor.desktop.value) || '';

      var dr = (attrs.drawer && attrs.drawer.advanced) || {};
      var drawerWidth = (dr.drawerWidth && dr.drawerWidth.desktop && dr.drawerWidth.desktop.value) || '';
      if (typeof drawerWidth === 'number' || /^\d+$/.test(drawerWidth)) drawerWidth = drawerWidth + 'px';
      var drawerWidthTablet = (dr.drawerWidth && dr.drawerWidth.tablet && dr.drawerWidth.tablet.value) || '';
      if (typeof drawerWidthTablet === 'number' || /^\d+$/.test(drawerWidthTablet)) drawerWidthTablet = drawerWidthTablet + 'px';
      var drawerWidthPhone = (dr.drawerWidth && dr.drawerWidth.phone && dr.drawerWidth.phone.value) || '';
      if (typeof drawerWidthPhone === 'number' || /^\d+$/.test(drawerWidthPhone)) drawerWidthPhone = drawerWidthPhone + 'px';
      var drawerPos = (dr.drawerPosition && dr.drawerPosition.desktop && dr.drawerPosition.desktop.value) || 'right';
      var drawerPosTablet = (dr.drawerPosition && dr.drawerPosition.tablet && dr.drawerPosition.tablet.value) || '';
      var drawerPosPhone = (dr.drawerPosition && dr.drawerPosition.phone && dr.drawerPosition.phone.value) || '';

      var ctaIconSvg = null;
      var hasCtaStroke = true;
      if (ctaUseIcon === 'on') {
        switch (ctaIcon) {
          case 'chevron-right':
            ctaIconSvg = React.createElement('svg', { viewBox: '0 0 24 24', width: 14, height: 14, fill: 'none', stroke: 'currentColor', strokeWidth: 2.5, strokeLinecap: 'round', strokeLinejoin: 'round' },
              React.createElement('polyline', { points: '9 18 15 12 9 6' })
            );
            break;
          case 'long-arrow':
            ctaIconSvg = React.createElement('svg', { viewBox: '0 0 24 24', width: 14, height: 14, fill: 'none', stroke: 'currentColor', strokeWidth: 2, strokeLinecap: 'round', strokeLinejoin: 'round' },
              React.createElement('path', { d: 'M14 5l7 7m0 0l-7 7m7-7H3' })
            );
            break;
          case 'cart':
            ctaIconSvg = React.createElement('svg', { viewBox: '0 0 24 24', width: 14, height: 14, fill: 'none', stroke: 'currentColor', strokeWidth: 2, strokeLinecap: 'round', strokeLinejoin: 'round' },
              React.createElement('circle', { cx: 9, cy: 21, r: 1 }),
              React.createElement('circle', { cx: 20, cy: 21, r: 1 }),
              React.createElement('path', { d: 'M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6' })
            );
            break;
          case 'phone':
            ctaIconSvg = React.createElement('svg', { viewBox: '0 0 24 24', width: 14, height: 14, fill: 'none', stroke: 'currentColor', strokeWidth: 2, strokeLinecap: 'round', strokeLinejoin: 'round' },
              React.createElement('path', { d: 'M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z' })
            );
            break;
          case 'email':
            ctaIconSvg = React.createElement('svg', { viewBox: '0 0 24 24', width: 14, height: 14, fill: 'none', stroke: 'currentColor', strokeWidth: 2, strokeLinecap: 'round', strokeLinejoin: 'round' },
              React.createElement('path', { d: 'M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z' }),
              React.createElement('polyline', { points: '22,6 12,13 2,6' })
            );
            break;
          case 'check':
            ctaIconSvg = React.createElement('svg', { viewBox: '0 0 24 24', width: 14, height: 14, fill: 'none', stroke: 'currentColor', strokeWidth: 2.5, strokeLinecap: 'round', strokeLinejoin: 'round' },
              React.createElement('polyline', { points: '20 6 9 17 4 12' })
            );
            break;
          case 'star':
            hasCtaStroke = false;
            ctaIconSvg = React.createElement('svg', { viewBox: '0 0 24 24', width: 14, height: 14, fill: 'currentColor' },
              React.createElement('polygon', { points: '12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2' })
            );
            break;
          case 'arrow-right':
          default:
            ctaIconSvg = React.createElement('svg', { viewBox: '0 0 24 24', width: 14, height: 14, fill: 'none', stroke: 'currentColor', strokeWidth: 2.5, strokeLinecap: 'round', strokeLinejoin: 'round' },
              React.createElement('line', { x1: 5, y1: 12, x2: 19, y2: 12 }),
              React.createElement('polyline', { points: '12 5 19 12 12 19' })
            );
            break;
        }
      }

      var ctaBtnClasses = 'df-cta-button';
      var ctaChildren = [];
      if (ctaIconSvg) {
        ctaBtnClasses += ' df-btn-' + (ctaIconPlacement === 'left' ? 'left' : 'right');
        if (hasCtaStroke) ctaBtnClasses += ' df-btn-has-stroke';
        if (ctaIconOnHover === 'on') ctaBtnClasses += ' df-btn-hover-only';

        var iconSpan = React.createElement('span', { key: 'btn-icon', className: 'df-btn-icon' }, ctaIconSvg);
        var textSpan = React.createElement('span', { key: 'btn-text', className: 'df-btn-text' }, ctaText);
        if (ctaIconPlacement === 'left') {
          ctaChildren = [iconSpan, textSpan];
        } else {
          ctaChildren = [textSpan, iconSpan];
        }
      } else {
        ctaChildren = [React.createElement('span', { key: 'btn-text', className: 'df-btn-text' }, ctaText)];
      }

      // Predefined menu items for reliable synchronous rendering in VB canvas
      var menuDatabase = {
        '4': [
          { id: 171, title: 'POS hardware', hasMegaMenu: true },
          { id: 182, title: 'POS Software', hasMegaMenu: true },
          { id: 185, title: 'Sectoren', hasMegaMenu: true },
          { id: 186, title: 'Klantenservice', hasMegaMenu: true }
        ]
      };

      var menuItems =
        (window.diviflowVbData &&
          window.diviflowVbData.menuItems &&
          window.diviflowVbData.menuItems[menuId]) ||
        menuDatabase[menuId] ||
        menuDatabase['4'];

      var containerProps = {
        attrs: props.attrs,
        defaultPrintedStyleAttrs: props.defaultPrintedStyleAttrs,
        elements: props.elements,
        id: props.id,
        isFirst: props.isFirst,
        isLast: props.isLast,
        name: props.name,
        stylesComponent: DiviflowMegaMenuStyles
      };

      // Construct Logo Element
      var logoWrapStyle = {};
      if (logoWidth) {
        logoWrapStyle.maxWidth = logoWidth;
      }
      var logoImgStyle = {};
      if (logoRadius) {
        logoImgStyle.borderRadius = logoRadius;
      }

      var logoElement = null;
      if (showLogo) {
        if (logoType === 'image' && logoImg) {
          logoElement = React.createElement(
            'div',
            {
              key: 'brand-logo',
              className: 'df-nav-logo-wrap',
              style: Object.keys(logoWrapStyle).length ? logoWrapStyle : undefined
            },
            React.createElement(
              'a',
              {
                href: logoUrl || '#',
                className: 'df-nav-logo-link'
              },
              React.createElement('img', {
                src: logoImg,
                alt: logoText || 'Logo',
                className: 'df-nav-logo-img',
                style: Object.keys(logoImgStyle).length ? logoImgStyle : undefined
              })
            )
          );
        } else {
          // Text Logo
          logoElement = React.createElement(
            'div',
            {
              key: 'brand-logo',
              className: 'df-nav-logo-wrap',
              style: Object.keys(logoWrapStyle).length ? logoWrapStyle : undefined
            },
            React.createElement(
              'a',
              {
                href: logoUrl || '#',
                className: 'df-nav-logo-link df-brand-text-link'
              },
              [
                React.createElement(
                  'span',
                  { key: 'logo-text', className: 'df-brand-text' },
                  logoText || 'Your Brand'
                ),
                React.createElement(
                  'span',
                  { key: 'logo-dot', className: 'df-brand-dot' },
                  '.'
                )
              ]
            )
          );
        }
      }

      // Assemble Inner Container Children dynamically
      var innerChildren = [];
      if (logoElement) {
        innerChildren.push(logoElement);
      }

      innerChildren.push(
        React.createElement(
          'div',
          {
            key: 'nav-area',
            className: 'df-menu-navigation-area df-desktop-nav'
          },
          React.createElement(
            'nav',
            { className: 'df-nav-menu-container' },
            React.createElement(
              'ul',
              {
                className: 'df-nav-menu',
                style: {
                  gap: itemGap
                }
              },
              menuItems.map(function (item, idx) {
                return React.createElement(
                  'li',
                  {
                    key: 'item-' + (item.id || idx),
                    className:
                      'menu-item' +
                      (item.hasMegaMenu
                        ? ' menu-item-has-children df-mega-menu-item'
                        : '')
                  },
                  React.createElement(
                    'a',
                    { href: '#' },
                    item.title
                  )
                );
              })
            )
          )
        )
      );

      if (showCta) {
        innerChildren.push(
          React.createElement(
            'div',
            {
              key: 'elements-area',
              className: 'df-menu-elements-area'
            },
            React.createElement(
              'div',
              { className: 'df-nav-element df-cta-wrap' },
              React.createElement(
                'a',
                {
                  href: '#',
                  className: ctaBtnClasses
                },
                ctaChildren
              )
            )
          )
        );
      }

      innerChildren.push(
        React.createElement(
          'button',
          {
            key: 'mobile-toggle',
            type: 'button',
            className: 'df-mobile-toggle',
            'aria-label': 'Toggle Mobile Navigation',
            'aria-expanded': 'false'
          },
          React.createElement('span', { key: 'mob-closed', className: 'df-mobile-icon df-mobile-icon-closed', 'aria-hidden': 'true' }),
          React.createElement('span', { key: 'mob-open', className: 'df-mobile-icon df-mobile-icon-open', 'aria-hidden': 'true' })
        )
      );

      return React.createElement(
        ModuleContainer,
        containerProps,
        props.elements && typeof props.elements.styleComponents === 'function'
          ? props.elements.styleComponents({ attrName: 'module' })
          : null,
        React.createElement(
          'div',
          {
            className:
              'df-mega-nav-module' +
              (showLogo ? ' df-has-logo' : '') +
              (showCta ? ' df-has-cta' : '') +
              (itemIconPlacement === 'left' ? ' df-item-icon-left' : ' df-item-icon-right') +
              ' df-drawer-' + drawerPos +
              (drawerPosTablet ? ' df-drawer-tablet-' + drawerPosTablet : '') +
              (drawerPosPhone ? ' df-drawer-phone-' + drawerPosPhone : ''),
            style: {
              position: 'relative',
              width: '100%',
              display: 'block',
              visibility: 'visible',
              opacity: 1,
              '--df-menu-item-gap': itemGap,
              '--df-dropdown-top-offset': dpTop,
              '--df-dropdown-width': dpWidth,
              '--df-dropdown-max-width': dpMaxWidth,
              '--df-dropdown-max-height': dpMaxHeight,
              '--df-dropdown-text-hover-color': dpTextHoverColor,
              '--df-dropdown-bg': dpBgColor,
              '--df-dropdown-radius': dpRadius,
              '--df-dropdown-border-width': dpBorderWidth,
              '--df-dropdown-border-color': dpBorderColor,
              '--df-dropdown-shadow': dpShadow,
              '--df-dropdown-icon': dpIconInfo.glyph,
              '--df-dropdown-icon-font': dpIconInfo.font,
              '--df-dropdown-icon-display': dpIndShow === 'off' ? 'none' : 'inline-block',
              '--df-dropdown-icon-size': dpIndSize || undefined,
              '--df-dropdown-icon-color': dpIndColor || undefined,
              '--df-dropdown-icon-hover-color': dpIndHoverColor || undefined,
              '--df-item-divider-color': itemDividerShow === 'on' ? itemDividerColor : 'transparent',
              '--df-item-divider-style': itemDividerStyle,
              '--df-item-divider-width': itemDividerWidth,
              '--df-item-icon-display': itemIconShow === 'on' ? 'inline-block' : 'none',
              '--df-item-icon': itemIconInfo.glyph,
              '--df-item-icon-font': itemIconInfo.font,
              '--df-item-icon-color': itemIconColor || undefined,
              '--df-item-icon-hover-color': itemIconHoverColor || undefined,
              '--df-item-icon-size': itemIconSize || undefined,
              '--df-item-padding': itemPadding || undefined,
              '--df-cta-icon-color': ctaIconColor || undefined,
              '--df-mobile-icon-closed': mobIconClosedInfo.glyph,
              '--df-mobile-icon-closed-font': mobIconClosedInfo.font,
              '--df-mobile-icon-closed-color': mobIconClosedColor || undefined,
              '--df-mobile-icon-closed-hover-color': mobIconClosedHover || undefined,
              '--df-mobile-icon-closed-size': mobIconClosedSize || undefined,
              '--df-mobile-icon-open': mobIconOpenInfo.glyph,
              '--df-mobile-icon-open-font': mobIconOpenInfo.font,
              '--df-mobile-icon-open-color': mobIconOpenColor || undefined,
              '--df-mobile-icon-open-hover-color': mobIconOpenHover || undefined,
              '--df-mobile-icon-open-size': mobIconOpenSize || undefined,
              '--df-drawer-width': drawerWidth || undefined,
              '--df-drawer-width-tablet': drawerWidthTablet || undefined,
              '--df-drawer-width-phone': drawerWidthPhone || undefined,
              '--df-mobile-drawer-bg': mobBg || undefined,
              '--df-mobile-link-color': mobTextColor || undefined,
              '--df-mobile-link-active-color': mobTextActive || undefined,
              '--df-mobile-submenu-bg': mobSubBg || undefined,
              '--df-mobile-submenu-color': mobSubColor || undefined,
              '--df-mobile-submenu-hover-color': mobSubHover || undefined,
              '--df-mobile-drawer-title-color': mobTitleCol || undefined,
              '--df-mobile-drawer-close-color': mobCloseCol || undefined
            }
          },
          (function () {
            var vbCustomCss = '';
            if (props.attrs && props.attrs.css) {
              var modSel = props.orderClass ? ('.' + props.orderClass) : '.df-mega-menu-module';
              var fieldSuffixes = {
                mainElement: '',
                before: '::before',
                after: '::after',
                menuLink: ' .df-nav-menu li a',
                activeMenuLink: ' .df-nav-menu li.current-menu-item a',
                dropdownContainer: ' .sub-menu, ' + modSel + ' .df-mega-menu-wrapper',
                dropdownLinks: ' .sub-menu a',
                mobileToggle: ' .df-mobile-toggle',
                mobileDrawer: ' .df-mobile-drawer',
                ctaButton: ' .df-cta-button'
              };

              var desk = props.attrs.css.desktop && props.attrs.css.desktop.value;
              if (desk && typeof desk === 'object') {
                for (var fk in desk) {
                  if (desk[fk] && String(desk[fk]).trim()) {
                    var sfx = fieldSuffixes[fk] !== undefined ? fieldSuffixes[fk] : '';
                    vbCustomCss += modSel + sfx + ' { ' + desk[fk] + " }\n";
                  }
                }
              }
              var tab = props.attrs.css.tablet && props.attrs.css.tablet.value;
              if (tab && typeof tab === 'object') {
                var tabCss = '';
                for (var tfk in tab) {
                  if (tab[tfk] && String(tab[tfk]).trim()) {
                    var tsfx = fieldSuffixes[tfk] !== undefined ? fieldSuffixes[tfk] : '';
                    tabCss += modSel + tsfx + ' { ' + tab[tfk] + " }\n";
                  }
                }
                if (tabCss) {
                  vbCustomCss += "@media only screen and (max-width: 980px) {\n" + tabCss + "}\n";
                }
              }
              var pho = props.attrs.css.phone && props.attrs.css.phone.value;
              if (pho && typeof pho === 'object') {
                var phoCss = '';
                for (var pfk in pho) {
                  if (pho[pfk] && String(pho[pfk]).trim()) {
                    var psfx = fieldSuffixes[pfk] !== undefined ? fieldSuffixes[pfk] : '';
                    phoCss += modSel + psfx + ' { ' + pho[pfk] + " }\n";
                  }
                }
                if (phoCss) {
                  vbCustomCss += "@media only screen and (max-width: 767px) {\n" + phoCss + "}\n";
                }
              }
            }

            var customCssTag = vbCustomCss ? React.createElement('style', {
              key: 'df-vb-custom-css',
              dangerouslySetInnerHTML: { __html: vbCustomCss }
            }) : null;

            return React.createElement(
              'div',
              {
                key: 'inner-container',
                className: 'df-menu-inner-container'
              },
              innerChildren,
              customCssTag
            );
          })()
        )
      );
    };

    // Register into Divi 5 Visual Builder
    function doRegister() {
      try {
        registerModule(metadata, {
          defaultAttrs: defaultAttrs,
          renderers: {
            edit: DiviflowMegaMenuEdit,
            styles: DiviflowMegaMenuStyles
          }
        });
        if (window.console && window.console.log) {
          window.console.log('[Diviflow] Native Divi 5 Mega Menu Module registered successfully.');
        }
      } catch (err) {
        if (window.console && window.console.warn) {
          window.console.warn('[Diviflow] Module registration notice:', err);
        }
      }
    }

    // Hook to VB store registration event
    wpHooks.addAction(
      'divi.moduleLibrary.registerModuleLibraryStore.after',
      'diviflow-mega-menu-builder',
      doRegister
    );

    // Also register immediately
    doRegister();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initDiviflowMegaMenuVB);
  } else {
    initDiviflowMegaMenuVB();
  }
})();
