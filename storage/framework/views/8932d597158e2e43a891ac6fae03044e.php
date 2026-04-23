<?php $__env->startSection('title', $recipe->title); ?>

<?php $__env->startSection('content'); ?>

    <div class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2" style="--bs-breadcrumb-divider-color: rgba(255,255,255,.5)">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('recipes.index')); ?>" class="text-white-50 text-decoration-none">
                            All Recipes
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-white"><?php echo e(Str::limit($recipe->title, 40)); ?></li>
                </ol>
            </nav>
            <h1><?php echo e($recipe->title); ?></h1>
            <p class="mb-0 opacity-75">
                <i class="bi bi-calendar3 me-1"></i>
                Added <?php echo e($recipe->created_at->format('F d, Y')); ?>

            </p>
        </div>
    </div>

    <div class="container py-5">
        <div class="row g-5">

            <!-- Left: Image + Actions -->
            <div class="col-lg-5">
                <?php if($recipe->image): ?>
                    <img src="<?php echo e(asset('storage/' . $recipe->image)); ?>"
                         alt="<?php echo e($recipe->title); ?>"
                         class="show-hero-img w-100 mb-4">
                <?php else: ?>
                    <div class="rounded-4 d-flex align-items-center justify-content-center mb-4"
                         style="height:320px; background: linear-gradient(135deg,#d8f3dc,#b7e4c7); font-size:5rem;">
                        🍲
                    </div>
                <?php endif; ?>

                <!-- Action buttons -->
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('recipes.edit', $recipe)); ?>"
                       class="btn btn-brand flex-fill py-2">
                        <i class="bi bi-pencil-fill me-1"></i> Edit Recipe
                    </a>
                    <form action="<?php echo e(route('recipes.destroy', $recipe)); ?>"
                          method="POST"
                          onsubmit="return confirm('Permanently delete this recipe?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-outline-danger py-2 px-3">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </form>
                    <a href="<?php echo e(route('recipes.index')); ?>" class="btn btn-brand-outline py-2 px-3">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                </div>
            </div>

            <!-- Right: Recipe details -->
            <div class="col-lg-7">

                <!-- Description -->
                <div class="mb-4">
                    <h4 class="section-title mb-2">
                        <i class="bi bi-info-circle-fill me-2" style="color:var(--brand-accent)"></i>About
                    </h4>
                    <p class="text-muted lh-lg"><?php echo e($recipe->description); ?></p>
                </div>

                <hr class="my-4" style="border-color:#d8f3dc">

                <!-- Ingredients -->
                <div class="mb-4">
                    <h4 class="section-title mb-3">
                        <i class="bi bi-basket-fill me-2" style="color:var(--brand-warm)"></i>Ingredients
                    </h4>
                    <ul class="ingredient-list list-unstyled ps-1">
                        <?php $__currentLoopData = array_filter(explode("\n", $recipe->ingredients)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ingredient): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="d-flex align-items-start gap-2">
                                <span class="mt-1" style="color:var(--brand-primary)">✔</span>
                                <span><?php echo e(trim($ingredient)); ?></span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>

                <hr class="my-4" style="border-color:#d8f3dc">

                <!-- Steps -->
                <div>
                    <h4 class="section-title mb-3">
                        <i class="bi bi-list-ol me-2" style="color:var(--brand-primary)"></i>Instructions
                    </h4>
                    <ol class="steps-list ps-3">
                        <?php $__currentLoopData = array_filter(explode("\n", $recipe->steps)); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="mb-2"><?php echo e(trim($step)); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ol>
                </div>

            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\recipe-app\resources\views/recipes/show.blade.php ENDPATH**/ ?>