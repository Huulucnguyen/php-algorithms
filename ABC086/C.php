<?php
// Traveling
// https://atcoder.jp/contests/abc086/tasks/arc089_a
//
// 【問題】
// 時刻0に座標(0,0)にいる。
// N個の目標地点が時刻順に与えられ、時刻t_iに座標(x_i, y_i)にいる必要がある。
// 1秒ごとに上下左右の隣接マスに移動できるとき、全ての目標を達成できるか判定せよ。
//
// 入力: N、その後N行に t_i x_i y_i
// 出力: Yes / No

$numQueries = intval(fgets(STDIN));
$curX       = 0;
$curY       = 0;
$curTime    = 0;

for ($i = 0; $i < $numQueries; $i++) {
    [$nextTime, $nextX, $nextY] = array_map('intval', explode(' ', fgets(STDIN)));

    $dist     = abs($nextX - $curX) + abs($nextY - $curY);
    $timeDiff = $nextTime - $curTime;

    if ($dist > $timeDiff) {
        echo "No\n";
        exit;
    }

    // 余った時間は同じマスを往復して消費できるが、1往復=2なので偶数でないと帳尻が合わない
    if (($timeDiff - $dist) % 2 !== 0) {
        echo "No\n";
        exit;
    }

    $curX    = $nextX;
    $curY    = $nextY;
    $curTime = $nextTime;
}

echo "Yes\n";
