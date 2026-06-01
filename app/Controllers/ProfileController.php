<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class ProfileController extends BaseController
{
    /**
     * 4.1 show() - Display Profile Page (Session Protected)
     */
    public function show()
    {
        // Get the logged-in user's ID from active session
        $userId = session()->get('user')['id'] ?? null; 
        
        if (!$userId) {
            return redirect()->to('/index.php/login'); 
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId); // Get fresh data from the database

        // If the user record is not found, destroy the session and redirect to /login
        if (!$user) {
            session()->destroy(); 
            return redirect()->to('/index.php/login'); 
        }

        // Pass the user array package over to the view layer
        return view('profile/show', ['user' => $user]); 
    }

    /**
     * 4.2 edit() - Show Edit Profile Form Layout
     */
    public function edit()
    {
        $userId = session()->get('user')['id'] ?? null;
        
        if (!$userId) {
            return redirect()->to('/index.php/login');
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId); // Fetch current database records

        return view('profile/edit', ['user' => $user]); 
    }

    /**
     * 4.3 update() - Process Secure Form Validation and Submissions
     */
    public function update()
    {
        $userId = session()->get('user')['id'] ?? null;
        
        if (!$userId) {
            return redirect()->to('/index.php/login');
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId); // Identify target entity state

        // Configure strict server-side validation matrices (excludes own ID from uniqueness check)
        $validationRules = [
            'name'       => 'required|min_length[3]|max_length[50]',
            'email'      => "required|valid_email|is_unique[users.email,id,{$userId}]", 
            'student_id' => 'required|alpha_dash|max_length[20]',
            'course'     => 'required|max_length[100]',
            'year_level' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
            'section'    => 'required|max_length[50]',
            'phone'      => 'required|max_length[20]',
            'address'    => 'required'
        ];

        if (!$this->validate($validationRules)) {
            // Redirect back on check failure with historical input and error packets active
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Capture validated form post data elements array
        $updateData = [
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'student_id' => $this->request->getPost('student_id'),
            'course'     => $this->request->getPost('course'),
            'year_level' => $this->request->getPost('year_level'),
            'section'    => $this->request->getPost('section'),
            'phone'      => $this->request->getPost('phone'),
            'address'    => $this->request->getPost('address'),
        ];

        // Process HTTP binary image file upload components securely
        $file = $this->request->getFile('profile_image');
        
        if ($file && $file->isValid() && !$file->hasMoved()) {
            
            // Validate file image types and boundary constraints
            $fileValidation = $this->validate([
                'profile_image' => 'is_image[profile_image]|mime_in[profile_image,image/jpg,image/jpeg,image/png,image/webp]|max_size[profile_image,2048]'
            ]);

            if (!$fileValidation) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }

            // Wipe out historical avatar versions from internal public disk directories if found
            if (!empty($user['profile_image']) && file_exists(FCPATH . 'uploads/profiles/' . $user['profile_image'])) {
                unlink(FCPATH . 'uploads/profiles/' . $user['profile_image']); 
            }

            // Generate customized, secure encrypted string filename keys 
            $ext = $file->getExtension();
            $newFilename = 'avatar_' . $userId . '_' . time() . '.' . $ext; 

            // Relocate file packages down to the physical profile assets folder path
            $file->move(FCPATH . 'uploads/profiles/', $newFilename);
            
            $updateData['profile_image'] = $newFilename;
        }

        // Commit modifications to your persistence model data layers
        $userModel->updateProfile($userId, $updateData);

        // Instantly synchronize operational session tokens so global layouts match updates
        session()->set('user', [
            'id'    => $userId,
            'name'  => $updateData['name'],
            'email' => $updateData['email']
        ]);

        // Return confirmation alert flags and redirect to profile overview landing area
        return redirect()->to('/index.php/profile')->with('success', 'Your student profile information record states have updated successfully.');
    }
}