<!DOCTYPE html>
<html lang="en">
<head>
    <title>MEDICINE PDF</title>
</head>
<body>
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