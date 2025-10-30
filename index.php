<!DOCTYPE html>
<html lang="it">
<head>
	<title>Localine</title>
	<style>
        .myvid{
	position: fixed;
	right: 0;
	bottom: 0;
	min-width: 100%;
	min-height: 100%;
}
    </style>
</head>
<body>
	
	<div id="video">
	<video id="myvid" autoplay muted width=100% height=100%>
		<source src="file-source/Localine_Startup.mp4">	</source>
	</video>
	</div>

	<script>
        let vid=document.getElementById("myvid");
        vid.style.display = "block";
        vid.onended = function() {
        	window.location.href = "home.php";
        };
    </script>
</body>
</html>