<!DOCTYPE html>
<html lang="en">
<head>
    <title>MEDICINE PDF</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #000000;
            padding: 10px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Medicine List</h1>
    </header>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Medicine Name</th>
                <th>Generic Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Expiration Date</th>
                <th>Expiration Status</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($medicines as $med)
                <tr>
                    <td>{{ $med->id }}</td>
                    <td>{{ $med->medicine_name }}</td>
                    <td>{{ $med->generic_name }}</td>
                    <td>{{ $med->category }}</td>
                    <td>{{ $med->quantity }}</td>
                    <td>{{ $med->exp_date }}</td>
                    <td>{{ $med->exp_status }}</td>
                    <td>{{ $med->price }}</td>
                    </tr>
            @empty
                <tr><td>No data.</td></tr>
            @endforelse  
        </tbody>
    </table>
</body>
</html>