# Logo Showcase Slider

Responsive logo showcase slider and carousel plugin for WordPress with shortcode and Gutenberg block support.

- **Version:** 1.0.0
- **Requires WordPress:** 5.8+
- **Requires PHP:** 7.4+
- **License:** GPL-2.0-or-later / MIT
- **Repository:** https://github.com/addpur/wp-logo-showcase-responsive-slider

## Features

- Responsive logo slider and carousel powered by Slick Slider.
- Custom post type (`logoshowcase`) and category taxonomy (`wplss_logo_showcase_cat`).
- Optional external URL link per logo item.
- Gutenberg block support (`Logo Showcase`).
- Compatible with Elementor, Beaver Builder, Divi, SiteOrigin, and Fusion Builder.
- RTL support, lazy loading (`ondemand` / `progressive`), and center mode.
- Automatic updates directly from GitHub Releases in WordPress Admin.

## Installation

1. Upload the plugin folder to `/wp-content/plugins/wp-logo-showcase-responsive-slider/` or install the `.zip` file via **Plugins → Add New → Upload Plugin**.
2. Activate **Logo Showcase Slider** in WordPress Admin.
3. Add logos under **Logo Showcase → Add New**.

## Usage

### Shortcode

Insert the following shortcode into any post, page, or widget:

```text
[logoshowcase]
```

### Shortcode Parameters

| Parameter | Default | Description |
| :--- | :--- | :--- |
| `limit` | `15` | Number of logos to display (`-1` for all). |
| `cat_id` | `""` | Comma-separated category IDs to filter logos. |
| `cat_name` | `""` | Optional heading displayed above the slider. |
| `slides_column` | `4` | Number of logos visible at once. |
| `slides_scroll` | `1` | Number of logos to scroll per slide. |
| `dots` | `true` | Show pagination dots (`true` / `false`). |
| `arrows` | `true` | Show navigation arrows (`true` / `false`). |
| `autoplay` | `true` | Enable autoplay (`true` / `false`). |
| `autoplay_interval` | `3000` | Autoplay interval in milliseconds. |
| `speed` | `800` | Slide transition speed in milliseconds. |
| `center_mode` | `false` | Enable center mode (`true` / `false`). |
| `loop` | `true` | Enable infinite loop (`true` / `false`). |
| `rtl` | `""` | Enable RTL mode (`true` / `false`). |
| `link_target` | `self` | Link target (`self` or `blank`). |
| `show_title` | `false` | Display logo post title (`true` / `false`). |
| `image_size` | `full` | WordPress image size (`thumbnail`, `medium`, `large`, `full`). |
| `orderby` | `date` | Sort field (`date`, `ID`, `title`, `name`, `modified`, `rand`, `menu_order`, `post__in`). |
| `order` | `ASC` | Sort direction (`ASC` / `DESC`). |
| `hide_border` | `true` | Hide image border (`true` / `false`). |
| `max_height` | `250` | Maximum logo height in pixels. |
| `lazyload` | `""` | Lazy load mode (`ondemand` or `progressive`). |
| `extra_class` | `""` | Additional CSS classes for the wrapper. |

Example with parameters:

```text
[logoshowcase slides_column="5" autoplay="true" autoplay_interval="2500" link_target="blank" show_title="true"]
```

## Releasing Updates (GitHub)

This plugin uses `plugin-update-checker` to check GitHub Releases for `https://github.com/addpur/wp-logo-showcase-responsive-slider`.

To publish a new update so WordPress Admin receives an automatic update notification:
1. Update the `Version:` header and `WPLS_VERSION` constant in `logo-showcase.php`.
2. Update `CHANGELOG.md`.
3. Commit and push to GitHub (`main` branch).
4. Create a new **GitHub Release** with a tag matching the new version (e.g. `v1.0.1`).
5. WordPress Admin will automatically detect the new release and show the **Update Now** button.
