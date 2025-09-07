@extends('layouts.app')

@section('styles')
<style>
    .filter-card { background: #f8f9fa; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
    .results-card { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .varietas-item { border: 1px solid #dee2e6; border-radius: 5px; padding: 15px; margin-bottom: 15px; }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">Pencarian Varietas</h2>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="filter-card">
                <form id="filterForm">
                    <div class="mb-3">
                        <label class="form-label">Pilih Komoditas</label>
                        <select class="form-select" id="commodityType" name="type" required>
                            <option value="">Pilih Komoditas</option>
                            <option value="kedelai">Kedelai</option>
                            <option value="kacang_tanah">Kacang Tanah</option>
                            <option value="kacang_hijau">Kacang Hijau</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" class="form-control" name="tahun" placeholder="Masukkan tahun">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Cari Varietas</button>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="results-card">
                <h4>Hasil Pencarian</h4>
                <div id="searchResults" class="mt-3">
                    Pilih komoditas dan atur filter untuk mencari varietas
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const searchResults = document.getElementById('searchResults');

    filterForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData).toString();

        try {
            const response = await fetch(`/varietas/search?${params}`);
            const results = await response.json();
            searchResults.innerHTML = '';

            if (results.length === 0) {
                searchResults.textContent = 'Tidak ada varietas ditemukan';
                return;
            }

            results.forEach(item => {
                const div = document.createElement('div');
                div.className = 'varietas-item';
                div.textContent = item.nama_varietas || 'Nama tidak tersedia';
                searchResults.appendChild(div);
            });
        } catch (error) {
            console.error('Error fetching varietas:', error);
            searchResults.textContent = 'Terjadi kesalahan saat mencari varietas';
        }
    });
});
</script>
@endsection