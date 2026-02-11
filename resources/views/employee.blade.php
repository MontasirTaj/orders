@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">طلب مشروب</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('orders.store') }}" class="row g-3" id="orderForm">
                        @csrf
                        <div class="col-12">
                            <div class="row">
                                <div class="col-lg-9">
                                    <div class="row g-3" id="menuGrid">
                                        @foreach ($items as $item)
                                            @php($url = $item['image_path'] ? asset('public/' . $item['image_path']) : null)
                                            <div class="col-6 col-md-4 col-lg-3">
                                                <div class="card h-100 item-card" data-label="{{ $item['label'] }}"
                                                    data-url="{{ $url }}">
                                                    <div
                                                        class="card-body d-flex flex-column align-items-center text-center">
                                                        <div class="mb-2"
                                                            style="width:120px;height:120px;border-radius:12px;overflow:hidden;background:#f8f9fa">
                                                            @if ($url)
                                                                <img src="{{ $url }}" alt="{{ $item['label'] }}"
                                                                    style="width:100%;height:100%;object-fit:cover;" />
                                                            @else
                                                                <div
                                                                    class="d-flex align-items-center justify-content-center w-100 h-100 text-muted">
                                                                    لا صورة</div>
                                                            @endif
                                                        </div>
                                                        <div class="fw-bold" style="font-size:1rem;">{{ $item['label'] }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="fw-bold mb-2">الأصناف المختارة</div>
                                            <div id="selectedList" class="vstack gap-2"></div>
                                            <div class="mt-2 small text-muted" id="selectedCount">لم يتم اختيار أي صنف</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @error('items')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            @error('items.*')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            @error('items.*.qty')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            @error('items.*.notes')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end">
                            <button class="btn btn-primary" id="submitBtn" disabled>
                                إرسال الطلب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <style>
        .item-card.selected {
            border: 2px solid #0d6efd;
            box-shadow: 0 0 .25rem rgba(13, 110, 253, .25);
        }
    </style>
    <script>
        (function() {
            const form = document.getElementById('orderForm');
            const cards = document.querySelectorAll('.item-card');
            const selected = new Set();
            const state = new Map(); // label -> { qty: number, notes: string }
            const selectedCount = document.getElementById('selectedCount');
            const submitBtn = document.getElementById('submitBtn');
            const selectedList = document.getElementById('selectedList');

            function updateUI() {
                const count = selected.size;
                selectedCount.textContent = count ? `تم اختيار ${count} صنف` : 'لم يتم اختيار أي صنف';
                submitBtn.disabled = count === 0;
                // Build side list
                selectedList.innerHTML = '';
                const labels = Array.from(selected);
                labels.forEach((label, idx) => {
                    const card = [...cards].find(c => c.dataset.label === label);
                    const url = card?.dataset.url || '';
                    const s = state.get(label) || {
                        qty: 1,
                        notes: ''
                    };
                    const row = document.createElement('div');
                    row.className = 'd-flex align-items-start gap-2 p-2 border rounded';
                    row.innerHTML = `
                        ${url ? `<img src="${url}" style="width:32px;height:32px;object-fit:cover;border-radius:6px;">` : ''}
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small fw-bold">${label}</span>
                                <div class="input-group input-group-sm" style="width:130px;">
                                    <button type="button" class="btn btn-outline-secondary" data-action="dec">-</button>
                                    <input type="number" class="form-control text-center" name="items[${idx}][qty]" value="${s.qty}" min="1" max="99" data-label="${label}">
                                    <button type="button" class="btn btn-outline-secondary" data-action="inc">+</button>
                                </div>
                            </div>
                            <input type="hidden" name="items[${idx}][label]" value="${label}">
                            <textarea class="form-control form-control-sm mt-2" name="items[${idx}][notes]" rows="2" placeholder="تفاصيل لهذا الصنف (اختياري)" data-label="${label}">${s.notes || ''}</textarea>
                        </div>`;
                    selectedList.appendChild(row);
                });
            }
            // Quantity +/- handlers via event delegation
            selectedList.addEventListener('click', (e) => {
                const btn = e.target.closest('button[data-action]');
                if (!btn) return;
                const input = btn.parentElement.querySelector('input[type="number"]');
                if (!input) return;
                const action = btn.dataset.action;
                const current = parseInt(input.value || '1', 10);
                if (action === 'inc') {
                    input.value = Math.min(current + 1, parseInt(input.max || '99', 10));
                } else if (action === 'dec') {
                    input.value = Math.max(current - 1, parseInt(input.min || '1', 10));
                }
                const label = input.dataset.label;
                if (label && state.has(label)) {
                    const s = state.get(label);
                    s.qty = parseInt(input.value || '1', 10) || 1;
                    state.set(label, s);
                }
            });

            // Persist manual edits for qty and notes
            selectedList.addEventListener('input', (e) => {
                const qtyInput = e.target.closest('input[type="number"][name*="[qty]"]');
                const notesArea = e.target.closest('textarea[name*="[notes]"]');
                if (qtyInput) {
                    const label = qtyInput.dataset.label;
                    if (label && state.has(label)) {
                        const s = state.get(label);
                        s.qty = Math.max(1, Math.min(99, parseInt(qtyInput.value || '1', 10) || 1));
                        state.set(label, s);
                    }
                } else if (notesArea) {
                    const label = notesArea.dataset.label;
                    if (label && state.has(label)) {
                        const s = state.get(label);
                        s.notes = notesArea.value || '';
                        state.set(label, s);
                    }
                }
            });

            cards.forEach(card => {
                card.addEventListener('click', () => {
                    const label = card.dataset.label;
                    if (selected.has(label)) {
                        selected.delete(label);
                        card.classList.remove('selected');
                    } else {
                        selected.add(label);
                        card.classList.add('selected');
                        if (!state.has(label)) {
                            state.set(label, {
                                qty: 1,
                                notes: ''
                            });
                        }
                    }
                    updateUI();
                });
            });

            updateUI();
        })();
    </script>
@endsection
