
<?php

$company = array(
    "مدیریت" => array("علی", "محمد", "رضا"),
    "فروش" => array("حسین", "مهدی", "امیر"),
    "حسابداری" => array("زهرا", "مریم", "فاطمه"),
    "فناوری اطلاعات" => array("احمد", "سارا", "نیما")
);

foreach ($company as $department => $employees) {
    echo "دپارتمان: " . $department . "<br>";

    foreach ($employees as $employee) {
        echo $employee . "<br>";
    }

    echo "<hr>";
}

?>
