(function(){
  const grid = document.getElementById('miniGamesGrid');
  const sortSel = document.getElementById('gridSort');
  if(!grid) return;
  const api = (window.GAMEHUB_CONFIG && window.GAMEHUB_CONFIG.apiBase) || '/Gamehub/api';
  let games=[];
  function badgeHtml(b){return `<span class="game-badge">${b}</span>`}
  function render(list){
    grid.innerHTML='';
    list.forEach(g=>{
      const card=document.createElement('article');
      card.className='game-card';
      card.innerHTML=`
        <div class="game-image-container">
          <img class="game-image" src="${g.thumb || '/Gamehub/assets/img/placeholder.png'}" alt="${g.name}">
          <div class="play-overlay"><button class="play-btn">▶</button></div>
          <div class="game-badges">${(g.badges||[]).map(badgeHtml).join('')}</div>
          <div class="rating-badge">★ ${g.rating || ''}</div>
        </div>
        <div class="game-info">
          <h3 class="game-title"><strong>${g.name}</strong></h3>
          <p class="game-desc">${g.description || g.category+' game'}</p>
          <div class="game-meta">
            <span>${Intl.NumberFormat().format(g.plays||0)} plays</span>
            <a href="#" class="play-link">Play</a>
          </div>
        </div>`;
      card.querySelector('.play-btn').addEventListener('click',()=>openGame(g));
      card.querySelector('.play-link').addEventListener('click',(e)=>{e.preventDefault();openGame(g)});
      grid.appendChild(card);
    })
  }
  function openGame(g){
    const modal=document.getElementById('gameModal');
    const frame=document.getElementById('gameFrame');
    const title=document.getElementById('modalTitle');
    if(modal&&frame&&title){title.textContent=g.name; frame.src=g.path; modal.classList.remove('hidden');}
  }
  function sort(list,by){
    const a=[...list];
    if(by==='rating') a.sort((x,y)=> (y.rating||0)-(x.rating||0));
    else if(by==='newest') a.sort((x,y)=> new Date(y.added)-new Date(x.added));
    else if(by==='name') a.sort((x,y)=> x.name.localeCompare(y.name));
    else a.sort((x,y)=> (y.plays||0)-(x.plays||0));
    return a;
  }
  async function load(){
    const res=await fetch(`${api}/games.php`);
    const data=await res.json();
    games=(Array.isArray(data)?data:data.games||[]).map(g=>({...g, badges:g.badges||[], rating:g.rating||Math.round(40+Math.random()*10)/10 }));
    const top3=sort(games,'popular').slice(0,3);
    render(top3);
  }
  if(sortSel){ sortSel.addEventListener('change',()=>{ render( (function(){ return sort(games, sortSel.value).slice(0,3); })() ); }); }
  load();
})();

