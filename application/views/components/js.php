
        <script src="<?php echo base_url(); ?>assets/js/jquery.js"></script>

    <!-- Bootstrap min Js -->
    <script src="<?php echo base_url(); ?>assets/js/bootstrap.min.js"></script>
    <!-- Mean menu Js -->
    <script src="<?php echo base_url(); ?>assets/js/meanmenu.js"></script>
    <!-- Swiper bundle min Js -->
    <script src="<?php echo base_url(); ?>assets/js/swiper-bundle.min.js"></script>
    <!-- Counterup min Js -->
    <script src="<?php echo base_url(); ?>assets/js/jquery.counterup.min.js"></script>
    <!-- Datetimepicker min Js -->
    <script src="<?php echo base_url(); ?>assets/js/jquery.datetimepicker.full.min.js"></script>
    <!-- Wow min Js -->
    <script src="<?php echo base_url(); ?>assets/js/wow.min.js"></script>
    <!-- Fancybox Js --><!-- Nice select min Js -->
    <script src="<?php echo base_url(); ?>assets/js/nice-select.min.js"></script>
    <!-- Parallax Js -->
    <script src="<?php echo base_url(); ?>assets/js/parallax.js"></script>

    <!-- Splitting Js -->
    <script src="<?php echo base_url(); ?>assets/js/splitting.js"></script>
    <!-- Vanilla Tilt Js -->
    <script src="<?php echo base_url(); ?>assets/js/vanilla-tilt.js"></script>
    <!-- Waypoints Js -->
    <script src="<?php echo base_url(); ?>assets/js/jquery.waypoints.js"></script>
    <!-- Gsap -->
    <script src="<?php echo base_url(); ?>assets/js/gsap/gsap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/gsap/ScrollTrigger.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/gsap/ScrollSmoother.min.js"></script>
    <!-- Script Js -->
    <script src="<?php echo base_url(); ?>assets/js/script.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
let active = "<?= $active ?>";
let navActive = active.split(".")[0];
$("." + navActive).addClass('active');
</script>