/* Partnership page: theme toggle + year */
(function () {
  var root = document.documentElement;
  var btn = document.getElementById('themeToggle');
  var mq = window.matchMedia('(prefers-color-scheme: dark)');
  function currentTheme() {
    return root.getAttribute('data-theme') || (mq.matches ? 'dark' : 'light');
  }
  function updateToggleLabel() {
    btn.setAttribute('aria-label', currentTheme() === 'dark' ? 'ღია თემაზე გადართვა' : 'მუქ თემაზე გადართვა');
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.setAttribute('content', currentTheme() === 'dark' ? '#111315' : '#0592AB');
  }
  btn.addEventListener('click', function () {
    var next = currentTheme() === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('bgoffer-theme', next); } catch (e) {}
    updateToggleLabel();
  });
  if (mq.addEventListener) mq.addEventListener('change', updateToggleLabel);
  document.getElementById('year').textContent = new Date().getFullYear();
  updateToggleLabel();
})();
