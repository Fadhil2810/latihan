<x-layout>
    {{-- Mengisi slot 'title' di layout dengan nama kategori --}}
    <x-slot:title>
        Category: {{ $category->name }}
    </x-slot:title>

    <h1>Postingan dalam Kategori: {{ $category->name }}</h1>
    
    <p><a href="/blog">Kembali ke Semua Postingan</a></p>

    {{-- Loop untuk menampilkan semua postingan dalam kategori ini --}}
    @foreach ($category->posts as $post)
        <article>
            <h2><a href="/posts/{{ $post->slug }}">{{ $post->title }}</a></h2>
            <p>
                Ditulis oleh <a href="/authors/{{ $post->author->username }}">{{ $post->author->name }}</a>.
            </p>
            <p>{{ $post->excerpt }}</p>
            <a href="/posts/{{ $post->slug }}">Baca Selengkapnya</a>
        </article>
        <hr>
    @endforeach

</x-layout>