<?php include 'views/header.php'; ?>
        <div class="registration-form">
            <p class="title" >Register</p>
        <form action=" models/register_account.php" method="POST">
           <label for ="email">  Email </label>
            <input type="email" id="email" name="email" placeholder="daansundy@gmail.com">
          <label for ="firstname">  Firstname </label>
            <input type="text" id="firstname" name="firstname" placeholder="Daan">
          <label for ="lastname">  Lastname </label>
            <input type="text" id="lastname" name="lastname" placeholder="Daan">
         <label for ="password">  Password </label>
            <input type="password" id="password" name="password" placeholder="******">
         <label for ="confirm password"> Confirm Password </label>
            <input type="password" id="cpassword" name="cpassword" placeholder="******">
            <input type="submit" value="Signup">
        </form>
        </div>
    
<?php include 'views/footer.php';


