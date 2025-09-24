
@include('templates.site.layout.header')
<style>
    .carousel-overlay {
        position: relative;
        width: 100%;
        height: 600px;
    }
    .carousel-overlay::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.6);
    }
    .carousel-inner, .carousel-item, .carousel-overlay {
        width: 100%;
        height: 600px;
        min-height: 300px;
    }
    .carousel-caption {
        padding-left: 5vw;
        padding-right: 5vw;
    }
    @media (max-width: 767.98px) {
        .carousel-inner, .carousel-item, .carousel-overlay {
            height: 320px;
            min-height: 200px;
        }
        .carousel-caption {
            top: 60%;
            transform: translateY(-60%);
            padding-left: 2vw;
            padding-right: 2vw;
        }
        .carousel-caption h1, .carousel-caption .caption {
            font-size: 1.2rem !important;
        }
        .carousel-caption p, .carousel-caption .paragraph {
            font-size: 0.9rem !important;
        }
        .carousel-item .image {
            font-size: 6rem !important;
        }
        .carousel-item .d-flex {
            height: 120px !important;
        }
    }
</style>
<!--start of carousel-->


<div id="mainCarousel" class="carousel slide" data-bs-ride="carousel" style="margin-top:55px">
        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <!--carousel items-->
            <div class="carousel-item active" id="carouselOne" style="background-image: url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
                <div class="carousel-overlay" id="backgroundColor">
                    <div class="carousel-caption d-block d-md-block" style="top: 50%; transform: translateY(-50%); width: 100%; left: 0; right: 0;">
                        <div class="row align-items-center flex-column flex-md-row">
                            <div class="col-12 col-md-6 text-center text-md-start mb-2 mb-md-0">
                                <h1 class="display-4 text-white caption">First slide label</h1>
                                <p class="lead text-white paragraph">Some representative placeholder content for the first slide.</p>
                            </div>
                            <div class="col-12 col-md-6 d-flex justify-content-center align-items-center">
                                <span class="h1 image" style="font-size: 10rem; font-weight:boldder; background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; -webkit-background-clip: text; background-clip: text; color: transparent;">W</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item" id="carouselTwo" style="background-image: url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
                <div class="carousel-overlay" id="backgroundColor">
                    <div class="carousel-caption d-block d-md-block" style="top: 50%; transform: translateY(-50%); width: 100%; left: 0; right: 0;">
                        <div class="row align-items-center flex-column flex-md-row">
                            <div class="col-12 col-md-6 text-center text-md-start mb-2 mb-md-0">
                                <h1 class="display-4 text-white caption">Second slide label</h1>
                                <p class="lead text-white paragraph">Some representative placeholder content for the first slide.</p>
                            </div>
                            <div class="col-12 col-md-6 d-flex justify-content-center align-items-center">
                                <span class="h1 image" style="font-size: 10rem; font-weight:boldder; background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; -webkit-background-clip: text; background-clip: text; color: transparent;">o</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item" id="carouselThree" style="background-image: url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
                <div class="carousel-overlay" id="backgroundColor">
                    <div class="carousel-caption d-block d-md-block" style="top: 50%; transform: translateY(-50%); width: 100%; left: 0; right: 0;">
                        <div class="row align-items-center flex-column flex-md-row">
                            <div class="col-12 col-md-6 text-center text-md-start mb-2 mb-md-0">
                                <h1 class="display-4 text-white caption">Third slide label</h1>
                                <p class="lead text-white paragraph">Some representative placeholder content for the first slide.</p>
                            </div>
                            <div class="col-12 col-md-6 d-flex justify-content-center align-items-center">
                                <span class="h1 image" style="font-size: 10rem; font-weight:boldder; background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; -webkit-background-clip: text; background-clip: text; color: transparent;">W</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
            <!--carousel items-->
        </div>
            <!--<div class="carousel-item active" id="carouselOne"  style="background-image: url('https://images.unsplash.com/photo-1558981403-c5f9899a28bc?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
                 <div class="carousel-overlay" id="backgroundColor"  style="height: 600px;">
                    <div class="carousel-caption d-none d-md-block" style="top: 50%; transform: translateY(-50%); width: 100%; left: 0; right: 0; padding-left: 15%; padding-right: 15%;">
                        <div class="row align-items-center">
                            <div class="col-md-6 text-start">
                                <h1 class="display-4 text-white caption">First slide label</h1>
                                <p class="lead text-white paragraph">Some representative placeholder content for the first slide.</p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                                    <span class="h1 image" style="font-size: 25rem;font-weight:boldder; background-image: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; -webkit-background-clip: text; background-clip: text; color: transparent;">W</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>-->
            
            <!--<div class="carousel-item" id="carouselTwo" style="background-image: url('https://images.unsplash.com/photo-1558981806-ec527fa84c39?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
                <div class="carousel-overlay" style="height: 600px;" id="backgroundColor">
                    <div class="carousel-caption d-none d-md-block" style="top: 50%; transform: translateY(-50%); width: 100%; left: 0; right: 0; padding-left: 15%; padding-right: 15%;">
                        <div class="row align-items-center">
                            <div class="col-md-6 text-start">
                                <h1 class="display-4 text-white caption">Second slide label</h1>
                                <p class="lead text-white paragraph">Some representative placeholder content for the second slide.</p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                                    <span class="h1 image" style="font-size: 25rem;font-weight:boldder; background-image: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; -webkit-background-clip: text; background-clip: text; color: transparent;">o</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>-->
            <!--<div class="carousel-item" id="carouselThree"  style="background-image: url('https://images.unsplash.com/photo-1449640632739-ceefb5291543?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center;">
                 <div class="carousel-overlay" id="backgroundColor" style="height: 600px;">
                    <div class="carousel-caption d-none d-md-block" style="top: 50%; transform: translateY(-50%); width: 100%; left: 0; right: 0; padding-left: 15%; padding-right: 15%;">
                        <div class="row align-items-center">
                            <div class="col-md-6 text-start">
                                <h1 class="display-4 text-white caption">Third slide label</h1>
                                <p class="lead text-white paragraph">Some representative placeholder content for the third slide.</p>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                                    <span class="h1 image" style="font-size: 25rem;font-weight:boldder; background-image: url('https://images.unsplash.com/photo-1470770841072-f978cf4d019e?q=80&w=2070&auto=format&fit=crop'); background-size: cover; background-position: center; -webkit-background-clip: text; background-clip: text; color: transparent;">W</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>-->
            <!--carousel items-->
        

        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
</div>

 <!--end of carousel-->

 <!--start mission-->
<!-- <div class="mission py-5" id="missions">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="display-5">Our Mission</h3>
                <p class="lead">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Labore dolores magni fuga debitis! Suscipit expedita itaque saepe facere, illum nisi ullam tenetur ex similique minima iure id placeat, est exercitationem.</p>
            </div>
            <div class="col-md-6 text-center">
                <i class="fas fa-bullseye fa-10x text-primary"></i> 
            </div>
        </div>
    </div>
 </div>-->
 <!--end mission-->
 <!--<div class="experience" id="experiences" style="margin-top:8px">
    <div class="container">
          <h3>Our client experience</h3>
          <div class="row"></div>
          <div style="margin:0px auto">
              <span class="mx-auto">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Labore dolores magni fuga debitis! Suscipit expedita itaque saepe facere, illum nisi ullam tenetur ex similique minima iure id placeat, est exercitationem.</span>
          </div>
         
          <img src="">
          
    </div>
 </div>-->
 <!--customer eperience-->
 <!-- <div class="story" id="stories" style="margin-top:1px;">
           <div  class="storyFirst" id="storiesFirst">
                  <div class="container">
                       <h3>our busines story</h3>
                       <span>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae aut neque dolore officiis porro cumque! Obcaecati fuga vitae incidunt qui ratione, inventore porro quam ipsa harum voluptatem, eligendi cum iure!</span>
                       <img src="">
                  </div>
                     
           </div>
           <div  class="recentStory" id="recentStories">
                 <div class="container">
                    <h3>We give you the best of the best</h3>
                    <img src="">
                     <span>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus, eum deserunt ab laudantium, harum nemo laboriosam maiores id facere ducimus autem perspiciatis minus laborum officiis eius, odio consectetur aliquid iusto!</span>
                    
                 </div>
           </div>
  </div>-->

       <div class="mission py-5" id="missions" style="margin-top:-1px">
                <div class="container">
                     <div class="row align-items-center">
                          <div class="col-md-6" id="mission-content">
                         <h3 class="display-5 caption">Our Mission</h3>
                        <p class="lead paragraph">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Labore dolores magni fuga debitis! Suscipit expedita itaque saepe facere, illum nisi ullam tenetur ex similique minima iure id placeat, est exercitationem.</p>
                   </div>
                   <div class="col-md-6 text-center mission-image">
                         <img src="https://images.unsplash.com/photo-1506126613408-4e61f3d3d18e?q=80&w=2070&auto=format&fit=crop" class="img-fluid rounded image" alt="Our Mission">
                   </div>
        </div>
    </div>

    
</div>
<!--end mission-->
<!--about us-->
<div class="about-us py-5 bg-light" id="about-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center about-image" id="about-us-image">
                <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=2070&auto=format&fit=crop" class="img-fluid rounded image" alt="About Us">
            </div>
            <div class="col-md-6" id="about-us-content">
                <h3 class="display-5 caption">About Us</h3>
                <p class="lead paragraph">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat
                 Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
            </div>
        </div>
    </div>
</div>
<!--end about us-->
<!-- Find us-->
    <!--<div class="find-us py-5" id="find-us">
        <div class="container">
            <h3 class="text-center mb-4">Find Us</h3>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h5>Contact Information</h5>
                    <p><i class="fas fa-map-marker-alt me-2"></i>123 Main St, Anytown, USA</p>
                    <p><i class="fas fa-phone me-2"></i>(123) 456-7890</p>
                    <p><i class="fas fa-envelope me-2"></i><a href="mailto:info@example.com">info@example.com</a></p>
                </div>
                <div class="col-md-6 mb-4">
                    <h5>Follow Us</h5>
                    <p><i class="fab fa-facebook me-2"></i><a href="#">Facebook</a></p>
                    <p><i class="fab fa-twitter me-2"></i><a href="#">Twitter</a></p>
                    <p><i class="fab fa-instagram me-2"></i><a href="#">Instagram</a></p>
                </div>
            </div>
        </div>
    </div>-->
<!--end find us-->
<!--
<div class="experience py-5" id="experiences" style="margin-top:8px">
    <div class="container">
          <h3 class="text-center mb-4">Our Client Experience</h3>
          <div class="row">
              <div class="col-md-4 mb-4">
                  <div class="card h-100">
                      <div class="card-body">
                          <h5 class="card-title">John Doe</h5>
                          <p class="card-text">"Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua."</p>
                      </div>
                  </div>
              </div>
              <div class="col-md-4 mb-4">
                  <div class="card h-100">
                      <div class="card-body">
                          <h5 class="card-title">Jane Smith</h5>
                          <p class="card-text">"Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."</p>
                      </div>
                  </div>
              </div>
              <div class="col-md-4 mb-4">
                  <div class="card h-100">
                      <div class="card-body">
                          <h5 class="card-title">Alice Johnson</h5>
                          <p class="card-text">"Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur."</p>
                      </div>
                  </div>
              </div>
          </div>
      </div>
</div>
-->
@include('templates.site.layout.footer')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Debug: Compare about section id to section in data
    var aboutSection = document.getElementById('about-us');
    if (aboutSection && userSections && userSections.length) {
        userSections.forEach(function(section) {
            if (section.section && section.section.toLowerCase() === 'about-us') {
                console.log('About section id:', aboutSection.id, 'Data section value:', section.section);
                // If match, indicate styling will be applied
                console.log('About section match found. Styling will be applied.');
            }
        });
    }
    var dataScript = document.getElementById('user-sections-data');
    if (!dataScript) return;
    var userSections = JSON.parse(dataScript.textContent);
    if (!userSections || !userSections.length) return;
    userSections.forEach(function(section) {
        // section.section is the DOM id to match
        var dom = document.getElementById(section.section);
        if(dom) {
            // Apply background color and text color to the section DOM itself
            if(section.background_color) {
                // Use !important to override .bg-light
                dom.style.setProperty('background-color', section.background_color, 'important');
                var overlay = dom.querySelector('.carousel-overlay');
                if(overlay) overlay.style.backgroundColor = section.background_color;
                // If background is not white, set all text to white
                var bg = section.background_color.trim().toLowerCase();
                var isWhite = (bg === '#fff' || bg === '#ffffff' || bg === 'white' || bg === 'rgb(255,255,255)' || bg === 'rgb(255, 255, 255)');
                var textEls = dom.querySelectorAll('.caption, .paragraph, .card-title, .card-text, h1, h2, h3, h4, h5, h6, p, span:not(.image), a, li');
                if(!isWhite) {
                    textEls.forEach(function(el) {
                        el.style.setProperty('color', '#fff', 'important');
                    });
                } else {
                    // If background is white, remove any inline color so CSS/default applies
                    textEls.forEach(function(el) {
                        el.style.color = '';
                    });
                }
            }
            if(section.caption) {
                var caption = dom.querySelector('.caption');
                if(caption) caption.innerText = section.caption;
            }
            if(section.paragraph_text) {
                var paragraph = dom.querySelector('.paragraph');
                if(paragraph) paragraph.innerText = section.paragraph_text;
            }
            if(section.file_image_name) {
                var image = dom.querySelector('.image');
                if(image && section.file_image_name) {
                    // If it's a <span> with class 'image', replace its background image
                    if(image.tagName === 'SPAN') {
                        image.style.backgroundImage = 'url(/uploads/' + section.file_image_name + ')';
                    } else if(image.tagName === 'IMG') {
                        image.src = '/uploads/' + section.file_image_name;
                    } else {
                        image.style.backgroundImage = 'url(/uploads/' + section.file_image_name + ')';
                    }
                }
            }
            // You can add more field mappings as needed
        }
    });
});
</script>
@php
    $dataArr = is_array($data) ? $data : json_decode(json_encode($data), true);
@endphp
@if(!empty($dataArr) && count($dataArr) > 0)
<script id="user-sections-data" type="application/json">@json($data)</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var dataScript = document.getElementById('user-sections-data');
    if (!dataScript) return;
    var userSections = JSON.parse(dataScript.textContent);
    if (!userSections || !userSections.length) return;
    userSections.forEach(function(section) {
        var dom = document.getElementById(section.section);
        if(dom) {
            if(section.background_color) {
                dom.style.setProperty('background-color', section.background_color, 'important');
                var overlay = dom.querySelector('.carousel-overlay');
                if(overlay) overlay.style.backgroundColor = section.background_color;
                var bg = section.background_color.trim().toLowerCase();
                var isWhite = (bg === '#fff' || bg === '#ffffff' || bg === 'white' || bg === 'rgb(255,255,255)' || bg === 'rgb(255, 255, 255)');
                var textEls = dom.querySelectorAll('.caption, .paragraph, .card-title, .card-text, h1, h2, h3, h4, h5, h6, p, span:not(.image), a, li');
                if(!isWhite) {
                    textEls.forEach(function(el) {
                        el.style.setProperty('color', '#fff', 'important');
                    });
                } else {
                    textEls.forEach(function(el) {
                        el.style.color = '';
                    });
                }
            }
            if(section.caption) {
                var caption = dom.querySelector('.caption');
                if(caption) caption.innerText = section.caption;
            }
            if(section.paragraph_text) {
                var paragraph = dom.querySelector('.paragraph');
                if(paragraph) paragraph.innerText = section.paragraph_text;
            }
            if(section.file_image_name) {
                var image = dom.querySelector('.image');
                if(image && section.file_image_name) {
                    if(image.tagName === 'SPAN') {
                        image.style.backgroundImage = 'url(/uploads/' + section.file_image_name + ')';
                    } else if(image.tagName === 'IMG') {
                        image.src = '/uploads/' + section.file_image_name;
                    } else {
                        image.style.backgroundImage = 'url(/uploads/' + section.file_image_name + ')';
                    }
                }
            }
        }
    });
});
</script>
@endif
