# MADAR — Design Tokens Dictionary
## Comprehensive Token Definitions for CSS, Tailwind, & Theme Engine

This dictionary specifies all core, semantic, and component-level tokens used across MADAR.

---

## 1. Color Tokens

### Primitive Palette
```json
{
  "color": {
    "obsidian": { "value": "#191D1A" },
    "obsidian-deep": { "value": "#121513" },
    "ivory": { "value": "#F3F0E8" },
    "ivory-light": { "value": "#F8F6F0" },
    "clay": { "value": "#C96F4A" },
    "clay-hover": { "value": "#B85F3B" },
    "forest": { "value": "#345448" },
    "forest-deep": { "value": "#243B32" },
    "sand": { "value": "#D7CBB8" },
    "sand-light": { "value": "#EFE8DC" },
    "brass": { "value": "#A88B5A" },
    "brass-bright": { "value": "#C2A36B" },
    "white": { "value": "#FFFFFF" }
  }
}
```

### Semantic Tokens by Theme

| Token Name | Light Mode Value | Dark Mode Value | Function |
| :--- | :--- | :--- | :--- |
| `--canvas` | `#F8F6F0` (Ivory Light) | `#121513` (Obsidian Deep) | Page root background |
| `--surface` | `#FFFFFF` (White) | `#191D1A` (Obsidian) | Cards, panels, modals |
| `--surface-elevated` | `#F1ECE1` (Warm Ivory) | `#222724` (Slate Obsidian) | Dropdowns, tooltips, flyouts |
| `--surface-glass` | `rgba(255, 255, 255, 0.90)` | `rgba(25, 29, 26, 0.88)` | Sticky header, backdrop blur |
| `--text-heading` | `#191D1A` (Obsidian) | `#F3F0E8` (Warm Ivory) | H1-H6 titles, strong labels |
| `--text-body` | `#345448` (Deep Forest) | `#D7CBB8` (Soft Sand) | Body paragraphs, form labels |
| `--text-muted` | `#5C655D` (Muted Sage) | `#9BA39D` (Grey Green) | Captions, secondary timestamps |
| `--border-subtle` | `rgba(215, 203, 184, 0.60)` | `rgba(215, 203, 184, 0.18)` | Inner dividers, table rows |
| `--border-card` | `rgba(215, 203, 184, 0.85)` | `rgba(168, 139, 90, 0.28)` | Card outlines, container borders |
| `--border-accent` | `rgba(168, 139, 90, 0.65)` | `rgba(194, 163, 107, 0.70)` | Active borders, gold highlights |
| `--accent-gold` | `#A88B5A` (Antique Brass) | `#C2A36B` (Radiant Brass) | Icons, pills, badges, stars |
| `--accent-gold-hover`| `#C96F4A` (Burnt Clay) | `#D8B77D` (Luminous Brass) | Interactive link hover states |
| `--accent-action` | `#C96F4A` (Burnt Clay) | `#C96F4A` (Burnt Clay) | Primary submit/booking action |
| `--header-bg` | `rgba(248, 246, 240, 0.92)` | `rgba(18, 21, 19, 0.90)` | Top sticky navigation bar |

---

## 2. Spacing & Radius Tokens

### Spacing Scale
- `space-xs`: `0.25rem` (4px)
- `space-sm`: `0.5rem` (8px)
- `space-md`: `1.0rem` (16px)
- `space-lg`: `1.5rem` (24px)
- `space-xl`: `2.0rem` (32px)
- `space-2xl`: `3.0rem` (48px)
- `space-3xl`: `4.5rem` (72px)
- `space-4xl`: `7.0rem` (112px)

### Border Radius Tokens
MADAR utilizes an architectural, sharp-editorial border radius:
- `--radius-xs`: `3px` (Badges, tags)
- `--radius-sm`: `4px` (Buttons, inputs)
- `--radius-md`: `6px` (Cards, dropdowns)
- `--radius-lg`: `8px` (Large dialogs, hero pods)
- `--radius-full`: `9999px` (Pills, circular icons)

---

## 3. Elevation & Shadow Tokens

- `--shadow-card`: `0 20px 45px -22px rgba(25, 29, 26, 0.20)` (Light) / `0 24px 50px -20px rgba(0, 0, 0, 0.70)` (Dark)
- `--shadow-lift`: `0 32px 70px -35px rgba(25, 29, 26, 0.35)` (Light) / `0 32px 70px -30px rgba(0, 0, 0, 0.85)` (Dark)
- `--shadow-gold`: `0 10px 30px -15px rgba(168, 139, 90, 0.40)`
- `--shadow-inner`: `inset 0 2px 4px 0 rgba(0, 0, 0, 0.06)`

---

## 4. Animation & Motion Tokens

- `--dur-micro`: `180ms` (hover, button focus)
- `--dur-ui`: `280ms` (dropdowns, tabs, toast notifications)
- `--dur-panel`: `420ms` (modals, drawers, accordion expansion)
- `--dur-hero`: `900ms` (cinematic slide crossfades, route drawing)
- `--ease-out`: `cubic-bezier(.22, .61, .36, 1)`
- `--ease-soft`: `cubic-bezier(.16, 1, .3, 1)`
- `--ease-inout`: `cubic-bezier(.65, 0, .35, 1)`
