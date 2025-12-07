@if (isset($_SESSION["USER"]))
    return redirect('/home');
@endif

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>laravel_leonard3368</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <div class="container mt-4">
        <form method="POST" action="/login">
        @csrf
            <div data-mdb-input-init class="form-outline mb-4">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" />
            </div>

            <div data-mdb-input-init class="form-outline mb-4">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" />
            </div>
            <input type="submit" class="btn btn-primary" value="Login"/>
        </form>
    </div>
  </body>
</html>
