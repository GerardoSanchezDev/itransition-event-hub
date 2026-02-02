
# EventHub – Laravel Event Management Platform

EventHub is a Laravel 12–based event management system that allows users to create, browse, register for, and manage events.  
The platform supports user roles (admins and regular users), event categorization, event registration with capacity limits, and a clean dashboard-driven UI built with Tailwind CSS.

---

## 🚀 Features

### 👥 Users & Roles
- Authentication via Laravel Breeze
- Two user roles:
  - **Admin**
    - Full access to event categories (create, edit, delete)
  - **Regular user**
    - Can create events
    - Can register for events
    - Cannot manage categories

### 📅 Events
- Create, edit, delete events (only events created by the user)
- Assign multiple categories to events
- Set maximum attendee limits
- Prevent overbooking
- View upcoming events on the dashboard

### 🏷 Categories (Admin only)
- Create, edit, delete categories
- Assign categories to events
- Category-based filtering and searching

### 📝 Event Registration
- Users can register for events
- Tracks registration count
- Prevents registration once max capacity is reached
- Users can view events they are registered for

### 📊 Dashboards
- **Main Dashboard**
  - Paginated event cards
  - Search by title and category
- **My Events**
  - Events created by the authenticated user
- **My Registrations**
  - Events the user has registered for


---

## 🧱 Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Blade + Tailwind CSS
- **Database:** PostgreSQL (via Docker)
- **Authentication:** Laravel Breeze
- **Containerization:** Docker & Docker Compose

---

## 🐳 Docker Setup

This project is fully Dockerized for local development.

### 📦 Requirements
- Docker
- Docker Compose

---

### ▶️ Start the project

```bash
docker compose up -d
````

This will start:

* Laravel application container
* PostgreSQL database container

---

### 📥 Install dependencies (first time only)

```bash
docker compose exec app composer install
docker compose exec app npm run build
```

---

### 🔑 Environment setup

```bash
cp .env.example .env
docker compose exec app php artisan key:generate
```

---

### 🗄 Run migrations & seeders

```bash
docker compose exec app php artisan migrate --seed
```

This will:

* Create all database tables
* Seed an initial **admin user**

---

### 👤 Default Admin User

```text
Email: admin@example.com
Password: password
Role: admin
```

(Change this in production.)

---

## 🔐 Authorization & Security

* Policies are used to restrict category management to admins
* Users can only edit/delete events they created
* Event registration prevents:

  * Duplicate registrations
  * Overbooking beyond `max_attendees`
