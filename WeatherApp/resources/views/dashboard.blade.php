<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Weather App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<form action="{{ route('weather.show', ['location' => 'placeholder']) }}"  
      method="GET" 
      onsubmit="this.action = '/' + document.getElementById('cityInput').value">
    
    <input type="text" id="cityInput" name="city" placeholder="Enter a city..." required>
    <button type="submit">Search</button>
</form>
