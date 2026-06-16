
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Factorial</h1>
<form action="{{ route('operaciones.factorial') }}" method="POST">
    @csrf
    <h3>5) Factorial de un número</h3>
    <label>Número:</label>
    <input type="number" name="numero"><br>
    <button type="submit">Calcular</button>
</form>
