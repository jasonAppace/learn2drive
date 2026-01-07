@extends('layout.web.master')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <section class="banner-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="banner-txt wow bounceInLeft" data-wow-duration="2s">
                        <h1>Expert Driving Instruction <br> Tailored to You</h1>
                        <p>Empowering San Jose and surrounding areas with safe, personalized driving lessons for all
                            skill levels. Let us help you gain confidence and master the road—because at Learn2Drive,
                            Marylin has got your back!
                        </p>
                        <div class="banner-btn">
                            <a href="contact-us.html" class="theme_btn">Get Started</a>
                            <a href="https://www.dmv.ca.gov/portal/" class="theme_btn">apply for DMV</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="banner-last wow bounceInRight" data-wow-duration="2s">
                        <div class="banner-counter">
                            <div class="counter-box">
                                <div class="counter" data-target="150">0</div>
                                <div class="label">Customer</div>
                            </div>
                            <div class="counter-box">
                                <div class="counter" data-target="23">0</div>
                                <div class="label">Corporate <br> Partner</div>
                            </div>
                            <div class="counter-box">
                                <div class="counter" data-target="250">0</div>
                                <div class="label">Expert <br> Trainer</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Banner Section End --------------------------------------------->


    <!------------------------------------------ About Section Start ------------------------------------------->

    <section class="about-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="about-txt-main">
                        <h1 class="wow flipInX" data-wow-duration="2s">Our Driving School Story</h1>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="about-txt-img wow bounceInUp" data-wow-duration="2s">
                                    <img src="{{ asset('web-assets/images/about-img-1.png') }}" alt="about-2">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="about-text wow bounceInLeft" data-wow-duration="2s">
                                    <span>Sinces</span>
                                    <div class="year-about">
                                        <p>2005</p>
                                        <div class="angles-about">
                                            <img src="{{ asset('web-assets/images/about-icon.png') }}" alt="">
                                        </div>
                                    </div>
                                    <p>At Learn2Drive Academy LLC, our story began with a passion for the road and a
                                        dedication to teaching. Marylin, our founder, spent over 15 years as a school
                                        bus
                                        driver certified by the California Highway Patrol (CHP). Her love for guiding
                                        others
                                        to success behind the wheel led her to transition from buses to teaching, where
                                        she
                                        spent four years instructing students at a local driving school.
                                    </p>
                                    <p>This passion for teaching, combined with years of road safety experience,
                                        inspired
                                        Marylin to establish Learn2Drive Academy LLC. Today, Marilyn sets high
                                        expectations
                                        for her instructors in teaching students how to drive, emphasizing the need for
                                        patience and an understanding that each individual learns in their own way.
                                    </p>
                                    <h4>20+ year of experience</h4>
                                    <a href="about-us.html" class="theme_btn">read more</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="about-img wow bounceInRight" data-wow-duration="2s">
                        <img src="{{ asset('web-assets/images/about-img-2.png') }}" alt="about-1">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ About Section End --------------------------------------------->


    <!------------------------------------------ About Line Section Start ------------------------------------------->

    <section class="about-line-sec">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="about-line-main wow bounceInUp" data-wow-duration="2s">
                        <img src="{{ asset('web-assets/images/line-learn.png') }}" alt="">
                        <div class="about-line-txt">
                            <h6>Personalized Learning</h6>
                            <p>One-On-One Driving Lessons</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-line-main wow bounceInLeft" data-wow-duration="2s">
                        <img src="{{ asset('web-assets/images/line-service.png') }}" alt="">
                        <div class="about-line-txt">
                            <h6>Concierge Service</h6>
                            <p>Pick And Drop Off</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-line-main wow bounceInDown" data-wow-duration="2s">
                        <img src="{{ asset('web-assets/images/line-drive.png') }}" alt="">
                        <div class="about-line-txt">
                            <h6>From Beginners to Experts</h6>
                            <p>For All Levels Of Expertise</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ About Line Section End --------------------------------------------->



    <!------------------------------------------ Service Section Start ------------------------------------------->

    <section class="service-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="service-head wow flipInX" data-wow-duration="2s">
                        <h2>our services</h2>
                    </div>
                </div>
            </div>
            <div class="row sr">
                <div class="col-lg-6">
                    <div class="service-main wow bounceInLeft" data-wow-duration="2s">
                        <h2>1</h2>
                        <div class="service-txt">
                            <h5>Driving Instructions</h5>
                            <p>At Learn2Drive Academy, Marylin provides one-on-one driving lessons with years of driving
                                expertise. She helps students learn everything from basic car controls to advanced road
                                skills. Lessons are designed to match each student’s needs. Whether you are a beginner
                                or need a refresher, Marylin ensures you feel confident behind the wheel. Safety is
                                always the top priority, and lessons are conducted in a calm, patient, and supportive
                                way.
                            </p>
                            <a href="services.html" class="theme_btn">read more</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="service-main wow bounceInRight" data-wow-duration="2s">
                        <h2>2</h2>
                        <div class="service-txt">
                            <h5>Online Driver’s Education</h5>
                            <p>Our online driver’s education program helps students learn the rules of the road from the
                                comfort of their home. This course is easy to follow and covers all the important topics
                                you need to know to pass the written test. With interactive lessons and clear examples,
                                it’s a great way to build knowledge and prepare for driving success.
                            </p>
                            <a href="services.html" class="theme_btn">read more</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6">
                    <div class="service-main wow bounceInRight" data-wow-duration="2s">
                        <h2>3</h2>
                        <div class="service-txt">
                            <h5>English-to-Spanish Driving Test Help</h5>
                            <p> Marylin understands that learning to drive can be more difficult if English is not your
                                first language. That’s why she offers English-to-Spanish instructions to help
                                Spanish-speaking students prepare for the driving test. With clear explanations and
                                patient guidance, every student can feel ready to drive safely and confidently.
                            </p>
                            <a href="services.html" class="theme_btn">read more</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="service-main wow bounceInLeft" data-wow-duration="2s">
                        <h2>4</h2>
                        <div class="service-txt">
                            <h5>Behind-the-Wheel Training</h5>
                            <p>Hands-on driving experience is essential for building real-world skills, and that’s
                                exactly what Marylin offers with behind-the-wheel training. Students practice driving in
                                real traffic conditions under her expert guidance, gaining the skills to handle
                                different driving situations safely.
                            </p>
                            <a href="services.html" class="theme_btn">read more</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Service Section End --------------------------------------------->



    <!------------------------------------------ Drive Instruction Section Start --------------------------------------------->

    <section class="drive-inst-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <div class="drive-inst-img-main">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="drive-img-1 wow bounceInLeft" data-wow-duration="2s">
                                    <img src="{{ asset('web-assets/images/drive-1.png') }}" alt="drive-1">
                                </div>
                                <div class="drive-img-2 wow bounceInUp" data-wow-duration="2s">
                                    <img src="{{ asset('web-assets/images/drive-2.png') }}" alt="drive-2">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="drive-img-3 wow bounceInRight" data-wow-duration="2s">
                                    <img src="{{ asset('web-assets/images/drive-3.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="drive-inst-txt wow bounceInUp" data-wow-duration="2s">
                        <h2>driving instructions</h2>
                        <ul>
                            <li>
                                <strong>Personalized Lessons:</strong> Each lesson is tailored to match your specific
                                needs and skill level, ensuring effective learning whether you’re a beginner or need to
                                refine your skills.
                            </li>
                            <li>
                                <strong>Expert Instructor:</strong> With years of experience, Marylin provides patient
                                and supportive guidance to help students feel comfortable on the road.
                            </li>
                            <li>
                                <strong>Safety Focus:</strong> Emphasis on safe driving practices, following road
                                rules, and responsible decision-making behind the wheel.
                            </li>
                            <li>
                                <strong>Flexible Scheduling:</strong> Lessons are scheduled to fit your lifestyle,
                                ensuring you can get the practice you need at convenient times.
                            </li>
                            <li>
                                <strong>Calm and Supportive Environment:</strong> Stress-free learning where students
                                can
                                build
                                confidence at their own pace without feeling rushed or overwhelmed.
                            </li>
                        </ul>
                        <a href="instructors.html" class="theme_btn">read more</a>
                    </div>
                </div>
                <img src="{{ asset('web-assets/images/drive-instruction-back.png') }}" class="drive-abs wow bounceIn"
                    data-wow-duration="2s" alt="img">
            </div>
        </div>
    </section>

    <!------------------------------------------ Drive Instruction Section End --------------------------------------------->



    <!------------------------------------------ Contact Us Section Start --------------------------------------------->

    <section class="contact-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="contact-main wow bounceInLeft" data-wow-duration="2s">
                        <h2>get in touch</h2>
                        <form>
                            <div class="row">
                                <div class="col-lg-12">
                                    <input type="text" placeholder="first name here">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <input type="email" placeholder="add email">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <input type="number" placeholder="phone" min="0">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <textarea placeholder="message"></textarea>
                                </div>
                            </div>
                        </form>
                        <button class="theme_btn">submit now</button>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-map wow bounceInRight" data-wow-duration="2s">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d50335.93043794411!2d-122.11869518887005!3d37.95388749611753!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808566aca48d228d%3A0xd1ab8becd2f6959a!2sConcord%2C%20CA%2094523%2C%20USA!5e0!3m2!1sen!2s!4v1745532472693!5m2!1sen!2s"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Contact Us Section End --------------------------------------------->



    <!------------------------------------------ Schedule Section Start --------------------------------------------->

    <section class="schedule-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="schedule-txt wow flipInX" data-wow-duration="2s">
                        <h2>Flexible scheduling that works with your schedule "MONDAY-SUNDAY"</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
