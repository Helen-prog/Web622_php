<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;

class MainController extends Controller{
    public function index(){
        $users = [];
        $title = 'Main page';
        // $data = [
        //     'kod' => 1, 
        //     'name' => 'Ирина'
        // ];

        // $users = DB::select('SELECT id, name, email FROM users');
        // $users = DB::select('SELECT id, name, email FROM users WHERE id=?', [1]);
        // $users = DB::select('SELECT id, name, email FROM users WHERE id > ?', [1]);
        // $users = DB::select('SELECT id, name, email FROM users WHERE id > ? AND name != ?', [1, 'Ирина']);
        // $users = DB::select('SELECT id, name, email FROM users WHERE id > :kod AND name != :name', $data);
        // $cnt = DB::scalar('SELECT COUNT(*) FROM users');
        // dump($cnt);

        // dump(DB::insert("INSERT INTO users (name, email, password) VALUES (?, ?, ?)", ['Татьяна', 'tanya@mail.ru', 555]));

        // dump(DB::update("UPDATE users SET created_at = NOW(), updated = ?", [date('Y-m-d H:i:s')]));

        // dump(DB::update("UPDATE users SET avatar = ? WHERE id = ?", ['image.jpg', 5]));

        // dump(DB::delete("DELETE FROM users WHERE id = ?", [5]));

        // $posts = Post::all()->toArray();
        // dump($posts);

        // $post = Post::first()->toArray();
        // $post = Post::find(2, ['id', 'title', 'slug'])->toArray();
        // $post = Post::where('id', '>', 1)->orderBy('id', 'desc')->limit(1)->get(['title', 'slug', 'content'])->toArray();
        // dump($post);

        // dump("Count: " . Post::count());
        // dump("Max: " . Post::max('id'));
        // dump("Min: " . Post::min('id'));
        // dump("Avg: " . Post::avg('id'));

        // $post = new Post();
        // $post->title = 'Post 5';
        // $post->content = 'Post 5 content';
        // $post->category_id = rand(1, 2);
        // dump($post);
        // dump($post->save());
        // dump($post);

        // dump(Post::create([
        //     'title' => 'Post 7',
        //     'content' => 'Post 7 content',
        //     'category_id' => rand(1, 2),
        //     'status' => 0
        // ]));

        // $post = Post::find(2);
        // dump($post->delete());

        // dump(Post::destroy(4, 6));

        // $category = Category::find(2);
        // dump($category->toArray());

        // dump($category->title);

        // dump($category->getPost->title);

        // $post = Post::find(3);
        // dump($post->toArray());

        // dump($post->getCategory);

        // $category = Category::find(1);
        // dump($category->toArray());

        // $posts = $category->posts;
        // dump($posts->toArray());

        // $post = Post::find(1);
        // dump($post->toArray());
        // dump($post->getCategory()->get()->toArray());

        // $categories = Category::with('posts')->get();
        // dump($categories->toArray());

        // foreach($categories as $category){
        //     echo "$category->title<br>";
        //     foreach($category->posts as $post){
        //         echo "--- $post->title<br>";
        //     }
        // }

        // $categories = Category::withCount('posts')->get();
        // dump($categories);

        // foreach($categories as $category){
        //      echo "$category->title (Posts: $category->posts_count)<br>";
        // }

        // $post = Post::find(1);
        // $tags = $post->tags;
        // dump($tags);

        // foreach($tags as $tag){
        //     echo "$tag->title<br>";
        // }

        $tag = Tag::find(3);
        dump($tag->posts()->get()->toArray());

        $posts = Post::with('tags')->get();
        foreach($posts as $post){
            echo "$post->title<br>";
            foreach($post->tags as $tag){
                echo "--- $tag->title<br>";
            }
        }

        return view('main.index', compact('title', 'users'));  //, 'data'
    }

    public function test(){
        // $name = "Irina";
        // $age = 25;
        // $title = "Test Page";
        // return view('main.test', compact('name', 'age', 'title'));
        return view('main.test', ['title' => 'Test page']);
    }

    public function contact(){
        // $title = "Contact Page";
        // return view("main.contact")->with(['title' => $title]);
        return view('main.contact', ['title' => 'Contact page']);
    }
}