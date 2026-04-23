<?php $__env->startSection('title', 'Edit: ' . $recipe->title); ?>

<?php $__env->startSection('content'); ?>

    <div class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2" style="--bs-breadcrumb-divider-color: rgba(255,255,255,.5)">
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('recipes.index')); ?>" class="text-white-50 text-decoration-none">All Recipes</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="<?php echo e(route('recipes.show', $recipe)); ?>" class="text-white-50 text-decoration-none">
                            <?php echo e(Str::limit($recipe->title, 30)); ?>

                        </a>
                    </li>
                    <li class="breadcrumb-item active text-white">Edit</li>
                </ol>
            </nav>
            <h1><i class="bi bi-pencil-fill me-2"></i>Edit Recipe</h1>
            <p class="mb-0 opacity-75">Update the details for "<?php echo e($recipe->title); ?>".</p>
        </div>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-3" role="alert">
                        <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="form-card">
                    <form action="<?php echo e(route('recipes.update', $recipe)); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="bi bi-card-heading me-1"></i> Recipe Title <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('title', $recipe->title)); ?>"
                                   maxlength="255"
                                   required>
                            <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="bi bi-text-paragraph me-1"></i> Description <span class="text-danger">*</span>
                            </label>
                            <textarea id="description"
                                      name="description"
                                      class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                      maxlength="1000"
                                      rows="3"><?php echo e(old('description', $recipe->description)); ?></textarea>
                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Ingredients -->
                        <div class="mb-4">
                            <label for="ingredients" class="form-label">
                                <i class="bi bi-basket me-1"></i> Ingredients <span class="text-danger">*</span>
                            </label>
                            <textarea id="ingredients"
                                      name="ingredients"
                                      class="form-control <?php $__errorArgs = ['ingredients'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                      rows="6"><?php echo e(old('ingredients', $recipe->ingredients)); ?></textarea>
                            <?php $__errorArgs = ['ingredients'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">Enter one ingredient per line.</div>
                        </div>

                        <!-- Steps -->
                        <div class="mb-4">
                            <label for="steps" class="form-label">
                                <i class="bi bi-list-ol me-1"></i> Cooking Steps <span class="text-danger">*</span>
                            </label>
                            <textarea id="steps"
                                      name="steps"
                                      class="form-control <?php $__errorArgs = ['steps'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                      rows="7"><?php echo e(old('steps', $recipe->steps)); ?></textarea>
                            <?php $__errorArgs = ['steps'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">Enter one step per line.</div>
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="image" class="form-label">
                                <i class="bi bi-image me-1"></i> Recipe Image
                            </label>

                            <?php if($recipe->image): ?>
                                <div class="mb-3">
                                    <p class="form-label small mb-2 text-muted">Current image:</p>
                                    <img src="<?php echo e(asset('storage/' . $recipe->image)); ?>"
                                         alt="<?php echo e($recipe->title); ?>"
                                         id="imagePreview"
                                         style="max-height:200px; border-radius:12px; object-fit:cover; border:2px dashed var(--brand-accent); padding:4px;">
                                </div>
                            <?php endif; ?>

                            <input type="file"
                                   id="imageInput"
                                   name="image"
                                   class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   accept=".jpg,.jpeg,.png"
                                   onchange="previewImage(event)">
                            <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <div class="form-text">
                                Upload a new image to replace the current one. JPG or PNG, max 2MB.
                                Leave blank to keep the existing image.
                            </div>

                            <?php if(!$recipe->image): ?>
                                <div id="previewContainer" class="mt-3 d-none">
                                    <p class="form-label small mb-1">Preview:</p>
                                    <img id="imagePreview" src="" alt="Image preview"
                                         style="max-height:200px; border-radius:12px; object-fit:cover; border:2px dashed var(--brand-accent); padding:4px;">
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Submit -->
                        <div class="d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-brand px-5 py-2 fw-semibold">
                                <i class="bi bi-save me-1"></i> Update Recipe
                            </button>
                            <a href="<?php echo e(route('recipes.show', $recipe)); ?>" class="btn btn-brand-outline px-4 py-2">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function previewImage(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('imagePreview');
    const container = document.getElementById('previewContainer');

    if (file && preview) {
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            if (container) container.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\recipe-app\resources\views/recipes/edit.blade.php ENDPATH**/ ?>