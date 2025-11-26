<!DOCTYPE html>
<html lang="zxx">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Atlanta Systems</title>
  <link rel="icon" href="<?=base_url('assets/img/favicon-32x32.png')?>" sizes="32x32" />
		<link rel="icon" href="<?=base_url('assets/img/favicon-64x64.png')?>" sizes="64x64" />
		<link rel="icon" href="<?=base_url('assets/img/favicon-128x128.png')?>" sizes="128x128" />
		<link rel="icon" href="<?=base_url('assets/img/favicon-512x512.png')?>" sizes="512x512" />
		<link rel="apple-touch-icon" href="<?=base_url('assets/img/favicon-128x128.png')?>" />
 
   <!-- CSS only -->
   <link rel="stylesheet" type="text/css" href="<?=base_url('campaign/assets/css/bootstrap.min.css')?>">
   <!-- Font Awesome 6 -->
   <link rel="stylesheet" href="<?=base_url('campaign/assets/css/fontawesome.min.css')?>">
   <link rel="stylesheet" href="<?=base_url('campaign/assets/css/jquery.fancybox.min.css')?>">
   <link rel="stylesheet" href="<?=base_url('campaign/assets/css/owl.carousel.min.css')?>">
   <link rel="stylesheet" href="<?=base_url('campaign/assets/css/owl.theme.default.min.css')?>">
   <!-- style -->
   <link rel="stylesheet" href="<?=base_url('campaign/assets/css/style.css')?>">
   <!-- responsive -->
   <link rel="stylesheet" href="<?=base_url('campaign/assets/css/responsive.css')?>">
   <!-- color -->
   <link rel="stylesheet" href="<?=base_url('campaign/assets/css/color.css')?>">
 </head>
<body>
  <header id="stickyHeader">
    <div class="container">
      <div class="nav">
        <div class="logo">
          <a href="https://atlantasys.com/">
            <img alt="logo" src="<?=base_url('campaign/assets/img/logo.png')?>">
          </a>
<!--          <div class="line"></div>-->
<!--
          <ul>
            <li><a href="#about">about</a></li>
            <li><a href="#Services">Services</a></li>
            <li><a href="#team">team</a></li>
            <li><a href="#pricing">pricing</a></li>
            <li><a href="#contact">Contact Us</a></li>
          </ul>
-->
        </div>
      <div class="callto">
        <a href="callto:+919990333888">+91 9990 333 888</a>
        <i>
          <svg fill="none" height="112" viewBox="0 0 24 24" width="112" xmlns="http://www.w3.org/2000/svg"><g clip-rule="evenodd" fill="rgb(0,0,0)" fill-rule="evenodd"><path d="m7 2.75c-.41421 0-.75.33579-.75.75v17c0 .4142.33579.75.75.75h10c.4142 0 .75-.3358.75-.75v-17c0-.41421-.3358-.75-.75-.75zm-2.25.75c0-1.24264 1.00736-2.25 2.25-2.25h10c1.2426 0 2.25 1.00736 2.25 2.25v17c0 1.2426-1.0074 2.25-2.25 2.25h-10c-1.24264 0-2.25-1.0074-2.25-2.25z"/><path d="m10.25 5c0-.41421.3358-.75.75-.75h2c.4142 0 .75.33579.75.75s-.3358.75-.75.75h-2c-.4142 0-.75-.33579-.75-.75z"/><path d="m9.25 19c0-.4142.33579-.75.75-.75h4c.4142 0 .75.3358.75.75s-.3358.75-.75.75h-4c-.41421 0-.75-.3358-.75-.75z"/></g></svg>
        </i>
      </div>
      </div>
    </div>
  </header>
  <section class="hero-section" id="contact">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-xl-6">
          <div class="hero-section-text">
            <h1>Let’s collaborate at CES2025 for future growth!</h1>
            <p>Explore our innovative IoT products and uncover exciting opportunities for business growth and partnerships!</p>
            </div>
        </div>
        <div class="col-xl-6">
		<?=form_open('email_send/campaign',["class"=>"get-a-quote"])?>
                <div class="d-flex align-items-center" style="margin-bottom: 15px !important">
                    <div>
                        <p class="p-0">Fill the form to</p>
                        <h2>Explore Our IOT Offerings</h2>
                    </div>
                </div>
                <div class="group-img">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15.364 11.636C14.3837 10.6558 13.217 9.93013 11.9439 9.49085C13.3074 8.55179 14.2031 6.9802 14.2031 5.20312C14.2031 2.33413 11.869 0 9 0C6.131 0 3.79688 2.33413 3.79688 5.20312C3.79688 6.9802 4.69262 8.55179 6.05609 9.49085C4.78308 9.93013 3.61631 10.6558 2.63605 11.636C0.936176 13.3359 0 15.596 0 18H1.40625C1.40625 13.8128 4.81279 10.4062 9 10.4062C13.1872 10.4062 16.5938 13.8128 16.5938 18H18C18 15.596 17.0638 13.3359 15.364 11.636ZM9 9C6.90641 9 5.20312 7.29675 5.20312 5.20312C5.20312 3.1095 6.90641 1.40625 9 1.40625C11.0936 1.40625 12.7969 3.1095 12.7969 5.20312C12.7969 7.29675 11.0936 9 9 9Z" fill="#555555"></path>
                </svg>
                    <input type="text" name="name" placeholder="Full Name*" required>
                </div>
				<div class="group-img">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" id="office-building">
					  <path d="M43,44V17a3,3,0,0,0-3-3H31V5a3,3,0,0,0-3-3H20a3,3,0,0,0-3,3v9H8a3,3,0,0,0-3,3V44H3v2H45V44ZM7,17a1,1,0,0,1,1-1h9V44H7Zm12-2V5a1,1,0,0,1,1-1h8a1,1,0,0,1,1,1V44H19ZM31,44V16h9a1,1,0,0,1,1,1V44ZM9,20h2v2H9Zm4,0h2v2H13ZM9,26h2v2H9Zm4,0h2v2H13ZM9,32h2v2H9Zm4,0h2v2H13ZM9,38h2v2H9Zm4,0h2v2H13ZM33,20h2v2H33Zm4,0h2v2H37Zm-4,6h2v2H33Zm4,0h2v2H37Zm-4,6h2v2H33Zm4,0h2v2H37Zm-4,6h2v2H33Zm4,0h2v2H37ZM21,20h2v2H21Zm4,0h2v2H25Zm-4-6h2v2H21Zm4,0h2v2H25ZM21,8h2v2H21Zm4,0h2v2H25ZM21,26h2v2H21Zm4,0h2v2H25Zm-4,6h2v2H21Zm4,0h2v2H25Zm-4,6h2v2H21Zm4,0h2v2H25Z"></path>
					</svg>
                    <input type="text" name="company_name" placeholder="Company Name*" required>
                </div>
                <div class="group-img">
                  <svg width="22" height="18" viewBox="0 0 22 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.8649 18H6.13513C2.58377 18 0.540527 15.9568 0.540527 12.4054V5.5946C0.540527 2.04324 2.58377 0 6.13513 0H15.8649C19.4162 0 21.4595 2.04324 21.4595 5.5946V12.4054C21.4595 15.9568 19.4162 18 15.8649 18ZM6.13513 1.45946C3.35242 1.45946 1.99999 2.81189 1.99999 5.5946V12.4054C1.99999 15.1881 3.35242 16.5406 6.13513 16.5406H15.8649C18.6476 16.5406 20 15.1881 20 12.4054V5.5946C20 2.81189 18.6476 1.45946 15.8649 1.45946H6.13513Z" fill="#444444"></path>
                  <path d="M10.9988 9.8465C10.1815 9.8465 9.35452 9.59352 8.72208 9.07785L5.67668 6.64539C5.36532 6.39241 5.30696 5.93511 5.55992 5.62376C5.8129 5.31241 6.2702 5.25403 6.58155 5.50701L9.62695 7.93947C10.3664 8.53298 11.6215 8.53298 12.361 7.93947L15.4064 5.50701C15.7178 5.25403 16.1848 5.30268 16.428 5.62376C16.681 5.93511 16.6324 6.40214 16.3113 6.64539L13.2659 9.07785C12.6432 9.59352 11.8161 9.8465 10.9988 9.8465Z" fill="#444444"></path>
                    </svg>
                    <input type="text" name="email" placeholder="Email Address*" required>
                </div>
                <div class="group-img">
                  <svg fill="none" height="112" viewBox="0 0 24 24" width="112" xmlns="http://www.w3.org/2000/svg"><g clip-rule="evenodd" fill="rgb(0,0,0)" fill-rule="evenodd"><path d="m7 2.75c-.41421 0-.75.33579-.75.75v17c0 .4142.33579.75.75.75h10c.4142 0 .75-.3358.75-.75v-17c0-.41421-.3358-.75-.75-.75zm-2.25.75c0-1.24264 1.00736-2.25 2.25-2.25h10c1.2426 0 2.25 1.00736 2.25 2.25v17c0 1.2426-1.0074 2.25-2.25 2.25h-10c-1.24264 0-2.25-1.0074-2.25-2.25z"></path><path d="m10.25 5c0-.41421.3358-.75.75-.75h2c.4142 0 .75.33579.75.75s-.3358.75-.75.75h-2c-.4142 0-.75-.33579-.75-.75z"></path><path d="m9.25 19c0-.4142.33579-.75.75-.75h4c.4142 0 .75.3358.75.75s-.3358.75-.75.75h-4c-.41421 0-.75-.3358-.75-.75z"></path></g></svg>
                    <input type="text" name="phone" placeholder="Phone No">
                </div>
                <button type="submit" class="btn batton">Submit</button>
				<a href="https://atlantasys.com/" class="btn batton" style="background: #E0E0E0; color: #1d3f85">Skip</a>
            </form>
        </div>
      </div>
    </div>
  </section>
	<section id="team" class="expert-team gap" style="background-color: #f3f6fa;padding: 50px 0">
      <div class="container">
        <div class="make-the">
          <p>MAKE THE RIGHT CHOICE</p>
          <h2>Let’s work on a project together</h2>
          <a class="batton" href="#contact">Connect With Us</a>
        </div>
      </div>
  </section>
  
  <section id="about">
      <div class="container-fluid">
          <div class="row align-items-center">
			  <img src="<?=base_url('campaign/assets/img/CES.jpg')?>" alt="">
          </div>
      </div>
  </section>
  <div class="d-flax">
    <div class="container">
        <div class="business-performance">
              <div class="row align-items-center">
                  <div class="col-lg-4">
                      <div class="business-performance-text">
                          <h4>Business Performance Increases</h4>
                      </div>
                  </div>
                  <div class="col-lg-8">
                    <div class="customers-performance">
                      <div class="performance">
                        <div class="performance-count">
                           <h2 class="timer count-title count-number" data-to="2" data-speed="1500"></h2>
                           
                        </div>
                           <p>State-of-the-art<br>manufacturing plants</p>
                      </div>
                      <div class="performance">
                        <div class="performance-count">
                           <h2 class="timer count-title count-number" data-to="31" data-speed="1500"></h2>
                           <span><sup>+</sup></span>
                        </div>
                           <p>Years of expertise</p>
                      </div>
                      <div class="performance">
                        <div class="performance-count">
                           <h2 class="timer count-title count-number" data-to="27" data-speed="1500"></h2>
                           <span>+</span>
                        </div>
                           <p>Countries served</p>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
    </div>
  </div>
  <footer>
      <div class="container">
          <p class="footer">2025 © Atlanta Systems. All Rights Reserved </p>
      </div>
	  <script>
		window.lintrk('track', { conversion_id: 20832409 });
	  </script>
  </footer>

  <!-- Back to top button -->
    <a id="button"></a>
  <!-- Back to top button end -->

  <!-- jQuery -->
  <script src="<?=base_url('campaign/assets/js/jquery-3.6.0.min.js')?>"></script>
  <!-- Bootstrap Js -->
  <script src="<?=base_url('campaign/assets/js/bootstrap.min.js')?>"></script>
  <script src="<?=base_url('campaign/assets/js/jquery.fancybox.min.js')?>"></script>
  <script src="<?=base_url('campaign/assets/js/owl.carousel.min.js')?>"></script>
  <script src="<?=base_url('campaign/assets/js/custom.js')?>"></script>
  <!-- Email Js -->
  <script src="<?=base_url('campaign/assets/js/sweetalert.min.js')?>"></script>
  <script src="<?=base_url('campaign/assets/js/contact.js')?>"></script>

</body>
</html>