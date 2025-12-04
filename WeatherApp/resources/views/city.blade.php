@extends('dashboard')

@section('title', $weather->location->city . ' | Weather')

        <div class="bg-white rounded-2xl shadow-lg p-6 text-center hover:shadow-xl transition">
            <h2 class="text-2xl font-semibold mb-2">
                {{ $weather->location->city }}
            </h2>

            <p class="text-gray-600">{{ $weather->condition->text }}</p>

            <img class="mx-auto my-4 w-20"
                 src="https:{{ $weather->condition->icon }}"
                 alt="Weather icon">

            <p class="text-xl"><strong>{{ $weather->temperature }}°C</strong></p>
            <p class="text-gray-700">Feels like: {{ $weather->feels_like }}°C</p>

            <p class="text-sm text-gray-500 mt-3">
                Updated: {{ $weather->timestamp }}
            </p>
        </div>

        <div class="max-w-6xl mx-auto py-10">

    <h2 class="text-2xl font-bold mb-4">Historical Data</h2>

    <table class="min-w-full bg-white rounded-xl shadow-lg overflow-hidden">
        <thead class="bg-gray-200 text-gray-700">
            <tr>
                <th class="py-3 px-4 text-left">Condition</th>
                <th class="py-3 px-4 text-left">Temp (°C)</th>
                <th class="py-3 px-4 text-left">Feels Like</th>
                <th class="py-3 px-4 text-left">Timestamp</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
            @foreach ($history as $item)
                <tr class="hover:bg-gray-100">
                    <td class="py-3 px-4">{{ $item->condition->text }}</td>
                    <td class="py-3 px-4">{{ $item->temperature }}</td>
                    <td class="py-3 px-4">{{ $item->feels_like }}</td>
                    <td class="py-3 px-4">{{ $item->timestamp }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

