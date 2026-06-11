require('dotenv').config();
const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const mongoose = require('mongoose');
const path = require('path');

const app = express();
const server = http.createServer(app);
const io = new Server(server, { cors: { origin: '*' } });

const PORT = process.env.PORT || 3000;
const MONGO_URI = process.env.MONGO_URI || 'mongodb://127.0.0.1:27017/lentera_chat';

// Basic middleware
app.use(express.json());
app.use(express.static(path.join(__dirname, 'public')));

// Handle JSON parse errors from body-parser gracefully
app.use((err, req, res, next) => {
  if (err && err.type === 'entity.parse.failed') {
    console.error('Invalid JSON received:', err.message);
    return res.status(400).json({ error: 'Invalid JSON' });
  }
  next(err);
});

// Connect to MongoDB
mongoose.connect(MONGO_URI, { useNewUrlParser: true, useUnifiedTopology: true })
  .then(() => console.log('MongoDB connected'))
  .catch(err => console.error('MongoDB connection error:', err));

// Simple health route
app.get('/api/health', (req, res) => {
  res.json({ status: 'ok', service: 'lentera-modul-b' });
});

// Demo auth token verification endpoint
app.post('/api/auth/token', (req, res) => {
  const { token } = req.body || {};
  if (!token) return res.status(400).json({ error: 'token required' });
  try {
    const secret = process.env.JWT_SECRET || 'change_me';
    const parts = token.split('.');
    if (parts.length !== 2) return res.status(401).json({ error: 'invalid token format' });
    const payloadB64 = parts[0].trim();
    const sig = parts[1].trim();
    // debug
    // console.log('verify token parts', { payloadB64: payloadB64.slice(0,60), sig: sig.slice(0,20) });
    const crypto = require('crypto');
    const expected = crypto.createHmac('sha256', secret).update(payloadB64).digest('hex');
    // compare hex digests as buffers
    const expectedBuf = Buffer.from(expected, 'hex');
    const sigBuf = Buffer.from(sig, 'hex');
    if (expectedBuf.length !== sigBuf.length || !crypto.timingSafeEqual(expectedBuf, sigBuf)) {
      console.error('token mismatch', { expected, sig });
      return res.status(401).json({ error: 'invalid token signature' });
    }
    const payloadJson = Buffer.from(payloadB64, 'base64').toString('utf8');
    const payload = JSON.parse(payloadJson);
    return res.json({ user: payload });
  } catch (err) {
    console.error('token verify error', err);
    return res.status(400).json({ error: 'token parse error' });
  }
});

// Chat REST endpoints
app.get('/api/chat/room', async (req, res) => {
  const userId = req.query.userId;
  if (!userId) return res.status(400).json({ error: 'userId required' });
  try {
    const roomId = `room-${userId}`;
    let room = await Room.findOne({ roomId });
    if (!room) room = await Room.create({ roomId, warga: { userId } });
    return res.json(room);
  } catch (err) {
    console.error(err);
    return res.status(500).json({ error: 'server error' });
  }
});

app.get('/api/chat/rooms', async (req, res) => {
  try {
    const rooms = await Room.find().sort({ lastMessageAt: -1 }).limit(200);
    return res.json(rooms);
  } catch (err) {
    console.error(err);
    return res.status(500).json({ error: 'server error' });
  }
});

app.get('/api/chat/messages/:id', async (req, res) => {
  const roomId = req.params.id;
  const page = parseInt(req.query.page || '1', 10);
  const limit = Math.min(parseInt(req.query.limit || '50', 10), 200);
  const skip = (page - 1) * limit;
  try {
    const messages = await Message.find({ roomId }).sort({ createdAt: 1 }).skip(skip).limit(limit);
    return res.json({ messages });
  } catch (err) {
    console.error(err);
    return res.status(500).json({ error: 'server error' });
  }
});

app.patch('/api/chat/room/:id/close', async (req, res) => {
  const roomId = req.params.id;
  try {
    const room = await Room.findOneAndUpdate({ roomId }, { status: 'closed' }, { new: true });
    if (!room) return res.status(404).json({ error: 'room not found' });
    return res.json(room);
  } catch (err) {
    console.error(err);
    return res.status(500).json({ error: 'server error' });
  }
});

// Models
const Room = require('./models/Room');
const Message = require('./models/Message');

// Socket.IO handler with persistence
io.on('connection', (socket) => {
  console.log('Socket connected:', socket.id);
  // helper to verify token (HMAC payload.signature)
  const verifyToken = (token) => {
    if (!token) return null;
    try {
      console.log('verifyToken called, token len:', token.length);
      const secret = process.env.JWT_SECRET || 'change_me';
      const crypto = require('crypto');
      const parts = token.split('.');
      console.log('verifyToken parts:', parts.length);
      if (parts.length !== 2) return null;
      const payloadB64 = parts[0].trim();
      const sig = parts[1].trim();
      console.log('payloadB64 len:', payloadB64.length, 'sig len:', sig.length);
      const expected = crypto.createHmac('sha256', secret).update(payloadB64).digest('hex');
      const expectedBuf = Buffer.from(expected, 'hex');
      const sigBuf = Buffer.from(sig, 'hex');
      if (expectedBuf.length !== sigBuf.length || !crypto.timingSafeEqual(expectedBuf, sigBuf)) return null;
      const payloadJson = Buffer.from(payloadB64, 'base64').toString('utf8');
      console.log('payloadJson:', payloadJson);
      return JSON.parse(payloadJson);
    } catch (e) {
      console.error('verifyToken error', e);
      return null;
    }
  };

  socket.on('join_room', async (data) => {
    try {
      const { roomId, warga, token } = data || {};
      let user = null;
      if (token) user = verifyToken(token);
      socket.join(roomId);
      // ensure room exists
      let room = await Room.findOne({ roomId });
      if (!room) {
        room = await Room.create({ roomId, warga: warga || (user ? { userId: user.id, nama: user.nama } : {}) });
      } else {
        // If a token-authenticated user joins and room has no warga or differs, update it
        if (user) {
          const needUpdate = !room.warga || room.warga.userId !== user.id;
          if (needUpdate) {
            room = await Room.findOneAndUpdate(
              { roomId },
              { $set: { warga: { userId: user.id, nama: user.nama } } },
              { new: true }
            );
          }
        }
      }
      // send joined + recent history (last 20 messages)
      const history = await Message.find({ roomId }).sort({ createdAt: -1 }).limit(20).lean();
      // prefer the verified user payload, otherwise send room.warga info
      const outUser = user || (room && room.warga) || null;
      socket.emit('room_joined', { roomId, history: history.reverse(), user: outUser });
    } catch (err) {
      console.error('join_room error:', err);
      socket.emit('error', { message: 'join_room failed' });
    }
  });

  socket.on('send_message', async (msg) => {
    try {
      const { roomId, content, senderId, senderName, senderRole } = msg;
      const m = await Message.create({ roomId, content, senderId, senderName, senderRole });
      // update room
      await Room.findOneAndUpdate({ roomId }, { lastMessage: content, lastMessageAt: m.createdAt }, { upsert: true });
      io.to(roomId).emit('receive_message', m);
    } catch (err) {
      console.error('send_message error:', err);
      socket.emit('error', { message: 'send_message failed' });
    }
  });

  // Typing indicators — broadcast to all OTHER sockets in the room
  socket.on('typing_start', ({ roomId, senderName }) => {
    if (!roomId) return;
    socket.to(roomId).emit('typing_start', { senderName: senderName || 'Pengguna' });
  });

  socket.on('typing_stop', ({ roomId }) => {
    if (!roomId) return;
    socket.to(roomId).emit('typing_stop');
  });

  socket.on('disconnect', () => {
    console.log('Socket disconnected:', socket.id);
  });
});

server.listen(PORT, () => console.log(`Server running on http://localhost:${PORT}`));

// Keep process alive and log unexpected errors for dev visibility
process.on('uncaughtException', (err) => {
  console.error('Uncaught exception:', err);
});
process.on('unhandledRejection', (reason) => {
  console.error('Unhandled rejection:', reason);
});
