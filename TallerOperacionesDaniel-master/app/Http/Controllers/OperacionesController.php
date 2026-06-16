
<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    public function dividir(Request $request)
    {
        $resultado = $request->dividendo / $request->divisor;
        return "El resultado de la división es: $resultado";
    }

    public function cuadratica(Request $request)
    {
        $a = $request->a;
        $b = $request->b;
        $c = $request->c;
        $discriminante = pow($b, 2) - 4 * $a * $c;
        if ($discriminante < 0) {
            return "No tiene soluciones reales.";
        }
        $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
        $x2 = (-$b - sqrt($discriminante)) / (2 * $a);
        return "Las soluciones son x1 = $x1 y x2 = $x2";
    }

    public function triangulo(Request $request)
    {
        $area = ($request->base * $request->altura) / 2;
        return "El área del triángulo es: $area";
    }

    public function circulo(Request $request)
    {
        $area = pi() * pow($request->radio, 2);
        return "El área del círculo es: $area";
    }

    public function factorial(Request $request)
    {
        $n = $request->numero;
        $factorial = 1;
        for ($i = 1; $i <= $n; $i++) {
            $factorial *= $i;
        }
        return "El factorial de $n es: $factorial";
    }

    public function primo(Request $request)
    {
        $n = $request->numero;
        if ($n < 2) return "$n no es primo.";
        for ($i = 2; $i <= sqrt($n); $i++) {
            if ($n % $i == 0) return "$n no es primo.";
        }
        return "$n es primo.";
    }

    public function amigos(Request $request)
    {
        $a = $request->numero1;
        $b = $request->numero2;

        $sumA = 0;
        $sumB = 0;

        for ($i = 1; $i < $a; $i++) {
            if ($a % $i == 0) $sumA += $i;
        }

        for ($i = 1; $i < $b; $i++) {
            if ($b % $i == 0) $sumB += $i;
        }

        if ($sumA == $b && $sumB == $a) {
            return "$a y $b son números amigos.";
        } else {
            return "$a y $b no son números amigos.";
        }
    }
}



