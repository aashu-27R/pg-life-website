const express = require('express');
const { pool } = require('./db');
const {
  AppError,
  errorHandler,
  notFoundHandler,
  requestLogger,
  cors,
  requireAuth,
  wrapAsync
} = require('@pg-life/common');

const app = express();
app.use(express.json({ limit: '1mb' }));
app.use(requestLogger);
app.use(cors());

app.locals.jwtSecret = process.env.JWT_SECRET || 'dev-secret';

const mapListing = (row) => ({
  id: row.id,
  name: row.name,
  address: row.address,
  city: row.city,
  rent: row.rent,
  gender: row.gender,
  description: row.description,
  createdAt: row.created_at,
  updatedAt: row.updated_at
});

app.get('/listings/health', (req, res) => {
  res.json({ status: 'ok', service: 'listings', time: new Date().toISOString() });
});

app.get('/listings', wrapAsync(async (req, res) => {
  const { city, gender, minRent, maxRent, q } = req.query;
  const limit = Math.min(Number(req.query.limit || 20), 100);
  const offset = Number(req.query.offset || 0);

  const filters = [];
  const values = [];
  let idx = 1;

  if (city) {
    filters.push(`city ILIKE $${idx++}`);
    values.push(`%${city}%`);
  }
  if (gender) {
    filters.push(`gender = $${idx++}`);
    values.push(gender);
  }
  if (minRent) {
    filters.push(`rent >= $${idx++}`);
    values.push(Number(minRent));
  }
  if (maxRent) {
    filters.push(`rent <= $${idx++}`);
    values.push(Number(maxRent));
  }
  if (q) {
    filters.push(`search_vector @@ plainto_tsquery('english', $${idx++})`);
    values.push(q);
  }

  const where = filters.length ? `WHERE ${filters.join(' AND ')}` : '';
  const sql = `SELECT * FROM listings.properties ${where} ORDER BY created_at DESC LIMIT $${idx++} OFFSET $${idx}`;
  values.push(limit, offset);

  const result = await pool.query(sql, values);
  res.json({
    listings: result.rows.map(mapListing),
    pagination: { limit, offset, count: result.rows.length }
  });
}));

app.get('/listings/:id', wrapAsync(async (req, res) => {
  const result = await pool.query(
    `SELECT * FROM listings.properties WHERE id = $1`,
    [req.params.id]
  );

  if (!result.rows.length) {
    throw new AppError({
      code: 'NOT_FOUND',
      message: 'Listing not found',
      status: 404
    });
  }

  res.json({ listing: mapListing(result.rows[0]) });
}));

app.post('/listings', requireAuth({ roles: ['admin'] }), wrapAsync(async (req, res) => {
  const { name, address, city, rent, gender, description } = req.body || {};
  if (!name || !address || !city || !rent || !gender) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'name, address, city, rent, gender are required',
      status: 400
    });
  }

  const result = await pool.query(
    `INSERT INTO listings.properties (name, address, city, rent, gender, description)
     VALUES ($1, $2, $3, $4, $5, $6)
     RETURNING *`,
    [name, address, city, rent, gender, description || null]
  );

  res.status(201).json({ listing: mapListing(result.rows[0]) });
}));

app.patch('/listings/:id', requireAuth({ roles: ['admin'] }), wrapAsync(async (req, res) => {
  const { name, address, city, rent, gender, description } = req.body || {};

  const result = await pool.query(
    `UPDATE listings.properties
     SET name = COALESCE($1, name),
         address = COALESCE($2, address),
         city = COALESCE($3, city),
         rent = COALESCE($4, rent),
         gender = COALESCE($5, gender),
         description = COALESCE($6, description),
         updated_at = NOW()
     WHERE id = $7
     RETURNING *`,
    [name || null, address || null, city || null, rent || null, gender || null, description || null, req.params.id]
  );

  if (!result.rows.length) {
    throw new AppError({
      code: 'NOT_FOUND',
      message: 'Listing not found',
      status: 404
    });
  }

  res.json({ listing: mapListing(result.rows[0]) });
}));

app.delete('/listings/:id', requireAuth({ roles: ['admin'] }), wrapAsync(async (req, res) => {
  const result = await pool.query(
    `DELETE FROM listings.properties WHERE id = $1 RETURNING id`,
    [req.params.id]
  );

  if (!result.rows.length) {
    throw new AppError({
      code: 'NOT_FOUND',
      message: 'Listing not found',
      status: 404
    });
  }

  res.status(204).send();
}));

app.use(notFoundHandler);
app.use(errorHandler);

const port = Number(process.env.PORT || 4003);
app.listen(port, () => {
  console.log(`Listings service listening on ${port}`);
});
