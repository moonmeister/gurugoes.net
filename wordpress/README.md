# Local WordPress dev and theme

`theme/guru-goes-block` is a block theme for GuruGoes with no build step.
Design tokens (colors, type scale, spacing, shadows) live in `theme.json`, so
they show up in the Site Editor; templates and parts use core blocks only.

| Piece | Where |
| --- | --- |
| Tokens and block styles | `theme.json` |
| Card section style | `styles/card.json` (Group → Styles → Card) |
| Post card | `patterns/post-card.php` |
| Reading time, copyright year | Block Bindings source in `functions.php` |
| Pill navigation, centred intro | Block styles registered in `functions.php` |
| Menu | A `wp_navigation` post: `scripts/navigation.php` creates it |

## Local dev

```bash
docker compose up -d
./scripts/setup.sh   # installs WP, imports content from cms.gurugoes.net, creates the menu
```

Site: http://localhost:8888 · Admin: /wp-admin (admin / admin) · Reset: `docker compose down -v`
