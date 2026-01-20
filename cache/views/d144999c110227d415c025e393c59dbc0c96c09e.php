

<?php $__env->startSection('content'); ?>

<h2>Student List</h2>
<a href="index.php?page=create">+ Add Student</a>

<?php if(isset($_GET['success'])): ?> <div class="success">Student added successfully!</div> <?php endif; ?>
<?php if(isset($_GET['updated'])): ?> <div class="success">Student updated successfully!</div> <?php endif; ?>
<?php if(isset($_GET['deleted'])): ?> <div class="success">Student deleted successfully!</div> <?php endif; ?>

<table>
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
</tr>

<?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($s['id']); ?></td>
    <td><?php echo e($s['name']); ?></td>
    <td><?php echo e($s['email']); ?></td>
    <td><?php echo e($s['course']); ?></td>
    <td>
        <a href="index.php?page=edit&id=<?php echo e($s['id']); ?>">Edit</a>
        <a href="index.php?page=delete&id=<?php echo e($s['id']); ?>">Delete</a>
    </td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\workshop8\app\views/students/index.blade.php ENDPATH**/ ?>