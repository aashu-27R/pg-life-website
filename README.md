# PG Life — Curated PG Stays Platform

A modern PG discovery platform with a microservice backend (JWT auth, role-based access, standardized errors) and an editorial‑style frontend. Built to be resume‑ready and scalable while staying demo‑friendly.

## Highlights
- Microservice architecture (Auth, Users, Listings, Bookings, Reviews)
- JWT authentication + role‑based authorization
- Standardized error format across services
- Postgres schemas with indexing for performance
- Dockerized local stack + CI workflow
- Distinct editorial UI with custom layouts and imagery

## Services
- Auth: `http://localhost:4001`
- Users: `http://localhost:4002`
- Listings: `http://localhost:4003`
- Bookings: `http://localhost:4004`
- Reviews: `http://localhost:4005`

## Local Setup
### 1) Backend (Docker)
```bash
cd backend
docker compose up --build -d
```

Health checks:
```bash
curl http://localhost:4001/auth/health
curl http://localhost:4002/users/health
curl http://localhost:4003/listings/health
curl http://localhost:4004/bookings/health
curl http://localhost:4005/reviews/health
```

### 2) Frontend (PHP)
```bash
cd PGLIFE
php -S localhost:8000
```
Open:
```
http://localhost:8000/index.php
```

## Demo Flow (API)
Register admin:
```bash
curl -X POST http://localhost:4001/auth/register \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@demo.com","password":"Pass@123","role":"admin"}'
```

Login:
```bash
curl -X POST http://localhost:4001/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@demo.com","password":"Pass@123"}'
```

Create a listing:
```bash
curl -X POST http://localhost:4003/listings \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <TOKEN>" \
  -d '{"name":"Sunrise PG","address":"12 Lake Rd","city":"Pune","rent":7500,"gender":"any","description":"Near metro"}'
```

Book a stay:
```bash
curl -X POST http://localhost:4004/bookings \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <USER_TOKEN>" \
  -d '{"propertyId":"<LISTING_ID>","moveInDate":"2026-03-01"}'
```

Add a review:
```bash
curl -X POST http://localhost:4005/reviews \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <USER_TOKEN>" \
  -d '{"propertyId":"<LISTING_ID>","rating":5,"comment":"Great stay!"}'
```

## Screenshots
Add your own screenshots here (recommended for resume or GitHub):
- `docs/screenshots/home.png`
- `docs/screenshots/list.png`
- `docs/screenshots/detail.png`

## Notes
- The frontend is wired to the new microservices and no longer relies on the old MySQL schema.
- Admin creation is allowed in dev via `ALLOW_ADMIN_SEED=true` (Docker default). Disable for production.
