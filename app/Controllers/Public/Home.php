<?php

namespace App\Controllers\Public;

use App\Controllers\BaseController;
use App\Models\PostModel; 
use App\Models\UnitModel;
use App\Models\AchievementModel;
use App\Models\PartnerModel;
use App\Models\AdmissionModel;
use App\Models\ProgramModel;
use App\Models\TestimonialModel;

class Home extends BaseController
{
    public function index()
    {
        $data = $this->data; 
        $data['title'] = "Beranda | " . ($data['site']['site_name'] ?? "Mabadi'ul Ihsan");

        $postModel = new PostModel();
        $data['latest_posts'] = $postModel->where('status', 'published')->orderBy('published_at', 'DESC')->limit(3)->find();

        $unitModel = new UnitModel();
        $allUnits = $unitModel->findAll();
        $data['formal_units'] = array_values(array_filter($allUnits, fn($u) => $u['type'] == 'formal'));
        $data['nonformal_units'] = array_values(array_filter($allUnits, fn($u) => $u['type'] == 'non-formal'));

        $achievementModel = new AchievementModel();
        $data['home_achievements'] = $achievementModel->orderBy('event_date', 'DESC')->limit(6)->find();

        $partnerModel = new PartnerModel();
        $data['home_partners'] = $partnerModel->findAll();

        $admissionModel = new AdmissionModel();
        $data['home_admissions'] = $admissionModel->orderBy('step_number', 'ASC')->findAll();

        // --- TAMBAHAN DATA BARU ---
        $programModel = new ProgramModel();
        $data['home_programs'] = $programModel->orderBy('id', 'ASC')->limit(3)->find(); // Maksimal 3 kartu di beranda

        $testimonialModel = new TestimonialModel();
        $data['home_testimonials'] = $testimonialModel->orderBy('id', 'DESC')->limit(6)->find();

        return view('public/home/index', $data);
    }
}