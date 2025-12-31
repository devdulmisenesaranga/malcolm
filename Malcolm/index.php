<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link rel="icon" type="image/jpg" href="pic/malcolm.jpg">
    <link rel="stylesheet" href="malcolm.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script defer src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <title>MALCOLM LISMORE</title>
</head>

<body>

    <?php include 'mynavbar1.php' ?>

    <!-- hero section -->
    <div class="hero-bg d-flex flex-column flex-md-row justify-content-around align-items-center">
        <div class="text-white col-10 col-md-4">
            <span class="fs-1">Malcolm Lismore Photography</span><br />
            <span class="fs-5 text-white">Explore the beauty of the Scottish landscape and its wildlife through stunning photography</span><br />
                <button class="btn-warning px-5 mt-3">View Gallery</button>
        </div>

        <!-- slider -->
        <div>
            <div class="heroSlider swiper mySwiperHero">
                <div class="heroSlider swiper-wrapper mb-5 pb-5">
                    <div class="heroSlider swiper-slide">
                        <img src="pic/AB.jpg" />
                    </div>
                    <div class="heroSlider swiper-slide">
                        <img src="pic/BC.jpg" />
                    </div>
                    <div class="heroSlider swiper-slide">
                        <img src="pic/CD.jpg" />
                    </div>
                    <div class="heroSlider swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-4.jpg" />
                    </div>
                    <div class="heroSlider swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-5.jpg" />
                    </div>
                    <div class="heroSlider swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-6.jpg" />
                    </div>
                </div>

                <!-- <div class="swiper-pagination"></div> -->
            </div>
        </div>
    </div>


    <!-- about us -->
    <section>
        <div class="container text-center">
            <span class="fs-4">ABOUT MALCOLM LISMORE</span>

            <div class="d-flex flex-column flex-md-row justify-content-around align-items-center mt-2 mt-md-4">
                <img src="pic/mal.jpg" alt="malcolm_image" class="abt-img" />
                <div class="col-11 col-lg-5">
                    <p class="abt-content mt-4 mt-md-0">
                        Scotland's North West coast freelance photographer Malcolm Lismore draws most of his inspiration from the natural world. Malcolm's camera brings the unspoiled beauty of his surroundings to life. He specializes in capturing the untamed beauty of the rugged Scottish landscape, its wildlife, and coastal birds. He is a skilled landscape and wildlife photographer who also enjoys telling stories through his passion for telling them. He also brings his expertise to weddings, portraits, and special events. Malcolm's artistic ability allows him to capture fleeting moments and turn them into enduring treasures,
                        allowing viewers to fully experience the untainted beauty of Scotland's wilderness.
                    </p>
                    <button class="abt-btn btn-outline-warning px-5 p-2 text-white">View Gallery</button>
                </div>
            </div>
        </div>
    </section>


    <!-- gallery section -->
    <section>
        <div class="container text-center">
            <span class="fs-4">GALLERY SECTION</span>

            <div class="text-start">
                <span>Weddings</span>

                <div class="gallerySlider swiper mySwiperGallery mt-3">
                    <div class="gallerySlider swiper-wrapper">

                        <div class="gallerySlider swiper-slide">
                            <img src="pic/5.jpg" alt="gallery_photo">
                        </div>

                        <div class="gallerySlider swiper-slide">
                            <img src="pic/3.jpg" alt="gallery_photo">
                        </div>

                        <div class="gallerySlider swiper-slide">
                            <img src="pic/6.jpg" alt="gallery_photo">
                        </div>

                        <div class="gallerySlider swiper-slide">
                            <img src="pic/7.jpg" alt="gallery_photo">
                        </div>

                        <div class="gallerySlider swiper-slide">
                            <img src="pic/8.jpg" alt="gallery_photo">
                        </div>

                        <div class="gallerySlider swiper-slide">
                            <img src="pic/9.jpg" alt="gallery_photo">
                        </div>

                        
                        <div class="gallerySlider swiper-slide">
                            <img src="pic/11.jpg" alt="gallery_photo">
                        </div>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
            <hr />

            <div class="text-start">
                <span>Portrait</span>

                <div class="gallerySlider swiper mySwiperGallery mt-3">
                    <div class="gallerySlider swiper-wrapper">
                       
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/38.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/37.jpg" alt="gallery_photo">
                    </div>
                    
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/30.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/27.jpg" alt="gallery_photo">
                    </div>
                        
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/36.jpg" alt="gallery_photo">
                    </div>
    
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/34.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/31.jpg" alt="gallery_photo">
                    </div>

                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
            <hr />

            <div class="text-start">
                <span>Birthday</span>

                <div class="gallerySlider swiper mySwiperGallery mt-3">
                    <div class="gallerySlider swiper-wrapper">
                        
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/16.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/18.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/22.jpg" alt="gallery_photo">
                    </div>
                        
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/20.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/23.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/24.jpg" alt="gallery_photo">
                    </div>
                    
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/25.jpg" alt="gallery_photo">
                    </div>


                    </div>
                    <div class="swiper-pagination"></div>
                </div>
                <hr />

                <div class="text-start">
                    <span>Wildlife</span>

                    <div class="gallerySlider swiper mySwiperGallery mt-3">
                        <div class="gallerySlider swiper-wrapper">
                           
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/39.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/42.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/43.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/44.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/49.jpg" alt="gallery_photo">
                    </div>

                    <div class="gallerySlider swiper-slide">
                        <img src="pic/40.jpg" alt="gallery_photo">
                    </div>
                   
                    <div class="gallerySlider swiper-slide">
                        <img src="pic/45.jpg" alt="gallery_photo">
                    </div>

                    </div>
                    <div class="swiper-pagination"></div>
                    </div>

                </div>


            </div>
    </section>

    <!-- review section -->
    <section>
        <div class="container text-center">
            <span class="fs-4">CUSTOMER REVIEW</span>

            <div class="d-flex flex-column flex-md-row justify-content-around align-items-center mt-2 mt-md-4">
                
            </div>
        </div>
    </section>


    <?php include 'footer.php' ?>
</body>

</html>