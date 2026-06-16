
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Division</h1>
<form action="{{ route('operaciones.dividir') }}" method="POST">
    @csrf
    <h3>1) División</h3>
    <label>Dividendo:</label>
    <input type="number" name="dividendo" step="any"><br>
    <label>Divisor:</label>
    <input type="number" name="divisor" step="any"><br>
    <button type="submit">Dividir</button>
</form>
