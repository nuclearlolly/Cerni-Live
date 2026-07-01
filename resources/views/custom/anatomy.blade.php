@extends('layouts.app')
<link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

@section('title') 
    Anatomy 
@endsection
@section('sidebar')
    @include('world._sidebar')
@endsection
@section('second-sidebar')
    @include('custom._secondsidebar')
@endsection

@section('content')
{!! breadcrumbs(['World' => 'world', 'Anatomy Guide' => 'Anatomy']) !!}
    <h1>
        <img class="img-fluid" style="max-width:40px;" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Anatomy Guide
    </h1>

<div class="text-center mb-3">
    <img class="img-fluid" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dlslj1d-e9222979-385b-4e2b-a45b-3ff12014b721.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZGxzbGoxZC1lOTIyMjk3OS0zODViLTRlMmItYTQ1Yi0zZmYxMjAxNGI3MjEucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.p026Wxlgf0cEzHN5UgyyAzfg2WWVUIKwlg-Ziy4PH_o">
</div>
<div class="row align-items-stretch">
    <div class="col-lg-8 mb-3 pr-lg-2 d-flex flex-column">
        <div class="card mb-3 flex-grow-1">
            <div class="card-header" style="padding-bottom:0px;">
                <h2>Species Overview</h2>
            </div>
            <div class="card-body" style="padding-top:0px;">
                <div class="card mb-2">
                    <div class="card-body">
                        <p>test.</p>
                    </div>
                </div>
                <img class="img-fluid mb-2" src="https://cdn.prod.website-files.com/5b44edefca321a1e2d0c2aa6/5f442704ee9cc9404ea0548b_Dimensions-Animals-Horses-Shire-Horse-Size-Comparison.svg">
                <div class="card">
                    <div class="card-body">
                        <p>test.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="alert alert-info mb-0">
            <div class="pr-2">
                <em class="fas fa-info-circle"></em>
                <strong>Need help designing and submitting your Cerni?</strong>
                Check out our <strong>Newbie Guide</strong>!
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-3 pl-lg-2">
        <div class="card h-100">
            <div class="card-header text-center" style="padding-bottom:0px;">
                <h4>What are Cosmetics and Mutations?</h4>
            </div>
            <div class="card-body" style="padding-top:0px;">
                <div class="mb-3">
                    <h5 style="padding-bottom:0px;">Cosmetics</h5>
                    <div class= "text-center mb-1">
                        <img class="img-fluid" style="max-width:150px;" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                    </div>
                    <div class="card" style="margin-bottom:10px;">
                        <div class="card-body">
                            <p>test.</p>
                        </div>
                    </div>
                    <div class= "text-center">
                        <a href="{{ url('world/species/1/traits') }}" class="btn btn-outline-info">
                            View all Cosmetics
                        </a>
                    </div>
                </div>
                <div class="mb-3">
                    <h5 style="padding-bottom:0px;">Mutations</h5>
                    <div class= "text-center mb-1">
                        <img class="img-fluid" style="max-width:150px;" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                    </div>
                    <div class="card" style="margin-bottom:10px;">
                        <div class="card-body">
                            <p>test.</p>
                        </div>
                    </div>
                    <div class= "text-center">
                        <a href="{{ url('world/species/1/traits') }}" class="btn btn-outline-info">
                            View all Mutations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header">
                <h2>Species Breakdown</h2>
            </div>
            <div class="card-header">
                <ul class="nav nav-justified">
                    <li class="nav-item mb-2">
                        <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="AnatomyTab" data-toggle="tab" href="#anatomy" role="tab">Anatomy</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="LifeTab" data-toggle="tab" href="#life" role="tab">Life Cycle</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="SocietyTab" data-toggle="tab" href="#society" role="tab">Society</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="MagicTab" data-toggle="tab" href="#magic" role="tab">Magic</a>
                    </li>
                </ul>
            </div>
            <div class="card-body tab-content" style="padding-top:0px;">
                <div class="tab-pane fade show active" id="anatomy">
                    <div class="row align-items-stretch">
                        <div class="col-lg-9 pr-lg-2 d-flex">
                            <div class="card mb-3 flex-grow-1">
                                <div class="card-body">
                                    <p>test.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 mb-3 pl-lg-2">
                            <div class="card h-100">
                                <div class="card-body" style="padding-top:0px;">
                                    <div class="text-center">
                                        <img class="img-fluid"src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                        <a href="{{ url('world/species/1/traits') }}" class="btn btn-outline-info" style="margin-top:10px;">
                                            View all Base Traits
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3 align-items-stretch">
                        <div class="col-lg-4 pr-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Head</h3>
                                <div id="headCarousel" class="carousel slide" data-ride="carousel">
                                    <div class="carousel-inner">
                                        <div class="carousel-item active text-center" >
                                            <img class=" img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                        </div>
                                        <div class="carousel-item text-center" >
                                            <img class=" img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                        </div>
                                    </div>
                                    <a class="carousel-control-prev" href="#headCarousel" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon"></span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a class="carousel-control-next" href="#headCarousel" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon"></span>
                                        <span class="sr-only">Next</span>
                                    </a>
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <p>test.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 pl-lg-2 pr-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Horn</h3>
                                <div class="text-center">
                                    <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <p>test.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 pl-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Mouth</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <p>test.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <div class="row mb-3 align-items-stretch">
                        <div class="col-lg-4 pr-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Eyes</h3>
                                <div class="text-center">
                                    <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <p>test.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 pl-lg-2 pr-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Ears</h3>
                                <div class="text-center">
                                    <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <p>test.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 pl-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Nose</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <p>test.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <div class="row mb-3 align-items-stretch">
                        <div class="col-lg-4 pr-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Coat</h3>
                                <div class="text-center">
                                    <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <p>test.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 pl-lg-2 pr-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Hooves</h3>
                                <div class="text-center">
                                    <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                </div>
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <p>test.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 pl-lg-2 d-flex">
                            <div class="flex-fill">
                                <h3 class="h4">Tail</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <p>test.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <div class="row">
                        <div class="col-md-6 mb-40 mb-md-auto pr-lg-2">
                            <h3 class="h4">Body</h3>
                                <div class="text-center">
                                    <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                <p>test.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-md-auto pl-lg-2">
                            <h3 class="h4">Skeleton</h3>
                                <div class="text-center">
                                    <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                </div>
                            <div class="card mb-3">
                                <div class="card-body">
                                <p>test.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="society">
                    <div class="card">
                        <div class="card-body">
                            <p>Truly with how similar their world is to ours in some sense, Cerni society is not too far to our own, perhaps
                            a little more... Archaic. While their society is very advanced for their time, their world in set to what
                            we would describe as the late medieval times; large kingdom ruled by the royal family, towns and even villages cared by
                            the dukes and duchesses assigned to them. They do have access to many things we did not have access back then, all thanks
                            to their clever nature and some usage of magic; while yes visually anyone walking into a cerni town would think they are back in the time by a few
                            hundred years, soon would realize it is not such the case. Technology is not quite the same, instead of phones it is common to have little
                            flaming birds carry messages around, or just the regular sparrows found around for the poorer families. Medicine has also come a long way, the scientific
                            field is one admired by many actually! But not everything is so magical and nice, no, this world can be very cruel; cerni are not well viewed by most fae kind,
                            and for good reason; discrimination is not unheard of, but not for reasons such as gender or sexuality, no cerni nature make such matter so little unless you happen to
                            be expected to have heirs like the royal family does, no, instead many will judge you for how you conduct yourself, yours beliefs, your magic, social status... Without
                            the help from someone in power it can be a true challenge to climb the social ranks, as it is practically defined upon birth. But as the years pass things have been changing
                            a little, at least among the newer generations! It doesn't stop public executions or illegal activites from happening, but it offers some comfort.</p>
                            <img class="img-fluid" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dlslj1d-e9222979-385b-4e2b-a45b-3ff12014b721.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZGxzbGoxZC1lOTIyMjk3OS0zODViLTRlMmItYTQ1Yi0zZmYxMjAxNGI3MjEucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.p026Wxlgf0cEzHN5UgyyAzfg2WWVUIKwlg-Ziy4PH_o">
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="magic">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-md-auto">
                                    <img class="img-fluid" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dlslj1d-e9222979-385b-4e2b-a45b-3ff12014b721.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZGxzbGoxZC1lOTIyMjk3OS0zODViLTRlMmItYTQ1Yi0zZmYxMjAxNGI3MjEucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.p026Wxlgf0cEzHN5UgyyAzfg2WWVUIKwlg-Ziy4PH_o">
                                </div>
                                <div class="col-md-6 mb-md-auto">
                                    <p>test.</p>
                                </div>
                            </div>
                            <h3 class="text-center">Wild Magic</h3>
                            <div class="row">
                                <div class="col">
                                    <p>test.</p>
                                </div>
                                <div class="col-md-4 mb-md-auto">
                                    <img class="img-fluid" src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dlslj1d-e9222979-385b-4e2b-a45b-3ff12014b721.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZGxzbGoxZC1lOTIyMjk3OS0zODViLTRlMmItYTQ1Yi0zZmYxMjAxNGI3MjEucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.p026Wxlgf0cEzHN5UgyyAzfg2WWVUIKwlg-Ziy4PH_o">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="life">
                    <div class="card profile-currencies profile-assets-card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs">
                                <li class="nav-item"><a class="nav-link active" role="tab" href="#conception" data-toggle="tab">Conception & Gestation</a></li>
                                <li class="nav-item"><a class="nav-link" role="tab" href="#fawn" data-toggle="tab">Fawn, 0-1 year</a></li>
                                <li class="nav-item"><a class="nav-link" role="tab" href="#yearling" data-toggle="tab">Yearling, 1-14 years</a></li>
                                <li class="nav-item"><a class="nav-link" role="tab" href="#adolescent" data-toggle="tab">Juvenile, 15-20 years</a></li>
                                <li class="nav-item"><a class="nav-link" role="tab" href="#adult" data-toggle="tab">Adult, 21-69 years</a></li>
                                <li class="nav-item"><a class="nav-link" role="tab" href="#elder" data-toggle="tab">Elder, 70-110+ years</a></li>
                            </ul>
                        </div>
                        <div class="card-body tab-content">
                            <div id="conception" class="tab-pane fade show active">
                                test
                            </div>
                            <div id="fawn" class="tab-pane fade">
                                test
                            </div>
                            <div id="yearling" class="tab-pane fade">
                                test
                            </div>
                            <div id="adolescent" class="tab-pane fade">
                                test
                            </div>
                            <div id="adult" class="tab-pane fade">
                                test
                            </div>
                            <div id="elder" class="tab-pane fade">
                                test
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    var coll = document.getElementsByClassName("collapsible");
    var i;

    for (i = 0; i < coll.length; i++) {
        coll[i].addEventListener("click", function() {
            this.classList.toggle("active");
            var content = this.nextElementSibling;
            if (content.style.maxHeight) {
               content.style.maxHeight = null;
            } else {
                content.style.maxHeight = content.scrollHeight + "px";
            }
        });
    }

    let animate = document.getElementById("maskCircle");
        let svg = document.getElementById("xraySvg");

        function handleMove(e) {
            let x, y;

            if (e.touches) {
                // Handle touch events
                x = e.touches[0].clientX;
                y = e.touches[0].clientY;

                // Prevent scrolling during X-ray interaction
                e.preventDefault();
            } else {
                // Handle mouse events
                x = e.clientX;
                y = e.clientY;
            }

            // Get the position relative to the SVG container
            let svgRect = svg.getBoundingClientRect();
            x -= svgRect.left;
            y -= svgRect.top;

            // Set the circle position
            animate.setAttribute("cx", x);
            animate.setAttribute("cy", y);
        }

        // Add event listeners for both touch and mouse events
        svg.addEventListener('touchmove', handleMove, { passive: false });
        svg.addEventListener('mousemove', handleMove, false);
</script>

@endsection
