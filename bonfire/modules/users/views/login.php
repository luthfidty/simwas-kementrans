<style type="text/css">
	body {
		color: #000;
		overflow-x: hidden;
		height: 100%;
		background-color: #B0BEC5;
		<?php if ($this->settings_lib->item('login.backgroundImage') != '') { ?>
			background-image: url('<?=$this->settings_lib->item('login.backgroundImage')?>') !important;
			background-size: cover !important;
			background-position: center !important;
			background-repeat: no-repeat !important;
  			background-attachment: fixed !important;
		<?php } ?>
	}

	.card2 {
		margin: 0px 40px
	}

	.logo {
		width: 80px;
		height: 80px;
		margin-top: 40px;
		margin-left: 35px
	}

	.image {
		width: 360px;
		height: 280px
	}

	.border-line {
		border-right: 1px solid #EEEEEE
	}

	.or {
		width: 10%;
		font-weight: bold
	}

	.text-sm {
		font-size: 14px !important
	}

	::placeholder {
		color: #BDBDBD;
		opacity: 1;
		font-weight: 300
	}

	:-ms-input-placeholder {
		color: #BDBDBD;
		font-weight: 300
	}

	::-ms-input-placeholder {
		color: #BDBDBD;
		font-weight: 300
	}

	input,
	textarea {
		padding: 10px 12px 10px 12px;
		border: 1px solid lightgrey;
		border-radius: 2px;
		margin-bottom: 5px;
		margin-top: 2px;
		width: 100%;
		box-sizing: border-box;
		color: #2C3E50;
		font-size: 14px;
		letter-spacing: 1px
	}

	input:focus,
	textarea:focus {
		-moz-box-shadow: none !important;
		-webkit-box-shadow: none !important;
		box-shadow: none !important;
		border: 1px solid #304FFE;
		outline-width: 0
	}

	button:focus {
		-moz-box-shadow: none !important;
		-webkit-box-shadow: none !important;
		box-shadow: none !important;
		outline-width: 0
	}

	a {
		color: inherit;
		cursor: pointer
	}

	.btn-blue {
		background-image: -webkit-linear-gradient(top,#001f3f,#000913);
		width: 150px;
		color: #fff;
		border-radius: 2px
	}

	.btn-blue:hover {
		background-color: #000;
		cursor: pointer
	}

	.bg-blue {
		color: #fff;
		background-color: #1A237E
	}

	@media screen and (max-width: 991px) {
		.logo {
			margin-left: 25px;
			margin-top: 80px;
		}

		.image {
			width: 300px;
			height: 220px
		}

		.border-line {
			border-right: none
		}

		.card2 {
			box-shadow: !important;
			/*border-top: 1px solid #EEEEEE !important;*/
			margin: 0px 15px
		}
		.card {
			box-shadow: !important;
		}
	}
	.login-box, .register-box {
		height: auto;
		width: 100%;
		padding-bottom: 60px;
		display: block;
		background: white;
	}

	#content-login {
		text-align: -webkit-center !important;
		top: 9%;
		bottom: 0;
		right: 50px;
		position: fixed;
	}

	#card-login {
		width: 60%;
	}

	@media only screen and (max-width: 600px) {
		.image-login {
			display: none;
		}
		.justify-content-center {
			display: none;
		}
		#card-login {
			width: 100% !important;
			margin: 0;
		}
		#content-login {
			top: 0;
			bottom: 0;
			right: 0;
			position: relative !important;
		}
		#footer-simwas {
			display: none;
		}
	}

	@media only screen and (max-width: 900px) {
		#card-login {
			width: 80%;
			margin: 0;
		}
		#content-login {
			top: 0;
			bottom: 0;
			right: 0;
			position: relative !important;
		}
	}

	.login-page, .register-page {
		height: 100%;
		display: block;
		min-height: auto !important;
	}

	.login-box {
		min-height: 900px;
		background: <?=$this->settings_lib->item('login.backgroundColor')?>;
	}

	::-webkit-scrollbar {
		width: 5px;
		height: 5px;
	}

	::-webkit-scrollbar-track {
		background: <?=$this->settings_lib->item('login.backgroundColor')?>;
		-webkit-border-radius: 10px;
		border-radius: 10px;
	}

	::-webkit-scrollbar-thumb {
		-webkit-border-radius: 10px;
		border-radius: 10px;
		background: <?=$this->settings_lib->item('login.backgroundColor')?>;
	}
	body {
		background: <?=$this->settings_lib->item('login.backgroundColor')?>;
	}
</style>
<script src="https://www.google.com/recaptcha/api.js?render=6LcDYLAqAAAAAJFpMp3C0qFerBiR8cwOLkRiW-Kp"></script>
<?php if ($this->settings_lib->item('login.infografis1') == '' && $this->settings_lib->item('login.infografis2') == '' && $this->settings_lib->item('login.infografis3') == '') { ?>
	<canvas id="canvas"></canvas>
<?php } ?>
<div class="login-box">
	<div class="row">
		<div class="col-lg-6">
			<div class="card1">
				<div class="row justify-content-center mt-4 mb-5">
					<div id="infografis-slider" class="col-sm-8">
						<?php if ($this->settings_lib->item('login.infografis1') != '') { ?>
							<img src="<?=base_url()?><?=$this->settings_lib->item('login.infografis1')?>">
						<?php } ?>
						<?php if ($this->settings_lib->item('login.infografis2') != '') { ?>
							<img src="<?=base_url()?><?=$this->settings_lib->item('login.infografis2')?>">
						<?php } ?>
						<?php if ($this->settings_lib->item('login.infografis3') != '') { ?>
							<img src="<?=base_url()?><?=$this->settings_lib->item('login.infografis3')?>">
						<?php } ?>
						<?php if ($this->settings_lib->item('login.infografis4') != '') { ?>
							<img src="<?=base_url()?><?=$this->settings_lib->item('login.infografis4')?>">
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-6" id="content-login">
			<div id="card-login" class="card2 card border-0 px-4 py-5" style="color:<?=$this->settings_lib->item('login.fontColor')?>;background: <?=$this->settings_lib->item('login.cardColor')?>;box-shadow: none !important;border-radius: 2.25rem;">
				<div class="row mb-4 px-3" style="margin: 0px 0px 10px 0px !important;align-self: center;place-content: center;display:block;">
					<img src="<?=base_url()?><?=$this->settings_lib->item('login.logo')?>" width="30%">
					<br>
					<br>
					<h2 class="mb-0 mt-2" style="color: <?=$this->settings_lib->item('login.fontColor')?>;"><b>SIMWAS</b> KEMENTRANS</h2>
				</div>
				<?php
				$message = Template::message();
				if ($message != '')
				{
					echo Template::message();
				}
				?>
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
				<div class="row px-3">
					<label class="mb-1"><h6 class="mb-0 text-sm">Username</h6></label>
					<input type="text" name="user" id="login_value" class="mb-4" value="<?php echo set_value('login'); ?>" tabindex="1" placeholder="Enter Username" required style="border-radius: 10px;">
				</div>
				<div class="row px-3">
					<label class="mb-1"><h6 class="mb-0 text-sm">Password</h6></label>
					<input type="password" class="mb-4" name="password" id="password" value="" tabindex="2" placeholder="Enter Password" required style="border-radius: 10px;">
				</div>
				
				<div class="row px-3 mb-4">
					<div class="custom-control custom-checkbox custom-control-inline">
						<input id="remember" type="checkbox" name="remember" value="1" class="custom-control-input">
						<label for="remember" class="custom-control-label text-sm">Remember me</label>
					</div>
				</div>
				<div class="row mb-3 px-3">
					<input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
					<button type="submit" name="log-me-in" id="submit" value="submit" class="btn btn-blue text-center" style="border-radius: 20px;background: <?=$this->settings_lib->item('login.buttonColor')?>;font-weight: 800;color: <?=$this->settings_lib->item('login.buttonFontColor')?>;">Sign In</button>
				</div>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</div>

<div id="footer-simwas" style="position: relative;width:100%; padding: 1rem; text-align: center; font-size:10pt;background-color: <?=$this->settings_lib->item('login.footerColor')?>;color: <?=$this->settings_lib->item('login.fontColor')?>;">
	Copyright &copy; SIMWAS Kementerian Transmigrasi Republik Indonesia <?=date('Y')?>. All rights reserved.
</div>
<script>
	grecaptcha.ready(function() {
		grecaptcha.execute('6LcDYLAqAAAAAJFpMp3C0qFerBiR8cwOLkRiW-Kp', {action: 'login'}).then(function(token) {
			document.getElementById('g-recaptcha-response').value = token;
		});
	});
</script>
<script type="text/javascript">
	<?php if ($this->settings_lib->item('login.firework') == 'true') { ?>
		window.requestAnimFrame = (function () {
			return (
				window.requestAnimationFrame ||
				window.webkitRequestAnimationFrame ||
				window.mozRequestAnimationFrame ||
				function (callback) {
				window.setTimeout(callback, 1000 / 60);
				}
			);
		})();

		// now we will setup our basic variables for the demo
		var canvas = document.getElementById("canvas"),
		ctx = canvas.getContext("2d"),
		// full screen dimensions
		cw = window.innerWidth,
		ch = window.innerHeight,
		// firework collection
		fireworks = [],
		// particle collection
		particles = [],
		// starting hue
		hue = 120,
		// when launching fireworks with a click, too many get launched at once without a limiter, one launch per 5 loop ticks
		limiterTotal = 5,
		limiterTick = 0,
		// this will time the auto launches of fireworks, one launch per 80 loop ticks
		timerTotal = 80,
		timerTick = 0,
		mousedown = false,
		// mouse x coordinate,
		mx,
		// mouse y coordinate
		my;

		// set canvas dimensions
		canvas.width = cw;
		canvas.height = ch;

		// now we are going to setup our function placeholders for the entire demo

		// get a random number within a range
		function random(min, max) {
		return Math.random() * (max - min) + min;
		}

		// calculate the distance between two points
		function calculateDistance(p1x, p1y, p2x, p2y) {
		var xDistance = p1x - p2x,
			yDistance = p1y - p2y;
		return Math.sqrt(Math.pow(xDistance, 2) + Math.pow(yDistance, 2));
		}

		// create firework
		function Firework(sx, sy, tx, ty) {
		// actual coordinates
		this.x = sx;
		this.y = sy;
		// starting coordinates
		this.sx = sx;
		this.sy = sy;
		// target coordinates
		this.tx = tx;
		this.ty = ty;
		// distance from starting point to target
		this.distanceToTarget = calculateDistance(sx, sy, tx, ty);
		this.distanceTraveled = 0;
		// track the past coordinates of each firework to create a trail effect, increase the coordinate count to create more prominent trails
		this.coordinates = [];
		this.coordinateCount = 3;
		// populate initial coordinate collection with the current coordinates
		while (this.coordinateCount--) {
			this.coordinates.push([this.x, this.y]);
		}
		this.angle = Math.atan2(ty - sy, tx - sx);
		this.speed = 2;
		this.acceleration = 1.05;
		this.brightness = random(50, 70);
		// circle target indicator radius
		this.targetRadius = 1;
		}

		// update firework
		Firework.prototype.update = function (index) {
		// remove last item in coordinates array
		this.coordinates.pop();
		// add current coordinates to the start of the array
		this.coordinates.unshift([this.x, this.y]);

		// cycle the circle target indicator radius
		if (this.targetRadius < 8) {
			this.targetRadius += 0.3;
		} else {
			this.targetRadius = 1;
		}

		// speed up the firework
		this.speed *= this.acceleration;

		// get the current velocities based on angle and speed
		var vx = Math.cos(this.angle) * this.speed,
			vy = Math.sin(this.angle) * this.speed;
		// how far will the firework have traveled with velocities applied?
		this.distanceTraveled = calculateDistance(
			this.sx,
			this.sy,
			this.x + vx,
			this.y + vy
		);

		// if the distance traveled, including velocities, is greater than the initial distance to the target, then the target has been reached
		if (this.distanceTraveled >= this.distanceToTarget) {
			createParticles(this.tx, this.ty);
			// remove the firework, use the index passed into the update function to determine which to remove
			fireworks.splice(index, 1);
		} else {
			// target not reached, keep traveling
			this.x += vx;
			this.y += vy;
		}
		};

		// draw firework
		Firework.prototype.draw = function () {
		ctx.beginPath();
		// move to the last tracked coordinate in the set, then draw a line to the current x and y
		ctx.moveTo(
			this.coordinates[this.coordinates.length - 1][0],
			this.coordinates[this.coordinates.length - 1][1]
		);
		ctx.lineTo(this.x, this.y);
		ctx.strokeStyle = "hsl(" + hue + ", 100%, " + this.brightness + "%)";
		ctx.stroke();

		ctx.beginPath();
		// draw the target for this firework with a pulsing circle
		ctx.arc(this.tx, this.ty, this.targetRadius, 0, Math.PI * 2);
		ctx.stroke();
		};

		// create particle
		function Particle(x, y) {
		this.x = x;
		this.y = y;
		// track the past coordinates of each particle to create a trail effect, increase the coordinate count to create more prominent trails
		this.coordinates = [];
		this.coordinateCount = 5;
		while (this.coordinateCount--) {
			this.coordinates.push([this.x, this.y]);
		}
		// set a random angle in all possible directions, in radians
		this.angle = random(0, Math.PI * 2);
		this.speed = random(1, 10);
		// friction will slow the particle down
		this.friction = 0.95;
		// gravity will be applied and pull the particle down
		this.gravity = 1;
		// set the hue to a random number +-20 of the overall hue variable
		this.hue = random(hue - 20, hue + 20);
		this.brightness = random(50, 80);
		this.alpha = 1;
		// set how fast the particle fades out
		this.decay = random(0.015, 0.03);
		}

		// update particle
		Particle.prototype.update = function (index) {
		// remove last item in coordinates array
		this.coordinates.pop();
		// add current coordinates to the start of the array
		this.coordinates.unshift([this.x, this.y]);
		// slow down the particle
		this.speed *= this.friction;
		// apply velocity
		this.x += Math.cos(this.angle) * this.speed;
		this.y += Math.sin(this.angle) * this.speed + this.gravity;
		// fade out the particle
		this.alpha -= this.decay;

		// remove the particle once the alpha is low enough, based on the passed in index
		if (this.alpha <= this.decay) {
			particles.splice(index, 1);
		}
		};

		// draw particle
		Particle.prototype.draw = function () {
		ctx.beginPath();
		// move to the last tracked coordinates in the set, then draw a line to the current x and y
		ctx.moveTo(
			this.coordinates[this.coordinates.length - 1][0],
			this.coordinates[this.coordinates.length - 1][1]
		);
		ctx.lineTo(this.x, this.y);
		ctx.strokeStyle =
			"hsla(" +
			this.hue +
			", 100%, " +
			this.brightness +
			"%, " +
			this.alpha +
			")";
		ctx.stroke();
		};

		// create particle group/explosion
		function createParticles(x, y) {
		// increase the particle count for a bigger explosion, beware of the canvas performance hit with the increased particles though
		var particleCount = 30;
		while (particleCount--) {
			particles.push(new Particle(x, y));
		}
		}

		// main demo loop
		function loop() {
		// this function will run endlessly with requestAnimationFrame
		requestAnimFrame(loop);

		// increase the hue to get different colored fireworks over time
		hue += 0.5;

		// normally, clearRect() would be used to clear the canvas
		// we want to create a trailing effect though
		// setting the composite operation to destination-out will allow us to clear the canvas at a specific opacity, rather than wiping it entirely
		ctx.globalCompositeOperation = "destination-out";
		// decrease the alpha property to create more prominent trails
		ctx.fillStyle = "rgba(0, 0, 0, 0.5)";
		ctx.fillRect(0, 0, cw, ch);
		// change the composite operation back to our main mode
		// lighter creates bright highlight points as the fireworks and particles overlap each other
		ctx.globalCompositeOperation = "lighter";

		// loop over each firework, draw it, update it
		var i = fireworks.length;
		while (i--) {
			fireworks[i].draw();
			fireworks[i].update(i);
		}

		// loop over each particle, draw it, update it
		var i = particles.length;
		while (i--) {
			particles[i].draw();
			particles[i].update(i);
		}

		// launch fireworks automatically to random coordinates, when the mouse isn't down
		if (timerTick >= timerTotal) {
			if (!mousedown) {
			// start the firework at the bottom middle of the screen, then set the random target coordinates, the random y coordinates will be set within the range of the top half of the screen
			fireworks.push(
				new Firework(cw / 2, ch, random(0, cw), random(0, ch / 2))
			);
			timerTick = 0;
			}
		} else {
			timerTick++;
		}

		// limit the rate at which fireworks get launched when mouse is down
		if (limiterTick >= limiterTotal) {
			if (mousedown) {
			// start the firework at the bottom middle of the screen, then set the current mouse coordinates as the target
			fireworks.push(new Firework(cw / 2, ch, mx, my));
			limiterTick = 0;
			}
		} else {
			limiterTick++;
		}
		}

		// mouse event bindings
		// update the mouse coordinates on mousemove
		canvas.addEventListener("mousemove", function (e) {
		mx = e.pageX - canvas.offsetLeft;
		my = e.pageY - canvas.offsetTop;
		});

		// toggle mousedown state and prevent canvas from being selected
		canvas.addEventListener("mousedown", function (e) {
		e.preventDefault();
		mousedown = true;
		});

		canvas.addEventListener("mouseup", function (e) {
		e.preventDefault();
		mousedown = false;
		});
		<?php 
	} 
	?>
	$(document).ready(function () {
		$('#infografis-slider').slick({
			dots: false,
			slidesToShow: 1,
			slidesToScroll: 1,
			autoplay: true,
			arrows: false,
			autoplaySpeed: 3000,
		});

		// once the window loads, we are ready for some fireworks!
		<?php if ($this->settings_lib->item('login.firework') == 'true') { ?>
			window.onload = loop;
		<?php } ?>
	});
</script>
