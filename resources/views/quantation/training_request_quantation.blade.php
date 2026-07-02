{{-- resources/views/quotation.blade.php --}}
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ใบเสนอราคา #{{ $quotation->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 14px;
            color: #333;
            line-height: 1.4;
        }
        .container { width: 90%; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 22px; }
        .info-table, .detail-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 6px 10px; }
        .detail-table th, .detail-table td { border: 1px solid #444; padding: 8px; text-align: left; }
        .detail-table th { background: #f2f2f2; }
        .detail-table td.right { text-align: right; }
        .footer { margin-top: 30px; text-align: right; }
        .sign { margin-top: 60px; text-align: right; }
        .sign-line { margin-top: 50px; border-top: 1px solid #000; display: inline-block; width: 200px; }
    </style>
</head>
<body onload="window.print()">
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <h2>ใบเสนอราคา (Quotation)</h2>
            <p>เลขที่: Q-{{ str_pad($quotation->id, 4, '0', STR_PAD_LEFT) }}</p>
        </div>

        {{-- Customer Info --}}
        <table class="info-table">
            <tr>
                <td><strong>ลูกค้า:</strong> {{ $quotation->customer }}</td>
                <td><strong>วันที่เริ่ม:</strong> {{ $quotation->start_date }}</td>
            </tr>
            <tr>
                <td><strong>อีเมล:</strong> {{ $quotation->email }}</td>
                <td><strong>วันที่สิ้นสุด:</strong> {{ $quotation->end_date }}</td>
            </tr>
            <tr>
                <td><strong>โทรศัพท์:</strong> {{ $quotation->phone }}</td>
                <td><strong>จำนวนผู้เรียน:</strong> {{ $quotation->student_count }} คน</td>
            </tr>
            <tr>
                <td><strong>ที่อยู่:</strong> {{ $quotation->address }}</td>
                <td><strong>เลขประจำตัวผู้เสียภาษี:</strong> {{ $quotation->tax_no }}</td>
            </tr>
        </table>

        {{-- Training / Course Detail --}}
        <table class="detail-table">
            <thead>
                <tr>
                    <th>รายการ</th>
                    <th>จำนวน</th>
                    <th>ราคา/หน่วย</th>
                    <th>รวม (บาท)</th>
                </tr>
            </thead>
            <tbody>
                {{-- Training หลัก --}}
                <tr>
                    <td>{{ $quotation->training_name }}</td>
                    <td>1</td>
                    <td class="right">{{ number_format($quotation->training->price, 2) }}</td>
                    <td class="right">{{ number_format($quotation->training->price, 2) }}</td>
                </tr>

                {{-- Options --}}
                @foreach($quotation->requestOptions as $option)
                    @php
                        $qty = $option->calculate_type === 'PERSON' ? $quotation->student_count : 1;
                        $total = $qty * $option->price;
                    @endphp
                    <tr>
                        <td>{{ $option->option_title }}</td>
                        <td>{{ $qty }}</td>
                        <td class="right">{{ number_format($option->price, 2) }}</td>
                        <td class="right">{{ number_format($total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
               
                <tr>
                    <th colspan="3" style="text-align:right;">รวมทั้งหมด</th>
                    <th class="right">{{ number_format($quotation->total_price, 2) }} บาท</th>
                </tr>
            </tfoot>
        </table>

        {{-- Footer --}}
        <div class="footer">
            <p>ขอบคุณที่ใช้บริการ</p>
        </div>

        {{-- Signature --}}
        <div class="sign">
            <p>....................................................</p>
            <p>(ผู้มีอำนาจลงนาม)</p>
        </div>
    </div>
</body>
</html>
