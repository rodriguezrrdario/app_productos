<?php
class Productos_model extends CI_Model {
    function __construct(){
        parent::__construct();
    }

    // Método del controlador que lee todos los productos de la BdD y llama a una vista para mostrar
    public function obtener_productos(){
                 
        $this->db->select('*');                 // Seleccionamos todos los campos de los productos        
        $this->db->from('tablaProductos');      // Indicamos la tabla que vamos a consultar        
        $consulta = $this->db->get();           // Ejecutamos la consulta SQL
        
        $resultado = $consulta->result();       // Recuperamos y convertimos los registros en un array de objetos        
        return $resultado;                      // Devolvemos los resultados al controlador
    }

    // Método del controlador que buscar un producto según el ID y muestra la vista "Detalles del producto"
    public function buscar_producto($id){
         
        $this->db->select('*');                 // Seleccionamos todos los campos de los productos        
        $this->db->from('tablaProductos');      // Indicamos la tabla que vamos a consultar        
        $this->db->where('id', $id);            // Filtro de busqueda
        $consulta = $this->db->get();           // Ejecutamos la consulta SQL
        
        $resultado = $consulta->row();          // Recuperamos un solo objeto
        return $resultado;                      // Devolvemos los resultados al controlador
    }

    public function insertar ($productoNuevo){                  
        return $this->db->insert('tablaProductos', $productoNuevo);
    }

    public function eliminar($id) {
        $this->db->where('id', $id);
        return $this->db->delete('tablaProductos');
    }
}
?>
