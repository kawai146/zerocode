<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>チャット</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-200 text-gray-900">
    <main class="mx-auto min-h-screen w-full max-w-sm bg-gray-100 shadow">
        <header class="bg-sky-700 px-5 py-4 text-white">
            <h1 class="text-xl font-bold">チャット</h1>
        </header>
        <div class="space-y-5 px-4 py-6">
            @foreach ($messages as $message)
                <div>
                    <p class="mb-1 text-xs text-gray-600">{{ $message['name'] }}</p>
                    <p class="w-fit max-w-full break-words rounded-2xl rounded-tl-none bg-white px-4 py-3 text-sm leading-relaxed shadow-sm">{{ $message['body'] }}</p>
                </div>
            @endforeach
        </div>
    </main>
</body>
</html>
