<?php $__env->startSection('content'); ?>
<div class="flex-1 flex flex-col p-6">
    <div class="text-center py-20">
        <h2 class="text-4xl font-bold mb-4">Welcome to AI Chat Hub</h2>
        <p class="text-gray-400 text-lg mb-8">
            Start a conversation with multiple AI models including GPT-4o Mini, Hugging Face, and Gemini
        </p>
        <form action="<?php echo e(route('chat.create')); ?>" method="POST" style="display: inline;">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn-primary text-lg px-8 py-3">
                Start New Chat
            </button>
        </form>
    </div>

    <!-- Available Models -->
    <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto w-full">
        <?php $__currentLoopData = $models; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $model): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="bg-secondary p-6 rounded-lg border border-gray-700 hover:border-accent transition-colors">
                <div class="text-4xl mb-3"><?php echo e($model['icon']); ?></div>
                <h3 class="text-xl font-bold mb-1"><?php echo e($model['name']); ?></h3>
                <p class="text-sm text-gray-400 mb-3"><?php echo e($model['provider']); ?></p>
                <p class="text-sm text-gray-500"><?php echo e($model['description']); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/mohamed/Desktop/Gen-Ai-Lab/ai-chat-app/resources/views/chat/index.blade.php ENDPATH**/ ?>