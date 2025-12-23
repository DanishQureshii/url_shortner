</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="{{ url('panel/plugins/jquery/jquery.min.js') }}"></script>
<!-- Bootstrap 4 -->
<!-- Select2 -->
<script src="{{ url('panel/plugins/select2/js/select2.full.min.js') }}"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="{{ url('panel/plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js') }}"></script>
<!-- InputMask -->
<script src="{{ url('panel/plugins/moment/moment.min.js') }}"></script>
<script src="{{ url('panel/plugins/inputmask/jquery.inputmask.min.js') }}"></script>
<!-- date-range-picker -->
<script src="{{ url('panel/plugins/daterangepicker/daterangepicker.js') }}"></script>
<!-- bootstrap color picker -->
<script src="{{ url('panel/plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js') }}"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="{{ url('panel/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
<!-- Bootstrap Switch -->
<script src="{{ url('panel/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>
<!-- BS-Stepper -->
<script src="{{ url('panel/plugins/bs-stepper/js/bs-stepper.min.js') }}"></script>
<!-- dropzonejs -->
<script src="{{ url('panel/plugins/dropzone/min/dropzone.min.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ url('panel/dist/js/adminlte.min.js') }}"></script>
<!-- AdminLTE for demo purposes -->
<script src="{{ url('panel/dist/js/demo.js') }}"></script>
<!-- Page specific script -->
<!--<script src="{{ url('panel/dist/js/pages/dashboard2.js') }}"></script>-->
<!-- Toastr -->
<script src="{{ url('panel/plugins/toastr/toastr.min.js') }}"></script>


<!-- Toast or alert start -->

@if(Session::has('success'))
<script>
    toastr.success("{{ Session::get('success') }}");
</script>
@endif

@if(Session::has('warning'))
<script>
    toastr.warning("{{ Session::get('warning') }}");
</script>
@endif

@if(Session::has('error'))
<script>
    toastr.error("{{ Session::get('error') }}");
</script>
@endif

@if(Session::has('info'))
<script>
    toastr.info("{{ Session::get('info') }}");
</script>
@endif