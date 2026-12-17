(function () {
  'use strict';
  // Le tchat a sa propre application : le widget flottant ne doit pas créer
  // un second client Supabase ni un second canal de présence sur cette page.
  if (document.getElementById('mk-chat')) return;
  var cfg = window.mkWidgetConfig || window.mkChatConfig || {};
  // fallback config if not localized (widget on non-chat pages)
  var SUPABASE_URL = cfg.url || 'https://gzqhpvhvnfkxmuwsprat.supabase.co';
  var SUPABASE_KEY = cfg.key || 'sb_publishable_m67BSNNolH7jWxBsjFQXDA_SbW0rVLz';
  var FALLBACK_AVATAR = cfg.avatarFallback || '';
  var TCHAT_URL = '/tchat/';

  function injectStyles() {
    if (document.getElementById('mk-widget-style')) return;
    var st = document.createElement('style');
    st.id = 'mk-widget-style';
    st.textContent = [
      '.mk-float-widget{position:fixed;bottom:22px;right:22px;z-index:9998;display:flex;align-items:center;gap:.6rem;font-family:inherit}',
      '.mk-float-avatar{position:relative;display:block;width:64px;height:64px;border-radius:50%;border:3px solid #FFD400;box-shadow:0 0 0 6px rgba(255,212,0,.18),0 10px 30px rgba(10,30,130,.4);cursor:pointer;transition:transform .3s,box-shadow .3s;background:linear-gradient(135deg,#0A1E82,#FF5A00);padding:3px;text-decoration:none}',
      '.mk-float-avatar:hover{transform:scale(1.08) translateY(-3px);box-shadow:0 0 0 10px rgba(255,212,0,.25),0 14px 40px rgba(10,30,130,.5)}',
      '.mk-float-avatar img{position:relative;z-index:2;width:100%;height:100%;border-radius:50%;object-fit:cover;border:2px solid #fff;display:block}',
      /* Ondes SOS qui défilent autour de l’avatar */
      '.mk-float-waves{position:absolute;inset:-3px;border-radius:50%;pointer-events:none;z-index:1}',
      '.mk-float-waves i{position:absolute;inset:0;border-radius:50%;border:3px solid #FF5A00;opacity:0;animation:mkFloatWave 2.8s ease-out infinite}',
      '.mk-float-waves i:nth-child(2){border-color:#FFD400;animation-delay:.9s}',
      '.mk-float-waves i:nth-child(3){border-color:#F50505;animation-delay:1.8s}',
      '@keyframes mkFloatWave{0%{transform:scale(1);opacity:.85}70%{transform:scale(1.75);opacity:.15}100%{transform:scale(2);opacity:0}}',
      '.mk-float-widget.has-unread .mk-float-waves i{animation-duration:1.6s;border-width:4px}',
      '@keyframes mkFloatSpin{to{transform:rotate(360deg)}}',
      '.mk-float-badge{position:absolute;top:-6px;right:-6px;z-index:4;min-width:22px;height:22px;padding:0 6px;border-radius:999px;background:linear-gradient(135deg,#FF5A00,#F50505);color:#fff;font-size:.74rem;font-weight:800;line-height:1;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.35);border:2px solid #fff;animation:mkBadgePop 1.8s ease-in-out infinite}',
      '@keyframes mkBadgePop{0%,100%{transform:scale(1)}50%{transform:scale(1.14)}}',
      '.mk-float-online{position:absolute;bottom:2px;right:2px;z-index:5;width:14px;height:14px;border-radius:50%;background:#22c55e;border:2px solid #fff;box-shadow:0 0 0 3px rgba(34,197,94,.3);animation:mkFloatPulse 2s infinite}',
      '@keyframes mkFloatPulse{0%,100%{box-shadow:0 0 0 3px rgba(34,197,94,.3)}50%{box-shadow:0 0 0 7px rgba(34,197,94,.08)}}',
      '.mk-float-label{position:absolute;bottom:-20px;left:50%;transform:translateX(-50%);z-index:3;font-size:.65rem;color:#0A1E82;font-weight:800;white-space:nowrap;text-shadow:0 1px 2px rgba(255,255,255,.85)}',
      '@media (prefers-reduced-motion:reduce){.mk-float-waves i{animation:none;opacity:.25}.mk-float-badge,.mk-float-online{animation:none}}'
    ].join('');
    document.head.appendChild(st);
  }

  function createWidget() {
    var wrap = document.createElement('div');
    wrap.className = 'mk-float-widget';
    wrap.id = 'mk-float-widget';
    document.body.appendChild(wrap);
    return wrap;
  }

  function removeWidget(wrap) { if (wrap && wrap.parentNode) wrap.parentNode.removeChild(wrap); }

  function renderMember(wrap, profile, unreadCount, online) {
    var avatar = (profile && profile.avatar_url) ? profile.avatar_url : FALLBACK_AVATAR;
    var n = Number(unreadCount || 0);
    wrap.className = 'mk-float-widget' + (n > 0 ? ' has-unread' : '');
    var title = n > 0
      ? n + ' message' + (n > 1 ? 's' : '') + ' reçu' + (n > 1 ? 's' : '') + ' — Entrer dans le tchat'
      : 'Tchat membres' + (online ? ' — En ligne' : '');
    wrap.innerHTML = '';
    var a = document.createElement('a');
    a.className = 'mk-float-avatar';
    a.href = TCHAT_URL;
    a.title = title;
    a.setAttribute('aria-label', title);
    a.innerHTML =
      '<span class="mk-float-waves" aria-hidden="true"><i></i><i></i><i></i></span>' +
      '<img src="' + avatar + '" alt="">' +
      '<span class="mk-float-online" title="En ligne" aria-label="En ligne"></span>' +
      (n > 0 ? '<span class="mk-float-badge" aria-label="' + n + ' messages reçus">' + (n > 99 ? '99+' : n) + '</span>' : '') +
      '<span class="mk-float-label">Tchat</span>';
    wrap.appendChild(a);
  }

  function init() {
    injectStyles();
    var wrap = createWidget();
    if (!window.supabase) { removeWidget(wrap); return; }
    var client = window.supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

    client.auth.getSession().then(function (res) {
      var session = res.data.session;
      if (!session) { removeWidget(wrap); return; }
      var current = null;
      var onlineCount = 1;
      var unreadCount = 0;

      function paint() {
        if (current) renderMember(wrap, current, unreadCount, onlineCount > 0);
      }

      function refreshUnread() {
        if (!session) return;
        if (typeof client.rpc !== 'function') return;
        client.rpc('mk_unread_overview').then(function (r) {
          if (!r || r.error || r.data == null) return;
          var rooms = (r.data && r.data.rooms) || {};
          var dms = (r.data && r.data.dms) || {};
          var total = 0;
          Object.keys(rooms).forEach(function (k) { total += Number(rooms[k] || 0); });
          Object.keys(dms).forEach(function (k) { total += Number(dms[k] || 0); });
          if (total !== unreadCount) { unreadCount = total; paint(); }
        }, function () {});
      }

      client.from('profiles').select('*').eq('id', session.user.id).single().then(function (r) {
        current = r.data;
        paint();
        refreshUnread();

        // subscribe to global presence for online state
        var ch = client.channel('global-presence', { config: { presence: { key: session.user.id } } });
        ch.on('presence', { event: 'sync' }, function () {
          var s = ch.presenceState();
          var count = 0;
          Object.keys(s).forEach(function (k) { count += (s[k] || []).length; });
          onlineCount = count || 1;
          paint();
        }).subscribe(function (status) {
          if (status === 'SUBSCRIBED') {
            ch.track({ user_id: session.user.id, online: true });
          }
        });

        // Rafraîchit le compteur de messages reçus
        setInterval(function () {
          if (document.visibilityState === 'visible') refreshUnread();
        }, 30000);
        document.addEventListener('visibilitychange', function () {
          if (document.visibilityState === 'visible') refreshUnread();
        });
        window.addEventListener('focus', refreshUnread);
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
