<!DOCTYPE html>
<html lang="en">

<body>
    <h2 class='h2'>Agregar producto nuevo</h2>
        <form action="<?php echo site_url('Productos/nuevo'); ?>" method="POST">
        <div>
            <label for="nombre">Ingresar nombre del producto:</label>
            <input name="nombre" id="nombre" required unique
                   value="<?php echo set_value('nombre'); ?>">
        </div>
        <br>        
        <div>
            <label for="precio">Ingresar precio (C/U):</label>
            <input type="number" name="precio" id="precio" required
                   value="<?php echo set_value('precio'); ?>">
        </div>
        <br>
		<div>
            <label for="stock">Stock a ingresar:</label>
        	<input type="number" name="stock" id="stock" required
                   value="<?php echo set_value('stock'); ?>">
        </div>
        <br>
        <button type="submit">Guardar</button>
    </form>

    <?php echo validation_errors('<p;">', '</p>'); ?>

    <?php if($this->session->flashdata('mensaje')):?>
        <p class='success'><?php echo $this->session->flashdata('mensaje')?></p>
    <?php endif; ?>



    <!-- botón Volver -->
    <br>
    <a href="<?php echo site_url('Productos'); ?>"
        style="display:inline-block; padding:8px 16px; border:1px solid gray;">
        Volver
    </a>
</body>
</html>