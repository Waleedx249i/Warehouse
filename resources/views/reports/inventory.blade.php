@extends('layouts.app')

@section('title', 'تقرير المخزن')

@section('content')
<style>
    body { background-color: #f8fafc; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .report-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    
    /* شريط الأدوات */
    .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 10px; }
    .btn { padding: 8px 16px; border-radius: 8px; font-weight: bold; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: 0.3s; text-decoration: none; border: none; }
    .btn-back { background-color: #f1f5f9; color: #475569; }
    .btn-back:hover { background-color: #e2e8f0; }
    .btn-print { background-color: #1e293b; color: white; }
    .btn-print:hover { background-color: #0f172a; }

    .search-box { flex-grow: 1; padding: 10px 15px; border: 2px solid #e2e8f0; border-radius: 8px; outline: none; }
    .search-box:focus { border-color: #4f46e5; }

    .custom-table { width: 100%; border-collapse: collapse; text-align: right; margin-top: 10px; }
    .custom-table th { background-color: #f1f5f9; padding: 12px; cursor: pointer; border-bottom: 2px solid #e2e8f0; }
    .custom-table td { padding: 12px; border-bottom: 1px solid #f1f5f9; }

    /* تنسيقات الطباعة */
    @media print {
        .no-print { display: none !important; }
        body { background-color: white; }
        .report-card { box-shadow: none; border: none; padding: 0; }
        .custom-table th { background-color: #eee !important; color: black !important; }
    }
</style>

<div class="container-fluid mx-auto px-6 py-8">
    <div class="toolbar no-print">
        <a href="{{ route('reports.index') }}" class="btn btn-back">
             → رجوع للقائمة
        </a>
        <h1 class="text-xl font-bold text-gray-800">تقرير جرد المخزن</h1>
        <button onclick="window.print()" class="btn btn-print">
             🖨️ طباعة التقرير
        </button>
    </div>

    <div class="report-card">
        <input type="text" id="inventorySearch" class="search-box no-print" placeholder="ابحث في الأصناف...">

        <table class="custom-table" id="inventoryTable">
            <thead>
                <tr>
                    <th onclick="sortTable(0, 'inventoryTable')">#</th>
                    <th onclick="sortTable(1, 'inventoryTable')">الصنف</th>
                    <th onclick="sortTable(2, 'inventoryTable')">النوع</th>
                    <th onclick="sortTable(3, 'inventoryTable')">الحجم</th>
                    <th onclick="sortTable(4, 'inventoryTable', true)">الكمية</th>
                    <th onclick="sortTable(5, 'inventoryTable', true)">السعر</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td class="font-bold">{{ $item->name }}</td>
                    <td>{{ $item->type }}</td>
                    <td>{{ $item->size }}</td>
                    <td class="font-bold">{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    // كود البحث والترتيب (نفس الكود السابق يعمل محلياً)
    document.getElementById('inventorySearch').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        document.querySelectorAll('#inventoryTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? "" : "none";
        });
    });

    function sortTable(n, tableId, isNumber = false) {
        let table = document.getElementById(tableId);
        let rows = Array.from(table.rows).slice(1);
        let dir = table.getAttribute('data-order') === 'asc' ? 'desc' : 'asc';
        rows.sort((a, b) => {
            let valA = a.cells[n].textContent.trim().replace(/,/g, '');
            let valB = b.cells[n].textContent.trim().replace(/,/g, '');
            if (isNumber) return dir === 'asc' ? valA - valB : valB - valA;
            return dir === 'asc' ? valA.localeCompare(valB, 'ar') : valB.localeCompare(valA, 'ar');
        });
        rows.forEach(row => table.tBodies[0].appendChild(row));
        table.setAttribute('data-order', dir);
    }
</script>
@endsection