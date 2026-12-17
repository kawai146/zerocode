<?php

$me = 'そら';

$messages = [
    ['name' => 'はな', 'text' => 'こんばんは'],
    ['name' => 'そら', 'text' => 'こんばんは。いま練習しています'],
    ['name' => 'はな', 'text' => 'わたしもです'],
];

foreach ($messages as $message) {
    if ($message['name'] === $me) {
        echo '自分: ' . $message['text'];
    } else {
        echo $message['name'] . 'さん: ' . $message['text'];
    }
    echo "\n";
}
