<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: dark)">
    <title>Dokumen Pengajuan #{{ $pengajuan->id }}</title>
    <style>
        * { box-sizing: border-box; }
        html {
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            background: #ffffff;
            color: #111827;
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
        }
        body {
            margin: 20mm 14mm 16mm 14mm;
        }
        .page {
            width: auto;
            padding: 0;
        }
        .check {
            font-family: 'DejaVu Sans', sans-serif;
        }
        .kop {
            text-align: center;
            border-bottom: 4px double #111827;
            padding-bottom: 14px;
            margin-bottom: 6px;
        }
        .kop-logo { max-height: 90px; max-width: 120px; margin: 0 auto 6px; display: block; }
        .kop-instansi {
            font-size: 22pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }
        .kop-alamat { font-size: 11pt; margin: 2px 0 0; }
        .kop-kontak { font-size: 10.5pt; margin: 2px 0 0; color: #374151; word-break: break-word; }
        .tgl-bar {
            text-align: right;
            margin: 10px 0 6px;
            font-size: 11.5pt;
        }
        .judul {
            text-align: center;
            font-size: 15pt;
            font-weight: 700;
            text-decoration: underline;
            margin: 2px 0 18px;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin: 4px 0 10px;
            min-width: 0;
        }
        table.data td, table.data th {
            border: 1px solid #374151;
            padding: 6px 8px;
            vertical-align: top;
            text-align: left;
            word-break: break-word;
        }
        table.data th {
            background: #f3f4f6;
            font-weight: 700;
        }
        .row-data td.label { width: 180px; font-weight: 600; background: #f9fafb; }
        .menu-table th, .menu-table td { text-align: left; }
        .col-center { text-align: center; }
        .fixed { table-layout: fixed; }
        .ttd-area {
            margin-top: 36px;
            width: 100%;
        }
        .ttd-row {
            display: table;
            width: 100%;
            table-layout: fixed;
        }
        .ttd-row + .ttd-row {
            margin-top: 28px;
        }
        .ttd-col {
            display: table-cell;
            width: 33.3%;
            text-align: center;
            font-size: 11.5pt;
            vertical-align: bottom;
            padding: 0 6px;
            word-break: break-word;
        }
        .barcode {
            width: 90px;
            height: 50px;
            object-fit: contain;
            margin: 6px auto;
            display: block;
        }
        .ttd-name { margin-top: 6px; text-decoration: underline; font-weight: 700; }
        .ttd-role { font-size: 10.5pt; }
        .placeholder {
            display: inline-block;
            width: 90px;
            height: 46px;
            border: 1px dashed #9ca3af;
            color: #6b7280;
            font-size: 9pt;
            line-height: 46px;
            margin: 6px auto;
        }
        .footer-note {
            margin-top: 26px;
            font-size: 10pt;
            color: #374151;
            text-align: center;
            border-top: 1px solid #d1d5db;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="kop">
            @if ($logoData)
                <img src="{{ $logoData }}" alt="Logo" class="kop-logo">
            @endif
            <p class="kop-instansi">{{ $kop['instansi'] }}</p>
            <p class="kop-alamat">{{ $kop['alamat'] }}</p>
            @if ($kop['telepon'] || $kop['email'] || $kop['website'])
                <p class="kop-kontak">
                    @if ($kop['telepon']) Telp/HP: {{ $kop['telepon'] }} @endif
                    @if ($kop['email']) {{ $kop['telepon'] ? ' - ' : '' }}Email: {{ $kop['email'] }} @endif
                    @if ($kop['website']) {{ $kop['email'] || $kop['telepon'] ? ' - ' : '' }}{{ $kop['website'] }} @endif
                </p>
            @endif
        </div>

        <p class="tgl-bar">
            @if ($kop['kota']) {{ $kop['kota'] }}, @endif
            {{ $pengajuan->approved_direksi_at?->translatedFormat('d F Y') }}
        </p>

        <p class="judul">SURAT PERSETUJUAN PEMBUKAAN AKSES APLIKASI</p>

        <table class="data row-data">
            <tr>
                <td class="label">Nama</td>
                <td>{{ $pengajuan->user->name }}</td>
            </tr>
            <tr>
                <td class="label">No. KTP / NIK</td>
                <td>{{ $pengajuan->user->nik ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">Bagian / Departemen</td>
                <td>{{ $pengajuan->user->departemen ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">Jabatan</td>
                <td>{{ $pengajuan->user->jabatan ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">Username</td>
                <td>{{ $pengajuan->user->username ?? '—' }}</td>
            </tr>
        </table>

        <table class="data menu-table">
            <thead>
                <tr>
                    <th style="width:40px;">No</th>
                    <th style="width:90px;">Menu</th>
                    <th>Sub-Menu</th>
                    <th style="width:110px;">Checklist</th>
                </tr>
            </thead>
            <tbody>
                @php $no = 1; @endphp
                @foreach ($apps as $app)
                    @foreach ($app->subApps as $sub)
                        <tr>
                            <td class="col-center">{{ $no++ }}</td>
                            <td>{{ $app->name }}</td>
                            <td>{{ $sub->name }}</td>
                            <td class="col-center">
                                @if (in_array($sub->id, $subSelected))
                                    <span class="check">&#10003;</span>
                                @else
                                    &nbsp;
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>

        @php
            $ttdCells = $pengajuan->atasan
                ->filter(fn ($a) => $a->pivot->approved_at)
                ->values()
                ->map(fn ($a) => [
                    'type' => 'atasan',
                    'atasan' => $a,
                    'barcode' => $atasanBarcodes->get($a->pivot->barcode),
                ]);
            $ttdCells->push([
                'type' => 'direktur',
                'atasan' => $pengajuan->direktur,
                'barcode' => $direkturBarcode,
            ]);
        @endphp
        <div class="ttd-area">
            @foreach ($ttdCells->chunk(3) as $row)
                <div class="ttd-row">
                    @foreach ($row as $cell)
                        <div class="ttd-col">
                            @if ($cell['barcode'])
                                <img class="barcode" src="{{ $cell['barcode'] }}" alt="Barcode {{ $cell['atasan']?->name ?? '' }}">
                            @else
                                <span class="placeholder">Barcode</span>
                            @endif
                            <div class="ttd-name">{{ $cell['atasan']?->name ?? 'Direktur' }}</div>
                            <div class="ttd-role">NIP: {{ $cell['atasan']?->nip ?? '—' }}</div>
                            <div class="ttd-role">
                                @if ($cell['type'] === 'atasan')
                                    {{ \Carbon\Carbon::parse($cell['atasan']->pivot->approved_at)->translatedFormat('d F Y') }}
                                @else
                                    {{ $pengajuan->approved_direksi_at?->translatedFormat('d F Y') }}
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <p class="footer-note">Dokumen ini dibuat otomatis oleh sistem persetujuan akses aplikasi.</p>
    </div>
</body>
</html>