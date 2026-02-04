# PG Life Microservices Backend

This folder contains a microservice-style backend for the PG Life project. It includes JWT auth, role-based authorization, standardized error handling, and Postgres schemas with indexing for large datasets.

## Services
- `auth` (port 4001): registration + login, JWT issuance
- `users` (port 4002): profile management
- `listings` (port 4003): property listings
- `bookings` (port 4004): booking requests and status updates
- `reviews` (port 4005): reviews + ratings summary

## Quick Start (Docker)
1. From `backend/`:

```bash
npm install
```

2. Start everything:

```bash
docker compose up --build
```

3. Health checks:

```bash
curl http://localhost:4001/auth/health
curl http://localhost:4002/users/health
curl http://localhost:4003/listings/health
curl http://localhost:4004/bookings/health
curl http://localhost:4005/reviews/health
```

## Example Flow
1. Register an admin user (dev-only):

```bash
curl -X POST http://localhost:4001/auth/register \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@demo.com","password":"Pass@123","role":"admin"}'
```

2. Login to get a token:

```bash
curl -X POST http://localhost:4001/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@demo.com","password":"Pass@123"}'
```

3. Create a listing:

```bash
curl -X POST http://localhost:4003/listings \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <TOKEN>" \
  -d '{"name":"Sunrise PG","address":"12 Lake Rd","city":"Pune","rent":7500,"gender":"any","description":"Near metro"}'
```

4. Search listings:

```bash
curl "http://localhost:4003/listings?city=Pune&q=metro"
```

5. Create a booking (user token):

```bash
curl -X POST http://localhost:4004/bookings \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <USER_TOKEN>" \
  -d '{"propertyId":"<LISTING_ID>","moveInDate":"2026-03-01"}'
```

6. Add a review:

```bash
curl -X POST http://localhost:4005/reviews \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <USER_TOKEN>" \
  -d '{"propertyId":"<LISTING_ID>","rating":5,"comment":"Great stay!"}'
```

## Standardized Error Format
All services return errors as:

```json
{
  "error": {
    "code": "SOME_CODE",
    "message": "Human readable message",
    "details": {},
    "requestId": "uuid"
  }
}
```

## Notes
- Schemas and indexes live in `backend/db/init/` and run automatically on first database startup.
- For production, set `ALLOW_ADMIN_SEED=false` and rotate `JWT_SECRET`.
