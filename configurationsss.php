<?php
require('stripe-php-master/init.php');
$Publishablekey=
"pk_test_51OtXh8SI4sQkv48MCZpejvNmuhISTmc8Z3Lg0EdxG5KzqV2yyEzQ4vXVCPh6A1LtK9K0Ur4C9ebBlN6eMZhYPL8700zvwzcRy9";
$Secretkey=
"sk_test_51OtXh8SI4sQkv48MvALDmDS0C4axybdPlCOPUshyA8vmQYc5k26LZFlBkG7CKfvdTXQTGM4E0j38sWzx5uMkIdKO00wQgoSeOj";
\Stripe\Stripe::setApikey($Publishablekey,$Secretkey);

?>