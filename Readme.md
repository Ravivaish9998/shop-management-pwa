# 🏪 Shop Management PWA (Local ERP System)

A self-hosted **Shop Management System** built with:

- Laravel (REST API backend)
- React + Vite (PWA frontend)
- MySQL (local database)
- TailwindCSS (UI styling)
- Sanctum (authentication)
- Ollama (local AI assistant)
- Power BI (external analytics)

This project is designed for **single-user local business management** (shop/inventory/billing system).

---

## 🎯 Objective

Build a simple, fast, offline-capable shop management system that handles:

- Product inventory
- Customer management
- Invoice/billing system
- Dashboard analytics
- Local AI assistant (Ollama)
- Export (PDF/Excel/Print)
- Power BI reporting support

No cloud dependency. Fully local system.

---

## 🧱 Tech Stack

### Backend
- Laravel (latest stable)
- REST API
- Sanctum Authentication
- MySQL (XAMPP / Laragon)

### Frontend
- React (Vite)
- React Router
- React Query
- Axios
- TailwindCSS
- PWA (vite-plugin-pwa)

### Extras
- Recharts / Chart.js (dashboard)
- DomPDF / Excel export
- Ollama (local AI API)
- Power BI Desktop integration

---

## 🧩 Core Modules

### 1. Authentication
- Register / Login / Logout
- Password reset (local mail log)
- Profile management
- Sanctum SPA auth

### 2. Product Management
- CRUD products
- SKU, price, stock, reorder level
- Search + pagination
- Low stock alerts

### 3. Customer Management
- CRUD customers
- Purchase history
- Searchable list

### 4. Invoice / Billing System
- Cart-based billing
- Auto calculation (tax, discount, total)
- Invoice status (paid/unpaid)
- PDF + print support
- Stock auto-adjustment

### 5. Dashboard
- Revenue analytics
- Top products
- Category breakdown
- Stock overview
- Date filtering

### 6. Export System
- PDF export
- Excel/CSV export
- Print views

### 7. Theme System
- Light / Dark / Accent themes
- Persistent (localStorage)

### 8. Ollama Chatbot
- Floating assistant widget
- Inventory Q&A
- Sales insights
- Local AI context injection

### 9. Power BI Integration
- MySQL schema optimized for BI
- SQL views:
  - vw_monthly_sales
  - vw_product_performance
- External dashboarding via Power BI Desktop

### 10. PWA Features
- Installable app
- Offline shell caching
- Mobile/tablet optimized UI

---

## 🧱 Architecture

---

## 🚀 Development Phases

### Phase 1: Foundation
- Laravel setup
- React setup
- Database schema

### Phase 2: Auth System
- Sanctum setup
- Login/Register UI
- Route protection

### Phase 3: Product Module
- CRUD API
- Product UI

### Phase 4: Customer Module
- CRUD API + UI

### Phase 5: Billing System
- Invoice engine
- Stock logic

### Phase 6: Dashboard
- Analytics APIs
- Charts UI

### Phase 7: Export System
- PDF / Excel / Print

### Phase 8: Theme System
- Light/Dark themes

### Phase 9: PWA Setup
- Offline support
- Installable app

### Phase 10: AI + BI
- Ollama chatbot
- Power BI integration

---

## ⚙️ Local Setup (Step-by-step)

### Backend
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

cd frontend
npm install
npm run dev

git checkout -b phase-2-auth
git commit -m "Auth system implemented"
git push origin phase-2-auth


---

# 🧭 3. NEXT IMMEDIATE STEPS (IMPORTANT)

After Git + README setup, we will proceed like this:

---

## ✅ STEP 1 (YOU DO FIRST)
- Create GitHub repo
- Setup folder structure
- Push initial commit

---

## 🚀 STEP 2 (I WILL GUIDE YOU NEXT)
We will start:

### 🔥 Phase 1 — Backend Foundation
- Laravel setup (clean architecture)
- MySQL schema design
- Sanctum installation
- Base API structure

---

## ⚠️ IMPORTANT RULE FOR NEXT PHASES

From now on:

- We NEVER jump steps
- We NEVER skip modules
- We ALWAYS complete phase → commit → then move next
- Every module will be Git-branch isolated

---

If you want next step now, say:

> **“Start Phase 1 Laravel setup”**

and I’ll guide you step-by-step with exact commands + folder structure + first migrations.