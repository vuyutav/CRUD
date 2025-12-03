</div> <!-- END wrapper -->

<!-- JS core -->
<script src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener("DOMContentLoaded", function(){

    // Apply DataTables ONLY to valid CRUD tables
    ['#produkTable', '#pelangganTable', '#penjualanTable'].forEach(id => {
        if (document.querySelector(id)) {
            $(id).DataTable({
                language: { search: "Cari:" }
            });
        }
    });

    // SweetAlert Delete Confirm
    document.querySelectorAll(".delete-btn").forEach(btn=>{
        btn.addEventListener("click", function(e){
            e.preventDefault();
            let url=this.href;

            Swal.fire({
                title:"Yakin hapus?",
                text:"Data tidak bisa dikembalikan!",
                icon:"warning",
                showCancelButton:true,
                confirmButtonColor:"#d33",
                cancelButtonColor:"#3085d6",
                confirmButtonText:"Ya, hapus!"
            }).then((result)=>{
                if(result.isConfirmed){
                    window.location=url;
                }
            });
        });
    });

});
</script>

</body>
</html>
