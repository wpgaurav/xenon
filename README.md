# Xenon

A WordPress block theme for studio portfolios: photographers, designers, architects, and small studios.

Xenon is the gas inside a camera flash. The theme has the same job: light the work, then get out of the way. It opens on a dark gallery ground, sets your name as large as the screen allows, hangs projects as an uneven mosaic, and lists every one in a ruled index. The design lives in `theme.json`, the layout lives in patterns, and the theme ships no JavaScript of its own.

It is Osmium's opposite. Osmium is warm, serif-led, and built for reading. Xenon is dark, condensed, monospaced where it counts, and built for looking.

Status: 0.1.0, in development.

## Requirements

| | |
|---|---|
| Requires at least | WordPress 7.0 |
| Tested up to | WordPress 7.1 |
| Requires PHP | 7.4 |
| License | GPL-2.0-or-later |

## What is in it

- **13 templates.** Index, home (the journal), front page, single project, page, archive, search, and 404, plus five you can pick per post or page: project with a full-screen cover, project with a sticky details column, journal entry, page without a title, and blank canvas.
- **8 template parts.** Default, centered, and stacked-name headers; say-hello, columns, and minimal footers; project meta; comments.
- **49 patterns in eight groups:** Openers, Work, Project kit, Studio, Pages, Post layouts, Headers, and Footers.
- **Five designs.** Darkroom is the default. White Cube is the bright gallery, Cyanotype is Prussian blue for architects, Safelight is black with a darkroom red, and Silver is the warm gray of a silver print. Four headline presets (Condensed, Regular, Wide, Poster) change the headline width.
- **Section and block styles**, so patterns stay core blocks: a Flash band that inverts the palette, Raised, Glow, and Ruled sections; Mosaic, Stagger, Index, and Strip post grids; Flash and Mono-until-hover images; Spec tables; Index lists; a Status line.
- **Two bundled fonts**, Archivo (one variable file, used at three widths) and Fragment Mono.
- **Fourteen photographs** made for the theme.

Xenon registers no post types, no blocks, no shortcodes, and no settings page. Projects are ordinary posts in a `work` category, tagged with their discipline.

## Design tokens

Patterns speak one vocabulary, so every design restyles them.

- Colors: `base`, `base-2`, `contrast`, `contrast-2`, `contrast-3`, `primary`, `primary-tint` (the same slugs as Osmium, so content moves between them)
- Font sizes: `small`, `medium`, `large`, `x-large`, `xx-large`, `xxx-large`, `display`
- Spacing: `20` through `80`
- Font families: `archivo`, `archivo-condensed`, `archivo-wide`, `fragment-mono`. The three Archivo families point at the same file with a fixed `font-stretch`, so choosing one picks a width and loads nothing new.

## Installing from this repository

The theme is the `theme/` directory. The repository root holds the license and this file.

```bash
git clone https://github.com/wpgaurav/xenon.git
ln -s "$(pwd)/xenon/theme" /path/to/wp-content/themes/xenon
```

To build a zip you can upload through the WordPress admin, run the build script from the repository root. It writes `build/xenon-<version>.zip` with a single `xenon` folder inside and checks the layout.

```bash
cd xenon && ./build.sh
```

Or download the latest zip from [Releases](https://github.com/wpgaurav/xenon/releases).

## Accessibility

Every template is checked with axe-core against the WCAG 2.0, 2.1, and 2.2 A and AA rule sets plus best practices, at desktop and phone widths, and has to report zero violations. Text sits at 4.5:1 or better and input borders at 3:1 or better in every design, including inside the inverted Flash band, measured by script.

## Credits

Xenon bundles two typefaces under the SIL Open Font License, version 1.1.

- [Archivo](https://github.com/Omnibus-Type/Archivo), copyright 2020 The Archivo Project Authors. Designed by Omnibus-Type.
- [Fragment Mono](https://github.com/weiweihuanghuang/fragment-mono), copyright 2022 The Fragment-Mono Project Authors. Designed by Wei Huang.

Their license text ships beside the font files in `theme/assets/fonts`. The photographs in `theme/assets/images` were generated for Xenon and are released under the theme's license; the people and places in them are fictional.

## License

Xenon is free software under the GNU General Public License, version 2 or later. See [LICENSE](LICENSE).
