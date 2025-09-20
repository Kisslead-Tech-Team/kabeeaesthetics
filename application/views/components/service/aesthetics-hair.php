<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kabee Aesthetics | Aesthetic Hair</title>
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
                    <h1 class="title">Aesthetics Hair</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="<?= base_url(); ?>">Home</a></li>
                        <li><a href="<?= base_url(); ?>services">Services</a></li>
                        <li>Aesthetic Hair</li>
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
                                        <li> <a href="<?= base_url(); ?>service/aesthetic-skin"><i
                                                    class="fas fa-angle-right"></i><span>Aesthetic
                                                    Skin</span></a></li>
                                        <li class="current"><a href="<?= base_url(); ?>service/aesthetics-hair"
                                                class="current"><i class="fas fa-angle-right"></i><span>Aesthetics
                                                    Hair</span></a></li>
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
                            <p>Our Aesthetic Hair services are designed to address hair thinning, hair loss, and scalp
                                concerns using
                                modern, minimally invasive treatments. We provide customized solutions including
                                advanced therapies like PRP,
                                mesotherapy, and GFC, ensuring stronger, healthier, and natural-looking hair. Whether
                                you are experiencing
                                early-stage hair fall or require a complete hair transplant, our treatments are tailored
                                to restore your
                                confidence with safe and effective results.</p>

                            <!-- Services Offered -->
                            <div class="content mt-40">
                                <div class="text">
                                    <h3 class="mb-2">Services We Offer</h3>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul>
                                                <li>Hair Loss Treatment</li>
                                                <li>Mesotherapy for Men</li>
                                                <li>PRP</li>
                                            </ul>
                                        </div>

                                        <div class="col-md-6">
                                            <ul>
                                                <li>Laser Hair Removal</li>
                                                <li>Hair Transplant</li>
                                                <li>GFC (Growth Factor Concentrate)</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Benefits -->
                            <div class="mt-40">
                                <h3 class="mb-2">Benefits of Our Aesthetic Hair Services</h3>
                                <p>Our advanced hair therapies combine the latest medical innovations with
                                    individualized care to provide
                                    lasting benefits. Choosing our treatments ensures natural regrowth, improved scalp
                                    health, and a renewed
                                    sense of confidence. Key benefits include:</p>
                                <ul>
                                    <li><strong>Natural Hair Regrowth:</strong> Stimulates dormant follicles to promote
                                        healthy hair growth.</li>
                                    <li><strong>Safe & Non-Surgical Options:</strong> Multiple non-invasive solutions
                                        with minimal downtime.</li>
                                    <li><strong>Customized Treatment Plans:</strong> Tailored therapies according to the
                                        stage and type of hair loss.</li>
                                    <li><strong>Strengthens Hair Roots:</strong> Improves thickness, density, and
                                        overall hair quality.</li>
                                    <li><strong>Long-Lasting Results:</strong> Scientifically proven techniques for
                                        sustainable improvements.</li>
                                    <li><strong>Restores Confidence:</strong> Achieve a fuller head of hair and feel
                                        more confident in your appearance.</li>
                                </ul>
                            </div>

                            <!-- Who Can Take This Service -->
                            <div class="mt-40">
                                <h3 class="mb-2">Who Can Benefit from These Services?</h3>
                                <p>Our hair restoration services are suitable for both men and women facing different
                                    stages of hair thinning
                                    or loss. Ideal candidates include:</p>
                                <ul>
                                    <li><strong>Men & Women with Hair Loss:</strong> Those struggling with thinning
                                        hair, receding hairlines, or bald patches.</li>
                                    <li><strong>Early Stage Hair Fall:</strong> Individuals noticing increased shedding
                                        or weak hair roots.</li>
                                    <li><strong>Professionals & Busy Individuals:</strong> Non-surgical treatments with
                                        quick recovery and little to no downtime.</li>
                                    <li><strong>Post-Illness Hair Loss:</strong> People experiencing hair thinning due
                                        to stress, medical conditions, or recovery.</li>
                                    <li><strong>Those Seeking Permanent Results:</strong> Candidates for advanced hair
                                        transplant procedures.</li>
                                    <li><strong>Preventive Care:</strong> People who want to maintain scalp health and
                                        slow down genetic hair thinning.</li>
                                </ul>
                                <p><em>Note: A detailed hair and scalp consultation is recommended before beginning
                                        treatment to ensure the
                                        best and safest results for your condition.</em></p>
                            </div>

                            <!-- Service Images -->
                            <div class="feature-list mt-4">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 column">
                                      <img class="mb-3 w-100"
                                            src="<?= base_url(); ?>assets/images/resource/service-d1.jpg"
                                            alt="Skin Treatment Image" />
                                        <p>PRP and GFC Therapies for Hair Regeneration</p>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 column">
                                      <img class="mb-3 w-100"
                                            src="<?= base_url(); ?>assets/images/resource/service-d2.jpg"
                                            alt="Laser Treatment Image" />
                                        <p>Advanced Hair Transplant and Restoration Treatments</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Section -->
                            <div class="mt-25">
                                <h3 class="mb-3">Frequently Asked Questions</h3>
                                <ul class="accordion-box wow fadeInRight">

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Are the treatments safe?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">Yes. All treatments are performed by experienced
                                                    specialists using
                                                    medically approved techniques, ensuring safety and effectiveness.
                                                </div>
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
                                                <div class="text">The number of sessions depends on the treatment type
                                                    and severity of
                                                    hair loss. Typically, noticeable results appear within 3–6 sessions.
                                                </div>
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
                                                <div class="text">Most non-surgical treatments like PRP, mesotherapy, or
                                                    GFC have little
                                                    to no downtime. Hair transplant procedures may require a short
                                                    recovery period.</div>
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
                                                <div class="text">Pregnant women, people with uncontrolled medical
                                                    conditions, or those
                                                    with certain scalp infections should consult a doctor before
                                                    undergoing treatment.</div>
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