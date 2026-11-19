# MADAR Motion Language

The single motion specification for MADAR — Beyond the Ordinary. Implemented in `resources/css/app.css` and `resources/js/app.js`; no heavy animation library is used.

## 1. Motion principles

1. **Meaningful** — movement explains hierarchy, sequence or state. Never decoration for its own sake.
2. **Quiet** — short distances, soft curves, no bounce, no overshoot.
3. **Synchronised** — elements in one section share a timeline with a deliberate stagger.
4. **Non-blocking** — content is readable and clickable from the first frame; animation never traps input.
5. **Honest** — reduced-motion users receive the final state immediately.

## 2. Duration scale

| Class | Range | Tokens |
| --- | --- | --- |
| Micro interaction | 150–220ms | `--dur-micro: 180ms` |
| Interface transition | 220–350ms | `--dur-ui: 280ms` |
| Panel / overlay | 350–500ms | `--dur-panel: 420ms` |
| Hero entrance | 700–1100ms | `--dur-hero: 900ms` |

## 3. Easing curves

- `--ease-out: cubic-bezier(.22,.61,.36,1)` — entrances, hover release.
- `--ease-soft: cubic-bezier(.16,1,.3,1)` — image reveals, panel entry.
- `--ease-inout: cubic-bezier(.65,0,.35,1)` — orbit path drawing, view switches.
- No elastic, no `bounce`, no spring overshoot.

## 4. Stagger rules

- Group children use `--stagger-index` and `calc(var(--stagger-index) * 70ms)`.
- Maximum stagger delay 350ms; reset per section so late sections never feel slow.
- Reveal once (`IntersectionObserver`, `unobserve` after entry).
- Related elements (image, eyebrow, title, copy, action) share one parent timeline, not independent timers.

## 5. Scroll reveal

- Default: `opacity 0 → 1`, `translateY(18px) → 0`, 280ms `--ease-out`.
- Images additionally reveal with a soft clip from the bottom using `--ease-soft`, 420ms.
- Sections are observed with `rootMargin: 0px 0px -8% 0px`, threshold 0.12.
- Cards in a grid stagger by DOM index. No per-element random delay.
- Content is never hidden from assistive technology; `.reveal` is visual only.

## 6. Page entry

1. Hero image is in the HTML, eager, with `srcset` and no flicker.
2. At DOM ready, `<html>` receives `.is-ready`.
3. Hero scene reveals with a quiet clip/opacity layer (900ms).
4. Wordmark → eyebrow → headline → supporting copy → actions → Orbit stroke.
5. Each step starts 90–120ms after the previous; total entrance stays under 1.1s.
6. Header starts in place; no slide-in that delays navigation.

## 7. Navigation transitions

- Dropdowns, language/currency menus and search tabs: 180ms opacity + 6px translate.
- Active nav indicator uses a 2px brass rule that scales horizontally (220ms).
- Route navigation uses normal HTTP; no fake SPA transition that could block clicks.

## 8. Hover behaviour

- Media: `scale(1.035)` maximum, 500ms `--ease-soft`; never more.
- Colour: one 180ms transition to the semantic hover colour.
- Affordance: a brass rule or arrow appears; no layout shift.
- Buttons: 1px lift + shadow, 180ms; `active` scales to `.99`.
- Cards do not translate more than 3px.

## 9. Loading behaviour

- Skeleton blocks behind below-fold images; removed on `load`.
- Forms disable the submit button and show a text state (`.btn` with `aria-busy`); no spinning overlay covering the page.
- Search tabs swap panels with a 180ms fade; previous panel is hidden with `x-cloak`, never stacked.
- Toasts: 200ms opacity, auto-dismiss, `aria-live="polite"`, pointer-events only on the toast itself.

## 10. MADAR ORBIT choreography

- Orbit is drawn with `stroke-dasharray` / `stroke-dashoffset` from full length to 0 over 900ms `--ease-inout`.
- Nodes fade in after the path, 120ms apart.
- Hero orbit begins only after the buttons have appeared.
- Section dividers use a static orbit fragment — no repeated animation.
- `[dir='rtl']` mirrors the directional arc/arrow via `.orbit-rotatable`; concentric rings stay symmetric.

## 11. Reduced motion

Under `prefers-reduced-motion: reduce`:

- All animation/transition durations become `0.01ms` and iteration count 1.
- `.reveal`, `.orbit-path`, hero layers render in final state with no transform or clip.
- Counters render final value directly; parallax and float are disabled.
- Smooth scrolling is disabled.
- No element depends on animation completion to become visible or clickable.

## 12. Implementation map

| File | Responsibility |
| --- | --- |
| `resources/css/app.css` | Tokens, keyframes, reveal/clip/orbit classes, reduced-motion block |
| `resources/js/app.js` | `IntersectionObserver`, hero sequence, counters, parallax, tab state, image fallback |
| `resources/views/components/orbit-mark.blade.php` | Reusable orbit SVG with optional animated class |
| `resources/views/public/home.blade.php` | Section timelines and stagger indices |

## 13. Verification

- Console has no errors; no blocked clicks during entrance.
- At 390×844 and 1440×900 the reveal distances are identical in proportion.
- With reduced motion emulated, all content is present and static.
- Screenshots of hero start/end state are recorded in `docs/MADAR_VISUAL_QA_REPORT.md`.
