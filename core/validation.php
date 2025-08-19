<!-- validation.php-->
<?php 

function validationRequired($value, $field_name)
{

    return empty($value) ? "$field_name is required" : NULL;
}

function validationEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? null : "Invalid Email";
}

function validatePassword($password)
{
    if (strlen($password) < 6) {
        return "Password Must greater than 6 char";
    }
    if (!preg_match("/[A-Z]/", $password)) {
        return "Password Must Contain UpperCase";
    }
    if (!preg_match("/[a-z]/", $password)) {
        return "Password Must Contain LowerCase";
    }
    if (!preg_match("/[0-9]/", $password)) {
        return "Password Must Contain Numbers";
    }
    return null;
}

function validateConfirm($password, $confirm_password)
{
    return $password == $confirm_password ? NULL : "Password And Confirm Password don't match!";
}

function validatePrice($salary)
{
    return is_numeric($salary) ? NULL : "Invalid Price";
}

function validateRegister($name, $email, $password, $confirm_password)
{
    $fields = [
        'name' => $name,
        'email' => $email,
        'password' => $password,
        'confirm_password' => $confirm_password
    ];
    foreach ($fields as $fieldName => $value) {
        if ($error = validationRequired($value, $fieldName)) {
            return $error;
        }
    }
    if ($error = validationEmail($email)) {
        return $error;
    }

    if ($error = validatePassword($password)) {
        return $error;
    }
    if ($error = validateConfirm($password, $confirm_password)) {
        return $error;
    }
}
function validateLogin($email, $password)
{
    $fields = [

        'email' => $email,
        'password' => $password,

    ];
    foreach ($fields as $fieldName => $value) {
        if ($error = validationRequired($value, $fieldName)) {
            return $error;
        }
    }
    if ($error = validationEmail($email)) {
        return $error;
    }
}
function validateImage($image)
{
    $image = $_FILES['image'] ?? NULL;
        if (!$image || $image['error'] !== UPLOAD_ERR_OK) {
        return "Image is required";
    }
    if ($image['size'] > 0) {
        $allow_types = ['image/png', 'image/jpg', 'image/gif', 'image/jpeg'];
        if (!in_array($image['type'], $allow_types)) {
            return "Invalid Image Format";
        }
        $allowed_size = 1024 * 1024;
        if($image['size'] > $allowed_size){
            return "Invalid Image Size";
        }

        
    }
    
}

    

function validateProduct($name, $price, $image)
{
    $fields = [
        'name' => $name,
        'price' => $price,
    ];

    foreach ($fields as $fieldName => $value) {
        if ($error = validationRequired($value, $fieldName)) {
            return $error;
        }
    }

    if ($error = validatePrice($price)) {
        return $error;
    }
$imageName = validateImage($image);
if (!$imageName || !is_string($imageName)) {
    return $imageName; 
}
return $imageName;
}