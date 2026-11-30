<?php
/*
 Template Name: PU Tours
*/
get_header();

?>


<!-- Hero Section -->
<section class="pu-tours-hero-section text-center position-relative d-flex flex-column">
  <div class="pu-tours-hero-bg position-absolute w-100 h-100"></div>

  <div class="container pt-5 pb-2 order-1 pu-tours-hero-container">
    <!-- Badge -->
    <div class="mb-4 pt-4">
      <span class="badge rounded-pill bg-white text-dark py-2 px-4 shadow-sm pu-tours-custom-badge">Practical
        Learning Tours 2026-27</span>
    </div>

    <!-- Heading -->
    <h1 class="pu-tours-hero-title mb-4">Experience the Industry While You Study</h1>

    <!-- Subheading -->
    <p class="pu-tours-hero-subtitle mb-4 mx-auto px-3">
      Parul University takes students beyond classroom theory and into working laboratories, boardrooms,
      hospitals, project sites, courtrooms and factory floors, with faculty-led access to named experts and
      leading organizations.
    </p>

  </div>

  <div class="pu-tours-page-hero-buttons-container order-3 order-md-2 mb-md-1 mt-4 mt-md-0 z-3">
    <div class="container d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3">
      <button type="button" id="browse-tours-btn" class="btn pu-tours-btn-primary rounded-pill py-3 px-5 shadow">Browse
        all 27 tours</button>
      <button type="button" id="meet-leaders-btn"
        class="btn pu-tours-btn-outline rounded-pill py-3 px-5 shadow-sm bg-white">Meet the leaders</button>

    </div>
  </div>

  <!-- 3D Video Showcase & Carousel Stage -->
  <section
    class="pu-tours-page-video-showcase-section position-relative w-100 mt-2 d-flex justify-content-center align-items-end order-2 order-md-3"
    aria-label="Tour Video Showcase" id="puToursShowcase">
    <div
      class="pu-tours-page-video-cards-stage position-relative w-100 mw-100 d-flex justify-content-center align-items-end mx-auto overflow-hidden"
      id="puToursStage">

      <!-- Left Edge Fade Gradient -->
      <div class="pu-tours-page-edge-gradient-overlay pu-tours-page-edge-gradient-left" aria-hidden="true"></div>

      <!-- Tilted Left Side Card (0 space from left screen edge, tilted inward) -->
      <div class="pu-tours-page-side-card pu-tours-page-side-card-left" id="sideCardLeft" role="button" tabindex="0"
        title="Click to view previous tour">
        <div class="pu-tours-page-side-card-slider" id="sideCardLeftSlider">
          <div class="pu-tours-page-side-card-face"
            style="background-image: url('https://img.youtube.com/vi/f4RvTWOn7M4/maxresdefault.jpg');">
          </div>
        </div>
      </div>

      <!-- Central Device Container -->
      <div class="pu-tours-page-device-center-wrapper" id="deviceCenterWrapper">

        <!-- Desktop MacBook Frame Device -->
        <div class="pu-tours-page-macbook-device-container" id="macbookDevice">
          <!-- Frame Overlay SVG Layer -->
          <div class="pu-tours-page-macbook-frame-overlay" aria-hidden="true"></div>

          <!-- Close Video Button -->
          <button type="button" class="pu-tours-page-btn-close-video" id="closeVideoDesktop"
            aria-label="Close Video"><svg width="14" height="14" viewBox="0 0 14 14" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M1 1L13 13M1 13L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"></path>
            </svg></button>

          <!-- Inner Screen Content -->
          <div
            class="pu-tours-page-macbook-screen-content position-absolute top-0 start-0 w-100 h-100 overflow-hidden bg-black d-flex align-items-center justify-content-center"
            id="desktopScreenContent">

<div class="pu-tours-page-screen-slider" id="desktopScreenSlider">
  <!-- Video Thumbnail View (Default) -->
  <div class="pu-tours-page-video-thumbnail-view" id="desktopThumbnail"
    style="background-image: url('https://img.youtube.com/vi/DtT3Vvx4Jm0/maxresdefault.jpg');">

    <!-- Play Button Circle with SVG -->
    <div class="pu-tours-page-play-btn-circle" id="playButtonDesktop" role="button"
      aria-label="Play Tour Video">
      <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M23.4487 18.8018L48.9087 33.5011L23.4487 48.2004L23.4487 18.8018Z" fill="white"></path>
      </svg>
    </div>
  </div>
</div>

            <!-- Embedded YouTube Video Iframe -->
            <iframe id="desktopIframe" class="pu-tours-page-youtube-iframe-player" src=""
              title="Parul University Practical Learning Tour Video"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              referrerpolicy="strict-origin-when-cross-origin" allowfullscreen="">
            </iframe>

          </div>
        </div>

        <!-- Mobile Phone Frame Device (Displayed on Mobile Screen Sizes) -->
        <div class="pu-tours-page-mobile-device-container" id="mobileDevice">
          <!-- Mobile Frame Overlay SVG -->
          <div class="pu-tours-page-mobile-frame-overlay" aria-hidden="true"></div>

          <!-- Close Video Mobile -->
          <button type="button" class="pu-tours-page-btn-close-video" id="closeVideoMobile"
            aria-label="Close Video"><svg width="14" height="14" viewBox="0 0 14 14" fill="none"
              xmlns="http://www.w3.org/2000/svg">
              <path d="M1 1L13 13M1 13L13 1" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round"></path>
            </svg></button>

          <!-- Mobile Screen Content -->
          <div
            class="pu-tours-page-mobile-screen-content position-absolute top-0 start-0 w-100 h-100 overflow-hidden bg-black"
            id="mobileScreenContent">

            <div class="pu-tours-page-screen-slider" id="mobileScreenSlider">
              <!-- Mobile Thumbnail View -->
              <div class="pu-tours-page-mobile-thumbnail-view" id="mobileThumbnail"
                style="background-image: url('https://img.youtube.com/vi/DtT3Vvx4Jm0/maxresdefault.jpg');">

                <!-- Mobile Play Button (Smaller on phone) -->
                <div class="pu-tours-page-play-btn-circle pu-tours-page-play-btn-mobile" id="playButtonMobile"
                  role="button" aria-label="Play Tour Video">
                  <svg width="40" height="40" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M23.4487 18.8018L48.9087 33.5011L23.4487 48.2004L23.4487 18.8018Z" fill="white"></path>
                  </svg>
                </div>
              </div>
            </div>

            <!-- Embedded YouTube Video Iframe Mobile -->
            <iframe id="mobileIframe" class="pu-tours-page-mobile-youtube-player" src=""
              title="Parul University Mobile Tour Video"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              referrerpolicy="strict-origin-when-cross-origin" allowfullscreen="">
            </iframe>

          </div>
        </div>

      </div>

      <!-- Tilted Right Side Card (0 space from right screen edge, tilted inward) -->
      <div class="pu-tours-page-side-card pu-tours-page-side-card-right" id="sideCardRight" role="button" tabindex="0"
        title="Click to view next tour">
        <div class="pu-tours-page-side-card-slider" id="sideCardRightSlider">
          <div class="pu-tours-page-side-card-face"
            style="background-image: url('https://img.youtube.com/vi/urZTpngOKMU/maxresdefault.jpg');">
          </div>
        </div>
      </div>

      <!-- Right Edge Fade Gradient -->
      <div class="pu-tours-page-edge-gradient-overlay pu-tours-page-edge-gradient-right" aria-hidden="true"></div>



    </div>
  </section>

  <!-- Bottom Banner -->
  <div class="pu-tours-bottom-banner w-100 py-5 text-center order-4 z-3 position-relative">
    <div class="container">
      <p class="mb-0">
        <strong>Also searched as:</strong> From industrial visits and industry exposure to hands-on and experiential learning, Parul University’s Practical Learning Tours offer students structured, documented real-world learning experiences throughout the academic year.
      </p>
    </div>
  </div>
</section>



<!-- Highlights Section -->
<section class="pu-tours-highlights-section py-5 bg-white">
  <div class="container">
    <p class="text-center mb-4 pu-tours-highlights-desc">
      <span class="pu-tours-text-pink fw-bold">See It.</span> Hear It. Experience It.
    </p>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 justify-content-center">

      <div class="col">
        <div class="pu-tours-highlight-card h-100">
          <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/documentation-faculty-learning.svg"
            alt="University icon" class="pu-tours-highlight-icon">
          <span class="pu-tours-highlight-title"><span class="pu-tours-text-pink fw-semibold">100%</span> university
            sponsored</span>
        </div>
      </div>

      <div class="col">
        <div class="pu-tours-highlight-card h-100">
          <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/documentation-university-sponsored.svg"
            alt="Faculty icon" class="pu-tours-highlight-icon">
          <span class="pu-tours-highlight-title"><span class="pu-tours-text-pink fw-semibold">Faculty-led</span>
            learning journeys</span>
        </div>
      </div>

      <div class="col">
        <div class="pu-tours-highlight-card h-100">
          <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/documentation-review-roundups.svg"
            alt="Tour films icon" class="pu-tours-highlight-icon">
          <span class="pu-tours-highlight-title"><span class="pu-tours-text-pink fw-semibold">36</span> public tour
            films</span>
        </div>
      </div>

      <div class="col">
        <div class="pu-tours-highlight-card h-100">
          <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/documentation-public-tour-films.svg"
            alt="Review icon" class="pu-tours-highlight-icon">
          <span class="pu-tours-highlight-title"><span class="pu-tours-text-pink fw-semibold">10</span> review
            roundups</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Student Mobility Stats Bar -->
<section class="student-mobility-stats-section">
  <div class="container">
    <div class="student-mobility-stats-bar">



      <div class="student-mobility-stat-item">
        <span class="student-mobility-stat-num">350+</span>
        <span class="student-mobility-stat-text">Leaders and experts <br>met</span>
      </div>

      <div class="student-mobility-stat-dot"></div>

      <div class="student-mobility-stat-item">
        <span class="student-mobility-stat-num">12+</span>
        <span class="student-mobility-stat-text">Cities across <br>India</span>
      </div>

      <div class="student-mobility-stat-dot"></div>

      <div class="student-mobility-stat-item">
        <span class="student-mobility-stat-num">27</span>
        <span class="student-mobility-stat-text">Tours in one <br>academic year</span>
      </div>

      <div class="student-mobility-stat-dot"></div>

      <div class="student-mobility-stat-item">
        <span class="student-mobility-stat-num">270+</span>
        <span class="student-mobility-stat-text">Leading <br>Organizations</span>
      </div>

    </div>
  </div>
</section>


<!-- What is a Practical Learning Tour Section -->
<section class="pu-tours-what-is-section py-5 bg-white">
  <div class="container">
    <div class="row">
      <div class="col-12 mb-4">
        <h3 class="pu-tours-what-is-kicker mb-2">The direct answer</h3>
        <h2 class="pu-tours-what-is-title mb-4">What is a <span class="pu-tours-text-gradient-pink">Practical Learning
            Tour?</span></h2>
        <p class="pu-tours-what-is-desc mb-4">
          A <strong>Practical Learning Tour</strong> is a fully sponsored, faculty-led learning experience that places
          students inside working organizations and professional environments. Students observe real operations, meet
          named practitioners and return with documented <strong>real industry experience</strong>, not just classroom
          notes.
        </p>
      </div>
    </div>

    <!-- Cards Grid -->
    <div class="row row-cols-1 row-cols-md-2 g-4 pu-tours-what-is-slider">

      <!-- Card 1 -->
      <div class="col">
        <div class="pu-tours-what-is-card p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <span class="pu-tours-what-is-number">01</span>
            <h4 class="pu-tours-what-is-card-title mb-0 ms-3 pu-tours-text-gradient-pink">Discipline-matched access
            </h4>
          </div>
          <p class="pu-tours-what-is-card-text mb-0">
            Pharmacy students enter biopharma labs, engineers visit live sites, and law students learn inside legal
            and corporate environments.
          </p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col">
        <div class="pu-tours-what-is-card p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <span class="pu-tours-what-is-number">02</span>
            <h4 class="pu-tours-what-is-card-title mb-0 ms-3 pu-tours-text-gradient-pink">Named professional
              interaction</h4>
          </div>
          <p class="pu-tours-what-is-card-text mb-0">
            Sessions are tied to real people, roles and organizations, giving students a professional network they can
            identify.
          </p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col">
        <div class="pu-tours-what-is-card p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <span class="pu-tours-what-is-number">03</span>
            <h4 class="pu-tours-what-is-card-title mb-0 ms-3 pu-tours-text-gradient-pink">Multiple learning
              environments</h4>
          </div>
          <p class="pu-tours-what-is-card-text mb-0">
            A tour can span companies, research centres, public bodies, hospitals, studios, courtrooms and project
            sites in one city.
          </p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col">
        <div class="pu-tours-what-is-card p-4 h-100">
          <div class="d-flex align-items-center mb-3">
            <span class="pu-tours-what-is-number">04</span>
            <h4 class="pu-tours-what-is-card-title mb-0 ms-3 pu-tours-text-gradient-pink">Public evidence</h4>
          </div>
          <p class="pu-tours-what-is-card-text mb-0">
            Films, tour stories and student review roundups make the experience visible, verifiable and useful beyond
            the trip.
          </p>
        </div>
      </div>

    </div>
    <!-- Dots container for mobile slider -->
    <div class="pu-tours-what-is-dots-container text-center mt-4 d-md-none"></div>
  </div>
</section>


<!-- Why it matters Section -->
<section class="pu-tours-why-it-matters-section py-5 position-relative overflow-hidden">
  <div class="container">
    <div class="row mb-4">
      <div class="col-12 col-lg-10">
        <h3 class="pu-tours-why-kicker mb-2">Why it matters</h3>
        <h2 class="pu-tours-why-title mb-4">
          What students gain that a <span class="pu-tours-text-gradient-pink">classroom cannot simulate.</span>
        </h2>
        <p class="pu-tours-why-desc">
          The value is not a decorative credential. It is the real experience, people, context and judgement students
          build before entering the industry.
        </p>
      </div>
    </div>
  </div>

  <!-- Slick Slider Carousel -->
  <div class="container">
    <div class="pu-tours-why-slider">

      <!-- Slide 1 -->
      <div class="pu-tours-why-slide">
        <div class="pu-tours-why-card">
          <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/student-gains-industry-experience.webp"
            alt="Real Industry Experience" class="pu-tours-why-card-img">
          <div class="pu-tours-why-card-overlay"></div>
          <div class="pu-tours-why-card-content">
            <div class="d-flex justify-content-end mb-auto">
              <span class="pu-tours-why-card-number">01</span>
            </div>
            <div>
              <span class="pu-tours-why-card-badge">Real</span>
              <h4 class="pu-tours-why-card-title">Real Industry Experience</h4>
              <p class="pu-tours-why-card-text">Step inside active labs, trading floors, factories, hospitals,
                studios, courtrooms and boardrooms. Students see how work actually moves, where decisions are made and
                how professional standards operate.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="pu-tours-why-slide">
        <div class="pu-tours-why-card">
          <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/student-gains-understanding.webp"
            alt="Professional Networking" class="pu-tours-why-card-img">
          <div class="pu-tours-why-card-overlay"></div>
          <div class="pu-tours-why-card-content">
            <div class="d-flex justify-content-end mb-auto">
              <span class="pu-tours-why-card-number">02</span>
            </div>
            <div>
              <span class="pu-tours-why-card-badge">Meet</span>
              <h4 class="pu-tours-why-card-title">Professional Networking Opportunities</h4>
              <p class="pu-tours-why-card-text">Meet CXOs, scientists, policymakers, founders, practitioners and
                domain experts in person. The result is a network built through specific conversations rather than
                anonymous attendance.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="pu-tours-why-slide">
        <div class="pu-tours-why-card">
          <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/student-gains-specialization.webp"
            alt="Specialization" class="pu-tours-why-card-img">
          <div class="pu-tours-why-card-overlay"></div>
          <div class="pu-tours-why-card-content">
            <div class="d-flex justify-content-end mb-auto">
              <span class="pu-tours-why-card-number">03</span>
            </div>
            <div>
              <span class="pu-tours-why-card-badge">Choose</span>
              <h4 class="pu-tours-why-card-title">Clarity on Your Specialization</h4>
              <p class="pu-tours-why-card-text">Seeing a specialization from the inside helps students understand the
                work, pace, expectations and career paths before making a high-stakes academic or professional choice.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 4 -->
      <div class="pu-tours-why-slide">
        <div class="pu-tours-why-card">
          <img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/student-gains-professional-networking.webp"
            alt="Industry Expectations" class="pu-tours-why-card-img">
          <div class="pu-tours-why-card-overlay"></div>
          <div class="pu-tours-why-card-content">
            <div class="d-flex justify-content-end mb-auto">
              <span class="pu-tours-why-card-number">04</span>
            </div>
            <div>
              <span class="pu-tours-why-card-badge">Build</span>
              <h4 class="pu-tours-why-card-title">Understand Industry Expectations</h4>
              <p class="pu-tours-why-card-text">Students hear directly from employers about what organizations need,
                how teams collaborate, and problems the industry is trying to solve before graduating.</p>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- Custom Arrows & Progress bar -->
    <div class="container mt-4 pt-2 px-0">
      <div class="d-flex align-items-center justify-content-between">
        <div class="pu-tours-why-progress-container flex-grow-1 me-4">
          <div class="pu-tours-why-progress-bar" id="whyProgressBar" style="width: 25%;"></div>
        </div>
        <div class="pu-tours-why-arrows d-flex gap-4">
          <button type="button" class="pu-tours-why-prev" aria-label="Previous"><svg width="12" height="20"
              viewBox="0 0 12 20" fill="none">
              <path d="M10 18L2 10L10 2" stroke="#0F0445" stroke-width="3" stroke-linecap="round"
                stroke-linejoin="round"></path>
            </svg></button>
          <button type="button" class="pu-tours-why-next" aria-label="Next"><svg width="12" height="20"
              viewBox="0 0 12 20" fill="none">
              <path d="M2 18L10 10L2 2" stroke="#0F0445" stroke-width="3" stroke-linecap="round"
                stroke-linejoin="round"></path>
            </svg></button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Process Section -->
<section class="pu-tours-process-section">
  <div class="container">
    <div class="row g-4 pu-tours-process-slider">

      <!-- Step 1 -->
      <div class="col-12 col-md-4">
        <div class="pu-tours-process-card">
          <div class="pu-tours-process-badge mb-3">Step 1 · Match</div>
          <h4 class="pu-tours-process-title pu-tours-text-gradient-pink mb-3">Your faculty maps the<br>learning.</h4>
          <p class="pu-tours-process-desc mb-0">The tour is aligned to a discipline, specialization or cross-faculty
            leadership theme.</p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-12 col-md-4">
        <div class="pu-tours-process-card">
          <div class="pu-tours-process-badge mb-3">Step 2 · Immerse</div>
          <h4 class="pu-tours-process-title pu-tours-text-gradient-pink mb-3">The university<br>organizes the access.
          </h4>
          <p class="pu-tours-process-desc mb-0">Travel, stay, faculty guidance and professional sessions are
            coordinated as a structured learning journey.</p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-12 col-md-4">
        <div class="pu-tours-process-card">
          <div class="pu-tours-process-badge mb-3">Step 3 · Document</div>
          <h4 class="pu-tours-process-title pu-tours-text-gradient-pink mb-3">The experience<br>becomes evidence.</h4>
          <p class="pu-tours-process-desc mb-0">Official films, stories and student reflections preserve the people,
            places and lessons from the tour.</p>
        </div>
      </div>

    </div>
    <!-- Dots container for mobile slider -->
    <div class="pu-tours-process-dots-container text-center mt-4 d-md-none"></div>
  </div>
</section>


<!-- Evidence Directory Section -->
<section id="evidence-directory" class="pu-tours-evidence-section py-5 bg-white">
  <div class="container">

    <!-- Section Header -->
    <div class="row mb-4">
      <div class="col-12 col-lg-10">
        <h3 class="pu-tours-evidence-kicker mb-2">The evidence directory</h3>
        <h2 class="pu-tours-evidence-title mb-4">
          All 27 Practical Learning and Leadership Tours, <span class="pu-tours-text-gradient-pink">searchable by
            proof.</span>
        </h2>
        <p class="pu-tours-evidence-desc">
          Every card names the faculty, city, experts, leading organizations and available public evidence. Use the
          filters to find the exposure relevant to your program.
        </p>
      </div>
    </div>

    <!-- Filters Bar -->
    <div class="pu-tours-filters-bar mb-5 d-flex flex-wrap align-items-center gap-3">
      <div class="pu-tours-search-wrapper flex-grow-1">
        <svg class="pu-tours-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666"
          stroke-width="2">
          <circle cx="11" cy="11" r="8"></circle>
          <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" id="tour-search" class="pu-tours-search-input form-control"
          placeholder="Search Google, Mumbai, pharmacy, aviation...">
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button class="btn pu-tours-filter-btn active" data-filter="all">ALL 27</button>
        <button class="btn pu-tours-filter-btn" data-filter="practical">Practical Learning</button>
        <button class="btn pu-tours-filter-btn" data-filter="leadership">Leadership</button>
      </div>
      <div class="pu-tours-filter-dropdown">
        <select id="faculty-filter" class="form-select pu-tours-faculty-select shadow-none">
          <option value="all">All faculties</option>
          <option value="agriculture">Agriculture</option>
          <option value="applied sciences">Applied Sciences</option>
          <option value="architecture">Architecture</option>
          <option value="aviation">Aviation</option>
          <option value="ayurved">Ayurved</option>
          <option value="commerce">Commerce</option>
          <option value="cross-faculty">Cross-faculty</option>
          <option value="defence">Defence</option>
          <option value="design">Design</option>
          <option value="engineering">Engineering</option>
          <option value="engineering &amp; it">Engineering &amp; IT</option>
          <option value="homoeopathy">Homoeopathy</option>
          <option value="hotel management">Hotel Management</option>
          <option value="law">Law</option>
          <option value="liberal arts">Liberal Arts</option>
          <option value="management">Management</option>
          <option value="medicine">Medicine</option>
          <option value="nursing">Nursing</option>
          <option value="pharmacy">Pharmacy</option>
          <option value="physiotherapy">Physiotherapy</option>
          <option value="public admin">Public Admin</option>
          <option value="public health">Public Health</option>
          <option value="social work">Social Work</option>
        </select>
      </div>
    </div>

    <div class="pu-tours-evidence-cards-container" id="pu-tours-evidence-cards-container">

      <!-- Tour Card 1 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="pharmacy"
        data-search="practical learning tour pharmacy biopharma tour hyderabad aug 2025 csir-iict hetero labs national institute of animal biotechnology university of hyderabad">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div
            class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Aug 2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Biopharma Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">17 experts</span>
              <span class="pu-tours-evidence-pill-small">11 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/qgwYHRYR_400x400.jpg" alt="Google">
              </div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Hetero_New_Logo-Colour-Transparent.png"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/19714_357845_11813_image.jpg"
                  alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-4.png" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Pharmacy</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/ohHWfQSGcBs" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/30-students-10-institutions-and-4-epic-days-in-hyderabad-parul-universitys-students-explored-at-csir-iict-hetero-labs-niab-cdfd-piramal-immunologicals-ikp-knowledge-park-and-3-biotec/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/ohHWfQSGcBs"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 2 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="engineering"
        data-search="practical learning tour engineering civil engineering tour mumbai sep 2025 saifee burhani upliftment trust cidco afcons nhai">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Sep 2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Civil Engineering Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">12 experts</span>
              <span class="pu-tours-evidence-pill-small">9 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-5-2.jpg" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-5-2.png" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-2.jpg" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Xiq2sTTivructc6h8ql2-2.png"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Engineering</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/VA7HUBBZ2N4" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/28-passionate-students-9-sessions-4-days-in-mumbai-parul-universitys-civil-engineering-students-explored-at-cidco-afcons-bullet-train-tunnel-project-iit-bombay-nhai-ar-hafeez-contract/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/VA7HUBBZ2N4"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 3 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="social work"
        data-search="practical learning tour social work social work tour mumbai sep 2025 the mother and child welfare society dignity foundation teach for india nirmala niketan college">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Sep 2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Social Work Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">10 experts</span>
              <span class="pu-tours-evidence-pill-small">9 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/3e00638efbe0923537da671b82a4d301-2.jpg"
                  alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-7-2.png" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-8-2.png" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/nnchsLogo_bg_removed-2.png-2.png"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Social Work</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/-uxPmi6Z1tY" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/10-sessions-9-institutions-mumbai-what-parul-university-social-work-students-learned-at-social-work-leadership-tour/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/-uxPmi6Z1tY"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 4 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="applied sciences"
        data-search="practical learning tour applied sciences science &amp; biotech tour bangalore sep 2025 dr. reddyâ€™s laboratories mestastop solutions ikp eden park guest at string bio azim premji university">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Sep 2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Science &amp; Biotech Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">12 experts</span>
              <span class="pu-tours-evidence-pill-small">12 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-9-2.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-7-2.jpg" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-8-2.jpg" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-9-2.jpg" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Applied Sciences</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://www.youtube.com/watch?v=DtT3Vvx4Jm0" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>

              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/DtT3Vvx4Jm0"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 5 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="engineering"
        data-search="practical learning tour engineering automobile &amp; robotics tour chennai oct 2025 iitm iit madras research park daimler fanuc">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Oct 2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Automobile &amp; Robotics Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">13 experts</span>
              <span class="pu-tours-evidence-pill-small">10 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-11-1.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/FANUC-Logo.wine_-1-scaled.png"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-2-1.jpg" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/MsheSvMF_400x400-1.jpg"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Engineering</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/5g8eCEHeZKM" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/from-the-royal-enfield-ceo-to-the-mercedes-benz-cio-to-fanuc-robotics-to-niot-deep-sea-technology-what-parul-university-engineering-students-learned-at-the-automobile-and-robotics-tour/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/5g8eCEHeZKM"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 6 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="management"
        data-search="leadership tour management business leadership tour bangalore oct 2025 angel one alstom global finance centres ather applied materials">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Oct
                2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Business Leadership Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">13 experts</span>
              <span class="pu-tours-evidence-pill-small">13 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-12-1.png" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Birla-logo-1.png" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-13-1.png" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Management</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/urZTpngOKMU" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/9-students-of-parul-university-received-a-full-fledged-sponsored-trip-to-industry-leadership-programme-in-bangalore/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/urZTpngOKMU"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 7 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="cross-faculty"
        data-search="leadership tour cross-faculty leadership tour hyderabad oct 2025 birla science centre iith niloufer cafe dr. reddy's lab">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Oct
                2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Leadership Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">11 experts</span>
              <span class="pu-tours-evidence-pill-small">11 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-9-2.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-14-1.png" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Birla-logo-1.png" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-13-1.png" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Cross-faculty</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/--wnoCFaGrA" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/parul-university-iimun-hyderabad-leadership-tour-complete-guide-to-11-sessions-10-students-on-100-percent-scholarship-and-every-speaker-from-drdo-to-saina-nehwal/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/--wnoCFaGrA"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 8 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="public admin"
        data-search="leadership tour public admin civil services tour delhi nov 2025 nexus of good foundation south block , old parliament building, delhi sardar bhavan, delhi south block, old parliamentary building.">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Nov
                2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Civil Services Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">14 experts</span>
              <span class="pu-tours-evidence-pill-small">8 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/cropped-LogoTM-768x246-2.jpg"
                  alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-15-1.png" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-10-1.jpg" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/10_11_17_062101_spccm-1.jpg"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Public Admin</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/f4RvTWOn7M4" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/16-sessions-16-senior-officials-delhi-what-parul-university-students-learned-at-civil-services-tour-south-block-niti-aayog/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/f4RvTWOn7M4"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 9 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="homoeopathy"
        data-search="practical learning tour homoeopathy homeopathy tour kolkata dec 2025 calcutta homoeopathic medical college and hospital hahnemann academy of homoeopathy international homoeo research pvt ltd bengal academy of applied homoeopathy">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Dec 2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Homeopathy Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">10 experts</span>
              <span class="pu-tours-evidence-pill-small">10 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/unnamed-1.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/international-logo-1.webp"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Metropolitan_Homoeopathic_Medical_College_And_Hospital_Golden_Jublee_Logo-1.webp"
                  alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Bengal_Homoeopathic_Medical_College_and_Hospital_Logo-1.png"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Homoeopathy</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="#" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/4-days-in-kolkata-the-hub-of-homoeopathy-what-parul-university-bhms-students-learnt-at-nih-dacrri-research-labs-calcutta-homoeopathic-medical-college-a-5-generation-banerjee-protocol-clinic-and/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/urZTpngOKMU"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 10 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="engineering &amp; it"
        data-search="leadership tour engineering &amp; it ai &amp; tech tour bangalore dec 2025 bigbasket google ibm iisc bangalore">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Dec
                2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">AI &amp; Tech Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">10 experts</span>
              <span class="pu-tours-evidence-pill-small">10 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/bigbasket-logo-png_seeklogo-409312-1.png"
                  alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Google__G__logo.svg-1-scaled.webp"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/ibm-logo-png-transparent-svg-vector-bie-supply-3-1.png"
                  alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/IISc_Master_Seal_Black-1.jpg"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Engineering &amp; IT</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/cl2LwPBkQbA" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/10-sessions-10-companies-bangalore-what-parul-university-students-at-google-cloud-ibm-iisc-trellix-razorpay-redbus-bigbasket-sap-phonepe-and-societe-generale-on-the-ai-tech-tour/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/cl2LwPBkQbA"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 11 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="cross-faculty"
        data-search="leadership tour cross-faculty leadership tour mumbai dec 2025 dr. sabyasachi mukherjee india's international movement to unite nations (i.i.m.u.n.) headquarter angel one limited indusind bank">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Dec
                2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Leadership Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">15 experts</span>
              <span class="pu-tours-evidence-pill-small">10 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/IISc_Master_Seal_Black-2.jpg"
                  alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-11-1.jpg" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/AngelOne_logo-1.png" alt="NSE">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Cross-faculty</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/P_gd-g92HFM" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/25-plus-leaders-from-the-former-chief-justice-of-india-to-the-infosys-co-founder-to-the-chief-of-naval-staff-what-parul-university-students-learned-at-the-mumbai-leadership-tour-about-media-finance/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/P_gd-g92HFM"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 12 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="ayurved"
        data-search="practical learning tour ayurved ayurveda tour haridwar dec 2025 university of patanjali patanjali ayurveda college hotel vrindavan moksha ayurveda hospital">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Dec 2025</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Ayurveda Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">9 experts</span>
              <span class="pu-tours-evidence-pill-small">7 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-12-1.jpg" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-13-1.jpg" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-16-1.png" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/University_of_Patanjali_Logo-1.png"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Ayurved</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="#" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/7-sessions-6-institutions-haridwar-what-parul-university-ayurveda-students-saw-at-patanjali-university-moksha-ayurveda-hospital-quadra-medical-institute-ayurveda-kumbh-and-a-pharmaceutical-manu/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/Cy4rIpjHlH8"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 13 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="commerce"
        data-search="leadership tour commerce economics &amp; finance tour mumbai jan 2026 godrej capital national stock exchange national bank for financing infrastructure and development. nabfid experian">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Jan
                2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Economics &amp; Finance Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">14 experts</span>
              <span class="pu-tours-evidence-pill-small">14 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/1675833048958-1.jpg" alt="Google">
              </div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/mynse-portfolio-management-software-500x500-2.webp"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-15-1.jpg" alt="NSE"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Commerce</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/HehMDAz0pBg" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/17-sessions-17-financial-institutions-what-parul-universitys-economics-students-learned-at-these-world-level-institutions-rbi-sebi-nse-nsdl-morgan-stanley-npci-pwc-cibil/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/HehMDAz0pBg"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 14 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="aviation"
        data-search="practical learning tour aviation aviation tour bangalore jan 2026 indian institute of management bangalore star air worldwide flight service (wfs) collins aerospace">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Jan 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Aviation Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">15 experts</span>
              <span class="pu-tours-evidence-pill-small">12 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-17-1.jpg" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-16-1.jpg" alt="IBM"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Aviation</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/tum7c45TIcQ" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/from-collins-aerospace-to-dgca-to-cae-to-bial-what-parul-universitys-aviation-students-experienced-at-the-bangalore-aviation-tour/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/tum7c45TIcQ"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 15 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="agriculture"
        data-search="practical learning tour agriculture agriculture tour punjab jan 2026 punjab agricultural university chandigarh, punjab water and soil conservation of punjab, chandigarh, punjab punjab state farmer's &amp; farm workers chandigarh, punjab">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Jan 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Agriculture Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">9 experts</span>
              <span class="pu-tours-evidence-pill-small">11 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-1.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-10-1.png" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/practical-learning-tours-nse.svg"
                  alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-26.jpg" alt="Organization">
              </div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/4c545dde354b1c996c0d4042b2e2e1.webp"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Agriculture</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="#" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/11-sessions-from-pauau-soil-science-to-icar-ciphet-post-harvest-engineering-to-verka-dairy-cooperatives-to-punjab-remote-sensing-centre-what-parul-university-agriculture-students-learned-about-soil/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/75mkemYOtcU"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 16 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="physiotherapy"
        data-search="practical learning tour physiotherapy physiotherapy tour mumbai feb 2026 bombay hospital asian cancer institute cumballa hill hospital jaslok hospital and research centre theracure personalized care clinic">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Feb 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Physiotherapy Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">16 experts</span>
              <span class="pu-tours-evidence-pill-small">14 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-24.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-25.png" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-28.jpg" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-27.jpg" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Physiotherapy</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="#" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/12-sessions-across-mumbais-top-hospitals-a-cancer-surgeon-who-called-physiotherapy-one-of-the-most-vital-sciences-a-30-year-bombay-hospital-veteran-and-a-parkinsons-walking-machine-at-iit-bomba/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/7OlwbVLLAbI"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 17 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="cross-faculty"
        data-search="leadership tour cross-faculty leadership tour mumbai feb 2026 jiostar natural diamond council jindal trust aditya birla carbon">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Feb
                2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Leadership Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">11 experts</span>
              <span class="pu-tours-evidence-pill-small">11 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/JioStar_2025.svg" alt="Google">
              </div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-26-1.jpg" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-10-2.png" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-2.png" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Cross-faculty</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/P_gd-g92HFM" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>

              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/P_gd-g92HFM"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 18 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="liberal arts"
        data-search="practical learning tour liberal arts writers' tour mumbai feb 2026 iict jaico publishing national gallery of modern art">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Feb 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Writers' Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">18 experts</span>
              <span class="pu-tours-evidence-pill-small">10 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-26-2.jpg" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-3.png" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-27-1.jpg" alt="NSE"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Liberal Arts</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/h1H5NBIiRcA" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/16-speakers-4-days-11-venues-across-mumbai-what-parul-universitys-writers-tour-actually-looked-like-from-the-inside/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/h1H5NBIiRcA"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 19 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="cross-faculty"
        data-search="leadership tour cross-faculty leadership tour delhi feb 2026 pepsico prime minister museum bharatiya bcci">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Feb
                2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Leadership Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">13 experts</span>
              <span class="pu-tours-evidence-pill-small">9 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Board_of_Control_for_Cricket_in_India_Logo_2024.svg-scaled.webp"
                  alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/PepsiCo-Logo-1-scaled.png"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-27-2.jpg" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Emblem_of_India_with_transparent_background.png"
                  alt="Organization"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Cross-faculty</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/7OlwbVLLAbI" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/15-leaders-from-the-rbi-governor-to-pepsicos-cfo-to-google-indias-head-what-parul-university-students-learned-at-the-delhi-leadership-tour-about-failure-resilience-diplomacy-and-what-actually/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/7OlwbVLLAbI"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 20 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="medicine"
        data-search="practical learning tour medicine medicine tour pune feb 2026 cdac - centre for advanced development and computing cipla palliative care and training centre onco life care centre - talegaon pune pune municipal corporation">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Feb 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Medicine Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">18 experts</span>
              <span class="pu-tours-evidence-pill-small">10 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-27-3.jpg" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/oncholife-logo.webp" alt="IBM">
              </div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-4.png" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/sddefault.jpg" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Medicine</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="#" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/9-sessions-across-pune-a-palliative-care-director-who-said-only-40-percent-of-diseases-are-curable-a-hospital-built-by-8-doctors-who-learned-for-one-year-before-starting-robotic-surgery-where-patie/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/kwSSr-eUis8"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 21 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="law"
        data-search="leadership tour law law tour mumbai mar 2026 agama law associates jsw steel little &amp; co. iimun hq, mumbai">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Mar
                2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Law Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">16 experts</span>
              <span class="pu-tours-evidence-pill-small">14 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/1631394035789.jpg" alt="Google">
              </div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Indian_International_MUN_logo.png"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-5.png" alt="NSE"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Law</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/jv2_dqg1wss" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/what-parul-university-law-students-heard-during-the-law-tour-mumbai-that-no-classroom-could-have-taught-them/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/jv2_dqg1wss"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 22 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="architecture"
        data-search="practical learning tour architecture architecture tour delhi mar 2026 school of planning and architecture , delhi national institute of urban affairs (niua) design forum international (dfi) afcons">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Mar 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Architecture Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">12 experts</span>
              <span class="pu-tours-evidence-pill-small">12 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-10-3.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/afcons-infrastructure-logo-png_seeklogo-660187.png"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-25-1.png" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-24-1.png" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Architecture</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/7xUxQtHXXbs" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/architecture-tour-delhi-2026-how-parul-institute-of-architecture-students-met-11-speakers-across-4-days/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/7xUxQtHXXbs"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 23 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="nursing"
        data-search="practical learning tour nursing nursing tour mangalore mar 2026 yenepoya nursing college and hospital a.j. hospital and research center indian red cross society (dakshina kannada) father muller college of nursing">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Mar 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Nursing Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">10 experts</span>
              <span class="pu-tours-evidence-pill-small">11 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-6.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/logo20251006444.png" alt="IBM">
              </div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-26-5.jpg" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-10-4.png" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Nursing</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="#" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/11-institutions-11-sessions-mangalore-and-udupi-what-parul-university-nursing-students-learned-at-nursing-tour-to-mangalore/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/JDvKTHLaAbs"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 24 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="defence"
        data-search="practical learning tour defence armed forces tour jamnagar feb 2026 ins valsura air force station armed force station">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Feb 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Armed Forces Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">10 experts</span>
              <span class="pu-tours-evidence-pill-small">3 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Logo_of_the_Indian_Armed_Forces.svg"
                  alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-26-6.jpg" alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-7.png" alt="NSE"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Defence</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="#" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/ins-valsura-air-force-station-jamnagar-and-the-indian-army-ak-630-naval-gun-sukhoi-su-30mki-quantum-physics-in-defence-regimental-heritage-and-arsenal-training-what-parul-university-students-l/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/f4RvTWOn7M4"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 25 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="design"
        data-search="leadership tour design design tour mumbai mar 2026 i.i.m.u.n. office milaaya embroideries kapadia associates office abha narain labah associates">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Mar
                2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Design Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">12 experts</span>
              <span class="pu-tours-evidence-pill-small">10 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/logo-137-1774337320089.webp"
                  alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/hfq1R1owdRZpBg46XXUv7wb6tk.webp"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Indian_International_MUN_logo.png"
                  alt="NSE"></div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Design</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/kwSSr-eUis8" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>
                <a href="https://www.paruluniversity.ac.in/blog/parul-institute-of-designs-mumbai-industry-tour-at-iimun-2026-three-days-twelve-design-leaders-and-a-field-education-in-how-indias-creative-industries-actually-work/"
                  target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-story d-flex align-items-center gap-1">Story <svg width="20" height="20"
                    viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
                    <path d="M7 17l9.2-9.2M17 17V7H7"></path>
                  </svg></a>
              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/kwSSr-eUis8"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 26 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="leadership" data-faculty="hotel management"
        data-search="leadership tour hotel management hospitality tour jaipur &amp; udaipur apr 2026 oberoi rajvilas fairmont havana cafe jai mahal palace">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Leadership Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Apr
                2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Hospitality Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">14 experts</span>
              <span class="pu-tours-evidence-pill-small">13 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-26-7.jpg" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/fairmont-logo-png_seeklogo-51678.png"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Havana.3221756a.png" alt="NSE">
              </div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-8.png" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Hotel Management</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/CiCRchYqzss" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>

              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/CiCRchYqzss"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Tour Card 27 -->
      <div class="pu-tours-evidence-card mb-5 tour-card" data-type="practical" data-faculty="public health"
        data-search="practical learning tour public health public health tour delhi mar 2026 rgcirc (rajiv gandhi cancer institute &amp; research centre) apollo hospital indraprastha vmmc safdarjung hospital venu eye institute">
        <div class="row g-0 h-100">
          <!-- Card Left Content -->
          <div class="col-12 col-lg-6 d-flex flex-column p-4 p-lg-5 pu-tours-evidence-card-content">
            <div class="d-flex justify-content-between align-items-start mb-4">
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Practical Learning Tour</span>
              <span class="pu-tours-evidence-pill pu-tours-evidence-pill-light">Mar 2026</span>
            </div>

            <h3 class="pu-tours-evidence-card-title mb-4">Public Health Tour</h3>

            <div class="d-flex gap-2 mb-4">
              <span class="pu-tours-evidence-pill-small">13 experts</span>
              <span class="pu-tours-evidence-pill-small">13 Leading Organizations</span>
            </div>

            <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mb-4 mb-lg-auto">
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-6-9.png" alt="Google"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/daeb8af6-c64e-4001-805d-68d9ad1ec034.png"
                  alt="IBM"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-26-8.jpg" alt="NSE"></div>
              <div class="pu-tours-logo-box "><img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-27-4.jpg" alt="Organization">
              </div>
            </div>

            <div
              class="d-flex align-items-center justify-content-between mt-lg-5 pt-3 border-top border-light border-opacity-25">
              <span class="pu-tours-evidence-faculty text-white">Public Health</span>
              <div class="d-flex gap-3 pu-tours-evidence-faculty-flim">
                <a href="https://youtu.be/56HeZBci5nc" target="_blank" rel="noopener noreferrer"
                  class="btn pu-tours-btn-film d-flex align-items-center gap-1">
                  <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M8 5v14l11-7z"></path>
                  </svg> Film
                </a>

              </div>
            </div>
          </div>

          <!-- Card Right Video -->
          <div class="col-12 col-lg-6 p-4">
            <div class="pu-tours-evidence-video-wrapper h-100">
              <iframe width="100%" height="100%" data-src="https://www.youtube.com/embed/56HeZBci5nc"
                title="YouTube video player" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen=""></iframe>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="text-center mt-5" id="view-all-tours-container">
      <button class="btn pu-tours-browse-all-btn px-5 py-3" id="view-all-tours-btn">Browse all 27 tours</button>
    </div>

  </div>
</section>


<!-- Careers Section -->
<section class="pu-tours-careers-section py-5">
  <div class="container py-lg-5">
    <div class="row mb-5">
      <div class="col-12 col-lg-10">
        <span class="pu-tours-eyebrow pu-tours-careers-eyebrow d-block mb-3">Parul University Careers</span>
        <h2 class="pu-tours-careers-title mb-4">
          Connecting students with leading organizations and <span class="pu-tours-text-gradient-purple">the people
            who shape them.</span>
        </h2>
        <p class="pu-tours-careers-desc">
          Practical Learning Tours create a bridge between academic learning, professional networks, future-ready
          skill development and clearer career decisions.
        </p>
      </div>
    </div>

    <div class="row g-4 mb-3 pu-tours-career-slider">
      <!-- Card 1 -->
      <div class="col-12 col-md-6 pu-tours-career-slide">
        <div class="pu-tours-career-card h-100">
          <h3 class="pu-tours-career-card-title">Access to Leading Organizations</h3>
          <p class="pu-tours-career-card-text">Students enter 270+ companies, research centres, hospitals, public
            bodies, studios and professional workplaces, from Google and IBM to the National Stock Exchange, CSIR-IICT
            and Royal Enfield.</p>
          <div class="pu-tours-evidence-logos d-flex flex-wrap gap-2 mt-4">
            <div class="pu-tours-logo-box pu-tours-logo-box-bordered"><img
                src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/practical-learning-tours-google.svg"
                alt="Google"></div>
            <div class="pu-tours-logo-box pu-tours-logo-box-bordered"><img
                src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/practical-learning-tours-ibm.svg"
                alt="IBM"></div>
            <div class="pu-tours-logo-box pu-tours-logo-box-bordered"><img
                src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/practical-learning-tours-nse.svg"
                alt="NSE"></div>
            <div class="pu-tours-logo-box pu-tours-logo-box-bordered"><img
                src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/practical-learning-tours-organization.svg"
                alt="Organization"></div>
          </div>
        </div>
      </div>
      <!-- Card 2 -->
      <div class="col-12 col-md-6 pu-tours-career-slide">
        <div class="pu-tours-career-card h-100">
          <h3 class="pu-tours-career-card-title">Professional Networking Opportunities</h3>
          <p class="pu-tours-career-card-text">Each interaction is attached to a real name, designation and
            organization. Students leave with a more legible professional network and a stronger understanding of how
            leaders think.</p>
          <div class="d-flex gap-4 mt-4">
            <div class="pu-tours-career-stats-box">
              <div class="pu-tours-career-stat-number">350+</div>
              <div class="pu-tours-career-stat-label">Leaders and experts</div>
            </div>
            <div class="pu-tours-career-stats-box">
              <div class="pu-tours-career-stat-number">27</div>
              <div class="pu-tours-career-stat-label">Documented tours</div>
            </div>
          </div>
        </div>
      </div>
      <!-- Card 3 -->
      <div class="col-12 col-md-6 pu-tours-career-slide">
        <div class="pu-tours-career-card h-100">
          <h3 class="pu-tours-career-card-title">Future-ready Skill Development</h3>
          <p class="pu-tours-career-card-text">Observing real work environments strengthens professional
            communication, critical thinking, domain awareness, leadership exposure and the ability to connect theory
            with operational reality.</p>
          <div class="d-flex flex-wrap gap-2 mt-4">
            <span class="pu-tours-career-pill">Critical thinking</span>
            <span class="pu-tours-career-pill">Industry awareness</span>
            <span class="pu-tours-career-pill">Domain depth</span>
            <span class="pu-tours-career-pill">Professional communication</span>
            <span class="pu-tours-career-pill">Leadership exposure</span>
          </div>
        </div>
      </div>
      <!-- Card 4 -->
      <div class="col-12 col-md-6 pu-tours-career-slide">
        <div class="pu-tours-career-card h-100">
          <h3 class="pu-tours-career-card-title">Top-10 Leadership Spotlight</h3>
          <p class="pu-tours-career-card-text">Ten standout industry and national leaders are highlighted below by
            name, designation and the tour film in which the interaction was documented. The spotlight is selected
            from the wider network of 350+ leaders and experts.</p>
          <div class="d-flex flex-wrap gap-2 mt-4">
            <span class="pu-tours-career-pill">Named leaders</span>
            <span class="pu-tours-career-pill">Role-at-tour context</span>
            <span class="pu-tours-career-pill">Official YouTube film</span>
            <span class="pu-tours-career-pill">Official story</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Dots Container for Mobile Slider -->
    <div class="pu-tours-career-dots-container mt-2 mb-4 d-flex justify-content-center d-md-none"></div>

    <div>
      <a href="#leadership-spotlight" class="btn pu-tours-career-yellow-btn px-4 py-2">See the Top-10 leadership
        spotlight</a>
    </div>
  </div>
</section>



<!-- Leadership Spotlight Section -->
<section id="leadership-spotlight" class="pu-tours-leadership-section">
  <div class="container pu-tours-leadership-container">
    <div class="mb-5">
      <p class="pu-tours-eyebrow pu-tours-leadership-eyebrow">Known faces, named on screen</p>
      <h2 class="pu-tours-main-title pu-tours-leadership-main-title">
        10 standout leaders. Names, designations and <span class="pu-tours-text-gradient-purple">the film to prove
          it.</span>
      </h2>
      <p class="pu-tours-leadership-subtitle">
        The visual uses each official tour-film thumbnail, while the cards list the leaders and roles shown in the
        linked tour coverage.
      </p>
    </div>

    <div class="pu-tours-leadership-slider">

      <!-- Card 1 -->
      <div class="pu-tours-leadership-slide">
        <div class="pu-tours-leadership-card">
          <div class="pu-tours-leadership-img-wrapper">
            <img src="https://img.youtube.com/vi/P_gd-g92HFM/maxresdefault.jpg" alt="Mumbai Leadership Tour"
              class="pu-tours-leadership-img">
            <div class="pu-tours-leadership-img-overlay"></div>
            <span class="pu-tours-official-tag">OFFICIAL TOUR FILM</span>
            <div class="pu-tours-leadership-name-overlay">
              <small>On-screen name</small>
              <div class="leader-name">Justice D. Y. Chandrachud</div>
            </div>
          </div>
          <div class="pu-tours-leadership-card-body">
            <p class="pu-tours-leadership-meta">Mumbai Â· December 2025</p>
            <h4 class="pu-tours-leadership-tour-name">Mumbai Leadership Tour</h4>
            <p class="pu-tours-leadership-desc">Leadership across law, defence, technology and media, documented
              through the official tour film and story.</p>

            <div class="pu-tours-speaker-slider">

              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Justice-D.-Y.-Chandrachud.jpg');">
                  DY</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Justice D. Y. Chandrachud</h5>
                  <p class="speaker-role">Former Chief Justice of India</p>
                </div>
              </div>
              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Admiral-Dinesh-K.-Tripathi.jpg');">
                  DK</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Admiral Dinesh K. Tripathi</h5>
                  <p class="speaker-role">Chief of Naval Staff, as listed in the tour coverage</p>
                </div>
              </div>
              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/S.-D.-Shibulal.jpg');">
                  SD</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">S. D. Shibulal</h5>
                  <p class="speaker-role">Co-founder and Former CEO, Infosys</p>
                </div>
              </div>
              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Karan-Johar.jpg');">
                  KJ</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Karan Johar</h5>
                  <p class="speaker-role">Filmmaker and Producer</p>
                </div>
              </div>
            </div>

            <div class="pu-tours-leadership-actions">
              <a href="https://youtu.be/P_gd-g92HFM" target="_blank" class="btn btn-watch-youtube">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="#fff" class="pu-tours-leadership-btn-icon">
                  <path d="M8 5v14l11-7z"></path>
                </svg>
                Watch on YouTube
              </a>
              <a href="https://www.paruluniversity.ac.in/blog/25-plus-leaders-from-the-former-chief-justice-of-india-to-the-infosys-co-founder-to-the-chief-of-naval-staff-what-parul-university-students-learned-at-the-mumbai-leadership-tour-about-media-finance/"
                target="_blank" class="btn btn-read-story">Read the tour story <svg width="20" height="20"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                  stroke-linejoin="round" style="margin-left: 6px;">
                  <path d="M7 17L17 7M17 7H7M17 7V17"></path>
                </svg></a>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="pu-tours-leadership-slide">
        <div class="pu-tours-leadership-card">
          <div class="pu-tours-leadership-img-wrapper">
            <img src="https://img.youtube.com/vi/--wnoCFaGrA/maxresdefault.jpg" alt="Hyderabad Leadership Tour"
              class="pu-tours-leadership-img">
            <div class="pu-tours-leadership-img-overlay"></div>
            <span class="pu-tours-official-tag">OFFICIAL TOUR FILM</span>
            <div class="pu-tours-leadership-name-overlay">
              <small>On-screen name</small>
              <div class="leader-name">Saina Nehwal</div>
            </div>
          </div>
          <div class="pu-tours-leadership-card-body">
            <p class="pu-tours-leadership-meta">Hyderabad Â· October 2025</p>
            <h4 class="pu-tours-leadership-tour-name">Hyderabad Leadership Tour</h4>
            <p class="pu-tours-leadership-desc">A cross-disciplinary tour spanning elite sport, science, public
              leadership and technology.</p>

            <div class="pu-tours-speaker-slider">

              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Saina-Nehwal.jpg');">
                  SN</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Saina Nehwal</h5>
                  <p class="speaker-role">Olympic Bronze Medallist and Former World No. 1</p>
                </div>
              </div>
            </div>

            <div class="pu-tours-leadership-actions">
              <a href="https://youtu.be/--wnoCFaGrA" target="_blank" class="btn btn-watch-youtube">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="#fff" class="pu-tours-leadership-btn-icon">
                  <path d="M8 5v14l11-7z"></path>
                </svg>
                Watch on YouTube
              </a>
              <a href="https://www.paruluniversity.ac.in/blog/parul-university-iimun-hyderabad-leadership-tour-complete-guide-to-11-sessions-10-students-on-100-percent-scholarship-and-every-speaker-from-drdo-to-saina-nehwal/"
                target="_blank" class="btn btn-read-story">Read the tour story <svg width="20" height="20"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                  stroke-linejoin="round" style="margin-left: 6px;">
                  <path d="M7 17L17 7M17 7H7M17 7V17"></path>
                </svg></a>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="pu-tours-leadership-slide">
        <div class="pu-tours-leadership-card">
          <div class="pu-tours-leadership-img-wrapper">
            <img src="https://img.youtube.com/vi/7OlwbVLLAbI/maxresdefault.jpg" alt="Delhi Leadership Tour"
              class="pu-tours-leadership-img">
            <div class="pu-tours-leadership-img-overlay"></div>
            <span class="pu-tours-official-tag">OFFICIAL TOUR FILM</span>
            <div class="pu-tours-leadership-name-overlay">
              <small>On-screen name</small>
              <div class="leader-name">Shaktikanta Das</div>
            </div>
          </div>
          <div class="pu-tours-leadership-card-body">
            <p class="pu-tours-leadership-meta">Delhi Â· February 2026</p>
            <h4 class="pu-tours-leadership-tour-name">Delhi Leadership Tour</h4>
            <p class="pu-tours-leadership-desc">Direct conversations across finance, technology, policy and national
              leadership.</p>

            <div class="pu-tours-speaker-slider">

              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Shaktikanta-Das.jpg');">
                  SD</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Shaktikanta Das</h5>
                  <p class="speaker-role">25th Governor, Reserve Bank of India</p>
                </div>
              </div>
              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Kaushik-Mitra.jpg');">
                  KM</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Kaushik Mitra</h5>
                  <p class="speaker-role">Vice President and CFO, PepsiCo India</p>
                </div>
              </div>
              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Karthik-Venkat.jpg');">
                  KV</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Karthik Venkat</h5>
                  <p class="speaker-role">Industry Head, Google India</p>
                </div>
              </div>
            </div>

            <div class="pu-tours-leadership-actions">
              <a href="https://youtu.be/7OlwbVLLAbI" target="_blank" class="btn btn-watch-youtube">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="#fff" class="pu-tours-leadership-btn-icon">
                  <path d="M8 5v14l11-7z"></path>
                </svg>
                Watch on YouTube
              </a>
              <a href="https://www.paruluniversity.ac.in/blog/15-leaders-from-the-rbi-governor-to-pepsicos-cfo-to-google-indias-head-what-parul-university-students-learned-at-the-delhi-leadership-tour-about-failure-resilience-diplomacy-and-what-actually/"
                target="_blank" class="btn btn-read-story">Read the tour story <svg width="20" height="20"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                  stroke-linejoin="round" style="margin-left: 6px;">
                  <path d="M7 17L17 7M17 7H7M17 7V17"></path>
                </svg></a>
            </div>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="pu-tours-leadership-slide">
        <div class="pu-tours-leadership-card">
          <div class="pu-tours-leadership-img-wrapper">
            <img src="https://img.youtube.com/vi/cl2LwPBkQbA/maxresdefault.jpg" alt="AI &amp; Tech Tour"
              class="pu-tours-leadership-img">
            <div class="pu-tours-leadership-img-overlay"></div>
            <span class="pu-tours-official-tag">OFFICIAL TOUR FILM</span>
            <div class="pu-tours-leadership-name-overlay">
              <small>On-screen name</small>
              <div class="leader-name">Udit Goyal</div>
            </div>
          </div>
          <div class="pu-tours-leadership-card-body">
            <p class="pu-tours-leadership-meta">Bangalore Â· December 2025</p>
            <h4 class="pu-tours-leadership-tour-name">AI &amp; Tech Tour</h4>
            <p class="pu-tours-leadership-desc">Inside the teams building cloud, AI, automation and deep technology at
              scale.</p>

            <div class="pu-tours-speaker-slider">

              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Udit-Goyal.jpg');">
                  UG</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Udit Goyal</h5>
                  <p class="speaker-role">COO, Google Cloud India, as listed in the tour coverage</p>
                </div>
              </div>
              <div class="pu-tours-leadership-speaker">
                <div class="speaker-avatar"
                  style="background-image: url('https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Prof.-Navakanta-Bhat.jpg');">
                  NB</div>
                <div class="speaker-info">
                  <h5 class="speaker-name">Prof. Navakanta Bhat</h5>
                  <p class="speaker-role">Professor, Indian Institute of Science</p>
                </div>
              </div>
            </div>

            <div class="pu-tours-leadership-actions">
              <a href="https://youtu.be/cl2LwPBkQbA" target="_blank" class="btn btn-watch-youtube">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="#fff" class="pu-tours-leadership-btn-icon">
                  <path d="M8 5v14l11-7z"></path>
                </svg>
                Watch on YouTube
              </a>
              <a href="https://www.paruluniversity.ac.in/blog/10-sessions-10-companies-bangalore-what-parul-university-students-at-google-cloud-ibm-iisc-trellix-razorpay-redbus-bigbasket-sap-phonepe-and-societe-generale-on-the-ai-tech-tour/"
                target="_blank" class="btn btn-read-story">Read the tour story <svg width="20" height="20"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                  stroke-linejoin="round" style="margin-left: 6px;">
                  <path d="M7 17L17 7M17 7H7M17 7V17"></path>
                </svg></a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Slider Navigation -->
    <div class="pu-tours-leadership-nav">
      <div class="pu-tours-leadership-progress-container">
        <div class="pu-tours-leadership-progress-bar" id="leadershipProgressBar"></div>
      </div>
      <div class="pu-tours-leadership-arrows">
        <button class="pu-tours-leadership-prev btn" aria-label="Previous">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M15 18l-6-6 6-6"></path>
          </svg>
        </button>
        <button class="pu-tours-leadership-next btn" aria-label="Next">
          <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M9 18l6-6-6-6"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>

<section class="pu-tours-organizations-section py-5 text-center">
  <div class="container pt-4 pb-2">
    <div class="mb-4">
      <span class="pu-tours-org-eyebrow d-block mb-3">Where students learned</span>
      <h2 class="pu-tours-org-title fw-bold mb-3">
        270+ Leading Organizations, organized<br>
        <span class="pu-tours-org-gradient">around real exposure.</span>
      </h2>
      <p class="pu-tours-org-lead mx-auto">These are not logo-wall claims. The tour directory links organizations to a
        city, faculty, expert count and, where available, an official film or story.</p>
    </div>

    <div class="d-flex justify-content-center gap-3 flex-wrap mb-5 mt-4 pu-tours-org-tabs">
      <button type="button" class="btn rounded-pill px-4 pu-tours-org-btn active" data-target="#org-tab-tech">Technology
        &amp; digital</button>
      <button type="button" class="btn rounded-pill px-4 pu-tours-org-btn" data-target="#org-tab-finance">Finance,
        policy &amp; law</button>
      <button type="button" class="btn rounded-pill px-4 pu-tours-org-btn" data-target="#org-tab-eng">Engineering
        &amp; mobility</button>
      <button type="button" class="btn rounded-pill px-4 pu-tours-org-btn" data-target="#org-tab-health">Health,
        science &amp; society</button>
    </div>

    <div class="mb-4 d-flex justify-content-center">
      <!-- Technology Tab -->
      <div class="pu-tours-org-grid" id="org-tab-tech">
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/google_PNG19644-scaled.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/ibm_PNG19658-scaled.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/IISc_Master_Seal.jpg"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/png-clipart-sap-se-logo-sap-erp-sap-s-4hana-sap-bpc-business-blue-company-thumbnail-removebg-preview-1-e1791183090261.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images__1_-removebg-preview-e1791183112309.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/aa7y2swck-removebg-preview-e1791183194298.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/PhonePe-Logo.wine_-scaled.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Applied_Materials-Logo.wine_-scaled.png"
            alt="Organization logo" class="img-fluid"></div>
      </div>

      <!-- Finance Tab -->
      <div class="pu-tours-org-grid" id="org-tab-finance" style="display: none;">
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/400X100-100.jpg" alt="Organization logo"
            class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/NSDL_1.jpg" alt="Organization logo"
            class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/National-Bank-for-Financing-Infrastructure-and-Development-768x461-1.webp"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/PwC_Company_Logo.svg.webp"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images.jpg" alt="Organization logo"
            class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/niti-aayog-logo-vector.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/India_AZB.jpg" alt="Organization logo"
            class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/large_Tata_Institute_of_Social_Sciences_Mumbai_TISS_Mumbai_8654101cbe_806c0eefce.png"
            alt="Organization logo" class="img-fluid"></div>
      </div>

      <!-- Engineering Tab -->
      <div class="pu-tours-org-grid" id="org-tab-eng" style="display: none;">
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Collins-Aerospace-Logo-scaled.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images-1.jpg" alt="Organization logo"
            class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Royal-Enfield-Logo-scaled.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images__2_-removebg-preview-e1791183284720.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/FANUC-Logo.wine_-scaled.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images__3_-removebg-preview.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/timeline_11591_24-10-2020_16_11_32.jpg"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/d08839c67a0dbd9daf1e8db4b3afe8f8-removebg-preview.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images__3_-removebg-preview-1.png"
            alt="Organization logo" class="img-fluid"></div>
      </div>

      <!-- Health Tab -->
      <div class="pu-tours-org-grid" id="org-tab-health" style="display: none;">
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/qgwYHRYR_400x400.jpg"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Hetero_New_Logo-Colour-Transparent.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Biocon-Logo.wine_-scaled.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Narayana_Hrudayalaya.jpg"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/images__4_-removebg-preview.png"
            alt="Organization logo" class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Cipla_logo.svg" alt="Organization logo"
            class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/footer-logo.png" alt="Organization logo"
            class="img-fluid"></div>
        <div class="pu-tours-org-grid-item"><img
            src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/large_1070_eeacfa4b4b_262979dfed.png"
            alt="Organization logo" class="img-fluid"></div>
      </div>
    </div>

    <div class="mt-5">
      <a href="#evidence-directory" class="btn rounded-pill px-5 py-2 pu-tours-org-cta">Search the tour directory</a>
      <p class="mt-4 pu-tours-org-footer-text"><em>Plus <strong>230+</strong> more organizations across 27 tours.</em>
      </p>
    </div>
  </div>
</section>



<!-- Video Exposure Section -->
<section class="pu-tours-video-exposure-section py-5 overflow-hidden">
  <div class="container pt-lg-5">
    <div class="mb-5 text-center text-md-start col-lg-10 mx-auto mx-md-0">
      <span class="pu-tours-video-exposure-eyebrow d-block mb-3 text-white">Watch the exposure</span>
      <h2 class="pu-tours-video-exposure-title mb-4 text-white">
        36 tour films. Boardrooms, laboratories and site visits, <span class="pu-tours-text-highlight-yellow">as
          students saw them.</span>
      </h2>
      <p class="pu-tours-video-exposure-subtitle text-white">
        Discover how Parul University students gain real-world experience through leadership tours, industrial visits and hands-on learning across leading institutions and organisations.
      </p>
    </div>
  </div>

  <div class="pu-tours-video-exposure-slider-wrapper">
    <div class="pu-tours-video-exposure-slider">
      <!-- Slide 1 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">01</div>
          <a href="https://www.youtube.com/watch?v=cl2LwPBkQbA" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/cl2LwPBkQbA/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/cl2LwPBkQbA/hqdefault.jpg';"
              alt="Official tour film thumbnail for the AI and Tech Tour"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 2 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">02</div>
          <a href="https://www.youtube.com/watch?v=P_gd-g92HFM" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/P_gd-g92HFM/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/P_gd-g92HFM/hqdefault.jpg';"
              alt="Official tour film thumbnail for Mumbai Leadership Tour"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 3 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">03</div>
          <a href="https://www.youtube.com/watch?v=--wnoCFaGrA" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/--wnoCFaGrA/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/--wnoCFaGrA/hqdefault.jpg';"
              alt="Official tour film thumbnail for Hyderabad Leadership Tour"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 4 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">04</div>
          <a href="https://www.youtube.com/watch?v=7OlwbVLLAbI" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/7OlwbVLLAbI/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7OlwbVLLAbI/hqdefault.jpg';"
              alt="Official tour film thumbnail for Delhi Leadership Tour"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 5 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">05</div>
          <a href="https://www.youtube.com/watch?v=jv2_dqg1wss" target="_blank" class="d-block w-100 h-100">
            <img src="assets/images/leading-organizations/placeholder-img.png"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/jv2_dqg1wss/hqdefault.jpg';"
              alt="Learning Law in the Heart of Mumbai, Leadership Tour 2025 tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 6 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">06</div>
          <a href="https://www.youtube.com/watch?v=51yB2A1kRCs" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/51yB2A1kRCs/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/51yB2A1kRCs/hqdefault.jpg';"
              alt="Leading with Unity: Bangalore Leadership Tour tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 7 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">07</div>
          <a href="https://www.youtube.com/watch?v=5g8eCEHeZKM" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/5g8eCEHeZKM/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/5g8eCEHeZKM/hqdefault.jpg';"
              alt="Practical Learning Tour Chennai 2025, Automobile &amp; Robotics tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 8 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">08</div>
          <a href="https://www.youtube.com/watch?v=-uxPmi6Z1tY" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/-uxPmi6Z1tY/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/-uxPmi6Z1tY/hqdefault.jpg';"
              alt="From Classroom to Ground Reality, Social Work Tour tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 9 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">09</div>
          <a href="https://www.youtube.com/watch?v=VA7HUBBZ2N4" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/VA7HUBBZ2N4/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/VA7HUBBZ2N4/hqdefault.jpg';"
              alt="Civil Engineering Practical Learning Tour Mumbai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 10 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">10</div>
          <a href="https://www.youtube.com/watch?v=CiCRchYqzss" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/CiCRchYqzss/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/CiCRchYqzss/hqdefault.jpg';"
              alt="Hospitality Tour in Jaipur, Experiential Learning tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 11 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">11</div>
          <a href="https://www.youtube.com/watch?v=7xUxQtHXXbs" target="_blank" class="d-block w-100 h-100">
            <img src="assets/images/leading-organizations/placeholder-img.png"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
              alt="Exploring the Present of Architecture &amp; Culture, Goa tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 12 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">12</div>
          <a href="https://www.youtube.com/watch?v=4qv3EgG6XNg" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/4qv3EgG6XNg/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/4qv3EgG6XNg/hqdefault.jpg';"
              alt="Real-World Civil Engineering Experience, Mumbai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 13 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">13</div>
          <a href="https://www.youtube.com/watch?v=ohHWfQSGcBs" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/ohHWfQSGcBs/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/ohHWfQSGcBs/hqdefault.jpg';"
              alt="Labs, Ideas &amp; Breakthroughs, Biopharma Tour Hyderabad tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 14 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">14</div>
          <a href="https://www.youtube.com/watch?v=kwSSr-eUis8" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/kwSSr-eUis8/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/kwSSr-eUis8/hqdefault.jpg';"
              alt="Exploring Architecture, Fashion &amp; Lifestyle, Design Tour Mumbai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 15 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">15</div>
          <a href="https://www.youtube.com/watch?v=AqLNto0RPUI" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/AqLNto0RPUI/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/AqLNto0RPUI/hqdefault.jpg';"
              alt="Revving Minds &amp; Wiring Futures, Automobile &amp; Robotics Chennai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 16 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">16</div>
          <a href="https://www.youtube.com/watch?v=DxdzaPrtICs" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/DxdzaPrtICs/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/DxdzaPrtICs/hqdefault.jpg';"
              alt="From Classroom to Palace, Hospitality Tour Jaipur tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 17 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">17</div>
          <a href="https://www.youtube.com/watch?v=56HeZBci5nc" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/56HeZBci5nc/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/56HeZBci5nc/hqdefault.jpg';"
              alt="Public Health in Action, Public Health Tour Delhi tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 18 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">18</div>
          <a href="https://www.youtube.com/watch?v=JDvKTHLaAbs" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/JDvKTHLaAbs/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/JDvKTHLaAbs/hqdefault.jpg';"
              alt="Justice in Journey, Law Tour Mumbai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 19 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">19</div>
          <a href="https://www.youtube.com/watch?v=HW4K2wWxLDY" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/HW4K2wWxLDY/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/HW4K2wWxLDY/hqdefault.jpg';"
              alt="Exploring Legal Landscapes, Law Tour Delhi tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 20 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">20</div>
          <a href="https://www.youtube.com/watch?v=a-COTmNTuEU" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/a-COTmNTuEU/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/a-COTmNTuEU/hqdefault.jpg';"
              alt="Automation Unlocked, Robotics &amp; Automobile Chennai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 21 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">21</div>
          <a href="https://www.youtube.com/watch?v=tum7c45TIcQ" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/tum7c45TIcQ/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/tum7c45TIcQ/hqdefault.jpg';"
              alt="A Flight to the Future, Aviation Tour Bangalore tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 22 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">22</div>
          <a href="https://www.youtube.com/watch?v=HOOLJ5lAvo0" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/HOOLJ5lAvo0/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/HOOLJ5lAvo0/hqdefault.jpg';"
              alt="From Blueprints to Skylines, Civil Engineering Tour tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 23 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">23</div>
          <a href="https://www.youtube.com/watch?v=d85Ygw7nDIs" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/d85Ygw7nDIs/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/d85Ygw7nDIs/hqdefault.jpg';"
              alt="A Study in Design, Heritage &amp; Innovation, Architecture Goa tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 24 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">24</div>
          <a href="https://www.youtube.com/watch?v=h1H5NBIiRcA" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/h1H5NBIiRcA/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/h1H5NBIiRcA/hqdefault.jpg';"
              alt="From Inspiration to Ink, Writers Tour Mumbai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 25 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">25</div>
          <a href="https://www.youtube.com/watch?v=HehMDAz0pBg" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/HehMDAz0pBg/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/HehMDAz0pBg/hqdefault.jpg';"
              alt="Beyond the Balance Sheets, Economics &amp; Finance Mumbai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 26 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">26</div>
          <a href="https://www.youtube.com/watch?v=Cy4rIpjHlH8" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/Cy4rIpjHlH8/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/Cy4rIpjHlH8/hqdefault.jpg';"
              alt="A Saga of Learning and Legacy, Mumbai Leadership Tour tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 27 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">27</div>
          <a href="https://www.youtube.com/watch?v=f4RvTWOn7M4" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/f4RvTWOn7M4/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/f4RvTWOn7M4/hqdefault.jpg';"
              alt="Delhi Civil Servants Tour, New Delhi tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 28 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">28</div>
          <a href="https://www.youtube.com/watch?v=urZTpngOKMU" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/urZTpngOKMU/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/urZTpngOKMU/hqdefault.jpg';"
              alt="Leadership Tour 2.0: Business Edition Bangalore tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 29 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">29</div>
          <a href="https://www.youtube.com/watch?v=KPWMG9qFAS8" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/KPWMG9qFAS8/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/KPWMG9qFAS8/hqdefault.jpg';"
              alt="InternNation Leadership Tour 2024, Mumbai &amp; Delhi tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 30 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">30</div>
          <a href="https://www.youtube.com/watch?v=Sj2xtQc67oo" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/Sj2xtQc67oo/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/Sj2xtQc67oo/hqdefault.jpg';"
              alt="Real Justice: Learning Beyond Campus, Law Delhi tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 31 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">31</div>
          <a href="https://www.youtube.com/watch?v=ejdXHiHgDro" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/ejdXHiHgDro/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/ejdXHiHgDro/hqdefault.jpg';"
              alt="Beyond Classrooms, Design Mumbai Tour tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 32 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">32</div>
          <a href="https://www.youtube.com/watch?v=Rr5suy652Pw" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/Rr5suy652Pw/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/Rr5suy652Pw/hqdefault.jpg';"
              alt="Atithi Devo Bhava, Hospitality Tour Mumbai tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 33 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">33</div>
          <a href="https://www.youtube.com/watch?v=75mkemYOtcU" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/75mkemYOtcU/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/75mkemYOtcU/hqdefault.jpg';"
              alt="Business Leadership Tour 2023, Bangalore tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 34 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">34</div>
          <a href="https://www.youtube.com/watch?v=sT6Nz-u4TA4" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/sT6Nz-u4TA4/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/sT6Nz-u4TA4/hqdefault.jpg';"
              alt="InternNation Leadership Tour 2023 tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 35 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">35</div>
          <a href="https://www.youtube.com/watch?v=KQTgn7V7qLI" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/KQTgn7V7qLI/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/KQTgn7V7qLI/hqdefault.jpg';"
              alt="Intern Nation Leadership Tour 2022 tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
      <!-- Slide 36 -->
      <div class="pu-tours-video-exposure-slide px-1">
        <div class="pu-tours-video-thumbnail-wrapper position-relative overflow-hidden">
          <div class="pu-tours-video-label position-absolute top-0 start-0 m-3 z-2">36</div>
          <a href="https://www.youtube.com/watch?v=oTlYtUvIxzs" target="_blank" class="d-block w-100 h-100">
            <img src="https://img.youtube.com/vi/oTlYtUvIxzs/maxresdefault.jpg"
              onerror="this.onerror=null; this.src='https://img.youtube.com/vi/oTlYtUvIxzs/hqdefault.jpg';"
              alt="A Masterclass from India&#39;s Leaders, InternNation 2022 tour film thumbnail"
              class="w-100 h-100 object-fit-cover pu-tours-video-thumbnail">
            <div class="pu-tours-video-play-btn position-absolute top-50 start-50 translate-middle z-2">
              <svg width="67" height="67" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="33.5" cy="33.5" r="32" fill="rgba(255, 255, 255, 0.2)" stroke="white" stroke-width="2" />
                <path d="M25 20L45 33.5L25 47V20Z" fill="white" />
              </svg>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="container pb-lg-5">
    <!-- Slider Controls -->
    <div class="pu-tours-video-exposure-controls mt-4 d-flex align-items-center justify-content-between">
      <div class="pu-tours-video-exposure-progress-container flex-grow-1 me-4">
        <div class="pu-tours-video-exposure-progress-bar" id="video-slider-progress"></div>
      </div>
      <div class="pu-tours-video-exposure-arrows d-flex gap-2">
        <button type="button"
          class="pu-tours-video-exposure-prev pu-tours-arrow-btn btn p-0 text-white border-0 bg-transparent">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
            <path d="M15 18l-6-6 6-6" />
          </svg>
        </button>
        <button type="button"
          class="pu-tours-video-exposure-next pu-tours-arrow-btn btn p-0 text-white border-0 bg-transparent">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
            <path d="M9 18l6-6-6-6" />
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>


<!-- Voices Section -->
<section class="pu-tours-voices-section py-4 py-md-5 position-relative overflow-hidden">
  <div class="container py-2 py-md-4">

    <!-- Header Part -->
    <div class="row align-items-center mb-4 mb-md-5 position-relative">
      <div class="col-lg-8 position-relative z-1">
        <span class="pu-tours-voices-tagline fw-bold d-block mb-1">Student Voices</span>
        <h2 class="pu-tours-voices-title fw-bold mb-2">Students documented it <br><span class="text-accent">in their
            own words.</span></h2>
        <p class="pu-tours-voices-subtitle text-muted mb-0 mt-3">These public review roundups gather student
          reflections from LinkedIn, Quora and other published posts after the tours.</p>
      </div>
      <!-- Large Watermark Quote Icon (Desktop Only) -->
      <div
        class="pu-tours-voices-bg-quote-icon d-none d-lg-block position-absolute end-0 top-50 translate-middle-y z-0 text-end pe-0"
        style="width: auto;">
        <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/voices-research.svg" alt="Voices Quote"
          style="height: 160px; width: auto; opacity: 0.3;">
      </div>
    </div>

    <!-- Testimonial Slick Slider -->
    <div class="pu-tours-voices-slick-wrapper">
      <div class="pu-tours-voices-slider">

        <!-- Testimonial 1 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  The Tour That Transformed <span style="color:#ffc107;">My Perspective</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">The Hyderabad Biopharma Tour was an incredible opportunity to
                  see real-world science in action. Visiting top facilities and learning directly from industry leaders
                  completely shifted how I view my future in pharmacy.</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/anthonyjcordeiro_paruluniversity-facultyofpharmacy-hyderabad-activity-7373703855072686080-8N2V"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/j4784sj4784sj478_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Anthony Cordeiro</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/j4784sj4784sj478_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Anthony Cordeiro</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">The Hyderabad Biopharma Tour was an incredible opportunity to
                see real-world science in action. Visiting top facilities and learning directly from industry leaders
                completely shifted how I view my future in pharmacy.</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/anthonyjcordeiro_paruluniversity-facultyofpharmacy-hyderabad-activity-7373703855072686080-8N2V"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  An Unforgettable <span style="color:#ffc107;">Finale to Hyderabad</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">Ending our tour by learning about vaccine production at IIL
                  and API manufacturing at Piramal Pharma was incredible. Hearing leadership stories at Converge Biotech
                  inspired me to think beyond textbooks and explore pharma entrepreneurship. I'm so grateful for this
                  opportunity!</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/anant-pai-5360b61b1_research-toxicology-pharmacology-activity-7371900956894134272-CeAg"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/s2uur0s2uur0s2uu_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Anant Pai</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/s2uur0s2uur0s2uu_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Anant Pai</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">Ending our tour by learning about vaccine production at IIL
                and API manufacturing at Piramal Pharma was incredible. Hearing leadership stories at Converge Biotech
                inspired me to think beyond textbooks and explore pharma entrepreneurship. I'm so grateful for this
                opportunity!</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/anant-pai-5360b61b1_research-toxicology-pharmacology-activity-7371900956894134272-CeAg"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  A Step Toward <span style="color:#ffc107;">Real Change</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">Being selected for the Social Work Leadership Tour as a
                  first-year MSW student is a huge milestone for me. I’m excited to learn from inspiring leaders,
                  discuss pressing social issues, and gain hands-on insights to help build a more inclusive society.</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/deven-pravinbhai-bariya-b04085366_socialworkleadership-paruluniversity-msw-activity-7369754090253295617-9gQb"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img
                src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/wmke4owmke4owmke_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Deven Pravinbhai Bariya</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/wmke4owmke4owmke_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Deven Pravinbhai Bariya</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">Being selected for the Social Work Leadership Tour as a
                first-year MSW student is a huge milestone for me. I’m excited to learn from inspiring leaders, discuss
                pressing social issues, and gain hands-on insights to help build a more inclusive society.</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/deven-pravinbhai-bariya-b04085366_socialworkleadership-paruluniversity-msw-activity-7369754090253295617-9gQb"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 4 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  Where Science Meets <span style="color:#ffc107;">Human Impact</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">Touring biotech pioneers like String Bio, Biocon, and NCBS in
                  Bengaluru showed me the true power of scientific research. Seeing how sustainable tech and drug
                  discovery directly improve lives inspired me to pursue my own career with a clear sense of purpose.
                </p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/jash-jain-6236ab320_sciencetour2025-paruluniversity-biotechnology-activity-7384491478296977408-ZMIG"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/1760599964862-1.jpg"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Indrani Sahoo</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/1760599964862-1.jpg"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Indrani Sahoo</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">Touring biotech pioneers like String Bio, Biocon, and NCBS in
                Bengaluru showed me the true power of scientific research. Seeing how sustainable tech and drug
                discovery directly improve lives inspired me to pursue my own career with a clear sense of purpose.</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/jash-jain-6236ab320_sciencetour2025-paruluniversity-biotechnology-activity-7384491478296977408-ZMIG"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 5 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  A Full-Scholarship <span style="color:#ffc107;">Milestone</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">Being chosen for the Bangalore Business Leadership Tour was a
                  dream opportunity. Traveling alongside my team and gaining direct exposure to corporate strategy
                  transformed my confidence and sharpened my business mindset.</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/indranisahoo_it-all-started-with-this-opportunity-by-parul-activity-7391887439658897409-P4mE"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/ssmjt4ss_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Pearl Chaudhary</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/ssmjt4ss_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Pearl Chaudhary</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">Being chosen for the Bangalore Business Leadership Tour was a
                dream opportunity. Traveling alongside my team and gaining direct exposure to corporate strategy
                transformed my confidence and sharpened my business mindset.</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/indranisahoo_it-all-started-with-this-opportunity-by-parul-activity-7391887439658897409-P4mE"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 6 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  A Defining <span style="color:#ffc107;">First-Year Moment</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">Earning my spot on the AI & Tech Tour through rigorous
                  selection rounds was incredible. Getting to interact directly with CEOs and tech visionaries across
                  Bangalore gave me a front-row seat to cutting-edge industry innovations and real-world AI
                  applications.</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/pearl-chaudhary_iimun-leadershiptour-paruluniversity-activity-7402296016366014466-1MVJ"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/76kk6876kk6876kk_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Prachi Somani</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/76kk6876kk6876kk_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Prachi Somani</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">Earning my spot on the AI & Tech Tour through rigorous
                selection rounds was incredible. Getting to interact directly with CEOs and tech visionaries across
                Bangalore gave me a front-row seat to cutting-edge industry innovations and real-world AI applications.
              </p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/pearl-chaudhary_iimun-leadershiptour-paruluniversity-activity-7402296016366014466-1MVJ"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 7 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  A Masterclass in <span style="color:#ffc107;">Modern Leadership</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">Experiencing Day 2 of the tour brought my classroom learning
                  to life. Exploring fintech integration, strong governance, and strategic vision with seasoned industry
                  heads provided me with a clear roadmap for my own career in business management.</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/prachisomani12_leadershiptour-day2-leadershiplearning-activity-7421561770051260416-DAXM"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/ucbc1lucbc1lucbc_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Prakruti Animesh Pandya</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/ucbc1lucbc1lucbc_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Prakruti Animesh Pandya</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">Experiencing Day 2 of the tour brought my classroom learning
                to life. Exploring fintech integration, strong governance, and strategic vision with seasoned industry
                heads provided me with a clear roadmap for my own career in business management.</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/prachisomani12_leadershiptour-day2-leadershiplearning-activity-7421561770051260416-DAXM"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 8 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  Taking Ayurveda <span style="color:#ffc107;">to the World</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">Representing Parul Institute of Ayurveda on this Leadership
                  Tour was an incredible honor. Connecting with pioneering experts showed me firsthand how innovation
                  and strong leadership are expanding traditional Ayurveda into the global healthcare space.</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://lnkd.in/p/dGywFnvi" target="_blank" rel="noopener noreferrer"
                    class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/71b9q71b9q71b9q7_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Ayush Chaudhary</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/71b9q71b9q71b9q7_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Ayush Chaudhary</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">Representing Parul Institute of Ayurveda on this Leadership
                Tour was an incredible honor. Connecting with pioneering experts showed me firsthand how innovation and
                strong leadership are expanding traditional Ayurveda into the global healthcare space.</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://lnkd.in/p/dGywFnvi" target="_blank" rel="noopener noreferrer"
                    class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 9 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  Seeing Post-Harvest <span style="color:#ffc107;">Engineering in Action</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">Day 1 at SAM Agri in Nashik was an incredible hands-on
                  experience! As an Agricultural Engineering student, seeing the practical mechanics of fermentation,
                  processing, and quality control for grapes and strawberries brought our textbook concepts to life.</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/ayush-chaudhary-ab4712355_educationaltour-samagri-nashik-activity-7510681932301766656-hWm_"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/gv8x8ogv8x8ogv8x_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Rudraksh Chouhan</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/gv8x8ogv8x8ogv8x_compressed.webp"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Rudraksh Chouhan</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">Day 1 at SAM Agri in Nashik was an incredible hands-on
                experience! As an Agricultural Engineering student, seeing the practical mechanics of fermentation,
                processing, and quality control for grapes and strawberries brought our textbook concepts to life.</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/ayush-chaudhary-ab4712355_educationaltour-samagri-nashik-activity-7510681932301766656-hWm_"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 10 -->
        <div class="pu-tours-voices-slide-item px-3">
          <!-- DESKTOP CARD DESIGN -->
          <div class="pu-tours-voices-card-desktop d-none d-md-flex flex-row rounded-4 overflow-hidden shadow-sm h-100">
            <div class="pu-tours-voices-card-content p-4 d-flex flex-column">
              <div class="d-flex flex-column justify-content-center flex-grow-1">
                <div class="pu-tours-voices-quote-mark mb-4">
                  <svg width="32" height="28" viewBox="0 0 24 24" fill="#FF2B56">
                    <path
                      d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                  </svg>
                </div>
                <h3 class="pu-tours-voices-card-title mb-4">
                  A Front-Row Seat to <span style="color:#ffc107;">Aerospace Innovation</span>
                </h3>
                <p class="pu-tours-voices-card-quote mb-0">This visit to Collins Aerospace was a major highlight of our
                  tour. Exploring advanced aerospace systems and learning about the future of commercial and defense
                  aviation gave me the exact motivation and direction I need for my career in the field.</p>
              </div>
              <!-- Footer: Stars & LinkedIn -->
              <div class="d-flex align-items-center justify-content-between mt-4 pt-2">
                <div class="pu-tours-voices-card-rating d-flex gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#FFC107" viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <!-- LinkedIn Icon -->
                <div class="d-flex align-items-center gap-2 ms-auto">
                  <!-- <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/rudraksh-chouhan-81027626b_aviation-aerospace-collinsaerospace-activity-7435158540501032962--18x"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="28" height="28">
                  </a>
                </div>
              </div>
            </div>
            <!-- Right Image Banner Side -->
            <div class="pu-tours-voices-card-image-side position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/1772679932803.jpg"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-card-img-overlay p-3 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding: 20px;">
                <h5 class="fw-bold mb-0 text-white" style="color: #ffffff !important;">Puru Patel</h5>
                <small class="text-white-50 d-block" style="color: rgba(255, 255, 255, 0.75) !important;">Leadership
                  Tour Participant</small>
              </div>
            </div>
          </div>

          <!-- MOBILE CARD DESIGN -->
          <div
            class="pu-tours-voices-card-mobile d-flex d-md-none flex-column rounded-4 overflow-hidden shadow-sm bg-white h-100">
            <div class="pu-tours-voices-mobile-card-image position-relative overflow-hidden">
              <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/1772679932803.jpg"
                onerror="this.onerror=null; this.src='https://img.youtube.com/vi/7xUxQtHXXbs/hqdefault.jpg';"
                alt="Guest" class="w-100 h-100 object-fit-cover">
              <div
                class="pu-tours-voices-mobile-img-overlay p-4 pt-5 position-absolute bottom-0 start-0 w-100 text-white"
                style="background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0) 100%); z-index: 2; padding-top: 80px;">
                <h4 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">Puru Patel</h4>
                <div class="text-white opacity-75 d-block small" style="color: rgba(255, 255, 255, 0.75) !important;">
                  Leadership Tour Participant</div>
              </div>
            </div>
            <div class="pu-tours-voices-mobile-card-content p-4 d-flex flex-column justify-content-between flex-grow-1">
              <p class="pu-tours-voices-mobile-quote mb-3">This visit to Collins Aerospace was a major highlight of our
                tour. Exploring advanced aerospace systems and learning about the future of commercial and defense
                aviation gave me the exact motivation and direction I need for my career in the field.</p>
              <div class="d-flex align-items-center justify-content-between mt-auto">
                <div class="pu-tours-voices-card-rating d-flex flex-row gap-1">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#FFC107" class="me-1"
                    viewBox="0 0 16 16">
                    <path
                      d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z" />
                  </svg>
                </div>
                <div class="d-flex align-items-center gap-1 ms-auto">
<!--                   <a href="#" target="_blank"
                    class="text-white transition-opacity hover-opacity-75 d-flex align-items-center justify-content-center bg-white rounded-circle"
                    style="width: 28px; height: 28px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f0445" stroke-width="2.5"
                      stroke-linecap="round" stroke-linejoin="round">
                      <line x1="7" y1="17" x2="17" y2="7"></line>
                      <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                  </a> -->
                  <a href="https://www.linkedin.com/posts/rudraksh-chouhan-81027626b_aviation-aerospace-collinsaerospace-activity-7435158540501032962--18x"
                    target="_blank" rel="noopener noreferrer" class="transition-opacity hover-opacity-75">
                    <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/09/linkedin-icon.svg"
                      alt="LinkedIn" width="24" height="24">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- DESKTOP SLIDER CONTROLS (Progress Line + Arrows) -->
      <div
        class="pu-tours-voices-controls-wrapper d-none d-md-flex align-items-center justify-content-between mt-4 mt-md-4">
        <div class="pu-tours-voices-custom-progress">
          <div class="pu-tours-voices-progress-bar"></div>
        </div>
        <div class="pu-tours-voices-arrows d-flex align-items-center gap-2 ms-4">
          <button class="btn pu-tours-voices-btn-prev rounded-circle" type="button"><i
              class="bi bi-chevron-left"></i><svg width="30" height="30" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2">
              <path d="M15 18l-6-6 6-6" />
            </svg></button>
          <button class="btn pu-tours-voices-btn-next rounded-circle" type="button"><i
              class="bi bi-chevron-right"></i><svg width="30" height="30" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2">
              <path d="M9 18l6-6-6-6" />
            </svg></button>
        </div>
      </div>

    </div>

  </div>
</section>



<!-- FAQ Section -->
<section class="pu-tours-faq-section">
  <div class="container">
    <div class="row">
      <div class="col-12 col-lg-12">
        <p class="pu-tours-faq-subtitle">FAQ's</p>
        <h2 class="pu-tours-faq-title">
          Practical exposure, <br>
          <span class="pu-tours-faq-gradient">explained clearly.</span>
        </h2>
        <p class="pu-tours-faq-desc">
          Direct answers for students comparing industry tours, industrial visits, Leadership Tours and experiential
          learning opportunities.
        </p>

        <div class="pu-tours-faq-list mt-5">

          <details class="pu-tours-faq-details" open>
            <summary class="pu-tours-faq-summary">What is a Practical Learning Tour at Parul University?</summary>
            <div class="pu-tours-faq-details-content">
              <p>A Practical Learning Tour is a fully sponsored, faculty-led learning experience that takes students
                into working companies, laboratories, hospitals, courtrooms, project sites and public institutions.
                Students observe real operations, meet named professionals and build documented real industry
                experience beyond classroom theory.</p>
            </div>
          </details>

          <details class="pu-tours-faq-details">
            <summary class="pu-tours-faq-summary">Is a Practical Learning Tour the same as an industry tour or
              industrial visit?</summary>
            <div class="pu-tours-faq-details-content">
              <p>The terms overlap, and students often search for industry tours, industrial visits, industry exposure
                or practical exposure. Parul University uses Practical Learning Tour for its structured format:
                multi-organization access, faculty guidance, interaction with leaders and public documentation through
                tour films and stories.</p>
            </div>
          </details>

          <details class="pu-tours-faq-details">
            <summary class="pu-tours-faq-summary">What do students gain from these tours?</summary>
            <div class="pu-tours-faq-details-content">
              <p>Students gain real industry experience, professional networking opportunities, clarity on their
                specialization, a stronger understanding of industry needs and future-ready skills such as
                communication, critical thinking, observation and domain awareness.</p>
            </div>
          </details>

          <details class="pu-tours-faq-details pu-tours-faq-hidden d-none">
            <summary class="pu-tours-faq-summary">Are the tours funded by Parul University?</summary>
            <div class="pu-tours-faq-details-content">
              <p>Yes. The 2026-27 Practical Learning Tours and Leadership Tours shown on this page are described as
                fully sponsored and faculty-led, with travel, stay and access organized through the university for
                selected students.</p>
            </div>
          </details>

          <details class="pu-tours-faq-details pu-tours-faq-hidden d-none">
            <summary class="pu-tours-faq-summary">Which leading organizations have students visited?</summary>
            <div class="pu-tours-faq-details-content">
              <p>The documented network includes Google, IBM, IISc Bangalore, SAP, Razorpay, Collins Aerospace, DGCA,
                Royal Enfield, the National Stock Exchange, NSDL, CSIR-IICT, Hetero Labs, IIT Bombay, NITI Aayog,
                Apollo Hospitals, Cipla and many more across technology, finance, healthcare, engineering, law, design
                and public policy.Yes. The 2026-27 Practical Learning Tours and Leadership Tours shown on this page
                are described as fully sponsored and faculty-led, with travel, stay and access organized through the
                university for selected students.</p>
            </div>
          </details>

          <details class="pu-tours-faq-details pu-tours-faq-hidden d-none">
            <summary class="pu-tours-faq-summary">What is the difference between a Practical Learning Tour and a
              Leadership Tour?</summary>
            <div class="pu-tours-faq-details-content">
              <p>Practical Learning Tours go deep into a studentâ€™s discipline through relevant organizations,
                facilities and experts. Leadership Tours go wide across sectors, giving cross-faculty groups access to
                CXOs, policymakers, founders, national leaders and changemakers.</p>
            </div>
          </details>

          <details class="pu-tours-faq-details pu-tours-faq-hidden d-none">
            <summary class="pu-tours-faq-summary">How are students selected for a tour?</summary>
            <div class="pu-tours-faq-details-content">
              <p>Tours are coordinated faculty-wise. The relevant department shares the schedule, eligibility and
                selection process, and an admissions counsellor can connect prospective students with the appropriate
                faculty team.</p>
            </div>
          </details>

          <details class="pu-tours-faq-details pu-tours-faq-hidden d-none">
            <summary class="pu-tours-faq-summary">Which faculties are represented?</summary>
            <div class="pu-tours-faq-details-content">
              <p>The 2026-27 directory includes engineering, management, pharmacy, medicine, law, design,
                architecture, agriculture, aviation, nursing, physiotherapy, public health, social work, commerce,
                liberal arts and other disciplines, alongside cross-faculty Leadership Tours.</p>
            </div>
          </details>

        </div>

        <button id="pu-tours-faq-view-more-btn" class="pu-tours-btn-dark mt-4">View more &darr;</button>
      </div>
    </div>
  </div>
</section>


<!-- Incubation Hero Section -->
<section class="incubation-hero-section position-relative overflow-hidden">
  <div class="container py-4 py-lg-5">
    <div class="row align-items-center gy-4 gy-lg-0">

      <!-- Left Text Content Area -->
      <div class="col-lg-7 text-white pe-lg-5">
        <img src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/incubation-hero-img.svg"
          alt="Learning Beyond Classrooms" class="mb-4" style="max-width: 300px;">
        <span class="incubation-tagline d-block fw-medium mb-2">This is the exposure you get</span>
        <h2 class="incubation-main-title fw-bold mb-3">Want a degree that takes you into the real world?</h2>
        <p class="incubation-desc mb-4 me-lg-4">Ask which Practical Learning Tours, Leadership Tours and industry
          exposure opportunities are connected to your program at Parul University.</p>

        <div class="two-pair-btn d-flex flex-column align-items-start gap-3">
          <a href="https://www.paruluniversity.ac.in/admission/all-programs/#all-course-finder" target="_blank"
            class="btn btn-incubation-apply fw-bold rounded-pill px-4 py-3">
            See All programs
          </a>
          <button type="button" id="talk-counsellor-btn"
            class="btn btn-incubation-outline fw-bold rounded-pill px-4 py-3">
            Talk to a counsellor
          </button>
        </div>
      </div>

      <!-- Right Side Slick Media Slider -->
      <div class="col-lg-5 col-md-10 mx-auto mt-4 mt-lg-0">
        <div class="incubation-slider-wrapper position-relative">
          <div class="incubation-slick-slider">
            <div class="incubation-slide-item">
              <div class="incubation-card-box rounded-4 overflow-hidden position-relative bg-secondary">
                <img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/DSC00063-2_compressed-scaled-1.webp"
                  alt="Incubation Media" class="w-100 h-100 object-fit-cover">
              </div>
            </div>
            <div class="incubation-slide-item">
              <div class="incubation-card-box rounded-4 overflow-hidden position-relative bg-secondary">
                <img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/DSC00071_compressed-scaled-1.webp"
                  alt="Incubation Media" class="w-100 h-100 object-fit-cover">
              </div>
            </div>
            <div class="incubation-slide-item">
              <div class="incubation-card-box rounded-4 overflow-hidden position-relative bg-secondary">
                <img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/DSC00075_compressed-scaled-1.webp"
                  alt="Incubation Media" class="w-100 h-100 object-fit-cover">
              </div>
            </div>
            <div class="incubation-slide-item">
              <div class="incubation-card-box rounded-4 overflow-hidden position-relative bg-secondary">
                <img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/DSC00114_compressed-scaled-1.webp"
                  alt="Incubation Media" class="w-100 h-100 object-fit-cover">
              </div>
            </div>
            <div class="incubation-slide-item">
              <div class="incubation-card-box rounded-4 overflow-hidden position-relative bg-secondary">
                <img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/DSC00150_compressed-scaled-1.webp"
                  alt="Incubation Media" class="w-100 h-100 object-fit-cover">
              </div>
            </div>
            <div class="incubation-slide-item">
              <div class="incubation-card-box rounded-4 overflow-hidden position-relative bg-secondary">
                <img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/DSC00269_compressed-scaled-1.webp"
                  alt="Incubation Media" class="w-100 h-100 object-fit-cover">
              </div>
            </div>
            <div class="incubation-slide-item">
              <div class="incubation-card-box rounded-4 overflow-hidden position-relative bg-secondary">
                <img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/DSC09979_compressed-scaled-1.webp"
                  alt="Incubation Media" class="w-100 h-100 object-fit-cover">
              </div>
            </div>
            <div class="incubation-slide-item">
              <div class="incubation-card-box rounded-4 overflow-hidden position-relative bg-secondary">
                <img
                  src="https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/DSC09982_compressed-scaled-1.webp"
                  alt="Incubation Media" class="w-100 h-100 object-fit-cover">
              </div>
            </div>
          </div>

          <!-- Custom Mobile & Desktop Dots Container -->
          <div class="incubation-dots-container text-center mt-3"></div>
        </div>
      </div>

    </div>
  </div>
</section>



<section class="admissions-section position-relative" id="get-consultancy">

  <div class="container hero-max-container">

    <div class="admissions-card rounded-4 p-4 p-lg-5 mb-4">

      <div class="row g-4 align-items-center">

        <!-- LEFT CONTENT -->
        <div class="col-lg-6 text-white font-figtree left-contact-details">

          <div class="mb-4">

            <svg xmlns="http://www.w3.org/2000/svg" width="159" height="159" viewBox="0 0 159 159" fill="none">
              <path opacity="0.1"
                d="M0 159V15.9C0 11.5275 1.55688 7.78438 4.67063 4.67063C7.78438 1.55688 11.5275 0 15.9 0H143.1C147.473 0 151.216 1.55688 154.329 4.67063C157.443 7.78438 159 11.5275 159 15.9V111.3C159 115.673 157.443 119.416 154.329 122.529C151.216 125.643 147.473 127.2 143.1 127.2H31.8L0 159Z"
                fill="#F5F5F7">
              </path>
            </svg>

            <span class="d-block text-28 font-700 uppercase mb-2 admissions-sub-badge mt-3">
              Start your industry journey
            </span>

            <h2 class="admissions-main-heading text-64 font-700 mb-4">
              Find the right learning tour for your program.
            </h2>

            <p class="text-white text-18 mb-0 admissions-left-desc">
              Choose from 27 Practical Learning and Leadership Tours for the 2026-27 academic year. Experience real
              working environments, meet named industry leaders, and build documented professional exposure before you
              graduate.
            </p>

          </div>

          <div class="admission-custom-content mt-4 pt-2">

            <div class="lakshya-contact-content">

              <p class="lakshya-admission">
                Tour guidance and enrollment:<br>
                <a href="tel:1800-123-1104">
                  1800-123-1104
                </a>
              </p>

              <p class="lakshya-location">
                Visit the Practical Learning Office on the Vadodara campus.
              </p>

            </div>

          </div>

        </div>


        <!-- RIGHT CALLBACK FORM -->
        <div class="col-lg-6">

          <div class="callback-card bg-white p-4 p-md-5 rounded-4 shadow-lg text-start">

            <h3 class="font-700 text-center mt-4 callback-heading">
              Request a callback
            </h3>

            <?php
                        echo do_shortcode(
                            '[contact-form-7 id="0743ac4" title="Admissions Callback"]'
                        );
                        ?>

          </div>

        </div>

      </div>

    </div>

  </div>

</section>



<script>
  /**
   * PARUL UNIVERSITY - PRACTICAL LEARNING TOURS (optimized)
   * Same behavior as original: smooth scrolling cards, two-finger desktop
   * slide, one-finger mobile touch. Desktop/mobile thumbnail + close-button
   * logic merged to remove duplication.
   */
  document.addEventListener('DOMContentLoaded', () => {
    const toursData = [
            { id: 'tour-1', tag: 'BANGALORE', title: 'Science & Biotech Tour', year: '2025', badgeColor: '#008899', videoId: 'DtT3Vvx4Jm0', embedUrl: 'https://www.youtube.com/embed/DtT3Vvx4Jm0', heading: 'Science & Biotech Tour', subheading: 'Bangalore Innovation Hub' },
      { id: 'tour-2', tag: 'MUMBAI', title: 'Civil Engineering Tour', year: '2025', badgeColor: '#B53C72', videoId: 'VA7HUBBZ2N4', embedUrl: 'https://www.youtube.com/embed/VA7HUBBZ2N4', heading: 'Civil Engineering Tour', subheading: 'Mumbai Infrastructure Visit' },
      { id: 'tour-3', tag: 'MUMBAI', title: 'Social Work Tour', year: '2025', badgeColor: '#5641E0', videoId: '-uxPmi6Z1tY', embedUrl: 'https://www.youtube.com/embed/-uxPmi6Z1tY', heading: 'Social Work Tour', subheading: 'Mumbai NGOs & Community' },
           { id: 'tour-4', tag: 'HYDERABAD', title: 'Biopharma Tour', year: '2025', badgeColor: '#0F0445', videoId: 'ohHWfQSGcBs', embedUrl: 'https://www.youtube.com/embed/ohHWfQSGcBs', heading: 'Biopharma Tour', subheading: 'Hyderabad Industry Visit' },
      { id: 'tour-5', tag: 'PUNE', title: 'Automobile & Robotics Tour', year: '2025', badgeColor: '#1A4D80', videoId: '5g8eCEHeZKM', embedUrl: 'https://www.youtube.com/embed/5g8eCEHeZKM', heading: 'Automobile & Robotics', subheading: 'Future of Mobility' },
      { id: 'tour-6', tag: 'BANGALORE', title: 'Business Leadership Tour', year: '2025', badgeColor: '#2A2181', videoId: 'urZTpngOKMU', embedUrl: 'https://www.youtube.com/embed/urZTpngOKMU', heading: 'Business Leadership Tour', subheading: 'Bangalore Tech Leaders' },
      { id: 'tour-7', tag: 'DELHI', title: 'Leadership Tour', year: '2025', badgeColor: '#C2410C', videoId: '--wnoCFaGrA', embedUrl: 'https://www.youtube.com/embed/--wnoCFaGrA', heading: 'Leadership Tour', subheading: 'National Capital Exposure' },
{ id: 'tour-8', tag: 'DELHI', title: 'Civil Services Tour', year: '2025', badgeColor: '#047857', videoId: 'f4RvTWOn7M4', embedUrl: 'https://www.youtube.com/embed/f4RvTWOn7M4', heading: 'Civil Services Tour', subheading: 'Governance & Administration', thumb: 'https://www.paruluniversity.ac.in/wp-content/uploads/2026/10/Young-Presenter-at-Tricolour-Monument.webp' },
      { id: 'tour-9', tag: 'AHMEDABAD', title: 'Homeopathy Tour', year: '2025', badgeColor: '#6D28D9', videoId: 'urZTpngOKMU', embedUrl: 'https://www.youtube.com/embed/urZTpngOKMU', heading: 'Homeopathy Tour', subheading: 'Medical & Health Sciences' },
      { id: 'tour-10', tag: 'BANGALORE', title: 'AI & Tech Tour', year: '2025', badgeColor: '#B45309', videoId: 'cl2LwPBkQbA', embedUrl: 'https://www.youtube.com/embed/cl2LwPBkQbA', heading: 'AI & Tech Tour', subheading: 'Emerging Technologies' },
      { id: 'tour-11', tag: 'MUMBAI', title: 'Leadership Tour', year: '2025', badgeColor: '#0F0445', videoId: 'P_gd-g92HFM', embedUrl: 'https://www.youtube.com/embed/P_gd-g92HFM', heading: 'Leadership Tour', subheading: 'Corporate Strategy & Vision' },
      { id: 'tour-12', tag: 'KERALA', title: 'Ayurveda Tour', year: '2025', badgeColor: '#c91763', videoId: 'Cy4rIpjHlH8', embedUrl: 'https://www.youtube.com/embed/Cy4rIpjHlH8', heading: 'Ayurveda Tour', subheading: 'Traditional Medicine & Wellness' }
    ];


    const $ = id => document.getElementById(id);
    const getThumb = tour => tour.thumb || `https://img.youtube.com/vi/${tour.videoId}/maxresdefault.jpg`;
    const getVideoUrl = tour => `${tour.embedUrl}${tour.embedUrl.includes('?') ? '&' : '?'}autoplay=1&enablejsapi=1&rel=0`;

    let currentTourIndex = 0, isVideoPlaying = false, isTransitioning = false;
    const totalTours = toursData.length;

    const els = {
      desktopSlider: $('desktopScreenSlider'),
      mobileSlider: $('mobileScreenSlider'),
      desktopIframe: $('desktopIframe'),
      mobileIframe: $('mobileIframe'),
      closeDesktop: $('closeVideoDesktop'),
      closeMobile: $('closeVideoMobile'),
      sideLeft: $('sideCardLeft'),
      sideRight: $('sideCardRight'),
      sideLeftSlider: $('sideCardLeftSlider'),
      sideRightSlider: $('sideCardRightSlider'),
      stage: $('puToursShowcase') || $('puToursStage'),
      center: $('deviceCenterWrapper'),
      dots: $('dotsTrack')
    };

    // ---- Pagination dots ----
    function initializeDots() {
      if (!els.dots) return;
      els.dots.innerHTML = '';
      toursData.forEach((t, i) => {
        const dot = document.createElement('button');
        dot.className = 'pu-tours-page-indicator-dot';
        dot.setAttribute('aria-label', `Go to ${t.title}`);
        dot.addEventListener('click', () => i !== currentTourIndex && slideToTour(i, i > currentTourIndex ? 'next' : 'prev'));
        els.dots.appendChild(dot);
      });
      updateDotsUI(0);
    }

    function updateDotsUI(active) {
      if (!els.dots) return;
      const dots = [...els.dots.querySelectorAll('.pu-tours-page-indicator-dot')];
      if (!dots.length) return;
      const visible = 5, step = 16;
      const start = totalTours <= visible ? 0
        : active <= 2 ? 0
          : active >= totalTours - 3 ? totalTours - visible
            : active - 2;
      els.dots.style.transform = `translateX(${-(start * step)}px)`;
      dots.forEach((dot, i) => {
        dot.classList.remove('active', 'dot-small', 'dot-tiny', 'dot-hidden');
        if (i === active) { dot.classList.add('active'); return; }
        const d = i - start;
        if (d < 0 || d >= visible) dot.classList.add('dot-hidden');
        else if ((d === 0 && start > 0) || (d === visible - 1 && start + visible < totalTours)) dot.classList.add('dot-small');
      });
    }

    // ---- Thumbnail / side-card face builders (desktop+mobile merged) ----
    function createThumbnail(tour, mobile) {
      const thumb = document.createElement('div');
      thumb.className = mobile ? 'pu-tours-page-mobile-thumbnail-view' : 'pu-tours-page-video-thumbnail-view';
      thumb.style.backgroundImage = `url('${getThumb(tour)}')`;
      const size = mobile ? 40 : 67;
      thumb.innerHTML = `<div class="pu-tours-page-play-btn-circle${mobile ? ' pu-tours-page-play-btn-mobile' : ''}" role="button" aria-label="Play Tour Video">
      <svg width="${size}" height="${size}" viewBox="0 0 67 67" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M23.4487 18.8018L48.9087 33.5011L23.4487 48.2004L23.4487 18.8018Z" fill="white"/>
      </svg></div>`;
      thumb.addEventListener('click', () => { if (!isVideoPlaying) startVideo(); });
      return thumb;
    }

    function createSideCardFace(tour) {
      const face = document.createElement('div');
      face.className = 'pu-tours-page-side-card-face';
      face.style.backgroundImage = `url('${getThumb(tour)}')`;
      return face;
    }

    // ---- Shared slide-in/out animation for any layer (center screen or side card) ----
    function slideLayer(container, selector, newEl, direction) {
      if (!container) return;
      const current = container.querySelector(selector);
      newEl.style.transform = direction === 'next' ? 'translateX(100%)' : 'translateX(-100%)';
      container.appendChild(newEl);
      void newEl.offsetWidth; // force reflow
      newEl.style.transform = 'translateX(0)';
      if (current) {
        current.style.transform = direction === 'next' ? 'translateX(-100%)' : 'translateX(100%)';
        current.style.opacity = '0.4';
        setTimeout(() => current.remove(), 500);
      }
    }

    function initializeSideCards() {
      const l = (currentTourIndex - 1 + totalTours) % totalTours;
      const r = (currentTourIndex + 1) % totalTours;
      els.sideLeftSlider?.appendChild(createSideCardFace(toursData[l]));
      els.sideRightSlider?.appendChild(createSideCardFace(toursData[r]));
    }

    function slideToTour(target, direction = 'next') {
      if (isTransitioning) return;
      isTransitioning = true;
      stopVideo();

      currentTourIndex = (target + totalTours) % totalTours;
      const tour = toursData[currentTourIndex];
      const l = (currentTourIndex - 1 + totalTours) % totalTours;
      const r = (currentTourIndex + 1) % totalTours;

      slideLayer(els.desktopSlider, '.pu-tours-page-video-thumbnail-view', createThumbnail(tour, false), direction);
      slideLayer(els.mobileSlider, '.pu-tours-page-mobile-thumbnail-view', createThumbnail(tour, true), direction);
      slideLayer(els.sideLeftSlider, '.pu-tours-page-side-card-face', createSideCardFace(toursData[l]), direction);
      slideLayer(els.sideRightSlider, '.pu-tours-page-side-card-face', createSideCardFace(toursData[r]), direction);

      setTimeout(() => { isTransitioning = false; }, 500);
      updateDotsUI(currentTourIndex);
    }

    const nextSlide = () => slideToTour(currentTourIndex + 1, 'next');
    const prevSlide = () => slideToTour(currentTourIndex - 1, 'prev');

    // ---- Video playback ----
    function startVideo() {
      isVideoPlaying = true;
      const url = getVideoUrl(toursData[currentTourIndex]);
      const desktop = window.innerWidth >= 768;
      const iframe = desktop ? els.desktopIframe : els.mobileIframe;
      const closeBtn = desktop ? els.closeDesktop : els.closeMobile;
      if (iframe) { iframe.src = url; iframe.classList.add('active'); }
      if (closeBtn) closeBtn.style.display = 'flex';
    }

    function stopVideo() {
      isVideoPlaying = false;
      [els.desktopIframe, els.mobileIframe].forEach(f => { if (f) { f.src = ''; f.classList.remove('active'); } });
      [els.closeDesktop, els.closeMobile].forEach(b => { if (b) b.style.display = 'none'; });
    }

    [els.closeDesktop, els.closeMobile].forEach(btn => btn?.addEventListener('click', e => { e.stopPropagation(); stopVideo(); }));
    els.sideLeft?.addEventListener('click', prevSlide);
    els.sideRight?.addEventListener('click', nextSlide);

    // ---- Two-finger desktop trackpad slide ----
    let wheelLocked = false, wheelAccum = 0, wheelEndTimer = null;
    els.stage?.addEventListener('wheel', e => {
      if (Math.abs(e.deltaX) <= Math.abs(e.deltaY) || Math.abs(e.deltaX) <= 10) return;
      e.preventDefault();
      clearTimeout(wheelEndTimer);
      wheelEndTimer = setTimeout(() => { wheelLocked = false; wheelAccum = 0; }, 200);
      if (wheelLocked || isTransitioning) return;
      wheelAccum += e.deltaX;
      if (Math.abs(wheelAccum) >= 24) {
        wheelAccum > 0 ? nextSlide() : prevSlide();
        wheelLocked = true;
        wheelAccum = 0;
      }
    }, { passive: false });

    // ---- Drag / one-finger mobile touch ----
    let startX = 0, startY = 0, deltaX = 0, dragging = false, isTouch = false;

    function dragStart(x, y, touch) {
      if (isVideoPlaying || isTransitioning) return;
      startX = x; startY = y; deltaX = 0; dragging = true; isTouch = touch;
      [els.center, els.sideLeft, els.sideRight].forEach(el => el?.classList.add('is-dragging'));
    }

    function dragMove(x, y) {
      if (!dragging) return;
      const dx = x - startX, dy = y - startY;
      if (isTouch && Math.abs(dy) > Math.abs(dx) * 1.5 && Math.abs(dx) < 15) return; // natural vertical scroll
      deltaX = dx;
      const px = dx * 0.35;
      if (els.center) els.center.style.transform = `translateX(${px}px)`;
      els.sideLeft?.style.setProperty('--drag-offset', `${px}px`);
      els.sideRight?.style.setProperty('--drag-offset', `${px}px`);
    }

    function dragEnd() {
      if (!dragging) return;
      dragging = false;
      if (els.center) { els.center.classList.remove('is-dragging'); els.center.style.transform = ''; }
      [els.sideLeft, els.sideRight].forEach(el => { el?.classList.remove('is-dragging'); el?.style.removeProperty('--drag-offset'); });
      if (Math.abs(deltaX) > 35) (deltaX < 0 ? nextSlide : prevSlide)();
      deltaX = 0;
    }

    if (els.stage) {
      els.stage.addEventListener('touchstart', e => e.touches.length === 1 && dragStart(e.touches[0].clientX, e.touches[0].clientY, true), { passive: true });
      els.stage.addEventListener('touchmove', e => dragging && e.touches.length === 1 && dragMove(e.touches[0].clientX, e.touches[0].clientY), { passive: true });
      els.stage.addEventListener('touchend', dragEnd);
      els.stage.addEventListener('touchcancel', dragEnd);
      els.stage.addEventListener('mousedown', e => {
        if (e.target.closest('.pu-tours-page-play-btn-circle, .pu-tours-page-btn-close-video')) return;
        dragStart(e.clientX, e.clientY, false);
      });
      window.addEventListener('mousemove', e => !isTouch && dragMove(e.clientX, e.clientY));
      window.addEventListener('mouseup', () => !isTouch && dragEnd());
    }

    // ---- Keyboard ----
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && isVideoPlaying) stopVideo();
      else if (e.key === 'ArrowRight') nextSlide();
      else if (e.key === 'ArrowLeft') prevSlide();
    });

    // ---- Init ----
    initializeDots();
    initializeSideCards();

    // Wire up the server-rendered default thumbnail play buttons (tour 1, shown on load)
    [['playButtonDesktop', 'desktopThumbnail'], ['playButtonMobile', 'mobileThumbnail']].forEach(([playId, thumbId]) => {
      $(playId)?.addEventListener('click', e => { e.stopPropagation(); startVideo(); });
      $(thumbId)?.addEventListener('click', () => { if (!isVideoPlaying) startVideo(); });
    });

    // ---- Why It Matters Slick Slider ----
    if (typeof jQuery !== 'undefined') {
      const slider = jQuery('.pu-tours-why-slider');
      const progressBar = jQuery('#whyProgressBar');

      if (slider.length) {
        function updateProgress(slick, nextSlide) {
          // slick.options.slidesToShow safely gives the current active slidesToShow
          let maxSlide = slick.slideCount - slick.options.slidesToShow;
          let calc = 100; // default to 100% if no scrolling is possible
          if (maxSlide > 0) {
            calc = ((nextSlide + 1) / (maxSlide + 1)) * 100;
          }
          progressBar.css('width', calc + '%');
        }

        slider.on('beforeChange', function (event, slick, currentSlide, nextSlide) {
          updateProgress(slick, nextSlide);
        });

        slider.slick({
          slidesToShow: 3,
          slidesToScroll: 1,
          arrows: true,
          prevArrow: jQuery('.pu-tours-why-prev'),
          nextArrow: jQuery('.pu-tours-why-next'),
          infinite: false,
          responsive: [
            {
              breakpoint: 1200,
              settings: {
                slidesToShow: 2
              }
            },
            {
              breakpoint: 768,
              settings: {
                slidesToShow: 1
              }
            }
          ]
        });

        if (slider.slick('getSlick').slideCount) {
          updateProgress(slider.slick('getSlick'), 0);
        }

        let whyWheelLock = false;
        slider.on('wheel', function(e) {
          if (Math.abs(e.originalEvent.deltaX) > Math.abs(e.originalEvent.deltaY) && Math.abs(e.originalEvent.deltaX) > 10) {
            e.preventDefault();
            if (whyWheelLock) return;
            whyWheelLock = true;
            if (e.originalEvent.deltaX > 0) {
              jQuery(this).slick('slickNext');
            } else {
              jQuery(this).slick('slickPrev');
            }
            setTimeout(() => { whyWheelLock = false; }, 400);
          }
        });
      }

      // ---- Leadership Spotlight Slick Slider ----
      const leadershipSlider = jQuery('.pu-tours-leadership-slider');
      const leadershipProgressBar = jQuery('#leadershipProgressBar');

      if (leadershipSlider.length) {
        function updateLeadershipProgress(slick, nextSlide) {
          let maxSlide = slick.slideCount - slick.options.slidesToShow;
          let calc = 100;
          if (maxSlide > 0) {
            calc = ((nextSlide + 1) / (maxSlide + 1)) * 100;
          }
          leadershipProgressBar.css('width', calc + '%');
        }

        leadershipSlider.on('beforeChange', function (event, slick, currentSlide, nextSlide) {
          // Only update progress for the main slider, ignore nested sliders
          if (event.target !== event.currentTarget) return;
          updateLeadershipProgress(slick, nextSlide);
        });

        leadershipSlider.slick({
          slidesToShow: 3,
          slidesToScroll: 1,
          arrows: true,
          prevArrow: jQuery('.pu-tours-leadership-prev'),
          nextArrow: jQuery('.pu-tours-leadership-next'),
          infinite: false,
          responsive: [
            {
              breakpoint: 1200,
              settings: {
                slidesToShow: 2
              }
            },
            {
              breakpoint: 768,
              settings: {
                slidesToShow: 1
              }
            }
          ]
        });

        if (leadershipSlider.slick('getSlick').slideCount) {
          updateLeadershipProgress(leadershipSlider.slick('getSlick'), 0);
        }

        let leadershipWheelLock = false;
        leadershipSlider.on('wheel', function(e) {
          if (Math.abs(e.originalEvent.deltaX) > Math.abs(e.originalEvent.deltaY) && Math.abs(e.originalEvent.deltaX) > 10) {
            e.preventDefault();
            if (leadershipWheelLock) return;
            leadershipWheelLock = true;
            if (e.originalEvent.deltaX > 0) {
              jQuery(this).slick('slickNext');
            } else {
              jQuery(this).slick('slickPrev');
            }
            setTimeout(() => { leadershipWheelLock = false; }, 400);
          }
        });

        // Initialize nested speaker slider for each card
        jQuery('.pu-tours-speaker-slider').slick({
          slidesToShow: 1,
          slidesToScroll: 1,
          arrows: false,
          dots: true,
          autoplay: true,
          autoplaySpeed: 3000,
          infinite: true
        });
      }
    }

    // ---- Evidence Directory Logos Show More ----
    if (typeof jQuery !== 'undefined') {
      jQuery(document).on('click', '.pu-tours-show-more-logos', function () {
        // Find the parent container
        const container = jQuery(this).closest('.pu-tours-evidence-logos');
        // Show the hidden logos
        container.find('.pu-tours-hidden-logo').removeClass('d-none');
        // Hide the "more" button itself
        jQuery(this).addClass('d-none');
      });
    }

    // ---- Evidence Directory Filtering ----
    const cards = Array.from(document.querySelectorAll('.tour-card'));
    const typeButtons = Array.from(document.querySelectorAll('.pu-tours-filter-btn'));
    const facultySelect = document.getElementById('faculty-filter');
    const searchInput = document.getElementById('tour-search');

    const viewAllBtn = document.getElementById('view-all-tours-btn');
    const viewAllContainer = document.getElementById('view-all-tours-container');

    let activeType = 'all';
    let showingAll = false;

    if (cards.length > 0 && facultySelect && searchInput) {
      const loadCardIframes = (card) => {
        card.querySelectorAll('iframe[data-src]').forEach(frame => {
          frame.src = frame.dataset.src;
          frame.removeAttribute('data-src'); // so it only loads once
        });
      };

      const applyFilters = () => {
        const query = searchInput.value.trim().toLowerCase();
        const faculty = facultySelect.value;

        let visibleCount = 0;

        cards.forEach(card => {
          const typeMatch = activeType === 'all' || card.dataset.type === activeType;
          const facultyMatch = faculty === 'all' || card.dataset.faculty === faculty;

          let searchMatch = true;
          if (query) {
            searchMatch = (card.dataset.search || '').includes(query);
          }

          const show = typeMatch && facultyMatch && searchMatch;

          if (show) {
            visibleCount++;
            if (!showingAll && visibleCount > 6) {
              card.style.setProperty('display', 'none', 'important');
            } else {
              card.style.setProperty('display', 'block', 'important');
              loadCardIframes(card); // load only once the card is actually visible
            }
          } else {
            card.style.setProperty('display', 'none', 'important');
          }
        });

        if (viewAllContainer) {
          if (!showingAll && visibleCount > 6) {
            viewAllContainer.style.setProperty('display', 'block', 'important');
          } else {
            viewAllContainer.style.setProperty('display', 'none', 'important');
          }
        }
      };

      typeButtons.forEach(button => button.addEventListener('click', () => {
        activeType = button.dataset.filter;
        typeButtons.forEach(item => {
          const selected = item === button;
          item.classList.toggle('active', selected);
        });
        showingAll = false;
        applyFilters();
      }));

      searchInput.addEventListener('input', () => {
        showingAll = false;
        applyFilters();
      });
      facultySelect.addEventListener('change', () => {
        showingAll = false;
        applyFilters();
      });

      if (viewAllBtn) {
        viewAllBtn.addEventListener('click', () => {
          showingAll = true;
          applyFilters();
        });
      }

      // Initial setup
      applyFilters();
    }

    // Organization Tabs Logic
    const orgButtons = document.querySelectorAll('.pu-tours-org-btn');
    const orgGrids = document.querySelectorAll('.pu-tours-org-grid');

    if (orgButtons.length > 0) {
      orgButtons.forEach(button => {
        button.addEventListener('click', function (e) {
          e.preventDefault();

          // Get target
          const targetId = this.getAttribute('data-target');

          // Update active class on buttons
          orgButtons.forEach(btn => btn.classList.remove('active'));
          this.classList.add('active');

          // Hide all grids
          orgGrids.forEach(grid => {
            grid.style.display = 'none';
          });

          // Show target grid
          const targetGrid = document.querySelector(targetId);
          if (targetGrid) {
            targetGrid.style.display = 'grid';
          }
        });
      });
    }

    // Video Exposure Slick Slider
    const $videoSlider = jQuery('.pu-tours-video-exposure-slider');
    if ($videoSlider.length) {
      $videoSlider.on('init reInit afterChange', function (event, slick, currentSlide) {
        const i = (currentSlide ? currentSlide : 0);
        const progressBar = jQuery('#video-slider-progress');
        if (progressBar.length) {
          const slideCount = slick.slideCount;
          const width = ((i + 1) / slideCount) * 100;
          progressBar.css('width', width + '%');
        }
      });

      $videoSlider.slick({
        centerMode: true,
        variableWidth: true,
        slidesToShow: 1,
        speed: 800,
        dots: false,
        arrows: true,
        infinite: true,
        prevArrow: jQuery('.pu-tours-video-exposure-prev'),
        nextArrow: jQuery('.pu-tours-video-exposure-next'),
        responsive: [
          {
            breakpoint: 992,
            settings: {
              centerPadding: '10%'
            }
          },
          {
            breakpoint: 768,
            settings: {
              centerPadding: '5%'
            }
          }
        ]
      });
    }

  });

  function initVoicesSlider() {
    if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
      var $ = jQuery;

      $('.pu-tours-voices-slider').each(function () {
        var $slider = $(this);
        var $wrapper = $slider.closest('.pu-tours-voices-slick-wrapper');
        var $progressBar = $wrapper.find('.pu-tours-voices-progress-bar');

        if (!$slider.hasClass('slick-initialized')) {

          var slideCount = $slider.children().length;
          if (slideCount === 1) {
            $slider.append($slider.children().clone());
            $slider.append($slider.children().clone());
            $slider.append($slider.children().clone());
          } else if (slideCount === 2) {
            $slider.append($slider.children().clone());
          }

          function updateProgressBar(slick, currentSlide) {
            if (slick.slideCount > 0) {
              const calcProgress = ((currentSlide + 1) / slick.slideCount) * 100;
              $progressBar.css('width', calcProgress + '%');
            }
          }

          function updateInstagramDots(slick, currentSlide) {
            var $dots = $slider.find('.slick-dots li');
            var totalDots = $dots.length;
            var maxVisible = 5;

            $dots.removeClass('pu-tours-voices-dot-near pu-tours-voices-dot-far');

            if (totalDots <= maxVisible) {
              $dots.css('transform', 'translateX(0px)');
              return;
            }

            var translateIndex = 0;

            if (currentSlide <= 2) {
              translateIndex = 0;
            } else if (currentSlide >= totalDots - 3) {
              translateIndex = totalDots - maxVisible;
            } else {
              translateIndex = currentSlide - 2;
            }

            var moveAmount = translateIndex * 14;
            $dots.css('transform', 'translateX(-' + moveAmount + 'px)');

            $dots.each(function (index) {
              var distance = Math.abs(index - currentSlide);
              if (distance === 2) {
                $(this).addClass('pu-tours-voices-dot-near');
              } else if (distance >= 3) {
                $(this).addClass('pu-tours-voices-dot-far');
              }
            });
          }

          $slider.on('init', function (event, slick) {
            updateProgressBar(slick, 0);
            updateInstagramDots(slick, 0);
          });

          $slider.on('beforeChange', function (event, slick, currentSlide, nextSlide) {
            updateProgressBar(slick, nextSlide);
            updateInstagramDots(slick, nextSlide);
          });

          $slider.slick({
            slidesToShow: 1.5,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 5000,
            infinite: false,
            arrows: true,
            prevArrow: $wrapper.find('.pu-tours-voices-btn-prev'),
            nextArrow: $wrapper.find('.pu-tours-voices-btn-next'),
            dots: false,
            responsive: [
              {
                breakpoint: 1200,
                settings: {
                  slidesToShow: 1.5
                }
              },
              {
                breakpoint: 1024,
                settings: {
                  slidesToShow: 1.2
                }
              },
              {
                breakpoint: 768,
                settings: {
                  slidesToShow: 1.05,
                  arrows: false,
                  dots: true
                }
              }
            ]
          });

          let voicesWheelLock = false;
          $slider.on('wheel', function(e) {
            if (Math.abs(e.originalEvent.deltaX) > Math.abs(e.originalEvent.deltaY) && Math.abs(e.originalEvent.deltaX) > 10) {
              e.preventDefault();
              if (voicesWheelLock) return;
              voicesWheelLock = true;
              if (e.originalEvent.deltaX > 0) {
                jQuery(this).slick('slickNext');
              } else {
                jQuery(this).slick('slickPrev');
              }
              setTimeout(() => { voicesWheelLock = false; }, 400);
            }
          });
        }
      });
    } else {
      setTimeout(initVoicesSlider, 50);
    }
  }

 document.addEventListener('DOMContentLoaded', initVoicesSlider);

  /* =========================================================
     FAQ ACCORDION
     ========================================================= */
  document.addEventListener('DOMContentLoaded', function () {
    const detailsElements = document.querySelectorAll('.pu-tours-faq-details');
    if (detailsElements.length > 0) {
      detailsElements.forEach(function (detail) {
        const summary = detail.querySelector('.pu-tours-faq-summary');
        if (summary) {
          summary.addEventListener('click', function (e) {
            e.preventDefault();
            if (detail.hasAttribute('open')) {
              detail.classList.add('closing');
              setTimeout(function () {
                detail.removeAttribute('open');
                detail.classList.remove('closing');
              }, 300);
            } else {
              detailsElements.forEach(function (otherDetail) {
                if (otherDetail !== detail && otherDetail.hasAttribute('open')) {
                  otherDetail.classList.add('closing');
                  setTimeout(function () {
                    otherDetail.removeAttribute('open');
                    otherDetail.classList.remove('closing');
                  }, 300);
                }
              });
              detail.setAttribute('open', '');
            }
          });
        }
      });
    }

    /* =========================================================
       FAQ VIEW MORE
       ========================================================= */
    const viewMoreBtn = document.getElementById('pu-tours-faq-view-more-btn');
    const hiddenFaqs = document.querySelectorAll('.pu-tours-faq-hidden');
    if (viewMoreBtn) {
      viewMoreBtn.addEventListener('click', function (e) {
        e.preventDefault();
        let isHidden = false;
        hiddenFaqs.forEach(function (faq) {
          if (faq.classList.contains('d-none')) {
            faq.classList.remove('d-none');
            isHidden = true;
          } else {
            faq.classList.add('d-none');
            faq.removeAttribute('open');
          }
        });
        if (isHidden) {
          viewMoreBtn.innerHTML = 'View less &uarr;';
        } else {
          viewMoreBtn.innerHTML = 'View more &darr;';
        }
      });
    }
  });

  /* =========================================================
     INCUBATION SLIDER
     ========================================================= */
  document.addEventListener("DOMContentLoaded", function () {
    function initIncubationSlider() {
      if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
        var $slider = jQuery('.incubation-slick-slider');
        if ($slider.length && !$slider.hasClass('slick-initialized')) {
          $slider.slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 4000,
            infinite: true,
            arrows: false,
            dots: true,
            appendDots: jQuery('.incubation-dots-container'),
            fade: false,
            cssEase: 'ease-in-out'
          });
        }
      } else {
        setTimeout(initIncubationSlider, 100);
      }
    }
    initIncubationSlider();

    /* =========================================================
       WHAT IS SLIDER
       ========================================================= */
    function initWhatIsSlider() {
      if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
        var $slider = jQuery('.pu-tours-what-is-slider');
        if ($slider.length && !$slider.hasClass('slick-initialized')) {
          // Only initialize slick on small screens to match max-width 360px request
          if (window.innerWidth <= 767) {
            $slider.slick({
              slidesToShow: 1.15,
              slidesToScroll: 1,
              infinite: false,
              arrows: false,
              dots: true,
              appendDots: jQuery('.pu-tours-what-is-dots-container')
            });
          }

          // Re-check on resize
          jQuery(window).on('resize', function () {
            if (window.innerWidth <= 767) {
              if (!$slider.hasClass('slick-initialized')) {
                $slider.slick({
                  slidesToShow: 1.15,
                  slidesToScroll: 1,
                  infinite: false,
                  arrows: false,
                  dots: true,
                  appendDots: jQuery('.pu-tours-what-is-dots-container')
                });
              }
            } else {
              if ($slider.hasClass('slick-initialized')) {
                $slider.slick('unslick');
              }
            }
          });
        }
      } else {
        setTimeout(initWhatIsSlider, 100);
      }
    }
    initWhatIsSlider();
    /* =========================================================
       PROCESS SLIDER
       ========================================================= */
    function initProcessSlider() {
      if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
        var $slider = jQuery('.pu-tours-process-slider');
        if ($slider.length && !$slider.hasClass('slick-initialized')) {
          // Initialize slick on small screens and tablets
          if (window.innerWidth <= 991) {
            $slider.slick({
              slidesToShow: window.innerWidth <= 767 ? 1.15 : 2.15,
              slidesToScroll: 1,
              infinite: false,
              arrows: false,
              dots: true,
              appendDots: jQuery('.pu-tours-process-dots-container')
            });
          }

          // Re-check on resize
          jQuery(window).on('resize', function () {
            if (window.innerWidth <= 991) {
              if (!$slider.hasClass('slick-initialized')) {
                $slider.slick({
                  slidesToShow: window.innerWidth <= 767 ? 1.15 : 2.15,
                  slidesToScroll: 1,
                  infinite: false,
                  arrows: false,
                  dots: true,
                  appendDots: jQuery('.pu-tours-process-dots-container')
                });
              } else {
                // Update slidesToShow dynamically on resize if already initialized
                $slider.slick('slickSetOption', 'slidesToShow', window.innerWidth <= 767 ? 1.15 : 2.15, true);
              }
            } else {
              if ($slider.hasClass('slick-initialized')) {
                $slider.slick('unslick');
              }
            }
          });
        }
      } else {
        setTimeout(initProcessSlider, 100);
      }
    }
    initProcessSlider();

    /* =========================================================
       CAREERS SLIDER
       ========================================================= */
    function initCareersSlider() {
      if (typeof jQuery !== 'undefined' && jQuery.fn.slick) {
        var $slider = jQuery('.pu-tours-career-slider');
        if ($slider.length && !$slider.hasClass('slick-initialized')) {
          // Initialize slick on small screens and tablets
          if (window.innerWidth <= 991) {
            $slider.slick({
              slidesToShow: window.innerWidth <= 767 ? 1.1 : 1.5,
              slidesToScroll: 1,
              infinite: false,
              arrows: false,
              dots: true,
              appendDots: jQuery('.pu-tours-career-dots-container')
            });
          }

          // Re-check on resize
          jQuery(window).on('resize', function () {
            if (window.innerWidth <= 991) {
              if (!$slider.hasClass('slick-initialized')) {
                $slider.slick({
                  slidesToShow: window.innerWidth <= 767 ? 1.1 : 1.5,
                  slidesToScroll: 1,
                  infinite: false,
                  arrows: false,
                  dots: true,
                  appendDots: jQuery('.pu-tours-career-dots-container')
                });
              } else {
                $slider.slick('slickSetOption', 'slidesToShow', window.innerWidth <= 767 ? 1.1 : 1.5, true);
              }
            } else {
              if ($slider.hasClass('slick-initialized')) {
                $slider.slick('unslick');
              }
            }
          });
        }
      } else {
        setTimeout(initCareersSlider, 100);
      }
    }
    initCareersSlider();
  });

  // Scroll to Evidence Directory without changing URL
  document.getElementById('browse-tours-btn').addEventListener('click', function (e) {
    e.preventDefault();
    document.getElementById('evidence-directory').scrollIntoView({
      behavior: 'smooth'
    });
  }); // <--- This closes the first button properly!

  // Scroll to Leadership Spotlight without changing URL
  document.getElementById('meet-leaders-btn').addEventListener('click', function (e) {
    e.preventDefault();
    document.getElementById('leadership-spotlight').scrollIntoView({
      behavior: 'smooth'
    });
  }); // <--- This closes the second button properly!

  // Scroll to Consultancy/Callback form without changing URL
  document.getElementById('talk-counsellor-btn').addEventListener('click', function (e) {
    e.preventDefault();
    document.getElementById('get-consultancy').scrollIntoView({
      behavior: 'smooth'
    });
  });

</script>

<?php get_footer(); ?>