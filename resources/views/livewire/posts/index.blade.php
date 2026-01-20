<?php

use App\Models\Post;
use Livewire\Volt\Component;

new class extends Component
{
    public ?Post $editing = null;

    public string $title = '';
    public string $body = '';
    public $posts = [];

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->posts = Post::latest()->get();
    }

    public function create()
    {
        $this->reset(['editing', 'title', 'body']);
    }

    public function edit(Post $post)
    {
        $this->editing = $post;
        $this->title = $post->title;
        $this->body = $post->body;
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|min:3',
            'body' => 'required|min:5',
        ]);

        if ($this->editing) {
            $this->editing->update([
                'title' => $this->title,
                'body' => $this->body,
            ]);
        } else {
            Post::create([
                'title' => $this->title,
                'body' => $this->body,
            ]);
        }

        $this->dispatch('close-modal');
        $this->reset();
        $this->loadPosts();
    }

    public function delete(Post $post)
    {
        $post->delete();
        $this->loadPosts();
    }
};
?>

<div x-data="{ open: false }" x-on:close-modal.window="open = false" class="max-w-4xl mx-auto p-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Posts</h1>

        <button @click="open = true" wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded">
            New Post
        </button>
    </div>

    <!-- Posts List -->
    <div class="space-y-4">
        @forelse ($posts as $post)
        <div class="bg-white border rounded p-4">
            <h2 class="font-semibold">{{ $post->title }}</h2>
            <p class="text-gray-600">{{ $post->body }}</p>

            <div class="mt-3 flex gap-4 text-sm">
                <button @click="open = true" wire:click="edit({{ $post->id }})" class="text-blue-600">
                    Edit
                </button>

                <button wire:click="delete({{ $post->id }})" class="text-red-600">
                    Delete
                </button>
            </div>
        </div>
        @empty
        <p class="text-gray-500">No posts yet.</p>
        @endforelse
    </div>

    <!-- Modal -->
    <div x-show="open" x-transition class="fixed inset-0 bg-black/50 flex items-center justify-center"
        style="display: none">
        <div @click.away="open = false" class="bg-white w-full max-w-lg rounded-lg p-6">
            <h2 class="text-xl font-bold mb-4">
                {{ $editing ? 'Edit Post' : 'Create Post' }}
            </h2>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <input wire:model.defer="title" type="text" placeholder="Title" class="w-full border rounded p-2">
                    @error('title')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <textarea wire:model.defer="body" placeholder="Body" class="w-full border rounded p-2"></textarea>
                    @error('body')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="open = false" class="px-4 py-2 border rounded">
                        Cancel
                    </button>

                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>