<?php

namespace App\Controllers;

use App\Models\FineModel;

class Fines extends BaseController
{
    public function index()
    {
        $fineModel = new FineModel();
        $keyword = $this->request->getGet('search');

        if ($keyword) {
            $fineModel
                ->groupStart()
                    ->like('fine_name', $keyword)
                    ->orLike('event_date', $keyword)
                ->groupEnd();
        }

        $data['fines'] = $fineModel->findAll();
        $data['search'] = $keyword;

        return view('fines/index', [
            'fines' => $data['fines'],
            'search' => $keyword,
            'title' => 'Fine Management',
            'css' => 'fines.css'
        ]);
    }

    public function create()
    {
        return view('fines/create_modal');
    }

    public function store()
    {
        $fineModel = new FineModel();
        $fineModel->insert([
            'fine_name'       => $this->request->getPost('fine_name'),
            'event_date'      => $this->request->getPost('event_date'),
            'event_type'      => $this->request->getPost('event_type'),
            'required_points' => $this->request->getPost('required_points'),
            'status'          => 'active'
        ]);

        return redirect()->to(base_url('fines'))->with('success', 'New fine event established successfully');
    }

    public function update()
    {
        $fineModel = new FineModel();
        $id = $this->request->getPost('fine_id');

        $fineModel->update($id, [
            'fine_name'       => $this->request->getPost('fine_name'),
            'event_date'      => $this->request->getPost('event_date'),
            'event_type'      => $this->request->getPost('event_type'),
            'required_points' => $this->request->getPost('required_points'),
            'status'          => $this->request->getPost('status')
        ]);

        return redirect()->to(base_url('fines'))->with('success', 'Fine event updated successfully');
    }
}