<!doctype html> 
<html lang="id"> 
<head> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Todo</title> 
    <link rel="stylesheet" href="{{ asset('css/custom1.css') }}"> 
</head> 
 
<body> 
    <div class="container">
        <h1>Edit Todo</h1> 
        
        <div class="edit-form">
            <form action="{{ route('todos.update', $todo->id) }}" method="POST"> 
                @csrf 
                @method('PUT')
                <input class="edit-input" name="title" placeholder="Edit todo..." value="{{ old('title', $todo->title) }}" required> 
                
                <div class="edit-actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('todos.index') }}" class="btn-cancel">Batal</a>
                </div>
            </form> 
        </div>

        @error('title') 
            <div class="error-message">{{ $message }}</div> 
        @enderror 
    </div>
</body> 
</html>