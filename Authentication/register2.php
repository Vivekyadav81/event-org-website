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
  public function insert($conn, $fullname, $email, $password, $phone, $message)
  {

    $checkSql = "SELECT * FROM users WHERE email='$email' OR phone='$phone'";
    $checkResult = $conn->query($checkSql);

    if ($checkResult->num_rows > 0) {
      echo "error: Email or Phone already exists";
      return;
    }


    $sql = "INSERT INTO users(fullname,email,password,phone,message)
            VALUES('$fullname','$email','$password','$phone','$message')";

    if ($conn->query($sql)) {
      echo "success: data entered successfully";
    } else {
      echo "error: data not entered";
    }
  }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $fullname = trim($_POST["fullname"]);
  $email = trim($_POST["email"]);
  $password = trim($_POST["password"]);
  $phone = trim($_POST["phone"]);
  $message = trim($_POST["message"]);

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

  if (empty($password)) {
    echo "error: Please Enter your Password";
    exit;
  }

  $db = new databse;
  $conn = $db->connect();
  $qry = new Query;
  $qry->insert($conn, $fullname, $email, $password, $phone, $message);

  $conn->close();
}

?>