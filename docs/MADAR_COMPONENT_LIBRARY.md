# MADAR — Component Library & States Specification

This document details every reusable UI component in the MADAR Design System, its states, DOM structure, and behavioral rules.

---

## 1. Button System (`btn-*`)

Every button in MADAR adheres to a strict hierarchy:

| Component | Variant | Purpose | Token Classes |
| :--- | :--- | :--- | :--- |
| **Primary Action** | `btn-primary` | The single primary conversion step on screen | `bg-[var(--clay)] text-white hover:bg-[var(--color-clay-deep)] shadow-md` |
| **Secondary Action** | `btn-secondary` | Alternative actions, filters, view details | `bg-[var(--forest)] text-[var(--ivory)] hover:bg-[var(--obsidian)]` |
| **Tech / Gold** | `btn-tech` | VIP actions, 3D Globe triggers, atelier bookings | `bg-gradient-to-r from-[var(--brass)] to-[var(--clay)] text-white font-bold` |
| **Ghost / Outline** | `btn-ghost` | Auxiliary navigation, secondary dismissals | `border border-[var(--border-card)] text-[var(--text-heading)] hover:border-[var(--accent-gold)]` |
| **Quiet / Text** | `btn-quiet` | Inline actions, reset filters, footnotes | `text-[var(--text-muted)] hover:text-[var(--accent-gold)] underline-offset-4` |

### States Required for Buttons:
- `Default`: Base padding (`px-5 py-2.5`), font-bold, radius `4px`.
- `Hover`: Background tint, subtle lift (`-1px`), transition `180ms`.
- `Active`: Slight press scale (`scale-98`), deeper shadow.
- `Focus-Visible`: 2px ring in `var(--accent-gold)` with 2px offset.
- `Disabled`: `opacity-50 cursor-not-allowed pointer-events-none`.
- `Loading`: Spinner SVG replacing leading icon, text remains legible.

---

## 2. Form Controls (`input`, `select`, `textarea`)

Form fields feature high-contrast surfaces, readable typography, and explicit validation styling.

### Input Specifications
- **Height**: 44px (touch friendly)
- **Background**: `var(--surface)` (White in Light, Obsidian in Dark)
- **Border**: `1px solid var(--border-card)`
- **Border Radius**: `var(--radius-sm)` (4px)
- **Placeholder**: `var(--text-muted)` with 60% opacity
- **States**:
  - `Default`: Subtle border, readable body text.
  - `Focus`: Border shifts to `var(--accent-gold)` with `box-shadow: 0 0 0 3px rgba(168,139,90,0.2)`.
  - `Error`: Border shifts to `#E05D52` with error label below input.
  - `Success`: Border shifts to `var(--forest)` with checkmark icon.
  - `Disabled`: Background `var(--surface-elevated)`, opacity 60%.

---

## 3. Cards & Editorial Containers

### 3.1 Destination Card (`x-destination-card`)
- **Overlay Mode**: Full-bleed WebP photography with dark gradient scrim (`linear-gradient(0deg, rgba(25,29,26,0.92) 0%, transparent 60%)`), coordinate badge, season badge, price pill, and destination title.
- **Classic Mode**: Split layout with photo top (55%), typography and itinerary tags bottom (45%).

### 3.2 Package Card (`x-package-card`)
- Features departure date beacon, duration chip (`N Days / N Nights`), accommodation stars, price tag with currency label, and action CTA.

### 3.3 Offer Card (`x-offer-card`)
- Luxury voucher styling: dashed gold border, discount badge, validity dates, promo code copy button.

### 3.4 Service Card (`.service-tile`)
- Features fine gold top hairline indicator, icon container with 15% brass wash, title, description, and "طلب الخدمة" CTA.

---

## 4. Feedback & Overlay Components

### 4.1 Toasts (`x-data="madarToast"`)
- Fixed bottom center on mobile, bottom right on desktop.
- 4-second auto dismiss.
- Gold border for success, clay border for errors.

### 4.2 Modals & Drawers
- Backdrop blur `backdrop-blur-md` with `rgba(0,0,0,0.65)` backdrop.
- Centered modal with entrance scale animation (`scale-95` to `scale-100`).
- Keyboard escape listener and click-outside dismissal.

### 4.3 Interactive 3D Container (`#madar-globe-container`)
- Responsive Three.js WebGL canvas.
- Real-time destination preview card docked on lower corner with live coordinates and direct booking link.
