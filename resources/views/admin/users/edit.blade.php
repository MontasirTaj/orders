@extends('layouts.admin')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="mb-3">تعديل مستخدم</h4>
            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-4">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}"
                        required>
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">الدور</label>
                    <select name="role" class="form-select" required>
                        <option value="admin" @selected($user->role === 'admin')>مدير</option>
                        <option value="waiter" @selected($user->role === 'waiter')>نادل</option>
                        <option value="employee" @selected($user->role === 'employee')>موظف</option>
                    </select>
                    @error('role')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">كلمة المرور الجديدة (اختياري)</label>
                    <input type="password" name="password" class="form-control">
                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <a class="btn btn-outline-secondary me-2" href="{{ route('admin.users.index') }}">رجوع</a>
                    <button class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
@endsection
