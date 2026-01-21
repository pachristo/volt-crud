@props(['title' => 'The Blog', 'subtitle' => 'Thoughts, stories, and ideas.'])

<div class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 text-center">
        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-5xl md:text-6xl mb-6">
            {{ $title }}
        </h1>
        <p class="max-w-2xl mx-auto text-xl text-gray-500 mb-10">
            {{ $subtitle }}
        </p>
        
        <div class="flex justify-center gap-4">
            <a href="#" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition-all duration-200">
                Subscribe Updates
            </a>
            <a href="#latest-posts" class="inline-flex items-center px-6 py-3 border border-gray-200 text-base font-medium rounded-full text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-300 transition-all duration-200">
                Browse Articles
            </a>
        </div>
    </div>
</div>
