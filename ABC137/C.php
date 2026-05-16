<?php
// Green Bin
// https://atcoder.jp/contests/abc137/tasks/abc137_c
//
// 【問題】
// N個の英小文字からなる文字列が与えられる。
// i < j かつ S_i と S_j がアナグラムの関係にあるペア(i, j)の個数を求めよ。
// ※アナグラム = 使っている文字と各文字の個数が同じ
//
// 入力: N、その後N行に文字列
// 出力: ペアの個数

$numWords = intval(trim(fgets(STDIN)));
$groups   = [];

for ($i = 0; $i < $numWords; $i++) {
    $letters = str_split(trim(fgets(STDIN)));
    sort($letters);
    // 文字をソートして並び替えをなくすことでアナグラムを同一視できる
    $key          = implode('', $letters);
    $groups[$key] = ($groups[$key] ?? 0) + 1;
}

$pairs = 0;
foreach ($groups as $size) {
    // 同じグループからペアを選ぶ組み合わせ数 C(n,2) = n*(n-1)/2
    $pairs += intdiv($size * ($size - 1), 2);
}

echo $pairs . "\n";
