# MADAR — Design Bible & Visual System
## Version 2.0 — Creative Vision 2.0: Beyond the Ordinary

**MADAR — Beyond the Ordinary** · Luxury Digital Experience & Intelligent Travel Atelier

This document is the absolute single source of truth for the MADAR brand identity, visual architecture, component design, typography, spacing, themes, motion language, and 3D experience.

---

## 1. Brand Personality & Atelier Philosophy

MADAR is not an automated booking commodity or a generic ticket retailer. MADAR is a **Digital Travel Atelier** — an orchestrator of transformative journeys, world-class accommodations, and bespoke travel concierge services.

| Dimension | Atelier Expression |
| :--- | :--- |
| **Refinement** | Obsidian ink, warm ivory paper canvas, hairline antique brass accents, tailored negative space. |
| **Technology** | Real-time interactive 3D Globe, fluid Bezier travel arcs, ambient lighting, precision status beacons. |
| **Inspiration** | Editorial photo essays, storytelling titles, mood-driven discovery, context-rich narratives. |
| **Confidence** | Provable facts, authentic database metrics, zero synthetic reviews, full transparent pricing. |
| **Human Warmth** | Concierge desk microcopy, personal travel advisors, intuitive forms, empathetic error states. |
| **Discipline** | Strict 12-column asymmetric grid, uniform type scale, deterministic motion choreography. |

### Brand Signatures
- **Arabic Signature**: «العالم، على إيقاعك.»
- **English Signature**: "See the world differently."
- **Atelier Hero Lead**: "هناك أماكن لا تُنسى... ورحلات تبدأ بقصة." / "Some places stay with you. Every journey begins as a story."
- **Supporting Narrative**: "من الوجهة التي تحلم بها إلى أدق تفاصيل إقامتك، نرتب لك الطريق لتتفرغ لما يستحق أن تعيشه."

---

## 2. Color System & Palettes

The MADAR color system is rooted in natural, timeless elements: earth, dark slate, ivory parchment, rich terracotta, and antique brass.

```
+---------------------------------------------------------------------------------------+
|  #191D1A        #F3F0E8        #C96F4A        #345448        #D7CBB8        #A88B5A   |
|  Obsidian      Warm Ivory     Burnt Clay     Deep Forest     Soft Sand     Antique Brass|
+---------------------------------------------------------------------------------------+
```

### Approved Color Palette & Usage Ratios

| Token Name | Hex Code | Primary Role | Usage Ratio | Rules |
| :--- | :--- | :--- | :--- | :--- |
| **Obsidian** | `#191D1A` | Dark ground, display headings, high-contrast surfaces | 40% (Dark) / 15% (Light) | Never pure `#000000`. Used for solid depth. |
| **Warm Ivory** | `#F3F0E8` | Light canvas, text in dark mode, editorial backdrops | 45% (Light) / 30% (Dark) | Warm, breathable background avoiding clinical white glare. |
| **Burnt Clay** | `#C96F4A` | Primary calls to action (CTAs), focus rings, alerts | 5% | Restrained. At most 1 primary CTA per viewport. |
| **Deep Forest** | `#345448` | Trust badges, secondary buttons, subtle glow layers | 15% | Grounding organic green-slate. |
| **Soft Sand** | `#D7CBB8` | Hairlines, borders, secondary cards, muted labels | 10% | Structural dividers and subtle framing. |
| **Antique Brass**| `#A88B5A` | Orbit nodes, 3D pin highlights, icons, active states | 5% | Jewelry-level details, never broad background fills. |
| **White** | `#FFFFFF` | Card surfaces in Light mode, crisp input backgrounds | Contextual | High-contrast readability on ivory canvas. |

---

## 3. Typography Scale & Multilingual Foundry

Typography expresses editorial stature. We pair geometric humanist Arabic typography with high-fashion English serif display and crisp grotesk body text.

### Font Stacks
- **Arabic Display & Headings**: `Alexandria`, ui-sans-serif, system-ui
- **Arabic Interface & Body**: `IBM Plex Sans Arabic`, ui-sans-serif, system-ui
- **English Editorial Headings**: `DM Serif Display`, Georgia, serif
- **English Interface & Body**: `Manrope`, ui-sans-serif, system-ui

### Type Scale Specification

| Level | CSS Class | Size Range | Line Height | Weight | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Display** | `.type-display` | `clamp(2.75rem, 6.5vw, 5.5rem)` | 1.05 | 800 (Extrabold) | -0.03em |
| **Editorial** | `.type-editorial` | `clamp(2.0rem, 4.2vw, 3.75rem)` | 1.15 | 700 (Bold) | -0.02em |
| **Section** | `.type-section` | `clamp(1.6rem, 2.8vw, 2.35rem)` | 1.25 | 700 (Bold) | -0.015em |
| **Card** | `.type-card` | `1.125rem – 1.35rem` | 1.35 | 700 (Bold) | Normal |
| **Body Large** | `.type-body-lg` | `1.0625rem – 1.125rem` | 1.8 (AR) / 1.65 (EN) | 400–500 | Normal |
| **Body Base** | `.type-body` | `0.9375rem – 1.0rem` | 1.75 (AR) / 1.6 (EN) | 400 | Normal |
| **Caption** | `.type-caption` | `0.8125rem – 0.875rem` | 1.5 | 400–500 | Normal |
| **Metadata** | `.type-meta` | `0.6875rem – 0.75rem` | 1.4 | 700 (Bold) | 0.2em (Uppercase) |
| **Price** | `.type-price` | `1.25rem – 2.0rem` | 1.1 | 800 | Tabular Numerals |

---

## 4. The MADAR ORBIT Visual Device

The **MADAR ORBIT** represents trajectories, celestial navigation, and journey arcs. It consists of:
1. **Measured Orbital Arcs**: Ultra-fine SVG paths (`stroke-width: 1.5px`) with dashed or gradient stroke animations.
2. **Waypoints & Nodes**: Small circular beads (`4px` to `8px`) placed at trajectory intersections with subtle pulse beacons.
3. **Flight Path Overlays**: Connecting origin and destination points both in 2D cards and in the 3D Globe interactive visualization.

Rules:
- Never apply Orbit graphics as chaotic wallpaper.
- Apply strictly to: Brand Mark, Section Dividers, Flight Route Trackers, and the 3D Planetary Canvas.

---

## 5. Dual-Theme Engine (Dark Luxury / Light Platinum / System)

MADAR provides a state-of-the-art theme engine supporting:
1. **Dark Luxury (`dark`)**: Obsidian background, warm ivory typography, gold glowing borders, deep celestial depth.
2. **Light Platinum (`light`)**: Warm ivory parchment canvas, white elevated cards, obsidian typography, crisp sand hairlines.
3. **System Default (`system`)**: Automatic synchronization with OS `prefers-color-scheme`.

### Anti-FOUC Implementation
A zero-latency inline script placed inside `<head>` reads `localStorage.getItem('madar-theme')` or system preference and applies `html.dataset.theme = mode` and `html.classList.toggle('dark', isDark)` before the first paint occurs.

---

## 6. Motion Language & 3D Integration

- **Durations**: Micro (180ms), UI (280ms), Panel (420ms), Cinematic (900ms).
- **Easings**: `cubic-bezier(.16, 1, .3, 1)` for fluid editorial reveals.
- **3D Globe**: Three.js WebGL canvas displaying interactive destinations with coordinate markers, flight vectors, and drag-to-orbit physics.
- **Reduced Motion**: Complete compliance with `prefers-reduced-motion: reduce` across CSS, Alpine, and WebGL.
