(function () {
  'use strict';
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
      '.mk-float-btn{display:flex;align-items:center;gap:.5rem;padding:.7rem 1.1rem;border:none;border-radius:999px;background:linear-gradient(135deg,#0A1E82,#1e3a8a);color:#fff;font-weight:700;cursor:pointer;box-shadow:0 8px 24px rgba(10,30,130,.35);transition:.25s;font-size:.9rem;text-decoration:none}',
      '.mk-float-btn:hover{transform:translateY(-3px);box-shadow:0 12px 30px rgba(10,30,130,.45)}',
      '.mk-float-btn .icon{font-size:1.1rem}',
      '.mk-float-avatar{position:relative;width:52px;height:52px;border-radius:50%;border:3px solid #FFD400;box-shadow:0 6px 20px rgba(10,30,130,.35);overflow:hidden;cursor:pointer;transition:.25s;background:#fff}',
      '.mk-float-avatar:hover{transform:scale(1.08)}',
      '.mk-float-avatar img{width:100%;height:100%;object-fit:cover}',
      '.mk-float-badge{position:absolute;top:-4px;right:-4px;min-width:20px;height:20px;padding:0 5px;border-radius:999px;background:linear-gradient(135deg,#FF5A00,#F50505);color:#fff;font-size:.7rem;font-weight:800;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,.3);border:2px solid #fff}',
      '.mk-float-label{position:absolute;bottom:-18px;left:50%;transform:translateX(-50%);font-size:.65rem;color:#0A1E82;font-weight:700;white-space:nowrap;text-shadow:0 1px 2px rgba(255,255,255,.8)}',
      '.mk-float-online{position:absolute;bottom:2px;right:2px;width:12px;height:12px;border-radius:50%;background:#22c55e;border:2px solid #fff;box-shadow:0 0 0 3px rgba(34,197,94,.25);animation:mkFloatPulse 2s infinite}',
      '@keyframes mkFloatPulse{0%,100%{box-shadow:0 0 0 3px rgba(34,197,94,.25)}50%{box-shadow:0 0 0 6px rgba(34,197,94,.1)}}'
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

  function renderGuest(wrap) {
    wrap.innerHTML = '<a class="mk-float-btn" href="' + TCHAT_URL + '"><span class="icon">💬</span> Tchat membres</a>';
  }

  function renderMember(wrap, profile, onlineCount) {
    var avatar = (profile && profile.avatar_url) ? profile.avatar_url : FALLBACK_AVATAR;
    wrap.innerHTML = '';
    var a = document.createElement('a');
    a.className = 'mk-float-avatar';
    a.href = TCHAT_URL;
    a.title = 'Tchat membres';
    a.innerHTML = '<img src="' + avatar + '" alt=""><span class="mk-float-online"></span>' +
      (onlineCount > 1 ? '<span class="mk-float-badge">' + onlineCount + '</span>' : '') +
      '<span class="mk-float-label">Tchat</span>';
    wrap.appendChild(a);
  }

  function init() {
    injectStyles();
    var wrap = createWidget();
    if (!window.supabase) { renderGuest(wrap); return; }
    var client = window.supabase.createClient(SUPABASE_URL, SUPABASE_KEY);

    client.auth.getSession().then(function (res) {
      var session = res.data.session;
      if (!session) { renderGuest(wrap); return; }
      client.from('profiles').select('*').eq('id', session.user.id).single().then(function (r) {
        var profile = r.data;
        var onlineCount = 1;
        renderMember(wrap, profile, onlineCount);

        // subscribe to global presence for online count
        var ch = client.channel('global-presence', { config: { presence: { key: session.user.id } } });
        ch.on('presence', { event: 'sync' }, function () {
          var s = ch.presenceState();
          var count = 0;
          Object.keys(s).forEach(function (k) { count += (s[k] || []).length; });
          onlineCount = count || 1;
          renderMember(wrap, profile, onlineCount);
        }).subscribe(function (status) {
          if (status === 'SUBSCRIBED') {
            ch.track({ user_id: session.user.id });
          }
        });
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();