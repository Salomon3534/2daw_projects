<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Order details</h2>
     <?php $__env->endSlot(); ?>

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Order contents</p>
                    <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">Order details</h1>
                    <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Products and quantities associated with each order.</p>
                </div>
                <span class="w-fit rounded-full border border-indigo-100 bg-white px-4 py-2 text-sm font-medium text-gray-700 dark:border-indigo-900 dark:bg-gray-800 dark:text-gray-200">
                    <?php echo e($order_details->count()); ?> <?php echo e($order_details->count() === 1 ? 'item' : 'items'); ?>

                </span>
            </div>

            <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[32rem] text-left">
                        <thead class="bg-gray-50 dark:bg-gray-900/40">
                            <tr class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                <th scope="col" class="px-5 py-4 sm:px-7">ID</th>
                                <th scope="col" class="px-5 py-4">Order ID</th>
                                <th scope="col" class="px-5 py-4">Product ID</th>
                                <th scope="col" class="px-5 py-4 text-right sm:px-7">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            <?php $__empty_1 = true; $__currentLoopData = $order_details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order_detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-indigo-50/40 dark:hover:bg-gray-700/40">
                                    <td class="whitespace-nowrap px-5 py-5 text-sm text-gray-500 dark:text-gray-400 sm:px-7">#<?php echo e($order_detail->id); ?></td>
                                    <td class="whitespace-nowrap px-5 py-5 text-sm text-gray-700 dark:text-gray-300"><?php echo e($order_detail->order_id); ?></td>
                                    <td class="whitespace-nowrap px-5 py-5 text-sm text-gray-700 dark:text-gray-300"><?php echo e($order_detail->product_id); ?></td>
                                    <td class="whitespace-nowrap px-5 py-5 text-right text-sm font-semibold text-gray-900 dark:text-white sm:px-7"><?php echo e($order_detail->amount); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-5 py-16 text-center text-sm text-gray-500 dark:text-gray-400 sm:px-7">No order details found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH /var/www/html/resources/views/order_details.blade.php ENDPATH**/ ?>