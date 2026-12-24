<x-filament-panels::page>

    <x-filament::section>

        {{-- Back to therapist report --}}
        <div class="mb-4 flex items-center gap-2">
            <x-filament::button
                wire:click="redirectToReport"
                size="sm"
            >
                ← Therapist Report
            </x-filament::button>
        </div>

        {{-- Therapist header info --}}
        <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4 mb-6">
            <div class="flex-1">
                <div class="text-2xl font-semibold text-gray-900 dark:text-white">
                    Therapist Detail Report
                </div>
                <div class="text-sm text-gray-500 mt-1">
                    {{ $this->selectedYear }} - {{ $this->months[$this->selectedMonth] ?? '' }}            
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3 text-right md:text-left">
                <div class="bg-gray-50 dark:bg-white/5 p-3 rounded-lg border border-gray-200 dark:border-white/10">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Name</div>
                    <div class="text-base font-semibold text-gray-900 dark:text-white">
                        {{ $this->therapist->name ?? 'N/A' }}
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-white/5 p-3 rounded-lg border border-gray-200 dark:border-white/10">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Therapist Code</div>
                    <div class="text-base font-semibold text-gray-900 dark:text-white">
                        {{ $this->therapist->therapist_code ?? 'N/A' }}
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-white/5 p-3 rounded-lg border border-gray-200 dark:border-white/10">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Phone</div>
                    <div class="text-base font-semibold text-gray-900 dark:text-white">
                        {{ $this->therapist->phone ?? 'N/A' }}
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-white/5 p-3 rounded-lg border border-gray-200 dark:border-white/10">
                    <div class="text-xs text-gray-500 uppercase tracking-wider">Branch</div>
                    <div class="text-base font-semibold text-gray-900 dark:text-white">
                        {{ $this->getBranchName() ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Summary cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-gray-50 dark:bg-white/5 p-5 rounded-lg border border-gray-200 dark:border-white/10">
                <div class="text-xs text-gray-500 uppercase tracking-wider">Sessions/Month</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $this->monthlySessions }}
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-white/5 p-5 rounded-lg border border-gray-200 dark:border-white/10">
                <div class="text-xs text-gray-500 uppercase tracking-wider">Hrs/Month</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $this->monthlyHours }}
                </div>
            </div>            
            {{-- <div class="bg-gray-50 dark:bg-white/5 p-5 rounded-lg border border-gray-200 dark:border-white/10">
                <div class="text-xs text-gray-500 uppercase tracking-wider">Total Sessions</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $this->totalSessions }}
                </div>
            </div>
            <div class="bg-gray-50 dark:bg-white/5 p-5 rounded-lg border border-gray-200 dark:border-white/10">
                <div class="text-xs text-gray-500 uppercase tracking-wider">Total Time (hrs)</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $this->totalTime }}
                </div>
            </div> --}}
            <div class="bg-gray-50 dark:bg-white/5 p-5 rounded-lg border border-gray-200 dark:border-white/10">
                <div class="text-xs text-gray-500 uppercase tracking-wider">Total Earnings</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-white">
                    {{ number_format($this->totalEarnings) }}
                </div>
            </div>
        </div>

        {{-- Month / Year filter --}}
        <div class="flex flex-wrap items-center gap-4 mb-6">
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500">Month:</span>
                <x-filament-forms::field-wrapper>
                    <x-filament::input.wrapper>
                        <x-filament::input.select
                            id="month"
                            wire:model="selectedMonth"
                            required
                        >
                            <option value="0" disabled>Select Month</option>
                            @foreach ($this->months as $key => $month)
                                <option value="{{ $key }}">{{ $month }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </x-filament-forms::field-wrapper>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-500">Year:</span>
                <x-filament-forms::field-wrapper>
                    <x-filament::input.wrapper>
                        <x-filament::input.select
                            id="year"
                            wire:model="selectedYear"
                            required
                        >
                            <option value="0" disabled>Select Year</option>
                            @foreach ($this->years as $key => $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </x-filament-forms::field-wrapper>
            </div>

            <x-filament::button
                wire:click="applyFilter"
                size="md"
            >
                Apply Filter
            </x-filament::button>
        </div>

        {{-- Daily Room Records table --}}
        <table class="w-full text-sm text-left border-collapse border border-gray-200 dark:border-white/10">
            <thead class="bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-gray-300">
                <tr class="border-b border-gray-200 dark:border-white/10">
                    <th class="px-4 py-3 w-12 text-center">#</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3 text-right">Time</th>
                    <th class="px-4 py-3 text-right">Room</th>
                    <th class="px-4 py-3 text-right">Service Type</th>
                    <th class="px-4 py-3 text-right text-right">Service Price</th>
                    <th class="px-4 py-3 text-right">Room Price</th>
                    <th class="px-4 py-3 text-right">Therapist Price</th>
                    <th class="px-4 py-3 text-right">Total</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                @if ($this->dailyRoomRecords->isEmpty())
                    <tr>
                        <td colspan="9" class="px-4 py-6 text-center text-gray-500">
                            No records found for this therapist in the selected month/year.
                        </td>
                    </tr>
                @else
                    @foreach ($this->dailyRoomRecords as $key => $record)
                        <tr class="hover:bg-gray-50 divide-x divide-gray-100 dark:divide-white/10 divide-y dark:hover:bg-white/5 transition">
                            <td class="px-4 py-3 text-center text-gray-500">{{ $key + 1 }}</td>
                            <td class="px-4 py-3 font-medium">{{ \Carbon\Carbon::parse($record->created_at)->format('M d, Y') }}</td>
                            <td class="px-4 py-3 text-right">{{ $record->start_time }} - {{ $record->end_time }}</td>
                            <td class="px-4 py-3 text-right">{{ $record->room ? $record->room->name : 'N/A' }}</td>
                            <td class="px-4 py-3 text-right">{{ $record->therapistType ? $record->therapistType->title : 'N/A' }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($record->service_type_price ?? 0) }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($record->room_price ?? 0) }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ number_format($record->therapist?->price ?? 0) }}</td>
                            <td class="px-4 py-3 text-right font-mono font-semibold">{{ number_format(($record->service_type_price ?? 0) + ($record->room_price ?? 0) + ($record->therapist?->price ?? 0)) }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>

            {{-- Totals row --}}
            <tfoot>
                <tr class="bg-gray-50 dark:bg-white/5 border-t border-gray-200 dark:border-white/10">
                    <td class="px-4 py-3 text-right font-bold" colspan="6">Total</td>
                    <td class="px-4 py-3 text-right font-mono font-bold">{{ number_format($this->dailyRoomRecords->sum(fn ($r) => $r->service_type_price ?? 0)) }}</td>
                    <td class="px-4 py-3 text-right font-mono font-bold">{{ number_format($this->dailyRoomRecords->sum(fn ($r) => $r->room_price ?? 0)) }}</td>
                    <td class="px-4 py-3 text-right font-mono font-bold">{{ number_format($this->totalEarnings) }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- Extra Services --}}
        @can('therapist-report-detail-extra-service')
            <x-filament::section>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Extra Services</h3>
                <div class="mb-3">
                    <span class="text-sm text-gray-500">Total: </span>
                    <span class="text-sm font-semibold text-gray-900 dark:text-white">
                        {{ $this->totalExtraServicesEarnings }}
                    </span> 
                </div>
                <table class="w-full text-sm text-left border-collapse border border-gray-200 dark:border-white/10">
                    <thead class="bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-gray-300">
                        <tr class="border-b border-gray-200 dark:border-white/10">
                            <th class="px-4 py-3 w-12 text-center">#</th>
                            <th class="px-4 py-3">Service</th>
                            <th class="px-4 py-3 text-right">Quantity</th>
                            <th class="px-4 py-3 text-right">Unit Price</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @if (!$this->extraServices)
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">No extra services found.</td>
                            </tr>
                        @else
                            @foreach ($this->extraServices as $key => $sale)
                                <tr class="hover:bg-gray-50 divide-x divide-gray-100 dark:divide-white/10 divide-y dark:hover:bg-white/5 transition">
                                    <td class="px-4 py-3 text-center text-gray-500">{{ $key + 1 }}</td>
                                    <td class="px-4 py-3 font-medium">{{ $sale->extraService->title ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-right">{{ $sale->quantity ?? 1 }}</td>
                                    <td class="px-4 py-3 text-right font-mono">{{ number_format($sale->unit_price ?? 0) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">{{ number_format(($sale->unit_price ?? 0) * ($sale->quantity ?? 1)) }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </x-filament::section>
        @endcan

        @can('therapist-report-detail-product')
        {{-- Products --}}
            <x-filament::section>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Products</h3>
                <div class="mb-3">
                    <span class="text-sm text-gray-500">Total: </span>
                    <span class="text-sm font-semibold text-gray-900 dark:text-white">
                        {{ number_format($this->totalProductSaleEarnings) }}
                    </span>
                </div>
                <table class="w-full text-sm text-left border-collapse border border-gray-200 dark:border-white/10">
                    <thead class="bg-gray-100 text-gray-700 dark:bg-white/5 dark:text-gray-300">
                        <tr class="border-b border-gray-200 dark:border-white/10">
                            <th class="px-4 py-3 w-12 text-center">#</th>
                            <th class="px-4 py-3">Product</th>
                            <th class="px-4 py-3 text-right">Quantity</th>
                            <th class="px-4 py-3 text-right">Unit Price</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @if ([])
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">No products found.</td>
                            </tr>
                        @else
                            @foreach ($this->productSale as $key => $sale)
                                <tr class="hover:bg-gray-50 divide-x divide-gray-100 dark:divide-white/10 divide-y dark:hover:bg-white/5 transition">
                                    <td class="px-4 py-3 text-center text-gray-500">{{ $key + 1 }}</td>
                                    <td class="px-4 py-3 font-medium">{{ $sale->product->name ?? 'N/A' }}</td>
                                    <td class="px-4 py-3 text-right">{{ $sale->quantity }}</td>
                                    <td class="px-4 py-3 text-right font-mono">{{ number_format($sale->unit_price ?? 0) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-semibold">{{ number_format($sale->total_price ?? 0) }}</td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </x-filament::section>
        @endcan
    </x-filament::section>

</x-filament-panels::page>

<script>
    window.addEventListener('therapist.detail.redirect', event => {
        window.location.href = event.detail.url;
    });
</script>
