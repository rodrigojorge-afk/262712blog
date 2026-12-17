
<?php

use App\Models\Post;
use Livewire\Component;

new class extends Component
{
    public function render()
    {
        return view('livewire.posts.index', [
            'posts' => Post::all()
        ]);
    }
};
?>

<div>
    <h1 class="text-2xl font-bold mb-6">
        As minhas publicações
    </h1>

    <div class="grid gap-4">
        @foreach ($posts as $post)
            <div class="p-4 border rounded-lg">
                <h2 class="text-xl font-bold">
                    {{ $post->title }}
                </h2>

                <p class="mt-2">
                    {{ $post->content }}
                </p>
            </div>
        @endforeach
    </div>
</div>
