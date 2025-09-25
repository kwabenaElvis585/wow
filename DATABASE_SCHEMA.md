# Database Design Schema

## 1. Tables and Their Purpose

- **users**: Stores user accounts (id, name, email, password, etc.).
- **user_infos**: Stores additional info for each user (organisation, urls, user_id).
- **logos**: Stores logo file names for each user (file_name, user_id).
- **color_palttes**: Stores color palette options (color_name, code).
- **pages**: Represents website pages (page_name).
- **page_sections**: Represents sections within a page (section, page_id).
- **client_page_sections**: Custom content for each user’s page section (file_image_name, background_color, color, caption, paragraph_text, page_section_id, user_id).
- **recent_changes_logs**: Tracks recent changes to client page sections (file_image_name, background_color, color, caption, paragraph_text, page_section_id, user_id).
- **o_l_d_changes_logs**: Tracks older changes to client page sections (same structure as recent_changes_logs).
- **visitors**: Tracks site visitors (visitor_ip, timestamp, page_visited, user_agent, user_id).

---

## 2. Relationships

- **users** (1) — (M) **user_infos**: Each user has one user_info.
- **users** (1) — (M) **logos**: Each user can have multiple logos.
- **users** (1) — (M) **client_page_sections**: Each user can have multiple customized page sections.
- **users** (1) — (M) **recent_changes_logs**/**o_l_d_changes_logs**: Each user can have multiple change logs.
- **users** (1) — (M) **visitors**: Each user can have multiple visitors.
- **pages** (1) — (M) **page_sections**: Each page has multiple sections.
- **page_sections** (1) — (M) **client_page_sections**: Each section can have multiple client customizations.
- **client_page_sections** (1) — (M) **recent_changes_logs**/**o_l_d_changes_logs**: Each client page section can have multiple change logs.

---

## 3. Entity-Relationship Diagram (ERD)

```
[users]───┬─────────────┬─────────────┬─────────────┬─────────────┬─────────────┐
          │             │             │             │             │             │
          ▼             ▼             ▼             ▼             ▼             ▼
   [user_infos]   [logos]   [client_page_sections]   [recent_changes_logs]   [o_l_d_changes_logs]   [visitors]
                                    ▲         ▲
                                    │         │
                                [page_sections]   [pages]
                                    ▲
                                    │
                                [pages]
```

**Legend:**
- Arrows (───▶) indicate “has many” relationships.
- [users] is central, linking to most other tables.
- [pages] → [page_sections] → [client_page_sections] → [recent_changes_logs]/[o_l_d_changes_logs]
- [color_palttes] is standalone, used for color selection.

---

## 4. Explanation of Key Relationships

- **User Customization:** Users customize sections of pages; each customization is tracked and versioned.
- **Change Logs:** Both recent and old changes are tracked for audit/version history.
- **Visitor Analytics:** Each visitor record is tied to a user (site owner).
- **Logo Management:** Each user can upload multiple logos.
- **Color Palettes:** Used for UI customization, not directly linked but referenced in UI.

---


