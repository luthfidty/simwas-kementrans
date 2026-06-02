<html lang="en">
<head>
    <meta charset="utf-8" /> 
    <title><?php echo isset($toolbar_title) ? $toolbar_title .' | ' : ''; ?> <?php echo $this->settings_lib->item('site.title') ?></title>  
    <?php echo Assets::js(null, 'screen', true); ?>
	<script>
		function startTime(){
			var time= new Date();
			hours= time.getHours();
			mins= time.getMinutes();
			secs= time.getSeconds();
			closeTime=hours*3600+mins*60+secs;
			closeTime+=5;  
			Timer();
			printWindow();
		}

		function Timer(){
			var time= new Date();
			hours= time.getHours();
			mins= time.getMinutes();
			secs= time.getSeconds();
			curTime=hours*3600+mins*60+secs
			if(curTime>=closeTime){
				self.close();
			}
			else{
			window.setTimeout("Timer()",1000)
			}
		}

		function printWindow(){
			print();
		}
	</script>
	</head>
<body onLoad="startTime();">
<?php echo Template::content(); ?> 
</body>
</html>