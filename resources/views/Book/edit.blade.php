<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            margin-bottom: 25px;
            color: #333;
        }
        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn-back:hover {
            background: #0056b3;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }
        .form-control:focus {
            border-color: #007bff;
            outline: none;
        }
        .btn {
            padding: 12px 25px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        .btn:hover {
            background: #1e7e34;
        }
        .current-image {
            width: 80px;
            height: 110px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('books.index') }}" class="btn-back">← Back to Books</a>
        
        <h1>Edit Book</h1>

        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Book Name</label>
                <input type="text" name="book_name" class="form-control" value="{{ $book->book_name }}" required>
            </div>

            <div class="form-group">
                <label>Author Name</label>
                <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
            </div>

            <div class="form-group">
                <label>Publish Date</label>
                <input type="date" name="date_of_publish" class="form-control" value="{{ $book->date_of_publish }}" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Current Cover</label><br>
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" class="current-image">
                @else
                    <span style="color: #888;">No cover uploaded</span>
                @endif
                <br><br>
                <label>Change Cover (optional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label>Current PDF</label><br>
                @if($book->pdf)
                    <a href="{{ asset('storage/' . $book->pdf) }}" target="_blank" style="color: #007bff;">View current PDF</a>
                @else
                    <span style="color: #888;">No PDF uploaded</span>
                @endif
                <br><br>
                <label>Change PDF (optional)</label>
                <input type="file" name="pdf" class="form-control" accept=".pdf">
            </div>

            <button type="submit" class="btn">Update Book</button>
        </form>
    </div>
</body>
</html>