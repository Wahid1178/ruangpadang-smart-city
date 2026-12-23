# RuangPadang — Smart City WebGIS & Cultural Portal

<p>
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel"/>
  <img src="https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP"/>
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL"/>
  <img src="https://img.shields.io/badge/Leaflet-199900?style=flat-square&logo=leaflet&logoColor=white" alt="Leaflet"/>
  <img src="https://img.shields.io/badge/Status-Active_Refactoring-0E7490?style=flat-square" alt="Status"/>
</p>

A full-stack **Smart City WebGIS and urban portal** for Padang, West Sumatra, built with **Laravel, MySQL, and Leaflet**. RuangPadang combines interactive spatial routing, corridor traffic density visualization, public CCTV context, local tourism and cultural event discovery, and citizen reporting within a single web application.

Developed as part of the **D4 Smart City Information Systems** portfolio at Telkom University, Bandung.

---

## Key Features

### WebGIS & Mobility
- **Interactive Leaflet Mapping:** Switchable street map and satellite basemap views (*Esri World Imagery*) covering key urban landmarks, event venues, and points of interest across Padang.
- **Spatial Routing & Transit Context:** Route navigation from user locations to main event venues (such as Jembatan Siti Nurbaya) and nearby attractions, paired with distance indicators and public transit context (*Trans Padang* corridors and parking access).
- **Traffic Density Visualization:** Color-coded road segment indicators reflecting corridor conditions (*Lancar* / clear, *Padat Merayap* / slow-moving, and *Macet / Hotspot* / congested).
- **Public CCTV Integration:** Designed to surface city monitoring camera points alongside mobility and routing layers.

### Urban Portal & Operations
- **Tourism, Culinary & Cultural Events:** Structured directory for destinations (*Destinasi Wisata*), regional cuisine (*Kuliner Khas*), and cultural events (*Event & Budaya*).
- **Citizen Reporting (*Laporan Warga*):** Dedicated submission workflow allowing residents to report public issues and urban conditions.
- **Event Management & Ticketing:** Booking workflows supporting promo codes, partner management, and e-ticket check-in backed by relational MySQL schemas.

---

## Architecture & Tech Stack

| Layer | Technology | Purpose |
|---|---|---|
| **Backend Framework** | Laravel (PHP) | MVC architecture, routing, validation, authentication, and Eloquent ORM |
| **Database** | MySQL | Relational storage for spatial points, events, reports, bookings, and users |
| **Web Mapping** | Leaflet.js | Interactive map rendering, basemap toggling, route polylines, and POI markers |
| **Basemap Layer** | Esri World Imagery & Street Map | Satellite and road reference layers |
| **Frontend** | Blade, JavaScript, HTML/CSS | Server-rendered views and responsive portal UI |

---

## Local Setup

### Prerequisites
- PHP (8.2+ recommended — match your local `composer.json` constraint)
- Composer
- MySQL / MariaDB
- Node.js & npm *(if using Vite / frontend asset bundling)*

### Installation

1. **Clone the repository**
   ```bash
   git clone [https://github.com/Wahid1178/ruangpadang-smart-city.git](https://github.com/Wahid1178/ruangpadang-smart-city.git)
   cd ruangpadang-smart-city
   ```

2. **Install backend dependencies**
   ```bash
   composer install
   ```

3. **Install frontend dependencies (if `package.json` includes Vite assets)**
   ```bash
   npm install
   ```

4. **Configure environment variables**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Update the MySQL connection settings in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ruangpadangevent_db
   DB_USERNAME=your_db_user
   DB_PASSWORD=your_db_password
   ```

5. **Run database migrations and storage link**
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

6. **Start the local development server**
   ```bash
   php artisan serve
   ```
   If running Vite in parallel during development:
   ```bash
   npm run dev
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## Current Status & Technical Roadmap

This repository is actively maintained and undergoing cleanup to align with production and academic portfolio standards:

- [ ] **Dataset curation:** Removing remaining development test records and replacing placeholder entries with verified Padang POI and event records.
- [ ] **Marker clustering:** Grouping dense point markers in Leaflet to improve map readability and rendering performance at city scale.
- [ ] **UI & navigation audit:** Resolving duplicate header action icons and standardizing map popup layouts across desktop and mobile viewports.
- [ ] **Geospatial validation & documentation:** Documenting routing data sources, traffic layer update assumptions, and adding database schema/ER diagrams.
- [ ] **Spatial database upgrade (planned):** Evaluating PostgreSQL/PostGIS migration for native spatial indexing and server-side proximity queries.

---

## Related Project

Looking for Python/PostGIS spatial risk modeling? See the companion project:
**[Bojongsoang 3D Hydrology & Micro-Waste Digital Twin](https://github.com/Wahid1178/bojongsoang-3d-hydrology-digital-twin)** — modeling 41,578 3D buildings and 1,532 micro-alleys with Copernicus DEM, Overture Maps, FastAPI, and PostGIS.

---

## Author

**M Hidayat Nur Wahid**  
D4 Smart City Information Systems — Telkom University, Bandung  

- **GitHub:** [github.com/Wahid1178](https://github.com/Wahid1178)
- **Portfolio:** [m-hidayat-nur-wahid-pv4h.vercel.app](https://m-hidayat-nur-wahid-pv4h.vercel.app/)
- **LinkedIn:** [linkedin.com/in/m-hidayat-nur-wahid-570248181](https://www.linkedin.com/in/m-hidayat-nur-wahid-570248181)
- **Email:** mhidayatnw123@gmail.com
