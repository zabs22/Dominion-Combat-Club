@props(['payment'])

{{-- One recorded payment. The slot holds an action --}}
<li class="flex flex-wrap items-center gap-x-8 gap-y-2 border-t-2 border-line py-5">
    <p class="slot-time min-w-44">{{ $payment->price() }}</p>
    <div class="min-w-0 flex-1 basis-60">
        <p class="text-xl font-bold leading-snug break-words">{{ $payment->description }}</p>
        <p class="text-soft">Paid on {{ $payment->paid_on->format('F j, Y') }}@if ($payment->ends_on), valid until {{ $payment->ends_on->format('F j, Y') }}@endif</p>
    </div>
    {{ $slot }}
</li>
