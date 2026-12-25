@extends('layouts.public')

@section('content')
    <x-public.hero />
    <x-public.sections.programs-section :programs="$programs" />
    <x-public.class-finder :programs="$programs" />
    <x-public.sections.academy-intro />
    <x-public.sections.schedule-section :schedule="$schedule" />
    <x-public.sections.app-showcase-section />
    <x-public.sections.coaches-section :coaches="$coaches" />
    <x-public.sections.video-testimonials-section />
    <x-public.sections.pricing-section />
    <x-public.sections.trial-cta-section />
    <x-public.sections.testimonials-section />
    <x-public.sections.faq-section />
    <x-public.sections.contact-section />
@endsection
