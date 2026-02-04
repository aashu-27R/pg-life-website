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

const mapBooking = (row) => ({
  id: row.id,
  authUserId: row.auth_user_id,
  propertyId: row.property_id,
  status: row.status,
  moveInDate: row.move_in_date,
  createdAt: row.created_at,
  updatedAt: row.updated_at
});

app.get('/bookings/health', (req, res) => {
  res.json({ status: 'ok', service: 'bookings', time: new Date().toISOString() });
});

app.post('/bookings', requireAuth(), wrapAsync(async (req, res) => {
  const { propertyId, moveInDate } = req.body || {};
  if (!propertyId || !moveInDate) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'propertyId and moveInDate are required',
      status: 400
    });
  }

  const result = await pool.query(
    `INSERT INTO bookings.bookings (auth_user_id, property_id, move_in_date, status)
     VALUES ($1, $2, $3, 'pending')
     RETURNING *`,
    [req.user.sub, propertyId, moveInDate]
  );

  res.status(201).json({ booking: mapBooking(result.rows[0]) });
}));

app.get('/bookings/me', requireAuth(), wrapAsync(async (req, res) => {
  const result = await pool.query(
    `SELECT * FROM bookings.bookings WHERE auth_user_id = $1 ORDER BY created_at DESC`,
    [req.user.sub]
  );

  res.json({ bookings: result.rows.map(mapBooking) });
}));

app.get('/bookings', requireAuth({ roles: ['admin'] }), wrapAsync(async (req, res) => {
  const limit = Math.min(Number(req.query.limit || 25), 100);
  const offset = Number(req.query.offset || 0);

  const result = await pool.query(
    `SELECT * FROM bookings.bookings ORDER BY created_at DESC LIMIT $1 OFFSET $2`,
    [limit, offset]
  );

  res.json({ bookings: result.rows.map(mapBooking) });
}));

app.patch('/bookings/:id/confirm', requireAuth({ roles: ['admin'] }), wrapAsync(async (req, res) => {
  const result = await pool.query(
    `UPDATE bookings.bookings SET status = 'confirmed', updated_at = NOW() WHERE id = $1 RETURNING *`,
    [req.params.id]
  );

  if (!result.rows.length) {
    throw new AppError({
      code: 'NOT_FOUND',
      message: 'Booking not found',
      status: 404
    });
  }

  res.json({ booking: mapBooking(result.rows[0]) });
}));

app.patch('/bookings/:id/cancel', requireAuth(), wrapAsync(async (req, res) => {
  const bookingResult = await pool.query(
    `SELECT * FROM bookings.bookings WHERE id = $1`,
    [req.params.id]
  );

  if (!bookingResult.rows.length) {
    throw new AppError({
      code: 'NOT_FOUND',
      message: 'Booking not found',
      status: 404
    });
  }

  const booking = bookingResult.rows[0];
  if (booking.auth_user_id !== req.user.sub && req.user.role !== 'admin') {
    throw new AppError({
      code: 'FORBIDDEN',
      message: 'Not allowed to cancel this booking',
      status: 403
    });
  }

  const result = await pool.query(
    `UPDATE bookings.bookings SET status = 'cancelled', updated_at = NOW() WHERE id = $1 RETURNING *`,
    [req.params.id]
  );

  res.json({ booking: mapBooking(result.rows[0]) });
}));

app.use(notFoundHandler);
app.use(errorHandler);

const port = Number(process.env.PORT || 4004);
app.listen(port, () => {
  console.log(`Bookings service listening on ${port}`);
});
