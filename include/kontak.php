<div id="contact" class="section wb">
    <div class="container">
        <div class="section-title row text-center">
            <div class="col-md-8 col-md-offset-2">
                <h3>Contact Us</h3>
                <p class="lead">Jangan Ragu Untuk Menghubungi Kami </p>
            </div>
            <!-- end col -->
        </div>
        <!-- end title -->
        <div class="row">
            <div class="col-lg-4 col-md-4">
                <div class="contant-info">
                    <ul class="item-display-block">
                        <li>
                            <div class="info-shape accent-color background fs-23">
                                <div class="icon"><i class="fa fa-home"></i></div>
                            </div>
                            <div class="info-content">
                                <h6 class="uppercase"> Address:</h6>
                                <p> Jl. Kp. Sawah Rt. 004/003, Kel. Jati Mulya Kec. Cibinong – Kab. Bogor</p>
                            </div>
                        </li>
                        <li>
                            <div class="info-shape accent-color background fs-23">
                                <div class="icon"><i class="fa fa-volume-control-phone"></i></div>
                            </div>
                            <div class="info-content">
                                <h6 class="uppercase"> Phone No:</h6>
                                <p> Tlp. (021) 83713161<br>Hp. +628138994227</p>
                            </div>
                        </li>
                        <li>
                            <div class="info-shape accent-color background fs-23">
                                <div class="icon"><i class="fa fa-envelope-o"></i></div>
                            </div>
                            <div class="info-content">
                                <h6 class="uppercase"> Email Address:</h6>
                                <p>citramandiri.kitchen@gmail.com</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-8">
                <div class="contact_form">
                    <div id="message"></div>
                    <?php if (!empty($contactStatus)): ?>
                        <?php
                        $alertClass = $contactStatusType === 'success'
                            ? 'alert-success'
                            : 'alert-danger';
                        ?>
                        <div class="alert <?php echo $alertClass; ?>">
                            <?php echo htmlspecialchars($contactStatus, ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>
                    <form id="contactform" class="row" action="contact.php" name="contactform" method="post">
                        <input type="hidden" name="send_contact" value="1">
                        <input type="hidden" name="csrf_token" value="<?php echo cm_h($_SESSION['csrf_token']); ?>">
                        <fieldset class="row-fluid">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <input type="text"
                                       name="first_name"
                                       id="first_name"
                                       class="form-control"
                                       placeholder="Nama Lengkap"
                                       required>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <input type="text"
                                       name="last_name"
                                       id="last_name"
                                       class="form-control"
                                       placeholder="Nama Perusahaan / Usaha">
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <input type="email"
                                       name="email"
                                       id="email"
                                       class="form-control"
                                       placeholder="Email (opsional)">
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <input type="text"
                                       name="phone"
                                       id="phone"
                                       class="form-control"
                                       placeholder="Nomor WhatsApp Anda"
                                       required>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <br><br>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <textarea class="form-control"
                                          name="comments"
                                          id="comments"
                                          rows="6"
                                          placeholder="Produk, ukuran, jumlah, dan kebutuhan dapur Anda..."
                                          required></textarea>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 text-center">
                                <button type="submit"
                                        id="contactSubmit"
                                        class="btn btn-light btn-radius btn-brd grd1 btn-block">
                                    &nbsp; Pesan
                                </button>
                            </div>
                        </fieldset>
                    </form>

                    <div class="modal fade"
                         id="contactSendModal"
                         tabindex="-1"
                         role="dialog"
                         aria-labelledby="contactSendModalTitle"
                         aria-hidden="true">
                        <div class="modal-dialog modal-sm" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button"
                                            class="close"
                                            data-dismiss="modal"
                                            aria-label="Batal">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <h4 class="modal-title" id="contactSendModalTitle">Konfirmasi Pengiriman</h4>
                                </div>
                                <div class="modal-body">
                                    <p id="contactSendModalMessage">Apakah data sudah benar dan ingin dikirim?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                                    <button type="button" id="confirmSendContact" class="btn btn-warning">Kirim</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end col -->
        </div>
        <!-- end row -->
    </div>
    <!-- end container -->
</div>
<!-- end section -->
