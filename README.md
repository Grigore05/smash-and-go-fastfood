# Smash & Go — Fast-Food Ordering & Kitchen Management Platform

Full-stack food ordering and live kitchen management platform built with **Laravel 13**, **Vue 3**, **TypeScript**, **Inertia.js**, and **Tailwind CSS**.

## Core Architecture & Engineering Highlights

- **Server-Side Price Integrity (`OrderService`):** Frontend transmits only product and option IDs. The backend resolves prices from the database, validates required option groups, calculates delivery thresholds, and persists immutable price/option snapshots (`order_items`) inside an atomic `DB::transaction`.
- **HMAC-Signed Payment Webhook Gateway:** Asynchronous payment processing (`/webhooks/payment`) verified via `HMAC-SHA256` (`hash_equals`) with pessimistic row locking (`lockForUpdate`) for idempotent state transitions.
- **Role-Based Access Control (`EnsureUserHasRole`):** Dedicated interfaces and middleware guards for `customer`, `kitchen`, and `admin` roles.
- **Mobile-First Responsive Storefront:** Sticky category navigation, live search, customizable product modals, persistent `localStorage` cart with free-delivery progress bar, and mobile bottom-sheet drawer.
- **Live Kitchen Board:** Auto-polling order queue with one-tap status progression (`pending` -> `paid` -> `preparing` -> `out_for_delivery` -> `delivered`).
- **Automated Testing & CI:** Feature test coverage in **Pest** executed automatically via **GitHub Actions**.

## Local Setup

