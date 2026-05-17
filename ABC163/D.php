<?php
// Sum of Large Numbers
// https://atcoder.jp/contests/abc163/tasks/abc163_d
//
// 【問題】
// {10^100, 10^100+1, ..., 10^100+N} の中から1個以上K個以下を選んで足す。
// 作ることができる合計値の種類数を 10^9+7 で割った余りで答えよ。
//
// 入力: N K
// 出力: 合計値の種類数 mod 10^9+7

[$n, $k] = array_map('intval', explode(' ', trim(fgets(STDIN))));

$MOD = 1000000007;
$ans = 0;

// k個選ぶとき、合計は k*10^100 + (0..NからのkつのSum)
// k個のSumの最小値 = 0+1+...+(k-1) = k(k-1)/2
// k個のSumの最大値 = (N-k+1)+...+N = kN - k(k-1)/2
// この範囲の整数は全て作れるので、種類数 = max-min+1 = k*(N-k+1)+1
//
// 異なるkでは 10^100 の係数が違うので合計が重複することはない → 全部足してよい
for ($numPick = 1; $numPick <= $k; $numPick++) {
    if ($numPick > $n + 1) break; // N+1個以上は選べない

    $count = (($numPick % $MOD) * (($n - $numPick + 1) % $MOD) % $MOD + 1) % $MOD;
    $ans   = ($ans + $count) % $MOD;
}

echo $ans . "\n";
