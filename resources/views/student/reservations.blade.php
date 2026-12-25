@extends('layouts.student')

@section('page-title', 'My Reservations')

@section('content')
    @php
        $groups = [
            ['Upcoming', $upcoming ?? collect(), 'No upcoming reservations.', false],
            ['Past', $past ?? collect(), 'No past classes yet.', true],
            ['Cancelled', $cancelled ?? collect(), 'No cancelled reservations.', true],
        ];
    @endphp

    <div class="px-5 py-8 md:px-8 md:py-10">
        <div class="mx-auto max-w-4xl">
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 border border-success/40 bg-success/10 p-4 text-sm text-[#BFE8CF]" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <div x-data="{ tab: 0 }">
                <div class="flex gap-1 border-b border-border" role="tablist" aria-label="Reservation lists">
                    @foreach ($groups as $i => [$label, $items])
                        <button type="button" role="tab" id="res-tab-{{ $i }}" aria-controls="res-panel-{{ $i }}"
                                :aria-selected="tab === {{ $i }} ? 'true' : 'false'"
                                :tabindex="tab === {{ $i }} ? 0 : -1"
                                @click="tab = {{ $i }}"
                                @keydown.arrow-right.prevent="tab = (tab + 1) % 3; $nextTick(() => document.getElementById('res-tab-' + tab).focus())"
                                @keydown.arrow-left.prevent="tab = (tab + 2) % 3; $nextTick(() => document.getElementById('res-tab-' + tab).focus())"
                                class="relative -mb-px flex items-center gap-2 px-4 py-3 text-xs font-semibold uppercase tracking-[0.16em] transition-colors ring-d"
                                :class="tab === {{ $i }} ? 'text-foreground' : 'text-foreground-muted hover:text-foreground'">
                            {{ $label }}
                            <span class="font-display text-base leading-none text-foreground-muted">{{ $items->count() }}</span>
                            <span class="absolute inset-x-0 bottom-0 h-0.5 bg-accent transition-transform duration-500"
                                  :class="tab === {{ $i }} ? 'scale-x-100' : 'scale-x-0'" aria-hidden="true"></span>
                        </button>
                    @endforeach
                </div>

                @foreach ($groups as $i => [$label, $items, $empty, $muted])
                    <section id="res-panel-{{ $i }}" role="tabpanel" aria-labelledby="res-tab-{{ $i }}"
                             x-show="tab === {{ $i }}" @if ($i > 0) x-cloak @endif
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             class="panel mt-6 p-4 md:p-6">
                        @if ($items->isNotEmpty())
                            <ul>
                                @foreach ($items as $reservation)
                                    <x-student.reservation-row :reservation="$reservation" :muted="$muted" />
                                @endforeach
                            </ul>
                        @else
                            <div class="py-14 text-center">
                                <p class="text-sm text-foreground-muted">{{ $empty }}</p>
                                @if ($i === 0)
                                    <div class="mt-6">
                                        <x-public.button variant="primary" size="sm" :href="route('schedule.index')" :arrow="true">Browse Schedule</x-public.button>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </section>
                @endforeach
            </div>
        </div>
    </div>
@endsection
