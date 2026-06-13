=== Easy Taxonomy Images ===
Contributors: wpdevstudio
Tags: Category Image, Category Images, Categories Images, taxonomy image, taxonomy images, taxonomies images, category icon, categories icons, category logo, categories logos, admin, wp-admin, category image plugin, categories images plugin, category featured image, categories featured images, feature image for category, easy taxonomy images
Requires at least: 3.0.1
Tested up to: 6.8
Stable tag: 1.0.2
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Have featured and cover images for tags, categories and custom taxonomies

== Description ==

= Unofficial community update =

This package is an **unofficial update** of the original **Easy Taxonomy Featured and Cover Images** plugin by [wpdevstudio](https://profiles.wordpress.org/wpdevstudio/).

The original plugin appears to be **discontinued** — it has not received updates in WordPress.org for many years and was last tested against WordPress 4.3. This fork keeps the same core functionality so existing sites can continue using taxonomy featured and cover images on modern WordPress versions.

**This is not an official release from wpdevstudio.** It is maintained independently for security and compatibility. If the original author resumes development, prefer their official distribution when available.

= About the plugin =

Easy Taxonomy Images is a lightweight plugin which allows you to have featured and/or cover images for category tags and custom taxonomies.

`Features`

Extremely lightweight

Support cover images & feature images for all category tags & custom taxonomies

Easy to use settings

Security hardening in this unofficial release (input sanitization, output escaping, and Settings API integration)

`How to use - Backend`

Install and activate the plugin

Navigate to Dashboard > Easy Taxonomy Images

Disable taxonomies for which you do not need featured and/or cover images (you can enable cover, featured, both, or neither per taxonomy)

Set default feature image & cover image

Go to any chosen taxonomy edit/add page to add, remove, or update feature and/or cover images as enabled

`How to use - Frontend`

Easy Taxonomy Images provides two template functions:

`taxonomy_featured_image` — place on category/taxonomy templates to display the featured image of the current term

`taxonomy_cover_image` — place on category/taxonomy templates to display the cover image of the current term

To fetch the featured or cover image of a specific term, pass `term_id` as the first argument:

`taxonomy_featured_image(34);` — display featured image for term with id = 34

== Installation ==

1. Upload plugin zip contents to the `wp-content/plugins` directory and activate the plugin

== Screenshots ==

1. Settings — Disable taxonomies in the featured and cover image sections, and configure default images
2. Taxonomy edit page — Add, remove, or update feature and cover images
3. Taxonomy quick edit page
4. Taxonomy add page

== Changelog ==

= 1.0.2 =
* Unofficial community maintenance release for the discontinued original plugin.
* Security: sanitize image URLs on save (http/https only).
* Security: escape output in admin settings, taxonomy screens, and frontend template functions.
* Security: register plugin settings with the WordPress Settings API and sanitize callbacks.
* Security: add client-side URL validation in admin JavaScript.
* Fix: default featured placeholder now reads `default_featured_image` instead of `default_cover_image`.
* Fix: cover image quick-edit reads from the correct list-table column.
* Fix: cover image removal uses the cover placeholder instead of the featured placeholder.

= 1.0.1 =
* Removed deprecated filters. (Original wpdevstudio release.)

= 1.0 =
* Initial version. (Original wpdevstudio release.)

== Upgrade Notice ==

= 1.0.2 =
Unofficial security and compatibility update for the discontinued original plugin. Recommended for all users still running Easy Taxonomy Images.
