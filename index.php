<?php

    // for($i = 1;$i <= 5;$i++){
    //     echo $i . "<br>";
    // }


    // for($i = 10;$i > 0;$i--){
    //     echo $i . "<br>";
    // }



    // for($i = 2;$i <= 50;$i+=2){
    //     echo $i . "<br>";
    // }



    // $i = 1950;
    // while($i <= 2026){
    //     echo"<option>" . $i . "</option>";
    //     $i++;
    // }


    // $names = ["ahmed", "sare", "ali"];
    // foreach($names as $name){
    //     echo $name  . "<br>";
    // }


    $users = [
        "name" => "ahmed",
        "age" => "26",
        "city" => "menouf"
    ];
    foreach($users as $key => $value){
    echo $key . " : " . $value . "<br>";
    }
?>