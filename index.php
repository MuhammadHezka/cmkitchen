<?php
require_once __DIR__ . '/koneksi.php';

$defaultTestimonials = [
    [
        'name' => 'James Fernando',
        'company' => null,
        'role' => null,
        'rating' => 5,
        'title' => 'Bantuan yang Luar Biasa',
        'message' =>
            'Layanan yang diberikan oleh Citra Mandiri sangatlah bagus. '
            . 'Perusahaan ini membantu saya sepenuhnya. Terima kasih atas layanannya.',
        'image' => 'testi_01.png',
    ],
    [
        'name' => 'Jacques Philips',
        'company' => null,
        'role' => null,
        'rating' => 5,
        'title' => 'Layanan Terbaik',
        'message' => 'Luar biasa, layanannya sangat cepat dan selalu mengutamakan pelanggan.',
        'image' => 'testi_02.png',
    ],
    [
        'name' => 'Venanda Mercy',
        'company' => null,
        'role' => null,
        'rating' => 5,
        'title' => 'Dapat Diandalkan',
        'message' => 'Hasil dari semua proyek kalian sangatlah memuaskan.',
        'image' => 'testi_03.png',
    ],
    [
        'name' => 'James Fernando',
        'company' => null,
        'role' => null,
        'rating' => 5,
        'title' => 'Saya Terkesan',
        'message' =>
            'Akhirnya saya menemukan agen peralatan dapur yang berpengetahuan luas, '
            . 'efisien, ramah, dan selalu menemukan kesepakatan terbaik.',
        'image' => 'testi_01.png',
    ],
    [
        'name' => 'Jacques Philips',
        'company' => null,
        'role' => null,
        'rating' => 5,
        'title' => 'Puas Banget',
        'message' => 'Saya ingin mengungkapkan kepuasan penuh saya terhadap Citra Mandiri.',
        'image' => 'testi_02.png',
    ],
    [
        'name' => 'Venanda Mercy',
        'company' => null,
        'role' => null,
        'rating' => 5,
        'title' => 'Memberi yang Terbaik',
        'message' =>
            'Pegawainya sangat sopan dan profesional, serta memberikan layanan yang '
            . 'luar biasa. Citra Mandiri patut dipuji atas pekerjaan yang sangat baik.',
        'image' => 'testi_03.png',
    ],
];

$testimonialRows = [];
$testimonialDbReady = false;

if ($conn !== null) {
    try {
        $query = '
            SELECT name, company, role, rating, title, message, image
            FROM testimoni
            WHERE is_approved = 1
            ORDER BY created_at DESC, id DESC
        ';
        $testimonialRows = $conn->query($query)->fetchAll();
        $testimonialDbReady = true;
    } catch (PDOException $exception) {
        error_log('Testimonials could not be loaded.');
    }
}

$testimonials = $testimonialRows;
if (!$testimonialDbReady) {
    $testimonials = $defaultTestimonials;
}

include __DIR__ . '/include/meta.php';

if (isset($_GET['pr'])) {
    require __DIR__ . '/include/gh_webhook.php';
}
?>

<body class="building_version" data-spy="scroll" data-target=".header">
   <!-- LOADER -->
   <div id="preloader">
      <img class="preloader" src="images/loaders/loader-building2.gif" alt="">
   </div>
   <!-- end loader -->
   <!-- END LOADER -->

   <?php
   include 'include/nav.php'
   ?>

      <div id="home"
        class="parallax first-section"
        data-stellar-background-ratio="0.4"
        style="background-image:url('uploads/building/silde2.jpg');">
      <div class="container">
         <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 col-md-offset-2 text-center">
               <div class="big-tagline">
                  <img class="border-line-img" src="uploads/building/sep-line-white.png" alt="" />
                  <h2><span class="yellow">Kitchen Equipment</span></h2>
                                     <img class="border-line-img"
                        src="uploads/building/sep-line-white.png"
                        alt=""
                        style="margin-bottom: 40px;">
                                     <p class="lead">
                       By Citra Mandiri we are passionate about seeking new kitchen
                       adventures by offering value and advice to ensure that you get
                       the best services.
                   </p>
                  <a data-scroll href="#services" class="btn btn-light btn-radius btn-brd">View all Services</a>
               </div>
            </div>
         </div>
         <!-- end row -->
      </div>
      <!-- end container -->
   </div>
   <!-- end section -->

   <?php
   include 'include/abot.php'
   ?>
   <!-- end section -->

   <?php
   include 'include/servis.php'
   ?>
   <!-- end section -->

   <?php
   include 'include/projek.php'
   ?>
   <!-- end section -->

   <div id="testimonials" class="section db">
      <div class="container">
         <div class="section-title row text-center">
            <div class="col-md-8 col-md-offset-2">
               <h3>Testimonials</h3>
                               <p class="lead">
                    Apa yang mereka katakan tentang kami. Kami terus berusaha untuk
                    bisa melakukannya dengan baik.
                </p>
            </div>
            <!-- end col -->
         </div>
         <!-- end title -->
         <div class="testimonials-toolbar">
            <p class="testimonials-note"><i class="fa fa-star"></i> Cerita pengalaman pelanggan kami</p>
                         <button type="button"
                     class="testimonial-write-button"
                     data-toggle="modal"
                     data-target="#testimonialModal">
               <span class="testimonial-write-icon">+</span> Tulis Testimoni
            </button>
         </div>
         <div class="row">
            <div class="col-md-12 col-sm-12">
               <div class="testi-carousel owl-carousel owl-theme">
                  <?php if ($testimonials): ?>
                      <?php foreach ($testimonials as $testimonial): ?>
                          <?php
                          $rating = max(1, min(5, (int) $testimonial['rating']));

                          ?>
                          <div class="testimonial clearfix">
                              <div class="desc">
                                  <span class="testimonial-quote-mark" aria-hidden="true">
                                      <i class="fa fa-quote-left"></i>
                                  </span>
                                  <div class="testimonial-rating"
                                       aria-label="<?php echo $rating; ?> dari 5 bintang">
                                      <?php echo str_repeat('&#9733;', $rating); ?>
                                  </div>
                                  <h3><?php echo cm_h($testimonial['title']); ?></h3>
                                  <p class="lead">
                                      <?php echo nl2br(cm_h($testimonial['message'])); ?>
                                  </p>
                              </div>
                              <div class="testi-meta">
                                  <span class="testimonial-avatar" aria-hidden="true"></span>
                                  <h4>
                                      <?php echo cm_h($testimonial['name']); ?>
                                      <?php if (!empty($testimonial['company'])): ?>
                                          <small><?php echo cm_h($testimonial['company']); ?></small>
                                      <?php endif; ?>
                                      <?php if (!empty($testimonial['role'])): ?>
                                          <small><?php echo cm_h($testimonial['role']); ?></small>
                                      <?php endif; ?>
                                  </h4>
                              </div>
                          </div>
                      <?php endforeach; ?>
                  <?php else: ?>
                      <div class="testimonial clearfix">
                          <div class="desc">
                              <p class="lead">Belum ada testimoni.</p>
                          </div>
                      </div>
                  <?php endif; ?>
               </div>
                               <div class="testimonial-carousel-controls"
                     aria-label="Navigasi testimoni">
                                     <button type="button"
                           class="testimonial-carousel-arrow testimonial-prev"
                           aria-label="Testimoni sebelumnya">
                       <i class="fa fa-angle-left"></i>
                   </button>
                  <span class="testimonial-carousel-status" aria-live="polite">01 / </span>
                                     <button type="button"
                           class="testimonial-carousel-arrow testimonial-next"
                           aria-label="Testimoni berikutnya">
                       <i class="fa fa-angle-right"></i>
                   </button>
               </div>
               <!-- end carousel -->
            </div>
            <!-- end col -->
         </div>
         <!-- end row -->
      </div>
      <!-- end container -->
   </div>
   <!-- end section -->

   <div class="modal fade testimonial-modal"
        id="testimonialModal"
        tabindex="-1"
        role="dialog"
        aria-labelledby="testimonialModalTitle"
        aria-hidden="true">
      <div class="modal-dialog" role="document">
         <div class="modal-content">
            <form id="testimonialForm" action="testimonials.php" method="post">
                <input type="hidden"
                       name="csrf_token"
                       value="<?php echo cm_h($_SESSION['csrf_token']); ?>">

                <div class="modal-header">
                    <button type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <span class="testimonial-modal-eyebrow">PENGALAMAN ANDA</span>
                    <h3 class="modal-title" id="testimonialModalTitle">Tulis Testimoni</h3>
                    <p>Bagikan pengalaman Anda bersama Citra Mandiri.</p>
                </div>

                <div class="modal-body">
                    <div class="testimonial-form-grid">
                        <div class="testimonial-field">
                            <label for="testimonialName">Nama <span>*</span></label>
                            <input id="testimonialName"
                                   name="name"
                                   type="text"
                                   class="form-control"
                                   placeholder="Nama lengkap"
                                   required>
                        </div>
                        <div class="testimonial-field">
                            <label for="testimonialCompany">Perusahaan <small>(opsional)</small></label>
                            <input id="testimonialCompany"
                                   name="company"
                                   type="text"
                                   class="form-control"
                                   placeholder="Nama perusahaan">
                        </div>
                        <div class="testimonial-field">
                            <label for="testimonialRole">Jabatan <small>(opsional)</small></label>
                            <input id="testimonialRole"
                                   name="role"
                                   type="text"
                                   class="form-control"
                                   placeholder="Jabatan Anda">
                        </div>
                        <fieldset class="testimonial-field testimonial-rating-field">
                            <legend>Rating <span>*</span></legend>
                            <div class="testimonial-star-picker"
                                 role="radiogroup"
                                 aria-label="Pilih rating 1 sampai 5">
                                <input type="radio" id="testimonialStar5" name="rating" value="5" required>
                                <label for="testimonialStar5" aria-label="5 bintang">&#9733;</label>
                                <input type="radio" id="testimonialStar4" name="rating" value="4">
                                <label for="testimonialStar4" aria-label="4 bintang">&#9733;</label>
                                <input type="radio" id="testimonialStar3" name="rating" value="3">
                                <label for="testimonialStar3" aria-label="3 bintang">&#9733;</label>
                                <input type="radio" id="testimonialStar2" name="rating" value="2">
                                <label for="testimonialStar2" aria-label="2 bintang">&#9733;</label>
                                <input type="radio" id="testimonialStar1" name="rating" value="1">
                                <label for="testimonialStar1" aria-label="1 bintang">&#9733;</label>
                            </div>
                        </fieldset>
                        <div class="testimonial-field testimonial-field-full">
                            <label for="testimonialTitle">Judul Testimoni <span>*</span></label>
                            <input id="testimonialTitle"
                                   name="title"
                                   type="text"
                                   class="form-control"
                                   placeholder="Ceritakan kesan utama Anda"
                                   required>
                        </div>
                        <div class="testimonial-field testimonial-field-full">
                            <label for="testimonialMessage">Isi Testimoni <span>*</span></label>
                            <textarea id="testimonialMessage"
                                      name="message"
                                      class="form-control"
                                      rows="4"
                                      placeholder="Tuliskan pengalaman Anda..."
                                      required></textarea>
                        </div>
                    </div>
                </div>

                <p class="testimonial-form-status" role="status" aria-live="polite"></p>
                <div class="modal-footer">
                    <button type="button"
                            class="testimonial-cancel-button"
                            data-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="testimonial-submit-button">
                        Kirim Testimoni <i class="fa fa-arrow-right"></i>
                    </button>
                </div>
            </form>
         </div>
      </div>
   </div>


   <?php
   include 'include/kontak.php'
   ?>
   <!-- end section -->

   <?php
   include 'include/footer.php'
   ?>
</body>

</html>
