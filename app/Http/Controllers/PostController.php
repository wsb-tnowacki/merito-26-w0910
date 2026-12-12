<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostStoreRequest;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        // $posty = Post::all();
        $posty = Post::paginate(8);
        return view('post.lista',compact('posty'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('post.dodaj');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostStoreRequest $request)
    {
        /* $request->validate([
            'tytul' => ['required', 'max:200','min:3'],
            'autor' => 'required|max:100|min:2',
            'email' => 'required|email:rfc,dns|min:5|max:200',
            'tresc' => 'required|min:5'
            ]); */
        /* $post = new Post();
        $post->tytul = $request['tytul'];
        $post->autor = request('autor');
        $post->email = request('email');
        $post->tresc = request('tresc'); 
        $post->save(); */ 
        //Post::create($request->all());
        $post = new Post();
        $request->merge(['user_id' => Auth::user()->id]);
        $post->create($request->all());
        return redirect()->route('post.index')->with('message', 'Dodano poprawnie posta');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('post.post', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {   
        return view('post.edytuj', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //$post->update($request->all());
        $dane = $request->all();
        $dane['user_id'] = Auth::user()->id;
        $post->update($dane);
        return redirect(route('post.index'))->with('message', 'Zmieniono pooprawnie post');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect(route('post.index'))->with('message', 'Usunięto pooprawnie post')->with('color','red');
    }
}
