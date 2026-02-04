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

const mapReview = (row) => ({
  id: row.id,
  authUserId: row.auth_user_id,
  propertyId: row.property_id,
  rating: row.rating,
  comment: row.comment,
  createdAt: row.created_at
});

app.get('/reviews/health', (req, res) => {
  res.json({ status: 'ok', service: 'reviews', time: new Date().toISOString() });
});

app.post('/reviews', requireAuth(), wrapAsync(async (req, res) => {
  const { propertyId, rating, comment } = req.body || {};
  if (!propertyId || !rating) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'propertyId and rating are required',
      status: 400
    });
  }

  if (Number(rating) < 1 || Number(rating) > 5) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'rating must be between 1 and 5',
      status: 400
    });
  }

  const result = await pool.query(
    `INSERT INTO reviews.reviews (auth_user_id, property_id, rating, comment)
     VALUES ($1, $2, $3, $4)
     ON CONFLICT (auth_user_id, property_id)
     DO UPDATE SET rating = EXCLUDED.rating,
                   comment = EXCLUDED.comment,
                   created_at = NOW()
     RETURNING *`,
    [req.user.sub, propertyId, rating, comment || null]
  );

  res.status(201).json({ review: mapReview(result.rows[0]) });
}));

app.get('/reviews', wrapAsync(async (req, res) => {
  const { propertyId } = req.query;
  if (!propertyId) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'propertyId is required',
      status: 400
    });
  }

  const result = await pool.query(
    `SELECT * FROM reviews.reviews WHERE property_id = $1 ORDER BY created_at DESC`,
    [propertyId]
  );

  res.json({ reviews: result.rows.map(mapReview) });
}));

app.get('/reviews/summary', wrapAsync(async (req, res) => {
  const { propertyId } = req.query;
  if (!propertyId) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'propertyId is required',
      status: 400
    });
  }

  const result = await pool.query(
    `SELECT COUNT(*)::int AS count, COALESCE(ROUND(AVG(rating)::numeric, 1), 0) AS average
     FROM reviews.reviews
     WHERE property_id = $1`,
    [propertyId]
  );

  res.json({
    summary: {
      propertyId,
      count: result.rows[0].count,
      average: Number(result.rows[0].average)
    }
  });
}));

app.use(notFoundHandler);
app.use(errorHandler);

const port = Number(process.env.PORT || 4005);
app.listen(port, () => {
  console.log(`Reviews service listening on ${port}`);
});
