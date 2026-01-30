<?php

session_start();

function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$nameErr = $phoneErr = $emailErr = "";
$name = $phone = $email  = $address = $car_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Name is Required";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only Letters and Whitespaces are Allowed";
        }
    }

    if (empty($_POST["phone"])) {
        $phoneErr = "Contact number is Required";
    } else {
        $phone = test_input($_POST["phone"]);
        if (!preg_match("/^[6-9][0-9]{9}$/", $phone)) {
            $phoneErr = "Enter a valid 10-digit mobile number.";
        }
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is Required";
    } else {
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid Email Format";
        }
    }

    if (isset($_POST["address"])) {
        $address = test_input($_POST["address"]);
    }

    if (isset($_POST["car_type"]) && is_array($_POST["car_type"])) {
        $car_type = array_map('test_input', $_POST["car_type"]);
        $car_type = implode(",", $car_type);
    } else {
        $car_type = "";
    }


    if ($nameErr || $phoneErr || $emailErr) {
        $_SESSION['errors'] = [
            'name' => $nameErr,
            'email' => $emailErr,
            'phone' => $phoneErr
        ];
        $_SESSION['old_data'] = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address
        ];
        header("Location: index.php");
        exit();
    } else {
        $conn = mysqli_connect('localhost', 'root', '', 'first_assesment');
        mysqli_report(MYSQLI_REPORT_OFF);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $phone = mysqli_real_escape_string($conn, $phone);
        $address = mysqli_real_escape_string($conn, $address);
        $car_type = mysqli_real_escape_string($conn, $car_type);

        $query = "INSERT INTO users(name,phone,email,address,car_type) VALUES ('$name','$phone','$email','$address','$car_type')";
        if (mysqli_query($conn, $query)) {
            $_SESSION['success'] = "Signup Successfully!";
            header("Location: index.php");
            exit();
        } else {
            if (mysqli_errno($conn) == 1062) {
                $_SESSION['errors'] = [
                    'email'  => "This Email Is Already Registered."
                ];
                $_SESSION['old_data'] = [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'address' => $address,
                ];
            }
            header("Location: index.php");
            exit();
        }
    }
} else {
    header("Location: index.php");
    exit();
}