# AtCoder 解答集（PHP）

AtCoderの問題をPHPで解いたものをまとめています。

## 解いた問題

| コンテスト | 問題 | 難易度 | 概要 |
|---|---|---|---|
| ABC049 | [C - 白昼夢](https://atcoder.jp/contests/abc049/tasks/arc065_a) | C | 文字列が指定単語の連結で構成できるかDP |
| ABC085 | [C - Otoshidama](https://atcoder.jp/contests/abc085/tasks/abc085_c) | C | お札の枚数と合計額から内訳を求める |
| ABC086 | [C - Traveling](https://atcoder.jp/contests/abc086/tasks/arc089_a) | C | マンハッタン距離と偶奇条件で移動可否判定 |
| ABC093 | [C - Same Integers](https://atcoder.jp/contests/abc093/tasks/arc094_a) | C | 3つの整数を揃える最小操作回数（偶奇の考察）|
| ABC107 | [C - Candles](https://atcoder.jp/contests/abc107/tasks/arc101_b) | C | ソート＋スライディングウィンドウで最小移動距離 |
| ABC113 | [C - ID](https://atcoder.jp/contests/abc113/tasks/abc113_c) | C | 複数キーでソートして都道府県内順位を求める |
| ABC122 | [C - GeT AC](https://atcoder.jp/contests/abc122/tasks/abc122_c) | C | 累積和で部分文字列中の"AC"個数をクエリ処理 |
| ABC125 | [C - GCD on Blackboard](https://atcoder.jp/contests/abc125/tasks/abc125_c) | C | 前後累積GCDで1要素除外時の最大GCDを求める |
| ABC131 | [C - Anti-Division](https://atcoder.jp/contests/abc131/tasks/abc131_c) | C | 包除原理でAにもBにも割り切れない整数を数える |
| ABC137 | [C - Green Bin](https://atcoder.jp/contests/abc137/tasks/abc137_c) | C | アナグラムペアの組み合わせ数え上げ |
| ABC138 | [D - Ki](https://atcoder.jp/contests/abc138/tasks/abc138_d) | D | 木の部分木への加算クエリを差分+DFSで処理 |
| ABC151 | [D - Maze Master](https://atcoder.jp/contests/abc151/tasks/abc151_d) | D | 全通路マスからBFSして最長最短距離を求める |
| ABC158 | [D - String Formation](https://atcoder.jp/contests/abc158/tasks/abc158_d) | D | 反転フラグ+2スタックで文字列操作をO(1)に |
| ABC163 | [D - Sum of Large Numbers](https://atcoder.jp/contests/abc163/tasks/abc163_d) | D | 選ぶ個数ごとに作れる合計の種類数を数える |
| ABC167 | [D - Teleporter](https://atcoder.jp/contests/abc167/tasks/abc167_d) | D | 関数グラフのサイクル検出でK回後の位置を求める |

## 実行方法

```bash
php ABC049/C.php < input.txt
```
