<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = DB::table('vouchers')->paginate(15);
        return view('vouchers.index' , compact('vouchers'));
    }
  public function show($id)
    {
        $voucher = DB::table('vouchers')->where('id', $id)->first();
        if (!$voucher) {
            return redirect()->route('vouchers.index')->with('error', 'التذكرة غير موجودة');
        }
        $voucher->items = json_decode($voucher->items, true);
        return view('vouchers.show', compact('voucher'));
    }
    
    public function apiStore(Request $request)
    {
        $data = $request->validate([
            'voucher_number'     => 'required|string|unique:vouchers,voucher_number',
            'customer_name'      => 'required|string',
            'storekeeper_name'   => 'nullable|string',
            'recipient_sig'      => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.name'       => 'required|string',
            'items.*.qty_num'    => 'nullable|numeric',
            'items.*.qty_text'   => 'nullable|string',
        ]);

        try {
            DB::table('vouchers')->insert([
                'voucher_number'   => $data['voucher_number'],
                'recipient_name'   => $data['customer_name'], // نفس الحقل
                'storekeeper_name' => $data['storekeeper_name'] ?? null,
                'recipient_sig'    => $data['recipient_sig'] ?? null,
                'items'            => json_encode($data['items'], JSON_UNESCAPED_UNICODE),
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم حفظ التذكرة بنجاح'
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
