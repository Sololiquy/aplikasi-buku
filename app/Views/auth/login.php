<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   <title>Login</title>
   <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet" />
</head>

<body class="bg-light">
   <div class="container min-vh-100 d-flex align-items-center justify-content-center">
      <div class="card shadow-sm" style="width: 100%; max-width: 420px">
         <div class="card-body p-4">
            <h4 class="text-center mb-4">Login</h4>

            <?php if (session()->getFlashdata('error')) : ?>
               <div class="alert alert-danger">
                  <?= session()->getFlashdata('error') ?>
               </div>
            <?php endif ?>

            <form method="post" action="#">
               <?= csrf_field() ?>
               <div class="mb-3">
                  <label class="form-label">Name</label>
                  <input
                     type="name"
                     name="name"
                     class="form-control"
                     placeholder="Enter name"
                     required />
               </div>

               <div class="mb-3">
                  <label class="form-label">Password</label>
                  <input
                     type="password"
                     name="password"
                     class="form-control"
                     placeholder="Enter password"
                     required />
               </div>

               <div class="d-grid">
                  <button type="submit" class="btn btn-primary">
                     Login
                  </button>
               </div>

            </form>
            <div class="text-center mt-3">
               <a href="<?= base_url('register') ?>">Register</a>
            </div>
         </div>
      </div>
   </div>

   <!-- Bootstrap JS -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>