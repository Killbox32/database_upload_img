<!-- Control Statement  or Control Structure  -->
 <!-- 1. Conditional Statements (Decision-Making)
These execute certain blocks of code based on conditions.

if

if...else

else if

switch -->


 <?php

//  $age = 18;
//  if( $age < 18 ){
//     $msg = " you're not eligible to vote. ";
//  }
//  else{
//     $msg = " you're eligible to vote. ";
//  }

//  echo $msg;

//  $number = 1;
//  if( $number > 0 ) {
//     $msg = " Number is positive. ";
//  }elseif( $number < 0 ) {
//     $msg = " Number is negative. ";
//  }else{
//     $msg = " Number is zero. ";
//  }

//  echo $msg;


// $month = 5;

// switch ($month) {
//     case 1:  $msg = 'January';   break;
//     case 2:  $msg = 'February';  break;
//     case 3:  $msg = 'March';     break;
//     case 4:  $msg = 'April';     break;
//     case 5:  $msg = 'May';       break;
//     case 6:  $msg = 'June';      break;
//     case 7:  $msg = 'July';      break;
//     case 8:  $msg = 'August';    break;
//     case 9:  $msg = 'September'; break;
//     case 10: $msg = 'October';   break;
//     case 11: $msg = 'November';  break;
//     case 12: $msg = 'December';  break;
//     default: $msg = 'Invalid month'; break;
// }

// echo $msg;


// Tenary operator 

$age = 20;
$message = ( $age >= 18 ) ? " You're Adult" : " Your're Minor ";

echo $message; // Output : Adult
 ?>