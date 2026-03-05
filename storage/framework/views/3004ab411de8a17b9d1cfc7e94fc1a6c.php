<html>  
   <head>
      <title>View Student Records</title>
   </head>  
   <body>
      <table border = 1>
         <tr>
            <td>Tài khoản</td>
            <td>Họ tên</td>
            <td>Địa chỉ</td>
            <td></td>
            <td></td>
         </tr>
         <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
         <tr>
            <td><?php echo e($user->user_username); ?></td>
            <td><?php echo e($user->user_fullname); ?></td>
            <td><?php echo e($user->user_address); ?></td>
            <td><a href="thong-tin-nguoi-dung/<?php echo e($user->user_id); ?>"><img src="<?php echo e(asset('admin/img/edit.png')); ?>" width='40'></a></td>
            <td><a href="xoa-nguoi-dung/<?php echo e($user->user_id); ?>"><img src="<?php echo e(asset('admin/img/delete.png')); ?>" width='40'></a></td>
         </tr>
         <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </table>
   </body>
</html>
<?php /**PATH D:\xampp\htdocs\laravel-tutorial\resources\views/admin/user_list.blade.php ENDPATH**/ ?>