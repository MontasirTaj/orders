@extends('layouts.app')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body text-center py-5">
                    <h3 class="mb-3">لا تملك صلاحية الوصول لهذه الصفحة</h3>
                    <p class="text-muted mb-4">الرجاء استخدام الصفحة المناسبة حسب دورك.</p>
                    @php($role = auth()->user()->role ?? null)
                    @php($homeRoute = $role === 'admin' ? route('dashboard.index') : ($role === 'waiter' ? route('kitchen.index') : route('employee.index')))
                    <a href="{{ $homeRoute }}" class="btn btn-primary">
                        الذهاب إلى الصفحة الرئيسية
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
