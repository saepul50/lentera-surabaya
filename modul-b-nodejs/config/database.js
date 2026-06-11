const mongoose = require('mongoose');

module.exports = function connect(mongoUri) {
  const uri = mongoUri || process.env.MONGO_URI || 'mongodb://127.0.0.1:27017/lentera_chat';
  return mongoose.connect(uri, { useNewUrlParser: true, useUnifiedTopology: true });
};
