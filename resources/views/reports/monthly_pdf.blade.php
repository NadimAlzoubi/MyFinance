<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF--8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Monthly Expense Report</title>
    <style>
        body {
            font-family: sans-serif;
            margin: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
        }

        .header p {
            margin: 5px 0;
            color: #555;
        }

        .summary-cards {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
            text-align: center;
        }

        .card {
            border: 1px solid #ddd;
            padding: 15px;
            width: 30%;
            border-radius: 5px;
        }

        .card h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #333;
        }

        .card p {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f7f7f7;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Monthly Expense Report</h1>
        <p>{{ $data['monthName'] }} {{ $filters['year'] ?? '' }}</p>
    </div>

    <div class="summary-cards">
    </div>
    <table>
        <tr>
            <td style="width: 33%; text-align:center; border: 1px solid #ddd; padding: 15px;">
                <h3>Total Expenses</h3>
                <p>${{ number_format($data['total'], 2) }}</p>
            </td>
            <td style="width: 33%; text-align:center; border: 1px solid #ddd; padding: 15px;">
                <h3>Transactions</h3>
                <p>{{ $data['transactions_count'] }}</p>
            </td>
            <td style="width: 33%; text-align:center; border: 1px solid #ddd; padding: 15px;">
                <h3>Average Expense</h3>
                <p>${{ number_format($data['average'], 2) }}</p>
            </td>
        </tr>
    </table>


    <h2>Summary by Category</h2>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Transactions</th>
                <th>Total Amount</th>
                <th>Percentage</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data['summary'] as $item)
                <tr>
                    <td>{{ $item['category_name'] }}</td>
                    <td>{{ $item['count'] }}</td>
                    <td>${{ number_format($item['total'], 2) }}</td>
                    <td>{{ $item['percentage'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No expenses found for this month.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Report generated on {{ date('Y-m-d H:i:s') }}
    </div>
</body>

</html>
