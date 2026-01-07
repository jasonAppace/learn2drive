@extends('layout.web.master')

@section('content')

 <!------------------------------------------ Banner Section Start ------------------------------------------->

    <section class="baner-iner-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="baner-text">
                        <h1>about us</h1>
                        <a href="contact-us.html" class="theme_btn">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Banner Section End --------------------------------------------->


    <!------------------------------------------ About Section Start ------------------------------------------->

    <section class="about-iner-sec">
        <div class="container">
            <div class="row">
                <div class="about-head-text">
                    <h2>Our Driving School Story</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-5">
                    <div class="about-image">
                        <img src="{{asset('web-assets/images/about-img-1.png')}}" alt="">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="about-text-iner">
                        <span>Sinces</span>
                        <div class="year-about">
                            <p>2005</p>
                            <div class="angles-about">
                                <img src="{{asset('web-assets/images/about-icon.png')}}" alt="">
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
                    <div class="about-line-main">
                        <img src="{{asset('web-assets/images/line-learn.png')}}" alt="">
                        <div class="about-line-txt">
                            <h6>Personalized Learning</h6>
                            <p>One-On-One Driving Lessons</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-line-main">
                        <img src="{{asset('web-assets/images/line-service.png')}}" alt="">
                        <div class="about-line-txt">
                            <h6>Concierge Service</h6>
                            <p>Pick And Drop Off</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="about-line-main">
                        <img src="{{asset('web-assets/images/line-drive.png')}}" alt="">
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



    <!------------------------------------------ Rate Section Start ------------------------------------------->

    <section class="rate-experience-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="rate-img">
                        <img src="{{asset('web-assets/images/experience-about.png')}}" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="rate-text">
                        <span>you get know more</span>
                        <h2>
                            Highly Experienced <br> 98% First-Time <br>
                            Pass Rate
                        </h2>
                        <p>With a remarkable 98% first-time pass rate, Marylin’s dedication ensures student success.
                            Her personalized teaching builds confidence, preparing students to pass their driving test
                            and become safe, responsible drivers for life.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Rate Section End --------------------------------------------->



    <!------------------------------------------ Instruction Section Start --------------------------------------------->

    <section class="instructor-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="instructor-head">
                        <span>Our Best Instructor</span>
                        <h2>Meet Our Qualified Instructor</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3">
                    <div class="instructor-main">
                        <img src="{{asset('web-assets/images/instructor-1.png')}}" alt="inst-1">
                        <div class="instructor-txt">
                            <h6>Instructor</h6>
                            <h5>Lorem ipsum dolor sit amet</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="instructor-main">
                        <img src="{{asset('web-assets/images/instructor-2.png')}}" alt="inst-2">
                        <div class="instructor-txt">
                            <h6>Instructor</h6>
                            <h5>Lorem ipsum dolor sit amet</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="instructor-main">
                        <img src="{{asset('web-assets/images/instructor-3.png')}}" alt="inst-3">
                        <div class="instructor-txt">
                            <h6>Instructor</h6>
                            <h5>Lorem ipsum dolor sit amet</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="instructor-main">
                        <img src="{{asset('web-assets/images/instructor-4.png')}}" alt="inst-4">
                        <div class="instructor-txt">
                            <h6>Instructor</h6>
                            <h5>Lorem ipsum dolor sit amet</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Instruction Section End --------------------------------------------->



    <!------------------------------------------ Schedule Section Start --------------------------------------------->

    <section class="schedule-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="schedule-txt">
                        <h2>Flexible scheduling that works with your schedule "MONDAY-SUNDAY"</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Schedule Section End --------------------------------------------->


@endsection