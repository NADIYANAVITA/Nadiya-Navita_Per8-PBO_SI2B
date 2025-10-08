<?php
// Membuat class customException yang mewarisi class Exception
class customException extends Exception {
  public function errorMessage() {
    // Membuat pesan error
    $errorMsg = 'Error on line '.$this->getLine().' in '.$this->getFile()
    .': <b>'.$this->getMessage().'</b> is not a valid E-Mail address';
    return $errorMsg;
  }
}

$email = "someone@exampl...com"; // Alamat email yang akan divalidasi

try {
  // Memeriksa apakah email valid
  if(filter_var($email, FILTER_VALIDATE_EMAIL) === FALSE) {
    // Melempar exception jika email tidak valid
    throw new customException($email);
  }
}

catch (customException $e) {
  // Menampilkan pesan error kustom
  echo $e->errorMessage();
}
?>
