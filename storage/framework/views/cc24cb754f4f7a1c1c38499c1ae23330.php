

<?php $__env->startSection('title', 'Fitness Programs'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .program-card {
        background: #100a44ea;
        border: 1px solid #333;
        border-radius: 12px;
        transition: 0.3s;
    }

    .program-card:hover {
        transform: translateY(-7px);
        border-color: #745a5c;
    }

    .first-program {
        border: 2px solid #00ffff;
        box-shadow: 0 0 15px rgba(230, 57, 70, 0.25);
    }

    .last-program {
        border: 2px solid #00ffff;
        box-shadow: 0 0 15px rgba(212, 175, 55, 0.2);
    }
</style>

<div class="container-fluid px-4 py-5">

    <h1 class="text-center text-danger mb-5">Our Fitness Programs</h1>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5 g-3">

        <?php $__empty_1 = true; $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <div class="col">
            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'card p-3 h-100 program-card',
                'first-program' => $loop->first,
                'last-program' => $loop->last
            ]); ?>">

                <h5 class="text-secondary">
                    Program #<?php echo e($loop->iteration); ?>

                </h5>

                <h3 class="text-danger mt-3"><?php echo e($program['name']); ?></h3>

                <p>Category: <?php echo e($program['category']); ?></p>
                <p>Duration: <?php echo e($program['duration']); ?></p>
                <p>Price: $<?php echo e($program['price']); ?></p>

                <?php if($program['price'] < 50): ?>
                    <span class="badge bg-warning text-dark mb-3">Special Offer</span>
                <?php endif; ?>

                <a href="<?php echo e(route('programs.show', $id)); ?>"
                   class="btn btn-red mt-auto">
                    View Details
                </a>

            </div>
        </div>

        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <div class="col-12 text-center">
            <h4>No programs available at the moment.</h4>
        </div>

        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\dk-gym\resources\views/programs/index.blade.php ENDPATH**/ ?>