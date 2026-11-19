# MADAR — Design Bible

**MADAR — Beyond the Ordinary** · Premium Travel Atelier & Intelligent Travel Platform

This is the single source of truth for the MADAR visual system. Every public page, customer area, authentication screen and admin surface must be composed from the tokens, primitives and rules below. It replaces the earlier navy/teal/brass system.

---

## 1. Brand personality

MADAR is a **travel atelier**, not a booking portal. It coordinates destinations, journeys, stays and the services around travel with quiet expertise.

| Trait | Expression |
| --- | --- |
| Refined, not ostentatious | Warm paper grounds, ink typography, one restrained clay action colour |
| Modern, not technical | Editorial composition, generous negative space, no gadget-like chrome |
| Inspiring, not salesy | Observation and invitation instead of urgency claims |
| Confident, not boastful | Only provable facts; Demo content is labelled, never presented as live |
| Warm and human | Photography with people and place, human microcopy |
| Precise and ordered | A strict grid, a measured type scale, one motion rhythm |

**Signature line** — AR: «العالم، على إيقاعك.» · EN: "See the world differently."

**Hero line** — AR: "هناك أماكن لا تُنسى... ورحلات تبدأ بقصة." · EN: "Some places stay with you. Every journey begins as a story."

---

## 2. Art direction

- Editorial travel magazine meets a design atelier.
- Asymmetric grids, full-bleed photography, large visual anchors, intentional negative space.
- Overlapping frames, offset image crops, vertical labels, numbered sections, subtle route graphics.
- No repeated three-card grid. Each section has its own composition but shares spacing, type and colour rules.
- **MADAR ORBIT** is the signature device: measured orbital arcs, route lines and nodes inspired by maps and flight paths. Used in the wordmark, section dividers, hero choreography and selected transitions — never as decoration on every element.
- No gradients between blue and bright green. No default Laravel-admin look. No icon-only interfaces.

---

## 3. Colour system

| Token | Hex | Role |
| --- | --- | --- |
| Obsidian | `#191D1A` | Headings, body text, dark editorial panels |
| Warm Ivory | `#F3F0E8` | Primary content ground |
| Burnt Clay | `#C96F4A` | Limited primary actions, key accents |
| Deep Forest | `#345448` | Selected sections, secondary actions, trust surfaces |
| Soft Sand | `#D7CBB8` | Dividers, quiet bands, media frames |
| Antique Brass | `#A88B5A` | Fine detail only — rules, eyebrow marks, orbital nodes |
| White | `#FFFFFF` | Raised surfaces, form fields, cards on dark grounds |

Usage rules:

- Ivory is the default page ground. White is reserved for raised surfaces.
- Clay is used for **one primary action per view** and rare emphasis. Never for every button.
- Forest anchors selected sections ("Why MADAR", process, final conversion).
- Soft Sand separates editorial blocks; it is not a card colour.
- Brass is a hairline detail, never a large fill.
- Dark sections use obsidian or forest with ivory text; never a bright gradient.
- Contrast target: ≥ 4.5:1 for body, ≥ 3:1 for large text and UI borders.

Semantic aliases kept for source compatibility: `primary → Obsidian`, `secondary → Deep Forest`, `accent → Antique Brass`, `canvas → Warm Ivory`, `surface → White`, `body → Obsidian`, `muted → #5C655D`.

---

## 4. Typography

| Locale | Headings | Body / UI |
| --- | --- | --- |
| Arabic | **Alexandria** | **IBM Plex Sans Arabic** |
| English | **DM Serif Display** | **Manrope** |

All fonts are served locally from `public/fonts/fonts.css` with safe fallbacks. Direction is declared on `<html lang dir>`; CSS swaps the display/body stacks via `html[lang="en"]`.

### Scale

| Role | Class | Desktop | Purpose |
| --- | --- | --- | --- |
| Display | `.type-display` | clamp(2.75rem, 6vw, 5.25rem) | Hero statement only |
| Editorial | `.type-editorial` | clamp(2rem, 4vw, 3.5rem) | Section lead statements |
| Section | `.type-section` | clamp(1.5rem, 2.6vw, 2.25rem) | Section headings |
| Card | `.type-card` | 1.0625rem – 1.25rem | Card and item titles |
| Body | `.type-body` | 0.9375rem – 1rem | Reading copy |
| Caption | `.type-caption` | 0.8125rem | Supporting text |
| Metadata | `.type-meta` | 0.6875rem | Eyebrows, labels, timestamps |
| Price | `.type-price` | 1.25rem – 1.75rem | Tabular numerals, consistent currency placement |

- Arabic line-height 1.75–1.9 for body, 1.25–1.35 for headings; English body 1.65.
- Numerals, prices and dates use `font-variant-numeric: tabular-nums` and `dir="ltr"` where mixed with RTL text.
- Never put copy in CSS or JavaScript. All strings live in `lang/*/messages.php`.

---

## 5. Layout grid & container

- Unified container: `.container-madar` — `max-width: 1320px`, gutters 16 / 24 / 32px at sm / lg.
- 12-column conceptual grid; content blocks span 4, 5, 7, 8 or 12 columns. Avoid orphan narrow columns.
- Section rhythm: 72px mobile, 112px desktop; internal gaps 16–32px.
- Full-bleed media may escape the container; **text never does**.
- Asymmetry is deliberate: pair a 7-column text block with a 5-column media block, then invert.

---

## 6. Spacing scale

Base 4px: `1=4 · 2=8 · 3=12 · 4=16 · 6=24 · 8=32 · 12=48 · 16=64 · 24=96 · 32=128`.
Use Tailwind spacing utilities mapped to this scale. Do not invent arbitrary pixel gaps except for optical alignment of the orbit device.

## 7. Border radius

- Editorial frames and media: **4px** (`.frame`).
- Controls and buttons: **3px** (`.control`).
- Pills and badges: **999px**.
- No `rounded-2xl`/`rounded-3xl` on new components. Corners should feel cut, not inflated.

## 8. Shadows

- Hairline border `rgba(25,29,26,.12)` is the primary separation.
- `.frame-shadow`: `0 24px 60px -40px rgba(25,29,26,.45)`.
- `.frame-lift`: `0 32px 80px -44px rgba(25,29,26,.62)`.
- No coloured glows, no neon, no heavy drop shadows.

## 9. Buttons

| Variant | Fill | Text | Use |
| --- | --- | --- | --- |
| `.btn-primary` | Burnt Clay | White | The single main action of a view |
| `.btn-forest` | Deep Forest | Ivory | Secondary consideration actions |
| `.btn-outline` | Transparent, Obsidian 1px border | Obsidian | Quiet secondary |
| `.btn-ghost` | Transparent | Forest | Tertiary, inline |
| `.btn-quiet` | Transparent | Muted | Utility, admin, tables |
| `.btn-danger` | Clay-deep `#A95437` | White | Destructive confirmation only |

Height 44px default, 34px `.btn-sm`; padding 0 20px; uppercase tracking on `.btn-primary` only in EN. Feedback: 180ms colour + 1px lift, `active:scale(.99)`, disabled 45% opacity. Arrow uses `.flip-icon` in RTL.

## 10. Form controls

One system for search and forms: `.field`, `.control`, `.control-label`, `.control-help`, `.control-error`.
Height 46px (search 50px), 1px Soft Sand border, White background, 12px horizontal padding, 3px radius. Focus: 1px Forest border + 2px Clay/20% ring. Hover: border Obsidian/30%. Error: clay-deep border and message. Disabled: canvas ground, muted text. Labels above with 12px uppercase metadata in EN and 12px medium in AR. Icon alignment uses logical `start`/`end` inset.

Specialised search panels: packages (destination + duration), flights (route + dates + cabin), stays (destination + dates + guests). Never one crowded form.

## 11. Cards

Cards are editorial modules, not a single repeated template:
- `.editorial-card` — full-bleed image with bottom gradient and ivory text.
- `.journey-feature` — large image + offset text panel + numbered index.
- `.travel-card` — image top, meta, title, price row, hairline dividers.
- `.mood-tile` — image with overlay label, used in an asymmetric mosaic.
- `.testimonial-card` — ivory ground, brass quote mark, no photo grid.
- `.stat-block` — number-led, no card chrome.

Every card has a real link target and a clear action. No card is decorative-only.

## 12. Image treatments

- Hero: real cinematic photography, ≥ 2400px source, `loading=eager`, `fetchpriority=high`, full `srcset`, width/height, aspect-ratio 16:9.
- Featured/section: ≥ 1800px source. Cards ≥ 1200px.
- WebP/AVIF only, locally stored, verified source and licence, manifest in `config/madar_images.php`.
- `object-fit: cover`, declared aspect ratios, no upscaling of small sources, no repeated image without editorial reason.
- Below-fold images `loading=lazy`; skeleton while loading; `onerror` → local fallback SVG with one logged source error.
- Every `<img>` has meaningful `alt` (or `alt=""` when decorative and adjacent text names the subject).

## 13. Iconography

Icons support, never replace, photography. Thin 1.6–1.8px stroke, currentColor, 18–24px. Use only where a visual cue aids scanning (trust points, service tiles, form affordances). MADAR ORBIT is a graphic device, not an icon set.

## 14. Responsive breakpoints

`sm 640 · md 768 · lg 1024 · xl 1280 · 2xl 1536`. Validate at 1440×900, 1366×768, 768×1024, 390×844. No horizontal overflow; no unjustified empty columns; media crops recompose at sm and lg.

## 15. Accessibility

- Skip link, semantic landmarks, one `<h1>`, ordered headings, real buttons/links.
- Visible focus ring (2px Clay, 2px offset) on every interactive element.
- Contrast ≥ 4.5:1 body; labels never rely on colour alone.
- `aria-labelledby` on sections, `aria-current` on active nav, `aria-live` on toasts.
- Full keyboard operation of tabs, accordions, orbit-linked navigation.
- `prefers-reduced-motion` removes transforms, counters, parallax and path drawing.

## 16. Arabic RTL rules

- `dir="rtl"` on `<html>`; logical properties (`start`, `end`, `ms`, `me`, `ps`, `pe`) everywhere.
- Typography: Alexandria headings, IBM Plex Sans Arabic body; 1.8 line-height; no letter-spacing on Arabic.
- Directional arrows and orbit route direction flip via `.flip-icon` / `[dir='rtl'] .orbit-rotatable`.
- Prices, dates, references and phone numbers keep `dir="ltr"` with `tabular-nums`.
- Vertical labels use `writing-mode: vertical-rl` and read naturally in RTL.

## 17. English LTR rules

- `lang="en" dir="ltr"`; DM Serif Display headings, Manrope body.
- Editorial headings use sentence case, not uppercase shouting.
- Eyebrows and metadata may be uppercase with `0.18em` tracking.
- Same container, spacing and motion system as Arabic — no parallel layout.

---

### Enforcement

Any new component must be added here first. Build order: tokens → primitives → sections → pages. Do not edit pages with one-off colours or spacing; extend the system.
