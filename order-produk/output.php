<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
  $name = htmlspecialchars($_POST['name']);
  $address = htmlspecialchars($_POST['address']);
  $phone = htmlspecialchars($_POST['phone']);
  $email = htmlspecialchars($_POST['email']);
  $instructions = htmlspecialchars($_POST['delivery-instructions']);
  $rims = htmlspecialchars($_POST['rims-type']);
  $extra = isset($_POST['lug-nuts-and-sticker']) ? $_POST['lug-nuts-and-sticker'] : [];
  $quantity = htmlspecialchars($_POST['quantity']);
?>

<!DOCTYPE html>
  <html>

  <head>
    <title>Your Order Has Been Successfully Ordered!</title>
    <link rel="stylesheet" href="assets/css/output.css">
    <link rel="shortcut icon" href="https://cdn-icons-png.flaticon.com/512/3176/3176382.png" type="image/x-icon">
  </head>

  <body>
    <fieldset class="fieldset-style">
      <h1 class="text-center">THANK YOU</h1>
      <hr class="border-style border-lightblue" />
      <p>Thank you for ordering from RAYS WHEEL COMPANY. We have received the
        <br> Following information about your Order:
      </p>
      <p class="text-orange">
        <b>Your Information</b>
      </p>
      <ul type="none">
        <li>
          <p>
            <b>Name:</b> <?= $name ?>
            <br>
            <b>Address:</b> <?= $address ?>
            <br>
            <b>Telephone number:</b> <?= $phone ?>
            <br>
            <b>Email Address:</b> <?= $email ?>
          </p>
        </li>
      </ul>
      <p>
        <b>Delivery instructions:</b> <?= $instructions ?>
      </p>
      <p class="text-orange">
        <b>Your Rims</b>
      </p>
      <ul type="none">
        <li>
          <p>
            <b>Rims Type:</b> <?= $rims ?>
            <br>
            <b>Extra Modification:</b>
            <?= implode(", ", $extra) ?>
            <br>
            <b>Total Rims:</b> <?= $quantity ?>
          </p>
        </li>
      </ul>
      <hr class="border-style border-lightsalmon" />
      <p> This site is for educational purposes only. No Rims will be delivered</p>
    </fieldset>
  </body>

  </html>
<?php
} else {
  echo "<script>alert('Please fill out the form first.');</script>";
  exit();
}
?>