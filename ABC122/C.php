<?php
// GeT AC
// https://atcoder.jp/contests/abc122/tasks/abc122_c
//
// 【問題】
// 長さNの文字列Sと、Q個のクエリが与えられる。
// 各クエリは区間[l, r]を指定し、S[l..r]の中に"AC"が何回登場するかを答えよ。
//
// 入力: N Q、文字列S、その後Q行に l r
// 出力: 各クエリの答え

[$strLen, $numQueries] = array_map('intval', explode(' ', trim(fgets(STDIN))));
$str = trim(fgets(STDIN));

// countAC[i] = 先頭からi文字目までに含まれる"AC"の数
$countAC = array_fill(0, $strLen + 1, 0);
for ($i = 1; $i < $strLen; $i++) {
    $countAC[$i] = $countAC[$i - 1]
        + ($str[$i - 1] === 'A' && $str[$i] === 'C' ? 1 : 0);
}
$countAC[$strLen] = $countAC[$strLen - 1];

for ($i = 0; $i < $numQueries; $i++) {
    [$left, $right] = array_map('intval', explode(' ', trim(fgets(STDIN))));

    // "AC"は2文字にまたがるので、right-1から始まるものまでが区間内に収まる
    echo $countAC[$right - 1] - $countAC[$left - 1] . "\n";
}
