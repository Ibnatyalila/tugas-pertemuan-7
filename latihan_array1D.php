<?php 
$buah = ["Apel", "Jeruk", "Mangga", "Pisang", "Anggur"];

echo "Daftar Buah:";
echo "<ol>";
for($i=0; $i<5; $i++){
        echo "<li>" . $buah[$i] . "</li>";
    }
echo "</ol>"
?>