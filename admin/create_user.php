<?php 
    session_start();
    if(!isset($_SESSION['id'])){
        header('location:../index.php');
    }else{
    include "../db_connect.php";
    
    if($_SERVER["REQUEST_METHOD"]=="POST"){
    $user_name =$_POST['user_name'];
    $user_email =$_POST['user_email'];
    $user_password =$_POST['user_password'];
    $user_img =$_FILES['user_image'];
    //var_dump($user_img);

    if(isset($user_img) && $user_img['size']>0){
        $folder_name ='user_image/';
        $image_path=$folder_name.$user_img['name'];
        // echo $image_path;
        $tamp_name=$user_img['tmp_name'];
        move_uploaded_file($tamp_name,$image_path);
    }
    $sql ="INSERT INTO users (name,email,password,profile) VALUES(:name,:email,:password,:img)";
    $stmt = $conn->Prepare($sql);
    $stmt->bindParam(":name",$user_name);
    $stmt->bindParam(":email",$user_email);
    $stmt->bindParam(":password",$user_password);
    $stmt->bindParam(":img",$image_path);
    $stmt->execute();
    header("Location:users.php");
    }else{
    include "layouts/navSidebar.php";
    }
?>
<main>
        <div class="container-fluid px-4">
           
            <div class="mt-3">
                 <h1 class="mt-4 d-inline">User</h1>
                 <a href="create_post.php" class="btn btn-lg btn-danger float-end">Cancle</a>
            </div>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="posts.php">User<a></li>
                <li class="breadcrumb-item active"> / User</li>
            </ol>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Create Users
                </div>
                <div class="card-body">
                    <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="Post" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="user_name" class="form-label">Name</label>
                            <input type="type" name="user_name" class="form-control" id="user_name">
                        </div>
                        <div class="mb-3">
                            <label for="user_email" class="form-label">email</label>
                            <input type="email" name="user_email" class="form-control" id="user_email">
                        </div>
                        <div class="mb-3">
                            <label for="user_password" class="form-label">Password</label>
                            <input type="password" name="user_password" class="form-control" id="user_password">
                        </div>
                       
                        <div class="mb-3">
                            <label for="profile" class="form-label">Profile</label>
                            <input type="file" class="form-control" id="profile" name="user_image">
                        </div>
                    
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" type="submit">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
</main>

<?php
    include "layouts/footer.php";
}
?>