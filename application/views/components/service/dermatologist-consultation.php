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
                    <h1 class="title">Dermatologist Consultation</h1>
                    <ul class="page-breadcrumb">
                        <li><a href="<?= base_url(); ?>">Home</a></li>
                        <li><a href="<?= base_url(); ?>services">Services</a></li>
                        <li>Dermatologist Consultation</li>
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
                                        <li><a href="<?= base_url(); ?>service/plastic-surgery"><i
                                                    class="fas fa-angle-right"></i><span>Plastic
                                                    Surgery</span></a> </li>
                                        <li class="current"><a
                                                href="<?= base_url(); ?>service/dermatologist-consultation"
                                                class="current"><i class="fas fa-angle-right"></i><span>Dermatologist
                                                    Consultation</span></a>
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
                                alt="Dermatologist Consultation Service" class="img-fluid">
                            <h3 class="mt-4 mb-2">Service Overview</h3>
                            <p>At Kabee Aesthetic, our Dermatologist Consultation provides expert diagnosis and
                                treatment for a wide range
                                of hair, skin, and nail concerns. Our experienced dermatologists use advanced technology
                                and personalized
                                treatment plans to help you achieve radiant skin, strong nails, and healthy, beautiful
                                hair. Whether you
                                are struggling with acne, hair loss, or nail infections, our comprehensive consultation
                                ensures safe and
                                effective solutions tailored to your unique needs.</p>

                            <!-- Services Offered -->
                         <div class="content mt-40">
    <div class="text">
        <h3 class="mb-2">Services We Offer</h3>

        <div class="row">
            <!-- Hair Consultation -->
            <div class="col-md-4">
                <h5>Hair Consultation</h5>
                <p>Struggling with hair loss, dandruff, or scalp issues? Our dermatologists specialize in conditions such as:</p>
                <ul>
                    <li>Hair thinning & baldness (Alopecia)</li>
                    <li>Dandruff & scalp infections</li>
                    <li>Premature graying</li>
                    <li>Excessive hair fall</li>
                </ul>
                <p><strong>Treatments Offered:</strong> Scalp analysis, PRP therapy, medical treatments, and hair restoration solutions.</p>
            </div>

            <!-- Skin Consultation -->
            <div class="col-md-4">
                <h5>Skin Consultation</h5>
                <p>From acne to anti-aging, our dermatologists provide advanced care for:</p>
                <ul>
                    <li>Acne & pigmentation</li>
                    <li>Eczema, psoriasis & skin allergies</li>
                    <li>Sun damage & premature aging</li>
                    <li>Skin infections & rashes</li>
                </ul>
                <p><strong>Treatments Offered:</strong> Chemical peels, laser therapy, medical-grade skincare, and customized treatment plans.</p>
            </div>

            <!-- Nail Consultation -->
            <div class="col-md-4">
                <h5>Nail Consultation</h5>
                <p>Healthy nails reflect overall well-being. We treat nail-related conditions like:</p>
                <ul>
                    <li>Brittle & discolored nails</li>
                    <li>Fungal & bacterial infections</li>
                    <li>Nail psoriasis & deformities</li>
                    <li>Ingrown nails</li>
                </ul>
                <p><strong>Treatments Offered:</strong> Nail restoration, medical treatments, and lifestyle guidance.</p>
            </div>
        </div>

        <!-- Why Choose -->
        <div class="mt-40">
            <h3 class="mb-2">Why Choose Kabee Aesthetic?</h3>
            <ul>
                <li>Experienced dermatologists & advanced technology</li>
                <li>Personalized treatment plans</li>
                <li>Safe & effective procedures</li>
            </ul>
            <p><strong>Book your Dermatologist Consultation today and take the first step towards healthier skin, hair, and nails!</strong></p>
        </div>
    </div>
</div>


                            <!-- Benefits -->
                            <div class="mt-40">
                                <h3 class="mb-2">Benefits of Dermatologist Consultation</h3>
                                <p>Consulting with our dermatologists ensures a clear diagnosis and expert management of
                                    hair, skin, and
                                    nail concerns. With a tailored approach and advanced therapies, you gain access to
                                    safe, effective, and
                                    lasting solutions. Key benefits include:</p>
                                <ul>
                                    <li><strong>Expert Care:</strong> Diagnosis and treatment from experienced
                                        dermatologists.</li>
                                    <li><strong>Personalized Treatment:</strong> Solutions designed for your unique
                                        hair, skin, and nail needs.</li>
                                    <li><strong>Advanced Technology:</strong> Access to modern therapies like PRP,
                                        laser, and medical-grade skincare.</li>
                                    <li><strong>Holistic Health:</strong> Improve not only aesthetics but overall
                                        wellness and confidence.</li>
                                    <li><strong>Comprehensive Solutions:</strong> From acne, dandruff, to nail
                                        infections – all under one roof.</li>
                                    <li><strong>Safe & Effective:</strong> Treatments performed with clinical expertise
                                        and proven safety.</li>
                                </ul>
                            </div>

                            <!-- Who Can Take This Service -->
                            <div class="mt-40">
                                <h3 class="mb-2">Who Can Benefit from This Consultation?</h3>
                                <p>Our Dermatologist Consultation is ideal for anyone struggling with hair, skin, or
                                    nail issues and
                                    looking for professional and effective solutions. Candidates include:</p>
                                <ul>
                                    <li><strong>Individuals with Hair Problems:</strong> Hair loss, dandruff, or
                                        premature graying.</li>
                                    <li><strong>People with Skin Concerns:</strong> Acne, pigmentation, eczema,
                                        psoriasis, or sun damage.</li>
                                    <li><strong>Nail Health Issues:</strong> Those suffering from brittle nails,
                                        infections, or nail deformities.</li>
                                    <li><strong>Cosmetic & Preventive Care Seekers:</strong> People looking to maintain
                                        skin and hair health for long-term beauty.</li>
                                    <li><strong>Patients with Chronic Conditions:</strong> Those requiring ongoing
                                        dermatological care and guidance.</li>
                                </ul>
                                <p><em>Note: A personalized dermatologist consultation is essential to ensure accurate
                                        diagnosis and the most
                                        effective treatment plan for your condition.</em></p>
                            </div>

                            <!-- Service Images -->
                            <div class="feature-list mt-4">
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 column">
                                        <img class="mb-3 w-100"
                                            src="<?= base_url(); ?>assets/images/resource/service-d1.jpg"
                                            alt="Hair and Scalp Consultation Image" />
                                        <p>Expert Care for Hair Loss, Dandruff, and Scalp Concerns</p>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 column">
                                        <img class="mb-3 w-100"
                                            src="<?= base_url(); ?>assets/images/resource/service-d2.jpg"
                                            alt="Skin and Nail Consultation Image" />
                                        <p>Advanced Treatments for Skin Conditions and Nail Health</p>
                                    </div>
                                </div>
                            </div>

                            <!-- FAQ Section -->
                            <div class="mt-25">
                                <h3 class="mb-3">Frequently Asked Questions</h3>
                                <ul class="accordion-box wow fadeInRight">

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">What happens during a dermatologist consultation?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">During a consultation, our dermatologist examines your
                                                    hair, skin, or nails,
                                                    conducts a detailed assessment, and recommends personalized
                                                    treatments tailored to your condition.</div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block active-block">
                                        <div class="acc-btn active">Do I need multiple sessions?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content current">
                                            <div class="content">
                                                <div class="text">The number of sessions depends on your condition. Some
                                                    treatments show results
                                                    after one session, while others like PRP or laser therapy may
                                                    require multiple visits.</div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Are the treatments safe?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">Yes. All treatments are safe, clinically approved, and
                                                    performed under the
                                                    guidance of qualified dermatologists to ensure effectiveness and
                                                    safety.</div>
                                            </div>
                                        </div>
                                    </li>

                                    <!-- Block -->
                                    <li class="accordion block">
                                        <div class="acc-btn">Why should I choose Kabee Aesthetic?
                                            <div class="icon fa fa-plus"></div>
                                        </div>
                                        <div class="acc-content">
                                            <div class="content">
                                                <div class="text">At Kabee Aesthetic, we provide expert care with
                                                    advanced technology, personalized
                                                    plans, and effective solutions for all dermatological needs,
                                                    ensuring healthier skin,
                                                    hair, and nails.</div>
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