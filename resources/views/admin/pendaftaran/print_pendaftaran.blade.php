<!DOCTYPE html>
<html lang="en">
  <head>
    <title>SMA AL-MANAR</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">    
    <style>
      table {
        font-family: 'Roboto', sans-serif;
        border-collapse: collapse;
        border-spacing: 0;
        width: 100%;
      }
      th, td {
        border: 2px solid #ddd;
        text-align: left;
        padding: 16px;
      }

      tr:nth-child(even){background-color: #f2f2f2}

      p {
        font-family: 'Roboto', sans-serif;
        font-size: 18px;
      }
    </style>
    
  </head>
  <body>
    <div class="container">
      <div align="center">
        <h1 class="mt-1"><pre>SMA AL-MANAR CIBARUSAH</pre></h1>
        <img class="img-profile rounded-circle" src="{{public_path($image)}}" alt="tms" style="width: 70px; height: 70px;">
        <b>
          <h2><pre>Formulir Pendaftaran</pre></h2>
          <h3><pre>ID PENDAFTARAN : {{$pendaftaran->id_pendaftaran }}</pre></h3>
        </b>
      </div>
      <hr>
        
        <div class="row">
          <table class="bordered">
              <tr>
                <th width="50%">Nama</th>
                <td width="50%">{{ ucfirst($pendaftaran->nama) }}</td>
              </tr>
              <tr>
                <th width="50%">Jenis Kelamin</th>
                <td width="50%">{{ ucfirst($pendaftaran->jenis_kelamin) }}</td>
              </tr>
              <tr>
                <th width="50%">No Telepon</th>
                <td width="50%">{{ ucfirst($pendaftaran->no_telepon) }}</td>
              </tr>
              <tr>
                <th width="50%">Riwayat Penyakit</th>
                <td width="50%">{{ ucfirst($pendaftaran->riwayat_penyakit) }}</td>
              </tr>
              <tr>
                <th width="50%">Tempat Lahir</th>
                <td width="50%">{{ ucfirst($pendaftaran->tempat_lahir) }}</td>
              </tr>
              <tr>
                <th width="50%">Tanggal Lahir</th>
                <td width="50%">{{ ucfirst(date("d-m-Y", strtotime($pendaftaran->tanggal_lahir))) }}</td>
              </tr>
              <tr>
                <th width="50%">Tinggi Badan</th>
                <td width="50%">{{ ucfirst($pendaftaran->tinggi_badan) }} CM</td>
              </tr>
              <tr>
                <th width="50%">Berat Badan</th>
                <td width="50%">{{ ucfirst($pendaftaran->berat_badan) }} KG</td>
              </tr>
              <tr>
                <th width="50%">Sekolah Asal</th>
                <td width="50%">{{ ucfirst($pendaftaran->sekolah_asal) }}</td>
              </tr>
              <tr>
                <th width="50%">Alamat</th>
                <td width="50%">{{ ucfirst($pendaftaran->alamat) }}</td>
              </tr>
              <tr>
                <th width="50%">Agama</th>
                <td width="50%">{{ ucfirst($pendaftaran->agama) }}</td>
              </tr>
              <tr>
                <th width="50%">Jarak Rumah ke Sekolah</th>
                <td width="50%">{{ ucfirst($pendaftaran->jarak_rumah_sekolah) }} Km</td>
              </tr>
              <tr>
                <th width="50%">Nama Ayah</th>
                <td width="50%">{{ ucfirst($pendaftaran->nama_ayah) }}</td>
              </tr>
              <tr>
                <th width="50%">Nama Ibu</th>
                <td width="50%">{{ ucfirst($pendaftaran->nama_ibu) }}</td>
              </tr>
              <tr>
                <th width="50%">Pekerjaan Ayah</th>
                <td width="50%">{{ ucfirst($pendaftaran->pekerjaan_ayah) }}</td>
              </tr>
              <tr>
                <th width="50%">Pekerjaan Ibu</th>
                <td width="50%">{{ ucfirst($pendaftaran->pekerjaan_ibu) }}</td>
              </tr>
              <tr>
                <th width="50%">Penghasilan Ayah</th>
                <td width="50%">{{ ucfirst($pendaftaran->penghasilan_ayah) }}</td>
              </tr>
              <tr>
                <th width="50%">Penghasilan Ibu</th>
                <td width="50%">{{ ucfirst($pendaftaran->penghasilan_ibu) }}</td>
              </tr>
              <tr>
                <th width="50%">Penyakit Ayah</th>
                <td width="50%">{{ ucfirst($pendaftaran->penyakit_ayah) }}</td>
              </tr>
              <tr>
                <th width="50%">Penyakit Ibu</th>
                <td width="50%">{{ ucfirst($pendaftaran->penyakit_ibu) }}</td>
              </tr>
              <tr>
                <th width="50%">Dokumen</th>
                <td width="50%"><a href="{{url('/assets/pendaftaran/'. $pendaftaran->dokumen)}}" target="_blank">{{ $pendaftaran->dokumen }}</a></td>
              </tr>
          </table>
          <hr>
        </div>
    </div>
  </body>
</html>
