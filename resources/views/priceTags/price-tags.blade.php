<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table td {
            text-align: center;
            vertical-align: middle;
            width: 33%; /* Four columns per row */
            height: 150px; /* Adjust the height of each box */
            padding: 10px;
        }

        .product-name {
            font-size: 70px;
            font-weight: bold;
        }

        .product-price {
            font-size: 20px;
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <table class="table">
        @foreach (array_chunk($data, 3) as $row) <!-- Group data into rows of 4 -->
            <tr>
                @foreach ($row as $item)
                    <td>
                        <div class="product-name">{{ $item['item_price'] }}</div>
                        <div class="product-price">{{ $item['short_name'] }}</div>
                    </td>
                @endforeach
                @for ($i = count($row); $i < 4; $i++) <!-- Fill empty cells -->
                    <td></td>
                @endfor
            </tr>
        @endforeach
    </table>
</body>
</html>
