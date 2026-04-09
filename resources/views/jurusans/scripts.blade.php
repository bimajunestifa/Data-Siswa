<script>
function showJurusanDetail(namaJurusan, deskripsi) {
    document.getElementById('lihatJurusanContent').innerHTML = `
        <div class="mb-4">
            <div class="mb-3">
                <p class="text-sm text-gray-500">Nama Jurusan</p>
                <p class="text-base font-semibold text-gray-900">${namaJurusan}</p>
            </div>
            <div class="mb-3">
                <p class="text-sm text-gray-500">Deskripsi</p>
                <p class="text-base text-gray-900">${deskripsi || '-'}</p>
            </div>
        </div>
    `;
}

function showJurusanEdit(jurusanId, namaJurusan, deskripsi) {
    document.getElementById('editJurusanContent').innerHTML = `
        <form id="formEditJurusan" action="/jurusans/${jurusanId}" method="POST" novalidate>
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
            
            <div class="mb-3">
                <label for="nama_jurusan_edit" class="form-label">Nama Jurusan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_jurusan_edit" name="nama_jurusan" value="${namaJurusan}" required>
            </div>
            
            <div class="mb-3">
                <label for="deskripsi_edit" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi_edit" name="deskripsi" rows="3">${deskripsi}</textarea>
            </div>
        </form>
    `;
}

function deleteJurusan(jurusanId) {
    const baseUrl = '{{ route("jurusans.destroy", ":id") }}';
    const url = baseUrl.replace(':id', jurusanId);
    document.getElementById('deleteJurusanForm').action = url;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteJurusanModal'));
    modal.show();
}
</script>
