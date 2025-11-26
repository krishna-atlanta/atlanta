 <footer class="footer-area footer-bg">
            <div class="container">
                <div class="footer-top pt-50 pb-10">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6 col-12">
                            <div class="footer-widget">
                                <div class="footer-logo">
                                    <a href="<?=base_url()?>">
										<img src="<?=base_url('assets/img/Logo-(1).png')?>" style="width: 90%;">
                                    </a>
                                </div>
								<div class="social-link">
									<h4>Follow Us</h4>
									<ul>
										<li><a href="https://www.linkedin.com/company/atlanta-systems-pvt-ltd/?originalSubdomain=in" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
										
										<li><a href="https://www.facebook.com/atlantasys/?ref=page_internal" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
										
										<li><a href="https://www.youtube.com/@atlantasystems" target="_blank"><i class="fab fa-youtube"></i></a></li>
										
										<li><a href="https://www.instagram.com/atlanta_gps" target="_blank"><i class="fab fa-instagram"></i></a></li>
									</ul>
								</div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="footer-widget pl-2">
                                <h3>Important Links</h3>
                                <ul class="footer-list">
                                    <li>
										<?=anchor("privacy-policy","<i class='far fa-chevron-right'></i> Privacy & Policy")?>
                                    </li>
                                    <li>
                                        <?=anchor("terms-and-condition","<i class='far fa-chevron-right'></i> Terms & Conditions")?>
                                    </li>
                                    <li>
                                        <?=anchor("warranty-and-repairs","<i class='far fa-chevron-right'></i> Warranty & Repairs")?>
                                    </li>
                                    <li>
                                        <?=anchor("contact","<i class='far fa-chevron-right'></i> Reach Us")?>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 col-6">
                            <div class="footer-widget pl-5">
                                <h3>Contact Us</h3>
                                <ul class="footer-list">
                                    <li>
                                        <?=anchor("mailto:enquiry@atlantasys.com","<i class='far fa-envelope'></i> enquiry@atlantasys.com")?>
                                    </li>
                                    <li>
                                        <?=anchor("tel:01149039700","<i class='far fa-phone-office'></i> +91 11 49039700 (100 Lines)")?>
                                    </li>
                                    <li>
										<?=anchor("tel:+919990333888","<i class='far fa-phone-alt'></i> Enquiry: +91 9990333888")?>
                                    </li>
                                    <li>
										<?=anchor("tel:01149039798","<i class='far fa-phone-office'></i> Support: +91 1149039798 / 799")?>
                                    </li>
                                    <li>
                                        <?=anchor("https://maps.app.goo.gl/mPcLDXyJwTtpMXn49","<i class='far fa-map-marker-alt'></i> M-135, 2nd Floor, Outer Circle, Connaught Place, New Delhi - 110001, India",["target"=>"_blank"])?>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6">
                            <div class="footer-widget pl-5">
                                <h3>SIGN UP FOR OUR NEWSLETTER <i class='far fa-arrow-right'></i></h3>
								<a class="newsletter-a"></a>
								
								<div class="newsletter-area">
									<?=form_open("home/newsletter",["class"=>"newsletter-form"])?>
										<input type="email" class="form-control" placeholder="Enter Your Email" name="email" required="" autocomplete="off"><br>
									
										<div class="row">
									
									<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<input type="text" class="form-control" name="captcha" placeholder="Captcha" required value="" style="height: 30px;"/>
										<input type="hidden" value="<?=$sessValue?>" name="sessvalue">
									</div>
											<div class="col-md-6 col-lg-6 col-sm-12 col-xs-12">
										<p id="captImg" style="height: 40px"><?php echo $captchaImg; ?></p>
<!--										<p>Can't read the image? click <a href="javascript:void(0);" class="refreshCaptcha">here</a> to refresh.</p>-->
									</div>
								</div>	
										<button class="btn btn-info" type="submit">
										SUBSCRIBE NOW
										</button>
									<?=form_close()?>
								</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="copy-right-area">
                    <div class="copy-right-text">
                        <p>
                            Copyright ©
                            <script>
                                document.write(new Date().getFullYear());
                            </script>
                            Atlanta Systems Pvt. Ltd. All Rights Reserved
                        </p>
                    </div>
                </div>
            </div>
        </footer>

		<div id="cookieNotice" class="light display-right" style="display: none;">
			<div id="closeIcon" style="display: none;"></div>
			<div class="cookie-box">
				<div class="title-wrap">
					<h4>WE USE COOKIES</h4>
				</div>
			<div class="content-wrap">
				<div class="msg-wrap">
					<p>We and selected third parties use cookies or similar technologies for technical purposes and, with your consent, for other purposes as specified in the <a href="#">Cookie Policy</a>.</p>
					<div class="btn-wrap" align="left">
						<button class="btn btn-primary" onclick="acceptCookieConsent();" name="cookie_btn">Accept</button>
					</div>
				</div>
			</div>
			</div>
		</div>
<!--
<div id="cookie-banner">
        We use cookies to improve your experience. By using our site, you accept our use of cookies.
        <button id="accept-cookies">Accept</button>
    </div>
-->



<script>
function setCookie(cname, cvalue, exdays) {
    const d = new Date();
    d.setTime(d.getTime() + (exdays*24*60*60*1000));
    let expires = "expires="+ d.toUTCString();
    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

function deleteCookie(cname) {
    const d = new Date();
    d.setTime(d.getTime() + (24*60*60*1000));
    let expires = "expires="+ d.toUTCString();
    document.cookie = cname + "=;" + expires + ";path=/";
}

function getCookie(cname) {
    let name = cname + "=";
    let decodedCookie = decodeURIComponent(document.cookie);
    let ca = decodedCookie.split(';');
    for(let i = 0; i <ca.length; i++) {
        let c = ca[i];
        while (c.charAt(0) == ' ') {
            c = c.substring(1);
        }
        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";
}

function acceptCookieConsent(){
    deleteCookie('user_cookie_consent');
    setCookie('user_cookie_consent', 1, 60);
    document.getElementById("cookieNotice").style.display = "none";
	
	$.ajax({
        url: '<?php echo base_url(); ?>home/set_cookie',
        method: 'post',
        data: {},
        success: function(response) {
        }
    });
	
}
	
	let cookie_consent = getCookie("user_cookie_consent");
if(cookie_consent != ""){
    document.getElementById("cookieNotice").style.display = "none";
}else{
    document.getElementById("cookieNotice").style.display = "block";
}
</script>



        <script src="<?=base_url('assets/js/jquery.min.js')?>"></script>

        <script src="<?=base_url('assets/js/bootstrap.bundle.min.js')?>"></script>

        <script src="<?=base_url('assets/js/owl.carousel.min.js')?>"></script>

        <script src="<?=base_url('assets/js/owl.carousel.min.js')?>"></script>

        <script src="<?=base_url('assets/js/jquery.nice-select.min.js')?>"></script>

        <script src="<?=base_url('assets/js/wow.min.js')?>"></script>

        <script src="<?=base_url('assets/js/meanmenu.js')?>"></script>

        <script src="<?=base_url('assets/js/jquery.ajaxchimp.min.js')?>"></script>

        <script src="<?=base_url('assets/js/form-validator.min.js')?>"></script>

        <script src="<?=base_url('assets/js/contact-form-script.js')?>"></script>

        <script src="<?=base_url('assets/js/custom.js')?>"></script>

		<script type="text/javascript">
$(document).ready(function(){ 

	var _scroll = true, _timer = false, _floatbox = $("#contact_form"), _floatbox_opener = $(".contact-opener") ;
	_floatbox.css("right", "-235px"); //initial contact form position
	
	//Contact form Opener button
	_floatbox_opener.click(function(){
		if (_floatbox.hasClass('visiable')){
            _floatbox.animate({"right":"-235px"}, {duration: 300}).removeClass('visiable');
        }else{
           _floatbox.animate({"right":"0px"},  {duration: 300}).addClass('visiable');
        }
	});
	
	//Effect on Scroll
	$(window).scroll(function(){
		if(_scroll){
			_floatbox.animate({"top": "100px"},{duration: 300});
			_scroll = false;
		}
		if(_timer !== false){ clearTimeout(_timer); }           
			_timer = setTimeout(function(){_scroll = true; 
			_floatbox.animate({"top": "100px"},{easing: "linear"}, {duration: 500});}, 400); 
	});
	
	
	//Ajax form submit
    $("#submit_btn").click(function() { 
        var proceed = true;
        //simple validation at client's end
        //loop through each field and we simply change border color to red for invalid fields       
        $("#contact_form input[required=true], #contact_form textarea[required=true]").each(function(){
            $(this).css('border-color',''); 
            if(!$.trim($(this).val())){ //if this field is empty 
                $(this).css('border-color','red'); //change border color to red   
                proceed = false; //set do not proceed flag
            }
            //check invalid email
            var email_reg = /^([\w-\.]+@([\w-]+\.)+[\w-]{2,4})?$/; 
            if($(this).attr("type")=="email" && !email_reg.test($.trim($(this).val()))){
                $(this).css('border-color','red'); //change border color to red   
                proceed = false; //set do not proceed flag              
            }   
        });
       
        if(proceed) //everything looks good! proceed...
        {
            //get input field values data to be sent to server
            post_data = {
                'user_name'     : $('input[name=name]').val(), 
                'user_email'    : $('input[name=email]').val(), 
                'country_code'  : $('input[name=phone1]').val(), 
                'phone_number'  : $('input[name=phone2]').val(), 
                'subject'       : $('select[name=subject]').val(), 
                'msg'           : $('textarea[name=message]').val()
            };
            
            //Ajax post data to server
            $.post('contact_me.php', post_data, function(response){  
                if(response.type == 'error'){ //load json data from server and output message     
                    output = '<div class="error">'+response.text+'</div>';
                }else{
                    output = '<div class="success">'+response.text+'</div>';
                    //reset values in all input fields
                    $("#contact_form  input[required=true], #contact_form textarea[required=true]").val(''); 
                }
                $("#contact_form #contact_results").hide().html(output).slideDown();
            }, 'json');
        }
    });
    
    //reset previously set border colors and hide all message on .keyup()
    $("#contact_form  input[required=true], #contact_form textarea[required=true]").keyup(function() { 
        $(this).css('border-color',''); 
        $("#result").slideUp();
    });
	
});
</script>
		
		<script>
			function asd() {
	"use strict";
	var i=1;

	if(i==1){
	function count($this){
	var current = parseInt($this.html(), 10);
	current = current + 1; /* Where 50 is increment */	
	$this.html(++current);
		if(current > $this.data('count')){
			$this.html($this.data('count'));
		} else {    
			setTimeout(function(){count($this)}, 200);
		}
	}        	
	$(".stat-count").each(function() {
	  $(this).data('count', parseInt($(this).html(), 10));
	  $(this).html('0');
	  count($(this));
	});}
  };

$(document).ready(function(){
	var tester = document.getElementById('counter');
	
	var p;
	var n = 0;

	window.onscroll = function() {
		p = checkVisible(tester);

		if(p == true && n == 0){

			asd();
			n = 1;
		}
	};
});

function checkVisible(elm) {
  var rect = elm.getBoundingClientRect();
  var viewHeight = Math.max(document.documentElement.clientHeight, window.innerHeight);
  return !(rect.bottom < 0 || rect.top - viewHeight >= 0);
};


		</script>

<script>
			var $container = $(".js-tabs").parent();
var $tabsToggleGroup = $(".tabs__toggle-group");
var $tabs = $(".tabs__toggle");
var $activeTab = $(".tabs__toggle--active");
var $tabContents = $(".tabs__tab");

var $scrollLeft		= $(".js-action--scroll-left");
var $scrollRight	= $(".js-action--scroll-right");

var btnScrollLeft	= document.querySelector('.js-action--scroll-left');
var btnScrollRight	= document.querySelector('.js-action--scroll-right');
var tabsContainer	= document.querySelector('.tabs__toggle-group');
var tabs			= document.querySelectorAll('.tabs__toggle');
var selectedTabIndex	= 0;
var scrollIndex		= 0;
var scrollWidth		= tabs[0].clientWidth + 5;
var scrollLeft		= 0;

// var tabsContainer = document.querySelector('.tabs__toggle-group');
var tabsContainerWidth = tabsContainer.clientWidth;
var tabsScrollableWidth = tabsContainer.scrollWidth;

console.log("Container Width:", tabsContainerWidth, "Tabs Width:", tabsScrollableWidth);

if (tabsScrollableWidth > tabsContainerWidth) {
	// $tabsToggleGroup.prepend('<div class="tabs__left"></div>').append('<div class="tabs__right"></div>');
	// $tabsToggleGroup.before('<div class="tabs__left"></div>').after('<div class="tabs__right"></div>');
}

$tabContents
	.hide()
	.eq($tabs.index($activeTab))
	.show();

var btnAddTab = document.querySelector('.js-action--add-tab');
btnAddTab.addEventListener('click', function() {
	var tabName = prompt("What text would you like on the tab?");
	addTab(tabName);	
});

function addTab(tabName) {
	var tabToggleGroup = document.querySelector('.tabs__toggle-group');
	var tabsGroup = document.querySelector('.tabs__tabs-group');
	var newTabToggle = document.createElement('div');
	var newTab = document.createElement('div');
	
	newTabToggle.classList.add('tabs__toggle');
	newTabToggle.innerText = tabName;
	tabToggleGroup.appendChild(newTabToggle);
	
	newTab.classList.add('tabs__tab');
	newTab.innerText = tabName + " Content";
	newTab.style.display = 'none';
	tabsGroup.appendChild(newTab);
}

$tabs.on("click", function() {
	
	var $tabs = $(".tabs__toggle");
	var $activeTab = $(".tabs__toggle--active");
	var $tabContents = $(".tabs__tab");
	var $tab = $(this);
	var tabIndex = $tabs.index($tab);
	
	selectedTabIndex = tabIndex;
	console.log("Selected Tab:", selectedTabIndex);
	
	$tab.addClass("tabs__toggle--active");
	$activeTab.removeClass("tabs__toggle--active");
	
	$tabContents
		.hide()
		.eq(tabIndex)
		.show();
	
	// debugger;
	var tab			= $tab[0];
	var tabWidth	= tab.clientWidth;
	var tabLeft		= tab.offsetLeft;
	// var tabLeft		= tabsContainer.scrollLeft;
	var tabRight	= tabLeft + tabWidth;
	// var 
	
	if (tabLeft < tabsContainer.scrollLeft) {
		// animatedScrollTo(
		// 	tabsContainer,
		// 	tabLeft,
		// 	300,
		// 	true,
		// 	function() {
		// 		checkScrollButtonState();
		// 	}
		// );
		// tabsContainer.smoothScroll({to: tabLeft, callback: checkScrollButtonState});
		smoothScroll(tabsContainer, {to: tabLeft, callback: checkScrollButtonState});
	}

	
	// if (tabRight > (tabsContainerWidth - tabsContainer.scrollLeft)) {
	if (tabRight > (tabsContainer.scrollLeft + tabsContainerWidth)) {
		// animatedScrollTo(
		// 	tabsContainer,
		// 	(tabRight - tabsContainerWidth),
		// 	// tabLeft,
		// 	300,
		// 	true,
		// 	function() {
		// 		checkScrollButtonState();
		// 	}
		// );
		// tabsContainer.smoothScroll({to: (tabRight - tabsContainerWidth), callback: checkScrollButtonState});
		smoothScroll(tabsContainer, {to: (tabRight - tabsContainerWidth), callback: checkScrollButtonState});
	}
});

// $scrollRight.on("click", function() {
// 	var currentScrollLeft = $tabsToggleGroup[0].scrollLeft;
// 	$tabsToggleGroup.animate({left: currentScrollLeft - 100}, 250, "easeOutBounce");
// });

// document.addEventListener('DOMContentLoaded', function() {
	
	// var btnScrollLeft	= document.querySelector('.js-action--scroll-left');
	// var btnScrollRight	= document.querySelector('.js-action--scroll-right');
	// // var tabsContainer	= document.querySelector('.tabs__toggle-group');
	// var tabs			= document.querySelectorAll('.tabs__toggle');
	// var scrollIndex		= 0;
	// var scrollWidth		= tabs[0].clientWidth + 5;
	// var scrollLeft		= 0;
	
	if (tabsContainer.scrollLeft === 0) {
		btnScrollLeft.setAttribute("disabled", true);
	}
	
	// btnScrollLeft.onclick = function() {
	// 	tabsContainer.scrollLeft -= scrollWidth;
	// };
	
	
// button.addEventListener('click', function () {
//     animatedScrollTo(
//         document.body, // element to scroll with (most of times you want to scroll with whole <body>)
//         0, // target scrollY (0 means top of the page)
//         10000, // duration in ms,
// 		true,
//         function() { // callback function that runs after the animation (optional)
//           console.log('done!')
//         }
//     );
// });
	
	btnScrollLeft.addEventListener('click', function() {
		// scrollLeft -= scrollWidth;
		// scrollIndex = selectedTabIndex - 1;
		scrollIndex--;
		// console.log("Tab Index to scroll LEFT to", scrollIndex);
		scrollLeft -= tabs[scrollIndex].clientWidth + 7;
		// animatedScrollTo(
		// 	tabsContainer,
		// 	scrollLeft,
		// 	300,
		// 	true,
		// 	function() {
		// 		checkScrollButtonState();
		// 	}
		// );
		// tabsContainer.smoothScroll({to: scrollLeft, callback: checkScrollButtonState});
		smoothScroll(tabsContainer, {to: scrollLeft, callback: checkScrollButtonState});
	});
	
	btnScrollRight.addEventListener('click', function() {
		// scrollLeft += scrollWidth;
		// scrollIndex = selectedTabIndex + 1;
		// console.log("Tab Index to scroll RIGHT to", scrollIndex);
		scrollLeft += tabs[scrollIndex].clientWidth + 7;
		scrollIndex++;
		// animatedScrollTo(
		// 	tabsContainer,
		// 	scrollLeft,
		// 	300,
		// 	true,
		// 	function() {
		// 		checkScrollButtonState();
		// 	}
		// );
		
		// tabsContainer.smoothScroll({to: scrollLeft, callback: checkScrollButtonState});
		smoothScroll(tabsContainer, {to: scrollLeft, callback: checkScrollButtonState});
		
	});
	
	function checkScrollButtonState() {
		// console.log("scrollLeft:", tabsContainer.scrollLeft, "clientWidth:", tabsContainer.clientWidth, "scrollWidth:", tabsContainer.scrollWidth);
		
		if (tabsContainer.scrollLeft <= 0) {
			btnScrollLeft.setAttribute("disabled", true);
		} else {
			btnScrollLeft.removeAttribute("disabled");
		}
		
		if (tabsContainer.scrollLeft + tabsContainer.clientWidth >= tabsContainer.scrollWidth) {
			btnScrollRight.setAttribute("disabled", true);
		} else {
			btnScrollRight.removeAttribute("disabled");
		}
	}
	

function smoothScroll(element, options) {
	
	var requestAnimFrame = (function(){return window.requestAnimationFrame||window.webkitRequestAnimationFrame||window.mozRequestAnimationFrame||function(callback){window.setTimeout(callback,1000/60);};})();

	var defaults = {
		to			: 0,
		duration	: 250,
		axis		: "horizontal",
		easing		: "easeInOutQuad"
	};
	
	var settings = Object.assign({}, defaults, options);
	
	var direction = settings.axis === "horizontal" ? "scrollLeft" : "scrollTop";

	var start = element[direction],
		change = settings.to - start,
		animationStart = +new Date();
	var animating = true;
	var lastpos = null;

	var animateScroll = function() {
		if (!animating) {

			if (settings.callback) {
				settings.callback();
			}
			return;
		}
		requestAnimFrame(animateScroll);
		var now = +new Date();
		var val = Math.floor(Easing[settings.easing](now - animationStart, start, change, settings.duration));
		if (lastpos) {
			if (lastpos === element[direction]) {
				lastpos = val;
				element[direction] = val;
			} else {
				animating = false;
			}
		} else {
			lastpos = val;
			element[direction] = val;
		}
		if (now > animationStart + settings.duration) {
			element[direction] = settings.to;
			animating = false;
		}
	};
	requestAnimFrame(animateScroll);

};

/**
 * Easing Functions - inspired from http://gizma.com/easing/
 */
Easing = {
	
	// no easing, no acceleration
	linear: function(t, b, c, d) {
		return c*t/d + b;
	},
	
	// accelerating from zero velocity
	easeInQuad: function(t, b, c, d) {
		t /= d;
		return c*t*t + b;
	},

	// decelerating to zero velocity
	easeOutQuad: function(t, b, c, d) {
		t /= d;
		return -c * t*(t-2) + b;
	},

	// acceleration until halfway, then deceleration
	easeInOutQuad: function(t, b, c, d) {
		t /= d/2;
		if (t < 1) return c/2*t*t + b;
		t--;
		return -c/2 * (t*(t-2) - 1) + b;
	},
	
	// accelerating from zero velocity 
	easeInCubic: function(t, b, c, d) {
		t /= d;
		return c*t*t*t + b;
	},

	// decelerating to zero velocity 
	easeOutCubic: function(t, b, c, d) {
		t /= d;
		t--;
		return c*(t*t*t + 1) + b;
	},

	// acceleration until halfway, then deceleration 
	easeInOutCubic: function(t, b, c, d) {
		t /= d/2;
		if (t < 1) return c/2*t*t*t + b;
		t -= 2;
		return c/2*(t*t*t + 2) + b;
	},

	// accelerating from zero velocity 
	easeInQuart: function(t, b, c, d) {
		t /= d;
		return c*t*t*t*t + b;
	},

	// decelerating to zero velocity 
	easeOutQuart: function(t, b, c, d) {
		t /= d;
		t--;
		return -c * (t*t*t*t - 1) + b;
	},

	// acceleration until halfway, then deceleration
	easeInOutQuart: function(t, b, c, d) {
		t /= d/2;
		if (t < 1) return c/2*t*t*t*t + b;
		t -= 2;
		return -c/2 * (t*t*t*t - 2) + b;
	},

	// accelerating from zero velocity
	easeInQuint: function(t, b, c, d) {
		t /= d;
		return c*t*t*t*t*t + b;
	},

	// decelerating to zero velocity
	easeOutQuint: function(t, b, c, d) {
		t /= d;
		t--;
		return c*(t*t*t*t*t + 1) + b;
	},

	// acceleration until halfway, then deceleration 
	easeInOutQuint: function(t, b, c, d) {
		t /= d/2;
		if (t < 1) return c/2*t*t*t*t*t + b;
		t -= 2;
		return c/2*(t*t*t*t*t + 2) + b;
	}
	
};
		</script>
<script>
	$(document).ready(function(){
		$('#carouselExampleCaptions').carousel({
		  interval: 3000,
		  cycle: true
		}); 
	});
</script>

<script>
	$(document).ready(function(){
    tippy('.tippy', {
      theme: 'light',
      size: 'big',
      arrow: true
    })
});
</script>
<script>
	document.addEventListener('DOMContentLoaded', () => {
    const radios = document.querySelectorAll('input[name="options"]');
    const contents = document.querySelectorAll('.contents');

    radios.forEach(radio => {
        radio.addEventListener('change', () => {
            contents.forEach(content => content.style.display = 'none');
            const contentId = 'contents' + radio.value;
            document.getElementById(contentId).style.display = 'block';
        });
    });
});
</script>


    </body>
</html>
