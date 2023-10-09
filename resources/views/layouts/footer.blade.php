<footer class="main-footer text-sm">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
        V2.01
    </div>
    <!-- Default to the left -->
    <strong>Copyright &copy; 2023</strong> - All rights reserved.
</footer>



@push('js')
    <script>
        function logout() {
            Swal.fire({
                title: 'Confirm!',
                text: "Are you sure sign out ?",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Sign Out'
            }).then((result) => {
                if (result.value) {
                    event.preventDefault();
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>
@endpush
