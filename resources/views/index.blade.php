<!DOCTYPE html>
<html class="no-js" lang="en">
<head>

    <!--- basic page needs
    ================================================== -->
    <meta charset="utf-8">
    <title>Ethos</title>
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- mobile specific metas
    ================================================== -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSS
    ================================================== -->
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor.css') }}">

    <!-- script
    ================================================== -->
    <script src="{{ asset('js/modernizr.js') }}"></script>

    <!-- favicons
    ================================================== -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

</head>

<body id="top">


    <!-- preloader
    ================================================== -->
    <div id="preloader">
        <div id="loader" class="dots-fade">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>


    <!-- header
    ================================================== -->
    <header class="s-header">

        <div class="header-logo">
            <a href="{{ url('/') }}">
                <img src="{{ asset('images/logo.svg') }}" alt="Homepage">
            </a>
        </div>

        <div class="header-content">
    
            <nav class="row header-nav-wrap">
                <ul class="header-nav">
                    <li><a class="smoothscroll" href="#hero" title="Intro">Home</a></li>
                    <li><a class="smoothscroll" href="#about" title="About">About</a></li>
                    <li><a class="smoothscroll" href="#services" title="Services">Services</a></li>
                    <li><a class="smoothscroll" href="#portfolio" title="Works">Works</a></li>
                    <li><a href="mailto:#0" title="Contact us">Say Hello</a></li>
                </ul>
            </nav> <!-- end header-nav-wrap -->

            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn btn--stroke btn--small">Go to Admin</a>
            @else
                <a href="{{ route('login') }}" class="btn btn--stroke btn--small">Login</a>
            @endauth

        </div> <!-- end header-content -->

        <a class="header-menu-toggle" href="#0"><span>Menu</span></a>

    </header> 


    <!-- hero
    ================================================== -->
    <section id="hero" class="s-hero target-section" data-parallax="scroll" data-image-src="{{ asset(optional($hero)->background_image ?: 'images/hero-bg-3000.jpg') }}" data-natural-width=3000 data-natural-height=2000 data-position-y=center>

        <div class="row hero-content">

            <div class="column large-full">

                @if(optional($hero)->subtitle)
                <h3 class="subhead">{{ optional($hero)->subtitle }}</h3>
                @endif

                <h1>
                {!! optional($hero)->title ?: 'Welcome to my portfolio.' !!}
                </h1>

                <ul class="hero-social">
                    @if(isset($settings['facebook']))
                    <li>
                        <a href="{{ $settings['facebook'] }}" title="">Facebook</a>
                    </li>
                    @endif
                    @if(isset($settings['instagram']))
                    <li>
                        <a href="{{ $settings['instagram'] }}" title="">Instagram</a>
                    </li>
                    @endif
                    @if(isset($settings['behance']))
                    <li>
                        <a href="{{ $settings['behance'] }}" title="">Behance</a>
                    </li>
                    @endif
                </ul> <!-- end hero-social -->

            </div> 

        </div> <!-- end hero-content -->

        <div class="hero-scroll">
            <a href="#about" class="scroll-link smoothscroll">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 24l-8-9h6v-15h4v15h6z"/></svg>
            </a>
        </div> <!-- end hero-scroll -->

    </section> <!-- end s-hero -->


    <!-- about
    ================================================== -->
    <section id="about" class="s-about target-section">

        <div class="s-about__section s-about__section--profile">

            <div class="right-vert-line"></div>

            <div class="row">
                <div class="column large-6 medium-8 tab-full">

                    <div class="section-intro" data-num="01" data-aos="fade-up">
                        <h3 class="subhead">{{ optional($about)->subhead ?: 'About me' }}</h3>
                        <h1 class="display-1">{{ optional($about)->title ?: 'I build thoughtful digital experiences.' }}</h1>
                    </div>

                    <div class="profile-pic" data-aos="fade-up">
                        <img src="{{ asset(optional($about)->profile_pic ?: 'images/profile-pic.jpg') }}" alt="">
                    </div>

                    <h3 data-aos="fade-up">Profile</h3>

                    <p data-aos="fade-up">
                    {{ optional($about)->description ?: 'This is a default about section. Update your about content in the admin panel.' }}
                    </p>

                </div>
            </div>

        </div> <!-- end s-about__section--profile -->

        <div class="s-about__section">

            <div class="row">
                <div class="column">
                    <h3 data-aos="fade-up">Career</h3>
                </div>
            </div>

            <div class="row block-large-1-2 block-900-full work-positions">

                @foreach($experiences as $experience)
                <div class="column" data-aos="fade-up">
                    <div class="position">
                        <div class="position__header">
                            <h6>
                                <span class="position__co">{{ $experience->company }}</span>
                                <span class="position__pos">{{ $experience->position }}</span>
                            </h6>
                            <div class="position__timeframe">
                                {{ $experience->timeframe }}
                            </div>
                        </div>

                        <p>
                        {{ $experience->description }}
                        </p>
                    </div>
                </div> <!-- end column -->
                @endforeach

            </div> <!-- work positions -->

        </div> <!-- end s-about__section -->

    </section> <!-- end s-about -->


    <!-- services
    ================================================== -->
    <section id="services" class="s-services target-section h-dark-bg">
        
        <div class="row s-services__content">

            <div class="vert-line"></div>

            <div class="column large-6 s-services__leftcol">
                <div class="section-intro" data-num="02" data-aos="fade-up">
                    <h3 class="subhead">Expertise</h3>

                    <h1 class="display-1">
                    I focus on crafting web experiences
                    and designs that works.
                    </h1>
                </div>

                <p class="lead" data-aos="fade-up">
                Suspendisse eu ligula. Duis arcu tortor, suscipit eget, 
                imperdiet nec, imperdiet iaculis, ipsum. Nulla facilisi.
                Etiam rhoncus. Praesent blandit laoreet nibh.
                Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. 
                Cras sagittis. Praesent egestas tristique nibh.
                </p>
            </div> <!-- end  s-services--leftcol -->

            <div class="column large-6">
                <ul class="services-list" data-aos="fade-up">
                    @foreach($services as $index => $service)
                    <li class="services-list__item @if($index == 0) is-active @endif">
                        <div class="services-list__item-header">
                            <h5>{{ $service->title }}</h5>
                        </div>
                        <div class="services-list__item-body">
                            <p>
                            {{ $service->description }}
                            </p>
                        </div>
                    </li> <!-- services-list__item -->
                    @endforeach
                </ul> <!-- end services-list -->
            </div>

        </div> <!-- s-services__content -->

    </section> <!-- end s-services -->


    <!-- portfolio
    ================================================== -->
    <section id="portfolio" class="s-portfolio target-section">

        <div class="row s-portfolio__header">
            <div class="column large-6 medium-8 tab-full">
                <div class="section-intro" data-num="03" data-aos="fade-up">
                    <h3 class="subhead">Portfolio</h3>
                    <h1 class="display-1">
                        A selection of recent projects I have worked on.
                    </h1>
                </div>
            </div>
        </div> <!-- s-porfolio__header -->

        <div class="row s-porfolio__list block-large-1-2 block-tab-full collapse">

            @foreach($projects as $project)
            <div class="column" data-aos="fade-up">
                <div class="folio-item">
                    <div class="folio-item__thumb">
                        <a class="folio-item__thumb-link" href="{{ asset($project->image) }}" title="{{ $project->title }}" data-size="1050x700">
                            <img src="{{ asset($project->thumbnail) }}" alt="">
                        </a>
                    </div>
                    <div class="folio-item__info">
                        <div class="folio-item__cat">{{ $project->category }}</div>
                        <h4 class="folio-item__title">{{ $project->title }}</h4>
                    </div>
                    @if($project->link)
                    <a href="{{ $project->link }}" title="Project Link" class="folio-item__project-link">Project Link</a>
                    @endif
                    <div class="folio-item__caption">
                        <p>{{ $project->description }}</p>
                    </div>
                </div>
            </div> <!-- end column -->
            @endforeach

        </div> <!-- folio-list -->

    </section> <!-- end portfolio -->


    <!-- testimonials
    ================================================== -->
    <section id="testimonials" class="s-testimonials">

        <div class="row collapse">

            <div class="column large-full">

                <div class="testimonial-slider" data-aos="fade-up">

                    @foreach($testimonials as $testimonial)
                    <div class="testimonial-slider__slide">
                        <p>
                        {{ $testimonial->quote }}
                        </p>
                        <div class="testimonial-slider__author">
                            @if($testimonial->avatar)
                            <img src="{{ asset($testimonial->avatar) }}" alt="Author image" class="testimonial-slider__avatar">
                            @endif
                            <cite class="testimonial-slider__cite">
                                <strong>{{ $testimonial->author }}</strong>
                                <span>{{ $testimonial->position }}</span>
                            </cite>
                        </div>
                    </div> <!-- end testimonials__slide -->
                    @endforeach

                </div> <!-- end testimonial slider -->
                
            </div> <!-- end column -->

        </div> <!-- end row -->


        <!-- CTA
        ================================================== -->
        <div class="s-cta">

            <div class="row">
                <div class="column large-full">
                    <h2 class="section-desc" data-aos="fade-up">
                        Need a great reliable web hosting?
                    </h2>
                </div>
            </div>
    
            <div class="row cta-content" data-aos="fade-up">
                <div class="column large-full">
                    <p>
                    We highly recommend <a href="https://www.infinityfree.com/">InfinityFree</a>.
                    Powerful web and Wordpress hosting. Guaranteed.
                    Deploy your website now!
                    </p>
    
                    <a href="https://www.youtube.com/watch?v=pE0EEZ0NYPE&pp=ygUlSG93IHRvIEhvc3QgbGFyYXZlbCBPbmxpbmUgd2l0aCBIVFRQUw%3D%3D" class="btn btn--primary h-full-width">Learn More</a>
                </div>
            </div> <!-- end cta-content -->
    
        </div> <!-- end s-cta -->


    </section> <!-- end s-testimonials -->


    <!-- footer
    ================================================== -->
    <footer class="s-footer h-dark-bg">
        
        <div class="right-vert-line"></div>

        <div class="row s-footer__main">
            <div class="column large-6">
                <div class="section-intro" data-aos="fade-up">
                    <h3 class="subhead">Get In Touch</h3>

                    <h1 class="display-1">
                    Have an idea or a concept that really excite you?
                    Let's turn that idea into reality. Shoot me a message.
                    </h1>
                </div>

                <div class="footer-email-us">
                    <a href="mailto:{{ $settings['email'] ?? '#0' }}" class="btn btn--primary h-full-width">Let's Talk</a>
                </div>
            </div>

            <div class="column large-5">
                <div class="footer-contacts">
                    <div class="footer-contact-block" data-aos="fade-up">
                        <h5 class="footer-contact-block__header">
                            Email
                        </h5>
                        <p class="footer-contact-block__content">
                            <a href="mailto:{{ $settings['email'] ?? '#0' }}">{{ $settings['email'] ?? '' }}</a>
                        </p>
                    </div> <!-- end footer-contact-block -->
                    <div class="footer-contact-block" data-aos="fade-up">
                        <h5 class="footer-contact-block__header">
                            Phone
                        </h5>
                        <p class="footer-contact-block__content">
                            <a href="tel:{{ str_replace(' ', '', $settings['phone'] ?? '') }}">{{ $settings['phone'] ?? '' }}</a>
                        </p>
                    </div> <!-- end footer-contact-block -->
                    <br>
                    <div class="footer-contact-block" data-aos="fade-up">
                        <h5 class="footer-contact-block__header">
                            Social
                        </h5>
                        <ul class="footer-contact-block__list">
                            @if(isset($settings['facebook']))<li><a href="{{ $settings['facebook'] }}">Facebook</a></li>@endif
                            @if(isset($settings['instagram']))<li><a href="{{ $settings['instagram'] }}">Instagram</a></li>@endif
                            @if(isset($settings['behance']))<li><a href="{{ $settings['behance'] }}">Behance</a></li>@endif
                        </ul>
                    </div> <!-- end footer-contact-block -->
                </div>
            </div>
        </div> <!-- end s-footer__main -->

        <div class="row s-footer__bottom">
            <div class="column large-full ss-copyright">
                <span>{{ $settings['copyright'] ?? '' }}</span> 
                <span>Design by <a href="https://www.facebook.com/kurthenry.romero.77">Kuromero</a></span>
            </div> <!-- end ss-copyright -->

            <div class="ss-go-top">
                <a class="smoothscroll" title="Back to Top" href="#top">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 0l8 9h-6v15h-4v-15h-6z"/></svg>
                </a>
            </div> <!-- end ss-go-top -->
        </div> <!-- end s-footer__bottom -->

    </footer> <!-- end s-footer -->


    <!-- photoswipe background
    ================================================== -->
    <div aria-hidden="true" class="pswp" role="dialog" tabindex="-1">

        <div class="pswp__bg"></div>
        <div class="pswp__scroll-wrap">

            <div class="pswp__container">
                <div class="pswp__item"></div>
                <div class="pswp__item"></div>
                <div class="pswp__item"></div>
            </div>

            <div class="pswp__ui pswp__ui--hidden">
                <div class="pswp__top-bar">
                    <div class="pswp__counter"></div><button class="pswp__button pswp__button--close" title="Close (Esc)"></button> <button class="pswp__button pswp__button--share" title=
                    "Share"></button> <button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button> <button class="pswp__button pswp__button--zoom" title=
                    "Zoom in/out"></button>
                    <div class="pswp__preloader">
                        <div class="pswp__preloader__icn">
                            <div class="pswp__preloader__cut">
                                <div class="pswp__preloader__donut"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">
                    <div class="pswp__share-tooltip"></div>
                </div><button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)"></button> <button class="pswp__button pswp__button--arrow--right" title=
                "Next (arrow right)"></button>
                <div class="pswp__caption">
                    <div class="pswp__caption__center"></div>
                </div>
            </div>

        </div>

    </div> <!-- end photoSwipe background -->


    <!-- Java Script
    ================================================== -->
    <script src="{{ asset('js/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

</body>
</html>