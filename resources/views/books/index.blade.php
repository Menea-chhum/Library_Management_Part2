@extends('layouts.app')

@section('content')

<!-- Page heading -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="page-title mb-0">
        Books
        <span class="badge count-badge">{{ $books->total() }}</span>
    </h3>

    <a href="{{ route('books.create') }}" class="btn btn-warning btn-sm">
        <i class="bi bi-plus-lg"></i> New Book
    </a>
</div>

<!-- Search and filter -->
<form action="{{ route('books.index') }}" method="GET" class="card card-body mb-3">
    <div class="row g-2">

        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       name="q"
                       class="form-control"
                       placeholder="Search by title or author"
                       value="{{ request('q') }}">
            </div>
        </div>

        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">All categories</option>

                @foreach ($categories as $category)
                    <option value="{{ $category }}"
                        {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-warning flex-fill">
                <i class="bi bi-funnel"></i> Filter
            </button>

            <a href="{{ route('books.index') }}"
               class="btn btn-outline-secondary flex-fill">
                Reset
            </a>
        </div>

    </div>
</form>

<!-- Books table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Title / Author</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Copies</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td class="text-muted small">
                            {{ $book->ISBN }}
                        </td>

                        <td>
                            <strong>{{ $book->Title }}</strong>
                            <div class="text-muted small">
                                {{ $book->Author }}
                            </div>
                        </td>

                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $book->Category }}
                            </span>
                        </td>

                        <td>{{ $book->year }}</td>

                        <td>
                            @if ($book->quantity > 0)
                                <span class="badge bg-warning text-dark">
                                    {{ $book->quantity }} copies
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    No copies
                                </span>
                            @endif
                        </td>

                        <td class="text-center text-nowrap">

                            <!-- View -->
                            <a href="{{ route('books.show', $book->book_id) }}"
                               class="btn btn-outline-secondary btn-sm"
                               title="View">
                                <i class="bi bi-eye"></i>
                            </a>

                            <!-- Edit -->
                            <a href="{{ route('books.edit', $book->book_id) }}"
                               class="btn btn-outline-warning btn-sm"
                               title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <!-- Delete -->
                            <button type="button"
                                    class="btn btn-outline-danger btn-sm"
                                    title="Delete"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteBookModal"
                                    data-book-id="{{ $book->book_id }}"
                                    data-book-title="{{ $book->Title }}">
                                <i class="bi bi-trash"></i>
                            </button>

                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-book fs-3 d-block mb-2"></i>
                            No books found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
   
<div class="my-3 mx-2">
    {{ $books->withQueryString()->links('pagination::bootstrap-5') }}
</div>



</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteBookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle text-danger me-2"></i>
                    Delete Book
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                Delete <strong id="deleteBookTitle"></strong>?

                <p class="text-muted small mb-0 mt-2">
                    Its borrowing records will also be deleted.
                    This action cannot be undone.
                </p>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <form id="deleteBookForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Delete modal script -->
<script>
    const deleteBookModal = document.getElementById('deleteBookModal');

    deleteBookModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const bookId = button.getAttribute('data-book-id');
        const bookTitle = button.getAttribute('data-book-title');

        document.getElementById('deleteBookTitle').textContent = bookTitle;

        document.getElementById('deleteBookForm').action =
            `/books/${bookId}`;
    });
</script>

@endsection
