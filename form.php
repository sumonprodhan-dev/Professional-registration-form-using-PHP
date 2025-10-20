<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>form handling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?Php
    $data = [];
    $error = [];


    function validate($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if (isset($_POST['submit'])) {
        $username = validate($_POST['username']);
        $name = validate($_POST['name']);
        $email = validate($_POST['email']);
        $phone = validate($_POST['phone']);
        $massage = validate($_POST['massage']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // username validation
        $username = preg_replace('/\s+/', ' ', $username);
        if (empty($username)) {
            $error['username'] = "Required username";
        } elseif (!preg_match("/^[a-zA-Z0-9]+$/", $username)) {
            $error['username'] = "Username can only contain letters and numbers";
        } elseif (strlen($username) < 3) {
            $error['username'] = "Username must be at least 3 characters long";
        }

        // name validation
        $name = preg_replace('/\s+/', ' ', $name);
        if (empty($name)) {
            $error['name'] = "Required name";
        } elseif (!preg_match("/^[a-zA-Z\s]+$/", $name)) {
            $error['name'] = "Name can only contain letters and spaces";
        } elseif (strlen($name) < 3) {
            $error['name'] = "Name must be at least 3 characters long";
        }

        // email validation
        if (empty($email)) {
            $error['email'] = "Required email";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error['email'] = "Invalid email format";
        }

        // phone number validation
        $phone = preg_replace("/[^0-9]/", "", $phone);
        if (empty($phone) || !preg_match("/^[0-9]{11}$/", $phone)) {
            $error['phone'] = "Invalid phone number format";
        }

        // password validation
        if (empty($password)) {
            $error['password'] = "Required password";
        } elseif (strlen($password) < 8) {
            $error['password'] = "Password must be at least 8 characters long";
        } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&_]{8,}$/", $password)) {
            $error['password'] = "Password must contain at least one uppercase letter, one lowercase letter, one digit, and one special character";
        }

        // confirm password validation
        if (empty($confirm_password)) {
            $error['confirm_password'] = "Required confirm password";
        } elseif ($password !== $confirm_password) {
            $error['confirm_password'] = "Password and confirm password do not match";
        }

        // gender validation
        if (!empty($_POST['genders'])) {
            $gender = $_POST['genders'];
            if ($gender == "male" || $gender == "female" || $gender == "other") {
                if (empty($error)) {
                    $data['gender'] = $gender;
                }
            }
        } else {
            $error['genders'] = "Required gender";
        }

        // languages validation
        if (!empty($_POST['languages'])) {
            $languages = $_POST['languages'];
            if (count($languages) < 2) {
                $error['languages'] = "You must choose at least 2 languages";
            }
            if (empty($error)) {
                $data['languages'] = $languages;
            }
        } else {
            $error['languages'] = "Required languages";
        }

        // date of birth validation
        if (!empty($_POST['dob'])) {
            $dob = $_POST['dob'];
            if (empty($error)) {
                $data['dob'] = $dob;
            }
        } else {
            $error['dob'] = "Required date of birth";
        }

        // hobbies validation 
        if (isset($_POST['hobbies'])) {
            $valid_hobbies = ['reading', 'playing', 'singing', 'dancing', 'coding', 'cooking', 'travelling', 'watching', 'sleeping', 'other'];

        if (!empty($_POST['hobbies'])){
            $hobby = $_POST['hobbies'];
            if (in_array($hobby, $valid_hobbies)) {
                if (empty($error)) {
                    $data['hobbies'] = $hobby;
                }
            }else{
                $error['hobby'] = "Please select a valid hobby";
            }
        } else {
            $error['hobby'] = "Please select a hobby";
        }
        }else{
            $error['hobby'] = "Required hobby";
        }

        // image validation
        $fileName = $_FILES['image']['name'] ?? '';
        $fileTmpName = $_FILES['image']['tmp_name'] ?? '';
        $fileSize = $_FILES['image']['size'] ?? 0;
        $fileError = $_FILES['image']['error'] ?? 1;
        $fileDestination = '';

        if (!empty($fileName)) {
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];

            if (!in_array($fileExt, $allowed)) {
                $error['image'] = "Invalid file type (jpg, jpeg, png, webp)";
            } elseif ($fileSize > 5000000) {
                $error['image'] = "Your file is too big (max: 5MB)";
            } elseif ($fileError !== 0) {
                $error['image'] = "Error uploading file";
            }
        } else {
            $error['image'] = "Required image";
        }

        if (empty($error) && !empty($fileName)) {
            $newFileName = uniqid('', true) . "-" . time() . "-" . date('Y-m-d') . "." . $fileExt;
            $uploded_dir = 'uploads/';
            $fileDestination = $uploded_dir . $newFileName;
            move_uploaded_file($fileTmpName, $fileDestination);
            $data['image'] = $fileDestination;
        }

        // massage validation
        if (!empty($massage)) {
            if (preg_match("/^[a-zA-Z0-9\s.,;:!?()]+$/", $massage)) {
                if (empty($error)) {
                    $data['massage'] = $massage;
                }
            }else{
                $error['massage'] = "Please enter a valid massage";
            }
        }

        // submit validation
        if (empty($error)) {
            $data['submit'] = "Registration successful";
            $data['username'] = $username;
            $data['name'] = $name;
            $data['email'] = $email;
            $data['phone'] = $phone;
            $data['password'] = $password;
            $data['confirm_password'] = $confirm_password;
            $data['gender'] = $gender;
            $data['languages'] = $languages;
            $data['dob'] = $dob;
            $data['hobbies'] = $hobby;
            $data['image'] = $fileDestination;

            // clear data
            $username = $name = $email = $phone = $password = $confirm_password = $gender = $languages = $fileDestination = $dob = $hobbies = "";
        } else {
            $error['submit'] = "Please try again";
        }
    }
    ?>

    <section>
        <div class="container design_container">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <div class="bg-success shadow-lg p-4 rounded-4 text-white preview position-sticky">
                        <h3 class="text-center mb-3">Preview</h3>
                        <div>
                            <div class="profile_img">
                                <img src="<?= htmlspecialchars($data['image'] ?? '') ?>" alt="uploaded image" class="img-fluid">
                            </div>
                            <p>Username: <?php echo $data['username'] ?? ""; ?></p>
                            <p>Name: <?php echo $data['name'] ?? ""; ?></p>
                            <p>Email: <?php echo $data['email'] ?? ""; ?> </p>
                            <p>Phone: <?php echo $data['phone'] ?? ""; ?></p>
                            <p>Gender: <?php echo $data['gender'] ?? ""; ?></p>
                            <p>Date of Birth: <?php echo $data['dob'] ?? ""; ?></p>
                            <p>Password: <?php echo $data['password'] ?? ""; ?></p>
                            <p>Hobbies: <?php echo $data['hobbies'] ?? ""; ?></p>
                            <p>Languages:
                                <?php
                                if (!empty($data['languages'])) {
                                    foreach (@$data['languages'] as $language) {
                                        echo $language . ", ";
                                    }
                                }
                                ?></p>

                            <p>Message: <?php echo $data['massage'] ?? ""; ?></p>

                        </div>
                    </div>
                </div>
                <div class="col-md-7 bg-info rounded-3 r-div">
                    <form class="rounded-4 p-4" action="<?= htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" enctype="multipart/form-data">
                        <h1 class="text-center mb-4">Registration Form</h1>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label mb-2">Enter your user name <span class="text-danger fs-5 fw-bold">*</span></label>
                                <input type="text" name="username" id="username" class="form-control" value="<?= htmlspecialchars($username ?? ""); ?>">
                                <span class="text-danger"> <?php echo $error['username'] ?? ""; ?> </span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label mb-2">Enter your full name <span class="text-danger fs-5 fw-bold">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($name ?? ""); ?>">
                                <span class="text-danger"> <?php echo $error['name'] ?? ""; ?> </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label mb-2">Enter your email <span class="text-danger fs-5 fw-bold">*</span></label>
                                <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($email ?? ""); ?>">
                                <span class="text-danger"> <?php echo $error['email'] ?? ""; ?> </span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label mb-2">Enter your phone <span class="text-danger fs-5 fw-bold">*</span></label>
                                <input type="tel" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($phone ?? ""); ?>">
                                <span class="text-danger"><?php echo $error['phone'] ?? ""; ?></span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 position-relative">
                                <label for="password" class="form-label">Password <span class="text-danger fs-5 fw-bold">*</span></label>
                                <input type="password" name="password" id="password" class="form-control" value="<?= htmlspecialchars($password ?? ""); ?>">
                                <div id="eye1" class="eye_overlay">
                                    <span><i class="bi bi-eye-slash-fill"></i></span>
                                </div>
                                <p class="text-danger"><?php echo $error['password'] ?? ""; ?></p>
                            </div>
                            <div class="col-md-6 position-relative">
                                <label for="confirm-password" class="form-label">Confirm Password <span class="text-danger fs-5 fw-bold">*</span></label>
                                <input type="password" name="confirm_password" id="confirm_password" class="form-control" value="<?= htmlspecialchars($confirm_password ?? ""); ?>">
                                <div id="eye2" class="eye_overlay">
                                    <span><i class="bi bi-eye-slash-fill"></i></span>
                                </div>
                                <p class="text-danger"><?php echo $error['confirm_password'] ?? ""; ?></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="dob" class="form-label">Data of Birth <span class="text-danger fs-5 fw-bold">*</span></label>
                                <input type="date" name="dob" id="dob" class="form-control">
                                <span class="text-danger"> <?php echo $error['dob'] ?? ""; ?> </span>
                            </div>
                            <div class="col-md-6">
                                <label for="hobby" class="form-label">Your Hobby <span class="text-danger fs-5 fw-bold">*</span></label>
                                <select name="hobbies" id="hobby" class="form-control">
                                    <option value="" selected disabled>Select your hobby</option>
                                    <option value="reading">Reading</option>
                                    <option value="writing">Writing</option>
                                    <option value="playing">Playing</option>
                                    <option value="singing">Singing</option>
                                    <option value="dancing">Dancing</option>
                                    <option value="coding">Coding</option>
                                    <option value="cooking">Cooking</option>
                                    <option value="travelling">Travelling</option>
                                    <option value="watching">Watching</option>
                                    <option value="sleeping">Sleeping</option>
                                    <option value="other">Other</option>
                                </select>
                                <span class="text-danger"> <?php echo $error['hobby'] ?? ""; ?> </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p class="m-0 mb-1">Choose your gender<span class="text-danger fs-5 fw-bold">*</span></p>
                                <input type="radio" name="genders" id="male" value="male">
                                <label for="male">Male</label><br>
                                <input type="radio" name="genders" id="female" value="female">
                                <label for="female">Female</label><br>
                                <input type="radio" name="genders" id="other" value="other">
                                <label for="other">Other</label><br>
                                <span class="text-danger"> <?php echo $error['genders'] ?? ""; ?> </span>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p class="m-0 mb-1">Select your favorite languages<span class="text-danger fs-5 fw-bold">*</span></p>
                                <input type="checkbox" name="languages[]" id="checkbox" value="php">
                                <label for="checkbox">PHP</label><br>
                                <input type="checkbox" name="languages[]" id="checkbox1" value="javascript">
                                <label for="checkbox1">Javascript</label><br>
                                <input type="checkbox" name="languages[]" id="checkbox2" value="python">
                                <label for="checkbox2">Python</label><br>
                                <span class="text-danger"> <?php echo $error['languages'] ?? ""; ?> </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label mb-2">Upload your profile / only jpg/jpeg/png/webp <span class="text-danger fs-5 fw-bold">*</span></label>
                            <input type="file" name="image" id="image" class="form-control">
                            <span class="text-danger"><?php echo $error['image'] ?? ""; ?></span>
                        </div>
                        <div class="mb-3">
                            <label for="massage">Your profile description</label>
                            <textarea name="massage" id="massage" cols="30" rows="5" placeholder="Write..." class="form-control"></textarea>
                            <span class="text-danger"> <?php echo $error['massage'] ?? ""; ?> </span>
                        </div>
                        <button type="submit" class="btn btn-success my-4 px-5 py-2 d-block ms-auto me-0" name="submit">Submit</button>
                        <span class=" text-center d-block fs-4 text-danger"><?php echo $error['submit'] ?? ""; ?></span>
                        <span class=" text-center d-block fs-4 text-success"><?php echo $data['submit'] ?? ""; ?></span>
                    </form>
                </div>

            </div>

        </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script>
        const passwordInput = document.getElementById('password');
        const eye1 = document.getElementById('eye1');

        eye1.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                this.innerHTML = '<i class="bi bi-eye-fill"></i>';
            } else {
                passwordInput.type = 'password';
                this.innerHTML = '<i class="bi bi-eye-slash-fill"></i>';
            }
        });

        const confirmPasswordInput = document.getElementById('confirm_password');
        const eye2 = document.getElementById('eye2');

        eye2.addEventListener('click', function() {
            if (confirmPasswordInput.type === 'password') {
                confirmPasswordInput.type = 'text';
                this.innerHTML = '<i class="bi bi-eye-fill"></i>';
            } else {
                confirmPasswordInput.type = 'password';
                this.innerHTML = '<i class="bi bi-eye-slash-fill"></i>';
            }
        });
    </script>

</body>

</html>