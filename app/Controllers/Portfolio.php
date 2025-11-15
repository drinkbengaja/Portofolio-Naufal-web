<?php

namespace App\Controllers;

// Panggil SEMUA "Karyawan" (Model) kita
use App\Models\ProjectModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;

class Portfolio extends BaseController
{
    protected $techIcons;

    public function __construct()
    {
        // Siapin "kamus" ikon
        $this->techIcons = [
            'html' => '<i class="bi bi-filetype-html" title="HTML5"></i>',
            'css' => '<i class="bi bi-filetype-css" title="CSS3"></i>',
            'js' => '<i class="bi bi-filetype-js" title="JavaScript"></i>',
            'bootstrap' => '<i class="bi bi-bootstrap" title="Bootstrap 5"></i>',
            'react' => '<i class="bi bi-filetype-jsx" title="React"></i>',
            'node' => '<i class="bi bi-node-plus" title="Node.js"></i>',
            'php' => '<i class="bi bi-filetype-php" title="PHP"></i>',
            'mysql' => '<i class="bi bi-database" title="MySQL"></i>',
            'git' => '<i class="bi bi-git" title="Git"></i>',
        ];
    }

    // ===========================================
    // Halaman 1: Home (Ringkasan Single-Page)
    // ===========================================
    public function index()
    {
        $projectModel = new ProjectModel();
        $pendidikanModel = new PendidikanModel();
        $pengalamanModel = new PengalamanModel();
        $keahlianModel = new KeahlianModel();
        
        $data['activeMenu'] = 'home';
        $data['techIcons'] = $this->techIcons;
        
        // ===========================================
        // INI YANG BERUBAH (KITA AMBIL RINGKASAN)
        // ===========================================
        $data['semua_proyek'] = $projectModel->orderBy('id', 'DESC')->findAll(3); // Ambil 3 proyek terbaru
        $data['pendidikan_terbaru'] = $pendidikanModel->orderBy('id', 'DESC')->findAll(3); // Ambil 1 pendidikan terbaru
        $data['pengalaman_terbaru'] = $pengalamanModel->orderBy('id', 'DESC')->findAll(1); // Ambil 1 pengalaman terbaru
        // ===========================================
        
        // Ambil dan olah data keahlian (Keahlian kita tampilkan semua)
        $semua_keahlian = $keahlianModel->findAll();
        $data['teknis'] = [];
        $data['soft_skill'] = [];
        foreach ($semua_keahlian as $skill) {
            if ($skill['tipe'] == 'Teknis') {
                $data['teknis'][] = $skill;
            } else {
                $data['soft_skill'][] = $skill;
            }
        }
        
        return view('home', $data);
    }

    // ===========================================
    // Halaman 2: Pendidikan (Full)
    // ===========================================
    public function pendidikan()
    {
        $pendidikanModel = new PendidikanModel();
        $data['activeMenu'] = 'pendidikan';
        $data['semua_pendidikan'] = $pendidikanModel->orderBy('id', 'DESC')->findAll(); // Ambil semua
        return view('pendidikan', $data);
    }

    // ===========================================
    // Halaman 3: Pengalaman (Full)
    // ===========================================
    public function pengalaman()
    {
        $pengalamanModel = new PengalamanModel();
        $data['activeMenu'] = 'pengalaman';
        $data['semua_pengalaman'] = $pengalamanModel->orderBy('id', 'DESC')->findAll(); // Ambil semua
        return view('pengalaman', $data);
    }

    // ===========================================
    // Halaman 4: Keahlian (Full)
    // ===========================================
    public function keahlian()
    {
        $keahlianModel = new KeahlianModel();
        $data['activeMenu'] = 'keahlian';
        $semua_keahlian = $keahlianModel->findAll();
        $data['teknis'] = [];
        $data['soft_skill'] = [];
        foreach ($semua_keahlian as $skill) {
            if ($skill['tipe'] == 'Teknis') {
                $data['teknis'][] = $skill;
            } else {
                $data['soft_skill'][] = $skill;
            }
        }
        return view('keahlian', $data);
    }

    // ===========================================
    // Halaman 5: Portofolio (Full)
    // ===========================================
    public function portofolio()
    {
        $projectModel = new ProjectModel();
        $data['activeMenu'] = 'portofolio';
        $data['techIcons'] = $this->techIcons;
        $data['semua_proyek'] = $projectModel->orderBy('id', 'DESC')->findAll(); // Ambil semua
        return view('portofolio', $data);
    }

    // ===========================================
    // Halaman 6: Detail Proyek (Ini tetap sama)
    // ===========================================
    public function projectDetail($id)
    {
        $projectModel = new ProjectModel();
        $data['activeMenu'] = 'portofolio';
        $data['techIcons'] = $this->techIcons;
        $data['proyek'] = $projectModel->find($id);

        if (empty($data['proyek'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Proyek tidak ditemukan: ' . $id);
        }
        
        return view('project_detail', $data);
    }
    // ===========================================
// Halaman 7: Profile Detail (Halaman Terpisah)
// ===========================================
public function profile()
{
    // 'profile' ini buat nandain di menu (kalo perlu)
    // tapi kita nggak pake 'active' di halaman ini
    $data['activeMenu'] = 'profile'; 

    // Ini akan manggil file: app/Views/profile.php
    return view('profile', $data);
}
}

