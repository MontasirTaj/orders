@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-6 col-lg-5 mx-auto">
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-3">حسابي</h4>
                    @if (session('error'))
                        <div class="alert alert-warning">{{ session('error') }}</div>
                    @endif
                    @if ($user->must_change_password ?? false)
                        <div class="alert alert-danger">الرجاء تغيير كلمة المرور الافتراضية قبل متابعة الاستخدام.</div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <div class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">الاسم</label>
                                <input type="text" class="form-control" value="{{ $user->name }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <h6 class="mb-3">الصورة الشخصية</h6>
                    <form method="POST" action="{{ route('account.photo') }}" enctype="multipart/form-data"
                        class="row g-3 mb-4">
                        @csrf
                        <div class="col-12 d-flex align-items-center gap-3">
                            @php($avatar = $user->avatar_url)
                            @if ($avatar)
                                <img src="{{ $avatar }}" alt="Avatar"
                                    style="width:54px;height:54px;border-radius:50%;object-fit:cover;">
                            @else
                                <div style="width:54px;height:54px;border-radius:50%;background:#e9edf3;"></div>
                            @endif
                            <input type="file" name="photo" accept="image/*" class="form-control" required>
                        </div>
                        @error('photo')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                        <div class="col-12 d-flex justify-content-end">
                            <button class="btn btn-primary">تحديث الصورة</button>
                        </div>
                    </form>
                    <h6 class="mb-3">تغيير كلمة المرور</h6>
                    <form method="POST" action="{{ route('account.password') }}" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label">كلمة المرور الحالية</label>
                            <input type="password" name="current_password" class="form-control" required>
                            @error('current_password')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">كلمة المرور الجديدة</label>
                            <input type="password" name="password" class="form-control" required>
                            @error('password')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">تأكيد كلمة المرور الجديدة</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button class="btn btn-primary">تحديث كلمة المرور</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
