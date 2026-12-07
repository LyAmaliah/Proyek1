<?php
class GiziController extends Controller
{
    public function index(): void
    {
        $q        = $this->input('q');
        $kategori = $this->input('kategori');
        $daftar   = [];
        $errorMsg = null;

        if ($q !== '' || $kategori !== '') {
            $daftar = Gizi::cariDenganApi($q, $kategori, $errorMsg);
        }

        $this->view('gizi/index', [
            'pageTitle'     => 'Cek Gizi & Kalori',
            'activeNav'     => 'gizi',
            'daftar'        => $daftar,
            'kategori'      => Gizi::daftarKategori(),
            'q'             => $q,
            'kategoriAktif' => $kategori,
            'errorMsg'      => $errorMsg,
        ]);
    }
}