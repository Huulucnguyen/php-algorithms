<?php
// Otoshidama
// https://atcoder.jp/contests/abc085/tasks/abc085_c
//
// 【問題】
// N枚の封筒があり、それぞれに10000円・5000円・1000円のいずれかが入っている。
// 合計金額がY円になるような、各金額の封筒の枚数を求めよ。
// 条件を満たす組み合わせが存在しない場合は -1 -1 -1 を出力せよ。
//
// 入力: N Y
// 出力: (10000円の枚数) (5000円の枚数) (1000円の枚数)

fscanf(STDIN, "%d %d", $numCards, $totalMoney);

for ($ten = 0; $ten <= $numCards; $ten++) {
    for ($five = 0; $five <= $numCards - $ten; $five++) {
        $one = $numCards - $ten - $five;
        if (10000 * $ten + 5000 * $five + 1000 * $one === $totalMoney) {
            echo "$ten $five $one\n";
            exit;
        }
    }
}

echo "-1 -1 -1\n";
