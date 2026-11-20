# MADAR — Beyond the Ordinary
## Visual Quality Assurance & Creative Acceptance Report
### Owner-led redesign to `docs/MADAR_Master_Blueprint_AI.md`

**Project:** MADAR Travel Atelier & Intelligent Travel Platform  
**Evaluation gate:** Section 16 / 13.2 of the master blueprint — local acceptance with documented evidence  
**Status:** PASS for the tested local scope — real Chromium captures, 8/8 viewport checks, 71/71 automated tests  
**Date:** 20 November 2026  
**Scope caveat:** This is a local, evidence-based QA result. It is **not** a production sign-off, a Lighthouse score, or a formal accessibility audit. Open items are listed in §7.

---

## 1. Direction applied

The earlier "Dark Luxury / Light Platinum" art direction was **retired**. It used a navy/cyan/gold palette and a dual-theme toggle that are explicitly outside the owner's approved system. The implemented design is the single, approved MADAR atelier system:

- **Palette (exact):** Obsidian `#191D1A`, Warm Ivory `#F3F0E8`, Burnt Clay `#C96F4A`, Deep Forest `#345448`, Soft Sand `#D7CBB8`, Antique Brass `#A88B5A`, White `#FFFFFF`. No blue/bright-green gradients; no repeated three-card grid.
- **Typography (exact, local files + safe fallbacks):** Arabic headings **Alexandria**, Arabic body **IBM Plex Sans Arabic**, English headings **DM Serif Display**, English body **Manrope**.
- **Signature motif:** MADAR ORBIT — `orbit-mark` and `orbit-rule` components used in the wordmark, section dividers, hero and selected transitions.
- **Signature tagline:** AR «العالم، على إيقاعك.» · EN "See the world differently."
- **Hero line:** AR "هناك أماكن لا تُنسى... ورحلات تبدأ بقصة." · EN "Some places stay with you. Every journey begins as a story."
- **Conversion narrative:** Attention → Interest → Desire → Trust → Action, in that order, across the homepage.

The canonical rules live in `docs/MADAR_DESIGN_BIBLE.md` (colour, type, components) and `docs/MADAR_MOTION_SYSTEM.md` (four timing tiers, reduced-motion override).

---

## 2. Homepage composition — 01 … 15

`resources/views/public/home.blade.php` renders 14 numbered `<section id="…">` blocks plus the global premium footer component (section 15). Order verified in the source and in the browser capture:

| # | Section | DOM id / source |
| --- | --- | --- |
| 01 | Signature Hero | `id="home"` — cinematic slider, preloaded hero image |
| 02 | Curated Destinations | `id="curated-destinations"` |
| 03 | Discover by Mood | `id="discover-mood"` — links to real DB packages via `package_translations.title` keywords |
| 04 | Signature Journeys | `id="signature-journeys"` |
| 05 | Exceptional Stays | `id="exceptional-stays"` |
| 06 | Travel Your Way | `id="travel-your-way"` |
| 07 | Why MADAR | `id="why-madar"` |
| 08 | Journey Process | `id="journey-process"` |
| 09 | Special Offers | `id="special-offers"` — labelled Demo offers, no fake availability |
| 10 | Travel Stories | `id="travel-stories"` |
| 11 | Real Customer Experiences | `id="customer-experiences"` — labelled testimonials, no invented counts |
| 12 | Personalized Trip Request | `id="personalized-request"` |
| 13 | Editorial Journal | `id="editorial-journal"` |
| 14 | Final Conversion | `id="final-conversion"` |
| 15 | Premium Footer | `resources/views/components/site-footer.blade.php` |

---

## 3. Viewports and environment

| Benchmark | Size | Notes |
| --- | --- | --- |
| Desktop Pro | `1440 × 900` | Wide desktop |
| Laptop | `1366 × 768` | Common 14-inch laptop |
| Tablet | `768 × 1024` | Portrait tablet |
| Mobile | `390 × 844` | Portrait phone |

- **Browser:** real Chromium (`puppeteer-core`, `--headless=new`), local server `http://127.0.0.1:8000`.
- **Locales:** `/en` (LTR) and `/ar` (RTL) at every viewport.
- **Build:** Vite 7.3.8 · Tailwind CSS v4 · Alpine.js; `public/build/assets/app-BM3xqwGz.css`, `app-BcuBykyy.js`.
- **PHP / DB:** CLI PHP 8.3.36; MariaDB 10.4.32 (`madar_travel`).

---

## 4. Final browser results

Script: `qa/final_public_check.js` (temp workspace). It scrolls the full page so lazy images settle, then measures overflow, broken images, section count and the hero preload.

```text
PUBLIC_CHECK_TOTAL=8
PUBLIC_CHECK_BAD=0
```

| Locale | Viewport | `docW == innerW` | Images | Broken | `section[id]` | Hero preload |
| --- | --- | --- | --- | --- | --- | --- |
| en | 1440×900 | 1440 = 1440 | 33 | 0 | 14 | yes |
| en | 1366×768 | 1366 = 1366 | 33 | 0 | 14 | yes |
| en | 768×1024 | 768 = 768 | 33 | 0 | 14 | yes |
| en | 390×844 | 390 = 390 | 33 | 0 | 14 | yes |
| ar | 1440×900 | 1440 = 1440 | 33 | 0 | 14 | yes |
| ar | 1366×768 | 1366 = 1366 | 33 | 0 | 14 | yes |
| ar | 768×1024 | 768 = 768 | 33 | 0 | 14 | yes |
| ar | 390×844 | 390 = 390 | 33 | 0 | 14 | yes |

Supplementary HTTP checks: `PUBLIC_SMOKE_TOTAL=30 BAD=0`; authenticated `AUTH_SMOKE_TOTAL=48 BAD_500=0 STATUS_200=48`.

---

## 5. Screenshot evidence

All files are in `docs/qa-screenshots/`. The **authoritative final set** is the `final-*` captures:

- **Homepage, both locales × four viewports (8):**
  `final-home-en-1440x900.png`, `final-home-en-1366x768.png`, `final-home-en-768x1024.png`, `final-home-en-390x844.png`, and the matching `final-home-ar-*.png`.
- **Authenticated surfaces (9):**
  `final-admin-dashboard-1440x900.png`, `final-admin-dashboard-1366x768.png`, `final-admin-dashboard-768x1024.png`, `final-admin-dashboard-390x844.png`, `final-admin-bookings-1440x900.png`, `final-admin-settings-1440x900.png`, `final-customer-dashboard-1440x900.png`, `final-customer-dashboard-390x844.png`, `final-customer-bookings-1440x900.png`.

Earlier `home-*`, `*-auth-*` and page-level captures in the same folder remain as supplementary evidence of catalog, booking, auth, tracking and error views. The obsolete `*-light-*` dual-theme captures and the `*-test.png` scratch capture were removed because they depict a retired design.

Authenticated captures used encrypted Laravel session cookie **values** read from the local Netscape cookie files, not raw session IDs; QA accounts are local-only with credentials kept outside the repository.

---

## 6. Issues discovered and resolved during final review

| # | Area | Issue found | Fix applied | Verification |
| --- | --- | --- | --- | --- |
| 1 | Documentation | Visual report still described Dark Luxury / Light Platinum, cyan/gold gradients and an obsolete test count | Full rewrite against the approved palette, type system and 71/2330 evidence | This document |
| 2 | Authorization | `ScopePermissionsToBranch` validated the session branch **before** setting the Spatie team; role relations cached empty, producing 41×403 on admin smoke | Team id is now set before `BranchScope::currentId()`; regression test added | `EngineeringReviewTest::test_admin_gate_resolves_roles_after_web_middleware_sets_the_team`; auth smoke 48/48 200 |
| 3 | Refunds | Client `requested_by` was accepted, and a payment could be refunded through a different booking | Request field removed; requester derived from `booking.customer.user_id`; payment↔booking binding checked in action and controller | `EngineeringReviewTest::test_refund_requester_is_derived_from_the_booking_and_payment_binding_is_checked`; `RefundTest` 3/3 |
| 4 | Schema | Legacy global unique index on `destinations.slug` survived migration because Laravel reports MySQL unique indexes as `btree` with a separate `unique` flag | Detection changed to the `unique`/`primary` flags; follow-up migration `2026_11_20_000002_drop_global_destination_slug_unique.php` | Live check: `destinations_slug_unique=false`, translation locale/slug index present, 0 orphans |
| 5 | Responsive | 768px horizontal overflow (774px / 772px) from the special-offers grid and a long demo flight coupon code | `sm:grid-cols-2 lg:grid-cols-12` + `min-w-0 truncate` on the code | All eight viewports now `docW == innerW` |
| 6 | Smoke script | Two smoke paths did not exist (`/admin/faq`, `/admin/reviews/create`) | Corrected to `/admin/faqs` and removed the invalid create route | `AUTH_SMOKE_TOTAL=48 STATUS_200=48` |
| 7 | QA harness | First browser check counted unloaded lazy images as broken and used nonexistent selectors (`[data-home-section]`, `[data-hero-image]`) | Scroll-to-settle, `complete && naturalWidth===0`, `section[id]` and preload selectors | `PUBLIC_CHECK_BAD=0` |
| 8 | Auth captures | Browser cookie injection used a raw session id, so pages redirected to login | Cookie values parsed from the Netscape cookie files; per-area capture filter and reload added | All final authenticated screenshots show the real dashboards |

---

## 7. Conformance checklist

| Requirement | Status | Evidence |
| --- | --- | --- |
| Exact palette, no forbidden gradients | PASS | Design Bible §3; global CSS sweep; screenshots |
| Exact fonts with local files and fallbacks | PASS | Design Bible §4; `public/fonts/fonts.css` |
| Exact AR/EN tagline and hero copy | PASS | Design Bible §1; `resources/views/public/home.blade.php`; translations |
| 15-section homepage order | PASS | §2 above; 14 `<section id>` + global footer |
| No repeated three-card grid | PASS | Asymmetric compositions; special-offers grid fix in §6 |
| Motion tiers and reduced-motion | PASS for implemented tiers | `docs/MADAR_MOTION_SYSTEM.md`; verify in browser only visually |
| Four viewports, no overflow, no broken images | PASS | 8/8 checks in §4 |
| Photography manifest and local licensing | PASS for declared assets | `docs/IMAGE_SOURCES.md`; 80 keys / 280 variants / 80 live-verified |
| All UI copy in translation files | PASS | `EN=918 AR=918 MISSING_AR=0 MISSING_EN=0` |
| Honest trust, labelled Demo, no invented reviews/counts | PASS for shipped content | Legal pages, Demo labels, testimonial seeder separation |
| Full WCAG 2.2 AA audit, LCP measurement, E2E flows | NOT RUN | Declared limitation, not claimed as pass |

---

## 8. Limitations

- No Lighthouse/LCP number was measured; performance is inferred only from the successful build and image manifest.
- No automated axe/keyboard-only audit; focus rings and semantics were checked in source and screenshots, not with an assistive-tech matrix.
- Captures are viewport-sized (not full-page stitched) and show one data state per page.
- Live flight, hotel, payment and notification providers have no credentials; Demo data is explicitly labelled and cannot be presented as live availability, price, ticket, voucher or confirmation.
- The screenshot set is local evidence only; production sign-off remains blocked by the items in `docs/PROGRESS.md` §4.

---

## English summary

The redesign was executed against the owner's blueprint and verified with real Chromium. The retired dual-theme/cyan-gold system was replaced by the exact Obsidian/Ivory/Clay/Forest/Sand/Brass palette, the four required font families, the MADAR ORBIT motif and the exact bilingual tagline and hero copy. The homepage follows sections 01–15. Automated checks: 8/8 locale × viewport browser checks with zero overflow and zero broken images, 30/30 public and 48/48 authenticated HTTP smoke checks, 71 tests / 2330 assertions, 239 PHP files linted, 203 routes, 918/918 translation keys and a successful Vite build. Nine real issues found during the final review were fixed and are listed with their verification above. Not run: LCP, axe/keyboard audit, full E2E, live providers, restore drill and true multi-process concurrency.
