<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') . ' | ' . str_replace('_', '-', app()->getLocale()) }}</title>
    <meta name="description" content="{{ config('app.name') }} is a faith-based organization dedicated to spiritual growth, community development, and Christ-centered outreach. Founded on the principles of love, service, and biblical truth, the ministry has grown into a vibrant community of believers committed to making a difference in people’s lives.">
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">
    <link href="{{ url('assets/img/icon/favicon.jpg') }}" rel="icon">
    <link href="{{ url('assets/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link href="{{ url('assets/css/app.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/fontawesome.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/style2.css') }}" rel="stylesheet">


</head>

<body class="bg-black2">

<div class="th-menu-wrapper">
    <div class="th-menu-area text-center"><button class="th-menu-toggle"><i class="fal fa-times"></i></button>
        <div class="mobile-logo">
            <a href="{{ url('/') }}">
                <img src="{{ url('assets/img/icon/logo-new.png') }}" style="width:250px" alt="@lang('messages.site_title')">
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
                <li><a href="#prayer_requests" style="color:#0092B2; font-weight:bold;">@lang('messages.prayer_request')</a></li>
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
                                <img src="{{ url('assets/img/icon/logo-new.png') }}" style="width:250px;" alt="@lang('messages.site_title')">                                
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
                                <a href="{{ url('locale/en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a> | 
                                <a href="{{ url('locale/sw') }}" class="{{ app()->getLocale() == 'sw' ? 'active' : '' }}">SW</a>
                            </div>
                            <button type="button" class="icon-btn th-menu-toggle"><i class="far fa-bars"></i></button>
                        </div>
                    </div>
                    <div class="col-auto d-none d-xl-block">
                        <div class="header-button">
                            <a href="#prayer_requests" class="th-btn style-radius">@lang('messages.prayer_request')</a>
                            {{-- <button type="button" class="icon-btn sideMenuInfo"><i class="fa-solid fa-bars"></i></button> --}}
                            <div class="switch-lang sideMenuInfo">
                                <a href="{{ url('locale/en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a> | 
                                <a href="{{ url('locale/sw') }}" class="{{ app()->getLocale() == 'sw' ? 'active' : '' }}">SW</a>
                            </div>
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
            <p class="hero-text text-white" style="line-height:1.30;">@lang('messages.about_commitment_one')</p>    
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
                  <div class="img1" style="height: 100%"><img src="{{ url('assets/img/user/ceo-2.jpg') }}" style="height:100%;" alt="@lang('messages.about')"></div>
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
                          <h3 class="info-box_title" style="color:#0092B2;font-size:18px;">@lang('messages.vision')</h3><br>
                          <p>@lang('messages.vision_message')</p>
                      </div>
                  </div>
              </div>
              <div class="col-lg-4 col-sm-12">
                  <div class="info-box">
                      <div class="details">
                          <h3 class="info-box_title" style="color:#0092B2;font-size:18px;">@lang('messages.mission')</h3><br>
                          <p>@lang('messages.mission_message')</p>
                      </div>
                  </div>
              </div>
              <div class="col-lg-4 col-sm-12">
                  <div class="info-box">
                      <div class="details">
                          <h3 class="info-box_title" style="color:#0092B2;font-size:18px;">@lang('messages.value')</h3><br>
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
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_1a')</a></h3>
                        <p class="box-text123">@lang('messages.service_1b')</p>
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
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_2a')</a></h3>
                        <p class="box-text123">@lang('messages.service_2b')</p>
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
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_3a')</a></h3>
                        <p class="box-text123">@lang('messages.service_3b')</p>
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
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_4a')</a></h3>
                        <p class="box-text123">@lang('messages.service_4b')</p>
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
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_5a')</a></h3>
                        <p class="box-text123">@lang('messages.service_5b')</p>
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
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_6a')</a></h3>
                        <p class="box-text123">@lang('messages.service_6b')</p>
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
                        <h3 class="box-title text-uppercase"><a href="#">@lang('messages.service_7a')</a></h3>
                        <p class="box-text123">@lang('messages.service_7b')</p>
                        {{-- <a href="#" class="link-btn style3">Read More<i class="fas fa-arrow-right ms-2"></i></a> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{--  WHATSAPP
<section class="container row g-4">
    <div class="col-lg-4 product-card">
      <img src="assets/img/docs/book1.png" alt="Ballast">
      <div class="product-info">
        <h2>Ballast</h2>
        <p>Grade II for construction</p>
        <p class="price">Sh30,000.00</p>
      </div>
      <a class="buy-btn"
        href="https://wa.me/255653064129?text=Hello%2C%20I%20want%20to%20buy%3A%0A*Ballast*%0A*Price%3A*%20Sh30%2C000.00%0A*URL%3A*%20{{ urlencode(url('/')) }}" 
        onclick=" return confirmAction()"
        target="_blank">
        Buy via WhatsApp
      </a>
    </div>
</section>
--}}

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
            {{-- <div class="col-lg-3 col-md-6 col-sm-12">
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
                            <a class="buy-btn"
                                href="https://wa.me/255653064129?text=Hello%2C%20I%20want%20to%20buy%3A%0A*Ballast*%0A*Price%3A*%20Sh30%2C000.00%0A*URL%3A*%20{{ urlencode(url('/')) }}" 
                                onclick=" return confirmAction()"
                                target="_blank">
                                @lang('messages.buy_via_whatsapp')
                            </a>
                        </div>
                    </div>
                </div>
            </div> --}}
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

{{-- <div class="container-xxl py-5" id="team">
    <div class="container py-3">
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
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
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

<section id="contacts" class="cta-area-1 text-xl-start text-center background-image" data-overlay="black" data-opacity="8" style="background-image: url('assets/img/project/meetings-bg.jpg');">
    <div class="container z-index-common">
        <div class="row justify-content-center">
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

<section class="footer-top-wrap z-index-common position-relative">
    <div class="container">
        <div class="footer-contact-wrap">
            <div class="row">
                <div class="col-lg-6 col-sm-12">
                    <div class="info-box">
                        <div class="info-box_icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="details">
                            <p class="info-box_title">@lang('messages.phone_title')</p>
                            <h4 class="info-box_link"><a href="tel:@lang('messages.phone_number')">@lang('messages.phone_number')</a></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-sm-12">
                    <div class="info-box style-right mt-lg-0 mt-4">
                        <div class="info-box_icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="details">
                            <p class="info-box_title">@lang('messages.email_title')</p>
                            <h4 class="info-box_link"><a href="mailto:@lang('messages.email_mail')">@lang('messages.email_mail')</a></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="prayer_requests" class="m-0  bg-black footer-top-wrap z-index-common position-relative space">
    <div class="container">
        <div class="footer-contact-wrap bg-black123">
            <p class="text-center" style="font-size:25px;font-weight:500;">@lang('messages.prayer_message')</p>
            <div class="row" style="padding: 20px 0;">
                <div class="col-lg-12 col-sm-12">
                    <br><hr><br>
                    <div id="notification"></div>
                    <div class="form-data">
                        <form id="form" onsubmit="save(event)" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 col-sm-12 form-group">
                                    <input type="text" class="form-control" name="full_name" id="full_name" placeholder="@lang('messages.full_name')" required style="background:#1D2229;color:white">
                                </div>
                                <div class="col-md-6 col-sm-12 form-group">
                                    <input type="number" class="form-control" name="phone_number" id="phone_number" placeholder="@lang('messages.phone_number2')" maxlength="10" required style="background:#1D2229;color:white">
                                </div>
                                <div class="col-md-12 col-sm-12 form-group">
                                    <textarea name="message" id="message" placeholder="@lang('messages.message')" class="form-control" cols="30" style="background:#1D2229;color:white"></textarea>
                                </div>
                                <div class="col-md-12 col-sm-12 form-group">
                                    <input type="submit" class="form-control" name="submit" id="submit" value="@lang('messages.submit')" style="background:#1D2229;color:white">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="footer-wrapper footer-layout2 background-image" data-overlay="black" data-opacity="8" style="background-image: url('assets/img/slideshow/prayer.jpg');">
    <div class="widget-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <div class="th-widget-about">
                            <div class="about-logo">
                                <a href="{{ url('/') }}">
                                    <img src="{{ url('assets/img/icon/logo-new.png') }}" style="width:250px;" alt="@lang('messages.site_title')">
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
                                <li><a href="{{ route('login') }}">@lang('messages.staff')</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-auto">
                    <div class="widget widget_nav_menu footer-widget">
                        <h3 class="widget_title">@lang('messages.service')</h3>
                        <div class="menu-all-pages-container">
                            <ul class="menu">
                                <li><a href="#services">@lang('messages.service_1a')</a></li>
                                <li><a href="#services">@lang('messages.service_2a')</a></li>
                                <li><a href="#services">@lang('messages.service_3a')</a></li>
                                <li><a href="#services">@lang('messages.service_4a')</a></li>
                                <li><a href="#services">@lang('messages.service_5a')</a></li>
                                <li><a href="#services">@lang('messages.service_6a')</a></li>
                                <li><a href="#services">@lang('messages.service_7a')</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-xl-auto">
                    <div class="widget footer-widget">
                        <h3 class="widget_title">@lang('messages.footer_location1')</h3>
                        <div class="recent-post-wrap">
                            <div class="recent-post">
                                <div class="media-img" style="font-size:80px;color:#0092B2;">
                                    <i class="fas fa-map-marker-alt"></i>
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

<section class="scroll-top show">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 241.687;">
        </path>
    </svg>
</section>


<script src="{{ url('assets/js/jquery-3.7.1.min.js') }}"></script>
{{-- <script src="{{ url('assets/js/app.min.js') }}"></script> --}}
<script src="{{ url('assets/js/main.js') }}"></script>
<script type="text/javascript">

    $(document).ready(function() {
        log_visitor();
        count_visitor();
    });

    function confirmAction() {
        return confirm("Are you sure you want to perform this action?");
    }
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

    /*====== Prayer Requests ======*/
    function save(e) {
        e.preventDefault();

        var form = document.getElementById('form');
        var formData = new FormData(form);

        jQuery.ajax({
            type: "POST",
            url: "{{ route('prayer-request-save') }}",
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            cache: false,
            // success: function (data) {
            //     $("#notification")
            //         .html("<span style='color:white;padding:10px;margin-bottom:20px;'>Loading...</span>");

            //     if (data.status === 200) {
            //         $("#notification")
            //             .html(`<span style="background:green;color:white;padding:15px;margin-bottom:20px;border-radius:50px;display:block;text-align:center">${data.message}</span>`)
            //             .fadeOut(8000);
            //         $("#form")[0].reset();
            //     }
            //     if (data.status === 500) {
            //         $("#notification")
            //             .html(`<span style="background:red;color:white;padding:15px;margin-bottom:20px;border-radius:50px;display:block;text-align:center">${data.message}</span>`)
            //             .fadeOut(8000);
            //     } else {
            //         $("#notification")
            //             .html("<span style='background:red;color:white;padding:15px;margin-bottom:20px;border-radius:50px;display:block;text-align:center'>Something went wrong, Please Try Again!</span>")
            //             .fadeOut(6000);
            //     }
            // }

            success: function (data) {
                $("#notification").html("<span style='color:white;padding:10px;'>Loading...</span>");

                if (data.status === 200) {
                    $("#notification")
                        .html(`<span style="background:green;color:white;padding:15px;border-radius:50px;display:block;text-align:center">${data.message} ):</span>`)
                        .fadeOut(8000);
                    $("#form")[0].reset();
                }
            },
            error: function (xhr) {
                let res = xhr.responseJSON;

                $("#notification")
                    .html(`<span style="background:red;color:white;padding:15px;border-radius:50px;display:block;text-align:center">${res?.error ?? "Error, Please Try Again (: "}</span>`)
                    .fadeOut(8000);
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