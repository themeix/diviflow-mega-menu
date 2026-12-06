# Diviflow – Mega Menu Builder for Divi

Build responsive, multi-column mega menus visually with the Divi Builder (Divi 5 native module, Divi 4 legacy module).

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Divi Theme or Divi Builder plugin

## Installation

1. Copy this folder into `wp-content/plugins/` (or upload the ZIP via **Plugins → Add New → Upload Plugin**).
2. Activate **Diviflow - Mega Menu Builder for Divi**.

## Usage

- **Nav menus:** Appearance → Menus → click **Mega Menu** on a top-level item, enable it, and edit the layout in the Divi Builder.
- **Direct trigger:** add class `df-mega-trigger` and attribute `data-df-mega-id="ID"` to any Divi module.
- **Shortcode:** `[diviflow_mega_menu id="123" width="container" align="center"]`
  - `width`: `container` | `fullwidth` | `custom` (with `custom_width="850px"`)
  - `align`: `center` | `left` | `right` | `item-center` | `item-left`
  - `trigger`: `hover` | `click`
  - `animation`: `fade` | `slide` | `zoom` | `none`

Only **Mega Menu** posts and **Divi Library** layouts can be rendered; drafts, private and password-protected layouts render only for users who can edit them.

## Structure

```
diviflow-mega-menu-builder.php   Bootstrap
includes/                        Core, CPT, nav menu integration, renderer, admin
includes/modules/                Divi 5 (block) and Divi 4 (legacy) modules
assets/                          Admin + frontend CSS/JS, Divi 5 VB bundle
templates/                       Blank builder canvas
```

## License

GPL v2 or later.
