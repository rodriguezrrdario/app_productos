<!DOCTYPE html>
<html lang="en">

<body>
    <h2 class='h2'>Detalles del producto a eliminar</h2>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>NOMBRE</th>
				<th>PRECIO</th>
                <th>STOCK</th>
                <th>CÓDIGO</th>
            </tr>
        </thead>
        <tbody>
                <tr>
                    <td><?php echo $unProducto->nombre; ?></td>
					<td class='item_centrado'>$<?php echo $unProducto->precio; ?></td>
                    <td class='item_centrado'><?php echo $unProducto->stock; ?></td>   					
                    <td class='item_centrado'><?php echo $unProducto->id; ?></td>
                </tr>
        </tbody>
    </table>

        <!-- Confirmar la eliminación -->
    <a href="<?php echo site_url('Productos/eliminar/'. $unProducto->id); ?>" method="POST"
        style="display:inline-block; padding:8px 16px; border:1px solid gray;">
        Eliminar
    </a>
            <!-- Volver al listado -->
    <a href="<?php echo site_url('Productos'); ?>"
        style="display:inline-block; padding:8px 16px; border:1px solid gray;">
        Cancelar
    </a>
</body>


</html>