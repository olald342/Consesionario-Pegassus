<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/modelos/Categoria.php';
require_once __DIR__ . '/../src/modelos/Producto.php';

$perifericos = new Categoria('Perifericos');
$audio = new Categoria('Audio');

echo $perifericos->obtenerNombre() . '<br>';
echo $audio->obtenerNombre() . '<br> ------------------<br>';

#$intento = new Producto(1, 'Pegassu Sec 9', new Categoria('Copue'), 10999999,'Text',25,'img.png');

$Auto = Producto::desdeArreglo([
    'id' => 1,
    'nombre' => 'Pegassu Sec 9',
    'categoria' => 'Coupe',
    'precio' => '10999999.00',
    'descripcion' => 'Auto rapido',
    'stock' => 5,
    'imagen' =>'https://placehold.co/200x150?text=Pegassu Sec9'
]);

echo $Auto->obtenerNombre(). '('.$Auto->obtenerCategoria()->obtenerNombre().') y cuesta '.$Auto->obtenerPrecioFormateado().'<br>';
echo $Auto->estaDisponible() ? 'Existe producto' : 'Agotado' ;
?>