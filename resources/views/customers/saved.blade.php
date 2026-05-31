<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Saved</title>
    <script>
        window.onload = function(){
            if(window.opener){
                try{ window.opener.location.reload(); } catch(e){}
            }
            document.getElementById('msg').style.display='block';
        };
    </script>
</head>
<body>
    <div id="msg" style="display:none">Saved. You can close this tab.</div>
</body>
</html>
