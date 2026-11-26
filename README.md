# Filmmakers Wordpress Theme

**Requires at least:** 6.8  
**Tested up to:** 7.1  
**Requires PHP:** 8.2  
**Stable tag:** 1.0  
**License:** GPLv2 or later  
**License URI:** [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)

## Description

Filmmakers Theme is a dark, editorial portfolio theme for filmmakers, writers, and other creative professionals. It combines WordPress block templates and patterns with custom page templates for film projects, collaborations, writing, and about pages. The theme includes a responsive shared header and footer, configurable portfolio layouts, and optional project and publication metadata powered by Advanced Custom Fields.

## Features

- **Block-based templates, template parts, and patterns that can be edited in Appearance > Editor.**
- **Custom page templates for film indexes, film details, collaborations, writing, and about pages.**
- **Collaboration and Writing content types for managing portfolio projects and publications.**
- **Editorial-list, two-column-grid, and three-column-grid layouts for portfolio indexes.**
- **Optional image placement settings for film and collaboration detail pages.**
- **Theme color, typography, spacing, and layout presets defined in theme.json.**

## Requirements

- **WordPress 6.8 or later.**
- **PHP 8.2 or later.**
- **Advanced Custom Fields (ACF) for editing portfolio and publication metadata.**
- **G10der Repeater Fields for ACF repeater fields such as festival selections and credits.**

The theme can render without ACF, but ACF-backed metadata and repeater content will not be available for editing.

## Installation

1. In WordPress, go to **Appearance > Themes > Add New > Upload Theme** and upload the theme ZIP, or copy the theme folder to `/wp-content/themes/`.
2. Activate **Filmmakers Theme** under **Appearance > Themes**.
3. Install and activate **Advanced Custom Fields** and **G10der Repeater Fields for ACF** if you need the portfolio and publication fields.
4. Configure the site navigation and shared header and footer in **Appearance > Editor**.

## Getting Started

### Set up the homepage

1. Create a page for the portfolio index.
2. In the page editor, choose the **Film Index** template.
3. Go to **Settings > Reading** and set that page as the static homepage.
4. Choose the project layout in the page's **Portfolio Layout** settings when ACF is active.

### Add projects

1. Create entries under **Collaborations** in the WordPress admin.
2. Add a title and featured image, then use the **Collaboration Details** fields for project year, type, credits, role, synopsis, festivals, duration, and project link.
3. These entries are displayed by the **Films & Docs** and **Music Videos** templates according to their project type.
4. The Collaboration content type is managed in the admin and is not published as a standalone public post type.
5. Use the **Collaboration Page** template for dedicated project detail pages.

### Add writing

1. Create entries under **Writing**.
2. Add the publication details, year, language, external links, and bibliography as needed.
3. Use the **Writing Index** template for a page listing published writing entries.

## Page Templates

- **About Page**: An about page with biography and contact details.
- **Collaboration Page**: A project detail page using Collaboration Details fields.
- **Docs Page**: A documentation-style page.
- **Film Index**: An editorial or grid index of film pages.
- **Film Page**: A film detail page with synopsis, still, festivals, and credits.
- **Films & Docs**: An index of collaboration entries for films and documentaries.
- **Music Videos**: An index of music video collaboration entries.
- **Writing Index**: A list of published Writing entries.

## Layout Customization

When ACF is active, the page editor exposes these layout options:

- **Film Index, Films & Docs, and Music Videos**: editorial list, two-column grid, or three-column grid.
- **Film Page and Collaboration Page**: show the featured image before or after the title.
- The shared header and footer are block template parts and can be customized in **Appearance > Editor**. Use the **Site Editor** for site-specific CSS overrides where possible.

## Development

The theme's npm scripts minify `style.css` into `style.min.css`. From the theme directory:

1. Run `npm install` to install the development dependencies.
2. Run `npm run build` after editing `style.css`.
3. Run `npm run watch` to rebuild the minified stylesheet as you edit.

The development dependencies require Node.js 20.10.0 or later and npm 10.2.3 or later.

## Changelog

**= 1.0 =**

- Initial release.

## Copyright

Filmmakers Theme is distributed under the terms of the GNU General Public License, version 2 or later.

This theme includes code adapted from:

- **Twenty Twenty-Five WordPress Theme**: (C) 2023 WordPress.org  
  **License:** GPLv2 or later.  
  **License URI:** [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)

## Fonts

Font files bundled with this theme are provided in the theme's `assets/fonts/` directory.

## Using Gutenberg Blocks

Filmmakers Theme is designed to use Gutenberg blocks. Gutenberg is the default block editor for WordPress, and the theme leverages it to provide a flexible and user-friendly editing experience. You can easily customize your portfolio and other pages using the block editor.
