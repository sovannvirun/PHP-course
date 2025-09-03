<?php
echo "<h1>multidimensionalArray array</h1>";
$students = [
    "John Doe" => [
        "Age" => 15,
        "Adress" => "phnom penh",
   
    ],
    "Jane Smith" => [
        "Age" => 18,
        "Adress" => "kampot",
    ],
    "Peter Jones" => [
        "Age" => 20,
        "Adress" => "svay reang",
    ]
];
//   print_r($students["Jane Smith"]);

foreach($students as $studentName => $subject){
    echo "<h2>Student: " . $studentName . "</h2>";
    foreach($subject as $sub => $value ){
        echo $sub . ", ". $value;
    }
}

?>