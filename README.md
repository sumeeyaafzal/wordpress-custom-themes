# Booster Starter — WordPress Theme

A compact classic WordPress starter theme for responsive websites and Elementor-based development. This is an AI-assisted portfolio demo, not a client project or a production-tested theme.

## Features
- Responsive layouts with a 1400px maximum fallback content width.
- Custom logo, primary menu, featured images and standard WordPress hooks.
- Elementor Theme Builder location registration and fallback templates for header, footer, single and archive views.
- Semantic markup, keyboard focus indicators and skip navigation.
- No bundled premium plugins or client data.

## Installation
1. Download and extract the source. Place the `booster-starter-theme` folder in `wp-content/themes/`, or ZIP that folder and upload it via Appearance > Themes > Add New > Upload Theme.
2. Activate Booster Starter on a staging WordPress site.
3. Set the logo and primary menu. Install Elementor separately if desired.
4. Elementor Pro is required for Theme Builder templates. Create templates and assign display conditions. Elementor Canvas can be used for completely custom page layouts.

## Structure
- `style.css` — theme metadata and responsive fallback styles
- `functions.php` — setup, assets and Elementor integration
- `header.php` / `footer.php` — fallback layouts and Theme Builder locations
- `index.php` — content loop, pagination and fallback views
- `comments.php` — comments and comment form

## Validation
PHP syntax checked. Live WordPress installation, Elementor rendering, accessibility, and plugin compatibility have not been tested. Test on staging before production use.

## License
GPL-2.0-or-later. See LICENSE.
