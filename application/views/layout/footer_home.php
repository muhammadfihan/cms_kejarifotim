    <!-- ======= Footer ======= -->
    <footer id="footer">
      <div class="footer-top">
        <div class="container">
          <div class="row">
            <div class="container">
              <div class="row gy-3">
                <div class="col-6 col-md-4 footer-info">
                  <h4> <strong> KEJAKSAAN NEGERI FLORES TIMUR </strong> </h4>
                  </a>
                  <p>
                    Jl. Jend. Sudirman No.50, Sarotari, Kec. Larantuka,<br>
                    Kabupaten Flores Timur, Nusa Tenggara Timur<br>
                    <br>
                    <strong>Phone:</strong> 0812-2231-8811<br>
                    <strong>Email :</strong> kejariflotim11@gmail.com<br>
                  </p>
                  <div class="social-links d-flex mt-4">
                    <a href="https://bit.ly/3SPDI5T" target="_blank" class="facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://bit.ly/3OxYpk7" target="_blank" class="instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://bit.ly/3SL64OA" target="_blank" class="youtube"><i class="bi bi-youtube"></i></a>
                    <a href="https://bit.ly/42r5pFh" target="_blank" class="whatsapp"><i class="bi bi-whatsapp"></i></a>
                  </div>
                </div>

                <div class="col-6 col-md-4 footer-links">
                  <h4>Link Terkait</h4>
                  <a href="https://www.kejaksaan.go.id/" target="_blank"> Kejaksaan Agung RI</a> <br>
                  <a href="https://kejati-ntt.kejaksaan.go.id/" target="_blank">Kejati NTT</a>
                </div>

                <div class="col-6 col-md-4 footer-links">
                  <h4>Jam Operasional</h4>
                  <p><strong>Senin - Kamis</strong><br>
                    08:00 WITA - 16:00 WITA<br>
                  </p>
                  <p><strong>Jumat</strong><br>
                    08:00 WITA - 16:30 WITA<br> <br>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="container d-md-flex py-4">
        <div class="container mt-4" align="Center">
          <div class="copyright">
            &copy; 2024 <strong><span>KEJAKSAAN NEGERI FLORES TIMUR</span></strong>
          </div>
        </div>
      </div>
    </footer><!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="<?php echo base_url() . 'theme/user/assets/vendor/purecounter/purecounter_vanilla.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/user/assets/vendor/aos/aos.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/user/assets/vendor/bootstrap/js/bootstrap.bundle.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/user/assets/vendor/glightbox/js/glightbox.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/user/assets/vendor/isotope-layout/isotope.pkgd.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/user/assets/vendor/swiper/swiper-bundle.min.js' ?>"></script>
    <script src="<?php echo base_url() . 'theme/user/assets/vendor/php-email-form/validate.js' ?>"></script>

    <!-- Template Main JS File -->
    <script src="<?php echo base_url() . 'theme/user/assets/js/main.js' ?>"></script>
    <script>
      var isNS = (navigator.appName == "Netscape") ? 1 : 0;
      if (navigator.appName == "Netscape") document.captureEvents(Event.MOUSEDOWN || Event.MOUSEUP);

      function mischandler() {
        return false;
      }

      function mousehandler(e) {
        var myevent = (isNS) ? e : event;
        var eventbutton = (isNS) ? myevent.which : myevent.button;
        if ((eventbutton == 2) || (eventbutton == 3)) return false;
      }
      document.oncontextmenu = mischandler;
      document.onmousedown = mousehandler;
      document.onmouseup = mousehandler;
    </script>
    </body>

    </html>