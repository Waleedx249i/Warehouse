@extends('layouts.app')

@section('title', 'سجل المبيعات')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    body { background-color: #f1f5f9; font-family: 'Tajawal', sans-serif; direction: rtl; }
    
    .controls-row { 
        background: white; padding: 20px; border-radius: 15px; 
        display: flex; flex-wrap: wrap; gap: 15px; align-items: center;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); margin-bottom: 20px;
    }
    .search-box { position: relative; flex: 1; min-width: 300px; }
    .search-box input { 
        width: 100%; padding: 15px 45px 15px 15px; border: 2px solid #e2e8f0; 
        border-radius: 12px; font-size: 1.1rem; font-weight: bold; outline: none;
    }
    .search-box i { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 1.2rem; }

    .table-wrapper { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 10px 15px rgba(0,0,0,0.05); }
    .main-table { width: 100%; border-collapse: collapse; font-size: 1.1rem; }
    .main-table th { background: #1e293b; color: white; padding: 20px; text-align: right; cursor: pointer; }
    .main-table td { padding: 20px; border-bottom: 1px solid #f1f5f9; font-weight: 700; color: #334155; }
    .main-table tr:hover { background-color: #f8fafc; }

    .pagination-box { 
        display: flex; justify-content: center; align-items: center; 
        padding: 20px; gap: 10px; background: white; border-top: 2px solid #f1f5f9;
    }
    .page-btn { 
        padding: 8px 16px; border-radius: 8px; border: 1px solid #e2e8f0; 
        background: white; cursor: pointer; font-weight: bold; transition: 0.2s;
    }
    .page-btn.active { background: #2563eb; color: white; border-color: #2563eb; }
    .page-btn:disabled { opacity: 0.5; cursor: not-allowed; }

    .btn-back { background: #f1f5f9; color: #475569; padding: 12px 20px; border-radius: 12px; font-weight: bold; text-decoration: none; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
    .btn-back:hover { background: #e2e8f0; }

    .debt-text { color: #dc2626; font-weight: 900; }
    .paid-text { color: #059669; }

    @media print { .no-print { display: none !important; } }
</style>

<div class="container mx-auto px-4 py-6">
    
    <div class="controls-row no-print">
        <a href="{{ route('reports.index') }}" class="btn-back">
            <i class="fa fa-arrow-right"></i> رجوع
        </a>

        <div class="search-box">
            <i class="fa fa-search"></i>
            <input type="text" id="tableSearch" placeholder="ابحث عن عميل، صنف، أو تاريخ...">
        </div>
        
        <div class="flex gap-2">
            <button onclick="filterStatus('all')" class="page-btn active" id="filter-all">الكل</button>
            <button onclick="filterStatus('debt')" class="page-btn" id="filter-debt">الديون فقط</button>
        </div>

       
    </div>

    <div class="table-wrapper">
        <table class="main-table" id="salesTable">
            <thead>
                <tr>
                    <th onclick="sortTable(0)">التاريخ <i class="fa fa-sort text-xs opacity-50"></i></th>
                    <th onclick="sortTable(1)">اسم العميل <i class="fa fa-sort text-xs opacity-50"></i></th>
                    <th>الأصناف</th>
                    <th onclick="sortTable(3)">الإجمالي</th>
                    <th onclick="sortTable(4)">المدفوع</th> <th onclick="sortTable(5)">المتبقي</th>
                    <th class="no-print">العمليات</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @foreach($sales as $sale)
                @php $rem = $sale->total_price - $sale->payed_price; @endphp
                <tr class="data-row" data-status="{{ $rem > 0 ? 'debt' : 'paid' }}" data-date="{{ $sale->sale_date }}">
                    <td>{{ $sale->sale_date }}</td>
                    <td>{{ $sale->customer_name }}</td>
                    <td>{{ $sale->item->name }} <span class="text-blue-600">(x{{ $sale->quantity }})</span></td>
                    <td data-num="{{ $sale->total_price }}">{{ number_format($sale->total_price, 2) }}</td>
                    <td class="paid-text" data-num="{{ $sale->payed_price }}">{{ number_format($sale->payed_price, 2) }}</td> <td class="{{ $rem > 0 ? 'debt-text' : 'paid-text' }}" data-num="{{ $rem }}">
                        {{ $rem > 0 ? number_format($rem, 2) : 'خالص' }}
                    </td>
                    <td class="no-print">
                        <a href="{{ route('reports.payments', $sale->id) }}" class="bg-gray-100 p-2 rounded-lg hover:bg-blue-100 text-blue-600 transition">
                            <i class="fa fa-eye"></i> التفاصيل
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-box no-print" id="paginationControls"></div>
    </div>
</div>

<script>
    let currentPage = 1;
    const rowsPerPage = 10;

    function updateTableDisplay() {
        const allRows = Array.from(document.querySelectorAll('.data-row'));
        const filteredRows = allRows.filter(row => row.getAttribute('data-hidden') !== 'true');
        const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
        
        allRows.forEach(row => row.style.display = 'none');
        
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;
        
        filteredRows.slice(start, end).forEach(row => row.style.display = '');

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        const container = document.getElementById('paginationControls');
        container.innerHTML = '';
        if (totalPages <= 1) return;

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement('button');
            btn.innerText = i;
            btn.className = `page-btn ${i === currentPage ? 'active' : ''}`;
            btn.onclick = () => { currentPage = i; updateTableDisplay(); window.scrollTo(0,0); };
            container.appendChild(btn);
        }
    }

    document.getElementById('tableSearch').addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('.data-row').forEach(row => {
            const isMatch = row.innerText.toLowerCase().includes(term);
            row.setAttribute('data-hidden', isMatch ? 'false' : 'true');
        });
        currentPage = 1;
        updateTableDisplay();
    });

    function filterStatus(status) {
        document.querySelectorAll('.data-row').forEach(row => {
            const isMatch = (status === 'all' || row.getAttribute('data-status') === status);
            row.setAttribute('data-hidden', isMatch ? 'false' : 'true');
        });
        currentPage = 1;
        updateTableDisplay();
        
        document.getElementById('filter-all').classList.toggle('active', status === 'all');
        document.getElementById('filter-debt').classList.toggle('active', status === 'debt');
    }

    function sortTable(n) {
        const table = document.getElementById("salesTable");
        const rows = Array.from(table.querySelectorAll(".data-row"));
        const isAsc = table.getAttribute("data-asc") === "true";
        
        rows.sort((a, b) => {
            const valA = a.cells[n].getAttribute('data-num') || a.cells[n].innerText;
            const valB = b.cells[n].getAttribute('data-num') || b.cells[n].innerText;
            return isAsc ? (isNaN(valA) ? valA.localeCompare(valB) : valA - valB) : (isNaN(valB) ? valB.localeCompare(valA) : valB - valA);
        });
        
        rows.forEach(row => table.tBodies[0].appendChild(row));
        table.setAttribute("data-asc", !isAsc);
        updateTableDisplay();
    }

    window.onload = updateTableDisplay;
</script>
@endsection