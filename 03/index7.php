<?php
$useAmount=50;
$RateUse=0;

if($useAmount>200){
    $RateUse = 700;
    
}else if($useAmount>150){
    $RateUse=600;
    
}else if($useAmount>100){
    $RateUse= 500;
    
}else if($useAmount>50){
    $RateUse= 400;
    
}else{
    $RateUse= 350;
    
}
$useAmountCal=$useAmount * $RateUse;
echo'Amount Pay = '.number_format($useAmountCal);

?>