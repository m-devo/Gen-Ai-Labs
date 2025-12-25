<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Chat Hub</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-primary text-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <div class="w-64 bg-secondary border-r border-gray-700">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-accent">🤖 AI Hub</h1>
                <p class="text-sm text-gray-400 mt-1">Multi-Model Chat Interface</p>
            </div>

            <div class="p-4">
                <form action="<?php echo e(route('chat.create')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full btn-primary text-center">
                        + New Chat
                    </button>
                </form>
            </div>

            <!-- Conversations List -->
            <div class="flex-1 overflow-y-auto">
                <div class="px-4 py-2">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">
                        Conversations
                    </h3>
                    <?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <a href="<?php echo e(route('chat.show', $conv)); ?>"
                            class="block p-3 mb-2 text-sm rounded-lg hover:bg-primary transition-colors border-l-4 <?php echo e(request()->route('conversation') && request()->route('conversation')->id === $conv->id ? 'border-accent bg-primary' : 'border-transparent'); ?>">
                            <div class="font-medium truncate"><?php echo e($conv->title); ?></div>
                            <div class="text-xs text-gray-500 mt-1">
                                <span class="model-badge"><?php echo e($conv->model); ?></span>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-gray-500 p-3">No conversations yet</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- User Section -->
            <div class="border-t border-gray-700 p-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium"><?php echo e(auth()->user()->name); ?></p>
                        <p class="text-xs text-gray-500"><?php echo e(auth()->user()->email); ?></p>
                    </div>
                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="text-gray-400 hover:text-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                </path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
</body>
</html>
<?php /**PATH /home/mohamed/Desktop/Gen-Ai-Lab/ai-chat-app/resources/views/layouts/app.blade.php ENDPATH**/ ?>