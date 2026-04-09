<script>
function showMataPelajaranDetail(nama, guru, jurusan, jam) {
    document.getElementById('lihatMataPelajaranContent').innerHTML = `
        <div class="mb-4">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="text-sm text-gray-500">Nama Pelajaran</p>
                    <p class="text-base font-semibold text-gray-900">${nama}</p>
                </div>
                <div class="col-md-6">
                    <p class="text-sm text-gray-500">Nama Guru</p>
                    <p class="text-base font-semibold text-gray-900">${guru}</p>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="text-sm text-gray-500">Jurusan</p>
                    <p class="text-base font-semibold text-gray-900">${jurusan}</p>
                </div>
                <div class="col-md-6">
                    <p class="text-sm text-gray-500">Jam Pelajaran</p>
                    <p class="text-base font-semibold text-gray-900">${jam} jam</p>
                </div>
            </div>
        </div>
    `;
}

function showMataPelajaranEdit(id, nama, guru, jurusanId, jam) {
    // Fetch data jurusan untuk dropdown
    fetch('/api/jurusans', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
        }
    })
    .then(response => response.json())
    .then(jurusans => {
        let jurusanOptions = '<option value="">-- Pilih Jurusan --</option>';
        jurusans.forEach(j => {
            const selected = j.id == jurusanId ? 'selected' : '';
            jurusanOptions += `<option value="${j.id}" ${selected}>${j.nama_jurusan}</option>`;
        });
        
        document.getElementById('editMataPelajaranContent').innerHTML = `
            <form id="formEditMataPelajaran" action="/mata_pelajarans/${id}" method="POST" novalidate>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nama_pelajaran_edit" class="form-label">Nama Pelajaran <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_pelajaran_edit" name="nama_pelajaran" value="${nama}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="nama_guru_edit" class="form-label">Nama Guru <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_guru_edit" name="nama_guru" value="${guru}" required>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="jurusan_id_edit" class="form-label">Jurusan <span class="text-danger">*</span></label>
                        <select class="form-select" id="jurusan_id_edit" name="jurusan_id" required>
                            ${jurusanOptions}
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="jam_pelajaran_edit" class="form-label">Jam Pelajaran <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="jam_pelajaran_edit" name="jam_pelajaran" value="${jam}" min="1" required>
                    </div>
                </div>
            </form>
        `;
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('editMataPelajaranContent').innerHTML = '<div class="alert alert-danger">Gagal memuat data jurusan</div>';
    });
}

function deleteMataPelajaran(id) {
    const baseUrl = '{{ route("mata_pelajarans.destroy", ":id") }}';
    const url = baseUrl.replace(':id', id);
    document.getElementById('deleteMataPelajaranForm').action = url;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteMataPelajaranModal'));
    modal.show();
}
</script>
