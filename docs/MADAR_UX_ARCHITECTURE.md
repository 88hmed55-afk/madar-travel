# MADAR — UX Architecture, User Journeys, & Information Architecture

---

## 1. User Personas & Atelier Profiles

### Persona A: The Connoisseur Traveler (Tariq & Noura)
- **Goal**: Seek a hassle-free, high-end vacation with bespoke itinerary and luxury accommodations.
- **Friction Points**: Cluttered booking forms, hidden surcharges, generic three-star package offers.
- **MADAR Solution**: Editorial showcase, curated inclusions matrix, transparent pricing, direct atelier concierge chat.

### Persona B: The Cultural Explorer (Sarah)
- **Goal**: Deep immersion into historical destinations (Petra, Kyoto, Socotra).
- **Friction Points**: Lack of authentic itinerary details, uncertain departure dates.
- **MADAR Solution**: Day-by-day interactive timeline, verified departure calendar, curated local guide information.

### Persona C: The Corporate & Family Organizer (Ahmad)
- **Goal**: Booking flights, private ground transfers, and hotel suites for a group.
- **Friction Points**: Separate disconnected booking sites, delayed confirmation.
- **MADAR Solution**: Comprehensive travel desk (Flights + Stays + Ground Concierge) under one single tracking code.

---

## 2. Core User Journey: Discover to Confirmation

```
[1. Discover]      -->  [2. Explore]       -->  [3. Customize]     -->  [4. Trust & Review] -->  [5. Confirm]
Cinematic Hero          Interactive 3D          Departure Date          Inclusions Matrix        Voucher & Code
& Curated Moods         Globe & Details         & Guest Selection       & Transparent Price      Live Tracking
```

---

## 3. Information Architecture & Route Matrix

| Route Pattern | View Name | Purpose | Primary Action |
| :--- | :--- | :--- | :--- |
| `/{locale}` | `public.home` | Brand statement, 3D Globe, signature packages | Explore Destinations / Start Journey |
| `/{locale}/destinations` | `public.destinations.index` | Directory of curated world destinations | Filter by Continent / Climate |
| `/{locale}/destinations/{slug}` | `public.destinations.show` | In-depth destination guide & linked packages | View Available Packages / Inquire |
| `/{locale}/packages` | `public.packages.index` | Filterable packages catalog | Compare Durations & Pricing |
| `/{locale}/packages/{slug}` | `public.packages.show` | Detailed itinerary, day-by-day plan | Select Departure & Book |
| `/{locale}/hotels` | `public.hotels.search` | Stays and luxury resorts search | Search by City & Dates |
| `/{locale}/flights` | `public.flights.search` | Flight booking & route search | Search Flights |
| `/{locale}/services` | `public.services.index` | Visas, Chauffeur, VIP Airport Lounges | Request Service |
| `/{locale}/offers` | `public.offers.index` | Limited-time seasonal ateliers | Claim Voucher / Book Offer |
| `/{locale}/blog` | `public.blog.index` | Editorial travel stories & guides | Read Article |
| `/{locale}/contact` | `public.contact.create` | Concierge desk direct contact | Submit Private Inquiry |
| `/{locale}/track` | `public.track.create` | Live booking status tracker | Lookup Booking Reference |
