<?php
// GCD on Blackboard
// https://atcoder.jp/contests/abc125/tasks/abc125_c
//
// 【問題】
// 黒板にN個の整数が書かれている。
// そのうち1つを好きな整数に書き換えることができる。
// 操作後のN個の整数のGCDを最大化せよ。
//
// 入力: N、その後N個の整数
// 出力: 最大GCD

$count = intval(trim(fgets(STDIN)));
$nums  = array_map('intval', explode(' ', trim(fgets(STDIN))));

$gcd = function(int $a, int $b) use (&$gcd): int {
    return $b ? $gcd($b, $a % $b) : $a;
};

// leftGcd[i] = nums[0..i-1] のGCD、rightGcd[i] = nums[i..n-1] のGCD
// i番目を除いた残り全体のGCDは gcd(leftGcd[i], rightGcd[i+1]) で求まる
$leftGcd  = array_fill(0, $count + 1, 0);
$rightGcd = array_fill(0, $count + 1, 0);

for ($i = 0; $i < $count; $i++) {
    $leftGcd[$i + 1] = $gcd($leftGcd[$i], $nums[$i]);
}
for ($i = $count - 1; $i >= 0; $i--) {
    $rightGcd[$i] = $gcd($rightGcd[$i + 1], $nums[$i]);
}

$maxGcd = 0;
for ($i = 0; $i < $count; $i++) {
    $maxGcd = max($maxGcd, $gcd($leftGcd[$i], $rightGcd[$i + 1]));
}

echo $maxGcd . "\n";
