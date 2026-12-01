@props([
    'activeLayer' => 'activeLayer'
])

<!-- mapcn MapLegend Component -->
<x-ui.scientific-legend 
    :type="$activeLayer"
    {{ $attributes }} 
/>

