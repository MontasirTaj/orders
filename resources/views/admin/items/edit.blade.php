@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="mb-3">تعديل صنف</h4>
            <form method="POST" action="{{ route('admin.items.update', $item) }}" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <label class="form-label">اسم الصنف</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 form-check mt-4">
                    <input type="checkbox" name="active" id="active" class="form-check-input"
                        {{ $item->active ? 'checked' : '' }}>
                    <label for="active" class="form-check-label">نشط</label>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <a class="btn btn-outline-secondary me-2" href="{{ route('admin.items.index') }}">رجوع</a>
                    <button class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
@endsection
