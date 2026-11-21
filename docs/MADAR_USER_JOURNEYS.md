# MADAR — Detailed User Journeys & State Machines

---

## Journey 1: Bespoke Destination Explorer
1. User lands on `/ar` and sees cinematic hero slider with live metrics and travel mood filters.
2. User clicks "3D Globe" / "استكشف الكوكب ثلاثي الأبعاد" and interacts with the Three.js globe.
3. User clicks on "Santorini" pin; preview card shows coordinates (36.3932° N, 25.4615° E), starting price, and "استكشف الوجهة".
4. User clicks through to `/ar/destinations/santorini` and reviews gallery, highlights, and available packages.
5. User selects a 7-day package `/ar/packages/santorini-sunset-retreat`, picks an upcoming departure date, and proceeds to the booking wizard.

---

## Journey 2: Flight Desk Search & Inquiry
1. User navigates to `/ar/flights`.
2. Selects trip type (Roundtrip), Origin (Sana'a / SAH), Destination (Cairo / CAI), Depart & Return dates, and Cabin class.
3. Clicks "بحث الرحلات" and lands on `/ar/flights/results`.
4. Filters results by airline, direct vs 1-stop, and departure time.
5. Selects preferred flight offer and reviews baggage allowance, cancellation policy, and fare breakdown.
6. Submits traveler information and receives an instant booking voucher and reference code.
