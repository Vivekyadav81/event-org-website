<?php

class databse
{
  public $host = "localhost";
  public $user = "root";
  public $password = "";
  public $database = "registration_db";
  public $conn;


  public function connect()
  {

    $this->conn = new mysqli($this->host, $this->user, $this->password, $this->database);




    if ($this->conn->connect_errno) {
      die("Database Connection failed");
    }

    return $this->conn;
  }
}





class Query
{
  public function insert($conn, $fullname, $email, $phone, $date, $event_name, $message)
  {
    $sql = "INSERT INTO event_bookings(full_name, email, phone, event_date,event_name, message) 
        VALUES ('$fullname', '$email', '$phone', '$date','$event_name', '$message')";


    if ($conn->query($sql)) {
      echo "success: You Have Booked Your Event Successfully";

    } else {
      echo "error: data not entered";

    }
  }
}











if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $fullname = $_POST["fullname"];
  $email = $_POST["email"];

  $phone = $_POST["phone"];
  $date = $_POST["date"];
  $message = $_POST["message"];
  $event_name = $_POST["event_name"];






  if (empty($fullname)) {
    echo "error: Please Enter your fullname";
    exit;
  }

  if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "error: Please Enter your valid email";
    exit;
  }

  if (empty($phone) || !preg_match('/^[6-9][0-9]{9}$/', $phone)) {
    echo "error: Please Enter your valid Number";
    exit;
  }
  if (empty($date)) {
    echo "error:Select Your Event Schedule";
    exit;
  }






  $db = new databse;
  $conn = $db->connect();
  $qry = new query;
  $qry->insert($conn, $fullname, $email, $phone, $date, $event_name, $message);

  $conn->close();

}















?>