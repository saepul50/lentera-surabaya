const { io } = require('socket.io-client');

(async function(){
  const socket = io('http://localhost:3000', { reconnectionDelay: 0, timeout: 5000 });

  socket.on('connect', () => {
    console.log('connected', socket.id);
    const room = 'test-room-1';
    socket.emit('join_room', { roomId: room, warga: { userId: 'u1', nama: 'Test Warga' } });

    socket.on('room_joined', (data) => {
      console.log('room_joined', data.roomId, 'history length:', (data.history||[]).length);
      socket.emit('send_message', { roomId: room, content: 'Hello from test', senderId: 'u1', senderName: 'Test Warga', senderRole: 'warga' });
    });

    socket.on('receive_message', (m) => {
      console.log('receive_message', m.content || m);
      socket.close();
      process.exit(0);
    });
  });

  socket.on('connect_error', (err) => {
    console.error('connect_error', err.message);
    process.exit(2);
  });
})();
