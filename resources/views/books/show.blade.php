@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">

        <!-- Page heading -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h3 class="page-title mb-1">
                    <i class="bi bi-book me-2"></i>Book Details
                </h3>

                <p class="text-muted small mb-0">
                    View complete book information.
                </p>
            </div>

            <a href="{{ route('books.index') }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Books
            </a>

        </div>

        <!-- Details card -->
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-info-circle me-2 text-warning"></i>
                    Book Information
                </span>

                <span class="badge bg-secondary">
                    ID: {{ $book->book_id }}
                </span>
            </div>

            <div class="card-body p-4">

                <!-- Book title -->
                <div class="mb-4">
                    <h4 class="fw-bold mb-1">
                        {{ $book->Title }}
                    </h4>

                    <p class="text-muted mb-0">
                        By {{ $book->Author }}
                    </p>
                </div>

                <hr>

                <!-- Book information -->
                <div class="row g-4">

                    <div class="col-md-6">
                        <small class="text-muted d-block mb-1">ISBN</small>
                        <strong>{{ $book->ISBN }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block mb-1">Category</small>
                        <span class="badge bg-light text-dark border">
                            {{ $book->Category }}
                        </span>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block mb-1">Publication Year</small>
                        <strong>{{ $book->year }}</strong>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block mb-1">Available Copies</small>

                        @if ($book->quantity > 0)
                            <span class="badge bg-warning text-dark">
                                {{ $book->quantity }} copies
                            </span>
                        @else
                            <span class="badge bg-danger">
                                No copies
                            </span>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted d-block mb-1">Shelf Location</small>
                        <strong>
                            <i class="bi bi-geo-alt me-1 text-warning"></i>
                            {{ $book->shelf }}
                        </strong>
                    </div>

                </div>

                <hr class="my-4">

                <!-- Actions -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('books.index') }}"
                       class="btn btn-outline-secondary">
                        Back
                    </a>

                    <a href="{{ route('books.edit', $book->book_id) }}"
                       class="btn btn-warning">
                        <i class="bi bi-pencil me-1"></i>
                        Edit Book
                    </a>

                </div>

            </div>
        </div>

    </div>
</div>

@endsection
