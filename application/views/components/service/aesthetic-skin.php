<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kabee Aesthetics | Aesthetic Skin</title>
    <!-- Favicon img -->

    <?php $this->load->view('components/css'); ?>


</head>
<script>
const base_url = "<?= base_url(); ?>";
</script>


<body>

    <div class="page-wrapper">
        <!-- Preloader -->
        <div class="preloader"></div>

        <?php $this->load->view('components/nav2'); ?>


        <!-- Start main-content -->
        <section class="page-title"
            style="background-image: url(<?= base_url(); ?>assets/images/bg/page-title-bg.jpg);">
            <div class="auto-container">
                <div class="title-outer text-center">
                    <h1 class="title">Aesthetic Skin</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="<?= base_url(); ?>">Home</a></li>
                        <li><a href="<?= base_url(); ?>services">Services</a></li>
                        <li>Aesthetic Skin</li>
                    </ul>
                </div>
            </div>
        </section>

        <!--Start Services Details-->
        <section class="services-details pt-120 pb-120">
            <div class="container">
                <div class="row">
                    <!--Start Services Details Sidebar-->
                    <div class="col-xl-4 col-lg-4">
                        <div class="service-sidebar">
                            <!--Start Services Details Sidebar Single-->
                            <div class="sidebar-widget service-sidebar-single">

                                <div class="sidebar-service-list">
                                    <ul>
                                        <li class="current"> <a href="<?= base_url(); ?>service/aesthetic-skin"
                                                class="current"><i class="fas fa-angle-right"></i><span>Aesthetic
                                                    Skin</span></a></li>
                                        <li><a href="<?= base_url(); ?>service/aesthetics-hair"><i
                                                    class="fas fa-angle-right"></i><span>Aesthetics Hair</span></a></li>
                                       <li><a href="<?= base_url(); ?>service/plastic-surgery"><i
                                                    class="fas fa-angle-right"></i><span>Plastic Surgery</span></a> </li>
                                            <li><a href="<?= base_url(); ?>service/dermatologist-consultation"><i
                                                    class="fas fa-angle-right"></i><span>Dermatologist Consultation</span></a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="service-details-help">
                                    <div class="help-shape-1"></div>
                                    <div class="help-shape-2"></div>
                                    <h2 class="help-title">Contact with <br /> us for any <br /> advice</h2>
                                    <div class="help-icon">
                                        <span class="fa-classic fa-solid fa-headset fa-fw"></span>
                                    </div>
                                    <div class="help-contact">
                                        <p>Need help? Talk to an expert</p>
                                        <a href="tel:12463330079">+892 ( 123 ) 112 - 9999</a>
                                    </div>
                                </div>

                                <!--Start Services Details Sidebar Single-->

                            </div>
                            <!--End Services Details Sidebar-->
                        </div>
                    </div>

                    <!--Start Services Details Content-->
                    <div class="col-xl-8 col-lg-8">
                        <div class="services-details__content">

                            <!-- Service Overview -->
                            <img src="<?= base_url(); ?>assets/images/resource/service-details.jpg"
                                alt="Aesthetic Skin Service" class="img-fluid">
                            <h3 class="mt-4 mb-2">Service Overview</h3>
                            <p>Our Aesthetic Skin services are designed to enhance and rejuvenate your natural beauty
                                through advanced cosmetic dermatology treatments. We offer a wide range of non-invasive
                                and minimally invasive solutions to address concerns like wrinkles, acne scars,
                                pigmentation, and unwanted hair. Each treatment is tailored to meet your unique skin
                                type and needs, ensuring safe, effective, and lasting results.</p>

                            <!-- Services Offered -->
                            <div class="content mt-40">
                                <div class="text">
                                    <h3 class="mb-2">Services We Offer</h3>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul>

                                                <li><strong>Anti Wrinkle</strong></li>
                                                <li>Botox</li>
                                                <li>Fillers</li>
                                                <li><strong>Acne Treatments Scars</strong></li>
                                                <li>Peels</li>
                                                <li>Laser</li>
                                                <li>Pico Laser</li>
                                                <li>MNRF</li>


                                            </ul>
                                        </div>

                                        <div class="col-md-6">
                                            <ul>


                                                <li><strong>Aesthetic Derma</strong></li>

                                                <li>Wart Removal</li>
                                                <li>Mole Removal</li>
                                                <li><strong>Tatoo Removal</strong></li>
                                                <li><strong>Laser Hair Removal</strong></li>


                                            </ul>
                                        </div>
                                    </div>


                                </div>
                            </div>

                            <!-- Benefits -->
                            <div class="mt-40">
                                <h3 class="mb-2">Benefits of Our Aesthetic Skin Services</h3>
                                <p>Choosing our advanced skin treatments means choosing long-lasting results with
                                    minimal discomfort. Our services are designed not only to make you look better but
                                    also to feel more confident and refreshed. Below are the key benefits:</p>
                                <ul>
                                    <li><strong>Younger Appearance:</strong> Reduce fine lines, wrinkles, and sagging
                                        skin to restore a youthful look.</li>
                                    <li><strong>Boosted Confidence:</strong> Enjoy smoother, clearer, and healthier skin
                                        that improves your overall self-esteem.</li>
                                    <li><strong>Non-Invasive Solutions:</strong> Most treatments require no surgery and
                                        very little downtime, making them perfect for busy lifestyles.</li>
                                    <li><strong>Safe & Effective:</strong> Performed by trained professionals using
                                        certified, clinically approved technologies.</li>
                                    <li><strong>Customizable Plans:</strong> Treatments are tailored to your skin type,
                                        age, and specific needs for maximum effectiveness.</li>
                                    <li><strong>Quick Results:</strong> Many clients notice improvements within just a
                                        few sessions, with long-lasting results.</li>
                                    <li><strong>Treats Multiple Concerns:</strong> From acne scars and pigmentation to
                                        unwanted hair and tattoos, we address a wide range of concerns.</li>
                                </ul>
                            </div>

                            <!-- Who Can Take This Service -->
                            <div class="mt-40">
                                <h3 class="mb-2">Who Can Benefit from These Services?</h3>
                                <p>Our treatments are carefully designed for both men and women of different age groups.
                                    Whether you are battling early signs of aging, dealing with stubborn acne scars, or
                                    looking for preventive skincare solutions, our services can help. Ideal candidates
                                    include:</p>
                                <ul>
                                    <li><strong>Men & Women Seeking Youthful Skin:</strong> If you want to reduce
                                        wrinkles, fine lines, or loose skin without surgery.</li>
                                    <li><strong>Working Professionals:</strong> Those with busy lifestyles who need
                                        effective treatments with little downtime.</li>
                                    <li><strong>Individuals with Skin Concerns:</strong> People dealing with acne scars,
                                        enlarged pores, pigmentation, uneven skin tone, or dullness.</li>
                                    <li><strong>Those with Unwanted Hair or Tattoos:</strong> Our laser technology
                                        effectively targets unwanted hair and permanent tattoos.</li>
                                    <li><strong>People Preparing for Special Occasions:</strong> Brides, grooms, or
                                        anyone looking to glow before weddings, parties, or formal events.</li>
                                    <li><strong>Preventive Care Seekers:</strong> Younger adults wishing to maintain
                                        their skin health and delay visible signs of aging.</li>
                                </ul>
                                <p><em>Note: A detailed skin consultation is recommended before starting any treatment
                                        to ensure maximum safety and results based on your individual condition.</em>
                                </p>
                            </div>
                            <!-- Service Images -->
                            <div class="feature-list mt-4">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 column">
                                        <img class="mb-3 w-100"
                                            src="<?= base_url(); ?>assets/images/resource/service-d1.jpg"
                                            alt="Skin Treatment Image" />
                                        <p>Advanced Anti-Wrinkle and Botox Treatments</p>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 column">
                                        <img class="mb-3 w-100"
                                            src="<?= base_url(); ?>assets/images/resource/service-d2.jpg"
                                            alt="Laser Treatment Image" />
                                        <p>Laser and Acne Scar Reduction Solutions</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Section -->
                            <div class="mt-25">
                                <h3 class="mb-3">Frequently Asked Questions</h3>
                                <ul class="accordion-box wow fadeInRight">

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Is aesthetic treatment safe?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">Yes, all our treatments are performed by certified
                                                    dermatologists using advanced FDA-approved technology ensuring
                                                    safety and effectiveness.</div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block active-block">
                                        <div class="acc-btn active">How many sessions are required?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content current">
                                            <div class="content">
                                                <div class="text">The number of sessions depends on the chosen treatment
                                                    and individual skin type. Most patients see results within 4–6
                                                    sessions.</div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Is there any downtime?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">Most of our treatments have little to no downtime. You
                                                    can usually resume daily activities immediately after the procedure.
                                                </div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Who should avoid these treatments?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">Pregnant women, individuals with certain skin
                                                    conditions, or those on specific medications should consult with our
                                                    doctors before treatment.</div>
                                            </div>
                                        </div>
                                    </li>

                                </ul>
                            </div>

                        </div>
                    </div>

                    <!--End Services Details Content-->
                </div>
            </div>
        </section>
        <!--End Services Details-->
        <?php $this->load->view('components/footer'); ?>


    </div><!-- End Page Wrapper -->
    <?php $this->load->view('components/js'); ?>


</body>


</html>

<!-- LightWidget WIDGET -->