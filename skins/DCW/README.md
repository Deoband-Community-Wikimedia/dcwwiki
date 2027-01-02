# DCW skin

The DCW Wiki skin, matching DCW Engage. Forked from WMAU (GPL-3.0-or-later).

1. Copy this folder to `skins/DCW` and add `wfLoadSkin( 'DCW' );` to LocalSettings.php.
2. Preview any page with `?useskin=dcw`. When happy, set `$wgDefaultSkin = 'dcw';`.

On-wiki settings:

- Menus: `MediaWiki:Dcw-config.json` (`header_menu`, `footer_menu`, `hero_menu`). Any menu it leaves out uses the built-in default.
- Home banner: put a sentence in `MediaWiki:Dcw-hero-text` to turn it on.
- Footer text: `MediaWiki:Dcw-footer-blurb`.
- Social icons are fixed in `includes/SkinDCW.php`, matching DCW Engage.
- Installed app (PWA): name, colours and icons are in `resources/pwa/`.
- Extra CSS: `MediaWiki:Dcw.css`. Home page columns: see `docs/home.wikitext`.
