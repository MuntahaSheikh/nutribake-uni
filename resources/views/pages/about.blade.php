@extends('layouts.app')

@section('title', 'NutriBake — Functional Bakery & Nutrition Science')
@section('meta_description', 'NutriBake: Nutrition Meets Baking. Functional bakery formulations combining food science, sensory evaluation, and dietary recommendations.')

@section('content')
<div class="py-12 sm:py-24 px-4 sm:px-8 lg:px-12 max-w-6xl mx-auto space-y-16 sm:space-y-24">

    <!-- Hero Section -->
    @include('partials.about.hero')

    <!-- Profile Banner Card -->
    @include('partials.about.profile-banner')

    <!-- Purpose & Capabilities -->
    @include('partials.about.purpose-capabilities')

    <!-- Methodology / Workflow -->
    @include('partials.about.methodology')

    <!-- Signature Formulations -->
    @include('partials.about.signature-formulations')

    <!-- Supervisors & Mentors Section -->
    @include('partials.about.supervisors')

    <!-- Meet Project Teams -->
    @include('partials.about.teams')

    <!-- Digital Architecture / Tech Stack -->
    @include('partials.about.tech-stack')

</div>
@endsection