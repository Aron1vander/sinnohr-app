<x-filament-panels::page>
    <div class="flex items-center space-x-6 border-b border-gray-200 dark:border-gray-700 -mt-2 mb-4">
        <button wire:click="selectTab('time')" 
                type="button"
                class="pb-3 text-sm font-semibold transition-all flex items-center gap-2 border-b-2 {{ $activeTab === 'time' ? 'border-primary-600 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            <x-heroicon-m-clock class="w-4 h-4" />
            Time Tracker
        </button>
        
        <button wire:click="selectTab('projects')" 
                type="button"
                class="pb-3 text-sm font-semibold transition-all flex items-center gap-2 border-b-2 {{ $activeTab === 'projects' ? 'border-primary-600 text-primary-600 dark:text-primary-400' : 'border-transparent text-gray-500 hover:text-gray-700 dark:text-gray-400' }}">
            <x-heroicon-m-folder class="w-4 h-4" />
            Projects
        </button>
    </div>

    <div class="space-y-6">
        @if($activeTab === 'time')
            <div class="text-xs text-gray-400 dark:text-gray-500 text-right font-mono select-none">
                Tracking Engine: Active
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 animate-in fade-in duration-200">
                <x-filament::section>
                    <x-slot name="heading">
                        <div class="flex items-center gap-2">
                            <x-heroicon-o-squares-plus class="w-5 h-5 text-gray-400" />
                            <span>Project & Member Workspace</span>
                        </div>
                    </x-slot>
                    <x-slot name="description">
                        Kelola data project, undang anggota tim baru, serta atur peran delegasi admin di sini.
                    </x-slot>

                    <div class="border-2 border-dashed border-gray-200 dark:border-gray-700 rounded-xl p-12 text-center">
                        <x-heroicon-o-folder-open class="w-12 h-12 mx-auto text-gray-400 dark:text-gray-600 mb-3" />
                        <h4 class="text-base font-semibold text-gray-700 dark:text-gray-200">Workspace Kosong</h4>
                        <p class="text-sm text-gray-500 dark:text-gray-400 max-w-sm mx-auto mt-1">
                            Anda dapat menyusun Form Pembuatan Project atau Tabel Anggota Tim di dalam blok ini untuk pengerjaan tahap berikutnya sesuai BRD.
                        </p>
                    </div>
                </x-filament::section>
            </div>
        @endif
    </div>
</x-filament-panels::page>