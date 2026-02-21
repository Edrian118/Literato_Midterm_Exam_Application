<!DOCTYPE html>
<html>
<head>
    <title>Movie Products</title>
    <style>
        body { font-family: Arial; text-align: center; }
        table {
            margin: auto;
            border-collapse: collapse;
            width: 70%;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Movie Product List</h2>

    <table>
        <tr>
            <th>Title</th>
            <th>Type</th>
        
        </tr>

        @foreach ($products as $product)
        <tr>
            <td>{{ $product['title'] }}</td>
            <td>{{ $product['type'] }}</td>
        
        </tr>
        @endforeach

    </table>

</body>
</html>