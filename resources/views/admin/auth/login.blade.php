<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Sistem Manajemen Desa Punggur Kecil</title>
  <link href="/admin-assets/favicon.ico" rel="icon" type="image/x-icon" />
  <link rel="stylesheet" href="/admin-assets/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="/admin-assets/form.css">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default">
          <div class="panel-heading text-center">
            <h2 class="panel-title">SISTEM MANAJEMEN DESA PUNGGUR KECIL</h2>
          </div>
          <div class="panel-body">
            <p class="text-center">Silakan Login</p>
            @if ($errors->any())
              <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
              </div>
            @endif
            <form action="{{ route('admin.login.submit') }}" method="POST">
              @csrf
              <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" class="form-control" id="username" placeholder="Username" value="{{ old('username') }}">
              </div>
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="Password">
              </div>
              <button type="submit" name="login" class="btn btn-primary btn-block">Login</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>
