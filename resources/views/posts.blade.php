<x-layout :title="$title">
  <main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
      
      <form class="max-w-md mx-auto"> 

        @if (request('category'))
          <input type="hidden" name="category" value="{{ request('category') }}">
        @endif  
        
        @if (request('author'))
          <input type="hidden" name="author" value="{{ request('author') }}">
        @endif  

        <label for="search" class="block mb-2.5 text-sm font-medium text-heading sr-only ">Search</label>
        <div class="relative">
          <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
            <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
          </div>
          <input type="search" id="search" class="block w-full p-3 ps-9 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body" placeholder="Search" autofocus name="search" />
          <button type="button" class="absolute end-1.5 bottom-1.5 text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded text-xs px-3 py-1.5 focus:outline-none">Search</button>
        </div>
      </form>
      
      <div class="pb-4 px-4 mx-auto max-w-7xl lg:py-16 lg:px-6">
          
        <div class="grid gap-8 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1">
          @forelse ($posts as $post)
          <article class="p-6 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
              <div class="flex justify-between items-center mb-5 text-gray-500">
                <a href="/posts?category={{ $post->category->slug }}">
                  <span class="bg-brand-soft text-brand-strong text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-brand-medium dark:text-brand-strong">
                    {{ $post->category->name }}
                  </span>
                </a>
                <span class="text-sm">{{ $post['created_at']->format('F j, Y') }}</span>
              </div>
              <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white"><a href="/posts/{{ $post['slug'] }}">{{ $post['title'] }}</a></h2>
              <p class="mb-5 font-light text-gray-500 dark:text-gray-400">{{ $post['excerpt'] }}</p>
              <div class="flex justify-between items-center">
                <a href="/posts?author={{ $post->author->username }}">
                  <div class="flex items-center ">
                    <img class="mr-4 w-6 h-6 rounded-full" src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/avatar_default.jpg') }}" alt="{{ $post->author->name }}">
                    <span class="font-medium text-sm dark:text-white">{{ $post->author->name }}</span>
                  </div>
                </a>
                <a href="/posts/{{ $post['slug'] }}" class="inline-flex items-center font-medium text-sm text-brand hover:underline">
                  Read More &raquo;
                </a>
              </div>
          </article> 
          @empty
            <a href="/posts" class="block font-medium text-slate-800 hover:underline">&laquo; Not Found, Back To All Posts</a>    
          @endforelse          
        </div>  
      </div>
      {{ $posts->links() }}
    </div>
  </main>
</x-layout>