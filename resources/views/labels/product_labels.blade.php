<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        .label-container {
            width: 100%;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .label {
            width: 33.33%;
            float: left;
            padding: 10px;
            box-sizing: border-box;
            border: 1px dashed #ccc;
            height: 200px;
            position: relative;
            /* For proper border rendering */
            margin-left: -1px;
            /* Fixes double border issue */
            margin-top: -1px;
            /* Fixes double border issue */
        }

        .product-name {
            font-weight: bold;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .category {
            margin-bottom: 10px;
            font-size: 12px;
            display: flex;
            align-items: center;
        }

        .expired {
            margin-bottom: 10px;
            font-size: 12px;
        }

        .barcode-container {
            text-align: center;
            margin: 5px 0;
        }

        .barcode-number {
            font-family: monospace;
            font-size: 12px;
            letter-spacing: 2px;
            text-align: center;
        }

        .price-container {
            margin-top: 5px;
        }

        .original-price {
            text-decoration: line-through;
            color: #999;
            font-size: 12px;
        }

        .discounted-price {
            font-weight: bold;
            font-size: 16px;
            color: #d32f2f;
        }

        .discount-info {
            font-size: 11px;
            color: #388e3c;
        }

        /* Clearfix for the container */
        .label-container::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>

<body>
    <div class="label-container">
        @foreach ($products as $product)
            <div class="label">
                <div class="product-name">{{ $product->name }}</div>

                <div class="category">
                    @if ($product->category)
                        <img src="{{ storage_path('app/public/photos/categories/' . $product->category->photo) }}"
                            alt="{{ $product->category->name }}"
                            style="height: 20px; display: inline-block; vertical-align: middle;">
                        <span style="margin-left: 5px;">{{ $product->category->name }}</span>
                    @endif
                </div>
                <div class="expired">
                    <span>
                        Exp: {{ \Carbon\Carbon::parse($product->expired_date)->format('d M Y') }}
                    </span>
                </div>

                <div class="barcode-container">
                    @if ($product->barcode)
                        <img src="{{ storage_path('app/public/barcodes/' . $product->barcode . '.png') }}"
                            alt="" style="height: 40px; width:200px; display: block; margin: 0 auto;">
                    @else
                        <!-- Fallback: Generate barcode on the fly if not found -->
                        <img src="data:image/png;base64,{{ base64_encode($product->generateBarcodeContent($product->barcode)) }}"
                            alt="Barcode {{ $product->barcode }}" style="height: 40px; display: block; margin: 0 auto;">
                    @endif
                    <div class="barcode-number" style="text-align: center; font-family: monospace;">
                        {{ $product->barcode ?? 'N/A' }}
                    </div>
                </div>

                <div class="price-container">
                    @if (isset($product->selling_price_before))
                        <div class="original-price" style="text-decoration: line-through; color: #999;">
                            {{ 'Rp. ' . number_format($product->selling_price_before, 0, ',', '.') }}
                        </div>
                        @if ($product->discount)
                            <div class="discount-info" style="color: green; font-size: 0.8em;">
                                {{ $product->discount->cut }}% {{ $product->discount->name }}
                            </div>
                        @endif
                    @endif
                    <div class="discounted-price" style="font-weight: bold; color: #d32f2f;">
                        {{ 'Rp. ' . number_format($product->selling_price, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- Clear float setiap 3 labels -->
            @if ($loop->iteration % 3 == 0)
                <div style="clear: both;"></div>
            @endif
        @endforeach
    </div>
</body>

</html>
