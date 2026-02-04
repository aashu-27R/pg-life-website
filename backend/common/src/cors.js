const cors = (options = {}) => {
  const origin = options.origin || 'http://localhost:8000';
  const methods = options.methods || 'GET,POST,PATCH,DELETE,OPTIONS';
  const headers = options.headers || 'Content-Type,Authorization,X-Internal-Key';

  return (req, res, next) => {
    res.setHeader('Access-Control-Allow-Origin', origin);
    res.setHeader('Access-Control-Allow-Methods', methods);
    res.setHeader('Access-Control-Allow-Headers', headers);

    if (req.method === 'OPTIONS') {
      return res.status(204).send();
    }

    return next();
  };
};

module.exports = { cors };
