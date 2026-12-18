<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $messages = [
            ['name' => 'はな', 'body' => 'こんにちは！このチャット、自分で作ったんだって？'],
            ['name' => 'そら', 'body' => 'そう。Laravel っていう道具で作ったよ'],
            ['name' => 'はな', 'body' => 'すごい、ほんとに動いてる'],
            ['name' => 'そら', 'body' => 'メッセージはデータベースに残るから、消えないよ'],
            ['name' => 'はな', 'body' => 'じゃあ記念にひとこと。はじめまして！'],
        ];

        foreach ($messages as $data) {
            $message = new Message();
            $message->name = $data['name'];
            $message->body = $data['body'];
            $message->save();
        }
    }
}
