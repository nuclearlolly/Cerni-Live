<ul>
    <li class="sidebar-header"><a href="{{ url('world') }}" class="card-link">Encyclopedia</a></li>
    <li class="sidebar-section">
        <div class="sidebar-section-header">Explore</div>
        <div class="sidebar-item"><a href="{{ url('world/info') }}">World</a></div>
        <div class="sidebar-item"><a href="{{ url('world/' . __('volumes.library')) }}" class="{{ set_active('world/' . __('volumes.library')) }}">{{ ucfirst(__('volumes.library')) }}</a></div>
        <div class="sidebar-item"><a href="{{ url('world/seasons') }}" class="{{ set_active('world/seasons*') }}">Seasons</a></div>
    </li>
    <li class="sidebar-section">
        <div class="sidebar-section-header">Characters</div>
        <div class="sidebar-item"><a href="{{ url('Anatomy') }}" class="{{ set_active('Anatomy') }}">Anatomy Guide</a></div>
        <div class="sidebar-item"><a href="https://www.cerniarpg.com/world/species/1/traits" class="https://www.cerniarpg.com/world/species/1/traits*') }}">Base Traits</a></div>
        <div class="sidebar-item"><a href="{{ url('world/traits') }}" class="{{ set_active('world/traits*') }}">All Traits</a></div>
        @if (config('lorekeeper.extensions.visual_trait_index.enable_universal_index'))
            <div class="sidebar-item"><a href="{{ url('world/universaltraits') }}" class="{{ set_active('world/universaltraits*') }}">Universal Trait Index</a></div>
        @endif
        @if (config('lorekeeper.extensions.visual_trait_index.enable_all_trait_index'))
            <div class="sidebar-item"><a href="{{ url('world/all-traits-index') }}" class="{{ set_active('world/all-traits-index*') }}">All Traits Index</a></div>
        @endif
    </li>
    <li class="sidebar-section">
        <div class="sidebar-section-header">Items</div>
        <div class="sidebar-item"><a href="{{ url('world/items') }}" class="{{ set_active('world/items*') }}">All Items</a></div>
        <div class="sidebar-item"><a href="{{ url('world/currencies') }}" class="{{ set_active('world/currencies*') }}">All Currencies</a></div>
        <div class="sidebar-item"><a href="{{ url('world/pets') }}" class="{{ set_active('world/pets*') }}">All Pets</a></div>
        <div class="sidebar-item"><a href="{{ url('world/loot-tables') }}" class="{{ set_active('world/loot-tables*') }}">Loot Tables</a></div>
        <div class="sidebar-item"><a href="{{ url('world/collections') }}" class="{{ set_active('world/collections*') }}">Collections</a></div>
        <div class="sidebar-item"><a href="{{ url('world/awards') }}" class="{{ set_active('world/awards*') }}">All Awards</a></div>
        <div class="sidebar-item"><a href="{{ url('world/borders') }}" class="{{ set_active('world/borders*') }}">User Borders</a></div>
    </li>
    <li class="sidebar-section">
        <div class="sidebar-section-header">Other</div>
        <div class="sidebar-item"><a href="{{ url('world/criteria-guides') }}" class="{{ set_active('world/criteria-guides*') }}">Criteria Guides</a></div>
    </li>
</ul>
