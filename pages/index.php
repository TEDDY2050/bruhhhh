<?php
// Simple GameHub index that loads 15 mini-games via iframe modal
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GameHub - Mini Games</title>
    <link rel="stylesheet" href="/Gamehub/assets/css/base.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/layout.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/components.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/home.css">
    <link rel="stylesheet" href="/Gamehub/assets/css/gamegrid.css">
</head>
<body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <main class="container">
        <?php include __DIR__ . '/partials/hero.php'; ?>
        <?php include __DIR__ . '/partials/featured.php'; ?>

        <?php include __DIR__ . '/partials/gamegrid.php'; ?>

        <?php include __DIR__ . '/partials/filters.php'; ?>

        <h2 class="section-title" id="all">All Games</h2>
        <section id="gamesGrid" class="games-grid" aria-live="polite"></section>

        <?php include __DIR__ . '/partials/benefits.php'; ?>

        

        <?php include __DIR__ . '/partials/about.php'; ?>
    </main>

    <div id="gameModal" class="modal hidden" role="dialog" aria-modal="true" aria-label="Game player">
        <div class="modal-backdrop" data-close></div>
        <div class="modal-dialog">
            <button class="modal-close" title="Close" aria-label="Close" data-close>&times;</button>
            <div class="modal-header">
                <h2 id="modalTitle">Loading...</h2>
            </div>
            <div class="modal-body">
                <iframe id="gameFrame" title="Game" loading="lazy"></iframe>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    
    <script src="/Gamehub/assets/js/app.js"></script>
    <script src="/Gamehub/assets/js/gamegrid.js"></script>
</body>
</html>


