# REST API Documentation

Overview of public and administrative REST API endpoints exposed by the backend.

## Base URL

- Development: `http://127.0.0.1:8000/api`
- Production: `https://ahmedalfaqih.dev/api`

---

## Endpoints

### 1. Get All Projects
- **URL**: `/v1/projects`
- **Method**: `GET`
- **Query Params**: `category` (optional, e.g. `Laravel/PHP`, `Security`)
- **Response**:
```json
[
  {
    "id": "9b1deb4d-3b7d-4b1a-9f5b-1a2b3c4d5e6f",
    "name": "Enterprise Multi-Tenant ERP System",
    "slug": "enterprise-multi-tenant-erp",
    "category": "Laravel/PHP",
    "short_description": "Enterprise-grade resource planning system...",
    "key_features": ["Multi-Tenant Architecture", "RBAC Permission Matrix"],
    "technologies": ["Laravel 10", "PHP 8.2", "MySQL"],
    "github_url": "https://github.com/ahmed-alfaqih/laravel-enterprise-erp",
    "live_demo_url": "https://erp-demo.ahmedalfaqih.dev"
  }
]
```

---

### 2. Submit Contact Form Message
- **URL**: `/v1/contact`
- **Method**: `POST`
- **Headers**: `Content-Type: application/json`
- **Request Body**:
```json
{
  "name": "Sarah Jenkins",
  "email": "sarah.j@example.com",
  "subject": "Backend Developer Position",
  "message": "Hi Ahmed, we are interested in discussing a senior developer role."
}
```
- **Response (201 Created)**:
```json
{
  "success": true,
  "message": "Your message has been sent successfully to Ahmed.",
  "contact_id": "9b1deb4d-3b7d-4b1a-9f5b-9a8b7c6d5e4f"
}
```

---

### 3. Global Multi-Model Search
- **URL**: `/v1/search`
- **Method**: `GET`
- **Query Params**: `q` (e.g. `q=Laravel`)
- **Response**:
```json
{
  "projects": [...],
  "blog": [...],
  "skills": [...],
  "certificates": [...],
  "services": [...]
}
```

---

### 4. Admin Authentication Login
- **URL**: `/login`
- **Method**: `POST`
- **Request Body**:
```json
{
  "email": "admin",
  "password": "password123"
}
```
- **Response (200 OK)**:
```json
{
  "success": true,
  "message": "Admin authenticated successfully.",
  "token": "admin-session-token-live",
  "user": {
    "name": "Ahmed Mahmoud Ali Al-Faqih",
    "email": "ahmed.alfaqih.dev@gmail.com",
    "is_admin": true
  }
}
```
