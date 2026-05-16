<?php
// ID
// https://atcoder.jp/contests/abc113/tasks/abc113_c
//
// 【問題】
// M個の都道府県にN個の市がある。各市には都道府県番号と人口が与えられる。
// 各市に「同じ都道府県内での人口順位」をIDとして割り当てよ。
// （同じ都道府県内では人口が多い順に1, 2, 3, ...と番号付け）
//
// 入力: M N、その後N行に 都道府県番号 人口
// 出力: 各市のIDをN行

[$numPrefectures, $numCities] = array_map('intval', explode(' ', trim(fgets(STDIN))));

$cities = [];
for ($i = 0; $i < $numCities; $i++) {
    [$prefCode, $population] = array_map('intval', explode(' ', trim(fgets(STDIN))));
    $cities[] = [$prefCode, $population, $i];
}

// 都道府県番号昇順、同じ都道府県内では人口降順でソート
usort($cities, function ($cityA, $cityB) {
    if ($cityA[0] !== $cityB[0]) {
        return $cityA[0] - $cityB[0];
    }
    return $cityB[1] - $cityA[1];
});

$result      = array_fill(0, $numCities, 0);
$rank        = 1;
$prevPrefCode = -1;

foreach ($cities as [$prefCode, $population, $origIndex]) {
    // 都道府県が変わったらランクをリセット
    if ($prefCode !== $prevPrefCode) {
        $rank        = 1;
        $prevPrefCode = $prefCode;
    }
    $result[$origIndex] = $rank++;
}

foreach ($result as $id) {
    echo $id . "\n";
}
