<?php

namespace App\Livewire\Posts;

use App\Models\Post;
use Livewire\Component;

class Index extends Component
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
                'body' => $this->body, // Assuming 'body' field exists
            ]);
        }

        $this->dispatch('close-modal');
        $this->reset('editing', 'title', 'body');
        $this->loadPosts();
    }

    public function delete(Post $post)
    {
        $post->delete();
        $this->loadPosts();
    }

    public function render()
    {
        return view('livewire.posts.index', ['posts' => $this->posts, 'editing' => $this->editing, 'title' => $this->title, 'body' => $this->body])->layout('layouts.app',['title'=>'Posts Management']);
    }
}
