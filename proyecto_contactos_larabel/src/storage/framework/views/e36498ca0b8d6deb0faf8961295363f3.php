
    <h2>Registrarse</h2>

    <form action="<?php echo e(route('contactos.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

            <label >Nombre</label>
            <input type="text" name="nombre" class="form-control" id="nombre" >
  
        
            <label >email</label>
            <input type="text" name="email" class="form-control" id="nick">
      

        <button type="submit" >Crear Usuario</button>
        
    </form>

<?php /**PATH /var/www/resources/views/contactos/create.blade.php ENDPATH**/ ?>