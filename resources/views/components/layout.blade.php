<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Default Title' }}</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col font-sans">

    {{-- NAVBAR --}}
    <nav class="bg-white shadow mb-8">
        <div class="container mx-auto px-4 py-4 flex gap-6">
            <a href="/home" class="text-gray-700 hover:text-blue-600 font-semibold transition">Home</a>
            <a href="/about" class="text-gray-700 hover:text-blue-600 font-semibold transition">About</a>
            <a href="/blog" class="text-gray-700 hover:text-blue-600 font-semibold transition">Blog</a>
            <a href="/categories" class="text-gray-700 hover:text-blue-600 font-semibold transition">Categories</a>
            <a href="/posts" class="text-gray-700 hover:text-blue-600 font-semibold transition">Posts</a>
            <a href="/contact" class="text-gray-700 hover:text-blue-600 font-semibold transition">Contact</a>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 container mx-auto px-4">
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <footer class="bg-gray-800 text-gray-200 py-6 mt-12">
        <div class="container mx-auto px-4 flex flex-col items-center">
            <div class="mb-2">&copy; {{ date('Y') }} My Laravel App — All rights reserved.</div>
            <div class="flex gap-4">
                <a href="https://github.com/" class="hover:text-white transition">GitHub</a>
                <a href="https://twitter.com/" class="hover:text-white transition">Twitter</a>
                <a href="mailto:info@example.com" class="hover:text-white transition">Email</a>
            </div>
        </div>
    </footer>

</body>
</html>

