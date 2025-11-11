<?php $__env->startSection('title'); ?>
<title><?php echo e(__('admin.Privacy Policy')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('admin-content'); ?>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1><?php echo e(__('admin.Privacy Policy')); ?></h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('admin.Dashboard')); ?></a></div>
              <div class="breadcrumb-item"><?php echo e(__('admin.Privacy Policy')); ?></div>
            </div>
          </div>

          <div class="section-body">
            <div class="row mt-4 ">
                <div class="col-12">
                  <div class="card">
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.privacy-policy.update',$privacyPolicy->id)); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>

                            <input type="hidden" name="lang_code" value="<?php echo e(request()->get('lang_code')); ?>">

                            <div class="row">
                                <div class="form-group col-12">
                                    <label><?php echo e(__('admin.Privacy Policy')); ?><span class="text-danger">*</span></label>
                                    <textarea name="privacy_policy" cols="30" rows="10" class="summernote"><?php echo $privacy_policy_language->privacy_policy; ?></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <button class="btn btn-primary"><?php echo e(__('admin.Update')); ?></button>
                                </div>
                            </div>
                        </form>
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\digimon\resources\views/admin/privacy_policy.blade.php ENDPATH**/ ?>