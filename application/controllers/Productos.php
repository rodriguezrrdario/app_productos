<?php
defined('BASEPATH') OR exit('No direct script access allowed');


// Controlador que lee los productos de la base de datos
// y llama a una vista que lista los mismos por pantalla 

	//  Desde este controlador (Index_productos)
	//  se llama a la vista (index_productos)
	//  que es la que genera el listado y los muestra.
	//  Se nombran igual, salvo la 1° letra en mayúscula
class Productos extends CI_Controller {
	public function __construct(){
        parent::__construct();
		$this->load->view('header');                   // Encabezado
		$this->load->model('Productos_model');             // Cargamos el modelo productos_model
        $this->load->library('form_validation');

    }


	public function index() {

		$productos = $this->Productos_model->obtener_productos();  // Obtenemos los productos desde el modelo
		
		$parametros = array(); 		  // Creamos el array de parámetros y preparamos los datos para la vista
	
		$parametros["productos"] = $productos;   			// Asignamos los productos a una clave del array

		$this->load->view('index_productos', $parametros);  // Cargamos la vista y le enviamos los parámetros
		
		$this->load->view('footer');
	}


	public function detalle($id) {
		$unProducto = $this->Productos_model->buscar_producto((int)$id);  // Obtenemos los productos desde el modelo
		
		$parametros = array(); 		  // Creamos el array de parámetros y preparamos los datos para la vista
	
		$parametros["unProducto"] = $unProducto;   			// Asignamos elo producto a una clave del array

		$this->load->view('producto_detalle', $parametros);  // Cargamos la vista y le enviamos los parámetros
	}


	//Se va a ejecutar cuando se haga un POST desde la VISTA  /productos/agregar
    public function nuevo (){
        //Reglas de validacion
        $this->form_validation->set_rules('nombre', 'Nombre', //1° name del html, 2° el texto que muestra si hay error
			'required|trim|max_length[100]',				  // la validación en sí
			array('required'=>'El campo %s es obligatorio')	  // acá muestra el texto con el %s
		);
		
		$this->form_validation->set_rules('precio', 'Precio',
			'required|trim|numeric|greater_than[0]',
			array('required'=>'El campo %s es obligatorio')
		);

		$this->form_validation->set_rules('stock', 'Stock',
			'required|trim|numeric|greater_than[0]',
			array('required'=>'El campo %s es obligatorio')
		);
        
       
        if($this->form_validation->run() === FALSE){  		  // Si algun campo falla mostramos la vista index
			$this->load->view('producto_nuevo');
            return;
        }
		else{
			$nuevo_producto = array(							  // Si todo está bien, asigna lo ingresado en el input a una variable
				'nombre' => $this->input->post('nombre', TRUE),
				'precio' => $this->input->post('precio', TRUE),
				'stock' => $this->input->post('stock', TRUE)
			);

			$this->Productos_model->insertar($nuevo_producto);

			$this->session->set_flashdata('mensaje', 'Producto guardado correctamente.');
			redirect('productos/nuevo');
		}
	}


	public function producto_a_eliminar($id = NULL) {
		$unProducto = $this->Productos_model->buscar_producto((int)$id);     // Busca el producto
		
		$parametros = array(); 		  // Creamos el array de parámetros y preparamos los datos para la vista
	
		$parametros["unProducto"] = $unProducto; 

		$this->load->view('producto_eliminar', $parametros);       // Muestra la vista de confirmación
}


	public function eliminar($id = NULL) {
		$this->Productos_model->buscar_producto((int)$id);  

		$this->Productos_model->eliminar((int)$id);
		$this->session->set_flashdata('mensaje', 'Producto eliminado correctamente.');

		redirect('Productos');
	}

	public function acerca_de() {                 
		$this->load->view('acerca_de');           	        
	}
}