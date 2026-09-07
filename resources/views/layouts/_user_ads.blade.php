@php
    $randomAd = \App\Models\UserAds::with('user')
        ->inRandomOrder()
        ->first();
@endphp

<div class="row">
    <div class="col-12">
        <div class="text-center" id="random-ad">
            @if ($randomAd)
                <i class="fas fa-bullhorn"></i>
                <strong>{!! $randomAd->user->displayName !!}:</strong>
                {{ $randomAd->text }}
            @endif
        </div>
    </div>
</div>

<script>
    function loadRandomAd() {
        const container = document.getElementById('random-ad');

        container.style.opacity = 0;

        fetch('/random-ad')
            .then(response => response.json())
            .then(ad => {
                if (ad) {
                    setTimeout(() => {
                        container.innerHTML = `
                            <i class="fas fa-bullhorn"></i>
                            <strong>${ad.user}:</strong>
                            ${ad.text}
                        `;

                        container.style.opacity = 1;
                    }, 300);
                }
            });
    }

    setInterval(loadRandomAd, 10000);
</script>

<style>
    #random-ad {
        transition: opacity 0.3s ease;
    }
</style>
