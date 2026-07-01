<x-filament-panels::page>
    <div class="bg-white dark:bg-gray-900 shadow-sm rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10 p-4">
        <div class="flex flex-wrap items-center gap-4">
            <div class="w-72">
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="selectedDepartmentId">
                        <option value="">All Departments</option>
                        @foreach ($this->getDepartments() as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </div>

            <div class="w-72">
                <x-filament::input.wrapper prefix-icon="heroicon-m-magnifying-glass">
                    <x-filament::input
                        type="text"
                        wire:model.live.debounce.500ms="search"
                        placeholder="Search activity, project, or employee..."
                    />
                </x-filament::input.wrapper>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-900 shadow-sm rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden mt-4">
        @php $entries = $this->getEntries() @endphp
        <table class="w-full text-sm">
            <thead>
            <tr class="bg-gray-50 dark:bg-gray-800/50 border-b border-gray-200 dark:border-white/10">
                <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Department</th>
                <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Department Head</th>
                <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Employee Name</th>
                <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Activity</th>
                <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400">Project</th>

                <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400 cursor-pointer select-none" wire:click="sortBy('start_time')">
                    <div class="flex items-center gap-1">
                        <span>Start Time</span>
                        @if($sortColumn === 'start_time')
                        <span>{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </div>
                </th>

                <th class="px-4 py-3 text-left font-medium text-gray-500 dark:text-gray-400 cursor-pointer select-none" wire:click="sortBy('end_time')">
                    <div class="flex items-center gap-1">
                        <span>End Time</span>
                        @if($sortColumn === 'end_time')
                        <span>{{ $sortDirection === 'asc' ? '▲' : '▼' }}</span>
                        @endif
                    </div>
                </th>
                <th class="px-4 py-3 text-right font-medium text-gray-500 dark:text-gray-400">Duration</th>
                <th class="px-4 py-3 text-center font-medium text-xs uppercase tracking-wider text-gray-500">Billable</th>
                <th class="px-4 py-3 text-center font-medium text-xs uppercase tracking-wider text-gray-500">Overtime</th>
                <th class="px-4 py-3 text-center font-medium text-xs uppercase tracking-wider text-gray-500">Status</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($entries as $entry)
            <tr wire:key="entry-{{ $entry->id }}" class="border-b border-gray-200 dark:border-white/10 hover:bg-gray-50 dark:hover:bg-white/5 transition duration-75">
                <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ optional($entry->user?->department)->name ?? '-' }}</td>
                <td class="px-4 py-3 text-gray-700 dark:text-gray-200">{{ optional(optional($entry->user?->department)->manager)->name ?? '-' }}</td>
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-xs font-medium text-gray-600 dark:text-gray-300">
                            {{ strtoupper(substr($entry->user->name ?? 'US', 0, 2)) }}
                        </div>
                        <span class="font-medium text-gray-700 dark:text-gray-200">{{ $entry->user->name ?? 'Unknown' }}</span>
                    </div>
                </td>
                <td class="px-4 py-3 text-gray-700 dark:text-gray-200">
                    <div>{{ $entry->description ?: '(no description)' }}</div>
                </td>
                <td class="px-4 py-3 text-gray-500 dark:text-gray-400">
                    {{ $entry->project?->name ?? '-' }}
                </td>
                <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-400 whitespace-nowrap">
                    {{ $entry->start_time ? $entry->start_time->format('d M Y H:i') : '--' }}
                </td>
                <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-400 whitespace-nowrap">
                    @if($entry->end_time)
                    {{ $entry->end_time->format('d M Y H:i') }}
                    @else
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/10 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-emerald-500/20">
                                    Running
                                </span>
                    @endif
                </td>
                <td class="px-4 py-3 text-right font-mono font-semibold text-gray-800 dark:text-gray-200 tabular-nums">
                    {{ \App\Filament\Admin\Pages\TimeTracker\DepartmentMonitor::formatDuration($entry->duration) }}
                </td>
                <td class="px-4 py-3 text-center">
                    @if($entry->is_billable)
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-emerald-50/60 dark:bg-emerald-500/10 mx-auto" title="Billable">
                        <x-filament::icon icon="heroicon-m-check" class="w-3.5 h-3.5 text-emerald-500" />
                    </span>
                    @else
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-rose-50/40 dark:bg-rose-500/5 mx-auto" title="Not billable">
                        <x-filament::icon icon="heroicon-m-x-mark" class="w-3.5 h-3.5 text-rose-400" />
                    </span>
                    @endif
                </td>
                <td class="px-4 py-3 text-center">
                    @if($entry->is_overtime)
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-amber-50/60 dark:bg-amber-500/10 mx-auto" title="Overtime">
                        <x-filament::icon icon="heroicon-o-clock" class="w-3.5 h-3.5 text-amber-500" />
                    </span>
                    @else
                    <span class="inline-flex items-center justify-center w-6 h-6 mx-auto text-gray-300 dark:text-gray-700" title="Regular">
                        &mdash;
                    </span>
                    @endif
                </td>
                <td class="px-4 py-3 text-center">
                    @php $status = $entry->approval_status ?? 'approved' @endphp
                    @if ($status === 'pending')
                    <div class="flex items-center justify-center gap-1.5">
                        <span class="inline-flex items-center rounded-full bg-amber-50 dark:bg-amber-500/10 px-2 py-0.5 text-[11px] font-medium text-amber-700 dark:text-amber-300 ring-1 ring-inset ring-amber-600/20">
                            Pending
                        </span>
                        @if ($this->canReviewOvertime($entry))
                        <x-filament::icon-button
                            icon="heroicon-o-check-circle"
                            color="success"
                            size="xs"
                            wire:click="approveOvertime({{ $entry->id }})"
                            :tooltip="'Approve'"
                        />
                        <x-filament::icon-button
                            icon="heroicon-o-x-circle"
                            color="danger"
                            size="xs"
                            wire:click="rejectOvertime({{ $entry->id }})"
                            :tooltip="'Reject'"
                        />
                        @endif
                    </div>
                    @elseif ($status === 'approved')
                    <span class="inline-flex items-center rounded-full bg-emerald-50 dark:bg-emerald-500/10 px-2 py-0.5 text-[11px] font-medium text-emerald-700 dark:text-emerald-300 ring-1 ring-inset ring-emerald-600/20">
                        Approved
                    </span>
                    @elseif ($status === 'rejected')
                    <span class="inline-flex items-center rounded-full bg-rose-50 dark:bg-rose-500/10 px-2 py-0.5 text-[11px] font-medium text-rose-700 dark:text-rose-300 ring-1 ring-inset ring-rose-600/20">
                        Rejected
                    </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="px-4 py-8 text-center text-gray-400 dark:text-gray-500">
                    No department entries found for the selected filters.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>

        <div class="border-t border-gray-200/60 dark:border-white/5">
            <x-filament::pagination
                :paginator="$entries"
                :page-options="[5, 10, 25, 50]"
                current-page-option-property="perPage"
            />
        </div>
    </div>
</x-filament-panels::page>
