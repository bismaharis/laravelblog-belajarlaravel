<x-layout :title="$post['title']">
  
<main class="pt-8 pb-16 lg:pt-16 lg:pb-24 bg-white dark:bg-gray-900 antialiased">
  <div class="flex justify-between px-4 mx-auto max-w-6xl">
    <article class="mx-auto w-full max-w-4xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
      <header class="mb-4 lg:mb-6 not-format">
        <a href="/posts" class="font-medium text-blue-500 hover:underline">&laquo; Back</a>
        <address class="flex items-center my-6 not-italic">
          <div class="inline-flex items-center mr-3 text-sm text-gray-900 dark:text-white">
            <img class="mr-4 w-16 h-16 rounded-full" src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/avatar_default.jpg') }}" alt="{{ $post->author->name }}">
            <div class="flex flex-col">
              <a href="/posts?author={{ $post->author->username }}" rel="author" class="text-xl font-bold text-gray-900 dark:text-white">{{ $post->author->name }}</a>
              <a href="/posts?category={{ $post->category->slug }}">
                  <span class="bg-brand-soft text-brand-strong text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-brand-medium dark:text-brand-strong">
                    {{ $post->category->name }}
                  </span>
                </a>
              <p class="text-base text-gray-500 dark:text-gray-400"><span class="text-sm">{{ $post['created_at']->format('F j, Y') }}</span></p>
            </div>
          </div>
        </address>
        <h1 class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-6 lg:text-4xl dark:text-white">{{ $post['title'] }}</h1>
      </header>
      
      <p class="my-4 font-light">{!! $post['body'] !!}</p>
    </article>
  </div>
</main>
          
</x-layout>