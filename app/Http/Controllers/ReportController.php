<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item; // افترضت وجود موديل المنتج
use App\Models\Sale; // افترضت وجود موديل العميل

class ReportController extends Controller
{
    // الواجهة الرئيسية للتقارير (التي صممناها سابقاً)
    public function index()
    {
        return view('reports.index');
    }

    // تقرير المخزن
    public function inventoryReport()
    {
        $items = Item::all();
        
        // حسابات سريعة
       

        return view('reports.inventory', compact('items'));
    }

    // تقرير العملاء
    public function customersReport()
    {
        $sales = Sale::with('item')->with('payments')->get();
        return view('reports.customers', compact('sales'));
    }
    public function customerPayments($id)
    {
        $sale = Sale::with('payments')->findOrFail($id);
        $debt = $sale->total_price - $sale->payed_price;
        
        return view('reports.payments', compact('sale', 'debt'));
    }
}