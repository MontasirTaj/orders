@extends('layouts.admin')
@section('content')
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">عدد الطلبات هذا الشهر</h6>
                    <div class="display-6">{{ $monthlyCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">الأصناف الأكثر طلبًا</h6>
                    <ul class="list-group list-group-flush">
                        @forelse($ordersByItem as $row)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $row->item }}</span>
                                <span class="badge bg-primary">{{ $row->total }}</span>
                            </li>
                        @empty
                            <li class="list-group-item">لا يوجد بيانات</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-muted">عدد الطلبات لكل موظف (هذا الشهر)</h6>
                    <ul class="list-group list-group-flush">
                        @forelse($ordersByEmployee as $row)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $row->employee->name ?? '#' . $row->user_id }}</span>
                                <span class="badge bg-primary">{{ $row->total }}</span>
                            </li>
                        @empty
                            <li class="list-group-item">لا يوجد بيانات</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
