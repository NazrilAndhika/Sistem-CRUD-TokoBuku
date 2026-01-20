<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>
<div class="container">
  <div class="col">
    <h3 class="mt-2">Form Ubah Buku</h3>
    <form action="/buku/update/<?= $buku['id_buku']; ?>" method="post" class="mt-4" enctype="multipart/form-data">
        <?= csrf_field(); ?>
        <input type="hidden" name="sampulLama" value="<?= $buku['sampul']; ?>">

      <!-- JUDUL -->
      <div class="form-group row ">
        <label for="inputJudul" class="col-sm-2 col-form-label">Judul</label>
        <div class="col-sm-4">
          <input 
            type="text" 
            class="form-control <?= ($validation->hasError('judul')) ? 'is-invalid' : ''; ?>"
            name="judul" 
            id="inputJudul" 
            value="<?= (old('judul')) ? old('judul') : $buku['judul']; ?>"  
            autofocus required>
          <div class="invalid-feedback">
            <?= $validation->getError('judul'); ?>
          </div>
        </div>
      </div>

      <!-- PENGARANG -->
      <div class="form-group row ">
        <label for="inputPengarang" class="col-sm-2 col-form-label">Pengarang</label>
        <div class="col-sm-4">
          <input 
            type="text" 
            class="form-control" 
            name="pengarang" 
            id="inputPengarang" 
            value="<?= (old('pengarang')) ? old('pengarang') : $buku['pengarang']; ?>" required>
        </div>
      </div>

      <!-- PENERBIT -->
      <div class="form-group row">
        <label for="inputPenerbit" class="col-sm-2 col-form-label">Penerbit</label>
        <div class="col-sm-4">
          <input 
            type="text" 
            class="form-control" 
            name="penerbit" 
            id="inputPenerbit" 
            value="<?= (old('penerbit')) ? old('penerbit') : $buku['penerbit']; ?>" required>
        </div>
      </div>

      <!-- TAHUN TERBIT -->
      <div class="form-group row">
        <label for="inputTahun" class="col-sm-2 col-form-label">Tahun Terbit</label>
        <div class="col-sm-4">
          <input 
            type="year" 
            class="form-control" 
            name="tahun_terbit" 
            id="inputTahun"
            value="<?= (old('tahun_terbit')) ? old('tahun_terbit') : $buku['tahun_terbit']; ?>" required>
        </div>
      </div>

      <!-- SAMPUL -->
      <div class="form-group row ">
        <label for="inputSampul" class="col-sm-2 col-form-label">Sampul</label>
        <div class="col-sm-4">
          <div class="mb-2">
            <img src="/img/<?= $buku['sampul']; ?>" alt="Sampul Buku" class="img-thumbnail" width="100">
          </div>
          <input 
            type="file" 
            name="sampul" 
            class="custom-file-input <?= ($validation->hasError('sampul')) ? 'is-invalid' : ''; ?>"
            id="inputSampul">
          <div class="invalid-feedback">
            <?= $validation->getError('sampul'); ?>
          </div>
          <label class="custom-file-label" for="inputSampul">Pilih file baru</label>
        </div>
      </div>

      <!-- TOMBOL -->
      <div class="form-group row ">
        <div class="col-sm-4">
          <button type="submit" class="btn btn-primary">Ubah</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection(); ?>