<!-- Modal Delete Mata Pelajaran -->
<div class="modal fade" id="deleteMataPelajaranModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Hapus Mata Pelajaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus mata pelajaran ini?</p>
            </div>
            <div class="modal-footer justify-center gap-3">
                <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                <form id="deleteMataPelajaranForm" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-delete">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
