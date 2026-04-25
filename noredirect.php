<?php
function stripFile($in){
    $pieces = explode("/", $in); 
    if(count($pieces) < 4) return $in . "/";
    if(strpos(end($pieces), ".") !== false){ 
        array_pop($pieces);
    }elseif(end($pieces) !== ""){ 
        $pieces[] = ""; 
    }
    return implode("/", $pieces). "/";
}
 function url_get_contents ($url) {
    if (function_exists('curl_exec')){ 
        $conn = curl_init($url);
        curl_setopt($conn, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($conn, CURLOPT_FRESH_CONNECT,  true);
        curl_setopt($conn, CURLOPT_RETURNTRANSFER, 1);
        $url_get_contents_data = (curl_exec($conn));
        curl_close($conn);
    }elseif(function_exists('file_get_contents')){
        $url_get_contents_data = file_get_contents($url);
    }elseif(function_exists('fopen') && function_exists('stream_get_contents')){
        $handle = fopen ($url, "r");
        $url_get_contents_data = stream_get_contents($handle);
    }else{
        $url_get_contents_data = false;
    }
$data = str_replace('<a href="','<a href="'.'http://' . $_SERVER['HTTP_HOST'].$_SERVER["PHP_SELF"].'?url='.stripFile($url),$url_get_contents_data);
$data = str_replace('<head>','<head><base href="'.stripFile($url).'">',$data);
return $data;
}
if(!isset($_GET['url'])){ ?>
<html lang="en"> 

   <head>

      <meta charset="utf-8">

      <meta name="viewport" content="width=370" />

      <meta class="theme-color" content="#2F3337" name="theme-color">

<link rel="icon" type="image/png" href="https://preview.colorlib.com/theme/satner/img/banner/home-right.png"><meta content='Bypass Redirect.' name='description'/>

      <title>Tools - Bypass Redirect.</title>

      <body bgcolor="white">

      <style>
@import url('https://fonts.googleapis.com/css?family=Orbitron|Fruktur|Merienda|Aladin|Trade+Winds');
body{
}
	.levi {
	font-family:Aladin;
	font-size:30px;
	color:#fff,
	}
    .bro {
	font-family:Merienda;
	font-size:30px;
	color:#fff,
	}
	.asu {
	font-family:Merienda;
	font-size:12px;
	color:#fff,
	}
	.hola {
	font-family:Aladin;
	font-size:45px;
	color:#fff,
	}
</style>
<center><font color="black" class="levi">Bypass No Redirect Tools.</font></center>
<center><form><b><input class="search" name="url" value="" placeholder="Tempel URL" type="text"></b><br><b><input class="button" value="Telusuri" type="submit"></b></form></center>

<center><b><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><p><font color="black" class="asu">Copyright ©HimitsuXploit.</font></p></b></center>
</body>

</html>
<?php	
}
else{ 
	if(substr($_GET['url'], 0, 4) == 'http'){
	echo '<center><form><span>URL : </span><input name="url" value="'.htmlspecialchars($_GET['url']).'" type="text"><input value="GO" type="submit"></form></center>';
	echo url_get_contents (htmlspecialchars($_GET['url']));
	}
	else{
		echo '<form><span>URL : </span><input name="url" value="'.htmlspecialchars($_GET['url']).'" type="text"><input value="Gas!" type="submit"></form>';
		echo "Tambahin http atau https njing, gabisa jalan toolsnya :|</center>"; 
	}
}
?>