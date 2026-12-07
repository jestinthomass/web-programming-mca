<html>
<head><title>Electricity Bill</title>
<style>
body {
    background: violet;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.container {
    background: white;
    padding: 25px;
    width: 350px;
    border-radius: 10px;
    box-shadow: 0 2px 10px #bbb;
}
h2 { text-align: center; color: purple; }
label { font-weight: bold; color: #444; }
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
}
button {
    width: 100%;
    padding: 11px;
    background: purple;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover { background: #5e1685; }
.result {
    background: #f5effa;
    padding: 15px;
    margin-top: 20px;
    border-radius: 5px;
    line-height: 1.8;
}
.result h3 { color: purple; text-align: center; }
.total {
    color: purple;
    font-size: 18px;
    font-weight: bold;
    text-align: center;
}
</style>
</head><body>
<div class="container">
<h2>Electricity Bill Calculator</h2>
<form method="post">
<label>Consumer Name:</label>
<input type="text" name="name" required>
<label>Units Consumed:</label>
<input type="number" name="units" min="0" required>
<label>Connection Type:</label>
<select name="phase">
<option value="single">Single Phase</option>
<option value="three">Three Phase</option>
</select>
<button type="submit" name="submit">Calculate Bill</button>
</form>
<?php
if(isset($_POST['submit'])) {
    $name = htmlspecialchars($_POST['name']);
    $units = (int)$_POST['units'];
    $phase = $_POST['phase'];
    if($units >= 0 && in_array($phase, ['single','three'])) {
        $rates = [3.35, 4.25, 5.35, 7.20, 8.50,
                  6.75, 7.60, 7.95, 8.25, 9.20];
        $fixed = [
            'single' => [50, 85, 105, 140, 160,
                         220, 240, 260, 285, 310],
            'three' => [130, 175, 205, 215, 235,
                        240, 250, 260, 285, 310]
        ];
        if($units <= 250) {
            $bill = 0;
            for($i = 0; $i < 5; $i++) {
                $bill += min(max($units - $i*50, 0), 50) * $rates[$i];
            }
            $slab = min((int)ceil($units / 50), 4);
        }
        else {
            $i = ($units <= 300) ? 5 :
                 (($units <= 350) ? 6 :
                 (($units <= 400) ? 7 :
                 (($units <= 500) ? 8 : 9)));
            $bill = $units * $rates[$i];
            $slab = $i;
        }
        $fixedCharge = $fixed[$phase][$slab];
        $total = $bill + $fixedCharge;
        echo "<div class='result'>";
        echo "<h3>Bill Details</h3>";
        echo "Consumer Name: $name <br>";
        echo "Units Consumed: $units <br>";
        echo "Connection: " . ucfirst($phase) . " Phase <br>";
        echo "Energy Charge: ₹" . number_format($bill, 2) . "<br>";
        echo "Fixed Charge: ₹$fixedCharge <hr>";
        echo "<div class='total'>";
        echo "Total Bill: ₹" . number_format($total, 2);
        echo "</div></div>";
    }
}
?>
</div></body>
</html>
