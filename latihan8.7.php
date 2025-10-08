<?php
//create function with an exception
function checkNum($number) { // Membuat fungsi bernama checkNum dengan parameter $number
    if($number>1) { // Jika nilai $number lebih dari 1
        throw new Exception("Value must be 1 or below"); // Lempar (throw) exception dengan pesan kesalahan
    }
    return true; // Jika tidak ada error, kembalikan nilai true
}

//trigger exception
checkNum(2); // Memanggil fungsi checkNum dengan nilai 2 (akan memicu exception)
?>
