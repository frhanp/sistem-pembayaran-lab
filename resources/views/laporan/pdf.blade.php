<!DOCTYPE html>
<html>

<head>
    <title>Laporan Pembayaran</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        h1 {
            text-align: center;
        }

        .filter-info {
            margin-bottom: 15px;
            font-size: 11px;
        }

        tfoot td {
            background-color: #f9f9f9;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>Laporan Pembayaran SPP</h1>
    <p>Tanggal Cetak: {{ date('d-m-Y') }}</p>
    {{-- <div class="filter-info">
        <strong>Filter Aktif:</strong><br>
        Periode:
        {{ $request->filled('start_date') ? \Carbon\Carbon::parse($request->start_date)->format('d-m-Y') : 'Semua' }}
        s/d
        {{ $request->filled('end_date') ? \Carbon\Carbon::parse($request->end_date)->format('d-m-Y') : 'Semua' }}
        <br>
        Status: {{ $request->filled('status') ? ucfirst($request->status) : 'Semua' }}
    </div> --}}
    <table>
        <thead>
            <tr>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Pembayaran</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Metode</th>
                <th>Tgl. Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($laporan as $item)
                <tr>
                    <td>{{ $item->siswa->nama_siswa }}</td>
                    <td>{{ $item->siswa->kelas->nama ?? 'N/A' }}</td>
                    <td>{{ is_array($item->bulan) ? implode(', ', $item->bulan) : $item->bulan }} {{ $item->tahun }}
                    </td>
                    <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    <td>{{ ucfirst($item->metode) }}</td>
                    <td>{{ $item->tanggal_verifikasi ? \Carbon\Carbon::parse($item->tanggal_verifikasi)->format('d-m-Y') : '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align: right; border: none; background-color: white;"><strong>GRAND TOTAL
                        (Diterima):</strong></td>
                <td colspan="3"><strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong></td>
            </tr>
        </tfoot>
    </table>
</body>

</html>
