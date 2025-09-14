@extends('layouts.app')

@section('title', 'FAQ - NM Water Testing Laboratory')
@section('description', 'Frequently asked questions about water testing services, sample collection, results interpretation, and more.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Frequently Asked Questions
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Find answers to common questions about our water testing services and processes.
            </p>
        </div>
    </div>
</section>

<!-- Coming Soon Content -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">FAQ Section</h2>
            <p class="text-xl text-gray-600 mb-8">
                This page is currently under development. We're compiling comprehensive answers to frequently asked questions.
            </p>
            <div class="bg-blue-50 p-8 rounded-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">What's Coming:</h3>
                <ul class="text-left text-gray-700 space-y-2">
                    <li>• General testing questions</li>
                    <li>• Sample collection FAQs</li>
                    <li>• Understanding results</li>
                    <li>• Service-specific questions</li>
                    <li>• Technical questions</li>
                    <li>• Billing and administrative</li>
                </ul>
            </div>
            <div class="mt-8">
                <a href="{{ route('contact') }}" class="btn-primary">
                    Ask Us a Question
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
