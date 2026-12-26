# Cadence Project Hub — Sprint, Kanban & Ticket Management (Laravel/Filament)

A collaborative engineering project management, interactive Kanban board, epic timeline, and ticket analytics platform built with **Laravel 12**, **Filament 4**, **Livewire**, **Tailwind CSS v4**, and **SQLite / MySQL**—customized and deployed by **Muhammad Hashim** ([hashim.me.uk](https://hashim.me.uk/)).

![Cadence Project Hub Kanban Board](./screenshots/preview.png)

![Cadence Project Hub Analytics Dashboard](./screenshots/secondary.png)

## Highlights
- **Executive Engineering Dashboard:** Live KPI stat cards, monthly ticket trend charts, tickets-per-project breakdowns, project timelines, and recent activity feeds.
- **Interactive Project Kanban Board:** Drag-and-drop status columns (`Backlog`, `In Progress`, `In Review`, `Done`), priority badges, epic grouping, and member assignments.
- **Epics, Timelines & Contributor Analytics:** Visual project/ticket timelines, epics overview, contributor velocity leaderboard, and CSV/Excel ticket import & export.
- **Role-Based Access Control (Filament Shield):** Granular resource permissions (`super_admin`, `admin`, `member`), client external read-only sharing links, and notifications.

## Local Setup (SQLite Demo)
```bash
cp .env.example .env
# Set DB_CONNECTION=sqlite, DB_DATABASE=database/database.sqlite, CACHE_STORE=file, SESSION_DRIVER=file
touch database/database.sqlite
composer install
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan shield:generate --all --panel=admin --no-interaction
npm install && npm run build
php artisan serve --host=127.0.0.1 --port=4348
```
Default demo login: `admin@cadence.dev` / `password` at `/admin/login`

## License & Attribution
Customized from the MIT-licensed **[SeptiawanAjiP/dewakoding-project-management](https://github.com/SeptiawanAjiP/dewakoding-project-management)** open-source Laravel & Filament project. The original MIT `LICENSE` is preserved in full.
