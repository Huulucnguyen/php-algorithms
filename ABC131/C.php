<?php
// Anti-Division
// https://atcoder.jp/contests/abc131/tasks/abc131_c
//
// 【問題】
// 整数N, A, Bが与えられる。
// 1以上N以下の整数のうち、AにもBにも割り切れないものの個数を求めよ。
//
// 入力: N A B
// 出力: 条件を満たす整数の個数

[$limit, $divA, $divB] = array_map('intval', explode(' ', trim(fgets(STDIN))));

// ユークリッドの互除法でGCDを求めてLCMを計算
$gcdVal = $divA;
$rem    = $divB;
while ($rem !== 0) {
    [$gcdVal, $rem] = [$rem, $gcdVal % $rem];
}
$lcmVal = intdiv($divA, $gcdVal) * $divB;

// 包除原理: AかBで割り切れるものを引く、ただしLCMで割り切れるものは2回引いてしまうので戻す
echo $limit - intdiv($limit, $divA) - intdiv($limit, $divB) + intdiv($limit, $lcmVal) . "\n";
