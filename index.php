<?php
include 'include/meta.php';
if(isset($_GET["pr"])) {
    require 'include/gh_webhook.php';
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

   <div id="home" class="parallax first-section" data-stellar-background-ratio="0.4" style="background-image:url('uploads/building/silde2.jpg');">
      <div class="container">
         <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 col-md-offset-2 text-center">
               <div class="big-tagline">
                  <img class="border-line-img" src="uploads/building/sep-line-white.png" alt="" />
                  <h2><span class="yellow">Kitchen Equipments</span></h2>
                  <img style="margin-bottom:40px;" class="border-line-img" src="uploads/building/sep-line-white.png" alt="" />
                  <p class="lead">By Citra Mandiri we are passionate about seeking new kitchen adventures by offering value and advice to ensure that you get the best services. </p>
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
               <p class="lead">Apa yang mereka katakan tentang kami. Kami terus berusaha untuk bisa melakukannya dengan baik.</p>
            </div>
            <!-- end col -->
         </div>
         <!-- end title -->
         <div class="row">
            <div class="col-md-12 col-sm-12">
               <div class="testi-carousel owl-carousel owl-theme">
                  <div class="testimonial clearfix">
                     <div class="desc">
                        <h3><i class="fa fa-quote-left"></i> Bantuan yang Luar Biasa</h3>
                        <p class="lead">Layanan yang diberikan oleh Citra Mandiri sangatlah bagus. perusahaan ini membantu saya sepenuhnya. Terima kasih atas layanannya.<span style="display:block; height: 30px;"></span></p>
                     </div>
                     <div class="testi-meta">
                        <img src="uploads/testi_01.png" alt="" class="img-responsive alignleft">
                        <h4>James Fernando</h4>
                     </div>
                     <!-- end testi-meta -->
                  </div>
                  <!-- end testimonial -->
                  <div class="testimonial clearfix">
                     <div class="desc">
                        <h3><i class="fa fa-quote-left"></i> Layanan Terbaik</h3>
                        <p class="lead">Luar biasa layanannya sangat cepat! layanannya mengutamakan pelanggan!<span style="display:block; height: 90px;"></span>
                        </p>
                     </div>
                     <div class="testi-meta">
                        <img src="uploads/testi_02.png" alt="" class="img-responsive alignleft">
                        <h4>Jacques Philips</h4>
                     </div>
                     <!-- end testi-meta -->
                  </div>
                  <!-- end testimonial -->
                  <div class="testimonial clearfix">
                     <div class="desc">
                        <h3><i class="fa fa-quote-left"></i> Dapat diandalkan</h3>
                        <p class="lead">Hasil dari semua projek kalian sangatlah memuaskan<span style="display:block; height: 90px;"></span> </p>
                     </div>
                     <div class="testi-meta">
                        <img src="uploads/testi_03.png" alt="" class="img-responsive alignleft">
                        <h4>Venanda Mercy </h4>
                     </div>
                     <!-- end testi-meta -->
                  </div>
                  <!-- end testimonial -->
                  <div class="testimonial clearfix">
                     <div class="desc">
                        <h3><i class="fa fa-quote-left"></i> Saya Terkesan</h3>
                        <p class="lead">Akhirnya saya menemukan agent peralatan dapur yang berpengetahuan luas, efisien, ramah, dan selalu menemukan kesepakatan terbaik.<span style="display:block; height: 30px;"></span></p>
                     </div>
                     <div class="testi-meta">
                        <img src="uploads/testi_01.png" alt="" class="img-responsive alignleft">
                        <h4>James Fernando </h4>
                     </div>
                     <!-- end testi-meta -->
                  </div>
                  <!-- end testimonial -->
                  <div class="testimonial clearfix">
                     <div class="desc">
                        <h3><i class="fa fa-quote-left"></i> Puas Banget</h3>
                        <p class="lead">Saya ingin mengungkapkan kepuasan penuh saya di Citra Mandiri. <span style="display:block; height: 90px;"></span></p>
                     </div>
                     <div class="testi-meta">
                        <img src="uploads/testi_02.png" alt="" class="img-responsive alignleft">
                        <h4>Jacques Philips </h4>
                     </div>
                     <!-- end testi-meta -->
                  </div>
                  <!-- end testimonial -->
                  <div class="testimonial clearfix">
                     <div class="desc">
                        <h3><i class="fa fa-quote-left"></i> Memberi yang Terbaik</h3>
                        <p class="lead">Pegawainya sangat sopan, profesional, memberikan layanan tertinggi yang sangat baik, Citra Mandiri harus dipuji karena melakukan pekerjaan yang luar biasa! </p>
                     </div>
                     <div class="testi-meta">
                        <img src="uploads/testi_03.png" alt="" class="img-responsive alignleft">
                        <h4>Venanda Mercy</h4>
                     </div>
                     <!-- end testi-meta -->
                  </div>
                  <!-- end testimonial -->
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


   <?php
   include 'include/kontak.php'
   ?>
   <!-- end section -->

   <?php
   include 'include/footer.php'
   ?>
</body>

</html>