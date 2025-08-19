<!-- functions.php -->

<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function setMessage($type, $message)
{
    $_SESSION['message'] = [
        'type' => $type,
        'message' => $message
    ];
}
function showMessage()
{
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message']['message'];
        $type = $_SESSION['message']['type'];
        echo "<div class = 'alert alert-$type'>$message</div>";
    }
    unset($_SESSION['message']);
}

$jsonPass = __DIR__ . '/../data/user.json';

if (!file_exists($jsonPass)) {
    file_put_contents($jsonPass, json_encode([]));
}
function registerUser($name, $email, $password)
{
    $pass = $GLOBALS['jsonPass'];
    $userData = file_get_contents($pass);
    $users = json_decode($userData, true);
    $hashedPass = password_hash($password, PASSWORD_DEFAULT);
    $newUser = [
        'name' => $name,
        'email' => $email,
        'password' => $hashedPass,
        'role' => 'user'
    ];
    $users[] = $newUser;
    $dataDecoded = json_encode($users, JSON_PRETTY_PRINT);

    file_put_contents($pass, $dataDecoded);

    return true;
}
function loginUser($email, $password)
{
    $pass = $GLOBALS['jsonPass'];
    $userData = file_get_contents($pass);
    $users = json_decode($userData, true);

    foreach ($users as $user) {
        if ($user['email'] == $email && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            return true;
        }
    }
    return false;
}



$createJsonPass = __DIR__ . '/../data/create.json';
if (!file_exists($createJsonPass)) {
    file_put_contents($createJsonPass, json_encode([]));
}

function createProduct($name, $price, $image)
{
    $pass = $GLOBALS['createJsonPass'];
    $productData = file_get_contents($pass);
    $products = json_decode($productData, true);
    $newId = empty($products) ? 1 : max(array_column($products, 'id')) + 1;
    $newProduct = [
        'id' => $newId,
        'name' => $name,
        'price' => $price,
        'image' => "assets/images/$image"
    ];
    $products[] = $newProduct;
    file_put_contents($pass, json_encode($products, JSON_PRETTY_PRINT));
    return true;
}

function getProduct()
{

    $pass = $GLOBALS['createJsonPass'];
    $content = file_get_contents($pass);
    return !empty($content) ? json_decode($content, true) : [];
}

function uploadImage($image){
    $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
    $imageName = "products-" . rand(1000, 10000) . ".$ext";
    $uploadPath = __DIR__ . "/../assets/images/$imageName";

    if(move_uploaded_file($image['tmp_name'], $uploadPath)){
        return "$imageName";
    }
    return null;
}


function getProductById($id){
    $products = getProduct();
    foreach($products as $product){
        if($product['id'] == $id){
            return $product;
        }
    }
    return NULL;
}
function updateProduct($id,$name, $price, $imageName){
    $products = getProduct();
    $pass = $GLOBALS['createJsonPass'];
    $found = false;
    foreach($products as &$product){
        if ($product['id'] == $id) {
            $product['name'] = $name;
            $product['price'] = $price;
            $product["image"] = "assets/images/$imageName";

            $found = true;
            break;
            
        }
    }

    if(!$found){
        return false;
    }
    file_put_contents($pass, json_encode($products, JSON_PRETTY_PRINT));
    return true;
}

function deleteProduct($id){
    $products = getProduct();
        $pass = $GLOBALS['createJsonPass'];
    $found = false;
     foreach($products as $key => $product){
        if ($product['id'] == $id) {
            unset($products[$key]);
            $found = true;
            break;
        }
    }
        if(!$found){
        return false;
    }
    $products = array_values($products);
        file_put_contents($pass, json_encode($products, JSON_PRETTY_PRINT));
    return true;
}
?>