<?php $__env->startSection('title', 'Notifications — Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
            <p class="text-sm text-gray-500 mt-1">Envoyer des notifications aux utilisateurs</p>
        </div>
        <a href="<?php echo e(route('admin.notifications.create')); ?>" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle notification
        </a>
    </div>

    <?php if(session('success')): ?>
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    
    <div class="flex gap-3">
        <a href="<?php echo e(route('admin.notifications.index')); ?>" class="px-3 py-1.5 rounded-lg text-xs font-semibold <?php echo e(!request('status') ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'); ?>">Toutes</a>
        <a href="<?php echo e(route('admin.notifications.index', ['status' => 'unread'])); ?>" class="px-3 py-1.5 rounded-lg text-xs font-semibold <?php echo e(request('status') === 'unread' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'); ?>">Non lues</a>
        <a href="<?php echo e(route('admin.notifications.index', ['status' => 'read'])); ?>" class="px-3 py-1.5 rounded-lg text-xs font-semibold <?php echo e(request('status') === 'read' ? 'bg-amber-500 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'); ?>">Lues</a>
    </div>

    
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="px-6 py-4 border-b border-gray-100 last:border-0 flex items-start gap-4">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 <?php echo e($notification->typeColor()); ?>">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?php echo e($notification->typeIcon()); ?>"/></svg>
            </div>
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <h3 class="text-sm font-semibold text-gray-900"><?php echo e($notification->title); ?></h3>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold
                        <?php echo e(match($notification->type) { 'warning' => 'bg-amber-100 text-amber-700', 'success' => 'bg-emerald-100 text-emerald-700', 'urgent' => 'bg-red-100 text-red-700', default => 'bg-blue-100 text-blue-700' }); ?>"><?php echo e(ucfirst($notification->type)); ?></span>
                    <?php if($notification->is_broadcast): ?>
                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-700">Tous</span>
                    <?php else: ?>
                    <span class="text-[10px] text-gray-400">→ <?php echo e($notification->user->name ?? 'N/A'); ?></span>
                    <?php endif; ?>
                    <?php if(!$notification->is_read): ?>
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                    <?php endif; ?>
                </div>
                <p class="text-sm text-gray-600 mt-1"><?php echo e($notification->message); ?></p>
                <div class="flex items-center gap-3 mt-2 text-[11px] text-gray-400">
                    <span>De: <?php echo e($notification->sender->name ?? 'Système'); ?></span>
                    <span>•</span>
                    <span><?php echo e($notification->created_at->diffForHumans()); ?></span>
                </div>
            </div>
            <div class="flex gap-2">
                <?php if(!$notification->is_read): ?>
                <form method="POST" action="<?php echo e(route('admin.notifications.read', $notification)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                    <button class="text-xs text-gray-400 hover:text-emerald-600 transition-colors" title="Marquer lu">✓</button>
                </form>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('admin.notifications.destroy', $notification)); ?>" onsubmit="return confirm('Supprimer ?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="text-xs text-gray-400 hover:text-red-600 transition-colors" title="Supprimer">✕</button>
                </form>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="px-6 py-12 text-center text-sm text-gray-400">Aucune notification</div>
        <?php endif; ?>
    </div>

    <?php echo e($notifications->links()); ?>

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Desktop\techdepot\resources\views/admin/notifications/index.blade.php ENDPATH**/ ?>