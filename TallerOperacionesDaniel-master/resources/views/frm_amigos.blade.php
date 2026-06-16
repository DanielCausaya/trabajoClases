<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<h1>Amigos</h1>
<form action="{{ route('operaciones.amigos') }}" method="POST">
    @csrf
    <h3>7) Verificar si dos números son amigos</h3>
    <label>Número 1:</label>
    <input type="number" name="numero1"><br>
    <label>Número 2:</label>
    <input type="number" name="numero2"><br>
    <button type="submit">Verificar</button>
</form>
