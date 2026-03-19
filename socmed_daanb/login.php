<?php include 'views/header.php'; ?>
        <div class="registration-form">
            <p class="title">LOGIN</p>
        <form action=" models/login_account.php" method="POST">
             <?php
               if(isset($_GET['err'])) {
                   echo"<p class=\"alert\">";
                   echo"invalid email or password";
                   echo"</p>";
               }
            ?>   
           <label for ="email">  Email </label>
            <input type="email" id="email" name="email" placeholder="daansundy@gmail.com">
         
         <label for ="password">  Password </label>
            <input type="password" id="password" name="password" placeholder="******">
        
            <input type="submit" value="login">
        </div>
        </form>
    
<?php include 'views/footer.php';



