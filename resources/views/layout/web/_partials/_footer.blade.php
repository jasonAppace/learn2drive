<style>
    @media screen and (max-width: 400px) {
        .quick-link-footer.c{
            padding-left: 0
        }
        div#datepicker table .ui-state-default{
                height: 30px;
                width: 30px;
        }
        .MobileCalender{
            flex-direction: column;
        }
        .time-active .MobileCalenderTime,
        .time-active .MobileCalenderTime>div{
            display: flex;
            flex-direction: column !important;
        }
    }
</style>
    
    <!------------------------------------------ Footer Section Start ------------------------------------------->

    <section class="footer-sec">
        <div class="container">
            <div class="row c">
                <div class="col-lg-4 col-sm-12">
                    <div class="footer-info">
                        <img src="{{asset('web-assets/images/logo.png')}}" alt="logo-footer">
                        <p>Your trusted partner for safe and confident driving. Join Marylin today and take the first
                            step toward a lifetime of responsible driving!
                        </p>
                        <ul>
                            <li><i class="fa-brands fa-facebook-f"></i></li>
                            <li><i class="fa-brands fa-instagram"></i></li>
                            <li><i class="fa-brands fa-pinterest"></i></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-lg-6 col-sm-12">
                            <div class="footer-top">
                                <h3>subscribe to our <br> newsletter</h3>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="footer-top">
                                <form>
                                    <input type="email" placeholder="enter your email">
                                    <button class="theme_btn">subscribe now</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-sm-12">
                            <div class="quick-link-footer">
                                <h4>Quick Links</h4>
                                <ul>
                                    <li><a href="index.html">home</a></li>
                                    <li><a href="about-us.html">About Us</a></li>
                                    <li><a href="services.html"> Services</a></li>
                                    <li><a href="testimonials.html">Testimonials</a></li>
                                    <li><a href="faqs.html">Faqs</a></li>
                                    <li><a href="blogs.html">Blogs</a></li>
                                    <li><a href="contact-us.html">Contact Us</a></li>
                                    <li><a href="https://www.dmv.ca.gov/portal/">DMV</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-12">
                            <div class="quick-link-footer">
                                <h4>Services</h4>
                                <ul>
                                    <li><a href="javascript:void(0)">lorem ipsum</a></li>
                                    <li><a href="javascript:void(0)">lorem ipsum</a></li>
                                    <li><a href="javascript:void(0)"> lorem ipsum</a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-5 col-sm-12">
                            <div class="quick-link-footer c">
                                <h4>Our Contact</h4>
                                <ul>
                                    <li>
                                        <i class="fa-solid fa-location-dot"></i>
                                        <p>PO Box 2345 Pleasant Hill, CA 94523</p>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-phone"></i>
                                        <a href="tel:123-564-8888">123-564-8888</a>
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-envelope"></i>
                                        <a href="mailto:info@gmail.com" class="mail-foot">info@gmail.com</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="footer-end">
                    <div class="row">
                        <div class="col-lg-6 col-sm-12">
                            <div class="terms-footer">
                                <p>Term and conditions</p>
                                <p>Privacy policy</p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-sm-12">
                            <div class="ff-copyright">
                                <p>&copy; {{ date('Y') }}Copy Right©2025 Learn2Drive Academy LLC</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!------------------------------------------ Footer Section End --------------------------------------------->