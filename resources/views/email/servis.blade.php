<h2>Laporan Data Servis</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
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