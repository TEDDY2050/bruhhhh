(() => {
  const apiBase = (window.GAMEHUB_CONFIG && window.GAMEHUB_CONFIG.apiBase) || 'api';
  const grid = document.getElementById('gamesGrid');
  const featuredRow = document.getElementById('featuredRow');
  const searchInput = document.getElementById('searchInput');
  const sortSelect = document.getElementById('sortSelect');
  const modal = document.getElementById('gameModal');
  const frame = document.getElementById('gameFrame');
  const modalTitle = document.getElementById('modalTitle');

  /** @type {Array<{id:string,name:string,slug:string,thumb:string,category:string,plays:number,added:string,path:string}>} */
  let games = [];
  let filtered = [];

  function render(list) {
    grid.innerHTML = '';
    if (!list.length) {
      grid.innerHTML = '<p style="grid-column:1/-1;color:#9aa3b2">No games found.</p>';
      return;
    }
    const frag = document.createDocumentFragment();
    list.forEach(g => {
      const card = document.createElement('article');
      card.className = 'game-card';
      card.innerHTML = `
        <div class="thumb">${g.thumb ? `<img class="thumb-img" src="${g.thumb}" alt="${g.name}">` : g.name.substring(0,2).toUpperCase()}</div>
        <div class="card-body">
          <h3 class="card-title">${g.name}</h3>
          <div class="card-meta"><span>${g.category}</span><span>•</span><span>${Intl.NumberFormat().format(g.plays)} plays</span></div>
        </div>
      `;
      card.addEventListener('click', () => openGame(g));
      frag.appendChild(card);
    });
    grid.appendChild(frag);
  }

  function applyFilters() {
    const q = (searchInput.value || '').trim().toLowerCase();
    const sortBy = sortSelect.value;
    filtered = games.filter(g => !q || g.name.toLowerCase().includes(q) || g.category.toLowerCase().includes(q));
    filtered.sort((a,b) => {
      if (sortBy === 'name') return a.name.localeCompare(b.name);
      if (sortBy === 'popular') return (b.plays||0) - (a.plays||0);
      if (sortBy === 'new') return new Date(b.added) - new Date(a.added);
      return 0;
    });
    render(filtered);
  }

  function renderFeatured() {
    if (!Array.isArray(games) || games.length === 0 || !featuredRow) return;
    const top3 = [...games].sort((a,b) => (b.plays||0) - (a.plays||0)).slice(0,3);
    const frag = document.createDocumentFragment();
    featuredRow.innerHTML = '';
    top3.forEach((g, idx) => {
      const card = document.createElement('div');
      card.className = 'featured-card';
      card.innerHTML = `
        <div class="featured-media">
          ${g.thumb ? `<img class=\"cover\" src=\"${g.thumb}\" alt=\"${g.name}\">` : `<div class=\"thumb\" style=\"width:100%\">${g.name.substring(0,2).toUpperCase()}</div>`}
        </div>
        <div class="featured-body">
          <div class="badge-row">
            ${idx===0?'<span class="badge">🔥 MOST POPULAR</span>':''}
            <span class="badge">${g.category}</span>
          </div>
          <h3 style="margin:0 0 6px">${g.name}</h3>
          <div class="card-meta"><span>${Intl.NumberFormat().format(g.plays)} plays</span></div>
        </div>
        <div class="card-footer">
          <span></span>
          <button class="play-btn">PLAY</button>
        </div>
      `;
      card.querySelector('.play-btn').addEventListener('click', () => openGame(g));
      card.addEventListener('click', (e) => { if(!(e.target && e.target.classList.contains('play-btn'))) openGame(g); });
      frag.appendChild(card);
    });
    featuredRow.appendChild(frag);
  }

  function openGame(game) {
    modal.classList.remove('hidden');
    modalTitle.textContent = game.name;
    frame.src = game.path;
  }

  function closeModal() {
    modal.classList.add('hidden');
    frame.src = 'about:blank';
  }

  modal.addEventListener('click', (e) => {
    const target = e.target;
    if (target && target.hasAttribute('data-close')) {
      closeModal();
    }
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
  });

  searchInput.addEventListener('input', applyFilters);
  sortSelect.addEventListener('change', applyFilters);

  async function loadGames() {
    try {
      const res = await fetch(`${apiBase}/games.php`, { headers: { 'Accept': 'application/json' } });
      const data = await res.json();
      games = Array.isArray(data) ? data : (data.games || []);
      renderFeatured();
      applyFilters();
    } catch (err) {
      grid.innerHTML = `<p style="grid-column:1/-1;color:#e57373">Failed to load games: ${String(err)}</p>`;
    }
  }

  loadGames();
})();


