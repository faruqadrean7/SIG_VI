@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { height: 500px; }
    .region-popup .varietas-info {
        display: none;
        margin-top: 10px;
        padding: 10px;
        background: #f5f5f5;
        border-radius: 5px;
    }
    .search-filters {
        margin-bottom: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
    }
    .region-details {
        margin-top: 20px;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .commodity-section {
        margin-top: 15px;
        padding: 15px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
    }
    .commodity-header {
        cursor: pointer;
        padding: 10px;
        background: #e9ecef;
        border-radius: 5px;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="search-filters">
                <form id="searchForm">
                    <div class="row">
                        <div class="col-md-4">
                            <select class="form-select" name="search_type" id="searchType">
                                <option value="provinsi">Provinsi</option>
                                <option value="kabupaten">Kabupaten</option>
                                <option value="kecamatan">Kecamatan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="query" id="searchQuery" placeholder="Cari lokasi...">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div id="map"></div>
        </div>
        <div class="col-md-4">
            <div id="regionDetails" class="region-details">
                <h4>Detail Wilayah</h4>
                <div id="regionContent">
                    Pilih wilayah pada peta untuk melihat detail
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let markers = [];

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize map
        map = L.map('map').setView([-2.5489, 118.0149], 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

        // Handle search form
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            performSearch();
        });
    });

    function performSearch() {
        const query = document.getElementById('searchQuery').value;
        const type = document.getElementById('searchType').value;

        fetch(`/search?query=${encodeURIComponent(query)}&type=${type}`)
            .then(response => response.json())
            .then(data => {
                clearMarkers();
                if (data.success) {
                    displayResults(data.data, type);
                }
            });
    }

    function clearMarkers() {
        markers.forEach(marker => map.removeLayer(marker));
        markers = [];
    }

    function displayResults(results, type) {
        results.forEach(result => {
            if (result.latitude && result.longitude) {
                const marker = L.marker([result.latitude, result.longitude])
                    .addTo(map)
                    .bindPopup(createPopupContent(result, type));
                
                marker.on('click', () => displayRegionDetails(result, type));
                markers.push(marker);
            }
        });

        if (markers.length > 0) {
            const bounds = L.featureGroup(markers).getBounds();
            map.fitBounds(bounds);
        }
    }

    function createPopupContent(data, type) {
        let content = '';
        switch (type) {
            case 'provinsi':
                content = `<strong>${data.nama_provinsi}</strong>`;
                break;
            case 'kabupaten':
                content = `<strong>${data.nama_kabupaten}</strong><br>Provinsi: ${data.provinsi.nama_provinsi}`;
                break;
            case 'kecamatan':
                content = `
                    <strong>${data.nama_kecamatan}</strong><br>
                    ${data.kabupaten.nama_kabupaten}, ${data.kabupaten.provinsi.nama_provinsi}
                `;
                break;
        }
        return content;
    }

    function displayRegionDetails(data, type) {
        const container = document.getElementById('regionContent');
        let content = '';

        switch (type) {
            case 'kecamatan':
                content = `
                    <h5>${data.nama_kecamatan}</h5>
                    <p>Kabupaten: ${data.kabupaten.nama_kabupaten}<br>
                    Provinsi: ${data.kabupaten.provinsi.nama_provinsi}</p>
                    
                    <div class="commodity-section">
                        <div class="commodity-header" onclick="toggleCommodity('kedelai')">
                            <h6>Komoditas Kedelai</h6>
                        </div>
                        <div id="kedelai-details" class="commodity-details">
                            ${createCommodityDetails(data.komoditas_kedelai)}
                        </div>
                    </div>

                    <div class="commodity-section">
                        <div class="commodity-header" onclick="toggleCommodity('kacangTanah')">
                            <h6>Komoditas Kacang Tanah</h6>
                        </div>
                        <div id="kacangTanah-details" class="commodity-details">
                            ${createCommodityDetails(data.komoditas_kacang_tanah)}
                        </div>
                    </div>

                    <div class="commodity-section">
                        <div class="commodity-header" onclick="toggleCommodity('kacangHijau')">
                            <h6>Komoditas Kacang Hijau</h6>
                        </div>
                        <div id="kacangHijau-details" class="commodity-details">
                            ${createCommodityDetails(data.komoditas_kacang_hijau)}
                        </div>
                    </div>
                `;
                break;
            default:
                content = `<h5>${data.nama || data.nama_provinsi || data.nama_kabupaten}</h5>`;
        }

        container.innerHTML = content;
    }

    function createCommodityDetails(commodity) {
        if (!commodity) return 'Data tidak tersedia';
        
        return `
            <div class="commodity-info">
                <p>Provitas: ${commodity.provitas || '-'}</p>
                <p>Nilai Potensi: ${commodity.nilai_potensi || '-'}</p>
                ${commodity.varietas ? `
                    <div class="varietas-list">
                        <h6>Varietas:</h6>
                        <ul>
                            ${commodity.varietas.map(v => `
                                <li>
                                    <a href="#" onclick="showVarietasDetails('${v.id}')">${v.nama_varietas}</a>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                ` : ''}
            </div>
        `;
    }

    function toggleCommodity(id) {
        const element = document.getElementById(`${id}-details`);
        element.style.display = element.style.display === 'none' ? 'block' : 'none';
    }

    function showVarietasDetails(id) {
        // Implement varietas detail popup
        fetch(`/varietas/${id}`)
            .then(response => response.json())
            .then(data => {
                // Create and show modal with varietas details
                const modal = new bootstrap.Modal(document.getElementById('varietasModal'));
                document.getElementById('varietasModalContent').innerHTML = createVarietasDetailContent(data);
                modal.show();
            });
    }

    function createVarietasDetailContent(varietas) {
        return `
            <h5>${varietas.nama_varietas}</h5>
            <table class="table">
                <tr><td>Tahun</td><td>${varietas.tahun || '-'}</td></tr>
                <tr><td>SK</td><td>${varietas.sk || '-'}</td></tr>
                <tr><td>Galur</td><td>${varietas.galur || '-'}</td></tr>
                <tr><td>Asal</td><td>${varietas.asal || '-'}</td></tr>
                <tr><td>Potensi Hasil</td><td>${varietas.potensi_hasil || '-'}</td></tr>
                <tr><td>Rata-rata Hasil</td><td>${varietas.rata_hasil || '-'}</td></tr>
                <tr><td>Umur Berbunga</td><td>${varietas.umur_berbunga || '-'}</td></tr>
                <tr><td>Umur Masak</td><td>${varietas.umur_masak || '-'}</td></tr>
                <tr><td>Tinggi Tanaman</td><td>${varietas.tinggi_tanaman || '-'}</td></tr>
                <tr><td>Bobot</td><td>${varietas.bobot || '-'}</td></tr>
                <tr><td>Kadar Lemak</td><td>${varietas.kadar_lemak || '-'}</td></tr>
            </table>
        `;
    }
</script>
@endsection
