(function () {
  'use strict';
  var cfg = window.mkChatConfig || {};
  var SUPABASE_URL = cfg.url;
  var SUPABASE_KEY = cfg.key;
  var FALLBACK_AVATAR = cfg.avatarFallback || '';
  var VAPID_PUBLIC = cfg.vapidPublic || '';
  var SW_URL = cfg.swUrl || '/mk-sw.js';
  var AI_URL = cfg.aiUrl || '';
  var AI_ENABLED = !!cfg.aiEnabled && !!AI_URL;
  var S = (cfg.strings || {});

  // ---------- Langue (FR / EN) : tout le tchat suit la langue de la page ----------
  var MK_LANG = (cfg.lang || document.documentElement.lang || 'fr').toLowerCase();
  var IS_EN = MK_LANG.indexOf('en') === 0;

  var MK_EN_PAIRS = [
    ['Supabase SDK non chargé.', 'Supabase SDK not loaded.'],
    ['Chargement du tchat…', 'Loading chat…'],
    ['Connexion…', 'Connecting…'],
    ['Connexion requise pour envoyer une image.', 'Connection required to send an image.'],
    ['Connexion', 'Sign in'],
    ['Inscription', 'Sign up'],
    ['Déconnexion', 'Sign out'],
    ['Se connecter', 'Sign in'],
    ['Se déconnecter', 'Sign out'],
    ['Création…', 'Creating…'],
    ['Envoi…', 'Sending…'],
    ['Tchat membres Munokolive', 'Munokolive members chat'],
    ['Rejoignez la communauté des musiciens, chantres, hommes de Dieu et partenaires.', 'Join the community of musicians, singers, men of God and partners.'],
    ['Continuer avec Google', 'Continue with Google'],
    ['ou par e-mail', 'or with email'],
    ['E-mail (non modifiable)', 'Email (cannot be changed)'],
    ['E-mail *', 'Email *'],
    ['E-mail', 'Email'],
    ['Mot de passe *', 'Password *'],
    ['Mot de passe', 'Password'],
    ['Recevoir un lien de connexion par e-mail (1 clic)', 'Get a sign-in link by email (1 click)'],
    ['Entrez votre e-mail.', 'Enter your email.'],
    ['Lien envoyé. Ouvrez votre boîte mail et cliquez sur le lien pour vous connecter.', 'Link sent. Open your mailbox and click the link to sign in.'],
    ['Prénom *', 'First name *'],
    ['Prénom', 'First name'],
    ['Nom de l’église', 'Church name'],
    ['Nom', 'Last name'],
    ['Catégorie', 'Category'],
    ['Sexe', 'Gender'],
    ['Homme', 'Male'],
    ['Femme', 'Female'],
    ['Votre église', 'Your church'],
    ['Métier / profession', 'Job / profession'],
    ['Photo de profil (optionnel)', 'Profile photo (optional)'],
    ['Photo de profil', 'Profile photo'],
    ['Présentation (optionnel)', 'Bio (optional)'],
    ['Présentation', 'Bio'],
    ['Commune', 'Municipality'],
    ['Quartier', 'Neighborhood'],
    ['Téléphone', 'Phone'],
    ['Créer mon compte', 'Create my account'],
    ['Prénom, e-mail et mot de passe sont obligatoires.', 'First name, email and password are required.'],
    ['Compte créé. En attente de validation par l’administrateur.', 'Account created. Waiting for administrator approval.'],
    ['Compte en attente de validation', 'Account waiting for approval'],
    ['Votre inscription a bien été reçue. L’administrateur doit valider votre compte avant que vous puissiez accéder au tchat. Vous recevrez une notification dès que votre accès sera activé.', 'Your registration was received. An administrator must approve your account before you can access the chat. You will get a notification as soon as your access is enabled.'],
    ['Vérifier le statut', 'Check status'],
    ['Compte bloqué', 'Account blocked'],
    ['Votre compte a été bloqué par un modérateur. Contactez l’administrateur pour plus d’informations.', 'Your account was blocked by a moderator. Contact the administrator for more information.'],
    ['En ligne maintenant', 'Online now'],
    ['● En ligne uniquement', '● Online only'],
    ['● En ligne', '● Online'],
    ['○ Hors ligne', '○ Offline'],
    ['Vous êtes seul·e en ligne pour l’instant.', 'You are the only one online right now.'],
    [' en ligne', ' online'],
    ['Hors ligne', 'Offline'],
    ['Temps réel actif', 'Live connection active'],
    ['État du temps réel', 'Live status'],
    ['Cliquez pour relancer la connexion', 'Click to reconnect'],
    ['Temps réel', 'Live'],
    ['Reconnexion…', 'Reconnecting…'],
    ['Salons', 'Rooms'],
    ['Personnes', 'People'],
    ['Messages privés', 'Private messages'],
    ['Trouvez votre communauté', 'Find your community'],
    ['Mon profil', 'My profile'],
    ['Administration', 'Administration'],
    ['Tchat', 'Chat'],
    [' est en train d’écrire…', ' is typing…'],
    ['Écrire un message…', 'Write a message…'],
    ['Réponse à ', 'Replying to '],
    ['Répondre', 'Reply'],
    ['Supprimer', 'Delete'],
    ['Annuler', 'Cancel'],
    ['Charger les messages précédents', 'Load older messages'],
    ['Aucun message. Soyez le premier !', 'No message yet. Be the first!'],
    ['Cliquez sur un membre pour discuter en privé.', 'Click a member to chat privately.'],
    ['Surprends-moi', 'Surprise me'],
    ['Nom, métier, commune, quartier, église…', 'Name, job, municipality, neighborhood, church…'],
    ['Toutes les communes', 'All municipalities'],
    ['Toutes les églises', 'All churches'],
    ['Filtrer par commune', 'Filter by municipality'],
    ['Filtrer par église', 'Filter by church'],
    ['Tous', 'All'],
    ['Même église', 'Same church'],
    ['Même commune', 'Same municipality'],
    ['Même quartier', 'Same neighborhood'],
    ['Votre catégorie', 'Your category'],
    ['Aucun membre ne correspond à ces critères.', 'No member matches these filters.'],
    ['Aucun membre ne correspond à cette recherche.', 'No member matches this search.'],
    ['Aucun membre ne correspond. Essayez une catégorie, une commune, un quartier ou une église.', 'No member matches. Try a category, a municipality, a neighborhood or a church.'],
    ['Aucun autre membre pour l’instant.', 'No other member yet.'],
    ['Classés selon votre profil et la présence en ligne.', 'Sorted by your profile and online presence.'],
    ['D’après votre église, votre commune, votre quartier et votre catégorie.', 'Based on your church, municipality, neighborhood and category.'],
    ['Suggestions pour vous', 'Suggestions for you'],
    ['Résultats pour « ', 'Results for “'],
    [' »', '”'],
    ['Filtre appliqué à la liste des personnes.', 'Filter applied to the people list.'],
    ['Écrire', 'Write'],
    ['Mon église', 'My church'],
    ['Ma commune', 'My municipality'],
    ['Ma catégorie', 'My category'],
    ['Je n’écris jamais dans les salons et je ne lis pas vos messages privés.', 'I never write in rooms and I do not read your private messages.'],
    ['Complétez votre église et votre commune dans votre profil pour des suggestions plus précises.', 'Complete your church and municipality in your profile for more precise suggestions.'],
    ['Profil à compléter', 'Profile to complete'],
    ['Ex. guitariste, Cocody, église Miva…', 'E.g. guitarist, Cocody, Miva church…'],
    ['Recherche guidée', 'Guided search'],
    ['Chercher', 'Search'],
    ['Demander à Hermes IA', 'Ask Hermes AI'],
    ['Les suggestions sont calculées à partir des profils publics (catégorie, église, commune, quartier, présence en ligne) et affichées uniquement pour vous. Aucune suggestion n’est publiée dans le tchat.', 'Suggestions are computed from public profiles (category, church, municipality, neighborhood, online presence) and shown only to you. No suggestion is published in the chat.'],
    [' Hermes IA reçoit votre question et les profils publics utiles ; il ne lit pas vos messages privés, ne publie rien dans le tchat et reste limité en questions par jour.', ' Hermes AI receives your question and the useful public profiles; it does not read your private messages, publishes nothing in the chat and is limited in questions per day.'],
    ['Écrivez d’abord une question dans la barre de recherche.', 'First write a question in the search bar.'],
    ['Hermes réfléchit…', 'Hermes is thinking…'],
    ['Connectez-vous pour utiliser Hermes IA.', 'Sign in to use Hermes AI.'],
    ['Hermes IA est momentanément indisponible. Réessayez dans un instant.', 'Hermes AI is temporarily unavailable. Try again in a moment.'],
    ['Hermes IA est momentanément indisponible.', 'Hermes AI is temporarily unavailable.'],
    ['Réponse en cache.', 'Cached answer.'],
    ['Hermes IA', 'Hermes AI'],
    ['Votre boussole dans le tchat — suggestions privées, jamais de message envoyé à votre place.', 'Your compass in the chat — private suggestions, never a message sent on your behalf.'],
    ['Fermer Hermes Guide', 'Close Hermes Guide'],
    ['Fermer l’image', 'Close image'],
    ['Image du message', 'Message image'],
    ['Complétez votre profil (prénom, nom, catégorie) pour participer au tchat.', 'Complete your profile (first name, last name, category) to join the chat.'],
    ['Retour au tchat', 'Back to chat'],
    ['Profil enregistré.', 'Profile saved.'],
    ['Enregistrer', 'Save'],
    ['Retour', 'Back'],
    ['Message privé', 'Private message'],
    ['Bloquer cet utilisateur ?', 'Block this user?'],
    ['Bloquer', 'Block'],
    ['Débloquer', 'Unblock'],
    ['Valider', 'Approve'],
    ['Refuser', 'Reject'],
    ['Modérateur', 'Moderator'],
    ['Rétrograder', 'Demote'],
    ['En attente', 'Pending'],
    ['Utilisateurs', 'Users'],
    ['Aucun compte en attente.', 'No account pending.'],
    ['Le fichier choisi n’est pas une image.', 'The selected file is not an image.'],
    ['Image trop lourde (15 Mo maximum).', 'Image too large (15 MB maximum).'],
    ['Erreur image : ', 'Image error: '],
    ['Message trop long (2000 caractères maximum).', 'Message too long (2000 characters maximum).'],
    ['Doucement 🙂 Patientez un instant avant le prochain message.', 'Easy 🙂 Wait a moment before the next message.'],
    ['Hors ligne : message mis en attente, il partira automatiquement.', 'Offline: message queued, it will be sent automatically.'],
    ['Connexion perdue : message mis en attente, envoi automatique au retour du réseau.', 'Connection lost: message queued, sent automatically when the network returns.'],
    ['Envoi impossible : ', 'Cannot send: '],
    ['erreur inconnue', 'unknown error'],
    ['Un message en attente a été refusé par le serveur.', 'A queued message was refused by the server.'],
    ['Bienvenue sur Munokolive, ', 'Welcome to Munokolive, '],
    ['Afficher ', 'Show '],
    [' de plus', ' more'],
    [' membres', ' members'],
    [' membre', ' member'],
    [' membre', ' member'],
    ['Vu ', 'Seen '],
    ['à l’instant', 'just now'],
    ['Ouvrir Hermes Guide', 'Open Hermes Guide'],
    ['Image', 'Image'],
    ['Emojis', 'Emojis']
  ];
  var MK_EN_MAP = {};
  MK_EN_PAIRS.forEach(function (p) { if (!MK_EN_MAP[p[0]]) MK_EN_MAP[p[0]] = p[1]; });
  var MK_EN_RE = new RegExp(Object.keys(MK_EN_MAP).sort(function (a, b) { return b.length - a.length; }).map(function (k) {
    return k.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }).join('|'), 'g');
  var MK_EN_PATTERNS = [
    [/Connexion (\w+) non activée pour le moment\. Utilisez le lien e-mail ci-dessous\./g, '$1 sign-in is not enabled yet. Use the email link below.'],
    [/Bonjour ([^,]+), je vous aide à trouver les personnes et les groupes qui vous correspondent\./g, 'Hello $1, I help you find people and groups that match you.'],
    [/Il vous reste (\d+) questions? IA aujourd’hui\./g, 'You have $1 AI question(s) left today.'],
    [/Vu il y a (\d+) min/g, 'Seen $1 min ago'],
    [/Vu il y a (\d+) h/g, 'Seen $1 h ago'],
    [/Vu il y a (\d+) j/g, 'Seen $1 d ago'],
    [/il y a (\d+) min/g, '$1 min ago'],
    [/il y a (\d+) h/g, '$1 h ago'],
    [/il y a (\d+) j/g, '$1 d ago']
  ];
  function mkTr(s) {
    if (!IS_EN || typeof s !== 'string' || !s) return s;
    var out = s;
    for (var i = 0; i < MK_EN_PATTERNS.length; i++) out = out.replace(MK_EN_PATTERNS[i][0], MK_EN_PATTERNS[i][1]);
    out = out.replace(MK_EN_RE, function (m) { return MK_EN_MAP[m]; });
    return out;
  }
  // Contenu écrit par les utilisateurs : jamais traduit.
  var MK_I18N_SKIP = '.bubble, .mk-dm-name, .mk-bubble-name, .mk-guide-ai-text, .mk-guide-person-name, .mk-admin-row .name, .mk-person .name, .mk-msg .name, .mk-ms-me .name, script, style, textarea';
  function mkI18nSkip(el) { return !!(el && el.closest && el.closest(MK_I18N_SKIP)); }
  function mkTrTextNode(n) {
    if (!IS_EN || !n || n.nodeType !== 3) return;
    var p = n.parentElement;
    if (!p || mkI18nSkip(p)) return;
    var v = mkTr(n.nodeValue);
    if (v !== n.nodeValue) n.nodeValue = v;
  }
  function mkTrAttrs(el) {
    if (!IS_EN || !el || el.nodeType !== 1 || mkI18nSkip(el)) return;
    ['placeholder', 'title', 'aria-label'].forEach(function (a) {
      if (el.hasAttribute(a)) {
        var cur = el.getAttribute(a);
        var v = mkTr(cur);
        if (v !== cur) el.setAttribute(a, v);
      }
    });
  }
  function mkTranslateDom(root) {
    if (!IS_EN || !root) return;
    if (root.nodeType === 3) { mkTrTextNode(root); return; }
    var start = root.nodeType === 9 ? root.body : root;
    if (!start || start.nodeType !== 1) return;
    mkTrAttrs(start);
    var walker = document.createTreeWalker(start, NodeFilter.SHOW_TEXT, null);
    var n; var list = [];
    while ((n = walker.nextNode())) list.push(n);
    list.forEach(mkTrTextNode);
    start.querySelectorAll('[placeholder],[title],[aria-label]').forEach(mkTrAttrs);
  }
  function mkStartI18n() {
    if (!IS_EN) return;
    mkTranslateDom(document.body);
    if (typeof MutationObserver === 'undefined') return;
    var mo = new MutationObserver(function (muts) {
      muts.forEach(function (m) {
        if (m.type === 'childList') {
          for (var i = 0; i < m.addedNodes.length; i++) {
            var nd = m.addedNodes[i];
            if (nd.nodeType === 3) mkTrTextNode(nd);
            else if (nd.nodeType === 1) mkTranslateDom(nd);
          }
        } else if (m.type === 'characterData') {
          mkTrTextNode(m.target);
        } else if (m.type === 'attributes') {
          mkTrAttrs(m.target);
        }
      });
    });
    mo.observe(document.body, { childList: true, subtree: true, characterData: true, attributes: true, attributeFilter: ['placeholder', 'title', 'aria-label'] });
  }

  var container = document.getElementById('mk-chat');
  if (!container) return;
  mkStartI18n();
  if (!window.supabase) { container.innerHTML = '<p class="mk-chat-empty">' + mkTr('Supabase SDK non chargé.') + '</p>'; return; }

  var client = window.supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

  var ROOMS = [
    { slug: 'musicien', label: IS_EN ? 'Musician & instrumentalist' : 'Musicien & instrumentiste' },
    { slug: 'chantre', label: IS_EN ? 'Singers' : 'Chantres' },
    { slug: 'homme_de_dieu', label: IS_EN ? 'Men of God' : 'Hommes de Dieu' },
    { slug: 'partenaire', label: IS_EN ? 'Partners' : 'Partenaires' }
  ];
  var CAT_LABEL = IS_EN
    ? { musicien: 'Musician & instrumentalist', chantre: 'Singer', homme_de_dieu: 'Man of God', partenaire: 'Partner' }
    : { musicien: 'Musicien & instrumentiste', chantre: 'Chantre', homme_de_dieu: 'Homme de Dieu', partenaire: 'Partenaire' };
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
    replyTo: null,
    pendingUsers: [],
    memberCommune: 'all',
    memberChurch: 'all',
    memberOnlineOnly: false,
    memberLimit: 60,
    outbox: [],
    netStatus: 'connecting',
    realtimeNonce: 0,
    prevOnline: {},
    heartbeatStarted: false,
    reconnectTimer: null,
    reconnectAttempt: 0,
    retrying: false,
    unreadRooms: {},
    unreadDms: {},
    unreadTimer: null,
    markReadTimer: null,
    unreadLoopStarted: false
  };

  // ---------- helpers ----------
  function avatarUrl(p) { if (p && p.avatar_url) return p.avatar_url; return FALLBACK_AVATAR; }
  function fullName(p) { if (!p) return ''; return (((p.first_name || '') + ' ' + (p.last_name || '')).trim()) || (p.email || ''); }
  function esc(s) { return (s || '').replace(/[&<>\"']/g, function (c) { return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]; }); }
  function timeStr(iso) { var d = new Date(iso); return d.toLocaleTimeString(IS_EN ? 'en-GB' : 'fr-FR', { hour: '2-digit', minute: '2-digit' }); }
  function dateStr(iso) { var d = new Date(iso); return d.toLocaleDateString(IS_EN ? 'en-GB' : 'fr-FR'); }
  function isAdmin() { return state.profile && (state.profile.role === 'admin'); }
  function isMod() { return state.profile && (state.profile.role === 'admin' || state.profile.role === 'moderator'); }
  function isApproved() { return state.profile && state.profile.status === 'approved'; }

  // ---------- MK Nexus : présence, orientation, fiabilité ----------
  var NET_LABELS = { ok: 'Temps réel', connecting: 'Connexion…', reconnecting: 'Reconnexion…', offline: 'Hors ligne' };
  var OUTBOX_PREFIX = 'mk_chat_outbox_v1_';
  var pollTimer = null;
  var lastSeenTimer = null;
  var toastTimer = null;
  var flushingOutbox = false;

  function normKey(v) { return (v || '').toString().trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, ''); }
  function sameText(a, b) { a = normKey(a); b = normKey(b); return !!(a && b && a === b); }

  function timeAgo(iso) {
    if (!iso) return '';
    var d = new Date(iso);
    if (isNaN(d.getTime())) return '';
    var s = Math.floor((Date.now() - d.getTime()) / 1000);
    if (s < 45) return 'à l’instant';
    if (s < 3600) return 'il y a ' + Math.max(1, Math.floor(s / 60)) + ' min';
    if (s < 86400) return 'il y a ' + Math.floor(s / 3600) + ' h';
    return 'il y a ' + Math.floor(s / 86400) + ' j';
  }

  function outboxKey() {
    return OUTBOX_PREFIX + ((state.session && state.session.user && state.session.user.id) || 'anon');
  }
  function loadOutbox() {
    try {
      var raw = localStorage.getItem(outboxKey());
      var arr = raw ? JSON.parse(raw) : [];
      return Array.isArray(arr) ? arr : [];
    } catch (e) { return []; }
  }
  function saveOutbox() {
    try { localStorage.setItem(outboxKey(), JSON.stringify(state.outbox || [])); } catch (e) {}
  }
  function isNetworkError(err) {
    if (typeof navigator !== 'undefined' && navigator.onLine === false) return true;
    var msg = (err && (err.message || err.error_description || err.details)) || '';
    if (err && err.code && !/network|fetch/i.test(msg + '')) return false;
    return /failed to fetch|networkerror|network error|fetch failed|load failed|timed out|timeout|offline/i.test(msg + '');
  }

  function showToast(message, type) {
    var t = document.querySelector('.mk-toast');
    if (!t) { t = document.createElement('div'); t.className = 'mk-toast'; document.body.appendChild(t); }
    t.className = 'mk-toast' + (type ? ' is-' + type : '');
    t.textContent = mkTr(message);
    if (typeof requestAnimationFrame === 'function') {
      requestAnimationFrame(function () { t.classList.add('is-show'); });
    } else { t.classList.add('is-show'); }
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { t.classList.remove('is-show'); }, 4200);
  }

  function setNetState(kind) {
    state.netStatus = kind;
    var el = document.getElementById('mk-net-state');
    if (!el) return;
    el.className = 'mk-net-state is-' + kind;
    var label = el.querySelector('span');
    if (label) label.textContent = NET_LABELS[kind] || NET_LABELS.connecting;
    el.title = kind === 'ok' ? 'Temps réel actif' : 'Cliquez pour relancer la connexion';
  }

  function affinityScore(m) {
    var p = state.profile || {};
    var s = 0;
    if (sameText(m.church, p.church)) s += 5;
    if (sameText(m.commune, p.commune)) s += 4;
    if (sameText(m.quartier, p.quartier)) s += 2;
    if (m.category && p.category && m.category === p.category) s += 2;
    if (m.profession && p.profession && sameText(m.profession, p.profession)) s += 1;
    return s;
  }

  function countOnlineInCategory(slug) {
    var n = 0;
    Object.keys(state.online).forEach(function (uid) {
      var meta = state.online[uid];
      var cat = meta && meta.category;
      if (!cat) {
        var member = (state.members || []).find(function (x) { return x.id === uid; });
        cat = member && member.category;
      }
      if (cat === slug) n++;
    });
    return n;
  }

  function buildFilterOptions(field, selected, placeholder) {
    var set = {}, values = [];
    (state.members || []).forEach(function (m) {
      var v = (m[field] || '').toString().trim();
      if (!v) return;
      var k = normKey(v);
      if (!set[k]) { set[k] = v; values.push(v); }
    });
    if (state.profile && state.profile[field]) {
      var pv = state.profile[field].toString().trim();
      if (pv && !set[normKey(pv)]) { set[normKey(pv)] = pv; values.push(pv); }
    }
    values.sort(function (a, b) { return a.localeCompare(b); });
    var html = '<option value="all">' + esc(placeholder) + '</option>';
    values.forEach(function (v) {
      html += '<option value="' + esc(v) + '"' + (selected !== 'all' && normKey(selected) === normKey(v) ? ' selected' : '') + '>' + esc(v) + '</option>';
    });
    return html;
  }

  function renderOnlineStrip() {
    var el = document.getElementById('mk-online-strip');
    if (!el || !state.session) return;
    var list = (state.members || []).filter(function (m) {
      return m.id !== state.session.user.id && !!state.online[m.id];
    });
    list.sort(function (a, b) {
      var d = affinityScore(b) - affinityScore(a);
      return d !== 0 ? d : fullName(a).localeCompare(fullName(b));
    });
    var total = list.length + 1;
    var html = '<div class="mk-online-head"><span class="mk-pulse-dot"></span><strong>En ligne maintenant</strong><span class="mk-online-count">' + total + '</span></div>';
    html += '<div class="mk-online-bubbles">';
    if (list.length) {
      list.slice(0, 14).forEach(function (m) {
        html += '<button type="button" class="mk-bubble-person" data-uid="' + esc(m.id) + '" title="' + esc(fullName(m)) + ' — ' + esc(CAT_LABEL[m.category] || '') + '">';
        html += '<span class="mk-bubble-ring"><img src="' + esc(avatarUrl(m)) + '" alt=""></span>';
        html += '<span class="mk-bubble-name">' + esc((m.first_name || fullName(m)).split(' ')[0]) + '</span></button>';
      });
      if (list.length > 14) html += '<span class="mk-online-more">+' + (list.length - 14) + '</span>';
    } else {
      html += '<span class="mk-online-empty">Vous êtes seul·e en ligne pour l’instant.</span>';
    }
    html += '</div>';
    el.innerHTML = html;
  }

  function updateRoomCounts() {
    document.querySelectorAll('.mk-ms-room').forEach(function (btn) {
      var el = btn.querySelector('.mk-room-count');
      if (!el) return;
      var n = countOnlineInCategory(btn.getAttribute('data-room'));
      el.textContent = n;
      el.style.display = n ? 'inline-flex' : 'none';
    });
  }

  function updatePresenceUI() {
    var prev = state.prevOnline || {};
    Object.keys(prev).forEach(function (uid) {
      if (!state.online[uid]) {
        var m = (state.members || []).find(function (x) { return x.id === uid; });
        if (m) m.last_seen = new Date().toISOString();
      }
    });
    state.prevOnline = {};
    Object.keys(state.online).forEach(function (uid) { state.prevOnline[uid] = true; });

    var fc = document.querySelector('.mk-ms-footer small');
    if (fc) fc.textContent = Object.keys(state.online).length + ' en ligne';
    updateRoomCounts();
    renderOnlineStrip();
    renderPeople();
    var dp = document.getElementById('mk-dm-presence');
    if (dp && state.mode === 'dm' && state.dmPartner) {
      var on = !!state.online[state.dmPartner.id];
      dp.className = 'mk-dm-presence' + (on ? ' is-on' : '');
      dp.textContent = on ? '● En ligne' : '○ Hors ligne';
    }
  }

  function touchLastSeen() {
    if (!state.session || !state.profile) return;
    var now = new Date().toISOString();
    state.profile.last_seen = now;
    try {
      client.from('profiles').update({ last_seen: now }).eq('id', state.session.user.id).then(function () {}, function () {});
    } catch (e) {}
  }

  function initPresenceHeartbeat() {
    if (state.heartbeatStarted) return;
    state.heartbeatStarted = true;
    touchLastSeen();
    lastSeenTimer = setInterval(function () {
      if (state.session && document.visibilityState === 'visible') touchLastSeen();
    }, 120000);
    document.addEventListener('visibilitychange', function () {
      if (state.session && document.visibilityState === 'visible') touchLastSeen();
    });
    window.addEventListener('pagehide', function () { if (state.session) touchLastSeen(); });
  }

  function pendingForCurrent() {
    if (!state.session) return [];
    var uid = state.session.user.id;
    return (state.outbox || []).filter(function (it) {
      if (it.sender_id !== uid) return false;
      if (state.mode === 'room') return it.kind === 'room' && it.room === state.room;
      if (state.mode === 'dm' && state.dmPartner) return it.kind === 'dm' && it.recipient_id === state.dmPartner.id;
      return false;
    }).map(function (it) {
      return { id: it.id, _pending: true, created_at: it.created_at, content: it.content, image_url: it.image_url, user_id: uid, sender_id: uid, recipient_id: it.recipient_id, profiles: state.profile };
    });
  }
  function addToOutbox(item) { state.outbox = state.outbox || []; state.outbox.push(item); saveOutbox(); }
  function removeLocalMessage(id, kind) {
    var arr = kind === 'room' ? state.messages : state.dms;
    for (var i = arr.length - 1; i >= 0; i--) if (arr[i].id === id) arr.splice(i, 1);
  }
  function reconcilePending(kind, row) {
    var uid = row.user_id || row.sender_id;
    var content = row.content || '';
    var arr = kind === 'room' ? state.messages : state.dms;
    for (var i = arr.length - 1; i >= 0; i--) {
      var m = arr[i];
      if (!m._pending) continue;
      if ((m.user_id || m.sender_id) !== uid) continue;
      if ((m.content || '') !== content) continue;
      if (Math.abs(new Date(m.created_at) - new Date(row.created_at)) < 30000) arr.splice(i, 1);
    }
    var changed = false;
    state.outbox = (state.outbox || []).filter(function (it) {
      if (it.kind !== kind) return true;
      if (it.sender_id !== uid) return true;
      if ((it.content || '') !== content) return true;
      if (kind === 'room' && it.room !== row.room) return true;
      if (kind === 'dm' && it.recipient_id !== row.recipient_id && it.recipient_id !== row.sender_id) return true;
      if (Math.abs(new Date(it.created_at) - new Date(row.created_at)) > 30000) return true;
      changed = true;
      return false;
    });
    if (changed) saveOutbox();
  }
  function upsertRoomMessage(row) {
    if (!row || !row.id) return;
    reconcilePending('room', row);
    if (!state.messages.some(function (m) { return m.id === row.id; })) state.messages.push(row);
    state.messages.sort(function (a, b) { return new Date(a.created_at) - new Date(b.created_at); });
  }
  function upsertDmMessage(row) {
    if (!row || !row.id) return;
    reconcilePending('dm', row);
    if (!state.dms.some(function (m) { return m.id === row.id; })) state.dms.push(row);
    state.dms.sort(function (a, b) { return new Date(a.created_at) - new Date(b.created_at); });
  }
  async function flushOutbox() {
    if (flushingOutbox || !state.session || !navigator.onLine || !state.outbox || !state.outbox.length) return;
    flushingOutbox = true;
    var uid = state.session.user.id;
    var remaining = state.outbox.slice();
    try {
      for (var i = 0; i < remaining.length; i++) {
        var item = remaining[i];
        if (item.sender_id !== uid) { remaining.splice(i, 1); i--; continue; }
        var payload = item.kind === 'room'
          ? { room: item.room, user_id: uid, content: item.content, image_url: item.image_url || null }
          : { sender_id: uid, recipient_id: item.recipient_id, content: item.content, image_url: item.image_url || null };
        var table = item.kind === 'room' ? 'messages' : 'direct_messages';
        var res = await client.from(table).insert(payload).select().single();
        if (res.error) {
          if (isNetworkError(res.error)) break;
          remaining.splice(i, 1); i--;
          showToast('Un message en attente a été refusé par le serveur.', 'err');
          continue;
        }
        remaining.splice(i, 1); i--;
        if (item.kind === 'room') {
          if (state.mode === 'room' && item.room === state.room) upsertRoomMessage(res.data);
        } else if (state.mode === 'dm' && state.dmPartner && item.recipient_id === state.dmPartner.id) {
          upsertDmMessage(res.data);
        }
      }
    } finally {
      state.outbox = remaining;
      saveOutbox();
      flushingOutbox = false;
      if (state.mode === 'room' || state.mode === 'dm') renderMessages();
    }
  }

  function clearReconnectTimer() {
    if (state.reconnectTimer) { clearTimeout(state.reconnectTimer); state.reconnectTimer = null; }
  }

  function markRealtimeOk() {
    clearReconnectTimer();
    state.reconnectAttempt = 0;
    setNetState('ok');
    stopPolling();
  }

  function scheduleAutoReconnect() {
    if (!state.session || !navigator.onLine || state.netStatus === 'ok') return;
    if (state.reconnectTimer) return;
    var attempt = state.reconnectAttempt || 0;
    state.reconnectAttempt = attempt + 1;
    var delay = Math.min(60000, 5000 * Math.pow(2, Math.min(attempt, 3)));
    state.reconnectTimer = setTimeout(function () {
      state.reconnectTimer = null;
      if (state.session && state.netStatus !== 'ok' && navigator.onLine) retryRealtime();
    }, delay);
  }

  function startPolling() {
    if (pollTimer) return;
    pollTimer = setInterval(function () { pollNewMessages(); }, 8000);
  }
  function stopPolling() {
    if (pollTimer) { clearInterval(pollTimer); pollTimer = null; }
  }
  async function pollNewMessages() {
    if (!state.session || document.hidden || state.netStatus === 'offline') return;
    if (state.netStatus === 'ok') { stopPolling(); return; }
    try {
      if (state.mode === 'room') {
        var last = null;
        for (var i = state.messages.length - 1; i >= 0; i--) {
          if (!state.messages[i]._pending) { last = state.messages[i].created_at; break; }
        }
        var q = client.from('messages').select('id, content, image_url, created_at, user_id, profiles(first_name,last_name,avatar_url,category,profession)').eq('room', state.room);
        if (last) q = q.gt('created_at', last);
        var res = await q.order('created_at', { ascending: true }).limit(100);
        if (res && res.data && res.data.length) {
          res.data.forEach(function (row) { upsertRoomMessage(row); });
          renderMessages(); scrollMessages();
        }
      } else if (state.mode === 'dm' && state.dmPartner) {
        var uid = state.session.user.id, pid = state.dmPartner.id;
        var lastDm = null;
        for (var j = state.dms.length - 1; j >= 0; j--) {
          if (!state.dms[j]._pending) { lastDm = state.dms[j].created_at; break; }
        }
        var qd = client.from('direct_messages').select('*').or('and(sender_id.eq.' + uid + ',recipient_id.eq.' + pid + '),and(sender_id.eq.' + pid + ',recipient_id.eq.' + uid + ')');
        if (lastDm) qd = qd.gt('created_at', lastDm);
        var rd = await qd.order('created_at', { ascending: true }).limit(100);
        if (rd && rd.data && rd.data.length) {
          rd.data.forEach(function (row) { upsertDmMessage(row); });
          renderMessages(); scrollMessages();
        }
      }
    } catch (e) { /* le réseau n'est toujours pas revenu */ }
  }

  function retryRealtime() {
    if (!state.session || state.retrying) return;
    state.retrying = true;
    var draftEl = document.getElementById('mk-input');
    var draft = draftEl ? draftEl.value : '';
    setNetState('connecting');
    subscribeGlobalPresence();
    var finish = function () {
      state.retrying = false;
      var i = document.getElementById('mk-input');
      if (i && draft && !i.value) i.value = draft;
    };
    if (state.mode === 'room') subscribeRoom(state.room).then(finish, finish);
    else if (state.mode === 'dm' && state.dmPartner) subscribeDm(state.dmPartner.id).then(finish, finish);
    else finish();
  }

  // ---------- HERMES GUIDE : orientation locale, zéro quota, aucun message publié ----------
  var guideLastFocus = null;
  var guideAiBusy = false;
  var GUIDE_STOP = { de: 1, du: 1, des: 1, la: 1, le: 1, les: 1, et: 1, en: 1, au: 1, aux: 1, un: 1, une: 1, pour: 1, mon: 1, ma: 1, mes: 1, dans: 1, sur: 1, avec: 1, qui: 1, que: 1, je: 1, tu: 1, il: 1, elle: 1, nous: 1, vous: 1, ils: 1, cherche: 1, trouve: 1, trouver: 1, recherche: 1, membre: 1, membres: 1, suis: 1, the: 1, of: 1, a: 1, an: 1, and: 1, in: 1, on: 1, at: 1, for: 1, my: 1, me: 1, with: 1, who: 1, that: 1, i: 1, you: 1, am: 1, is: 1, are: 1, find: 1, search: 1, looking: 1, member: 1, members: 1, people: 1, person: 1, online: 1 };
  var GUIDE_SYNONYMS = {
    musicien: 'musicienne guitariste pianiste batteur instrumentiste groupe musique musician guitarist pianist drummer instrumentalist band music',
    chantre: 'chanteur chanteuse choriste chorale chant singer vocalist choir worship',
    homme_de_dieu: 'pasteur predicateur evangeliste prophete apotre serviteur pretre pastor preacher evangelist prophet apostle servant priest',
    partenaire: 'sponsor mecenes mecene entreprise marque partenaire patron partner company brand'
  };

  function guideTokens(query) {
    return normKey(query).split(/[^a-z0-9]+/).filter(function (t) { return t.length > 1 && !GUIDE_STOP[t]; });
  }
  function guideCandidates() {
    if (!state.session) return [];
    return (state.members || []).filter(function (m) {
      return m.id !== state.session.user.id && (!m.status || m.status === 'approved');
    });
  }
  function guideScore(m) { return affinityScore(m) + (state.online[m.id] ? 3 : 0); }
  function guideReasonTags(m) {
    var p = state.profile || {};
    var t = '';
    if (sameText(m.church, p.church)) t += '<span class="mk-tag is-church">Même église</span>';
    if (sameText(m.commune, p.commune)) t += '<span class="mk-tag is-commune">Même commune</span>';
    if (sameText(m.quartier, p.quartier)) t += '<span class="mk-tag is-quartier">Même quartier</span>';
    if (m.category && p.category && m.category === p.category) t += '<span class="mk-tag">Votre catégorie</span>';
    return t;
  }
  function guideSearch(query) {
    var tokens = guideTokens(query);
    var full = [], partial = [];
    guideCandidates().forEach(function (m) {
      if (!tokens.length) { full.push({ m: m, hits: 0, score: guideScore(m) }); return; }
      var fields = {
        all: normKey(fullName(m) + ' ' + (m.profession || '') + ' ' + (m.commune || '') + ' ' + (m.quartier || '') + ' ' + (m.church || '') + ' ' + (CAT_LABEL[m.category] || '') + ' ' + (GUIDE_SYNONYMS[m.category] || '') + (state.online[m.id] ? ' en ligne connecte connectee disponible dispo ' : '')),
        category: normKey(CAT_LABEL[m.category] || ''),
        church: normKey(m.church || ''),
        commune: normKey(m.commune || ''),
        quartier: normKey(m.quartier || ''),
        profession: normKey(m.profession || ''),
        name: normKey(fullName(m))
      };
      var hits = 0, score = 0;
      tokens.forEach(function (t) {
        if (fields.all.indexOf(t) === -1) return;
        hits++;
        score += 4;
        if (fields.name.indexOf(t) !== -1) score += 3;
        if (fields.category.indexOf(t) !== -1) score += 4;
        if (fields.church.indexOf(t) !== -1) score += 5;
        if (fields.commune.indexOf(t) !== -1) score += 3;
        if (fields.quartier.indexOf(t) !== -1) score += 2;
        if (fields.profession.indexOf(t) !== -1) score += 2;
      });
      if (!hits) return;
      var entry = { m: m, hits: hits, score: score };
      if (hits === tokens.length) full.push(entry); else partial.push(entry);
    });
    var pool = full.length ? full : partial;
    pool.sort(function (a, b) {
      if (a.hits !== b.hits) return b.hits - a.hits;
      var sa = a.score + guideScore(a.m), sb = b.score + guideScore(b.m);
      if (sa !== sb) return sb - sa;
      var oa = state.online[a.m.id] ? 1 : 0, ob = state.online[b.m.id] ? 1 : 0;
      if (oa !== ob) return ob - oa;
      return fullName(a.m).localeCompare(fullName(b.m));
    });
    return pool.slice(0, 8);
  }
  function renderGuideResults(query) {
    var host = document.getElementById('mk-guide-results');
    if (!host) return;
    var trimmed = (query || '').trim();
    var useQuery = guideTokens(trimmed).length > 0;
    var results = guideSearch(trimmed);
    var title = useQuery ? 'Résultats pour « ' + esc(trimmed) + ' »' : 'Suggestions pour vous';
    var sub = useQuery
      ? (results.length ? 'Classés selon votre profil et la présence en ligne.' : 'Aucun membre ne correspond. Essayez une catégorie, une commune, un quartier ou une église.')
      : 'D’après votre église, votre commune, votre quartier et votre catégorie.';
    var html = '<div class="mk-guide-section"><h3 class="mk-guide-section-title">' + title + '</h3><p class="mk-guide-section-sub">' + sub + '</p><div class="mk-guide-results">';
    if (results.length) {
      results.forEach(function (r) {
        var m = r.m;
        var on = !!state.online[m.id];
        var meta1 = (on ? '<span class="mk-pres is-on">● En ligne</span>' : '<span class="mk-pres">' + (m.last_seen ? 'Vu ' + timeAgo(m.last_seen) : 'Hors ligne') + '</span>') + ' · ' + esc(CAT_LABEL[m.category] || '') + (m.profession ? ' · ' + esc(m.profession) : '');
        var meta2 = '';
        if (m.church) meta2 += '⛪ ' + esc(m.church);
        if (m.commune) meta2 += (meta2 ? ' · ' : '') + '📍 ' + esc(m.commune) + (m.quartier ? ' · ' + esc(m.quartier) : '');
        var tags = guideReasonTags(m);
        html += '<button type="button" class="mk-guide-person" data-guide-dm="' + esc(m.id) + '">';
        html += '<img src="' + esc(avatarUrl(m)) + '" alt="">';
        html += '<span class="mk-guide-person-info"><span class="mk-guide-person-name">' + esc(fullName(m)) + '</span>';
        html += '<span class="mk-guide-person-meta">' + meta1 + '</span>';
        if (meta2) html += '<span class="mk-guide-person-meta">' + meta2 + '</span>';
        if (tags) html += '<span class="mk-tags">' + tags + '</span>';
        html += '</span><span class="mk-guide-dm-btn">Écrire</span></button>';
      });
    } else {
      html += '<div class="mk-guide-empty">' + (useQuery ? 'Aucun membre ne correspond à cette recherche.' : 'Aucun autre membre pour l’instant.') + '</div>';
    }
    html += '</div></div>';
    host.innerHTML = html;
  }
  function renderGuide() {
    var body = document.getElementById('mk-guide-body');
    if (!body) return;
    var p = state.profile || {};
    var ctx = '';
    if (p.category) ctx += '<span class="mk-tag">' + esc(CAT_LABEL[p.category] || '') + '</span>';
    if (p.church) ctx += '<span class="mk-tag is-church">⛪ ' + esc(p.church) + '</span>';
    if (p.commune) ctx += '<span class="mk-tag is-commune">📍 ' + esc(p.commune) + (p.quartier ? ' · ' + esc(p.quartier) : '') + '</span>';
    var quick = '';
    if (p.church) quick += '<button type="button" data-guide-action="church">Mon église</button>';
    if (p.commune) quick += '<button type="button" data-guide-action="commune">Ma commune</button>';
    if (p.category) quick += '<button type="button" data-guide-action="category">' + esc(CAT_LABEL[p.category] || 'Ma catégorie') + '</button>';
    quick += '<button type="button" data-guide-action="online">● En ligne</button>';
    var html = '<div class="mk-guide-intro"><p>Bonjour ' + esc(p.first_name || '') + ', je vous aide à trouver les personnes et les groupes qui vous correspondent. <strong>Je n’écris jamais dans les salons et je ne lis pas vos messages privés.</strong></p>';
    if (!p.church || !p.commune) html += '<p class="mk-guide-hint">Complétez votre église et votre commune dans votre profil pour des suggestions plus précises.</p>';
    html += '</div>';
    html += '<div class="mk-guide-context">' + (ctx || '<span class="mk-tag">Profil à compléter</span>') + '</div>';
    html += '<form class="mk-guide-search" id="mk-guide-form" autocomplete="off"><input id="mk-guide-q" type="search" maxlength="500" placeholder="Ex. guitariste, Cocody, église Miva…" aria-label="Recherche guidée"><button type="submit">Chercher</button></form>';
    html += '<div class="mk-guide-quick" id="mk-guide-quick">' + quick + '</div>';
    html += '<div id="mk-guide-results"></div>';
    if (AI_ENABLED) {
      html += '<div class="mk-guide-ai"><button type="button" class="mk-guide-ai-btn" id="mk-guide-ai-btn"><span class="mk-guide-orb mk-guide-orb--sm">✦</span><span>Demander à Hermes IA</span></button><div class="mk-guide-ai-out" id="mk-guide-ai-out" aria-live="polite"></div></div>';
    }
    html += '<p class="mk-guide-note">Les suggestions sont calculées à partir des profils publics (catégorie, église, commune, quartier, présence en ligne) et affichées uniquement pour vous. Aucune suggestion n’est publiée dans le tchat.' + (AI_ENABLED ? ' Hermes IA reçoit votre question et les profils publics utiles ; il ne lit pas vos messages privés, ne publie rien dans le tchat et reste limité en questions par jour.' : '') + '</p>';
    body.innerHTML = html;
    renderGuideResults('');
    var form = document.getElementById('mk-guide-form');
    if (form) form.addEventListener('submit', function (e) {
      e.preventDefault();
      guideResetAi();
      var q = document.getElementById('mk-guide-q');
      renderGuideResults(q ? q.value : '');
    });
    var aiBtn = document.getElementById('mk-guide-ai-btn');
    if (aiBtn) aiBtn.addEventListener('click', guideAskAi);
  }
  function guideResetAi() {
    var out = document.getElementById('mk-guide-ai-out');
    if (out) {
      out.className = 'mk-guide-ai-out';
      out.innerHTML = '';
    }
    var btn = document.getElementById('mk-guide-ai-btn');
    if (btn) {
      btn.disabled = false;
      btn.classList.remove('is-loading');
      btn.removeAttribute('aria-busy');
    }
  }
  function guideAiError(message) {
    var out = document.getElementById('mk-guide-ai-out');
    if (!out) return;
    out.className = 'mk-guide-ai-out is-error';
    out.textContent = message;
  }
  function guideAiPlain(text) {
    return String(text || '')
      .replace(/\*\*(.*?)\*\*/g, '$1')
      .replace(/__(.*?)__/g, '$1')
      .replace(/^\s{0,3}#{1,6}\s*/gm, '')
      .replace(/^\s{0,3}[-*]\s+/gm, '• ')
      .replace(/\r/g, '');
  }
  async function guideAskAi() {
    var btn = document.getElementById('mk-guide-ai-btn');
    var out = document.getElementById('mk-guide-ai-out');
    var input = document.getElementById('mk-guide-q');
    if (!btn || !out || guideAiBusy) return;
    var q = (input && input.value ? input.value : '').trim();
    if (!q) {
      guideAiError('Écrivez d’abord une question dans la barre de recherche.');
      return;
    }
    if (q.length > 500) q = q.slice(0, 500);
    guideAiBusy = true;
    btn.disabled = true;
    btn.classList.add('is-loading');
    btn.setAttribute('aria-busy', 'true');
    out.className = 'mk-guide-ai-out is-loading';
    out.innerHTML = '<div class="mk-guide-ai-loading"><span class="mk-guide-ai-dot"></span>Hermes réfléchit…</div>';
    try {
      var sessRes = null;
      try { sessRes = await client.auth.getSession(); } catch (e) {}
      var sess = (sessRes && sessRes.data && sessRes.data.session) || state.session;
      var accessToken = sess && sess.access_token;
      if (!accessToken) {
        guideAiError('Connectez-vous pour utiliser Hermes IA.');
        return;
      }
      var matches = guideSearch(q);
      var candidates = matches.slice(0, 5).map(function (r) {
        var m = r.m;
        return {
          name: fullName(m),
          category: CAT_LABEL[m.category] || '',
          profession: m.profession || '',
          church: m.church || '',
          commune: m.commune || '',
          quartier: m.quartier || '',
          online: !!state.online[m.id]
        };
      });
      var p = state.profile || {};
      var profile = {
        first_name: p.first_name || '',
        category: CAT_LABEL[p.category] || '',
        church: p.church || '',
        commune: p.commune || '',
        quartier: p.quartier || ''
      };
      var res = await fetch(AI_URL, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': 'Bearer ' + accessToken
        },
        body: JSON.stringify({ question: q, candidates: candidates, profile: profile })
      });
      var data = null;
      try { data = await res.json(); } catch (e) {}
      if (!res.ok || !data || !data.ok) {
        guideAiError((data && data.message) ? data.message : 'Hermes IA est momentanément indisponible.');
        return;
      }
      out.className = 'mk-guide-ai-out is-ok';
      out.innerHTML = '<div class="mk-guide-ai-tag"><span class="mk-guide-orb mk-guide-orb--sm">✦</span>Hermes IA</div><div class="mk-guide-ai-text"></div><div class="mk-guide-ai-usage"></div>';
      var textEl = out.querySelector('.mk-guide-ai-text');
      if (textEl) textEl.textContent = guideAiPlain(data.answer);
      var usage = [];
      if (typeof data.remaining_user === 'number') {
        usage.push('Il vous reste ' + data.remaining_user + ' question' + (data.remaining_user > 1 ? 's' : '') + ' IA aujourd’hui.');
      }
      if (data.cached) usage.push('Réponse en cache.');
      var usageEl = out.querySelector('.mk-guide-ai-usage');
      if (usageEl) usageEl.textContent = usage.join(' ');
      if (out.scrollIntoView) out.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
    } catch (e) {
      guideAiError('Hermes IA est momentanément indisponible. Réessayez dans un instant.');
    } finally {
      guideAiBusy = false;
      if (btn) {
        btn.disabled = false;
        btn.classList.remove('is-loading');
        btn.removeAttribute('aria-busy');
      }
    }
  }
  function ensureGuideDom() {
    if (document.getElementById('mk-guide-backdrop')) return;
    var wrap = document.createElement('div');
    wrap.id = 'mk-guide-backdrop';
    wrap.className = 'mk-guide-backdrop';
    wrap.innerHTML = '<section class="mk-guide" role="dialog" aria-modal="true" aria-labelledby="mk-guide-title" tabindex="-1">' +
      '<div class="mk-guide-head"><div class="mk-guide-brand"><span class="mk-guide-orb">✦</span><div><h2 id="mk-guide-title">Hermes Guide</h2><p>Votre boussole dans le tchat — suggestions privées, jamais de message envoyé à votre place.</p></div></div>' +
      '<button type="button" class="mk-guide-close" id="mk-guide-close" aria-label="Fermer Hermes Guide">✕</button></div>' +
      '<div class="mk-guide-body" id="mk-guide-body"></div></section>';
    document.body.appendChild(wrap);
    wrap.addEventListener('click', function (e) { if (e.target === wrap) closeGuide(); });
    document.getElementById('mk-guide-close').addEventListener('click', closeGuide);
    document.getElementById('mk-guide-body').addEventListener('click', function (e) {
      var dmBtn = e.target && e.target.closest ? e.target.closest('[data-guide-dm]') : null;
      if (dmBtn) {
        var id = dmBtn.getAttribute('data-guide-dm');
        var m = (state.members || []).find(function (x) { return x.id === id; });
        closeGuide();
        if (m) openDm(m);
        return;
      }
      var act = e.target && e.target.closest ? e.target.closest('[data-guide-action]') : null;
      if (act) applyGuideFilter(act.getAttribute('data-guide-action'));
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && wrap.classList.contains('is-open')) closeGuide();
    });
  }
  function openGuide() {
    ensureGuideDom();
    var wrap = document.getElementById('mk-guide-backdrop');
    if (!wrap) return;
    guideLastFocus = document.activeElement;
    renderGuide();
    wrap.classList.add('is-open');
    document.body.classList.add('mk-guide-open');
    var close = document.getElementById('mk-guide-close');
    if (close) close.focus();
  }
  function closeGuide() {
    var wrap = document.getElementById('mk-guide-backdrop');
    if (wrap) wrap.classList.remove('is-open');
    document.body.classList.remove('mk-guide-open');
    if (guideLastFocus && guideLastFocus.focus) guideLastFocus.focus();
    guideLastFocus = null;
  }
  function applyGuideFilter(kind) {
    var p = state.profile || {};
    state.memberFilter = 'all';
    state.memberCommune = 'all';
    state.memberChurch = 'all';
    state.memberOnlineOnly = false;
    state.memberLimit = 60;
    if (kind === 'church' && p.church) state.memberChurch = p.church;
    if (kind === 'commune' && p.commune) state.memberCommune = p.commune;
    if (kind === 'category' && p.category) state.memberFilter = p.category;
    if (kind === 'online') state.memberOnlineOnly = true;
    var fc = document.getElementById('mk-filter-commune');
    if (fc) fc.value = state.memberCommune;
    var fch = document.getElementById('mk-filter-church');
    if (fch) fch.value = state.memberChurch;
    renderChips();
    renderPeople();
    closeGuide();
    if (window.matchMedia && window.matchMedia('(max-width: 1099px)').matches) {
      var tabBtn = document.querySelector('.mk-mobile-tabs button[data-tab="people"]');
      if (tabBtn) tabBtn.click();
    }
    showToast('Filtre appliqué à la liste des personnes.', 'ok');
  }

  var lightboxEl = null;
  var lightboxLastFocus = null;
  function ensureLightboxDom() {
    if (lightboxEl && document.body.contains(lightboxEl)) return lightboxEl;
    lightboxEl = document.createElement('div');
    lightboxEl.id = 'mk-lightbox';
    lightboxEl.className = 'mk-lightbox';
    lightboxEl.setAttribute('role', 'dialog');
    lightboxEl.setAttribute('aria-modal', 'true');
    lightboxEl.setAttribute('aria-label', 'Image du message');
    lightboxEl.innerHTML = '<button type="button" class="mk-lightbox-close" aria-label="Fermer l’image">✕</button><img alt="Image du message">';
    document.body.appendChild(lightboxEl);
    lightboxEl.addEventListener('click', function (e) { if (e.target === lightboxEl) closeLightbox(); });
    lightboxEl.querySelector('.mk-lightbox-close').addEventListener('click', closeLightbox);
    return lightboxEl;
  }
  function openLightbox(src) {
    if (!src) return;
    var box = ensureLightboxDom();
    lightboxLastFocus = document.activeElement;
    box.querySelector('img').src = src;
    box.classList.add('is-open');
    document.body.classList.add('mk-lightbox-open');
    var close = box.querySelector('.mk-lightbox-close');
    if (close) close.focus();
  }
  function closeLightbox() {
    if (!lightboxEl) return;
    lightboxEl.classList.remove('is-open');
    document.body.classList.remove('mk-lightbox-open');
    lightboxEl.querySelector('img').removeAttribute('src');
    if (lightboxLastFocus && lightboxLastFocus.focus) lightboxLastFocus.focus();
    lightboxLastFocus = null;
  }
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
    var lang = IS_EN ? 'en' : 'fr';
    var res = await client.auth.signInWithOtp({ email: email, options: { emailRedirectTo: window.location.origin + '/tchat/?lang=' + lang, data: { lang: lang } } });
    btn.disabled = false; btn.textContent = 'Recevoir un lien de connexion par e-mail (1 clic)';
    if (res.error) { err.textContent = res.error.message; return; }
    ok.textContent = 'Lien envoyé. Ouvrez votre boîte mail et cliquez sur le lien pour vous connecter.';
  }

  async function doOAuth(provider) {
    var err = document.getElementById('mk-login-err');
    err.textContent = '';
    var res = await client.auth.signInWithOAuth({ provider: provider, options: { redirectTo: window.location.origin + '/tchat/?lang=' + (IS_EN ? 'en' : 'fr') } });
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
      options: { data: { first_name: first, last_name: last, category: cat, profession: prof, gender: gender, church: church, commune: commune, quartier: quartier, bio: bio, lang: IS_EN ? 'en' : 'fr' } }
    });
    if (res.error) { btn.disabled = false; btn.textContent = 'Créer mon compte'; err.textContent = res.error.message; return; }

    var session = res.data.session;
    if (session && file) { await uploadAvatar(session.user.id, file); }
    btn.disabled = false; btn.textContent = 'Créer mon compte';
    ok.textContent = 'Compte créé. En attente de validation par l’administrateur.';
    await afterAuth(res.data.session || (await client.auth.getSession()).data.session);
  }

  function compressImage(file, maxDim, quality) {
    return new Promise(function (resolve) {
      if (!file || !/^image\//.test(file.type || '') || file.type === 'image/gif' || file.type === 'image/svg+xml' || file.size < 200 * 1024) {
        resolve(file); return;
      }
      var url = URL.createObjectURL(file);
      var done = false;
      function finish(blob) {
        if (done) return;
        done = true;
        URL.revokeObjectURL(url);
        resolve(blob && blob.size && blob.size < file.size ? blob : file);
      }
      function draw(img) {
        var w = img.naturalWidth || img.width, h = img.naturalHeight || img.height;
        if (!w || !h) { finish(null); return; }
        var scale = Math.min(1, maxDim / Math.max(w, h));
        var canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(w * scale));
        canvas.height = Math.max(1, Math.round(h * scale));
        var ctx = canvas.getContext('2d');
        if (!ctx) { finish(null); return; }
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        var dataUrl = '';
        try { dataUrl = canvas.toDataURL('image/webp', quality); } catch (e) {}
        if (!dataUrl || dataUrl.indexOf('data:image/') !== 0) {
          try { dataUrl = canvas.toDataURL('image/jpeg', quality); } catch (e2) { dataUrl = ''; }
        }
        if (!dataUrl || dataUrl.indexOf('data:image/') !== 0) { finish(null); return; }
        try {
          var parts = dataUrl.split(',');
          var mime = (parts[0].match(/data:([^;]+)/) || [])[1] || 'image/jpeg';
          var bin = atob(parts[1]);
          var bytes = new Uint8Array(bin.length);
          for (var i = 0; i < bin.length; i++) bytes[i] = bin.charCodeAt(i);
          finish(new Blob([bytes], { type: mime }));
        } catch (e3) { finish(null); }
      }
      var img = new Image();
      img.onload = function () { draw(img); };
      img.onerror = function () { finish(null); };
      img.src = url;
    });
  }
  function imageExtension(file) {
    if (file.type === 'image/webp') return 'webp';
    if (file.type === 'image/png') return 'png';
    if (file.type === 'image/gif') return 'gif';
    return 'jpg';
  }

  async function uploadAvatar(uid, file) {
    file = await compressImage(file, 512, 0.85);
    var ext = imageExtension(file);
    var path = uid + '/avatar.' + ext;
    var up = await client.storage.from('avatars').upload(path, file, { upsert: true, contentType: file.type || 'image/jpeg' });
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
        state.outbox = loadOutbox();
        state.unreadRooms = {};
        state.unreadDms = {};
        initPresenceHeartbeat();
        startUnreadLoop();
        await loadMembers();
        if (isAdmin()) await loadAdmin();
        await subscribeGlobalPresence();
        await subscribeRoom(state.room);
        render();
        flushOutbox();
        setTimeout(refreshUnread, 1000);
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
    state.realtimeNonce++;
    clearReconnectTimer();
    state.reconnectAttempt = 0;
    state.retrying = false;
    closeGuide();
    stopPolling();
    if (state.unreadTimer) { clearInterval(state.unreadTimer); state.unreadTimer = null; }
    if (state.markReadTimer) { clearTimeout(state.markReadTimer); state.markReadTimer = null; }
    if (state.channel) { state.channel.unsubscribe(); state.channel = null; }
    if (state.globalPresence) { state.globalPresence.unsubscribe(); state.globalPresence = null; }
    if (state.dmChannel) { state.dmChannel.unsubscribe(); state.dmChannel = null; }
    await client.auth.signOut();
    state.session = null; state.profile = null; state.view = 'auth';
    state.online = {}; state.prevOnline = {}; state.outbox = [];
    state.unreadRooms = {}; state.unreadDms = {};
    state.memberCommune = 'all'; state.memberChurch = 'all'; state.memberOnlineOnly = false;
    state.memberSearch = ''; state.memberFilter = 'all';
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
    html += '<button type="button" class="mk-guide-cta mk-open-guide" id="mk-guide-cta"><span class="mk-guide-orb mk-guide-orb--sm">✦</span><span class="mk-guide-cta-text"><strong>Hermes Guide</strong><small>Trouvez votre communauté</small></span><span class="mk-guide-cta-arrow" aria-hidden="true">→</span></button>';
    html += '<div class="mk-ms-section-title">Salons</div>';
    html += '<div class="mk-ms-rooms">';
    ROOMS.forEach(function (r) {
      var n = countOnlineInCategory(r.slug);
      var unread = Number((state.unreadRooms || {})[r.slug] || 0);
      html += '<button class="mk-ms-room' + (state.mode === 'room' && state.room === r.slug ? ' is-active' : '') + '" data-room="' + r.slug + '">';
      html += '<span class="mk-room-dot"></span><span class="mk-room-label">' + esc(r.label) + '</span>';
      html += '<span class="mk-unread" data-unread-room="' + esc(r.slug) + '" style="' + (unread ? '' : 'display:none') + '">' + (unread > 99 ? '99+' : unread) + '</span>';
      html += '<span class="mk-room-count" style="' + (n ? '' : 'display:none') + '">' + n + '</span></button>';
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
    } else if (state.dmPartner) {
      var partnerOn = !!state.online[state.dmPartner.id];
      html += '<img src="' + esc(avatarUrl(state.dmPartner)) + '" alt="">';
      html += '<div><div class="name">' + esc(fullName(state.dmPartner)) + '</div><div class="meta"><span class="mk-dm-presence' + (partnerOn ? ' is-on' : '') + '" id="mk-dm-presence">' + (partnerOn ? '● En ligne' : '○ Hors ligne') + '</span> · ' + esc(CAT_LABEL[state.dmPartner.category] || '') + '</div></div>';
    }
    html += '<button type="button" class="mk-guide-icon mk-open-guide" title="Ouvrir Hermes Guide" aria-label="Ouvrir Hermes Guide">✦</button>';
    html += '<button type="button" class="mk-net-state is-' + esc(state.netStatus) + '" id="mk-net-state" title="État du temps réel"><i></i><span>' + esc(NET_LABELS[state.netStatus] || NET_LABELS.connecting) + '</span></button>';
    if (state.mode === 'room') html += '<span class="mk-ms-sub">' + state.messages.length + ' messages</span>';
    html += '</div>';
    html += '<div class="mk-online-strip" id="mk-online-strip"></div>';
    html += '<div class="mk-ms-messages" id="mk-messages"></div>';
    html += '<div class="mk-ms-typing" id="mk-typing"></div>';
    html += '<div class="mk-reply-bar" id="mk-reply-bar" style="display:none"></div>';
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
    html += '<input class="mk-ms-search" id="mk-search" placeholder="Nom, métier, commune, quartier, église…" value="' + esc(state.memberSearch) + '">';
    html += '<div class="mk-ms-chips" id="mk-chips"></div>';
    html += '<div class="mk-people-filters">';
    html += '<select class="mk-filter-select" id="mk-filter-commune" aria-label="Filtrer par commune">' + buildFilterOptions('commune', state.memberCommune, 'Toutes les communes') + '</select>';
    html += '<select class="mk-filter-select" id="mk-filter-church" aria-label="Filtrer par église">' + buildFilterOptions('church', state.memberChurch, 'Toutes les églises') + '</select>';
    html += '<button type="button" class="mk-chip mk-online-filter' + (state.memberOnlineOnly ? ' is-active' : '') + '" id="mk-filter-online">● En ligne uniquement</button>';
    html += '</div>';
    html += '<div class="mk-people-summary" id="mk-people-summary"></div>';
    html += '<div class="mk-ms-people-list" id="mk-people"></div>';
    html += '</aside>';
    html += '</div>';

    // floating bubbles background
    html += '<div class="mk-bubbles-bg" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></div>';

    // Remove stray messenger copies outside the main container (old renders/duplicates).
    document.querySelectorAll('.mk-messenger').forEach(function (el) {
      if (!container.contains(el)) el.remove();
    });
    container.innerHTML = html;

    renderMessages();
    renderChips();
    renderPeople();
    renderDms();
    renderOnlineStrip();
    bindMessengerEvents();
    scrollMessages();
    scheduleMarkRead();
  }

  function renderMessages() {
    var box = document.getElementById('mk-messages');
    if (!box) return;
    var list = (state.mode === 'room' ? state.messages.slice() : state.dms.slice()).concat(pendingForCurrent());
    list.sort(function (a, b) { return new Date(a.created_at) - new Date(b.created_at); });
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
      html += '<div class="mk-msg' + (mine ? ' mine' : '') + (m._pending ? ' is-pending' : '') + '">';
      html += '<img class="avatar" src="' + esc(avatarUrl(p)) + '" alt="">';
      html += '<div class="bubble-wrap">';
      if (!mine) html += '<div class="name">' + esc(fullName(p)) + '</div>';
      var bubble = '';
      if (m.content) bubble += esc(m.content);
      if (m.image_url) bubble += (bubble ? '<br>' : '') + '<img class="mk-msg-img" src="' + esc(m.image_url) + '" alt="image" loading="lazy">';
      html += '<div class="bubble">' + (bubble || '📷') + '</div>';
      var receipt = '';
      if (mine && state.mode === 'dm' && !m._pending) {
        receipt = '<span class="mk-receipt' + (m.read_at ? ' is-read' : '') + '">' + (m.read_at ? ' ✓✓' : ' ✓') + '</span>';
      }
      var replyBtn = (!m._pending && m.id) ? '<button class="mk-msg-reply" data-reply-id="' + esc(m.id) + '" data-reply-name="' + esc(fullName(p)) + '" data-reply-text="' + esc((m.content || '📷').slice(0, 80)) + '" title="Répondre">↩</button>' : '';
      var delBtn = (mine && state.mode === 'room' && !m._pending && m.id) ? '<button class="mk-msg-del" data-del="' + esc(m.id) + '" title="Supprimer">✕</button>' : '';
      html += '<div class="time">' + (m._pending ? 'Envoi…' : esc(timeStr(m.created_at))) + receipt + replyBtn + delBtn + '</div>';
      html += '</div></div>';
    });
    var moreBtn = (state.mode === 'room' && state.messages.length >= 80) ? '<button class="mk-load-more" id="mk-load-more">⬆ Charger les messages précédents</button>' : '';
    box.innerHTML = (moreBtn ? moreBtn : '') + (html || '<div class="mk-chat-empty">Aucun message. Soyez le premier !</div>');
    var subEl = document.querySelector('.mk-ms-thread-head .mk-ms-sub');
    if (subEl && state.mode === 'room') subEl.textContent = state.messages.length + ' messages';
    var lm = document.getElementById('mk-load-more');
    if (lm) lm.addEventListener('click', loadOlderMessages);
    box.querySelectorAll('.mk-msg-reply').forEach(function (btn) {
      btn.addEventListener('click', function () {
        state.replyTo = {
          id: btn.getAttribute('data-reply-id'),
          name: btn.getAttribute('data-reply-name') || 'Membre',
          text: btn.getAttribute('data-reply-text') || ''
        };
        var rb = document.getElementById('mk-reply-bar');
        if (rb) {
          rb.style.display = 'flex';
          rb.innerHTML = '<span>↩ Réponse à <strong>' + esc(state.replyTo.name) + '</strong> : ' + esc(state.replyTo.text) + '</span><button type="button" id="mk-reply-cancel" title="Annuler">✕</button>';
          var c = document.getElementById('mk-reply-cancel');
          if (c) c.addEventListener('click', function () { state.replyTo = null; rb.style.display = 'none'; rb.innerHTML = ''; });
        }
        var inp = document.getElementById('mk-input');
        if (inp) inp.focus();
      });
    });
    box.querySelectorAll('.mk-msg-del').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-del');
        if (!id) return;
        client.from('messages').delete().eq('id', id).eq('user_id', state.session.user.id).then(function (r) {
          if (!r.error) {
            state.messages = state.messages.filter(function (x) { return x.id !== id; });
            renderMessages();
          }
        });
      });
    });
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
        state.memberLimit = 60;
        renderPeople();
        renderChips();
      });
    });
  }

  function renderPeople() {
    var el = document.getElementById('mk-people');
    if (!el) return;
    var me = state.profile || {};
    var q = (state.memberSearch || '').toLowerCase();
    var list = state.members.filter(function (m) {
      if (m.id === state.session.user.id) return false;
      if (m.status && m.status !== 'approved') return false;
      if (state.memberFilter !== 'all' && m.category !== state.memberFilter) return false;
      if (state.memberOnlineOnly && !state.online[m.id]) return false;
      if (state.memberCommune !== 'all' && normKey(m.commune) !== normKey(state.memberCommune)) return false;
      if (state.memberChurch !== 'all' && normKey(m.church) !== normKey(state.memberChurch)) return false;
      if (!q) return true;
      return (fullName(m) + ' ' + (m.profession || '') + ' ' + (m.commune || '') + ' ' + (m.quartier || '') + ' ' + (m.church || '') + ' ' + (CAT_LABEL[m.category] || '')).toLowerCase().indexOf(q) !== -1;
    });
    list.sort(function (a, b) {
      var oa = !!state.online[a.id], ob = !!state.online[b.id];
      if (oa !== ob) return oa ? -1 : 1;
      var sa = affinityScore(a), sb = affinityScore(b);
      if (sa !== sb) return sb - sa;
      return fullName(a).localeCompare(fullName(b));
    });
    var pageSize = 60;
    var visible = list.slice(0, state.memberLimit || pageSize);
    var html = '';
    visible.forEach(function (m) {
      var on = !!state.online[m.id];
      var tags = '';
      if (sameText(m.church, me.church)) tags += '<span class="mk-tag is-church">Même église</span>';
      if (sameText(m.commune, me.commune)) tags += '<span class="mk-tag is-commune">Même commune</span>';
      if (sameText(m.quartier, me.quartier)) tags += '<span class="mk-tag is-quartier">Même quartier</span>';

      var dist = '';
      var loc = state.online[m.id];
      if (loc && loc.lat && loc.lng && state.myLocation) {
        var R = 6371, dLat = (loc.lat - state.myLocation.lat) * Math.PI / 180, dLng = (loc.lng - state.myLocation.lng) * Math.PI / 180;
        var a = Math.sin(dLat/2)*Math.sin(dLat/2) + Math.cos(state.myLocation.lat*Math.PI/180)*Math.cos(loc.lat*Math.PI/180)*Math.sin(dLng/2)*Math.sin(dLng/2);
        var km = (R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a))).toFixed(1);
        dist = '📍 ' + km + ' km';
      }
      var locLine = '';
      if (m.church || m.commune || m.quartier) {
        if (m.church) locLine += '⛪ ' + esc(m.church);
        if (m.commune) locLine += (locLine ? ' · ' : '') + '📍 ' + esc(m.commune) + (m.quartier ? ' · ' + esc(m.quartier) : '');
      }
      if (dist) locLine += (locLine ? ' · ' : '') + dist;
      var presence = on
        ? '<span class="mk-pres is-on">● En ligne</span>'
        : '<span class="mk-pres">' + (m.last_seen ? 'Vu ' + timeAgo(m.last_seen) : 'Hors ligne') + '</span>';

      html += '<div class="mk-person" data-id="' + esc(m.id) + '">';
      html += '<div class="avatar-wrap"><img src="' + esc(avatarUrl(m)) + '" alt=""><span class="dot' + (on ? ' on' : '') + '"></span></div>';
      html += '<div class="info"><div class="name">' + esc(fullName(m)) + '</div>';
      html += '<div class="meta">' + presence + ' · ' + esc(CAT_LABEL[m.category] || '') + (m.gender ? ' · ' + (m.gender === 'femme' ? '♀' : '♂') : '') + (m.profession ? ' · ' + esc(m.profession) : '') + '</div>';
      if (locLine) html += '<div class="meta">' + locLine + '</div>';
      if (tags) html += '<div class="mk-tags">' + tags + '</div>';
      html += '</div>';
      if (isMod()) html += '<button class="mk-mini" data-block="' + m.id + '" title="Bloquer">🚫</button>';
      html += '</div>';
    });
    if (list.length > visible.length) {
      html += '<button type="button" class="mk-load-more" id="mk-people-more">Afficher ' + Math.min(pageSize, list.length - visible.length) + ' membre' + (Math.min(pageSize, list.length - visible.length) > 1 ? 's' : '') + ' de plus</button>';
    }
    el.innerHTML = html || '<div class="mk-chat-empty">Aucun membre ne correspond à ces critères.</div>';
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
    var more = document.getElementById('mk-people-more');
    if (more) more.addEventListener('click', function () { state.memberLimit = (state.memberLimit || pageSize) + pageSize; renderPeople(); });
    var onlineToggle = document.getElementById('mk-filter-online');
    if (onlineToggle) onlineToggle.classList.toggle('is-active', !!state.memberOnlineOnly);
    var summary = document.getElementById('mk-people-summary');
    if (summary) {
      var onlineN = list.filter(function (m) { return !!state.online[m.id]; }).length;
      summary.innerHTML = '<span><strong>' + list.length + '</strong> membre' + (list.length > 1 ? 's' : '') + '</span><span>' + onlineN + ' en ligne</span>';
    }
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
    Object.keys(state.unreadDms || {}).forEach(function (uid) {
      if (Number(state.unreadDms[uid] || 0) > 0) partners[uid] = true;
    });
    // also include anyone we've DMed - need load. For simplicity show members with unread? Just show online members as quick DM.
    var html = '';
    var shown = 0;
    Object.keys(partners).forEach(function (uid) {
      var m = state.members.find(function (x) { return x.id === uid; });
      if (!m) return;
      var active = state.dmPartner && state.dmPartner.id === uid;
      var unread = Number((state.unreadDms || {})[uid] || 0);
      html += '<button class="mk-dm-item' + (active ? ' is-active' : '') + '" data-dm="' + uid + '">';
      html += '<img src="' + esc(avatarUrl(m)) + '" alt="">';
      html += '<span class="mk-dm-name">' + esc(fullName(m)) + '</span>';
      if (unread) html += '<span class="mk-unread">' + (unread > 99 ? '99+' : unread) + '</span>';
      html += '</button>';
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
    scheduleMarkRead();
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
    if (search) search.addEventListener('input', function () { state.memberSearch = search.value; state.memberLimit = 60; renderPeople(); });
    var surprise = document.getElementById('mk-surprise');
    if (surprise) surprise.addEventListener('click', surpriseMe);
    var fCommune = document.getElementById('mk-filter-commune');
    if (fCommune) fCommune.addEventListener('change', function () { state.memberCommune = fCommune.value; state.memberLimit = 60; renderPeople(); });
    var fChurch = document.getElementById('mk-filter-church');
    if (fChurch) fChurch.addEventListener('change', function () { state.memberChurch = fChurch.value; state.memberLimit = 60; renderPeople(); });
    var fOnline = document.getElementById('mk-filter-online');
    if (fOnline) fOnline.addEventListener('click', function () { state.memberOnlineOnly = !state.memberOnlineOnly; state.memberLimit = 60; renderPeople(); });
    var netBtn = document.getElementById('mk-net-state');
    if (netBtn) netBtn.addEventListener('click', function () { if (state.netStatus !== 'ok') retryRealtime(); });
    document.querySelectorAll('.mk-open-guide').forEach(function (b) { b.addEventListener('click', openGuide); });
    var strip = document.getElementById('mk-online-strip');
    if (strip) strip.addEventListener('click', function (e) {
      var b = e.target && e.target.closest ? e.target.closest('.mk-bubble-person') : null;
      if (!b) return;
      var id = b.getAttribute('data-uid');
      var m = state.members.find(function (x) { return x.id === id; });
      if (m) openDm(m);
    });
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
    if (!/^image\//.test(file.type || '')) { showToast('Le fichier choisi n’est pas une image.', 'warn'); return null; }
    if (file.size > 15 * 1024 * 1024) { showToast('Image trop lourde (15 Mo maximum).', 'warn'); return null; }
    file = await compressImage(file, 1600, 0.82);
    var uid = state.session.user.id;
    var ext = imageExtension(file);
    var path = uid + '/' + Date.now() + '.' + ext;
    var res = await client.storage.from('chat-images').upload(path, file, { cacheControl: '3600', upsert: false, contentType: file.type || 'image/jpeg' });
    if (res.error) { showToast('Erreur image : ' + res.error.message, 'err'); return null; }
    var pub = client.storage.from('chat-images').getPublicUrl(path);
    return pub.data.publicUrl;
  }

  async function sendMessage() {
    var input = document.getElementById('mk-input');
    if (!input) return;
    var text = input.value.trim();
    if (state.replyTo && text) {
      text = IS_EN
        ? '↩ @' + state.replyTo.name + ': "' + state.replyTo.text + '"\n' + text
        : '↩ @' + state.replyTo.name + ' : « ' + state.replyTo.text + ' »\n' + text;
      state.replyTo = null;
      var rb = document.getElementById('mk-reply-bar');
      if (rb) { rb.style.display = 'none'; rb.innerHTML = ''; }
    }
    var fileInput = document.getElementById('mk-img-file');
    var file = fileInput && fileInput.files && fileInput.files[0];
    if (!text && !file) return;
    if (text.length > 2000) { showToast('Message trop long (2000 caractères maximum).', 'warn'); return; }
    var now = Date.now();
    if (now - (sendMessage._last || 0) < 900) { showToast('Doucement 🙂 Patientez un instant avant le prochain message.', 'warn'); return; }
    sendMessage._last = now;
    var btn = document.getElementById('mk-send');
    if (btn) btn.disabled = true;
    var uid = state.session.user.id;
    var kind = state.mode;
    var partner = state.dmPartner;
    var targetId = kind === 'dm' && partner ? partner.id : null;
    var imageUrl = null;
    if (file) {
      if (!navigator.onLine) { if (btn) btn.disabled = false; showToast('Connexion requise pour envoyer une image.', 'err'); return; }
      imageUrl = await uploadChatImage(file);
      if (fileInput) fileInput.value = '';
      if (!imageUrl) { if (btn) btn.disabled = false; return; }
    }
    var base = kind === 'room'
      ? { room: state.room, user_id: uid, content: text, image_url: imageUrl }
      : (partner ? { sender_id: uid, recipient_id: partner.id, content: text, image_url: imageUrl } : null);
    if (!base) { if (btn) btn.disabled = false; return; }

    var tempId = 'tmp-' + now + '-' + Math.random().toString(36).slice(2, 8);
    var temp = {
      id: tempId, _pending: true, created_at: new Date(now).toISOString(), content: text, image_url: imageUrl,
      user_id: uid, sender_id: uid, recipient_id: targetId, profiles: state.profile
    };
    input.value = '';
    if (kind === 'room') state.messages.push(temp); else state.dms.push(temp);
    renderMessages();
    scrollMessages();

    var queueIt = function () {
      removeLocalMessage(tempId, kind);
      addToOutbox({ id: tempId, kind: kind, room: state.room, sender_id: uid, recipient_id: targetId, content: text, image_url: imageUrl, created_at: temp.created_at });
      renderMessages();
      if (btn) btn.disabled = false;
      input.focus();
    };

    if (!navigator.onLine) {
      queueIt();
      showToast('Hors ligne : message mis en attente, il partira automatiquement.', 'warn');
      return;
    }
    try {
      var table = kind === 'room' ? 'messages' : 'direct_messages';
      var res = await client.from(table).insert(base).select().single();
      if (res.error) throw res.error;
      removeLocalMessage(tempId, kind);
      if (kind === 'room') upsertRoomMessage(res.data); else upsertDmMessage(res.data);
      renderMessages();
      scrollMessages();
    } catch (err) {
      removeLocalMessage(tempId, kind);
      if (isNetworkError(err)) {
        addToOutbox({ id: tempId, kind: kind, room: state.room, sender_id: uid, recipient_id: targetId, content: text, image_url: imageUrl, created_at: temp.created_at });
        renderMessages();
        showToast('Connexion perdue : message mis en attente, envoi automatique au retour du réseau.', 'warn');
      } else {
        input.value = text;
        renderMessages();
        showToast('Envoi impossible : ' + ((err && err.message) || 'erreur inconnue'), 'err');
      }
    }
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
    var nonce = ++state.realtimeNonce;
    setNetState('connecting');
    if (state.channel) { state.channel.unsubscribe(); state.channel = null; }
    if (state.presence) { state.presence.unsubscribe(); state.presence = null; }
    state.messages = [];
    renderMessenger();

    var res = await client.from('messages')
      .select('id, content, image_url, created_at, user_id, profiles(first_name,last_name,avatar_url,category,profession)')
      .eq('room', room)
      .order('created_at', { ascending: true })
      .limit(80);
    if (nonce !== state.realtimeNonce) return;
    state.messages = res.data || [];
    renderMessages();
    scrollMessages();
    scheduleMarkRead();

    state.channel = client.channel('msgs:' + room)
      .on('postgres_changes', { event: 'INSERT', schema: 'public', table: 'messages', filter: 'room=eq.' + room }, async function (payload) {
        var msg = payload.new;
        if (!msg || !msg.id || state.mode !== 'room' || state.room !== room) return;
        var pr = await client.from('profiles').select('first_name,last_name,avatar_url,category,profession').eq('id', msg.user_id).single();
        msg.profiles = pr.data || {};
        upsertRoomMessage(msg);
        renderMessages();
        scrollMessages();
        // notify if not mine
        if (msg.user_id !== state.session.user.id && document.hidden) {
          showLocalNotification(fullName(pr.data), msg.content);
        }
        scheduleMarkRead();
      })
      .on('postgres_changes', { event: 'UPDATE', schema: 'public', table: 'messages', filter: 'room=eq.' + room }, function (payload) {
        var msg = payload.new;
        if (!msg || !msg.id || state.mode !== 'room' || state.room !== room) return;
        for (var i = 0; i < state.messages.length; i++) {
          if (state.messages[i].id === msg.id) {
            msg.profiles = state.messages[i].profiles || {};
            state.messages[i] = msg;
            renderMessages();
            break;
          }
        }
      })
      .on('postgres_changes', { event: 'DELETE', schema: 'public', table: 'messages', filter: 'room=eq.' + room }, function (payload) {
        var oldId = payload.old && payload.old.id;
        if (!oldId || state.mode !== 'room' || state.room !== room) return;
        var before = state.messages.length;
        state.messages = state.messages.filter(function (m) { return m.id !== oldId; });
        if (state.messages.length !== before) renderMessages();
      })
      .subscribe(function (status) {
        if (nonce !== state.realtimeNonce) return;
        if (status === 'SUBSCRIBED') { markRealtimeOk(); }
        else if (status === 'CHANNEL_ERROR' || status === 'TIMED_OUT') {
          setNetState(navigator.onLine ? 'reconnecting' : 'offline');
          startPolling();
          scheduleAutoReconnect();
        }
      });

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
        if (status === 'SUBSCRIBED' && nonce === state.realtimeNonce) {
          await state.presence.track({ user_id: state.session.user.id, typing: false, name: fullName(state.profile) });
        }
      });
  }

  async function subscribeDm(partnerId) {
    var nonce = ++state.realtimeNonce;
    setNetState('connecting');
    if (state.dmChannel) { state.dmChannel.unsubscribe(); state.dmChannel = null; }
    state.dmChannel = client.channel('dm:' + state.session.user.id)
      .on('postgres_changes', { event: 'INSERT', schema: 'public', table: 'direct_messages' }, function (payload) {
        var msg = payload.new;
        if (!((msg.sender_id === state.session.user.id && msg.recipient_id === partnerId) ||
              (msg.sender_id === partnerId && msg.recipient_id === state.session.user.id))) return;
        upsertDmMessage(msg);
        if (state.mode === 'dm' && state.dmPartner && state.dmPartner.id === partnerId) {
          renderMessages();
          scrollMessages();
          scheduleMarkRead();
        }
        renderDms();
      })
      .on('postgres_changes', { event: 'UPDATE', schema: 'public', table: 'direct_messages' }, function (payload) {
        var msg = payload.new;
        if (!msg || !msg.id) return;
        var mineToPartner = msg.sender_id === state.session.user.id && msg.recipient_id === partnerId;
        var incomingFromPartner = msg.sender_id === partnerId && msg.recipient_id === state.session.user.id;
        if (!mineToPartner && !incomingFromPartner) return;
        if (state.mode !== 'dm' || !state.dmPartner || state.dmPartner.id !== partnerId) return;
        if (incomingFromPartner) { scheduleMarkRead(); return; }
        for (var i = 0; i < state.dms.length; i++) {
          if (state.dms[i].id === msg.id) { state.dms[i].read_at = msg.read_at; break; }
        }
        renderMessages();
      })
      .on('postgres_changes', { event: 'DELETE', schema: 'public', table: 'direct_messages' }, function (payload) {
        var oldId = payload.old && payload.old.id;
        if (!oldId || state.mode !== 'dm') return;
        var before = state.dms.length;
        state.dms = state.dms.filter(function (m) { return m.id !== oldId; });
        if (state.dms.length !== before) { renderMessages(); renderDms(); }
      })
      .subscribe(function (status) {
        if (nonce !== state.realtimeNonce) return;
        if (status === 'SUBSCRIBED') { markRealtimeOk(); }
        else if (status === 'CHANNEL_ERROR' || status === 'TIMED_OUT') {
          setNetState(navigator.onLine ? 'reconnecting' : 'offline');
          startPolling();
          scheduleAutoReconnect();
        }
      });
  }

  async function subscribeGlobalPresence() {
    if (state.globalPresence) { state.globalPresence.unsubscribe(); state.globalPresence = null; }
    state.globalPresence = client.channel('global-presence', { config: { presence: { key: state.session.user.id } } });
    state.globalPresence
      .on('postgres_changes', { event: 'UPDATE', schema: 'public', table: 'profiles' }, function (payload) {
        var p = payload.new;
        if (!p || !p.id) return;
        if (state.session && p.id === state.session.user.id) {
          state.profile = p;
          if (p.status === 'blocked') { state.view = 'blocked'; render(); return; }
          if (p.status === 'pending') { state.view = 'pending'; render(); return; }
          if (p.status === 'approved' && state.view !== 'chat') { state.view = 'chat'; render(); }
        }
        for (var i = 0; i < state.members.length; i++) {
          if (state.members[i].id === p.id) { state.members[i] = p; renderPeople(); break; }
        }
      })
      .on('presence', { event: 'sync' }, function () {
        var s = state.globalPresence.presenceState();
        state.online = {};
        Object.keys(s).forEach(function (k) {
          (s[k] || []).forEach(function (meta) {
            var uid = meta.user_id || k;
            var cur = state.online[uid];
            if (!cur || (meta.category && !cur.category) || (meta.name && !cur.name)) state.online[uid] = meta;
          });
        });
        updatePresenceUI();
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
    if (!confirm(mkTr('Bloquer cet utilisateur ?'))) return;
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
        user_agent: navigator.userAgent,
        lang: IS_EN ? 'en' : 'fr'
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
    t.innerHTML = mkTr('Bienvenue sur Munokolive, ') + esc(name) + ' ! 🎉';
    document.body.appendChild(t);
    setTimeout(function () { t.classList.add('is-show'); }, 50);
    setTimeout(function () { t.classList.remove('is-show'); setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 400); }, 4000);
  }

  // ---------- Non-lus et accusés de lecture ----------
  function refreshUnread() {
    if (!state.session || !state.profile || state.profile.status !== 'approved') return;
    if (typeof client.rpc !== 'function') return;
    client.rpc('mk_unread_overview').then(function (res) {
      if (!res || res.error || res.data == null) return;
      var data = res.data;
      state.unreadRooms = data.rooms || {};
      state.unreadDms = data.dms || {};
      updateUnreadUI();
    }, function () {});
  }
  function updateUnreadUI() {
    document.querySelectorAll('[data-unread-room]').forEach(function (el) {
      var n = Number((state.unreadRooms || {})[el.getAttribute('data-unread-room')] || 0);
      el.textContent = n > 99 ? '99+' : n;
      el.style.display = n ? 'inline-flex' : 'none';
    });
    renderDms();
  }
  function startUnreadLoop() {
    if (state.unreadTimer) { clearInterval(state.unreadTimer); state.unreadTimer = null; }
    state.unreadTimer = setInterval(function () {
      if (state.session && document.visibilityState === 'visible') refreshUnread();
    }, 30000);
    if (!state.unreadLoopStarted) {
      state.unreadLoopStarted = true;
      document.addEventListener('visibilitychange', function () {
        if (!state.session) return;
        if (document.visibilityState === 'visible') { refreshUnread(); scheduleMarkRead(); }
      });
    }
  }
  function scheduleMarkRead() {
    if (!state.session || !state.profile || state.profile.status !== 'approved') return;
    if (state.view !== 'chat' || document.visibilityState !== 'visible') return;
    if (state.markReadTimer) clearTimeout(state.markReadTimer);
    state.markReadTimer = setTimeout(function () { state.markReadTimer = null; markCurrentRead(); }, 800);
  }
  function markCurrentRead() {
    if (!state.session || !state.profile || state.profile.status !== 'approved') return;
    if (state.view !== 'chat' || document.visibilityState !== 'visible') return;
    if (typeof client.rpc !== 'function') return;
    if (state.mode === 'room') {
      var room = state.room;
      if (state.unreadRooms && state.unreadRooms[room]) { delete state.unreadRooms[room]; updateUnreadUI(); }
      client.rpc('mk_mark_room_read', { p_room: room }).then(function () {}, function () {});
    } else if (state.mode === 'dm' && state.dmPartner) {
      var peer = state.dmPartner.id;
      if (state.unreadDms && state.unreadDms[peer]) { delete state.unreadDms[peer]; updateUnreadUI(); }
      client.rpc('mk_mark_dm_read', { p_partner: peer }).then(function () {}, function () {});
    }
  }

  // ---------- Réseau : reprise automatique ----------
  document.addEventListener('click', function (e) {
    var img = e.target && e.target.closest ? e.target.closest('.mk-msg-img') : null;
    if (img) openLightbox(img.getAttribute('src'));
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && lightboxEl && lightboxEl.classList.contains('is-open')) closeLightbox();
  });
  window.addEventListener('offline', function () {
    clearReconnectTimer();
    setNetState('offline');
    stopPolling();
  });
  window.addEventListener('online', function () {
    if (!state.session) return;
    setNetState('connecting');
    startPolling();
    flushOutbox();
    pollNewMessages();
    setTimeout(function () {
      if (state.session && state.netStatus !== 'ok') retryRealtime();
    }, 1500);
  });

  // ---------- INIT ----------
  async function init() {
    var sessRes = await client.auth.getSession();
    state.session = sessRes.data.session;
    client.auth.onAuthStateChange(function (event, session) {
      state.session = session;
      if (session) { afterAuth(session); } else { closeGuide(); state.profile = null; state.view = 'auth'; render(); }
    });
    if (state.session) {
      await afterAuth(state.session);
    } else {
      render();
    }
  }

  init();
})();

/* MK Tchat v3 — hauteur réelle du header du site et de la barre d'admin :
   garantit que l'application occupe exactement l'écran sous le menu. */
(function () {
  function syncChatLayoutVars() {
    var header = document.querySelector('.site-header');
    var bar = document.getElementById('wpadminbar');
    var h = header ? Math.round(header.getBoundingClientRect().height) : 82;
    var b = bar ? Math.round(bar.getBoundingClientRect().height) : 0;
    document.body.style.setProperty('--mk-header-h', h + 'px');
    document.body.style.setProperty('--mk-adminbar-h', b + 'px');
  }
  syncChatLayoutVars();
  window.addEventListener('resize', syncChatLayoutVars);
  window.addEventListener('load', syncChatLayoutVars);
})();
