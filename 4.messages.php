<?php
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';
require_once 'config/layout.php';

requireLogin();

$db     = new Database();
$userId = $_SESSION['user_id'];

$user = $db->fetchOne("SELECT * FROM users WHERE id = ?", [$userId]);
if (!$user) { setMessage('error','User not found'); redirect('0.1.php'); }

updateUserOnlineStatus($userId, true, 'Available', $db);

$conversations = getConversations($userId, $db);
$onlineUsers   = getOnlineUsers($db, $userId);
$unreadCount   = getUnreadMessageCount($userId, $db);

renderPublicHead('Messages', '');
?>
  <style>
    body { font-family: 'Open Sans', sans-serif; }
    .msg-wrap { display: flex; gap: 0; background: #fff; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,.08); overflow: hidden; height: 72vh; margin-bottom: 24px; }
    /* conversations list */
    .conv-list { width: 300px; flex-shrink: 0; border-right: 1px solid #eee; display: flex; flex-direction: column; }
    .conv-list-head { padding: 14px 16px; background: var(--primary); color: #fff; display: flex; justify-content: space-between; align-items: center; font-weight: 600; }
    .conv-search { padding: 10px 14px; border-bottom: 1px solid #eee; }
    .conv-search input { width: 100%; padding: 7px 12px; border: 1px solid #ddd; border-radius: 20px; font-family: 'Open Sans',sans-serif; font-size: .85rem; }
    .conv-items { flex: 1; overflow-y: auto; }
    .conv-item { display: flex; padding: 13px 14px; border-bottom: 1px solid #f0f0f0; cursor: pointer; transition: background .2s; align-items: center; gap: 12px; }
    .conv-item:hover { background: #f8f9fa; }
    .conv-item.active { background: #e3f2fd; }
    .conv-avatar { width: 44px; height: 44px; border-radius: 50%; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 1.1rem; flex-shrink: 0; position: relative; }
    .online-dot { position: absolute; bottom: 1px; right: 1px; width: 11px; height: 11px; border-radius: 50%; border: 2px solid #fff; }
    .online-dot.on  { background: var(--success); }
    .online-dot.off { background: #aaa; }
    .conv-info { flex: 1; overflow: hidden; }
    .conv-name { font-weight: 600; font-size: .9rem; color: var(--primary); }
    .conv-preview { font-size: .8rem; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .conv-time { font-size: .75rem; color: var(--text-muted); white-space: nowrap; }
    .unread-dot { background: var(--danger); color: #fff; border-radius: 50%; width: 18px; height: 18px; font-size: .65rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    /* chat view */
    .chat-view { flex: 1; display: flex; flex-direction: column; }
    .chat-head { padding: 13px 18px; background: #f8f9fa; border-bottom: 1px solid #eee; display: flex; align-items: center; gap: 12px; }
    .chat-head-avatar { width: 38px; height: 38px; border-radius: 50%; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: var(--primary); }
    .chat-head-name { font-weight: 600; color: var(--primary); font-size: .95rem; }
    .chat-head-status { font-size: .78rem; color: var(--text-muted); }
    .chat-head-actions { margin-left: auto; display: flex; gap: 8px; }
    .icon-btn { width: 36px; height: 36px; border-radius: 50%; border: none; background: var(--primary); color: #fff; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: opacity .2s; }
    .icon-btn:hover { opacity: .85; }
    .chat-messages { flex: 1; padding: 16px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; }
    .msg-bubble { max-width: 68%; padding: 9px 14px; border-radius: 16px; font-size: .9rem; line-height: 1.45; }
    .msg-in  { align-self: flex-start; background: #f0f2f5; color: var(--text); }
    .msg-out { align-self: flex-end;   background: var(--primary); color: #fff; }
    .msg-time { font-size: .68rem; opacity: .65; margin-top: 4px; text-align: right; }
    .chat-compose { padding: 12px 16px; border-top: 1px solid #eee; display: flex; align-items: center; gap: 10px; }
    .chat-compose textarea { flex: 1; padding: 9px 14px; border: 1px solid #ddd; border-radius: 20px; resize: none; height: 38px; font-family: 'Open Sans',sans-serif; font-size: .9rem; }
    .chat-compose textarea:focus { outline: none; border-color: var(--accent); }
    .no-conv { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--text-muted); gap: 10px; }
    .no-conv i { font-size: 2.5rem; opacity: .3; }
    /* modal */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.5); z-index: 1000; align-items: center; justify-content: center; }
    .modal-overlay.open { display: flex; }
    .modal-box { background: #fff; border-radius: 12px; width: 100%; max-width: 400px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,.2); }
    .modal-head { background: var(--primary); color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; }
    .modal-close { background: none; border: none; color: #fff; font-size: 1.4rem; cursor: pointer; }
    .modal-body { padding: 16px; max-height: 400px; overflow-y: auto; }
    .user-row { display: flex; align-items: center; gap: 12px; padding: 10px; border-bottom: 1px solid #f0f0f0; cursor: pointer; transition: background .2s; border-radius: 8px; }
    .user-row:hover { background: #f8f9fa; }
    /* video modal */
    .video-modal { max-width: 700px; }
    .video-grid { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; margin-bottom: 14px; }
    .video-feed { width: 300px; height: 220px; background: #000; border-radius: 8px; overflow: hidden; }
    .video-feed video { width: 100%; height: 100%; object-fit: cover; }
    .video-controls { display: flex; justify-content: center; gap: 14px; margin-bottom: 14px; }
    .ctrl-btn { width: 48px; height: 48px; border-radius: 50%; border: none; background: var(--primary); color: #fff; cursor: pointer; font-size: 1.1rem; display: flex; align-items: center; justify-content: center; }
    .ctrl-btn.end { background: var(--danger); }
    .ctrl-btn.muted { background: #6c757d; }
    .invite-row { display: flex; gap: 8px; }
    .invite-row input { flex: 1; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: .85rem; }
    @media(max-width:768px){
      .msg-wrap { flex-direction: column; height: auto; }
      .conv-list { width: 100%; height: 220px; }
      .chat-view { height: 400px; }
    }
  </style>
</head>
<body>
<?php renderDashNav('messages', $unreadCount); ?>

<div class="page-wrapper">
  <h1 style="font-size:1.5rem;font-weight:700;color:var(--primary);margin-bottom:20px;display:flex;align-items:center;gap:10px;">
    <i class="fas fa-envelope" style="color:var(--accent);"></i> Messages
    <?php if ($unreadCount > 0): ?>
      <span style="background:var(--danger);color:#fff;border-radius:20px;padding:2px 10px;font-size:.8rem;font-weight:600;"><?= $unreadCount ?> unread</span>
    <?php endif; ?>
  </h1>

  <div class="msg-wrap">
    <!-- Conversations List -->
    <div class="conv-list">
      <div class="conv-list-head">
        <span>Conversations</span>
        <button class="icon-btn" id="newMsgBtn" title="New conversation" style="width:30px;height:30px;font-size:.85rem;">
          <i class="fas fa-plus"></i>
        </button>
      </div>
      <div class="conv-search">
        <input type="text" id="convSearch" placeholder="Search conversations…">
      </div>
      <div class="conv-items" id="convItems">
        <?php if (empty($conversations)): ?>
          <div style="padding:24px;text-align:center;color:var(--text-muted);font-size:.88rem;">
            <i class="fas fa-comments" style="font-size:2rem;opacity:.3;display:block;margin-bottom:8px;"></i>
            No conversations yet.<br>Start one with the + button.
          </div>
        <?php else: ?>
          <?php foreach ($conversations as $conv): ?>
            <div class="conv-item" data-conv-id="<?= $conv['conversation_id'] ?>" data-other-id="<?= $conv['other_user_id'] ?>">
              <div class="conv-avatar">
                <i class="fas fa-user"></i>
                <div class="online-dot <?= $conv['is_online'] ? 'on' : 'off' ?>"></div>
              </div>
              <div class="conv-info">
                <div class="conv-name"><?= htmlspecialchars($conv['other_user_name']) ?></div>
                <div class="conv-preview"><?= htmlspecialchars($conv['last_message'] ?: 'No messages yet') ?></div>
              </div>
              <?php if ($conv['last_message_time']): ?>
                <div class="conv-time"><?= date('M j', strtotime($conv['last_message_time'])) ?></div>
              <?php endif; ?>
              <?php if ($conv['unread_count'] > 0): ?>
                <div class="unread-dot"><?= $conv['unread_count'] ?></div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- Chat View -->
    <div class="chat-view">
      <div class="chat-head" id="chatHead" style="display:none;">
        <div class="chat-head-avatar"><i class="fas fa-user"></i></div>
        <div>
          <div class="chat-head-name" id="chatHeadName">—</div>
          <div class="chat-head-status" id="chatHeadStatus">Select a conversation</div>
        </div>
        <div class="chat-head-actions">
          <button class="icon-btn" id="videoCallBtn" title="Video call" style="display:none;">
            <i class="fas fa-video"></i>
          </button>
        </div>
      </div>

      <div class="chat-messages" id="chatMessages">
        <div class="no-conv">
          <i class="fas fa-comments"></i>
          <p>Select a conversation to start messaging</p>
        </div>
      </div>

      <div class="chat-compose" id="chatCompose" style="display:none;">
        <textarea id="msgInput" placeholder="Type a message…"></textarea>
        <button class="icon-btn" id="sendBtn"><i class="fas fa-paper-plane"></i></button>
      </div>
    </div>
  </div>
</div>

<!-- New Message Modal -->
<div class="modal-overlay" id="newMsgModal">
  <div class="modal-box">
    <div class="modal-head">
      <span><i class="fas fa-user-plus"></i> New Conversation</span>
      <button class="modal-close" id="closeNewMsg">&times;</button>
    </div>
    <div class="modal-body">
      <div style="margin-bottom:10px;">
        <input class="form-input" type="text" id="userSearch" placeholder="Search users by name…" style="width:100%;">
      </div>
      <div id="userList">
        <?php foreach ($onlineUsers as $u): ?>
          <div class="user-row" data-uid="<?= $u['id'] ?>" data-uname="<?= htmlspecialchars($u['fullname']) ?>">
            <div class="conv-avatar" style="width:36px;height:36px;font-size:.9rem;">
              <i class="fas fa-user"></i>
              <div class="online-dot <?= $u['is_online'] ? 'on' : 'off' ?>"></div>
            </div>
            <div>
              <div style="font-weight:600;font-size:.9rem;"><?= htmlspecialchars($u['fullname']) ?></div>
              <div style="font-size:.78rem;color:var(--text-muted);"><?= $u['is_online'] ? 'Online' : 'Offline' ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<!-- Video Call Modal -->
<div class="modal-overlay" id="videoModal">
  <div class="modal-box video-modal">
    <div class="modal-head">
      <span id="videoTitle"><i class="fas fa-video"></i> Video Call</span>
      <button class="modal-close" id="closeVideo">&times;</button>
    </div>
    <div class="modal-body" style="padding:20px;">
      <div class="video-grid">
        <div class="video-feed"><video id="localVideo" autoplay playsinline muted></video></div>
        <div class="video-feed"><video id="remoteVideo" autoplay playsinline></video></div>
      </div>
      <div class="video-controls">
        <button class="ctrl-btn" id="toggleVideo"><i class="fas fa-video"></i></button>
        <button class="ctrl-btn" id="toggleAudio"><i class="fas fa-microphone"></i></button>
        <button class="ctrl-btn end" id="endCall"><i class="fas fa-phone-slash"></i></button>
      </div>
      <div style="font-size:.85rem;color:var(--text-muted);margin-bottom:6px;">Invite link:</div>
      <div class="invite-row">
        <input type="text" id="inviteLink" readonly>
        <button class="btn btn-primary" id="copyLink" style="padding:8px 14px;font-size:.85rem;"><i class="fas fa-copy"></i></button>
      </div>
    </div>
  </div>
</div>

<?php renderFooter(); ?>
<script>
  const ME = <?= $userId ?>;
  let currentOtherId = null, currentConvId = null;
  let localStream = null, pc = null;
  let isVideoOn = true, isAudioOn = true, currentCallId = null;
  let candidatesAfterId = 0, activeIncomingCallId = null;

  // ── Conversations ──────────────────────────────────────────────────────────
  document.querySelectorAll('.conv-item').forEach(el => el.addEventListener('click', () => selectConv(el)));

  function selectConv(el) {
    document.querySelectorAll('.conv-item').forEach(e => e.classList.remove('active'));
    el.classList.add('active');
    currentConvId  = el.dataset.convId;
    currentOtherId = el.dataset.otherId;
    const name = el.querySelector('.conv-name').textContent;
    document.getElementById('chatHead').style.display    = 'flex';
    document.getElementById('chatCompose').style.display = 'flex';
    document.getElementById('videoCallBtn').style.display = 'flex';
    document.getElementById('chatHeadName').textContent   = name;
    document.getElementById('chatHeadStatus').textContent = 'Loading…';
    document.getElementById('videoTitle').textContent     = '📹 Video Call — ' + name;
    loadMessages(currentOtherId);
  }

  function loadMessages(otherId) {
    fetch(`api/messaging.php?action=get_messages&other_user_id=${otherId}`)
      .then(r => r.json())
      .then(d => { if (d.messages) renderMessages(d.messages); document.getElementById('chatHeadStatus').textContent = 'Active'; })
      .catch(() => { document.getElementById('chatHeadStatus').textContent = 'Error loading'; });
  }

  function renderMessages(msgs) {
    const box = document.getElementById('chatMessages');
    box.innerHTML = '';
    if (!msgs.length) {
      box.innerHTML = '<div class="no-conv"><i class="fas fa-comments"></i><p>No messages yet. Say hello!</p></div>';
      return;
    }
    msgs.forEach(m => {
      const out = m.sender_id == ME;
      const d = document.createElement('div');
      d.className = 'msg-bubble ' + (out ? 'msg-out' : 'msg-in');
      const t = new Date(m.created_at).toLocaleTimeString([], {hour:'2-digit',minute:'2-digit'});
      d.innerHTML = `<div>${m.message}</div><div class="msg-time">${t}</div>`;
      box.appendChild(d);
    });
    box.scrollTop = box.scrollHeight;
  }

  // Send
  document.getElementById('sendBtn').addEventListener('click', sendMsg);
  document.getElementById('msgInput').addEventListener('keypress', e => { if (e.key==='Enter' && !e.shiftKey){ e.preventDefault(); sendMsg(); } });

  function sendMsg() {
    const inp = document.getElementById('msgInput');
    const msg = inp.value.trim();
    if (!msg || !currentOtherId) return;
    inp.value = '';
    const fd = new FormData();
    fd.append('action','send_message');
    fd.append('recipient_id', currentOtherId);
    fd.append('message', msg);
    fetch('api/messaging.php', {method:'POST',body:fd})
      .then(r=>r.json())
      .then(d => { if (d.success) loadMessages(currentOtherId); })
      .catch(console.error);
  }

  // Search conversations
  document.getElementById('convSearch').addEventListener('input', function(){
    const q = this.value.toLowerCase();
    document.querySelectorAll('.conv-item').forEach(el => {
      el.style.display = el.querySelector('.conv-name').textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });

  // ── New Message Modal ──────────────────────────────────────────────────────
  const newMsgModal = document.getElementById('newMsgModal');
  document.getElementById('newMsgBtn').addEventListener('click', () => newMsgModal.classList.add('open'));
  document.getElementById('closeNewMsg').addEventListener('click', () => newMsgModal.classList.remove('open'));
  newMsgModal.addEventListener('click', e => { if(e.target===newMsgModal) newMsgModal.classList.remove('open'); });

  document.getElementById('userSearch').addEventListener('input', function(){
    const q = this.value.toLowerCase();
    document.querySelectorAll('#userList .user-row').forEach(el => {
      el.style.display = el.dataset.uname.toLowerCase().includes(q) ? '' : 'none';
    });
  });

  document.querySelectorAll('#userList .user-row').forEach(el => {
    el.addEventListener('click', () => startConv(el.dataset.uid, el.dataset.uname));
  });

  function startConv(uid, uname) {
    const fd = new FormData();
    fd.append('action','start_conversation');
    fd.append('other_user_id', uid);
    fetch('api/messaging.php',{method:'POST',body:fd})
      .then(r=>r.json())
      .then(d => {
        newMsgModal.classList.remove('open');
        if (d.conversation_id) {
          let el = document.querySelector(`.conv-item[data-other-id="${uid}"]`);
          if (!el) {
            el = document.createElement('div');
            el.className = 'conv-item';
            el.dataset.convId  = d.conversation_id;
            el.dataset.otherId = uid;
            el.innerHTML = `<div class="conv-avatar"><i class="fas fa-user"></i></div><div class="conv-info"><div class="conv-name">${uname}</div><div class="conv-preview">No messages yet</div></div>`;
            el.addEventListener('click', () => selectConv(el));
            document.getElementById('convItems').prepend(el);
          }
          selectConv(el);
        }
      }).catch(console.error);
  }

  // ── Video Call ─────────────────────────────────────────────────────────────
  const videoModal = document.getElementById('videoModal');
  document.getElementById('videoCallBtn').addEventListener('click', initiateCall);
  document.getElementById('closeVideo').addEventListener('click', endCall);
  document.getElementById('endCall').addEventListener('click', endCall);
  document.getElementById('toggleVideo').addEventListener('click', () => {
    if (localStream) { isVideoOn = !isVideoOn; localStream.getVideoTracks().forEach(t=>t.enabled=isVideoOn); document.getElementById('toggleVideo').classList.toggle('muted',!isVideoOn); }
  });
  document.getElementById('toggleAudio').addEventListener('click', () => {
    if (localStream) { isAudioOn = !isAudioOn; localStream.getAudioTracks().forEach(t=>t.enabled=isAudioOn); document.getElementById('toggleAudio').classList.toggle('muted',!isAudioOn); }
  });
  document.getElementById('copyLink').addEventListener('click', () => { document.getElementById('inviteLink').select(); document.execCommand('copy'); });

  function initiateCall() {
    if (!currentOtherId) { alert('Select a conversation first'); return; }
    const fd = new FormData(); fd.append('action','initiate_call'); fd.append('receiver_id',currentOtherId);
    fetch('api/video_calls.php',{method:'POST',body:fd}).then(r=>r.json()).then(d => {
      if (d && d.success) { currentCallId = d.call_id; startAsCaller(); }
      else alert('Failed to initiate call: '+(d&&d.error||'Unknown'));
    }).catch(e=>alert('Error: '+e.message));
  }

  async function startAsCaller() {
    videoModal.classList.add('open');
    document.getElementById('inviteLink').value = `${location.origin}/video_call.php?call=${currentCallId}`;
    try { localStream = await navigator.mediaDevices.getUserMedia({video:true,audio:true}); document.getElementById('localVideo').srcObject = localStream; }
    catch(e) { alert('Camera/mic access denied'); return; }
    pc = new RTCPeerConnection({iceServers:[{urls:'stun:stun.l.google.com:19302'}]});
    localStream.getTracks().forEach(t=>pc.addTrack(t,localStream));
    pc.ontrack = e => { document.getElementById('remoteVideo').srcObject = e.streams[0]; };
    pc.onicecandidate = e => { if(e.candidate){ const fd=new FormData(); fd.append('action','post_candidate'); fd.append('call_id',currentCallId); fd.append('candidate',JSON.stringify(e.candidate)); fetch('api/video_calls.php',{method:'POST',body:fd}); } };
    const offer = await pc.createOffer(); await pc.setLocalDescription(offer);
    const fd=new FormData(); fd.append('action','post_offer'); fd.append('call_id',currentCallId); fd.append('sdp',JSON.stringify(offer)); await fetch('api/video_calls.php',{method:'POST',body:fd});
    const pa = setInterval(async()=>{ const r=await fetch(`api/video_calls.php?action=get_answer&call_id=${currentCallId}`); const d=await r.json(); if(d.sdp&&!pc.currentRemoteDescription){ await pc.setRemoteDescription(JSON.parse(d.sdp)); clearInterval(pa); } },1500);
    const pc2 = setInterval(async()=>{ const r=await fetch(`api/video_calls.php?action=get_candidates&call_id=${currentCallId}&after_id=${candidatesAfterId}`); const d=await r.json(); (d.candidates||[]).forEach(async row=>{ candidatesAfterId=row.id; try{await pc.addIceCandidate(JSON.parse(row.payload));}catch(e){} }); },1500);
    window.__vcPolls=[pa,pc2];
  }

  function endCall() {
    if (currentCallId) { const fd=new FormData(); fd.append('action','end_call'); fd.append('call_id',currentCallId); fetch('api/video_calls.php',{method:'POST',body:fd}).catch(()=>{}); }
    if (localStream) { localStream.getTracks().forEach(t=>t.stop()); localStream=null; }
    if (pc) { try{pc.close();}catch(e){} pc=null; }
    (window.__vcPolls||[]).forEach(p=>clearInterval(p)); window.__vcPolls=[];
    videoModal.classList.remove('open');
    currentCallId=null; isVideoOn=true; isAudioOn=true;
    document.getElementById('toggleVideo').classList.remove('muted');
    document.getElementById('toggleAudio').classList.remove('muted');
  }

  // Poll incoming calls
  setInterval(async()=>{
    try { const r=await fetch('api/video_calls.php?action=poll_incoming'); const d=await r.json(); if(d&&d.call&&d.offer&&!pc&&!activeIncomingCallId){ activeIncomingCallId=d.call.id; currentCallId=d.call.id; videoModal.classList.add('open'); document.getElementById('inviteLink').value=`${location.origin}/video_call.php?call=${currentCallId}`; try{ localStream=await navigator.mediaDevices.getUserMedia({video:true,audio:true}); document.getElementById('localVideo').srcObject=localStream; }catch(e){return;} pc=new RTCPeerConnection({iceServers:[{urls:'stun:stun.l.google.com:19302'}]}); localStream.getTracks().forEach(t=>pc.addTrack(t,localStream)); pc.ontrack=e=>{document.getElementById('remoteVideo').srcObject=e.streams[0];}; pc.onicecandidate=e=>{if(e.candidate){const fd=new FormData();fd.append('action','post_candidate');fd.append('call_id',currentCallId);fd.append('candidate',JSON.stringify(e.candidate));fetch('api/video_calls.php',{method:'POST',body:fd});}}; await pc.setRemoteDescription(JSON.parse(d.offer)); const ans=await pc.createAnswer(); await pc.setLocalDescription(ans); const fd=new FormData();fd.append('action','post_answer');fd.append('call_id',currentCallId);fd.append('sdp',JSON.stringify(ans));await fetch('api/video_calls.php',{method:'POST',body:fd}); } }catch(e){}
  }, 2000);

  // Online status
  window.addEventListener('load',  () => { const fd=new FormData();fd.append('action','update_user_status');fd.append('is_online',1);fd.append('status_message','Available');fetch('api/video_calls.php',{method:'POST',body:fd}).catch(()=>{}); });
  window.addEventListener('beforeunload', () => { const fd=new FormData();fd.append('action','update_user_status');fd.append('is_online',0);fd.append('status_message','Offline');fetch('api/video_calls.php',{method:'POST',body:fd}).catch(()=>{}); });
</script>
</body>
</html>
