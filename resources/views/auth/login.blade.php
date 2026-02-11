@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-5 col-lg-4 mx-auto">
            <div class="text-center mb-3">
                <a class="navbar-brand fs-3" href="/">نظام الطلبات</a>
                <div class="text-muted">الطلبات الداخلية للشركة</div>
            </div>
            <div class="card">
                <div class="card-body p-4">
                    <h4 class="mb-3">تسجيل الدخول</h4>
                    @if ($errors->any())
                        <div class="alert alert-danger">{{ $errors->first() }}</div>
                    @endif
                    <form method="POST" action="{{ url('/login') }}" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required
                                autofocus>
                        </div>
                        <div class="col-12">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-12 form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label">تذكرني</label>
                        </div>
                        <div class="col-12 d-flex justify-content-end">
                            <button class="btn btn-primary">دخول</button>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-muted small mt-3 text-center">حسابات تجريبية: admin@company.test (مدير)، waiter@company.test
                (ويتر)،
                ahmed@company.test (موظف). كلمة المرور: password</p>
        </div>
    </div>
@endsection
