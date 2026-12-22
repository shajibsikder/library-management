<?php

     include "connection.php";
     include "navbar.php";

?>
<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Books</title>
     <style type="text/css">
          .sarch {
               text-align:right;
          }

body {
  font-family: "Lato", sans-serif;
  transition: background-color .5s;
}

.sidenav {
  height: 100%;
  margin-top: 100px;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: var(--primary);
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;

}

.sidenav a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color:#000000;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {
  color: #f1f1f1;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}

#main {
  transition: margin-left .5s;
  padding: 16px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}

.h:hover {
     width:100%;
     height:50px;
     background-color:var(--accent);

}

     </style>
</head>
<body>

<div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
     <div style="text-align: center; font-size:20px;">

          <?php

               if(isset($_SESSION['login_user'])) {

                    echo "<img class='img-circle profile_img' height=100 width=100 src='images/".$_SESSION['pic']." '>  ";
                    echo "<br> <br>";
                    echo "Welcome,  ". $_SESSION['login_user'] . "!";
               }
               ?>
     </div>

</div>

<div id="main">

<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "300px";
  document.getElementById("main").style.marginLeft = "300px";
  document.body.style.backgroundColor = "rgba(0,0,0,0.4)";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";
  document.body.style.backgroundColor = "white";
}
</script>

     <div class="sarch">
          <form class="navbar-form" action="" method="post" name="form1">

                    <input class="form-control" type="text" class="form-control" name="search" placeholder="Search for books..." required>
                    <button type="submit" name="submit" class="btn btn-default" style="background: var(--neutral)";> <span class="glyphicon glyphicon-search"></span> Search</button>

          </form>
     </div>

     <div class="sarch">
          <form class="navbar-form" action="" method="post" name="form1">

          </form>
     </div>
     <h2> List of Books </h2>
     <?php

     if(isset($_POST['submit'])) {

          $search_term = "%" . $_POST['search'] . "%";
          $stmt = mysqli_prepare($db, "SELECT * FROM books WHERE names LIKE ? OR authors LIKE ? OR department LIKE ?");
          mysqli_stmt_bind_param($stmt, "sss", $search_term, $search_term, $search_term);
          mysqli_stmt_execute($stmt);
          $q = mysqli_stmt_get_result($stmt);
               if( mysqli_num_rows($q) == 0)

                    echo "Sorry, no results found for your search.";
               else {
                     echo "<table class='table table-bordered table-hover' > ";
     echo "<tr style='background-color: var(--neutral);'>";
     echo "<th>"; echo "ID"; echo "</th>";
     echo "<th>"; echo "Book Name"; echo "</th>";
     echo "<th>"; echo "Authors"; echo "</th>";
     echo "<th>"; echo "Edition"; echo "</th>";
     echo "<th>"; echo "Status"; echo "</th>";
     echo "<th>"; echo "Quantity"; echo "</th>";
     echo "<th>"; echo "Department"; echo "</th>";
     echo "</tr>";

     while($row = mysqli_fetch_assoc($q)) {
          echo "<tr>";
          echo "<td>"; echo $row['bid']; echo "</td>";
          echo "<td>"; echo $row['names']; echo "</td>";
          echo "<td>"; echo $row['authors']; echo "</td>";
          echo "<td>"; echo $row['edition']; echo "</td>";
          echo "<td>"; echo $row['status']; echo "</td>";
          echo "<td>"; echo $row['quantity']; echo "</td>";
          echo "<td>"; echo $row['department']; echo "</td>";
          echo "</tr>";
     }
     echo "</table>";
               }
      }

else {

     $res=mysqli_query($db,"SELECT * FROM books");

     echo "<table class='table table-bordered table-hover' > ";
     echo "<tr style='background-color: var(--neutral);'>";
     echo "<th>"; echo "ID"; echo "</th>";
     echo "<th>"; echo "Book Name"; echo "</th>";
     echo "<th>"; echo "Authors"; echo "</th>";
     echo "<th>"; echo "Edition"; echo "</th>";
     echo "<th>"; echo "Status"; echo "</th>";
     echo "<th>"; echo "Quantity"; echo "</th>";
     echo "<th>"; echo "Department"; echo "</th>";
     echo "</tr>";

     while($row = mysqli_fetch_assoc($res)) {
          echo "<tr>";
          echo "<td>"; echo $row['bid']; echo "</td>";
          echo "<td>"; echo $row['names']; echo "</td>";
          echo "<td>"; echo $row['authors']; echo "</td>";
          echo "<td>"; echo $row['edition']; echo "</td>";
          echo "<td>"; echo $row['status']; echo "</td>";
          echo "<td>"; echo $row['quantity']; echo "</td>";
          echo "<td>"; echo $row['department']; echo "</td>";
          echo "</tr>";
     }
     echo "</table>";
}

if(isset($_POST['submit1'])) {
    echo "Hey Hacker, What you are doing here!!!";
     }
       ?>
     </div>
</body>
</html>
