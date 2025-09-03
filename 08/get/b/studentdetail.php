

<?php
    $studentList = [
        [
            "id" => 1,
            "name" => "CHAN DARA",
  
            "gender" => "male",
            "address" => "phnom penh",
            "room" => "A1"
        ],
        [
            "id" => 2,
            "name" => "SOK CHAN",
            "gender" => "male",
            "address" => "kep",
            "room" => "E3"
        ],
        [
            "id" => 3,
            "name" => "SOCHEATA",
            "gender" => "male",
            "address" => "kampot",
            "room" => "M5"
        ]
    ];

    if(!isset($_GET['id'])){
        echo "Student id not found !!";
        exit();
    }

    $stu_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    // echo $stu_id;

    foreach($studentList as $student){
        if($student['id'] === $stu_id){
            echo $student['name']. "<br>";
            echo $student['gender']. "<br>";
            echo $student['room']. "<br>";
            echo $student['address']. "<br>";
        }
    }





?>