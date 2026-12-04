@extends('layouts.app')

@section('content')

<!-- Page heading -->
<div class="d-flex justify-content-between align-items-center mb-3">

    <h3 class="page-title mb-0">
        Members
        <span class="badge count-badge">{{ $members->total() }}</span>
    </h3>

    <a href="{{ route('members.create') }}" class="btn btn-warning btn-sm">
        <i class="bi bi-plus-lg"></i> New Member
    </a>

</div>

<!-- Search -->
<form action="{{ route('members.index') }}" method="GET" class="card card-body mb-3">

    <div class="row g-2">

        <div class="col-md-8">
            <div class="input-group">

                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       name="q"
                       class="form-control"
                       placeholder="Search by member name or phone number"
                       value="{{ request('q') }}">

            </div>
        </div>

        <div class="col-md-4 d-flex gap-2">

            <button type="submit" class="btn btn-warning flex-fill">
                <i class="bi bi-search"></i> Search
            </button>

            <a href="{{ route('members.index') }}"
               class="btn btn-outline-secondary flex-fill">
                Reset
            </a>

        </div>

    </div>

</form>

<!-- Members table -->
<div class="card">

    <div class="table-responsive">

        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>Member ID</th>
                    <th>Full Name</th>
                    <th>Phone Number</th>
                    <th>Address</th>
                    <th>Joined</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($members as $member)

                    <tr>

                        <td class="text-muted">
                            {{ $member->member_id }}
                        </td>

                        <td>
                            <div class="fw-semibold">
                                {{ $member->fullname }}
                            </div>
                        </td>

                        <td>
                            <i class="bi bi-telephone text-muted me-1"></i>
                            {{ $member->phone_number }}
                        </td>

                        <td>
                            {{ $member->address }}
                        </td>
                        <td>
                           {{ $member->created_at?->format('d M Y') ?? 'N/A' }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            <i class="bi bi-people fs-3 d-block mb-2"></i>
                            No members found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="my-3 mx-2">
    {{ $members->withQueryString()->links('pagination::bootstrap-5') }}
</div>

</div>

@endsection
