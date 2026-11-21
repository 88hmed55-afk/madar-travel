# MADAR — Information Architecture & Entity Model

---

## 1. Domain Entities & Database Schema Relationships

```mermaid
erDiagram
    DESTINATION ||--o{ PACKAGE : hosts
    PACKAGE ||--o{ PACKAGE_DEPARTURE : schedules
    PACKAGE ||--o{ ITINERARY_DAY : includes
    PACKAGE_DEPARTURE ||--o{ BOOKING : reserved_in
    USER ||--o{ BOOKING : creates
    BOOKING ||--o{ BOOKING_TRAVELER : contains
    BOOKING ||--o{ PAYMENT : settles
    HOTEL ||--o{ HOTEL_ROOM : offers
    SERVICE ||--o{ SERVICE_REQUEST : receives
```

---

## 2. Navigation Hierarchy
- **Header Primary Nav**:
  - Home (`/`)
  - Destinations (`/destinations`)
  - Packages (`/packages`)
  - Stays & Hotels (`/hotels`)
  - Flight Desk (`/flights`)
  - Atelier Services (`/services`)
  - Exclusive Offers (`/offers`)
  - Editorial Blog (`/blog`)
  - Concierge & Contact (`/contact`)
- **Utility Nav**:
  - Live Booking Tracker (`/track`)
  - Currency Switcher (`YER / USD / SAR / EUR`)
  - Language Switcher (`العربية / English`)
  - Theme Switcher (`Light / Dark / System`)
  - Client Portal / Sign In / Register
