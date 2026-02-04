class AppError extends Error {
  constructor({ code, message, status = 500, details = null }) {
    super(message);
    this.code = code;
    this.status = status;
    this.details = details;
  }
}

const wrapAsync = (handler) => (req, res, next) => {
  Promise.resolve(handler(req, res, next)).catch(next);
};

const errorHandler = (err, req, res, next) => {
  const status = err.status || 500;
  const code = err.code || 'INTERNAL_ERROR';
  const message = err.message || 'Unexpected error';
  const details = err.details || null;

  const payload = {
    error: {
      code,
      message,
      details,
      requestId: req.requestId || null
    }
  };

  if (status >= 500) {
    console.error('Error:', {
      requestId: req.requestId,
      code,
      message,
      details,
      stack: err.stack
    });
  }

  res.status(status).json(payload);
};

const notFoundHandler = (req, res) => {
  res.status(404).json({
    error: {
      code: 'NOT_FOUND',
      message: 'Route not found',
      details: { path: req.originalUrl },
      requestId: req.requestId || null
    }
  });
};

module.exports = {
  AppError,
  wrapAsync,
  errorHandler,
  notFoundHandler
};
