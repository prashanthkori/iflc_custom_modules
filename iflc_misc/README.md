# IFLC Misc Module - Drupal 10

This module provides various customizations for the Insight for Living Canada website, including custom blocks, field formatters, and site-specific functionality.

## Features

- **Custom Blocks**: Top menu and sidebar menu blocks
- **Field Formatters**:
  - Friendly file formatter with custom labels
  - Link formatter with external link handling
  - Pretty date range formatter for broadcast dates
- **Form Enhancements**: Custom validation for devotional dates
- **Node Processing**: Custom preprocessing for various content types
- **Schema.org Integration**: Sitelinks search box for homepage
- **Views Integration**: Pre-configured Views for admin and content management
- **Custom Views Plugins**: String validation argument validator

## Views Included

The module provides several pre-configured Views:

### Admin Views

- **Admin: Broadcasts in SoundCloud** (`/admin/content/iflc/soundcloud`) - Manage audio content for SoundCloud integration
- **Admin: Resource Library** (`/admin/content/library/all`) - Comprehensive content management with tabs for different content types

### Content Views

- **Resources: Article** - Article listings and devotional blocks
- **Resources: Audio** - Audio content pages and broadcast blocks
- **Articles RSS Feed** - RSS feed for daily devotionals

### View Displays

- Article pages (`/read/articles`, `/read/devotional`)
- Audio pages (`/current-broadcast`, `/listen/one-minute-message`, `/listen/lifetrac`)
- Various blocks for homepage content
- RSS feeds for syndication

## Installation

1. Place the module in your Drupal installation's `modules/custom/` directory
2. Enable the module: `drush pm:enable iflc_misc`
3. Run database updates: `drush updatedb`
4. Clear caches: `drush cache:rebuild`

## Configuration

### Admin Configuration

Visit `/admin/content/iflc` to configure:

- One-minute message description text

### Block Placement

After installation, configure the custom blocks at `/admin/structure/block`:

- **Top Menu: Main Links** - Header region
- **Sidebar Menu** - Sidebar region

### Field Display Settings

Configure field formatters in the "Manage display" tab of your content types:

- Use **Friendly Label** formatter for file fields
- Use **Pretty Date Ranges** formatter for date fields
- Use **Default** formatter for link fields (with IFLC customizations)

## Drupal 10 Changes

### From Drupal 7 to 10

This module has been completely rewritten for Drupal 10:

1. **Hooks Converted**:

   - `hook_menu()` → Routing system + Form classes
   - `hook_block_info/view()` → Block plugins
   - `hook_field_formatter_*()` → Field formatter plugins
   - `hook_field_attach_*()` → `hook_entity_*()`
   - `hook_form_alter()` → Updated Form API

2. **New Plugin System**:

   - Block plugins for custom blocks
   - Field formatter plugins for custom displays
   - Form classes for configuration

3. **Libraries System**:

   - CSS/JS now loaded via libraries system
   - Proper dependency management

4. **Configuration Management**:
   - Settings stored in config system
   - Proper schema definitions

## Dependencies

This module depends on several other IFLC modules:

- `iflc_resource_library`
- `iflc_broadcasts`
- `iflc_utilities`
- `iflc_soundcloud`
- `iflc_soundcloud_helper`
- `iflc_html_title`

Make sure these are also upgraded to Drupal 10.

## Custom Constants

The module defines several important constants:

- Article term IDs (DEVOTIONAL_TID, MAGAZINE_TID, etc.)
- Audio term IDs (LIFETRAC_AUDIO_TID, INSIGHTS_AUDIO_TID)
- Video term IDs (VIDEO_INSIGHTS_TID)
- Important node IDs (ABOUT_PAGE_NID, SUPPORT_PAGE_NID, etc.)
- Menu names (TOP_MENU_NAME, BREADCRUMB_MENU_NAME)

## Field Formatters

### Friendly File Formatter

- Uses field label as link text
- Opens specific fields in new tabs
- Applied to file fields

### Link Formatter

- Opens external links in new tabs
- Adds custom CSS classes
- Applied to link fields

### Pretty Date Range Formatter

- Merges consecutive date ranges
- Smart date formatting (avoids repeating months/years)
- Applied to date/datetime fields

## Troubleshooting

### Blocks Not Appearing

- Check block placement in `/admin/structure/block`
- Verify block visibility settings
- Clear caches

### Views Not Working

- Check that required content types and fields exist
- Verify taxonomy vocabularies are properly configured
- Review field machine names match configuration
- Clear Views cache: `drush cc views`

### Missing Content

- Ensure content types (article, audio, video, daily_devotional) exist
- Check that referenced fields (field_broadcast_series, field_scripture, etc.) are configured
- Verify taxonomy terms are populated

## Views Configuration

After installation, you may need to adjust the Views:

1. **Field References**: Update field machine names if they differ from the default
2. **Taxonomy References**: Ensure vocabulary machine names match your site
3. **Content Type References**: Verify bundle names match your configuration
4. **Menu Links**: Update menu assignments as needed

The Views use these key fields:

- `field_broadcast_series` (taxonomy reference)
- `field_scripture` (custom field)
- `field_topic` (taxonomy reference)
- `field_article_type` (taxonomy reference)
- `field_video_series` (taxonomy reference)
- `field_author` (taxonomy reference)
- `field_date` (date range field)
- `field_image` (image field)

## File Structure

```
iflc_misc/
├── config/
│   ├── install/
│   │   └── iflc_misc.settings.yml
│   ├── optional/
│   │   ├── views.view.admin_broadcasts_in_soundcloud.yml
│   │   ├── views.view.admin_resource_library.yml
│   │   ├── views.view.article_resources.yml
│   │   ├── views.view.articles_rss_feed.yml
│   │   └── views.view.audio_resources.yml
│   └── schema/
│       └── iflc_misc.schema.yml
├── css/
│   ├── ckeditor.css
│   ├── field_topic.css
│   └── iflc_link_widget.css
├── js/
│   └── sitelinks_search_box.inc
├── src/
│   ├── Form/
│   │   └── ContentConfigForm.php
│   └── Plugin/
│       ├── Block/
│       │   ├── SidebarMenuBlock.php
│       │   └── TopMenuBlock.php
│       ├── Field/
│       │   └── FieldFormatter/
│       │       ├── FriendlyFileFormatter.php
│       │       ├── IflcLinkFormatter.php
│       │       └── PrettyDateRangeFormatter.php
│       └── views/
│           └── argument_validator/
│               └── StringValidation.php
├── templates/
│   └── foundation-lightbox.html.twig
├── iflc_misc.info.yml
├── iflc_misc.install
├── iflc_misc.libraries.yml
├── iflc_misc.module
├── iflc_misc.routing.yml
└── README.md
```

## Support

For issues related to this module, please check:

1. Drupal logs at `/admin/reports/dblog`
2. Browser console for JavaScript errors
3. Network tab for CSS/JS loading issues
4. Module dependencies are properly installed

## License

This module is custom-developed for Insight for Living Canada.
