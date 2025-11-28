<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - KFK UTM</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Header -->
    <?php require_once __DIR__ . '/includes/header.php'; ?>

    <!-- Our Team Hero Section -->
    <section class="home-hero" style="padding: 60px 24px;">
        <div class="hero-content">
            <h1 class="hero-title" style="font-size: 42px; margin-bottom: 12px;">Our Team</h1>
            <p class="hero-subtitle" style="font-size: 16px; margin: 0;">
                Meet the passionate individuals who lead KFK and make our community thrive.<br>
                Each member brings unique skills and dedication to our shared mission.
            </p>
        </div>
    </section>

    <!-- Organization Chart Section -->
    <section style="padding: 50px 24px; background: #fff;">
        <div class="container">
            <h2
                style="text-align: center; font-size: 32px; color: var(--maroon); font-weight: 700; margin: 0 0 50px 0;">
                Organization Chart
            </h2>

            <!-- President (Top Level) -->
            <div style="display: flex; justify-content: center; margin-bottom: 40px;">
                <div style="text-align: center;">
                    <div>
                        <img src="assets/presiden.png" style="
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="font-weight: 600; font-size: 14px; color: #111827; margin-bottom: 4px;">Presiden</div>
                    <div style="font-size: 12px; color: #374151;">MUHAMMAD TAUFIQ BIN MOHD ZAID</div>
                </div>
            </div>


            <!-- other than president(Second Level) -->
            <div style="display: flex; justify-content: center; gap: 80px; margin-bottom: 10px; padding-right: 40px;">

                <div style="display: flex; justify-content: center; margin-bottom: 40px;">
                    <div style="text-align: center;">
                        <div>
                            <img src="assets/timbalan.png" style="
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                        </div>
                        <div style="font-weight: 600; font-size: 14px; color: #111827; margin-bottom: 4px;">Timbalan
                            Presiden</div>
                        <div style="font-size: 12px; color: #374151;">MUHAMMAD ALIF ZAKUAN BIN ABDUL RAJAK</div>
                    </div>

                </div>
                <div style="text-align: center;">
                    <div>
                        <img src="assets/setiausaha.png" style="
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="font-weight: 600; font-size: 14px; color: #111827; margin-bottom: 4px;">Setiausaha Agong
                    </div>
                    <div style="font-size: 12px; color: #374151;">NUR ZULAIKHA BINTI JALUDDIN</div>
                </div>

                <div style="text-align: center;">
                    <div>
                        <img src="assets/bendahari.png" style="
                    width: 120px;
                    height: 120px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="font-weight: 600; font-size: 14px; color: #111827; margin-bottom: 4px;">Bendahari
                        Kehormat
                    </div>
                    <div style="font-size: 12px; color: #374151;">ALDANISHA MUADZ BINTI MUZAFFAR</div>
                </div>

            </div>
        </div>
    </section>

    <!-- Member Details Section -->
    <section style="padding: 60px 24px; background: #f9fafb;">
        <div class="container">
            <h2
                style="text-align: center; font-size: 32px; color: var(--maroon); font-weight: 700; margin: 0 0 16px 0;">
                Member Details
            </h2>
            <p style="text-align: center; color: #6b7280; margin: 0 0 50px 0;">
                For inquiries, please feel free to reach out to any of our team members
            </p>

            <!-- Members Grid -->
            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; max-width: 1200px; margin: 0 auto;">

                <!-- Member Card 1 -->
                <div
                    style="background: #fff; border: 2px solid var(--maroon); border-radius: 12px; padding: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 2px 8px rgba(139,0,0,0.1);">
                    <div>
                        <img src="assets/e_perhubungan.png" style="
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="flex: 1;">
                        <div
                            style="background: var(--maroon); color: #fff; display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; margin-bottom: 8px;">
                            EXCO PERHUBUNGAN & KEBAJIKAN
                        </div>
                        <div style="font-weight: 600; font-size: 15px; color: #111827; margin-bottom: 8px;">Nur Syamimi
                            Balqis</div>
                        <div style="font-size: 13px; color: #374151; margin-bottom: 4px;">
                            <span style="display: inline-block; margin-right: 6px;">✉</span> syamimi@graduate.utm.my
                        </div>
                        <div style="font-size: 13px; color: #374151;">
                            <span style="display: inline-block; margin-right: 6px;">📞</span> 012-3452456
                        </div>
                    </div>
                </div>

                <!-- Member Card 2 -->
                <div
                    style="background: #fff; border: 2px solid var(--maroon); border-radius: 12px; padding: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 2px 8px rgba(139,0,0,0.1);">
                    <div>
                        <img src="assets/e_konvokesyen.png" style="
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="flex: 1;">
                        <div
                            style="background: var(--maroon); color: #fff; display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; margin-bottom: 8px;">
                            EXCO KONVOKESYEN
                        </div>
                        <div style="font-weight: 600; font-size: 15px; color: #111827; margin-bottom: 8px;">Fatin Najla
                        </div>
                        <div style="font-size: 12.5px; color: #374151; margin-bottom: 4px;">
                            <span style="display: inline-block; margin-right: 6px;">✉</span> fatinnajla@graduate.utm.my
                        </div>
                        <div style="font-size: 13px; color: #374151;">
                            <span style="display: inline-block; margin-right: 6px;">📞</span> 017-7462311
                        </div>
                    </div>
                </div>

                <!-- Member Card 3 -->
                <div
                    style="background: #fff; border: 2px solid var(--maroon); border-radius: 12px; padding: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 2px 8px rgba(139,0,0,0.1);">
                    <div>
                        <img src="assets/e_foto.png" style="
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="flex: 1;">
                        <div
                            style="background: var(--maroon); color: #fff; display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; margin-bottom: 8px;">
                            EXCO FOTO & VIDEO
                        </div>
                        <div style="font-weight: 600; font-size: 15px; color: #111827; margin-bottom: 8px;">Muhammad
                            Alif Aiman</div>
                        <div style="font-size: 13px; color: #374151; margin-bottom: 4px;">
                            <span style="display: inline-block; margin-right: 6px;">✉</span> alifaiman@graduate.utm.my
                        </div>
                        <div style="font-size: 13px; color: #374151;">
                            <span style="display: inline-block; margin-right: 6px;">📞</span> 011-2333284
                        </div>
                    </div>
                </div>

                <!-- Member Card 4 -->
                <div
                    style="background: #fff; border: 2px solid var(--maroon); border-radius: 12px; padding: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 2px 8px rgba(139,0,0,0.1);">
                       <div>
                        <img src="assets/e_usahawan.png" style="
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="flex: 1;">
                        <div
                            style="background: var(--maroon); color: #fff; display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; margin-bottom: 8px;">
                            EXCO USAHAWAN
                        </div>
                        <div style="font-weight: 600; font-size: 15px; color: #111827; margin-bottom: 8px;">Fatin
                            Syazana</div>
                        <div style="font-size: 12px; color: #374151; margin-bottom: 4px;">
                            <span style="display: inline-block; margin-right: 6px;">✉</span> fatinsyazan@graduate.utm.my
                        </div>
                        <div style="font-size: 13px; color: #374151;">
                            <span style="display: inline-block; margin-right: 6px;">📞</span> 019-2338641
                        </div>
                    </div>
                </div>

                <!-- Member Card 5 -->
                <div
                    style="background: #fff; border: 2px solid var(--maroon); border-radius: 12px; padding: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 2px 8px rgba(139,0,0,0.1);">
                    <div>
                        <img src="assets/e_alatan.png" style="
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="flex: 1;">
                        <div
                            style="background: var(--maroon); color: #fff; display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; margin-bottom: 8px;">
                            EXCO ALATAN
                        </div>
                        <div style="font-weight: 600; font-size: 15px; color: #111827; margin-bottom: 8px;">Muhammad
                            Alif Nabil</div>
                        <div style="font-size: 13px; color: #374151; margin-bottom: 4px;">
                            <span style="display: inline-block; margin-right: 6px;">✉</span> alifnabil@graduate.utm.my
                        </div>
                        <div style="font-size: 13px; color: #374151;">
                            <span style="display: inline-block; margin-right: 6px;">📞</span> 019-3468702
                        </div>
                    </div>
                </div>

                <!-- Member Card 6 -->
                <div
                    style="background: #fff; border: 2px solid var(--maroon); border-radius: 12px; padding: 24px; display: flex; align-items: center; gap: 20px; box-shadow: 0 2px 8px rgba(139,0,0,0.1);">
                     <div>
                        <img src="assets/e_multimedia.png" style="
                    width: 80px;
                    height: 80px;
                    border-radius: 50%;
                    object-fit: cover;
                    display: block;
                    margin: 0 auto 12px;
                        ">
                    </div>
                    <div style="flex: 1;">
                        <div
                            style="background: var(--maroon); color: #fff; display: inline-block; padding: 4px 12px; border-radius: 6px; font-size: 11px; font-weight: 600; margin-bottom: 8px;">
                            EXCO MULTIMEDIA & DOKUMENTASI
                        </div>
                        <div style="font-weight: 600; font-size: 15px; color: #111827; margin-bottom: 8px;">Nurul
                            Athirah Syafiqah</div>
                        <div style="font-size: 10.8px; color: #374151; margin-bottom: 4px;">
                            <span style="display: inline-block; margin-right: 6px;">✉</span> athirahsyafiqah@graduate.utm.my
                        </div>
                        <div style="font-size: 13px; color: #374151;">
                            <span style="display: inline-block; margin-right: 6px;">📞</span> 011-671953
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Image Carousel Section  -->
        <section style="padding: 60px 24px; background: #fff; margin-top: 80px;">
            <div class="container">
                <h2
                    style="text-align: center; font-size: 32px; color: var(--maroon); font-weight: 700; margin: 0 0 40px 0;">
                    Our Gallery
                </h2>

                <div style="max-width: 800px; margin: 0 auto; position: relative;"> <!-- img size seems like 774.4 x 544 -->
                    <!-- Carousel Container -->
                    <div id="carousel"
                        style="position: relative; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(139,0,0,0.2);">
                        <!-- Images -->
                        <img class="carousel-img active" src="assets/gallery1.png" alt="Gallery Image 1"
                            style="width: 100%; height: 500px; object-fit: cover; display: block;">
                        <img class="carousel-img" src="assets/gallery2.png" alt="Gallery Image 2"
                            style="width: 100%; height: 500px; object-fit: cover; display: none;">
                        <img class="carousel-img" src="assets/gallery3.png" alt="Gallery Image 3"
                            style="width: 100%; height: 500px; object-fit: cover; display: none;">
                        <img class="carousel-img" src="assets/gallery4.png" alt="Gallery Image 4"
                            style="width: 100%; height: 500px; object-fit: cover; display: none;">
                        <img class="carousel-img" src="assets/gallery5.png" alt="Gallery Image 5"
                            style="width: 100%; height: 500px; object-fit: cover; display: none;">
                    </div>

                    <!-- Left Arrow -->
                    <button onclick="changeImage(-1)"
                        style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); background: rgba(139,0,0,0.8); color: white; border: none; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 24px; display: flex; align-items: center; justify-content: center; transition: all 0.3s; z-index: 10;">
                        &#8249;
                    </button>

                    <!-- Right Arrow -->
                    <button onclick="changeImage(1)"
                        style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); background: rgba(139,0,0,0.8); color: white; border: none; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 24px; display: flex; align-items: center; justify-content: center; transition: all 0.3s; z-index: 10;">
                        &#8250;
                    </button>

                    <!-- Dots Indicator -->
                    <div style="text-align: center; margin-top: 20px;">
                        <span class="dot" onclick="currentImage(1)"
                            style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: var(--maroon); margin: 0 5px; cursor: pointer;"></span>
                        <span class="dot" onclick="currentImage(2)"
                            style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: #d1d5db; margin: 0 5px; cursor: pointer;"></span>
                        <span class="dot" onclick="currentImage(3)"
                            style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: #d1d5db; margin: 0 5px; cursor: pointer;"></span>
                        <span class="dot" onclick="currentImage(4)"
                            style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: #d1d5db; margin: 0 5px; cursor: pointer;"></span>
                        <span class="dot" onclick="currentImage(5)"
                            style="display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: #d1d5db; margin: 0 5px; cursor: pointer;"></span>
                    </div>
                </div>
            </div>
        </section>

        <style>
            button[onclick]:hover {
                background: rgba(139, 0, 0, 1) !important;
                transform: translateY(-50%) scale(1.1) !important;
            }

            .carousel-img {
                animation: fadeIn 0.5s;
            }

            @keyframes fadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }
        </style>

        <script>
            let currentIndex = 0;
            const images = document.querySelectorAll('.carousel-img');
            const dots = document.querySelectorAll('.dot');

            function changeImage(direction) {
                // Hide current image
                images[currentIndex].style.display = 'none';
                dots[currentIndex].style.background = '#d1d5db';

                // Calculate new index
                currentIndex += direction;

                // Loop around if at the end or beginning
                if (currentIndex >= images.length) {
                    currentIndex = 0;
                } else if (currentIndex < 0) {
                    currentIndex = images.length - 1;
                }

                // Show new image
                images[currentIndex].style.display = 'block';
                dots[currentIndex].style.background = 'var(--maroon)';
            }

            function currentImage(index) {
                // Hide current image
                images[currentIndex].style.display = 'none';
                dots[currentIndex].style.background = '#d1d5db';

                // Set new index (subtract 1 because index starts at 1 for user)
                currentIndex = index - 1;

                // Show new image
                images[currentIndex].style.display = 'block';
                dots[currentIndex].style.background = 'var(--maroon)';
            }

            //auto-rotation
            setInterval(() => {
                changeImage(1);
            }, 5000);

        </script>
    </section>

    <!-- Footer -->
    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>

</html>