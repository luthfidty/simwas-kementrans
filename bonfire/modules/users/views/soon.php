<style type="text/css">
	@import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');
  
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Poppins';
  }
  
  body {
    align-items: center;
    background-color: #ffffff;
    display: flex;
    background-image: url(uploads/content-convety.jpg);
  }
  
  .container {
    color: #000;
    margin: 0rem auto 0rem auto;
    text-align: center;
    height: 100% !important;
  }
  
  h1 {
    font-weight: normal;
    letter-spacing: 0.125rem;
    text-transform: uppercase;
  }
  
  li {
    display: inline-block;
    font-size: 1.5em;
    list-style: none;
    padding: 1em;
    text-transform: uppercase;
  }
  
  li span {
    display: block;
    font-size: 4.5rem;
    background: #f3f3f3;
    border-radius: 10px;
    padding: 0px 20px;
    font-weight: 800;
    color: #000;
  }

  .celebrating {
    width: 50%;
    position: absolute;
    bottom: 0;
    right: 25%;
    left: 25%;
}

    .logo-simwas {
        width:150px;
    }

  @media only screen and (max-width: 1024px) {
    .celebrating {
        width: 100%;
        position: absolute;
        bottom: 0;
        right: 0;
        left: 0;
    }
  }

  @media only screen and (max-width: 600px) {
    li {
        font-size: 1rem !important;
        padding-left : 5px;
        padding-right : 5px;
    }

    li span {
        font-size: 2rem !important;
        padding-left : 10px;
        padding-right : 10px;
    }

    .celebrating {
        width: 100%;
        position: absolute;
        bottom: 0;
        right: 0;
        left: 0;
    }

    .logo-simwas {
        width:100px;
    }

    .container h1 {
        font-size: 1.25rem;
    }
  }

  @media only screen and (max-width: 320px) {
    .logo-simwas {
        width:75px;
    }

    .container h1 {
        font-size: 1rem;
    }

    li {
        font-size: 0.75rem !important;
        padding-left : 5px;
        padding-right : 5px;
    }

    li span {
        font-size: 1.5rem !important;
        padding-left : 10px;
        padding-right : 10px;
    }
  }

  img {
    margin-top: 1rem;
    width: 400px;
  }

  body {
  height: 100vh !important;
  padding: 0;
}

</style>
<div class="container">
    <br>
    <br>
    <img src="<?=base_url()?>uploads/logo-kementrans.png" class="logo-simwas" alt="coming-soon-icon">
    <br>
    <br>
    <br>
    <h1><b>Coming Soon</b></h1>
    <div id="countdown">
        <ul>
            <li><span class="days">00</span>Hari</li>
            <li><span class="hours">00</span>Jam</li>
            <li><span class="minutes">00</span>Menit</li>
            <li><span class="seconds">00</span>Detik</li>
        </ul>
    </div>
    <br>
    <img src="<?=base_url()?>uploads/content-celebrating.jpg" class="celebrating" alt="coming-soon-icon">
</div>
<script>
    // Get html elements
let day = document.querySelector(".days");
let hour = document.querySelector(".hours");
let minute = document.querySelector(".minutes");
let second = document.querySelector(".seconds");

function setCountdown() {
  // Set countdown date
  let countdownDate = new Date("<?=$this->settings_lib->item('site.coming_soon')?>").getTime();

  // Update countdown every second
  let updateCount = setInterval(function () {
    // Get today's date and time
    let todayDate = new Date().getTime();

    // Get distance between now and countdown date
    let distance = countdownDate - todayDate;

    let days = Math.floor(distance / (1000 * 60 * 60 * 24));

    let hours = Math.floor(
      (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
    );

    let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

    let seconds = Math.floor((distance % (1000 * 60)) / 1000);

    // Display values in html elements
    day.textContent = days;
    hour.textContent = hours;
    minute.textContent = minutes;
    second.textContent = seconds;

    // if countdown expires
    if (distance < 0) {
      clearInterval(updateCount);
      document.querySelector(".container").innerHTML = "<h1>EXPIRED</h1>";
      window.location.href = "<?=site_url()?>login";
    }
  }, 1000);
}

setCountdown();
</script>