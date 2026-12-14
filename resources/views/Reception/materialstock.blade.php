@php
if(Auth::user()->Role == 'Admin'){
    $layout = 'layouts.adminbase';
}
elseif(Auth::user()->Role == 'Sales'){
    $layout = 'layouts.salesbase';
}
elseif(Auth::user()->Role == 'Purchase'){
    $layout = 'layouts.purchasebase';
}
elseif(Auth::user()->Role == 'Accounts'){
    $layout = 'layouts.accountsbase';
}
elseif(Auth::user()->Role == 'Receptionist'){
    $layout = 'layouts.receptionbase';
}
else{
    $layout = 'layouts.adminbase';
}
@endphp

@extends($layout)

@section('title', 'Material Stock Inventory')

@section('content')
<div class="material-stock-container py-3">

    {{-- Top Header & Quick Action Row --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb" class="mb-1">
                @php
                    $dashboardRoute = Auth::user()->Role == 'Admin'
                        ? route('dashboard1')
                        : (Auth::user()->Role == 'Sales' ? route('salesdashboard') : route('receptiondashboard'));
                    $moduleLabel = Auth::user()->Role == 'Admin'
                        ? 'Admin'
                        : (Auth::user()->Role == 'Sales' ? 'Sales' : 'Reception');
                @endphp
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item">
                        <a href="{{ $dashboardRoute }}" class="text-decoration-none text-muted">
                            <i class="bi bi-speedometer2 me-1"></i>{{ $moduleLabel }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">
                        Material Stock
                    </li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-boxes text-primary"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold text-dark">Warehouse Material Stock</h4>
                    <span class="text-muted small">
                        Track warehouse inventory balances, record stock inward/adjustments, and monitor low-stock alerts.
                    </span>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addMaterialModal">
                <i class="bi bi-plus-circle-fill"></i>
                <span class="fw-medium">Add New Material</span>
            </button>

            @if($allStocks->count() > 0)
            <button type="button" class="btn btn-success d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 shadow-sm text-white" id="openQuickAdjustBtn">
                <i class="bi bi-arrow-left-right"></i>
                <span class="fw-medium">Stock In / Adjust</span>
            </button>
            @endif

            @if(Auth::user()->Role !== 'Sales')
            <a href="{{ route('receptionmaterialitems') }}" class="btn btn-light border rounded-3 px-3 py-2 text-dark d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-box-arrow-right text-danger"></i>
                <span>Materials-Out</span>
            </a>

            <a href="{{ route('materialreturn') }}" class="btn btn-light border rounded-3 px-3 py-2 text-dark d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-arrow-return-left text-warning"></i>
                <span>Returns</span>
            </a>
            @endif

            <a href="{{ $dashboardRoute }}" class="btn btn-light border rounded-3 px-3 py-2 text-dark d-inline-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-speedometer2 text-secondary"></i>
                <span>Dashboard</span>
            </a>
        </div>
    </div>

    {{-- System Notifications / Flash Alerts --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div class="fw-medium">{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div class="fw-medium">{{ session('error') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-center gap-2 mb-1">
            <i class="bi bi-exclamation-octagon-fill fs-5"></i>
            <strong>Please resolve the following errors:</strong>
        </div>
        <ul class="mb-0 ps-3 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    {{-- Section 1: KPI Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <a href="{{ route('reception.stock') }}" class="text-decoration-none">
                <div class="stock-kpi-card card border-0 shadow-sm rounded-4 h-100 {{ request('status', 'all') === 'all' ? 'ring-primary' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="kpi-icon bg-primary-subtle text-primary">
                            <i class="bi bi-box-seam-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted small fw-semibold">Total Material Items</div>
                            <h3 class="mb-0 fw-bold text-dark">{{ $totalItemsCount }}</h3>
                            <small class="text-muted">{{ $todayMovementsCount }} movements today</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('reception.stock', ['status' => 'in_stock']) }}" class="text-decoration-none">
                <div class="stock-kpi-card card border-0 shadow-sm rounded-4 h-100 {{ request('status') === 'in_stock' ? 'ring-success' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="kpi-icon bg-success-subtle text-success">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted small fw-semibold">In Stock (Healthy)</div>
                            <h3 class="mb-0 fw-bold text-success">{{ $inStockCount }}</h3>
                            <small class="text-muted">Above minimum threshold</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('reception.stock', ['status' => 'low_stock']) }}" class="text-decoration-none">
                <div class="stock-kpi-card card border-0 shadow-sm rounded-4 h-100 {{ request('status') === 'low_stock' ? 'ring-warning' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="kpi-icon bg-warning-subtle text-warning">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted small fw-semibold">Low Stock Alerts</div>
                            <h3 class="mb-0 fw-bold text-warning">{{ $lowStockCount }}</h3>
                            <small class="text-muted">Needs replenishment</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('reception.stock', ['status' => 'out_of_stock']) }}" class="text-decoration-none">
                <div class="stock-kpi-card card border-0 shadow-sm rounded-4 h-100 {{ request('status') === 'out_of_stock' ? 'ring-danger' : '' }}">
                    <div class="card-body d-flex align-items-center gap-3 p-3">
                        <div class="kpi-icon bg-danger-subtle text-danger">
                            <i class="bi bi-x-octagon-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted small fw-semibold">Out of Stock</div>
                            <h3 class="mb-0 fw-bold text-danger">{{ $outOfStockCount }}</h3>
                            <small class="text-muted">Zero balance available</small>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    {{-- Section 2: Stock Catalog & Filter Table --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <form method="GET" action="{{ route('reception.stock') }}" class="row g-2 align-items-center">
                <div class="col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" placeholder="Search code, item, category, location..." value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-lg-3 col-md-4">
                    <select name="category" class="form-select">
                        <option value="all">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-3 col-md-4">
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All Stock Statuses</option>
                        <option value="in_stock" {{ request('status') === 'in_stock' ? 'selected' : '' }}>In Stock</option>
                        <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                        <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 rounded-3">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'category', 'status']))
                        <a href="{{ route('reception.stock') }}" class="btn btn-light border rounded-3" title="Reset Filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4" style="width: 11%;">Code</th>
                            <th style="width: 26%;">Material / Item Name</th>
                            <th style="width: 15%;">Category</th>
                            <th style="width: 14%;">Location</th>
                            <th class="text-end" style="width: 13%;">Available Stock</th>
                            <th class="text-center" style="width: 11%;">Status</th>
                            <th class="text-center pe-4" style="width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stocks as $stock)
                            @php
                                $status = $stock->stock_status;
                                $badgeClass = $status === 'Out of Stock'
                                    ? 'bg-danger-subtle text-danger border-danger-subtle'
                                    : ($status === 'Low Stock'
                                        ? 'bg-warning-subtle text-warning border-warning-subtle'
                                        : 'bg-success-subtle text-success border-success-subtle');
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-dark border font-monospace">
                                        {{ $stock->item_code ?: 'STK-' . str_pad($stock->id, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $stock->item_name }}</div>
                                    @if($stock->description)
                                        <small class="text-muted">{{ Str::limit($stock->description, 55) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                                        {{ $stock->category ?: 'Other' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-secondary small">
                                        <i class="bi bi-geo-alt text-muted me-1"></i>{{ $stock->location ?: 'Central Warehouse' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="fw-bold fs-6 text-dark">
                                        {{ number_format($stock->current_stock, 2) }}
                                        <span class="text-muted fw-normal small">{{ $stock->unit }}</span>
                                    </div>
                                    @if($stock->min_stock_level > 0)
                                        <small class="text-muted">Min: {{ number_format($stock->min_stock_level, 2) }} {{ $stock->unit }}</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $badgeClass }} border rounded-pill px-2 py-1">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-success rounded-2 px-2 open-adjust-btn"
                                            data-id="{{ $stock->id }}"
                                            data-name="{{ $stock->item_name }}"
                                            data-unit="{{ $stock->unit }}"
                                            data-current="{{ $stock->current_stock }}"
                                            data-type="in"
                                            title="Stock In (+)">
                                            <i class="bi bi-plus-lg"></i>
                                        </button>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-warning rounded-2 px-2 open-adjust-btn"
                                            data-id="{{ $stock->id }}"
                                            data-name="{{ $stock->item_name }}"
                                            data-unit="{{ $stock->unit }}"
                                            data-current="{{ $stock->current_stock }}"
                                            data-type="out"
                                            title="Stock Out (-)">
                                            <i class="bi bi-dash-lg"></i>
                                        </button>

                                        <button type="button"
                                            class="btn btn-sm btn-light border rounded-2 px-2 open-history-btn text-primary"
                                            data-id="{{ $stock->id }}"
                                            title="View Stock Ledger">
                                            <i class="bi bi-clock-history"></i>
                                        </button>

                                        <button type="button"
                                            class="btn btn-sm btn-light border rounded-2 px-2 open-edit-btn text-secondary"
                                            data-id="{{ $stock->id }}"
                                            data-code="{{ $stock->item_code }}"
                                            data-name="{{ $stock->item_name }}"
                                            data-category="{{ $stock->category }}"
                                            data-unit="{{ $stock->unit }}"
                                            data-min="{{ $stock->min_stock_level }}"
                                            data-location="{{ $stock->location }}"
                                            data-description="{{ $stock->description }}"
                                            title="Edit Material Info">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form action="{{ route('reception.stock.destroy', $stock->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Delete \'{{ addslashes($stock->item_name) }}\' and its ledger history?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border rounded-2 px-2 text-danger" title="Delete Material">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted mb-2">
                                        <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                        No material stock items found.
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#addMaterialModal">
                                        <i class="bi bi-plus-lg me-1"></i> Add Your First Material
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Section 3: Recent Stock Movements Ledger --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <div class="p-2 rounded-3 bg-info-subtle text-info">
                    <i class="bi bi-journal-text fs-5"></i>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-dark">Recent Stock Movements Ledger</h5>
                    <span class="text-muted small">Latest warehouse stock additions, outward site dispatches, returns, and adjustments</span>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Material</th>
                            <th>Type</th>
                            <th class="text-end">Qty Change</th>
                            <th class="text-end">Balance After</th>
                            <th>Reference / Site</th>
                            <th class="pe-4">Updated By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $move)
                            @php
                                $typeBadge = match($move->movement_type) {
                                    'in' => ['bg-success-subtle text-success border-success-subtle', 'Stock In', '+'],
                                    'return' => ['bg-info-subtle text-info border-info-subtle', 'Site Return', '+'],
                                    'out' => ['bg-danger-subtle text-danger border-danger-subtle', 'Stock Out', '-'],
                                    default => ['bg-secondary-subtle text-secondary border-secondary-subtle', 'Adjusted', ''],
                                };
                            @endphp
                            <tr>
                                <td class="ps-4 small text-dark fw-medium">
                                    {{ $move->movement_date ? $move->movement_date->format('d M, Y') : '' }}
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $move->stock->item_name ?? 'Deleted Material' }}</div>
                                    @if($move->stock && $move->stock->item_code)
                                        <small class="text-muted font-monospace">{{ $move->stock->item_code }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $typeBadge[0] }} border rounded-pill">{{ $typeBadge[1] }}</span>
                                </td>
                                <td class="text-end fw-bold {{ in_array($move->movement_type, ['in', 'return']) ? 'text-success' : ($move->movement_type === 'out' ? 'text-danger' : 'text-dark') }}">
                                    {{ $typeBadge[2] }}{{ number_format($move->quantity, 2) }}
                                    <small class="fw-normal text-muted">{{ $move->stock->unit ?? '' }}</small>
                                </td>
                                <td class="text-end small">
                                    <span class="text-muted">{{ number_format($move->previous_stock, 2) }}</span>
                                    <i class="bi bi-arrow-right mx-1 text-muted"></i>
                                    <strong class="text-dark">{{ number_format($move->new_stock, 2) }}</strong>
                                </td>
                                <td class="small">
                                    @if($move->customer)
                                        <a href="{{ route('sitetimeline', $move->customer_id) }}" class="text-decoration-none fw-semibold text-primary">
                                            {{ $move->customer->client_name }}
                                        </a>
                                        <div class="text-muted">{{ Str::limit($move->remarks, 45) }}</div>
                                    @else
                                        <span class="text-muted">{{ $move->remarks ?: ucfirst($move->reference_type ?? 'Manual') }}</span>
                                    @endif
                                </td>
                                <td class="pe-4 small text-secondary">
                                    {{ $move->user_name ?: 'System' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted small">
                                    No stock movements logged yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal 1: Add New Material --}}
<div class="modal fade" id="addMaterialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('reception.stock.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bi bi-plus-circle-fill text-primary me-2"></i>Add New Material to Stock
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Material / Item Name <span class="text-danger">*</span></label>
                            <input type="text" name="item_name" class="form-control" placeholder="e.g. MS Pipes 2x2, Welding Rod, Grey Fabric" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Item Code / SKU</label>
                            <input type="text" name="item_code" class="form-control font-monospace text-uppercase" placeholder="Auto (e.g. STK-0001)">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category" class="form-select">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                            <select name="unit" class="form-select" required>
                                @foreach($units as $u)
                                    <option value="{{ $u }}" {{ $u === 'Nos' ? 'selected' : '' }}>{{ $u }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Opening Stock Qty</label>
                            <input type="number" name="opening_stock" class="form-control" step="0.01" min="0" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Min Stock Alert Level</label>
                            <input type="number" name="min_stock_level" class="form-control" step="0.01" min="0" value="5">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Storage Location</label>
                            <input type="text" name="location" class="form-control" value="Central Warehouse">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Specifications / Notes</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Optional size, thickness, grade, brand, or remarks"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-3 px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i> Save Material
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal 2: Stock In / Out / Physical Adjustment --}}
<div class="modal fade" id="adjustStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="adjustStockForm" method="POST">
                @csrf
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bi bi-arrow-left-right text-success me-2"></i>Update Material Stock
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3" id="adjustItemSelectorWrap">
                        <label class="form-label fw-semibold">Select Material</label>
                        <select id="adjustItemSelect" class="form-select">
                            @foreach($allStocks as $item)
                                <option value="{{ $item->id }}" data-name="{{ $item->item_name }}" data-unit="{{ $item->unit }}" data-current="{{ $item->current_stock }}">
                                    {{ $item->item_name }} (Avail: {{ number_format($item->current_stock, 2) }} {{ $item->unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="p-3 rounded-3 bg-light border mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-muted">Selected Material</div>
                            <div class="fw-bold text-dark" id="adjustItemNameDisplay">—</div>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted">Current Stock</div>
                            <div class="fw-bold text-primary fs-5" id="adjustCurrentStockDisplay">0.00</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Action Type <span class="text-danger">*</span></label>
                            <select name="movement_type" id="adjustMovementType" class="form-select" required>
                                <option value="in">Stock In (+ Add)</option>
                                <option value="out">Stock Out (- Deduct)</option>
                                <option value="adjustment">Set Exact Count</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" id="adjustQtyLabel">Quantity <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="quantity" id="adjustQtyInput" class="form-control fw-bold" step="0.01" min="0" required>
                                <span class="input-group-text bg-light" id="adjustUnitSuffix">Nos</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                            <input type="date" name="movement_date" class="form-control" value="{{ \Carbon\Carbon::today('Asia/Kolkata')->toDateString() }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Remarks / Reference</label>
                            <input type="text" name="remarks" class="form-control" placeholder="e.g. PO #120, Godown check">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-3 px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-3 px-4 text-white fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Apply Stock Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal 3: Edit Material Master Info --}}
<div class="modal fade" id="editMaterialModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form id="editMaterialForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom px-4 py-3">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="bi bi-pencil-square text-primary me-2"></i>Edit Material Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Material / Item Name <span class="text-danger">*</span></label>
                            <input type="text" name="item_name" id="editItemName" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Item Code / SKU</label>
                            <input type="text" name="item_code" id="editItemCode" class="form-control font-monospace text-uppercase">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Category</label>
                            <select name="category" id="editCategory" class="form-select">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                            <select name="unit" id="editUnit" class="form-select" required>
                                @foreach($units as $u)
                                    <option value="{{ $u }}">{{ $u }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Min Stock Alert Level</label>
                            <input type="number" name="min_stock_level" id="editMinLevel" class="form-control" step="0.01" min="0">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Storage Location</label>
                            <input type="text" name="location" id="editLocation" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Specifications / Notes</label>
                            <textarea name="description" id="editDescription" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3">
                    <button type="button" class="btn btn-light border rounded-3 px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                        <i class="bi bi-save me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal 4: Stock Movement History Ledger --}}
<div class="modal fade" id="stockHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom px-4 py-3">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="historyModalTitle">Stock Ledger</h5>
                    <small class="text-muted" id="historyModalSubtitle"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-secondary text-uppercase">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>Type</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Before &rarr; After</th>
                                <th>Details / Site</th>
                                <th class="pe-4">By</th>
                            </tr>
                        </thead>
                        <tbody id="historyModalBody">
                            <tr><td colspan="6" class="text-center py-4 text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top bg-light px-4 py-2">
                <button type="button" class="btn btn-light border rounded-3 px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
    .header-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #eef2ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.12);
    }

    .stock-kpi-card {
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .stock-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08) !important;
    }

    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .ring-primary { box-shadow: 0 0 0 2px #0d6efd inset !important; }
    .ring-success { box-shadow: 0 0 0 2px #198754 inset !important; }
    .ring-warning { box-shadow: 0 0 0 2px #ffc107 inset !important; }
    .ring-danger { box-shadow: 0 0 0 2px #dc3545 inset !important; }
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const adjustModalEl = document.getElementById('adjustStockModal');
    const adjustModal = adjustModalEl ? new bootstrap.Modal(adjustModalEl) : null;
    const adjustForm = document.getElementById('adjustStockForm');
    const adjustSelect = document.getElementById('adjustItemSelect');
    const adjustSelectorWrap = document.getElementById('adjustItemSelectorWrap');
    const adjustNameDisplay = document.getElementById('adjustItemNameDisplay');
    const adjustCurrentDisplay = document.getElementById('adjustCurrentStockDisplay');
    const adjustMovementType = document.getElementById('adjustMovementType');
    const adjustUnitSuffix = document.getElementById('adjustUnitSuffix');
    const adjustQtyInput = document.getElementById('adjustQtyInput');
    const adjustQtyLabel = document.getElementById('adjustQtyLabel');

    function setAdjustTarget(id, name, unit, current, type) {
        if (!adjustForm) return;
        adjustForm.action = "{{ url('/reception-material-stock') }}/" + id + "/adjust";
        adjustNameDisplay.innerText = name;
        adjustCurrentDisplay.innerText = parseFloat(current).toFixed(2) + ' ' + unit;
        adjustUnitSuffix.innerText = unit;
        adjustMovementType.value = type || 'in';
        adjustQtyInput.value = '';
        updateQtyLabel();
    }

    function updateQtyLabel() {
        if (!adjustMovementType || !adjustQtyLabel) return;
        if (adjustMovementType.value === 'adjustment') {
            adjustQtyLabel.innerHTML = 'New Exact Stock Count <span class="text-danger">*</span>';
        } else {
            adjustQtyLabel.innerHTML = 'Quantity <span class="text-danger">*</span>';
        }
    }

    if (adjustMovementType) {
        adjustMovementType.addEventListener('change', updateQtyLabel);
    }

    document.querySelectorAll('.open-adjust-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (adjustSelectorWrap) adjustSelectorWrap.classList.add('d-none');
            setAdjustTarget(
                this.dataset.id,
                this.dataset.name,
                this.dataset.unit,
                this.dataset.current,
                this.dataset.type
            );
            adjustModal.show();
        });
    });

    const openQuickAdjustBtn = document.getElementById('openQuickAdjustBtn');
    if (openQuickAdjustBtn && adjustSelect) {
        openQuickAdjustBtn.addEventListener('click', function () {
            if (adjustSelectorWrap) adjustSelectorWrap.classList.remove('d-none');
            const opt = adjustSelect.options[adjustSelect.selectedIndex];
            if (opt) {
                setAdjustTarget(opt.value, opt.dataset.name, opt.dataset.unit, opt.dataset.current, 'in');
            }
            adjustModal.show();
        });

        adjustSelect.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt) {
                setAdjustTarget(opt.value, opt.dataset.name, opt.dataset.unit, opt.dataset.current, adjustMovementType.value);
            }
        });
    }

    // Edit Material Modal
    const editModalEl = document.getElementById('editMaterialModal');
    const editModal = editModalEl ? new bootstrap.Modal(editModalEl) : null;
    const editForm = document.getElementById('editMaterialForm');

    document.querySelectorAll('.open-edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            editForm.action = "{{ url('/reception-material-stock') }}/" + this.dataset.id;
            document.getElementById('editItemName').value = this.dataset.name || '';
            document.getElementById('editItemCode').value = this.dataset.code || '';
            document.getElementById('editCategory').value = this.dataset.category || 'Other';
            document.getElementById('editUnit').value = this.dataset.unit || 'Nos';
            document.getElementById('editMinLevel').value = this.dataset.min || 0;
            document.getElementById('editLocation').value = this.dataset.location || '';
            document.getElementById('editDescription').value = this.dataset.description || '';
            editModal.show();
        });
    });

    // Stock Ledger History Modal
    const historyModalEl = document.getElementById('stockHistoryModal');
    const historyModal = historyModalEl ? new bootstrap.Modal(historyModalEl) : null;
    const historyTitle = document.getElementById('historyModalTitle');
    const historySubtitle = document.getElementById('historyModalSubtitle');
    const historyBody = document.getElementById('historyModalBody');

    document.querySelectorAll('.open-history-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const id = this.dataset.id;
            historyTitle.innerText = 'Loading Stock Ledger...';
            historySubtitle.innerText = '';
            historyBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">Fetching movement history...</td></tr>';
            historyModal.show();

            try {
                const res = await fetch("{{ url('/reception-material-stock') }}/" + id + "/history");
                const data = await res.json();
                const s = data.stock;
                historyTitle.innerText = s.item_name + ' (' + (s.item_code || 'STK') + ')';
                historySubtitle.innerText = 'Current Balance: ' + s.current_stock.toFixed(2) + ' ' + s.unit + ' | Location: ' + (s.location || 'Central Warehouse');

                if (!data.movements || data.movements.length === 0) {
                    historyBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">No stock movements recorded yet.</td></tr>';
                    return;
                }

                historyBody.innerHTML = data.movements.map(m => {
                    let badge = '<span class="badge bg-secondary-subtle text-secondary rounded-pill">Adjusted</span>';
                    let sign = '';
                    let qtyClass = 'text-dark';
                    if (m.movement_type === 'in') {
                        badge = '<span class="badge bg-success-subtle text-success rounded-pill">Stock In</span>';
                        sign = '+';
                        qtyClass = 'text-success';
                    } else if (m.movement_type === 'return') {
                        badge = '<span class="badge bg-info-subtle text-info rounded-pill">Return</span>';
                        sign = '+';
                        qtyClass = 'text-info';
                    } else if (m.movement_type === 'out') {
                        badge = '<span class="badge bg-danger-subtle text-danger rounded-pill">Stock Out</span>';
                        sign = '-';
                        qtyClass = 'text-danger';
                    }

                    const details = m.customer_name
                        ? '<strong>' + m.customer_name + '</strong>' + (m.remarks ? '<div class="text-muted small">' + m.remarks + '</div>' : '')
                        : (m.remarks || m.reference_type || 'Manual');

                    return `
                        <tr>
                            <td class="ps-4 small">${m.movement_date}</td>
                            <td>${badge}</td>
                            <td class="text-end fw-bold ${qtyClass}">${sign}${parseFloat(m.quantity).toFixed(2)} ${s.unit}</td>
                            <td class="text-end small text-muted">${parseFloat(m.previous_stock).toFixed(2)} &rarr; <strong class="text-dark">${parseFloat(m.new_stock).toFixed(2)}</strong></td>
                            <td class="small">${details}</td>
                            <td class="pe-4 small text-secondary">${m.user_name || 'System'}</td>
                        </tr>
                    `;
                }).join('');
            } catch (err) {
                historyBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-danger">Failed to load stock history.</td></tr>';
            }
        });
    });
});
</script>
@endpush
@endsection
