<?php

use Livewire\Component;

new class extends Component
{
    public $postId;

    public function mount($id = null){
        $this->postId = $id;
    }
};
?>

<div>
    <h3>Hello from post.edit</h3>
    <p>Post ID: {{ $postId }}</p>
</div>