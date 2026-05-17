<?php
// Teleporter
// https://atcoder.jp/contests/abc167/tasks/abc167_d
//
// 【問題】
// N個の町があり、それぞれにテレポーターが設置されている。
// 町iのテレポーターを使うと町a_iに移動する。
// 町1を出発し、テレポーターをK回使った後にいる町を求めよ。
// ※Kは最大10^18なのでそのままシミュレーションは不可
//
// 入力: N K、その後N個の整数（各町のテレポーター先）
// 出力: K回後にいる町の番号

[$numTowns, $numSteps] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$nextTown = array_map('intval', explode(' ', trim(fgets(STDIN))));

$visited = array_fill(1, $numTowns, -1);
$path    = [];
$curTown = 1;
$step    = 0;

// 一度訪れた町に戻ってきたらループ確定
while ($visited[$curTown] < 0) {
    $visited[$curTown] = $step;
    $path[$step]       = $curTown;
    $curTown           = $nextTown[$curTown - 1];
    $step++;
}

$loopStart = $visited[$curTown];
$loopLen   = $step - $loopStart;

if ($numSteps < $step) {
    echo $path[$numSteps] . "\n";
} else {
    // ループ開始地点までのステップを引いて、ループ長で余りを取れば対応する位置がわかる
    $loopPos = ($numSteps - $loopStart) % $loopLen;
    echo $path[$loopStart + $loopPos] . "\n";
}
