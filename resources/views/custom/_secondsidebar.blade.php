<ul class="text-center">
    <li class="sidebar-header text-center"><a href="http://localhost/prompts/13" class="card-link"><i class="fas fa-star fa-shake-icon mr-2"></i> Official Customs</a></li>
    <li class="sidebar-section p-2" style="padding-top: 5px !important;">
        <div class="card-body align-items-center">
            <div class="mb-3">
                <strong> Don't want to go through the process of designing a cerni yourself? 
                Commission an Official Design! </strong>
            </div>
            <div class= "text-center">
                <a href="https://lollycommissions.weebly.com/" class="btn btn-primary" style="color: #fff;">
                    Visit Commission Website
                </a>
            </div>
        </div>
    </li>
</ul>
<ul class="text-center align-items-center">
    <li class="sidebar-header"><a href="http://localhost/Archives" class="card-link"><i class="fas fa-star fa-shake-icon mr-2"></i>Fun Facts:</a></li>

    <li class="sidebar-section text-center align-items-center">
        <div class="card-body">
            <strong id="factDisplay"></strong>
        </div>
    </li>
</ul>
<script>
    (function newFact() {
        const facts = [
            '"Adult Cerni that identify as males are normally referred to as Stags, while those who identify as females are referred to as Does."',
            '"Cerni actually have metallic golden blood; it has made some fae creature believe they bleed literal gold, but such is not the case."',
            '"Fawns are born with their hooves covered by a soft, rubbery protective layer called eponychium, or more commonly known as "fairy fingers"!"',
        ];
        const randomFact = Math.floor(Math.random() * facts.length);
        document.getElementById('factDisplay').innerHTML = facts[randomFact];
    })();
</script>