<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        //        $articles=(new Post())->getArticles();

        return view('home', [
            //'articles' =>(new Post())->all()->where('typePartage','public')
            'articles' => Post::when(
                $request->filled('typePartage'),
                fn($q) => $q->where('typePartage', $request->typePartage)
            )->get()
        ]);

    }

    public function show($id)
    {
        return view('article', [
            'article' => Post::find($id)
        ]);
    }

    public function create()
    {
        return view('add');
    }
    public function store(Request $request)
    {
        // Création de l'article
        Post::create([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'typePartage' => $request->input('typePartage'),
        ]);

        // Redirection vers la liste avec un message
        return redirect()->route('home');
    }



    //update
    public function save(Request $request, $id)
    {
        $article = Post::findOrFail($id);

        //        $article->title=$request->title;
//        $article->content=$request->content;
//        $article->typePartage=$request->typePartage;
//        $article->save();
        $article->update([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'typePartage' => $request->input('typePartage'),
        ]);

        return redirect()->route('home');
    }
    public function edit($id)
    {
        $article = Post::findOrFail($id);

        return view('Update', ['article' => $article]);
    }

    public function Delete($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('home');

    }
}

