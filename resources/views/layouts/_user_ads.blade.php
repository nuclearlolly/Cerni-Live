@php
    $randomAd = \App\Models\UserAds::with('user')->inRandomOrder()->first();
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
    @if ($randomAd)
        let adInterval = setInterval(loadRandomAd, 10000);

        function loadRandomAd() {
            const container = document.getElementById('random-ad');

            fetch('/random-ad')
                .then(response => response.json())
                .then(ad => {
                    if (!ad) {
                        clearInterval(adInterval);
                        return;
                    }

                    container.style.opacity = 0;

                    setTimeout(() => {
                        container.innerHTML = `
                        <i class="fas fa-bullhorn"></i>
                        <strong>${ad.user}:</strong>
                        ${ad.text}
                    `;

                        container.style.opacity = 1;
                    }, 300);
                });
        }
    @endif
</script>

<style>
    #random-ad {
        transition: opacity 0.3s ease;
    }
</style>
