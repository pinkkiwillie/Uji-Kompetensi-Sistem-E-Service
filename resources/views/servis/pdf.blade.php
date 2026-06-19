<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Laporan Servis</title>
    </head>
    <body>

    <h2>Laporan Data Servis</h2>
        <table border="1" width="100%" cellspacing="0" cellpadding="5">

            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Jenis</th>
                <th>Merk</th>
                <th>Tipe</th>
                <th>Teknisi</th>
                <th>Keluhan</th>
            </tr>

            @foreach($data as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->kode_servis }}</td>
                <td>{{ $row->nama_pelanggan }}</td>
                <td>{{ $row->jenis }}</td>
                <td>{{ $row->merk }}</td>
                <td>{{ $row->tipe }}</td>
                <td>{{ $row->nama_teknisi }}</td>
                <td>{{ $row->keluhan }}</td>
            </tr>
            @endforeach

        </table>

    </body>
</html>