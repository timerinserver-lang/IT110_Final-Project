# IT 110 Final Project — Personal Portfolio with Admin Dashboard

A public personal portfolio paired with a private owner dashboard for managing projects and reviewing visitor messages. Built for **Caraga State University · IT 110 Web Systems and Technologies**.

## Tech Stack

- **Backend:** Laravel 13, PHP 8.5, Laravel Fortify, Laravel Form Requests, Custom Owner Middleware
- **Frontend:** Inertia.js v3, Vue 3 (Composition API), TypeScript, Tailwind CSS v4, FormKit (`@formkit/vue`, `@formkit/themes`)
- **Database:** PostgreSQL 18
- **Local Environment:** Laravel Herd (`http://it110-final-project.test`)

## Features Implemented

- **Public Portfolio (`/`)** — Responsive profile hero, categorized skills section, latest saved projects loaded from PostgreSQL with category filtering, and visitor contact form.
- **Owner Access** — Built-in starter kit authentication with an `is_owner` flag and `owner` middleware (`EnsurePortfolioOwner`). Guests are redirected to `/login`; signed-in non-owners receive `403 Forbidden` on `/admin/*`.
- **Manage Projects (`/admin/projects`)** — Accessible from the starter kit sidebar and rendered in the right-hand panel. **Add Project**, **Edit Project**, and **Delete Project** are all implemented with FormKit and Laravel Form Requests (`StoreProjectRequest`, `UpdateProjectRequest`).
- **Bonus — Contact & Inbox (`/contact` & `/admin/inbox`)** — Public visitors can submit messages saved to PostgreSQL. The portfolio owner can view them in a private inbox with an unread count badge in the sidebar, mark messages as read, and delete them.

## Database Setup (PostgreSQL 18)

1. Make sure PostgreSQL 18 is running locally on `127.0.0.1:5432`.
2. Create the database `it110_portfolio` using **pgAdmin 4** or:
   ```powershell
   & 'C:\Program Files\PostgreSQL\18\bin\psql.exe' -U postgres -c "CREATE DATABASE it110_portfolio;"
   ```
3. Copy `.env.example` to `.env` (if not already present) and set your local PostgreSQL credentials:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=it110_portfolio
   DB_USERNAME=postgres
   DB_PASSWORD=your_local_password
   ```
   > **Security note:** Never commit `.env` or real database credentials to Git.

## Setup & Run Instructions

```powershell
# 1. Install PHP and JavaScript dependencies
composer install
npm install

# 2. Generate application key (first time only)
php artisan key:generate

# 3. Run database migrations and seed demo accounts & starter data
php artisan migrate --seed

# 4. Build frontend assets (or use `composer run dev` for hot reload)
npm run build
```

With Laravel Herd linked, open **`http://it110-final-project.test`** in your browser.

## Demo Accounts (Created by `php artisan db:seed`)

| Role | Email | Password | Access |
| --- | --- | --- | --- |
| **Portfolio Owner** | `owner@portfolio.test` | `password` | Dashboard, Manage Projects, Inbox |
| **Non-Owner Visitor** | `visitor@portfolio.test` | `password` | Dashboard notice only (`403` on `/admin/*`) |

## Browser Checks Summary

| Check | Expected Result | Status |
| --- | --- | --- |
| Add, edit, and delete a project | Each change appears on the public portfolio after a refresh | Add, Edit & Delete verified via feature tests |
| Submit an invalid project | Submitting without a title shows a validation message and saves no record | Verified via `StoreProjectRequest` & `UpdateProjectRequest` |
| Check owner access | Signed-out visitor redirected to `/login`; signed-in non-owner denied (`403`) | Verified via middleware, Form Request & feature test |
| Check responsive layout | Public portfolio and dashboard usable at phone and desktop widths | Responsive Tailwind layouts built |
| Contact & Inbox (Bonus) | Visitors submit messages; owner views, marks as read, and deletes | Verified via feature test |

## Screenshots

- Public Portfolio: *(Add screenshot before submission)*
- Owner Dashboard & Manage Projects: *(Add screenshot before submission)*
- Private Inbox: *(Add screenshot before submission)*

## Hosted URL

- **Live Production App:** https://it110-final-project.vercel.app

## Running Automated Tests & Checks

```powershell
composer test        # Clears config, runs Pint, PHPStan (level 7), and PHPUnit
npm run types:check  # TypeScript check (vue-tsc)
npm run build        # Production Vite build
```
