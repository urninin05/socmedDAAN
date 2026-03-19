<?php include 'views/header.php'; ?>

<div class="container">
    <div class ="banner">   
    <p id="name"> 
        <?= $_SESSION['firstname']. " ".$_SESSION['lastname']; ?>
    </p>
    <div class="profile-pic"></div>
</div>
    <div class="post-container"> 
        <form id="post" action="models/add_post.php" method="POST">
            <textarea id="posy-area" name="post-area" placeholder="hello"></textarea>
            <input type="submit" value="post">
            
        </form>
        <div class='post'>
            <?php include 'models/load_account_post.php'; ?>
        </div>
    </div>
</div>
    

<?php include 'views/footer.php'; ?>