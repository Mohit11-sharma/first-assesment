<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];
$success  = $_SESSION['success'] ?? '';

unset($_SESSION['errors']);
unset($_SESSION['old_data']);
unset($_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    .card-container {
        margin-top: 60px;
    }

    .error {
        color: red;
        font-family: poppins;
        font-size: 14px;
    }

    .message-box {
        position: relative;
        margin-top: 30px;
        background: red;
        color: white;
        padding: 15px 30px;
        border-radius: 8px;
        font-family: 'Poppins', sans-serif;
        font-weight: 500;
        text-align: center;
        width: fit-content;
        margin-left: auto;
        margin-right: auto;
    }
    </style>
</head>

<body>
    <main>
        <div class="container card-container">
            <div class="row justify-content-center">
                <div class="col-md-5">

                    <div class="card">
                        <div class="card-header bg-dark text-white text-center p-3">
                            <h5 class="mb-0">User Registration Form</h5>
                        </div>

                        <?php
                        if ($success != "") {
                            echo "<div id='message-Box' class='message-box' style='background:green; color:white; padding:10px; text-align:center; border-radius:5px;'>$success</div>";
                        }
                        ?>

                        <div class="card-body">
                            <form method="POST" action="backend.php">

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Your full name"
                                        value="<?php echo ($old_data['name'] ?? ''); ?>" required>
                                    <span class="error"><?php echo $errors['name'] ?? ''; ?></span>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control"
                                        placeholder="10 digit mobile number"
                                        value="<?php echo ($old_data['phone'] ?? ''); ?>" required>
                                    <span class="error"><?php echo $errors['phone'] ?? ''; ?></span>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Email Id</label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="example@gmail.com"
                                        value="<?php echo ($old_data['email'] ?? ''); ?>" required>
                                    <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Address</label>
                                    <textarea name="address" class="form-control" rows="3"
                                        placeholder="Enter your address"><?php echo !empty($old_data['address']) ? $old_data['address'] : ''; ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label d-block fw-bold">Preferred Car Type</label>

                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" class="form-check-input" name="car_type[]"
                                            value="Hatchback">
                                        <label class="form-check-label">Hatchback</label>
                                    </div>

                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" class="form-check-input" name="car_type[]" value="Sedan">
                                        <label class="form-check-label">Sedan</label>
                                    </div>

                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" class="form-check-input" name="car_type[]" value="SUV">
                                        <label class="form-check-label">SUV</label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-dark w-100">
                                    Register
                                </button>

                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <script>
    setTimeout(() => {
        const msg = document.getElementById("message-Box");
        if (msg) {
            msg.style.opacity = "0";
            setTimeout(() => msg.remove(), 600);
        }
    }, 3000);
    </script>

</body>

</html>