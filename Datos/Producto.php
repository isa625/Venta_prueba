<?php

final class Producto extends Conexion
{
    public function encontrar(int $id)
    {
        $sql = "SELECT id,nombre,precio,stock,descripcion FROM producto WHERE id=$id";
        $result = $this->cnx->query($sql);
        return $result->fetch_object();
    }

    public function listar()
    {
        $sql = "SELECT id,nombre,precio,stock,descripcion FROM producto";
        $result = $this->cnx->query($sql);
        $listado = [];
        while ($producto = $result->fetch_object()) {
            $listado[] = $producto;
        }
        return $listado;
    }

    public function crear(object $info)
    {
        $sql = "INSERT INTO producto(nombre,precio,stock,descripcion) VALUES 
        (
            '$info->nombre',
             $info->precio,
             $info->stock,
            '$info->descripcion'
        )";
        $result = $this->cnx->query($sql);
    }

    public function actualizar(object $info)
    {
        $sql = "UPDATE producto SET
        nombre ='$info->nombre',
        precio = $info->precio,
        stock = $info->stock,
        descripcion = '$info->descripcion'
        WHERE id=$info->id";
        $result = $this->cnx->query($sql);
        return $this->cnx->affected_rows;
    }

    public function eliminar(object $info)
    {
        $sql = "DELETE FROM producto WHERE id=$info->id";
        $result = $this->cnx->query($sql);
        return $this->cnx->affected_rows;
    }
}
