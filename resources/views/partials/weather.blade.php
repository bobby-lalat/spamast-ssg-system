{{-- $weather and $weatherLabel come from the View composer in AppServiceProvider --}}
<div class="card">
    <h3 style="margin-bottom:10px;color:#ede9fe">Weather in Malita</h3>
    @if ($weather)
        <div class="stats" style="margin-bottom:8px">
            <div class="stat"><small>Temperature</small><strong>{{ data_get($weather, 'temperature_2m') }} &deg;C</strong></div>
            <div class="stat"><small>Humidity</small><strong>{{ data_get($weather, 'relative_humidity_2m') }} %</strong></div>
            <div class="stat"><small>Wind</small><strong>{{ data_get($weather, 'wind_speed_10m') }} km/h</strong></div>
            <div class="stat"><small>Conditions</small><strong style="font-size:20px">{{ $weatherLabel }}</strong></div>
        </div>
    @else
        <p style="color:#a1a1b5">Weather is currently unavailable</p>
    @endif
    <small style="color:#8a8aa3">Weather data by <a href="https://open-meteo.com/" target="_blank" rel="noopener" style="color:#a78bfa">Open-Meteo</a></small>
</div>
