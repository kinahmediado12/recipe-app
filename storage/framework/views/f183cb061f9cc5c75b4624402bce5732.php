<?php $__env->startSection('title', 'All Recipes'); ?>

<?php $__env->startSection('content'); ?>

    <!-- Page Hero -->
    <div class="page-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="bi bi-journal-richtext me-2"></i>Our Recipe Collection</h1>
                    <p class="mb-0">Browse, cook, and enjoy a growing library of delicious recipes.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="<?php echo e(route('recipes.create')); ?>" class="btn btn-light fw-semibold px-4 py-2 rounded-pill shadow-sm">
                        <i class="bi bi-plus-circle me-1"></i> Add New Recipe
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">

        <?php if($recipes->count() > 0): ?>
            <!-- Stats bar -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <p class="text-muted mb-0">
                    Showing <strong><?php echo e($recipes->firstItem()); ?>–<?php echo e($recipes->lastItem()); ?></strong>
                    of <strong><?php echo e($recipes->total()); ?></strong> recipes
                </p>
            </div>

            <div class="row g-4">
                <?php $__currentLoopData = $recipes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $recipe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-sm-6 col-lg-4">
                        <div class="recipe-card card">
                            
                            <?php if($recipe->image): ?>
                                <img src="<?php echo e(asset('storage/' . $recipe->image)); ?>"
                                     alt="<?php echo e($recipe->title); ?>"
                                     class="card-img-top">
                            <?php else: ?>
                                <div class="card-img-placeholder">🍲</div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column">
                                <span class="badge-recipe mb-2 align-self-start">
                                    <i class="bi bi-clock me-1"></i>
                                    <?php echo e($recipe->created_at->format('M d, Y')); ?>

                                </span>
                                <h5 class="card-title mb-2"><?php echo e($recipe->title); ?></h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?php echo e(Str::limit($recipe->description, 90)); ?>

                                </p>

                                <div class="d-flex gap-2 mt-3">
                                    <a href="<?php echo e(route('recipes.show', $recipe)); ?>"
                                       class="btn btn-sm btn-brand flex-fill">
                                        <i class="bi bi-eye me-1"></i> View
                                    </a>
                                    <a href="<?php echo e(route('recipes.edit', $recipe)); ?>"
                                       class="btn btn-sm btn-brand-outline">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="<?php echo e(route('recipes.destroy', $recipe)); ?>"
                                          method="POST"
                                          onsubmit="return confirm('Delete \'<?php echo e(addslashes($recipe->title)); ?>\'? This cannot be undone.')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                <?php echo e($recipes->links()); ?>

            </div>

        <?php else: ?>
            <!-- Empty state -->
            <div class="text-center py-5 my-4">
                <div style="font-size: 5rem; opacity: .4;">🍽️</div>
                <h3 class="mt-3 fw-semibold" style="color: var(--brand-dark)">No recipes yet</h3>
                <p class="text-muted">Be the first to add a delicious recipe to the collection!</p>
                <a href="<?php echo e(route('recipes.create')); ?>" class="btn btn-brand px-5 py-2 mt-2 rounded-pill">
                    <i class="bi bi-plus-circle me-1"></i> Create First Recipe
                </a>
            </div>
        <?php endif; ?>

    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\recipe-app\resources\views/recipes/index.blade.php ENDPATH**/ ?>