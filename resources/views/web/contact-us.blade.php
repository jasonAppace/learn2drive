@extends('layout.web.master')

@section('content')


    <!------------------------------------------ Banner Section Start ------------------------------------------->

    <section class="baner-iner-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="baner-text">
                        <h1>Contact Us</h1>
                        <a href="#" class="theme_btn">Get Started</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Banner Section End --------------------------------------------->


    <!------------------------------------------ Contact Us Section Start --------------------------------------------->

    <section class="contact-sec">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="contact-main">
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
                    <div class="contact-map">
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
                    <div class="schedule-txt">
                        <h2>Flexible scheduling that works with your schedule "MONDAY-SUNDAY"</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Schedule Section End --------------------------------------------->



@endsection