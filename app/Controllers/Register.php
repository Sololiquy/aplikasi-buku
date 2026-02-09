<?php

namespace App\Controllers;

use App\Models\UserModel;

class Register extends BaseController
{
   public function index()
   {
      return view('auth/register');
   }

   public function store()
   {
      $rules = [
         'name' => [
            'rules'  => 'required|min_length[3]|is_unique[users.name]',
            'errors' => [
               'required'   => 'Name is required',
               'min_length' => 'Name must be at least 3 characters',
               'is_unique'  => 'Name already exists',
            ],
         ],
         'password' => [
            'rules'  => 'required|min_length[6]',
            'errors' => [
               'required'   => 'Password is required',
               'min_length' => 'Password must be at least 6 characters',
            ],
         ],
         'password_confirm' => [
            'rules'  => 'required|matches[password]',
            'errors' => [
               'required' => 'Confirm password is required',
               'matches'  => 'Passwords do not match',
            ],
         ],
      ];

      if (!$this->validate($rules)) {
         return redirect()
            ->back()
            ->withInput()
            ->with('errors', $this->validator->getErrors());
      }

      $userModel = new UserModel();

      $insert = $userModel->insert([
         'name'     => $this->request->getPost('name'),
         'password' => password_hash(
            $this->request->getPost('password'),
            PASSWORD_DEFAULT
         ),
      ]);

      if ($insert === false) {
         return redirect()
            ->back()
            ->withInput()
            ->with('errors', $userModel->errors() ?: ['Insert failed']);
      }

      return redirect()
         ->route('login')
         ->with('success', 'Register successful. Please login.');
   }
}
