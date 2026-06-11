const { io } = require('socket.io-client');

(async function(){
  // request token from PHP
  const res = await fetch('http://localhost:8080/api/auth.php', { method: 'POST', headers: { 'Content-Type':'application/json' }, body: JSON.stringify({ id: 'auto_test', nama: 'Auto Test' }) });
  const j = await res.json();
  const token = j.token;
  console.log('got token', token && token.slice(0,40));

  const socket = io('http://localhost:3000', { reconnectionDelay: 0, timeout: 5000 });
  socket.on('connect', () => {
    console.log('connected', socket.id);
    const room = 'test-room-token';
    socket.emit('join_room', { roomId: room, token });

    socket.on('room_joined', (data) => {
      console.log('room_joined', data.roomId, 'user:', data.user);
      socket.emit('send_message', { roomId: room, content: 'Hello token test', senderName: 'Auto Test' });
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
