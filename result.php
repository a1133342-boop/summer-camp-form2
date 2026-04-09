<?php
echo "<h1>報名成功！</h1>";

echo "姓名: " . $_POST['name'] . "<br>";
echo "性別: " . $_POST['gender'] . "<br>";
echo "年齡: " . $_POST['age'] . "<br>";

if(isset($_POST['hobby'])){
    echo "興趣: ";
    foreach($_POST['hobby'] as $h){
        echo $h . " ";
    }
    echo "<br>";
}

echo "梯次: " . $_POST['camp'] . "<br>";
echo "備註: " . $_POST['note'] . "<br>";
?>