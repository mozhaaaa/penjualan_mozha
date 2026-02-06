<!DOCTYPE html>
<html>
<head>
    <title>Sistem informasi Penjualan</title>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
    <script type="text/javascript" src="assets/js/jquery.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #f0f0f0, #e0e0e0);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h2 {
            font-weight: 700;
            color: #C2185B; /* Pink gelap */
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
        }

        .panel {
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
            border-radius: 12px;
            padding: 20px;
            background: #fff;
            margin-bottom: 20px;
        }

        .btn-primary {
            background: #C2185B;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background: #a0174c;
        }

        .alert {
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Styling akun demo */
        .demo-box {
            margin-top:15px;
            background: rgba(194,24,91,0.9);
            padding:15px;
            border-radius:12px;
            color:white;
            font-size:13px;
            text-align:center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            transition: 0.3s;
        }

        .demo-box:hover {
            background: rgba(194,24,91,1);
        }
    </style>
</head>
<body>
    <br><br><br>
    <center>
        <h2>SISTEM INFORMASI PENJUALAN</h2>
    </center>
    <br><br><br>
    <div class="container">
    <div class="col-md-4 col-md-offset-4">
        <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == "gagal") {
                    echo "<div class='alert alert-danger'>Login Gagal! Username atau Password SALAH!</div>";
                } elseif ($_GET['pesan'] == "logout") {
                    echo "<div class='alert alert-info'>Anda telah berhasil logout</div>";
                } elseif ($_GET['pesan'] == "belum_login") {
                    echo "<div class='alert alert-danger'>Anda harus login untuk mengakses halaman admin!</div>";
                }
            }
        ?>
        <form method="post" action="login.php">
            <div class="panel">
                <br>
                <div class="panel-body">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-control" name="username">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password">
                    </div>
                    <input type="submit" class="btn btn-primary btn-block" value="Log In">
                </div>
            </div>

            <div class="demo-box">
                <b>Akun Demo :</b><br>
                Admin : <b>admin</b> | Password : <b>admin</b><br>
                Kasir : <b>kasir</b> | Password : <b>kasir</b>
            </div>

        </form>
    </div>
</div>
</body>
</html>
