<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>إنشاء فاتورة</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-8">
<div class="max-w-3xl mx-auto">
  <h1 class="text-2xl font-bold text-blue-700 mb-6">إنشاء فاتورة</h1>

  @if($errors->any())
  <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
    @foreach($errors->all() as $e)
      <p class="text-red-600 text-sm">{{ $e }}</p>
    @endforeach
  </div>
  @endif

  <form method="POST" action="/invoice/generate">
    @csrf

    <div class="bg-white rounded-xl p-6 shadow mb-4">
      <h2 class="font-bold text-gray-700 mb-4">بيانات العميل</h2>
      <div class="grid grid-cols-2 gap-4">
        <input name="client_name"    placeholder="اسم العميل *"
               class="border rounded-lg p-3 w-full" required>
        <input name="client_email"   placeholder="الإيميل"
               class="border rounded-lg p-3 w-full">
        <input name="client_address" placeholder="العنوان"
               class="border rounded-lg p-3 w-full col-span-2">
      </div>
    </div>

    <div class="bg-white rounded-xl p-6 shadow mb-4">
      <h2 class="font-bold text-gray-700 mb-4">الخدمات</h2>
      <div id="items">
        <div class="grid grid-cols-12 gap-2 mb-2">
          <input name="items[0][name]"  placeholder="اسم الخدمة *"
                 class="border rounded-lg p-2 col-span-6" required>
          <input name="items[0][qty]"   placeholder="الكمية" value="1" type="number" min="1"
                 class="border rounded-lg p-2 col-span-2" required>
          <input name="items[0][price]" placeholder="السعر" type="number" min="0" step="0.01"
                 class="border rounded-lg p-2 col-span-4" required>
        </div>
      </div>
      <button type="button" onclick="addItem()"
              class="mt-2 text-blue-600 text-sm font-medium hover:underline">
        + إضافة خدمة
      </button>
    </div>

    <div class="bg-white rounded-xl p-6 shadow mb-6">
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="text-sm text-gray-600 mb-1 block">العملة</label>
          <select name="currency" class="border rounded-lg p-3 w-full">
            <option value="SAR">ريال سعودي (SAR)</option>
            <option value="USD">دولار (USD)</option>
            <option value="EUR">يورو (EUR)</option>
            <option value="AED">درهم (AED)</option>
          </select>
        </div>
        <div>
          <label class="text-sm text-gray-600 mb-1 block">نسبة الضريبة %</label>
          <input name="tax_percent" type="number" value="15" min="0" max="100"
                 class="border rounded-lg p-3 w-full">
        </div>
        <div class="col-span-2">
          <label class="text-sm text-gray-600 mb-1 block">ملاحظات</label>
          <textarea name="notes" rows="2" placeholder="أي ملاحظات..."
                    class="border rounded-lg p-3 w-full"></textarea>
        </div>
      </div>
    </div>

    <button type="submit"
            class="w-full bg-blue-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-blue-700">
      توليد الفاتورة PDF 
    </button>
  </form>
</div>

<script>
let count = 1;
function addItem() {
  const div = document.createElement('div');
  div.className = 'grid grid-cols-12 gap-2 mb-2';
  div.innerHTML = `
    <input name="items[${count}][name]"  placeholder="اسم الخدمة *" class="border rounded-lg p-2 col-span-5" required>
    <input name="items[${count}][qty]"   placeholder="الكمية" value="1" type="number" min="1" class="border rounded-lg p-2 col-span-2" required>
    <input name="items[${count}][price]" placeholder="السعر" type="number" min="0" step="0.01" class="border rounded-lg p-2 col-span-4" required>
    <button type="button" onclick="this.parentElement.remove()" class="col-span-1 text-red-400 font-bold text-lg">✕</button>
  `;
  document.getElementById('items').appendChild(div);
  count++;
}
</script>
</body>
</html>
