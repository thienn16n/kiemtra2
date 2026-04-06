<!doctype html>
<html>

<head>

<title>Bảng tính</title>

<link rel="stylesheet"
href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

</head>

<body class="bg-light">

<div class="container">

<div class="col-md-5 mx-auto mt-5 card p-4">

<h3 class="text-center">BẢNG TÍNH</h3>

<form method="post" action="/bangtinh">

@csrf

<div class="form-group">

<label>Số A</label>

<input autofocus type="text" name="soa"
value="{{ isset($a)?$a:'' }}"
class="form-control">

</div>

<div class="form-group">

<label>Số B</label>

<input type="text" name="sob"
value="{{ isset($b)?$b:'' }}"
class="form-control">

</div>

<div class="text-center">

<button name="pheptinh" value="cong" class="btn btn-primary">+</button>

<button name="pheptinh" value="tru" class="btn btn-warning">-</button>

<button name="pheptinh" value="nhan" class="btn btn-info">*</button>

<button name="pheptinh" value="chia" class="btn btn-danger">/</button>

</div>

<br>

<a href="/bangtinh" class="btn btn-secondary btn-block">
Reset
</a>

<hr>

<label>Kết quả</label>

<div class="alert alert-success text-center">

{{ isset($kq)?$kq:'' }}

</div>

</form>

</div>

</div>

</body>

</html>