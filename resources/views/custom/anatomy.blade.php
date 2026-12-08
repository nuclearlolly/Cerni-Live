@extends('layouts.app')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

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
        <img class="img-fluid" style="max-width:40px;"
            src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
        Anatomy Guide
    </h1>
    <div class="card-header">
        <ul class="nav nav-justified">
            <li class="nav-item mb-2">
                <a class="nav-link btn btn-primary active" style="margin-right:5px; margin-left:5px;" id="InteractTab" data-toggle="tab" href="#interact" role="tab">Interactive Image</a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="WholeTab" data-toggle="tab" href="#whole" role="tab">Whole Image</a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="SkeletonTab" data-toggle="tab" href="#skeleton" role="tab">Skeletal Image</a>
            </li>
        </ul>
    </div>

    <div class="card-body tab-content" style="padding-top:0px;">
        <div class="tab-pane fade show active" id="interact">
            <div class="text-center">
                <svg id="xraySvg" class="img-fluid w-100" style="display:block; width:100%; height:auto;" viewBox="0 0 1600 900" preserveAspectRatio="xMidYMid meet">
                    <image xlink:href="https://f2.toyhou.se/file/f2-toyhou-se/images/122855984_hH9jbIVainu81bo.png?1783492862" x="0" y="0" width="1600" height="900" />

                    <clipPath id="XrayMask">
                        <circle id="maskCircle" cx="50%" cy="50%" r="10%" />
                    </clipPath>

                    <image clip-path="url(#XrayMask)" xlink:href="https://f2.toyhou.se/file/f2-toyhou-se/images/123123054_PCsj6be6POeRiRo.png?1783492877" x="0" y="0" width="1600" height="900" />
                </svg>
            </div>
        </div>
        <div class="tab-pane fade" id="whole">
            <img class="img-fluid w-100" style="display:block; width:100%; height:auto;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/122855984_hH9jbIVainu81bo.png?1783492862" alt="">
        </div>

        <div class="tab-pane fade" id="skeleton">
            <img class="img-fluid w-100" style="display:block; width:100%; height:auto;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/123213498_VihHluEQp7MU7TE.png?1783492871" alt="">
        </div>
    </div>
    <div class="alert alert-info mb-3">
        <div class="pr-2">
            <em class="fas fa-info-circle"></em>
            This fullbody can be downloaded as an official base on our <strong>Ko-fi shop</strong>! You can also find other official bases there.
        </div>
    </div>
    <div class="row align-items-stretch">
        <div class="col-lg-8 mb-3 pr-lg-2 d-flex flex-column">
            <div class="card mb-3 flex-grow-1">
                <div class="card-header" style="padding-bottom:0px;">
                    <h2>Species Overview</h2>
                </div>
                <div class="card-body" style="padding-top:0px;">
                    <div class="card mb-2">
                        <div class="card-body" style="padding-bottom:10px;">
                            <p>Cerni are a fictional deer-like species, inspired mainly by unicorns; Normally lean and tall, they have a natural charm to them, elegance ingrained deep into their kind. Of course, you have a few outliers here and there,
                                but being such proud creatures, most traditional Cerni might prefer dying over admitting the possibility of flaws in their kind, which made the lives of such outliers much more challenging before recent times.</p>
                            <p>Built for speed and evasion, most Cerni aren't built for direct combat; it doesn't make them any less dangerous. Their species has evolved to be incredibly resourceful, and just one wrong move from whoever they are facing
                                may as well mean being impaled by their horn or being torn apart by their sharp canines. The only notable difference between females and males is a very small difference in height, with females being slightly shorter than
                                males by a few inches.</p>
                        </div>
                    </div>
                    <img class="img-fluid mb-2" src="https://f2.toyhou.se/file/f2-toyhou-se/images/122858211_xFQkrR3LzXTD4RK.png?1783060774">
                    <div class="card mb-3">
                        <div class="card-body">
                            <p>Cerni exhibit considerable variation in terms of their height, size, and weight, with these traits being largely determined by genetic factors and lifestyle. Standing anywhere between <strong>4 feet and 7 inches (about
                                    145cm) tall to 6 feet (about 185cm) tall</strong> at the shoulders.</p>
                            <div class="alert alert-info mb-0">
                                <div class="pr-2">
                                    <em class="fas fa-exclamation"></em>
                                    Certain mutations, such as <strong>Beast Sized</strong> and <strong>Miniature</strong>, make it possible for Cerni to have different heights and body proportions; make sure to read their descriptions!
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3>Do prosthetics exist in Cerni?</h3>
                    <div class="row align-items-stretch">
                        <div class="col-md-5 pr-lg-2">
                            <div class="text-center">
                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/123276072_umhoz5n5ZWsyu0u.png?1783617467">
                            </div>
                        </div>
                        <div class="col-md-7  pl-lg-2 d-flex flex-column">
                            <div class="card flex-grow-1">
                                <div class="card-body" style="padding-bottom:10px;">
                                    <p>Injury can happen to any creature, even Cerni, and some may be life-changing. Losing a leg, an eye, a chunk of your horn, or simply born like it- Luckily, many individuals have pushed for technological advances to
                                        help those with disabilities!</p>
                                    <p>While not every Cerni may have access to the most advanced prosthetics on the market, there are many other options; prosthetics made of wood and other natural resources that can be found easily enough are very
                                        common among poverty, while those with better social status get to have ones made of a mix of hard and fine metals.</p>
                                </div>
                                <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                    <div class="pr-2">
                                        <em class="fas fa-info-circle"></em>
                                        No items are required to give your Cerni prosthetics, however, the prosthetic must resemble the original body part (Example: You can't replace a missing hoof with a hand prosthetic).
                                    </div>
                                </div>
                            </div>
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
                            <img class="img-fluid img-move" style="max-width:150px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/122858661_8vrRCnKFh8hqUkC.png">
                        </div>
                        <div class="card mb-3" style="margin-bottom:10px;">
                            <div class="card-body" style="padding-bottom:10px;">
                                <p>Cosmetics are purely visual traits that Cerni have access to, allowing them to more easily change their looks to their liking. Cosmetic Traits can be bought at the <strong>Glamour & Beauty Cosmetics</strong> shop.</p>
                                <p>It is very common for Cerni of all ages to make use of it, be it for aesthetic reasons, look more unique, those who are not so happy with their own appearance, etc. It is very popular among the younger folk!</p>
                                <p>Cosmetic Traits can be added and removed from a Cerni at any point without the addition of any item. They cannot be passed down to offspring.</p>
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
                            <img class="img-fluid img-move" style="max-width:150px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/122860702_TUdKzXlLLdv9Ehc.png">
                        </div>
                        <div class="card mb-3" style="margin-bottom:10px;">
                            <div class="card-body" style="padding-bottom:10px;">
                                <p>Mutations are traits Cerni are born with lore-wise (but can be added to existing Cerni at any point); they are extremely rare and looked down upon, mainly because of the implications they may have, as many Cerni believe
                                    such to be some sort of divine punishment. Even with no proof of such. Mutation Traits can be bought at the <strong>Bio Alterations Laboratory</strong> shop.</p>
                                <p>To remove a mutation that has been inherited/added to a Cerni, users are required to attach a <strong>Design Change</strong> token to their submission.</p>
                                <p>Mutations have a 5% chance of being inherited; this percentage can be increased by using <strong>Tender Kin</strong> as a boost item (increases it to 15%).</p>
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
                            <a class="nav-link btn btn-primary active" style="margin-right:5px; margin-left:5px;" id="AnatomyTab" data-toggle="tab" href="#anatomy" role="tab">Anatomy</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="Colorstab" data-toggle="tab" href="#colors" role="tab">Colors</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="LifeTab" data-toggle="tab" href="#life" role="tab">Life Cycle</a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link btn btn-primary" style="margin-right:5px; margin-left:5px;" id="SocietyTab" data-toggle="tab" href="#society" role="tab">Society</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body tab-content" style="padding-top:0px;">
                    <div class="tab-pane fade show active" id="anatomy">
                        <div class="row align-items-stretch">
                            <div class="col-lg-9 pr-lg-2 d-flex">
                                <div class="card mb-3 flex-grow-1">
                                    <div class="card-body">
                                        <p>Cerni also count with <strong>Base Traits</strong>, those are divided into two rarities:</p>
                                        <p>➺ <a class="display-rarity" style="color: #f56dafff;">Dominant Traits</a> (higher chances of being inherited by offspring, requires no item to be added to a Cerni).</p>
                                        <p>➺ <a class="display-rarity" style="color: #62cdf4ff;">Recessive Traits</a> (15% chance of being inherited by offspring, requires a <strong>Recessive Trait</strong> token).</p>
                                        <p>Every Cerni must have at least one base trait for each category (Horn, Ears, Eyes, and Tail). To make any changes such as removing or trading traits (Example: You have a cerni with Small Horn but would like to
                                            change it to Long Tail), you must use a <strong>Design Change</strong> token.</p>
                                        <div class="alert alert-info mb-0">
                                            <div class="pr-2">
                                                <em class="fas fa-exclamation"></em>
                                                <strong>Recessive Trait</strong> tokens can only be used ONCE; meaning that if you remove a recessive trait from your Cerni, you will not be returned the token.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 mb-3 pl-lg-2 d-flex">
                                <div class="card h-100 w-100 d-flex flex-column">
                                    <div class="card-body d-flex flex-column">
                                        <div class="text-center">
                                            <img class="img-fluid img-move" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                        </div>
                                        <div class="mt-auto text-center pt-3">
                                            <a href="{{ url('world/species/1/traits') }}" class="btn btn-outline-info">
                                                View all Base Traits
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-stretch">
                            <div class="col-lg-4 pr-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Head</h3>
                                    <div id="headCarousel" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner">
                                            <div class="carousel-item active text-center">
                                                <img class=" img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                            </div>
                                            <div class="carousel-item text-center">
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
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p>Deer-like head, being straight and horizontal in profile, creating a long, tapered snout; some cerni may have a more egg-shaped head, similar to Bull Terriers, with a slight downward curve from the top of
                                                the skull to the tip of the nose. Whiskers are present on the tip of the muzzle and above the eyes.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 pl-lg-2 pr-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Horn</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p style="margin-bottom:0px;">Made from the same material as their hoof, the horn is normally smooth and straight. It can be any color and even have patterns on it, such as lines, dots, gradients, etc. It is
                                                the sole source of their magic and glows when being used.</p>
                                        </div>
                                        <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                            <div class="pr-2">
                                                <em class="fas fa-info-circle"></em>
                                                To learn more about their magic, check the <strong>Principles of Magic</strong> book in the Library!
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 pl-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Mouth</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p>With exactly 42 teeth, Cerni's teeth are adapted for an omnivore diet (despite being mainly a carnivore), with six large canines (four on the top and two on the bottom). Their tongue is covered in hundreds
                                                of tiny, backward-facing hooks called papillae, giving their tongue a sandpaper-like texture.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-stretch">
                            <div class="col-lg-4 pr-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Eyes</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p style="margin-bottom:0px;">Front-facing eyes, with rounded pupils that can shrink into a thin line. Cerni have a third eyelid, known as the palpebra tertia, tucked into the corner of their eyes. The sclera
                                                must be a lighter color than the iris. Their eyes naturally glow when using their magic; how bright they glow depends on how much magic they are using at the moment.</p>
                                        </div>
                                        <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                            <div class="pr-2">
                                                <em class="fas fa-info-circle"></em>
                                                Cerni can have darker scleras with the <strong>Dim Eyes trait.</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 pl-lg-2 pr-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Ears</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p style="margin-bottom:0px;">Deer-like ears, wide in the middle and tapering to a point. Measuring about half the length of the head. They are extremely sensitive and thin, easy to damage if one isn't
                                                careful. Because of that, earrings are not very common in the working class due to the risk of getting caught on something and damaged.</p>
                                        </div>
                                        <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                            <div class="pr-2">
                                                <em class="fas fa-info-circle"></em>
                                                Cerni can have different shape/lenghts of ears with the <strong>Rounded Ears, Long Ears, and Tiny Ears traits.</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 pl-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Nose</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p>The nose, also known as the rhinarium, is present on the tip of the muzzle. This area is hairless with a slight texture, usually cold and slightly wet. Cerni has an incredible sense of smell, evolved to
                                                detect prey hundreds of miles away; for that reason, most Cerni are not very fond of strong smells and prefer subtle perfumes. It is considered very rude to wear strong smells in public.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-stretch">
                            <div class="col-lg-4 pr-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Coat</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p style="margin-bottom:0px;">Their coat can vary greatly in color, length, density, markings, and texture. Colors and markings must all be natural,
                                                if they can be found commonly in real mammals, they can be seen in Cerni.
                                                To learn more about coat colors, skin colors and markings, check <strong>Colors</strong>.
                                                For unrealistic colors and coats, cosmetics are an option; however, offspring will only inherit the natural colors and markings.</p>
                                        </div>
                                        <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                            <div class="pr-2">
                                                <em class="fas fa-info-circle"></em>
                                                Cerni can be fully or partially hairless with the <strong>Hairless mutation.</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 pl-lg-2 pr-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Hooves</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p style="margin-bottom:0px;">Deer-like hooves, better described as cloven (split) hooves consisting of two hard outer toes and two smaller, vestigial "dewclaws" located further up and behind the leg.
                                                Together, they form a distinct heart-shaped print! Size, width, and shape of the hooves can vary from individual to individual; some have wider hooves similar to cows, while others have thinner hooves. The
                                                only kind of care hooves usually need is being trimmed monthly.</p>
                                        </div>
                                        <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                            <div class="pr-2">
                                                <em class="fas fa-info-circle"></em>
                                                Cerni can have an extra vestigial dewclaw with the <strong>Polydactyly mutation.</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 pl-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Tail</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p>Cerni's tail is normally quite long; its length can vary from twice the length of the torso to about the same length, the torso being from chest to rear (unless the Cerni has Long or Short Tail traits). They
                                                are extremely prehensile and flexible, being able to curl and coil in any direction. Accidents can still happen, in which a tail might end up with a kink, be broken, or even be amputated in the worst cases.
                                                Prosthetic tails are not common but they do exist, usually only wealthier Cerni have access to such luxury.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="colors">
                        <div class="row align-items-stretch">
                            <div class="col-lg-6 pr-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4 mb-2" style="margin-bottom:0px;">Skin</h3>
                                    <div class="text-center mb-2">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/127852527_phw5FFdHjxzKSYS.png?1789694764">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p style="margin-bottom:0px;">Cerni's skin must always be a natural color, such as the one shown above; you can do minor tweaks to the gradients on top,
                                                but avoid stepping too far from it and risk it looking unnatural, such as making it too saturated, etc. Cerni can also have things such as freckles,
                                                beauty spots, etc; those still have to be a natural color, same for scars. The only exception being tattoos, which can be done for free
                                                without the need to attach any items to it.
                                            </p>
                                        </div>
                                        <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                            <div class="pr-2">
                                                <em class="fas fa-info-circle"></em>
                                                The Dye potion can also be used for unnatural skin colors.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 pl-lg-2 d-flex">
                                <div class="d-flex flex-column flex-fill">
                                    <h3 class="h4" style="margin-bottom:0px;">Markings</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/127853253_qWjOKcamiDqi9c3.png">
                                    </div>
                                    <div class="card mb-3 flex-fill d-flex flex-column">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p style="margin-bottom:0px;">Cerni can have all sorts of markings, as long as they can be found in <strong>real life mammals</strong>. They can also be combined
                                                and tweaked a little for more unique markings, like stripes that are a little more wavy, etc. While certain markings can be found in real animals that resemble
                                                shapes like hearts, stars, etc. If they look too defined, you will need <strong>Shaping Paint</strong>.</p>
                                        </div>
                                        <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                            <div class="pr-2">
                                                <em class="fas fa-info-circle"></em>
                                                Markings must still be a natural color like the rest of the coat.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h3 class="h4">Coat</h3>
                        <div class="card mb-3">
                            <div class="card-body">
                                <p>Cerni's coat can be any color, as long as it appears in <strong> real life mammals</strong>, just like markings. However,
                                    some small tweaks in hue are allowed, such as a reddish brown or bluish grey. Below are a few examples of colors with gradients
                                    of what sort of colors cerni can come in! You are not required to color pick from the examples below, but we encourage you to not use colors
                                    too outside of those gradients, such as oversaturated colors, etc. You are also allowed to mix/match the palettes below and use multiple on the same design.</p>
                                <div class="alert alert-info mb-0">
                                    <div class="pr-2">
                                        <em class="fas fa-exclamation"></em>
                                        <strong>Dye potions</strong> can be used to change the coat color; however, you must still have the natural color palette listed in the reference, as that palette is what is passed down to offspring.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card" style="border-top-right-radius: 1.8em; border-top-left-radius: 1.7em; box-shadow: 0px 0px 6px 3px rgba(70, 0, 136, 0.08); padding-bottom: 0px;">
                            <button class="collapsible text-center">
                                <h5>Show Natural Coat Colors ▾</h5>
                            </button>
                            <div class="content" style="border-bottom-right-radius: 0em; border-bottom-left-radius: 0em; padding-left: 30px; padding-right: 30px; background-color: #5114a200;">
                                <div class="row align-items-stretch pl-lg-3">
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacqp-3c82c6a3-9b84-4c24-8965-a092e03791f6.png/v1/fill/w_1280,h_1280/colors_4__by_nuclearlolly_dmuacqp-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNxcC0zYzgyYzZhMy05Yjg0LTRjMjQtODk2NS1hMDkyZTAzNzkxZjYucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.iLYDJ3sw1z8K4WS-YyM1BMrQ-uxn1Ayl95NFwqFUDvE">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacr0-1f188354-5839-4004-80ff-8cca71980b77.png/v1/fill/w_1280,h_1280/colors_2__by_nuclearlolly_dmuacr0-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNyMC0xZjE4ODM1NC01ODM5LTQwMDQtODBmZi04Y2NhNzE5ODBiNzcucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.hlJ5cMu14mE_NlIf1iowBvrtCVzh5RXAaiITbFiSrwk">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacqf-afbd3ea1-22bf-4240-9118-975c48c0c2cf.png/v1/fill/w_1280,h_1280/colors_5__by_nuclearlolly_dmuacqf-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNxZi1hZmJkM2VhMS0yMmJmLTQyNDAtOTExOC05NzVjNDhjMGMyY2YucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.6LVR_5Io7IFgdbCr0n5_qXtr2_ZpABEqZA1w-fh3W1Y">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacq0-9fd7555a-62bc-43bc-b6ce-2afbdad291f9.png/v1/fill/w_1280,h_1280/colors_7__by_nuclearlolly_dmuacq0-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNxMC05ZmQ3NTU1YS02MmJjLTQzYmMtYjZjZS0yYWZiZGFkMjkxZjkucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.9GvGRHfZWZly91_GdQvpWIijnJciWG-g6wQnkzinNbU">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacpq-931cbe85-3e7a-42e3-8d08-b06ed9b95718.png/v1/fill/w_1280,h_1280/colors_8__by_nuclearlolly_dmuacpq-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNwcS05MzFjYmU4NS0zZTdhLTQyZTMtOGQwOC1iMDZlZDliOTU3MTgucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.kqzeNOQTcsnFLLKnsfKi7L5Y5FDyp9dl_G-GGoUhqQA">
                                        </div>
                                    </div>
                                </div>
                                <div class="row align-items-stretch pl-lg-3">
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacpe-73d2bd3f-1f7a-4aa3-be25-f0f4ac0ad445.png/v1/fill/w_1280,h_1280/colors_9__by_nuclearlolly_dmuacpe-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNwZS03M2QyYmQzZi0xZjdhLTRhYTMtYmUyNS1mMGY0YWMwYWQ0NDUucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.b-abR2SHWij1gJEK714oWrcoJW1-IqfVK-P3DYpxFuw">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacp3-79f47326-0b44-4bf3-a457-9cb172f3fd2d.png/v1/fill/w_1280,h_1280/colors_10__by_nuclearlolly_dmuacp3-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNwMy03OWY0NzMyNi0wYjQ0LTRiZjMtYTQ1Ny05Y2IxNzJmM2ZkMmQucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.d1NJVOqL9X07KpErXXygQ6HWBnTcVd9asFXGL3BwZ2U">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacor-a4218aa7-99a7-4ae5-b0be-4271554d3d96.png/v1/fill/w_1280,h_1280/colors_11__by_nuclearlolly_dmuacor-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNvci1hNDIxOGFhNy05OWE3LTRhZTUtYjBiZS00MjcxNTU0ZDNkOTYucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.0RXfpZg2ocXbwjun4bD5QbOVPjk7f6tBQego9CCo2fo">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacns-02881c61-96c3-4113-b428-3985f9de4106.png/v1/fill/w_1280,h_1280/colors_14__by_nuclearlolly_dmuacns-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNucy0wMjg4MWM2MS05NmMzLTQxMTMtYjQyOC0zOTg1ZjlkZTQxMDYucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.ib2U9suQk6ZIyCOaw1r2yPQamcacD13wjH1ua6-vu10">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacnc-2830bd20-a775-48bd-a7ad-936a1dffe62d.png/v1/fill/w_1280,h_1280/colors_16__by_nuclearlolly_dmuacnc-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNuYy0yODMwYmQyMC1hNzc1LTQ4YmQtYTdhZC05MzZhMWRmZmU2MmQucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.mwKctt9mo-Ta_p-veugL9beNyQ6Pn_ikZ8AcU5K_8dc">
                                        </div>
                                    </div>
                                </div>
                                <div class="row align-items-stretch pl-lg-3">
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacmd-ee770d5c-23c3-4c35-b835-615bb7eb9328.png/v1/fill/w_1280,h_1280/colors_20__by_nuclearlolly_dmuacmd-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNtZC1lZTc3MGQ1Yy0yM2MzLTRjMzUtYjgzNS02MTViYjdlYjkzMjgucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.3ztDmrVp0LdFSUU5i5wX5GHSBZdVPmM4jZC_gF0JHqk">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacly-0bb4f5cd-f384-413c-a337-4dd3a5f6294f.png/v1/fill/w_1280,h_1280/colors_21__by_nuclearlolly_dmuacly-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNseS0wYmI0ZjVjZC1mMzg0LTQxM2MtYTMzNy00ZGQzYTVmNjI5NGYucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.rkrZz8jKIdQrr2d-EPypkGS5h9NAACBDfXM2r4pYiWQ">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacku-24de6b4e-fb98-4041-b680-a53cb4e0caf9.png/v1/fill/w_1280,h_1280/colors_25__by_nuclearlolly_dmuacku-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNrdS0yNGRlNmI0ZS1mYjk4LTQwNDEtYjY4MC1hNTNjYjRlMGNhZjkucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.I3e08UJXNu_1PHabbr6T8XNcivYdWeJG1oFig_4jC_E">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuackk-456bfd42-a7b0-4af8-b5cc-4fdd737903c3.png/v1/fill/w_1280,h_1280/colors_26__by_nuclearlolly_dmuackk-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNray00NTZiZmQ0Mi1hN2IwLTRhZjgtYjVjYy00ZmRkNzM3OTAzYzMucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.KywGdWy1ZhMqw395TEh4pFxXvIKWuzZ09zDAYtm4fw4">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuack6-0af39b1c-ce4e-46fc-a870-654a1759f268.png/v1/fill/w_1280,h_1280/colors_28__by_nuclearlolly_dmuack6-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNrNi0wYWYzOWIxYy1jZTRlLTQ2ZmMtYTg3MC02NTRhMTc1OWYyNjgucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.ZjyojTj-m3h9eRRaNJWqwgAHQKQitPu42gK_roHwi50">
                                        </div>
                                    </div>
                                </div>
                                <div class="row align-items-stretch pl-lg-3">
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacj1-a4ecb507-e722-4f8d-8ca1-2676c02e5c88.png/v1/fill/w_1280,h_1280/colors_33__by_nuclearlolly_dmuacj1-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNqMS1hNGVjYjUwNy1lNzIyLTRmOGQtOGNhMS0yNjc2YzAyZTVjODgucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.tljiFb3Zgi0W6X7DCudTQi4-hM8zKqLlbbyqysX0GIY">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacis-513f167f-6ff9-4c16-bfe4-2ed7a95fbd88.png/v1/fill/w_1280,h_1280/colors_34__by_nuclearlolly_dmuacis-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNpcy01MTNmMTY3Zi02ZmY5LTRjMTYtYmZlNC0yZWQ3YTk1ZmJkODgucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.3OUq32_dQIep-mziNF-AQPL9u-Ps2dX-JNagFgX07wQ">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacii-104c3b62-1e9c-40a9-b180-71988640a1ab.png/v1/fill/w_1280,h_1280/colors_35__by_nuclearlolly_dmuacii-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNpaS0xMDRjM2I2Mi0xZTljLTQwYTktYjE4MC03MTk4ODY0MGExYWIucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.e8U9JjF48592zi6psMBfhCWzTFmttyfTnPK3HsZLG5c">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuachs-24a63ede-b86d-4869-a92b-aa0b287586e2.png/v1/fill/w_1280,h_1280/colors_38__by_nuclearlolly_dmuachs-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNocy0yNGE2M2VkZS1iODZkLTQ4NjktYTkyYi1hYTBiMjg3NTg2ZTIucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.msdO-LwdT5w7N0zhWg666NRt2aElPz9PV4oCOUGTrtA">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacha-c86072d7-b52f-4db7-b917-66f8b1642a4d.png/v1/fill/w_1280,h_1280/colors_41__by_nuclearlolly_dmuacha-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNoYS1jODYwNzJkNy1iNTJmLTRkYjctYjkxNy02NmY4YjE2NDJhNGQucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.g1n-459f0x9PRYlrnYZYpOne1dDjXfxU42N8SocDBBs">
                                        </div>
                                    </div>
                                </div>
                                <div class="row align-items-stretch pl-lg-3">
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacgr-2e1e0449-3054-4686-a317-35ce5d7b5d6e.png/v1/fill/w_1280,h_1280/colors_43__by_nuclearlolly_dmuacgr-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNnci0yZTFlMDQ0OS0zMDU0LTQ2ODYtYTMxNy0zNWNlNWQ3YjVkNmUucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.Ae2XTzmXFSPgd1eoo6_cFv01AAhshL1ZYfaIHi5IKZQ">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacg8-5923ff9f-9793-490f-9f9b-f375573c273f.png/v1/fill/w_1280,h_1280/colors_45__by_nuclearlolly_dmuacg8-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNnOC01OTIzZmY5Zi05NzkzLTQ5MGYtOWY5Yi1mMzc1NTczYzI3M2YucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.1viZudJ78HoHhPyI--WiymnqeLAPgPcWM1Ab9IQfBE0">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacg1-a7798746-adff-45b0-9de8-e2339e5efb7d.png/v1/fill/w_1280,h_1280/colors_46__by_nuclearlolly_dmuacg1-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNnMS1hNzc5ODc0Ni1hZGZmLTQ1YjAtOWRlOC1lMjMzOWU1ZWZiN2QucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.OTVzmC1tAdD6dguGY1Q_hQTOYxPjJhqGO34vj8DQ4vM">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacfw-25280020-6eb5-425d-80b0-0a18af20323f.png/v1/fill/w_1280,h_1280/colors_47__by_nuclearlolly_dmuacfw-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNmdy0yNTI4MDAyMC02ZWI1LTQyNWQtODBiMC0wYTE4YWYyMDMyM2YucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.YnNZtirkDNwaaFSrU4mXt23WhiFNs8hLiKNzM1rDbi0">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacfl-2241a4c6-488c-4f08-a52e-54a4f1d08ae5.png/v1/fill/w_1280,h_1280/colors_48__by_nuclearlolly_dmuacfl-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNmbC0yMjQxYTRjNi00ODhjLTRmMDgtYTUyZS01NGE0ZjFkMDhhZTUucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.yUeg2fDyLM_w7U8O2xauzLiR_OfO7qjngIFfv2bTiw8">
                                        </div>
                                    </div>
                                </div>
                                <div class="row align-items-stretch pl-lg-3">
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacfb-f5d1af64-0bf6-44df-b915-b9b889b0d8af.png/v1/fill/w_1280,h_1280/colors_50__by_nuclearlolly_dmuacfb-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNmYi1mNWQxYWY2NC0wYmY2LTQ0ZGYtYjkxNS1iOWI4ODliMGQ4YWYucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.yQClhUWDY8BqFe8sw6Xjoj69uU8EkCyBhEERr3_Is-E">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacf0-c471681f-26e6-418e-aefb-924a9bc76a10.png/v1/fill/w_1280,h_1280/colors_52__by_nuclearlolly_dmuacf0-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNmMC1jNDcxNjgxZi0yNmU2LTQxOGUtYWVmYi05MjRhOWJjNzZhMTAucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.hsJH-e1-8anmAefKrBzWN9z8PmIoktIsacLPbXOyeu8">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacel-086b038c-2e6b-48d7-a3a5-af462fe57eec.png/v1/fill/w_1280,h_1280/colors_54__by_nuclearlolly_dmuacel-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNlbC0wODZiMDM4Yy0yZTZiLTQ4ZDctYTNhNS1hZjQ2MmZlNTdlZWMucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.PT5A6ncVYAAys5odddarkOFI6UZGl2BA7XIzZTSlruk">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacei-96903811-3123-4821-ba4a-fdeb9d388ed2.png/v1/fill/w_1280,h_1280/colors_55__by_nuclearlolly_dmuacei-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNlaS05NjkwMzgxMS0zMTIzLTQ4MjEtYmE0YS1mZGViOWQzODhlZDIucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.uf5GZ-mY1YhBcuAhm63Z335d5qNpu4mzsJuhAn29ANw">
                                        </div>
                                    </div>
                                    <div class="d-flex flex-fill mb-2">
                                        <div class="d-flex flex-column flex-fill">
                                            <img class="img-fluid" style="max-width:162px;"
                                                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmuacdk-2f183213-6f55-4f38-9719-74b69f733f2a.png/v1/fill/w_1280,h_1280/colors_59__by_nuclearlolly_dmuacdk-fullview.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7ImhlaWdodCI6Ijw9MTI4MCIsInBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG11YWNkay0yZjE4MzIxMy02ZjU1LTRmMzgtOTcxOS03NGI2OWY3MzNmMmEucG5nIiwid2lkdGgiOiI8PTEyODAifV1dLCJhdWQiOlsidXJuOnNlcnZpY2U6aW1hZ2Uub3BlcmF0aW9ucyJdfQ.jQt2Hqr3Iq1T7W04uWP-oYpmQcOMHPNJjCeREtc4w2s">
                                        </div>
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
                            <div class="card-body tab-content" style="padding-bottom:10px;">
                                <div id="conception" class="tab-pane fade show active">
                                    <div class="row align-items-stretch mb-2">
                                        <div class="col-md-5 pr-lg-0">
                                            <div class="text-center" style="padding:0px;">
                                                <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                            </div>
                                        </div>
                                        <div class="col-md-7 pl-lg-0 d-flex flex-column">
                                            <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                <p>Cerni reaches sexual maturity around 15 to 18 years old, once they start puberty. Most assigned female at birth Cerni become sexually mature after experiencing their first cycle, similarly to humans, but
                                                    the discarded tissue is reabsorbed by the body instead of expelled. Some individuals may reach sexual maturity earlier or later.</p>
                                                <p>In order to produce offspring, a Cerni must mate with another of the opposite sex (or intersex), the female being the one to carry the offspring for roughly 12 months, any time sooner it is considered a
                                                    premature birth. Prematurely born fawns are much smaller and weaker than a regular fawn, they are only compatible with life after the tenth month.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <p>Their gestation process is not much different from that of most mammals; it usually can be noticed around the second month as the abdomen distends to accommodate the fawn. In some Cerni, it can be visible sooner or
                                        later, and size may vary depending on genetics and whether there is more than one fawn. Some Cerni may feel sick doing this period, notice hormonal changes, etc.</p>
                                    <div class="row align-items-stretch">
                                        <div class="col-md-6 pl-lg-0 d-flex flex-column">
                                            <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                <p>Most Cerni have between one and two fawns at once, but triplets and even quadruplets aren't unheard of, but are definitely a challenge for most families. Large families are actually very uncommon in
                                                    Cerni, as most mates only have between one to two offspring. Like most mammals, their mammary glands also grow large in the later months as they start to get ready to produce milk; each Cerni has two
                                                    glands, located between their thighs.</p>
                                                <p>Fawns depend entirely on their mother's milk for the following months. Gradual weaning usually starts after a year, being introduced to a soft diet; most yearlings are usually fully weaned between the
                                                    ages of 2 and 4 years old.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6 pr-lg-0">
                                            <div class="text-center" style="padding:0px;">
                                                <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-info mb-3">
                                        <div class="pr-2">
                                            <em class="fas fa-info-circle"></em>
                                            The art in this tab can be downloaded as official bases on our <strong>Ko-fi shop</strong>! You can also find other official bases there.
                                        </div>
                                    </div>
                                </div>
                                <div id="fawn" class="tab-pane fade">
                                    <div class="row align-items-stretch">
                                        <div class="col-md-6 pl-lg-0 d-flex flex-column">
                                            <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                <p>Fawns are born already quite developed, and are usually capable of standing and starting to learn how to walk a few days after birth; their eyes take about a day to open, while ears can stay folded for
                                                    many months, sometimes even into yearlinghood. They are born with very small and dull horns, that will continuously grow in the following months. Newborn fawns tend to be about 2 feet tall at the
                                                    shoulder, but may vary depending on the parents. They require the mother to lie down so they can nurse, but usually within a few months (about 5-7 months old), they are already tall and steady enough on
                                                    their feet to be fed while standing.</p>
                                                <p>They usually are born with no or very simplified markings and a lighter coat, with a line of lighter spots over their hide; all fawns have such markings, known as Fawn Spots. Those markings tend to fade
                                                    as they get older, normally fully gone by the time they are older juveniles, but some Cerni carry such spots into adulthood.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6 pr-lg-0">
                                            <div class="text-center" style="padding:0px;">
                                                <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-info mb-3">
                                        <div class="pr-2">
                                            <em class="fas fa-info-circle"></em>
                                            The art in this tab can be downloaded as official bases on our <strong>Ko-fi shop</strong>! You can also find other official bases there.
                                        </div>
                                    </div>
                                </div>
                                <div id="yearling" class="tab-pane fade">
                                    <div class="row align-items-stretch mb-2">
                                        <div class="col-md-5 pr-lg-0">
                                            <div class="text-center" style="padding:0px;">
                                                <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                            </div>
                                        </div>
                                        <div class="col-md-7 pl-lg-0 d-flex flex-column">
                                            <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                <p>By the time a Cerni completes their first year, they usually can already walk and follow their parents around, and have already been learning how to speak. Running and jumping might still be a bit of a
                                                    challenge, but it is only a matter of time until they get the hang of using their long legs. Their horns are yet to reach their final length, but are definitely getting there as they grow longer and
                                                    sharper.</p>
                                                <p>It is common for young fawns to have floppy ears; sometimes one ear, sometimes both, but usually by around 10 years old, their ears tend to be fully standing. Their coat also tends to get more color as
                                                    the markings become clearer and the fawn spots start to fade slowly.</p>
                                                <p>Usually around 4 years old, they start getting schooled, either at home or in academies, which are very similar to our own schooling system. It is also around that age they start being taught magic, and
                                                    usually within a year or a little more have mastered the basics of it</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-info mb-3">
                                        <div class="pr-2">
                                            <em class="fas fa-info-circle"></em>
                                            The art in this tab can be downloaded as official bases on our <strong>Ko-fi shop</strong>! You can also find other official bases there.
                                        </div>
                                    </div>
                                </div>
                                <div id="adolescent" class="tab-pane fade">
                                    <div class="row align-items-stretch">
                                        <div class="col-md-6 pl-lg-0 d-flex flex-column">
                                            <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                <p>Juveniles are the equivalent of teenagers, having just started puberty and losing their fawn/yearling appearances, and mostly look like smaller versions of a fully mature Cerni. By then, their horns are
                                                    fully developed, and so is their magic; some are more talented than others, but the very basics of levitation are expected of every single Cerni, as that is truly practically the only kind of magic
                                                    usage they really teach kingdom-wide.</p>
                                                <p>Puberty truly isn't that different in Cerni, mood swings, changes in personalities, irritating their parents- all very common and expected. Cerni were solitary creatures before the founding of the
                                                    kingdoms, and even after a little over two millennia, they cannot overwrite thousands of years of evolution in such a short time. Most Cernis at that age have an urge to distance themselves from their
                                                    families, but not all of course.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6 pr-lg-0">
                                            <div class="text-center" style="padding:0px;">
                                                <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-info mb-3">
                                        <div class="pr-2">
                                            <em class="fas fa-info-circle"></em>
                                            The art in this tab can be downloaded as official bases on our <strong>Ko-fi shop</strong>! You can also find other official bases there.
                                        </div>
                                    </div>
                                </div>
                                <div id="adult" class="tab-pane fade">
                                    <div class="row align-items-stretch mb-2">
                                        <div class="col-md-6 pr-lg-0">
                                            <div class="text-center" style="padding:0px;">
                                                <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                            </div>
                                        </div>
                                        <div class="col-md-6 pl-lg-0 d-flex flex-column">
                                            <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                <p>The prime years of a Cerni, fully mature and ready as ever to start their own lives and contribute to their kingdoms. Horns are fully developed, and coat markings are fully visible; little will change
                                                    from now on as they grow older. There is little that can be a true threat to a Cerni besides another Cerni. While biologically speaking, most Cerni can already produce offspring as young as juveniles,
                                                    now is the most acceptable time to start a family for those who wish to (or for those who don't have much of an option...).</p>
                                                <p>By that age, most Cerni are expected to already have a good idea of what they want for their lives and work for it, though one changing their mind later on is not really frowned upon.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-info mb-3">
                                        <div class="pr-2">
                                            <em class="fas fa-info-circle"></em>
                                            The art in this tab can be downloaded as official bases on our <strong>Ko-fi shop</strong>! You can also find other official bases there.
                                        </div>
                                    </div>
                                </div>
                                <div id="elder" class="tab-pane fade">
                                    <div class="row align-items-stretch">
                                        <div class="col-md-6 pl-lg-0 d-flex flex-column">
                                            <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                <p>But as the years pass, one is bound to age, and not even the proufest of the creatures can escape it; by that age, most assigned female at birth Cerni will have gone through menopause in their mid to
                                                    late 60s and can no longer reproduce, assigned male at birth Cerni also experience a similar effect, called andropause, as their testosterone levels begin to gradually get lower. Most Cerni by the time
                                                    they are considered elders, have already retired and can enjoy their final years in some way.</p>
                                                <p>Their colors grow duller, white fur begins to grow (mainly on the muzzle, but can be spotted all over the body in some individuals), and signs of aging become clearer. Because of how their society works,
                                                    there isn't exactly a culture of respecting elders or encouragement to do so; if they can't contribute, then it usually means it's time to leave them, or at least some think.</p>
                                            </div>
                                        </div>
                                        <div class="col-md-6 pr-lg-0">
                                            <div class="text-center" style="padding:0px;">
                                                <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-info mb-3">
                                        <div class="pr-2">
                                            <em class="fas fa-info-circle"></em>
                                            The art in this tab can be downloaded as official bases on our <strong>Ko-fi shop</strong>! You can also find other official bases there.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="society">
                        <div class="card">
                            <div class="card-body">
                                <div class="row align-items-stretch mb-2">
                                    <div class="col-md-2 pr-lg-0">
                                        <div class="text-center" style="padding:0px;">
                                            <img class="img-fluid" src="http://localhost:8000/images/data/traits/1-cH1rX95TXy-image.png">
                                        </div>
                                    </div>
                                    <div class="col-md-10 pl-lg-0 d-flex flex-column">
                                        <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                            <p>Truly with how similar their world is to ours in some sense, Cerni society is not too far to our own, perhaps
                                                a little more... Archaic. While their society is very advanced for their time, their world in set to what
                                                we would describe as the late medieval times; large kingdom ruled by the royal family, towns and even villages cared by
                                                the dukes and duchesses assigned to them. They do have access to many things we did not have access back then, all thanks
                                                to their clever nature and some usage of magic; while yes visually anyone walking into a cerni town would think they are back in the time by a few
                                                hundred years, soon would realize it is not such the case.</p>
                                            <p>Technology is not quite the same, instead of phones it is common to have little flaming birds carry messages around, or just the regular sparrows found around for the poorer families. Medicine has also come
                                                a long way, the scientific
                                                field is one admired by many actually! But not everything is so magical and nice, no, this world can be very cruel; cerni are not well viewed by most fae kind,
                                                and for good reason; being a predatory species comes with the nature of taking advantage of the weaker. Discrimination is not unheard of, but not for reasons such as gender or sexuality, no cerni nature
                                                make such matter so little unless you happen to
                                                be expected to have heirs like the royal family does, no, instead many will judge you for how you conduct yourself, yours beliefs, your magic, social status... Without
                                                the help from someone in power it can be a true challenge to climb the social ranks, as it is practically defined upon birth. But as the years pass things have been changing
                                                a little, at least among the newer generations! It doesn't stop public executions or illegal activites from happening, but it offers some comfort.</p>
                                        </div>
                                    </div>
                                </div>
                                <img class="img-fluid mb-3"
                                    src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dlslj1d-e9222979-385b-4e2b-a45b-3ff12014b721.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZGxzbGoxZC1lOTIyMjk3OS0zODViLTRlMmItYTQ1Yi0zZmYxMjAxNGI3MjEucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.p026Wxlgf0cEzHN5UgyyAzfg2WWVUIKwlg-Ziy4PH_o">
                                <div class="alert alert-info mb-2">
                                    <div class="pr-2">
                                        <em class="fas fa-info-circle"></em>
                                        You can learn more about their society and kingdom at the <strong>Library</strong> and <strong>World</strong> pages!
                                    </div>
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

        const svg = document.getElementById('xraySvg');
        const maskCircle = document.getElementById('maskCircle');

        svg.addEventListener('mousemove', function(event) {
            const point = svg.createSVGPoint();

            point.x = event.clientX;
            point.y = event.clientY;

            const svgPoint = point.matrixTransform(
                svg.getScreenCTM().inverse()
            );

            maskCircle.setAttribute('cx', svgPoint.x);
            maskCircle.setAttribute('cy', svgPoint.y);
        });
    </script>
@endsection
