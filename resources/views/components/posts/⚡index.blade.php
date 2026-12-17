
<?php

use App\Models\Post;
use Livewire\Component;
use Livewire\Attributes\Computed;

new class extends Component
{
    #[Computed]
    public function posts()
    {
        return Post::all();
    }
};
?>

<div>
   <flux:header>
    <flux:navbar>
        <flux:heading size="xl">
            As minhas publicações
        </flux:heading>
    </flux:navbar>
   </flux:header>

<flux:modal.trigger name="posts-info">
    <flux:button variant="primary">
        Ver informações
    </flux:button>
</flux:modal.trigger>

<flux:modal name="posts-info" class="md:w-96">
    <div class="space-y-4">
        <flux:heading size="lg">
            As minhas publicações
        </flux:heading>

        <flux:text>
            Esta página apresenta as publicações guardadas na base de dados.
        </flux:text>

        <flux:button variant="primary" modal:close>
            Fechar
        </flux:button>
    </div>
</flux:modal>

    <div class="grid gap-4">
        @foreach ($this->posts as $post)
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

