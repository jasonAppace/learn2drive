@extends('layout.web.master')

@section('content')

<!------------------------------------------ Banner Section Start ------------------------------------------->

    <section class="baner-iner-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="baner-text">
                        <h1>instructors</h1>
                        <a href="contact-us.html" class="theme_btn">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Banner Section End --------------------------------------------->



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
            <div class="row inst">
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
            <div class="row">
                <div class="col-lg-3">
                    <div class="instructor-main">
                        <img src="{{asset('web-assets/images/instructor-5.png')}}" alt="inst-5">
                        <div class="instructor-txt">
                            <h6>Instructor</h6>
                            <h5>Lorem ipsum dolor sit amet</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="instructor-main">
                        <img src="{{asset('web-assets/images/instructor-6.png')}}" alt="inst-6">
                        <div class="instructor-txt">
                            <h6>Instructor</h6>
                            <h5>Lorem ipsum dolor sit amet</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="instructor-main">
                        <img src="{{asset('web-assets/images/instructor-7.png')}}" alt="inst-7">
                        <div class="instructor-txt">
                            <h6>Instructor</h6>
                            <h5>Lorem ipsum dolor sit amet</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="instructor-main">
                        <img src="{{asset('web-assets/images/instructor-8.png')}}" alt="inst-8">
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