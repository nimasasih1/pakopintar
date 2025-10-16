<!DOCTYPE html>
<html>
<head> 
  <title>PAKOKU</title>
  <style>
  .table {
    border-collapse: collapse;
    width: 100%;
  }
  .cell{
    padding: 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
  }
  </style>  
</head>
<body>
<div class="card">
  <div class="card-body text-default">
    <h4 class="card-title mb-3">REMINDER APPROVAL PAKOPINTAR</h4>  
    <p>Hello pakocitizen, <br>Ada pengajuan yang menunggu approval anda<br>Yuk kunjungi portal pakopintar untuk melakukan approval</p>
    <a href="https://pakopintar.pakoakuina.com/page/apv/<?= $data_content ?>">
      <button><b>klik, untuk melakukan approval</b></button>
    </a>
    <br>
    <small style="color:red">***buka menggunakan browser google chrome / firefox versi terbaru</small>
  </div>
</div>
</body>
</html>