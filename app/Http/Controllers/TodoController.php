<?php

namespace App\Http\Controllers;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    //menampilkan data dalam index
    public function index(Request $request)
    {
        $query = Todo::latest();
        
        // Fitur search
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
    
        $todos = $query->get();
        return view('Todos.index', compact('todos'));
    }
    
    //menyimpan data ke dalam database 
    public function store(Request $request)
    {
        $data = $request->validate(['title' =>'required|string|max:100']);
        Todo::create($data);
        return redirect()->route('todos.index');
    }
    
    //menampilkan form edit
    public function edit(Todo $todo)
    {
        return view('Todos.edit', compact('todo'));
    }
    
    //mengupdate data dalam database
    public function update(Request $request, Todo $todo)
    {
        $data = $request->validate(['title' => 'required|string|max:100']);
        $todo->update($data);
        return redirect()->route('todos.index');
    }
    
    //menghapus data dalam database
    public function destroy(Todo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index');
    }
}