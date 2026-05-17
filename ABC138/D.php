<?php
// Ki
// https://atcoder.jp/contests/abc138/tasks/abc138_d
//
// 【問題】
// N頂点の根付き木があり、各頂点の初期値は0。
// Q個のクエリが与えられ、各クエリは「頂点pの部分木に含まれる全頂点にxを加算する」。
// 全クエリ処理後の各頂点の値を出力せよ。
//
// 入力: N Q、N-1本の辺、Q行に p x
// 出力: 各頂点の値をN行

[$numNodes, $numQueries] = array_map('intval', explode(' ', trim(fgets(STDIN))));

$edges = array_fill(0, $numNodes + 1, []);
for ($i = 0; $i < $numNodes - 1; $i++) {
    [$nodeA, $nodeB] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $edges[$nodeA][] = $nodeB;
    $edges[$nodeB][] = $nodeA;
}

$addAt = array_fill(0, $numNodes + 1, 0);
for ($i = 0; $i < $numQueries; $i++) {
    [$root, $value] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    // 部分木全体に加算するのではなく、根ノードにだけ差分を積んでおく
    $addAt[$root] += $value;
}

// DFSで根から順に合計値を子に引き継ぐことで、各ノードの最終値が求まる
$result = array_fill(0, $numNodes + 1, 0);
$stack  = [[1, 0, 0]]; // [今のノード, 親ノード, 親から引き継いだ合計]

while ($stack) {
    [$curNode, $parent, $total] = array_pop($stack);
    $total            += $addAt[$curNode];
    $result[$curNode]  = $total;

    foreach ($edges[$curNode] as $nextNode) {
        if ($nextNode !== $parent) {
            $stack[] = [$nextNode, $curNode, $total];
        }
    }
}

echo implode("\n", array_slice($result, 1)) . "\n";
