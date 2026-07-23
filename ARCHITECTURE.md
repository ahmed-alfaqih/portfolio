# Software Architecture & Security Design

This document details the architectural principles, design patterns, database schemas, and security controls enforced in **Ahmed Mahmoud Ali Al-Faqih's** enterprise portfolio.

## 1. Architectural Overview

The application follows the **Layered Service-Repository Pattern** on top of Laravel 12 MVC:

```
[ Client Browser / Frontend Glassmorphism SPA ]
                       │
                 (HTTP Requests)
                       ▼
       [ SecurityHeaders & Audit Middleware ]
                       │
                       ▼
            [ Form Request Validation ]
                       │
                       ▼
            [ Controller Layer (MVC) ]
                       │
                       ▼
        [ Service Layer (Business Logic) ]
                       │
                       ▼
       [ Eloquent ORM & Relational MySQL ]
```

---

## 2. Security Design Principles

- **UUID Primary Keys**: All core models use 128-bit UUIDs (`HasUuids`) to prevent sequential ID enumeration attacks.
- **SQL Injection Defense**: 100% of database queries utilize Eloquent ORM parameterized PDO bindings.
- **CSRF & XSS Mitigation**: All state-mutating requests enforce CSRF tokens. All Blade view outputs use double curly braces `{{ }}` for automatic HTML entity escaping.
- **Rate Limiting**: API routes are rate-limited via `throttle:60,1` middleware. Contact submission forms enforce anti-spam cooldown intervals.
- **Audit Logging**: Admin actions and state-mutating requests are logged in the `audit_logs` database table capturing User, Action, Entity ID, IP Address, and timestamp.

---

## 3. Database Entity Relationship (ER) Diagram

```
+--------------------+       +--------------------+       +--------------------+
|       USERS        |       |      PROJECTS      |       |   PROJECT_IMAGES   |
+--------------------+       +--------------------+       +--------------------+
| id (UUID) [PK]     |       | id (UUID) [PK]     |<----->| id (UUID) [PK]     |
| email (Unique)     |       | name, slug         |       | project_id (FK)    |
| password (Hashed)  |       | category, overview |       | image_path         |
| is_admin (Bool)    |       | key_features (JSON)|       | sort_order         |
+--------------------+       +--------------------+       +--------------------+
                                       |
                                       v
                             +--------------------+
                             |     BLOG_POSTS     |
                             +--------------------+
                             | id (UUID) [PK]     |
                             | title, slug        |
                             | summary, content   |
                             | tags (JSON)        |
                             +--------------------+
```
