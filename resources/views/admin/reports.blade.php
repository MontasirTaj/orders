@extends('layouts.admin')
@section('content')
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="mb-3">التقارير التفصيلية</h5>
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">من تاريخ</label>
                    <input type="date" name="start" value="{{ request('start') }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date" name="end" value="{{ request('end') }}" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="">الكل</option>
                        @foreach ($statuses as $k => $v)
                            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">الموظف</label>
                    <select name="user_id" class="form-select">
                        <option value="">الكل</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">الصنف</label>
                    <select name="item" class="form-select">
                        <option value="">الكل</option>
                        @foreach ($items as $it)
                            <option value="{{ $it->name }}" @selected(request('item') === $it->name)>{{ $it->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary">تطبيق الفلاتر</button>
                </div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <table id="adminReports" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الموظف</th>
                        <th>المشروب</th>
                        <th>الكمية</th>

                        <th>الحالة</th>
                        <th>المحضر</th>
                        <th>أنشئ في</th>
                        <th>سُلّم في</th>
                        <th>ملاحظات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        @php($statusMap = ['pending' => 'قيد الانتظار', 'preparing' => 'قيد التحضير', 'ready' => 'جاهز', 'delivered' => 'تم التسليم'])
                        @php($statusLabel = $statusMap[$order->status] ?? $order->status)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->employee->name ?? '-' }}</td>
                            <td>
                                <div style="white-space: pre-line;">{{ $order->item }}</div>
                            </td>
                            <td>{{ $order->quantity ?? 1 }}</td>
                            <td>{{ $statusLabel }}</td>
                            <td>{{ $order->preparer->name ?? '-' }}</td>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script>
        $(function() {
            $('#adminReports').DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/ar.json'
                },
                order: [
                    [0, 'desc']
                ],
                pageLength: 25,
                responsive: true,
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'copy',
                        text: 'نسخ'
                    },
                    {
                        extend: 'csv',
                        text: 'CSV'
                    },
                    {
                        extend: 'excel',
                        text: 'Excel'
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF'
                    },
                    {
                        extend: 'print',
                        text: 'طباعة'
                    }
                ]
            });
        });
    </script>
@endsection
