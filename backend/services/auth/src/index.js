const express = require('express');
const bcrypt = require('bcryptjs');
const { pool } = require('./db');
const {
  AppError,
  errorHandler,
  notFoundHandler,
  requestLogger,
  cors,
  wrapAsync
} = require('@pg-life/common');
const jwt = require('jsonwebtoken');

const app = express();
app.use(express.json({ limit: '1mb' }));
app.use(requestLogger);
app.use(cors());

const jwtSecret = process.env.JWT_SECRET || 'dev-secret';
const tokenTtl = process.env.TOKEN_EXPIRES_IN || '2h';
app.locals.jwtSecret = jwtSecret;

const toUserResponse = (row) => ({
  id: row.id,
  email: row.email,
  role: row.role,
  createdAt: row.created_at,
  lastLoginAt: row.last_login_at
});

app.get('/auth/health', (req, res) => {
  res.json({ status: 'ok', service: 'auth', time: new Date().toISOString() });
});

app.post('/auth/register', wrapAsync(async (req, res) => {
  const { email, password, role } = req.body || {};

  if (!email || !password) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'Email and password are required',
      status: 400
    });
  }

  const normalizedRole = role || 'user';
  if (!['user', 'admin'].includes(normalizedRole)) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'Role must be user or admin',
      status: 400
    });
  }

  if (normalizedRole === 'admin' && process.env.ALLOW_ADMIN_SEED !== 'true') {
    throw new AppError({
      code: 'FORBIDDEN',
      message: 'Admin creation disabled',
      status: 403
    });
  }

  const hash = await bcrypt.hash(password, 10);
  const client = await pool.connect();
  try {
    const result = await client.query(
      `INSERT INTO auth.auth_users (email, password_hash, role)
       VALUES ($1, $2, $3)
       RETURNING id, email, role, created_at, last_login_at`,
      [email.toLowerCase(), hash, normalizedRole]
    );

    const user = result.rows[0];
    if (process.env.USERS_SERVICE_URL) {
      try {
        await fetch(`${process.env.USERS_SERVICE_URL}/users/provision`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'x-internal-key': process.env.INTERNAL_API_KEY || ''
          },
          body: JSON.stringify({ authUserId: user.id, email: user.email })
        });
      } catch (err) {
        console.warn('User provisioning failed', err.message);
      }
    }

    res.status(201).json({ user: toUserResponse(user) });
  } catch (err) {
    if (err.code === '23505') {
      throw new AppError({
        code: 'DUPLICATE_EMAIL',
        message: 'Email already registered',
        status: 409
      });
    }
    throw err;
  } finally {
    client.release();
  }
}));

app.post('/auth/login', wrapAsync(async (req, res) => {
  const { email, password } = req.body || {};

  if (!email || !password) {
    throw new AppError({
      code: 'VALIDATION_ERROR',
      message: 'Email and password are required',
      status: 400
    });
  }

  const result = await pool.query(
    `SELECT id, email, password_hash, role, created_at, last_login_at
     FROM auth.auth_users
     WHERE email = $1`,
    [email.toLowerCase()]
  );

  const user = result.rows[0];
  if (!user) {
    throw new AppError({
      code: 'INVALID_CREDENTIALS',
      message: 'Invalid email or password',
      status: 401
    });
  }

  const ok = await bcrypt.compare(password, user.password_hash);
  if (!ok) {
    throw new AppError({
      code: 'INVALID_CREDENTIALS',
      message: 'Invalid email or password',
      status: 401
    });
  }

  await pool.query(
    `UPDATE auth.auth_users SET last_login_at = NOW() WHERE id = $1`,
    [user.id]
  );

  const token = jwt.sign(
    { sub: user.id, role: user.role, email: user.email },
    jwtSecret,
    { expiresIn: tokenTtl }
  );

  res.json({
    accessToken: token,
    tokenType: 'Bearer',
    expiresIn: tokenTtl,
    user: toUserResponse(user)
  });
}));

app.use(notFoundHandler);
app.use(errorHandler);

const port = Number(process.env.PORT || 4001);
app.listen(port, () => {
  console.log(`Auth service listening on ${port}`);
});
