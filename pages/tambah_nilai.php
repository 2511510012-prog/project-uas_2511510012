<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0 text-dark">Tambah Nilai</h1>
      </div>
    </div>
  </div>
</div>

<?php
// ------------------------------------------------------------------
// Langkah 1: admin pilih "ID Jadwal" (yaitu satu baris detailjadwal,
// karena satu jadwal bisa berisi beberapa mapel/kelas berbeda).
// Dropdown ini otomatis submit (onchange) supaya halaman reload dan
// menampilkan info Guru/Mapel/Kelas serta daftar siswa di kelas itu.
// ------------------------------------------------------------------
$selected_detail = isset($_GET['kd_detail']) ? (int) $_GET['kd_detail'] : 0;
$infoJadwal = null;

if ($selected_detail > 0) {
    $qInfo = mysqli_query($koneksi, "
        SELECT d.kd_detail, d.Kelas, d.Hari, d.Jam, g.nm_guru, m.nm_mapel
        FROM detailjadwal d
        JOIN jadwal j ON d.kd_jadwal = j.kd_jadwal
        JOIN guru g ON j.kd_guru = g.kd_guru
        JOIN mapel m ON d.kd_mapel = m.kd_mapel
        WHERE d.kd_detail = '$selected_detail'
    ");
    $infoJadwal = mysqli_fetch_assoc($qInfo);
}

// ------------------------------------------------------------------
// Proses simpan
// ------------------------------------------------------------------
if (isset($_POST['tambah'])) {
    $kd_detail    = (int) $_POST['kd_detail'];
    $semester     = mysqli_real_escape_string($koneksi, $_POST['semester']);
    $tahun_ajaran = mysqli_real_escape_string($koneksi, $_POST['tahun_ajaran']);

    $nis         = $_POST['nis'];
    $tugas       = $_POST['tugas'];
    $uts         = $_POST['uts'];
    $uas         = $_POST['uas'];
    $nilai_akhir = $_POST['nilai_akhir'];
    $grade       = $_POST['grade'];

    // Insert ke tabel nilai (header)
    $insertNilai = mysqli_query($koneksi, "INSERT INTO nilai_2511510012 (Thn_ajaran, Semester, Id_jadwal)
        VALUES ('$tahun_ajaran', '$semester', '$kd_detail')");

    if (!$insertNilai) {
        echo "Gagal insert ke tabel nilai: " . mysqli_error($koneksi);
        die;
    }
    $id_nilai = mysqli_insert_id($koneksi);

    // Insert ke detail_nilai (bisa banyak siswa sekaligus, pakai array)
    $allSuccess = true;
    for ($i = 0; $i < count($nis); $i++) {
        if (empty($nis[$i])) continue; // lewati baris kosong

        $n  = mysqli_real_escape_string($koneksi, $nis[$i]);
        $t  = (int) $tugas[$i];
        $u1 = (int) $uts[$i];
        $u2 = (int) $uas[$i];
        $na = (int) $nilai_akhir[$i];
        $g  = mysqli_real_escape_string($koneksi, $grade[$i]);

        $insert = mysqli_query($koneksi, "INSERT INTO detail_nilai_2511510012
            (Id_nilai, Nis, Tugas, Uts, Uas, Nilai_akhir, Grade)
            VALUES ('$id_nilai', '$n', '$t', '$u1', '$u2', '$na', '$g')");
        if (!$insert) {
            $allSuccess = false;
            echo "Gagal insert nilai siswa ke-{$i}: " . mysqli_error($koneksi);
        }
    }

    if ($allSuccess) {
        echo '<div class="alert alert-info alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
        <h5><i class="icon fas fa-info"></i> Info </h5>
        <h4>Berhasil Disimpan</h4></div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=nilai">';
    } else {
        echo '<div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">X</button>
        <h5><i class="icon fas fa-info"></i> Info </h5>
        <h4>Gagal menyimpan sebagian atau seluruh data nilai.</h4></div>';
    }
}
?>

<div class="content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-body">

        <!-- Langkah 1: pilih jadwal -->
        <form method="GET" action="index.php" class="mb-3">
          <input type="hidden" name="page" value="tambah_nilai">
          <div class="form-group">
            <label>ID Jadwal</label>
            <select name="kd_detail" class="form-control" style="max-width:500px" onchange="this.form.submit()" required>
              <option value="" disabled <?= $selected_detail ? '' : 'selected' ?>>--Pilih Jadwal (Mapel - Kelas)--</option>
              <?php
              $qJadwal = mysqli_query($koneksi, "
                  SELECT d.kd_detail, d.Kelas, d.Hari, d.Jam, g.nm_guru, m.nm_mapel
                  FROM detailjadwal d
                  JOIN jadwal j ON d.kd_jadwal = j.kd_jadwal
                  JOIN guru g ON j.kd_guru = g.kd_guru
                  JOIN mapel m ON d.kd_mapel = m.kd_mapel
                  ORDER BY d.kd_detail
              ");
              while ($j = mysqli_fetch_assoc($qJadwal)) {
                $sel = ($selected_detail == $j['kd_detail']) ? 'selected' : '';
                echo "<option value='{$j['kd_detail']}' $sel>{$j['nm_mapel']} - {$j['Kelas']} ({$j['Hari']}, {$j['Jam']}) - {$j['nm_guru']}</option>";
              }
              ?>
            </select>
          </div>
        </form>

        <?php if ($infoJadwal) { ?>
        <form method="POST" action="index.php?page=tambah_nilai&kd_detail=<?= $selected_detail ?>">
          <input type="hidden" name="kd_detail" value="<?= $selected_detail ?>">

          <div class="form-group">
            <label>Nama Guru</label>
            <input type="text" class="form-control" value="<?= $infoJadwal['nm_guru'] ?>" readonly>
          </div>
          <div class="form-group">
            <label>Nama Mapel</label>
            <input type="text" class="form-control" value="<?= $infoJadwal['nm_mapel'] ?>" readonly>
          </div>
          <div class="form-group">
            <label>Nama Kelas</label>
            <input type="text" class="form-control" value="<?= $infoJadwal['Kelas'] ?>" readonly>
          </div>
          <div class="form-group">
            <label>Semester</label>
            <select name="semester" class="form-control" required>
              <option selected disabled>--Pilih Semester--</option>
              <option>Ganjil</option>
              <option>Genap</option>
            </select>
          </div>
          <div class="form-group">
            <label>Tahun Ajaran</label>
            <select name="tahun_ajaran" class="form-control" required>
              <option selected disabled>--Pilih Tahun Ajaran--</option>
              <option>2024-2025</option>
              <option>2025-2026</option>
            </select>
          </div>

          <hr>
          <h5>Detail Nilai</h5>
          <div id="detail-nilai">
            <div class="row mb-2 align-items-center detail-row">
              <div class="col-md-3">
                <select name="nis[]" class="form-control">
                  <option value="" selected disabled>--Pilih Siswa--</option>
                  <?php
                  // Hanya siswa yang sekelas dengan jadwal yang dipilih
                  $kelas = mysqli_real_escape_string($koneksi, $infoJadwal['Kelas']);
                  $qSiswa = mysqli_query($koneksi, "SELECT * FROM siswa WHERE kelas = '$kelas'");
                  while ($s = mysqli_fetch_assoc($qSiswa)) {
                    echo "<option value='{$s['kd_siswa']}'>{$s['nm_siswa']}</option>";
                  }
                  ?>
                </select>
              </div>
              <div class="col-md-2">
                <input type="number" min="0" max="100" name="tugas[]" class="form-control nilai-input" placeholder="Tugas">
              </div>
              <div class="col-md-2">
                <input type="number" min="0" max="100" name="uts[]" class="form-control nilai-input" placeholder="UTS">
              </div>
              <div class="col-md-2">
                <input type="number" min="0" max="100" name="uas[]" class="form-control nilai-input" placeholder="UAS">
              </div>
              <div class="col-md-1">
                <input type="number" min="0" max="100" name="nilai_akhir[]" class="form-control nilai-akhir" placeholder="Nilai Akhir">
              </div>
              <div class="col-md-1">
                <input type="text" maxlength="2" name="grade[]" class="form-control grade-input" placeholder="Grade">
              </div>
              <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm" onclick="hapusBaris(this)">X</button>
              </div>
            </div>
          </div>
          <button type="button" class="btn btn-info" onclick="tambahBaris()">+ Tambah Siswa</button>
          <br><br>

          <input type="submit" class="btn btn-primary" name="tambah" value="simpan">
        </form>

        <script>
        function tambahBaris() {
          let container = document.getElementById('detail-nilai');
          let row = container.firstElementChild.cloneNode(true);
          row.querySelectorAll('select').forEach(sel => sel.selectedIndex = 0);
          row.querySelectorAll('input').forEach(input => input.value = '');
          container.appendChild(row);
        }
        function hapusBaris(btn) {
          let container = document.getElementById('detail-nilai');
          if (container.children.length > 1) {
            btn.closest('.detail-row').remove();
          }
        }
        // Auto-hitung Nilai Akhir sederhana: rata-rata Tugas, UTS, UAS.
        // Admin tetap bisa mengubah manual kalau perlu.
        document.addEventListener('input', function (e) {
          if (e.target.classList.contains('nilai-input')) {
            let row = e.target.closest('.detail-row');
            let tugas = parseFloat(row.querySelector('[name="tugas[]"]').value) || 0;
            let uts   = parseFloat(row.querySelector('[name="uts[]"]').value) || 0;
            let uas   = parseFloat(row.querySelector('[name="uas[]"]').value) || 0;
            let akhir = Math.round((tugas + uts + uas) / 3);
            let akhirInput = row.querySelector('.nilai-akhir');
            akhirInput.value = akhir;

            let gradeInput = row.querySelector('.grade-input');
            if (akhir >= 85) gradeInput.value = 'A';
            else if (akhir >= 70) gradeInput.value = 'B';
            else if (akhir >= 55) gradeInput.value = 'C';
            else gradeInput.value = 'D';
          }
        });
        </script>
        <?php } ?>

      </div>
    </div>
  </div>
</div>
