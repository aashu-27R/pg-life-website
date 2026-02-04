const jwt = require('jsonwebtoken');
const { AppError } = require('./errors');

const decodeToken = (token, secret) => {
  try {
    return jwt.verify(token, secret);
  } catch (err) {
    throw new AppError({
      code: 'UNAUTHORIZED',
      message: 'Invalid or expired token',
      status: 401
    });
  }
};

const requireAuth = (options = {}) => {
  const roles = options.roles || [];
  return (req, res, next) => {
    const header = req.headers.authorization || '';
    const [type, token] = header.split(' ');

    if (type !== 'Bearer' || !token) {
      return next(new AppError({
        code: 'UNAUTHORIZED',
        message: 'Missing bearer token',
        status: 401
      }));
    }

    try {
      const payload = decodeToken(token, req.app.locals.jwtSecret);
      if (roles.length && !roles.includes(payload.role)) {
        return next(new AppError({
          code: 'FORBIDDEN',
          message: 'Insufficient permissions',
          status: 403
        }));
      }

      req.user = payload;
      return next();
    } catch (err) {
      return next(err);
    }
  };
};

module.exports = {
  requireAuth,
  decodeToken
};
