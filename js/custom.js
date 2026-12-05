/******************************************
    File Name: custom.js
/****************************************** */

(function($) {
    "use strict";

    /* ==============================================
    AFFIX
    =============================================== */
    $('.megamenu').affix({
        offset: {
            top: 0,
            bottom: function() {
                return (this.bottom = $('.footer').outerHeight(true))
            }
        }
    })

    /* ==============================================
    BACK TOP
    =============================================== */
    jQuery(window).scroll(function() {
        if (jQuery(this).scrollTop() > 1) {
            jQuery('.dmtop').css({
                bottom: "75px"
            });
        } else {
            jQuery('.dmtop').css({
                bottom: "-100px"
            });
        }
    });

    /* ==============================================
       LOADER -->
        =============================================== */

    $(window).load(function() {
        $("#preloader").on(500).fadeOut();
        $(".preloader").on(600).fadeOut("slow");
    });

    /* ==============================================
     FUN FACTS -->
     =============================================== */

    function count($this) {
        var current = parseInt($this.html(), 10);
        current = current + 50; /* Where 50 is increment */
        $this.html(++current);
        if (current > $this.data('count')) {
            $this.html($this.data('count'));
        } else {
            setTimeout(function() {
                count($this)
            }, 30);
        }
    }
    $(".stat_count, .stat_count_download").each(function() {
        $(this).data('count', parseInt($(this).html(), 10));
        $(this).html('0');
        count($(this));
    });

    /* ==============================================
     TOOLTIP -->
     =============================================== */
    $('[data-toggle="tooltip"]').tooltip()
    $('[data-toggle="popover"]').popover()

    /* ==============================================
     CONTACT -->
     =============================================== */
    jQuery(document).ready(function() {
        var $contactForm = $('#contactform');

        if (!$contactForm.length) {
            return;
        }

        $('#submit').on('click', function(event) {
            event.preventDefault();

            var name = $.trim($('#first_name').val());
            var phone = $.trim($('#phone').val());
            var comments = $.trim($('#comments').val());
            var email = $.trim($('#email').val());
            var missing = [];

            if (!name) missing.push('Nama Lengkap');
            if (!phone) missing.push('Nomor WhatsApp');
            if (!comments) missing.push('Kebutuhan / pesan');

            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                missing.push('Format email yang valid');
            }

            if (missing.length) {
                $('#contactSendModalTitle').text('Data Belum Lengkap');
                $('#contactSendModalMessage').html('Harap lengkapi atau perbaiki:<br><strong>' + missing.join(', ') + '</strong>');
                $('#confirmSendContact').hide();
            } else {
                $('#contactSendModalTitle').text('Konfirmasi Pengiriman');
                $('#contactSendModalMessage').text('Apakah data sudah benar dan ingin dikirim?');
                $('#confirmSendContact').show();
            }

            $('#contactSendModal').modal('show');
        });

        $('#confirmSendContact').on('click', function() {
            $('#contactSendModal').modal('hide');
            $contactForm.off('submit');
            $contactForm[0].submit();
        });

        $('#contactSendModal').on('hidden.bs.modal', function() {
            $('#confirmSendContact').show();
        });
    });

    /* ==============================================
     CODE WRAPPER -->
     =============================================== */

    $('.code-wrapper').on("mousemove", function(e) {
        var offsets = $(this).offset();
        var fullWidth = $(this).width();
        var mouseX = e.pageX - offsets.left;

        if (mouseX < 0) {
            mouseX = 0;
        } else if (mouseX > fullWidth) {
            mouseX = fullWidth
        }

        $(this).parent().find('.divider-bar').css({
            left: mouseX,
            transition: 'none'
        });
        $(this).find('.design-wrapper').css({
            transform: 'translateX(' + (mouseX) + 'px)',
            transition: 'none'
        });
        $(this).find('.design-image').css({
            transform: 'translateX(' + (-1 * mouseX) + 'px)',
            transition: 'none'
        });
    });
    $('.divider-wrapper').on("mouseleave", function() {
        $(this).parent().find('.divider-bar').css({
            left: '50%',
            transition: 'all .3s'
        });
        $(this).find('.design-wrapper').css({
            transform: 'translateX(50%)',
            transition: 'all .3s'
        });
        $(this).find('.design-image').css({
            transform: 'translateX(-50%)',
            transition: 'all .3s'
        });
    });

    var productDetails = {
        'grease-trap': {
            title: 'Grease Trap',
            category: 'Kitchen Equipment',
            description: 'Penyaring minyak untuk menjaga drain tetap bersih dan memenuhi standar higienis. Dapat dibuat sesuai ukuran dan kapasitas yang dibutuhkan.',
            image: 'images/grease-trap.jpeg',
            highlights: [['Material', 'Stainless Steel'], ['Finishing', 'Hairline'], ['Aplikasi', 'Restaurant & Hotel Kitchen'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Dimensi', 'Custom sesuai layout dapur'], ['Konfigurasi', 'Pilihan jumlah pan'], ['Aplikasi', 'Serving Line & Central Kitchen']]
        },
        'double-sink': {
            title: 'Double Bowl Sink Table',
            category: 'Stainless Sink',
            description: 'Meja sink dua bak dengan backsplash terintegrasi untuk mendukung area pencucian yang rapi dan higienis.',
            image: 'images/pro7.png',
            highlights: [['Material', 'Stainless Steel SUS 304'], ['Finishing', 'Hairline'], ['Aplikasi', 'Restaurant & Hotel Kitchen'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Dimensi', '1800 x 700 x 850 mm / Custom'], ['Top Plate', 'Reinforced stainless steel'], ['Backsplash', 'Integrated rear upstand'], ['Aplikasi', 'Washing Area & Central Kitchen']]
        },
        'upright-chiller': {
            title: 'Upright Chiller 2 Doors',
            category: 'Commercial Refrigeration',
            description: 'Unit pendingin vertikal dengan dua pintu untuk menyimpan bahan tetap terjangkau tanpa mengurangi area kerja dapur.',
            image: 'images/lemari-stainless.jpeg',
            highlights: [['Material', 'Stainless Steel'], ['Tipe', 'Upright Chiller'], ['Aplikasi', 'Restaurant & Hotel Kitchen'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel Interior & Exterior'], ['Finishing', 'Brushed Stainless'], ['Dimensi', '1500 x 700 x 850 mm / Custom'], ['Konfigurasi', 'Pilihan pintu dan kompartemen'], ['Aplikasi', 'Preparation Line & Kitchen']]
        },
        'upright-refrigerator': {
            title: 'Upright Display Refrigerator',
            category: 'Commercial Refrigeration',
            description: 'Lemari pendingin vertikal untuk penyimpanan bahan dan kebutuhan display, dengan konfigurasi rak yang dapat disesuaikan.',
            image: 'images/pro9.png',
            highlights: [['Material', 'Stainless Steel'], ['Tipe', 'Upright Cabinet'], ['Aplikasi', 'Restaurant & Hotel Kitchen'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel Interior & Exterior'], ['Finishing', 'Brushed Stainless'], ['Dimensi', 'Custom sesuai kapasitas'], ['Konfigurasi', 'Adjustable shelves'], ['Aplikasi', 'Cold Storage & Display']]
        },
        'serving-counter': {
            title: 'Bain Marie Serving Counter',
            category: 'Kitchen Equipment',
            description: 'Counter penghangat stainless untuk lini prasmanan dan penyajian makanan dengan konfigurasi pan sesuai kebutuhan.',
            image: 'images/pro6.png',
            highlights: [['Material', 'Stainless Steel SUS 304'], ['Finishing', 'Hairline'], ['Aplikasi', 'Buffet & Serving Line'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Dimensi', 'Custom sesuai layout'], ['Konfigurasi', 'Pilihan jumlah pan'], ['Aplikasi', 'Restaurant & Hotel Kitchen']]
        },
        'sink-prep-station': {
            title: 'Double Sink Prep Station',
            category: 'Stainless Sink',
            description: 'Stasiun pencucian dua bak dengan area kerja dan backsplash terintegrasi untuk dapur komersial.',
            image: 'images/pro7.png',
            highlights: [['Material', 'Stainless Steel SUS 304'], ['Finishing', 'Hairline'], ['Aplikasi', 'Washing & Prep Area'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Dimensi', 'Custom sesuai layout'], ['Top Plate', 'Reinforced stainless steel'], ['Backsplash', 'Integrated rear upstand']]
        },
        'three-door-chiller': {
            title: 'Three Door Undercounter Chiller',
            category: 'Commercial Refrigeration',
            description: 'Unit pendingin tiga pintu dengan permukaan kerja untuk mendukung penyimpanan bahan di area persiapan.',
            image: 'images/pro8.png',
            highlights: [['Material', 'Stainless Steel'], ['Tipe', 'Three Door Chiller'], ['Aplikasi', 'Preparation Line'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel Interior & Exterior'], ['Finishing', 'Brushed Stainless'], ['Dimensi', 'Custom sesuai kebutuhan'], ['Konfigurasi', 'Three door undercounter'], ['Aplikasi', 'Restaurant & Hotel Kitchen']]
        },
        'upright-storage': {
            title: 'Upright Storage Refrigerator',
            category: 'Commercial Refrigeration',
            description: 'Lemari pendingin vertikal dengan rak yang dapat diatur untuk penyimpanan bahan di dapur profesional.',
            image: 'images/pro9.png',
            highlights: [['Material', 'Stainless Steel'], ['Tipe', 'Upright Cabinet'], ['Aplikasi', 'Cold Storage'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel Interior & Exterior'], ['Finishing', 'Brushed Stainless'], ['Dimensi', 'Custom sesuai kapasitas'], ['Konfigurasi', 'Adjustable shelves'], ['Aplikasi', 'Restaurant & Hotel Kitchen']]
        },
        'bain-marie-4-pan': {
            title: 'Bain Marie Counter 4 Pan',
            category: 'Kitchen Equipment',
            description: 'Counter pemanas dengan konfigurasi empat pan untuk menjaga makanan tetap pada suhu penyajian.',
            image: 'images/pro6.png',
            highlights: [['Material', 'Stainless Steel SUS 304'], ['Konfigurasi', '4 pan'], ['Finishing', 'Hairline'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Konfigurasi', '4 pan'], ['Dimensi', 'Custom sesuai layout'], ['Aplikasi', 'Buffet & Serving Line']]
        },
        'bain-marie-6-pan': {
            title: 'Bain Marie Counter 6 Pan',
            category: 'Kitchen Equipment',
            description: 'Counter pemanas berkapasitas enam pan untuk lini prasmanan atau penyajian dengan pilihan ukuran custom.',
            image: 'images/pro6.png',
            highlights: [['Material', 'Stainless Steel SUS 304'], ['Konfigurasi', '6 pan'], ['Finishing', 'Hairline'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Konfigurasi', '6 pan'], ['Dimensi', 'Custom sesuai layout'], ['Aplikasi', 'Buffet & Central Kitchen']]
        },
        'bain-marie-storage': {
            title: 'Bain Marie with Storage Cabinet',
            category: 'Kitchen Equipment',
            description: 'Unit bain marie dengan kabinet bawah yang menyediakan ruang untuk perlengkapan di area serving.',
            image: 'images/pro6.png',
            highlights: [['Material', 'Stainless Steel SUS 304'], ['Fitur', 'Storage cabinet'], ['Finishing', 'Hairline'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Kabinet', 'Storage cabinet bawah'], ['Dimensi', 'Custom sesuai layout'], ['Aplikasi', 'Restaurant & Hotel Kitchen']]
        },
        'double-sink-backsplash': {
            title: 'Double Bowl Sink with Backsplash',
            category: 'Stainless Sink',
            description: 'Meja cuci dua bak dengan backsplash terintegrasi untuk membantu menjaga area pencucian tetap rapi.',
            image: 'images/pro7.png',
            highlights: [['Material', 'Stainless Steel SUS 304'], ['Konfigurasi', '2 bowl'], ['Finishing', 'Hairline'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Bak', 'Double bowl'], ['Backsplash', 'Integrated rear upstand'], ['Dimensi', 'Custom sesuai layout']]
        },
        'sink-prep-undershelf': {
            title: 'Sink Prep Table with Undershelf',
            category: 'Stainless Sink',
            description: 'Meja sink dengan rak bawah untuk menyimpan perlengkapan kerja dan menjaga area persiapan lebih tertata.',
            image: 'images/pro7.png',
            highlights: [['Material', 'Stainless Steel SUS 304'], ['Fitur', 'Lower undershelf'], ['Finishing', 'Hairline'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel SUS 304 Food Grade'], ['Finishing', 'Hairline Brushed'], ['Konfigurasi', 'Sink table with undershelf'], ['Dimensi', 'Custom sesuai layout'], ['Aplikasi', 'Washing & Prep Area']]
        },
        'two-door-chiller': {
            title: 'Two Door Undercounter Chiller',
            category: 'Commercial Refrigeration',
            description: 'Chiller dua pintu dengan permukaan kerja untuk penyimpanan bahan yang mudah dijangkau di area persiapan.',
            image: 'images/pro8.png',
            highlights: [['Material', 'Stainless Steel'], ['Konfigurasi', '2 pintu'], ['Tipe', 'Undercounter'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel Interior & Exterior'], ['Finishing', 'Brushed Stainless'], ['Konfigurasi', 'Two door undercounter'], ['Dimensi', 'Custom sesuai kebutuhan'], ['Aplikasi', 'Preparation Line & Kitchen']]
        },
        'commercial-upright-chiller': {
            title: 'Commercial Upright Chiller',
            category: 'Commercial Refrigeration',
            description: 'Lemari pendingin vertikal dengan rak adjustable untuk kebutuhan penyimpanan bahan dapur komersial.',
            image: 'images/pro9.png',
            highlights: [['Material', 'Stainless Steel'], ['Tipe', 'Upright Chiller'], ['Rak', 'Adjustable shelves'], ['Pembuatan', 'Custom Order']],
            specifications: [['Material', 'Stainless Steel Interior & Exterior'], ['Finishing', 'Brushed Stainless'], ['Konfigurasi', 'Adjustable shelves'], ['Dimensi', 'Custom sesuai kapasitas'], ['Aplikasi', 'Restaurant & Hotel Kitchen']]
        }
    };

    var $productCatalog = $('.product-catalog');
    var activeProductCategory = 'all';

    function updateProductResults() {
        var searchTerm = $.trim($productCatalog.find('#productSearch').val()).toLowerCase();
        var visibleCount = 0;

        $productCatalog.find('.product-card-wrap').each(function() {
            var $card = $(this);
            var matchesCategory = activeProductCategory === 'all' || $card.data('category') === activeProductCategory;
            var matchesSearch = !searchTerm || $card.text().toLowerCase().indexOf(searchTerm) !== -1;
            var isVisible = matchesCategory && matchesSearch;

            $card.prop('hidden', !isVisible);
            if (isVisible) {
                visibleCount++;
            }
        });

        $productCatalog.find('.product-results-count').text(visibleCount + ' produk');
        $productCatalog.find('.product-empty-state').prop('hidden', visibleCount > 0);
    }

    $productCatalog.on('click', '.product-filter', function() {
        var $filter = $(this);

        activeProductCategory = $filter.data('filter');
        $filter.addClass('active').attr('aria-pressed', 'true').siblings('.product-filter')
            .removeClass('active').attr('aria-pressed', 'false');
        updateProductResults();
    });

    $productCatalog.on('input', '#productSearch', updateProductResults);

    $productCatalog.on('click', '.product-detail-button', function() {
        var product = productDetails[$(this).data('product-id')];
        var $modal = $('#productDetailModal');
        var $highlights = $modal.find('.product-modal-highlights').empty();
        var $specifications = $modal.find('.product-specification-table tbody').empty();

        if (!product) {
            return;
        }

        $modal.find('.product-modal-image').attr({ src: product.image, alt: product.title });
        $modal.find('.product-modal-category').text(product.category + ' - Restaurant & Hotel Kitchen');
        $modal.find('#productDetailTitle').text(product.title);
        $modal.find('.product-modal-description').text(product.description);

        $.each(product.highlights, function(index, highlight) {
            $('<div class="product-modal-highlight">')
                .append($('<span>').text(highlight[0]))
                .append($('<strong>').text(highlight[1]))
                .appendTo($highlights);
        });

        $.each(product.specifications, function(index, specification) {
            $('<tr>')
                .append($('<td>').text(specification[0]))
                .append($('<td>').text(specification[1]))
                .appendTo($specifications);
        });

        var whatsappMessage = 'Halo Citra Mandiri, saya tertarik memesan ' + product.title + '. Mohon informasi harga dan konfirmasi spesifikasinya.';
        $modal.find('.product-modal-contact')
            .attr('href', 'https://wa.me/628138994227?text=' + encodeURIComponent(whatsappMessage));

        $modal.modal('show');
    });

})(jQuery);

/* Populate project detail dialog from the selected gallery card. */
(function ($) {
    'use strict';
    $('#cmProjectDetail').on('show.bs.modal', function (event) {
        var card = $(event.relatedTarget);
        var modal = $(this);
        modal.find('#cmProjectImage').attr('src', card.data('image')).attr('alt', card.data('title'));
        modal.find('#cmProjectTitle').text(card.data('title'));
        modal.find('#cmProjectCategory').text(card.data('category'));
        modal.find('#cmProjectDescription').text(card.data('description'));
    });
}(jQuery));

/* Testimonials carousel controls and form submission. */
(function ($) {
    'use strict';

    $(function () {

    var $carousel = $('.testi-carousel');
    var $status = $('.testimonial-carousel-status');

    if ($carousel.length && $.fn.owlCarousel) {
        if ($carousel.hasClass('owl-loaded')) {
            $carousel.trigger('destroy.owl.carousel');
            $carousel.removeClass('owl-hidden');
        }

        $carousel.owlCarousel({
            loop: true,
            margin: 18,
            dots: false,
            nav: false,
            smartSpeed: 480,
            responsive: {
                0: { items: 1 },
                768: { items: 2 },
                1100: { items: 3 }
            }
        });

        function updateTestimonialStatus(event) {
            var current = event.item.index - event.relatedTarget._clones.length / 2;
            var count = event.item.count;
            current = ((current % count) + count) % count;
            $status.text(('0' + (current + 1)).slice(-2) + ' / ' + ('0' + count).slice(-2));
        }

        $carousel.on('changed.owl.carousel initialized.owl.carousel', updateTestimonialStatus);
        $('.testimonial-prev').on('click', function () { $carousel.trigger('prev.owl.carousel'); });
        $('.testimonial-next').on('click', function () { $carousel.trigger('next.owl.carousel'); });
    }

    $('#testimonialForm').on('submit', function (event) {
        event.preventDefault();
        var $form = $(this);
        var $status = $('.testimonial-form-status');
        var $button = $form.find('[type="submit"]');
        $button.prop('disabled', true);

        $.ajax({
            url: $form.attr('action'),
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json'
        }).done(function (response) {
            $status.text(response.message).addClass('is-visible');
            if (response.success) {
                $form[0].reset();
            }
        }).fail(function (xhr) {
            var response = xhr.responseJSON || {};
            $status.text(response.message || 'Testimoni belum dapat dikirim. Silakan coba kembali.').addClass('is-visible');
        }).always(function () {
            $button.prop('disabled', false);
        });
    });

    $('#testimonialModal').on('hidden.bs.modal', function () {
        $('#testimonialForm')[0].reset();
        $('.testimonial-form-status').removeClass('is-visible').text('');
    });
    });
}(jQuery));
