@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="mb-3">إضافة صنف</h4>
            <form method="POST" action="{{ route('admin.items.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">اسم الصنف</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 form-check mt-4">
                    <input type="checkbox" name="active" id="active" class="form-check-input" checked>
                    <label for="active" class="form-check-label">نشط</label>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <a class="btn btn-outline-secondary me-2" href="{{ route('admin.items.index') }}">رجوع</a>
                    <button class="btn btn-primary">إنشاء</button>
                </div>
            </form>
        </div>
    </div>
@endsection
