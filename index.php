<?php
/*
===========================================================
🧠 PHP Readiness Test for Laravel (20 Problems)
Level: Junior Developer → Laravel Ready
===========================================================
*/

/* ---------------------------------------------------------
🧩 SECTION 1 — Core Logic & Functions (Beginner → Intermediate)
----------------------------------------------------------*/

/*
Q1. Custom Explode
Write a function myExplode($delimiter, $string) that behaves like PHP’s explode() without using it.
*/
 

function customExplode($delimiter,$string){
    $res = [];
    $_temp = "";
    for($i = 0; $i < strlen($string); $i++){
        if($string[$i] != $delimiter){
            $_temp .= $string[$i];
        }else{
            $res[] = $_temp;
            $_temp = "";
        }
    }
    if(strlen($_temp) > 0){
        $res[] = $_temp;
    }
    return $res;
}


// print_r(customExplode(",","The bucket, The Silver, The Gold, The Master"));

/*
Q2. Custom Implode
Reverse of above — myImplode($delimiter, $array) that behaves like implode().
*/

function customImplode($delimiter, $array){
    $res = "";
    for($i = 0; $i < count($array); $i++){
        $res .= $array[$i] . $delimiter;
    }

    return $res;
}


// echo customImplode(" ",["Hello","World","From","PHP"]);

/*
Q3. String Reversal Without strrev()
Reverse a string manually using loops.
*/

function reverseString($str){
    $res = "";
    for($i = strlen($str) - 1; $i >= 0; $i-- ){
        $res .= $str[$i];
    }
    return $res;
}


// echo reverseString("Hello world");

/*
Q4. Unique Word Counter
Count how many unique words exist in a sentence (case-insensitive).
*/
function wordCounter($sentence){
    $strArr = explode(" ", $sentence);
    $_wordCount = [];
    $_uniqueWords = [];
    for($i = 0; $i < count($strArr); $i++){
        if(!array_key_exists(strtolower($strArr[$i]), $_wordCount)){
            $_wordCount[strtolower($strArr[$i])] = 1;
        }else{
            $_wordCount[strtolower($strArr[$i])] += 1;
        }
    }

    foreach($_wordCount as $word => $count){
        if($count == 1 && $word != ""){
            $_uniqueWords[] = $word;
        }
    }

    return count($_uniqueWords);

}


// print_r(wordCounter("Hello world John Hello world"));

/*
Q5. Number Filter
Given an array of mixed values (strings, ints, nulls, etc.), return only the integers using your own filter function.
*/
function numberFilter($arr){
    $result = [];
    for($i = 0; $i < count($arr); $i++){
        if(gettype($arr[$i]) == "integer"){
            $result[] = $arr[$i];
        }
    }
    return $result;
}


// print_r(numberFilter(["Hello", 1, 5, true, false, [1,2]]));

/* ---------------------------------------------------------
⚙️ SECTION 2 — Arrays & Associative Logic
----------------------------------------------------------*/

/*
Q6. Flatten Multi-Dimensional Array
Write a recursive function that flattens a multi-dimensional array.
*/


/*
Q7. Array Difference (Manual)
Find items in array A that are not in array B (without array_diff()).
*/

function arrayDifference($arrA, $arrB){
    $result = [];
    for($i = 0; $i < count($arrA); $i++){
        if(!in_array($arrA[$i], $arrB)){
            $result[] = $arrA[$i];
        }
    }

    return $result;
}

// print_r(arrayDifference([4],[1,2,3]));

/*
Q8. Custom Sort by Key (No usort)
Sort an array of associative arrays by a specific key (like users by “age”).
*/

// =======================
// have some issue here
// =======================

function customSort($delimeter, $arr){
    $result = [];
    for($i = 0; $i < count($arr); $i++){
        if($i == 0){
            $result[] = $arr[$i];
        }else{
            if($arr[$i][$delimeter] > $arr[$i - 1][$delimeter] ){
                array_push($result, $arr[$i]);
            }else if($arr[$i][$delimeter] < $arr[$i - 1][$delimeter] ){
                array_unshift($result, $arr[$i]);
            }
        }
    }
    return $result;
}
$arr = [
  ["name" => "hasan", "age" => 30],
  ["name" => "Opu", "age" => 35],
  ["name" => "Parvez", "age" => 31],
  ["name" => "Shishir", "age" => 11],
];

// print_r(customSort("age",$arr));

/*
Q9. Frequency Counter
Count how many times each number appears in an array, return associative array like [3 => 2, 5 => 1, 7 => 4].
*/

function frequencyCounter($arr){

    $result = [];
    for($i = 0; $i < count($arr); $i++){
        if(!array_key_exists($arr[$i], $result)){
            $result[$arr[$i]] = 1;
        }else{
            $result[$arr[$i]] += 1;
        }
    }
    return $result;
}

// print_r(frequencyCounter([1,2,3,1,2]));

/*
Q10. Find Most Frequent Value
From an array, return the element that appears most frequently.
*/
function mostFrequentWord($arr){

    $result = [];
    for($i = 0; $i < count($arr); $i++){
        if(!array_key_exists($arr[$i], $result)){
            $result[$arr[$i]] = 1;
        }else{
            $result[$arr[$i]] += 1;
        }
    }
    arsort($result);
    return array_keys($result)[0];
}

// echo mostFrequentWord([1,2,3,1,2,3,3]);


/* ---------------------------------------------------------
🧱 SECTION 3 — OOP Core Concepts
----------------------------------------------------------*/

/*
Q11. Class and Object Practice
Create a Car class with properties like brand, model, and methods start() and stop().
*/

class Car {
    public function __construct(public $brand, public $model){}
    public function start(){
        echo "Starting ...";
    }
    public function stop(){
        echo "Stop ...";
    }
}

/*
Q12. Inheritance Test
Create a Shape base class with an abstract area() method.
Then make Rectangle and Circle classes that implement it.
*/
abstract class Shape{
    abstract public function area($height = 1, $width = 1, $radius = 1 );
}

class Rectangle extends Shape{
    public function area($height = 1, $width = 1, $radius = 1 ){
        return $height * $width;
    }
}

class Rectangle extends Circle{
    public function area($height = 1, $width = 1, $radius = 1 ){
        return pi() * ($radius * $radius);
    }
}

/*
Q13. Final Keyword
Make a class AppConfig with final methods to prevent overriding.
*/

final class AppConfig{
    // it'll not override by any class
}

class ErrorFound extends AppConfig{
    // It'll produce an error
}

/*
Q14. Interface Practice
Create an interface Logger with log($message) method and implement it in FileLogger and DatabaseLogger.
*/

interface Logger{
    public function log($message);
}

class FileLogger implements Logger{
    public function log($message){
        return "FileLogger logging: {$message}";
    }
}

class DatabaseLogger implements Logger{
    public function log($message){
        return "DatabaseLogger logging: {$message}";
    }
}

/*
Q15. Trait Usage
Create a TimestampTrait that adds created_at and updated_at behavior to multiple classes.
*/
trait TimestampTrait{
    public function created_at(){
        return date("H:i:s");
    }
    public function updated_at(){
        return date("H:i:s");
    }
}

class User{
    use TimestampTrait;
}

class Employee{
    use TimestampTrait;
}

/* ---------------------------------------------------------
🧩 SECTION 4 — File, Session & Database Simulation
----------------------------------------------------------*/

/*
Q16. JSON File Storage
Create a PHP script to store an array of products into a .json file and read it back.
*/

$arr = [
    ["name" => "Demo product 1", "price" => 120],
    ["name" => "Demo product 2", "price" => 20],
    ["name" => "Demo product 3", "price" => 80]
];

$arrToJson = json_encode($arr);
file_put_contents("products.json");


$data = file_get_contents("products.json", true);
$jsonToArr = json_decode($data);

print_r($jsonToArr);

/*
Q17. Simple Authentication Simulation
Using $_SESSION, make a mini login/logout script (no database, just a fixed username/password).
*/
session_start();


if($_SERVER["REQUEST_METHOD"] == "POST" && $GET["action"] == "login"){
    $_SESSION["username"] = $_POST["username"];
    $_SESSION["password"] = $_POST["password"];
    if($_SESSION["username"] == "admin" && $_SESSION["password"] == "123456"){
        echo "Login successfull";
    }
}else{
    echo "Username or password did not match";
}


if($_SERVER["REQUEST_METHOD"] == "POST" && $GET["action"] == "logout"){
    session_destroy();
    header("location: index.php");
}

/*
Q18. Mini Router Simulation
Build a simple “router” using $_GET['page'] that loads different PHP files for home, about, and contact.
*/

if($_SERVER["REQUEST_METHOD"] == "GET" && $_GET['page'] == "home"){
    include("homepage.php");
}else if($_SERVER["REQUEST_METHOD"] == "GET" && $_GET['page'] == "about"){
    include("aboutpage.php");
}else if($_SERVER["REQUEST_METHOD"] == "GET" && $_GET['page'] == "contact"){
    include("contactpage.php");
}else{
    include("fourzerofourpage.php");
}

/*
Q19. Basic CRUD Simulation (File-based)
Store user data in a JSON file and perform add, update, delete, list operations via functions.
*/


/*
Q20. Dependency Injection Simulation
Create a UserService class that depends on a Database class — inject Database via constructor.
*/

class UserService{
    public $db_class;
    public function __construct($db_class){
        $this->db_class = $db_class;
    }

    public function getData(){
        $_query = "SELECT * FROM tableName";
        mysqli_query($this->db_class->db_connection, $_query);
    }
}



*/
