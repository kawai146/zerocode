<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ], [
            'name.required' => '名前を入力してください',
            'name.string' => '名前は文字で入力してください',
            'name.max' => '名前は255文字以内で入力してください',
            'body.required' => 'メッセージを入力してください',
            'body.string' => 'メッセージは文字で入力してください。',
        ]);

        $message = new Message();
        $message->name = $validated['name'];
        $message->body = $validated['body'];
        $message->save();

        return redirect('/chat');
    }
}
