<?php
session_start();
require 'connection.php';
use PHPMailer\PHPMailer\PHPMailer;
      use PHPMailer\PHPMailer\Exception;
if (!isset($_SESSION['a49r-aN3c03639dr92Cb1cK6cb^6bf494035c05a%4eC1ddQa61c9d552*Pdu34d1e4e85992ba+bR3Pe5f6g8d0664/055758e06707127h8ij0klrLb9db021bTQ0bf0a6H'])) {
    echo '<script>location.href="index"</script>';
    exit;
}
$user_id = $_SESSION['a49r-aN3c03639dr92Cb1cK6cb^6bf494035c05a%4eC1ddQa61c9d552*Pdu34d1e4e85992ba+bR3Pe5f6g8d0664/055758e06707127h8ij0klrLb9db021bTQ0bf0a6H'];
$get_user_id = mysqli_query($con, "SELECT * FROM company WHERE C_ID = $user_id");
if ($get_user_id === false) {
    echo "<b>Error:</b> " . mysqli_error($con);
    exit;
}
if (mysqli_num_rows($get_user_id) > 0) {
    $user_info = mysqli_fetch_assoc($get_user_id);
} else {
    echo '<script>location.href="signout"</script>';
    exit;
}

$companyLogoPath = '';
$companyLogo = trim((string)$user_info['C_Logo']);
if ($companyLogo !== '') {
    $companyLogoFsPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $companyLogo);
    if (file_exists($companyLogoFsPath)) {
        $companyLogoPath = $companyLogo;
    }
}

$reportDate = isset($_GET['report_date']) ? trim((string)$_GET['report_date']) : '';
$reportDateFrom = isset($_GET['report_from']) ? trim((string)$_GET['report_from']) : '';
$reportDateTo = isset($_GET['report_to']) ? trim((string)$_GET['report_to']) : '';

if ($reportDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $reportDate)) {
    $reportDate = '';
}
if ($reportDateFrom !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $reportDateFrom)) {
    $reportDateFrom = '';
}
if ($reportDateTo !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $reportDateTo)) {
    $reportDateTo = '';
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Rwanda-Bus || Agency Dashboard</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700;800&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="./css/admin_panel.css" />
    <link rel="stylesheet" href="./css/agency_panel.css" />
  </head>
  <body>
    <button class="humburger">&#9776;</button>
    <div class="responsive_nav">
      <h1>AGENCY PANEL</h1>
    </div>
    <div class="agency_admin_body">
      <aside class="agency_admin_aside">
        <h1>Agency</h1>
        
        <div class="agency_admin_links">
          <a href="agency_panel?dashboard" class="sidebar-item"><i class='bx bxs-dashboard'></i> Dashboard</a>
          
          <div class="sidebar-item dropdown">
            <div class="dropbtn"><i class='bx bx-bar-chart-alt-2'></i> Reports <span class="dropdown-arrow">›</span></div>
            <div class="dropdown-content">
              <a href="agency_panel?drivers_report">Drivers Report</a>
              <a href="agency_panel?cars_report">Cars Report</a>
              <a href="agency_panel?balance">Balance Report</a>
              <a href="agency_panel?destinations_report">Destinations Report</a>
            </div>
          </div>

          <div class="sidebar-item dropdown">
            <div class="dropbtn"><i class='bx bx-id-card'></i> Drivers <span class="dropdown-arrow">›</span></div>
            <div class="dropdown-content">
              <a href="agency_panel?drivers">Show Drivers</a>
              <a href="agency_panel?add_drivers">Add New Driver</a>
            </div>
          </div>

          <div class="sidebar-item dropdown">
            <div class="dropbtn"><i class='bx bxs-bus'></i> Cars <span class="dropdown-arrow">›</span></div>
            <div class="dropdown-content">
              <a href="agency_panel?cars">Show Cars</a>
              <a href="agency_panel?add_cars">Add New Car</a>
              <a href="agency_panel?show_car_to_leave">Show Car to Leave</a>
              <a href="agency_panel?add_car_to_leave">Add Car to Leave</a>
            </div>
          </div>

          <div class="sidebar-item dropdown">
            <div class="dropbtn"><i class='bx bx-map'></i> Destinations <span class="dropdown-arrow">›</span></div>
            <div class="dropdown-content">
              <a href="agency_panel?destinations">Show Destinations</a>
              <a href="agency_panel?add_destinations">Add New Destination</a>
            </div>
          </div>

          <div class="sidebar-item dropdown">
            <div class="dropbtn"><i class='bx bxs-user-detail'></i> Clients <span class="dropdown-arrow">›</span></div>
            <div class="dropdown-content">
              <a href="agency_panel?clients">Clients Pending</a>
              <a href="agency_panel?clients_paid">Clients Paid</a>
            </div>
          </div>
        </div>
      </aside>
      
      <div class="agency_admin_container">
        <header class="panel-topbar">
          <div class="panel-topbar-left">
            <i class='bx bx-menu-alt-left'></i>
            <strong>RWANDA BUSS</strong>
          </div>
          <div class="panel-topbar-right profile-menu">
            <button type="button" class="profile-trigger" aria-expanded="false">
              <span class="profile-avatar<?php echo $companyLogoPath !== '' ? ' has-logo' : ''; ?>">
                <?php if ($companyLogoPath !== '') { ?>
                  <img src="<?php echo htmlspecialchars($companyLogoPath); ?>" alt="<?php echo htmlspecialchars($user_info["C_Name"]); ?> logo">
                <?php } else { ?>
                  <i class='bx bx-user-circle'></i>
                <?php } ?>
              </span>
              <span><?php echo htmlspecialchars($user_info["C_Name"]); ?></span>
              <i class='bx bx-chevron-down profile-caret'></i>
            </button>
            <div class="profile-dropdown">
              <a href="agency_panel?change_password"><i class='bx bx-lock'></i> Change Password</a>
              <a href="signout"><i class='bx bx-log-out'></i> Sign out</a>
            </div>
          </div>
        </header>
        <section class="panel-overview">
          <h2>Dashboard Overview</h2>
          <p>Welcome back, <?php echo htmlspecialchars($user_info["C_Name"]); ?>. Here is what is happening today.</p>
        </section>
      <!-- START DASHBOARD -->
      <?php
      if(isset($_GET["dashboard"])) {
      ?>
      <title>Rwanda-Bus || Dashboard</title>
        <?php
          $carsTotal = 0;
          $driversTotal = 0;
          $destinationsTotal = 0;
          $pendingClients = 0;
          $currentBalance = 0;

          $carsQ = mysqli_query($con, "SELECT COUNT(Car_Id) AS total FROM cars WHERE C_Id='$user_id'") or die(mysqli_error($con));
          if ($carsQ && mysqli_num_rows($carsQ) > 0) { $carsTotal = (int)mysqli_fetch_assoc($carsQ)['total']; }

          $driversQ = mysqli_query($con, "SELECT COUNT(Emp_Id) AS total FROM employeers WHERE C_Id='$user_id'") or die(mysqli_error($con));
          if ($driversQ && mysqli_num_rows($driversQ) > 0) { $driversTotal = (int)mysqli_fetch_assoc($driversQ)['total']; }

          $destinationQ = mysqli_query($con, "SELECT COUNT(D_Id) AS total FROM destination WHERE C_Id='$user_id'") or die(mysqli_error($con));
          if ($destinationQ && mysqli_num_rows($destinationQ) > 0) { $destinationsTotal = (int)mysqli_fetch_assoc($destinationQ)['total']; }

          $pendingQ = mysqli_query($con, "SELECT COUNT(B_Id) AS total FROM booking b INNER JOIN cars_to_leave ct ON ct.id=b.Id INNER JOIN cars c ON c.Car_Id=ct.Car_Id WHERE c.C_Id='$user_id' AND b.activityi='wait...'");
          if ($pendingQ && mysqli_num_rows($pendingQ) > 0) { $pendingClients = (int)mysqli_fetch_assoc($pendingQ)['total']; }

          $balanceQ = mysqli_query($con, "SELECT COALESCE(SUM(locations.price * booking.Seat_Count),0) as totalamount FROM cars_to_leave INNER JOIN booking ON cars_to_leave.id=booking.Id INNER JOIN cars ON cars.Car_Id=cars_to_leave.Car_Id INNER JOIN destination ON destination.D_Id=cars_to_leave.D_Id INNER JOIN locations ON locations.L_id=destination.L_id WHERE cars.C_Id='$user_id' AND booking.activityi='activated'");
          if ($balanceQ && mysqli_num_rows($balanceQ) > 0) { $currentBalance = (int)mysqli_fetch_assoc($balanceQ)['totalamount']; }
        ?>
        <div class="stats-grid">
          <div class="stat-card"><div class="stat-icon"><i class='bx bxs-bus'></i></div><div><h3><?php echo $carsTotal; ?></h3><p>Total Cars</p></div></div>
          <div class="stat-card"><div class="stat-icon"><i class='bx bx-id-card'></i></div><div><h3><?php echo $driversTotal; ?></h3><p>Total Drivers</p></div></div>
          <div class="stat-card"><div class="stat-icon"><i class='bx bx-map'></i></div><div><h3><?php echo $destinationsTotal; ?></h3><p>Destinations</p></div></div>
          <div class="stat-card"><div class="stat-icon"><i class='bx bxs-user-detail'></i></div><div><h3><?php echo $pendingClients; ?></h3><p>Pending Clients</p></div></div>
          <div class="stat-card stat-card-wide"><div class="stat-icon"><i class='bx bx-wallet'></i></div><div><h3><?php echo number_format($currentBalance); ?> RWF</h3><p>Current Balance</p></div></div>
        </div>
      <?php
      } 
      
      else if (isset($_GET["change_password"])) {
?>
<title>Rwanda-Bus || Change Password</title>
<div class="agency_cars_creation_form">
    <form action="brain2" method="post" onsubmit="return validatePassword()">
        <h1><u>Change Password</u></h1>
        <input type="password" id="ibanga1" name="ibanga1" placeholder="Current password" required/>
        <input type="password" id="ibanga2" name="ibanga2" placeholder="New password" required/>
        <input type="password" id="ibanga3" name="ibanga3" placeholder="Confirm new password" required/>
        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
            <input type="checkbox" id="showPasswords" onchange="togglePasswordVisibility()"> 
            <span>Show Passwords</span>
        </label>
        <input type="submit" name="hinduraIbanga" class="agency_send_button" value="Change"/>
    </form>
</div>
<?php
      }

      else if(isset($_GET["cars"])) {
      ?>


      <!-- START CARS -->
      <title>Rwanda-Bus || Cars</title>
<?php
$showCars=mysqli_query($con,"SELECT C.*,E.* FROM cars C, employeers E WHERE E.Emp_Id=C.Emp_Id AND E.C_Id='$user_id' AND C.C_Id='$user_id' ORDER BY Car_Plaque ASC") or die(mysqli_error($con));
if (mysqli_num_rows($showCars)>0){
?>
<form method="post">
        <div class="agency_car_search">
          <input type="search" name="car_search" id="car_search_engine" class="car_search_engine" placeholder="Car Search" required/>
          <input type="submit" value="Search" name="shaka_car" id="car_search_button" class="car_search_button"/>
        </div>
</form>
<?php
} else {
?>
        <div style="max-width: 600px;" class="agency_car_search">
          <input style="font-size: 1.9em;" type="button" class="car_search_engine" value="Sorry, you don't have a car."/>
          <input style="font-size: 1em;width: 20em;" type="button" class="car_search_button" value="CLICK HERE TO ADD A CAR" onclick="kwinjiza_shoferi()">
        </div>
        <script>
          function kwinjiza_shoferi() {
            location.href="agency_panel?add_cars";
          }
        </script>
<?php
}
if (isset($_POST["shaka_car"])) {
  $car_search = mysqli_real_escape_string($con, htmlspecialchars($_POST['car_search']));
$showCars=mysqli_query($con,"SELECT C.*,E.* FROM cars C, employeers E WHERE E.Emp_Id=C.Emp_Id AND Car_Plaque LIKE '%$car_search%' AND E.C_Id='$user_id' ORDER BY Car_Plaque ASC") or die(mysqli_error($con));
if (mysqli_num_rows($showCars)>0){
?>
<table>
            <tr>
              <th>N<sup><u>o</u></sup></th>
              <th>Plate number</th>
              <th>Seats number</th>
              <th>Driver Name</th>
              <th>Driver Phone Number</th>
              <th>Actions</th>
            </tr>
<?php
$count = 0;
while($car=mysqli_fetch_assoc($showCars)){
  $count++;
?>
            <tr>
              <td><?php echo $count; ?></td>
              <td><?php echo $car["Car_Plaque"]; ?></td>
              <td><?php echo $car["Number_Place"]; ?></td>
              <td><?php echo $car["Emp_Fname"]." ".$car["Emp_Lname"]; ?></td>
              <td><?php echo $car["Emp_Phone"]; ?></td>
              <td style="text-align: center;">
                <a href="agency_panel?upCar=<?php echo $car["Car_Id"]."imodoka".$car["Emp_Id"]; ?>">UPDATE</a>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <a href="agency_panel?delCar=<?php echo $car["Car_Id"]; ?>" onclick="return confirm('Are you sure you want to delete a car of the following:\n\n&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Plate number: <?php echo $car['Car_Plaque']; ?>\n\nIf yes, click OK')">DELETE</a>
              </td>
            </tr>
<?php
}
?>
          </table>
                  </form>
                </div>
</div>
<?php
} else {
?>
 
 <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Sorry, <span style="background-color: black;color: white;border-radius: 3px;"><?php echo $car_search; ?></span> was not found.</h2>
          <input type="button" class="agency_send_button" value="CLOSE" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?cars";
        }
        </script>
<?php
}
?>
<?php
} else {
?>
        <div class="agency_cars_table">
          <table>
<?php
$showCars=mysqli_query($con,"SELECT C.*,E.* FROM cars C, employeers E WHERE E.Emp_Id=C.Emp_Id AND E.C_Id='$user_id' ORDER BY Car_Plaque ASC") or die(mysqli_error($con));
if (mysqli_num_rows($showCars)>0){
?>
            <tr>
              <th>N<sup><u>o</u></sup></th>
              <th>Plate number</th>
              <th>Seats number</th>
              <th>Driver Name</th>
              <th>Driver Phone Number</th>
              <th>Actions</th>
            </tr>
<?php
$count = 0;
while($car=mysqli_fetch_assoc($showCars)){
  $count++;
?>
            <tr>
              <td><?php echo $count; ?></td>
              <td><?php echo $car["Car_Plaque"]; ?></td>
              <td><?php echo $car["Number_Place"]; ?></td>
              <td><?php echo $car["Emp_Fname"]." ".$car["Emp_Lname"]; ?></td>
              <td><?php echo $car["Emp_Phone"]; ?></td>
              <td style="text-align: center;">
                <a href="agency_panel?upCar=<?php echo $car["Car_Id"]."imodoka".$car["Emp_Id"]; ?>">UPDATE</a>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <a href="agency_panel?delCar=<?php echo $car["Car_Id"]; ?>" onclick="return confirm('Are you sure you want to delete a car of the following:\n\n&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Plate number: <?php echo $car['Car_Plaque']; ?>\n\nIf yes, click OK')">DELETE</a>
              </td>
            </tr>
<?php
}
}
}
?>
          </table>
                  </form>
                </div>
        </div>
        <?php
      }
      //start balance
      else if(isset($_GET['balance'])){
       $dateCondition = "";
       if ($reportDateFrom !== '') {
          $from = mysqli_real_escape_string($con, $reportDateFrom);
          $dateCondition .= " AND DATE(cars_to_leave.date_car_to) >= '$from'";
       }
       if ($reportDateTo !== '') {
          $to = mysqli_real_escape_string($con, $reportDateTo);
          $dateCondition .= " AND DATE(cars_to_leave.date_car_to) <= '$to'";
       }

       $ss=" SELECT COALESCE(SUM(locations.price * booking.Seat_Count),0) as totalamount
             FROM cars_to_leave
             INNER JOIN booking ON cars_to_leave.id=booking.Id
             INNER JOIN cars ON cars.Car_Id=cars_to_leave.Car_Id
             INNER JOIN company ON company.C_Id=cars.C_Id
             INNER JOIN destination ON destination.D_Id=cars_to_leave.D_Id
             INNER JOIN locations ON locations.L_id=destination.L_id
             WHERE company.C_Id='$user_id' AND booking.activityi='activated' $dateCondition";
       $qw=mysqli_query($con,$ss);
       $balanceValue = 0;
       if($qw && mysqli_num_rows($qw)>0){
          $tt = mysqli_fetch_assoc($qw);
          $balanceValue = (int)$tt['totalamount'];
       }
?>
      <div class="report-toolbar">
        <form method="get" class="report-filter-form">
          <input type="hidden" name="balance" value="">
          <label for="report_from">From</label>
          <input type="date" id="report_from" name="report_from" value="<?php echo htmlspecialchars($reportDateFrom); ?>">
          <label for="report_to">To</label>
          <input type="date" id="report_to" name="report_to" value="<?php echo htmlspecialchars($reportDateTo); ?>">
          <button type="submit" class="agency_send_button">Apply</button>
        </form>
        <a href="agency_panel?balance" class="report-clear-link">Clear Filter</a>
      </div>
      <div class="report-summary">
        <h1>Total Amount: <?php echo number_format($balanceValue); ?> RWF</h1>
      </div>
<?php
      }
      //end of balance
      //Start To Showing clients
      else if(isset($_GET['clients'])){
$sel="SELECT booking.B_Id,booking.P_Names,booking.P_Phone,booking.P_Email,
 cars_to_leave.Time_to_leave,cars.Car_Plaque,company.C_Id ,locations.L_from,
 locations.L_to,locations.price,booking.Seat_Count,booking.Seat_Number,booking.Ticket_Code,(locations.price * booking.Seat_Count) AS total_price FROM cars_to_leave INNER JOIN booking ON 
 cars_to_leave.id=booking.Id INNER JOIN cars ON cars.Car_Id=cars_to_leave.Car_Id INNER JOIN 
 company ON company.C_Id=cars.C_Id inner join destination on 
 destination.D_Id=cars_to_leave.D_Id inner join locations on locations.L_id=destination.L_id 
 WHERE company.C_Id=$user_id AND booking.activityi='wait...'";
          $queryy=mysqli_query($con,$sel);
          if(mysqli_num_rows($queryy) > 0){
          ?>
          <div class="available_cars_table">
            <h1><center> CLIENTS PENDING </center></h1>
          <table>
            <tr>
              <th>
                N<sup><u>o</u></sup>
              </th>
              <th>Client Names</th>
              <th>Phone Number</th>
              <th>Email</th>
              <th>Time</th>
              <th>Location</th>
              <th>Seat(s)</th>
              <th>Selected Seat</th>
              <th>Ticket No</th>
              <th>Price</th>
              <th>Car</th>
              <th>Activate</th>
            </tr>
          <?php
            $count=0;
            while($rrr=mysqli_fetch_array($queryy)){
              $count++;
              ?>
            <tr>
              <td><?php echo $count;?></td>
              <td><?php echo $rrr['P_Names'];?></td>
              <td><?php echo $rrr['P_Phone'];?></td>
              <td><?php echo $rrr['P_Email'];?></td>
              <td><?php echo $rrr['Time_to_leave'];?></td>
              <td><?php echo $ahoAgiye= $rrr['L_from']."-".$rrr['L_to'];?></td>
              <td><?php echo $rrr['Seat_Count'];?></td>
              <td><?php echo (int)$rrr['Seat_Number']; ?></td>
              <td><?php echo htmlspecialchars($rrr['Ticket_Code']); ?></td>
              <td><?php echo $rrr['total_price'];?> RWF</td>
              <td><?php echo $rrr['Car_Plaque'];?></td>
              <td><a href="agency_panel?actv_custom=<?php echo (int)$rrr['B_Id']; ?>" style="background-color:orange;">Activate</td>
            </tr>
          
              <?php
            }
          }
          else{
            echo "<h1><center style='color:orange;'>We don't have Pending client<center> </h1>";
            }?>
            </table>
          </div><?php
        }
      //End To Showing Clients
      //start to activate client
      
      else if(isset($_GET['actv_custom'])){
        $iyiId = (int)mysqli_real_escape_string($con, htmlspecialchars($_GET['actv_custom']));
        $ticketInfoSql = "SELECT booking.B_Id, booking.P_Names, booking.P_Email, booking.Seat_Number, booking.Ticket_Code,
                                 cars_to_leave.Time_to_leave, cars.Car_Plaque, locations.L_from, locations.L_to,
                                 (locations.price * booking.Seat_Count) AS total_price
                          FROM booking
                          INNER JOIN cars_to_leave ON cars_to_leave.id = booking.Id
                          INNER JOIN cars ON cars.Car_Id = cars_to_leave.Car_Id
                          INNER JOIN destination ON destination.D_Id = cars_to_leave.D_Id
                          INNER JOIN locations ON locations.L_id = destination.L_id
                          WHERE booking.B_Id='$iyiId' AND cars.C_Id='$user_id' LIMIT 1";
        $ticketInfoQ = mysqli_query($con, $ticketInfoSql);
        if ($ticketInfoQ && mysqli_num_rows($ticketInfoQ) > 0) {
          $ticketInfo = mysqli_fetch_assoc($ticketInfoQ);
          $up=mysqli_query($con,"UPDATE booking SET activityi = 'activated' WHERE B_Id = '$iyiId';");
          if($up==true){
            $iyiZina = $ticketInfo['P_Names'];
            $iyEmail = $ticketInfo['P_Email'];
            $iyiSaha = $ticketInfo['Time_to_leave'];
            $iyiLocation = $ticketInfo['L_from']."-".$ticketInfo['L_to'];
            $iyiMafaranga = $ticketInfo['total_price'];
            $iyiPlaque = $ticketInfo['Car_Plaque'];
            $selectedSeat = (int)$ticketInfo['Seat_Number'];
            $ticketCode = $ticketInfo['Ticket_Code'];

        require 'vendor/autoload.php';
        require 'vendor/phpmailer/phpmailer/src/Exception.php';
        require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
        require 'vendor/phpmailer/phpmailer/src/SMTP.php';
         $mail = new PHPMailer();
         $mail->CharSet =  "utf-8";
         $mail->IsSMTP();
         $mail->SMTPAuth = true;  
         $mail->Username = "foodpickup250@gmail.com";
         $mail->Password = "nzrn sdwl hjzq annw";
         $mail->SMTPSecure = "tls";
         $mail->Host = "smtp.gmail.com";
         $mail->Port = "587";
         $mail->From='foodpickup250@gmail.com';
         $mail->FromName='Online Booking Ticket';
         $mail->SMTPDebug = 0;
         $mail->AddAddress($iyEmail);
         $mail->Subject  =  'Ticket Purchase Confirmation';
         $mail->IsHTML(true);
         $mail->Body ='
         <div style="background-color: #f4f4f4;">
    <div
      style="
        width: 80%;
        margin: 0 auto;
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
      "
    >
      <div
        style="
          background-color: #ff6b00;
          color: #fff;
          padding: 10px;
          border-radius: 8px 8px 0 0;
          text-align: center;
        "
      >
        <h1>Ticket Purchase Confirmation</h1>
      </div>
      <div style="margin: 20px 0">
        <p>
            Hello <b>'.$iyiZina.'</b>,
        </p>
        <p>
          Thank you for your purchase! Your ticket is now activated.
        </p>

        <table style="border-collapse: collapse; width: 100%; margin-top: 20px">
          <tr>
            <th style="border: 1px solid #ddd;padding: 8px;text-align: left;background-color: #f2f2f2;">Agency</th>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: left">'.$user_info['C_Name'].'</td>
          </tr>
          <tr>
            <th style="border: 1px solid #ddd;padding: 8px;text-align: left;background-color: #f2f2f2;">Ticket Number</th>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: left">'.$ticketCode.'</td>
          </tr>
          <tr>
            <th style="border: 1px solid #ddd;padding: 8px;text-align: left;background-color: #f2f2f2;">Seat Number</th>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: left">'.$selectedSeat.'</td>
          </tr>
          <tr>
            <th style="border: 1px solid #ddd;padding: 8px;text-align: left;background-color: #f2f2f2;">Plate Number</th>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: left">'.$iyiPlaque.'</td>
          </tr>
          <tr>
            <th style="border: 1px solid #ddd;padding: 8px;text-align: left;background-color: #f2f2f2;">Time / Date</th>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: left">'.$iyiSaha.' / '. date('Y-m-d').'</td>
          </tr>
          <tr>
            <th style="border: 1px solid #ddd;padding: 8px;text-align: left;background-color: #f2f2f2;">Location</th>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: left">'.$iyiLocation.'</td>
          </tr>
          <tr>
            <th style="border: 1px solid #ddd;padding: 8px;text-align: left;background-color: #f2f2f2;">Ticket Price</th>
            <td style="border: 1px solid #ddd; padding: 8px; text-align: left">'.$iyiMafaranga.' RWF</td>
          </tr>
        </table>
        <p>If you have any questions, contact our support team.</p>
        <p>Best regards,<br><b>The Online Booking Ticket Team</b></p>
      </div>
    </div>
 </div>';
         if($mail->Send())
         {
?>
        <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Success! Payment activated and ticket sent by email.</h2>
          <input type="button" class="agency_send_button" value="CONTINUE" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?clients";
        }
        </script>
<?php
         }
         else
         {
?>
        <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Payment activated, but email was not sent to the client.</h2>
          <input type="button" class="agency_send_button" value="NEXT" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?clients";
        }
        </script>
<?php
         }
          }
        }
      }
      //end activate client 
      //start to showing client Done
      else if(isset($_GET['clients_paid'])){
$sel="SELECT booking.B_Id,booking.P_Names,booking.P_Phone,booking.P_Email,
 cars_to_leave.Time_to_leave,cars.Car_Plaque,company.C_Id ,locations.L_from,
 locations.L_to,locations.price,booking.Seat_Count,booking.Seat_Number,booking.Ticket_Code,(locations.price * booking.Seat_Count) AS total_price FROM cars_to_leave INNER JOIN booking ON 
 cars_to_leave.id=booking.Id INNER JOIN cars ON cars.Car_Id=cars_to_leave.Car_Id INNER JOIN 
 company ON company.C_Id=cars.C_Id inner join destination on 
 destination.D_Id=cars_to_leave.D_Id inner join locations on locations.L_id=destination.L_id 
 WHERE company.C_Id=$user_id AND booking.activityi='activated'";
          $queryy=mysqli_query($con,$sel);
          if(mysqli_num_rows($queryy) > 0){
          ?>
          <div class="available_cars_table">
            <h1><center> CLIENTS PAID </center></h1>
          <table>
            <tr>
              <th>
                N<sup><u>o</u></sup>
              </th>
              <th>Client Names</th>
              <th>Phone Number</th>
              <th>Email</th>
              <th>Time</th>
              <th>Location</th>
              <th>Seat(s)</th>
              <th>Selected Seat</th>
              <th>Ticket No</th>
              <th>Price</th>
              <th>Car</th>
            </tr>
          <?php
            $count=0;
            while($rrr=mysqli_fetch_array($queryy)){
              $count++;
              ?>
            <tr>
              <td><?php echo $count;?></td>
              <td><?php echo $rrr['P_Names'];?></td>
              <td><?php echo $rrr['P_Phone'];?></td>
              <td><?php echo $rrr['P_Email'];?></td>
              <td><?php echo $rrr['Time_to_leave'];?></td>
              <td><?php echo $rrr['L_from']."-".$rrr['L_to'];?></td>
              <td><?php echo $rrr['Seat_Count'];?></td>
              <td><?php echo (int)$rrr['Seat_Number']; ?></td>
              <td><?php echo htmlspecialchars($rrr['Ticket_Code']); ?></td>
              <td><?php echo $rrr['total_price'];?> RWF</td>
              <td><?php echo $rrr['Car_Plaque'];?></td>
            </tr>
          
              <?php
            }
          }
          else{
            echo "<h1 style='color:orange;'><center>We don't have Paid client<center></h1>";
          }?>
          </table>
        </div><?php
        }
      //end to showing client Done
      else if(isset($_GET["add_drivers"])) {
        ?>


        <!-- START ADD DRIVERS -->
      <title>Rwanda-Bus || Add Drivers</title>
        <div class="agency_cars_creation_form">
          <form action="brain2" method="post">
            <h1><u>Add Driver</u></h1>
            <input
              type="text"
              name="Emp_Fname"
              placeholder="First name"
              required
            />
            <input
              type="text"
              name="Emp_Lname"
              placeholder="Last name"
              required
            />
            <input
              type="text"
              name="Emp_Phone"
              minlength="10"
              maxlength="10"
              pattern="^(079|078|072|073)[0-9]{7}$"
              title="Please enter a 10-digit phone number starting with 079, 078, 072, or 073."
              placeholder="Phone number"
              required
            />
            <input
              type="text"
              name="Emp_Idcard"
              pattern="[0-9]+"
              title="Please enter a number. Only numeric values are allowed."
              minlength="16"
              maxlength="16"
              placeholder="National id"
              required
            />
            <input
              type="submit"
              name="C_Add_Driver"
              class="agency_send_button"
              value="Add"
            />
          </form>
        <?php
      }
      else if(isset($_GET["upCar"])) {
        $thisCar=mysqli_real_escape_string($con, htmlspecialchars($_GET["upCar"]));
        list($myModoka,$myShoferi)=explode("imodoka",$thisCar);
        $myCar=mysqli_query($con,"SELECT E.*,C.* FROM employeers E,cars C WHERE E.Emp_Id=C.Emp_Id AND E.Emp_Id='$myShoferi' AND C.Car_Id='$myModoka' AND C.C_Id='$user_id' AND E.C_Id='$user_id'") or die(mysqli_error($con));
        $iyiModoka=mysqli_fetch_assoc($myCar);
?>        
        <!-- START ADD CAR -->
      <title>Rwanda-Bus || Update Car</title>
        <div class="agency_cars_creation_form">
          <form action="brain2" method="post">
            <h1><u>Update Car</u></h1>
            <input type="text" name="back" value="<?php echo $myModoka."imodoka".$myShoferi; ?>" required hidden/>
            <input type="text" name="idImodoka" value="<?php echo $myModoka; ?>" required hidden/>
            <input type="text" name="Car_Plaque" placeholder="Plate Number: <?php echo $iyiModoka['Car_Plaque']; ?>" value="<?php echo $iyiModoka['Car_Plaque']; ?>" required/>
            <input type="text" name="Number_Place" placeholder="Number of Seats: <?php echo $iyiModoka['Number_Place']; ?>" value="<?php echo $iyiModoka['Number_Place']; ?>" required/>
            <select name="C_Driver" style="text-transform: capitalize;cursor: pointer;" required>
              <option style="background-color: rgb(255, 107, 0);color: black;font-size: 1.4em;border: 2px solid black;" value="<?php echo $iyiModoka['Emp_Id']; ?>"><?php echo $iyiModoka['Emp_Fname']," ".$iyiModoka['Emp_Lname']; ?></option>
<?php
$allDrivers=mysqli_query($con,"SELECT * FROM employeers WHERE C_Id='$user_id'") or die(mysqli_error($con));
if(mysqli_num_rows($allDrivers)>0){
  $count = 0;
  while($driver=mysqli_fetch_assoc($allDrivers)){
    $count++;
?>
              <option value="<?php echo $driver['Emp_Id']; ?>" style="background-color: rgb(255, 107, 0);color: black;font-size: 1.4em;border: 2px solid black;"><?php echo "(".$count."). ".$driver["Emp_Phone"]." (".$driver["Emp_Fname"]." ".$driver["Emp_Lname"].")"; ?></option>
<?php
  }
}
?>
            </select>
            <input type="submit" name="U_Add_Car" class="agency_send_button" value="Update"/>
          </form>
        </div>
<?php
      
      } else if(isset($_GET["delCar"])){
        $thisCar = mysqli_real_escape_string($con, htmlspecialchars($_GET["delCar"]));
        $sibaImodoka=mysqli_query($con,"DELETE FROM cars WHERE Car_Id='$thisCar' AND C_Id='$user_id'") or die(mysqli_error($con));
        if($sibaImodoka==true){
?>
        <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Well, the car was deleted successful.</h2>
          <input type="button" class="agency_send_button" value="CONTINUE" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?cars";
        }
        </script>
<?php
        } else {
?>
        <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Sorry, something went wrong. Please try again later.</h2>
          <input type="button" class="agency_send_button" value="EXIT" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?cars";
        }
        </script>
<?php
        }
      }else if(isset($_GET["add_cars"])) {
        ?>
      <title>Rwanda-Bus || Add Cars</title>
        <div class="agency_cars_creation_form">
          <form action="brain2" method="post">
            <h1><u>Add Car</u></h1>
            <input type="text" name="Car_Plaque" placeholder="Plate Number" required/>
            <input type="text" name="Number_Place" placeholder="Number of Seats" required/>
            <select name="C_Driver" style="text-transform: capitalize;cursor: pointer;" required>
              <option style="background-color: black;color: white;font-size: 1.8em;" value="" selected disabled>Select driver</option>
<?php
$allDrivers=mysqli_query($con,"SELECT * FROM employeers WHERE C_Id='$user_id'") or die(mysqli_error($con));
if(mysqli_num_rows($allDrivers)>0){
  $count = 0;
  while($driver=mysqli_fetch_assoc($allDrivers)){
    $count++;
?>
              <option value="<?php echo $driver['Emp_Id']; ?>" style="background-color: rgb(255, 107, 0);color: black;font-size: 1.4em;border: 2px solid black;"><?php echo "(".$count."). ".$driver["Emp_Phone"]." (".$driver["Emp_Fname"]." ".$driver["Emp_Lname"].")"; ?></option>
<?php
  }
} else {
?>
              <option disabled style="background-color: orange;color: black;font-size: 1.4em;">There is no driver.</option>
<?php
}
?>
            </select>
            <input type="submit" name="C_Add_Car" class="agency_send_button" value="Add"/>
          </form>
        </div>
        <?php
      }
      else if(isset($_GET["upDriver"])) {
  $thisDriver = stripslashes($_GET["upDriver"]);
  $thisDriver = mysqli_real_escape_string($con, htmlspecialchars($_GET["upDriver"]));
  $uyuMushoferi=mysqli_query($con,"SELECT * FROM employeers WHERE Emp_Id='$thisDriver'") or die(mysqli_error($con));
  $shoferi=(mysqli_fetch_assoc($uyuMushoferi));
?>
<title>Rwanda-Bus || Update Drivers</title>
  <div class="agency_cars_creation_form">
    <form action="brain2" method="post">
      <h1><u>Update Driver</u></h1>
      <input
        type="text"
        name="Emp_Fname"
        placeholder="First name: <?php echo $shoferi["Emp_Fname"]; ?>"
        value="<?php echo $shoferi["Emp_Fname"]; ?>"
        required
      />
      <input
        type="text"
        name="Emp_Lname"
        placeholder="Last name: <?php echo $shoferi["Emp_Lname"]; ?>"
        value="<?php echo $shoferi["Emp_Lname"]; ?>"
        required
      />
      <input
        type="text"
        name="Emp_Phone"
        minlength="10"
        maxlength="10"
        pattern="^(079|078|072|073)[0-9]{7}$"
        title="Please enter a 10-digit phone number starting with 079, 078, 072, or 073."
        placeholder="Phone number: <?php echo $shoferi["Emp_Phone"]; ?>"
        value="<?php echo $shoferi["Emp_Phone"]; ?>"
        required
      />
      <input
        type="text"
        name="Emp_Idcard"
        pattern="[0-9]+"
        title="Please enter a number. Only numeric values are allowed."
        minlength="16"
        maxlength="16"
        placeholder="National id: <?php echo $shoferi["Emp_Idcard"]; ?>"
        value="<?php echo $shoferi["Emp_Idcard"]; ?>"
        required
      />
      <input
        type="text" name="iShoferi" value="<?php echo $thisDriver; ?>" required hidden/>
      <input
        type="submit"
        name="U_Add_Driver"
        class="agency_send_button"
        value="Update"
      />
    </form>
<?php
}
else if(isset($_GET["delDriver"])){
        $thisDriver = mysqli_real_escape_string($con, htmlspecialchars($_GET["delDriver"]));
        $sibaShoferi=mysqli_query($con,"DELETE FROM employeers WHERE Emp_Id='$thisDriver' AND C_Id='$user_id'") or die(mysqli_error($con));
        if($sibaShoferi==true){
?>
        <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Well, a driver deleted successful.</h2>
          <input type="button" class="agency_send_button" value="CONTINUE" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?drivers";
        }
        </script>
<?php
        } else {
?>
        <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Sorry, something went wrong. Please try again later.</h2>
          <input type="button" class="agency_send_button" value="EXIT" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?drivers";
        }
        </script>
<?php
        }
      }
      else if(isset($_GET["drivers"])) {
        ?>
        <!-- END ADD DRIVERS -->
<title>Rwanda-Bus || Drivers</title>
      <?php
        $kureba_abashoferi = mysqli_query($con,"SELECT * FROM employeers WHERE C_Id='$user_id'") or die(mysqli_error($con));
        if (mysqli_num_rows($kureba_abashoferi)>0) {
      ?>
      <form method="post">
        <div class="agency_car_search">
            <input type="search" name="car_search_engine" id="car_search_engine" class="car_search_engine" placeholder="Driver Search" required/>
            <input type="submit" value="Search" name="shaka_driver" id="car_search_button" class="car_search_button"/>
          </div>
      </form>
      <?php
        }
        if(isset($_POST["shaka_driver"])) {
          $search_driver = mysqli_real_escape_string($con, htmlspecialchars($_POST["car_search_engine"]));
          $kureba_abashoferi = mysqli_query($con,"SELECT * FROM employeers WHERE (Emp_Fname LIKE '%$search_driver%' OR Emp_Lname LIKE '%$search_driver%' OR Emp_Phone LIKE '%$search_driver%' OR Emp_Idcard LIKE '%$search_driver%') AND C_Id='$user_id'") or die(mysqli_error($con));
          if (mysqli_num_rows($kureba_abashoferi)>0) {
            
?><table>
        <tr>
          <th>
            N<sup><u>o</u></sup>
          </th>
          <th>Driver Names</th>
          <th>Driver phone number</th>
          <th>Phone national identity</th>
          <th>Action</th>
        </tr>
<?php
$count = 0;
while ($shoferi=mysqli_fetch_array($kureba_abashoferi)) {
  $count++;
?>
<tr>
  <td><?php echo $count; ?></td>
  <td><?php echo $yose=$shoferi["Emp_Fname"]." ".$shoferi["Emp_Lname"] ?></td>
  <td><?php echo $phoneYe=$shoferi["Emp_Phone"]; ?></td>
  <td><?php echo $shoferi["Emp_Idcard"]; ?></td>
  <td style="text-align: center;">
    <a href="agency_panel?upDriver=<?php echo $shoferi["Emp_Id"]; ?>">UPDATE</a>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="agency_panel?delDriver=<?php echo $shoferi["Emp_Id"]; ?>" onclick="return confirm('Are you sure you want to delete a driver of the followings:\n\n Names: <?php echo $yose.'\n Phone: '.$phoneYe; ?>\n\nIf yes, click OK')">DELETE</a>
  </td>
</tr>
<?php
}
?>
</table>
</div>
<?php
          } else {
?>
        <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Sorry, <span style="background-color: black;color: white;border-radius: 3px;"><?php echo $search_driver; ?></span> was not found.</h2>
          <input type="button" class="agency_send_button" value="CLOSE" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?drivers";
        }
        </script>
<?php
          }
        } else {
      ?>

        <div class="agency_cars_table">
          <table>
        <?php
        $kureba_abashoferi = mysqli_query($con,"SELECT * FROM employeers WHERE C_Id='$user_id'") or die(mysqli_error($con));
        if (mysqli_num_rows($kureba_abashoferi)>0) {
        ?>
        <tr>
          <th>
            N<sup><u>o</u></sup>
          </th>
          <th>Driver Names</th>
          <th>Driver phone number</th>
          <th>Phone national identity</th>
          <th>Action</th>
        </tr>
        <?php
          $count = 0;
          while ($shoferi=mysqli_fetch_array($kureba_abashoferi)) {
            $count++;
        ?>
            <tr>
              <td><?php echo $count; ?></td>
              <td><?php echo $yose=$shoferi["Emp_Fname"]." ".$shoferi["Emp_Lname"] ?></td>
              <td><?php echo $phoneYe=$shoferi["Emp_Phone"]; ?></td>
              <td><?php echo $shoferi["Emp_Idcard"]; ?></td>
              <td style="text-align: center;">
                <a href="agency_panel?upDriver=<?php echo $shoferi["Emp_Id"]; ?>">UPDATE</a>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <a href="agency_panel?delDriver=<?php echo $shoferi["Emp_Id"]; ?>" onclick="return confirm('Are you sure you want to delete a driver of the followings:\n\n Names: <?php echo $yose.'\n Phone: '.$phoneYe; ?>\n\nIf yes, click OK')">DELETE</a>
              </td>
            </tr>
        <?php
          }
        } else {
        ?>
        <div style="max-width: 600px;" class="agency_car_search">
          <input style="font-size: 1.9em;" type="button" class="car_search_engine" value="Sorry, you don't have a driver."/>
          <input style="font-size: 1em;width: 20em;" type="button" class="car_search_button" value="CLICK HERE TO ADD A DRIVER" onclick="kwinjiza_shoferi()">
        </div>
        <script>
          function kwinjiza_shoferi() {
            location.href="agency_panel?add_drivers";
          }
        </script>
        <?php
        }
        ?>
          </table>
                  </form>
                </div>
        </div>
        <!-- START DRIVERS -->
      
        <?php
         }
         } else if(isset($_GET["add_cars"])) {
        ?>
        <!-- END DRIVERS -->
        
        <!-- START ADD CAR -->
      <title>Rwanda-Bus || Add Cars</title>
        <div class="agency_cars_creation_form">
          <form action="brain2" method="post">
            <h1><u>Add Car</u></h1>
            <input type="text" name="Car_Plaque" placeholder="Plate Number" required/>
            <input type="text" name="Number_Place" placeholder="Number of Seats" required/>
            <select name="C_Driver" style="text-transform: capitalize;cursor: pointer;" required>
              <option style="background-color: black;color: white;font-size: 1.8em;" value="" selected disabled>Select driver</option>
<?php
$allDrivers=mysqli_query($con,"SELECT * FROM employeers WHERE C_Id='$user_id'") or die(mysqli_error($con));
if(mysqli_num_rows($allDrivers)>0){
  $count = 0;
  while($driver=mysqli_fetch_assoc($allDrivers)){
    $count++;
?>
              <option value="<?php echo $driver['Emp_Id']; ?>" style="background-color: rgb(255, 107, 0);color: black;font-size: 1.4em;border: 2px solid black;"><?php echo "(".$count."). ".$driver["Emp_Phone"]." (".$driver["Emp_Fname"]." ".$driver["Emp_Lname"].")"; ?></option>
<?php
  }
}
?>
            </select>
            <input type="submit" name="C_Add_Car" class="agency_send_button" value="Add"/>
          </form>
        </div>
        <?php
      }
      // START ADD CAR TO LEAVE
        
        else if(isset($_GET['add_car_to_leave'])){
?>
          <div class="agency_cars_creation_form">
          <form action="brain2" method="post" id="carToLeaveForm" novalidate>
            <h1><u>Add Car To Leave</u></h1>
            <select name="C_id" style="text-transform: capitalize;cursor: pointer;" required>
              <option style="background-color: black;color: white;font-size: 1.8em;" value="" selected disabled>Select Plaque</option>
              <?php 
              $insc="SELECT * FROM cars WHERE C_Id='$user_id'";
              $cars=mysqli_query($con,$insc);
              if(mysqli_num_rows($cars)>0){
                $count = 0;
                while($r=mysqli_fetch_array($cars)){
                  $count++;
                  ?>
                  <option value="<?php echo $r['Car_Id'];?>" style="background-color: rgb(255, 107, 0);color: black;font-size: 1.4em;border: 2px solid black;"> <?php echo "(".$count."). ".$r["Car_Plaque"];?></option>
                  <?php
                }
              }
              ?>
            </select>
            <select name="c_destination" style="text-transform: capitalize;cursor: pointer;" required>
              <option style="background-color: black;color: white;font-size: 1.8em;" value="" disabled selected>Select Destination</option>
<?php
$allDestinations = mysqli_query($con, "SELECT L.*,D.* FROM locations L, destination D WHERE L.L_id=D.L_id AND D.C_Id='$user_id' ORDER BY L_from ASC") or die(mysqli_error($con));
if(mysqli_num_rows($allDestinations)>0){
  $count = 0;
  while($destination=mysqli_fetch_assoc($allDestinations)){
    $count++;
?>
              <option value="<?php echo $destination['D_Id']; ?>" style="background-color: rgb(255, 107, 0);color: black;font-size: 1.4em;border: 2px solid black;"><?php echo "(".$count."). ".$destination["L_from"]." - ".$destination["L_to"].": (Rwf ".$destination["price"].")"; ?></option>
<?php
  }
} else {
?>
<option disabled style="background-color: orange;color: black;font-size: 1.4em;border: 2px solid black;">There is no new destination.</option>
<?php
}
?>
</select>
            <label for="travel_date">Departure Date</label>
            <input type="date" id="travel_date" name="travel_date" min="<?php echo date('Y-m-d'); ?>" required />
            <div class="inline-time-fields">
              <div>
                <label for="hr">Hour</label>
                <input type="number" id="hr" name="hr" min="1" max="12" required />
              </div>
              <div>
                <label for="mn">Minutes</label>
                <input type="number" id="mn" name="min" min="0" max="59" required />
              </div>
              <div>
                <label for="ap">AM / PM</label>
                <select name="ap" id="ap" required>
                  <option value="" disabled selected>Select</option>
                  <option value="AM">AM</option>
                  <option value="PM">PM</option>
                </select>
              </div>
            </div>
            <small class="form-note">Tip: If the selected time has passed today, pick a future date.</small>

            <input type="submit" name="add_tleave_car" class="agency_send_button" value="Add"/>
          </form>
        </div>
     
<?php
        }
        // END ADD CAR TO LEAVE
      else if(isset($_GET["destinations"])) {
        $showMydestinations=mysqli_query($con,"SELECT D.*,L.* FROM destination D,locations L WHERE L.L_id=D.L_id AND D.C_Id='$user_id' ORDER BY L_from ASC") or die($con);
        if (mysqli_num_rows($showMydestinations)>0) {
        ?>
      <title>Rwanda-Bus || Destinations</title>
      <form method="post">
        <div class="agency_destination_search">
          <input type="search" name="destination_search" id="destination_search_engine" class="destination_search_engine" placeholder="Destination Search"/>
          <input type="submit" value="Search" name="shaka_destination" id="destination_search_button" class="destination_search_button"/>
        </div>
      </form>
<?php
        } else {
?>
        <div style="max-width: 600px;" class="agency_car_search">
          <input style="font-size: 1.9em;" type="button" class="car_search_engine" value="Sorry, you don't have a destination."/>
          <input style="font-size: 1em;width: 20em;" type="button" class="car_search_button" value="CLICK HERE TO ADD A DESTINATION" onclick="kwinjiza_shoferi()">
        </div>
        <script>
          function kwinjiza_shoferi() {
            location.href="agency_panel?add_destinations";
          }
        </script>
<?php
        }
if (isset($_POST["shaka_destination"])) {
  $thisCyerekezo = mysqli_real_escape_string($con, htmlspecialchars($_POST["destination_search"]));
?>
<?php
$showMydestinations=mysqli_query($con,"SELECT D.*,L.* FROM destination D,locations L WHERE (L_from LIKE '%$thisCyerekezo%' OR L_to LIKE '%$thisCyerekezo%') AND L.L_id=D.L_id AND D.C_Id='$user_id' ORDER BY L_from ASC") or die($con);
if (mysqli_num_rows($showMydestinations)>0) {
  $count=1;
?>
<table>
            <tr>
              <th>N<sup><u>o</u></sup></th>
              <th>Destinations</th>
              <th>Price</th>
              <th>Actions</th>
            </tr>
<?php
while ($myDestination=mysqli_fetch_assoc($showMydestinations)){
?>
            <tr>
              <td><?php echo $count++ ?></td>
              <td style="text-transform: capitalize;"><?php echo $ikiCyerekezo=$myDestination["L_from"]." - ".$myDestination["L_to"]; ?></td>
              <td>Rwf <?php echo $myDestination["price"]; ?></td>
              <td style="text-align: center;">
                <a href="agency_panel?upDestination=<?php echo $myDestination["L_id"]; ?>">UPDATE</a>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <a href="agency_panel?delDestination=<?php echo $myDestination["L_id"]; ?>" onclick="return confirm('Are you sure you want to delete the following destination:\n\n&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $ikiCyerekezo.'&nbsp;&nbsp;=&nbsp;&nbsp;('.$myDestination['price'].')'; ?>\n\nIf yes, click OK')">DELETE</a>
              </td>
            </tr>
<?php
  }
} else {
?>
        <div class="agency_cars_creation_form" style="margin-top: 5em;">
        <form>
          <h2>Sorry, <span style="background-color: black; color: white;border-radius: 3px;"><?php echo $thisCyerekezo; ?></span> was not found.</h2>
          <input type="button" class="agency_send_button" value="Okay" onclick="gusubiraInyuma()">
        </form>
        </div>
        <script>
        function gusubiraInyuma() {
          location.href="agency_panel?destinations";
        }
        </script>
<?php
}
?>
          </table>
        </div>
<?php
} else {
?>
        <div class="agency_destination_table">
          <table>
<?php
$showMydestinations=mysqli_query($con,"SELECT D.*,L.* FROM destination D,locations L WHERE L.L_id=D.L_id AND D.C_Id='$user_id' ORDER BY L_from ASC") or die($con);
if (mysqli_num_rows($showMydestinations)>0) {
  $count=1;
?>
            <tr>
              <th>N<sup><u>o</u></sup></th>
              <th>Destinations</th>
              <th>Price</th>
              <th>Actions</th>
            </tr>
<?php
while ($myDestination=mysqli_fetch_assoc($showMydestinations)){
?>
            <tr>
              <td><?php echo $count++ ?></td>
              <td style="text-transform: capitalize;"><?php echo $ikiCyerekezo=$myDestination["L_from"]." - ".$myDestination["L_to"]; ?></td>
              <td>Rwf <?php echo $myDestination["price"]; ?></td>
              <td style="text-align: center;">
                <a href="agency_panel?upDestination=<?php echo $myDestination["L_id"]; ?>">UPDATE</a>
                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                <a href="agency_panel?delDestination=<?php echo $myDestination["L_id"]; ?>" onclick="return confirm('Are you sure you want to delete the following destination:\n\n&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $ikiCyerekezo.'&nbsp;&nbsp;=&nbsp;&nbsp;('.$myDestination['price'].')'; ?>\n\nIf yes, click OK')">DELETE</a>
              </td>
            </tr>
<?php
  }
}
?>
          </table>
        </div>
        <?php
      }
     }

      //Start Driver report
      else if(isset($_GET["upDestination"])) {
    $selectedDestination = $_GET["upDestination"];
    $myCyerekezo = mysqli_query($con, "SELECT L.*,D.* FROM locations L,destination D WHERE L.L_id=D.L_id AND D.L_id='$selectedDestination' AND D.C_Id='$user_id'") or die(mysqli_error($con));
            $thisCyerekezo=mysqli_fetch_assoc($myCyerekezo);
    ?>
  <title>Rwanda-Bus || Update Destinations</title>
    <div class="agency_destination_creation_form">
      <form action="brain2" method="post">
        <h1><u>Update Destination</u></h1>
        <input type="text" name="D_Id" value="<?php echo $thisCyerekezo["D_Id"]; ?>" hidden>
        <input type="text" name="L_id" value="<?php echo $thisCyerekezo["L_id"]; ?>" hidden>
        <select name="c_destination" style="text-transform: capitalize;cursor: pointer;" required>
          <option style="background-color: black;color: white;font-size: 1.8em;" value="<?php echo $thisCyerekezo["L_id"]; ?>" selected><?php echo $thisCyerekezo["L_from"]." - ".$thisCyerekezo["L_to"]; ?></option>
<?php
$allDestinations = mysqli_query($con, "SELECT * FROM locations ORDER BY L_from ASC") or die(mysqli_error($con));
if(mysqli_num_rows($allDestinations)>0){
$count = 0;
while($destination=mysqli_fetch_assoc($allDestinations)){
$count++;
?>
          <option value="<?php echo $destination["L_id"] ?>" style="background-color: rgb(255, 107, 0);color: black;font-size: 1.4em;border: 2px solid black;"><?php echo "(".$count."). ".$destination["L_from"]." - ".$destination["L_to"].": (Rwf ".$destination["price"].")"; ?></option>
<?php
}
} else {
?>
<option disabled style="background-color: orange;color: black;font-size: 1.4em;border: 2px solid black;">There is no new destination.</option>
<?php
}
?>
        </select>
        <input type="submit" name="U_destination" id="send_button" class="agency_send_button" value="Update"/>
      </form>
    </div>
    <?php
  }
  else if(isset($_GET["delDestination"])) {
    $myDestination=$_GET["delDestination"];
    $sibaIcyerekezo=mysqli_query($con,"DELETE FROM destination WHERE L_id='$myDestination' AND C_Id='$user_id'") or die(mysqli_error($con));
    if ($sibaIcyerekezo==true) {
?>
<div class="agency_cars_creation_form" style="margin-top: 5em;">
<form>
  <h2>Well, destination deleted successful.</h2>
  <input type="button" class="agency_send_button" value="BACK" onclick="gusubiraInyuma()">
</form>
</div>
<script>
function gusubiraInyuma() {
  location.href="agency_panel?destinations";
}
</script>
<?php
    } else {
?>
<div class="agency_cars_creation_form" style="margin-top: 5em;">
<form>
  <h2>Sorry, something went wrong. Please try again later.</h2>
  <input type="button" class="agency_send_button" value="BACK" onclick="gusubiraInyuma()">
</form>
</div>
<script>
function gusubiraInyuma() {
  location.href="agency_panel?destinations";
}
</script>
<?php
    }
}
      else if (isset($_GET["drivers_report"])) {
?>
<title>Rwanda-Bus || Drivers Report</title>
<div class="report-toolbar">
  <form method="get" class="report-filter-form">
    <input type="hidden" name="drivers_report" value="">
    <label for="drivers_report_date">Date</label>
    <input type="date" id="drivers_report_date" name="report_date" value="<?php echo htmlspecialchars($reportDate); ?>">
    <button type="submit" class="agency_send_button">Apply</button>
  </form>
  <div class="report-toolbar-actions">
    <a href="agency_panel?drivers_report" class="report-clear-link">Clear Filter</a>
    <a href="#" onclick="birashoboka(); return false;">Print</a>
  </div>
</div>
<div id="cyanerwose">
        <center><h1><span style="background-color: black;color: white;border-radius: 3px;">Ritco</span> <u>(Reports Of Drivers)</u></h1></center>
        <br><div class="agency_cars_table">
<?php
  $driverDateFilter = '';
  if ($reportDate !== '') {
    $safeReportDate = mysqli_real_escape_string($con, $reportDate);
    $driverDateFilter = " AND DATE(ct.date_car_to) = '$safeReportDate'";
  }
  $totalCars = mysqli_query($con, "SELECT COUNT(DISTINCT e.Emp_Id) AS total FROM employeers e LEFT JOIN cars c ON c.Emp_Id=e.Emp_Id LEFT JOIN cars_to_leave ct ON ct.Car_Id=c.Car_Id WHERE e.C_Id='$user_id' $driverDateFilter") or die(mysqli_error($con));
  $Cars = mysqli_fetch_assoc($totalCars);
  echo "<span style='font-size: 1.05em;'><b>Drivers:</b> " . (int)$Cars['total'] . (($reportDate !== '') ? " on " . htmlspecialchars($reportDate) : "") . "</span><br>";
?>
        <div class="agency_cars_table">
          <table>
        <?php
        $kureba_abashoferi = mysqli_query($con,"SELECT DISTINCT e.* FROM employeers e LEFT JOIN cars c ON c.Emp_Id=e.Emp_Id LEFT JOIN cars_to_leave ct ON ct.Car_Id=c.Car_Id WHERE e.C_Id='$user_id' $driverDateFilter ORDER BY e.Emp_Fname ASC, e.Emp_Lname ASC") or die(mysqli_error($con));
        if (mysqli_num_rows($kureba_abashoferi)>0) {
        ?>
        <tr>
          <th>N<sup><u>o</u></sup></th>
          <th>Driver Names</th>
          <th>Driver phone number</th>
          <th>Phone national identity</th>
        </tr>
        <?php
          $count = 0;
          while ($shoferi=mysqli_fetch_array($kureba_abashoferi)) {
            $count++;
        ?>
            <tr>
              <td><?php echo $count; ?></td>
              <td><?php echo $shoferi["Emp_Fname"]." ".$shoferi["Emp_Lname"] ?></td>
              <td><?php echo $shoferi["Emp_Phone"]; ?></td>
              <td><?php echo $shoferi["Emp_Idcard"]; ?></td>
            </tr>
        <?php
          }
        } else {
?>
        <tr>
          <td colspan="4">No drivers found for the selected date.</td>
        </tr>
<?php
        }
        ?>
          </table>
                </div>
        </div>
</div>
<?php
      }
      //End Driver report
      //Start Car Report
      else if (isset($_GET["cars_report"])) {
    ?>
    <title>Rwanda-Bus || Cars Report</title>
    <div class="report-toolbar">
      <form method="get" class="report-filter-form">
        <input type="hidden" name="cars_report" value="">
        <label for="cars_report_date">Date</label>
        <input type="date" id="cars_report_date" name="report_date" value="<?php echo htmlspecialchars($reportDate); ?>">
        <button type="submit" class="agency_send_button">Apply</button>
      </form>
      <div class="report-toolbar-actions">
        <a href="agency_panel?cars_report" class="report-clear-link">Clear Filter</a>
        <a href="#" onclick="birashoboka(); return false;">Print</a>
      </div>
    </div>
    <div id="cyanerwose">
            <center><h1><span style="background-color: black;color: white;border-radius: 3px;">Ritco</span> <u>(Reports Of Cars)</u></h1></center>
            <br><div class="agency_cars_table">
    <?php
      $carsDateFilter = '';
      if ($reportDate !== '') {
        $safeReportDate = mysqli_real_escape_string($con, $reportDate);
        $carsDateFilter = " AND DATE(ct.date_car_to) = '$safeReportDate'";
      }
      $totalCars = mysqli_query($con, "SELECT COUNT(DISTINCT c.Car_Id) AS total FROM cars c LEFT JOIN cars_to_leave ct ON ct.Car_Id=c.Car_Id WHERE c.C_Id='$user_id' $carsDateFilter") or die(mysqli_error($con));
      $Cars = mysqli_fetch_assoc($totalCars);
      echo "<span style='font-size: 1.05em;'><b>Cars:</b> " . (int)$Cars['total'] . (($reportDate !== '') ? " on " . htmlspecialchars($reportDate) : "") . "</span><br>";
    ?>
    <table>
    <?php
    $showCars=mysqli_query($con,"SELECT DISTINCT C.*,E.* FROM cars C INNER JOIN employeers E ON E.Emp_Id=C.Emp_Id LEFT JOIN cars_to_leave ct ON ct.Car_Id=C.Car_Id WHERE E.C_Id='$user_id' AND C.C_Id='$user_id' $carsDateFilter ORDER BY Car_Plaque ASC") or die(mysqli_error($con));
    if (mysqli_num_rows($showCars)>0){
    ?>
                <tr>
                  <th>N<sup><u>o</u></sup></th>
                  <th>Plate number</th>
                  <th>Seats number</th>
                  <th>Driver Name</th>
                  <th>Driver Phone Number</th>
                </tr>
    <?php
    $count = 0;
    while($car=mysqli_fetch_assoc($showCars)){
      $count++;
    ?>
                <tr>
                  <td><?php echo $count; ?></td>
                  <td><?php echo $car["Car_Plaque"]; ?></td>
                  <td><?php echo $car["Number_Place"]; ?></td>
                  <td><?php echo $car["Emp_Fname"]." ".$car["Emp_Lname"]; ?></td>
                  <td><?php echo $car["Emp_Phone"]; ?></td>
                </tr>
    <?php
    }
    } else {
?>
                <tr>
                  <td colspan="5">No cars found for the selected date.</td>
                </tr>
<?php
    }
    ?>
              </table>
            </div>
    </div>
    <?php
          }
          //End Car Report
          //Start Destination Report
          else if (isset($_GET["destinations_report"])) {
    ?>
    <title>Rwanda-Bus || Destinations Report</title>
    <div class="report-toolbar">
      <form method="get" class="report-filter-form">
        <input type="hidden" name="destinations_report" value="">
        <label for="dest_report_date">Date</label>
        <input type="date" id="dest_report_date" name="report_date" value="<?php echo htmlspecialchars($reportDate); ?>">
        <button type="submit" class="agency_send_button">Apply</button>
      </form>
      <div class="report-toolbar-actions">
        <a href="agency_panel?destinations_report" class="report-clear-link">Clear Filter</a>
        <a href="#" onclick="birashoboka(); return false;">Print</a>
      </div>
    </div>
    <div id="cyanerwose">
            <center><h1><span style="background-color: black;color: white;border-radius: 3px;">Ritco</span> <u>(Reports Of Destinations)</u></h1></center>
            <br>
            <div class="agency_destination_table">
    <?php
      $destDateFilter = '';
      if ($reportDate !== '') {
        $safeReportDate = mysqli_real_escape_string($con, $reportDate);
        $destDateFilter = " AND DATE(ct.date_car_to) = '$safeReportDate'";
      }
      $totalCars = mysqli_query($con, "SELECT COUNT(DISTINCT D.D_Id) AS total FROM destination D LEFT JOIN cars_to_leave ct ON ct.D_Id=D.D_Id WHERE D.C_Id='$user_id' $destDateFilter") or die(mysqli_error($con));
      $Cars = mysqli_fetch_assoc($totalCars);
      echo "<span style='font-size: 1.05em;'><b>Destinations:</b> " . (int)$Cars['total'] . (($reportDate !== '') ? " on " . htmlspecialchars($reportDate) : "") . "</span><br>";
    ?>
              <table>
    <?php
    $showMydestinations=mysqli_query($con,"SELECT DISTINCT D.*,L.* FROM destination D INNER JOIN locations L ON L.L_id=D.L_id LEFT JOIN cars_to_leave ct ON ct.D_Id=D.D_Id WHERE D.C_Id='$user_id' $destDateFilter ORDER BY L_from ASC") or die($con);
    if (mysqli_num_rows($showMydestinations)>0) {
      $count=1;
    ?>
                <tr>
                  <th>N<sup><u>o</u></sup></th>
                  <th>Destinations</th>
                  <th>Price</th>
                </tr>
    <?php
    while ($myDestination=mysqli_fetch_assoc($showMydestinations)){
    ?>
                <tr>
                  <td><?php echo $count++ ?></td>
                  <td style="text-transform: capitalize;"><?php echo $myDestination["L_from"]." - ".$myDestination["L_to"]; ?></td>
                  <td>Rwf <?php echo $myDestination["price"]; ?></td>
                </tr>
    <?php
      }
    } else {
?>
                <tr>
                  <td colspan="3">No destinations found for the selected date.</td>
                </tr>
<?php
    }
    ?>
              </table>
    <?php
          }
      
      
      //End Destination Report
       else if(isset($_GET["add_destinations"])) {
        ?>
        <!-- END DESTINATIONS -->


        <!-- START ADD -->
      <title>Rwanda-Bus || Add Destinations</title>
        <div class="agency_destination_creation_form">
          <form action="brain2" method="post">
            <h1><u>Add Destination</u></h1>
            <select name="c_destination" style="text-transform: capitalize;cursor: pointer;" required>
              <option style="background-color: black;color: white;font-size: 1.8em;" value="" disabled selected>Select Destination</option>
<?php
$allDestinations = mysqli_query($con, "SELECT * FROM locations ORDER BY L_from ASC") or die(mysqli_error($con));
if(mysqli_num_rows($allDestinations)>0){
  $count = 0;
  while($destination=mysqli_fetch_assoc($allDestinations)){
    $count++;
?>
              <option value="<?php echo $destination["L_id"] ?>" style="background-color: rgb(255, 107, 0);color: black;font-size: 1.4em;border: 2px solid black;"><?php echo "(".$count."). ".$destination["L_from"]." - ".$destination["L_to"].": (Rwf ".$destination["price"].")"; ?></option>
<?php
  }
} else {
?>
<option disabled style="background-color: orange;color: black;font-size: 1.4em;border: 2px solid black;">There is no new destination.</option>
<?php
}
?>
            </select>
            <input type="submit" name="add_destination" id="send_button" class="agency_send_button" value="Add"/>
          </form>
        </div>
        <?php
      } 
      // Start Show Car To leave
      else if(isset($_GET['show_car_to_leave']))
      {
        $se=" SELECT cars_to_leave.Time_to_leave, cars_to_leave.date_car_to, cars_to_leave.timing, cars.Car_Plaque,
         cars.Number_Place, employeers.Emp_Fname, employeers.Emp_Lname,
          employeers.Emp_Phone, destination.L_id, locations.L_from,
           locations.L_to, locations.price, company.C_Id FROM cars INNER JOIN cars_to_leave
            ON cars.Car_Id = cars_to_leave.Car_Id INNER JOIN destination ON 
            destination.D_Id = cars_to_leave.D_Id INNER JOIN employeers ON
             employeers.Emp_Id = cars.Emp_Id INNER JOIN locations 
             ON locations.L_id = destination.L_id INNER JOIN company ON company.C_Id = destination.C_Id
              WHERE company.C_Id = '$user_id' ORDER BY cars_to_leave.date_car_to ASC";
           $quer=mysqli_query($con,$se);
           $now = new DateTime();
           ?>
             <div class="agencies_table">
              <h1><center>Car To Leave</center></h1>
          <table>
            <tr>
              <th>N<sup><u>o</u></sup></th>
              <th>Plaque</th>
              <th>Place</th>
              <th>Drivers</th>
              <th>Tel</th>
              <th>Location</th>
              <th>Time</th>
              <th>Date</th>
              <th>Status</th>
            </tr>
            <?php
            $count=0;
            while($row=mysqli_fetch_array($quer)){
              $departureAt = DateTime::createFromFormat('Y-m-d h:i A', date('Y-m-d', strtotime($row['date_car_to'])) . ' ' . trim($row['Time_to_leave']));
              if (!$departureAt) {
                continue;
              }
              $count++;
              $isPast = $departureAt < $now;
            ?>
              <tr>
              <td><?php echo $count; ?></td>
              <td><?php echo $row['Car_Plaque']; ?></td>
              <td><?php echo $row['Number_Place'];?></td>
              <td><?php echo $row['Emp_Fname']." ".$row['Emp_Lname']; ?></td>
              <td><?php echo $row['Emp_Phone'] ?></td>
              <td><?php echo $row['L_from']." - ".$row['L_to']; ?></td>
              <td><?php echo $row['Time_to_leave'];?></td>
              <td><?php echo date('Y-m-d', strtotime($row['date_car_to'])); ?></td>
              <td>
                <span class="status-pill <?php echo $isPast ? 'status-past' : 'status-upcoming'; ?>">
                  <?php echo $isPast ? 'Departed' : 'Upcoming'; ?>
                </span>
              </td>
              </tr>
<?php
            }
            if ($count === 0) {
?>
            <tr>
              <td colspan="9">No scheduled departures found.</td>
            </tr>
<?php
            }
?>
       </table>
        </div> 
<?php
           }
      //End to Show car to leave
      
      else {
        ?>
        <!-- END ADD DESTINATIONS -->


        <!-- START WHEN USER USE INCORRECT LINK -->
        <?php
        ?>
        <title>Rwanda-Bus || Incorrect link</title>
        <div class="agency_destination_creation_form">
          <form action="" method="post">
            <h1>Please use correct link.</h1>
            <input type="button" class="agency_send_button" value="Okay" onmousemove="ahabanza()"/>
          </form>
        </div>
        <script>
          function ahabanza() {
            location.href="agency_panel?dashboard";
          }
        </script>
        <?php
      }
        ?>
        <!-- EMD WHEN USER USE INCORRECT LINK -->

      </div>
    </div>

    <script>
      const resBut = document.querySelector(".humburger");
      const sidebar = document.querySelector(".agency_admin_aside");
      resBut.addEventListener("click", () => {
        if (sidebar.classList != "agency_admin_aside active") {
          resBut.innerHTML = "&#10006;";
          sidebar.classList.add("active");
        } else {
          resBut.innerHTML = "&#9776;";
          sidebar.classList.remove("active");
        }
      });

      const theme = document.querySelector(".theme");
      if (theme) {
        theme.addEventListener("click", () => {
          if (document.body.classList != "dark_theme") {
            theme.innerHTML = "Light Mode";
            document.body.classList.add("dark_theme");
            sidebar.classList.remove("active");
            resBut.innerHTML = "&#9776;";
          } else {
            sidebar.classList.remove("active");
            resBut.innerHTML = "&#9776;";
            theme.innerHTML = "Dark Mode";
            document.body.classList.remove("dark_theme");
          }
        });
      }

      const selects = document.getElementsByClassName("popupDestination");
      const country = document.getElementById("destination");
      const down = document.querySelector(".selections");
      
      // Only bind handlers when destination controls exist on the current route.
      if (country) {
        country.addEventListener("click", function () {
          if (down) {
            down.classList.toggle("on");
          }
        });

        for (const select of selects) {
          select.addEventListener("click", function () {
            country.value = this.textContent;
            if (down) {
              down.classList.remove("on");
            }
          });
        }
      }
    </script>
    <script type="text/javascript">				
      function birashoboka(){
          var print_div = document.getElementById("cyanerwose");
          var print_area = window.open();
          print_area.document.write(print_div.innerHTML);
          print_area.document.close();
          print_area.focus();
          print_area.print();
          print_area.close();                        
      }                
</script>
<script>
    function validatePassword() {
      var newPassword = document.getElementById("ibanga2");
      var confirmPassword = document.getElementById("ibanga3");
      if (!newPassword || !confirmPassword) return true;
      if (newPassword.value !== confirmPassword.value) {
        alert("New password and confirm new password do not match.");
        return false;
      }
      return true;
    }

    function togglePasswordVisibility() {
      const passwordFields = document.querySelectorAll('#ibanga1, #ibanga2, #ibanga3');
      passwordFields.forEach(field => {
        if (!field) return;
        field.type = field.type === 'password' ? 'text' : 'password';
      });
    }

    function getCarToLeaveDateTime() {
      const dateInput = document.getElementById('travel_date');
      const hourInput = document.getElementById('hr');
      const minuteInput = document.getElementById('mn');
      const amPmInput = document.getElementById('ap');
      if (!dateInput || !hourInput || !minuteInput || !amPmInput) return null;

      const dateVal = dateInput.value;
      const hour = parseInt(hourInput.value, 10);
      const minute = parseInt(minuteInput.value, 10);
      const ampm = amPmInput.value;
      if (!dateVal || Number.isNaN(hour) || Number.isNaN(minute) || !ampm) return null;

      let hour24 = hour % 12;
      if (ampm === 'PM') hour24 += 12;
      const dt = new Date(dateVal + 'T00:00:00');
      dt.setHours(hour24, minute, 0, 0);
      return dt;
    }

    function setFieldError(field, message) {
      if (!field) return;
      field.classList.add('invalid-field');
      let helper = field.nextElementSibling;
      if (!helper || !helper.classList.contains('field-error')) {
        helper = document.createElement('small');
        helper.className = 'field-error';
        field.insertAdjacentElement('afterend', helper);
      }
      helper.textContent = message;
    }

    function clearFieldError(field) {
      if (!field) return;
      field.classList.remove('invalid-field');
      const helper = field.nextElementSibling;
      if (helper && helper.classList.contains('field-error')) {
        helper.remove();
      }
    }

    function validateField(field) {
      if (!field || field.type === 'hidden' || field.type === 'button' || field.type === 'submit') return true;
      clearFieldError(field);

      if (field.hasAttribute('required') && !String(field.value || '').trim()) {
        setFieldError(field, 'This field is required.');
        return false;
      }

      if (field.name === 'Number_Place') {
        const seats = parseInt(field.value, 10);
        if (Number.isNaN(seats) || seats <= 0) {
          setFieldError(field, 'Seats must be a positive number.');
          return false;
        }
      }

      if (!field.checkValidity()) {
        setFieldError(field, field.title || 'Please enter a valid value.');
        return false;
      }
      return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
      const forms = document.querySelectorAll('.agency_admin_container form');
      forms.forEach(function (form) {
        const fields = form.querySelectorAll('input, select, textarea');
        fields.forEach(function (field) {
          field.addEventListener('input', function () {
            validateField(field);
          });
          field.addEventListener('change', function () {
            validateField(field);
          });
        });

        form.addEventListener('submit', function (event) {
          let isValid = true;
          let firstInvalid = null;
          fields.forEach(function (field) {
            const ok = validateField(field);
            if (!ok && !firstInvalid) {
              firstInvalid = field;
            }
            isValid = isValid && ok;
          });

          if (form.id === 'carToLeaveForm') {
            const departureAt = getCarToLeaveDateTime();
            if (!departureAt) {
              isValid = false;
            } else {
              const now = new Date();
              if (departureAt <= now) {
                isValid = false;
                const dateInput = document.getElementById('travel_date');
                setFieldError(dateInput, 'Please choose a future departure date/time.');
                if (!firstInvalid) firstInvalid = dateInput;
              }
            }
          }

          if (form.querySelector('#ibanga2') && form.querySelector('#ibanga3') && !validatePassword()) {
            isValid = false;
            firstInvalid = firstInvalid || form.querySelector('#ibanga2');
          }

          if (!isValid) {
            event.preventDefault();
            if (firstInvalid && typeof firstInvalid.focus === 'function') firstInvalid.focus();
          }
        });
      });
    });
</script>
<script>
    const agencyProfileMenu = document.querySelector(".profile-menu");
    const agencyProfileTrigger = document.querySelector(".profile-trigger");
    if (agencyProfileMenu && agencyProfileTrigger) {
        agencyProfileTrigger.addEventListener("click", function(event) {
            event.stopPropagation();
            agencyProfileMenu.classList.toggle("open");
            this.setAttribute("aria-expanded", agencyProfileMenu.classList.contains("open") ? "true" : "false");
        });

        document.addEventListener("click", function(event) {
            if (!agencyProfileMenu.contains(event.target)) {
                agencyProfileMenu.classList.remove("open");
                agencyProfileTrigger.setAttribute("aria-expanded", "false");
            }
        });
    }
</script>
<script>
    // Sidebar dropdown toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const dropdowns = document.querySelectorAll('.agency_admin_links .dropdown');
        
        dropdowns.forEach(dropdown => {
            const dropbtn = dropdown.querySelector('.dropbtn');
            
            if (dropbtn) {
                dropbtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Close all other dropdowns
                    dropdowns.forEach(other => {
                        if (other !== dropdown) {
                            other.classList.remove('active');
                        }
                    });
                    
                    // Toggle current dropdown
                    dropdown.classList.toggle('active');
                });
            }
        });
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.agency_admin_links')) {
                dropdowns.forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            }
        });
    });
</script>
<script src="js/notifications.js"></script>
<script src="js/chatbot.js"></script>
</body>
</html>




