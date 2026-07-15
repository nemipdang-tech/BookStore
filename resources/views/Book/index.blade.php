<!DOCTYPE html>
<html>
<head>
    <title>Book List</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="top-bar-content">
            <a href="{{ route('books.index') }}" class="logo">
                <span class="logo-icon"></span>
                <span>Book Library</span>
            </a>
            <div class="top-bar-actions">
                <a href="{{ route('books.create') }}" class="btn-primary">+ Add Book</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1>
                    All Books
                    <span class="subtitle">{{ count($books) }} total</span>
                </h1>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <!-- REMOVED: <th>ID</th> -->
                            <th>Book Name</th>
                            <th>Author</th>
                            <th>Publish Date</th>
                            <th>Category</th>
                            <th>Cover</th>
                            <th>PDF</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr>
                                <!-- REMOVED: <td><strong>#{{ $book->id }}</strong></td> -->
                                <td>{{ $book->book_name }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->date_of_publish }}</td>
                                <td>
                                    @php
                                        $categorySlug = strtolower(str_replace(' ', '-', $book->category->category_name ?? 'default'));
                                    @endphp
                                    <span class="badge badge-{{ $categorySlug }}">
                                        {{ $book->category->category_name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>
                                    @if($book->image)
                                        <img src="{{ asset('storage/' . $book->image) }}" 
                                             alt="{{ $book->book_name }}" 
                                             class="book-cover">
                                    @else
                                        <span style="color: #94a3b8; font-size: 12px;">No cover</span>
                                    @endif
                                </td>
                                <td>
                                    @if($book->pdf)
                                        <a href="{{ asset('storage/' . $book->pdf) }}" 
                                           target="_blank" 
                                           class="pdf-link">View PDF</a>
                                    @else
                                        <span style="color: #94a3b8; font-size: 13px;">No PDF</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('books.edit', $book->id) }}" class="btn-edit">Edit</a>
                                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this book?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">  <!-- Changed from 8 to 7 -->
                                    <div class="empty-state">
                                        <span class="empty-icon">📖</span>
                                        <h3>No books found</h3>
                                        <p>Get started by adding your first book to the library.</p>
                                        <a href="{{ route('books.create') }}" class="btn-primary">+ Add your first book</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>