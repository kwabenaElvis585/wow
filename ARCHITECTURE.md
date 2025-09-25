# System Architecture Overview

The system is a Laravel-based CMS with a modular, layered architecture. Here’s an overview of its main components and architecture:

## 1. Presentation Layer (Frontend)
- **Blade Views:** Located in `resources/views/templates/site/`, these handle the UI for dashboards, login, registration, analytics, version history.
- **Bootstrap & JS:** Used for responsive design, modals, accordions, and DataTables for enhanced tables and charts (Chart.js).

## 2. Application Layer (Controllers)
- **Controllers:** In `app/Http/Controllers/`, they handle user requests, business logic, and data passing to views.
  - `Pages.php`: Handles authentication, dashboard, client/visitor logic, version history, logo upload, etc.
  - `VisitorsControllers.php`: Handles visitor tracking, analytics, and CSV export.
  - `CustomizePages.php`: Manages page section customization and change logs.

## 3. Domain Layer (Models)
- **Eloquent Models:** In `app/Models/`, representing tables like `User`, `UserInfo`, `ClientPageSections`, `Logo`, `RecentChangesLog`, `OLDChangesLog`, etc.
- **Business Logic:** Encapsulated in models for data validation, relationships, and custom queries.

## 4. Data Layer (Database)
- **Migrations:** In `database/migrations/`, define schema for users, visitors, page sections, logs, etc.
- **Eloquent ORM:** Used for querying and manipulating data.

## 5. Routing & Middleware
- **Routes:** Defined in `routes/web.php`, grouped by authentication middleware for user/visitor access control.
- **Middleware:** Ensures only authenticated users access certain routes with sanctum.

## 6. Features & Integrations
- **Visitor Analytics:** Tracks and displays visitor data per user, with daily/weekly/monthly breakdowns and charts.
- **Version History:** Uses accordions to show old/recent changes for each page section.
- **Logo Management:** Allows users to upload and preview logos, shown in the navbar for both users and visitors.
- **Customization:** Users can customize page sections, colors, and content.

## 7. Security
- **Authentication:** Laravel’s built-in auth for login, registration, and session management.
- **CSRF Protection:** Enabled in forms.
- **File Upload Validation:** For logo and image uploads.

---

**Architecture Style:**
- Follows MVC (Model-View-Controller) pattern.
- Separation of concerns: UI, business logic, and data access are decoupled.
- Extensible and maintainable, supporting new features and integrations.

---


