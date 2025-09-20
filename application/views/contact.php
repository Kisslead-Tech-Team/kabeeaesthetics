<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kabee Aesthetics | Contact us</title>
    <!-- Favicon img -->

    <?php require('components/css.php'); ?>

</head>
<script>
const base_url = "<?= base_url(); ?>";
</script>


<body>



    <div class="page-wrapper">
        <!-- Preloader -->
        <div class="preloader"></div>

        <!-- Header area start here -->
        <?php require('components/nav2.php'); ?>

        <!-- Fullscreen search area end here -->

        <!-- Start main-content -->
        <section class="page-title"
            style="background-image: url(<?= base_url(); ?>assets/images/bg/page-title-bg.jpg);">
            <div class="auto-container">
                <div class="title-outer text-center">
                    <h1 class="title">Contact Us</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="<?= base_url(); ?>">Home</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- end main-content -->

        <!-- Contact Details Start -->
        <section class="contact-details pt-100 pb-100">
            <div class="container ">
                <div class="row">
                    <div class="col-xl-7 col-lg-6">
                        <div class="sec-title mb-50">
                            <span class="sub-title">Send us email</span>
                            <h2>Feel free to write</h2>
                        </div>
                        <!-- Contact Form -->
                      <form id="contactForm" name="contact_form" action="#" method="POST" class="needs-validation" novalidate>
  <div class="row">
    <div class="col-sm-6 mb-3">
      <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" required>
      <div class="invalid-feedback">Please enter your name.</div>
    </div>

    <div class="col-sm-6 mb-3">
      <input type="email" name="email" id="email" class="form-control" placeholder="Enter Email" required>
      <div class="invalid-feedback">Please enter a valid email.</div>
    </div>

    <div class="col-sm-6 mb-3">
      <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter Phone" required>
      <div class="invalid-feedback">Please enter your phone number.</div>
    </div>

    <div class="col-sm-6 mb-3">
      <select class="form-control nice-select" name="choose-services" id="choose-services" required>
        <option value="">Select Service *</option>
        <option value="Aesthetic Skin">Aesthetic Skin</option>
        <option value="Aesthetics Hair">Aesthetics Hair</option>
        <option value="Plastic Surgery">Plastic Surgery</option>
        <option value="Dermatologist Consultation">Dermatologist Consultation</option>
      </select>
      <div class="invalid-feedback">Please select a service.</div>
    </div>

    <div class="col-sm-6 mb-3">
      <input type="text" name="filter-date" id="filter-date" class="form-control" placeholder="Enter Date & Time" required>
      <div class="invalid-feedback">Please enter date and time.</div>
    </div>
  </div>

  <div class="mb-3">
    <textarea name="comments" id="comments" class="form-control" rows="7" placeholder="Enter Message" required></textarea>
    <div class="invalid-feedback">Please enter a message.</div>
  </div>

  <div class="mb-5">
    <input name="form_botcheck" class="form-control" type="hidden" value="" />
    <button type="submit" class="btn-one me-2 mb-3 mb-sm-0" data-loading-text="Please wait...">
      <span class="btn-title">Send message</span>
    </button>
    <button type="reset" class="btn-two bg-theme-color5">
      <span class="btn-title">Reset</span>
    </button>
  </div>
</form>
                        <!-- Contact Form Validation-->
                    </div>

                    <div class="col-xl-5 col-lg-6">
                        <div class="contact-details__right">
                            <div class="sec-title">
                                <span class="sub-title">Need any help?</span>
                                <h2>Get in touch</h2>
                                <div class="text">Get a consultation from the best dermatologist in Coimbatore for skin, hair and plastic surgery treatments to embrace your beauty with confidence.</div>
                            </div>
                            <ul class="list-unstyled contact-details__info">
                                <li class="d-block d-sm-flex align-items-sm-center ">
                                    <div class="icon">
                                        <span class="fa-classic fa-light fa-phone-plus fa-fw"></span>
                                    </div>
                                    <div class="text ml-xs--0 mt-xs-10">
                                        <h6>Have any question?</h6>
                                       <a href="tel:+919600234231">+ 91 ( 9600)
                             234231</a>
                                    </div>
                                </li>
                                <li class="d-block d-sm-flex align-items-sm-center ">
                                    <div class="icon">
                                        <span class="fa-classic fa-light fa-envelope fa-fw"></span>
                                    </div>
                                    <div class="text ml-xs--0 mt-xs-10">
                                        <h6>Write email</h6>
                                       <a
                             href="mailto:info@kabeeaesthetics.com">info@kabeeaesthetics.com</a>
                                    </div>
                                </li>
                                <li class="d-block d-sm-flex align-items-sm-center ">
                                    <div class="icon">
                                        <span class="fa-classic fa-light fa-location-dot fa-fw"></span>
                                    </div>
                                    <div class="text ml-xs--0 mt-xs-10">
                                        <h6>Visit anytime</h6>
                                        <span>KABEE AESTHETICS 1770/1<br> ( 1st Floor) Trichy Road Olumpus, <br>ramanathapuram Coimbatore 641045</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--Contact Details End-->

        <!-- Map Section-->
        <section class="map-section">



            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3916.543882242853!2d76.98992957584008!3d10.997759855070532!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba85920dd669abf%3A0xe294f262bdaddd42!2sKABEE%20AESTHETICS!5e0!3m2!1sen!2sin!4v1758024252779!5m2!1sen!2sin"
                width="100%" height="600" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </section>
        <!--End Map Section-->

        <!-- Footer area start here -->
        <?php require('components/footer.php'); ?>

        <!-- Footer area end here -->

    </div><!-- End Page Wrapper -->
    <?php require('components/js.php'); ?>
<script>
    // Validate email format
    function validateEmail(email) {
        var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email.toLowerCase());
    }

    function validatePhone(phone) {
        var re = /^[6-9]\d{9}$/;
        return re.test(phone);
    }


    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();

        var inputs = [{
                id: 'name',
                validate: val => val.trim() !== ''
            },
            {
                id: 'email',
                validate: val => val.trim() !== '' && validateEmail(val)
            },
            {
                id: 'phone',
                validate: val => val.trim() !== '' && validatePhone(val)
            },
            {
                id: 'choose-services',
                validate: val => val !== ''
            },
            {
                id: 'filter-date',
                validate: val => val.trim() !== ''
            },
            {
                id: 'comments',
                validate: val => val.trim() !== ''
            }
        ];

        var formIsValid = true;

        inputs.forEach(function(input) {
            var el = document.getElementById(input.id);
            if (!input.validate(el.value)) {
                el.classList.add('input-error');
                formIsValid = false;
            } else {
                el.classList.remove('input-error');
            }
        });

        if (!formIsValid) {
            return; // Stop submit if invalid
        }

        var formData = new FormData();
        inputs.forEach(input => {
            formData.append(input.id === 'comments' ? 'comments' : input.id, document.getElementById(
                input.id).value);
        });

        fetch('<?= base_url("send_contact_mail") ?>', {
                method: 'POST',
                body: formData,
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    toastr.success(data.message, 'Success', {
                        timeOut: 3000
                    });
                    document.getElementById('contactForm').reset();
                    inputs.forEach(input => document.getElementById(input.id).classList.remove(
                        'input-error'));
                } else {
                    toastr.error(data.message, 'Error', {
                        timeOut: 4000
                    });
                }
            })
            .catch(() => {
                toastr.error('Error sending the request. Please try again later.', 'Error', {
                    timeOut: 4000
                });
            });

    });
    </script>
</body>


</html>

<!-- LightWidget WIDGET -->