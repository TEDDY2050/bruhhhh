<?php ?>
<section class="game-grid-container">
  <div class="game-grid-header">
    <div class="games-count">All Games</div>
    <div class="sort-controls">
      <span class="sort-label">Sort by:</span>
      <select id="gridSort" class="sort-select">
        <option value="popular">Most Popular</option>
        <option value="rating">Highest Rated</option>
        <option value="newest">Newest</option>
        <option value="name">A-Z</option>
      </select>
    </div>
  </div>
  <div class="games-grid" id="miniGamesGrid"></div>
</section>

