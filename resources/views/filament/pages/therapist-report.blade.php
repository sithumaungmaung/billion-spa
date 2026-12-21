<x-filament-panels::page>
    {{-- Page content --}}


    
    <x-filament::section>
        <div class="">
            <h2>
               Branch: {{ $this->branchName }}
            </h2>
        </div>

        <div class="flex flex-wrap items-center justify-between py-4">
            <div class="flex items-center gap-2 my-4">
                <x-filament::input.wrapper>
                    <x-filament::input    wire:model="searchKeyword" placeholder="Search by name, code" />
                </x-filament::input.wrapper>

                {{-- <x-filament::input.wrapper>
                    <x-filament::input wire:model.live="startDate" type="date" />
                </x-filament::input.wrapper>

                <x-filament::input.wrapper>
                    <x-filament::input wire:model.live="endDate" type="date" />
                </x-filament::input.wrapper> --}}

                 <x-filament-forms::field-wrapper >
                    <x-filament::input.wrapper>
                        <x-filament::input.select id="type" wire:model="selectedMonth" required>
                            <option value="0" disabled>Choice month</option>
                            @foreach ($months as $key => $month)
                                <option value="{{ $key }}">{{ $month }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </x-filament-forms::field-wrapper>

                 <x-filament-forms::field-wrapper >
                    <x-filament::input.wrapper>
                        <x-filament::input.select id="type" wire:model="selectedYear" required>
                            <option value="0" disabled>Choice year</option>
                            @foreach ($years as  $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </x-filament-forms::field-wrapper>

                
            
    
                <x-filament::button wire:click="applyFilter" size="md" 
                    {{-- :disabled="!$selectedRoomId ||
                    !$selectedTherapistId ||
                    !$selectedTherapistTypeId ||
                    !$startTime ||
                    !$endTime" --}}
                    >
                    Filter
                </x-filament::button>
            {{-- </div> --}}

            </div>


           
        </div>


        <table class="w-full text-sm text-left border-collapse
           border border-gray-200 dark:border-white/10">
            <thead class="bg-gray-100 text-gray-700
                   dark:bg-white/5 dark:text-gray-300">
                <tr class="border-b border-gray-200 dark:border-white/10">
                    <th class="px-4 py-3  text-center">#</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3 text-right">Phone</th>
                    <th class="px-4 py-3 text-right">Therapist code</th>
                    <th class="px-4 py-3 text-right">Sections/Month</th>
                    {{-- <th class="px-4 py-3 text-right">Total Sections</th>
                    <th class="px-4 py-3 text-right">Total Room Records</th> --}}
                    <th class="px-4 py-3 text-center">Detail</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100
                   dark:divide-white/10">

                @foreach ($this->getTherapistList() as $key => $therapist)

                    @php
                        $medal = match ($loop->iteration) {
                            1 => ['class' => 'bg-amber-400 text-amber-950 ring-1 ', 'label' => '1'],
                            2 => ['class' => 'bg-slate-300 text-slate-800 ring-1 ', 'label' => '2'],
                            3 => ['class' => 'bg-orange-300 text-orange-950 ring-1 ', 'label' => '3'],
                            default => null,
                        };
                    @endphp
                    <tr
                        class="hover:bg-gray-50 divide-x divide-gray-100 dark:divide-white/10 divide-y
                            dark:hover:bg-white/5 transition">
                        <td class="px-4 py-3 text-center text-gray-500">

                            @if ($medal)
                            <span class="inline-flex items-center gap-1 rounded-full px-1.5 py-0.5 text-[11px] font-semibold {{ $medal['class'] }}">
                                {{-- <span class="h-1.5 w-1.5 rounded-full bg-current"></span> --}}
                                {{ $medal['label'] }}
                            </span>
                        @else
                            {{ $this->getTherapistList()->firstItem() + $key }}
                        @endif
                        </td>

                        <td class="px-4 py-3 font-medium">
                            {{ $therapist['name'] }}
                        </td>

                        <td class="px-4 py-3 text-right">
                            {{ $therapist['phone'] }}
                        </td>

                        <td class="px-4 py-3 text-right text-gray-400">
                            {{ $therapist['therapist_code'] ?? 'N/A'}}
                        </td>

                        <td class="px-4 py-3 text-right font-mono font-semibold ">
                            {{ $therapist['total_time_by_monthly'] }}
                        </td>

                        {{-- <td class="px-4 py-3 text-right font-mono">
                            {{ $therapist['drct'] }}
                        </td> --}}
                        
                        {{-- <td class="px-4 py-3 text-right font-mono">
                            {{ $therapist['total_records'] }}
                        </td> --}}

                     

                       <td class="px-4 py-3 text-center">
                            <x-filament::button
                                wire:click="therapistDetail({{ $therapist['therapist_id'] }})"
                                size="sm"
                            >
                                Detail
                            </x-filament::button>
                        </td>
                    </tr>
                @endforeach

        
            </tbody>
        </table>

        <div class="mt-2">
            <x-filament::pagination :paginator="$this->getTherapistList()" />
        </div>
    </x-filament::section>


</x-filament-panels::page>
