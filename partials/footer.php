        <div class="footer">&copy; <?= date('Y') ?> Bengkel Jaya Motor. All rights reserved.</div>
    </main>
</div>
<script src="assets/jquery-3.6.1.js"></script>
<script src="assets/bootstrap.min.js"></script>
<script src="assets/datatables.min.js"></script>
<script>
$(function () {
    $('.datatable').DataTable({
        columnDefs: [{ targets: 'no-sort', orderable: false }],
        language: {
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)',
            zeroRecords: 'Data tidak ditemukan',
            emptyTable: 'Belum ada data',
            paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
});
</script>
</body>
</html>
