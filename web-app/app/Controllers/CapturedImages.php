<?php

namespace App\Controllers;

use App\Models\CapturedImageModel;

class CapturedImages extends BaseController
{
    public function index()
    {
        $imageModel = new CapturedImageModel();

        $data['images'] = $imageModel->findAll();

        return view('captured_images/index', $data);
    }

    public function create()
    {
        return view('captured_images/create');
    }

    public function store()
    {
        $imageModel = new CapturedImageModel();

        $imageModel->insert([
            'transaction_uuid' => $this->request->getPost('transaction_uuid'),
            'image_path' => $this->request->getPost('image_path'),
            'review_status' => 'pending',
            'captured_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/captured-images');
    }
}