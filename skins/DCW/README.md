# DCW skin

The DCW Wiki skin, matching DCW Engage. Forked from WMAU (GPL-3.0-or-later).

1. Copy this folder to `skins/DCW` and add `wfLoadSkin( 'DCW' );` to LocalSettings.php.
2. Preview any page with `?useskin=dcw`. When happy, set `$wgDefaultSkin = 'dcw';`.

On-wiki settings:

- Menus: `MediaWiki:Dcw-config.json` (`header_menu`, `footer_menu`, `hero_menu`). Without it, `MediaWiki:Wmau-config.json` is used.
- Home banner: put a sentence in `MediaWiki:Dcw-hero-text` to turn it on.
- Footer text: `MediaWiki:Dcw-footer-blurb`, else `MediaWiki:Wmau-footer-blurb`.
- Social icons are fixed in `includes/SkinDCW.php`, matching DCW Engage.
- Extra CSS: `MediaWiki:Dcw.css`. Home page columns: see `docs/home.wikitext`.
