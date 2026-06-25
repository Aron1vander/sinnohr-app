<x-filament-panels::page>
    <div class="space-y-6">
        <!-- Welcome Section -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('filament.dashboard.navigation') }}
            </h2>
            <p class="mt-2 text-gray-600 dark:text-gray-400">
                {{ __('Selamat datang kembali, :name!', ['name' => auth()->user()->name]) }}
            </p>
        </div>

        <!-- Stats Grid - Using Filament StatsWidget style -->
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div class="fi-wi-stats-overview-stat rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                            {{ __('filament.widgets.stats.check_in_today.label') ?? 'Check In Today' }}
                        </p>
                        <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">5</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            {{ __('filament.attendance.check_in') }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="fi-wi-stats-overview-stat rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                            {{ __('filament.widgets.stats.on_leaves_today.label') ?? 'On Leave Today' }}
                        </p>
                        <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">2</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Karyawan sedang cuti
                        </p>
                    </div>
                </div>
            </div>

            <div class="fi-wi-stats-overview-stat rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                            {{ __('filament.widgets.stats.pending_leaves.label') ?? 'Pending Leaves' }}
                        </p>
                        <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">1</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Permintaan menunggu persetujuan
                        </p>
                    </div>
                </div>
            </div>

            <div class="fi-wi-stats-overview-stat rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                            {{ __('filament.widgets.stats.projects.label') ?? 'Projects' }}
                        </p>
                        <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">3</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Proyek aktif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                Aksi Cepat
            </h3>
            <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
                <a href="#" class="rounded-lg border border-gray-200 p-4 text-center transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">📥 Check In</p>
                </a>
                <a href="#" class="rounded-lg border border-gray-200 p-4 text-center transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">📤 Check Out</p>
                </a>
                <a href="#" class="rounded-lg border border-gray-200 p-4 text-center transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">📅 Ajukan Cuti</p>
                </a>
                <a href="#" class="rounded-lg border border-gray-200 p-4 text-center transition-colors hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">👤 Profil</p>
                </a>
            </div>
        </div>

        <!-- Recent Activities -->
        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
            <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                Aktivitas Terbaru
            </h3>
            <div class="space-y-4">
                <div class="flex items-start justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Check-in tercatat</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Hari ini, 09:00 AM</p>
                    </div>
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800 dark:bg-green-900/20 dark:text-green-400">
                        Sukses
                    </span>
                </div>
                <div class="flex items-start justify-between border-b border-gray-100 pb-4 dark:border-gray-800">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Pengajuan cuti diajukan</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">2 hari lalu</p>
                    </div>
                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-800 dark:bg-amber-900/20 dark:text-amber-400">
                        Menunggu
                    </span>
                </div>
                <div class="flex items-start justify-between dark:border-gray-800">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Profil diperbarui</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">3 hari lalu</p>
                    </div>
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
                        Info
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page>

