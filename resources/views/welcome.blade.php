<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') . ' | ' . str_replace('_', '-', app()->getLocale()) }}</title>
    <meta name="description" content="{{ config('app.name') }} is a faith-based organization dedicated to spiritual growth, community development, and Christ-centered outreach. Founded on the principles of love, service, and biblical truth, the ministry has grown into a vibrant community of believers committed to making a difference in people’s lives.">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <link rel="icon" href="{{ url('assets/img/icon/favicon.jpg') }}">
    <link rel="stylesheet" href="{{ url('assets/css/all.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('assets/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('assets/css/style2.css') }}">

    {{-- <link rel="stylesheet" href="{{ url('assets/css/owl.css') }}"> --}}
    {{-- <link rel="stylesheet" href="{{ url('assets/css/lightbox.css') }}"> --}}

<style>
    .buy-btn {
      display: block;
      width: 100%;
      padding: 10px;
      background: #25D366;
      cursor: pointer;
      color: white;
      text-align: center;
      border-radius: 0 0 12px 12px;
      transition: background 0.3s;
    }

    .buy-btn:hover {
      background-color: #1ebe5d;
    }

    /*====== Team  ======*/
#team .card {
    border: none;
    background: #ffffff;
}

.image-flip:hover .backside,
.image-flip.hover .backside {
    -webkit-transform: rotateY(0deg);
    -moz-transform: rotateY(0deg);
    -o-transform: rotateY(0deg);
    -ms-transform: rotateY(0deg);
    transform: rotateY(0deg);
    border-radius: .25rem;
}

.image-flip:hover .frontside,
.image-flip.hover .frontside {
    -webkit-transform: rotateY(180deg);
    -moz-transform: rotateY(180deg);
    -o-transform: rotateY(180deg);
    transform: rotateY(180deg);
}
.mainflip {
    -webkit-transition: 1s;
    -webkit-transform-style: preserve-3d;
    -ms-transition: 1s;
    -moz-transition: 1s;
    -moz-transform: perspective(1000px);
    -moz-transform-style: preserve-3d;
    -ms-transform-style: preserve-3d;
    transition: 1s;
    transform-style: preserve-3d;
    position: relative;
}
.frontside {
    position: relative;
    -webkit-transform: rotateY(0deg);
    -ms-transform: rotateY(0deg);
    z-index: 2;
    margin-bottom: 30px;
}

.backside {
    position: absolute;
    top: 0;
    left: 0;
    background: white;
    -webkit-transform: rotateY(-180deg);
    -moz-transform: rotateY(-180deg);
    -o-transform: rotateY(-180deg);
    -ms-transform: rotateY(-180deg);
    transform: rotateY(-180deg);
    -webkit-box-shadow: 5px 7px 9px -4px rgb(158, 158, 158);
    -moz-box-shadow: 5px 7px 9px -4px rgb(158, 158, 158);
    box-shadow: 5px 7px 9px -4px rgb(158, 158, 158);
}

.frontside,
.backside {
    -webkit-backface-visibility: hidden;
    -moz-backface-visibility: hidden;
    -ms-backface-visibility: hidden;
    backface-visibility: hidden;
    -webkit-transition: 1s;
    -webkit-transform-style: preserve-3d;
    -moz-transition: 1s;
    -moz-transform-style: preserve-3d;
    -o-transition: 1s;
    -o-transform-style: preserve-3d;
    -ms-transition: 1s;
    -ms-transform-style: preserve-3d;
    transition: 1s;
    transform-style: preserve-3d;
}

.frontside .card,
.backside .card {
    max-height: 300px;
}


.frontside .card .card-body img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
}
.pastor-social li
{
margin-right:10px !important;
}

.pastor-social .fa
{
font-size:20px !important;
}
.pastor_image
{
height:350px;
object-fit:cover;
width:100%;
}
.pastor-desc
{
background:#EBEBEB;
text-align:center;
padding:10px;
}
.pastor-desc p
{
text-align:center;
}
.pastor-desc img
{
width:40px;
height:40px;
}

</style>

</head>

<body class="bg-black2">

<div class="th-menu-wrapper">
    <div class="th-menu-area text-center"><button class="th-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href="{{ url('/') }}">
                <img src="{{ url('assets/img/icon/logo.png') }}" style123="width:120px" alt="@lang('messages.site_title')">
            </a>
        </div>
        <div class="th-mobile-menu">
            <ul>
                <li><a href="#home">@lang('messages.home')</a></li>
                <li><a href="#about">@lang('messages.about')</a></li>
                <li><a href="#services">@lang('messages.service')</a></li>
                <li><a href="#resources">@lang('messages.resource')</a></li>
                <li><a href="#updates">@lang('messages.updates')</a></li>
                <li><a href="#contacts">@lang('messages.contact')</a></li>
            </ul>
        </div>
    </div>
</div>

<header class="th-header header-layout2">
    <div class="sticky-wrapper sticky">
        <div class="menu-area">
            <div class="container">
                <div class="row align-items-center justify-content-between">
                    <div class="col-auto">
                        <div class="header-logo">
                            <a href="{{ url('/') }}">
                                <img src="{{ url('assets/img/icon/logo.png') }}" style123="width:120px;background:#fff;border-top-left-radius:50%;border-top-right-radius:50%;" alt="@lang('messages.site_title')">                                
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <nav class="main-menu d-none d-lg-inline-block">
                            <ul>
                                <li><a href="#home">@lang('messages.home')</a></li>
                                <li><a href="#about">@lang('messages.about')</a></li>
                                <li><a href="#services">@lang('messages.service')</a></li>
                                <li><a href="#resources">@lang('messages.resource')</a></li>
                                <li><a href="#updates">@lang('messages.updates')</a></li>
                                <li><a href="#contacts">@lang('messages.contact')</a></li>
                            </ul>
                        </nav>
                        <div class="header-button d-flex d-lg-none">
                            <div class="switch-lang sideMenuInfo">
                                <a href="{{ url('locale/en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a> | <a href="{{ url('locale/sw') }}" class="{{ app()->getLocale() == 'sw' ? 'active' : '' }}">SW</a>
                            </div>
                            <button type="button" class="icon-btn th-menu-toggle"><i class="far fa-bars"></i></button>
                         </div>
                    </div>
                    <div class="col-auto d-none d-xl-block">
                        <div class="header-button">
                            <div class="switch-lang sideMenuInfo">
                                <a href="{{ url('locale/en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a> | 
                                <a href="{{ url('locale/sw') }}" class="{{ app()->getLocale() == 'sw' ? 'active' : '' }}">SW</a>
                            </div>
                            <button type="button" class="icon-btn sideMenuInfo"><i class="fa-solid fa-bars"></i></button>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<section id="home" class="home">
    <div class="container">
      <div class="row g-3 justify-content-center justify-content-lg-between">
        <div class="col-lg-9 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <span class="sub-title after-none text-white" style="font-size:20px;margin-bottom:60px;">@lang('messages.about_tag')</span>
            <h2 class="hero-title">
                <span class="title1 text-white">@lang('messages.about_title')</span>
            </h2>
            <p class="hero-text text-white">@lang('messages.about_commitment_one')</p>    
            <div class="btn-group">
                <a href="#contacts" class="th-btn style-radius">@lang('messages.contact')</a> 
                <a href="#services" class="th-btn style-border style-radius">@lang('messages.service')</a>
            </div>
        </div>
        <div class="col-lg-3 order-1 order-lg-2 hero-img aos-init aos-animate" data-aos="zoom-out">
          {{-- <img src="assets/img/slideshow/prayer.jpg" class="img-fluid animated" alt=""> --}}
        </div>
      </div>
    </div>
</section>

<section id="about" class="overflow-hidden123">
    <div class="container"><br><br>
      <div class="row gx-60 gy-60 align-items-center">
          <div class="col-xl-4 col-lg-10">
              <div class="img-box2">
                  <div class="img1" style="height: 100%"><img src="{{ url('assets/img/user/ceo.jpeg') }}" style="height:100%;" alt="@lang('messages.about')"></div>
              </div>
          </div>
          <div class="col-xl-8">
              <div class="about-wrap2">
                  <br/>
                  <div class="title-area mb-0"><span class="sub-title after-none">@lang('messages.about')</span>
                      <h2 class="sec-title text-white">@lang('messages.about_title') </h2>
                      <p class="text-light mt-30">@lang('messages.about_one')</p>
                      <p class="text-light mt-30">@lang('messages.about_two')</p>
                      <div class="checklist style-line mt-30">
                          <p></p>
                          <span class="sub-title after-none">@lang('messages.about_commitment')</span>
                          <ul>
                              <li>@lang('messages.about_commitment_one')</li>
                              <li>@lang('messages.about_commitment_two')</li>
                              <li>@lang('messages.about_commitment_three')</li>
                              <li>@lang('messages.about_commitment_four')</li>
                          </ul>
                      </div>
                  </div>
              </div>
              <br/><br/>
          </div>
      </div>
      <br>
      <div class="footer-contact-wrap bg-black123">
          <div class="row gx-60 gy-60 align-items-center">
              <div class="col-lg-4 col-sm-12">
                  <div class="info-box">
                      <div class="details">
                          <h3 class="info-box_title" style="color:#F41E1E;font-size:18px;">@lang('messages.vision')</h3><br>
                          <p>@lang('messages.vision_message')</p>
                      </div>
                  </div>
              </div>
              <div class="col-lg-4 col-sm-12">
                  <div class="info-box">
                      <div class="details">
                          <h3 class="info-box_title" style="color:#F41E1E;font-size:18px;">@lang('messages.mission')</h3><br>
                          <p>@lang('messages.mission_message')</p>
                      </div>
                  </div>
              </div>
              <div class="col-lg-4 col-sm-12">
                  <div class="info-box">
                      <div class="details">
                          <h3 class="info-box_title" style="color:#F41E1E;font-size:18px;">@lang('messages.value')</h3><br>
                          <p>@lang('messages.value_message')</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </div>
</section> 

<section id="services" class="overflow-hidden123 space shape-mockup-wrap">
    <div class="shape-mockup service-shape2-1 jump-reverse d-xxl-block d-none" style="top: 10%; right: 0px;"><img src="assets/img/shapes/shape-1.png" alt="img"></div>
    <div class="shape-mockup service-shape2-2 jump d-xxl-block d-none" style="top: 10%; left: 0px;"><img src="assets/img/shapes/shape-2.png" alt="img"></div>
    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-8">
                <div class="title-area text-lg-start text-center"><span class="sub-title after-lg-none">@lang('messages.service')</span>
                    <h2 class="sec-title text-white">@lang('messages.service_title')</h2>
                </div>
            </div>
            <div class="col-lg-auto">
                <div class="sec-btn"><a href="#" class="th-btn style-border2 style-radius">@lang('messages.service_btn')</a></div>
            </div>
        </div>
        <div class="row gy-30 gx-30 justify-content-center">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-shape"><svg width="81" height="80" viewBox="0 0 81 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M81 0H30C13.4315 0 0 13.4315 0 30V80L15.027 65.1585C16.9293 63.2797 18 60.7174 18 58.0437V39C18 27.9543 26.9543 19 38 19H57.6567C60.2873 19 62.812 17.9634 64.6837 16.1148L81 0Z" fill="currentColor"></path></svg></div>
                    <div class="box-content">
                        <div class="service-card-icon">
                            <img src="{{ url('assets/img/icon/trophy.svg') }}" alt="#">
                        </div>
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_one')</a></h3>
                        <p class="box-text123">Timetables, sermon series themes, and live stream access.</p>
                        {{-- <a href="#" class="link-btn style3">@lang('messages.read_more')<i class="fas fa-arrow-right ms-2"></i></a> --}}
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-shape"><svg width="81" height="80" viewBox="0 0 81 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M81 0H30C13.4315 0 0 13.4315 0 30V80L15.027 65.1585C16.9293 63.2797 18 60.7174 18 58.0437V39C18 27.9543 26.9543 19 38 19H57.6567C60.2873 19 62.812 17.9634 64.6837 16.1148L81 0Z" fill="currentColor"></path></svg></div>
                    <div class="box-content">
                        <div class="service-card-icon">
                            <img src="{{ url('assets/img/icon/trophy.svg') }}" alt="#">
                        </div>
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_two')</a></h3>
                        <p class="box-text123">Bible study materials, discipleship courses, and theological articles.</p>
                        {{-- <a href="#" class="link-btn style3">@lang('messages.read_more')<i class="fas fa-arrow-right ms-2"></i></a> --}}
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-shape"><svg width="81" height="80" viewBox="0 0 81 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M81 0H30C13.4315 0 0 13.4315 0 30V80L15.027 65.1585C16.9293 63.2797 18 60.7174 18 58.0437V39C18 27.9543 26.9543 19 38 19H57.6567C60.2873 19 62.812 17.9634 64.6837 16.1148L81 0Z" fill="currentColor"></path></svg></div>
                    <div class="box-content">
                        <div class="service-card-icon">
                            <img src="{{ url('assets/img/icon/trophy.svg') }}" alt="#">
                        </div>
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_three')</a></h3>
                        <p class="box-text123">Information on evangelism activities, missions, charitable events, and volunteer sign-ups.</p>
                        {{-- <a href="#" class="link-btn style3">@lang('messages.read_more')<i class="fas fa-arrow-right ms-2"></i></a> --}}
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-shape"><svg width="81" height="80" viewBox="0 0 81 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M81 0H30C13.4315 0 0 13.4315 0 30V80L15.027 65.1585C16.9293 63.2797 18 60.7174 18 58.0437V39C18 27.9543 26.9543 19 38 19H57.6567C60.2873 19 62.812 17.9634 64.6837 16.1148L81 0Z" fill="currentColor"></path></svg></div>
                    <div class="box-content">
                        <div class="service-card-icon">
                            <img src="{{ url('assets/img/icon/trophy.svg') }}" alt="#">
                        </div>
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_four')</a></h3>
                        <p class="box-text123">Online counseling request forms, spiritual guidance resources, and pastoral contact options.</p>
                        {{-- <a href="#" class="link-btn style3">@lang('messages.read_more')<i class="fas fa-arrow-right ms-2"></i></a> --}}
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-shape"><svg width="81" height="80" viewBox="0 0 81 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M81 0H30C13.4315 0 0 13.4315 0 30V80L15.027 65.1585C16.9293 63.2797 18 60.7174 18 58.0437V39C18 27.9543 26.9543 19 38 19H57.6567C60.2873 19 62.812 17.9634 64.6837 16.1148L81 0Z" fill="currentColor"></path></svg></div>
                    <div class="box-content">
                        <div class="service-card-icon">
                            <img src="{{ url('assets/img/icon/trophy.svg') }}" alt="#">
                        </div>
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_five')</a></h3>
                        <p class="box-text123">A digital storefront where books, devotionals, branded merchandise, and music can be purchased or downloaded.</p>
                        {{-- <a href="#" class="link-btn style3">Read More<i class="fas fa-arrow-right ms-2"></i></a> --}}
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-shape"><svg width="81" height="80" viewBox="0 0 81 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M81 0H30C13.4315 0 0 13.4315 0 30V80L15.027 65.1585C16.9293 63.2797 18 60.7174 18 58.0437V39C18 27.9543 26.9543 19 38 19H57.6567C60.2873 19 62.812 17.9634 64.6837 16.1148L81 0Z" fill="currentColor"></path></svg></div>
                    <div class="box-content">
                        <div class="service-card-icon">
                            <img src="{{ url('assets/img/icon/trophy.svg') }}" alt="#">
                        </div>
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_six')</a></h3>
                        <p class="box-text123">Registration and updates on programs such as conferences, healing services, revivals, and leadership training sessions.</p>
                        {{-- <a href="#" class="link-btn style3">Read More<i class="fas fa-arrow-right ms-2"></i></a> --}}
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-shape"><svg width="81" height="80" viewBox="0 0 81 80" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M81 0H30C13.4315 0 0 13.4315 0 30V80L15.027 65.1585C16.9293 63.2797 18 60.7174 18 58.0437V39C18 27.9543 26.9543 19 38 19H57.6567C60.2873 19 62.812 17.9634 64.6837 16.1148L81 0Z" fill="currentColor"></path></svg></div>
                    <div class="box-content">
                        <div class="service-card-icon">
                            <img src="{{ url('assets/img/icon/trophy.svg') }}" alt="#">
                        </div>
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_seven')</a></h3>
                        <p class="box-text123">Content tailored for younger audiences, including events, stories, and age-appropriate devotionals.</p>
                        {{-- <a href="#" class="link-btn style3">Read More<i class="fas fa-arrow-right ms-2"></i></a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- <section class="container row g-4">
    <div class="col-lg-4 product-card">
      <img src="assets/img/docs/book1.png" alt="Ballast">
      <div class="product-info">
        <h2>Ballast</h2>
        <p>Grade II for construction</p>
        <p class="price">Sh30,000.00</p>
      </div>
      <a class="buy-btn"
        href="https://wa.me/255653064129?text=Hello%2C%20I%20want%20to%20buy%3A%0A*Ballast*%0A*Price%3A*%20Sh30%2C000.00%0A*URL%3A*%20{{ urlencode(url('/')) }}" 
        target="_blank">
        Buy via WhatsApp
      </a>
    </div>
</section> --}}

<section id="resources" class="why-sec2 resources text-center background-image space" data-overlay="black" data-opacity="9" style="background-image: url(assets/img/project/holy_bible.jpg);">
    <div class="container z-index-common">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-8">
                <div class="title-area text-lg-start text-center"><span class="sub-title after-lg-none">@lang('messages.resource')</span>
                    <h2 class="sec-title text-white">@lang('messages.resource_explore')</h2>
                </div>
            </div>
            <div class="col-lg-auto">
                <div class="sec-btn"><a href="#" class="th-btn style-border2 style-radius">@lang('messages.resource_hub')</a></div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/docs/book1.png" alt="#">
                            </div>
                        </div>
                        <p class="box-title">Lorem ipsum dolor</p><hr>
                        <span>Price : 20,000.0 TZS</span>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="buy-btn">@lang('messages.buy_via_whatsapp')</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/docs/book2.png" alt="#">
                            </div>
                        </div>
                        <p class="box-title">Lorem ipsum dolor</p><hr>
                        <span>Price : 20,000.0 TZS</span>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="buy-btn">@lang('messages.buy_via_whatsapp')</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/docs/book3.png" alt="#">
                            </div>
                        </div>
                        <p class="box-title">Lorem ipsum dolor</p><hr>
                        <span>Price : 20,000.0 TZS</span>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="buy-btn">@lang('messages.buy_via_whatsapp')</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/docs/book4.png" alt="#">
                            </div>
                        </div>
                        <p class="box-title">Lorem ipsum dolor</p><hr>
                        <span>Price : 20,000.0 TZS</span>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="buy-btn">@lang('messages.buy_via_whatsapp')</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/docs/book5.png" alt="#">
                            </div>
                        </div>
                        <p class="box-title">Lorem ipsum dolor</p><hr>
                        <span>Price : 20,000.0 TZS</span>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="buy-btn">@lang('messages.buy_via_whatsapp')</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/docs/book6.png" alt="#">
                            </div>
                        </div>
                        <p class="box-title">Lorem ipsum dolor</p><hr>
                        <span>Price : 20,000.0 TZS</span>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="buy-btn">@lang('messages.buy_via_whatsapp')</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/docs/book5.png" alt="#">
                            </div>
                        </div>
                        <p class="box-title">Lorem ipsum dolor</p><hr>
                        <span>Price : 20,000.0 TZS</span>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="buy-btn">@lang('messages.buy_via_whatsapp')</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/docs/book3.png" alt="#">
                            </div>
                        </div>
                        <p class="box-title">Lorem ipsum dolor</p><hr>
                        <span>Price : 20,000.0 TZS</span>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="buy-btn">@lang('messages.buy_via_whatsapp')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container-xxl py-5" id="team">
    <div class="container py-3">
        <div class="row g-5 align-items-end">
            <div class="col-lg-12 col-sm-12 text-center">
                <p style="color: #f1671e;" class="text-uppercase"><span class="text-primary me-2">#</span>Team</p>
                <h1 class="display-5123 h2 mb-5">Key Executives and Founders</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-12 li-item">
                <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                    <div class="mainflip">
                        <div class="frontside">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div align="center">
                                        <img class="img-fluid" src="{{ asset('assets/frontend/img/img/avatar.png') }}" alt="Profile">
                                    </div>
                                    <h4 class="h4 mt-2 text-color">Martin Mchembe</h4>
                                    <em>Founder & CEO</em>
                                    <p class="card-text fs16 text-dark lh22">
                                        Bringing a wealth of experience in the agriculture and farming sectors. With a passion for innovation and sustainability.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="backside">
                            <div class="card">
                            <div class="card-body text-center mt-4">
                                <h4><a href="#" class="h4 mt-2 link-color" title="Martin Mchembe">Martin Mchembe</a></h4>
                                <p class="card-text fs16 text-dark lh22">
                                    Mchembe focuses on enhancing agricultural practices that benefit both the environment and the farmers. His leadership aims to drive growth, improve productivity, and create lasting positive change within the industry.
                                </p>
                                <ul class="list-inline pastor-social">
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Facebook" target="_blank" href="#">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                                                        
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Instagram" target="_blank" href="#">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                                                        
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Linkedin" target="_blank" href="#">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>	

                                </ul>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 li-item">
                <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                    <div class="mainflip">
                        <div class="frontside">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div align="center">
                                        <img class="img-fluid" src="{{ asset('assets/frontend/img/img/avatar.png') }}" alt="Profile">
                                    </div>
                                    <h4 class="h4 mt-2 text-color">Masoud Sultan</h4>
                                    <em>Founder & CEO</em>
                                    <p class="card-text fs16 text-dark lh22">
                                        The visionary founder and CEO of Darkland Company Limited, Salehe, has over 20 years of experience in agriculture and farming.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="backside">
                            <div class="card">
                            <div class="card-body text-center mt-4">
                                <h4><a href="#" class="h4 mt-2 link-color" title="Masoud Sultan">Masoud Sultan</a></h4>
                                <p class="card-text fs16 text-dark lh22">
                                    He is dedicated to creating sustainable and profitable farming systems that improve the livelihoods of farmers and contribute to the agricultural sector's overall growth.
                                </p>
                                <ul class="list-inline pastor-social">
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Facebook" target="_blank" href="#">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                                                        
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Instagram" target="_blank" href="#">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                                                        
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Linkedin" target="_blank" href="#">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>	

                                </ul>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 li-item">
                <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                    <div class="mainflip">
                        <div class="frontside">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div align="center">
                                        <img class="img-fluid" src="{{ asset('assets/frontend/img/img/avatar.png') }}" alt="Profile">
                                    </div>
                                    <h4 class="h4 mt-2 text-color">Mhoja Chalula</h4>
                                    <em>Chief Operations Officer</em>
                                    <p class="card-text fs16 text-dark lh22">
                                        Is responsible for overseeing the day-to-day operations of the company, ensuring that all services are delivered to the highest standards. 
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="backside">
                            <div class="card">
                            <div class="card-body text-center mt-4">
                                <h4><a href="#" class="h4 mt-2 link-color" title="Mhoja Chalula">Mhoja Chalula</a></h4>
                                <p class="card-text fs16 text-dark lh22">
                                    With extensive experience in farm management and agricultural supply chains, Chalula plays a crucial role in driving operational excellence and efficiency.
                                </p>
                                <ul class="list-inline pastor-social">
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Facebook" target="_blank" href="#">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                                                        
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Instagram" target="_blank" href="#">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                                                        
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Linkedin" target="_blank" href="#">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>	

                                </ul>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 li-item">
                <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
                    <div class="mainflip">
                        <div class="frontside">
                            <div class="card">
                                <div class="card-body text-center">
                                    <div align="center">
                                        <img class="img-fluid" src="{{ asset('assets/frontend/img/img/avatar.png') }}" alt="Profile">
                                    </div>
                                    <h4 class="h4 mt-2 text-color">Beatrice Moris JOAN</h4>
                                    <em>Chief Financial Officer</em>
                                    <p class="card-text fs16 text-dark lh22">
                                        Manages the financial health of Darkland Company Limited, ensuring strategic investments and sustainable growth. 
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="backside">
                            <div class="card">
                            <div class="card-body text-center mt-4">
                                <h4><a href="#" class="h4 mt-2 link-color" title="Beatrice Moris JOAN">Beatrice Moris JOAN</a></h4>
                                <p class="card-text fs16 text-dark lh22">
                                    She has a solid background in corporate finance and risk management and plays a key role in guiding the company's long-term financial strategy.
                                </p>
                                <ul class="list-inline pastor-social">
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Facebook" target="_blank" href="#">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                    </li>
                                                                        
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Instagram" target="_blank" href="#">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    </li>
                                                                        
                                    <li class="list-inline-item">
                                        <a class="social-icon text-xs-center" title="Linkedin" target="_blank" href="#">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    </li>	

                                </ul>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>	   
    </div>
</div>


<div class="container">
    <div class="row">
       
                           <div class="col-lg-3 col-md-4 col-sm-6 li-item" style="">
           <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
               <div class="mainflip">
                   <div class="frontside">
                       <div class="card">
                           <div class="card-body text-center">
                               <div align="center">
                                                                           <img class=" img-fluid" src="public/storage/pastors/1571303999.jpg" alt="1571303999.jpg">
                                                                           </div>
                               <h4 class="h4 mt-2 text-color">Oliver</h4>
                               <p class="card-text fs16 text-dark lh22">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam</p>
                               </div>
                       </div>
                   </div>
                   <div class="backside">
                       <div class="card">
                           <div class="card-body text-center mt-4">
                               <h4><a href="pastor/8/Oliver.html" class="h4 mt-2 link-color" title="Oliver">Oliver</a></h4>
                               <p class="card-text fs16 text-dark lh22">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam</p>
                               <ul class="list-inline pastor-social">
                                                                               <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://facebook.com/">
                                           <i class="fa fa-facebook"></i>
                                       </a>
                                   </li>
                                                                                
                                   <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://twitter.com/">
                                           <i class="fa fa-twitter"></i>
                                       </a>
                                   </li>
                                                                               
                                   <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://google.com/">
                                           <i class="fa fa-google-plus"></i>
                                       </a>
                                   </li>
                                
                                   
                               </ul>
                           </div>
                           <div align="center" class="pb-2 mb-3"><a href="pastor/8/Oliver.html" class="button rounded" title="Oliver"> View More</a></div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
                           <div class="col-lg-3 col-md-4 col-sm-6 li-item" style="">
           <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
               <div class="mainflip">
                   <div class="frontside">
                       <div class="card">
                           <div class="card-body text-center">
                               <div align="center">
                                                                           <img class=" img-fluid" src="public/storage/pastors/1571303861.jpg" alt="1571303861.jpg">
                                                                           </div>
                               <h4 class="h4 mt-2 text-color">Elijah</h4>
                               <p class="card-text fs16 text-dark lh22">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam</p>
                               </div>
                       </div>
                   </div>
                   <div class="backside">
                       <div class="card">
                           <div class="card-body text-center mt-4">
                               <h4><a href="pastor/7/Elijah.html" class="h4 mt-2 link-color" title="Elijah">Elijah</a></h4>
                               <p class="card-text fs16 text-dark lh22">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam</p>
                               <ul class="list-inline pastor-social">
                                                                               <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://facebook.com/">
                                           <i class="fa fa-facebook"></i>
                                       </a>
                                   </li>
                                                                                                                           
                                   <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://google.com/">
                                           <i class="fa fa-google-plus"></i>
                                       </a>
                                   </li>
                                
                                   
                               </ul>
                           </div>
                           <div align="center" class="pb-2 mb-3"><a href="pastor/7/Elijah.html" class="button rounded" title="Elijah"> View More</a></div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
                           <div class="col-lg-3 col-md-4 col-sm-6 li-item" style="">
           <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
               <div class="mainflip">
                   <div class="frontside">
                       <div class="card">
                           <div class="card-body text-center">
                               <div align="center">
                                                                           <img class=" img-fluid" src="public/storage/pastors/1571303757.jpg" alt="1571303757.jpeg">
                                                                           </div>
                               <h4 class="h4 mt-2 text-color">Lucas</h4>
                               <p class="card-text fs16 text-dark lh22">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam</p>
                               </div>
                       </div>
                   </div>
                   <div class="backside">
                       <div class="card">
                           <div class="card-body text-center mt-4">
                               <h4><a href="pastor/6/Lucas.html" class="h4 mt-2 link-color" title="Lucas">Lucas</a></h4>
                               <p class="card-text fs16 text-dark lh22">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam</p>
                               <ul class="list-inline pastor-social">
                                                                               <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://facebook.com/">
                                           <i class="fa fa-facebook"></i>
                                       </a>
                                   </li>
                                                                                
                                   <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://twitter.com/">
                                           <i class="fa fa-twitter"></i>
                                       </a>
                                   </li>
                                                                            
                                   
                               </ul>
                           </div>
                           <div align="center" class="pb-2 mb-3"><a href="pastor/6/Lucas.html" class="button rounded" title="Lucas"> View More</a></div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
                           <div class="col-lg-3 col-md-4 col-sm-6 li-item" style="">
           <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
               <div class="mainflip">
                   <div class="frontside">
                       <div class="card">
                           <div class="card-body text-center">
                               <div align="center">
                                                                           <img class=" img-fluid" src="public/storage/pastors/1571303485.jpg" alt="1571303485.jpg">
                                                                           </div>
                               <h4 class="h4 mt-2 text-color">Benjamin</h4>
                               <p class="card-text fs16 text-dark lh22">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam</p>
                               </div>
                       </div>
                   </div>
                   <div class="backside">
                       <div class="card">
                           <div class="card-body text-center mt-4">
                               <h4><a href="pastor/5/Benjamin.html" class="h4 mt-2 link-color" title="Benjamin">Benjamin</a></h4>
                               <p class="card-text fs16 text-dark lh22">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam</p>
                               <ul class="list-inline pastor-social">
                                                                               <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://facebook.com/">
                                           <i class="fa fa-facebook"></i>
                                       </a>
                                   </li>
                                                                                
                                   <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://twitter.com/">
                                           <i class="fa fa-twitter"></i>
                                       </a>
                                   </li>
                                                                               
                                   <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://google.com/">
                                           <i class="fa fa-google-plus"></i>
                                       </a>
                                   </li>
                                
                                   
                               </ul>
                           </div>
                           <div align="center" class="pb-2 mb-3"><a href="pastor/5/Benjamin.html" class="button rounded" title="Benjamin"> View More</a></div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
                           <div class="col-lg-3 col-md-4 col-sm-6 li-item" style="">
           <div class="image-flip" ontouchstart="this.classList.toggle('hover');">
               <div class="mainflip">
                   <div class="frontside">
                       <div class="card">
                           <div class="card-body text-center">
                               <div align="center">
                                    <img class=" img-fluid" src="public/storage/pastors/1571294847.jpg" alt="1571294847.jpg">
                                </div>
                               <h4 class="h4 mt-2 text-color">William</h4>
                               <p class="card-text fs16 text-dark lh22">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
                            </div>
                       </div>
                   </div>
                   <div class="backside">
                       <div class="card">
                           <div class="card-body text-center mt-4">
                               <h4><a href="pastor/3/William.html" class="h4 mt-2 link-color" title="William">William</a></h4>
                               <p class="card-text fs16 text-dark lh22">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore.</p>
                               <ul class="list-inline pastor-social">
                                    <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://facebook.com/">
                                           <i class="fa fa-facebook"></i>
                                       </a>
                                   </li>                                        
                                   <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://twitter.com/">
                                           <i class="fa fa-twitter"></i>
                                       </a>
                                   </li>                                    
                                   
                                   <li class="list-inline-item">
                                       <a class="social-icon text-xs-center" target="_blank" href="https://youtube.com/">
                                           <i class="fa fa-youtube"></i>
                                       </a>
                                   </li>
                                   
                               </ul>
                           </div>
                           <div align="center" class="pb-2 mb-3"><a href="pastor/3/William.html" class="button rounded" title="William"> View More</a></div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
               
   </div>
   <div class="row pt-5">
 <div class="col-xs-12 col-sm-12 col-md-12 text-center pt-5">
   <div class="turn-page" id="pastor-pager" style="float: right; text-align: center;" data-pagecount="1"><div class="turn-num">5 Entries, 25 Entries Per Page</div><ul class="turn-ul"><li class="tz first">&lt;&lt;</li><li class="tz prev">&lt;</li><li class="on">1</li><li class="tz next">&gt;</li><li class="tz end">&gt;&gt;</li></ul></div>
  </div>
 </div> 
<div class="clear-fix"></div>
   
   
</div>

{{-- <div id="gallery" class="overflow-hidden123 space">
    <div class="container">
        <div class="title-area text-center"><span class="sub-title">@lang('messages.gallery')</span>
            <h2 class="sec-title text-white">@lang('messages.gallery_portfolio')</h2>
        </div>
    </div>
    <div class="container-fluid p-0">
        <div class="slider-area">
            <div class="swiper th-slider gallery-slider1 swiper-initialized swiper-horizontal swiper-backface-hidden" id="gallerySlider1" data-slider-options="{&quot;breakpoints&quot;:{&quot;0&quot;:{&quot;slidesPerView&quot;:1},&quot;576&quot;:{&quot;slidesPerView&quot;:&quot;1&quot;},&quot;768&quot;:{&quot;slidesPerView&quot;:&quot;1&quot;},&quot;992&quot;:{&quot;slidesPerView&quot;:&quot;2&quot;},&quot;1200&quot;:{&quot;slidesPerView&quot;:&quot;3&quot;},&quot;1400&quot;:{&quot;slidesPerView&quot;:&quot;3&quot;}},&quot;centeredSlides&quot;: &quot;true&quot;}">
                <div class="swiper-wrapper" id="swiper-wrapper-bd019a3c746baa100" aria-live="off" style="transition-duration: 0ms; transform: translate3d(-2322px, 0px, 0px); transition-delay: 0ms;">
                    <div class="swiper-slide" style="width: 400px; margin-right: 24px;" role="group" aria-label="1 / 8" data-swiper-slide-index="0">
                        <div class="gallery-card">
                            <div class="box-img">
                                <img src="assets/img/project/project_1.png" alt="gallery image">
                            </div>
                            <div class="box-content">
                                <div class="media-body">
                                    <p class="box-subtitle">Step into style with NsubiliMinistry</p>
                                    <h3 class="box-title text-uppercase"><a href="#"> – where comfort meets design.</a></h3>
                                </div>
                                <div class="box-number">01</div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide" style="width: 400px; margin-right: 24px;" role="group" aria-label="2 / 8" data-swiper-slide-index="1">
                        <div class="gallery-card">
                            <div class="box-img"><img src="assets/img/project/project_2.png" alt="gallery image"></div>
                            <div class="box-content">
                                <div class="media-body">
                                    <p class="box-subtitle">From the gym to the streets </p>
                                    <h3 class="box-title text-uppercase"><a href="#">NsubiliMinistry has you covered.</a></h3>
                                </div>
                                <div class="box-number">02</div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide swiper-slide-prev" style="width: 400px; margin-right: 24px;" role="group" aria-label="3 / 8" data-swiper-slide-index="2">
                        <div class="gallery-card">
                            <div class="box-img"><img src="assets/img/project/project_3.jpg" alt="gallery image"></div>
                            <div class="box-content">
                                <div class="media-body">
                                    <p class="box-subtitle">Redefine your active lifestyle </p>
                                    <h3 class="box-title text-uppercase"><a href="#">with our premium sportswear</a></h3>
                                </div>
                                <div class="box-number">03</div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide swiper-slide-active" style="width: 400px; margin-right: 24px;" role="group" aria-label="4 / 8" data-swiper-slide-index="3">
                        <div class="gallery-card">
                            <div class="box-img"><img src="assets/img/project/project_4.png" alt="gallery image"></div>
                            <div class="box-content">
                                <div class="media-body">
                                    <p class="box-subtitle">@lang('messages.about_title')</p>
                                    <h3 class="box-title"><a href="#">Wear it, live it, own it.</a></h3>
                                </div>
                                <div class="box-number">04</div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide swiper-slide-next" style="width: 400px; margin-right: 24px;" role="group" aria-label="5 / 8" data-swiper-slide-index="4">
                        <div class="gallery-card">
                            <div class="box-img"><img src="assets/img/project/project_1.png" alt="gallery image"></div>
                            <div class="box-content">
                                <div class="media-body">
                                    <p class="box-subtitle">Stay active. </p>
                                    <h3 class="box-title"><a href="#">Stay stylish. Stay @lang('messages.about_title').</a></h3>
                                </div>
                                <div class="box-number">01</div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide" style="width: 400px; margin-right: 24px;" role="group" aria-label="6 / 8" data-swiper-slide-index="5">
                        <div class="gallery-card">
                            <div class="box-img"><img src="assets/img/project/project_2.png" alt="gallery image"></div>
                            <div class="box-content">
                                <div class="media-body">
                                    <p class="box-subtitle">Gear up in @lang('messages.about_title') </p>
                                    <h3 class="box-title"><a href="#">for every challenge life throws your way.</a></h3>
                                </div>
                                <div class="box-number">02</div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide" role="group" aria-label="8 / 8" style="width: 400px; margin-right: 24px;" data-swiper-slide-index="7">
                        <div class="gallery-card">
                            <div class="box-img"><img src="assets/img/project/project_4.png" alt="gallery image"></div>
                            <div class="box-content">
                                <div class="media-body">
                                    <p class="box-subtitle">Unleash your inner athlete "</p>
                                    <h3 class="box-title"><a href="#">with NsubiliMinistry's collection of sportswear.</a></h3>
                                </div>
                                <div class="box-number">04</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="slider-pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal">
                    <span class="swiper-pagination-bullet" aria-label="Go to Slide 1" tabindex="0"></span>
                    <span class="swiper-pagination-bullet" aria-label="Go to Slide 2" tabindex="0"></span>
                    <span class="swiper-pagination-bullet" aria-label="Go to Slide 3" tabindex="0"></span>
                    <span class="swiper-pagination-bullet swiper-pagination-bullet-active" aria-label="Go to Slide 4" tabindex="0" aria-current="true"></span>
                    <span class="swiper-pagination-bullet" aria-label="Go to Slide 5" tabindex="0"></span>
                    <span class="swiper-pagination-bullet" aria-label="Go to Slide 6" tabindex="0"></span>
                    <span class="swiper-pagination-bullet" aria-label="Go to Slide 7" tabindex="0"></span>
                    <span class="swiper-pagination-bullet" aria-label="Go to Slide 8"tabindex="0"></span>
                </div>
                <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span>
            </div>
        </div>
    </div>
</div> --}}

<section id="updates" class="overflow-hidden123 space">
    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-8">
                <div class="title-area text-lg-start text-center"><span class="sub-title after-lg-none">@lang('messages.updates')</span>
                    <h2 class="sec-title text-white">@lang('messages.updates_title')</h2>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="sec-btn"><a href="#" class="th-btn style-border2 style-radius">@lang('messages.updates_btn')</a></div>
            </div>
        </div>
    </div>
    <div class="container-fluid px-4">
        <div class="row align-items-center">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content pt-2">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/project/project_1.png" alt="gallery image">
                            </div>
                        </div>
                        <h3 class="box-title">
                            <a href="#">Lorem ipsum dolor, sit amet consectetur adipisicing elit.</a>
                        </h3>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="link-btn style3 read-more">@lang('messages.read_more')
                                <div class="tooltip">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Modi maxime labore officiis, vel minus ipsa totam incidunt esse, illo consequatur assumenda! Tempora ad, libero voluptate temporibus doloremque quidem distinctio a? Lorem ipsum dolor, sit amet consectetur adipisicing elit. Modi maxime labore officiis, vel minus ipsa totam incidunt esse, illo consequatur assumenda! Tempora ad, libero voluptate temporibus doloremque quidem distinctio a?
                                </div>
                            </a>
                            <a href="#" class="link-btn style3 read-more">01/01/2020</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content pt-2">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/project/project_2.png" alt="gallery image">
                            </div>
                        </div>
                        <h3 class="box-title">
                            <a href="#">Lorem ipsum dolor, sit amet consectetur adipisicing elit.</a>
                        </h3>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="link-btn style3 read-more">@lang('messages.read_more')
                                <div class="tooltip">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Modi maxime labore officiis, vel minus ipsa totam incidunt esse, illo consequatur assumenda! Tempora ad, libero voluptate temporibus doloremque quidem distinctio a? Lorem ipsum dolor, sit amet consectetur adipisicing elit. Modi maxime labore officiis, vel minus ipsa totam incidunt esse, illo consequatur assumenda! Tempora ad, libero voluptate temporibus doloremque quidem distinctio a?
                                </div>
                            </a>
                            <a href="#" class="link-btn style3 read-more">01/01/2020</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content pt-2">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/project/project_4.png" alt="gallery image">
                            </div>
                        </div>
                        <h3 class="box-title">
                            <a href="#">Lorem ipsum dolor, sit amet consectetur adipisicing elit.</a>
                        </h3>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="link-btn style3 read-more">@lang('messages.read_more')
                                <div class="tooltip">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Modi maxime labore officiis, vel minus ipsa totam incidunt esse, illo consequatur assumenda! Tempora ad, libero voluptate temporibus doloremque quidem distinctio a? Lorem ipsum dolor, sit amet consectetur adipisicing elit. Modi maxime labore officiis, vel minus ipsa totam incidunt esse, illo consequatur assumenda! Tempora ad, libero voluptate temporibus doloremque quidem distinctio a?
                                </div>
                            </a>
                            <a href="#" class="link-btn style3 read-more">01/01/2020</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12">
                <div class="service-card2">
                    <div class="box-content pt-2">
                        <div class="img-box2">
                            <div class="img1">
                                <img src="assets/img/project/project_4.png" alt="gallery image">
                            </div>
                        </div>
                        <h3 class="box-title">
                            <a href="#">Lorem ipsum dolor, sit amet consectetur adipisicing elit.</a>
                        </h3>
                        <div class="justify-content-between d-flex mt-3">
                            <a class="link-btn style3 read-more">@lang('messages.read_more')
                                <div class="tooltip">
                                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Modi maxime labore officiis, vel minus ipsa totam incidunt esse, illo consequatur assumenda! Tempora ad, libero voluptate temporibus doloremque quidem distinctio a? Lorem ipsum dolor, sit amet consectetur adipisicing elit. Modi maxime labore officiis, vel minus ipsa totam incidunt esse, illo consequatur assumenda! Tempora ad, libero voluptate temporibus doloremque quidem distinctio a?
                                </div>
                            </a>
                            <a href="#" class="text-white">01/01/2020</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="justify-content-center text-center mt-5" style="cursor:pointer;">
        <a class="link-btn style3 fs-5">@lang('messages.view_all')<i class="fas fa-list ms-3 fw-5"></i>
        </a>
    </div>
</section>

<section id="contacts" class="cta-area-1 text-xl-start text-center background-image" data-overlay="black" data-opacity="9" style="background-image: url('assets/img/project/meetings-bg.jpg');">
    <div class="container z-index-common">
        <div class="row">
            <div class="col-lg-8 col-sm-12">
                <div class="cta-wrap1 space">
                    <div class="title-area mb-0">
                        <h2 class="sec-title text-white">@lang('messages.contact_tag1')<span class="text-theme">@lang('messages.contact_tag2')</span>@lang('messages.contact_tag3')</h2>
                        <p class="sec-text text-light mt-30 mb-10 fw-medium">@lang('messages.contact_tag4')</p>
                        <a href="#contacts" class="th-btn style-radius">@lang('messages.contact')</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-sm-12">
                <div class="slideshow-container animated">
                    <div class="slide">
                        <img src="assets/img/docs/book1.png" class="d-block w-100" alt="">
                    </div>
                    <div class="slide">
                        <img src="assets/img/docs/book5.png" class="d-block w-100" alt="">
                    </div>
                    <div class="slide">
                        <img src="assets/img/docs/book6.png" class="d-block w-100" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="footer-top-wrap z-index-common position-relative">
    <div class="container">
        <div class="footer-contact-wrap bg-black">
            <div class="row">
                <div class="col-lg-6">
                    <div class="info-box">
                        <div class="info-box_icon"><i class="fas fa-phone"></i></div>
                        <div class="details">
                            <p class="info-box_title">@lang('messages.phone_title')</p>
                            <h4 class="info-box_link"><a href="tel:@lang('messages.phone_number')">@lang('messages.phone_number')</a></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="info-box style-right mt-lg-0 mt-4">
                        <div class="info-box_icon"><i class="fas fa-envelope"></i></div>
                        <div class="details">
                            <p class="info-box_title">@lang('messages.email_title')</p>
                            <h4 class="info-box_link"><a href="mailto:@lang('messages.email_mail')">@lang('messages.email_mail')</a></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer-wrapper footer-layout2 background-image" style="background-image: url('assets/img/slideshow/prayer.jpg.');">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <div class="th-widget-about">
                            <div class="about-logo">
                                <a href="{{ url('/') }}">
                                    <img src="{{ url('assets/img/icon/logo.png') }}" style123="width:150px;background:#fff;border-top-left-radius:50%;border-top-right-radius:50%;" alt="@lang('messages.site_title')">
                                </a>
                            </div>
                            <p class="footer-text">@lang('messages.footer_about')</p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-auto">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">@lang('messages.quick_link')</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <li><a href="#home">@lang('messages.home')</a></li>
                                <li><a href="#about">@lang('messages.about')</a></li>
                                <li><a href="#services">@lang('messages.service')</a></li>
                                <li><a href="#resources">@lang('messages.resource')</a></li>
                                <li><a href="#events">@lang('messages.event')</a></li>
                                <li><a href="#contacts">@lang('messages.contact')</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-auto">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">@lang('messages.service')</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <li><a href="#service">@lang('messages.service_one')</a></li>
                                <li><a href="#service">@lang('messages.service_two')</a></li>
                                <li><a href="#service">@lang('messages.service_three')</a></li>
                                <li><a href="#service">@lang('messages.service_four')</a></li>
                                <li><a href="#service">@lang('messages.service_five')</a></li>
                                <li><a href="#service">@lang('messages.service_six')</a></li>
                                <li><a href="#service">@lang('messages.service_seven')</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">@lang('messages.footer_location1')</h3>
                        <div class="recent-post-wrap">
                            <div class="recent-post">
                                <div class="media-img">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 256 256">
                                        <path fill="#f00" d="M128 16a88.1 88.1 0 0 0-88 88c0 75.3 80 132.17 83.41 134.55a8 8 0 0 0 9.18 0C136 236.17 216 179.3 216 104a88.1 88.1 0 0 0-88-88m0 56a32 32 0 1 1-32 32a32 32 0 0 1 32-32" stroke-width="6.5" stroke="#f00" />
                                    </svg>
                                </div>
                                <div class="media-body">
                                    <h4 class="post-title"><a class="text-inherit">@lang('messages.footer_location2')</a></h4>
                                    <div class="recent-post-meta">@lang('messages.footer_location3')</div>
                                    <div class="recent-post-meta">@lang('messages.footer_location4')</div>
                                </div>
                            </div>
                            <p class="text-uppercase text-white mt-4">@lang('messages.footer_location5')&nbsp;&nbsp;:  &nbsp;&nbsp;&nbsp;(<span class="mx-1" id="visit_no"></span>)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright-wrap bg-black2">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-6">
                    <div class="text-start">
                        <p class="copyright-text">Copyright &copy; {{ date('Y') }}. @lang('messages.copy_right')</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-end">
                        <p class="copyright-text">
                            @lang('messages.designed_by') 
                            <a class="border-bottom" href="https://elishatrust.github.io/mycv/" target="_blank">ELIDEV</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<div class="scroll-top show"><svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102"><path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 241.687;"></path></svg></div>
<script src="{{ url('assets/js/jquery-3.7.1.min.js') }}"></script>
{{-- <script src="{{ url('assets/js/app.min.js') }}"></script> --}}
<script src="{{ url('assets/js/main.js') }}"></script>
<script type="text/javascript">

    $(document).ready(function() {
        log_visitor();
        count_visitor();
    });

    /*====== Countdown Timer ======*/
    function log_visitor(){            
        $.ajax({
            url: "{{ route('log-visit') }}",
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                console.log('Visit logged successfully.');
            },
            error: function(response) {
                console.log('Error logging visit.');
            }
        });
    }
    
    /*====== Visitor Count ======*/
    function count_visitor() {
        jQuery.ajax({
            type: "GET",
            url: "{{ route('visitor-count') }}",
            success: function(data) {
                var visit = data.data;
                $("#visit_no").html(visit);
            }
        });
    }

    /*====== Whatsapp ======*/
    var url = 'https://wati-integration-service.clare.ai/ShopifyWidget/shopifyWidget.js?21528';
    var s = document.createElement('script');
    s.type = 'text/javascript';
    s.async = true;
    s.src = url;
    var options = {
        "enabled":true,
        "chatButtonSetting":{
            "backgroundColor":"#4dc247",
            "ctaText":"Live chat",
            "borderRadius":"25",
            "marginRight":"0",
            "marginBottom":"50",
            "marginLeft":"20",
            "position":"left",
        },
        "brandSetting":{
            "brandName":"@lang('messages.about_title')",
            "brandSubTitle":"Typically replies within a day",
            "brandImg":"{{ asset('assets/img/icon/favicon.jpg') }}",
            "welcomeText":"Hi there!\nWelcome to @lang('messages.about_title').\nHow can I help you?",
            "messageText":"Hello @lang('messages.about_title'),%0A I have a question about services",
            "backgroundColor":"#0a5f54",
            "ctaText":"Start Chat",
            "borderRadius":"25",
            "autoShow":false,
            "phoneNumber":"@lang('messages.phone_number')"
        }
    };
    s.onload = function() {
        CreateWhatsappChatWidget(options);
    };
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
</script>
</body>
</html>