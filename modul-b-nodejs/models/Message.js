const mongoose = require('mongoose');

const MessageSchema = new mongoose.Schema({
  roomId: { type: String, required: true, index: true },
  senderId: String,
  senderRole: { type: String, enum: ['warga','petugas'] },
  senderName: String,
  content: String,
  type: { type: String, enum: ['text','info'], default: 'text' },
  isRead: { type: Boolean, default: false },
  createdAt: { type: Date, default: Date.now }
});

module.exports = mongoose.model('Message', MessageSchema);
