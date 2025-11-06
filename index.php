<?php
        
    $page_title = 'Trang chủ - College';
    $body_class = 'index-page';
    include('includes/header.php');

    if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo '
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin: 20px;">
        ✅ <strong>Đăng ký thành công!</strong> Cảm ơn bạn đã hoàn tất hồ sơ.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
?>  

    <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

        <div class="hero-wrapper">
        <div class="container">
            <div class="row align-items-center">
            <div class="col-lg-6 hero-content" data-aos="fade-right" data-aos-delay="100">
                <h1>Truyền cảm hứng cho sự xuất sắc trong giáo dục</h1>
                <p>Chúng tôi cam kết cung cấp chương trình đào tạo chất lượng, môi trường học tập hiện đại và cơ hội phát triển nghề nghiệp cho sinh viên.</p>
                <div class="stats-row">
                <div class="stat-item">
                    <span class="stat-number">96%</span>
                    <span class="stat-label">Tỷ lệ có việc</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">12:1</span>
                    <span class="stat-label">Tỷ lệ SV / Giảng viên</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Chương trình</span>
                </div>
                </div>
                <div class="action-buttons">
                <a href="views/register_form.php" class="btn-primary">Bắt đầu hành trình</a>
                <a href="#" class="btn-secondary">Tham quan ảo</a>
                </div>
            </div>
            <div class="col-lg-6 hero-media" data-aos="zoom-in" data-aos-delay="200">
                <img src="assets/img/education/showcase-6.webp" alt="Giáo dục" class="img-fluid main-image">
                <div class="image-overlay">
                <div class="badge-accredited">
                    <i class="bi bi-patch-check-fill"></i>
                    <span>Chuẩn chất lượng</span>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>

        <div class="feature-cards-wrapper" data-aos="fade-up" data-aos-delay="300">
        <div class="container">
            <div class="row gy-4">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-book-fill"></i>
                </div>
                <div class="feature-content">
                    <h3>Chương trình giảng dạy đổi mới</h3>
                    <p>Thiết kế chương trình đáp ứng nhu cầu thị trường, cập nhật kiến thức thực tiễn và kỹ năng nghề nghiệp.</p>
                </div>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card active">
                <div class="feature-icon">
                    <i class="bi bi-laptop-fill"></i>
                </div>
                <div class="feature-content">
                    <h3>Cơ sở vật chất hiện đại</h3>
                    <p>Trang thiết bị phòng lab, thư viện và không gian học tập được đầu tư để hỗ trợ quá trình học tập.</p>
                </div>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                <div class="feature-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="feature-content">
                    <h3>Đội ngũ giảng viên chuyên gia</h3>
                    <p>Giảng viên giàu kinh nghiệm, kết hợp nghiên cứu và thực tiễn trong giảng dạy.</p>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>

        <div class="upcoming-event" data-aos="fade-up" data-aos-delay="400">
        <div class="container">
            <div class="event-content">
            <div class="event-date">
                <span class="day">15</span>
                <span class="month">THÁNG 3</span>
            </div>
            <div class="event-info">
                <h3>Ngày hội Tuyển sinh - Học kỳ Xuân</h3>
                <p>Tham gia để tham quan cơ sở, gặp gỡ giảng viên và tìm hiểu học bổng, chương trình đào tạo.</p>
            </div>
            <div class="event-action">
                <a href="#" class="btn-event">Đăng ký ngay</a>
                <span class="countdown">Bắt đầu trong 3 tuần</span>
            </div>
            </div>
        </div>
        </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
            <div class="about-content" data-aos="fade-up" data-aos-delay="200">
                <h3>Chúng tôi</h3>
                <h2>Giáo dục trí tuệ, truyền cảm hứng trái tim</h2>
                <p>Truyền thống đào tạo lâu đời, kết hợp sáng tạo và chuẩn mực quốc tế để phát triển toàn diện cho sinh viên.</p>

                <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                    <h4>1965</h4>
                    <p>Thành lập và bắt đầu sứ mệnh đào tạo thế hệ trẻ.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                    <h4>1982</h4>
                    <p>Mở rộng quy mô và phát triển chương trình học đa ngành.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                    <h4>1998</h4>
                    <p>Đầu tư cơ sở vật chất, nâng cao chất lượng giảng dạy và nghiên cứu.</p>
                    </div>
                </div>

                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                    <h4>2010</h4>
                    <p>Mở rộng hợp tác quốc tế và chương trình liên kết.</p>
                    </div>
                </div>
                </div>

            </div>
            </div>

            <div class="col-lg-6">
            <div class="about-image" data-aos="zoom-in" data-aos-delay="300">
                <img src="assets/img/education/campus-5.webp" alt="Khuôn viên trường" class="img-fluid rounded">

                <div class="mission-vision" data-aos="fade-up" data-aos-delay="400">
                <div class="mission">
                    <h3>Sứ mệnh</h3>
                    <p>Đào tạo nhân lực có năng lực chuyên môn cao, tư duy đổi mới và trách nhiệm xã hội.</p>
                </div>

                <div class="vision">
                    <h3>Tầm nhìn</h3>
                    <p>Trở thành cơ sở giáo dục hàng đầu khu vực với tầm nhìn quốc tế.</p>
                </div>
                </div>
            </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-lg-12">
            <div class="core-values" data-aos="fade-up" data-aos-delay="500">
                <h3 class="text-center mb-4">Giá trị cốt lõi</h3>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                <div class="col">
                    <div class="value-card">
                    <div class="value-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h4>Xuất sắc học thuật</h4>
                    <p>Cam kết nâng cao chất lượng đào tạo và nghiên cứu.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="value-card">
                    <div class="value-icon">
                        <i class="bi bi-people"></i>
                    </div>
                    <h4>Gắn kết cộng đồng</h4>
                    <p>Hợp tác với xã hội để tạo ra giá trị thực tiễn.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="value-card">
                    <div class="value-icon">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <h4>Đổi mới</h4>
                    <p>Khuyến khích sáng tạo trong giảng dạy và nghiên cứu.</p>
                    </div>
                </div>

                <div class="col">
                    <div class="value-card">
                    <div class="value-icon">
                        <i class="bi bi-globe"></i>
                    </div>
                    <h4>Tầm nhìn toàn cầu</h4>
                    <p>Đào tạo công dân toàn cầu có khả năng cạnh tranh quốc tế.</p>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>

        </div>
    </section><!-- /About Section -->

    <!-- Featured Programs Section -->
    <section id="featured-programs" class="featured-programs section">

        <div class="container section-title" data-aos="fade-up">
        <h2>Chương trình nổi bật</h2>
        <p>Các chương trình được thiết kế để đáp ứng nhu cầu nghề nghiệp và xu hướng thị trường.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">
            <div class="col-lg-6" data-aos="fade-right" data-aos-delay="100">
            <div class="program-banner">
                <div class="banner-image">
                <img src="assets/img/education/campus-3.webp" alt="Chương trình" class="img-fluid">
                <div class="banner-badge">
                    <span class="badge-text">Phổ biến</span>
                </div>
                </div>
                <div class="banner-info">
                <div class="program-header">
                    <h3>Kỹ thuật &amp; Công nghệ</h3>
                    <div class="program-stats">
                    <span><i class="bi bi-people-fill"></i> 450+ Sinh viên</span>
                    <span><i class="bi bi-award-fill"></i> 95% Tỷ lệ thành công</span>
                    </div>
                </div>
                <p>Chương trình đào tạo trang bị kiến thức chuyên sâu và kỹ năng thực hành cho ngành kỹ thuật hiện đại.</p>
                <div class="program-details">
                    <div class="detail-item">
                    <i class="bi bi-calendar-check"></i>
                    <span>Thời lượng: 4 Năm</span>
                    </div>
                    <div class="detail-item">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span>Bằng Cử nhân</span>
                    </div>
                </div>
                <a href="#" class="discover-btn">Tìm hiểu chương trình</a>
                </div>
            </div>
            </div>

            <div class="col-lg-6">
            <div class="programs-grid">
                <div class="row g-3">
                <div class="col-12" data-aos="fade-left" data-aos-delay="200">
                    <div class="program-item">
                    <div class="item-icon">
                        <img src="assets/img/education/education-4.webp" alt="Quản trị Kinh doanh" class="img-fluid">
                    </div>
                    <div class="item-content">
                        <h4>Quản trị Kinh doanh</h4>
                        <p>Chương trình phát triển kỹ năng lãnh đạo và quản lý doanh nghiệp.</p>
                        <div class="meta-info">
                        <span>3 Năm</span>
                        <span>Bằng Thạc sĩ</span>
                        </div>
                    </div>
                    <div class="item-arrow">
                        <i class="bi bi-arrow-right"></i>
                    </div>
                    </div>
                </div>

                <div class="col-12" data-aos="fade-left" data-aos-delay="300">
                    <div class="program-item">
                    <div class="item-icon">
                        <img src="assets/img/education/education-6.webp" alt="Tiếp thị số" class="img-fluid">
                    </div>
                    <div class="item-content">
                        <h4>Tiếp thị số</h4>
                        <p>Đào tạo chiến lược marketing trực tuyến, phân tích dữ liệu và thương mại điện tử.</p>
                        <div class="meta-info">
                        <span>2 Năm</span>
                        <span>Chứng chỉ</span>
                        </div>
                    </div>
                    <div class="item-arrow">
                        <i class="bi bi-arrow-right"></i>
                    </div>
                    </div>
                </div>

                <div class="col-12" data-aos="fade-left" data-aos-delay="400">
                    <div class="program-item">
                    <div class="item-icon">
                        <img src="assets/img/education/education-8.webp" alt="Khoa học sức khỏe" class="img-fluid">
                    </div>
                    <div class="item-content">
                        <h4>Khoa học sức khỏe</h4>
                        <p>Chuẩn bị chuyên môn và kỹ năng thực hành cho ngành y tế và sức khỏe cộng đồng.</p>
                        <div class="meta-info">
                        <span>5 Năm</span>
                        <span>Bằng Cử nhân</span>
                        </div>
                    </div>
                    <div class="item-arrow">
                        <i class="bi bi-arrow-right"></i>
                    </div>
                    </div>
                </div>

                <div class="col-12" data-aos="fade-left" data-aos-delay="500">
                    <div class="program-item">
                    <div class="item-icon">
                        <img src="assets/img/education/education-10.webp" alt="Nghệ thuật sáng tạo" class="img-fluid">
                    </div>
                    <div class="item-content">
                        <h4>Nghệ thuật sáng tạo</h4>
                        <p>Phát triển tư duy sáng tạo và kỹ năng thực hành trong các lĩnh vực nghệ thuật.</p>
                        <div class="meta-info">
                        <span>3 Năm</span>
                        <span>Bằng Cử nhân</span>
                        </div>
                    </div>
                    <div class="item-arrow">
                        <i class="bi bi-arrow-right"></i>
                    </div>
                    </div>
                </div>

                </div>
            </div>
            </div>

        </div>

        </div>
    </section><!-- /Featured Programs Section -->

    <!-- Students Life Block Section -->
    <section id="students-life-block" class="students-life-block section">

        <div class="container section-title" data-aos="fade-up">
        <h2>Cuộc sống sinh viên</h2>
        <p>Hoạt động ngoại khóa, câu lạc bộ và sự kiện tạo nên trải nghiệm sinh viên phong phú.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-5" data-aos="fade-right" data-aos-delay="200">
            <div class="hero-image-wrapper">
                <img src="assets/img/education/students-7.webp" alt="Cuộc sống sinh viên" class="img-fluid main-image">
                <div class="floating-card" data-aos="zoom-in" data-aos-delay="400">
                <div class="card-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="card-content">
                    <span class="card-number">2500+</span>
                    <span class="card-label">Sinh viên năng động</span>
                </div>
                </div>
            </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left" data-aos-delay="300">
            <div class="content-wrapper">
                <div class="section-badge" data-aos="fade-up" data-aos-delay="350">
                <span>Cuộc sống sinh viên</span>
                </div>
                <h2 data-aos="fade-up" data-aos-delay="400">Hoạt động và dịch vụ hỗ trợ sinh viên đa dạng</h2>
                <p class="lead-text" data-aos="fade-up" data-aos-delay="450">Môi trường học tập năng động với nhiều câu lạc bộ, hoạt động văn hóa và cơ hội tình nguyện.</p>

                <div class="info-grid" data-aos="fade-up" data-aos-delay="500">
                <div class="info-item">
                    <div class="info-icon">
                    <i class="bi bi-calendar-event"></i>
                    </div>
                    <div class="info-text">
                    <strong>Sự kiện quanh năm</strong>
                    <span>Hoạt động phong phú đáp ứng sở thích của sinh viên</span>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon">
                    <i class="bi bi-award"></i>
                    </div>
                    <div class="info-text">
                    <strong>Chương trình thành tích</strong>
                    <span>Ghi nhận và phát triển tài năng sinh viên</span>
                    </div>
                </div>
                </div>

                <div class="cta-section" data-aos="fade-up" data-aos-delay="600">
                <a href="student-activities.php" class="btn-primary">Tìm hiểu thêm</a>
                <a href="virtual-tour.php" class="btn-link">
                    <i class="bi bi-play-circle"></i>
                    <span>Tham quan ảo</span>
                </a>
                </div>
            </div>
            </div>
        </div>

        <div class="activities-showcase">
            <div class="row g-4">
            <div class="col-lg-8" data-aos="fade-right" data-aos-delay="200">
                <div class="featured-activity">
                <div class="activity-media">
                    <img src="assets/img/education/activities-2.webp" alt="Hoạt động tiêu biểu" class="img-fluid">
                    <div class="activity-overlay">
                    <div class="overlay-content">
                        <h4>Hoạt động sinh viên</h4>
                        <p>Các câu lạc bộ và dự án nghiên cứu cho sinh viên tham gia và phát triển kỹ năng.</p>
                        <a href="#" class="overlay-btn">
                        <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    </div>
                </div>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-left" data-aos-delay="300">
                <div class="activities-list">
                <div class="activity-item" data-aos="slide-up" data-aos-delay="350">
                    <div class="activity-thumb">
                    <img src="assets/img/education/activities-6.webp" alt="Dự án nghiên cứu" class="img-fluid">
                    </div>
                    <div class="activity-info">
                    <h6>Dự án nghiên cứu</h6>
                    <p>Các dự án hợp tác giữa sinh viên và giảng viên.</p>
                    </div>
                </div>

                <div class="activity-item" data-aos="slide-up" data-aos-delay="400">
                    <div class="activity-thumb">
                    <img src="assets/img/education/activities-1.webp" alt="Hoạt động cộng đồng" class="img-fluid">
                    </div>
                    <div class="activity-info">
                    <h6>Hoạt động cộng đồng</h6>
                    <p>Chương trình tình nguyện và sự kiện gắn kết xã hội.</p>
                    </div>
                </div>

                <div class="activity-item" data-aos="slide-up" data-aos-delay="450">
                    <div class="activity-thumb">
                    <img src="assets/img/education/activities-4.webp" alt="Phòng thí nghiệm đổi mới" class="img-fluid">
                    </div>
                    <div class="activity-info">
                    <h6>Phòng thí nghiệm đổi mới</h6>
                    <p>Không gian để thử nghiệm ý tưởng và khởi nghiệp.</p>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>

        </div>
    </section><!-- /Students Life Block Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

        <div class="container section-title" data-aos="fade-up">
        <h2>Lời nhận xét từ sinh viên</h2>
        <p>Ý kiến từ cựu sinh viên và học viên về trải nghiệm học tập tại trường.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="testimonial-slider swiper init-swiper">
            <script type="application/json" class="swiper-config">
            {
                "loop": true,
                "speed": 600,
                "autoplay": { "delay": 4000 },
                "slidesPerView": 1,
                "spaceBetween": 30,
                "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
                },
                "breakpoints": {
                "768": { "slidesPerView": 2 },
                "1200": { "slidesPerView": 3 }
                }
            }
            </script>

            <div class="swiper-wrapper">

            <div class="swiper-slide">
                <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="200">
                <div class="testimonial-header">
                    <img src="assets/img/person/person-f-12.webp" alt="Học viên" class="img-fluid" loading="lazy">
                    <div class="rating">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                </div>
                <div class="testimonial-body">
                    <p>Trường đã giúp tôi phát triển kỹ năng nghề nghiệp và tìm được công việc phù hợp sau khi tốt nghiệp.</p>
                </div>
                <div class="testimonial-footer">
                    <h5>Jessica Martinez</h5>
                    <span>UX Designer</span>
                    <div class="quote-icon"><i class="bi bi-chat-quote-fill"></i></div>
                </div>
                </div>
            </div>

            <div class="swiper-slide">
                <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="300">
                <div class="testimonial-header">
                    <img src="assets/img/person/person-m-8.webp" alt="Học viên" class="img-fluid" loading="lazy">
                    <div class="rating">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                </div>
                <div class="testimonial-body">
                    <p>Tôi đánh giá cao giảng viên và chương trình thực hành, giúp tôi tự tin khi bước vào môi trường làm việc.</p>
                </div>
                <div class="testimonial-footer">
                    <h5>David Rodriguez</h5>
                    <span>Software Engineer</span>
                    <div class="quote-icon"><i class="bi bi-chat-quote-fill"></i></div>
                </div>
                </div>
            </div>

            <div class="swiper-slide">
                <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="400">
                <div class="testimonial-header">
                    <img src="assets/img/person/person-f-6.webp" alt="Học viên" class="img-fluid" loading="lazy">
                    <div class="rating">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                </div>
                <div class="testimonial-body">
                    <p>Môi trường học tập thân thiện, nhiều hoạt động bổ ích cho sinh viên.</p>
                </div>
                <div class="testimonial-footer">
                    <h5>Amanda Wilson</h5>
                    <span>Creative Director</span>
                    <div class="quote-icon"><i class="bi bi-chat-quote-fill"></i></div>
                </div>
                </div>
            </div>

            <div class="swiper-slide">
                <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="500">
                <div class="testimonial-header">
                    <img src="assets/img/person/person-m-12.webp" alt="Học viên" class="img-fluid" loading="lazy">
                    <div class="rating">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                </div>
                <div class="testimonial-body">
                    <p>Tôi hài lòng với chương trình đào tạo và sự hỗ trợ từ nhà trường trong suốt quá trình học.</p>
                </div>
                <div class="testimonial-footer">
                    <h5>Ryan Thompson</h5>
                    <span>Business Analyst</span>
                    <div class="quote-icon"><i class="bi bi-chat-quote-fill"></i></div>
                </div>
                </div>
            </div>

            <div class="swiper-slide">
                <div class="testimonial-item" data-aos="zoom-in" data-aos-delay="600">
                <div class="testimonial-header">
                    <img src="assets/img/person/person-f-10.webp" alt="Học viên" class="img-fluid" loading="lazy">
                    <div class="rating">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                    </div>
                </div>
                <div class="testimonial-body">
                    <p>Học tập tại đây giúp tôi mở rộng mối quan hệ chuyên môn và phát triển sự nghiệp.</p>
                </div>
                <div class="testimonial-footer">
                    <h5>Rachel Chen</h5>
                    <span>Project Manager</span>
                    <div class="quote-icon"><i class="bi bi-chat-quote-fill"></i></div>
                </div>
                </div>
            </div>

            </div>

            <div class="swiper-navigation">
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            </div>

        </div>
        </div>
    </section><!-- /Testimonials Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
            <div class="intro-content" data-aos="fade-up" data-aos-delay="200">
                <h2 class="section-heading">Thay đổi cuộc sống bằng giáo dục chất lượng</h2>
                <p class="section-description">Chúng tôi cung cấp chương trình đào tạo toàn diện, hỗ trợ sinh viên phát triển cả về chuyên môn lẫn kỹ năng mềm.</p>
            </div>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="metric-card" data-aos="flip-left" data-aos-delay="300">
                <div class="metric-header">
                <div class="metric-icon-wrapper"><i class="bi bi-mortarboard-fill"></i></div>
                <div class="metric-value"><span data-purecounter-start="0" data-purecounter-end="87" data-purecounter-duration="1" class="purecounter"></span>%</div>
                </div>
                <div class="metric-info">
                <h4>Tỷ lệ thành công</h4>
                <p>Cựu sinh viên có việc làm trong 6 tháng</p>
                </div>
            </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="metric-card" data-aos="flip-left" data-aos-delay="400">
                <div class="metric-header">
                <div class="metric-icon-wrapper"><i class="bi bi-building"></i></div>
                <div class="metric-value"><span data-purecounter-start="0" data-purecounter-end="8" data-purecounter-duration="1" class="purecounter"></span></div>
                </div>
                <div class="metric-info">
                <h4>Địa điểm cơ sở</h4>
                <p>Phục vụ sinh viên trên toàn quốc</p>
                </div>
            </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="metric-card" data-aos="flip-left" data-aos-delay="500">
                <div class="metric-header">
                <div class="metric-icon-wrapper"><i class="bi bi-trophy-fill"></i></div>
                <div class="metric-value"><span data-purecounter-start="0" data-purecounter-end="250" data-purecounter-duration="1" class="purecounter"></span>+</div>
                </div>
                <div class="metric-info">
                <h4>Giải thưởng</h4>
                <p>Vinh danh về thành tích giáo dục và nghiên cứu</p>
                </div>
            </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="metric-card" data-aos="flip-left" data-aos-delay="600">
                <div class="metric-header">
                <div class="metric-icon-wrapper"><i class="bi bi-globe"></i></div>
                <div class="metric-value"><span data-purecounter-start="0" data-purecounter-end="65" data-purecounter-duration="1" class="purecounter"></span>+</div>
                </div>
                <div class="metric-info">
                <h4>Quốc gia đại diện</h4>
                <p>Đa dạng sinh viên quốc tế</p>
                </div>
            </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-lg-12">
            <div class="highlights-section" data-aos="fade-up" data-aos-delay="700">
                <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="highlights-content">
                    <h3 class="highlights-title">Xây dựng nhà lãnh đạo của ngày mai</h3>
                    <p class="highlights-text">Chương trình học tập và hỗ trợ sinh viên nhằm phát triển kỹ năng lãnh đạo, tư duy phản biện và khả năng thích nghi.</p>
                    <div class="highlights-features">
                        <div class="feature-item" data-aos="fade-right" data-aos-delay="800"><i class="bi bi-check-circle-fill"></i><span>Thiết kế chương trình sáng tạo</span></div>
                        <div class="feature-item" data-aos="fade-right" data-aos-delay="900"><i class="bi bi-check-circle-fill"></i><span>Giảng viên đẳng cấp quốc tế</span></div>
                        <div class="feature-item" data-aos="fade-right" data-aos-delay="1000"><i class="bi bi-check-circle-fill"></i><span>Hệ thống hỗ trợ sinh viên toàn diện</span></div>
                    </div>
                    <div class="highlights-cta">
                        <a href="#" class="cta-btn primary">Khám phá chương trình</a>
                        <a href="#" class="cta-btn secondary">Tải brochure</a>
                    </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="highlights-gallery">
                    <div class="gallery-grid">
                        <div class="gallery-item large" data-aos="zoom-in" data-aos-delay="800">
                        <img src="assets/img/education/campus-3.webp" alt="Khuôn viên hiện đại" class="img-fluid" loading="lazy">
                        <div class="gallery-overlay"><h5>Khuôn viên hiện đại</h5></div>
                        </div>
                        <div class="gallery-item small" data-aos="zoom-in" data-aos-delay="900">
                        <img src="assets/img/education/students-5.webp" alt="Sinh viên" class="img-fluid" loading="lazy">
                        <div class="gallery-overlay"><h6>Cuộc sống sinh viên</h6></div>
                        </div>
                        <div class="gallery-item small" data-aos="zoom-in" data-aos-delay="1000">
                        <img src="assets/img/education/teacher-7.webp" alt="Giảng viên" class="img-fluid" loading="lazy">
                        <div class="gallery-overlay"><h6>Giảng viên chuyên gia</h6></div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>

        </div>
    </section><!-- /Stats Section -->

    <!-- Recent News Section -->
    <section id="recent-news" class="recent-news section">

        <div class="container section-title" data-aos="fade-up">
        <h2>Tin tức mới</h2>
        <p>Cập nhật hoạt động, thông báo và thành tựu của trường.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

            <div class="col-xl-6" data-aos="fade-up" data-aos-delay="100">
            <article class="post-item d-flex">
                <div class="post-img">
                <img src="assets/img/blog/blog-post-1.webp" alt="Bài viết" class="img-fluid" loading="lazy">
                </div>
                <div class="post-content flex-grow-1">
                <a href="#" class="category">Thiết kế</a>
                <h2 class="post-title"><a href="#">Khám phá xu hướng thiết kế hiện đại</a></h2>
                <p class="post-description">Bài viết chia sẻ về các xu hướng thiết kế giao diện và trải nghiệm người dùng.</p>
                <div class="post-meta">
                    <div class="post-author">
                    <img src="assets/img/person/person-f-12.webp" alt="Tác giả" class="img-fluid">
                    <span class="author-name">Lina Chen</span>
                    </div>
                    <span class="post-date">15 Tháng 3, 2025</span>
                </div>
                </div>
            </article>
            </div>

            <div class="col-xl-6" data-aos="fade-up" data-aos-delay="200">
            <article class="post-item d-flex">
                <div class="post-img">
                <img src="assets/img/blog/blog-post-2.webp" alt="Bài viết" class="img-fluid" loading="lazy">
                </div>
                <div class="post-content flex-grow-1">
                <a href="#" class="category">Sản phẩm</a>
                <h2 class="post-title"><a href="#">Ứng dụng ý tưởng thành sản phẩm</a></h2>
                <p class="post-description">Chia sẻ quá trình phát triển sản phẩm từ ý tưởng đến thực nghiệm.</p>
                <div class="post-meta">
                    <div class="post-author">
                    <img src="assets/img/person/person-f-13.webp" alt="Tác giả" class="img-fluid">
                    <span class="author-name">Sofia Rodriguez</span>
                    </div>
                    <span class="post-date">22 Tháng 4, 2025</span>
                </div>
                </div>
            </article>
            </div>

            <div class="col-xl-6" data-aos="fade-up" data-aos-delay="300">
            <article class="post-item d-flex">
                <div class="post-img">
                <img src="assets/img/blog/blog-post-3.webp" alt="Bài viết" class="img-fluid" loading="lazy">
                </div>
                <div class="post-content flex-grow-1">
                <a href="#" class="category">Kỹ thuật phần mềm</a>
                <h2 class="post-title"><a href="#">Xu hướng phát triển phần mềm hiện nay</a></h2>
                <p class="post-description">Bàn về các công nghệ và phương pháp phát triển phần mềm đang thịnh hành.</p>
                <div class="post-meta">
                    <div class="post-author">
                    <img src="assets/img/person/person-m-10.webp" alt="Tác giả" class="img-fluid">
                    <span class="author-name">Lucas Thompson</span>
                    </div>
                    <span class="post-date">8 Tháng 5, 2025</span>
                </div>
                </div>
            </article>
            </div>

            <div class="col-xl-6" data-aos="fade-up" data-aos-delay="400">
            <article class="post-item d-flex">
                <div class="post-img">
                <img src="assets/img/blog/blog-post-4.webp" alt="Bài viết" class="img-fluid" loading="lazy">
                </div>
                <div class="post-content flex-grow-1">
                <a href="#" class="category">Sáng tạo</a>
                <h2 class="post-title"><a href="#">Sáng tạo trong giáo dục</a></h2>
                <p class="post-description">Những sáng kiến thúc đẩy đổi mới trong giảng dạy và học tập.</p>
                <div class="post-meta">
                    <div class="post-author">
                    <img src="assets/img/person/person-f-14.webp" alt="Tác giả" class="img-fluid">
                    <span class="author-name">Emma Patel</span>
                    </div>
                    <span class="post-date">30 Tháng 6, 2025</span>
                </div>
                </div>
            </article>
            </div>

        </div>
        </div>
    </section><!-- /Recent News Section -->

    <!-- Events Section -->
    <section id="events" class="events section">

        <div class="container section-title" data-aos="fade-up">
        <h2>Sự kiện</h2>
        <p>Thông tin về các hội thảo, cuộc thi và hoạt động học thuật.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="event-item">
                <div class="event-image">
                <img src="assets/img/education/events-3.webp" alt="Hội thảo" class="img-fluid">
                <div class="event-date-overlay"><span class="date">MAR<br>18</span></div>
                </div>
                <div class="event-details">
                <div class="event-category">
                    <span class="badge academic">Học thuật</span>
                    <span class="event-time">14:00</span>
                </div>
                <h3>Hội thảo Toán học nâng cao</h3>
                <p>Sự kiện chuyên môn dành cho sinh viên và giảng viên quan tâm đến nghiên cứu toán học.</p>
                <div class="event-info">
                    <div class="info-row"><i class="bi bi-geo-alt"></i><span>Phòng 205, Tòa Nhà Khoa học</span></div>
                    <div class="info-row"><i class="bi bi-people"></i><span>25 Người tham dự</span></div>
                </div>
                <div class="event-footer">
                    <a href="#" class="register-btn">Đăng ký ngay</a>
                    <div class="event-share"><i class="bi bi-share"></i><i class="bi bi-heart"></i></div>
                </div>
                </div>
            </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="event-item">
                <div class="event-image">
                <img src="assets/img/education/events-5.webp" alt="Giải đấu" class="img-fluid">
                <div class="event-date-overlay"><span class="date">APR<br>05</span></div>
                </div>
                <div class="event-details">
                <div class="event-category">
                    <span class="badge sports">Thể thao</span>
                    <span class="event-time">09:00</span>
                </div>
                <h3>Giải bóng rổ liên trường</h3>
                <p>Giải đấu thể thao tạo sân chơi cho các đội và sinh viên yêu thể thao.</p>
                <div class="event-info">
                    <div class="info-row"><i class="bi bi-geo-alt"></i><span>Sân vận động Thể thao</span></div>
                    <div class="info-row"><i class="bi bi-people"></i><span>8 Đội</span></div>
                </div>
                <div class="event-footer">
                    <a href="#" class="register-btn">Đăng ký ngay</a>
                    <div class="event-share"><i class="bi bi-share"></i><i class="bi bi-heart"></i></div>
                </div>
                </div>
            </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="event-item">
                <div class="event-image">
                <img src="assets/img/education/events-7.webp" alt="Triển lãm" class="img-fluid">
                <div class="event-date-overlay"><span class="date">APR<br>12</span></div>
                </div>
                <div class="event-details">
                <div class="event-category">
                    <span class="badge arts">Nghệ thuật</span>
                    <span class="event-time">18:00</span>
                </div>
                <h3>Triển lãm nghệ thuật sinh viên</h3>
                <p>Trưng bày các tác phẩm sáng tạo của sinh viên chuyên ngành nghệ thuật.</p>
                <div class="event-info">
                    <div class="info-row"><i class="bi bi-geo-alt"></i><span>Phòng Triển lãm, Tầng 1</span></div>
                    <div class="info-row"><i class="bi bi-people"></i><span>Miễn phí tham dự</span></div>
                </div>
                <div class="event-footer">
                    <a href="#" class="register-btn">Đăng ký ngay</a>
                    <div class="event-share"><i class="bi bi-share"></i><i class="bi bi-heart"></i></div>
                </div>
                </div>
            </div>
            </div>

            <!-- tiếp các mục sự kiện khác giữ nguyên cấu trúc, chỉ thay văn bản tương tự -->

        </div>

        <div class="events-navigation" data-aos="fade-up" data-aos-delay="500">
            <div class="row align-items-center">
            <div class="col-md-8">
                <div class="filter-tabs">
                <button class="filter-tab active" data-filter="all">Tất cả sự kiện</button>
                <button class="filter-tab" data-filter="academic">Học thuật</button>
                <button class="filter-tab" data-filter="sports">Thể thao</button>
                <button class="filter-tab" data-filter="arts">Nghệ thuật</button>
                <button class="filter-tab" data-filter="community">Cộng đồng</button>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <a href="#" class="view-calendar-btn">
                <i class="bi bi-calendar3"></i>
                Xem lịch
                </a>
            </div>
            </div>
        </div>

        </div>
    </section><!-- /Events Section -->

    </main>

    <?php include('includes/footer.php'); ?>