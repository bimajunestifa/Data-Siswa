<script>
function showSiswaDetail(button, siswaId, nis, nama, jurusan, noTelepon) {
    let mapelNames = [];
    try {
        mapelNames = JSON.parse(button.getAttribute('data-mapels') || '[]');
    } catch (e) {
        mapelNames = [];
    }

    const mapelHtml = mapelNames.length
        ? `<div class="flex flex-wrap gap-1">
                ${mapelNames.map(m => `<span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">${m}</span>`).join('')}
           </div>`
        : `<span class="text-gray-400">-</span>`;

    document.getElementById('lihatSiswaContent').innerHTML = `
        <div class="mb-4">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="text-sm text-gray-500">NIS</p>
                    <p class="text-base font-semibold text-gray-900">${nis}</p>
                </div>
                <div class="col-md-6">
                    <p class="text-sm text-gray-500">Nama</p>
                    <p class="text-base font-semibold text-gray-900">${nama}</p>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="text-sm text-gray-500">Jurusan</p>
                    <p class="text-base font-semibold text-gray-900">${jurusan}</p>
                </div>
                <div class="col-md-6">
                    <p class="text-sm text-gray-500">No Telepon</p>
                    <p class="text-base font-semibold text-gray-900">${noTelepon}</p>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-12">
                    <p class="text-sm text-gray-500">Mata Pelajaran</p>
                    ${mapelHtml}
                </div>
            </div>
        </div>
    `;
}

function showSiswaEditFromButton(button, siswaId, nis, nama, jurusanId, noTelepon) {
    let selectedSubjects = [];
    try {
        selectedSubjects = JSON.parse(button.getAttribute('data-subjects') || '[]');
    } catch (e) {
        selectedSubjects = [];
    }
    showSiswaEdit(siswaId, nis, nama, jurusanId, noTelepon, selectedSubjects);
}

function showSiswaEdit(siswaId, nis, nama, jurusanId, noTelepon, selectedSubjects = []) {
    // Fetch data jurusan dan set form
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
        // Also fetch mata pelajarans for multi-select
        fetch('/api/mata_pelajarans', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(res => res.json())
        .then(mps => {
            let mataOptions = '';
            mps.forEach(mp => {
                const sel = (selectedSubjects.indexOf(mp.id) !== -1) ? 'selected' : '';
                mataOptions += `<option value="${mp.id}" ${sel}>${mp.nama_pelajaran} - ${mp.nama_guru}</option>`;
            });

            document.getElementById('editSiswaContent').innerHTML = `
                <form id="formEditSiswa" action="/siswas/${siswaId}" method="POST" novalidate>
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="nis_edit" class="form-label">NIS <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nis_edit" name="nis" value="${nis}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="nama_edit" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_edit" name="nama" value="${nama}" required>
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
                            <label for="no_telepon_edit" class="form-label">No Telepon <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="no_telepon_edit" name="no_telepon" value="${noTelepon}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label for="mata_pelajaran_ids_edit" class="form-label">Mata Pelajaran</label>
                            <select class="form-select" id="mata_pelajaran_ids_edit" name="mata_pelajaran_ids[]" multiple>
                                ${mataOptions}
                            </select>
                            <div class="form-text">Pilih satu atau lebih mata pelajaran (Ctrl / Cmd + klik untuk memilih beberapa).</div>
                        </div>
                    </div>
                </form>
            `;
        });
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('editSiswaContent').innerHTML = '<div class="alert alert-danger">Gagal memuat data jurusan</div>';
    });
}

function deleteSiswa(siswaId) {
    const baseUrl = '{{ route("siswas.destroy", ":id") }}';
    const url = baseUrl.replace(':id', siswaId);
    document.getElementById('deleteForm').action = url;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteSiswaModal'));
    modal.show();
}
</script>
