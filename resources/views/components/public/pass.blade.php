{{-- Free trial pass. Slots: holder, session, stub --}}
<div {{ $attributes->merge(['class' => 'lean-wrap']) }} data-lean>
    <div class="pass flood lean">
        <p class="t-card">Free trial pass</p>
        <div class="mt-8 min-h-[4.5rem]"><p class="text-[0.9375rem] opacity-80">{{ $holderLabel ?? 'Name' }}</p><p class="text-xl font-bold break-words">{{ $holder }}</p></div>
        <div class="mt-3 min-h-[7.5rem]"><p class="text-[0.9375rem] opacity-80">Class</p>{{ $session }}</div>
        <div class="mt-12 flex min-h-8 items-center justify-between gap-4 font-semibold">{{ $stub }}</div>
    </div>
</div>
