<x-layout :title="$title"> 
    <article class="py-8 max-w-3xl ">
      <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900">{{ $post['title'] }}</h2>
      <div class="text-base  text-gray-500"><a href="">{{ $post['author'] }}</a> | {{ $post['date'] }}</div>
      <p class="my-4 font-light">{{$post['body']}}</p>
      <a href="/posts" class="font-medium text-blue-500 hover:underline">&laquo; Back to All Posts</a>
      
    </article>
</x-layout>