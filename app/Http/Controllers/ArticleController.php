<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Auth; 
class ArticleController extends Controller
{
    public function index() {
        $articles = Article::all();
        return view('articles.index', compact('articles'));
    }

    public function show($id) {
        $article = Article::find($id);
        

        return view('articles.show', compact('article'));
    }

    public function create() {
        return view('articles.create', ['article' => new Article()]);
    }

    public function store(Request $request) {
        $article = new Article();
        $article->title = $request->title;
        $article->content = $request->content;
        $article->user_id = Auth::id(); 
        $article->save();
        
        return redirect()->route('articles.index');
    }

    public function edit($id) {
        $article = Article::find($id);
        
        if ($article->user_id !== Auth::id()) {
            return redirect()->route('articles.index');
        }

        return view('articles.create', compact('article'));
    }

    public function update(Request $request, $id) {
        $article = Article::find($id);
        
        
        if ($article->user_id !== Auth::id()) {
            return redirect()->route('articles.index');
        }

        $article->title = $request->title;
        $article->content = $request->content;
        $article->save();

        return redirect()->route('articles.index');
    }

    // 7. BORRAR
    public function destroy($id) {
        $article = Article::find($id);
        
        if ($article->user_id === Auth::id()) {
             $article->delete();
        }
        
        return redirect()->route('articles.index');
    }
}