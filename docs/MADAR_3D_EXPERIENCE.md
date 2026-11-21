# MADAR — 3D Immersive Experience Architecture
## Interactive Planetary Globe & Travel Routes Visualizer

### Version: 2.0
### Core Engine: Three.js (WebGL)

---

## 1. Purpose & Atelier Value

The MADAR 3D experience is not decorative fluff. It is an **interactive spatial navigator** allowing travelers to:
1. **Visualize Planetary Destinations**: View real-world destinations on an illuminated celestial globe.
2. **Explore Flight Vectors & Routes**: Observe Bezier curved arcs illustrating flight paths between international hubs.
3. **Inspect Precise Coordinates**: Learn latitude and longitude, local climate, and available packages upon selecting pins.
4. **Direct Conversion**: One-click jump from a 3D pin directly to the destination or package detail page.

---

## 2. Technical Architecture

```
[Three.js Engine]
       │
       ├── SphereGeometry (Globe Body: radius 100, 64 segments)
       ├── Custom Shaders / Canvas Texture (Atmospheric Glow & Dot Landmass)
       ├── Destination Waypoints (Lat/Long to 3D Cartesian coordinates conversion)
       ├── Route Arcs (CubicBezierCurve3 with pulsing pulse animations)
       ├── Raycasting & Pointer Events (Mouse drag rotation, touch rotation, pin hover)
       └── IntersectionObserver (Pauses render loop when out of viewport)
```

### Performance & Mobile Optimization Rules
1. **Lazy Initialization**: Canvas context is only created when the user scrolls near the globe section.
2. **Visibility Throttling**: When the section is off-screen, `requestAnimationFrame` stops completely (0% CPU/GPU usage).
3. **Texture Resolution**: Dynamic dot-grid procedural texture; no multi-megabyte heavy bitmap textures loaded over cellular networks.
4. **Reduced Motion**: If `prefers-reduced-motion: reduce` is active, auto-rotation is halted, and transitions are instantaneous.
5. **Fallback Strategy**: If WebGL is unavailable or fails to initialize, the container renders an editorial high-resolution interactive map with photography pins.

---

## 3. Destination Coordinates Registry

| Destination | Country | Latitude | Longitude | Orbit Hub Category |
| :--- | :--- | :--- | :--- | :--- |
| **Santorini** | Greece | 36.3932° N | 25.4615° E | Mediterranean Atelier |
| **Tokyo** | Japan | 35.6762° N | 139.6503° E | Far East Culture |
| **Zermatt / Alps** | Switzerland | 45.9765° N | 7.7491° E | Alpine Winter Retreat |
| **Petra** | Jordan | 30.3285° N | 35.4444° E | Ancient Heritage |
| **Bali** | Indonesia | 8.4095° S | 115.1889° E | Tropical Wellness |
| **Tromsø** | Norway | 69.6492° N | 18.9553° E | Arctic Northern Lights |
| **Paris** | France | 48.8566° N | 2.3522° E | European Elegance |
| **Socotra** | Yemen | 12.4634° N | 53.8237° E | Untouched Sanctuary |

---

## 4. Mathematical Projection
Coordinates are projected from spherical `(lat, lon)` to 3D Euclidean space `(x, y, z)`:

$$
\phi = (90 - \text{lat}) \cdot \frac{\pi}{180}
$$
$$
\theta = (\text{lon} + 180) \cdot \frac{\pi}{180}
$$
$$
x = -(R \cdot \sin\phi \cdot \cos\theta)
$$
$$
z = R \cdot \sin\phi \cdot \sin\theta
$$
$$
y = R \cdot \cos\phi
$$

Where $R = 100$ is the sphere radius.
Arcs between two points $P_1$ and $P_2$ utilize `CubicBezierCurve3` with an elevation apex proportional to the geodesic distance.
