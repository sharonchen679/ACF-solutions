# ACF-solutions

WordPress custom theme for the HP Case Study Tabs assignment, rebuilt from scratch for cleaner architecture, Figma fidelity, and ACF-managed content.

## Project goals

- Build a pixel-accurate responsive section based on the Figma reference.
- Keep UI behavior consistent across desktop, laptop, and mobile breakpoints.
- Manage all tab data through an ACF Gutenberg block.
- Keep source control clean and reviewable in GitHub.

## Tech stack

- WordPress block editor (Gutenberg)
- PHP templates in a custom theme
- ACF Pro (block registration + field data + Local JSON)
- CSS and vanilla JavaScript for presentation and tab interaction

## Requirements

- WordPress 6+
- PHP 7.4+
- [ACF Pro](https://www.advancedcustomfields.com/pro/)

## Setup

1. Copy theme folder to `wp-content/themes/ACF-solutions`.
2. In WP admin, go to **Appearance -> Themes** and activate **ACF-solutions**.
3. Go to **ACF -> Field Groups** and sync the local JSON group if prompted.
4. Create or edit your Home page and insert block **ACF Solutions - Case Study Tabs**.
5. Populate tab rows and publish the page.
6. Go to **Settings -> Reading** and set homepage to that static page.

## Theme structure

- `style.css` contains theme metadata header.
- `functions.php` contains:
  - theme setup
  - front-end asset enqueue
  - ACF Local JSON save/load paths
  - ACF block registration
  - helper maps for solutions and CRM presets
  - admin icon decorator enqueue for ACF form choices
- `front-page.php` renders page content via `the_content()` so Gutenberg blocks display normally.
- `template-parts/case-study-tabs.php` is the block render template.
- `acf-json/group_asol_main.json` is the synced ACF field group.
- `assets/css/case-study-tabs.css` contains responsive UI implementation.
- `assets/js/tabs.js` handles tabs behavior and mobile slider sync.
- `assets/css/acf-admin.css` and `assets/js/acf-admin.js` decorate ACF choice labels with icons in admin.

## Responsive behavior

- Desktop design baseline: 1920.
- Laptop tuning: up to 1560.
- Mobile behavior: up to 640.
- Mobile tabs act as a horizontal slider and also support direct click activation.
- Mobile quote, video, solutions, CRM, and stats use a stacked card flow.

## ACF content model

Block name: `acf/acf-solutions-case-study-tabs`

Main repeater: `tabs`

Each tab supports:

- `tab_label`
- `tab_logo`
- `quote_text`
- `author_name`
- `author_title`
- `solution_keys` (preset options)
- `crm_key` (preset options + custom)
- `crm_custom_logo`
- `crm_custom_title`
- `stats` (up to 3 rows: value + title)
- `video_url`
- `video_poster`
- `video_badge`
- `video_name`
- `case_study_url`

## What is managed by theme vs editor

Theme-managed:

- Section headline text styling and decorative underline
- Spotlight/background decorative assets
- Solution icon catalog and preset CRM logos
- Core layout rules and responsive behavior

Editor-managed (ACF):

- Tab logos and accessible labels
- Quote and author content
- Selected solutions and CRM choice
- Stats values and descriptions
- Video poster/link/badges
- Case study link destination

## Editing workflow

- For content changes, edit the block fields in Gutenberg.
- For UI changes, edit `assets/css/case-study-tabs.css`.
- For behavior changes, edit `assets/js/tabs.js`.
- For schema changes, update fields in ACF and sync `acf-json/group_asol_main.json`.

## QA checklist

- Verify tab switching updates quote, metrics, and video per tab.
- Verify mobile supports both swipe and click on tabs.
- Verify no horizontal page scroll on mobile.
- Verify mobile CRM tile order is logo -> CRM name -> "CRM used" label.
- Verify solution and CRM icons appear in ACF admin field choices.
- Verify desktop/laptop spacing and quote column proportions remain balanced.

## Delivery notes

- GitHub repository includes only theme source.
- LocalWP site export zip should be produced separately from Local for full environment review.

## Versioning

- Theme version is tracked in `style.css`.
- Runtime asset version constant is `ACF_SOLUTIONS_VERSION` in `functions.php`.
