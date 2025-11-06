<?php
$id=$_GET['id'];
$pkey=$_GET['pkey'];
function getkey() {
  $time= md5(date("l jS \of F Y h m"));
  return $time;
}
if (strlen($email)==0) {
  $email=$_SESSION["dangnhap"];
} else {
  
}
$pkey = getkey() ;
//echo $_SESSION["dangnhap"];
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Check-in</title>
<!-- Latest compiled and minified CSS -->
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">

<!-- jQuery library -->
    <script src='https://thacolink.herokuapp.com/socket.io/socket.io.js'></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://unpkg.com/html5-qrcode"></script>
	<script>

			$( document ).ready(function() {
      
       
});
     const socket = io("https://thacolink.herokuapp.com/", {
                  withCredentials: true,
                  extraHeaders: {
                    "my-custom-header": "abcd"
                  }
                });
             socket.on('id giaoxe', function(msg){
	});   
    function login(id,ma) {
      socket.emit('change giaoxe',[id,['checkin',ma]]);
      checkin(countResults + " - " + ma);
    }
        function logout(id,ma) {
      socket.emit('change giaoxe',[id,['logout',ma]]);
    }
  </script>

  <style>

  </style>
</head>

<body>
  <h2 style='text-align:center'>
    SCAN QR-CODE ĐỂ <br> ĐĂNG NHẬP NHANH
  </h2>
 <div id="qr-reader" style="width:100%;height:75vh;position:relative;float:left"></div>
<div id="qr-results" style="width:100%;height:20vh;position:relative;float:left"></div>
 
<script>
   var resultContainer = document.getElementById('qr-reader-results');
var lastResult, countResults = 0;

function onScanSuccess(decodedText, decodedResult) {
  if (decodedText !== lastResult) {
       lastResult = decodedText;
           login("<?php echo $id;?>",decodedText);
    countResults++;
        // Handle on success condition with the decoded message.
       // console.log(`Scan result ${decodedText}`, decodedResult);
    }
}
      function checkin(txt) {
        var divr = document.getElementById('qr-results');
        divr.innerHTML = divr.innerHTML + "<br>" + txt;
      }

var html5QrcodeScanner = new Html5QrcodeScanner(
    "qr-reader", { fps: 10, qrbox: 250 });
html5QrcodeScanner.render(onScanSuccess);
	</script>  
  
  </body>
    
</html>
