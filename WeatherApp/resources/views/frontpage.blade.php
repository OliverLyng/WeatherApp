@extends('dashboard')

<div class="max-w-7xl mx-auto py-10">

    <h1 class="text-4xl font-bold mb-10 text-center">Today's Weather</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

        {{-- Berlin --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
            <h2 class="text-2xl font-semibold mb-2">
                {{ $weatherBerlin->location->city }}
            </h2>

            <p class="text-gray-600">{{ $weatherBerlin->condition->text }}</p>

            <img class="mx-auto my-4 w-20"
                 src="https:{{ $weatherBerlin->condition->icon }}"
                 alt="Weather icon">

            <p class="text-xl"><strong>{{ $weatherBerlin->temperature }}°C</strong></p>
            <p class="text-gray-700">Feels like: {{ $weatherBerlin->feels_like }}°C</p>

            <p class="text-sm text-gray-500 mt-3">
                Updated: {{ $weatherBerlin->timestamp }}
            </p>
        </div>

        {{-- Copenhagen --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
            <h2 class="text-2xl font-semibold mb-2">
                {{ $weatherCopenhagen->location->city }}
            </h2>

            <p class="text-gray-600">{{ $weatherCopenhagen->condition->text }}</p>

            <img class="mx-auto my-4 w-20"
                 src="https:{{ $weatherCopenhagen->condition->icon }}"
                 alt="Weather icon">

            <p class="text-xl"><strong>{{ $weatherCopenhagen->temperature }}°C</strong></p>
            <p class="text-gray-700">Feels like: {{ $weatherCopenhagen->feels_like }}°C</p>

            <p class="text-sm text-gray-500 mt-3">
                Updated: {{ $weatherCopenhagen->timestamp }}
            </p>
        </div>

        {{-- Paris --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
            <h2 class="text-2xl font-semibold mb-2">
                {{ $weatherParis->location->city }}
            </h2>

            <p class="text-gray-600">{{ $weatherParis->condition->text }}</p>

            <img class="mx-auto my-4 w-20"
                 src="https:{{ $weatherParis->condition->icon }}"
                 alt="Weather icon">

            <p class="text-xl"><strong>{{ $weatherParis->temperature }}°C</strong></p>
            <p class="text-gray-700">Feels like: {{ $weatherParis->feels_like }}°C</p>

            <p class="text-sm text-gray-500 mt-3">
                Updated: {{ $weatherParis->timestamp }}
            </p>
        </div>

    </div>

</div>


