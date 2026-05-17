<<<<<<< HEAD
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
=======
<?php 
session_start();
require_once 'config/database.php';
require_once 'config/functions.php';

// Check if user is logged in
requireLogin();

$db = new Database();
$userId = $_SESSION['user_id'];

// Get user information
$userSql = "SELECT * FROM users WHERE id = ?";
$user = $db->fetchOne($userSql, [$userId]);

if (!$user) {
    setMessage('error', 'User not found');
    redirect('0.1.php');
}

// Update user online status
updateUserOnlineStatus($userId, true, 'Available', $db);

// Get conversations
$conversations = getConversations($userId, $db);

// Get online users for new conversation
$onlineUsers = getOnlineUsers($db, $userId);

// Get unread message count
$unreadCount = getUnreadMessageCount($userId, $db);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Messages</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #1a252f;
            --light-bg: #ecf0f1;
            --dark-text: #2d3748;
            --light-text: #f7fafc;
            --available-color: #28a745;
            --borrowed-color: #dc3545;
            --processing-color: #ffc107;
            --unread-color: #e3f2fd;
            --online-color: #28a745;
            --offline-color: #6c757d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        .container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: var(--light-text);
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }
        
        .sidebar-header {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .user-profile {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: #ecf0f1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
            color: var(--primary-color);
            font-size: 30px;
        }
        
        .user-info {
            text-align: center;
        }
        
        .user-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .user-role {
            font-size: 0.9rem;
            opacity: 0.8;
        }
        
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 0;
        }
        
        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--light-text);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .nav-item:hover, .nav-item.active {
            background-color: var(--secondary-color);
        }
        
        .nav-item i {
            margin-right: 10px;
            font-size: 18px;
        }
        
        .unread-badge {
            background-color: var(--borrowed-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            margin-left: auto;
        }
        
        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .page-title {
            color: white;
            background-color: var(--primary-color);
            padding: 15px;
            width: 80%;
            text-align: center;
            margin: 20px 0;
            border-radius: 5px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        /* Messages Container */
        .messages-container {
            width: 80%;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
            display: flex;
            height: 70vh;
        }

        /* Conversations List */
        .conversations-list {
            width: 35%;
            border-right: 1px solid #eee;
            overflow-y: auto;
        }

        .conversations-header {
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .conversations-header h3 {
            color: var(--primary-color);
        }

        .new-conversation-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-conversations {
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
        }

        .search-input {
            width: 100%;
            padding: 8px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .conversation-item {
            display: flex;
            padding: 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .conversation-item:hover {
            background-color: #f9f9f9;
        }

        .conversation-item.active {
            background-color: var(--unread-color);
        }

        .conversation-item.unread {
            background-color: var(--unread-color);
        }

        .conversation-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 20px;
            margin-right: 15px;
            flex-shrink: 0;
            position: relative;
        }

        .online-indicator {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid white;
        }

        .online-indicator.online {
            background-color: var(--online-color);
        }

        .online-indicator.offline {
            background-color: var(--offline-color);
        }

        .conversation-details {
            flex: 1;
            overflow: hidden;
        }

        .conversation-top {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }

        .conversation-name {
            font-weight: bold;
            color: var(--primary-color);
        }

        .conversation-time {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .conversation-preview {
            font-size: 0.9rem;
            color: #6c757d;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .unread-count {
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            margin-left: 10px;
            flex-shrink: 0;
        }

        /* Conversation View */
        .conversation-view {
            width: 65%;
            display: flex;
            flex-direction: column;
        }

        .conversation-header {
            padding: 15px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .conversation-header-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 18px;
            margin-right: 15px;
            position: relative;
        }

        .conversation-header-details {
            flex: 1;
        }

        .conversation-header-name {
            font-weight: bold;
            color: var(--primary-color);
        }

        .conversation-header-status {
            font-size: 0.8rem;
            color: #6c757d;
        }

        .video-call-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            margin-left: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .video-call-btn:hover {
            background: var(--secondary-color);
        }

        .conversation-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .message {
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 18px;
            margin-bottom: 15px;
            position: relative;
        }

        .message-incoming {
            align-self: flex-start;
            background-color: #f0f2f5;
            color: var(--dark-text);
        }

        .message-outgoing {
            align-self: flex-end;
            background-color: var(--primary-color);
            color: white;
        }

        .message-time {
            font-size: 0.7rem;
            margin-top: 5px;
            text-align: right;
            opacity: 0.7;
        }

        .conversation-compose {
            padding: 15px;
            border-top: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .message-input {
            flex: 1;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            margin-right: 10px;
            resize: none;
            height: 40px;
            font-family: Arial, sans-serif;
        }

        .send-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* New Message Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            display: none;
        }

        .modal {
            background-color: white;
            border-radius: 10px;
            width: 400px;
            max-width: 90%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            padding: 15px;
            background-color: var(--primary-color);
            color: white;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-form .form-group {
            margin-bottom: 15px;
        }

        .modal-form .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }

        .modal-form .form-input,
        .modal-form .form-textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: Arial, sans-serif;
        }

        .modal-form .form-textarea {
            min-height: 100px;
            resize: vertical;
        }

        .modal-footer {
            padding: 15px;
            border-top: 1px solid #eee;
            text-align: right;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
            margin-right: 10px;
        }

        /* Video Call Styles */
        .video-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 15px;
        }

        .video-feed {
            width: 300px;
            height: 225px;
            background-color: #000;
            border-radius: 8px;
            overflow: hidden;
        }

        .video-feed video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .control-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: none;
            background-color: var(--primary-color);
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .control-btn.end-call {
            background-color: #dc3545;
        }

        .control-btn.muted {
            background-color: #6c757d;
        }

        .invite-section {
            margin-top: 15px;
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 8px;
            width: 100%;
        }

        .invite-input {
            display: flex;
            gap: 10px;
        }

        .invite-input input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .invite-btn {
            padding: 8px 12px;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .no-conversations {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }

        .no-conversations i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #ddd;
        }

        .user-list-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .user-list-item:hover {
            background-color: #f9f9f9;
        }

        .user-list-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 16px;
            margin-right: 15px;
            position: relative;
        }

        .user-list-details {
            flex: 1;
        }

        .user-list-name {
            font-weight: bold;
            color: var(--primary-color);
        }

        .user-list-status {
            font-size: 0.8rem;
            color: #6c757d;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .messages-container {
                width: 90%;
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 10px 0;
            }
            
            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                padding: 10px 0;
            }
            
            .nav-item {
                padding: 10px 15px;
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .messages-container {
                width: 100%;
                flex-direction: column;
                height: auto;
            }
            
            .conversations-list, .conversation-view {
                width: 100%;
            }
            
            .conversation-view {
                height: 500px;
            }
            
            .video-container {
                flex-direction: column;
            }
            
            .video-feed {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= htmlspecialchars($user['fullname']) ?></div>
                        <div class="user-role">Library Member</div>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                 <a href="1.userdashboard.php" class="nav-item">
                    <i class="fas fa-home"></i> Dashboard
                </a>

                <a href="2.account.php" class="nav-item">
                    <i class="fas fa-bookmark"></i> Account
                </a> 

                <a href="3.list.php" class="nav-item">
                    <i class="fas fa-book"></i> Books
                </a>
            
                <a href="4.messages.php" class="nav-item active">
                    <i class="fas fa-envelope"></i> Messages
                    <?php if ($unreadCount > 0): ?>
                        <span class="unread-badge"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </a>
                <a href="5.history.php" class="nav-item">
                    <i class="fas fa-history"></i> Activity History
                </a>

                 <a href="logout.php" class="nav-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h2 class="page-title">MESSAGES</h2>

            <!-- Messages Container -->
            <div class="messages-container">
                <!-- Conversations List -->
                <div class="conversations-list">
                    <div class="conversations-header">
                        <h3>Conversations</h3>
                        <button class="new-conversation-btn" id="newMessageBtn">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <div class="search-conversations">
                        <input type="text" class="search-input" id="searchConversations" placeholder="Search conversations...">
                    </div>
                    <div id="conversationsList">
                        <?php if (empty($conversations)): ?>
                            <div class="no-conversations">
                                <i class="fas fa-comments"></i>
                                <p>No conversations yet</p>
                                <p>Start a new conversation to begin chatting!</p>
                        </div>
                        <?php else: ?>
                            <?php foreach ($conversations as $conv): ?>
                                <div class="conversation-item" data-conversation-id="<?= $conv['conversation_id'] ?>" data-other-user-id="<?= $conv['other_user_id'] ?>">
                        <div class="conversation-avatar">
                            <i class="fas fa-user"></i>
                                        <div class="online-indicator <?= $conv['is_online'] ? 'online' : 'offline' ?>"></div>
                        </div>
                        <div class="conversation-details">
                            <div class="conversation-top">
                                            <span class="conversation-name"><?= htmlspecialchars($conv['other_user_name']) ?></span>
                                            <span class="conversation-time"><?= $conv['last_message_time'] ? date('M j, g:i A', strtotime($conv['last_message_time'])) : '' ?></span>
                            </div>
                                        <div class="conversation-preview"><?= htmlspecialchars($conv['last_message'] ?: 'No messages yet') ?></div>
                        </div>
                                    <?php if ($conv['unread_count'] > 0): ?>
                                        <div class="unread-count"><?= $conv['unread_count'] ?></div>
                                    <?php endif; ?>
                    </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Conversation View -->
                <div class="conversation-view">
                    <div class="conversation-header" id="conversationHeader" style="display: none;">
                        <div class="conversation-header-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="conversation-header-details">
                            <div class="conversation-header-name" id="conversationHeaderName">Select a conversation</div>
                            <div class="conversation-header-status" id="conversationHeaderStatus">Choose someone to chat with</div>
                        </div>
                        <button class="video-call-btn" id="videoCallBtn" title="Start Video Call" style="display: none;">
                            <i class="fas fa-video"></i>
                        </button>
                    </div>
                    <div class="conversation-messages" id="messageContainer">
                        <div class="no-conversations">
                            <i class="fas fa-comments"></i>
                            <p>Select a conversation to start messaging</p>
                        </div>
                        </div>
                    <div class="conversation-compose" id="conversationCompose" style="display: none;">
                        <textarea class="message-input" id="messageInput" placeholder="Type your message..."></textarea>
                        <button class="send-btn" id="sendMessageBtn">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Message Modal -->
    <div class="modal-overlay" id="newMessageModal">
        <div class="modal">
            <div class="modal-header">
                <h3>New Message</h3>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
                    <div class="form-group">
                    <label class="form-label">Search Users:</label>
                    <input type="text" class="form-input" id="userSearch" placeholder="Search by name or username...">
                    </div>
                <div id="userList" style="max-height: 300px; overflow-y: auto;">
                    <?php if (is_array($onlineUsers) && !empty($onlineUsers)): ?>
                        <?php foreach ($onlineUsers as $onlineUser): ?>
                            <div class="user-list-item" data-user-id="<?= $onlineUser['id'] ?>" data-user-name="<?= htmlspecialchars($onlineUser['fullname']) ?>">
                                <div class="user-list-avatar">
                                    <i class="fas fa-user"></i>
                                    <div class="online-indicator <?= $onlineUser['is_online'] ? 'online' : 'offline' ?>"></div>
                    </div>
                                <div class="user-list-details">
                                    <div class="user-list-name"><?= htmlspecialchars($onlineUser['fullname']) ?></div>
                                    <div class="user-list-status"><?= $onlineUser['is_online'] ? 'Online' : 'Offline' ?></div>
            </div>
            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; padding: 20px; color: #6c757d;">
                            <i class="fas fa-users" style="font-size: 24px; margin-bottom: 10px; opacity: 0.5;"></i>
                            <p>No users found. Try searching for a specific user.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Video Call Modal -->
    <div class="modal-overlay" id="videoCallModal">
        <div class="modal" style="width: 700px; max-width: 95%;">
            <div class="modal-header">
                <h3 id="videoCallTitle">Video Call</h3>
                <button class="modal-close" id="closeVideoCall">&times;</button>
            </div>
            <div class="modal-body">
                <div class="video-container" id="videoContainer">
                    <div class="video-feed">
                        <video id="localVideo" autoplay playsinline muted></video>
                    </div>
                    <div class="video-feed">
                        <video id="remoteVideo" autoplay playsinline></video>
                    </div>
                </div>
                
                <div class="video-controls">
                    <button class="control-btn" id="toggleVideo">
                        <i class="fas fa-video"></i>
                    </button>
                    <button class="control-btn" id="toggleAudio">
                        <i class="fas fa-microphone"></i>
                    </button>
                    <button class="control-btn end-call" id="endCall">
                        <i class="fas fa-phone"></i>
                    </button>
                </div>
                
                <div class="invite-section">
                    <h4>Invite others to join:</h4>
                    <div class="invite-input">
                        <input type="text" id="inviteLink" readonly>
                        <button class="invite-btn" id="copyInviteLink">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Global variables
        let currentConversationId = null;
        let currentOtherUserId = null;
        let localStream = null;
        let isVideoEnabled = true;
        let isAudioEnabled = true;
        let currentCallId = null;

        // Initialize the messaging system
        document.addEventListener('DOMContentLoaded', function() {
            initializeMessaging();
            initializeVideoCalling();
            startIncomingCallWatcher();
        });

        function initializeMessaging() {
            // Conversation switching
            const conversationItems = document.querySelectorAll('.conversation-item');
            conversationItems.forEach(item => {
                item.addEventListener('click', function() {
                    selectConversation(this);
                });
            });

            // Send message functionality
        const sendMessageBtn = document.getElementById('sendMessageBtn');
            const messageInput = document.getElementById('messageInput');

            sendMessageBtn.addEventListener('click', sendMessage);
            messageInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            // New message modal
            const newMessageBtn = document.getElementById('newMessageBtn');
            const newMessageModal = document.getElementById('newMessageModal');
            const closeModal = document.getElementById('closeModal');

            newMessageBtn.addEventListener('click', () => {
                newMessageModal.style.display = 'flex';
            });

            closeModal.addEventListener('click', () => {
                newMessageModal.style.display = 'none';
            });

            // User search
            const userSearch = document.getElementById('userSearch');
            userSearch.addEventListener('input', searchUsers);

            // User selection
            const userListItems = document.querySelectorAll('.user-list-item');
            userListItems.forEach(item => {
                item.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const userName = this.dataset.userName;
                    startConversation(userId, userName);
                });
            });

            // Search conversations
            const searchConversations = document.getElementById('searchConversations');
            searchConversations.addEventListener('input', filterConversations);
        }

        function selectConversation(conversationElement) {
            // Remove active class from all items
            document.querySelectorAll('.conversation-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Add active class to clicked item
            conversationElement.classList.add('active');
            
            // Get conversation data
            currentConversationId = conversationElement.dataset.conversationId;
            currentOtherUserId = conversationElement.dataset.otherUserId;
            
            // Update conversation header
            const conversationName = conversationElement.querySelector('.conversation-name').textContent;
            const conversationHeader = document.getElementById('conversationHeader');
            const conversationHeaderName = document.getElementById('conversationHeaderName');
            const conversationHeaderStatus = document.getElementById('conversationHeaderStatus');
            const videoCallBtn = document.getElementById('videoCallBtn');
            const conversationCompose = document.getElementById('conversationCompose');
            
            conversationHeader.style.display = 'flex';
            conversationCompose.style.display = 'flex';
            videoCallBtn.style.display = 'flex';
            
            conversationHeaderName.textContent = conversationName;
            conversationHeaderStatus.textContent = "Loading...";
            
            // Load messages
            loadMessages(currentOtherUserId);
        }

        function loadMessages(otherUserId) {
            fetch(`api/messaging.php?action=get_messages&other_user_id=${otherUserId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.messages) {
                        displayMessages(data.messages);
                    }
                })
                .catch(error => {
                    console.error('Error loading messages:', error);
                });
        }

        function displayMessages(messages) {
        const messageContainer = document.getElementById('messageContainer');
            messageContainer.innerHTML = '';
            
            if (messages.length === 0) {
                messageContainer.innerHTML = '<div class="no-conversations"><i class="fas fa-comments"></i><p>No messages yet. Start the conversation!</p></div>';
                return;
            }
            
            messages.forEach(message => {
            const messageDiv = document.createElement('div');
                const isOutgoing = message.sender_id == <?= $userId ?>;
            messageDiv.className = `message ${isOutgoing ? 'message-outgoing' : 'message-incoming'}`;
            
                const timeString = new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
            
            messageDiv.innerHTML = `
                    <div class="message-text">${message.message}</div>
                <div class="message-time">${timeString}</div>
            `;
            
            messageContainer.appendChild(messageDiv);
            });
            
            messageContainer.scrollTop = messageContainer.scrollHeight;
        }
        
        function sendMessage() {
            const messageInput = document.getElementById('messageInput');
            const sendBtn = document.getElementById('sendMessageBtn');
            const message = messageInput.value.trim();
            if (!message || !currentOtherUserId) return;
            
            // Optimistic UI: render immediately
            const container = document.getElementById('messageContainer');
            const placeholder = container.querySelector('.no-conversations');
            if (placeholder) placeholder.remove();
            const tempDiv = document.createElement('div');
            tempDiv.className = 'message message-outgoing';
            const nowStr = new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'});
            tempDiv.innerHTML = `
                <div class="message-text">${message}</div>
                <div class="message-time">${nowStr}</div>
            `;
            container.appendChild(tempDiv);
            container.scrollTop = container.scrollHeight;
            messageInput.value = '';
            sendBtn.disabled = true;
            
            const formData = new FormData();
            formData.append('action', 'send_message');
            formData.append('recipient_id', currentOtherUserId);
            formData.append('message', message);
            
            fetch('api/messaging.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (!data || !data.success) {
                    alert('Failed to send message' + (data && data.error ? `: ${data.error}` : ''));
                    // rollback UI if needed
                    tempDiv.remove();
                } else {
                    // Optionally refresh to ensure ordering
                    loadMessages(currentOtherUserId);
                }
            })
            .catch(err => {
                console.error('send error', err);
                tempDiv.remove();
                alert('Failed to send message');
            })
            .finally(() => { sendBtn.disabled = false; });
        }

        function searchUsers() {
            const query = document.getElementById('userSearch').value;
            if (query.length < 2) return;
            
            fetch(`api/messaging.php?action=search_users&q=${encodeURIComponent(query)}`)
                .then(response => response.json())
                .then(data => {
                    displayUserSearchResults(data.users);
                })
                .catch(error => {
                    console.error('Error searching users:', error);
                });
        }

        function displayUserSearchResults(users) {
            const userList = document.getElementById('userList');
            userList.innerHTML = '';
            
            users.forEach(user => {
                const userDiv = document.createElement('div');
                userDiv.className = 'user-list-item';
                userDiv.dataset.userId = user.id;
                userDiv.dataset.userName = user.fullname;
                
                userDiv.innerHTML = `
                    <div class="user-list-avatar">
                        <i class="fas fa-user"></i>
                        <div class="online-indicator ${user.is_online ? 'online' : 'offline'}"></div>
                    </div>
                    <div class="user-list-details">
                        <div class="user-list-name">${user.fullname}</div>
                        <div class="user-list-status">${user.is_online ? 'Online' : 'Offline'}</div>
                    </div>
                `;
                
                userDiv.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const userName = this.dataset.userName;
                    startConversation(userId, userName);
                });
                
                userList.appendChild(userDiv);
            });
        }

        function startConversation(userId, userName) {
            const formData = new FormData();
            formData.append('action', 'start_conversation');
            formData.append('other_user_id', userId);
            
            fetch('api/messaging.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.conversation_id) {
                    // Close modal
                    document.getElementById('newMessageModal').style.display = 'none';
                    
                    // Find or create conversation item
                    let conversationItem = document.querySelector(`[data-other-user-id="${userId}"]`);
                    if (!conversationItem) {
                        // Create new conversation item
                        conversationItem = createConversationItem(userId, userName, true);
                        document.getElementById('conversationsList').appendChild(conversationItem);
                    }
                    
                    // Select the conversation
                    selectConversation(conversationItem);
                } else {
                    alert('Failed to start conversation: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error starting conversation:', error);
                alert('Failed to start conversation');
            });
        }

        function createConversationItem(userId, userName, isOnline = false) {
            const conversationDiv = document.createElement('div');
            conversationDiv.className = 'conversation-item';
            conversationDiv.dataset.conversationId = 'new';
            conversationDiv.dataset.otherUserId = userId;
            
            conversationDiv.innerHTML = `
                <div class="conversation-avatar">
                    <i class="fas fa-user"></i>
                    <div class="online-indicator ${isOnline ? 'online' : 'offline'}"></div>
                </div>
                <div class="conversation-details">
                    <div class="conversation-top">
                        <span class="conversation-name">${userName}</span>
                        <span class="conversation-time">Now</span>
                    </div>
                    <div class="conversation-preview">No messages yet</div>
                </div>
            `;
            
            conversationDiv.addEventListener('click', function() {
                selectConversation(this);
            });
            
            return conversationDiv;
        }

        function filterConversations() {
            const query = document.getElementById('searchConversations').value.toLowerCase();
            const conversationItems = document.querySelectorAll('.conversation-item');
            
            conversationItems.forEach(item => {
                const userName = item.querySelector('.conversation-name').textContent.toLowerCase();
                const messagePreview = item.querySelector('.conversation-preview').textContent.toLowerCase();
                
                if (userName.includes(query) || messagePreview.includes(query)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        // Video calling functionality (WebRTC + polling signaling)
        function initializeVideoCalling() {
            const videoCallBtn = document.getElementById('videoCallBtn');
            const videoCallModal = document.getElementById('videoCallModal');
            const closeVideoCall = document.getElementById('closeVideoCall');
            const localVideo = document.getElementById('localVideo');
            const remoteVideo = document.getElementById('remoteVideo');
            const toggleVideo = document.getElementById('toggleVideo');
            const toggleAudio = document.getElementById('toggleAudio');
            const endCall = document.getElementById('endCall');
            const copyInviteLink = document.getElementById('copyInviteLink');

            videoCallBtn.addEventListener('click', initiateVideoCall);
            closeVideoCall.addEventListener('click', endVideoCall);
            toggleVideo.addEventListener('click', toggleVideoStream);
            toggleAudio.addEventListener('click', toggleAudioStream);
            endCall.addEventListener('click', endVideoCall);
            copyInviteLink.addEventListener('click', copyInviteLinkToClipboard);
        }

        let pc = null;
        let candidatesAfterId = 0;
        let activeIncomingCallId = null;
        let incomingWatcher = null;

        function startIncomingCallWatcher() {
            // poll for incoming offers for this logged-in user
            incomingWatcher = setInterval(async () => {
                try {
                    const res = await fetch('api/video_calls.php?action=poll_incoming');
                    const data = await res.json();
                    if (data && data.call && data.offer && !pc && !activeIncomingCallId) {
                        activeIncomingCallId = data.call.id;
                        await startVideoCallAsCallee(activeIncomingCallId, JSON.parse(data.offer));
                    }
                } catch (e) { /* ignore */ }
            }, 1500);
        }

        function initiateVideoCall() {
            if (!currentOtherUserId) {
                alert('Please select a conversation first');
                return;
            }
            
            const formData = new FormData();
            formData.append('action', 'initiate_call');
            formData.append('receiver_id', currentOtherUserId);
            
            fetch('api/video_calls.php', {
                method: 'POST',
                body: formData
            })
            .then(async (res) => {
                if (!res.ok) {
                    const txt = await res.text();
                    throw new Error(`HTTP ${res.status}: ${txt}`);
                }
                return res.json();
            })
            .then((data) => {
                if (data && data.success) {
                    currentCallId = data.call_id;
                    startVideoCallAsCaller();
                } else {
                    alert('Failed to initiate call: ' + (data && data.error ? data.error : 'Unknown error'));
                }
            })
            .catch((err) => {
                console.error('Error initiating call:', err);
                alert('Failed to initiate call: ' + (err && err.message ? err.message : 'Network error'));
            });
        }

        async function startVideoCallAsCaller() {
            const videoCallModal = document.getElementById('videoCallModal');
            const videoCallTitle = document.getElementById('videoCallTitle');
            const inviteLink = document.getElementById('inviteLink');
            
            videoCallTitle.textContent = `Video Call - ${document.getElementById('conversationHeaderName').textContent}`;
            inviteLink.value = `${window.location.origin}/video_call.php?call=${currentCallId}`;
            videoCallModal.style.display = 'flex';
            
            try {
                localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
                document.getElementById('localVideo').srcObject = localStream;
            } catch (err) {
                console.error('Error accessing camera/microphone:', err);
                alert('Unable to access camera/microphone. Please allow permissions.');
                return;
            }

            pc = new RTCPeerConnection({ iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] });
            localStream.getTracks().forEach(t => pc.addTrack(t, localStream));
            pc.ontrack = (e) => { remoteVideo.srcObject = e.streams[0]; };
            pc.onicecandidate = (e) => {
                if (e.candidate) {
                    const fd = new FormData();
                    fd.append('action', 'post_candidate');
                    fd.append('call_id', currentCallId);
                    fd.append('candidate', JSON.stringify(e.candidate));
                    fetch('api/video_calls.php', { method: 'POST', body: fd });
                }
            };

            const offer = await pc.createOffer();
            await pc.setLocalDescription(offer);

            const fd = new FormData();
            fd.append('action', 'post_offer');
            fd.append('call_id', currentCallId);
            fd.append('sdp', JSON.stringify(offer));
            await fetch('api/video_calls.php', { method: 'POST', body: fd });

            // Poll for answer and ICE
            const pollAnswer = setInterval(async () => {
                const res = await fetch(`api/video_calls.php?action=get_answer&call_id=${currentCallId}`);
                const data = await res.json();
                if (data.sdp && !pc.currentRemoteDescription) {
                    await pc.setRemoteDescription(JSON.parse(data.sdp));
                    clearInterval(pollAnswer);
                }
            }, 1500);

            const pollCandidates = setInterval(async () => {
                const res = await fetch(`api/video_calls.php?action=get_candidates&call_id=${currentCallId}&after_id=${candidatesAfterId}`);
                const data = await res.json();
                (data.candidates || []).forEach(async row => {
                    candidatesAfterId = row.id;
                    try { await pc.addIceCandidate(JSON.parse(row.payload)); } catch(e) { console.warn(e); }
                });
            }, 1500);
            // Track to cleanup
            window.__vcPolls = [pollAnswer, pollCandidates];
        }

        async function startVideoCallAsCallee(incomingCallId, offer) {
            const videoCallModal = document.getElementById('videoCallModal');
            const videoCallTitle = document.getElementById('videoCallTitle');
            const inviteLink = document.getElementById('inviteLink');
            currentCallId = incomingCallId;
            videoCallTitle.textContent = `Video Call - ${document.getElementById('conversationHeaderName').textContent}`;
            inviteLink.value = `${window.location.origin}/video_call.php?call=${currentCallId}`;
            videoCallModal.style.display = 'flex';

            try {
                localStream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
                document.getElementById('localVideo').srcObject = localStream;
            } catch (err) { alert('Unable to access camera/microphone.'); return; }

            pc = new RTCPeerConnection({ iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] });
            localStream.getTracks().forEach(t => pc.addTrack(t, localStream));
            pc.ontrack = (e) => { remoteVideo.srcObject = e.streams[0]; };
            pc.onicecandidate = (e) => {
                if (e.candidate) {
                    const fd = new FormData();
                    fd.append('action', 'post_candidate');
                    fd.append('call_id', currentCallId);
                    fd.append('candidate', JSON.stringify(e.candidate));
                    fetch('api/video_calls.php', { method: 'POST', body: fd });
                }
            };

            await pc.setRemoteDescription(offer);
            const answer = await pc.createAnswer();
            await pc.setLocalDescription(answer);
            const fd = new FormData();
            fd.append('action', 'post_answer');
            fd.append('call_id', currentCallId);
            fd.append('sdp', JSON.stringify(answer));
            await fetch('api/video_calls.php', { method: 'POST', body: fd });

            // Poll remote ICE from caller
            const pollCandidates = setInterval(async () => {
                const res = await fetch(`api/video_calls.php?action=get_candidates&call_id=${currentCallId}&after_id=${candidatesAfterId}`);
                const data = await res.json();
                (data.candidates || []).forEach(async row => {
                    candidatesAfterId = row.id;
                    try { await pc.addIceCandidate(JSON.parse(row.payload)); } catch(e) { console.warn(e); }
                });
            }, 1500);
            window.__vcPolls = [pollCandidates];
        }

        function toggleVideoStream() {
            if (localStream) {
                const videoTracks = localStream.getVideoTracks();
                if (videoTracks.length > 0) {
                    isVideoEnabled = !isVideoEnabled;
                    videoTracks[0].enabled = isVideoEnabled;
                    document.getElementById('toggleVideo').classList.toggle('muted', !isVideoEnabled);
                }
            }
        }
        
        function toggleAudioStream() {
            if (localStream) {
                const audioTracks = localStream.getAudioTracks();
                if (audioTracks.length > 0) {
                    isAudioEnabled = !isAudioEnabled;
                    audioTracks[0].enabled = isAudioEnabled;
                    document.getElementById('toggleAudio').classList.toggle('muted', !isAudioEnabled);
                }
            }
        }

        function endVideoCall() {
            if (currentCallId) {
                const formData = new FormData();
                formData.append('action', 'end_call');
                formData.append('call_id', currentCallId);
                
                fetch('api/video_calls.php', {
                    method: 'POST',
                    body: formData
                })
                .catch(error => console.error('Error ending call:', error));
            }
            
            if (localStream) {
                localStream.getTracks().forEach(track => track.stop());
                localStream = null;
            }
            if (pc) { try { pc.close(); } catch(e){} pc = null; }
            if (window.__vcPolls) { window.__vcPolls.forEach(p=>clearInterval(p)); window.__vcPolls=[]; }
            activeIncomingCallId = null;
            
            document.getElementById('videoCallModal').style.display = 'none';
            currentCallId = null;
            isVideoEnabled = true;
            isAudioEnabled = true;
            document.getElementById('toggleVideo').classList.remove('muted');
            document.getElementById('toggleAudio').classList.remove('muted');
        }

        function copyInviteLinkToClipboard() {
            const inviteLink = document.getElementById('inviteLink');
            inviteLink.select();
            document.execCommand('copy');
            alert('Invite link copied to clipboard!');
        }

        // Update user status when page loads and before unload
        window.addEventListener('load', function() {
            updateUserStatus(true);
        });

        window.addEventListener('beforeunload', function() {
            updateUserStatus(false);
        });

        function updateUserStatus(isOnline) {
            const formData = new FormData();
            formData.append('action', 'update_user_status');
            formData.append('is_online', isOnline);
            formData.append('status_message', 'Available');
            
            fetch('api/video_calls.php', {
                method: 'POST',
                body: formData
            })
            .catch(error => console.error('Error updating user status:', error));
        }
    </script>
</body>
</html>
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
