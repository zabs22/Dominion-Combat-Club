@extends('layouts.public')

@section('content')
    <x-public.hero />
    <x-public.sections.academy-intro :programs="$programs" />
    <x-public.sections.programs-section :programs="$programs" />
    <x-public.sections.why-train-section />
    <x-public.sections.schedule-section :schedule="$schedule" />
    <x-public.sections.coaches-section :coaches="$coaches" />
    <x-public.sections.trial-cta-section />
    <x-public.sections.testimonials-section />
    <x-public.sections.faq-section />
    <x-public.sections.contact-section />
@endsection