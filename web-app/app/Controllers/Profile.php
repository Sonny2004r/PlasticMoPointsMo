<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Profile extends BaseController
{
    public function index()
    {
        $model = new AdminModel();

        $admin = $model->find(session()->get('admin_id'));

        return view('profile/index', [
            'admin' => $admin
        ]);
    }

    public function edit()
    {
        $model = new \App\Models\AdminModel();

        $admin = $model->find(session()->get('admin_id'));

        return view('profile/edit', [
            'admin' => $admin
        ]);
    }

    public function update()
    {
        $model = new \App\Models\AdminModel();

        $id = session()->get('admin_id');

        $data = [
            'first_name'  => $this->request->getPost('first_name'),
            'middle_name' => $this->request->getPost('middle_name'),
            'last_name'   => $this->request->getPost('last_name')
        ];

        // Step 10.8: Handle the Profile Photo upload
        $image = $this->request->getFile('profile_photo');

        if($image && $image->isValid() && !$image->hasMoved())
        {
            $newName = $image->getRandomName();

            // Moves the file to public/uploads/admins/
            $image->move(FCPATH.'uploads/admins/', $newName);

            $data['profile_photo'] = $newName;
            
            // Optional: Update the profile photo in the session too if you use it globally
            session()->set('profile_photo', $newName);
        }

        // Save everything to the database
        $model->update($id, $data);

        // Update Session details
        session()->set([
            'first_name'  => $data['first_name'],
            'middle_name' => $data['middle_name'],
            'last_name'   => $data['last_name']
        ]);

        return redirect()
                ->to('/profile')
                ->with('success','Profile updated successfully.');
    }

    public function password()
{
    $adminModel = new AdminModel();

    $admin = $adminModel->find(session()->get('admin_id'));

    return view('profile/change_password', [
        'admin' => $admin
    ]);
}

public function updatePassword()
{
    $adminModel = new AdminModel();

    $admin = $adminModel->find(session()->get('admin_id'));

    $currentPassword = $this->request->getPost('current_password');
    $newPassword     = $this->request->getPost('new_password');
    $confirmPassword = $this->request->getPost('confirm_password');

    // Check current password
    if (!password_verify($currentPassword, $admin['password'])) {

        return redirect()->back()->with('error', 'Current password is incorrect.');
    }

    // Check password length
    if (strlen($newPassword) < 8) {

        return redirect()->back()->with('error', 'New password must be at least 8 characters.');
    }

    // Confirm passwords match
    if ($newPassword != $confirmPassword) {

        return redirect()->back()->with('error', 'Password confirmation does not match.');
    }

    // Update password
    $adminModel->update($admin['id'], [

        'password' => password_hash($newPassword, PASSWORD_DEFAULT)

    ]);

    return redirect()
            ->to('/profile')
            ->with('success', 'Password changed successfully.');
}

public function settings()
{
    $adminModel = new \App\Models\AdminModel();

    $admin = $adminModel->find(session()->get('admin_id'));

    return view('profile/settings', [
        'admin' => $admin
    ]);
}
}