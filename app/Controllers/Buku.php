<?php

namespace App\Controllers;

use App\Models\BukuModel;

class Buku extends BaseController
{
    protected $BukuModel;
    
    public function __construct() //wajib dibuat untuk menjalankan controller
    {
        $this->BukuModel = new BukuModel();
    }

    public function index()
    {
        $current=$this->request->getVar('page_buku')? $this->request->getVar('page_buku'):1;
        $cari = $this->request->getVar('cari');
        if($cari){
                $buku = $this->BukuModel->findBuku($cari); //mencari yang ada di BukuModel
        }else{ 
                $buku=$this->BukuModel;

        }
        $data =[ //setelah mencari, akan menampilkan data
            'title' => 'Daftar Buku',
            'buku' => $this->BukuModel->paginate(2, 'buku'),
            'pager' => $this->BukuModel->pager, //sebagai halaman penyaring
            'current' => $current
        ];

        return view('buku/index', $data);
    }

    public function detail($idbuku)
    {
        $data = [
            'title' => 'Detail Buku',
            'buku' => $this->BukuModel->getBuku($idbuku)
        ];

        return view('buku/detail', $data);
    }

    public function tambah(){
        $data = [
            'title' => 'Form Tambah Data Buku',
            'validation' => \Config\Services::validation()
        ];

        return view('buku/tambah', $data);
    }
    public function simpan()
    {
        if (
            !$this->validate([
                'judul' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Field judul harus diisi'
                    ]
                ],
                'sampul' => [
                    'rules' => 'uploaded[sampul]|max_size[sampul,1000]|is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/png]',
                    'errors' => [
                        'uploaded' => 'Gambar wajib dipilih',
                        'max_size' => 'Ukuran gambar terlalu besar',
                        'is_image' => 'File harus berupa gambar',
                        'mime_in'  => 'Tipe file tidak sesuai'
                    ]
                ]
            ])
        ) 
        {
            return redirect()->to('/buku/tambah')->withInput();
        }

        $fileSampul = $this->request->getFile('sampul');
        $fileSampul->move('img');
        $namaSampul = $fileSampul->getName();

        $this->BukuModel->save([
            'judul'       => $this->request->getVar('judul'),
            'pengarang'   => $this->request->getVar('pengarang'),
            'penerbit'    => $this->request->getVar('penerbit'),
            'tahun_terbit'=> $this->request->getVar('tahun'),
            'sampul'      => $namaSampul,
        ]);

    session()->setFlashdata('pesan', 'Data Berhasil ditambahkan');
    return redirect()->to('/buku');
    }

    public function hapus($idbuku)
    {
    $this->BukuModel->delete($idbuku);

    session()->setFlashdata('pesan', 'Data Berhasil Dihapus.');
    return redirect()->to('/buku');
    }

    public function ubah($idbuku)
    {
        $data = [
            'title' => 'Form Ubah Data Buku',
            'validation' => \Config\Services::validation(),
            'buku' => $this->BukuModel->getBuku($idbuku)
        ];

        return view('buku/ubah', $data);
    }

    public function update($idbuku){
    // Validasi
    if (
        !$this->validate([
            'judul' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Field judul harus diisi'
                ]
            ],
            'sampul' => [
                'rules' => 'max_size[sampul,1000]|is_image[sampul]|mime_in[sampul,image/jpg,image/jpeg,image/png]',
                'errors' => [
                    'max_size' => 'Ukuran gambar terlalu besar',
                    'is_image' => 'File harus berupa gambar',
                    'mime_in'  => 'Tipe file tidak sesuai'
                ]
            ]
        ])
    ) 
    {
        return redirect()->to('/buku/ubah/' . $idbuku)->withInput();
    }

    // Ambil file sampul
    $fileSampul = $this->request->getFile('sampul');

    if ($fileSampul->getError() == 4) {
        // Tidak upload baru → gunakan sampul lama
        $namaSampul = $this->request->getVar('sampulLama');
    } else {
        // Upload file baru
        $namaSampul = $fileSampul->getName();
        $fileSampul->move('img', $namaSampul);

        // Hapus file lama (jika bukan default)
        $sampulLama = $this->request->getVar('sampulLama');
        if ($sampulLama != '' && file_exists('img/' . $sampulLama)) {
            unlink('img/' . $sampulLama);
        }
    }

    // Simpan ke DB
    $this->BukuModel->save([
        'id_buku'      => $idbuku,
        'judul'        => $this->request->getVar('judul'),
        'pengarang'    => $this->request->getVar('pengarang'),
        'penerbit'     => $this->request->getVar('penerbit'),
        'tahun_terbit' => $this->request->getVar('tahun_terbit'),
        'sampul'       => $namaSampul,
    ]);

    session()->setFlashdata('pesan', 'Data Berhasil Diubah.');
    return redirect()->to('/buku'); // ✅ setelah ubah langsung balik ke index
}

}
?>