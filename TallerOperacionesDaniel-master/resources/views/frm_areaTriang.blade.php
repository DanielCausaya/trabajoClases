<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Area Triangulo</h1>
<form action="{{ route('operaciones.triangulo') }}" method="POST">
    @csrf
    <h3>3) Área de un triángulo</h3>
    <label>Base:</label>
    <input type="number" name="base" step="any"><br>
    <label>Altura:</label>
    <input type="number" name="altura" step="any"><br>
    <button type="submit">Calcular</button>
</form>
