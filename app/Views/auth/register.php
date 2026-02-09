<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <title>Register</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

   <div class="container min-vh-100 d-flex justify-content-center align-items-center">
      <div class="card shadow" style="width: 420px">
         <div class="card-body">

            <h4 class="text-center mb-3">Register</h4>

            <?php if (session()->getFlashdata('errors')) : ?>
               <div class="alert alert-danger">
                  <ul class="mb-0">
                     <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                     <?php endforeach ?>
                  </ul>
               </div>
            <?php endif ?>

            <?php if (session()->getFlashdata('success')) : ?>
               <div class="alert alert-success">
                  <?= session()->getFlashdata('success') ?>
               </div>
            <?php endif ?>

            <form method="post" action="<?= base_url('register') ?>">
               <?= csrf_field() ?>

               <div class="mb-3">
                  <label>Name</label>
                  <input type="text" name="name" class="form-control"
                     value="<?= old('name') ?>" required>
               </div>

               <div class="mb-3">
                  <label>Password</label>
                  <input type="password" name="password" class="form-control" required>
               </div>

               <div class="mb-3">
                  <label>Confirm Password</label>
                  <input type="password" name="password_confirm" class="form-control" required>
               </div>

               <button class="btn btn-success w-100">Register</button>
            </form>

            <div class="text-center mt-3">
               <a href="<?= base_url('login') ?>">Login</a>
            </div>

         </div>
      </div>
   </div>

</body>

</html>