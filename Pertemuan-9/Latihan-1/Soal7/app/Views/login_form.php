<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - Toko Buah</title>

    <!-- Bootstrap 4 -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f1f3f5;
        }

        .login-container {
            max-width: 420px;
            margin: 90px auto;
        }

        .login-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

<div class="container">

    <div class="login-container">

        <div class="card login-card">

            <div class="card-body p-4">

                <h3 class="text-center mb-2">
                    Login Toko Buah
                </h3>

                <p class="text-center text-muted mb-4">
                    Masuk untuk mengelola produk
                </p>

                <!-- Error login -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <!-- Error validasi -->
                <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Form Login -->
                <form
                    action="<?= site_url('login') ?>"
                    method="post">

                    <?= csrf_field() ?>

                    <!-- Username / Email -->
                    <div class="form-group">
                        <label for="login">
                            Username atau Email
                        </label>

                        <input
                            type="text"
                            name="login"
                            id="login"
                            class="form-control"
                            placeholder="Masukkan username atau email"
                            value="<?= esc(old('login'), 'attr') ?>"
                            autocomplete="username"
                            required>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="btn btn-primary btn-block">
                        Login
                    </button>

                </form>

            </div>

            <div class="card-footer text-center text-muted">
                <small>
                    Toko Buah &copy; <?= date('Y') ?>
                </small>
            </div>

        </div>

    </div>

</div>

</body>
</html>
