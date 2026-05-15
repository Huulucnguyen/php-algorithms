<?php
// Same Integers
// https://atcoder.jp/contests/abc093/tasks/arc094_a
//
// 【問題】
// 3つの整数A, B, Cが与えられる。
// 1回の操作で「3つの中から2つを選び、それぞれに1を加算する」ことができる。
// 3つを全て同じ値にするための最小操作回数を求めよ。
//
// 入力: A B C
// 出力: 最小操作回数

[$a, $b, $c] = array_map('intval', explode(' ', trim(fgets(STDIN))));

// 3つをX(>=max)に揃えるには (X-A)+(X-B)+(X-C) = 3X-(A+B+C) 回の加算が必要
// 1操作で合計が2増えるので、3X-(A+B+C)は偶数でないといけない
$target = max($a, $b, $c);
if ((3 * $target - $a - $b - $c) % 2 !== 0) {
    $target++;
}

echo intdiv(3 * $target - $a - $b - $c, 2) . "\n";
