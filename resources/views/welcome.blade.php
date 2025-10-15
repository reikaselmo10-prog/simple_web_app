<x-auth-layouts>
    <x-slot name="title">Project_Eve</x-slot>
    <!-- header -->
    <header class="bg-primary d-flex align-items-center text-white pt-3 mt-5">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-5" id="home">
                    <h1 class="header-title">Discover <br>What We Can <br>Achieve Together</h1>
                    <p>Our mission is to empower every BSIT student by providing an interactive platform to share, learn, and collaborate 
                        on code. We believe in building a supportive community where knowledge, creativity, and innovation thrive—helping 
                        everyone grow together in the world of technology.</p>
                    <div class="d-flex gap-3 mb-3">
                        <button class="btn yellow">Discover More</button>
                        <button class="btn green">Get Started</button>
                    </div>
                </div>
                <div class="col-md-7">
                    <img src="{{ asset('images/art1.png') }}" class="img-fluid" alt="Header Image">
                </div>
            </div>
        </div>
    </header>
    <!-- Client -->
    <section id="clients" class="bg-light py-5 ">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <img class="client-img img-fluid" src="{{ asset('images/logo-1.png') }}" alt="Client 1">
                <img class="client-img img-fluid" src="{{ asset('images/logo-2.png') }}" alt="Client 2">
                <img class="client-img img-fluid" src="{{ asset('images/logo-3.png') }}" alt="Client 3">
                <img class="client-img img-fluid" src="{{ asset('images/logo-4.png') }}" alt="Client 4">
                <img class="client-img img-fluid" src="{{ asset('images/logo-5.png') }}" alt="Client 5">
            </div>
        </div>
    </section>  
    <!-- services -->
    <section id="services" class="py-5">
        <div class="container">
            <h2 class="title text-center">Solutions We Offer</h2>
            <div class="row text-center">
                <div class="col-lg-3 col-sm-6 my-2">
                    <div class="card card-service yellow py-4">
                        <div class="card-body">
                            <i class="bi bi-laptop display-5"></i>
                            <h5 class="card-title mt-3">Web Development</h5>
                            <p class="card-text">Crafting sleek and powerful websites</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-2">
                    <div class="card card-service yellow py-4">
                        <div class="card-body">
                            <i class="bi bi-phone display-5"></i>
                            <h5 class="card-title mt-3">Mobile App</h5>
                            <p class="card-text">Building apps that bring ideas to life</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-2">
                    <div class="card card-service yellow py-4">
                        <div class="card-body">
                            <i class="bi bi-gear display-5"></i>
                            <h5 class="card-title mt-3">Tech Support</h5>
                            <p class="card-text">Keeping your systems running smoothly</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 my-2">
                    <div class="card card-service yellow py-4">
                        <div class="card-body">
                            <i class="bi bi-graph-up display-5"></i>
                            <h5 class="card-title mt-3">SEO Services</h5>
                            <p class="card-text">Optimize websites to rank higher on search engines</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="{{ asset('images/art2.webp') }}" class="img-fluid" alt="About Image">
                </div>
                <div class="col-md-6 p-4">
                    <h2 class="title">Discover Our Journey <br> Innovating Today for a Better Tomorrow</h2>
                    <p>At our core, we are innovators, creators, and problem-solvers. With a passion for excellence, we
                        blend creativity and technology to deliver solutions that push the boundaries of what's possible.</p>
                    <p>Every project we undertake is a step towards shaping a better future for our clients and their
                        communities.</p>
                    <div class="row text-center my-4">
                        <div class="col-sm-4 my-2">
                            <div class="card py-4 yellow">
                                <h3>150+</h3>
                                <p>Trusted<br>Partners</p>
                            </div>
                        </div>
                        <div class="col-sm-4 my-2">
                            <div class="card py-4 yellow">
                                <h3>300</h3>
                                <p>Accomplished<br>Goals</p>
                            </div>
                        </div>
                        <div class="col-sm-4 my-2">
                            <div class="card py-4 yellow">
                                <h3>10+</h3>
                                <p>Years of<br>Experience</p>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-dark btn-about">Learn More</button>
                </div>
            </div>
        </div>
    </section>
    <!-- portfolio -->
    <section id="portfolio" class="green py-5">
        <div class="container">
            <h2 class="title text-center">Latest Showcase</h2>
            <div class="row text-center">
                <div class="col-lg-4 col-sm-6 my-2">
                    <div class="card portfolio-card">
                        <img src="{{ asset('images/art3.jpeg') }}" class="portfolio-img" alt="Portfolio 1">
                        <div class="portfolio-description">
                            <h5 class="card-title">Innovative Project</h5>
                            <p>Crafting exceptional experiences through innovative design</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 my-2">
                    <div class="card portfolio-card">
                        <img src="{{ asset('images/art4.jpg') }}" class="portfolio-img" alt="Portfolio 2">
                        <div class="portfolio-description">
                            <h5 class="card-title">Dynamic Project</h5>
                            <p>Transforming ideas into reality with dynamic, user-centric solutions</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-6 my-2">
                    <div class="card portfolio-card">
                        <img src="{{ asset('images/art5.jpg') }}" class="portfolio-img" alt="Portfolio 3">
                        <div class="portfolio-description">
                            <h5 class="card-title">Creative Project</h5>
                            <p>Where creativity meets technology, resulting in remarkable outcomes</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- faq -->
    <section id="faq" class="py-5">
        <div class="container">
            <h2 class="title text-center">Frequently Asked Questions</h2>
            <div class="accordion accordion-flush" id="accordionFAQ">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeading1">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
                            How does our service benefit your business?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse" aria-labelledby="faqHeading1" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">Our services are designed to increase efficiency, reduce costs
                            and ultimately boost your bottom line.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeading2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                            What industries do we serve?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">We serve a wide range of industries including technology, finance, healthcare,
                            and more.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faqHeading3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                            What is our approach to project management?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#accordionFAQ">
                        <div class="accordion-body">We use a client-centric approach, ensuring that every project is tailored
                            to meet your specific needs and goals.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   </x-auth-layouts>
