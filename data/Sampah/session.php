 
<html lang="en">
<head>
<meta charset="utf-8">
<title>JavaScript Redirect a Page onClick Event</title>
<script>
    function pageRedirect() {
      window.location.href = "https://www.tutorialrepublic.com/";
    }      
</script> 
</head>
<body>
    <button type="button" onclick="pageRedirect()">Go to Tutorial Republic</button>
    <p><strong>Note:</strong> You can go to the tutorialrepublic.com by clicking the button above. You can get back to this page by clicking the browser back button.</p>
</body>
</html>

 <input type="button" id="button1" value="<?php print $values; ?>" onclick="submitinfo();"/>
 
  <script type="text/javascript">
  function submitinfo(){
    $.ajax({
        type: "POST",
        url: "yourfile.php", 
        data: "values=" + $("#button1")        
    });

    }

  </script>
  
<script type="text/javascript">  
  $('.button1').on('click', function () {
@Session["id"]=this.id;
});
</script>