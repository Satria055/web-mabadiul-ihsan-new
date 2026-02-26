<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Settings extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        $settings = $db->table('settings')->where('id', 1)->get()->getRowArray() ?: [];
        $landing  = $db->table('landing_sections')->where('id', 1)->get()->getRowArray() ?: [];

        $data = [
            'title' => 'Pengaturan Website',
            'settings' => $settings,
            'landing' => $landing
        ];

        return view('admin/settings/index', $data);
    }

    public function update()
    {
        $db = \Config\Database::connect();
        
        $dataSettings = [
            'site_name'      => $this->request->getPost('site_name'),
            'phone'          => $this->request->getPost('phone'),
            'email'          => $this->request->getPost('email'),
            'address'        => $this->request->getPost('address'),
            'description'    => $this->request->getPost('description'),
            'link_whatsapp'  => $this->request->getPost('link_whatsapp'),
            'link_instagram' => $this->request->getPost('link_instagram'),
            'link_youtube'   => $this->request->getPost('link_youtube'),
            'link_facebook'  => $this->request->getPost('link_facebook'),
            'url_elearning'  => $this->request->getPost('url_elearning'),
            'url_siakad'     => $this->request->getPost('url_siakad'),
            'url_registration'=> $this->request->getPost('url_registration'),
            'url_brochure'   => $this->request->getPost('url_brochure'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        // Logika Upload Logo
        $logo = $this->request->getFile('site_logo');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $newName = $logo->getRandomName();
            $logo->move(FCPATH . 'uploads/settings', $newName);
            $dataSettings['site_logo'] = $newName;

            // Hapus logo lama jika ada
            $oldSetting = $db->table('settings')->where('id', 1)->get()->getRowArray();
            if (!empty($oldSetting['site_logo']) && file_exists(FCPATH . 'uploads/settings/' . $oldSetting['site_logo'])) {
                unlink(FCPATH . 'uploads/settings/' . $oldSetting['site_logo']);
            }
        }
        
        if ($db->table('settings')->where('id', 1)->countAllResults() > 0) {
            $db->table('settings')->where('id', 1)->update($dataSettings);
        } else {
            $dataSettings['id'] = 1;
            $db->table('settings')->insert($dataSettings);
        }

        // 2. UPDATE TABEL LANDING SECTIONS (Ditambahkan input stat_*)
        $dataLanding = [
            'hero_title'     => $this->request->getPost('hero_title'),
            'hero_subtitle'  => $this->request->getPost('hero_subtitle'),
            'hero_video_url' => $this->request->getPost('hero_video_url'),
            'cta_title'      => $this->request->getPost('cta_title'),
            'cta_subtitle'   => $this->request->getPost('cta_subtitle'),
            'stat_students'  => $this->request->getPost('stat_students'),
            'stat_teachers'  => $this->request->getPost('stat_teachers'),
            'stat_awards'    => $this->request->getPost('stat_awards'),
            'stat_years'     => $this->request->getPost('stat_years'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        if ($db->table('landing_sections')->where('id', 1)->countAllResults() > 0) {
            $db->table('landing_sections')->where('id', 1)->update($dataLanding);
        } else {
            $dataLanding['id'] = 1;
            $db->table('landing_sections')->insert($dataLanding);
        }

        return redirect()->to('admin/settings')->with('success', 'Pengaturan berhasil diperbarui!');
    }
}