const { randomUUID } = require('crypto');

const requestLogger = (req, res, next) => {
  req.requestId = req.headers['x-request-id'] || randomUUID();
  res.setHeader('x-request-id', req.requestId);
  const start = Date.now();

  res.on('finish', () => {
    const duration = Date.now() - start;
    const entry = {
      requestId: req.requestId,
      method: req.method,
      path: req.originalUrl,
      status: res.statusCode,
      durationMs: duration
    };
    console.log(JSON.stringify(entry));
  });

  next();
};

module.exports = { requestLogger };
