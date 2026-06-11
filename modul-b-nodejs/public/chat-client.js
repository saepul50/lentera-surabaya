/**
 * chat-client.js — Lentera Surabaya Chat Module B
 * Mendukung dua mode via URL query params:
 *   ?role=warga&roomId=room-{userId}&token={hmacToken}
 *   ?role=petugas&token={hmacToken}
 *
 * Petugas melihat sidebar room list; warga langsung join roomnya sendiri.
 */

(function () {
  'use strict';

  /* ── Helpers ── */
  const qs = new URLSearchParams(location.search);
  const role   = qs.get('role')   || 'warga';
  const token  = qs.get('token')  || '';
  const roomId = qs.get('roomId') || '';

  const $ = id => document.getElementById(id);
  const esc = str => String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');

  /* ── State ── */
  let socket       = null;
  let currentRoom  = null;
  let currentUser  = null;       // decoded from server's room_joined response
  let typingTimer  = null;
  let isTyping     = false;

  /* ── DOM refs ── */
  const messagesEl      = $('messages');
  const emptyStateEl    = $('emptyState');
  const msgInput        = $('msgInput');
  const sendBtn         = $('sendBtn');
  const typingEl        = $('typingIndicator');
  const headerAvatar    = $('headerAvatar');
  const headerTitle     = $('headerTitle');
  const headerSub       = $('headerSub');
  const onlineDot       = $('onlineDot');
  const roomListEl      = $('roomList');
  const roomSearchEl    = $('roomSearch');
  const statusToastEl   = $('statusToast');

  /* ── Init ── */
  document.addEventListener('DOMContentLoaded', init);

  function init() {
    if (role === 'petugas') {
      document.getElementById('app').classList.remove('warga-mode');
      loadRoomList();
    } else {
      document.getElementById('app').classList.add('warga-mode');
    }

    connectSocket();

    // Input listeners
    msgInput.addEventListener('keydown', e => {
      if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
    });
    sendBtn.addEventListener('click', sendMessage);

    msgInput.addEventListener('input', () => {
      if (!socket || !currentRoom) return;
      if (!isTyping) {
        isTyping = true;
        socket.emit('typing_start', { roomId: currentRoom, senderName: currentUser?.nama || 'Pengguna' });
      }
      clearTimeout(typingTimer);
      typingTimer = setTimeout(() => {
        isTyping = false;
        socket.emit('typing_stop', { roomId: currentRoom });
      }, 1500);
    });

    // Room search (petugas)
    roomSearchEl?.addEventListener('input', () => renderRoomList(allRooms));
  }

  /* ── Socket.IO ── */
  function connectSocket() {
    socket = io(location.origin, { transports: ['websocket', 'polling'] });

    socket.on('connect', () => {
      showToast('Terhubung ke server ✓', 2000);
      onlineDot.style.background = '#27AE60';
      onlineDot.title = 'Terhubung';

      if (role === 'warga' && roomId && token) {
        joinRoom(roomId);
      }
    });

    socket.on('disconnect', () => {
      onlineDot.style.background = '#E74C3C';
      onlineDot.title = 'Terputus';
      showToast('Koneksi terputus. Mencoba ulang...', 3000);
      setInputEnabled(false);
    });

    socket.on('connect_error', () => {
      headerSub.textContent = 'Gagal menghubungi server chat.';
    });

    socket.on('room_joined', ({ roomId: rid, history, user }) => {
      currentRoom = rid;
      currentUser = user;
      updateHeader(user);
      renderHistory(history || []);
      setInputEnabled(true);
      highlightActiveRoom(rid);
    });

    socket.on('receive_message', msg => {
      appendMessage(msg);
      scrollToBottom();
      // clear typing if sender was the other party
      if (msg.senderRole !== (role === 'warga' ? 'warga' : 'petugas')) {
        typingEl.innerHTML = '';
      }
    });

    socket.on('typing_start', ({ senderName }) => {
      typingEl.innerHTML = `
        <span>${esc(senderName)} sedang mengetik</span>
        <span class="typing-dots"><span></span><span></span><span></span></span>
      `;
    });

    socket.on('typing_stop', () => {
      typingEl.innerHTML = '';
    });

    socket.on('error', ({ message }) => {
      showToast('⚠ ' + message, 3000);
    });
  }

  /* ── Room management (petugas) ── */
  let allRooms = [];

  async function loadRoomList() {
    try {
      const res = await fetch('/api/chat/rooms');
      allRooms = await res.json();
      renderRoomList(allRooms);
    } catch (e) {
      roomListEl.innerHTML = `<div style="color:#e74c3c;padding:16px;font-size:0.8rem;">Gagal memuat daftar room.</div>`;
    }
  }

  function renderRoomList(rooms) {
    const query = (roomSearchEl?.value || '').toLowerCase();
    const filtered = rooms.filter(r =>
      !query ||
      (r.warga?.nama || '').toLowerCase().includes(query) ||
      (r.roomId || '').toLowerCase().includes(query)
    );

    if (filtered.length === 0) {
      roomListEl.innerHTML = `<div style="color:rgba(255,255,255,0.3);text-align:center;padding:24px;font-size:0.8rem;">Tidak ada ruang chat aktif.</div>`;
      return;
    }

    roomListEl.innerHTML = filtered.map(r => {
      const initials = (r.warga?.nama || r.roomId || '?').substring(0, 2).toUpperCase();
      const lastMsg  = r.lastMessage ? esc(r.lastMessage).substring(0, 35) + (r.lastMessage.length > 35 ? '…' : '') : 'Belum ada pesan';
      const isActive = r.roomId === currentRoom;
      return `
        <div class="room-item ${isActive ? 'active' : ''}" data-room="${esc(r.roomId)}" onclick="window.__joinRoom('${esc(r.roomId)}')">
          <div class="room-avatar">${initials}</div>
          <div class="room-info">
            <div class="room-name">${esc(r.warga?.nama || r.roomId)}</div>
            <div class="room-last">${lastMsg}</div>
          </div>
        </div>
      `;
    }).join('');
  }

  function highlightActiveRoom(rid) {
    document.querySelectorAll('.room-item').forEach(el => {
      el.classList.toggle('active', el.dataset.room === rid);
    });
  }

  // Exposed globally for onclick handlers in room list
  window.__joinRoom = function(rid) {
    if (!socket) return;
    // Clear messages
    messagesEl.innerHTML = '';
    emptyStateEl && emptyStateEl.remove();
    setInputEnabled(false);
    headerTitle.textContent = 'Menghubungkan...';
    joinRoom(rid);
  };

  function joinRoom(rid) {
    socket.emit('join_room', {
      roomId: rid,
      token:  token || undefined,
      warga:  role === 'warga' ? { userId: rid.replace('room-', '') } : undefined
    });
  }

  /* ── Messages ── */
  let lastDate = '';

  function renderHistory(history) {
    messagesEl.innerHTML = '';
    lastDate = '';
    if (history.length === 0) {
      messagesEl.innerHTML = `
        <div style="text-align:center;color:#aaa;font-size:0.8rem;margin-top:40px;">
          Belum ada pesan. Mulai percakapan!
        </div>
      `;
      return;
    }
    history.forEach(m => appendMessage(m, true));
    scrollToBottom();
  }

  function appendMessage(msg, suppressScroll = false) {
    // Remove empty state if still present
    const es = $('emptyState');
    if (es) es.remove();

    const msgDate = msg.createdAt ? new Date(msg.createdAt).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) : '';
    if (msgDate && msgDate !== lastDate) {
      const sep = document.createElement('div');
      sep.className = 'date-sep';
      sep.textContent = msgDate;
      messagesEl.appendChild(sep);
      lastDate = msgDate;
    }

    const isSent = (role === 'warga' && msg.senderRole === 'warga') ||
                   (role === 'petugas' && msg.senderRole === 'petugas');

    const initials = (msg.senderName || msg.senderRole || '?').substring(0, 2).toUpperCase();
    const timeStr  = msg.createdAt ? new Date(msg.createdAt).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) : '';
    const labelName = msg.senderName || (msg.senderRole === 'petugas' ? 'Petugas' : 'Anda');

    const row = document.createElement('div');
    row.className = `msg-row ${isSent ? 'sent' : 'recv'}`;
    row.innerHTML = `
      <div class="msg-avatar">${esc(initials)}</div>
      <div>
        <div class="msg-label">${isSent ? '' : esc(labelName)}</div>
        <div class="bubble">
          ${esc(msg.content)}
          <div class="bubble-meta">${timeStr}</div>
        </div>
      </div>
    `;
    messagesEl.appendChild(row);
    if (!suppressScroll) scrollToBottom();
  }

  function sendMessage() {
    const content = msgInput.value.trim();
    if (!content || !socket || !currentRoom) return;

    socket.emit('send_message', {
      roomId:     currentRoom,
      content:    content,
      senderRole: role,
      senderName: currentUser?.nama || (role === 'petugas' ? 'Petugas Kelurahan' : 'Warga')
    });

    msgInput.value = '';
    isTyping = false;
    clearTimeout(typingTimer);
    socket.emit('typing_stop', { roomId: currentRoom });
  }

  /* ── UI helpers ── */
  function updateHeader(user) {
    if (role === 'warga') {
      headerAvatar.textContent = 'PK';
      headerTitle.textContent  = 'Petugas Kelurahan';
      headerSub.textContent    = 'Layanan Tanya Online';
    } else {
      const nama = user?.nama || user?.userId || 'Warga';
      headerAvatar.textContent = nama.substring(0, 2).toUpperCase();
      headerTitle.textContent  = nama;
      headerSub.textContent    = 'Chat aktif — ' + (currentRoom || '');
    }
    onlineDot.style.background = '#27AE60';
  }

  function setInputEnabled(enabled) {
    msgInput.disabled = !enabled;
    sendBtn.disabled  = !enabled;
    if (enabled) msgInput.focus();
  }

  function scrollToBottom() {
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  let toastTimer = null;
  function showToast(msg, duration = 2500) {
    statusToastEl.textContent = msg;
    statusToastEl.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => statusToastEl.classList.remove('show'), duration);
  }

})();
