<?php

use App\Models\Post;
use Livewire\Component;

new class extends Component {
    // public $name = "Владимир";
    // public $age = 20;
    public $title;
    public $content;

    public $search = '';

    public function save(){
        // dump($this->all());

        $validate = $this->validate([
            'title' => 'required|min:3|max:255',
            'content' => 'required|min:10'
        ]);

        Post::create([
            "title" => $this->title,
            "content" => $this->content
        ]);

        $this->js("toast('Пост сохранен успешно!')");
        $this->reset('title', 'content');
    }

    protected function messages(){
        return [
            // 'title.required' => 'Поле :attribute обязательное для заполнения',
            // 'content.required' => 'Поле :attribute обязательное для заполнения',
            // 'title.min' => 'Поле :attribute должно быть не менее 3 символов',
            // 'content.min' => 'Поле :attribute должно быть не менее 10 символов',
            // 'title.max' => 'Поле :attribute не может превышать 255 символов'
        
            'required' => 'Поле :attribute обязательное для заполнения',
            'min' => 'Поле :attribute должно быть не менее :min символов',
        ];
    }

    protected function validationAttributes(){
        return [
            'title' => "Наименование",
            'content' => "Контент"
        ];
    }

    public function render(){
        return $this->view([
            'posts'=>Post::whereLike("title", "%{$this->search}%")
                ->orderBy('id', 'desc')->get()
            ]);
    }

    public function delete(Post $post){
        $post->delete();
        $this->js("alert('Пост успешно удален')");
    }
};
?>

<div>
    {{-- <p>
        Hello from create <br>
        Имя: {{ $name }} <br>
        Возраст: {{ $age }}
    </p> --}}

    <form wire:submit="save">
        <p>
            <label for="title">Title: <br>
                <input wire:model="title" class="@error('title') non-valid @enderror" type="text" id="title" placeholder="Title">
                @error('title')
                    <br><span class="red">{{ $message }}</span>
                @enderror
            </label>
        </p>
        <p>
            <label for="content">Content: <br>
                <textarea wire:model="content" class="@error('content') non-valid @enderror" id="content" cols="30" rows="10" placeholder="Content"></textarea>
                @error('content')
                    <br><span class="red">{{ $message }}</span>
                @enderror
            </label>
        </p>
        <p>
            <button>Save</button>
        </p>
    </form>

    <h1>Список постов</h1>
    <p>
        <input type="search" wire:model.live="search" placeholder="Поиск...">
    </p>
    <p>Количество постов: {{ count($posts) }}</p>
    <dl>
        @foreach($posts as $post)
            <dt><b>{{ $post->title }}</b></dt>
            <dd>{{ $post->content }} <br> 
                <button 
                    wire:click="delete({{ $post->id }})" 
                    wire:confirm="Вы действительно хотите удалить пост?"
                >Delete</button></dd>
        @endforeach
    </dl>
</div>

<style>
    .red{
        color: red;
    }
    .non-valid {
        border: 1px solid red;
    }
    /* p{
        background: #F00;
        color: #FFF;
        padding: 5px 10px;
    } */
</style>

<script>
    this.$js.toast = (message='Success') => {
        alert(message);
    }
</script>
