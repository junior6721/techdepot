<?php $__env->startSection('title', 'Mes notifications — TechDepot'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
            <p class="text-sm text-gray-500 mt-1"><?php echo e($unreadCount); ?> non lue(s)</p>
        </div>
        <?php if($unreadCount > 0): ?>
        <form method="POST" action="<?php echo e(route('notifications.readAll')); ?>">
            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
            <button class="text-sm text-primary-600 hover:text-primary-700 font-medium">Tout marquer comme lu</button>
        </form>
        <?php endif; ?>
    </div>

    <?php if(session('success')): ?>
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card p-4 flex items-start gap-4 <?php echo e(!$notification->is_read ? 'border-l-4 border-primary-500' : ''); ?>">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 <?php echo e($notification->typeColor()); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($notification->typeIcon()); ?>"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-semibold text-gray-900"><?php echo e($notification->title); ?></h3>
                    <?php if(!$notification->is_read): ?>
                    <span class="w-2 h-2 bg-primary-500 rounded-full"></span>
                    <?php endif; ?>
                </div>
                <p class="text-sm text-gray-600 mt-1"><?php echo e($notification->message); ?></p>
                <span class="text-[11px] text-gray-400 mt-2 block"><?php echo e($notification->created_at->diffForHumans()); ?></span>
            </div>
            <?php if(!$notification->is_read): ?>
            <form method="POST" action="<?php echo e(route('notifications.read', $notification->id)); ?>">
                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                <button class="text-xs text-gray-400 hover:text-primary-600">✓</button>
            </form>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="card p-12 text-center">
            <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            </div>
            <p class="text-sm text-gray-500">Aucune notification</p>
        </div>
        <?php endif; ?>
    </div>

    <?php echo e($notifications->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Desktop\techdepot\resources\views/notifications/index.blade.php ENDPATH**/ ?>