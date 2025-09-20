
<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Add icon library -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Sofia&effect=fire">
<style>
  
.btn {
  background-color: royalblue;
  border: none;
  color: white;
  padding: 12px 16px;
  font-size: 16px;
  cursor: pointer;
}
/* Darker background on mouse-over */
.btn:hover {
  background-color: pink;
}
body
{
  background-image: url(bg3.jpg);
  background-position: center;
  background-repeat: no-repeat;
  background-size: cover;
  
 }
 
 h1{
   font-family: "Sofia", sans-serif;
  font-size: 60px;
  
 }
th
{
  height: 120px;
  font-size: 40px;
}
td{
  font-size: 30px;
}


.navbar {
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


.column {
  float: left;
  width: 33.3%;
  margin-bottom: 16px;
  padding: 0 8px;
}

.card {
  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
  margin: 8px;
}

.about-section {
  padding: 50px;
  text-align: center;
  background-color: #474e5d;
  color: white;
}

.container {
  padding: 0 16px;
}

.container::after, .row::after {
  content: "";
  clear: both;
  display: table;
}

.title {
  color: grey;
}

.navbar {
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

.button {
  border: none;
  outline: 0;
  display: inline-block;
  padding: 8px;
  color: white;
  background-color: #000;
  text-align: center;
  cursor: pointer;
  width: 100%;
}

.button:hover {
  background-color: #555;
}

@media screen and (max-width: 650px) {
  .column {
    width: 100%;
    display: block;
  }
}
</style>
</head>
<body>
     <div class="navbar">
   <a href="home.php"><i class="fa fa-home"></i> Home</a>
         <a href="Shop.php"><i class="fa fa-shopping-cart"></i>Shop</a>
          <div class="topnav-right">
     <a href="contactus.php"><i class="fa fa-fw fa-envelope"></i> Contact</a>
  </div>

 
</div>

<div class="about-section">
  <h1>..About US..</h1>
  <p>BUY+ is our Mobile Shopping Site.</p>
  <p>Here You can get all Famous Mobiles and Mobile related information also. By the help of information you will able to select the proper mobile. </p>
</div>
<div class="row">
  <div class="column">
    <div class="card">
      <img src="Shivali.png" alt="Shivali" style="width:100%">
      <div class="container">
        <h2>Shivali Pandhare</h2>
        <p class="title">Developer</p>
        <p><b>Diploma Student<b></p>
        <p>shivalipandhare@gmail.com.com</p>
      </div>
    </div>
  </div>


</body>
</html>
