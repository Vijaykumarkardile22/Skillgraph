<?php
echo "
<style>
body{
    margin:0;
    font-family:'Segoe UI', Arial;
    background:#f8fafc;
    color:#0f172a;
}
.result{
    max-width:700px;
    background:white;
    margin:60px auto;
    padding:35px;
    border-radius:16px;
    box-shadow:0 25px 40px rgba(0,0,0,0.12);
}
.badge{
    display:inline-block;
    padding:6px 14px;
    border-radius:20px;
    background:#6366f1;
    color:white;
    font-size:13px;
}
</style>

<div class='result'>
<h2>Resume Analysis Result</h2>
";
$skills = explode(",", strtolower($_POST['skills']));
$resume = strtolower($_FILES['resume']['name']);

$match = 0;
foreach($skills as $skill){
    if(strpos($resume, trim($skill)) !== false){
        $match++;
    }
}

$total = count($skills);
$percentage = ($match/$total)*100;

echo "<p><b>Skills:</b> ".implode(", ",$skills)."</p>";
echo "<p><b>Match Percentage:</b> <span class='badge'>$percentage %</span></p>";

if($percentage >= 70)
    echo "<p><b>Result:</b> Excellent Resume</p>";
elseif($percentage >= 40)
    echo "<p><b>Result:</b> Average Resume</p>";
else
    echo "<p><b>Result:</b> Needs Improvement</p>";

echo "</div>";
?>
