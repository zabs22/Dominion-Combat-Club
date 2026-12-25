@props(['word' => 'Jiu-Jitsu'])

{{-- Art-directed backdrop used when no photograph is available:
     stage lighting, a light beam, oversized outlined type and grain. --}}
<div {{ $attributes->merge(['class' => 'absolute inset-0 overflow-hidden bg-background']) }} aria-hidden="true">
    <div class="absolute inset-0 bg-[radial-gradient(55%_70%_at_72%_28%,#2b2b2b_0%,#161616_45%,#101010_80%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(40%_45%_at_88%_95%,rgba(198,40,40,0.35),transparent_70%)]"></div>
    <div class="absolute inset-0 bg-[linear-gradient(112deg,transparent_42%,rgba(255,255,255,0.045)_50%,transparent_58%)]"></div>
    <div class="grid-lines absolute inset-0 opacity-60"></div>

    <div class="hero-media absolute inset-y-0 right-[-4vw] flex flex-col justify-center">
        @foreach (collect(preg_split('/[\s\-]+/', $word))->filter()->take(2) as $part)
            <span class="block select-none font-display uppercase leading-[0.8] text-transparent [-webkit-text-stroke:1.5px_rgba(255,255,255,0.11)]"
                  style="font-size: clamp(12rem, 30vw, 30rem)">{{ $part }}</span>
        @endforeach
    </div>
</div>
