<?php
// 白昼夢 (Dreamer)
// https://atcoder.jp/contests/abc049/tasks/arc065_a
//
// 【問題】
// 文字列Sが与えられる。
// "dream", "dreamer", "erase", "eraser" のいくつかを順番に連結して
// Sを作ることができるか判定せよ。
//
// 入力: 文字列S
// 出力: YES / NO

$text    = trim(fgets(STDIN));
$textLen = strlen($text);
$words   = ['dream', 'dreamer', 'erase', 'eraser'];

// dp[i] = 先頭i文字まで構成できるか
$canReach    = array_fill(0, $textLen + 1, false);
$canReach[0] = true;

for ($pos = 0; $pos < $textLen; $pos++) {
    if (!$canReach[$pos]) continue;
    foreach ($words as $word) {
        // greedyで長い方から試すと "dream"+"erase"="dreamerase" のケースで
        // "dreamer"を先に消費してしまい残り"ase"が詰まる → DPで全パターン試す
        if (substr($text, $pos, strlen($word)) === $word) {
            $canReach[$pos + strlen($word)] = true;
        }
    }
}

echo $canReach[$textLen] ? "YES\n" : "NO\n";
