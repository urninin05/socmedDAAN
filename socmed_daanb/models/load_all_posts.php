<?php

include 'db/db/connect.php';

$aid=$_SESSION['aid'];

$sql="SELECT account.aid,account.firstname,account.lastnamepost.aid,post.content,post.post_date,post.post_timeFROM accountINNER JOIN post ON account.aid=post.aid";



$result=$con->query($sql);

while($row= mysql_fetch_assoc($result)){
    echo "<div class='account-post'>";
    echo $row['firstname'];
        echo "</div>";
    echo "<div class='post_content'>";
        echo $row['content'];
    echo "</div>";
    echo "</div>";
}
