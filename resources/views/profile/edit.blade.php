@extends('store.layouts.app')

@section('title', 'الملف الشخصي - '.config('app.name'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold mb-0">الملف الشخصي</h3>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary rounded-pill">رجوع</a>
            </div>

            <div class="d-grid gap-3">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 border border-danger-subtle">
                    <div class="card-body p-4">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
