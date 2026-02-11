@extends('layouts.app')
@section('content')
    <div class="d-flex align-items-center mb-3">
        <h4 class="mb-0">{{ __('messages.current_orders') }}</h4>
        <span class="ms-3 text-muted">{{ __('messages.auto_refresh') }}</span>

    </div>

    <style>
        .status-card {
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .08);
            color: #fff
        }

        .status-card .text-muted {
            color: rgba(255, 255, 255, .85) !important
        }

        .status-card .h4 {
            color: #fff
        }

        .status-pending {
            background: linear-gradient(135deg, #6ea8fe, #3d8bfd)
        }

        .status-preparing {
            background: linear-gradient(135deg, #ffd566, #ffb02e)
        }

        .status-ready {
            background: linear-gradient(135deg, #71dd8a, #38c172)
        }

        .status-delivered {
            background: linear-gradient(135deg, #adb5bd, #6c757d)
        }
    </style>

    <div class="row g-3 mb-3" id="statsRow">
        <div class="col-md-3">
            <a href="{{ route('waiter.status', ['status' => 'pending']) }}" class="text-decoration-none text-dark">
                <div class="card border-0 status-card status-pending">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('messages.new_requests') }}</div>
                        <div class="h4 mb-0" id="countPending">{{ $counts['pending'] ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('waiter.status', ['status' => 'preparing']) }}" class="text-decoration-none text-dark">
                <div class="card border-0 status-card status-preparing">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('messages.under_preparing') }}</div>
                        <div class="h4 mb-0" id="countPreparing">{{ $counts['preparing'] ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('waiter.status', ['status' => 'ready']) }}" class="text-decoration-none text-dark">
                <div class="card border-0 status-card status-ready">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('messages.ready_label') }}</div>
                        <div class="h4 mb-0" id="countReady">{{ $counts['ready'] ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('waiter.status', ['status' => 'delivered']) }}" class="text-decoration-none text-dark">
                <div class="card border-0 status-card status-delivered">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('messages.delivered_label') }}</div>
                        <div class="h4 mb-0" id="countDelivered">{{ $counts['delivered'] ?? 0 }}</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    @if (request()->query('debug') === 'images')
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="mb-2">Debug: Item image paths</h6>
                <div class="text-muted small mb-2">normalized_name =&gt; image_path, full_url</div>
                <ul class="small">
                    @foreach ($itemImages as $name => $path)
                        <li>{{ $name }} =&gt; {{ $path }} , {{ asset('public/' . $path) }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row gy-4" id="orders"></div>
    @if (request()->query('debug') === 'orders')
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="mb-2">Debug: Orders image URLs</h6>
                <div id="ordersDebug" class="small text-monospace"></div>
            </div>
        </div>
    @endif

    <script>
        // Lightweight card styling
        const styleEl = document.createElement('style');
        styleEl.textContent =
            `.order-card{border:1px solid rgba(13,110,253,.25);border-radius:14px;box-shadow:0 6px 18px rgba(13,110,253,.08)} .order-card .status-badge{font-weight:600}
            .item-block{min-height:160px}
            .item-img{width:140px;height:140px;object-fit:cover;border-radius:12px;box-shadow:0 2px 10px rgba(0,0,0,.08)}
            .item-title{font-weight:600}
            .emp-avatar{width:34px;height:34px;border-radius:50%;object-fit:cover}
            .emp-name{font-size:.9rem;font-weight:600}`;
        document.head.appendChild(styleEl);
        // Globals for AJAX updates
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const updateStatusUrlPattern = "{{ route('orders.updateStatus', ['order' => 0]) }}";
        const currentUserId = {{ auth()->id() }};

        const statusMap = {
            pending: '{{ __('messages.pending') }}',
            preparing: '{{ __('messages.preparing') }}',
            ready: '{{ __('messages.ready') }}',
            delivered: '{{ __('messages.delivered') }}'
        };
        // Size and sugar options removed from UI per request
        let lastPending = Number(document.getElementById('countPending').textContent || 0);

        // Status update via AJAX
        async function updateStatus(orderId, status) {
            try {
                const endpoint = updateStatusUrlPattern.replace('/0/status', `/${orderId}/status`);
                const params = new URLSearchParams();
                params.append('status', status);
                if (status === 'preparing' || status === 'ready') {
                    params.append('prepared_by', currentUserId);
                }
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
                    },
                    body: params.toString()
                });
                if (res.ok) {
                    refreshData();
                }
            } catch (e) {
                // silent
            }
        }

        async function refreshData() {
            try {
                const res = await fetch('{{ route('kitchen.data') }}');
                const data = await res.json();
                const c = data.counts || {};
                // Update counts
                document.getElementById('countPending').textContent = c.pending ?? 0;
                document.getElementById('countPreparing').textContent = c.preparing ?? 0;
                document.getElementById('countReady').textContent = c.ready ?? 0;
                document.getElementById('countDelivered').textContent = c.delivered ?? 0;

                // Bell badge
                const bell = document.getElementById('bellBadge');
                const pendingNow = c.pending ?? 0;
                bell.textContent = pendingNow;
                if (pendingNow > lastPending) {
                    document.getElementById('bellBtn').classList.add('btn-warning');
                    setTimeout(() => document.getElementById('bellBtn').classList.remove('btn-warning'), 2000);
                }
                lastPending = pendingNow;

                // Build bell dropdown list (pending orders only)
                const menu = document.getElementById('bellMenu');
                const empty = document.getElementById('bellEmpty');
                // Remove previous dynamic items (keep header and divider and empty placeholder)
                [...menu.querySelectorAll('li.bell-item')].forEach(li => li.remove());
                const pendingOrders = (data.orders || []).filter(o => o.status === 'pending');
                const lastHighlight = localStorage.getItem('lastBellHighlight');
                if (pendingOrders.length === 0) {
                    empty.style.display = 'block';
                } else {
                    empty.style.display = 'none';
                    pendingOrders.forEach(o => {
                        const li = document.createElement('li');
                        li.className = 'bell-item';
                        const url = `{{ route('waiter.status', ['status' => 'pending']) }}?highlight=${o.id}`;
                        const isHighlighted = String(lastHighlight) === String(o.id);
                        const classes = `dropdown-item${isHighlighted ? ' active bg-danger text-white' : ''}`;
                        li.innerHTML =
                            `<a class="${classes}" href="${url}" data-order-id="${o.id}">${o.employee} - ${o.display_item}</a>`;
                        menu.appendChild(li);
                    });
                }

                // Optional debug list of image URLs
                const debugEl = document.getElementById('ordersDebug');
                if (debugEl) {
                    const rows = (data.orders || []).map(o =>
                        `${o.id} | ${o.item} | ${o.display_item} | ${o.image_url || 'null'}`);
                    debugEl.textContent = rows.join('\n');
                }

                // Optional debug: show first order image URL and preview
                if (new URLSearchParams(window.location.search).get('debug') === 'first') {
                    const first = (data.orders || [])[0];
                    const url = first?.image_url || 'null';
                    let panel = document.getElementById('ordersDebugFirst');
                    if (!panel) {
                        panel = document.createElement('div');
                        panel.className = 'card mb-3';
                        panel.innerHTML =
                            '<div class="card-body"><h6 class="mb-2">Debug: First order image URL</h6><div id="ordersDebugFirst" class="small text-monospace"></div><div id="ordersDebugFirstPreview" class="mt-2"></div></div>';
                        document.querySelector('#orders')?.insertAdjacentElement('beforebegin', panel);
                    }
                    document.getElementById('ordersDebugFirst').textContent = url;
                    const prev = document.getElementById('ordersDebugFirstPreview');
                    if (prev) {
                        prev.innerHTML = url && url !== 'null' ?
                            `<img src="${url}" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">` :
                            '<span class="text-muted">No image</span>';
                    }
                }

                // Rebuild orders grid
                const container = document.getElementById('orders');
                container.innerHTML = '';
                const list = data.orders || [];
                list.forEach(order => {
                    const badgeClass = order.status === 'pending' ? 'secondary' : (order.status ===
                        'preparing' ? 'warning' : (order.status === 'ready' ? 'success' : 'dark'));
                    // Build action buttons based on status
                    let actionsHtml = '';
                    if (order.status === 'pending') {
                        actionsHtml =
                            `<button class=\"btn btn-outline-primary btn-sm\" onclick=\"updateStatus(${order.id}, 'preparing')\">{{ __('messages.start_preparing') }}<\/button>`;
                    } else if (order.status === 'preparing') {
                        actionsHtml =
                            `<button class=\"btn btn-primary btn-sm\" onclick=\"updateStatus(${order.id}, 'ready')\">{{ __('messages.mark_ready') }}<\/button>`;
                    } else if (order.status === 'ready') {
                        actionsHtml =
                            `<button class=\"btn btn-success btn-sm\" onclick=\"updateStatus(${order.id}, 'delivered')\">{{ __('messages.mark_delivered') }}<\/button>`;
                    }
                    const isRTL = document.documentElement.dir === 'rtl';
                    const col = document.createElement('div');
                    col.className = 'col-sm-6 col-md-4 col-lg-4';
                    const qty = order.quantity || 1;
                    col.innerHTML = `
                        <div class="card order-card h-100">
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-${badgeClass} status-badge">${statusMap[order.status] || order.status}</span>
                                </div>
                                <div class="item-block text-center mb-3">
                                    ${order.image_url ? `<img src="${order.image_url}" alt="${order.display_item}" class="item-img">` : ''}
                                    <div class="mt-2 item-title">${order.display_item}${qty > 1 ? ` <span class=\"badge bg-primary ms-1\">× ${qty}</span>` : ''}</div>
                                </div>
                                ${order.notes ? `<div class="small text-muted mb-2">{{ __('messages.notes') }}: <span>${order.notes}</span></div>` : ''}
                                <div class="mt-auto d-flex justify-content-between align-items-center ${isRTL ? 'flex-row-reverse' : ''}">
                                    <div class="d-flex align-items-center gap-2">
                                        ${order.employee_avatar ? `<img src="${order.employee_avatar}" alt="Avatar" class="emp-avatar">` : ''}
                                        <div>
                                            <div class="emp-name">${order.employee}</div>
                                            <div class="text-muted small">${order.created_at_human}</div>
                                        </div>
                                    </div>
                                    <div>${actionsHtml}</div>
                                </div>
                            </div>
                        </div>`;
                    container.appendChild(col);
                });
            } catch (e) {
                // silent
            }
        }

        setInterval(refreshData, 10000);
        refreshData();

        // Persist clicked notification highlight until next refresh
        document.getElementById('bellMenu')?.addEventListener('click', function(e) {
            const link = e.target.closest('a.dropdown-item');
            if (link && link.dataset && link.dataset.orderId) {
                try {
                    localStorage.setItem('lastBellHighlight', link.dataset.orderId);
                } catch (_) {}
                // Optionally update style immediately
                [...this.querySelectorAll('a.dropdown-item')].forEach(a => a.classList.remove('active', 'bg-danger',
                    'text-white'));
                link.classList.add('active', 'bg-danger', 'text-white');
            }
        });
    </script>
@endsection
