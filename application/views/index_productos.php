<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>app Stock de Productos</title>
</head>

<body>
    <h2 class='h2'>
        <a href="<?php echo site_url('Productos'); ?>">
        Listado de productos</a>
    </h2>
        <a href="<?php echo site_url('Productos/nuevo/');  ?>">
        AGREGAR PRODUCTO
    </a>

    <?php echo validation_errors('<p>', '</p>'); ?>

    <!-- <?php if($this->session->flashdata('mensaje')):?>
        <p class='success'><?php echo$this->session->flashdata('mensaje')?></p>
    <?php endif; ?> -->



    <table border="1" cellpadding="6" cellspacing="0" margin-top: 30px>
        <thead>
            <tr>
                <th>CÓDIGO</th>
                <th>NOMBRE DEL PRODUCTO</th>
                <th>OPERACIONES</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($productos as $producto):  ?>
                <tr>
                    <td class='item_centrado'>
                        <?php echo $producto->id; ?>
                    </td>
                    <td>
                        <?php echo $producto->nombre; ?>
                    </td>
   					<td class='item_centrado'>  
						<a href="<?php echo site_url('Productos/detalle/' . $producto->id);  ?>">
							Detalle</a>
                        <a href="<?php echo site_url('Productos/producto_a_eliminar/' . $producto->id);  ?>">
							Eliminar</a>
					</td>
                    
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table> 
</body>
</html>