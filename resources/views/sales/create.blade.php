@extends('layouts.app')

@section('title','تسجيل بيع جديد')
@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">

<style>
    body { background-color: #f4f7f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    .form-container { max-width: 1100px; margin: 1.5rem auto; padding: 0 1rem; }
    
    .card { background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); border: none; }
    .card-header { background: #28a745; color: white; padding: 1rem; border-radius: 15px 15px 0 0; font-weight: bold; font-size: 1.2rem; display: flex; justify-content: space-between; align-items: center; }
    
    /* تقسيم السطر لـ 3 أعمدة */
    .row-grid { 
        display: grid; 
        grid-template-columns: repeat(3, 1fr); 
        gap: 1rem; 
        margin-bottom: 1rem; 
    }
    
    .input-group { margin-bottom: 0.5rem; }
    label { display: block; margin-bottom: 0.4rem; color: #4a5568; font-weight: 600; font-size: 0.9rem; }
    
    .form-control { 
        width: 100%; 
        padding: 0.7rem; 
        border: 1px solid #e2e8f0; 
        border-radius: 10px; 
        box-sizing: border-box; 
        transition: 0.3s;
        font-size: 0.95rem;
    }
    .form-control:focus { border-color: #28a745; outline: none; box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1); }

    /* حقول متميزة الألوان */
    .bg-total { background-color: #fff9f0; border-color: #f6ad55; font-weight: bold; }
    .bg-payed { background-color: #f0fff4; border-color: #68d391; font-weight: bold; }

    .btn-submit { 
        width: 100%; 
        background: #28a745; 
        color: white; 
        padding: 0.9rem; 
        border: none; 
        border-radius: 10px; 
        font-size: 1.1rem; 
        font-weight: bold; 
        cursor: pointer; 
        transition: 0.3s;
        margin-top: 1rem;
    }
    .btn-submit:hover { background: #218838; transform: translateY(-2px); }

    .bank-section { 
        grid-column: span 3; /* يأخذ السطر كامل عند الظهور */
        display: none; 
        background: #ebf8ff; 
        padding: 1rem; 
        border-radius: 10px; 
        border: 1px dashed #2b6cb0; 
    }

    hr { border: 0; border-top: 1px solid #edf2f7; margin: 1rem 0; }
</style>

<div class="form-container">
    <div class="card">
        <div class="card-header">
            <span><i class="fa-solid fa-file-invoice"></i> فاتورة بيع جديدة</span>
            <span style="font-size: 0.9rem; opacity: 0.9;">{{ date('d/m/Y') }}</span>
        </div>
        
        <div class="card-body" style="padding: 1.5rem;">
            <form method="POST" action="{{ route('sales.store') }}">
                @csrf
                
                <div class="row-grid">
                    <div class="input-group">
                        <label>الصنف المبيُع *</label>
                        <select name="item_id" class="form-control" required>
                            <option value="" disabled selected>اختر الصنف...</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}"> {{ $item->name }} (متاح: {{ $item->quantity }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="input-group">
                        <label>اسم البائع *</label>
                        <input type="text" name="sold_by" class="form-control" value="{{ Auth::user()->name }}" required>
                    </div>

                    <div class="input-group">
                        <label>تاريخ البيع *</label>
                        <input type="date" name="sale_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="row-grid">
                    <div class="input-group">
                        <label>الكمية المطلوبة *</label>
                        <input type="number" name="quantity" class="form-control" placeholder="0" min="1" required>
                    </div>

                    <div class="input-group" style="grid-column: span 2;">
                        <label>اسم العميل بالكامل *</label>
                        <input type="text" name="customer_name" class="form-control" placeholder="أدخل اسم العميل هنا" required>
                    </div>
                </div>

                <hr>

                <div class="row-grid">
                    <div class="input-group">
                        <label>إجمالي قيمة الفاتورة *</label>
                        <input type="number" step="0.01" name="total_price" class="form-control bg-total" placeholder="0.00" required>
                    </div>

                    <div class="input-group">
                        <label>المبلغ المدفوع (الآن) *</label>
                        <input type="number" step="0.01" name="payed_price" class="form-control bg-payed" placeholder="0.00" required>
                    </div>

                    <div class="input-group">
                        <label>طريقة الدفع *</label>
                        <select name="payment_method" id="payment_method" class="form-control" onchange="toggleBankField()" required style="border: 2px solid #28a745;">
                            <option value="cash">كاش (نقدي)</option>
                            <option value="bank">تطبيق بنكك (تحويل)</option>
                        </select>
                    </div>
                </div>

                <div id="bank_info" class="bank-section">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <i class="fa-solid fa-building-columns" style="font-size: 1.5rem; color: #2b6cb0;"></i>
                        <div style="flex-grow: 1;">
                            <label style="color: #2b6cb0;">رقم العملية في تطبيق بنكك (5 أرقام فقط) *</label>
                            <input type="text" name="bank_transaction_id" id="bank_id_input" class="form-control" placeholder="أدخل الرقم المرجعي هنا" maxlength="5" pattern="\d{5}">
                        </div>
                    </div>
                </div>

                <div class="input-group" style="margin-top: 1rem;">
                    <label>ملاحظات إضافية (اختياري)</label>
                    <input name="notes" class="form-control" placeholder="أدخل أي تفاصيل إضافية عن هذه البيعة..." required>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-check-double"></i> حفظ البيانات وإكمال العملية
                </button>
            </form>
        </div>
    </div>

    <div style="text-align: center; margin-top: 1.5rem;">
        <a href="{{ route('sales-management') }}" style="text-decoration: none; color: #718096; font-weight: bold; font-size: 0.9rem;">
            <i class="fa-solid fa-chevron-right"></i> إلغاء العملية والعودة للخلف
        </a>
    </div>
</div>

<script>
    function toggleBankField() {
        const method = document.getElementById('payment_method').value;
        const bankInfo = document.getElementById('bank_info');
        const bankInput = document.getElementById('bank_id_input');
        
        if (method === 'bank') {
            bankInfo.style.display = 'block';
            bankInput.setAttribute('required', 'required');
        } else {
            bankInfo.style.display = 'none';
            bankInput.removeAttribute('required');
            bankInput.value = '';
        }
    }
</script>
@endsection