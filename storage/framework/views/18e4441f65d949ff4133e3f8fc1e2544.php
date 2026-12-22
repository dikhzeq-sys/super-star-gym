

<?php $__env->startSection('title', '404 - Page Not Found'); ?>

<?php $__env->startSection('content'); ?>

<div class="container text-center py-5">
    <h1 class="display-1 text-danger fw-bold">404</h1>

    <h2>Page Not Found!</h2>

    <p class="mt-3">Sorry, the page you are looking for is not available.</p>

    <a href="<?php echo e(route('home')); ?>" class="btn btn-red mt-3">
        Back to Home
    </a>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\dk-gym\resources\views/errors/404.blade.php ENDPATH**/ ?>