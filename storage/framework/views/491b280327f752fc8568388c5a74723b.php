<?php $__env->startSection('title', 'Nouvelle notification — Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="<?php echo e(route('admin.notifications.index')); ?>" class="text-sm text-gray-500 hover:text-gray-700">← Retour aux notifications</a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Envoyer une notification</h1>
    </div>

    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-6">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div><?php echo e($error); ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('admin.notifications.store')); ?>" class="space-y-5">
        <?php echo csrf_field(); ?>

        <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Destinataire</label>
                <div class="flex gap-3">
                    <label class="flex items-center gap-2 px-4 py-3 rounded-xl border-2 cursor-pointer transition-all <?php echo e(old('target', 'all') === 'all' ? 'border-amber-500 bg-amber-50' : 'border-gray-200 hover:border-gray-300'); ?>">
                        <input type="radio" name="target" value="all" <?php echo e(old('target', 'all') === 'all' ? 'checked' : ''); ?> class="text-amber-500 focus:ring-amber-500" onchange="document.getElementById('specific-users').classList.add('hidden')">
                        <span class="text-sm font-medium text-gray-700">Tous les utilisateurs</span>
                    </label>
                    <label class="flex items-center gap-2 px-4 py-3 rounded-xl border-2 cursor-pointer transition-all <?php echo e(old('target') === 'specific' ? 'border-amber-500 bg-amber-50' : 'border-gray-200 hover:border-gray-300'); ?>">
                        <input type="radio" name="target" value="specific" <?php echo e(old('target') === 'specific' ? 'checked' : ''); ?> class="text-amber-500 focus:ring-amber-500" onchange="document.getElementById('specific-users').classList.remove('hidden')">
                        <span class="text-sm font-medium text-gray-700">Utilisateur spécifique</span>
                    </label>
                </div>
            </div>

            <div id="specific-users" class="<?php echo e(old('target') === 'specific' ? '' : 'hidden'); ?>">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Choisir l'utilisateur</label>
                <select name="user_id" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    <option value="">Sélectionner...</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($user->id); ?>" <?php echo e(old('user_id') == $user->id ? 'selected' : ''); ?>><?php echo e($user->name); ?> (<?php echo e($user->email); ?>)</option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Type</label>
                <select name="type" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    <option value="info" <?php echo e(old('type') === 'info' ? 'selected' : ''); ?>>ℹ️ Information</option>
                    <option value="warning" <?php echo e(old('type') === 'warning' ? 'selected' : ''); ?>>⚠️ Avertissement</option>
                    <option value="success" <?php echo e(old('type') === 'success' ? 'selected' : ''); ?>>✅ Succès</option>
                    <option value="urgent" <?php echo e(old('type') === 'urgent' ? 'selected' : ''); ?>>🔴 Urgent</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Titre</label>
                <input type="text" name="title" value="<?php echo e(old('title')); ?>" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500" placeholder="Ex: Maintenance planifiée" required>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Message</label>
                <textarea name="message" rows="5" class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500" placeholder="Votre message..." required><?php echo e(old('message')); ?></textarea>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                Envoyer la notification
            </button>
            <a href="<?php echo e(route('admin.notifications.index')); ?>" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                Annuler
            </a>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\HP\Desktop\techdepot\resources\views/admin/notifications/create.blade.php ENDPATH**/ ?>