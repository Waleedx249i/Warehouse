@extends('layouts.app')

@section('title', 'تسجيل دفعة جديدة')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f4f7f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .form-container { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
    .card { background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 2px solid #2d3748; }
    .card-header { background: #2d3748; color: white; padding: 1rem; font-weight: bold; border-radius: 10px 10px 0 0; }
    
    /* تفاصيل البيعة العلوية */
    .sale-info-box { background: #edf2f7; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; display: flex; justify-content: space-around; border: 1px solid #cbd5e0; }
    .info-item { text-align: center; }
    .info-label { display: block; font-size: 0.85rem; color: #4a5568; }
    .info-value { font-weight: 800; font-size: 1.1rem; color: #2d3748; }

    .row-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1rem; }
    label { display: block; margin-bottom: 0.4rem; font-weight: 700; color: #1a202c; font-size: 0.9rem; }
    .form-control { width: 100%; padding: 0.7rem; border: 2px solid #cbd5e0; border-radius: 8px; box-sizing: border-box; font-weight: 600; }
    .form-control:focus { border-color: #3182ce; outline: none; background: #fff; }
    
    .btn-save { width: 100%; background: #38a169; color: white; padding: 1rem; border: none; border-radius: 8px; font-size: 1.1rem; font-weight: bold; cursor: pointer; transition: 0.3s; }
    .btn-save:hover { background: #2f855a; transform: translateY(-2px); }

    .bank-field { display: none; background: #ebf8ff; padding: 1rem; border: 2px solid #3182ce; border-radius: 8px; margin-bottom: 1rem; }
</style>

<div class="form-container">
    <div class="card">
        <div class="card-header">
            <i class="fa-solid fa-money-bill-transfer"></i> إضافة دفعة مالية للبيعة رقم #{{ $sale->id }}
        </div>
        
        <div class="card-body" style="padding: 1.5rem;">
            <div class="sale-info-box">
                <div class="info-item">
                    <span class="info-label">اسم العميل</span>
                    <span class="info-value">{{ $sale->customer_name ?? 'غير معروف' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">إجمالي الفاتورة</span>
                    <span class="info-value">{{ number_format($sale->total_price, 2) }}</span>
                </div>
                <div class="info-item" style="color: #e53e3e;">
                    <span class="info-label" style="color: #e53e3e;">المتبقي حالياً</span>
                    <span class="info-value">{{ number_format($sale->total_price - $sale->payed_price, 2) }}</span>
                </div>
            </div>

            <form method="POST" action="{{ route('payments.store') }}">
                @csrf
                <input type="hidden" name="sale_id" value="{{ $sale->id }}">

                <div class="row-grid">
                    <div class="input-group">
                        <label>المبلغ المراد سداده الآن *</label>
                        <input type="number" step="0.01" name="amount" class="form-control" style="border-color: #38a169;" placeholder="0.00" required max="{{ $sale->total_price - $sale->payed_price }}">
                    </div>

                    <div class="input-group">
                        <label>تاريخ التحصيل *</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="input-group">
                        <label>طريقة الدفع *</label>
                        <select name="method" id="method" class="form-control" onchange="toggleBank()" required>
                            <option value="cash">كاش (نقدي)</option>
                            <option value="bank">تطبيق بنكك (تحويل)</option>
                        </select>
                    </div>
                </div>

                <div id="bank_info" class="bank-field">
                    <label style="color: #2b6cb0;"><i class="fa-solid fa-hashtag"></i> رقم العملية المرجعي (5 أرقام) *</label>
                    <input type="text" name="bank_transaction_id" id="bank_input" class="form-control" placeholder="12345" maxlength="5" pattern="\d{5}">
                </div>

                <div class="input-group" style="margin-bottom: 1.5rem;">
                    <label>بيان / ملاحظات الدفعة اختياري </label>
                    <input type="text" name="notes" class="form-control" placeholder="مثال: استلام دفعة من الحساب" >
                </div>

                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-floppy-disk"></i> حفظ الدفعة وتحديث الحساب
                </button>
            </form>
        </div>
    </div>

    <div style="text-align: center; margin-top: 1.5rem;">
        <a href="{{ route('add_payment') }}" style="text-decoration: none; color: #4a5568; font-weight: bold;">
            <i class="fa-solid fa-circle-arrow-right"></i> إلغاء والعودة لقائمة المديونيات
        </a>
    </div>
</div>

<script>
    function toggleBank() {
        const method = document.getElementById('method').value;
        const bankInfo = document.getElementById('bank_info');
        const bankInput = document.getElementById('bank_input');
        if (method === 'bank') {
            bankInfo.style.display = 'block';
            bankInput.setAttribute('required', 'required');
        } else {
            bankInfo.style.display = 'none';
            bankInput.removeAttribute('required');
        }
    }
</script>
@endsection