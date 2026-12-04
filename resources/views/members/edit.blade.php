@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">

        <div class="card shadow-sm border-0">

            <div class="card-header bg-white py-3">
                <h4 class="mb-1">Edit Member</h4>
                <small class="text-muted">Update Member Information</small>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('members.update', $member->member_id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Full Name --}}
                    <div class="mb-3">
                        <label for="fullname" class="form-label">
                            Full Name <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('fullname') is-invalid @enderror"
                            id="fullname"
                            name="fullname"
                            value="{{ old('fullname', $member->fullname) }}"
                            placeholder="Enter member's full name"
                            required
                        >

                        @error('fullname')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Phone Number --}}
                    <div class="mb-3">
                        <label for="phone_number" class="form-label">
                            Phone Number <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control @error('phone_number') is-invalid @enderror"
                            id="phone_number"
                            name="phone_number"
                            value="{{ old('phone_number', $member->phone_number) }}"
                            placeholder="Enter phone number"
                            required
                        >

                        @error('phone_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Address --}}
                    <div class="mb-4">
                        <label for="address" class="form-label">
                            Address
                        </label>

                        <textarea
                            class="form-control @error('address') is-invalid @enderror"
                            id="address"
                            name="address"
                            rows="3"
                            placeholder="Enter member's address"
                        >{{ old('address', $member->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Buttons --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('members.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-pencil-square"></i>
                            Update Member
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection
