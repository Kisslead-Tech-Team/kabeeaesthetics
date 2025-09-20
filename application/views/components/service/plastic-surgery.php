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
                    <h1 class="title">Plastic Surgery</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="<?= base_url(); ?>">Home</a></li>
                        <li><a href="<?= base_url(); ?>services">Services</a></li>
                        <li>Plastic Surgery</li>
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
                                        <li><a href="<?= base_url(); ?>service/aesthetics-hair"><i
                                                    class="fas fa-angle-right"></i><span>Aesthetics
                                                    Hair</span></a></li>
                                        <li class="current"><a href="<?= base_url(); ?>service/plastic-surgery"
                                                class="current"><i class="fas fa-angle-right"></i><span>Plastic
                                                    Surgery</span></a> </li>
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
                                alt="Plastic Surgery Service" class="img-fluid">
                            <h3 class="mt-4 mb-2">Service Overview</h3>
                            <p>Our Plastic Surgery services are designed to enhance, reshape, and restore the body and
                                facial features with
                                advanced surgical techniques. Whether you wish to improve your appearance, correct
                                deformities, or restore
                                youthful contours, we provide a wide range of safe and effective cosmetic and
                                reconstructive procedures.
                                From facelifts and eyelid surgery to breast enhancements and body contouring, each
                                treatment is personalized
                                to help you achieve the look you desire with natural results.</p>

                            <!-- Services Offered -->
                            <div class="content mt-40">
                                <div class="text">
                                    <h3 class="mb-2">Services We Offer</h3>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <ul>
                                                <li>Breast Lift</li>
                                                <li>Breast Reduction</li>
                                                <li>Breast Augmentation</li>
                                                <li>Breast Implant Removal</li>
                                                <li>Ear Surgery</li>
                                                <li>Facelift</li>
                                            </ul>
                                        </div>

                                        <div class="col-md-6">
                                            <ul>
                                                <li>Eyelid Surgery</li>
                                                <li>Liposuction</li>
                                                <li>Male Breast Reduction</li>
                                                <li>Tummy Tuck</li>
                                                <li>Butt Lift</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Benefits -->
                            <div class="mt-40">
                                <h3 class="mb-2">Benefits of Our Plastic Surgery Services</h3>
                                <p>Our experienced surgeons provide customized surgical solutions that combine
                                    aesthetics with medical
                                    expertise. Each procedure is designed to enhance beauty, restore body balance, and
                                    create long-lasting
                                    confidence. Key benefits include:</p>
                                <ul>
                                    <li><strong>Enhanced Appearance:</strong> Achieve youthful contours and refined
                                        features.</li>
                                    <li><strong>Improved Confidence:</strong> Look and feel better in your own body.
                                    </li>
                                    <li><strong>Corrects Imperfections:</strong> Addresses sagging skin, excess fat, or
                                        asymmetry.</li>
                                    <li><strong>Permanent Results:</strong> Many procedures provide long-lasting or
                                        lifelong improvements.</li>
                                    <li><strong>Boost in Physical Comfort:</strong> Certain procedures, like breast
                                        reduction or tummy tuck,
                                        can also relieve body discomfort.</li>
                                    <li><strong>Comprehensive Options:</strong> From face to body contouring, surgeries
                                        are tailored to
                                        your unique needs.</li>
                                </ul>
                            </div>

                            <!-- Who Can Take This Service -->
                            <div class="mt-40">
                                <h3 class="mb-2">Who Can Benefit from These Services?</h3>
                                <p>Plastic surgery treatments are suitable for individuals seeking aesthetic
                                    improvements or corrective
                                    surgical solutions. Ideal candidates include:</p>
                                <ul>
                                    <li><strong>Women Seeking Breast Enhancements:</strong> Those considering lifts,
                                        reduction, augmentation,
                                        or implant removal.</li>
                                    <li><strong>Individuals with Facial Aging:</strong> Clients looking for facelifts,
                                        eyelid surgery, or
                                        ear correction.</li>
                                    <li><strong>Men and Women with Excess Fat:</strong> Candidates for liposuction,
                                        tummy tuck, or body tightening.</li>
                                    <li><strong>Men with Gynecomastia:</strong> Male breast reduction to restore a
                                        masculine chest contour.</li>
                                    <li><strong>Post-Weight Loss Patients:</strong> Individuals requiring removal of
                                        sagging or loose skin.</li>
                                    <li><strong>Those Seeking Body Contouring:</strong> People desiring shapelier
                                        buttocks, abdomen, or overall figure.</li>
                                </ul>
                                <p><em>Note: A detailed consultation with our surgeon is essential before choosing any
                                        procedure to
                                        understand risks, recovery time, and expected outcomes.</em></p>
                            </div>

                            <!-- Service Images -->
                            <div class="feature-list mt-4">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 column">
                                        <img class="mb-3 w-100"
                                            src="<?= base_url(); ?>assets/images/resource/service-d1.jpg"
                                            alt="Plastic Surgery Image 1" />
                                        <p>Advanced Breast and Body Contouring Procedures</p>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 column">
                                        <img class="mb-3 w-100"
                                            src="<?= base_url(); ?>assets/images/resource/service-d2.jpg"
                                            alt="Plastic Surgery Image 2" />
                                        <p>Facelift, Eyelid Surgery, and Rejuvenation Treatments</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Section -->
                            <div class="mt-25">
                                <h3 class="mb-3">Frequently Asked Questions</h3>
                                <ul class="accordion-box wow fadeInRight">

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Is plastic surgery safe?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">Yes. All procedures are performed by qualified
                                                    surgeons in
                                                    accredited facilities, ensuring safety and optimal outcomes.</div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block active-block">
                                        <div class="acc-btn active">What is the recovery time?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content current">
                                            <div class="content">
                                                <div class="text">Recovery varies depending on the type of surgery.
                                                    Minor procedures may
                                                    require only a few days, while more extensive surgeries like tummy
                                                    tuck may require
                                                    several weeks of healing.</div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Will there be scars?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">Some procedures may leave minimal scarring, but our
                                                    surgeons use
                                                    advanced techniques to keep them discreet and allow them to fade
                                                    over time.</div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Who should avoid plastic surgery?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">Individuals with uncontrolled medical issues,
                                                    unrealistic expectations,
                                                    or those unfit for anesthesia should consult thoroughly before
                                                    undergoing surgery.</div>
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