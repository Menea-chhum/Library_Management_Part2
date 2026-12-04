@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">

        <!-- Page heading -->
        <div class="mb-3">
            <h3 class="page-title mb-1">
                <i class="bi bi-pencil-square me-2"></i>Edit Book
            </h3>
            <p class="text-muted small mb-0">
                Update the book information below.
            </p>
        </div>

        <!-- Form card -->
        <div class="card">

            <div class="card-header">
                <i class="bi bi-book me-2 text-warning"></i>
                Book Information
            </div>

            <div class="card-body p-4">

                <form action="{{ route('books.update', $book->book_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <!-- ISBN -->
                        <div class="col-md-6">
                            <label for="isbn" class="form-label fw-semibold">
                                ISBN <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control @error('ISBN') is-invalid @enderror"
                                   id="isbn"
                                   name="ISBN"
                                   value="{{ old('ISBN', $book->ISBN) }}"
                                   required>

                            @error('ISBN')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">
                                Category <span class="text-danger">*</span>
                            </label>

                            <select class="form-select @error('Category') is-invalid @enderror"
                                    id="category"
                                    name="Category"
                                    required>

                                <option value="">Select Category</option>

                                @foreach (['Fiction', 'Non-Fiction', 'Science', 'History', 'Technology', 'Business', 'Literature'] as $category)
                                    <option value="{{ $category }}"
                                        {{ old('Category', $book->Category) == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach

                            </select>

                            @error('Category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Title -->
                        <div class="col-12">
                            <label for="title" class="form-label fw-semibold">
                                Book Title <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control @error('Title') is-invalid @enderror"
                                   id="title"
                                   name="Title"
                                   value="{{ old('Title', $book->Title) }}"
                                   required>

                            @error('Title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Author -->
                        <div class="col-md-6">
                            <label for="author" class="form-label fw-semibold">
                                Author <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control @error('Author') is-invalid @enderror"
                                   id="author"
                                   name="Author"
                                   value="{{ old('Author', $book->Author) }}"
                                   required>

                            @error('Author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Year -->
                        <div class="col-md-6">
                            <label for="year" class="form-label fw-semibold">
                                Publication Year <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   class="form-control @error('year') is-invalid @enderror"
                                   id="year"
                                   name="year"
                                   value="{{ old('year', $book->year) }}"
                                   min="1000"
                                   max="9999"
                                   required>

                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Copies -->
                        <div class="col-md-6">
                            <label for="copies" class="form-label fw-semibold">
                                Number of Copies <span class="text-danger">*</span>
                            </label>

                            <input type="number"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   id="copies"
                                   name="quantity"
                                   value="{{ old('quantity', $book->quantity) }}"
                                   min="0"
                                   required>

                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Shelf -->
                        <div class="col-md-6">
                            <label for="shelf" class="form-label fw-semibold">
                                Shelf Location <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   class="form-control @error('shelf') is-invalid @enderror"
                                   id="shelf"
                                   name="shelf"
                                   value="{{ old('shelf', $book->shelf) }}"
                                   required>

                            @error('shelf')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr class="my-4">

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('books.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-1"></i>
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-lg me-1"></i>
                            Update Book
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
