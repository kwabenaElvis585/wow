
        </main>
    </div>
    <!-- /#page-content-wrapper -->

</div>
<!-- /#wrapper -->

<script src="{{ asset('js/@popperjs/core/dist/umd/popper.min.js')}}"></script>
<script src="{{ asset('styles/bootstrap/dist/js/bootstrap.min.js') }}"></script>

<script>
    document.getElementById("menu-toggle").addEventListener('click', function(e) {
        e.preventDefault();
        document.getElementById("wrapper").classList.toggle("toggled");
    });
</script>

</body>
</html>