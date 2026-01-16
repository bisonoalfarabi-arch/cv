<!DOCTYPE html>
<html>
<head>
    <title>Pertemual 1</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgba(33, 37, 41);">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Latihan HTML</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active " aria-current="page" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Pricing</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" tabindex="-1" aria-disabled="true">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="container mt-5"style="background-color: rgba(248, 249, 250); padding: 60px; border-radius: 10px;">
        <h1>Selamat Datang di Latihan HTML Bootstrap</h1>
        <p>ini adalah contoh sederhana dari tampilan web menggunakan HTML dan Bootstrap, menampilkan navbar, gambar, tabel dan form input.</p>
        <a href="page2.html" class="btn btn-primary">Pelajari Lebih Lanjut</a>
    </div>

    <div class="container mt-5">
        <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="card h-100">
            <img src="placeholder-46.png" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Card Title 1</h5>
                <p class="card-text">Contoh konten yang dapat digunakan di dalam card. Gunakan gambar dan deskripsi singkat.</p>
                <a href="page2.html" class="btn btn-primary">Selengkapnya</a>
            </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
            <img src="placeholder-46.png" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Card Title 2</h5>
                <p class="card-text">Contoh konten yang dapat digunakan di dalam card. Gunakan gambar dan deskripsi singkat.</p>
                <a href="page2.html" class="btn btn-primary">Selengkapnya</a>
            </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100">
            <img src="placeholder-46.png" class="card-img-top" alt="...">
            <div class="card-body">
                <h5 class="card-title">Card Title 3</h5>
                <p class="card-text">Contoh konten yang dapat digunakan di dalam card. Gunakan gambar dan deskripsi singkat.</p>
                <a href="page2.html" class="btn btn-primary">Selengkapnya</a>
            </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        <h4>Tabel Data</h4>
        <table class="table table table-striped table-borderless">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">Nama</th>
            <th scope="col">Email</th>
            <th scope="col">Telepon</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th scope="row">1</th>
                <td>John Doe</td>
                <td>johndoe@example.com</td>
                <td>+62 8123456789</td>
            </tr>
            <tr>
                <th scope="row">2</th>
                <td>Jane Smith</td>
                <td>janesmith@example.com</td>
                <td>+62 8123456790</td>
            </tr>
            <tr>
                <th scope="row">3</th>
                <td>Robert Brown</td>
                <td>robertbrown@example.com</td>
                <td>+62 8123456791</td>
            </tr>
        </tbody>
        </table>
    </div>

    <div class="container mt-5">
        <h4>Formulir Pendaftaran</h4>

        <form>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Nama lengkap</label>
            <input type="nama lengkap" class="form-control" id="exampleInputnamalengkap1">
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Alamat Email</label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">Kami tidak akan pernah membagikan email Anda.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Nomor Telepon</label>
            <input type="nomor telepon" class="form-control" id="exampleInputnomortelepon1">
        </div>
        <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>


</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</html>