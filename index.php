<?php

//variables initialization
$success ="";
$nameErr = $emailErr = $passwordErr = $confirmPasswordErr = "";
$name = $email = $password = $confirmPassword = "";

//sanitizing inputs with function (test_input)
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

//creating file if it doesnot exist
$file ="users.json";
  if (!file_exists($file)){
    file_put_contents($file, json_encode([]));
  }

  //form handling
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
  //name validation
  if (empty($_POST["name"])) {
    $nameErr = "Name is required";
  } else {
    $name = test_input($_POST["name"]);

    if (!preg_match("/^[a-zA-Z-' ]*$/",$name)) {
      $nameErr = "Only letters and white space allowed";
    }
  }

  //email validation
  if (empty($_POST["email"])) {
    $emailErr = "Email is required";
  } else {
    $email = test_input($_POST["email"]);
  
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $emailErr = "Invalid email format";
    }
  }

  //password validation
  if (empty($_POST["password"])) {
    $passwordErr = "Password is required";
  } else {
    $password = test_input($_POST["password"]);
   
    if (strlen($password) < 6) {
      $passwordErr = "Password must be at least 6 characters";
    }elseif(!preg_match("/[\W_]/", $password)){
      $passwordErr = "Password must contain at least one special character";
    }
  }

  //confirm password validation
    if (empty($_POST["confirmPassword"])) {
    $confirmPasswordErr = "Confirm Password is required";
  } else {
    $confirmPassword = test_input($_POST["confirmPassword"]);
   
    if ($confirmPassword !== $password) {
      $confirmPasswordErr = "Passwords do not match";
    }
  }

  //if there is no validation error, registering the form , saving data as array in json
  if(empty($nameErr) && empty($emailErr) && empty($passwordErr) && empty($confirmPasswordErr)){

    //reading existing user data from json
    $jsonData = file_get_contents($file);
    if($jsonData ===false){
      die("Error reading user data");
    }

    $users = json_decode($jsonData, true);
    if(!is_array($users)){
      $users =[];
    }

    //avoiding multiple email registration
  foreach ($users as $u) {
    if ($u["email"] === $email) {
    $emailErr = "This email is already registered";
    break;
  }
}
   //saving new user data
    if (empty($nameErr) && empty($emailErr) && empty($passwordErr) && empty($confirmPasswordErr)) {

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    //array for new user
    $newUser = [
        "name" => $name,
        "email" => $email,
        "password" => $hashedPassword
    ];

    //adding new user to array(users)
    $users[] = $newUser;

    //updating user array back to json file
    if(file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT)) === false){
      die("Error saving user data");
    }

    //reseting all the variables and demonstrate the success message
    $success = "Registration successful";
    $name = $email = $password = $confirmPassword = "";

    // Redirecting to clear POST data , preventing from resubmission
    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
    exit;
}
  }
}
?>

<!-- Html -->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Registration form</title>
    <!-- css -->
<style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Poppins", sans-serif;
      background: linear-gradient(to top left, #008080, #FF7F50);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: #fff;
      padding: 40px 45px;
      border-radius: 15px;
      width: 420px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      animation: fadeIn 0.8s ease-in-out;
    }

      @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
      font-size: 28px;
    }

    .form-group {
      margin-bottom: 5px;
    }

    label {
      display: block;
      font-weight: 600;
      margin-bottom: 7px; 
      color: #444;
      font-size: 15px;
    }

    #name,#email,#password,#confirmPassword{
      width: 100%;
      padding: 13px 14px; 
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      transition: 0.3s;
      box-sizing: border-box; 
    }
    #name:focus, #email:focus, #password:focus, #confirmPassword:focus {
      border-color: #f2d51aff;
      outline: none;
    }


    #btn {
      width: 100%;
      background: #E76F51;
      color: white;
      padding: 14px;
      font-size: 17px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
      margin-top: 10px;
    }

    #btn:hover {
      background: #cf5c3fff;
    }

    .error{
      color: red;
      margin-button:0;
    }

    @media (max-width: 768px) {
      .container {
        width: 80%;
        padding: 25px;
      }
    }

    @media (max-width: 480px) {
      body {
        padding: 20px;
        height: auto;
      }

      .container {
        width: 100%;
        padding: 25px;
      }

      h1 {
        font-size: 23px;
      }

      #btn {
        font-size: 14px;
      }
    }
  </style>


  </head>
  <body>
  <div class="container">
    <h1>Registration Form</h1>
    <p><span class="error">* Required field</span></p>

    <!-- form -->
    <form method="post" action ="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" autocomplete ="off">

    <!-- for name -->
      <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" placeholder="Enter your name" value ="<?php echo $name;?>" />
        <span class="error">* <?php echo $nameErr;?></span>
      </div>

      <!-- for email -->
      <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="Enter your email" value ="<?php echo $email;?>" />
         <span class="error">* <?php echo $emailErr;?></span>
      </div>

      <!-- for password -->
      <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password"/>
         <span class="error">* <?php echo $passwordErr;?></span>
      </div>

      <!-- for confirm password -->
      <div class="form-group">
        <label for="confirmPassword">Confirm Password:</label>
        <input type="password" id="confirmPassword" name="confirmPassword"/>
         <span class="error">* <?php echo $confirmPasswordErr;?></span>
      </div>

      <!-- for button -->
      <button id="btn" type="submit">Submit</button>

      <!-- demonstrating success message after the registration is completed -->
      <?php if (isset($_GET['success'])) { ?>
          <p style="color: green; text-align: center">Registration successful</p>
     <?php } ?>
    </form>
  </div>

  </body>
</html>
