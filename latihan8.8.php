<?php
//create function with an exception
// Membuat fungsi dengan kemungkinan exception
function checkNum($number) {
  if($number>1) {
    // Jika angka lebih dari 1, lemparkan exception
    throw new Exception("Value must be 1 or below");
  }
  return true; // Jika tidak, kembalikan true
}

//trigger exception in a "try" block
// Memicu exception dalam blok "try"
try {
  checkNum(2); // Memanggil fungsi dengan nilai 2 (akan memicu exception)
  //If the exception is thrown, this text will not be shown
  // Jika exception dilempar, teks ini tidak akan ditampilkan
  echo 'If you see this, the number is 1 or below';
}

//catch exception
// Menangkap exception yang dilempar
catch(Exception $e) {
  // Menampilkan pesan exception
  echo 'Message: ' .$e->getMessage();
}
?>
