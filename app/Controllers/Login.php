<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
   public function index()
   {
      return view('auth/login');
   }

   public function auth()
   {
      $name     = $this->request->getPost('name');
      $password = $this->request->getPost('password');

      $userModel = new UserModel();
      $user = $userModel->where('name', $name)->first();

      if (!$user) {
         return redirect()->to('/login')
            ->withInput()
            ->with('error', 'User not found');
      }

      if (!password_verify($password, $user['password'])) {
         return redirect()->to('/login')
            ->withInput()
            ->with('error', 'Wrong password');
      }

      session()->set([
         'user_id'   => $user['id'],
         'name'      => $user['name'],
         'logged_in' => true,
      ]);

      return redirect()->to('/');
   }

   public function logout()
   {
      session()->destroy();
      return redirect()->to('/login');
   }
}
