@extends("frontend.layout.app")

@section("body")

<main class="main">

  <!-- Hero Section -->
  <section id="hero" class="hero section dark-background">
    <img src="https://images.unsplash.com/photo-1761839257870-06874bda71b5?q=80&w=1169&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDF8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="" data-aos="fade-in">
    <div class="container d-flex flex-column align-items-center justify-content-center text-center" data-aos="fade-up" data-aos-delay="100">
      <h2>I am Diganta Sikder</h2>
      <p><span class="typed" data-typed-items=" Developer, Freelancer"></span></p>
    </div>
  </section><!-- /Hero Section -->

  <!-- About Section -->
  @include('frontend.about')
  <!-- /About Section -->

 <!-- Resume Section -->
<section id="resume" class="resume py-5" style="background: linear-gradient(135deg, #f8f9ff 0%, #eef1ff 100%);">
  <div class="container py-5">
    <!-- Section Header -->
    <div class="row justify-content-center mb-5">
      <div class="col-lg-8 text-center" data-aos="fade-up">
        <h6 class="text-primary text-uppercase fw-bold mb-3">Resume</h6>
        <h2 class="fw-bold mb-3">Professional Journey</h2>
        <p class="text-muted lead">A comprehensive overview of my education, experience, and achievements</p>
      </div>
    </div>

    <div class="row g-5">
      <!-- Left Column: Education -->
      <div class="col-lg-6">
        <!-- Summary Card -->
        <div class="card border-0 shadow-lg rounded-4 mb-5" data-aos="fade-up" data-aos-delay="100">
          <div class="card-header bg-primary bg-gradient text-white py-4 rounded-top-4">
            <h4 class="fw-bold mb-0 text-center"><i class="bi bi-person-badge me-2"></i>Professional Summary</h4>
          </div>
          <div class="card-body p-4">
            <div class="d-flex align-items-center mb-4">
              <div class="flex-shrink-0">
                <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                  <i class="bi bi-person-workspace text-primary fs-2"></i>
                </div>
              </div>
              <div class="flex-grow-1 ms-4">
                <h4 class="fw-bold mb-1">Brandon Johnson</h4>
                <p class="text-primary fw-semibold mb-2">Senior Graphic Designer</p>
                <p class="text-muted small mb-0">3+ Years of Experience</p>
              </div>
            </div>
            
            <div class="mb-4">
              <p class="text-dark">
                Innovative and deadline-driven Graphic Designer with 3+ years of experience designing 
                and developing user-centered digital/print marketing material from initial concept 
                to final, polished deliverable.
              </p>
            </div>
            
            <div class="row g-3">
              <div class="col-md-6">
                <div class="d-flex align-items-center">
                  <i class="bi bi-geo-alt text-primary me-3"></i>
                  <span class="text-dark">Portland par 127, Orlando, FL</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="d-flex align-items-center">
                  <i class="bi bi-telephone text-primary me-3"></i>
                  <span class="text-dark">(123) 456-7891</span>
                </div>
              </div>
              <div class="col-md-12 mt-2">
                <div class="d-flex align-items-center">
                  <i class="bi bi-envelope text-primary me-3"></i>
                  <span class="text-dark">alice.barkley@example.com</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Education Timeline -->
        <div class="card border-0 shadow-lg rounded-4" data-aos="fade-up" data-aos-delay="150">
          <div class="card-header bg-primary bg-gradient text-white py-4 rounded-top-4">
            <h4 class="fw-bold mb-0 text-center"><i class="bi bi-mortarboard me-2"></i>Education</h4>
          </div>
          <div class="card-body p-4">
            <div class="timeline">
              <!-- Master's Degree -->
              <div class="timeline-item position-relative ps-5 pb-4">
                <div class="timeline-marker position-absolute start-0 top-0 bg-primary rounded-circle border border-4 border-white shadow"></div>
                <div class="timeline-content">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="fw-bold mb-0">Master of Fine Arts & Graphic Design</h5>
                    <span class="badge bg-primary rounded-pill">2015 - 2016</span>
                  </div>
                  <p class="text-primary mb-2">
                    <i class="bi bi-building me-1"></i>Rochester Institute of Technology, Rochester, NY
                  </p>
                  <p class="text-dark mb-0">
                    Specialized in advanced graphic design principles, digital media, and creative direction. 
                    Graduated with honors and received the Creative Excellence Award.
                  </p>
                </div>
              </div>

              <!-- Bachelor's Degree -->
              <div class="timeline-item position-relative ps-5 pb-4">
                <div class="timeline-marker position-absolute start-0 top-0 bg-success rounded-circle border border-4 border-white shadow"></div>
                <div class="timeline-content">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="fw-bold mb-0">Bachelor of Fine Arts & Graphic Design</h5>
                    <span class="badge bg-success rounded-pill">2010 - 2014</span>
                  </div>
                  <p class="text-primary mb-2">
                    <i class="bi bi-building me-1"></i>Rochester Institute of Technology, Rochester, NY
                  </p>
                  <p class="text-dark mb-0">
                    Focused on foundational design principles, typography, and visual communication. 
                    Served as President of the Graphic Design Student Association.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Experience -->
      <div class="col-lg-6">
        <!-- Experience Timeline -->
        <div class="card border-0 shadow-lg rounded-4" data-aos="fade-up" data-aos-delay="200">
          <div class="card-header bg-primary bg-gradient text-white py-4 rounded-top-4">
            <h4 class="fw-bold mb-0 text-center"><i class="bi bi-briefcase me-2"></i>Professional Experience</h4>
          </div>
          <div class="card-body p-4">
            <div class="timeline">
              <!-- Current Job -->
              <div class="timeline-item position-relative ps-5 pb-4">
                <div class="timeline-marker position-absolute start-0 top-0 bg-primary rounded-circle border border-4 border-white shadow"></div>
                <div class="timeline-content">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="fw-bold mb-0">Senior Graphic Design Specialist</h5>
                    <span class="badge bg-primary rounded-pill">2019 - Present</span>
                  </div>
                  <p class="text-primary mb-3">
                    <i class="bi bi-building me-1"></i>Experion, New York, NY
                  </p>
                  <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                      <i class="bi bi-check-circle-fill text-primary me-2"></i>
                      Lead design, development, and implementation of graphic materials
                    </li>
                    <li class="mb-2">
                      <i class="bi bi-check-circle-fill text-primary me-2"></i>
                      Delegate tasks to 7-member design team and provide project counsel
                    </li>
                    <li class="mb-2">
                      <i class="bi bi-check-circle-fill text-primary me-2"></i>
                      Supervise quality assessment of all graphic materials
                    </li>
                    <li class="mb-0">
                      <i class="bi bi-check-circle-fill text-primary me-2"></i>
                      Manage production budgets ranging from $2,000 - $25,000
                    </li>
                  </ul>
                </div>
              </div>

              <!-- Previous Job -->
              <div class="timeline-item position-relative ps-5 pb-4">
                <div class="timeline-marker position-absolute start-0 top-0 bg-warning rounded-circle border border-4 border-white shadow"></div>
                <div class="timeline-content">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="fw-bold mb-0">Graphic Design Specialist</h5>
                    <span class="badge bg-warning rounded-pill">2017 - 2018</span>
                  </div>
                  <p class="text-primary mb-3">
                    <i class="bi bi-building me-1"></i>Stepping Stone Advertising, New York, NY
                  </p>
                  <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                      <i class="bi bi-check-circle-fill text-warning me-2"></i>
                      Developed marketing programs including logos and brochures
                    </li>
                    <li class="mb-2">
                      <i class="bi bi-check-circle-fill text-warning me-2"></i>
                      Managed up to 5 projects simultaneously under pressure
                    </li>
                    <li class="mb-2">
                      <i class="bi bi-check-circle-fill text-warning me-2"></i>
                      Consulted with clients on appropriate graphic design solutions
                    </li>
                    <li class="mb-0">
                      <i class="bi bi-check-circle-fill text-warning me-2"></i>
                      Created 4+ design presentations monthly for clients
                    </li>
                  </ul>
                </div>
              </div>

              <!-- Skills Section -->
              <div class="mt-5 pt-4 border-top">
                <h5 class="fw-bold mb-4">Core Competencies</h5>
                <div class="row g-3">
                  <div class="col-sm-6">
                    <div class="d-flex align-items-center">
                      <div class="bg-primary bg-opacity-10 rounded-2 p-2 me-3">
                        <i class="bi bi-palette text-primary"></i>
                      </div>
                      <div>
                        <h6 class="fw-bold mb-0">Visual Design</h6>
                        <p class="text-muted small mb-0">Adobe Creative Suite</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="d-flex align-items-center">
                      <div class="bg-primary bg-opacity-10 rounded-2 p-2 me-3">
                        <i class="bi bi-layout-text-sidebar text-primary"></i>
                      </div>
                      <div>
                        <h6 class="fw-bold mb-0">Layout Design</h6>
                        <p class="text-muted small mb-0">Print & Digital Media</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="d-flex align-items-center">
                      <div class="bg-primary bg-opacity-10 rounded-2 p-2 me-3">
                        <i class="bi bi-people text-primary"></i>
                      </div>
                      <div>
                        <h6 class="fw-bold mb-0">Team Leadership</h6>
                        <p class="text-muted small mb-0">Project Management</p>
                      </div>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="d-flex align-items-center">
                      <div class="bg-primary bg-opacity-10 rounded-2 p-2 me-3">
                        <i class="bi bi-bullseye text-primary"></i>
                      </div>
                      <div>
                        <h6 class="fw-bold mb-0">Brand Strategy</h6>
                        <p class="text-muted small mb-0">Marketing Materials</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Download Resume Button -->
    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="300">
      <a href="#" class="btn btn-primary btn-lg px-5 py-3">
        <i class="bi bi-download me-2"></i>Download Full Resume
      </a>
    </div>
  </div>
</section>



 <!-- Services Section -->
<section id="services" class="services section py-5" style="background: linear-gradient(135deg, #fdfbfb, #ebedee);">
  <div class="container section-title text-center mb-5" data-aos="fade-up">
    <h2 class="fw-bold">Services</h2>
    <p class="text-muted">We provide modern solutions tailored to your needs with creativity and efficiency.</p>
  </div>

  <div class="container">
    <div class="row g-4">

      <!-- Service Item -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="service-item p-4 bg-white rounded-4 shadow-lg h-100 position-relative text-center hover-zoom">
          <div class="icon mb-3">
            <i class="bi bi-activity fs-1 text-primary"></i>
          </div>
          <h3 class="fw-bold mb-2">Nesciunt Mete</h3>
          <p class="text-muted">Provident nihil minus qui consequatur non omnis maiores. Eos accusantium minus dolores iure perferendis tempore et consequatur.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="service-item p-4 bg-white rounded-4 shadow-lg h-100 position-relative text-center hover-zoom">
          <div class="icon mb-3">
            <i class="bi bi-broadcast fs-1 text-success"></i>
          </div>
          <h3 class="fw-bold mb-2">Eosle Commodi</h3>
          <p class="text-muted">Ut autem aut autem non a. Sint sint sit facilis nam iusto sint. Libero corrupti neque eum hic non ut nesciunt dolorem.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="service-item p-4 bg-white rounded-4 shadow-lg h-100 position-relative text-center hover-zoom">
          <div class="icon mb-3">
            <i class="bi bi-easel fs-1 text-warning"></i>
          </div>
          <h3 class="fw-bold mb-2">Ledo Markt</h3>
          <p class="text-muted">Ut excepturi voluptatem nisi sed. Quidem fuga consequatur. Minus ea aut. Vel qui id voluptas adipisci eos earum corrupti.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="service-item p-4 bg-white rounded-4 shadow-lg h-100 position-relative text-center hover-zoom">
          <div class="icon mb-3">
            <i class="bi bi-bounding-box-circles fs-1 text-danger"></i>
          </div>
          <h3 class="fw-bold mb-2">Asperiores Commodit</h3>
          <p class="text-muted">Non et temporibus minus omnis sed dolor esse consequatur. Cupiditate sed error ea fuga sit provident adipisci neque.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
        <div class="service-item p-4 bg-white rounded-4 shadow-lg h-100 position-relative text-center hover-zoom">
          <div class="icon mb-3">
            <i class="bi bi-calendar4-week fs-1 text-info"></i>
          </div>
          <h3 class="fw-bold mb-2">Velit Doloremque</h3>
          <p class="text-muted">Cumque et suscipit saepe. Est maiores autem enim facilis ut aut ipsam corporis aut. Sed animi at autem alias eius labore.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
        <div class="service-item p-4 bg-white rounded-4 shadow-lg h-100 position-relative text-center hover-zoom">
          <div class="icon mb-3">
            <i class="bi bi-chat-square-text fs-1 text-secondary"></i>
          </div>
          <h3 class="fw-bold mb-2">Dolori Architecto</h3>
          <p class="text-muted">Hic molestias ea quibusdam eos. Fugiat enim doloremque aut neque non et debitis iure. Corrupti recusandae ducimus enim.</p>
        </div>
      </div>

    </div>
  </div>
</section>




 

  <style>
.timeline {
  position: relative;
}

.timeline::before {
  content: '';
  position: absolute;
  left: 24px;
  top: 0;
  bottom: 0;
  width: 2px;
  background: linear-gradient(to bottom, #667eea, #764ba2);
}

.timeline-marker {
  width: 16px;
  height: 16px;
  z-index: 1;
}

.timeline-content {
  margin-left: 10px;
}

.rounded-top-4 {
  border-top-left-radius: 16px !important;
  border-top-right-radius: 16px !important;
}

.bg-gradient {
  background: linear-gradient(45deg, #667eea 0%, #764ba2 100%) !important;
}

.card {
  transition: transform 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.list-unstyled li {
  position: relative;
  padding-left: 0;
}

.btn-primary {
  background: linear-gradient(45deg, #667eea, #764ba2);
  border: none;
  transition: all 0.3s ease;
}

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
}

.service-item {
  transition: transform 0.4s, box-shadow 0.4s;
}
.service-item:hover {
  transform: translateY(-10px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}
.hover-zoom i {
  transition: transform 0.4s, color 0.4s;
}
.hover-zoom:hover i {
  transform: scale(1.3) rotate(10deg);
  color: #6f42c1;
}

</style>

</main>

@endsection
