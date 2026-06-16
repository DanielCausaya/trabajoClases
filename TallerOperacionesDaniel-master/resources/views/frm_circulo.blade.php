<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Area Circulo</h1>
<form action="{{ route('operaciones.circulo') }}" method="POST">
    @csrf
    <h3>4) Área del círculo</h3>
    <label>Radio:</label>
    <input type="number" name="radio" step="any"><br>
    <button type="submit">Calcular</button>
</form>
