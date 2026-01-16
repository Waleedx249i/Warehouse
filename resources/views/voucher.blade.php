@extends('layouts.app')

@section('title', 'إصدار تذكرة مخزن')

@section('content')
<style>
    body { background-color: #f3f4f6; font-family: 'Tajawal', sans-serif; direction: rtl; }
    
    /* تنسيق الحقول الإدخال */
    .input-field { 
        width: 100%; padding: 5px; border: none; border-bottom: 1px solid #e2e8f0; 
        background: transparent; outline: none; transition: 0.3s;
    }
    .input-field:focus { border-bottom-color: #4f46e5; background: #f8fafc; }
    
    /* التذكرة */
    .voucher-container {
        background: white; max-width: 850px; margin: 20px auto;
        padding: 50px; border: 1px solid #d1d5db; position: relative;
        min-height: 1000px; display: flex; flex-direction: column;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .voucher-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 30px; }
    .header-info p { margin: 5px 0; font-size: 0.9rem; font-weight: bold; }

    .voucher-title-box { text-align: center; margin: 20px 0; }
    .voucher-title-box h2 { 
        display: inline-block; padding: 10px 40px; border: 3px double #000; 
        font-size: 1.6rem; font-weight: 900; background: #f9fafb;
    }

    /* صفوف البيانات */
    .data-section { margin: 20px 0; flex-grow: 1; }
    .data-row { display: flex; align-items: center; margin-bottom: 20px; font-size: 1.1rem; }
    .label { font-weight: bold; min-width: 140px; color: #1f2937; }
    .value-dots { flex-grow: 1; border-bottom: 1px dotted #000; display: flex; }

    /* منطقة الختم */
    .stamp-area {
        width: 130px; height: 130px; border: 2px dashed #cbd5e1;
        border-radius: 50%; display: flex; align-items: center;
        justify-content: center; color: #94a3b8; font-size: 0.8rem;
        text-align: center; margin: 0 auto;
    }

    /* التوقيعات */
    .footer-section { margin-top: 40px; }
    .signature-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; text-align: center; }
    .sig-label { font-weight: bold; margin-bottom: 40px; text-decoration: underline; }
    .sig-line { border-top: 1px solid #000; width: 90%; margin: 0 auto; padding-top: 5px; font-size: 0.9rem; }
    .sig-input { width: 100%; border: none; text-align: center; outline: none; font-family: 'Tajawal'; font-weight: bold; background: transparent; }

    /* حالات الطباعة */
    @media print {
        .no-print { display: none !important; }
        body { background: white; padding: 0; }
        .voucher-container { border: 2px solid #000; margin: 0; width: 100%; height: auto; box-shadow: none; }
        .input-field, .sig-input { border: none !important; padding: 0 !important; }
        .stamp-area { border: 2px solid #e2e8f0; }
    }
</style>

<div class="container mx-auto px-4 py-8">
    
    <div class="max-w-4xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ url('/') }}" class="bg-white text-gray-700 border px-4 py-2 rounded-lg font-bold shadow-sm hover:bg-gray-50">
            ← رجوع للوحة التحكم الرئيسية
        </a>
        <button onclick="saveAndPrint()" id="printBtn" class="bg-indigo-600 text-white px-8 py-2 rounded-lg font-bold shadow-lg hover:bg-indigo-700 transition">
            🖨️ حفظ وتوليد التذكرة (PDF)
        </button>
    </div>

    <div class="voucher-container shadow-2xl" id="voucher-content">
        
        <div class="voucher-header">
            <div class="header-info">
                <h3 class="text-xl font-black text-indigo-900">اسم المؤسسة أو المحل التجاري</h3>
                <p>إدارة المستودعات والمخازن</p>
                <p>الخرطوم - السودان</p>
            </div>
            <div class="header-info text-left">
                <p>الرقم السلبي: <input type="text" id="v_number" name="voucher_number" class="w-32 text-center border-b font-bold text-red-600" value="V-{{ strtoupper(bin2hex(random_bytes(2))) }}-{{ date('y') }}" readonly></p>
                <p>التاريخ: {{ date('d/m/Y') }}</p>
            </div>
        </div>

        <div class="voucher-title-box">
            <h2>تذكرة صــرف أصنـاف</h2>
        </div>

        <div class="data-section">
            <div class="data-row">
                <span class="label">يصرف للسيد /</span>
                <div class="value-dots">
                    <input type="text" id="customer_name" class="input-field font-bold text-lg" placeholder="أدخل اسم العميل أو الجهة المستلمة...">
                </div>
            </div>

            <table class="w-full my-6 border-2 border-black" id="items-table">
                <thead>
                    <tr class="bg-gray-100 border-b-2 border-black">
                        <th class="border-l border-black p-2 w-16">#</th>
                        <th class="border-l border-black p-2">بيان الصنف</th>
                        <th class="border-l border-black p-2 w-32">الكمية (رقم)</th>
                        <th class="p-2">الكمية بالحروف (التفقيط)</th>
                    </tr>
                </thead>
                <tbody>
                    @for($i=1; $i<=8; $i++)
                    <tr class="border-b border-gray-300 h-10 text-center item-row">
                        <td class="border-l border-black">{{ $i }}</td>
                        <td class="border-l border-black">
                            <input type="text" class="item-name w-full text-right px-2 outline-none">
                        </td>
                        <td class="border-l border-black">
                            <input type="number" class="item-qty-num w-full text-center outline-none font-bold">
                        </td>
                        <td>
                            <input type="text" class="item-qty-text w-full px-2 outline-none text-sm italic" placeholder="مثلاً: خمسة قطع فقط..">
                        </td>
                    </tr>
                    @endfor
                </tbody>
            </table>
        </div>

        <div class="footer-section">
            <div class="signature-grid">
                <div>
                    <p class="sig-label">أمين المخزن</p>
                    <div class="sig-line">
                        <input type="text" id="storekeeper_name" class="sig-input" placeholder="اكتب اسم أمين المخزن">
                    </div>
                    <div class="mt-2 text-xs opacity-50 text-gray-400 italic">التوقيع: .....................</div>
                </div>

                <div class="flex flex-col items-center">
                    <p class="font-bold mb-2">الختم الرسمي</p>
                    <div class="stamp-area">
                        موضع الختم الرسمي<br>(Seal Area)
                    </div>
                </div>

                <div>
                    <p class="sig-label">المستلم (الجهة)</p>
                    <div class="sig-line">
                        <input type="text" id="recipient_sig" class="sig-input" placeholder="اكتب اسم المستلم الفعلي">
                    </div>
                    <div class="mt-2 text-xs opacity-50 text-gray-400 italic">التوقيع: .....................</div>
                </div>
            </div>
        </div>

        <p class="mt-12 text-center text-[10px] text-gray-400">نظام إدارة المخازن المتكامل - يُحفظ إلكترونياً ويُطبع رسمياً</p>
    </div>
</div>

<script>
async function saveAndPrint() {
    const printBtn = document.getElementById('printBtn');
    const customerName = document.getElementById('customer_name').value.trim();

    if (!customerName) {
        alert("يرجى إدخال اسم العميل قبل الحفظ والطباعة");
        return;
    }

    printBtn.disabled = true;
    printBtn.innerText = "جاري الحفظ في الأرشيف...";

    const voucherNumber = document.getElementById('v_number').value;

    const voucherData = {
        voucher_number: voucherNumber,
        customer_name: customerName,
        storekeeper_name: document.getElementById('storekeeper_name').value,
        recipient_sig: document.getElementById('recipient_sig').value,
        items: []
    };

    document.querySelectorAll('.item-row').forEach(row => {
        const name = row.querySelector('.item-name').value.trim();
        const qtyNum = row.querySelector('.item-qty-num').value;
        const qtyText = row.querySelector('.item-qty-text').value;

        if (name) {
            voucherData.items.push({
                name: name,
                qty_num: qtyNum ? Number(qtyNum) : 0,
                qty_text: qtyText || null
            });
        }
    });

    if (voucherData.items.length === 0) {
        alert("أدخل صنف واحد على الأقل");
        printBtn.disabled = false;
        printBtn.innerText = "🖨️ حفظ وتوليد التذكرة (PDF)";
        return;
    }

    try {
        const response = await fetch('{{ route("vouchers.save") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(voucherData)
        });

        if (!response.ok) {
            let errMsg = 'Server error: ' + response.status;
            try {
                const errJson = await response.json();
                errMsg = errJson.message || JSON.stringify(errJson);
            } catch {
                const txt = await response.text();
                errMsg = txt.substring(0, 300);
            }
            throw new Error(errMsg);
        }

        const result = await response.json();

        if (result.success) {
            // 👇 تغيير عنوان الصفحة عشان اسم ملف الطباعة
            const originalTitle = document.title;
            const safeCustomer = customerName.replace(/[^\u0600-\u06FFa-zA-Z0-9]/g, '_');

            document.title = `Voucher_${voucherNumber}_${safeCustomer}`;

            window.print();

            // رجوع العنوان بعد الطباعة
            setTimeout(() => {
                document.title = originalTitle;
            }, 1000);
        } else {
            alert("خطأ من الخادم: " + (result.message || 'خطأ غير معروف'));
        }

    } catch (error) {
        console.error("Error saving voucher:", error);
        alert("فشل الحفظ: " + error.message);
    } finally {
        printBtn.disabled = false;
        printBtn.innerText = "🖨️ حفظ وتوليد التذكرة (PDF)";
    }
}
</script>


@endsection