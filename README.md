# Maker Collective — Creative Arts & Maker Community Hub

## Pages

| File | Purpose |
|---|---|
| `index.php` | Home / hero / featured members |
| `gallery.php` | Member gallery — PHP array + CSS Grid masonry + `:target` lightbox |
| `compare.php` | Discipline comparison grid (information design feature) |
| `contact.php` | Commission inquiry form — `$_POST` validation + sanitization |
| `includes/header.php`, `nav.php`, `footer.php` | Shared layout via `include()` |
| `includes/data.php` | `$members` and `$disciplines` arrays |

## PHP back-end

- `include()` for header, nav, footer on every page
- `$members` array rendered with `foreach` on `gallery.php` and `index.php`
- `$_POST` form on `contact.php` with required-field validation, email format check, and `htmlspecialchars()` sanitization on all output
- `$_SESSION` stores the last inquiry after a successful submission

## Secondary features

- **Feature A — Information design:** `compare.php` discipline comparison grid
- **Feature B — CSS-only interaction:** `:target` lightbox on `gallery.php`

## Responsive strategy

- CSS custom properties for color/spacing tokens
- Flexbox for the card grid, CSS Grid for the comparison table and multi-column masonry
- Fluid type/spacing via `clamp()`
- Breakpoints at 600px (tablet — masonry goes 2-column, comparison grid becomes a real table layout) and 1024px (desktop — masonry goes 3-column)
- Tested at 375px, 768px, and 1440px widths

## AI usage disclosure

Claude (Anthropic) was used to scaffold this README and create a skeleton and a plan for this project. All code was reviewed before submission.