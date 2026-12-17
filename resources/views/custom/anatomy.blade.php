@extends('layouts.app')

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
        <img class="img-fluid" style="max-width:40px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716169_vhqVbYs0ZYhd3Fk.webp">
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

    <div class="tab-pane fade" id="skeleton">
        <img class="img-fluid w-100" style="display:block; width:100%; height:auto;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716759_K9Duf6b2SRYIi3C.webp" alt="">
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
                            <p>Cerni are a <strong>fictional deer-like</strong> species, inspired mainly by <strong>unicorns</strong>; Normally lean and tall, they have a natural charm to them, elegance ingrained deep into their kind. Of course, you have
                                a few outliers here and there, but being such proud creatures, most traditional Cerni might prefer dying over admitting the possibility of flaws in their kind, which made the lives of such outliers much more challenging
                                before recent times.</p>
                            <p>But ever since the end of the <strong>Wild Ages</strong>, society has become much more welcoming of those who do not fit that mold, as survival no longer lies on being the most fit for the enviroment; you can find great
                                variety in body proportions, sizes, etc fairly easy now.</p>
                            <p>Built for speed and evasion with their admirable agility, most Cerni aren't built for direct combat; it doesn't make them any less dangerous. Their species has evolved to be incredibly resourceful, and just one wrong move
                                from whoever they are facing may as well mean being impaled by their horn or being torn apart by their sharp canines; though most avoid using their horns in such way, as despite
                                them being very strong and resistant, there is always the risk of one's horn cracking, or, at worse, <strong>breaking</strong>, which may as well be a death sentence even to this day depending on how close to the base it
                                breaks.</p>
                            <p>The only notable difference between females and males is a very small difference in height, with females being slightly shorter than males by a few inches.</p>
                        </div>
                    </div>
                    <img class="img-fluid mb-3" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716778_LYVV6S13ndmfGXo.webp">
                    <div class="card mb-3">
                        <div class="card-body">
                            <p>Cerni exhibit considerable variation in terms of their height, size, and weight, with these traits being largely determined by genetic factors and lifestyle. Standing anywhere between <strong>4 feet and 7 inches (about
                                    145cm) tall to 6 feet (about 185cm) tall</strong> at the shoulders.</p>
                            <div class="alert alert-info mb-0">
                                <div class="pr-2">
                                    <em class="fas fa-exclamation"></em>
                                    Certain mutations, such as <strong>Beast Sized</strong> and <strong>Miniature</strong>, make it possible for Cerni to have different heights and body proportions; make sure to read their descriptions before designing
                                    your cerni!
                                </div>
                            </div>
                        </div>
                    </div>
                    <h3>Do prosthetics exist in Cerni?</h3>
                    <div class="row align-items-stretch mt-2">
                        <div class="col-md-5 pr-lg-2">
                            <div class="text-center">
                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716788_H0mppZOqu3GpMlU.webp">
                            </div>
                        </div>
                        <div class="col-md-7  pl-lg-2 d-flex flex-column">
                            <div class="card flex-grow-1">
                                <div class="card-body" style="padding-bottom:10px;">
                                    <p>Injury can happen to any creature, even Cerni, and some may be life-changing. Losing a leg, an eye, a chunk of your horn, or simply born with something missing or not as quite as it should be- Luckily, many
                                        individuals have pushed for technological advances to help those with disabilities!</p>
                                    <p>While not every Cerni may have access to the most advanced prosthetics on the market for obvious reasons, there are many other options; prosthetics made of carved common wood and other natural resources like cheap
                                        metal that can be found easily enough are very common among poverty, while those with better social status get to have ones made of a mix of hard and fine metals,
                                        and have it be as decorated as they wish; some cerni make a living out of taking commissions for these kinds of services.</p>
                                </div>
                                <div class="alert alert-info mb-0" style="border-top-left-radius:0px; border-top-right-radius:0px; box-shadow: rgba(70, 0, 136, 0) 0px 0px 6px 3px;">
                                    <div class="pr-2">
                                        <em class="fas fa-info-circle"></em>
                                        No items are required to give your Cerni prosthetics, however, the prosthetic must resemble the original body part (Example: You can't replace a missing hoof with a hand prosthetic), we also ask to avoid too
                                        futuristic looking prosthetics.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="whole">
                <img class="img-fluid w-100" style="display:block; width:100%; height:auto;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716746_TL0rtgP5FXogAQ8.webp" alt="">
            </div>

            <div class="tab-pane fade" id="skeleton">
                <img class="img-fluid w-100" style="display:block; width:100%; height:auto;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716759_K9Duf6b2SRYIi3C.webp" alt="">
            </div>
        </div>
        <div class="col-lg-4 mb-3 pl-lg-2">
            <div class="card h-100">
                <div class="card-header text-center" style="padding-bottom:0px;">
                    <h4>What are Cosmetics, Mutations, and Hybrid Traits?</h4>
                </div>
                <div class="card-body" style="padding-top:0px;">
                    <div class="mb-3">
                        <h5 style="padding-bottom:0px;">Cosmetics</h5>
                        <div class= "text-center mb-1">
                            <img class="img-fluid img-move" style="max-width:150px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/122858661_8vrRCnKFh8hqUkC.png">
                        </div>
                        <div class="card mb-3" style="margin-bottom:10px;">
                            <div class="card-body" style="padding-bottom:10px;">
                                <p>Cosmetics are purely visual traits, allowing cerni to more easily change their looks to their liking. Cosmetic Traits can be bought at the <strong>Glamour & Beauty Cosmetics</strong>.</p>
                                <p>➺ Cosmetic Traits cannot be passed down to offspring.</p>
                            </div>
                        </div>
                        <div class= "text-center">
                            <a href="https://www.cerniarpg.com/world/species/1/traits" class="btn btn-outline-info">
                                View all Cosmetics
                            </a>
                        </div>
                    </div>
                    <div class="mb-3">
                        <h5 style="padding-bottom:0px;">Mutations</h5>
                        <div class= "text-center mb-1">
                            <img class="img-fluid img-move" style="max-width:150px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716800_Dr2sS2GpRjQTnlr.webp">
                        </div>
                        <div class="card mb-3" style="margin-bottom:10px;">
                            <div class="card-body" style="padding-bottom:10px;">
                                <p>Mutations are traits Cerni are born with lore-wise; they are quite uncommon and frowned upon at times, mainly because of the implications they may have, as many Cerni believe such to be some sort of divine punishment.
                                    Mutations can be bought at the <strong>Bio Alterations Laboratory</strong>.</p>
                                <p>➺ To remove a mutation that has been inherited/added to a Cerni, users are required to attach a <strong>Design Change</strong> token to their submission.</p>
                                <p>➺ Mutations have a 5% chance of being inherited; this percentage can be increased by using <strong>Tender Kin</strong> as a boost item (increases it to 15%).</p>
                            </div>
                        </div>
                        <div class= "text-center">
                            <a href="https://www.cerniarpg.com/world/species/1/traits" class="btn btn-outline-info">
                                View all Mutations
                            </a>
                        </div>
                    </div>
                    <div class="mb-3">
                        <h5 style="padding-bottom:0px;">Hybrid Traits</h5>
                        <div class= "text-center mb-1">
                            <img class="img-fluid img-move" style="max-width:150px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716800_Dr2sS2GpRjQTnlr.webp">
                        </div>
                        <div class="card mb-3" style="margin-bottom:10px;">
                            <div class="card-body" style="padding-bottom:10px;">
                                <p>Hybrid traits are traits Cerni are born with lore-wise; they are <strong>extremely</strong> rare, and can only be obtained through certain events. Many hybrids hide their identities, because of how judgmental society
                                    tends to be towards them.</p>
                                <p>➺ To remove a hybrid trait that has been inherited/added to a Cerni, users are required to attach a <strong>Design Change</strong> token to their submission.</p>
                                <p>➺ Hybrid traits have a 2% chance of being inherited; this percentage can be increased by using <strong>Tender Kin</strong> as a boost item (increases it to 6%).</p>
                            </div>
                        </div>
                        <div class= "text-center">
                            <a href="https://www.cerniarpg.com/world/species/1/traits" class="btn btn-outline-info">
                                View all Hybrid Traits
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
                                            <img class="img-fluid img-move" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
                                        </div>
                                        <div class="mt-auto text-center pt-3">
                                            <a href="https://www.cerniarpg.com/world/species/1/traits" class="btn btn-outline-info">
                                                View all Base Traits
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-stretch">
                            <div class="col-lg-4 pr-lg-2 d-flex">
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Head</h3>
                                    <div id="headCarousel" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner">
                                            <div class="carousel-item active text-center">
                                                <img class=" img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
                                            </div>
                                            <div class="carousel-item text-center">
                                                <img class=" img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Horn</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Mouth</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Eyes</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Ears</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Nose</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Coat</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Hooves</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4" style="margin-bottom:0px;">Tail</h3>
                                    <div class="text-center">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4 mb-2" style="margin-bottom:0px;">Skin</h3>
                                    <div class="text-center mb-2">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746104_5BAHSmH4qfqamiJ.webp">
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
                                <div class="d-flex flex-column">
                                    <h3 class="h4 mb-2" style="margin-bottom:0px;">Markings</h3>
                                    <div class="text-center mb-2">
                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746104_5BAHSmH4qfqamiJ.webp">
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
                        <div class="card" style="border-top-right-radius: 1.8em; border-top-left-radius: 1.7em; box-shadow: 0px 0px 6px 3px rgba(70, 0, 136, 0.08); padding-bottom: 0px;">
                            <button class="collapsible text-center">
                                <h5>Show Natural Coat Colors ▾</h5>
                            </button>
                            <div class="content" style="border-bottom-right-radius: 0em; border-bottom-left-radius: 0em; padding-left: 30px; padding-right: 30px; background-color: #5114a200;">
                                <div class="row justify-content-center">
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746148_vTP6sI63pCaxz0N.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746184_fVubZOXWqkXcyep.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746188_bDTwLzkaAKHgVP9.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746197_ETuArtOTPcVSzGn.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746208_62jxdp3G6o0uCZb.webp">
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746214_NX1yj2CSyujJ0YM.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746219_q5V5QIZBu7chZNK.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746222_xLV4pCEXbmkeHN0.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746228_UnVtXtT7yqXkiVu.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746237_a8ZdZfZhOnfWK3Z.webp">
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746240_oytSqbkTG98KKzX.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746276_Nyt3QLJC8eng3er.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746279_fu7EtOERVtb5Zso.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746324_5FWjTV51gauNWl2.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746328_mnNDk3yAckJFs1Q.webp">
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746332_5Pg6kWMKetOtrV3.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746336_5kUP4NAIKrvfb0J.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746338_5Kcbz833U6ENcNL.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746342_xN6SXKDwoCxQnJ9.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746345_DXVVyWIFgkeh7XX.webp">
                                        </div>
                                    </div>
                                </div>
                                <div class="row justify-content-center">
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746367_M8NnMOhDfXDtu2x.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746371_le2wiRW9gz5oCb8.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746375_LhmDpy4tCYnmHNC.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746380_gW0IGtBeXVbrwqy.webp">
                                        </div>
                                    </div>
                                    <div class="col-auto mb-2">
                                        <div class="d-flex flex-column">
                                            <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746384_3ciSG9tpWNuD559.webp">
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
                                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                                <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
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
                                            <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132852265_LmjOzgLSlwMLS8F.webp">
                                        </div>
                                    </div>
                                    <div class= "text-center">
                                        <a href="https://www.cerniarpg.com/world/species/1/traits" class="btn btn-outline-info">
                                            View all Cosmetics
                                        </a>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <h5 style="padding-bottom:0px;">Mutations</h5>
                                    <div class= "text-center mb-1">
                                        <img class="img-fluid img-move" style="max-width:150px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716800_Dr2sS2GpRjQTnlr.webp">
                                    </div>
                                    <div class="card mb-3" style="margin-bottom:10px;">
                                        <div class="card-body" style="padding-bottom:10px;">
                                            <p>Mutations are traits Cerni are born with lore-wise (but can be added to existing Cerni at any point); they are extremely rare and looked down upon, mainly because of the implications they may have, as many
                                                Cerni believe
                                                such to be some sort of divine punishment. Even with no proof of such. Mutation Traits can be bought at the <strong>Bio Alterations Laboratory</strong> shop.</p>
                                            <p>To remove a mutation that has been inherited/added to a Cerni, users are required to attach a <strong>Design Change</strong> token to their submission.</p>
                                            <p>Mutations have a 5% chance of being inherited; this percentage can be increased by using <strong>Tender Kin</strong> as a boost item (increases it to 15%).</p>
                                        </div>
                                    </div>
                                    <div class= "text-center">
                                        <a href="https://www.cerniarpg.com/world/species/1/traits" class="btn btn-outline-info">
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
                                                    <p>Every Cerni must have at least one base trait for each category (Horn, Ears, Eyes, and Tail). To make any changes such as removing or trading traits (Example: You have a cerni with Small Horn but
                                                        would like to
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
                                                        <img class="img-fluid img-move" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                    </div>
                                                    <div class="mt-auto text-center pt-3">
                                                        <a href="https://www.cerniarpg.com/world/species/1/traits" class="btn btn-outline-info">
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
                                                            <img class=" img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                        </div>
                                                        <div class="carousel-item text-center">
                                                            <img class=" img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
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
                                                        <p>Deer-like head, being straight and horizontal in profile, creating a long, tapered snout; some cerni may have a more egg-shaped head, similar to Bull Terriers, with a slight downward curve from
                                                            the top of
                                                            the skull to the tip of the nose. Whiskers are present on the tip of the muzzle and above the eyes.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 pl-lg-2 pr-lg-2 d-flex">
                                            <div class="d-flex flex-column flex-fill">
                                                <h3 class="h4" style="margin-bottom:0px;">Horn</h3>
                                                <div class="text-center">
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                </div>
                                                <div class="card mb-3 flex-fill d-flex flex-column">
                                                    <div class="card-body" style="padding-bottom:10px;">
                                                        <p style="margin-bottom:0px;">Made from the same material as their hoof, the horn is normally smooth and straight. It can be any color and even have patterns on it, such as lines, dots, gradients,
                                                            etc. It is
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                </div>
                                                <div class="card mb-3 flex-fill d-flex flex-column">
                                                    <div class="card-body" style="padding-bottom:10px;">
                                                        <p>With exactly 42 teeth, Cerni's teeth are adapted for an omnivore diet (despite being mainly a carnivore), with six large canines (four on the top and two on the bottom). Their tongue is covered
                                                            in hundreds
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                </div>
                                                <div class="card mb-3 flex-fill d-flex flex-column">
                                                    <div class="card-body" style="padding-bottom:10px;">
                                                        <p style="margin-bottom:0px;">Front-facing eyes, with rounded pupils that can shrink into a thin line. Cerni have a third eyelid, known as the palpebra tertia, tucked into the corner of their
                                                            eyes. The sclera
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                </div>
                                                <div class="card mb-3 flex-fill d-flex flex-column">
                                                    <div class="card-body" style="padding-bottom:10px;">
                                                        <p style="margin-bottom:0px;">Deer-like ears, wide in the middle and tapering to a point. Measuring about half the length of the head. They are extremely sensitive and thin, easy to damage if one
                                                            isn't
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                </div>
                                                <div class="card mb-3 flex-fill d-flex flex-column">
                                                    <div class="card-body" style="padding-bottom:10px;">
                                                        <p>The nose, also known as the rhinarium, is present on the tip of the muzzle. This area is hairless with a slight texture, usually cold and slightly wet. Cerni has an incredible sense of smell,
                                                            evolved to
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                </div>
                                                <div class="card mb-3 flex-fill d-flex flex-column">
                                                    <div class="card-body" style="padding-bottom:10px;">
                                                        <p style="margin-bottom:0px;">Deer-like hooves, better described as cloven (split) hooves consisting of two hard outer toes and two smaller, vestigial "dewclaws" located further up and behind the
                                                            leg.
                                                            Together, they form a distinct heart-shaped print! Size, width, and shape of the hooves can vary from individual to individual; some have wider hooves similar to cows, while others have thinner
                                                            hooves. The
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                </div>
                                                <div class="card mb-3 flex-fill d-flex flex-column">
                                                    <div class="card-body" style="padding-bottom:10px;">
                                                        <p>Cerni's tail is normally quite long; its length can vary from twice the length of the torso to about the same length, the torso being from chest to rear (unless the Cerni has Long or Short Tail
                                                            traits). They
                                                            are extremely prehensile and flexible, being able to curl and coil in any direction. Accidents can still happen, in which a tail might end up with a kink, be broken, or even be amputated in the
                                                            worst cases.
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746104_5BAHSmH4qfqamiJ.webp">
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
                                                    <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746104_5BAHSmH4qfqamiJ.webp">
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
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746148_vTP6sI63pCaxz0N.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746184_fVubZOXWqkXcyep.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746188_bDTwLzkaAKHgVP9.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746197_ETuArtOTPcVSzGn.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746208_62jxdp3G6o0uCZb.webp">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row align-items-stretch pl-lg-3">
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746214_NX1yj2CSyujJ0YM.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746219_q5V5QIZBu7chZNK.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746222_xLV4pCEXbmkeHN0.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746228_UnVtXtT7yqXkiVu.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746237_a8ZdZfZhOnfWK3Z.webp">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row align-items-stretch pl-lg-3">
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746240_oytSqbkTG98KKzX.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746276_Nyt3QLJC8eng3er.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746279_fu7EtOERVtb5Zso.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746324_5FWjTV51gauNWl2.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746328_mnNDk3yAckJFs1Q.webp">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row align-items-stretch pl-lg-3">
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746332_5Pg6kWMKetOtrV3.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746336_5kUP4NAIKrvfb0J.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746338_5Kcbz833U6ENcNL.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746342_xN6SXKDwoCxQnJ9.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746345_DXVVyWIFgkeh7XX.webp">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row align-items-stretch pl-lg-3">
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746367_M8NnMOhDfXDtu2x.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746371_le2wiRW9gz5oCb8.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746375_LhmDpy4tCYnmHNC.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746380_gW0IGtBeXVbrwqy.webp">
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-fill mb-2">
                                                    <div class="d-flex flex-column flex-fill">
                                                        <img class="img-fluid" style="max-width:162px;" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132746384_3ciSG9tpWNuD559.webp">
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
                                                            <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7 pl-lg-0 d-flex flex-column">
                                                        <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                            <p>Cerni reaches sexual maturity around 15 to 18 years old, once they start puberty. Most assigned female at birth Cerni become sexually mature after experiencing their first cycle, similarly to
                                                                humans, but
                                                                the discarded tissue is reabsorbed by the body instead of expelled. Some individuals may reach sexual maturity earlier or later.</p>
                                                            <p>In order to produce offspring, a Cerni must mate with another of the opposite sex (or intersex), the female being the one to carry the offspring for roughly 12 months, any time sooner it is
                                                                considered a
                                                                premature birth. Prematurely born fawns are much smaller and weaker than a regular fawn, they are only compatible with life after the tenth month.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p>Their gestation process is not much different from that of most mammals; it usually can be noticed around the second month as the abdomen distends to accommodate the fawn. In some Cerni, it can be
                                                    visible sooner or
                                                    later, and size may vary depending on genetics and whether there is more than one fawn. Some Cerni may feel sick doing this period, notice hormonal changes, etc.</p>
                                                <div class="row align-items-stretch">
                                                    <div class="col-md-6 pl-lg-0 d-flex flex-column">
                                                        <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                            <p>Most Cerni have between one and two fawns at once, but triplets and even quadruplets aren't unheard of, but are definitely a challenge for most families. Large families are actually very
                                                                uncommon in
                                                                Cerni, as most mates only have between one to two offspring. Like most mammals, their mammary glands also grow large in the later months as they start to get ready to produce milk; each
                                                                Cerni has two
                                                                glands, located between their thighs.</p>
                                                            <p>Fawns depend entirely on their mother's milk for the following months. Gradual weaning usually starts after a year, being introduced to a soft diet; most yearlings are usually fully weaned
                                                                between the
                                                                ages of 2 and 4 years old.</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pr-lg-0">
                                                        <div class="text-center" style="padding:0px;">
                                                            <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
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
                                                            <p>Fawns are born already quite developed, and are usually capable of standing and starting to learn how to walk a few days after birth; their eyes take about a day to open, while ears can stay
                                                                folded for
                                                                many months, sometimes even into yearlinghood. They are born with very small and dull horns, that will continuously grow in the following months. Newborn fawns tend to be about 2 feet tall
                                                                at the
                                                                shoulder, but may vary depending on the parents. They require the mother to lie down so they can nurse, but usually within a few months (about 5-7 months old), they are already tall and
                                                                steady enough on
                                                                their feet to be fed while standing.</p>
                                                            <p>They usually are born with no or very simplified markings and a lighter coat, with a line of lighter spots over their hide; all fawns have such markings, known as Fawn Spots. Those markings
                                                                tend to fade
                                                                as they get older, normally fully gone by the time they are older juveniles, but some Cerni carry such spots into adulthood.</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pr-lg-0">
                                                        <div class="text-center" style="padding:0px;">
                                                            <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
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
                                                            <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7 pl-lg-0 d-flex flex-column">
                                                        <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                            <p>By the time a Cerni completes their first year, they usually can already walk and follow their parents around, and have already been learning how to speak. Running and jumping might still be
                                                                a bit of a
                                                                challenge, but it is only a matter of time until they get the hang of using their long legs. Their horns are yet to reach their final length, but are definitely getting there as they grow
                                                                longer and
                                                                sharper.</p>
                                                            <p>It is common for young fawns to have floppy ears; sometimes one ear, sometimes both, but usually by around 10 years old, their ears tend to be fully standing. Their coat also tends to get
                                                                more color as
                                                                the markings become clearer and the fawn spots start to fade slowly.</p>
                                                            <p>Usually around 4 years old, they start getting schooled, either at home or in academies, which are very similar to our own schooling system. It is also around that age they start being taught
                                                                magic, and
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
                                                            <p>Juveniles are the equivalent of teenagers, having just started puberty and losing their fawn/yearling appearances, and mostly look like smaller versions of a fully mature Cerni. By then,
                                                                their horns are
                                                                fully developed, and so is their magic; some are more talented than others, but the very basics of levitation are expected of every single Cerni, as that is truly practically the only kind
                                                                of magic
                                                                usage they really teach kingdom-wide.</p>
                                                            <p>Puberty truly isn't that different in Cerni, mood swings, changes in personalities, irritating their parents- all very common and expected. Cerni were solitary creatures before the founding
                                                                of the
                                                                kingdoms, and even after a little over two millennia, they cannot overwrite thousands of years of evolution in such a short time. Most Cernis at that age have an urge to distance themselves
                                                                from their
                                                                families, but not all of course.</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pr-lg-0">
                                                        <div class="text-center" style="padding:0px;">
                                                            <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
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
                                                            <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pl-lg-0 d-flex flex-column">
                                                        <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                            <p>The prime years of a Cerni, fully mature and ready as ever to start their own lives and contribute to their kingdoms. Horns are fully developed, and coat markings are fully visible; little
                                                                will change
                                                                from now on as they grow older. There is little that can be a true threat to a Cerni besides another Cerni. While biologically speaking, most Cerni can already produce offspring as young as
                                                                juveniles,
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
                                                            <p>But as the years pass, one is bound to age, and not even the proufest of the creatures can escape it; by that age, most assigned female at birth Cerni will have gone through menopause in
                                                                their mid to
                                                                late 60s and can no longer reproduce, assigned male at birth Cerni also experience a similar effect, called andropause, as their testosterone levels begin to gradually get lower. Most Cerni
                                                                by the time
                                                                they are considered elders, have already retired and can enjoy their final years in some way.</p>
                                                            <p>Their colors grow duller, white fur begins to grow (mainly on the muzzle, but can be spotted all over the body in some individuals), and signs of aging become clearer. Because of how their
                                                                society works,
                                                                there isn't exactly a culture of respecting elders or encouragement to do so; if they can't contribute, then it usually means it's time to leave them, or at least some think.</p>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 pr-lg-0">
                                                        <div class="text-center" style="padding:0px;">
                                                            <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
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
                                                        <img class="img-fluid" src="https://f2.toyhou.se/file/f2-toyhou-se/images/132716933_lIIa1j19urGdYZi.webp">
                                                    </div>
                                                </div>
                                                <div class="col-md-10 pl-lg-0 d-flex flex-column">
                                                    <div class="card-body flex-grow-1" style="padding-bottom:10px;">
                                                        <p>Despite their solitary nature, Cerni have built a surprisingly sophisticated society, one that has grown far beyond what their medieval appearance might
                                                            suggest. Their civilization is structured around great kingdoms ruled by royal families, with dukes and duchesses appointed to oversee the towns and
                                                            villages under their domain. Social standing is deeply ingrained in their culture, and one's birth, connections, wealth and reputation often
                                                            determine how far they can climb. It is not an easy society to navigate, particularly for those without the favour of someone influential.</p>
                                                        <p>Much of their progress is believed to have been inspired by humanity. Having witnessed the advancements of mankind, Cerni supposedly sought to follow
                                                            in their footsteps, eventually surpassing them in many fields. Their world may resemble the late medieval period in architecture, clothing and customs,
                                                            but their everyday lives are considerably closer to what one might expect from a much more modern civilization. Rather than relying on conventional
                                                            technology, they have learned to manipulate the magical properties of the world around them, finding alternative ways to achieve things that would
                                                            otherwise require machinery or electricity. Communication, medicine, transportation and education have all developed considerably as a result.</p>
                                                        <p>Magic itself, however, is a rather controversial subject. While Cerni freely benefit from the magical world around them, the actual practice of
                                                            advanced spellcasting is strictly forbidden, often dismissed as wild magic. This restriction was originally established in an attempt to maintain a
                                                            degree of equality between Cerni, preventing those with greater magical abilities from holding an unfair advantage over others. Over time, however,
                                                            the rule has become just as much a tool for control as it has for fairness, with those in power often finding ways to benefit from the restrictions
                                                            they impose on others.</p>
                                                        <p>Despite their achievements, Cerni are not particularly well regarded by other mythical creatures. Their reputation as predatory, deceptive and
                                                            exceptionally selfish beings precedes them, and not entirely without reason. Their solitary instincts make cooperation difficult, and maintaining a
                                                            functioning society requires a great deal of structure, authority and social expectation. Trust is not easily earned, alliances are often made out of
                                                            convenience, and even the closest relationships can be shaped by personal gain. It is perhaps this very contradiction that defines Cerni civilization:
                                                            a species that has achieved remarkable greatness, yet still struggles with the simple act of living alongside one another.</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <img class="img-fluid mb-3" src="">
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
