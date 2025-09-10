<?php
header('Content-Type: application/json');

$basePath = '/mc2/pages/games';
$now = date('c');

$imgBase = '/mc2/pages/assets/img';
$games = [
    ['id'=>'g1','name'=>'Tic Tac Toe','slug'=>'tictactoe','category'=>'Board','plays'=>12450,'added'=>$now,'path'=>"$basePath/game01.html",'thumb'=>"$imgBase/tictactoe.png"],
    ['id'=>'g2','name'=>'Snake Classic','slug'=>'snake','category'=>'Arcade','plays'=>18532,'added'=>$now,'path'=>"$basePath/game02.html",'thumb'=>"$imgBase/snake.png"],
    ['id'=>'g3','name'=>'Pong Duo','slug'=>'pong','category'=>'Arcade','plays'=>11221,'added'=>$now,'path'=>"$basePath/game03.html",'thumb'=>"$imgBase/pong.png"],
    ['id'=>'g4','name'=>'Memory Match','slug'=>'memory','category'=>'Puzzle','plays'=>9980,'added'=>$now,'path'=>"$basePath/game04.html",'thumb'=>"$imgBase/memory.png"],
    ['id'=>'g5','name'=>'Breakout','slug'=>'breakout','category'=>'Arcade','plays'=>14567,'added'=>$now,'path'=>"$basePath/game05.html",'thumb'=>"$imgBase/breakout.png"],
    ['id'=>'g6','name'=>'Sudoku','slug'=>'sudoku','category'=>'Puzzle','plays'=>134000,'added'=>$now,'path'=>"$basePath/game16.html",'thumb'=>"$imgBase/sudoku.png"],
    ['id'=>'g7','name'=>'Whack-a-Mole','slug'=>'whack','category'=>'Arcade','plays'=>13200,'added'=>$now,'path'=>"$basePath/game07.html",'thumb'=>"$imgBase/whack.png"],
    ['id'=>'g8','name'=>'Simon Says','slug'=>'simon','category'=>'Memory','plays'=>8450,'added'=>$now,'path'=>"$basePath/game08.html",'thumb'=>"$imgBase/simon.png"],
    ['id'=>'g9','name'=>'Minesweeper Lite','slug'=>'minesweeper','category'=>'Puzzle','plays'=>9021,'added'=>$now,'path'=>"$basePath/game09.html",'thumb'=>"$imgBase/minesweeper.png"],
    ['id'=>'g10','name'=>'Rock Paper Scissors','slug'=>'rps','category'=>'Casual','plays'=>11002,'added'=>$now,'path'=>"$basePath/game10.html",'thumb'=>"$imgBase/rps.png"],
    ['id'=>'g11','name'=>'Number Guess','slug'=>'guess','category'=>'Casual','plays'=>7300,'added'=>$now,'path'=>"$basePath/game11.html",'thumb'=>"$imgBase/guess.png"],
    ['id'=>'g12','name'=>'15-Puzzle','slug'=>'15puzzle','category'=>'Puzzle','plays'=>6500,'added'=>$now,'path'=>"$basePath/game12.html",'thumb'=>"$imgBase/15puzzle.png"],
    ['id'=>'g13','name'=>'Connect Four','slug'=>'connect4','category'=>'Board','plays'=>8200,'added'=>$now,'path'=>"$basePath/game13.html",'thumb'=>"$imgBase/connect4.png"],
    ['id'=>'g14','name'=>'Aim Trainer','slug'=>'aim','category'=>'Skill','plays'=>5400,'added'=>$now,'path'=>"$basePath/game14.html",'thumb'=>"$imgBase/aim.png"],
    ['id'=>'g15','name'=>'2048 Mini','slug'=>'2048','category'=>'Puzzle','plays'=>16000,'added'=>$now,'path'=>"$basePath/game15.html",'thumb'=>"$imgBase/2048.png"],
];

echo json_encode($games);
exit;

