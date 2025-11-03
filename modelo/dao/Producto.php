<?php
//activar el modo estricto de tipos
declare(strict_types=1);

require_once __DIR__ . '/Entidad.php';

/**
 * ========================================================
 * 👤 Clase Producto
 * Representa una fila de la tabla 'Producto'
 * ========================================================
 */
class Producto extends Entidad
{
    public string $id = '';
    public string $nombre  = '';
    private int $precio;

    
    public function getNombre(){
        return $nombre;
    }
    public function getPrecio(){
        return $precio;
    }
    public function getid(){
        return $id;
    }
    
    /*
        Array para guardar la información de los productos.
     */
    public function toArray(): array
    {
        return [
            'id'      => $this->getId(),
            'nombre'  => $this->nombre,
            'precio'  => $this->precio;
        ];
    }
}
