<!DOCTYPE html>
 <head>
	 <title>Untitled</title>
	 <meta charset="UTF-8"/>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
     <link href="https://fonts.googleapis.com/css?family=Iceberg" rel="stylesheet">  
 </head>
 <style type="text/css">
 body {background: #1a1a1a;}
 .tod {
 background:black;
 font-size:13px;
 color:white;
 text-align: left;
 height:30dp;
 width:70%;
 border-radius: 10px;
 }
 h1{
 font-family:Iceberg;
 font-size:14px;
 text-align: left;
 color:white;
 }
 /* Style tombol utama by Mas Malven*/
 .dropbtn {
 background-color: black;
 color: red;
 width:100%;
 font-family:Iceberg;
 text-align:left;
 padding: 36px;
 font-size: 36px;
 border: none;
 cursor: pointer;
 border-radius: 10px;
 }
 
 /* Warna background dari tombol utama */
 .dropdown:hover .dropbtn {
 background-color: black;
 }
 
 /* Isi dari <div> - Memposisikan isi konten dropdown {
 position: relative;
 display: inline-block;
 }
 
 /* Isi konten dropdown (disembunyikan) */
 .dropdown-content {
 display: none;
 position: absolute;
 background-color: black;
 min-width: 160px;
 box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
 z-index: 1;
 }
 
 /* Link di dalam menu dropdown */
 .dropdown-content a {
 color:red;
 padding: 32px 36px;
 font-family:Iceberg;
 text-decoration: none;
 display: block;
 }
 
 /* Warna link */
 .dropdown-content a:hover {
 background-color:black;
 color: #fff !important;
 }
 
 /* Tampilkan isi konten dopdown ketika disorot */
 .dropdown:hover .dropdown-content {
 display: block;
 border-radius: 30px;
 }
 </style>
	 <body>
	 <h1>CODE BY MR.DHORI_45 END PAMIZ</h1>
<div class="dropdown">
  <button class="dropbtn"><i class="icon fa fa-bars"></i>   </button>
  <div class="dropdown-content">
    <a href="#"><i class="fa fa-home fa-lg">   HOME</i></a>
    <a href="#"><i class="app-menu__icon fa fa-laptop">   JSO GENERATOR</i></a>
    <a href="#"><i class="fa fa-empire">    CLICK JACKING</i></a>
    <a href="#"><i class="fa fa-globe">    GOOGLE DROKING</i></a>
    <a href="#"><i class="fa fa-code">   LIVE CODINK</i></a>
    <a href="#"><i class="fa fa-pencil-square-o">   ASCI ALERT </i></a>
    <a href="#"><i class="fa fa-upload">    CSRF ONLINE</i></a>
    <a href="#"><i class="fa fa-microchip">  ENCRYPTED TSCRIPT</i></a>
    <a href="#"><i class="fa fa-gamepad">  GAME DINO</i></a>
    <a href="#"><i class="fa fa-list-alt">  BOT NULIS</i></a>
    <a href="#"><i class="fa fa-github-alt">   NIKOPOI</i></a>
    <a href="#"><i class="fa fa-code-fork">  ADMIN PAGE FINDER</i></a>
    <a href="#"><i class=""> type </i></a>
    <a href="#"><i class=""> type </i></a>
    <a href="#"><i class=""> type </i></a>
    <a href="#"><i class=""> type </i></a>
  </div>
</div>
<center>
    <br>
    <div class="tod">
	<table>
	<td><i class="icon fa fa-users fa-3x"></i></i></td>
	<td><h1>Pengunjung<br>
	<?php
	//proses
	$filecounter=("counter.txt");
	$kunjungan=file($filecounter);
	$kunjungan[0]++;
	$file=fopen($filecounter,"w");
	fputs($file,"$kunjungan[0]");
	fclose($file);
	echo "<p style='color:red; font-weight:enchant_broker_list_dicts(broker)'> $kunjungan[0] </p>";
	?>
	Orang</h1></td>
	</table>
	</div>
	<br>
	<div class="tod">
	<table>
	<td><i class="icon fa fa-cog fa-3x"></i></td>
	<td><h1>Online Tools<br>12 Tools</h1></td>
	</table>
	</div>
	<br>
	<div class="tod">
	<table>
	<td><i class="icon fa fa-thumbs-o-up fa-3x"></i></td>
	<td><h1>Disukai<br>32 Orang</h1></td>
	</table>
	</div>
	<br>
	<div class="tod">
	<table>
	<td><i class="icon fa fa-code fa-3x"></i></td>
	<td><h1>Version <br>tolos v1.0</h1></td>
	</table>
	</div>
</center>
	 </body>
 </html>