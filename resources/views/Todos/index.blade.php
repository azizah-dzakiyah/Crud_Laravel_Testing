<!doctype html> 
<html lang="id"> 
<head> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title> 
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}"> 
</head> 
 
<body> 
    <div class="container">
        <h1>Todo List</h1> 
        
        <!-- Search dan Form Tambah --> 
        <div class="form-section"> 
            <div class="form-row">
                <!-- Search Bar --> 
                <form class="search-form" action="{{ route('todos.index') }}" method="GET"> 
                    <input class="search-input" name="search" placeholder="Cari todo..." value="{{ request('search') }}"> 
                </form> 
                
                <!-- Form Tambah --> 
                <form class="add-form" action="{{ route('todos.store') }}" method="POST"> 
                    @csrf 
                    <input class="add-input" name="title" placeholder="Tulis todo baru..." value="{{ old('title') }}" required> 
                    <button type="submit" class="btn btn-primary">Tambah</button> 
                </form> 
            </div>
        </div>

        @error('title') 
            <div class="error-message">{{ $message }}</div> 
        @enderror
        
        @if(request('search')) 
            <div class="search-info"> 
                Menampilkan hasil untuk: "{{ request('search') }}" 
                <a href="{{ route('todos.index') }}">Hapus filter</a> 
            </div> 
        @endif 

        <!-- Todo List --> 
        <div class="todo-list">
            @forelse($todos as $todo) 
                <div class="todo-item"> 
                    <span class="todo-text">{{ $todo->title }}</span> 
                    <div class="todo-actions"> 
                        <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-sm btn-edit">Edit</a> 
                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" style="margin: 0;"> 
                            @csrf 
                            @method('DELETE') 
                            <button type="submit" class="btn btn-sm btn-delete">Hapus</button> 
                        </form> 
                    </div> 
                </div> 
            @empty 
                <div class="empty-state"> 
                    @if(request('search')) 
                        Tidak ada todo yang cocok dengan pencarian "{{ request('search') }}" 
                    @else 
                        Belum ada todo. Mulai tambahkan todo pertama Anda! 
                    @endif 
                </div> 
            @endforelse 
        </div>
    </div>
</body> 
</html>