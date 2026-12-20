<table>
    <thead>
        <tr>
            <th colspan="6" style="font-weight: bold; text-transform: uppercase;" align="center">Data Tempat PKL (DU/DI)</th>
        </tr>
        <tr>
            <th align="center" style="font-weight: bold;">No</th>
            <th align="center" style="font-weight: bold;">Nama DU/DI</th>
            <th align="center" style="font-weight: bold;">Bidang Usaha</th>
            <th align="center" style="font-weight: bold;">Lokasi</th>
            <th align="center" style="font-weight: bold;">Kontak</th>
            <th align="center" style="font-weight: bold;">Pembimbing DU/DI</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tempats as $tempat)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td>{{ $tempat->nama }}</td>
                <td>{{ $tempat->bidang_usaha }}</td>
                <td>{{ $tempat->lokasi }}</td>
                <td>{{ $tempat->kontak }}</td>
                <td>{{ $tempat->user?->name ?? "Belum ditentukan" }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
