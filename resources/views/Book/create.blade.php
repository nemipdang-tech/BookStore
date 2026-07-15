<!-- 
<!DOCTYPE html>
<html>
<head>
    <title>Create Book</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; }
        input, select { width: 100%; padding: 8px; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1e7e34; }
        .btn-back { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
        .btn-back:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('books.index') }}" class="btn-back">← Back to Books</a>
        
        <h1>Create New Book</h1>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div>
                <label>Book Name</label><br>
                <input type="text" name="book_name" placeholder="Book Name" required>
            </div>

            <br>

            <div>
                <label>Author Name</label><br>
                <input type="text" name="author" placeholder="Author Name" required>
            </div>

            <br>

            <div>
                <label>Publish Date</label><br>
                <input type="date" name="date_of_publish" required>
            </div>

            <br>

            <div>
                <label>Category</label><br>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <br>

            <div>
                <label>Book Cover</label><br>
                <input type="file" name="image" accept="image/*" required>
            </div>

            <br>

            <div>
                <label>Book PDF</label><br>
                <input type="file" name="pdf" accept=".pdf" required>
            </div>

            <br>

            <button type="submit">Save Book</button>
        </form>
    </div>
</body>
</html> -->

<!DOCTYPE html>
<html>
<head>
    <title>Create Book</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <div class="container">
        <a href="{{ route('books.index') }}" class="btn-back">← Back to Books</a>
        
        <h1>Create New Book</h1>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Book Name</label>
                <input type="text" name="book_name" class="form-control" placeholder="Book Name" required>
            </div>

            <div class="form-group">
                <label>Author Name</label>
                <input type="text" name="author" class="form-control" placeholder="Author Name" required>
            </div>

            <div class="form-group">
                <label>Publish Date</label>
                <input type="date" name="date_of_publish" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Book Cover</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>

            <div class="form-group">
                <label>Book PDF</label>
                <input type="file" name="pdf" class="form-control" accept=".pdf" required>
            </div>

            <button type="submit" class="btn">Save Book</button>
        </form>
    </div>
</body>
</html>