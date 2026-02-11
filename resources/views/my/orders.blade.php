@extends('layouts.app')
@section('content')
    <style>
        .summary-card {
            border: 1px solid rgba(13, 110, 253, .15);
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(13, 110, 253, .08);
        }

        .summary-card .label {
            font-weight: 600;
            color: #6c757d;
        }

        .summary-card .value {
            font-weight: 700;
        }

        .summary-large {
            background: linear-gradient(135deg, #0d6efd, #5aa2ff);
            color: #fff;
        }

        .summary-large .label {
            color: rgba(255, 255, 255, .85);
        }

        .summary-large .value {
            font-size: 2.25rem;
        }

        .summary-small {
            background: #f8fafc;
        }
    </style>

    <!-- Top summary cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card summary-card summary-large h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="label mb-1">إجمالي الطلبات</div>
                        <div class="value">{{ $summary['total'] }}</div>
                    </div>
                    <div class="opacity-75">📦</div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card summary-card summary-large h-100" style="background: linear-gradient(135deg,#198754,#6ad39b);">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="label mb-1">هذا الشهر</div>
                        <div class="value">{{ $summary['monthly'] }}</div>
                    </div>
                    <div class="opacity-75">📅</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card summary-card summary-small h-100">
                <div class="card-body text-center">
                    <div class="label">قيد الانتظار</div>
                    <div class="value h4 mb-0">{{ $summary['pending'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card summary-card summary-small h-100">
                <div class="card-body text-center">
                    <div class="label">قيد التحضير</div>
                    <div class="value h4 mb-0">{{ $summary['preparing'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card summary-card summary-small h-100">
                <div class="card-body text-center">
                    <div class="label">جاهز</div>
                    <div class="value h4 mb-0">{{ $summary['ready'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-md-3">
            <div class="card summary-card summary-small h-100">
                <div class="card-body text-center">
                    <div class="label">تم التسليم</div>
                    <div class="value h4 mb-0">{{ $summary['delivered'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders table -->
    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">طلباتي السابقة</h5>
            <table id="myOrdersTable" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>المشروب</th>
                        <th>الكمية</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>تاريخ التسليم</th>
                        <th>ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        @php($statusMap = ['pending' => 'قيد الانتظار', 'preparing' => 'قيد التحضير', 'ready' => 'جاهز', 'delivered' => 'تم التسليم'])
                        @php($statusLabel = $statusMap[$order->status] ?? $order->status)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>
                                <div style="white-space: pre-line;">{{ $order->item }}</div>
                            </td>
                            <td>{{ $order->quantity ?? 1 }}</td>
                            <td>{{ $statusLabel }}</td>
                            <td>
                                <div>{{ $order->created_at->setTimezone(config('app.timezone'))->format('Y-m-d') }}</div>
                                <div class="text-muted">
                                    {{ $order->created_at->setTimezone(config('app.timezone'))->format('H:i') }}</div>
                            </td>
                            <td>
                                @if ($order->delivered_at)
                                    <div>{{ $order->delivered_at->setTimezone(config('app.timezone'))->format('Y-m-d') }}
                                    </div>
                                    <div class="text-muted">
                                        {{ $order->delivered_at->setTimezone(config('app.timezone'))->format('H:i') }}
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $order->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function() {
            $('#myOrdersTable').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'
                },
                order: [
                    [0, 'desc']
                ],
                pageLength: 10,
                responsive: true
            });
        });
    </script>
@endsection
