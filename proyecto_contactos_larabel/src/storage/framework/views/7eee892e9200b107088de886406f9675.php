
    <?php if($contactos->isEmpty()): ?>
    <p>No hay contactos disponibles.</p>
<?php else: ?>
    <?php $__currentLoopData = $contactos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contacto): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <p>(<?php echo e($contacto->nombre); ?>) - <?php echo e($contacto->email); ?></p>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

<?php /**PATH /var/www/resources/views/contactos/index.blade.php ENDPATH**/ ?>