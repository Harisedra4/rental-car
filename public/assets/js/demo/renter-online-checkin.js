$(function () {
    $("#online-checkin-form").steps({
        headerTag: ".wizard-title",
        bodyTag: ".wizard-container",
        transitionEffect: "fade",
        labels: {
            finish: "Submit",
        },
        onStepChanging: function (event, currentIndex, newIndex) {
            // Allways allow previous action even if the current form is not valid!
            if (currentIndex > newIndex) {
                return true;
            }

            // validate "payment" section: data-parsley-group="payment"
            if ((currentIndex === 2)) {
                if ($('#online_checkin_form_driver_1_nic').val().length !== 0) {
                    $("#online_checkin_form_driver_1_nic").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_driving_license").attr('data-parsley-required', 'true');

                    $("#online_checkin_form_driver_1_local_address").removeAttr('data-parsley-required');
                    $("#online_checkin_form_driver_1_passport").removeAttr('data-parsley-required');
                    $("#online_checkin_form_driver_1_passport_expiry_month").removeAttr('data-parsley-required');
                    $("#online_checkin_form_driver_1_passport_expiry_year").removeAttr('data-parsley-required');
                } else if($('#online_checkin_form_driver_1_passport').val().length !== 0) {
                    $("#online_checkin_form_driver_1_local_address").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_passport").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_passport_expiry_month").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_passport_expiry_year").attr('data-parsley-required', 'true');

                    $("#online_checkin_form_driver_1_nic").removeAttr('data-parsley-required');
                    $("#online_checkin_form_driver_1_driving_license").removeAttr('data-parsley-required');
                } else {
                    $("#online_checkin_form_driver_1_nic").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_driving_license").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_local_address").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_passport").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_passport_expiry_month").attr('data-parsley-required', 'true');
                    $("#online_checkin_form_driver_1_passport_expiry_year").attr('data-parsley-required', 'true');
                }

                return $(this).parsley().validate("driver");
            }

            if ((currentIndex === 3)) {
                return $(this).parsley().validate("terms_conditions");
            }

            return true;
        },
        onStepChanged: function (event, currentIndex, priorIndex) {

        },
        onFinishing: function (event, currentIndex, newIndex) {
            // revalidate the whole form
            return $(this).parsley().validate();
        },
        onFinished: function () {
          $(this).submit();
        }
    });

    // SWITCHERY - Default Size
    // =================================================================
    // Require Switchery
    // http://abpetkov.github.io/switchery/
    // =================================================================
    new Switchery(document.getElementById('online-checkin-copy-renter'), { size: 'small' });

    $('#online-checkin-copy-renter').on('change', function (e) {
        if ($(this).is(":checked") === true) {
            $('#online_checkin_form_driver_1_first_name').val($('#online_checkin_form_renter_first_name').val());
            $('#online_checkin_form_driver_1_last_name').val($('#online_checkin_form_renter_last_name').val());
            $('#online_checkin_form_driver_1_permanent_address').val($('#online_checkin_form_renter_address').val());
            $('#online_checkin_form_driver_1_city').val($('#online_checkin_form_renter_city').val());
            $('#online_checkin_form_driver_1_country').val($('#online_checkin_form_renter_country').val());
            $('#online_checkin_form_driver_1_phone').val($('#online_checkin_form_renter_phone').val());
        } else {
            $('#online_checkin_form_driver_1_first_name').val('');
            $('#online_checkin_form_driver_1_last_name').val('');
            $('#online_checkin_form_driver_1_permanent_address').val('');
            $('#online_checkin_form_driver_1_city').val('');
            $('#online_checkin_form_driver_1_country').val('');
            $('#online_checkin_form_driver_1_phone').val('');
        }
    });
});
