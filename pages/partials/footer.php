<?php ?>
<footer class="site-footer footer-mega">
    <div class="container newsletter-wrap">
        <div class="newsletter-panel">
            <div class="newsletter-title">🎮 Stay Updated</div>
            <p class="newsletter-sub">Get notified about new games, updates, and exclusive gaming content</p>
            <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Subscribed!');">
                <input type="email" placeholder="Enter your email..." required>
                <button class="btn btn-primary" type="submit">Subscribe</button>
            </form>
        </div>
    </div>
    <div class="container footer-grid">
        <div class="col brand-col">
            <div class="brand mark">GAMEHUB</div>
            <p class="brand-desc">The ultimate destination for free online games. Play instantly without downloads or registration. Your gaming adventure starts here!</p>
            <div class="socials">
                <a href="#" aria-label="Facebook">f</a>
                <a href="#" aria-label="Twitter">t</a>
                <a href="#" aria-label="Instagram">i</a>
                <a href="#" aria-label="YouTube">▶</a>
                <a href="#" aria-label="Discord">d</a>
                <a href="#" aria-label="Twitch">tw</a>
            </div>
        </div>
        <div class="col">
            <h4>Game Categories</h4>
            <ul>
                <li><a href="#">Action Games</a></li>
                <li><a href="#">Puzzle Games</a></li>
                <li><a href="#">Racing Games</a></li>
                <li><a href="#">Sports Games</a></li>
                <li><a href="#">Strategy Games</a></li>
                <li><a href="#">Arcade Games</a></li>
                <li><a href="#">IO Games</a></li>
                <li><a href="#">Multiplayer Games</a></li>
            </ul>
        </div>
        <div class="col">
            <h4>Popular Games</h4>
            <ul>
                <li><a href="#" onclick="document.getElementById('gameFrame').src='/Gamehub/games/game02.html'; document.getElementById('modalTitle').textContent='Snake Game'; document.getElementById('gameModal').classList.remove('hidden'); return false;">Snake Game</a></li>
                <li><a href="#" onclick="document.getElementById('gameFrame').src='/Gamehub/games/game12.html'; document.getElementById('modalTitle').textContent='2048'; document.getElementById('gameModal').classList.remove('hidden'); return false;">2048</a></li>
                <li><a href="#" onclick="document.getElementById('gameFrame').src='/Gamehub/games/game10.html'; document.getElementById('modalTitle').textContent='Rock Paper Scissors'; document.getElementById('gameModal').classList.remove('hidden'); return false;">Rock Paper Scissors</a></li>
                <li><a href="#" onclick="document.getElementById('gameFrame').src='/Gamehub/games/game01.html'; document.getElementById('modalTitle').textContent='Tic Tac Toe'; document.getElementById('gameModal').classList.remove('hidden'); return false;">Tic Tac Toe</a></li>
                <li><a href="#" onclick="document.getElementById('gameFrame').src='/Gamehub/games/game05.html'; document.getElementById('modalTitle').textContent='Breakout'; document.getElementById('gameModal').classList.remove('hidden'); return false;">Breakout</a></li>
            </ul>
        </div>
        <div class="col">
            <h4>Company</h4>
            <ul>
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#careers">Careers</a></li>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">For Developers</a></li>
            </ul>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> GameHub. Made with ♥ for gamers worldwide.</p>
        <div class="badges"><span>⚡ Instant Play</span><span>🔒 Safe & Secure</span></div>
    </div>
</footer>


