<?php
$r = mt_rand(10000000,99999999);
echo "$r <br>";
$ss = (string)$r;
echo "<br>";
$len = strlen($ss);
echo "$len<br>";
for($i= $len -1; $i >= 0; $i--){
    $a = $ss[$i] - '0';
    if ($a > 4){
        $ss[$i] = '0';
        $b = $i-1;
        while ($b >= 0){
            if ($ss[$b] == '9'){
                $ss[$b] = '0';
                $b--;
            }else{
                $ss[$b] = chr(($ss[$b] - '0')+ 1 + 48);
                break;
            }
        }
        if($b < 0){
            $ss = '1' . $ss;
            $len++;
            $i++;
        }
    }else{
        $ss[$i] = '0';
    }
    $f = "";
    for ($j = 0; $j < $len; $j++){
        $f .= $ss[$j];
    }
    echo "$f";
    echo "<br>";
}
echo "$ss";
?>