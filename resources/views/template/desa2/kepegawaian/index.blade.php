  <section id="team" class="team section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
          <span class="description-title">Perangkat Desa</span>
          <h2>Perangkat Desa</h2>
      </div><!-- End Section Title -->
      <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row g-4">
              @foreach (query()->index('kepegawaian') as $row)
                  <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                      <div class="team-member">
                          <div class="member-image">
                              <img src="{{ $row->thumbnail }}" class="img-fluid" alt="" loading="lazy">
                              <div class="social-overlay">
                                  <div class="social-icons">
                                      <a href="#"><i class="bi bi-linkedin"></i></a>
                                      <a href="#"><i class="bi bi-twitter-x"></i></a>
                                      <a href="#"><i class="bi bi-instagram"></i></a>
                                      <a href="#"><i class="bi bi-whatsapp"></i></a>
                                  </div>
                              </div>
                          </div>
                          <div class="member-info">
                              <h4>{{ $row->title }}</h4>
                              <span>{{ $row->field->jabatan }}</span>
                          </div>
                      </div><!-- End Team Member -->
                  </div>
              @endforeach
          </div>
      </div>
  </section><!-- /Team Section -->
