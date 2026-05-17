<?php
// Maze Master
// https://atcoder.jp/contests/abc151/tasks/abc151_d
//
// 【問題】
// H×Wのグリッドがあり、各マスは通路('.')か壁('#')。
// 通路のマス同士の最短距離の最大値を求めよ。
// （隣接する上下左右への移動が1手）
//
// 入力: H W、その後H行のグリッド
// 出力: 最短距離の最大値

[$numRows, $numCols] = array_map('intval', explode(' ', trim(fgets(STDIN))));

$grid = [];
for ($i = 0; $i < $numRows; $i++) {
    $grid[] = trim(fgets(STDIN));
}

$moveRow = [0, 0, 1, -1];
$moveCol = [1, -1, 0, 0];
$maxDist = 0;

// 全通路マスからBFSして、最も遠いマスへの距離を記録する
for ($startRow = 0; $startRow < $numRows; $startRow++) {
    for ($startCol = 0; $startCol < $numCols; $startCol++) {
        if ($grid[$startRow][$startCol] === '#') continue;

        // BFS
        $dist = array_fill(0, $numRows, array_fill(0, $numCols, -1));
        $dist[$startRow][$startCol] = 0;
        $queue = [[$startRow, $startCol]];

        while (!empty($queue)) {
            [$curRow, $curCol] = array_shift($queue);

            for ($dir = 0; $dir < 4; $dir++) {
                $nextRow = $curRow + $moveRow[$dir];
                $nextCol = $curCol + $moveCol[$dir];

                if ($nextRow < 0 || $nextRow >= $numRows) continue;
                if ($nextCol < 0 || $nextCol >= $numCols) continue;
                if ($grid[$nextRow][$nextCol] === '#') continue;
                if ($dist[$nextRow][$nextCol] >= 0) continue;

                $dist[$nextRow][$nextCol] = $dist[$curRow][$curCol] + 1;
                $maxDist = max($maxDist, $dist[$nextRow][$nextCol]);
                $queue[] = [$nextRow, $nextCol];
            }
        }
    }
}

echo $maxDist . "\n";
