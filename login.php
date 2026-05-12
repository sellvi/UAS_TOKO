
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>
<body>

<div class="container mt-5 col-md-4">

    <form action="proses_login.php"
    method="POST"
    class="card p-4">

        <h3 class="text-center">
            Login Admin
        </h3>

        <input type="text"
        name="username"
        class="form-control mb-2"
        placeholder="Username">

        <input type="password"
        name="password"
        class="form-control mb-2"
        placeholder="Password">

        <button class="btn btn-primary">
            Login
        </button>

    </form>

</div>

</body>
</html>