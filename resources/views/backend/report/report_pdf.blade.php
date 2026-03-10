<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report by Date</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 8px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Report for Date: {{ now()->format('d M Y') }}</h2> <!-- You can customize this for the actual date -->

    <table>
        <thead>
            <tr>
                <th>Sl</th>
                <th>Date</th>
                <th>User</th>
                <th>Email</th>
                <th>Invoice</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payment as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->order_date }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ $item->invoice_no }}</td>
                <td>{{ $item->total_amount }}</td>
                <td>{{ $item->payment_type }}</td>
                <td><span class="badge rounded-pill bg-success">{{ $item->status }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
