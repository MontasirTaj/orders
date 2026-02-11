@extends('layouts.app')
@section('content')
    @php($statusMap = ['pending' => 'طلبات جديدة', 'preparing' => 'تحت التحضير', 'ready' => 'جاهزة', 'delivered' => 'تم تسليمها'])
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ $statusMap[$status] ?? $status }} (اليوم)</h4>
        <a href="{{ route('kitchen.index') }}" class="btn btn-outline-primary">عودة إلى شاشة الويتر</a>
    </div>
    <div class="card">
        <div class="card-body">
            <table id="statusTable" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الموظف</th>
                        <th>المشروب</th>
                        <th>الكمية</th>

                        <th>ملاحظات</th>
                        @if ($status === 'delivered')
                            <th>وقت التسليم</th>
                        @else
                            <th>وقت الإنشاء</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php($highlight = request('highlight'))
                    @foreach ($orders as $order)
                        <tr id="order-row-{{ $order->id }}" @class([
                            'table-danger' => (string) $highlight === (string) $order->id,
                        ])>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->employee->name ?? '#' . $order->user_id }}</td>
                            <td>
                                <div style="white-space: pre-line;">{{ $order->item }}</div>
                            </td>
                            <td>{{ $order->quantity ?? 1 }}</td>
                            <td>{{ $order->notes }}</td>
                            <td>
                                @if ($status === 'delivered')
                                    <div>{{ optional($order->delivered_at)->setTimezone('Asia/Riyadh')->format('Y-m-d') }}
                                    </div>
                                    <div class="text-muted small">
                                        {{ optional($order->delivered_at)->setTimezone('Asia/Riyadh')->format('H:i') }}
                                    </div>
                                @else
                                    <div>{{ $order->created_at->setTimezone('Asia/Riyadh')->format('Y-m-d') }}</div>
                                    <div class="text-muted small">
                                        {{ $order->created_at->setTimezone('Asia/Riyadh')->format('H:i') }}</div>
                                @endif
                            </td>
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
            const table = $('#statusTable').DataTable({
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
                        text: 'نسخ',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'csv',
                        text: 'CSV',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },
                    {
                        extend: 'print',
                        text: 'طباعة',
                        exportOptions: {
                            columns: ':visible'
                        }
                    }
                ]
            });

            // Scroll to highlighted row if present
            const highlight = new URLSearchParams(window.location.search).get('highlight');
            if (highlight) {
                const row = document.getElementById(`order-row-${highlight}`);
                if (row) {
                    row.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            }
        });
    </script>
@endsection
