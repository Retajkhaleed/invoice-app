<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<style>
  body {
      font-family: 'XB Riyaz', 'Persian', sans-serif;
      font-size: 13px;
      direction: rtl;
      padding: 30px;
  }
  .col-r { float: right; width: 50%; }
  .col-l { float: left;  width: 50%; text-align: left; }
  .clear  { clear: both; }
  .divider { height: 3px; background: #1a56db; margin: 16px 0; }
  table { width: 100%; border-collapse: collapse; margin-top: 16px; }
  thead tr { background: #1a56db; color: white; }
  th, td { padding: 9px 12px; text-align: right; font-size: 11px; }
  td.ltr { text-align: left; }
  tbody tr:nth-child(even) { background: #f3f4f6; }
  tbody tr { border-bottom: 1px solid #e5e7eb; }
  .totals { float: left; width: 240px; margin-top: 12px; }
  .totals table { width: 100%; }
  .totals td { border-bottom: 1px solid #f3f4f6; }
  .totals td:last-child { text-align: left; font-weight: bold; }
  .total-final td { background: #1a56db; color: white; font-size: 13px; }
  .notes { background: #fffbeb; border-right: 3px solid #f59e0b; padding: 10px 14px; margin-top: 20px; font-size: 11px; }
  .footer { text-align: center; color: #9ca3af; font-size: 10px; margin-top: 30px; border-top: 1px solid #e5e7eb; padding-top: 12px; }
</style>
</head>
<body>

<div class="col-r">
  <p style="font-size:20px; font-weight:bold; color:#1a56db">صالون ريتاج</p>
  <p style="color:#6b7280; font-size:11px">info@company.com | +966 50 000 0000</p>
</div>
<div class="col-l">
  <p style="font-size:22px; font-weight:bold; color:#1a56db">INVOICE</p>
  <p style="font-size:11px; color:#4b5563">
    رقم: <strong>{{ $invoice['number'] }}</strong><br>
    التاريخ: {{ $invoice['date'] }}<br>
    الاستحقاق: {{ $invoice['due'] }}
  </p>
</div>
<div class="clear"></div>

<div class="divider"></div>

<p style="font-size:11px; color:#6b7280">فاتورة إلى:</p>
<p style="font-size:14px; font-weight:bold">{{ $client['name'] }}</p>
<p style="font-size:11px; color:#6b7280">{{ $client['email'] }} — {{ $client['address'] }}</p>

<table>
  <thead>
    <tr>
      <th>#</th><th>الخدمة</th><th>الكمية</th><th>السعر</th><th>الإجمالي</th>
    </tr>
  </thead>
  <tbody>
    @foreach($items as $i => $item)
    <tr>
      <td>{{ $i + 1 }}</td>
      <td>{{ $item['name'] }}</td>
      <td>{{ $item['qty'] }}</td>
      <td class="ltr">{{ number_format($item['price'], 2) }} {{ $currency }}</td>
      <td class="ltr">{{ number_format($item['total'], 2) }} {{ $currency }}</td>
    </tr>
    @endforeach
  </tbody>
</table>

<div class="totals">
  <table>
    <tr><td>المجموع</td><td>{{ number_format($subtotal, 2) }} {{ $currency }}</td></tr>
    <tr><td>ضريبة ({{ $tax_percent }}%)</td><td>{{ number_format($tax, 2) }} {{ $currency }}</td></tr>
    <tr class="total-final">
      <td>الإجمالي</td><td>{{ number_format($total, 2) }} {{ $currency }}</td>
    </tr>
  </table>
</div>
<div class="clear"></div>

@if($notes)
<div class="notes">{{ $notes }}</div>
@endif

<div class="footer">تم إنشاء هذه الفاتورة إلكترونياً — {{ $invoice['date'] }}</div>

</body>
</html>