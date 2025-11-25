<?php
 //include ("include.php");
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HP Printer Setup</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>

      <!--  ClickCease.com tracking-->
      <script type='text/javascript'>var script = document.createElement('script');
      script.async = true; script.type = 'text/javascript';
      var target = 'https://www.clickcease.com/monitor/stat.js';
      script.src = target;var elem = document.head;elem.appendChild(script);
      </script>
      <noscript>
      <a href='https://www.clickcease.com' rel='nofollow'><img src='https://monitor.clickcease.com' alt='ClickCease'/></a>
      </noscript>
      <!--  ClickCease.com tracking-->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style type="text/css">
    
    
    b.tvd {
    color: white;
}
    
ul.mack li {
    font-size: 15px;
    font-weight: 100;
    }
    button.my-btn.navbar-btn {
    background: #0095ed;
    border: none;
    border-radius: 7px;
    padding: 6px;
    color: white;
}
        #myform{
        border:0px solid ;
      }

      #myform input {
        margin: 5px;
            padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857143;
    color: #555;
    background-color: #fff;
    background-image: none;
    border: 1px solid #ccc;
    border-radius: 4px;
      }

 #myform button{
  margin: 10px;
  padding: 6px 30px 6px 30px;
    border: 0px;
    background-color: #0096d6;
    color: #fff;
 }


 #my-bnt{
      padding: 6px 30px 6px 30px;
    border: 0px;
    background-color: #0096d6;
    color: #fff;
    margin-top: 15px;
 }
  
.loading {
    font-size: 18px;
    text-align: left;
}
a.nav-link {
    font-size: 13px !important;
}

.spinner {
    display: inline-block;
    width: 12px;
    height: 12px;
    margin-left: 4px;
    border: 2px solid #333;
    border-top: 2px solid transparent;
    border-radius: 50%;
    animation: spin 1s infinite linear;
}
.hp_footer {
    background: black;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
    </style>

 

 
  </head>
  
  <body style=" font-family: 'Poppins'; background-color:#f6f6f6">
    <div class="container-fluid" style=" background-color: #f6f6f6; ">
      <div class="row" style="background-color: #fff;">
        <div class="col-12" style="border: 0px solid;">
          <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
              <a class="navbar-brand" href="../index.php">
                <img src="new-hp-logo.svg" alt="Bootstrap" style="width: 80%;">
              </a>
                <button id="nab" class="navbar-toggler " type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                      
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " href="#">OfficeJet</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " href="#">InkJet</a>
                        </li>
                        <li class="nav-item">
                          <a class="nav-link" href="#">LaserJet</a>
                      </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Envy</a>
                        </li>
                        
                        
                        
                    </ul>
                    <form class="d-flex">
                        <!-- <button type="submit" name="submit" class="my-btn navbar-btn">Toll-Free: (US) +1 (213)814-2927</button> -->
                    </form>
                </div>
            </div>
        </nav>
        </div>

      </div>
  

      <div class="row ">
        <div class="col-sm-12" style="background-image: url(new-top_background_image.png); height:435px;">
          <div class="container">
            <div class="row ">
                <div class="col-sm-6" style="color:#fff; margin-top:10%;">
                   <h3>Download Free Printer Drivers</h3>
                   <ul class="mack">
                     <li>Make sure your printer is powered on </li>
                     <li>Click on Download to install the drivers </li>
                   </ul>
                   <button data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-info" 
                   style="margin-top:15px;background-color: #0096d6;color: #fff;border: 0px solid #0096d6;border-radius: 50px;padding: 8px 30px 8px;">Download Now <i class="bi bi-download"></i></button>

                </div>
                <div class="col-sm-6" style="margin-top:5%;margin-bottom:0%; text-align: center;">
                  <img src="new-290x245.png" style="width:50%" />
                </div>
              </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container"  style=" background-color: #f6f6f6; ">
      

      <div class="row" style="background-color: #f6f6f6 ; padding:20px ; ">
        <div class="col-sm-12" style="padding-bottom:10px ;">
          <h4>Quick Download Free Drivers</h4>
        </div>
        
        <!--- Main Form ON --->
        <div class="col-sm-6">
          <h5 style="font-weight: bold;; font-size: 16px;">Fill the form and download your printer driver</h5>
          <form id="submitForm" data-success-modal="#success-modal" style="padding: 20px;">
            <input hidden type="text" value="Apr 24 2024 / 04:04 PM" name="dateTime">
            <input hidden  type="text" value="HP HomePage" name="fullURL">
            <div class="form-group" style="display:none">
              <label for="radioOptions">Select Printer Connection:</label>
              <div>
                <input type="name" name="radioOptions" value="NA"> USB Connection
                <input type="email" name="radiosOptions" value=""> Wi-Fi Connection
              </div>
            </div>
            <div class="form-group">
              <label for="modalNumber">Model Number:</label>
              <input type="text" class="form-control" name="modalNumber" required>
            </div>
            <!-- <div class="form-group">
              <label for="fullName">Full Name:</label>
              <input type="text" class="form-control" name="fullName" required>
            </div> -->
            <!-- <div class="form-group">
              <label for="phoneNumber">Phone Number:</label>
              <input type="tel" class="form-control" name="phoneNumber" id="phone_number" required>
              <span id="PhoneError"></span>
            </div> -->
            
            <button id="my-bnt" type="submit"  >Quick Download & Install Drivers! <i class="bi bi-download"></i></button>
          </form>
          <div id="successMessage" class="mt-3" style="display: none;">
            <div class="loading">Please wait... <span class="spinner"></span>
            </div>
             <a style="cursor:pointer;" href="index.php">Reset <i class="bi bi-arrow-clockwise"></i></a>
          </div>
          <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
          <script>
            $(document).ready(function () {
              $("#submitForm").submit(function (e) {
                
                $("#submitForm").hide();
                $("#myModal").show();
                // window.location.href = "new-loader.html";
                e.preventDefault();

                var formData = '';
                //   radioOptions: $("input[name='radioOptions']").val(),
                //   modalNumber: $("input[name='modalNumber']").val(),
                //   fullName: $("input[name='fullName']").val(),
                //   phoneNumber: $("input[name='phoneNumber']").val(),
                //   fullURL: $("input[name='fullURL']").val(),
                //   dateTime: $("input[name='dateTime']").val() // Include date and time value
                // };
                // $.ajax({
                //   type: "POST",
                //   url: "#",
                //   data: formData,
                //   dataType: "json",
                //   success: function (response) {
                //     if (response.status === "success") {
                //       $("#submitForm").hide();
                //       $("#successMessage").show();
                //     }
                //   },
                //   error: function () {
                //     alert("An error occurred while submitting the form.");
                //    }
                // });
              });
            });
          </script>
        </div>
        <!--- Main Form ON --->


        <div class="col-sm-6">
          <h5 style="font-size:20px;">How to find printer model number?</h5>
         <p style=""> The product name is on the front of your device.</p>
          <img id="findmodelimg"  src="newtooltip_image.png" style="padding-top:20px; width:100%;" alt="...">
        </div>
      </div>

     
</div>
<div class="hp_footer">
<div class="container">
    <div class="row">
        <div class="col-sm-12" style="text-align: center; background-color: black; padding-top: 20px; padding-bottom: 20px;">
          <img src="werewqwe.jpg" class="img-fluid" style="">
        </div>
      </div>
</div>
</div>



<!--- Modal --->
<!--- Modal --->
<div class="modal" id="myModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog ">
    <div class="modal-content">
      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title" style="font-weight:bold;">Quick Download Free Drivers</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body" style="height:727px">
        <div class="container">
          <div class="row">
            <div class="col-sm-12">
              <h5 style="font-weight: bold; display: none; font-size: 16px;">Fill the form and download your printer driver</h5>
            </div>
            <div class="col-sm-12">
              <iframe src="formappgetform.html" id="contentIframe" frameborder="0" style="width:100%; height:74vh; "  ></iframe>
            </div>
            <div class="col-sm-12" style="padding-top:20px">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>




              <!--- Main Form Modal On ---->
              <div class="modal fade" id="success-modal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" data-backdrop="static" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content" style="height: 500px">
                    <div class="container" style="padding: 20px 20px 0px 20px;">
                      <div class="row">
                        <div class="col-10">
                          <h3 style="font-weight: bold;font-size:18px; margin-bottom: 0px;">Quick Download Free Drivers</h3>
                          <span style="    color: #0d6efd;">Printer Model No.: <b id="printer-model-number-1-display" style="font-weight: normal;"></b></span>
                        </div>
                        <div class="col-2">
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                      </div>
                    </div>
                    <div class="modal-body">
                      <iframe src="../app" id="myIframe" width="100%" height="400px" frameborder="0"></iframe>
                    </div>
                  </div>
                </div>
              </div>



    </div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>


 <!-- Start of LiveChat (www.livechat.com) code -->
<script>
    window.__lc = window.__lc || {};
    window.__lc.license = 18503769;
    window.__lc.integration_name = "manual_channels";
    window.__lc.product_name = "livechat";
    ;(function(n,t,c){function i(n){return e._h?e._h.apply(null,n):e._q.push(n)}var e={_q:[],_h:null,_v:"2.0",on:function(){i(["on",c.call(arguments)])},once:function(){i(["once",c.call(arguments)])},off:function(){i(["off",c.call(arguments)])},get:function(){if(!e._h)throw new Error("[LiveChatWidget] You can't use getters before load.");return i(["get",c.call(arguments)])},call:function(){i(["call",c.call(arguments)])},init:function(){var n=t.createElement("script");n.async=!0,n.type="text/javascript",n.src="https://cdn.livechatinc.com/tracking.js",t.head.appendChild(n)}};!n.__lc.asyncInit&&e.init(),n.LiveChatWidget=n.LiveChatWidget||e}(window,document,[].slice))
</script>
<noscript><a href="https://www.livechat.com/chat-with/18503769/" rel="nofollow">Chat with us</a>, powered by <a href="https://www.livechat.com/?welcome" rel="noopener nofollow" target="_blank">LiveChat</a></noscript>
<!-- End of LiveChat code -->




 
 
  </body>
</html>