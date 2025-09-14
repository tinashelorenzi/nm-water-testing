@extends('layouts.app')

@section('title', 'Sample Collection Guide - NM Water Testing Laboratory')
@section('description', 'Learn how to properly collect water samples for accurate testing results. Step-by-step guide for different water sources.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                How to Collect Your Water Sample
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Proper sampling is crucial for accurate results. Follow our step-by-step guide to ensure reliable testing.
            </p>
        </div>
    </div>
</section>

<!-- Coming Soon Content -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Sample Collection Guide</h2>
            <p class="text-xl text-gray-600 mb-8">
                This page is currently under development. We're working on comprehensive sample collection instructions for all water types.
            </p>
            <div class="bg-blue-50 p-8 rounded-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">What's Coming:</h3>
                <ul class="text-left text-gray-700 space-y-2">
                    <li>• Step-by-step tap water sampling</li>
                    <li>• Borehole/well water collection</li>
                    <li>• Surface water sampling techniques</li>
                    <li>• Pool/spa water collection</li>
                    <li>• Container requirements and preservation</li>
                    <li>• Transport and storage guidelines</li>
                </ul>
            </div>
            <div class="mt-8">
                <a href="{{ route('contact') }}" class="btn-primary">
                    Contact Us for Sample Collection Help
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
