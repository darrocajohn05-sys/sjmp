<?php

include 'includes/functions.php';

$fullname=trim($_POST['fullname']);

$gkk=trim($_POST['gkk']);

$contact=trim($_POST['contact']);

$workshop=$_POST['workshop'];

if(duplicate($contact)){

die("<h2>You are already registered.</h2>");

}

if(workshopCount($workshop)>=25){

die("<h2>Workshop is already FULL.</h2>");

}

if(gkkCount($gkk,$workshop)>=2){

die("<h2>Maximum of 2 participants from the same GKK and Zone for this workshop.</h2>");

}

addRegistration(

$fullname,

$gkk,

$contact,

$workshop

);

echo "

<h2>

Registration Successful!

</h2>

<a href='index.php'>Back</a>

";

?>