<x-layout :title="$title">    
  @foreach ($posts as $post)
    <article class="py-8 max-w-3xl border-b border-gray-200">
      <a href="/posts/{{ $post['slug'] }}">
        <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $post['title'] }}</h2>
      </a>
      <div class="text-base  text-gray-500"><a href="">{{ $post['author'] }}</a> | {{ $post['date'] }}</div>
      <p class="my-4 font-light">{{ Str::limit($post['body'], 100) }}</p>
      <a href="/post/{{ $post['slug'] }}" class="font-medium text-blue-500 hover:underline">Read more &raquo;</a>
    </article>
  @endforeach
</x-layout>