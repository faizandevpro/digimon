<?php $__env->startSection('title'); ?>
<title><?php echo e(__('admin.Email Template')); ?></title>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('admin-content'); ?>
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-header">
            <h1><?php echo e(__('admin.Edit Email Template')); ?></h1>
            <div class="section-header-breadcrumb">
              <div class="breadcrumb-item active"><a href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('admin.Dashboard')); ?></a></div>
              <div class="breadcrumb-item active"><a href="<?php echo e(route('admin.email-template')); ?>"><?php echo e(__('admin.Email Template')); ?></a></div>
              <div class="breadcrumb-item"><?php echo e(__('admin.Edit Email Template')); ?></div>
            </div>
          </div>

        <div class="section-body">
            <a href="<?php echo e(route('admin.email-template')); ?>" class="btn btn-primary"><i class="fas fa-list"></i> <?php echo e(__('admin.Email Template')); ?></a>
            <div class="row mt-4">
                <?php if($template->id != 3): ?>
                    <div class="col">
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-bordered">
                                    <thead>
                                        <th><?php echo e(__('admin.Variable')); ?></th>
                                        <th><?php echo e(__('admin.Meaning')); ?></th>
                                    </thead>
                                    <tbody>
                                        <?php if($template->id == 1): ?>
                                            <tr>
                                                <?php
                                                    $name="{{name}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.User Name')); ?></td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($template->id == 2): ?>
                                            <tr>
                                                <?php
                                                    $name="{{name}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.User Name')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $email="{{email}}";
                                                ?>
                                                <td><?php echo e($email); ?></td>
                                                <td><?php echo e(__('admin.User Email')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $phone="{{phone}}";
                                                ?>
                                                <td><?php echo e($phone); ?></td>
                                                <td><?php echo e(__('admin.User Phone')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $subject="{{subject}}";
                                                ?>
                                                <td><?php echo e($subject); ?></td>
                                                <td><?php echo e(__('admin.User Subject')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $message="{{message}}";
                                                ?>
                                                <td><?php echo e($message); ?></td>
                                                <td><?php echo e(__('admin.Message')); ?></td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($template->id == 4): ?>
                                            <tr>
                                                <?php
                                                    $name="{{user_name}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.User Name')); ?></td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($template->id == 5): ?>
                                            <tr>
                                                <?php
                                                    $name="{{seller_name}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Seller Name')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $method="{{withdraw_method}}";
                                                ?>
                                                <td><?php echo e($method); ?></td>
                                                <td><?php echo e(__('admin.Withdraw method')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $total_amount="{{total_amount}}";
                                                ?>
                                                <td><?php echo e($total_amount); ?></td>
                                                <td><?php echo e(__('admin.Total amount')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $withdraw_charge="{{withdraw_charge}}";
                                                ?>
                                                <td><?php echo e($withdraw_charge); ?></td>
                                                <td><?php echo e(__('admin.Withdraw Charge')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $withdraw_amount="{{withdraw_amount}}";
                                                ?>
                                                <td><?php echo e($withdraw_amount); ?></td>
                                                <td><?php echo e(__('admin.Withdraw amount')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $approval_date="{{approval_date}}";
                                                ?>
                                                <td><?php echo e($approval_date); ?></td>
                                                <td><?php echo e(__('admin.Approval Date')); ?></td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($template->id == 6): ?>
                                            <tr>
                                                <?php
                                                    $name="{{user_name}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.User Name')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $total_amount="{{total_amount}}";
                                                ?>
                                                <td><?php echo e($total_amount); ?></td>
                                                <td><?php echo e(__('admin.Total amount')); ?></td>
                                            </tr>
                                            <tr>
                                                <?php
                                                    $payment_method="{{payment_method}}";
                                                ?>
                                                <td><?php echo e($payment_method); ?></td>
                                                <td><?php echo e(__('admin.Payment Method')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $payment_status="{{payment_status}}";
                                                ?>
                                                <td><?php echo e($payment_status); ?></td>
                                                <td><?php echo e(__('admin.Payment Status')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $order_status="{{order_status}}";
                                                ?>
                                                <td><?php echo e($order_status); ?></td>
                                                <td><?php echo e(__('admin.Order Status')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $order_date="{{order_date}}";
                                                ?>
                                                <td><?php echo e($order_date); ?></td>
                                                <td><?php echo e(__('admin.Order Date')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $order_detail="{{order_detail}}";
                                                ?>
                                                <td><?php echo e($order_detail); ?></td>
                                                <td><?php echo e(__('admin.Order Detail')); ?></td>
                                            </tr>
                                        <?php endif; ?>


                                        <?php if($template->id == 8): ?>
                                            <tr>
                                                <?php
                                                    $name="{{name}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Client Name')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $name="{{order_id}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Order Id')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $name="{{amount}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Total Amount')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $name="{{schedule_date}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Schedule Date')); ?></td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($template->id == 9): ?>
                                            <tr>
                                                <?php
                                                    $name="{{name}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Provider Name')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $name="{{order_id}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Order Id')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $name="{{amount}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Total Amount')); ?></td>
                                            </tr>

                                            <tr>
                                                <?php
                                                    $name="{{schedule_date}}";
                                                ?>
                                                <td><?php echo e($name); ?></td>
                                                <td><?php echo e(__('admin.Schedule Date')); ?></td>
                                            </tr>
                                        <?php endif; ?>

                                        <?php if($template->id == 12): ?>
                                            <tr>
                                                <?php
                                                    $message="{{message}}";
                                                ?>
                                                <td><?php echo e($message); ?></td>
                                                <td><?php echo e(__('admin.User message')); ?></td>
                                            </tr>
                                        <?php endif; ?>



                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

          <div class="section-body">
            <div class="row mt-4">
                <div class="col">
                  <div class="card">
                    <div class="card-body">
                        <form action="<?php echo e(route('admin.update-email-template',$template->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PUT'); ?>
                            <div class="form-group">
                                <label for=""><?php echo e(__('admin.Subject')); ?> <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" value="<?php echo e($template->subject); ?>" name="subject">
                            </div>
                            <div class="form-group">
                                <label for=""><?php echo e(__('admin.Description')); ?> <span class="text-danger">*</span></label>
                                <textarea name="description" cols="30" rows="10" class="form-control summernote"><?php echo e($template->description); ?></textarea>
                            </div>
                            <button class="btn btn-success" type="submit"><?php echo e(__('admin.Update')); ?></button>
                        </form>
                    </div>
                  </div>
                </div>
          </div>
        </section>
      </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.master_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\digimon\resources\views/admin/edit_email_template.blade.php ENDPATH**/ ?>