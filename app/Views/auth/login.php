<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>IMS Login</title>

<style>

body{

background:#f5f5f5;
font-family:Arial;

}

.box{

width:420px;

margin:120px auto;

background:#fff;

padding:30px;

border-radius:6px;

box-shadow:0 0 15px rgba(0,0,0,.15);

}

h2{

text-align:center;

margin-bottom:30px;

}

input{

width:100%;

padding:10px;

margin-bottom:15px;

box-sizing:border-box;

}

button{

width:100%;

padding:12px;

background:#007bff;

color:#fff;

border:none;

cursor:pointer;

font-size:16px;

}

button:hover{

background:#0056b3;

}

</style>

</head>

<body>

<div class="box">

<h2>Incident Management System</h2>
<?php if (session()->getFlashdata('error')) : ?>
    <div style="background:#f8d7da;color:#721c24;padding:10px;margin-bottom:15px;border-radius:4px;">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>
<form action="<?= site_url('login/authenticate') ?>" method="post">

<?= csrf_field() ?>

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button type="submit">

Login

</button>

</form>

</div>

</body>

</html>