<?php
// String Formation
// https://atcoder.jp/contests/abc158/tasks/abc158_d
//
// 【問題】
// 文字列Sに対してQ回の操作を行う。
// 操作1: 文字列を反転する
// 操作2 f c: 文字cを先頭(f=1)または末尾(f=2)に追加する
// 全操作後の文字列を出力せよ。
//
// 入力: S、Q、その後Q行に操作内容
// 出力: 最終的な文字列

$str        = trim(fgets(STDIN));
$numQueries = intval(trim(fgets(STDIN)));
$reversed   = false;

// 先頭側と末尾側をそれぞれスタックで持つことでO(1)追加を実現
// front は先頭側に追加された文字（新しい順に格納）
// back は元の文字列＋末尾に追加された文字
$front = [];
$back  = str_split($str);

for ($i = 0; $i < $numQueries; $i++) {
    $parts = explode(' ', trim(fgets(STDIN)));
    $type  = $parts[0];

    if ($type === '1') {
        $reversed = !$reversed;
    } else {
        $side = (int)$parts[1];
        $char = $parts[2];

        // reversedがtrueのとき、見かけ上の先頭・末尾が入れ替わっているので逆にする
        $addToFront = ($side === 1) !== $reversed;

        if ($addToFront) {
            $front[] = $char;
        } else {
            $back[] = $char;
        }
    }
}

// front は逆順が先頭側になる
$result = implode('', array_merge(array_reverse($front), $back));

echo ($reversed ? strrev($result) : $result) . "\n";
