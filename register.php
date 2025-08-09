<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AyuSangraha | Registration</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f8ff;
      color: #213547;
    }

    .container {
      max-width: 600px;
      margin: 40px auto;
      padding: 20px;
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
    }

    .form-pane {
      flex: 2 1 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #114d7a;
    }

    form label {
      display: block;
      margin-bottom: 6px;
      margin-top: 18px;
      font-weight: bold;
    }

    form input,
    form select,
    form textarea {
      width: 100%;
      padding: 10px;
      border: 1px solid #c2d7eb;
      border-radius: 6px;
      margin-top: 4px;
      font-size: 15px;
    }

    select:invalid {
      color: gray;
    }

    input[type="date"]:invalid {
      color: gray;
    }

    input[type="submit"] {
      background-color: #1261a0;
      color: white;
      border: none;
      padding: 12px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 20px;
      width: 100%;
      transition: background-color 0.3s ease;
    }

    input[type="submit"]:hover {
      background-color: #0e4c7f;
    }

    .form-buttons {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      margin-top: 15px;
    }

    .form-buttons button {
      flex: 1;
      padding: 10px;
      font-size: 16px;
      border: none;
      cursor: pointer;
      border-radius: 6px;
      background-color: #e0eaf5;
      color: #213547;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .form-buttons button:hover {
      background-color: #c3d9ee;
      transform: scale(1.0);
    }

    @media (max-width: 700px) {
      .container {
        flex-direction: column;
      }
      
    }

    .tooltip {
      position: relative;
      display: inline-block;
      width: 100%;
    }

    .tooltip::after {
      content: attr(data-tooltip);
      position: absolute;
      top: 80%;
      left: 50%;
      transform: translateX(-50%);
      background-color: aliceblue;
      color: black;
      padding: 6px 10px;
      font-size: 13px;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.2s ease;
      z-index: 10;
    }

    .tooltip:hover::after {
      opacity: 1;
    }
  </style>
</head>
<body>

  <div class="container">
    <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        if(isset($_POST["submit-btn"])){
            $name=$_POST["name"];
            $email=$_POST["email"];
            $age=$_POST["age"];
            $dob=$_POST["dob"];
            $gender=$_POST["gender"];
            $phone=$_POST["phone"];
            $emergency=$_POST["emergency"];
            $address=$_POST["address"];
            $city=$_POST["city"];
            $state=$_POST["state"];
            $password=$_POST["password"];
            $passwordRepeat = isset($_POST["confirm"]);

           // $passwordHash= password_hash($password,PASSWORD_DEFAULT);

            $errors = array();
        
            if(empty($name) || empty($email) || empty($age) || empty($dob) || empty($gender) || empty($phone) || empty($emergency) || empty($address) || empty($city) || empty($state) || empty($password) || empty($passwordRepeat)){
                array_push($errors,"All fields are required");
            }
            if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
                array_push($errors, "Email is not valid");
            }
            if(strlen($password)<8){
                array_push($errors,"Password must be atleast 8 characters long");
            }
            if($password!==$passwordRepeat){
                array_push($errors, "Password does not match");
            }
            if(count($errors)>0){
                foreach($errors as $error) {
                    echo"<div class='alert alert-danger'>$error</div>";
                }
            }else{
                require_once "registerdb.php";
                $sql="INSERT INTO registration (name, email, age, dob, gender, phone, emergency, address, city, state, password) VALUE(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_stmt_init($conn);
                $prepareStmt = mysqli_stmt_prepare($stmt, $sql);
                if($prepareStmt){
                    mysqli_stmt_bind_param($stmt,"ssissiissss", $name, $email, $age, $dob, $gender, $phone, $emergency, $address, $city, $state, $password);
                    mysqli_stmt_execute($stmt);
                    echo"<div class = 'alert alert-success'>You are registered successfully.</div>";
                }else{
                    die("Something went wrong.");
                }
            }
        }
    ?>
    
    <div class="form-pane">
      <h2>Please Register Yourself Here !</h2>
      <form action="register.php" method="post">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required />

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required />

        <label for="age">Age</label>
        <input type="number" id="age" name="age" required />

        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob" required />

        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
          <option value="" disabled selected hidden>-- Select Gender --</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
          <option value="other">Other</option>
        </select>

        <label for="phone">Contact Number</label>
        <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" maxlength="10" required />

        <label for="emergency">Emergency Contact Number</label>
        <input type="tel" id="emergency" name="emergency" pattern="[0-9]{10}" maxlength="10" required />

        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3" required></textarea>

        <label for="city">City</label>
        <input type="text" id="city" name="city" required />

        <label for="state">State</label>
        <input type="text" id="state" name="state" required />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />

        <label for="confirm">Confirm Password</label>
        <input type="password" id="confirm" name="confirm" required />

        <div class="form-buttons">
          <div class="tooltip" data-tooltip="Click here to register !">
            <input type="submit" value="Register" />
          </div>
          <button type="button" class="tooltip" data-tooltip="Already registered ?" onclick="location.href='login.php'">Login</button>
          <button type="button" class="tooltip" data-tooltip="Don't want to register ?" onclick="location.href='home.php'">Back</button>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
