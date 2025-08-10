<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invoice</title>
<style>
    .invoice-table {
        width: 100%;
        border-collapse: collapse;
    }

    .invoice-table,
    .invoice-table th,
    .invoice-table td {
        border: 1px solid #f2f2f2;
    }

    .invoice-table th,
    .invoice-table td {
        padding: 10px;
        text-align: left;
    }

    .invoice-table th {
        background-color: #f9f9f9;
    }

    .text-right {
        text-align: right;
    }
</style>
</head>
<body>
    
    Click here to reset your password: <a href="{{ $resetLink }}">{{ $resetLink }}</a>
    
</body>
</html>