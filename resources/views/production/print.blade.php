<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Helvetica', sans-serif; margin: 0; padding: 0; }
        .tag-container {
            width: 350px;
            border: 2px solid #000;
            padding: 10px;
            margin: 10px;
            display: flex;
            justify-content: space-between;
        }
        .details { width: 70%; }
        .qr { width: 25%; text-align: right; margin-top: 10px; }
        .title { font-size: 10px; color: #666; text-transform: uppercase; margin-top: 5px; }
        .content { font-size: 14px; font-weight: bold; margin-bottom: 5px; border-bottom: 1px solid #eee; }
        
        /* Hilangkan tombol print saat mencetak */
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 10px;">
        <button onclick="window.print()">Print Sekarang</button>
    </div>

    <div class="tag-container">
        <div class="details">
            <div class="title">Product Name</div>
            <div class="content">{{ $tag->item_name }}</div>

            <div class="title">Item Code</div>
            <div class="content">{{ $tag->item_code }}</div>

            <div class="title">Batch / Date</div>
            <div class="content">{{ $tag->batch_number }} / {{ $tag->production_date }}</div>

            <div class="title">Quantity</div>
            <div class="content">{{ $tag->quantity }} Pcs</div>
        </div>
        <div class="qr">
            {!! QrCode::size(80)->generate($qrData) !!}
        </div>
    </div>
</body>
</html>