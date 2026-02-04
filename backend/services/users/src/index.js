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
const internalKey = process.env.INTERNAL_API_KEY || 'dev-internal-key';

const mapProfile = (row) => ({
  id: row.id,
  authUserId: row.auth_user_id,
  email: row.email,
  fullName: row.full_name,
  phone: row.phone,
  university: row.university,
  bio: row.bio,
  createdAt: row.created_at,
  updatedAt: row.updated_at
});

app.get('/users/health', (req, res) => {
  res.json({ status: 'ok', service: 'users', time: new Date().toISOString() });
});

app.post('/users/provision', wrapAsync(async (req, res) => {
  const key = req.headers['x-internal-key'];
  if (key !== internalKey) {
    throw new AppError({
      code: 'FORBIDDEN',
      message: 'Invalid internal key',
      status: 403
    });
  }

  const { authUserId, email } = req.body || {};
  if (!authUserId || !email) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'authUserId and email are required',
      status: 400
    });
  }

  const result = await pool.query(
    `INSERT INTO users.profiles (auth_user_id, email)
     VALUES ($1, $2)
     ON CONFLICT (auth_user_id)
     DO UPDATE SET email = EXCLUDED.email
     RETURNING *`,
    [authUserId, email]
  );

  res.status(201).json({ profile: mapProfile(result.rows[0]) });
}));

app.get('/users/me', requireAuth(), wrapAsync(async (req, res) => {
  const authUserId = req.user.sub;
  const result = await pool.query(
    `SELECT * FROM users.profiles WHERE auth_user_id = $1`,
    [authUserId]
  );

  if (!result.rows.length) {
    throw new AppError({
      code: 'NOT_FOUND',
      message: 'Profile not found',
      status: 404
    });
  }

  res.json({ profile: mapProfile(result.rows[0]) });
}));

app.post('/users/me', requireAuth(), wrapAsync(async (req, res) => {
  const authUserId = req.user.sub;
  const { fullName, phone, university, bio } = req.body || {};

  const result = await pool.query(
    `INSERT INTO users.profiles (auth_user_id, email, full_name, phone, university, bio)
     VALUES ($1, $2, $3, $4, $5, $6)
     ON CONFLICT (auth_user_id)
     DO UPDATE SET full_name = EXCLUDED.full_name,
                   phone = EXCLUDED.phone,
                   university = EXCLUDED.university,
                   bio = EXCLUDED.bio,
                   updated_at = NOW()
     RETURNING *`,
    [authUserId, req.user.email, fullName || null, phone || null, university || null, bio || null]
  );

  res.json({ profile: mapProfile(result.rows[0]) });
}));

app.get('/users', requireAuth({ roles: ['admin'] }), wrapAsync(async (req, res) => {
  const limit = Math.min(Number(req.query.limit || 25), 100);
  const offset = Number(req.query.offset || 0);

  const result = await pool.query(
    `SELECT * FROM users.profiles ORDER BY created_at DESC LIMIT $1 OFFSET $2`,
    [limit, offset]
  );

  res.json({
    profiles: result.rows.map(mapProfile),
    pagination: { limit, offset, count: result.rows.length }
  });
}));

app.use(notFoundHandler);
app.use(errorHandler);

const port = Number(process.env.PORT || 4002);
app.listen(port, () => {
  console.log(`Users service listening on ${port}`);
});
