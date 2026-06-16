
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Cuadratica</h1>
<form action="{{ route('operaciones.cuadratica') }}" method="POST">
    @csrf
    <h3>2) Fórmula cuadrática</h3>
    <label>a:</label>
    <input type="number" name="a" step="any"><br>
    <label>b:</label>
    <input type="number" name="b" step="any"><br>
    <label>c:</label>
    <input type="number" name="c" step="any"><br>
    <button type="submit">Calcular</button>
</form>
