<!DOCTYPE html>
<html lang="en">
@include('frontend.layouts.head')
<body>
<header>
    <nav class="navbar navbar-expand-lg pt-2 fixed-top navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                @if(isset($logo->image)?$logo->image:false)
                    <img
                        src="{{asset('upload/about/'.$logo->image)}}"
                        alt=""
                        class="img-fluid"
                    />
                @else
                    <img src="{{asset('frontend/assets/img/logo.png')}}" alt=""/>
                @endif
                <b>{{isset($logo->name) ? $logo->name:'MY Self'}}</b>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#home">HOME</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">FEATURES</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#portfolio">PORTFOLIO</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#resume"> RESUME</a>
                    </li>
                    <li class="nav-item d-none">
                        <a class="nav-link" href="#client">CLIENTS</a>
                    </li>
                    <li class="nav-item d-none">
                        <a class="nav-link" href="#pricing">PRICING</a>
                    </li>
                    <li class="nav-item d-none">
                        <a class="nav-link" href="#testimonial">TESTIMONIAL</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">CONTACT</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
<section class="hero w-100 d-flex justify-content-center align-items-center border-bottom" id="home"
         style="border-color: var(--border-bottom) !important">
    <div class="container">
        <div class="row mt-4">
            <div class="col-12 col-md-8 col-lg-8 col-xxl-8 col-sm-12 order-2 order-lg-1">
                <div class="hero-Cv">
                    <p class="text-uppercase">{{isset($hero->hi) ? $hero->hi:"something wrong"}}</p>
                    <h1>
                        {{isset($hero->title) ? $hero->title:'MY Self'}}<span style="color: var(--highlight)"> Noman Nafees</span><br/>
                        <span id="typewriter"></span>
                    </h1>
                    <p class="pt-3">
                        {{isset($hero->sub_title) ? $hero->sub_title:'WE BUILD THINGS FOR THE WEB.'}}
                    </p>
                </div>

                <div class="row hero_icons">
                    <div class="col-12 col-md-6 col-lg-6 col-xxl-6 col-sm-12 ">
                        <h6 class="mb-4 ms-1" style="color: var(--text)">
                            FIND WITH ME
                        </h6>
                        <a class="btn social-links" href="https://github.com/nomannafees" target="_blank"><i class="bi bi-github"></i></a>
                        <a class="btn social-links" href="https://pk.linkedin.com/in/noman-nafees-a3950b216" target="_blank"><i class="bi bi-linkedin"></i></a>
                        <a class="btn social-links" style="margin-left: 0% !important" href="https://www.upwork.com/freelancers/nomannafees" target="_blank"><img src="{{asset('frontend/assets/img/u.png')}}" alt=""/></a>
                        <a class="btn social-links" style="margin-left: 0% !important" href="https://www.fiverr.com/noman_logic" target="_blank"><img src="{{asset('frontend/assets/img/f.png')}}" alt=""/></a>

                    </div>
                    <div class="col-12 col-md-6 col-lg-6 col-xxl-6 col-sm-12 d-none">
                        <h6 class="mb-4 ms-1" style="color: var(--text)">
                            BEST SKILL ON
                        </h6>
                        <a class="btn social-links" style="margin-left: 0% !important" href=""><img
                                src="{{asset('frontend/assets/img/icons-01.png')}}" alt=""/></a>
                        <a class="btn social-links" href=""><img src="{{asset('frontend/assets/img/icons-02.png')}}"
                                                                 alt=""/></a>
                        <a class="btn social-links" href=""><img src="{{asset('frontend/assets/img/icons-03.png')}}"
                                                                 alt=""/></a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 col-lg-4 col-xxl-4 col-sm-12 order-1 order-lg-2">
                <div class="hero-img-main d-flex justify-content-center">
                    @if(isset($hero->image)?$hero->image:false)
                        <img
                            src="{{asset('upload/hero/'.$hero->image)}}"
                            alt=""
                            class="hero-img img-fluid"
                        />
                    @else
                        <img class="hero-img" src="{{asset('frontend/assets/img/banner-01.png')}}" alt=""/>
                    @endif

                </div>
            </div>
        </div>
    </div>
</section>
<section class="features pt-5 border-bottom pb-5" id="features" style="border-color: var(--border-bottom) !important">
    <div class="container">
        <div class="heading-features">
            <p class="font-size-1">FEATURES</p>
            <h1>What I Do</h1>
        </div>
        <div class="row">
            @foreach($features as $key => $feature)
                <div class="col-12 col-md-4 col-lg-4 col-xxl-4 col-sm-12 mt-4">
                    <div class="features-card rounded  h-100">
                        <div class="features-card-content">
                            <div class="logo-features-card">
                                <i style="font-size:36px">
                                    {{--                            <i class="fa fa-desktop" style="font-size:36px">--}}
                                    @if(isset($feature->image)?$feature->image:false)
                                        <img
                                            src="{{asset('upload/feature/'.$feature->image)}}"
                                            alt=""
                                        />
                                    @else
                                        <img class="hero-img" src="{{asset('frontend/assets/img/banner-01.png')}}"
                                             alt=""/>
                                    @endif
                                </i>
                            </div>
                            <h3 class="pt-4"
                                style="color: var(--text)">{{isset($feature->card_title) ? $feature->card_title:"something wrong"}}</h3>
                            <p class="pt-1" style="color: var(--text)">
                                {{isset($feature->card_description) ? $feature->card_description:"something wrong"}}
                            </p>
                            <div class="logo-content pt-2">
                                <i class="bi bi-arrow-right detail_arrow" style="color: var(--red); opacity: 0"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<section class="portfolio pt-5 border-bottom pb-5" id="portfolio" style="border-color: var(--border-bottom) !important">
    <div class="container">
        <div class="portfolio-heading text-center">
            <p class="pb-0 mb-0 font-size-1">VISIT MY PORTFOLIO AND KEEP YOUR FEEDBACK</p>
            <h1>My Portfolio</h1>
        </div>

        <div class="portfolio-gallery">
            <div class="row">
                @foreach($portfolios as $key => $portfolio)

                    <div class="col-12 col-md-4 col-lg-4 col-xxl-4 col-sm-12 mt-4">
                        <a class="inner-main" href="{{isset($portfolio->modal_id) ? $portfolio->modal_id:'something wrong'}}" target="_blank">
                            <div class="portfolio-inner h-100">
                                <div class="portfolio-img d-flex justify-content-center">
                                    @if(isset($portfolio->image)?$portfolio->image:false)
                                        <img
                                            src="{{asset('upload/portfolio/'.$portfolio->image)}}"
                                            alt="" class="img-fluid"
                                        />
                                    @else
                                        <img src="{{asset('frontend/assets/img/portfolio-01.jpg')}}" alt=""/>
                                    @endif

                                </div>
                                <div class="portfolio-decripition">
                                    <div class="row pt-3 px-1">
                                        <div class="col-6">
                                            <p class="font-size-2">{{isset($portfolio->category) ? $portfolio->category:"something wrong"}}</p>
                                        </div>
                                        <div class="col-6 d-flex justify-content-end">
                                            <p>
                                                <span class="icon-color"><i class="bi bi-suit-heart"></i></span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="decripition">
                                        <h4 style="color: var(--red)">
                                            {{isset($portfolio->title) ? $portfolio->title:"something wrong"}}

                                        </h4>
                                        <p> {{isset($portfolio->description) ? $portfolio->description:'something wrong'}}</p>
                                        <a href="{{isset($portfolio->modal_id) ? $portfolio->modal_id:'something wrong'}}" target="_blank" class="icon-arrow pt-4" style="opacity: 0"><iconify-icon
                                                icon="ep:top-right" style="color: var(--red)"></iconify-icon></a>
                                    </div>
                                </div>
                            </div>
                        </a>

                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<section id="resume" class="resume pt-5 pb-5">
    <div class="container">
        <div class="resume-heading text-center pt-4" style="color: var(--red)">
            <p class="mb-0 font-size-1">7+ YEARS OF EXPERIENCE</p>
            <h1>My Resume</h1>
        </div>
        <nav class="mt-5">
            <div class="nav nav-tabs d-block p-0  border-none" id="nav-tab" role="tablist"
                 style="border: none !important ">
                <div class="row ">
                    <div class="col-12 col-md-4 col-lg-4 col-sm-12 p-sm-4 d-flex justify-content-center ">
                        <button class="nav-link text-uppercase button-1 active" id="nav-home-tab"
                                data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab"
                                aria-controls="nav-home" aria-selected="true">
                            education
                        </button>
                    </div>
                    <div class="col-12 col-md-4 col-lg-4 col-sm-12  p-sm-4  d-flex justify-content-center ">

                        <button class="nav-link text-uppercase button-2" id="nav-profile-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile"
                                aria-selected="false">
                            professional Skills
                        </button>
                    </div>
                    <div class="col-12 col-md-4 col-lg-4 col-sm-12  p-sm-4  d-flex justify-content-center ">
                        <button class="nav-link text-uppercase button-1" id="nav-contact-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-contact" type="button" role="tab" aria-controls="nav-contact"
                                aria-selected="false">
                            experience
                        </button>
                    </div>
                    <div class="col-3 p-0 d-none justify-content-center ">
                        <button class="nav-link text-uppercase button-1" id="nav-disabled-tab" data-bs-toggle="tab"
                                data-bs-target="#nav-disabled" type="button" role="tab">
                            Interview
                        </button>
                    </div>

                </div>


            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent ">
            <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab"
                 tabindex="0">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-6 col-xxl-6 col-sm-12">
                        <div class="tab-content-heading pt-5">
                            <p>2007 - 2010</p>
                            <h1>Education Quality</h1>
                        </div>
                        <div class="resume-content mt-5">
                            @foreach($edus as $key => $edu)
                                <div
                                    class="resume-content-child-1 rounded ms-4 mt-3 py-2 px-3 resume-content-child-shadow">
                                    <div class="row mt-4 mb-4 px-2">
                                        <div class="col-10">
                                            <div class="heading-resume-child-1 px-1">
                                                <h4 class="fs-4">{{isset($edu->degree) ? $edu->degree:"something wrong"}}</h4>
                                                <p>{{isset($edu->institute) ? $edu->institute:"something wrong"}}
                                                    ( {{isset($edu->year) ? $edu->year:"something wrong"}} )</p>
                                            </div>
                                        </div>
{{--                                        <div class="col-2 d-flex justify-content-center align-items-center">--}}
{{--                                            <div class="heading-resume-child-1">--}}
{{--                                                <p class="button-resume">3.7/4</p>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
                                    </div>

                                    <div class="content-resume mb-4">
                                        <div class="resume-content-child">
                                            <div class="resume-content-text pt-3 px-2">
                                                <p>
                                                    {{isset($edu->description) ? $edu->description:"something wrong"}}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-6 col-xxl-6 col-sm-12 pt-5">
                        <div class="tab-content-heading">
                            <p>2007 - 2010</p>
                            <h1>Job Experience</h1>
                        </div>
                        <div class="resume-content mt-5">

                            @foreach($exps as $key => $exp)
                                <div
                                    class="resume-content-child-1 rounded ms-4 mt-3 py-2 px-3 resume-content-child-shadow">
                                    <div class="row mt-4 mb-4 px-2">
                                        <div class="col-10">
                                            <div class="heading-resume-child-1 px-1">
                                                <h4 class="fs-4">{{isset($exp->seat) ? $exp->seat:"something wrong"}}</h4>
                                                <p>{{isset($exp->company) ? $exp->company:"something wrong"}}
                                                    ( {{isset($exp->duration) ? $exp->duration:"something wrong"}} )</p>
                                            </div>
                                        </div>
{{--                                        <div class="col-2 d-flex justify-content-center align-items-center">--}}
{{--                                            <div class="heading-resume-child-1">--}}
{{--                                                <p class="button-resume">4.30/5</p>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
                                    </div>

                                    <div class="content-resume mb-4">
                                        <div class="resume-content-child">
                                            <div class="resume-content-text pt-3 px-2">
                                                <p>
                                                    {{isset($exp->description) ? $exp->description:"something wrong"}}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab"
                 tabindex="0">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-6 col-xxl-6 col-sm-12">
                        <div class="tab-content-heading pt-5">
                            <p>Features</p>
                            <h1>Design Skill</h1>
                        </div>
                        @foreach($skills as $key => $skill)
                            <div class=" mt-3 resume-progress-bar  ">
                                <p class="pt-3 perc_rel">{{isset($skill->name) ? $skill->name:"something wrong"}}
                                    <span class="percentage"> {{isset($skill->percent) ? $skill->percent:"something wrong"}}% </span>
                                </p>
                                <div class="progress" role="progressbar" aria-label="Basic example" aria-valuenow="0"
                                     aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar"
                                         style="width: {{isset($skill->percent) ? $skill->percent:"something wrong"}}%"></div>

                                </div>

                            </div>
                        @endforeach
                    </div>
                    <div class="col-12 col-md-6 col-lg-6 col-xxl-6 col-sm-12">

                        <div class="tab-content-heading pt-5">
                            <p class="mb-0">Features</p>
                            <h1>Development Skill</h1>
                        </div>
                        <div class=" mt-3 resume-progress-bar ">
                            @foreach($devskills as $key => $skill)
                                <div class=" mt-3 resume-progress-bar  ">
                                    <p class="pt-3 perc_rel">{{isset($skill->name) ? $skill->name:"something wrong"}}
                                        <span class="percentage"> {{isset($skill->percent) ? $skill->percent:"something wrong"}}% </span>
                                    </p>
                                    <div class="progress" role="progressbar" aria-label="Basic example"
                                         aria-valuenow="0"
                                         aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar"
                                             style="width: {{isset($skill->percent) ? $skill->percent:"something wrong"}}%"></div>

                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>
            <div class="tab-pane fade" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab"
                 tabindex="0">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-6 col-xxl-6 col-sm-12">
                        <div class="tab-content-heading pt-5">
                            <p>2007 - 2010</p>
                            <h1>Education Quality</h1>
                        </div>
                        <div class="resume-content mt-5">
                            @foreach($edus as $key => $edu)
                                <div
                                    class="resume-content-child-1 rounded ms-4 mt-3 py-2 px-3 resume-content-child-shadow">
                                    <div class="row mt-4 mb-4 px-2">
                                        <div class="col-10">
                                            <div class="heading-resume-child-1 px-1">
                                                <h4 class="fs-4">{{isset($edu->degree) ? $edu->degree:"something wrong"}}</h4>
                                                <p>{{isset($edu->institute) ? $edu->institute:"something wrong"}}
                                                    ( {{isset($edu->year) ? $edu->year:"something wrong"}} )</p>
                                            </div>
                                        </div>
{{--                                        <div class="col-2 d-flex justify-content-center align-items-center">--}}
{{--                                            <div class="heading-resume-child-1">--}}
{{--                                                <p class="button-resume">4.30/5</p>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
                                    </div>

                                    <div class="content-resume mb-4">
                                        <div class="resume-content-child">
                                            <div class="resume-content-text pt-3 px-2">
                                                <p>
                                                    {{isset($edu->description) ? $edu->description:"something wrong"}}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-lg-6 col-xxl-6 col-sm-12 pt-5">
                        <div class="tab-content-heading">
                            <p>2007 - 2010</p>
                            <h1>Job Experience</h1>
                        </div>
                        <div class="resume-content mt-5">

                            @foreach($exps as $key => $exp)
                                <div
                                    class="resume-content-child-1 rounded ms-4 mt-3 py-2 px-3 resume-content-child-shadow">
                                    <div class="row mt-4 mb-4 px-2">
                                        <div class="col-10">
                                            <div class="heading-resume-child-1 px-1">
                                                <h4 class="fs-4">{{isset($exp->seat) ? $exp->seat:"something wrong"}}</h4>
                                                <p>{{isset($exp->company) ? $exp->company:"something wrong"}}
                                                    ( {{isset($exp->duration) ? $exp->duration:"something wrong"}} )</p>
                                            </div>
                                        </div>
{{--                                        <div class="col-2 d-flex justify-content-center align-items-center">--}}
{{--                                            <div class="heading-resume-child-1">--}}
{{--                                                <p class="button-resume">4.30/5</p>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
                                    </div>

                                    <div class="content-resume mb-4">
                                        <div class="resume-content-child">
                                            <div class="resume-content-text pt-3 px-2">
                                                <p>
                                                    {{isset($exp->description) ? $exp->description:"something wrong"}}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="nav-disabled" role="tabpanel" aria-labelledby="nav-disabled-tab"
                 tabindex="0">
                <div class="row">
                    <div class="col-6">
                        <div class="tab-content-heading pt-5">
                            <p>2007 - 2010</p>
                            <h1>Education Quality</h1>
                        </div>
                        <div class="resume-content mt-5">
                            <div
                                class="resume-content-child-1 rounded ms-4 mt-3 py-2 px-3 resume-content-child-shadow">
                                <div class="row mt-4 mb-4 px-2">
                                    <div class="col-10">
                                        <div class="heading-resume-child-1 px-1">
                                            <h4 class="fs-4">Personal Portfolio April Fools</h4>
                                            <p>University of DVI (1997 - 2001)</p>
                                        </div>
                                    </div>
                                    <div class="col-2 d-flex justify-content-center align-items-center">
                                        <div class="heading-resume-child-1">
                                            <p class="button-resume">4.30/5</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="content-resume mb-4 mb-4">
                                    <div class="resume-content-child">
                                        <div class="resume-content-text pt-3 px-2">
                                            <p>
                                                The education should be very interactual. Ut
                                                tincidunt est ac dolor aliquam sodales. Phasellus
                                                sed mauris hendrerit, laoreet sem in, lobortis
                                                mauris hendrerit ante.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="resume-content-child-1 ms-4 rounded mt-3 py-2 px-3 resume-content-child-shadow">
                                <div class="row mt-4 mb-4 px-2">
                                    <div class="col-10">
                                        <div class="heading-resume-child-1 px-1">
                                            <h4 class="fs-4">Personal Portfolio April Fools</h4>
                                            <p>University of DVI (1997 - 2001)</p>
                                        </div>
                                    </div>
                                    <div class="col-2 d-flex justify-content-center align-items-center">
                                        <div class="heading-resume-child-1">
                                            <p class="button-resume">4.30/5</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="content-resume mb-4">
                                    <div class="resume-content-child">
                                        <div class="resume-content-text pt-3 px-2">
                                            <p>
                                                The education should be very interactual. Ut
                                                tincidunt est ac dolor aliquam sodales. Phasellus
                                                sed mauris hendrerit, laoreet sem in, lobortis
                                                mauris hendrerit ante.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="resume-content-child-1  ms-4 mt-3 rounded py-2 px-3 resume-content-child-shadow">
                                <div class="row mt-4 mb-4 px-2">
                                    <div class="col-10">
                                        <div class="heading-resume-child-1 px-1">
                                            <h4 class="fs-4">Personal Portfolio April Fools</h4>
                                            <p>University of DVI (1997 - 2001)</p>
                                        </div>
                                    </div>
                                    <div class="col-2 d-flex justify-content-center align-items-center">
                                        <div class="heading-resume-child-1">
                                            <p class="button-resume">4.30/5</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="content-resume mb-4">
                                    <div class="resume-content-child">
                                        <div class="resume-content-text pt-3 px-2">
                                            <p>
                                                The education should be very interactual. Ut
                                                tincidunt est ac dolor aliquam sodales. Phasellus
                                                sed mauris hendrerit, laoreet sem in, lobortis
                                                mauris hendrerit ante.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 pt-5">
                        <div class="tab-content-heading">
                            <p>2007 - 2010</p>
                            <h1>Job Experience</h1>
                        </div>
                        <div class="resume-content mt-5">
                            <div
                                class="resume-content-child-1 rounded ms-4 mt-3 py-2 px-3 resume-content-child-shadow">
                                <div class="row mt-4 mb-4 px-2">
                                    <div class="col-10">
                                        <div class="heading-resume-child-1 px-1">
                                            <h4 class="fs-4">Personal Portfolio April Fools</h4>
                                            <p>University of DVI (1997 - 2001)</p>
                                        </div>
                                    </div>
                                    <div class="col-2 d-flex justify-content-center align-items-center">
                                        <div class="heading-resume-child-1">
                                            <p class="button-resume">4.30/5</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="content-resume mb-4">
                                    <div class="resume-content-child">
                                        <div class="resume-content-text pt-3 px-2">
                                            <p>
                                                The education should be very interactual. Ut
                                                tincidunt est ac dolor aliquam sodales. Phasellus
                                                sed mauris hendrerit, laoreet sem in, lobortis
                                                mauris hendrerit ante.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="resume-content-child-1 ms-4 rounded mt-3 py-2 px-3 resume-content-child-shadow">
                                <div class="row mt-4 mb-4 px-2">
                                    <div class="col-10">
                                        <div class="heading-resume-child-1 px-1">
                                            <h4 class="fs-4">Personal Portfolio April Fools</h4>
                                            <p>University of DVI (1997 - 2001)</p>
                                        </div>
                                    </div>
                                    <div class="col-2 d-flex justify-content-center align-items-center">
                                        <div class="heading-resume-child-1">
                                            <p class="button-resume">4.30/5</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="content-resume mb-4">
                                    <div class="resume-content-child">
                                        <div class="resume-content-text pt-3 px-2">
                                            <p>
                                                The education should be very interactual. Ut
                                                tincidunt est ac dolor aliquam sodales. Phasellus
                                                sed mauris hendrerit, laoreet sem in, lobortis
                                                mauris hendrerit ante.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="resume-content-child-1  ms-4 mt-3 rounded py-2 px-3 resume-content-child-shadow">
                                <div class="row mt-4 mb-4 px-2">
                                    <div class="col-10">
                                        <div class="heading-resume-child-1 px-1">
                                            <h4 class="fs-4">Personal Portfolio April Fools</h4>
                                            <p>University of DVI (1997 - 2001)</p>
                                        </div>
                                    </div>
                                    <div class="col-2 d-flex justify-content-center align-items-center">
                                        <div class="heading-resume-child-1">
                                            <p class="button-resume">4.30/5</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="content-resume mb-4">
                                    <div class="resume-content-child">
                                        <div class="resume-content-text pt-3 px-2">
                                            <p>
                                                The education should be very interactual. Ut
                                                tincidunt est ac dolor aliquam sodales. Phasellus
                                                sed mauris hendrerit, laoreet sem in, lobortis
                                                mauris hendrerit ante.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="testimonial pb-5 d-none" id="testimonial">
    <div class="container">
        <div class="testmonial-heading test-center pt-5 text-center">
            <p class="mb-0 font-size-1" style="color: var(--highlight)">
                WHAT CLIENTS SAY
            </p>
            <h1>
                Testimonial
            </h1>
        </div>
        <div class="testimonial-content">
            <div class="flickyty-testimonial">
                <div class="carousel" data-flickity='{ "wrapAround": true ,"prevNextButtons": false }'>
                    @foreach($testimonial as $key => $test)
                        <div class="carousel-cell">
                            <div class="row">
                                <div class="col-12 col-md-5 col-lg-5 col-xxl-5 col-sm-12">
                                    <div class="image-section ">
                                        <div class="carsoul-image ">
                                            <div class="image text-center">
                                                @if(isset($test->image)?$test->image:false)
                                                    <img
                                                        src="{{asset('upload/testimonial/'.$test->image)}}"
                                                        alt=""
                                                        class="hero-img"
                                                    />
                                                @else
                                                    <img class="hero-img"
                                                         src="{{asset('frontend/assets/img/banner-01.png')}}" alt=""/>
                                                @endif
                                            </div>
                                            <div class="content-testimonial text-light mt-4">
                                                <h3> {{isset($test->client_name) ? $test->client_name:"something wrong"}}</h3>
                                                <article
                                                    style=" color: var(--text-dark) !important; letter-spacing: 1px;">
                                                    {{isset($test->client_post) ? $test->client_post:"something wrong"}}</article>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-7 col-lg-7 col-xxl-7 col-sm-12">
                                    <div class="main-testimonial">
                                        <div class="testimonial-text-content">
                                            <div class="heading-testimonial-text-content">
                                                <div class="row">
                                                    <div class="col-8 card-heading ">
                                                        <h1> {{isset($test->work) ? $test->work:"something wrong"}}</h1>
                                                        <span> {{isset($test->platform) ? $test->platform:"something wrong"}} -  {{isset($test->duration) ? $test->duration:"something wrong"}}</span>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="btn rating " style="">
                                                            <iconify-icon style="color: var(--highlight)"
                                                                          icon="ph:star-fill"></iconify-icon>
                                                            <iconify-icon style="color: var(--highlight)"
                                                                          icon="ph:star-fill"></iconify-icon>
                                                            <iconify-icon style="color: var(--highlight)"
                                                                          icon="ph:star-fill"></iconify-icon>
                                                            <iconify-icon style="color: var(--highlight)"
                                                                          icon="ph:star-fill"></iconify-icon>
                                                            <iconify-icon style="color: var(--highlight)"
                                                                          icon="ph:star-fill"></iconify-icon>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="paragraph-testimonial">
                                                <p>
                                                    {{isset($test->sub_title) ? $test->sub_title:"something wrong"}}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
<section class="client pt-4 d-none" id="client">
    <div class="container">
        <div class="client-heading">
            <p class="font-size-1">POPULAR CLIENTS</p>
            <h1>Awesome Clients</h1>
        </div>
        <div class="row">
            <div class="col-12 col-md-4 col-lg-4 col-xxl-4 col-sm-12">
                <div class="nav flex-column nav-pills me-3 sticky-top" id="v-pills-tab" role="tablist"
                     aria-orientation="vertical">
                    <button class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-home" type="button" role="tab" aria-controls="v-pills-home"
                            aria-selected="true">JavaScript
                    </button>
                    <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile"
                            aria-selected="false">Product Design
                    </button>
                    <button class="nav-link" id="v-pills-disabled-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-disabled" type="button" role="tab" aria-controls="v-pills-f"
                            aria-selected="false">Wordpress
                    </button>
                    <button class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-messages" type="button" role="tab" aria-controls="v-pills-messages"
                            aria-selected="false">Html to React
                    </button>
                    <button class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings"
                            aria-selected="false">React to Laravel
                    </button>
                    <button class="nav-link" id="p-pills-settings-tab" data-bs-toggle="pill"
                            data-bs-target="#p-pills-settings" type="button" role="tab" aria-controls="v-pills-settings"
                            aria-selected="false">Python
                    </button>
                </div>
            </div>
            <div class="col-12 col-md-8 col-lg-8 col-xxl-8 col-sm-12">

                <div class="tab-content" id="v-pills-tabContent ">
                    <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                         aria-labelledby="v-pills-home-tab" tabindex="0">
                        <div class="row">
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="v-pills-profile" role="tabpanel"
                         aria-labelledby="v-pills-profile-tab" tabindex="0">
                        <div class="row">
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="v-pills-disabled" role="tabpanel"
                         aria-labelledby="v-pills-disabled-tab" tabindex="0">
                        <div class="row">
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="v-pills-messages" role="tabpanel"
                         aria-labelledby="v-pills-messages-tab" tabindex="0">
                        <div class="row">
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="v-pills-settings" role="tabpanel"
                         aria-labelledby="v-pills-settings-tab" tabindex="0">
                        <div class="row">
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="tab-pane fade" id="p-pills-settings" role="tabpanel"
                         aria-labelledby="v-pills-settings-tab" tabindex="0">
                        <div class="row">
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6 mt-3 d-flex justify-content-center ">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 text-center px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name text-center py-3 px-5">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4 col-lg-4 col-xxl-4 col-sm-6  mt-3 d-flex justify-content-center">
                                <div class="client-card">
                                    <div class="client-image py-4 px-5">
                                        <img src="{{asset('frontend/assets/img/client1.png')}}" alt="">
                                    </div>
                                    <div class="border-divide">

                                    </div>
                                    <div class="client-name py-3 px-5 text-center">
                                        <h3>John Due</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <!-- <div class="d-flex align-items-start sticky-top">

            </div> -->

        </div>
    </div>
</section>
<section id="pricing d-none" class="client pt-4 pb-5" id="">
    <div class="container d-none">
        <div class="row pt-4">
            <div class="col-12 col-md-5 col-lg-5 col-xxl-5 col-sm-12 text-center">
                <div class="client-heading sticky-top" style="top: 10px !important;">
                    <p class="font-size-1 ">PRICING</p>
                    <h1>My Pricing</h1>
                </div>
            </div>
            <div class="col-12 col-md-7 col-lg-7 col-xxl-7 col-sm-12">
                <ul class="nav nav-pills  d-flex justify-content-between" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                aria-selected="true">Static
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                                aria-selected="false">Standard
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact"
                                aria-selected="false">Premium
                        </button>
                    </li>

                </ul>
                <div class="tab-content pricing rounded  p-4 " id="pills-tabContent">
                    <div class="tab-pane fade show active " id="pills-home" role="tabpanel"
                         aria-labelledby="pills-home-tab" tabindex="0">
                        <div class="row">
                            <div class="col-8 pricing-heading">
                                <h1>
                                    {{isset($static->title) ? $static->title:"something wrong"}}
                                </h1>
                                <p style="color: var(--highlight);">
                                    Elementor
                                </p>
                            </div>
                            <div class="col-4">
                                <div class="btn">
                                    <p class="btn-pricing" style="color: var(--highlight)">
                                        {{isset($static->price) ? $static->price:"something wrong"}}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-heading pt-2">
                            <p> {{isset($static->description) ? $static->description:"something wrong"}}</p>
                        </div>
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 plugin">
                                <p><span><i class="bi bi-check2"></i></span> 1 Page with Elementor</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> Responsive Design</p>
                                <p><span><i class="bi bi-check2"></i></span> Content Upload</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> 2 Plugins/Extensions</p>
                            </div>
                            <div class="col-6  plugin">
                                <p><span><i class="bi bi-check2"></i></span> 1 Page with Elementor</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> Responsive Design</p>
                                <p><span><i class="bi bi-check2"></i></span> Content Upload</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> 2 Plugins/Extensions</p>
                            </div>
                            <div class="order-button d-flex align-items-center justify-content-center">
                                <a class="btn w-100 " href=""> Order Now <span><i class="bi bi-arrow-right"></i></span></a>
                            </div>
                            <div class="delivery d-flex justify-content-center align-items-center pt-3">
                                <p style="padding-right: 10px"><span style="padding-right: 2px"><i
                                            class="bi bi-clock"></i></span> Days Delivery</p>
                                <p><span
                                        style="padding-right: 5px"><i class="bi bi-activity"></i></span>Unlimited
                                    Revission</p>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab"
                         tabindex="0">
                        <div class="row">
                            <div class="col-8 pricing-heading">
                                <h1>
                                    {{isset($standard->title) ? $standard->title:"something wrong"}}
                                </h1>
                                <p style="color: var(--highlight);">
                                    Elementor
                                </p>
                            </div>
                            <div class="col-4">
                                <div class="btn">
                                    <p class="btn-pricing" style="color: var(--highlight)">
                                        {{isset($standard->price) ? $standard->price:"something wrong"}}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-heading pt-2">
                            <p> {{isset($standard->description) ? $standard->description:"something wrong"}}</p>
                        </div>
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 plugin">
                                <p><span><i class="bi bi-check2"></i></span> 1 Page with Elementor</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> Responsive Design</p>
                                <p><span><i class="bi bi-check2"></i></span> Content Upload</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> 2 Plugins/Extensions</p>
                            </div>
                            <div class="col-6  plugin">
                                <p><span><i class="bi bi-check2"></i></span> 1 Page with Elementor</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> Responsive Design</p>
                                <p><span><i class="bi bi-check2"></i></span> Content Upload</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> 2 Plugins/Extensions</p>
                            </div>
                            <div class="order-button d-flex align-items-center justify-content-center">
                                <a class="btn w-100 " href=""> Order Now <span><i class="bi bi-arrow-right"></i></span></a>
                            </div>
                            <div class="delivery d-flex justify-content-center align-items-center pt-3">
                                <p style="padding-right: 10px"><span style="padding-right: 2px"><i
                                            class="bi bi-clock"></i></span> Days Delivery</p>
                                <p><span
                                        style="padding-right: 5px"><i class="bi bi-activity"></i></span>Unlimited
                                    Revission</p>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab"
                         tabindex="0">
                        <div class="row">
                            <div class="col-8 pricing-heading">
                                <h1>
                                    {{isset($premium->title) ? $premium->title:"something wrong"}}
                                </h1>
                                <p style="color: var(--highlight);">
                                    Elementor
                                </p>
                            </div>
                            <div class="col-4">
                                <div class="btn">
                                    <p class="btn-pricing" style="color: var(--highlight)">
                                        {{isset($premium->price) ? $premium->price:"something wrong"}}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="pricing-heading pt-2">
                            <p> {{isset($premium->description) ? $premium->description:"something wrong"}}</p>
                        </div>
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6 plugin">
                                <p><span><i class="bi bi-check2"></i></span> 1 Page with Elementor</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> Responsive Design</p>
                                <p><span><i class="bi bi-check2"></i></span> Content Upload</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> 2 Plugins/Extensions</p>
                            </div>
                            <div class="col-6  plugin">
                                <p><span><i class="bi bi-check2"></i></span> 1 Page with Elementor</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> Responsive Design</p>
                                <p><span><i class="bi bi-check2"></i></span> Content Upload</p>
                                <p><span><i class="bi bi-check2"></i></span> Design Customization</p>
                                <p><span><i class="bi bi-check2"></i></span> 2 Plugins/Extensions</p>
                            </div>
                            <div class="order-button d-flex align-items-center justify-content-center">
                                <a class="btn w-100 " href=""> Order Now <span><i class="bi bi-arrow-right"></i></span></a>
                            </div>
                            <div class="delivery d-flex justify-content-center align-items-center pt-3">
                                <p style="padding-right: 10px"><span style="padding-right: 2px"><i
                                            class="bi bi-clock"></i></span> Days Delivery</p>
                                <p><span
                                        style="padding-right: 5px"><i class="bi bi-activity"></i></span>Unlimited
                                    Revission</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
        <!-- <div class="d-flex align-items-start sticky-top">

        </div> -->

    </div>
</section>
<section class="blog pt-5 pb-5 d-none">
    <div class="container">
        <div class="blog-heading text-center">
            <p class="mb-0 font-size-1 " style="color: var(--highlight)">
                VISIT MY BLOG AND KEEP YOUR FEEDBACK
            </p>
            <h1 style="font-size: 65px">My Blog</h1>
        </div>
        <div class="row pt-5">
            <div class="col-12 col-md-4 col-lg-4 col-xxl-4 col-sm-12">
                <button class="btn btn-primary" data-bs-target="#exampleModalToggle" data-bs-toggle="modal">
                    <a class="inner-main" href="">
                        <div class="portfolio-inner">
                            <div class="portfolio-img d-flex justify-content-center">
                                <img src="{{asset('frontend/assets/img/blog-01.jpg')}}" alt=""/>
                            </div>
                            <div class="portfolio-decripition">
                                <div class="row pt-3 px-1">
                                    <div class="col-6">
                                        <p class="font-size ">CANADA</p>
                                    </div>
                                    <div class="col-6 d-flex justify-content-end">
                                        <p class="font-size-1">
                                            <span style="padding-right: 2px"><i class="bi bi-clock"></i></span>2 min read
                                        </p>
                                    </div>
                                </div>
                                <div class="decripition blog-decripition">
                                    <h4 style="color: var(--red)">
                                        T-shirt design is the part of design

                                        <span class="icon-arrow" style="opacity: 0"><iconify-icon
                                                icon="ep:top-right"></iconify-icon></span>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    </a>
                </button>

            </div>
            <div class="col-12 col-md-4 col-lg-4 col-xxl-4 col-sm-12">
                <a class="inner-main" href="" >
                    <div class="portfolio-inner">
                        <div class="portfolio-img d-flex justify-content-center">
                            <img src="{{asset('frontend/assets/img/blog-02.jpg')}}" alt=""/>
                        </div>
                        <div class="portfolio-decripition">
                            <div class="row pt-3 px-1">
                                <div class="col-6">
                                    <p class="font-size ">DEVELOPMENT</p>
                                </div>
                                <div class="col-6 d-flex justify-content-end">
                                    <p class="font-size-1">
                                        <span style="padding-right: 2px"><i class="bi bi-clock"></i></span>2 hour read
                                    </p>
                                </div>
                            </div>
                            <div class="decripition blog-decripition">
                                <h4 style="color: var(--red)">
                                    The services provide for design
                                    <span class="icon-arrow" style="opacity: 0"><iconify-icon
                                            icon="ep:top-right"></iconify-icon></span>
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-4 col-lg-4 col-xxl-4 col-sm-12">
                <a class="inner-main" href="">
                    <div class="portfolio-inner">
                        <div class="portfolio-img d-flex justify-content-center">
                            <img src="{{asset('frontend/assets/img/blog-03.jpg')}}" alt="">
                        </div>
                        <div class="portfolio-decripition">
                            <div class="row pt-3 px-1">
                                <div class="col-6">
                                    <p class="font-size ">APPLICATION</p>
                                </div>
                                <div class="col-6 d-flex justify-content-end">
                                    <p class="font-size-1">
                                        <span style="padding-right: 2px"><i class="bi bi-clock"></i></span>5 min read
                                    </p>
                                </div>
                            </div>
                            <div class="decripition blog-decripition">
                                <h4 style="color: var(--red)">
                                    Mobile app landing design & app
                                    maintain
                                    <span class="icon-arrow" style="opacity: 0"><iconify-icon
                                            icon="ep:top-right"></iconify-icon></span>
                                </h4>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

</section>
<section id="contact" class="form pt-5">
    <div class="container ">
        <div class="form-heading text-center">
            <p class="font-size-1 mb-0" style="color: var(--highlight)">CONTACT</p>
            <h1 style="font-size: 65px">Contact With Me</h1>
        </div>
        <div class="row p-md-3 p-sm-0 p-lg-3">
            <div class="col-12 col-md-5 col-lg-5 col-xxl-5 col-sm-12 contact-main">
                <div class="main-contact ">
                    <div class="contact-hand-img">
                        <img src="{{asset('frontend/assets/img/contact1.png')}}" alt="">
                    </div>
                    <div class="contact-descripition pt-3">
                        <h1>{{isset($infos->name) ? $infos->name:'MY Self'}}</h1>
                        <p>{{isset($infos->status) ? $infos->status:'MY Self'}}</p>
{{--                        <p>{{isset($infos->description) ? $infos->description:'MY Self'}}</p>--}}
                    </div>
                    <div class="contact-detail">
                        <p><span style="color: var(--text-dark)!important;">Phone:</span> <a class="detail"
                                                                                             href="">{{isset($infos->phone) ? $infos->phone:'MY Self'}}</a>
                        </p>
                        <p><span style="color: var(--text-dark)!important;">Email:</span> <a class="detail"
                                                                                             href="">{{isset($infos->email) ? $infos->email:'MY Self'}}</a>
                        </p>
                        <p><span style="color: var(--text-dark)!important;">Address:</span> <a class="detail"
                                                                                               href="">Lodhran, Punjab, Pakistan</a>
                        </p>
                    </div>
                    <div class="social-media-buttton">
                        <p>FIND WITH ME</p>
                        <div class="button-social-links">
                            <div class="row">
                                <div class="col-7 d-flex justify-content-between d ">
                                    <a class="btn social-links" href="https://github.com/nomannafees" target="_blank"><i class="bi bi-github"></i></a>
                                    <a class="btn social-links" href="https://pk.linkedin.com/in/noman-nafees-a3950b216" target="_blank"><i class="bi bi-linkedin"></i></a>
                                    <a class="btn social-links" style="margin-left: 0% !important" href="https://www.upwork.com/freelancers/nomannafees" target="_blank"><img src="{{asset('frontend/assets/img/u.png')}}" alt=""/></a>
                                    <a class="btn social-links" style="margin-left: 0% !important" href="https://www.fiverr.com/noman_logic" target="_blank"><img src="{{asset('frontend/assets/img/f.png')}}" alt=""/></a>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-7 col-lg-7 col-xxl-7 col-sm-12">
                <div class="form-main contact-main">
                    <div class="form main-contact  pb-2">
                        <form action="{{url('contact')}}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-6">
                                    <label class="pb-2 pt-2" for="">YOU NAME</label>
                                    <br>
                                    <input class="form-control" type="text" name="name">
                                    @error('name')
                                    <span class="text-danger">{{$message}}*</span>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="pb-2 pt-2" for="">PHONE NUMBER</label>
                                    <br>
                                    <input class="form-control" type="text" name="phone">
                                    @error('phone')
                                    <span class="text-danger">{{$message}}*</span>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label class="pb-2 pt-2" for="">EMAIL</label>
                                <br>
                                <input class="form-control " type="email" name="email">
                                @error('email')
                                <span class="text-danger">{{$message}}*</span>
                                @enderror
                            </div>
                            <div class="">
                                <label class="pb-2 pt-2" for="">YOUR MESSAGE</label>
                                <br>
                                <textarea class="form-control" name="message" cols="40" rows="10"></textarea>
                                @error('message')
                                <span class="text-danger">{{$message}}*</span>
                                @enderror
                            </div>
                            <div class="send-button d-flex align-items-center justify-content-center">
                                <a class="btn w-100 form-control " href=""> Order Now <span><i
                                            class="bi bi-arrow-right"></i></span></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalToggleLabel">Modal 1</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Show a second modal and hide this one with the button below.
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" data-bs-target="#exampleModalToggle2" data-bs-toggle="modal">Open second modal</button>
            </div>
        </div>
    </div>
</div>

@foreach($portfolios as $key => $portfolio)

    <div class="modal fade" id="{{isset($portfolio->modal_id) ? $portfolio->modal_id:'something wrong'}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel"></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="container">
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                @if(isset($portfolio->image)?$portfolio->image:false)
                                    <img
                                        src="{{asset('upload/portfolio/'.$portfolio->image)}}"
                                        alt="" class="img-fluid rounded-3 shadow"
                                    />
                                @else
                                    <img src="{{asset('frontend/assets/img/portfolio-01.jpg')}}" alt="" class="img-fluid rounded-3 shadow"/>
                                @endif


                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                <small>{{isset($portfolio->category) ? $portfolio->category:'something wrong'}}</small>
                                <h1>
                                    {{isset($portfolio->modal_title) ? $portfolio->modal_title:'something wrong'}}
                                </h1>
                                <p> {{isset($portfolio->description) ? $portfolio->description:'something wrong'}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
@include('frontend.layouts.script')
</body>
</html>
