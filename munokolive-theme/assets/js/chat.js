(function () {
  'use strict';
  var cfg = window.mkChatConfig || {};
  var SUPABASE_URL = cfg.url;
  var SUPABASE_KEY = cfg.key;
  var FALLBACK_AVATAR = cfg.avatarFallback || '';
  var VAPID_PUBLIC = cfg.vapidPublic || '';
  var SW_URL = cfg.swUrl || '/mk-sw.js';
  var S = (cfg.strings || {});

  var container = document.getElementById('mk-chat');
  if (!container) return;
  if (!window.supabase) { container.innerHTML = '<p class="mk-chat-empty">Supabase SDK non chargé.</p>'; return; }

  var client = window.supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

  var ROOMS = [
    { slug: 'musicien', label: 'Musicien & instrumentiste' },
    { slug: 'chantre', label: 'Chantres' },
    { slug: 'homme_de_dieu', label: 'Hommes de Dieu' },
    { slug: 'partenaire', label: 'Partenaires' }
  ];
  var CAT_LABEL = { musicien: 'Musicien & instrumentiste', chantre: 'Chantre', homme_de_dieu: 'Homme de Dieu', partenaire: 'Partenaire' };
  function isProfileComplete(p) { return !!(p && p.first_name && p.last_name && p.category); }

  var state = {
    session: null,
    profile: null,
    view: 'auth', // auth | pending | blocked | chat
    room: 'musicien',
    messages: [],
    dms: [], // direct messages for active DM
    dmPartner: null,
    mode: 'room', // room | dm
    members: [],
    online: {},
    myLocation: null, // userId -> meta
    typing: {},
    channel: null,
    presence: null,
    globalPresence: null,
    dmChannel: null,
    memberFilter: 'all',
    memberSearch: '',
    memberCard: null,
    adminTab: 'pending',
    pushEnabled: false,
    adminUsers: [],
    pendingUsers: []
  };

  // ---------- helpers ----------
  function avatarUrl(p) { if (p && p.avatar_url) return p.avatar_url; return FALLBACK_AVATAR; }
  function fullName(p) { if (!p) return ''; return (((p.first_name || '') + ' ' + (p.last_name || '')).trim()) || (p.email || ''); }
  function esc(s) { return (s || '').replace(/[&<>\"']/g, function (c) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]; }); }
  function timeStr(iso) { var d = new Date(iso); return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }); }
  function dateStr(iso) { var d = new Date(iso); return d.toLocaleDateString(); }
  function isAdmin() { return state.profile && (state.profile.role === 'admin'); }
  function isMod() { return state.profile && (state.profile.role === 'admin' || state.profile.role === 'moderator'); }
  function isApproved() { return state.profile && state.profile.status === 'approved'; }

  function urlBase64ToUint8Array(base64String) {
    var padding = '='.repeat((4 - base64String.length % 4) % 4);
    var base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    var raw = window.atob(base64);
    var arr = new Uint8Array(raw.length);
    for (var i = 0; i < raw.length; ++i) arr[i] = raw.charCodeAt(i);
    return arr;
  }

  // ---------- render dispatcher ----------
  function render() {
    if (!state.session) { renderAuth(); return; }
    if (!state.profile) { renderAuth(); return; }
    if (state.profile.status === 'pending') { renderPending(); return; }
    if (state.profile.status === 'blocked') { renderBlocked(); return; }
    if (state.view === 'profile') { renderProfile(); return; }
    if (state.view === 'member' && state.memberCard) { renderMemberCard(); return; }
    if (state.view === 'admin') { renderAdmin(); return; }
    renderMessenger();
  }

  // ---------- AUTH ----------
  function renderAuth() {
    var html = '';
    html += '<div class="mk-chat-card mk-chat-auth mk-auth-card">';
    html += '<div class="mk-auth-logo"><span class="mk-bubble"></span><span class="mk-bubble"></span><span class="mk-bubble"></span></div>';
    html += '<h2>Tchat membres Munokolive</h2>';
    html += '<p class="mk-auth-sub">Rejoignez la communauté des musiciens, chantres, hommes de Dieu et partenaires.</p>';
    html += '<div class="mk-chat-tabs-auth">';
    html += '<button type="button" data-tab="login" class="is-active">Connexion</button>';
    html += '<button type="button" data-tab="signup">Inscription</button>';
    html += '</div>';
    html += '<div id="mk-auth-login">';
    html += '<div class="mk-social-login">';
    html += '<button type="button" id="mk-google-btn" class="mk-social-btn mk-social-google"><span class="mk-soc-icon">G</span> Continuer avec Google</button>';
    html += '</div>';
    html += '<div class="mk-auth-divider"><span>ou par e-mail</span></div>';
    html += '<div class="field"><label>E-mail</label><input type="email" id="mk-login-email" autocomplete="email"></div>';
    html += '<div class="field"><label>Mot de passe</label><input type="password" id="mk-login-pwd" autocomplete="current-password"></div>';
    html += '<button class="submit" id="mk-login-btn">Se connecter</button>';
    html += '<div class="err" id="mk-login-err"></div>';
    html += '<div style="margin-top:.8rem;text-align:center"><button type="button" id="mk-magic-btn" style="background:none;border:none;color:#0A1E82;text-decoration:underline;cursor:pointer;font-size:.85rem">Recevoir un lien de connexion par e-mail (1 clic)</button></div>';
    html += '<div class="ok" id="mk-magic-ok"></div>';
    html += '</div>';
    html += '<div id="mk-auth-signup" style="display:none">';
    html += '<div class="row"><div class="field"><label>Prénom *</label><input id="mk-su-first"></div><div class="field"><label>Nom</label><input id="mk-su-last"></div></div>';
    html += '<div class="field"><label>E-mail *</label><input type="email" id="mk-su-email"></div>';
    html += '<div class="field"><label>Mot de passe *</label><input type="password" id="mk-su-pwd"></div>';
    html += '<div class="field"><label>Catégorie</label><select id="mk-su-cat">';
    ROOMS.forEach(function (r) { html += '<option value="' + r.slug + '">' + esc(r.label) + '</option>'; });
    html += '</select></div>';
    html += '<div class="field"><label>Sexe</label><select id="mk-su-gender"><option value="">—</option><option value="homme">Homme</option><option value="femme">Femme</option></select></div>';
    html += '<div class="field"><label>Nom de l’église</label><input id="mk-su-church" placeholder="Votre église"></div>';
    html += '<div class="field"><label>Métier / profession</label><input id="mk-su-prof"></div>';
    html += '<div class="row"><div class="field"><label>Commune</label><input id="mk-su-commune"></div><div class="field"><label>Quartier</label><input id="mk-su-quartier"></div></div>';
    html += '<div class="field"><label>Photo de profil (optionnel)</label><input type="file" id="mk-su-avatar" accept="image/*"></div>';
    html += '<div class="field"><label>Présentation (optionnel)</label><textarea id="mk-su-bio" rows="2"></textarea></div>';
    html += '<button class="submit" id="mk-signup-btn">Créer mon compte</button>';
    html += '<div class="err" id="mk-signup-err"></div><div class="ok" id="mk-signup-ok"></div>';
    html += '</div>';
    html += '</div>';
    container.innerHTML = html;

    container.querySelectorAll('.mk-chat-tabs-auth button').forEach(function (btn) {
      btn.addEventListener('click', function () {
        container.querySelectorAll('.mk-chat-tabs-auth button').forEach(function (b) { b.classList.remove('is-active'); });
        btn.classList.add('is-active');
        var tab = btn.getAttribute('data-tab');
        document.getElementById('mk-auth-login').style.display = tab === 'login' ? '' : 'none';
        document.getElementById('mk-auth-signup').style.display = tab === 'signup' ? '' : 'none';
      });
    });
    document.getElementById('mk-login-btn').addEventListener('click', doLogin);
    document.getElementById('mk-signup-btn').addEventListener('click', doSignup);
    document.getElementById('mk-magic-btn').addEventListener('click', doMagicLink);
    document.getElementById('mk-google-btn').addEventListener('click', function () { doOAuth('google'); });
  }

  async function doLogin() {
    var email = document.getElementById('mk-login-email').value.trim();
    var pwd = document.getElementById('mk-login-pwd').value;
    var err = document.getElementById('mk-login-err');
    err.textContent = '';
    var btn = document.getElementById('mk-login-btn');
    btn.disabled = true; btn.textContent = 'Connexion…';
    var res = await client.auth.signInWithPassword({ email: email, password: pwd });
    btn.disabled = false; btn.textContent = 'Se connecter';
    if (res.error) { err.textContent = res.error.message; return; }
    await afterAuth(res.data.session);
  }

  async function doMagicLink() {
    var email = document.getElementById('mk-login-email').value.trim();
    var ok = document.getElementById('mk-magic-ok');
    var err = document.getElementById('mk-login-err');
    err.textContent = ''; ok.textContent = '';
    if (!email) { err.textContent = 'Entrez votre e-mail.'; return; }
    var btn = document.getElementById('mk-magic-btn');
    btn.disabled = true; btn.textContent = 'Envoi…';
    var res = await client.auth.signInWithOtp({ email: email, options: { emailRedirectTo: window.location.origin + '/tchat/' } });
    btn.disabled = false; btn.textContent = 'Recevoir un lien de connexion par e-mail (1 clic)';
    if (res.error) { err.textContent = res.error.message; return; }
    ok.textContent = 'Lien envoyé. Ouvrez votre boîte mail et cliquez sur le lien pour vous connecter.';
  }

  async function doOAuth(provider) {
    var err = document.getElementById('mk-login-err');
    err.textContent = '';
    var res = await client.auth.signInWithOAuth({ provider: provider, options: { redirectTo: window.location.origin + '/tchat/' } });
    if (res.error) {
      err.textContent = 'Connexion ' + provider + ' non activée pour le moment. Utilisez le lien e-mail ci-dessous.';
    }
  }

  async function doSignup() {
    var err = document.getElementById('mk-signup-err');
    var ok = document.getElementById('mk-signup-ok');
    err.textContent = ''; ok.textContent = '';
    var first = document.getElementById('mk-su-first').value.trim();
    var last = document.getElementById('mk-su-last').value.trim();
    var email = document.getElementById('mk-su-email').value.trim();
    var pwd = document.getElementById('mk-su-pwd').value;
    var cat = document.getElementById('mk-su-cat').value;
    var prof = document.getElementById('mk-su-prof').value.trim();
    var gender = document.getElementById('mk-su-gender').value;
    var church = document.getElementById('mk-su-church').value.trim();
    var commune = document.getElementById('mk-su-commune').value.trim();
    var quartier = document.getElementById('mk-su-quartier').value.trim();
    var bio = document.getElementById('mk-su-bio').value.trim();
    var file = document.getElementById('mk-su-avatar').files[0];

    if (!first || !email || !pwd) { err.textContent = 'Prénom, e-mail et mot de passe sont obligatoires.'; return; }
    var btn = document.getElementById('mk-signup-btn');
    btn.disabled = true; btn.textContent = 'Création…';

    var res = await client.auth.signUp({
      email: email, password: pwd,
      options: { data: { first_name: first, last_name: last, category: cat, profession: prof, gender: gender, church: church, commune: commune, quartier: quartier, bio: bio } }
    });
    if (res.error) { btn.disabled = false; btn.textContent = 'Créer mon compte'; err.textContent = res.error.message; return; }

    var session = res.data.session;
    if (session && file) { await uploadAvatar(session.user.id, file); }
    btn.disabled = false; btn.textContent = 'Créer mon compte';
    ok.textContent = 'Compte créé. En attente de validation par l’administrateur.';
    await afterAuth(res.data.session || (await client.auth.getSession()).data.session);
  }

  async function uploadAvatar(uid, file) {
    var ext = (file.name.split('.').pop() || 'jpg').toLowerCase();
    var path = uid + '/avatar.' + ext;
    var up = await client.storage.from('avatars').upload(path, file, { upsert: true, contentType: file.type });
    if (up.error) return;
    var pub = client.storage.from('avatars').getPublicUrl(path);
    await client.from('profiles').update({ avatar_url: pub.data.publicUrl }).eq('id', uid);
  }

  async function afterAuth(session) {
    state.session = session;
    if (!session) { state.profile = null; state.view = 'auth'; render(); return; }
    var r = await client.from('profiles').select('*').eq('id', session.user.id).single();
    state.profile = r.data || null;
    if (state.profile) {
      if (state.profile.status === 'approved') {
        if (!isProfileComplete(state.profile)) {
          state.forceProfile = true;
          state.view = 'profile';
          render();
          return;
        }
        state.forceProfile = false;
        state.room = state.profile.category || 'musicien';
        state.view = 'chat';
        await loadMembers();
        if (isAdmin()) await loadAdmin();
        await subscribeGlobalPresence();
        await subscribeRoom(state.room);
        render();
        enablePush();
        showWelcome(state.profile.first_name || state.profile.email);
      } else {
        state.view = state.profile.status === 'blocked' ? 'blocked' : 'pending';
        render();
      }
    } else {
      state.view = 'pending';
      render();
    }
  }

  function renderPending() {
    container.innerHTML = '<div class="mk-chat-card mk-chat-auth"><div class="mk-pending-icon">⏳</div><h2>Compte en attente de validation</h2><p>Votre inscription a bien été reçue. L’administrateur doit valider votre compte avant que vous puissiez accéder au tchat. Vous recevrez une notification dès que votre accès sera activé.</p><button class="submit" id="mk-pending-refresh">Vérifier le statut</button><button class="mk-chat-chip" id="mk-pending-logout" style="margin-top:.5rem">Se déconnecter</button></div>';
    document.getElementById('mk-pending-refresh').addEventListener('click', async function () {
      var r = await client.from('profiles').select('*').eq('id', state.session.user.id).single();
      state.profile = r.data || state.profile;
      render();
    });
    document.getElementById('mk-pending-logout').addEventListener('click', doLogout);
  }
  function renderBlocked() {
    container.innerHTML = '<div class="mk-chat-card mk-chat-auth"><div class="mk-pending-icon">🚫</div><h2>Compte bloqué</h2><p>Votre compte a été bloqué par un modérateur. Contactez l’administrateur pour plus d’informations.</p><button class="mk-chat-chip" id="mk-blocked-logout" style="margin-top:.5rem">Se déconnecter</button></div>';
    document.getElementById('mk-blocked-logout').addEventListener('click', doLogout);
  }

  async function doLogout() {
    if (state.channel) { state.channel.unsubscribe(); state.channel = null; }
    if (state.globalPresence) { state.globalPresence.unsubscribe(); state.globalPresence = null; }
    if (state.dmChannel) { state.dmChannel.unsubscribe(); state.dmChannel = null; }
    await client.auth.signOut();
    state.session = null; state.profile = null; state.view = 'auth';
    render();
  }

  // ---------- MESSENGER ----------
  function renderMessenger() {
    var onlineCount = Object.keys(state.online).length;
    var html = '';
    html += '<div class="mk-mobile-tabs"><button data-tab="rooms">Salons</button><button data-tab="thread" class="is-active">Tchat</button><button data-tab="people">Personnes</button></div>';
    html += '<div class="mk-messenger">';
    // sidebar
    html += '<aside class="mk-ms-sidebar">';
    html += '<div class="mk-ms-me">';
    html += '<img src="' + esc(avatarUrl(state.profile)) + '" alt="">';
    html += '<div class="info"><div class="name">' + esc(fullName(state.profile)) + '</div><div class="meta">' + esc(CAT_LABEL[state.profile.category]) + '</div></div>';
    html += '<div class="mk-ms-actions">';
    if (isAdmin()) html += '<button class="mk-icon-btn" id="mk-btn-admin" title="Administration">⚙' + (state.pendingUsers && state.pendingUsers.length ? '<span class="mk-badge">' + state.pendingUsers.length + '</span>' : '') + '</button>';
    html += '<button class="mk-icon-btn" id="mk-btn-profile" title="Mon profil">👤</button>';
    html += '<button class="mk-icon-btn" id="mk-btn-logout" title="Déconnexion">⏻</button>';
    html += '</div></div>';
    html += '<div class="mk-ms-section-title">Salons</div>';
    html += '<div class="mk-ms-rooms">';
    ROOMS.forEach(function (r) {
      var c = 0;
      Object.keys(state.online).forEach(function (uid) { /* count by room not tracked globally; use members */ });
      html += '<button class="mk-ms-room' + (state.mode === 'room' && state.room === r.slug ? ' is-active' : '') + '" data-room="' + r.slug + '">';
      html += '<span class="mk-room-dot"></span>' + esc(r.label) + '</button>';
    });
    html += '</div>';
    html += '<div class="mk-ms-section-title">Messages privés</div>';
    html += '<div class="mk-ms-dms" id="mk-dms"></div>';
    html += '<div class="mk-ms-footer"><small>' + onlineCount + ' en ligne</small></div>';
    html += '</aside>';

    // thread
    html += '<section class="mk-ms-thread">';
    html += '<div class="mk-ms-thread-head">';
    if (state.mode === 'room') {
      html += '<h3>' + esc(ROOMS.find(function (r) { return r.slug === state.room; }).label) + '</h3>';
      html += '<span class="mk-ms-sub">' + state.messages.length + ' messages</span>';
    } else if (state.dmPartner) {
      html += '<img src="' + esc(avatarUrl(state.dmPartner)) + '" alt="">';
      html += '<div><div class="name">' + esc(fullName(state.dmPartner)) + '</div><div class="meta">' + esc(CAT_LABEL[state.dmPartner.category] || '') + '</div></div>';
    }
    html += '</div>';
    html += '<div class="mk-ms-messages" id="mk-messages"></div>';
    html += '<div class="mk-ms-typing" id="mk-typing"></div>';
    html += '<div class="mk-ms-composer">';
    html += '<button type="button" id="mk-emoji-btn" title="Emojis">😊</button>';
    html += '<label class="mk-img-btn" title="Image"><input type="file" id="mk-img-file" accept="image/*" hidden>📷</label>';
    html += '<textarea id="mk-input" placeholder="Écrire un message…" rows="1"></textarea>';
    html += '<button id="mk-send">➤</button>';
    html += '</div>';
    html += '<div class="mk-emoji-panel" id="mk-emoji-panel" style="display:none"></div>';
    html += '</section>';

    // people
    html += '<aside class="mk-ms-people">';
    html += '<div class="mk-ms-people-head">';
    html += '<h3>Personnes</h3>';
    html += '<button class="mk-chip mk-surprise" id="mk-surprise">✨ Surprends-moi</button>';
    html += '</div>';
    html += '<input class="mk-ms-search" id="mk-search" placeholder="Rechercher un membre, métier, ville…" value="' + esc(state.memberSearch) + '">';
    html += '<div class="mk-ms-chips" id="mk-chips"></div>';
    html += '<div class="mk-ms-people-list" id="mk-people"></div>';
    html += '</aside>';
    html += '</div>';

    // floating bubbles background
    html += '<div class="mk-bubbles-bg" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>';

    container.innerHTML = html;

    renderMessages();
    renderChips();
    renderPeople();
    renderDms();
    bindMessengerEvents();
    scrollMessages();
  }

  function renderMessages() {
    var box = document.getElementById('mk-messages');
    if (!box) return;
    var list = state.mode === 'room' ? state.messages : state.dms;
    var html = '';
    var lastDate = '';
    list.forEach(function (m) {
      var d = dateStr(m.created_at);
      if (d !== lastDate) { html += '<div class="mk-date-sep">' + esc(d) + '</div>'; lastDate = d; }
      var mine = state.session && (m.user_id === state.session.user.id || m.sender_id === state.session.user.id);
      var p = m.profiles || {};
      if (state.mode === 'dm') {
        p = mine ? state.profile : state.dmPartner;
      }
      html += '<div class="mk-msg' + (mine ? ' mine' : '') + '">';
      html += '<img class="avatar" src="' + esc(avatarUrl(p)) + '" alt="">';
      html += '<div class="bubble-wrap">';
      if (!mine) html += '<div class="name">' + esc(fullName(p)) + '</div>';
      var bubble = '';
      if (m.content) bubble += esc(m.content);
      if (m.image_url) bubble += (bubble ? '<br>' : '') + '<img class="mk-msg-img" src="' + esc(m.image_url) + '" alt="image" loading="lazy">';
      html += '<div class="bubble">' + (bubble || '📷') + '</div>';
      html += '<div class="time">' + esc(timeStr(m.created_at)) + '</div>';
      html += '</div></div>';
    });
    var moreBtn = (state.mode === 'room' && state.messages.length >= 80) ? '<button class="mk-load-more" id="mk-load-more">⬆ Charger les messages précédents</button>' : '';
    box.innerHTML = (moreBtn ? moreBtn : '') + (html || '<div class="mk-chat-empty">Aucun message. Soyez le premier !</div>');
    var lm = document.getElementById('mk-load-more');
    if (lm) lm.addEventListener('click', loadOlderMessages);
  }

  function renderChips() {
    var el = document.getElementById('mk-chips');
    if (!el) return;
    var html = '<button class="mk-chip' + (state.memberFilter === 'all' ? ' is-active' : '') + '" data-f="all">Tous</button>';
    ROOMS.forEach(function (r) {
      html += '<button class="mk-chip' + (state.memberFilter === r.slug ? ' is-active' : '') + '" data-f="' + r.slug + '">' + esc(r.label) + '</button>';
    });
    el.innerHTML = html;
    el.querySelectorAll('.mk-chip').forEach(function (b) {
      b.addEventListener('click', function () {
        state.memberFilter = b.getAttribute('data-f');
        renderPeople();
        renderChips();
      });
    });
  }

  function renderPeople() {
    var el = document.getElementById('mk-people');
    if (!el) return;
    var q = state.memberSearch.toLowerCase();
    var list = state.members.filter(function (m) {
      if (m.id === state.session.user.id) return false;
      if (m.status && m.status !== 'approved') return false;
      if (state.memberFilter !== 'all' && m.category !== state.memberFilter) return false;
      if (!q) return true;
      return (fullName(m) + ' ' + (m.profession || '') + ' ' + (m.commune || '') + ' ' + (m.quartier || '') + ' ' + (m.church || '')).toLowerCase().indexOf(q) !== -1;
    });
    // online first
    list.sort(function (a, b) {
      var oa = !!state.online[a.id];
      var ob = !!state.online[b.id];
      if (oa !== ob) return oa ? -1 : 1;
      return fullName(a).localeCompare(fullName(b));
    });
    var html = '';
    list.forEach(function (m) {
      var on = !!state.online[m.id];
      html += '<div class="mk-person" data-id="' + m.id + '">';
      html += '<div class="avatar-wrap"><img src="' + esc(avatarUrl(m)) + '" alt=""><span class="dot' + (on ? ' on' : '') + '"></span></div>';
      var loc = state.online[m.id];
      var dist = '';
      if (loc && loc.lat && loc.lng && state.myLocation) {
        var R = 6371, dLat = (loc.lat - state.myLocation.lat) * Math.PI / 180, dLng = (loc.lng - state.myLocation.lng) * Math.PI / 180;
        var a = Math.sin(dLat/2)*Math.sin(dLat/2) + Math.cos(state.myLocation.lat*Math.PI/180)*Math.cos(loc.lat*Math.PI/180)*Math.sin(dLng/2)*Math.sin(dLng/2);
        var km = (R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a))).toFixed(1);
        dist = ' · 📍 ' + km + ' km';
      }
      if (m.church) dist += (dist ? '' : ' · ') + ' ⛪ ' + esc(m.church);
      html += '<div class="info"><div class="name">' + esc(fullName(m)) + '</div><div class="meta">' + esc(CAT_LABEL[m.category] || '') + (m.gender ? ' · ' + (m.gender === 'femme' ? '♀' : '♂') : '') + (m.profession ? ' · ' + esc(m.profession) : '') + dist + '</div></div>';
      if (isMod()) html += '<button class="mk-mini" data-block="' + m.id + '" title="Bloquer">🚫</button>';
      html += '</div>';
    });
    el.innerHTML = html || '<div class="mk-chat-empty">Aucun membre.</div>';
    el.querySelectorAll('.mk-person').forEach(function (row) {
      row.addEventListener('click', function (e) {
        if (e.target && e.target.getAttribute && e.target.getAttribute('data-block')) return;
        var id = row.getAttribute('data-id');
        var m = state.members.find(function (x) { return x.id === id; });
        if (m) { openDm(m); }
      });
    });
    el.querySelectorAll('[data-block]').forEach(function (btn) {
      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var id = btn.getAttribute('data-block');
        blockUser(id);
      });
    });
  }

  function renderDms() {
    var el = document.getElementById('mk-dms');
    if (!el) return;
    // show recent DM partners (unique)
    var partners = {};
    state.dms.forEach(function (m) {
      var other = m.sender_id === state.session.user.id ? m.recipient_id : m.sender_id;
      partners[other] = true;
    });
    // also include anyone we've DMed - need load. For simplicity show members with unread? Just show online members as quick DM.
    var html = '';
    var shown = 0;
    Object.keys(partners).forEach(function (uid) {
      var m = state.members.find(function (x) { return x.id === uid; });
      if (!m) return;
      var active = state.dmPartner && state.dmPartner.id === uid;
      html += '<button class="mk-dm-item' + (active ? ' is-active' : '') + '" data-dm="' + uid + '">';
      html += '<img src="' + esc(avatarUrl(m)) + '" alt=""> ' + esc(fullName(m)) + '</button>';
      shown++;
    });
    if (!shown) html = '<small class="mk-muted">Cliquez sur un membre pour discuter en privé.</small>';
    el.innerHTML = html;
    el.querySelectorAll('[data-dm]').forEach(function (b) {
      b.addEventListener('click', function () {
        var id = b.getAttribute('data-dm');
        var m = state.members.find(function (x) { return x.id === id; });
        if (m) openDm(m);
      });
    });
  }

  async function openDm(partner) {
    state.dmPartner = partner;
    state.mode = 'dm';
    state.dms = [];
    renderMessenger();
    // load DMs
    var uid = state.session.user.id;
    var res = await client.from('direct_messages').select('*')
      .or('and(sender_id.eq.' + uid + ',recipient_id.eq.' + partner.id + '),and(sender_id.eq.' + partner.id + ',recipient_id.eq.' + uid + ')')
      .order('created_at', { ascending: true })
      .limit(100);
    state.dms = res.data || [];
    renderMessages();
    scrollMessages();
    subscribeDm(partner.id);
  }

  function bindMessengerEvents() {
    document.querySelectorAll('.mk-ms-room').forEach(function (t) {
      t.addEventListener('click', function () {
        var r = t.getAttribute('data-room');
        if (r === state.room && state.mode === 'room') return;
        state.room = r; state.mode = 'room'; state.dmPartner = null;
        subscribeRoom(r);
      });
    });
    var sendBtn = document.getElementById('mk-send');
    var input = document.getElementById('mk-input');
    if (sendBtn) sendBtn.addEventListener('click', sendMessage);
    if (input) {
      input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); sendMessage(); }
      });
      input.addEventListener('input', onTyping);
    }
    var logout = document.getElementById('mk-btn-logout');
    if (logout) logout.addEventListener('click', doLogout);
    var prof = document.getElementById('mk-btn-profile');
    if (prof) prof.addEventListener('click', function () { state.view = 'profile'; render(); });
    var admin = document.getElementById('mk-btn-admin');
    if (admin) admin.addEventListener('click', function () { state.view = 'admin'; loadAdmin(); render(); });
    var search = document.getElementById('mk-search');
    if (search) search.addEventListener('input', function () { state.memberSearch = search.value; renderPeople(); });
    var surprise = document.getElementById('mk-surprise');
    if (surprise) surprise.addEventListener('click', surpriseMe);
    document.querySelectorAll('.mk-mobile-tabs button').forEach(function (b) {
      b.addEventListener('click', function () {
        document.querySelectorAll('.mk-mobile-tabs button').forEach(function (x) { x.classList.remove('is-active'); });
        b.classList.add('is-active');
        var tab = b.getAttribute('data-tab');
        var sidebar = document.querySelector('.mk-ms-sidebar');
        var people = document.querySelector('.mk-ms-people');
        var thread = document.querySelector('.mk-ms-thread');
        if (sidebar) sidebar.classList.toggle('is-open', tab === 'rooms');
        if (people) people.classList.toggle('is-open', tab === 'people');
        if (thread) thread.style.display = (tab === 'thread') ? '' : 'none';
      });
    });
    var emojiBtn = document.getElementById('mk-emoji-btn');
    var emojiPanel = document.getElementById('mk-emoji-panel');
    if (emojiBtn && emojiPanel) {
      if (!emojiPanel.dataset.built) {
        emojiPanel.innerHTML = EMOJIS.map(function (e) { return '<button type="button" class="mk-emoji">' + e + '</button>'; }).join('');
        emojiPanel.dataset.built = '1';
      }
      emojiBtn.addEventListener('click', function () { emojiPanel.style.display = emojiPanel.style.display === 'none' ? 'flex' : 'none'; });
      emojiPanel.addEventListener('click', function (e) {
        if (e.target.classList.contains('mk-emoji')) {
          var inp = document.getElementById('mk-input');
          if (inp) { inp.value += e.target.textContent; inp.focus(); }
          emojiPanel.style.display = 'none';
        }
      });
    }
  }

  var EMOJIS = ['😀','😂','🥰','😎','🤔','👍','🙏','🔥','❤️','🎉','😭','😡','🤝','💪','👏','🙌','✨','🌟','💯','🎵','🎶','🙌','👏','🙏','😂','😊','😍','🤩','😘','🥰','😎','🤗','🙂','😉','😋','😛','😜','🤪','😏','😒','😞','😔','😟','😕','🙁','☹️','😣','😖','😫','😩','🥺','😢','😤','😠','😡','🤬','🤯','😳','🥵','🥶','😱','😨','😰','😥','😓','🤗','🤔','🤭','🤫','🤥','😶','😐','😑','😬','🙄','😯','😦','😧','😮','😲','🥱','😴','🤤','😪','😵','🤐','🥴','🤢','🤮','🤧','😷','🤒','🤕','🤑','🤠','😈','👿','👹','👺','🤡','👻','💀','👽','🤖','🎃','😺','😸','😹','😻','😼','😽','🙀','😿','😾'];

  async function uploadChatImage(file) {
    var uid = state.session.user.id;
    var ext = (file.name.split('.').pop() || 'jpg').toLowerCase();
    var path = uid + '/' + Date.now() + '.' + ext;
    var res = await client.storage.from('chat-images').upload(path, file, { cacheControl: '3600', upsert: false });
    if (res.error) { alert('Erreur image : ' + res.error.message); return null; }
    var pub = client.storage.from('chat-images').getPublicUrl(path);
    return pub.data.publicUrl;
  }

  async function sendMessage() {
    var input = document.getElementById('mk-input');
    if (!input) return;
    var text = input.value.trim();
    var fileInput = document.getElementById('mk-img-file');
    var file = fileInput && fileInput.files && fileInput.files[0];
    if (!text && !file) return;
    var btn = document.getElementById('mk-send');
    if (btn) btn.disabled = true;
    var imageUrl = null;
    if (file) { imageUrl = await uploadChatImage(file); if (fileInput) fileInput.value = ''; }
    if (state.mode === 'room') {
      await client.from('messages').insert({ room: state.room, user_id: state.session.user.id, content: text, image_url: imageUrl });
    } else if (state.dmPartner) {
      await client.from('direct_messages').insert({ sender_id: state.session.user.id, recipient_id: state.dmPartner.id, content: text, image_url: imageUrl });
    }
    input.value = '';
    if (btn) btn.disabled = false;
    input.focus();
  }

  function scrollMessages() {
    var box = document.getElementById('mk-messages');
    if (box) box.scrollTop = box.scrollHeight;
  }

  var typingTimer = null;
  function onTyping() {
    if (!state.presence) return;
    state.presence.track({ user_id: state.session.user.id, typing: true, name: fullName(state.profile) });
    clearTimeout(typingTimer);
    typingTimer = setTimeout(function () {
      if (state.presence) state.presence.track({ user_id: state.session.user.id, typing: false, name: fullName(state.profile) });
    }, 1500);
  }

  async function loadOlderMessages() {
    if (state.mode !== 'room') return;
    if (!state.messages.length) return;
    var oldest = state.messages[0].created_at;
    var res = await client.from('messages')
      .select('id, content, image_url, created_at, user_id, profiles(first_name,last_name,avatar_url,category,profession)')
      .eq('room', state.room)
      .lt('created_at', oldest)
      .order('created_at', { ascending: true })
      .limit(80);
    if (res.data && res.data.length) {
      state.messages = res.data.concat(state.messages);
      renderMessages();
    }
  }

  async function subscribeRoom(room) {
    if (state.channel) { state.channel.unsubscribe(); state.channel = null; }
    if (state.presence) { state.presence.unsubscribe(); state.presence = null; }
    state.messages = [];
    renderMessenger();

    var res = await client.from('messages')
      .select('id, content, image_url, created_at, user_id, profiles(first_name,last_name,avatar_url,category,profession)')
      .eq('room', room)
      .order('created_at', { ascending: true })
      .limit(80);
    state.messages = res.data || [];
    renderMessages();
    scrollMessages();

    state.channel = client.channel('msgs:' + room)
      .on('postgres_changes', { event: 'INSERT', schema: 'public', table: 'messages', filter: 'room=eq.' + room }, async function (payload) {
        var msg = payload.new;
        var pr = await client.from('profiles').select('first_name,last_name,avatar_url,category,profession').eq('id', msg.user_id).single();
        msg.profiles = pr.data || {};
        state.messages.push(msg);
        renderMessages();
        scrollMessages();
        // notify if not mine
        if (msg.user_id !== state.session.user.id && document.hidden) {
          showLocalNotification(fullName(pr.data), msg.content);
        }
      })
      .subscribe();

    state.presence = client.channel('pres:' + room, { config: { presence: { key: state.session.user.id } } });
    state.presence
      .on('presence', { event: 'sync' }, function () {
        var s = state.presence.presenceState();
        state.typing[room] = {};
        Object.keys(s).forEach(function (k) {
          (s[k] || []).forEach(function (meta) {
            if (meta.typing) state.typing[room][meta.user_id] = meta.name;
          });
        });
        updateTyping();
      })
      .subscribe(async function (status) {
        if (status === 'SUBSCRIBED') {
          await state.presence.track({ user_id: state.session.user.id, typing: false, name: fullName(state.profile) });
        }
      });
  }

  async function subscribeDm(partnerId) {
    if (state.dmChannel) { state.dmChannel.unsubscribe(); state.dmChannel = null; }
    state.dmChannel = client.channel('dm:' + state.session.user.id)
      .on('postgres_changes', { event: 'INSERT', schema: 'public', table: 'direct_messages' }, function (payload) {
        var msg = payload.new;
        if (!((msg.sender_id === state.session.user.id && msg.recipient_id === partnerId) ||
              (msg.sender_id === partnerId && msg.recipient_id === state.session.user.id))) return;
        state.dms.push(msg);
        if (state.mode === 'dm' && state.dmPartner && state.dmPartner.id === partnerId) {
          renderMessages();
          scrollMessages();
        }
        renderDms();
      })
      .subscribe();
  }

  async function subscribeGlobalPresence() {
    if (state.globalPresence) { state.globalPresence.unsubscribe(); state.globalPresence = null; }
    state.globalPresence = client.channel('global-presence', { config: { presence: { key: state.session.user.id } } });
    state.globalPresence
      .on('presence', { event: 'sync' }, function () {
        var s = state.globalPresence.presenceState();
        state.online = {};
        Object.keys(s).forEach(function (k) {
          (s[k] || []).forEach(function (meta) {
            state.online[meta.user_id] = meta;
          });
        });
        renderPeople();
        // refresh sidebar count
        var fc = document.querySelector('.mk-ms-footer small');
        if (fc) fc.textContent = Object.keys(state.online).length + ' en ligne';
      })
      .subscribe(async function (status) {
        if (status === 'SUBSCRIBED') {
          var meta = {
            user_id: state.session.user.id,
            name: fullName(state.profile),
            avatar_url: state.profile.avatar_url,
            category: state.profile.category
          };
          if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (pos) {
              state.myLocation = { lat: pos.coords.latitude, lng: pos.coords.longitude };
              meta.lat = pos.coords.latitude;
              meta.lng = pos.coords.longitude;
              if (state.globalPresence) state.globalPresence.track(meta);
              renderPeople();
            }, function () { /* location denied */ }, { enableHighAccuracy: true, timeout: 8000 });
          }
          await state.globalPresence.track(meta);
        }
      });
  }

  function updateTyping() {
    var el = document.getElementById('mk-typing');
    if (!el) return;
    var names = Object.values(state.typing[state.room] || {}).filter(function (n) { return n && n !== fullName(state.profile); });
    if (names.length === 0) { el.textContent = ''; return; }
    el.textContent = names.slice(0, 3).join(', ') + ' est en train d’écrire…';
  }

  async function loadMembers() {
    var res = await client.from('profiles').select('*').eq('status', 'approved').order('created_at', { ascending: false });
    state.members = res.data || [];
  }

  async function surpriseMe() {
    var pool = state.members.filter(function (m) { return m.id !== state.session.user.id && (!state.memberFilter || state.memberFilter === 'all' || m.category === state.memberFilter); });
    if (pool.length === 0) pool = state.members.filter(function (m) { return m.id !== state.session.user.id; });
    if (pool.length === 0) return;
    var pick = pool[Math.floor(Math.random() * pool.length)];
    openDm(pick);
  }

  // ---------- PROFILE ----------
  function renderProfile() {
    var p = state.profile;
    var html = '';
    html += '<div class="mk-chat-card mk-chat-profile">';
    if (state.forceProfile) html += '<div class="mk-chat-notice ok" style="display:block;margin-bottom:1rem">Complétez votre profil (prénom, nom, catégorie) pour participer au tchat.</div>';
    html += '<h2 style="color:#0A1E82;margin-top:0">Mon profil</h2>';
    html += '<div class="avatar-row"><img id="mk-prof-avatar-img" src="' + esc(avatarUrl(p)) + '" alt=""><div><input type="file" id="mk-prof-avatar-file" accept="image/*"><br><small>Photo de profil</small></div></div>';
    html += '<div class="field"><label>E-mail (non modifiable)</label><input value="' + esc(p.email || '') + '" disabled style="background:#f3f4f6;color:#6b7280"></div>';
    html += '<div class="grid">'
    html += '<div class="field"><label>Prénom</label><input id="mk-p-first" value="' + esc(p.first_name || '') + '"></div>';
    html += '<div class="field"><label>Nom</label><input id="mk-p-last" value="' + esc(p.last_name || '') + '"></div>';
    html += '<div class="field"><label>Catégorie</label><select id="mk-p-cat">';
    ROOMS.forEach(function (r) { html += '<option value="' + r.slug + '"' + (p.category === r.slug ? ' selected' : '') + '>' + esc(r.label) + '</option>'; });
    html += '</select></div>';
    html += '<div class="field"><label>Sexe</label><select id="mk-p-gender"><option value="">—</option><option value="homme"' + (p.gender === 'homme' ? ' selected' : '') + '>Homme</option><option value="femme"' + (p.gender === 'femme' ? ' selected' : '') + '>Femme</option></select></div>';
    html += '<div class="field"><label>Nom de l’église</label><input id="mk-p-church" value="' + esc(p.church || '') + '" placeholder="Votre église"></div>';
    html += '<div class="field"><label>Métier / profession</label><input id="mk-p-prof" value="' + esc(p.profession || '') + '"></div>';
    html += '<div class="field"><label>Téléphone</label><input id="mk-p-phone" type="tel" value="' + esc(p.phone || '') + '" placeholder="+225 ..."></div>';
    html += '<div class="field"><label>Commune</label><input id="mk-p-commune" value="' + esc(p.commune || '') + '"></div>';
    html += '<div class="field"><label>Quartier</label><input id="mk-p-quartier" value="' + esc(p.quartier || '') + '"></div>';
    html += '</div>';
    html += '<div class="field"><label>Présentation</label><textarea id="mk-p-bio" rows="3">' + esc(p.bio || '') + '</textarea></div>';
    html += '<div style="display:flex;gap:.5rem;margin-top:1rem;flex-wrap:wrap">';
    html += '<button class="mk-chat-chip" id="mk-p-save" style="background:#FF5A00;color:#fff;border:none">Enregistrer</button>';
    if (!state.forceProfile) html += '<button class="mk-chat-chip" id="mk-p-back">Retour au tchat</button>';
    html += '</div>';
    html += '<div class="mk-chat-notice" id="mk-p-notice" style="display:none;margin-top:.75rem"></div>';
    html += '</div>';
    container.innerHTML = html;
    document.getElementById('mk-p-save').addEventListener('click', saveProfile);
    var backBtn = document.getElementById('mk-p-back'); if (backBtn) backBtn.addEventListener('click', function () { state.view = 'chat'; render(); });
  }

  async function saveProfile() {
    var uid = state.session.user.id;
    var file = document.getElementById('mk-prof-avatar-file').files[0];
    var updates = {
      first_name: document.getElementById('mk-p-first').value.trim(),
      last_name: document.getElementById('mk-p-last').value.trim(),
      category: document.getElementById('mk-p-cat').value,
      gender: document.getElementById('mk-p-gender').value,
      church: document.getElementById('mk-p-church').value.trim(),
      profession: document.getElementById('mk-p-prof').value.trim(),
      phone: document.getElementById('mk-p-phone').value.trim(),
      commune: document.getElementById('mk-p-commune').value.trim(),
      quartier: document.getElementById('mk-p-quartier').value.trim(),
      bio: document.getElementById('mk-p-bio').value.trim()
    };
    if (file) await uploadAvatar(uid, file);
    var res = await client.from('profiles').update(updates).eq('id', uid);
    var notice = document.getElementById('mk-p-notice');
    if (res.error) { notice.className = 'mk-chat-notice err'; notice.textContent = res.error.message; notice.style.display = ''; return; }
    var r = await client.from('profiles').select('*').eq('id', uid).single();
    state.profile = r.data || state.profile;
    await loadMembers();
    notice.className = 'mk-chat-notice ok'; notice.textContent = 'Profil enregistré.'; notice.style.display = '';
    if (state.forceProfile) { state.forceProfile = false; await afterAuth(state.session); }
  }

  // ---------- MEMBER CARD ----------
  function renderMemberCard() {
    var m = state.memberCard;
    var on = !!state.online[m.id];
    var html = '';
    html += '<div class="mk-chat-card mk-chat-member-card">';
    html += '<button class="mk-chat-chip" id="mk-mc-back" style="position:absolute;top:1rem;left:1rem">← Retour</button>';
    html += '<div style="position:relative">';
    html += '<img src="' + esc(avatarUrl(m)) + '" alt="">';
    html += '<h3>' + esc(fullName(m)) + '</h3>';
    html += '<span class="badge">' + esc(CAT_LABEL[m.category] || '') + '</span>';
    html += '<div class="info">' + esc(m.profession || '—') + '</div>';
    if (m.gender) html += '<div class="info">' + (m.gender === 'femme' ? '👩 Femme' : '👨 Homme') + '</div>';
    if (m.church) html += '<div class="info">⛪ ' + esc(m.church) + '</div>';
    if (m.phone) html += '<div class="info">📞 ' + esc(m.phone) + '</div>';
    var ol = state.online[m.id];
    if (ol && ol.lat && ol.lng && state.myLocation) {
      var R2 = 6371, dLat2 = (ol.lat - state.myLocation.lat) * Math.PI / 180, dLng2 = (ol.lng - state.myLocation.lng) * Math.PI / 180;
      var a2 = Math.sin(dLat2/2)*Math.sin(dLat2/2) + Math.cos(state.myLocation.lat*Math.PI/180)*Math.cos(ol.lat*Math.PI/180)*Math.sin(dLng2/2)*Math.sin(dLng2/2);
      var km2 = (R2 * 2 * Math.atan2(Math.sqrt(a2), Math.sqrt(1 - a2))).toFixed(1);
      html += '<div class="info">📍 à ' + km2 + ' km</div>';
    }
    html += '<div class="info">' + esc((m.commune || '') + (m.quartier ? ' · ' + m.quartier : '')) + '</div>';
    if (m.bio) html += '<div class="info" style="margin-top:.5rem">' + esc(m.bio) + '</div>';
    html += '<div class="info" style="margin-top:.5rem;color:' + (on ? '#16a34a' : '#9ca3af') + '">' + (on ? '● En ligne' : '○ Hors ligne') + '</div>';
    html += '<div style="margin-top:1rem;display:flex;gap:.5rem;justify-content:center;flex-wrap:wrap">';
    html += '<button class="mk-chat-chip" id="mk-mc-dm" style="background:#FF5A00;color:#fff;border:none">💬 Message privé</button>';
    if (isMod() && m.id !== state.session.user.id) html += '<button class="mk-chat-chip" id="mk-mc-block" style="background:#dc2626;color:#fff;border:none">Bloquer</button>';
    html += '</div>';
    html += '</div></div>';
    container.innerHTML = html;
    document.getElementById('mk-mc-back').addEventListener('click', function () { state.view = 'chat'; state.memberCard = null; render(); });
    document.getElementById('mk-mc-dm').addEventListener('click', function () { state.view = 'chat'; state.memberCard = null; render(); openDm(m); });
    var blk = document.getElementById('mk-mc-block');
    if (blk) blk.addEventListener('click', function () { blockUser(m.id); state.view = 'chat'; state.memberCard = null; render(); });
  }

  // ---------- ADMIN ----------
  async function loadAdmin() {
    var pr = await client.from('profiles').select('*').eq('status', 'pending').order('created_at', { ascending: false });
    state.pendingUsers = pr.data || [];
    var ar = await client.from('profiles').select('*').order('created_at', { ascending: false });
    state.adminUsers = ar.data || [];
  }

  function renderAdmin() {
    var html = '';
    html += '<div class="mk-chat-card mk-admin">';
    html += '<div class="mk-admin-head"><h2>Administration</h2><button class="mk-chat-chip" id="mk-admin-back">← Retour</button></div>';
    html += '<div class="mk-admin-tabs">';
    html += '<button class="mk-chat-chip' + (state.adminTab === 'pending' ? ' is-active' : '') + '" data-at="pending">En attente (' + state.pendingUsers.length + ')</button>';
    html += '<button class="mk-chat-chip' + (state.adminTab === 'users' ? ' is-active' : '') + '" data-at="users">Utilisateurs (' + state.adminUsers.length + ')</button>';
    html += '</div>';
    if (state.adminTab === 'pending') {
      html += '<div class="mk-admin-list">';
      if (state.pendingUsers.length === 0) html += '<div class="mk-chat-empty">Aucun compte en attente.</div>';
      state.pendingUsers.forEach(function (u) {
        html += '<div class="mk-admin-row">';
        html += '<img src="' + esc(avatarUrl(u)) + '" alt="">';
        html += '<div class="info"><div class="name">' + esc(fullName(u)) + '</div><div class="meta">' + esc(u.email) + ' · ' + esc(CAT_LABEL[u.category] || '') + (u.profession ? ' · ' + esc(u.profession) : '') + '</div>';
        if (u.commune) html += '<div class="meta">' + esc(u.commune) + (u.quartier ? ' · ' + esc(u.quartier) : '') + '</div>';
        html += '</div>';
        html += '<div class="mk-admin-btns">';
        html += '<button class="mk-mini ok" data-approve="' + u.id + '">Valider</button>';
        html += '<button class="mk-mini danger" data-reject="' + u.id + '">Refuser</button>';
        html += '</div>';
        html += '</div>';
      });
      html += '</div>';
    } else {
      html += '<div class="mk-admin-list">';
      state.adminUsers.forEach(function (u) {
        html += '<div class="mk-admin-row">';
        html += '<img src="' + esc(avatarUrl(u)) + '" alt="">';
        html += '<div class="info"><div class="name">' + esc(fullName(u)) + '</div><div class="meta">' + esc(u.email) + ' · ' + esc(u.role) + ' · ' + esc(u.status) + '</div></div>';
        html += '<div class="mk-admin-btns">';
        if (u.status === 'approved') html += '<button class="mk-mini danger" data-block="' + u.id + '">Bloquer</button>';
        else if (u.status === 'blocked') html += '<button class="mk-mini ok" data-unblock="' + u.id + '">Débloquer</button>';
        if (isAdmin() && u.id !== state.session.user.id) {
          if (u.role !== 'moderator') html += '<button class="mk-mini" data-promote="' + u.id + '">Modérateur</button>';
          else html += '<button class="mk-mini" data-demote="' + u.id + '">Rétrograder</button>';
        }
        html += '</div>';
        html += '</div>';
      });
      html += '</div>';
    }
    html += '</div>';
    container.innerHTML = html;

    document.getElementById('mk-admin-back').addEventListener('click', function () { state.view = 'chat'; render(); });
    container.querySelectorAll('.mk-admin-tabs button').forEach(function (b) {
      b.addEventListener('click', function () {
        state.adminTab = b.getAttribute('data-at');
        renderAdmin();
      });
    });
    container.querySelectorAll('[data-approve]').forEach(function (b) {
      b.addEventListener('click', async function () {
        await client.from('profiles').update({ status: 'approved' }).eq('id', b.getAttribute('data-approve'));
        await loadAdmin(); renderAdmin();
      });
    });
    container.querySelectorAll('[data-reject]').forEach(function (b) {
      b.addEventListener('click', async function () {
        await client.from('profiles').update({ status: 'blocked' }).eq('id', b.getAttribute('data-reject'));
        await loadAdmin(); renderAdmin();
      });
    });
    container.querySelectorAll('[data-block]').forEach(function (b) {
      b.addEventListener('click', async function () {
        await client.from('profiles').update({ status: 'blocked' }).eq('id', b.getAttribute('data-block'));
        await loadAdmin(); await loadMembers(); renderAdmin();
      });
    });
    container.querySelectorAll('[data-unblock]').forEach(function (b) {
      b.addEventListener('click', async function () {
        await client.from('profiles').update({ status: 'approved' }).eq('id', b.getAttribute('data-unblock'));
        await loadAdmin(); await loadMembers(); renderAdmin();
      });
    });
    container.querySelectorAll('[data-promote]').forEach(function (b) {
      b.addEventListener('click', async function () {
        await client.from('profiles').update({ role: 'moderator' }).eq('id', b.getAttribute('data-promote'));
        await loadAdmin(); renderAdmin();
      });
    });
    container.querySelectorAll('[data-demote]').forEach(function (b) {
      b.addEventListener('click', async function () {
        await client.from('profiles').update({ role: 'user' }).eq('id', b.getAttribute('data-demote'));
        await loadAdmin(); renderAdmin();
      });
    });
  }

  async function blockUser(id) {
    if (!isMod()) return;
    if (!confirm('Bloquer cet utilisateur ?')) return;
    await client.from('profiles').update({ status: 'blocked' }).eq('id', id);
    await loadMembers();
    render();
  }

  // ---------- PUSH ----------
  async function enablePush() {
    if (state.pushEnabled) return;
    if (!('serviceWorker' in navigator) || !('PushManager' in window)) return;
    try {
      var reg = await navigator.serviceWorker.register(SW_URL, { scope: '/' });
      await navigator.serviceWorker.ready;
      var perm = await Notification.requestPermission();
      if (perm !== 'granted') return;
      var sub = await reg.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: urlBase64ToUint8Array(VAPID_PUBLIC)
      });
      var key = sub.getKey('p256dh');
      var auth = sub.getKey('auth');
      await client.from('push_subscriptions').upsert({
        user_id: state.session.user.id,
        endpoint: sub.endpoint,
        p256dh: btoa(String.fromCharCode.apply(null, new Uint8Array(key))),
        auth: btoa(String.fromCharCode.apply(null, new Uint8Array(auth))),
        user_agent: navigator.userAgent
      }, { onConflict: 'endpoint' });
      state.pushEnabled = true;
    } catch (e) {
      console.error('push', e);
    }
  }

  function showLocalNotification(title, body) {
    if (!('Notification' in window)) return;
    if (Notification.permission === 'granted') {
      new Notification(title || 'Munokolive', { body: body, icon: FALLBACK_AVATAR });
    }
  }

  function showWelcome(name) {
    var t = document.createElement('div');
    t.className = 'mk-welcome-toast';
    t.innerHTML = 'Bienvenue sur Munokolive, ' + esc(name) + ' ! 🎉';
    document.body.appendChild(t);
    setTimeout(function () { t.classList.add('is-show'); }, 50);
    setTimeout(function () { t.classList.remove('is-show'); setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 400); }, 4000);
  }

  // ---------- INIT ----------
  async function init() {
    var sessRes = await client.auth.getSession();
    state.session = sessRes.data.session;
    client.auth.onAuthStateChange(function (event, session) {
      state.session = session;
      if (session) { afterAuth(session); } else { state.profile = null; state.view = 'auth'; render(); }
    });
    if (state.session) {
      await afterAuth(state.session);
    } else {
      render();
    }
  }

  init();
})();
