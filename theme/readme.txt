=== Xenon ===

Contributors: gauravtiwari
Requires at least: 7.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.2.1
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html
Tags: portfolio, photography, one-column, two-columns, grid-layout, block-patterns, block-styles, custom-colors, custom-logo, custom-menu, editor-style, featured-images, full-site-editing, full-width-template, style-variations, sticky-post, template-editing, threaded-comments, translation-ready, wide-blocks

A block theme for studio portfolios: photographers, designers, architects, and small studios.

== Description ==

Xenon is the gas inside a camera flash. The theme has the same job: light the work, then get out of the way.

It opens on a dark gallery ground, sets your name as large as the screen allows, hangs your projects as an uneven mosaic the way prints go up on a studio wall, and lists every one in a ruled index. Captions and facts are set in a quiet monospace, corners are square, and the only glow in the theme is the small lit dot beside "Booking from October".

What you get:

* 13 templates. Five can be picked per post or page: a project with a full-screen cover, a project with a sticky details column, a journal entry at a reading measure, a page with no title, and a blank canvas
* 49 patterns in eight groups: openers, work grids and indexes, a project kit for case studies, studio sections, full pages, post layouts, headers, and footers
* A front page that shows your newest projects as a mosaic and an index the moment you activate the theme, with nothing created in your database
* Five designs: Darkroom (the default), White Cube, Cyanotype, Safelight, and Silver. Four headline presets change the headline's width, from condensed to wide, without loading another font
* Section styles for an inverted Flash band, a raised panel, a faint glow, and ruled lines, and block styles for mosaic, staggered, index, and scrolling post grids, flash and mono-until-hover images, spec tables, index lists, and a status line
* Two bundled fonts, Archivo and Fragment Mono, self-hosted and served from your own domain

Xenon registers no post types, no blocks, no shortcodes, and no settings page, and it ships no JavaScript of its own. Everything you build with it keeps working if you switch themes.

== Installation ==

1. In your WordPress admin, go to Appearance then Themes and click Add New.
2. Upload the zip, or search for Xenon, then click Install and Activate.
3. Open Appearance then Editor to set your site title, menu, and design.

== Frequently Asked Questions ==

= How do I add a project? =

Write a post. Put it in a category with the slug `work` (or `projects`, or `portfolio`), tag it with its discipline, such as Architecture or Still life, give it a featured image, and write a one-line excerpt. The excerpt becomes the lead under the title, and the tag and year appear on its card. The front page, archives, and work patterns pick it up on their own.

Until the site has a work category, those grids show every post, so a fresh install is never empty.

= Where does the journal go? =

Set a page as your posts page under Settings then Reading. If you also have a category with the slug `journal`, the posts page lists only that category, so the journal stays a journal and the projects stay in the work grids. Journal posts read best on the Journal entry template.

= Why does my front page look like the theme demo? =

Xenon ships a Front Page template, so the front of your site gets a designed layout as soon as you activate the theme, filled with your own site name and projects. Nothing is created in your database and no settings change.

To change the words, open Appearance then Editor, go to Templates, and edit Front Page. To use a page you built yourself instead, delete that template, and WordPress falls back to your own page. The Xenon: Pages group has a studio home page to start from.

= Can one project use a different layout? =

Yes. In the editor sidebar, open the Template setting. Posts can use Project, full-screen cover, Project, sticky details, or Journal entry. Pages can use Page, no title or Blank canvas.

= Which template goes with the full pages? =

The Xenon: Pages patterns open with their own large heading, so give the page the Page, no title template in the editor sidebar. Otherwise the page title prints above the pattern's heading.

= Is there a starting structure for a case study? =

Yes. Create a new post and open the pattern inserter. The Xenon: Post layouts group holds a case study, a photo story, and a journal entry. The Xenon: Project kit group holds each section on its own.

= Can I change the fonts? =

Yes. Open the Site Editor, go to Styles then Typography, and pick any font from the Font Library or upload your own. The headline presets under Styles only change Archivo's width.

= Does Xenon need a page builder or a block plugin? =

No. Every template, part, and pattern uses core blocks only.

== Changelog ==

= 0.2.1 =
* Printed pages use dark text on white in every design, including code blocks, links, headings and the dark designs. Before, light text could print too pale to read.
* The header and footer no longer print.

= 0.2.0 =
* The phone menu's full-screen sheet has its padding back, so the close button and the links no longer touch the edge of the screen.

= 0.1.0 =
* Initial release: 13 templates, 8 template parts, 49 patterns, five designs, four headline presets, four section styles, and bundled Archivo and Fragment Mono.

== Copyright ==

Xenon WordPress Theme, (C) 2026 Gaurav Tiwari.
Xenon is distributed under the terms of the GNU General Public License v2 or later.

This theme bundles the following third-party resources:

Archivo
Copyright 2020 The Archivo Project Authors
Designer: Omnibus-Type
License: SIL Open Font License, Version 1.1
License URL: https://openfontlicense.org
Source: https://github.com/Omnibus-Type/Archivo
Bundled license text: assets/fonts/archivo-LICENSE.txt

Fragment Mono
Copyright 2022 The Fragment-Mono Project Authors
Designer: Wei Huang
License: SIL Open Font License, Version 1.1
License URL: https://openfontlicense.org
Source: https://github.com/weiweihuanghuang/fragment-mono
Bundled license text: assets/fonts/fragment-mono-LICENSE.txt

Pattern images
Copyright 2026 Gaurav Tiwari
License: GNU General Public License v2 or later
License URL: http://www.gnu.org/licenses/gpl-2.0.html
Source: generated for Xenon. The fourteen photographs in assets/images were made for the theme. The people, places, and objects in them are fictional.
