<x-filament-widgets::widget>
    @php
        $timer = $this->activeTimer;
        $isActive = !is_null($timer);
    @endphp

    <div x-data="{
        startTime: '{{ $isActive ? $timer->start_time->toIso8601String() : '' }}',
        elapsed: '00:00:00',
        interval: null,
        init() {
            if (this.startTime) this.startTicker();
        },
        startTicker() {
            const start = new Date(this.startTime).getTime();
            this.interval = setInterval(() => {
                const now = Date.now();
                const diff = Math.floor((now - start) / 1000);
                const h = String(Math.floor(diff / 3600)).padStart(2, '0');
                const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
                const s = String(diff % 60).padStart(2, '0');
                this.elapsed = `${h}:${m}:${s}`;
            }, 1000);
        }
    }" x-init="init()">
        <form wire:submit.prevent="{{ $isActive ? 'stopTimer' : 'startTimer' }}" class="flex items-center gap-3 rounded-lg border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <input id="worklog-description" type="text" wire:model.defer="description" placeholder="What are you working on?" class="flex-1 rounded-lg border border-gray-100 bg-gray-50 px-4 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0 dark:border-gray-700 dark:bg-gray-800 dark:text-white" {{ $isActive ? 'disabled' : '' }} required />

            <select wire:model.defer="project_id" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-200" {{ $isActive ? 'disabled' : '' }}>
                <option value="">+ Project</option>
                <option value="1">Website Desa</option>
                <option value="2">ERP System</option>
            </select>

            <button type="button" class="rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800" {{ $isActive ? 'disabled' : '' }}>
                🏷️
            </button>

            <button type="button" class="rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                $
            </button>

            <div class="border-l border-gray-200 pl-3 dark:border-gray-700">
                <p class="text-xs text-gray-500 dark:text-gray-400">Timer</p>
                <p class="text-2xl font-semibold text-gray-900 dark:text-white" x-text="elapsed">00:00:00</p>
            </div>

            <button type="submit" class="rounded-lg bg-blue-500 px-6 py-2 text-sm font-semibold text-white hover:bg-blue-600">
                {{ $isActive ? 'STOP' : 'START' }}
            </button>
        </form>
    </div>
</x-filament-widgets::widget>
