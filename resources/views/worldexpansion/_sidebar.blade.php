<ul>
    <li class="sidebar-header"><a href="{{ url('world/info') }}" class="card-link">World Expanded</a></li>
    <li class="sidebar-section">
        <div class="sidebar-item"><a href="{{ url('world') }}">Encyclopedia</a></div>
    </li>
    @if (Settings::get('WE_glossary'))
        <li class="sidebar-section">
            <div class="sidebar-item"><a href="{{ url('world/glossary') }}" class="{{ set_active('world/glossary') }}">Glossary</a></div>
        </li>
    @endif
    <li class="sidebar-section">
        <div class="sidebar-section-header">Geography</div>
        <div class="sidebar-item"><a href="{{ url('world/info') }}" class="{{ set_active('world/location-types*') }}">Map</a></div>
        <div class="sidebar-item"><a href="{{ url('world/locations') }}" class="{{ set_active('world/locations*') }}">Locations</a></div>
    </li>
</ul>
