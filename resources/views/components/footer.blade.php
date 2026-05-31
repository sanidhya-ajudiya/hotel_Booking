<!------ FOOTER-WIDGET ------>
<div class="footer-widget">
    <div class="container-lg container-fluid">
        <div class="row">
            <div class="col-md-5 col-sm-6">
                @foreach($settings as $item)
                <div class="site-info-widget">
                    <div class="footer-logo">
                        <a href="{{url('/')}}"><h4>{{$item->site_name}}</h4></a>
                    </div>
                    <p>{{$item->footer_desc}}</p>
                </div>
                @endforeach
            </div>
            <div class="col-md-3 col-sm-6 d-flex justify-content-center-md">
                <div class="menu-widget">
                    <h4 class="widget-title">Quick Menu</h4>
                    <ul class="menu-list">
                        <li><a href="{{url('/')}}">Home</a></li>
                        <li><a href="{{url('/about')}}">About Us</a></li>
                        <li><a href="{{url('/contact')}}">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-4 col-sm-8 d-flex justify-content-center-md">
                <div class="contact-widget">
                    <h4 class="widget-title">Contact Us</h4>
                    <ul class="contact-list">
                    @foreach($settings as $setting)
                        <li>
                            <span class="icon"><i class="fas fa-phone-alt"></i></span>
                            <span>+91-{{$setting->phone}}</span>
                        </li>
                        <li>
                            <span class="icon"><i class="fas fa-envelope"></i></span>
                            <a href="#" class="email">{{$setting->email}}</a>
                        </li>
                        <li>
                            <span class="icon"><i class="fas fa-map-marker-alt"></i></span>
                            <span>{{$setting->address}}</span>
                        </li>
                    @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!------/FOOTER-WIDGET------>

<!------ FOOTER ------>
<div class="footer">
    <div class="container-lg container-fluid">
        <div class="row">
            <div class="col-md-6 col-sm-6">
                
                <ul class="social-links">
                    @foreach($social as $item)

                        @if($item->status == '1' && $item->name == 'Facebook')
                            <li>
                                <a href="{{$item->link}}" class="facebook"><i class="fab fa-facebook-f"></i></a>
                            </li>
                        @endif

                        @if($item->status == '1' && $item->name == 'Twitter')
                            <li>
                                <a href="{{$item->link}}" class="twitter"><i class="fab fa-twitter"></i></a>
                            </li>
                        @endif

                        @if($item->status == '1' && $item->name == 'Google')
                            <li> 
                                <a href="{{$item->link}}" class="google"><i class="fab fa-google"></i></a>
                            </li>
                        @endif

                        @if($item->status == '1' && $item->name == 'Instagram')
                            <li>
                                <a href="{{$item->link}}" class="instagram"><i class="fab fa-instagram"></i></a>
                            </li>
                        @endif

                    @endforeach
                </ul>
            </div>
            <div class="col-md-6 col-sm-6">
                <p class="copyright-text">Copyright © {{date('Y')}}  &nbsp; All rights reserved.</p>
            </div>
        </div>
    </div>
</div>
<!------/FOOTER------>

<script src="{{asset('assets/js/jquery.min.js')}}"></script>
<script src="{{asset('assets/js/skeletabs.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-fQybjgWLrvvRgtW6bFlB7jaZrFsaBXjsOMm/tB9LTS58ONXgqbR9W8oWht/amnpF" crossorigin="anonymous"></script>
<script src="{{asset('assets/js/jquery.flexslider.js')}}"></script>
<script src="{{asset('assets/js/owl.carousel.js')}}"></script>
<script src="{{asset('assets/js/jquery.validate.min.js')}}"></script>
<script src="{{asset('assets/js/sweetalert2.min.js')}}"></script>
<script src="{{asset('assets/js/main_ajax.js')}}"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $('.flexslider').flexslider({
            animation: "slide",
            start: function(slider){
                $('body').removeClass('loading');
            }
        });

        var owl = $('.owl-carousel');
        owl.owlCarousel({
            margin: 30,
            loop: true,
            nav: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 3
                },
                1000: {
                    items: 4
                },
            }
        })

        $("#skltbsResponsive").skeletabs({
            // equalHeights: true,
            animation: "fade-scale",
            // autoplay: true,
            autoplayInterval: 4500,
            responsive: {
            breakpoint: 290,
            headingTagName: "h4"
        }
        });

    });
</script>
@yield('pageJsScripts')
</body>
</html>