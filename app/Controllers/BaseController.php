<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

// Panggil Model (Pastikan file ini ada di app/Models/UnitModel.php)
use App\Models\UnitModel;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = [];
    protected $data = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        $this->helpers = array_merge($this->helpers, ['form', 'url', 'text']); 

        $db = \Config\Database::connect();
        
        // --- 1. SAFE LOAD SETTINGS ---
        try {
            $querySettings = $db->table('settings')->where('id', 1)->get();
            $settings = $querySettings ? $querySettings->getRowArray() : [];
        } catch (\Throwable $e) {
            $settings = []; // Jika database error, set kosong biar web tetap jalan
        }

        try {
            $queryLanding = $db->table('landing_sections')->where('id', 1)->get();
            $landing = $queryLanding ? $queryLanding->getRowArray() : [];
        } catch (\Throwable $e) {
            $landing = [];
        }

        // --- 2. SAFE LOAD UNIT MODEL (ANTI BLANK SCREEN) ---
        $navbar_formal = [];
        $navbar_nonformal = [];

        try {
            // Coba panggil model
            $unitModel = new UnitModel();
            $allUnits = $unitModel->findAll();

            if (!empty($allUnits)) {
                // Filter Formal
                $navbar_formal = array_filter($allUnits, function($u) {
                    $u = (array) $u; // Paksa jadi array
                    return isset($u['type']) && strtolower(trim($u['type'])) == 'formal';
                });

                // Filter Non-Formal
                $navbar_nonformal = array_filter($allUnits, function($u) {
                    $u = (array) $u; // Paksa jadi array
                    if (!isset($u['type'])) return false;
                    $type = strtolower(trim($u['type']));
                    return $type == 'non-formal' || $type == 'non formal';
                });
            }

        } catch (\Throwable $e) {
            // JIKA ERROR (Misal Model Tidak Ditemukan), Web TIDAK AKAN BLANK.
            // Kita hanya akan mencatat errornya di log, tapi halaman tetap tampil.
            log_message('error', 'GAGAL LOAD UNIT DI NAVBAR: ' . $e->getMessage());
        }

        // --- 3. SIMPAN KE DATA GLOBAL ---
        $this->data['site']    = $settings ?? [];
        $this->data['landing'] = $landing ?? [];
        $this->data['navbar_formal'] = array_values($navbar_formal);
        $this->data['navbar_nonformal'] = array_values($navbar_nonformal);
    }
}