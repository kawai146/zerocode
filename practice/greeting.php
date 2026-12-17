<?php

date_default_timezone_set('Asia/Tokyo');

$hour = (int) date('G');

if ($hour < 12) {
    $greeting = 'おはようございます';
} elseif ($hour < 18) {
    $greeting = 'こんにちは';
} else {
    $greeting = 'こんばんは';
}

echo $greeting . '、いまは' . $hour . '時です';
echo "\n";

$messages = [
    'はな: きょうも練習しています',
    'そら: いいですね',
];

foreach ($messages as $message) {
    echo $message;
    echo "\n";
}

echo '全部で' . count($messages) . '件のメッセージがあります';
echo "\n";
