# MADAR — Mermaid ERD sources

## Catalog
```mermaid
erDiagram
 BRANCHES ||--o{ USERS : assigns
 COUNTRIES ||--o{ CITIES : contains
 CITIES ||--o{ DESTINATIONS : contains
 DESTINATIONS ||--o{ TRAVEL_PACKAGES : features
 TRAVEL_PACKAGES ||--o{ PACKAGE_ITINERARY_DAYS : has
 TRAVEL_PACKAGES ||--o{ DEPARTURES : schedules
 DEPARTURES ||--o{ DEPARTURE_PRICES : prices
 DEPARTURES ||--|| DEPARTURE_INVENTORY : tracks
 DEPARTURES ||--o{ SEAT_ALLOCATIONS : allocates
```
## Booking
```mermaid
erDiagram
 CUSTOMERS ||--o{ BOOKING_REQUESTS : submits
 BOOKING_REQUESTS ||--o| BOOKINGS : converts
 BOOKINGS ||--o{ BOOKING_ITEMS : contains
 BOOKINGS ||--o{ BOOKING_TRAVELERS : includes
 BOOKINGS ||--o{ QUOTES : receives
 QUOTES ||--o{ QUOTE_ITEMS : contains
 BOOKINGS ||--o{ PAYMENTS : paid_by
 PAYMENTS ||--o{ PAYMENT_REVIEWS : reviewed
 PAYMENTS ||--o{ REFUNDS : refunded
 BOOKINGS ||--o{ BOOKING_STATUS_HISTORY : records
 BOOKINGS ||--o{ SEAT_ALLOCATIONS : reserves
```
## Suppliers
```mermaid
erDiagram
 SUPPLIERS ||--o{ SUPPLIER_SERVICES : offers
 SUPPLIERS ||--o{ SUPPLIER_REQUESTS : receives
 FLIGHT_SEARCH_REQUESTS ||--o{ FLIGHT_OFFERS : returns
 FLIGHT_OFFERS ||--o{ FLIGHT_SEGMENTS : contains
 FLIGHT_OFFERS ||--o{ FLIGHT_TICKETS : issues
 HOTEL_SEARCH_REQUESTS ||--o{ HOTEL_OFFERS : returns
 SERVICE_TYPES ||--o{ SERVICE_PRODUCTS : defines
 SERVICE_PRODUCTS ||--o{ SERVICE_ORDERS : creates
 SERVICE_ORDERS ||--o{ SERVICE_ORDER_DOCUMENTS : has
```
## CMS and administration
```mermaid
erDiagram
 USERS }o--o{ ROLES : assigned
 ROLES }o--o{ PERMISSIONS : grants
 PAGES ||--o{ PAGE_TRANSLATIONS : translated
 BLOG_POSTS ||--o{ BLOG_POST_TRANSLATIONS : translated
 NOTIFICATION_TEMPLATES ||--o{ NOTIFICATIONS : renders
 USERS ||--o{ ACTIVITY_LOGS : performs
```
