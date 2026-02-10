<?php
$color='';
for ($i=0;$i<3;$i++)
    $color.=dechex(rand(0,255));
?>
<html>
 <head>
 <title>Is Ronnie Fat?</title>
 </head>
 <body>
  <span style="font-size: 300px; color: #<?php echo $color; ?>">Yes</span>
<?php
if ( date('m-d') == '07-30' || date('m-d') == '07-29' ) {
echo "<br />(and happy birthday)";
}
?>
 </body>
</html>
