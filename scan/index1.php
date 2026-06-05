<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="author" content="ZXing for JS">

  <title>Scan</title>

  <link rel="stylesheet" rel="preload" as="style" onload="this.rel='stylesheet';this.onload=null" href="https://fonts.googleapis.com/css?family=Roboto:300,300italic,700,700italic">
  <link rel="stylesheet" rel="preload" as="style" onload="this.rel='stylesheet';this.onload=null" href="https://unpkg.com/normalize.css@8.0.0/normalize.css">
  <link rel="stylesheet" rel="preload" as="style" onload="this.rel='stylesheet';this.onload=null" href="https://unpkg.com/milligram@1.3.0/dist/milligram.min.css">
</head>

<body>
  <main class="wrapper" style="padding-top:2em">

    <section class="container" id="demo-content">
      <div>
        <button id="startButton">Scan</button>
        <button id="resetButton">Reset</button>
      </div>

      <div>
        <video id="video" width="160" height="200" style="border: 1px solid gray"></video>
      </div>

      <div id="sourceSelectPanel" style="display:none">
        <label for="sourceSelect">Change video source:</label>
        <select id="sourceSelect" style="max-width:400px">
        </select>
      </div>

<input type="hidden" id="decoding-style" value="continuously" size="1" disabled>
      <!--<div style="display: table">
        <label for="decoding-style"> Decoding Style:</label>
        <select id="decoding-style" size="1" disabled>
          <option value="continuously">Decode continuously</option>
           <option value="once">Decode once</option>          
        </select>
      </div> --> 
      
      <label>Result:</label>
      <input type="text" name="result1" id="result1" readonly>
      <label>Keterangan:</label>
      <input type="text" name="keterangan" id="keterangan" readonly>      
      <!-- <pre><code id="result2"></code></pre> -->
      

    </section>

    <footer class="footer">
      <section class="container">

      </section>
    </footer>

  </main>
<script type="text/javascript" src="https://unpkg.com/@zxing/library@latest"></script>
<script type="text/javascript">	
//$(document).ready(function(){
//	$("#result1").change(function(){
//		var noid = document.getElementById("result1").value;
//		$.ajax({
//			type : 'post',
//			url : 'cari-dokumen.php',
//			data : 'id=' + noid,
//			success : function(data){ $("#keterangan").html(data); } 
//		}); 
//	})
//}); 
</script>
  
  <script type="text/javascript">
    //function decodeOnce(codeReader, selectedDeviceId) {
    //  codeReader.decodeFromInputVideoDevice(selectedDeviceId, 'video').then((result) => {
    //    console.log(result)
    //    document.getElementById('result1').value = result.text;
		//document.getElementById('result2').textContent = result.text
    //  }).catch((err) => {
    //    console.error(err)
	//	document.getElementById('result1').value = err;
		//document.getElementById('result2').textContent = err
    //  })
    //}

    function decodeContinuously(codeReader, selectedDeviceId) {
		codeReader.decodeFromInputVideoDeviceContinuously( selectedDeviceId, 'video', (result, err) => { 
        if (result) {
          console.log('Found QR code!', result)
          document.getElementById('result1').value = result.text;
		  			$.ajax({
						type : 'GET', url : 'cari-dokumen.php', data : 'id=' + result.text,
						success : function(data){ 
							alert('sukses'); document.getElementById('keterangan').value = data; //$("#keterangan").html(data); 
						} 
					}); 
        }

        if (err) {
          if (err instanceof ZXing.NotFoundException) {console.log('No QR code found.')
        }

          if (err instanceof ZXing.ChecksumException) {
            console.log('A code was found, but it\'s read value was not valid.')
          }

          if (err instanceof ZXing.FormatException) {
            console.log('A code was found, but it was in a invalid format.')
          }
        }
      })
    }

    window.addEventListener('load', function () {
      let selectedDeviceId;
      const codeReader = new ZXing.BrowserQRCodeReader()
      console.log('ZXing code reader initialized')

//data tambahan saja
//const constraints = {
//    audio: false,
//   video: {
//        width: { min: 640, ideal: 1280, max: 1920 },
//        height: { min: 480, ideal: 720, max: 1080 },
//        facingMode: { ideal: 'environment' },
//    }
//};
//const stream = await navigator.mediaDevices.getUserMedia( constraints );

      codeReader.getVideoInputDevices()
        .then((videoInputDevices) => {
          const sourceSelect = document.getElementById('sourceSelect')
          selectedDeviceId = videoInputDevices[0].deviceId
          if (videoInputDevices.length >= 1) {
            videoInputDevices.forEach((element) => {
              const sourceOption = document.createElement('option')
              sourceOption.text = element.label
              sourceOption.value = element.deviceId
              sourceSelect.appendChild(sourceOption)
            })

            sourceSelect.onchange = () => {
              selectedDeviceId = sourceSelect.value;
            };

            const sourceSelectPanel = document.getElementById('sourceSelectPanel')
            sourceSelectPanel.style.display = 'block'
          }

          document.getElementById('startButton').addEventListener('click', () => {
            const decodingStyle = document.getElementById('decoding-style').value;
            if (decodingStyle == "once") {
              decodeOnce(codeReader, selectedDeviceId);
            } else {
              decodeContinuously(codeReader, selectedDeviceId);
            }

            console.log(`Started decode from camera with id ${selectedDeviceId}`)
          })

          document.getElementById('resetButton').addEventListener('click', () => {
            codeReader.reset()
            document.getElementById('result1').value = '';
			document.getElementById('keterangan').value = '';
            console.log('Reset.')
          })

        })
        .catch((err) => {
          console.error(err)
        })
    })
  </script>

</body>

</html>