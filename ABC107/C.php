<?php
// Candles
// https://atcoder.jp/contests/abc107/tasks/arc101_b
//
// 【問題】
// 数直線上にN本のろうそくがある。座標0から出発し、K本のろうそくを集めるときの
// 最小移動距離を求めよ。（出発点に戻る必要はない）
//
// 入力: N K、その後N個のろうそくの座標（ソート済み）
// 出力: 最小移動距離

[$numCandles, $pickCount] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$positions = array_map('intval', explode(' ', trim(fgets(STDIN))));
sort($positions);

$minDist = PHP_INT_MAX;

// 最適なK本は必ずソート済み配列の連続した区間になる（証明：連続でない場合は必ず改善できる）
for ($left = 0; $left <= $numCandles - $pickCount; $left++) {
    $right = $left + $pickCount - 1;

    $leftDist  = max(0, -$positions[$left]);   // 左端までの距離（負座標の場合）
    $rightDist = max(0, $positions[$right]);    // 右端までの距離（正座標の場合）

    // 左→右の順: 左端まで行って折り返して右端へ
    // 右→左の順: 右端まで行って折り返して左端へ
    $cost    = min(2 * $leftDist + $rightDist, $leftDist + 2 * $rightDist);
    $minDist = min($minDist, $cost);
}

echo $minDist . "\n";
