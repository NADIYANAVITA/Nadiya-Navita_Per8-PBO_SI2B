<?php
// Membuat class customException yang merupakan turunan dari Exception
class customException extends Exception {
  public function errorMessage() {
    // Membuat pesan error khusus
    $errorMsg = 'Error on line '.$this->getLine().' in '.$this->getFile()
    .': <b>'.$this->getMessage().'</b> is not a valid E-Mail address';
    return $errorMsg;
  }
}

// Alamat email yang akan divalidasi
$email = "someone@example.com";

try {
  //check if
  // Memeriksa apakah email valid
  if(filter_var($email, FILTER_VALIDATE_EMAIL) === FALSE) {
    //throw exception if email is not valid
    // Lempar custom exception jika email tidak valid
    throw new customException($email);
  }
  //check for "example" in mail address
  // Memeriksa apakah ada kata "example" di alamat email
  if(strpos($email, "example") !== FALSE) {
    // Lempar exception standar jika ada kata "example"
    throw new Exception("$email is an example e-mail");
  }
}

// Menangkap custom exception
catch (customException $e) {
  echo $e->errorMessage();
}

// Menangkap exception standar
catch(Exception $e) {
  echo $e->getMessage();
}
?>
