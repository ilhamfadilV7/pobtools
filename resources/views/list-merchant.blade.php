@extends('layouts.master')
@section('title')
@lang('translation.category')
@endsection
@section('css')
<link href="{{ URL::asset('build/libs/dropzone/dropzone.css')}}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Courses
@endslot
@slot('title')
Category
@endslot
@endcomponent


<style>
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 6px;
        text-align: center;
        font-size: 14px;
    }

    th {
        background-color: #f5f5f5;
    }

    .tanggal-container {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        justify-content: flex-start;
    }

    .tanggal-box {
        width: 25px;
        height: 25px;
        background-color: #f0f0f0;
        border: 1px solid #999;
        line-height: 25px;
        font-size: 12px;
    }

    .action-button {
        padding: 6px 10px;
        background-color: #007BFF;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .action-button:hover {
        background-color: #0056b3;
    }

    .filter-form {
        margin-bottom: 20px;
    }

    .merchant-name {
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        display: block;
    }

    @media (max-width: 768px) {
        .merchant-name {
            max-width: 120px;
            font-size: 12px;
        }
    }

    .tanggal-container {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }

    .tanggal-box {
        width: 28px;
        height: 28px;
        font-size: 12px;
        line-height: 28px;
        text-align: center;
        border-radius: 4px;
        cursor: pointer;
        position: relative;
    }

    .tanggal-box.hijau {
        background-color: #4caf50;
        color: white;
    }

    .tanggal-box.merah {
        background-color: #f44336;
        color: white;
    }

    .tooltip {
        display: none;
        position: absolute;
        background-color: #fff;
        color: #000;
        padding: 6px;
        font-size: 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        top: 35px;
        left: 0;
        z-index: 99;
        min-width: 100px;
    }

    .tanggal-box:hover .tooltip {
        display: block;
    }

    .folder-selected {
        background-color: #007bff !important;
        color: white;
    }
</style>

<!-- <h1>Kalender Merchant - {{ $selectedDate->translatedFormat('F Y') }}</h1> -->

<form method="GET" action="{{ route('list.merchant') }}" class="filter-form">
    <label for="month">Bulan:</label>
    <select name="month" id="month">
        @foreach(range(1, 12) as $m)
        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
            {{ \Carbon\Carbon::create(null, $m)->translatedFormat('F') }}
        </option>
        @endforeach
    </select>

    <label for="year">Tahun:</label>
    <select name="year" id="year">
        @for ($y = now()->year - 5; $y <= now()->year + 2; $y++)
            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>
                {{ $y }}
            </option>
            @endfor
    </select>

    <button type="submit">Tampilkan</button>
</form>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Merchant</th>
            <th>{{ $selectedDate->translatedFormat('F Y') }}</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($merchants as $index => $merchant)
        <tr>
            <td>{{ $index + 1 }}</td>
            <!-- <td style="text-align: left;">{{ $merchant->merchant_name }}</td> -->
            <td>
                <span class="merchant-name">{{ $merchant->merchant_name }}</span>
                <h6>{{ $merchant->device->pmt ?? '-' }}</h6>
                <!-- <h6>{{ $merchant->device->device_name ?? '-' }}</h6> -->
                <!-- <h6>{{ $merchant->device->ip_address ?? '-' }}</h6> -->
                @if ($merchant->device->status === 'up')
                <span style="color: green;">Online</span>
                @else
                <span style="color: red;">Offline</span>
                @endif

            </td>

            <td>
                <div class="tanggal-container">
                    @for ($day = 1; $day <= $daysInMonth; $day++)
                        @php
                        $tanggal=\Carbon\Carbon::create($year, $month, $day)->toDateString();
                        $merchantTransactions = $transactions[$merchant->merchant_id] ?? collect();
                        $hasTransaksi = $merchantTransactions->firstWhere('tanggal', $tanggal);
                        @endphp

                        <div class="tanggal-box {{ $hasTransaksi ? 'hijau' : 'merah' }}">
                            {{ $day }}
                        </div>
                        @endfor
                </div>

            </td>
            <td>
                <form method="GET" action="#">
                    <!-- Vertical Variation -->
                    <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                        <div class="btn-group" role="group">
                            <button id="btnGroupDrop1" type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">

                            </button>
                            <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                <li>
                                    <a class="dropdown-item get-data-btn"
                                        data-merchant-id="{{ $merchant->merchant_id }}"
                                        data-device-name="{{ $merchant->device->device_name ?? '-' }}"
                                        data-ip-address="{{ $merchant->device->ip_address ?? '-' }}">
                                        Get Data
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item ping-btn"
                                        href="#"
                                        data-devicename="{{ $merchant->device->device_name }}"
                                        data-ip="{{ $merchant->device->ip_address }}">
                                        Ping
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>




<!-- Modal Ping -->
<div class="modal fade" id="pingModal" tabindex="-1" aria-labelledby="pingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pingModalLabel">Ping : </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="pingStatus" style="font-weight: bold; margin-bottom: 10px;"></div>
                <pre style="white-space: pre-wrap; word-wrap: break-word;">Loading...</pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal Folder Explorer -->
<div class="modal fade" id="folderModal" tabindex="-1" aria-labelledby="folderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="folderModalLabel">Pilih Folder Tujuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div id="folder-content">Memuat...</div>
                <input type="hidden" id="selected-folder">
                <input type="hidden" id="selected-merchant-id">
                <input type="hidden" id="selected-device-name">
                <input type="hidden" id="selected-ip-address">
                <input type="hidden" id="tanggal-merah-json">
                <div id="tanggal-merah-list" class="mt-3"></div>


            </div>
            <div class="modal-footer">
                <input type="hidden" id="selected-folder" value="">
                <div id="selected-folder-text" style="margin-top:10px; font-weight:bold;">folder path : -</div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" onclick="confirmFolder()" class="btn btn-primary mt-2">Proses</button>
            </div>
        </div>
    </div>
</div>

<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
    <div id="toastFolder" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <strong class="me-auto" id="toastTitle"></strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body" id="toastBody">
            <!-- Pesan toast -->
        </div>
    </div>
</div>











@endsection

@section('script')
<script src="{{ URL::asset('build/libs/dropzone/dropzone-min.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/learning-category.init.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.ping-btn').on('click', function(e) {
            e.preventDefault();

            var ip = $(this).data('ip');
            var deviceName = $(this).data('devicename');

            // Update judul modal dengan nama device
            $('#pingModalLabel').text('Ping: ' + deviceName + ' (' + ip + ')');

            // Tampilkan modal dan loading text
            $('#pingModal pre').text('Loading...');
            var modal = new bootstrap.Modal(document.getElementById('pingModal'));
            $('#pingStatus').text('').css('color', '');
            modal.show();

            $.ajax({
                url: '{{ route("ping.device") }}',
                method: 'POST',
                data: {
                    ip: ip
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    var result = response.result;
                    var output = '';

                    if (Array.isArray(result)) {
                        result.forEach(function(ping) {
                            output += `Seq: ${ping.seq}, Time: ${ping.time}, TTL: ${ping.ttl}\n`;
                        });

                        // Tampilkan status berhasil
                        $('#pingStatus')
                            .text('Ping berhasil!')
                            .css('color', 'green');
                    } else {
                        output = result;
                        $('#pingStatus')
                            .text('Tidak ada respon / timeout')
                            .css('color', 'orange');
                    }

                    $('#pingModal pre').text(output);
                },
                error: function(xhr, status, error) {
                    $('#pingStatus')
                        .text('Gagal membaca hasil ping')
                        .css('color', 'red');

                    $('#pingModal pre').text('Tidak ada respon / timeout');
                }
            });
        });
    });

    $(document).on('click', '.get-data-btn', function(e) {
        e.preventDefault();
        const merchantId = $(this).data('merchant-id');
        const deviceName = $(this).data('device-name');
        const ipAddress = $(this).data('ip-address');

        $('#selected-device-name').val(deviceName);
        $('#selected-ip-address').val(ipAddress);
        $('#selected-merchant-id').val(merchantId); // simpan ke hidden input
        $('#tanggal-merah-list').html(''); // reset tampilan tanggal merah
        fetchFolder('');
        let modal = new bootstrap.Modal(document.getElementById('folderModal'));
        modal.show();
    });

    function fetchFolder(path = '') {
        fetch(`/browse?path=${encodeURIComponent(path || '/')}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    document.getElementById('folder-content').innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
                    return;
                }

                let html = `<ul class="list-group">`;

                if (path !== '') {
                    const parentPath = path.split('/').slice(0, -1).join('/');
                    html += `<li class="list-group-item"><a href="#" onclick="fetchFolder('${parentPath}')">⬅️ Kembali</a></li>`;
                }

                data.items.forEach(item => {
                    if (item.type === 'dir') {
                        html += `<li class="list-group-item">
            <a href="#" onclick="fetchFolder('${item.path}')">📁 ${item.name}</a>
            <button class="btn btn-sm btn-outline-primary float-end pilih-folder-btn" data-path="${item.path}" data-name="${item.name}">Pilih</button>
        </li>`;
                    }
                });

                html += `</ul>`;
                document.getElementById('folder-content').innerHTML = html;
            })
            .catch(err => {
                document.getElementById('folder-content').innerHTML = `<div class="alert alert-danger">Gagal memuat folder.</div>`;
            });
    }

    function selectFolder(path) {
        document.getElementById('selected-folder').value = path;
    }



    function confirmFolder() {
        const folderPath = $('#selected-folder').val();
        const deviceName = $('#selected-device-name').val();
        const ipAddress = $('#selected-ip-address').val();
        const tanggalMerah = JSON.parse($('#tanggal-merah-json').val() || '[]');

        if (!folderPath) {
            showToast('Peringatan', 'Silakan pilih folder terlebih dahulu.', 'bg-warning');
            return;
        }

        const tanggalListHtml = tanggalMerah.length ?
            tanggalMerah.map(t => `• ${t}`).join('<br>') :
            '<i>(Tidak ada tanggal merah)</i>';

        Swal.fire({
            title: 'Konfirmasi Pengambilan Data',
            html: `
            <strong>Device:</strong> ${deviceName}<br>
            <strong>IP Address:</strong> ${ipAddress}<br>
            <strong>Folder:</strong> ${folderPath}<br>
            <strong>Tanggal:</strong><br>${tanggalListHtml}
        `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Proses',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                // Proses lanjut di sini, misal panggil AJAX untuk pindah file
                showToast('Diproses', 'Data sedang diproses...', 'bg-info');

                // Contoh: panggil endpoint /proses
                /*
                fetch('/proses', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    body: JSON.stringify({
                        folder: folderPath,
                        ip: ipAddress,
                        tanggal: tanggalMerah
                    })
                }).then(...)
                */
            }
        });
    }

    $(document).on('click', '.pilih-folder-btn', function() {
        // Hapus highlight dari semua
        $('.list-group-item').removeClass('folder-selected');

        // Tambahkan highlight ke item yang dipilih
        $(this).closest('.list-group-item').addClass('folder-selected');

        const folderPath = $(this).data('path');
        const folderName = $(this).data('name');

        // Simpan path ke input hidden
        $('#selected-folder').val(folderPath);

        // Update teks folder yang dipilih di UI
        $('#selected-folder-text').text('folder path : ' + folderName);

        // Ambil tanggal merah berdasarkan merchant
        const merchantId = $('#selected-merchant-id').val();
        if (merchantId) {
            fetch(`/merchant/${merchantId}/tanggal-merah`)
                .then(res => res.json())
                .then(data => {
                    if (data && data.tanggal_merah) {
                        // Simpan ke input hidden agar bisa digunakan nanti
                        $('#tanggal-merah-json').val(JSON.stringify(data.tanggal_merah));

                        // Tampilkan badge tanggal merah
                        const tanggalHtml = data.tanggal_merah.map(tgl => `<span class="badge bg-danger m-1">${tgl}</span>`).join('');
                        $('#tanggal-merah-list').html(`
                        <div class="mt-3">
                            <strong>Tanggal tanpa transaksi:</strong><br>
                            ${tanggalHtml}
                        </div>
                    `);
                    }
                });
        }
    });
</script>

@endsection