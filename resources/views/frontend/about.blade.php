<section id="about" class="py-5 bg-light">
  <div class="container py-5">
    <div class="row g-5">
      
      <!-- Left Column: Profile -->
      <div class="col-lg-4">
        <div class="sticky-top" style="top: 100px;">
          <div class="card border-0 shadow rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white py-4">
              <h4 class="fw-bold mb-0 text-center">Profile Overview</h4>
            </div>
            <div class="card-body p-4">
              <div class="text-center mb-4">
                <img src="https://images.unsplash.com/photo-1764593008232-496797f6b31d?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxmZWF0dXJlZC1waG90b3MtZmVlZHw1OXx8fGVufDB8fHx8fA%3D%3D" 
                     class="img-fluid rounded-circle border border-4 border-white shadow" 
                     style="width: 150px; height: 150px; object-fit: cover;" 
                     alt="Profile">
              </div>
              
              <div class="text-center mb-4">
                <h5 class="fw-bold mb-1">Diganta Sikder</h5>
                <p class="text-primary mb-3">Full Stack Developer</p>
                
                <div class="d-flex justify-content-center gap-3 mb-3">
                  <span class="badge bg-primary">HTML/CSS</span>
                  <span class="badge bg-success">JavaScript</span>
                  <span class="badge bg-warning">React</span>
                </div>
              </div>
              
              <div class="list-group list-group-flush">
                <div class="list-group-item d-flex justify-content-between align-items-center">
                  <span><i class="bi bi-envelope text-primary me-2"></i>Email</span>
                  <span class="text-dark">contact@example.com</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                  <span><i class="bi bi-phone text-primary me-2"></i>Phone</span>
                  <span class="text-dark">(617) 557-0089</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                  <span><i class="bi bi-geo-alt text-primary me-2"></i>Location</span>
                  <span class="text-dark">San Francisco, CA</span>
                </div>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                  <span><i class="bi bi-briefcase text-primary me-2"></i>Experience</span>
                  <span class="text-dark">5+ Years</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Content Tabs -->
      <div class="col-lg-8">
        <!-- Tabs Navigation -->
        <ul class="nav nav-pills nav-fill mb-4" id="aboutTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="about-tab" data-bs-toggle="tab" data-bs-target="#about-content" type="button">
              <i class="bi bi-person me-2"></i>About
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="skills-tab" data-bs-toggle="tab" data-bs-target="#skills-content" type="button">
              <i class="bi bi-tools me-2"></i>Skills
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="experience-tab" data-bs-toggle="tab" data-bs-target="#experience-content" type="button">
              <i class="bi bi-briefcase me-2"></i>Experience
            </button>
          </li>
        </ul>

        <!-- Tabs Content -->
        <div class="tab-content" id="aboutTabsContent">
          
          <!-- About Tab -->
          <div class="tab-pane fade show active" id="about-content" role="tabpanel">
            <div class="card border-0 shadow rounded-4">
              <div class="card-body p-5">
                <h4 class="fw-bold text-primary mb-4">About Me</h4>
                <div class="mb-4">
                  <p class="lead mb-4">
                    Passionate full stack developer crafting modern and responsive web applications. 
                    I love combining creativity with code to produce unique solutions.
                  </p>
                  <p class="mb-4">
                    With over 5 years of experience in web development, I specialize in creating 
                    scalable applications with clean architecture and modern technologies.
                  </p>
                  <div class="row g-4">
                    <div class="col-md-6">
                      <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Full Stack Development</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Responsive Design</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>UI/UX Implementation</li>
                      </ul>
                    </div>
                    <div class="col-md-6">
                      <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>API Development</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Database Design</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Performance Optimization</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Skills Tab -->
          <div class="tab-pane fade" id="skills-content" role="tabpanel">
            <div class="card border-0 shadow rounded-4">
              <div class="card-body p-5">
                <h4 class="fw-bold text-primary mb-4">Technical Skills</h4>
                
                <div class="row g-4">
                  <div class="col-md-6">
                    <div class="skill-card p-4 border rounded-3 h-100">
                      <h5 class="fw-bold mb-3">Frontend</h5>
                      <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                          <span>HTML/CSS</span>
                          <span class="text-primary fw-bold">95%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                          <div class="progress-bar bg-primary" role="progressbar" style="width: 95%"></div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                          <span>JavaScript</span>
                          <span class="text-primary fw-bold">90%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                          <div class="progress-bar bg-success" role="progressbar" style="width: 90%"></div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                          <span>React.js</span>
                          <span class="text-primary fw-bold">85%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                          <div class="progress-bar bg-warning" role="progressbar" style="width: 85%"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="skill-card p-4 border rounded-3 h-100">
                      <h5 class="fw-bold mb-3">Backend</h5>
                      <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                          <span>Node.js</span>
                          <span class="text-primary fw-bold">85%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                          <div class="progress-bar bg-info" role="progressbar" style="width: 85%"></div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                          <span>Express.js</span>
                          <span class="text-primary fw-bold">80%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                          <div class="progress-bar bg-danger" role="progressbar" style="width: 80%"></div>
                        </div>
                      </div>
                      <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                          <span>MongoDB</span>
                          <span class="text-primary fw-bold">75%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                          <div class="progress-bar bg-dark" role="progressbar" style="width: 75%"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Experience Tab -->
          <div class="tab-pane fade" id="experience-content" role="tabpanel">
            <div class="card border-0 shadow rounded-4">
              <div class="card-body p-5">
                <h4 class="fw-bold text-primary mb-4">Professional Experience</h4>
                
                <div class="timeline">
                  <div class="timeline-item border-start ps-4 pb-4">
                    <div class="timeline-marker bg-primary rounded-circle"></div>
                    <h5 class="fw-bold">Senior Full Stack Developer</h5>
                    <p class="text-muted mb-2">TechCorp Inc. • 2020 - Present</p>
                    <p class="mb-0">Leading development of enterprise web applications using React and Node.js.</p>
                  </div>
                  
                  <div class="timeline-item border-start ps-4 pb-4">
                    <div class="timeline-marker bg-primary rounded-circle"></div>
                    <h5 class="fw-bold">Frontend Developer</h5>
                    <p class="text-muted mb-2">WebSolutions Co. • 2018 - 2020</p>
                    <p class="mb-0">Developed responsive web interfaces and implemented modern UI/UX designs.</p>
                  </div>
                  
                  <div class="timeline-item border-start ps-4">
                    <div class="timeline-marker bg-primary rounded-circle"></div>
                    <h5 class="fw-bold">Web Developer</h5>
                    <p class="text-muted mb-2">StartupXYZ • 2016 - 2018</p>
                    <p class="mb-0">Built and maintained websites using HTML, CSS, and JavaScript.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        </div>
      </div>
      
    </div>
  </div>
</section>

<style>
.nav-pills .nav-link {
  padding: 12px 20px;
  font-weight: 500;
  border-radius: 10px;
}

.nav-pills .nav-link.active {
  background: linear-gradient(45deg, #667eea, #764ba2);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.timeline {
  position: relative;
}

.timeline-item {
  position: relative;
}

.timeline-marker {
  position: absolute;
  top: 0;
  left: -6px;
  width: 12px;
  height: 12px;
  border: 3px solid white;
  box-shadow: 0 0 0 3px #667eea;
}

.progress {
  background-color: #e9ecef;
  border-radius: 10px;
}

.progress-bar {
  border-radius: 10px;
}

.rounded-4 {
  border-radius: 16px !important;
}
</style>