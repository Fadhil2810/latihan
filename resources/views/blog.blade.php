<x-layout>
    {{-- Mengisi slot 'title' di layout --}}
    <x-slot:title>
        All Posts
    </x-slot:title>

    <h1>Semua Postingan Blog</h1>

    {{-- Loop untuk menampilkan semua postingan --}}
    @foreach ($posts as $post)
        <article>
            <h2><a href="/posts/{{ $post->slug }}">{{ $post->title }}</a></h2>
            <p>
                Ditulis oleh <a href="/authors/{{ $post->author->username }}">{{ $post->author->name }}</a> 
                dalam kategori <a href="/categories/{{ $post->category->slug }}">{{ $post->category->name }}</a>.
            </p>
            <p>{{ $post->excerpt }}</p>
            <a href="/posts/{{ $post->slug }}">Baca Selengkapnya</a>
        </article>
        <hr>
    @endforeach

</x-layout>