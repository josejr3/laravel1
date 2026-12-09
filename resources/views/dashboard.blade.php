<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <div class="flex h-full items-center justify-center p-6 text-center text-2xl font-semibold text-black-800 dark:text-black-400">{{ $name }}, bienvenido al gestor de tareas de Gabriel</div>
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <div class="flex h-full items-center justify-center p-6 text-center text-2xl font-semibold text-black-800 dark:text-black-400">Tienes {{ $count }} tarea/s registradas</div>
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        </div>
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        </div>
        @livewire('task-component')
    </div>
</x-layouts::app>
