
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Add icon library -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia&effect=fire">
<style>
* {box-sizing: border-box}
.mySlides1, .mySlides2 {display: none}
img {vertical-align: middle;}

/* Slideshow container */
.slideshow-container {
  max-width: 500px;
  position: relative;
  margin: auto;
}

/* Next & previous buttons */
.prev, .next {
  cursor: pointer;
  position: absolute;
  top: 50%;
  width: auto;
  padding: 16px;
  margin-top: -22px;
  color: black;
  font-weight: bold;
  font-size: 18px;
  transition: 0.6s ease;
  border-radius: 0 3px 3px 0;
  user-select: none;
}


/* Position the "next button" to the right */
.next {
  right: 0;
  border-radius: 3px 0 0 3px;
}

/* On hover, add a grey background color */
.prev:hover, .next:hover {
  background-color: #f1f1f1;
  color: black;
}

/* The dots/bullets/indicators */
.dot {
  cursor: pointer;
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
  transition: background-color 0.6s ease;
}

.active, .dot:hover {
  background-color: #717171;
}

/* Fading animation */
.fade {
  -webkit-animation-name: fade;
  -webkit-animation-duration: 1.5s;
  animation-name: fade;
  animation-duration: 1.5s;
}

@-webkit-keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}

@keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}

/* On smaller screens, decrease text size */
@media only screen and (max-width: 300px) {
  .prev, .next,.text {font-size: 11px}
}

.checked{
  color: orange;
}
.price {
  color: grey;
  font-size: 22px;
}

.card button {
  border: none;
  outline: 0;
  padding: 10px;
  color: white;
  background-color: #000;
  text-align: center;
  cursor: pointer;
  width: 15%;
  font-size: 18px;
}

.card button:hover {
  opacity: 0.7;
}
body{
  background-color: lavender;
}
.btn {
  background-color: Black;
  border: none;
  color: white;
  padding: 12px 16px;
  font-size: 16px;
  cursor: pointer;
}
/* Darker background on mouse-over */
.btn:hover {
  background-color: Red;
}
.navbar{
 overflow: hidden;
  background-color: #333;
}
.navbar a {
  float: left;
  font-size: 16px;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
}

.dropdown {
  
  float: left;
  overflow: hidden;
}

.dropdown .dropbtn {
  font-size: 16px;  
  border: none;
  outline: none;
  color: white;
  padding: 14px 16px;
  background-color: inherit;
  font-family: inherit;
  margin: 0;
}
.navbar a:hover, .dropdown:hover .dropbtn {
  background-color: red;
}
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}


.dropdown-content a {
  float: none;
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
  text-align: left;
}

.dropdown-content a:hover {
  background-color: lavender;
}

.dropdown:hover .dropdown-content {
  display: block;
}

.topnav-right {
  float: right;
}
.center {
  display: block;
  margin-left: auto;
  margin-right: auto;
  width: 50%;
}
</style>
</head>
<body>

<div class="navbar">
        <a href="home.php"><i class="fa fa-home"></i> Home</a>
        <a href="Shop.php"><i class="fa fa-shopping-cart"></i>Shop</a>
  <div class="dropdown">
    <button class="dropbtn">Mobiles
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">

<a href="APPLE.php">APPLE</a>
<a href="VIVO.php">VIVO</a>
<a href="REALME.php">REALME </a>
<a href="SAMSUNG.php">SAMSUNG</a>
<a href="ONE PLUS.php">ONE PLUS</a>
<a href="XIAOMI.php">XIAOMI</a>
<a href="LENOVO.php">LENOVO</a>
<a href="MOTOROLA.php">MOTOROLA</a>
 
    </div>
  </div> 
  <div class="topnav-right">
    <a href="contactus.php"><i class="fa fa-fw fa-envelope"></i> Contact</a>
     <a href="Aboutus.php"><i class="fa fa-file"></i>About Us</a> 
   
  </div>

</div>
<h1 style="text-align:center">_Samsung Versions_</h1>


<p><h2>SAMSUNG Galaxy F22 (Denim Blue, 128 GB) (6 GB RAM)</h2></p>
<div class="slideshow-container">
  <div class="mySlides1">
    <img src="s1.jpg" style="width:100%">
  </div>

  <div class="mySlides1">

<video width="400" controls>
  <source src="sam.mp4" type="video/mp4"  style="width:100%">
  <source src="sam.ogg" type="video/ogg" style="width:100%">
</video>
  </div>

  <div class="mySlides1">
    <img src="s1c.jpg" style="width:100%">
  </div>


  <div class="mySlides1">
    <img src="s1p.jpg" style="width:100%">
  </div>

  <a class="prev" onclick="plusSlides(-1, 0)">&#10094;</a>
  <a class="next" onclick="plusSlides(1, 0)">&#10095;</a>
</div>

  
  
   <p class="Price">
    <h2><small>Rs.</small>
    <span>14,499</span><h2><br>
  </p>
  <p><p><b>RAM | ROM :</b>6 GB RAM | 128 GB ROM | Expandable Upto 1 TB<br>
<b>Processor :</b>Qualcomm Snapdragon 801 Processor<br>
<b>Rear Camera :</b> 48MP + 8MP + 2MP + 2MP<br>
<b>Front Camera :</b> 13MP <br>
<b>Battery :</b> 4500 mAh Lithium-ion Polymer <br>
<b>Display :</b>16.26 cm (6.4 inch) HD+ Display<br>
</p>
  
  
</p>

</div>

<p><h2>SAMSUNG Galaxy F42 5G (Matte Black, 128 GB) (8 GB RAM)  </p>
<div class="slideshow-container">
  <div class="mySlides2">
    <img src="s2.jpg" style="width:100%">
  </div>

   <div class="mySlides2">
<video width="400" controls>
  <source src="sam2.mp4" type="video/mp4"  style="width:100%">
  <source src="sam2.ogg" type="video/ogg" style="width:100%">
</video>
  </div>

  <div class="mySlides2">
    <img src="s2c.png" style="width:100%">
  </div>

  <div class="mySlides2">
    <img src="s2p.jpg" style="width:100%">
  </div>

  <a class="prev" onclick="plusSlides(-1, 1)">&#10094;</a>
  <a class="next" onclick="plusSlides(1, 1)">&#10095;</a>
</div>


 <p class="Price">
    <small>Rs.</small>
    <span>19,990</span><br>
  </p>
 <p><p><b>RAM | ROM :</b>8 GB RAM | 128 GB ROM | Expandable Upto 1 TB<br>
<b>Processor :</b>Qualcomm Snapdragon 750G Processor<br>
<b>Rear Camera :</b>64MP + 5MP + 2MP<br>
<b>Front Camera :</b>8MP  <br>
<b>Battery :</b>5000 mAh Lithium-ion Battery<br>
<b>Display :</b>16.76 cm (6.6 inch) Full HD+ Display<br>
</p>
  
  
</div>

<script>
var slideIndex = [1,1];
var slideId = ["mySlides1", "mySlides2"]
showSlides(1, 0);
showSlides(1, 1);

function plusSlides(n, no) {
  showSlides(slideIndex[no] += n, no);
}

function showSlides(n, no) {
  var i;
   var dots = document.getElementsByClassName("dot");
  var x = document.getElementsByClassName(slideId[no]);
  if (n > x.length) {slideIndex[no] = 1}    
  if (n < 1) {slideIndex[no] = x.length}
  for (i = 0; i < x.length; i++) {
     x[i].style.display = "none";  
  }
  x[slideIndex[no]-1].style.display = "block";  
}

</script>

</body>
</html> 


  </p></h2></p></h2></h2></p>