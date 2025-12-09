<?php
include '../Datos/Conexion.php';
include '../Datos/Producto.php';

$r = new Producto();
if($_POST){
    $accion = $_POST['metodo'];
    unset($_POST['metodo']);
    call_user_func([$r,$accion],(object) $_POST);
    header('location:index.php');
}
$producto = $r->encontrar($_GET['id'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $_GET['id'] ?? 0; ?>">
        <input type="hidden" name="metodo" value="<?php echo $_GET['metodo'] ?? "crear"?>">
        Nombre
        <input type="text" name="nombre" value="<?php echo $producto?->nombre;?>">
        <br>
        Precio
        <input type="text" name="precio" id="" value="<?php echo $producto?->precio;?>">
        <br>
        Stock
        <input type="text" name="stock" id="" value="<?php echo $producto?->stock;?>">
        <br>
        Descripcion
        <input type="text" name="descripcion" id="" value="<?php echo $producto?->descripcion;?>">
        <br>
        <input type="submit" value="<?php echo $_GET['metodo'] ?? 'crear';?>">
    </form>
</body>
</html>