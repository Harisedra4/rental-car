!function ($) {
    // SWITCHERY - Default Size
    // =================================================================
    // Require Switchery
    // http://abpetkov.github.io/switchery/
    // =================================================================
    // new Switchery(document.getElementById('event_create_form_is_public'), { size: 'small', color: '#444' });


    // BOOTSTRAP DATEPICKER
    // =================================================================
    // Require Bootstrap Datepicker
    // http://eternicode.github.io/bootstrap-datepicker/
    // =================================================================
    $('#filter-date-from input').datepicker();
    $('#filter-date-to input').datepicker();
    $('#filter-booked-date input').datepicker();
    $('#filter-pickup-date input').datepicker();
    $('#filter-return-date input').datepicker();

    hideHeaderOnScroll();
    vendorTransaction();

    function vendorTransaction() {
        $(function() {
            if ($('#vendor-transaction-create').length) {
                $('#transaction_form_amount').on('input',function(e){
                    var amount = $('#transaction_form_amount').val();
                    if (amount) {
                        var discount = $('#vendor-discount-amount').data('vendor-discount');
                        var discountAmount = (discount / 100) * amount;
                        var netPayable = amount - discountAmount;

                        $('#transaction_form_discountAmount').val(discountAmount.toFixed(2));
                        $('#transaction_form_netPayableAmount').val(netPayable.toFixed(2));
                    }
                });
            }
        })
    }

    function hideHeaderOnScroll() {
        var $nav = $('#navbar');
        var lastScrollTop = 0;
        var direction;

        $(function () {
            $(window).scroll(function () {
                var scrollTop = $(this).scrollTop();

                if (lastScrollTop < scrollTop && scrollTop > $nav.outerHeight() && direction != 'down') {
                    //Scroll down
                    $nav.stop().fadeOut();
                    direction = 'down';
                } else if (lastScrollTop > scrollTop  && direction != 'up') {
                    // Scroll up
                    $nav.stop().fadeIn();
                    direction = 'up';
                }
                lastScrollTop = scrollTop;
            });
        });
    }
}(jQuery);
