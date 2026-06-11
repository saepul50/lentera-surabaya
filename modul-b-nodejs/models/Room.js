const mongoose = require('mongoose');

const RoomSchema = new mongoose.Schema({
  roomId: { type: String, unique: true },
  warga: { userId: String, nik: String, nama: String },
  petugas: { userId: String, nama: String },
  status: { type: String, enum: ['open','closed'], default: 'open' },
  lastMessage: String,
  lastMessageAt: Date,
  createdAt: { type: Date, default: Date.now }
});

module.exports = mongoose.model('Room', RoomSchema);
