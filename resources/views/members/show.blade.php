@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white py-3">
                <h4 class="mb-1">Member Details</h4>
                <small class="text-muted">View Member Information</small>
            </div>

            <div class="card-body p-4">

                <table class="table table-striped table-bordered mb-4">
                    <tbody>
                        <tr>
                            <th style="width: 35%;">Member ID</th>
                            <td>{{ $member->member_id }}</td>
                        </tr>

                        <tr>
                            <th>Full Name</th>
                            <td>{{ $member->fullname }}</td>
                        </tr>

                        <tr>
                            <th>Phone Number</th>
                            <td>{{ $member->phone_number }}</td>
                        </tr>

                        <tr>
                            <th>Address</th>
                            <td>{{ $member->address ?? 'N/A' }}</td>
                        </tr>

                        <tr>
                            <th>Registered Date</th>
                            <td>{{ $member->created_at?->format('d M Y') ?? 'N/A' }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('members.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i>
                        Back to List
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
