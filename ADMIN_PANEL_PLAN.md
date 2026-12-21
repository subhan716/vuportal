# CCI • VU Sialkot — Enterprise University Admin Panel Specification

## 1. Executive Overview
This document defines the complete, production-grade architecture for the **CCI • VU Sialkot Admin Panel (`/admin`)** in **Laravel 13 + Tailwind CSS + MySQL**. Every visual element, academic record, media asset, SEO tag, and student inquiry on the public university portal will be 100% database-driven and controllable from `/admin`.

---

## 2. Role-Based Access Control (RBAC) & Security
Instead of a single boolean flag, the enterprise panel uses a **Role & Permission** model:
1. **`super_admin`**: Full system access (Users, Roles, Site Settings, SEO, Audit Logs, all CRUDs).
2. **`content_manager`**: Manages Sliders, Important Dates, Events & Photo Galleries, Success Stories, Achievers, Courses, and Faculty.
3. **`inquiry_officer`**: Manages Contact Inquiries (read, reply/status update, export CSV) and views Dashboard KPIs.

### Security Controls
- **Authentication**: Dedicated `/admin/login` & `/admin/logout` with session regeneration (`$request->session()->regenerate()`).
- **Rate Limiting**: `throttle:5,1` on `/admin/login` to prevent brute-force attacks.
- **Middleware**: `auth` + `EnsureUserHasAdminAccess` + per-controller role checks.
- **Validation**: Dedicated `FormRequest` classes (`app/Http/Requests/Admin/*`) for every create/update endpoint.
- **File Upload Hardening**: Strict MIME validation (`jpg,jpeg,png,webp,pdf`), max file size limits (`5MB` images, `10MB` PDFs), randomized filenames stored in `storage/app/public/uploads/{module}/` via `php artisan storage:link`.
- **Audit Trail (`activity_logs`)**: Every create, update, delete, and login action records `user_id`, `action`, `model_type`, `model_id`, `ip_address`, and `created_at`.

---

## 3. Complete Database Schema (MySQL `vu_portal`)

### 3.1 Existing Core Tables (Already Migrated & Seeded)
- **`sliders`**: `id`, `title`, `alt_text`, `image_path`, `tooltip_path`, `sort_order`, `is_active`, `timestamps`
- **`important_dates`**: `id`, `date_label`, `title`, `url`, `is_external`, `sort_order`, `is_active`, `timestamps`
- **`events`**: `id`, `title`, `subtitle`, `slug` (unique), `thumbnail_path`, `description` (`longText`), `legacy_path`, `sort_order`, `is_active`, `timestamps`
- **`event_photos`**: `id`, `event_id` (FK cascade), `image_path`, `sort_order`, `timestamps`
- **`success_stories`**: `id`, `name`, `slug` (unique), `image_path`, `target_url`, `content` (`longText`), `sort_order`, `is_active`, `timestamps`
- **`contact_inquiries`**: `id`, `name`, `phone`, `email`, `inquiry`, `status` (`new` | `in_progress` | `resolved`), `admin_notes`, `timestamps`

### 3.2 New Enterprise Tables (To Migrate)
1. **`users` (alter)**: Add `role` (`enum('super_admin','content_manager','inquiry_officer')`), `is_active` (`boolean`), `last_login_at` (`timestamp nullable`).
2. **`courses`**: `id`, `title`, `slug` (unique), `image_path`, `overview` (`text`), `duration` (`string nullable`), `sort_order`, `is_active`, `timestamps`
3. **`course_modules`**: `id`, `course_id` (FK cascade), `title`, `topics` (`json`), `sort_order`, `timestamps`
4. **`achievers`**: `id`, `type` (`enum('gold_medalist','position_holder')`), `name`, `convocation_group`, `degree`, `cgpa`, `position_title`, `image_path`, `sort_order`, `is_active`, `timestamps`
5. **`faculty_members`**: `id`, `name`, `designation`, `qualification`, `department`, `email`, `campus` (`Railway Road` | `Shahabpura` | `Both`), `photo_path`, `sort_order`, `is_active`, `timestamps`
6. **`site_settings`**: `id`, `key` (unique), `group` (`general` | `about` | `contact` | `seo`), `value` (`longText`), `type` (`text` | `textarea` | `image` | `pdf`), `timestamps`
7. **`activity_logs`**: `id`, `user_id` (FK nullable), `action`, `subject_type`, `subject_id`, `description`, `ip_address`, `created_at`

---

## 4. Admin Panel Modules & Route Map (`/admin`)

| Module | Routes | Key Features |
| :--- | :--- | :--- |
| **Dashboard** | `GET /admin` | KPI cards (Events, Photos, Stories, Pending Inquiries), Recent Inquiries table, Recent Activity Log |
| **Hero Sliders** | `resource /admin/sliders` | Upload slide + tooltip, reorder `sort_order`, toggle `is_active` |
| **Important Dates** | `resource /admin/important-dates` | Manage ticker notices, optional external URLs, toggle visibility |
| **Events & Galleries** | `resource /admin/events` + `POST /admin/events/{event}/photos` + `DELETE /admin/events/photos/{photo}` | Full event CRUD + multi-file drag/select photo upload & instant delete |
| **Success Stories** | `resource /admin/success-stories` | Manage student spotlight cards + full story articles & portrait photos |
| **Achievers** | `resource /admin/achievers` | Filter by Gold Medalists / Position Holders, manage convocation groups & CGPAs |
| **CCI Courses** | `resource /admin/courses` | Manage course overview, thumbnail, and dynamic curriculum modules |
| **Faculty** | `resource /admin/faculty` | Manage faculty directory, campus assignment, qualifications, emails |
| **Inquiries Inbox** | `GET /admin/inquiries`, `PATCH /admin/inquiries/{id}`, `DELETE` | Status workflow (`new` → `in_progress` → `resolved`), internal notes, CSV export |
| **Site Settings** | `GET /admin/settings`, `POST /admin/settings` | Edit Welcome Message, CEO Message + Photo, Affiliations, Harassment Policy PDF, Campus Phones/Emails |
| **Users & Logs** | `resource /admin/users`, `GET /admin/activity-logs` | Super Admin user management + audit trail viewer |

---

## 5. Enterprise Folder Structure

### 5.1 Public Frontend Controllers (Single-Responsibility — 1 Controller per Page/Domain)
```text
app/Http/Controllers/
├── HomeController.php                      # /
├── ContactController.php                   # /contact (GET, POST)
├── SearchController.php                    # /search
├── ProgramController.php                   # /programs/{slug}
├── SuccessStoryController.php              # /success-stories/{slug}
├── CampusLife/
│   ├── TourController.php                  # /campus-life/tours/{campus}
│   ├── FacultyController.php               # /campus-life/faculty
│   ├── FacilityController.php              # /campus-life/facilities
│   ├── GoldMedalistController.php          # /campus-life/gold-medalists
│   ├── PositionHolderController.php        # /campus-life/position-holders
│   └── EventController.php                 # /campus-life/gallery & /campus-life/events/{slug}
└── About/
    ├── WelcomeController.php               # /about/welcome
    ├── CeoMessageController.php            # /about/ceo-message
    ├── AffiliationController.php           # /about/affiliations
    └── HarassmentPolicyController.php      # /about/harassment-policy
```

### 5.2 Admin Panel Controllers (`/admin`)
```text
app/
├── Http/
│   ├── Controllers/Admin/
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── SliderController.php
│   │   ├── ImportantDateController.php
│   │   ├── EventController.php
│   │   ├── SuccessStoryController.php
│   │   ├── AchieverController.php
│   │   ├── CourseController.php
│   │   ├── FacultyController.php
│   │   ├── InquiryController.php
│   │   ├── SettingController.php
│   │   └── UserController.php
│   ├── Middleware/EnsureUserIsAdmin.php
│   └── Requests/Admin/              # FormRequest validation per module
├── Models/
│   ├── Course.php, CourseModule.php
│   ├── Achiever.php, FacultyMember.php
│   ├── SiteSetting.php, ActivityLog.php
└── Services/
    └── ActivityLogger.php           # Centralized audit logging helper
resources/views/admin/
├── layouts/app.blade.php            # Fixed dark-navy sidebar + topbar + flash alerts
├── auth/login.blade.php
├── dashboard.blade.php
└── [module]/index.blade.php, create.blade.php, edit.blade.php
```

---

## 6. Execution Phases
- **Phase 1**: Admin Auth, `users` role migration, `EnsureUserIsAdmin` middleware, `ActivityLogger`, Admin Layout Shell, and Dashboard.
- **Phase 2**: Core Homepage & Media CRUD (`Sliders`, `Important Dates`, `Events` + multi-photo gallery manager, `Success Stories`).
- **Phase 3**: Academic & Achievers Migration (`courses` + `course_modules`, `achievers`, `faculty_members` migrations/seeders + Admin CRUDs + updating public controllers to read from MySQL).
- **Phase 4**: Inquiries Inbox (status workflow + CSV export), Site Settings (About pages + Harassment PDF + Campus info), and User/Audit Log management.
