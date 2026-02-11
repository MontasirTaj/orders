@extends('layouts.admin')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">إدارة الأصناف</h4>
    </div>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="mb-3">إضافة صنف جديد</h5>
            <form method="POST" action="{{ route('admin.items.store') }}" class="row g-3" enctype="multipart/form-data">
                @csrf
                <div class="col-md-6">
                    <label class="form-label">اسم الصنف (العربية)</label>
                    <input type="text" name="name_ar" class="form-control" value="{{ old('name_ar') }}" required>
                    @error('name_ar')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">اسم الصنف (English)</label>
                    <input type="text" name="name_en" class="form-control" value="{{ old('name_en') }}" required>
                    @error('name_en')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">الصورة (إلزامية)</label>
                    <input type="file" name="image" class="form-control" accept="image/*" required>
                    @error('image')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 form-check mt-4">
                    <input type="hidden" name="active" value="0">
                    <input type="checkbox" name="active" id="active" class="form-check-input" value="1" checked>
                    <label for="active" class="form-check-label">نشط</label>
                    @error('active')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 d-flex justify-content-end">
                    <button class="btn btn-primary">إضافة</button>
                </div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h5 class="mb-3">قائمة الأصناف</h5>
            <table id="itemsTable" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم (عربي)</th>
                        <th>Name (English)</th>
                        <th>الصورة</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name_ar ?? $item->name }}</td>
                            <td>{{ $item->name_en }}</td>
                            <td>
                                @if ($item->image_path)
                                    <img src="{{ asset($item->image_path) }}" alt="{{ $item->name }}"
                                        style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                                @endif
                            </td>
                            <td>
                                <span
                                    class="badge {{ $item->active ? 'bg-success' : 'bg-secondary' }}">{{ $item->active ? 'نشط' : 'غير نشط' }}</span>
                            </td>
                            <td class="d-flex gap-2">
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editItemModal-{{ $item->id }}">تعديل</button>
                                <form method="POST" action="{{ route('admin.items.destroy', $item) }}"
                                    onsubmit="return confirm('تأكيد الحذف؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm">حذف</button>
                                </form>
                            </td>
                        </tr>
                        <!-- Edit Modal -->
                        <div class="modal fade" id="editItemModal-{{ $item->id }}" tabindex="-1"
                            aria-labelledby="editItemModalLabel-{{ $item->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editItemModalLabel-{{ $item->id }}">تعديل صنف</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form method="POST" action="{{ route('admin.items.update', $item) }}" class=""
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">اسم الصنف (العربية)</label>
                                                <input type="text" name="name_ar" class="form-control"
                                                    value="{{ $item->name_ar ?? $item->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">اسم الصنف (English)</label>
                                                <input type="text" name="name_en" class="form-control"
                                                    value="{{ $item->name_en }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">الصورة (اختياري لتحديثها)</label>
                                                <input type="file" name="image" class="form-control" accept="image/*">
                                                @if ($item->image_path)
                                                    <div class="mt-2">
                                                        <img src="{{ asset($item->image_path) }}"
                                                            alt="{{ $item->name }}"
                                                            style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="form-check">
                                                <input type="hidden" name="active" value="0">
                                                <input type="checkbox" name="active" id="active-{{ $item->id }}"
                                                    class="form-check-input" value="1"
                                                    {{ $item->active ? 'checked' : '' }}>
                                                <label for="active-{{ $item->id }}"
                                                    class="form-check-label">نشط</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary"
                                                data-bs-dismiss="modal">إلغاء</button>
                                            <button class="btn btn-primary">حفظ</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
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
            $('#itemsTable').DataTable({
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
                            columns: ':visible:not(:last-child)'
                        }
                    },
                    {
                        extend: 'csv',
                        text: 'CSV',
                        exportOptions: {
                            columns: ':visible:not(:last-child)'
                        }
                    },
                    {
                        extend: 'excel',
                        text: 'Excel',
                        exportOptions: {
                            columns: ':visible:not(:last-child)'
                        }
                    },
                    {
                        extend: 'pdf',
                        text: 'PDF',
                        exportOptions: {
                            columns: ':visible:not(:last-child)'
                        }
                    },
                    {
                        extend: 'print',
                        text: 'طباعة',
                        exportOptions: {
                            columns: ':visible:not(:last-child)'
                        }
                    }
                ]
            });
        });
    </script>
@endsection
